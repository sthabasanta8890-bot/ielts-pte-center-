<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PostResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = [];

    protected static ?string $model = Post::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Website content';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'blog post';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            TextInput::make('slug')->required()->maxLength(255)->alphaDash()->unique(ignoreRecord: true)->helperText('Used in the page address, e.g. ielts-academic'),
            DateTimePicker::make('published_at')->label('Publish on (empty = draft)')->seconds(false),
            FileUpload::make('image')->image()->disk('public')->directory('posts')->visibility('public')->maxSize(3072)->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),
            Textarea::make('excerpt')->required()->maxLength(500)->rows(3)->columnSpanFull(),
            MarkdownEditor::make('body')->required()->disableToolbarButtons(['attachFiles'])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable(),
                TextColumn::make('published_at')->label('Published')->date()->placeholder('Draft')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
