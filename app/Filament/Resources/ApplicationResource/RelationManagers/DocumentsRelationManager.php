<?php

namespace App\Filament\Resources\ApplicationResource\RelationManagers;

use App\Models\Document;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'documents';

    protected static ?string $title = 'Documents';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            Select::make('status')->options(Document::STATUSES)->required()->default('received'),
            FileUpload::make('path')->label('File')->disk('local')->directory('documents')->visibility('private')->required()->maxSize(10240)->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'audio/mpeg', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']),
            Toggle::make('visible_to_student')->label('Student can download this'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('status')->badge()->formatStateUsing(fn (string $state) => Document::STATUSES[$state] ?? $state),
                IconColumn::make('visible_to_student')->label('Visible to student')->boolean(),
                TextColumn::make('created_at')->label('Added')->date(),
                TextColumn::make('download')->state('Download')->url(fn (Document $record) => route('document.download', $record))->color('primary'),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public function isReadOnly(): bool
    {
        return false;
    }
}
