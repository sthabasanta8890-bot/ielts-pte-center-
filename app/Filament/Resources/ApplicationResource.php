<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\ApplicationResource\Pages;
use App\Filament\Resources\ApplicationResource\RelationManagers\DocumentsRelationManager;
use App\Models\Application;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ApplicationResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = ['counselor'];

    protected static ?string $model = Application::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Students';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')->label('Student')->relationship('user', 'name', fn (Builder $query) => $query->where('role', 'student'))->searchable()->preload()->required(),
            Select::make('destination_id')->label('Destination')->relationship('destination', 'name')->searchable()->preload(),
            TextInput::make('institution')->maxLength(255),
            TextInput::make('program')->maxLength(255),
            Select::make('stage')->options(Application::STAGES)->required()->default('inquiry'),
            Select::make('counselor_id')->label('Counselor')->relationship('counselor', 'name', fn (Builder $query) => $query->whereIn('role', ['admin', 'counselor'])->where('is_active', true))->searchable()->preload(),
            Textarea::make('academic_details')->maxLength(5000)->rows(3)->columnSpanFull(),
            Textarea::make('student_note')->label('Note shown to the student')->maxLength(5000)->rows(3)->columnSpanFull(),
            Textarea::make('internal_notes')->label('Internal notes (staff only)')->maxLength(5000)->rows(3)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Student')->searchable(),
                TextColumn::make('destination.name')->label('Destination'),
                TextColumn::make('institution'),
                TextColumn::make('stage')->badge()->formatStateUsing(fn (string $state) => Application::STAGES[$state] ?? $state),
                TextColumn::make('counselor.name')->label('Counselor'),
                TextColumn::make('updated_at')->since(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('stage')->options(Application::STAGES),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [DocumentsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApplications::route('/'),
            'create' => Pages\CreateApplication::route('/create'),
            'edit' => Pages\EditApplication::route('/{record}/edit'),
        ];
    }
}
