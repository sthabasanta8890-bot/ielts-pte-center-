<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\AppointmentResource\Pages;
use App\Models\Appointment;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AppointmentResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = ['counselor'];

    protected static ?string $model = Appointment::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Leads';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(100),
            TextInput::make('phone')->required()->maxLength(30)->tel(),
            Select::make('inquiry_id')->label('Related inquiry')->relationship('inquiry', 'name')->searchable()->preload(),
            DateTimePicker::make('scheduled_at')->label('Date and time')->required()->seconds(false),
            Select::make('counselor_id')->label('Counselor')->relationship('counselor', 'name', fn (Builder $query) => $query->whereIn('role', ['admin', 'counselor'])->where('is_active', true))->searchable()->preload(),
            Select::make('status')->options(Appointment::STATUSES)->required()->default('scheduled'),
            Textarea::make('notes')->maxLength(5000)->rows(3)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('scheduled_at')->label('When')->dateTime('D j M, g:i a')->sortable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('phone'),
                TextColumn::make('counselor.name')->label('Counselor'),
                TextColumn::make('status')->badge()->formatStateUsing(fn (string $state) => Appointment::STATUSES[$state] ?? $state),
            ])
            ->defaultSort('scheduled_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options(Appointment::STATUSES),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}
