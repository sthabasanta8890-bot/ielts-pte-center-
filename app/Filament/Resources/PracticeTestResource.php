<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\PracticeTestResource\Pages;
use App\Filament\Resources\PracticeTestResource\RelationManagers\QuestionsRelationManager;
use App\Models\PracticeTest;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PracticeTestResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = ['teacher'];

    protected static ?string $model = PracticeTest::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Practice tests';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $modelLabel = 'practice test';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            Select::make('type')->options(['ielts' => 'IELTS', 'pte' => 'PTE'])->required()->default('ielts'),
            Select::make('section')->options(PracticeTest::SECTIONS)->required()->default('reading'),
            TextInput::make('duration_minutes')->numeric()->integer()->minValue(1)->maxValue(240)->default(20)->required(),
            Toggle::make('is_published')->label('Visible to students'),
            Textarea::make('instructions')->maxLength(5000)->rows(3)->columnSpanFull(),
            Textarea::make('passage')->label('Passage or script')->maxLength(20000)->rows(10)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable(),
                TextColumn::make('type')->formatStateUsing(fn (string $state) => strtoupper($state)),
                TextColumn::make('section'),
                TextColumn::make('questions_count')->label('Questions')->counts('questions'),
                TextColumn::make('duration_minutes')->label('Minutes'),
                IconColumn::make('is_published')->label('Visible')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [QuestionsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPracticeTests::route('/'),
            'create' => Pages\CreatePracticeTest::route('/create'),
            'edit' => Pages\EditPracticeTest::route('/{record}/edit'),
        ];
    }
}
