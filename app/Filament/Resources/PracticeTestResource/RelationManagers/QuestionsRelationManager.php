<?php

namespace App\Filament\Resources\PracticeTestResource\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'Questions';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('prompt')->label('Question')->required()->maxLength(5000)->rows(3)->columnSpanFull(),
            Select::make('kind')->label('Answer type')->options(['choice' => 'Multiple choice', 'short' => 'Short text'])->default('choice')->required()->live(),
            TagsInput::make('options')->label('Choices (press Enter after each)')->visible(fn ($get) => $get('kind') === 'choice')->required(fn ($get) => $get('kind') === 'choice')->columnSpanFull(),
            TextInput::make('answer')->label('Correct answer')->required()->maxLength(255)->helperText('Multiple choice: copy one choice exactly. Short text: separate accepted answers with |')->rules([fn ($get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                if ($get('kind') === 'choice' && ! in_array($value, $get('options') ?? [], true)) {
                    $fail('The correct answer must match one of the choices.');
                }
            }]),
            TextInput::make('sort')->label('Display order')->numeric()->integer()->minValue(0)->default(0)->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort')->label('#'),
                TextColumn::make('prompt')->label('Question')->wrap(),
                TextColumn::make('kind')->label('Type'),
                TextColumn::make('answer'),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public function isReadOnly(): bool
    {
        return false;
    }
}
