<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListStudents extends ListRecords
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadStudents')->label('Download students (CSV)')->icon('heroicon-o-arrow-down-tray')->color('gray')
                ->visible(fn () => auth()->user()?->hasRole('admin'))
                ->action(fn () => $this->downloadStudents()),
        ];
    }

    public function downloadStudents()
    {
        abort_unless(auth()->user()?->hasRole('admin'), 403);

        return response()->streamDownload(function () {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // Lets Excel read Nepali and other non-English letters.
            fputcsv($file, ['Name', 'Email', 'Phone', 'Signed up'], escape: '');

            foreach (User::where('role', 'student')->latest()->lazy() as $student) {
                fputcsv($file, array_map($this->safeCell(...), [$student->name, $student->email, $student->phone, $student->created_at?->format('Y-m-d H:i')]), escape: '');
            }

            fclose($file);
        }, 'students-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Students type these values, so stop a spreadsheet from running one as a formula. */
    private function safeCell(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) && ! preg_match('/^\+?[0-9\s\-()]+$/', $value) ? "'".$value : $value;
    }
}
