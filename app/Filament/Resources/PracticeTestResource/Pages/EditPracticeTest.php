<?php

namespace App\Filament\Resources\PracticeTestResource\Pages;

use App\Filament\Resources\PracticeTestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPracticeTest extends EditRecord
{
    protected static string $resource = PracticeTestResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
