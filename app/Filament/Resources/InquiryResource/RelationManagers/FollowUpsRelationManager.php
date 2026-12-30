<?php

namespace App\Filament\Resources\InquiryResource\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FollowUpsRelationManager extends RelationManager
{
    protected static string $relationship = 'followUps';

    protected static ?string $title = 'Follow-up notes';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('note')->required()->maxLength(5000)->rows(4)->columnSpanFull(),
            TextInput::make('next_action')->maxLength(255),
            DateTimePicker::make('next_action_at')->label('Next action on'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Added')->dateTime('j M, g:i a'),
                TextColumn::make('note')->wrap(),
                TextColumn::make('next_action')->placeholder('-'),
                TextColumn::make('next_action_at')->label('Due')->dateTime('j M, g:i a')->placeholder('-'),
                TextColumn::make('user.name')->label('By'),
            ])
            ->headerActions([
                CreateAction::make()->mutateDataUsing(fn (array $data) => [...$data, 'user_id' => auth()->id()]),
            ])
            ->recordActions([EditAction::make()]);
    }

    public function isReadOnly(): bool
    {
        return false;
    }
}
