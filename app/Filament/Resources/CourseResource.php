<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\CourseResource\Pages;
use App\Filament\Resources\CourseResource\RelationManagers\ResourcesRelationManager;
use App\Models\Course;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CourseResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = ['teacher'];

    protected static ?string $model = Course::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Website content';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            TextInput::make('slug')->required()->maxLength(255)->alphaDash()->unique(ignoreRecord: true)->helperText('Used in the page address, e.g. ielts-academic'),
            Select::make('type')->options(['ielts' => 'IELTS', 'pte' => 'PTE'])->required()->default('ielts'),
            TextInput::make('mode')->label('Class format')->maxLength(255),
            TextInput::make('duration')->maxLength(255),
            TextInput::make('schedule')->maxLength(255),
            TextInput::make('fee')->maxLength(255),
            TextInput::make('sort')->label('Display order')->numeric()->integer()->minValue(0)->default(0)->required(),
            TagsInput::make('features')->label('What is included (press Enter after each)')->columnSpanFull(),
            Textarea::make('summary')->required()->maxLength(500)->rows(3)->columnSpanFull(),
            MarkdownEditor::make('body')->label('Details')->disableToolbarButtons(['attachFiles'])->columnSpanFull(),
            Toggle::make('is_published')->label('Published')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable(),
                TextColumn::make('type')->formatStateUsing(fn (string $state) => strtoupper($state)),
                TextColumn::make('fee')->placeholder('Ask us'),
                IconColumn::make('is_published')->label('Published')->boolean(),
                TextColumn::make('sort')->label('Order'),
            ])
            ->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [ResourcesRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}
