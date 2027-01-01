<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\TeamMemberResource\Pages;
use App\Models\TeamMember;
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

class TeamMemberResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = [];

    protected static ?string $model = TeamMember::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Website content';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static ?int $navigationSort = 7;

    protected static ?string $modelLabel = 'team member';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('position')->required()->maxLength(255),
            FileUpload::make('photo')->image()->disk('public')->directory('team')->visibility('public')->maxSize(3072)->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),
            TextInput::make('sort')->label('Display order')->numeric()->integer()->minValue(0)->default(0)->required(),
            Textarea::make('bio')->maxLength(600)->rows(3)->columnSpanFull(),
            ...array_map(
                fn (string $field, string $label) => TextInput::make($field)->label($label)->url()->startsWith(['https://', 'http://'])->maxLength(300),
                ['linkedin', 'facebook', 'instagram'],
                ['LinkedIn link', 'Facebook link', 'Instagram link'],
            ),
            Toggle::make('is_published')->label('Published'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('position'),
                IconColumn::make('is_published')->label('Published')->boolean(),
            ])
            ->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTeamMembers::route('/'),
            'create' => Pages\CreateTeamMember::route('/create'),
            'edit' => Pages\EditTeamMember::route('/{record}/edit'),
        ];
    }
}
