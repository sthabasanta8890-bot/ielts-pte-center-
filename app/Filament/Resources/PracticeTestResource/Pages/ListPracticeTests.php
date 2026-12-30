<?php

namespace App\Filament\Resources\PracticeTestResource\Pages;

use App\Filament\Resources\PracticeTestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPracticeTests extends ListRecords
{
    protected static string $resource = PracticeTestResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
