<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\StudentResource\Pages;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/** Everyone with a student account, including those who signed up on the website. */
class StudentResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = ['counselor'];

    protected static ?string $model = User::class;

    protected static ?string $slug = 'students';

    protected static ?string $modelLabel = 'student';

    protected static string|\UnitEnum|null $navigationGroup = 'Students';

    protected static ?string $navigationLabel = 'All students';

    protected static ?int $navigationSort = -1;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('role', 'student');
    }

    public static function canCreate(): bool
    {
        return false; // New accounts: website sign-up, or Settings → Users.
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('phone')->searchable()->copyable()->placeholder('—'),
                TextColumn::make('created_at')->label('Signed up')->dateTime('d M Y, g:i A')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('edit')->icon('heroicon-o-pencil-square')
                    ->visible(fn () => auth()->user()?->hasRole('admin'))
                    ->url(fn (User $record) => UserResource::getUrl('edit', ['record' => $record])),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListStudents::route('/')];
    }
}
