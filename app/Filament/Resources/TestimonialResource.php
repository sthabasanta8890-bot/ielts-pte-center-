<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = [];

    protected static ?string $model = Testimonial::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Website content';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'success story';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Student name')->required()->maxLength(255),
            TextInput::make('detail')->label('Short detail, e.g. destination')->maxLength(255),
            Textarea::make('quote')->required()->maxLength(600)->rows(3)->columnSpanFull(),
            FileUpload::make('photo')->image()->disk('public')->directory('stories')->visibility('public')->maxSize(3072)->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),
            TextInput::make('sort')->label('Display order')->numeric()->integer()->minValue(0)->default(0)->required(),
            Toggle::make('has_consent')->label('The student has given permission to publish this')->live(),
            Toggle::make('is_published')->label('Published')->disabled(fn ($get) => ! $get('has_consent')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('detail'),
                IconColumn::make('has_consent')->label('Permission')->boolean(),
                IconColumn::make('is_published')->label('Published')->boolean(),
            ])
            ->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
