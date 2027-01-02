<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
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
            Section::make('Visa success (optional)')->description('Leave empty if this story is only about a test score.')->columns(2)->columnSpanFull()->schema([
                    TextInput::make('detail')->label('Result badge, e.g. UK Student Visa')->maxLength(60),
                    TextInput::make('destination')->label('Destination, e.g. United Kingdom')->maxLength(60),
            ]),
            Section::make('IELTS / PTE achievement (optional)')->description('Leave empty if this story is only about a visa.')->columns(2)->columnSpanFull()->schema([
                    Select::make('test_type')->label('Test')->options(['IELTS' => 'IELTS', 'PTE' => 'PTE'])->live()->requiredWith(['overall', 'listening', 'reading', 'writing', 'speaking']),
                    ...array_map(
                        fn (string $field) => TextInput::make($field)->label($field === 'overall' ? 'Overall score' : ucfirst($field).' score')
                            ->numeric()
                            ->minValue(fn ($get) => $get('test_type') === 'PTE' ? 10 : 0)
                            ->maxValue(fn ($get) => $get('test_type') === 'PTE' ? 90 : 9)
                            ->step(fn ($get) => $get('test_type') === 'PTE' ? 1 : 0.5),
                        ['overall', 'listening', 'reading', 'writing', 'speaking'],
                    ),
            ]),
            Textarea::make('quote')->label('Short quote, in the student’s own words')->helperText('Keep it to about 80 characters so it all fits on the card.')->required()->maxLength(300)->rows(3)->columnSpanFull(),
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
