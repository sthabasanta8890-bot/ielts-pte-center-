<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Password;

/**
 * Accounts are deactivated rather than deleted, so student and lead history is kept.
 */
class UserResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = [];

    protected static ?string $model = User::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $modelLabel = 'account';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        // Administrators cannot lock themselves out.
        $isSelf = fn (?User $record) => $record?->is(auth()->user()) ?? false;

        return $schema->components([
            TextInput::make('name')->required()->maxLength(100),
            TextInput::make('email')->email()->required()->maxLength(150)->unique(ignoreRecord: true),
            TextInput::make('phone')->tel()->maxLength(30),
            Select::make('role')->options(User::ROLES)->default('student')->required()->disabled($isSelf),
            TextInput::make('password')->password()->revealable()->rule(Password::min(10))
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->helperText('At least 10 characters. Leave empty to keep the current password.'),
            Toggle::make('is_active')->label('Can sign in')->default(true)->disabled($isSelf),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('phone')->searchable()->copyable()->placeholder('—'),
                TextColumn::make('role')->badge()->formatStateUsing(fn (string $state) => User::ROLES[$state] ?? $state),
                IconColumn::make('is_active')->label('Active')->boolean(),
                TextColumn::make('created_at')->label('Signed up')->dateTime('d M Y, g:i A')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([SelectFilter::make('role')->options(User::ROLES)])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
