<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\EnrollmentResource\Pages;
use App\Models\Enrollment;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EnrollmentResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = [];

    protected static ?string $model = Enrollment::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Students';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')->label('Student')->relationship('user', 'name', fn (Builder $query) => $query->where('role', 'student'))->searchable()->preload()->required()->unique(ignoreRecord: true, modifyRuleUsing: fn ($rule, $get) => $rule->where('batch_id', $get('batch_id')))->validationMessages(['unique' => 'This student is already in that batch.']),
            Select::make('batch_id')->label('Batch')->relationship('batch', 'name')->searchable()->preload()->required(),
            Select::make('status')->options(Enrollment::STATUSES)->required()->default('active'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Student')->searchable(),
                TextColumn::make('batch.course.title')->label('Course'),
                TextColumn::make('batch.name')->label('Batch'),
                TextColumn::make('status')->badge()->formatStateUsing(fn (string $state) => Enrollment::STATUSES[$state] ?? $state),
                TextColumn::make('created_at')->label('Enrolled')->date(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEnrollments::route('/'),
            'create' => Pages\CreateEnrollment::route('/create'),
            'edit' => Pages\EditEnrollment::route('/{record}/edit'),
        ];
    }
}
