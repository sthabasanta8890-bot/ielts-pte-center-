<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RestrictsByRole;
use App\Filament\Resources\InquiryResource\Pages;
use App\Filament\Resources\InquiryResource\RelationManagers\FollowUpsRelationManager;
use App\Models\Inquiry;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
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

class InquiryResource extends Resource
{
    use RestrictsByRole;

    protected static array $roles = ['counselor'];

    protected static ?string $model = Inquiry::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Leads';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-inbox';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(100),
            TextInput::make('phone')->required()->maxLength(30)->tel(),
            TextInput::make('email')->maxLength(150)->email(),
            Select::make('type')->options(Inquiry::TYPES)->required()->default('general'),
            TextInput::make('interest')->maxLength(150),
            DatePicker::make('preferred_date'),
            TextInput::make('preferred_time')->maxLength(40),
            Select::make('status')->options(Inquiry::STATUSES)->required()->default('new'),
            Select::make('assigned_to')->label('Counselor')->relationship('counselor', 'name', fn (Builder $query) => $query->whereIn('role', ['admin', 'counselor'])->where('is_active', true))->searchable()->preload(),
            DateTimePicker::make('consented_at')->label('Consent to contact given at')->required()->default(now()),
            Textarea::make('message')->maxLength(5000)->rows(3)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Received')->dateTime('j M, g:i a')->sortable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('phone')->searchable(),
                TextColumn::make('interest')->limit(30),
                TextColumn::make('type')->badge()->formatStateUsing(fn (string $state) => Inquiry::TYPES[$state] ?? $state),
                TextColumn::make('status')->badge()->formatStateUsing(fn (string $state) => Inquiry::STATUSES[$state] ?? $state),
                TextColumn::make('counselor.name')->label('Counselor')->placeholder('Unassigned'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options(Inquiry::STATUSES),
                SelectFilter::make('type')->options(Inquiry::TYPES),
                SelectFilter::make('assigned_to')->label('Counselor')->relationship('counselor', 'name'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [FollowUpsRelationManager::class];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Inquiry::where('status', 'new')->count() ?: null;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInquiries::route('/'),
            'create' => Pages\CreateInquiry::route('/create'),
            'edit' => Pages\EditInquiry::route('/{record}/edit'),
        ];
    }
}
