<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\RestrictsByRole;
use App\Models\Setting;
use App\Support\Site;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;

class SiteSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas, RestrictsByRole;

    protected static array $roles = [];

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected string $view = 'filament.pages.site-settings';

    /** @var array<string, mixed> */
    public array $data = [];

    public function mount(): void
    {
        $site = app(Site::class);

        $this->form->fill(collect(config('site.defaults'))->keys()->mapWithKeys(fn (string $key) => [$key => $site->get($key) ?: null])->all());
    }

    public function form(Schema $schema): Schema
    {
        $link = fn (string $name, string $label) => TextInput::make($name)->label($label)->url()->startsWith(['https://', 'http://'])->maxLength(300);

        $stats = [];
        foreach (range(1, 4) as $i) {
            $stats[] = TextInput::make("stat_{$i}_value")->label("Highlight $i")->maxLength(30)->required();
            $stats[] = TextInput::make("stat_{$i}_label")->label("Highlight $i description")->maxLength(40)->required();
        }

        return $schema->statePath('data')->components([
            Section::make('Contact details')->columns(2)->schema([
                TextInput::make('name')->label('Business name')->required()->maxLength(80),
                TextInput::make('phone')->required()->maxLength(30),
                TextInput::make('email')->email()->required()->maxLength(150),
                TextInput::make('address')->required()->maxLength(150),
                TextInput::make('hours')->label('Opening hours')->maxLength(100),
                TextInput::make('whatsapp')->label('WhatsApp number with country code, digits only')->regex('/^\d{8,15}$/'),
                TextInput::make('map_query')->label('Map search text')->required()->maxLength(150),
            ]),
            Section::make('Links')->columns(2)->schema([
                $link('facebook', 'Facebook'), $link('youtube', 'YouTube'), $link('instagram', 'Instagram'), $link('linkedin', 'LinkedIn'), $link('video_url', 'Intro video'),
            ]),
            Section::make('Home page')->description('Only publish numbers and ratings you can prove.')->columns(2)->schema([
                FileUpload::make('hero_image')->label('Main picture')->image()->disk('public')->directory('site')->visibility('public')->maxSize(4096)->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->columnSpanFull(),
                ...$stats,
            ]),
        ]);
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        app(Site::class)->forget();

        Notification::make()->title('Settings saved')->success()->send();
    }
}
