<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\BatchResource\Pages;
use App\Models\Batch;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BatchResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = ['teacher'];

    protected static ?string $model = Batch::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Students';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('course_id')->label('Course')->relationship('course', 'title')->searchable()->preload()->required(),
            TextInput::make('name')->label('Batch name')->required()->maxLength(255),
            Select::make('teacher_id')->label('Teacher')->relationship('teacher', 'name', fn (Builder $query) => $query->whereIn('role', ['admin', 'teacher'])->where('is_active', true))->searchable()->preload(),
            DatePicker::make('starts_on'),
            TextInput::make('schedule')->maxLength(255),
            TextInput::make('capacity')->numeric()->integer()->minValue(1),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('course.title')->label('Course'),
                TextColumn::make('name')->searchable(),
                TextColumn::make('teacher.name')->label('Teacher'),
                TextColumn::make('starts_on')->date(),
                TextColumn::make('schedule'),
                TextColumn::make('enrollments_count')->label('Students')->counts('enrollments'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBatches::route('/'),
            'create' => Pages\CreateBatch::route('/create'),
            'edit' => Pages\EditBatch::route('/{record}/edit'),
        ];
    }
}
