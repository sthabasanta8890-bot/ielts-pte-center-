<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\RestrictsByRole;
use App\Models\Setting;
use App\Support\Site;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;

class AboutPage extends Page implements HasSchemas
{
    use InteractsWithSchemas, RestrictsByRole;

    protected static array $roles = [];

    protected static string|\UnitEnum|null $navigationGroup = 'Website content';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-information-circle';

    protected static ?string $title = 'About page';

    protected string $view = 'filament.pages.site-settings';

    /** @var array<string, mixed> */
    public array $data = [];

    public function mount(): void
    {
        $site = app(Site::class);

        $this->form->fill(collect(config('about'))->keys()->mapWithKeys(fn (string $key) => [
            $key => $key === 'about_logos' ? json_decode($site->get($key) ?: '[]', true) : ($site->get($key) ?: null),
        ])->all());
    }

    public function form(Schema $schema): Schema
    {
        $photo = fn (string $name, string $label) => FileUpload::make($name)->label($label)->image()->disk('public')->directory('about')->visibility('public')->maxSize(2048)->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']);
        return $schema->statePath('data')->components([
            Section::make('Top of the page')->columns(2)->schema([
                $photo('about_photo_1', 'Photo 1 (large, top left, wide)'),
                $photo('about_photo_2', 'Photo 2 (small, top right)'),
                $photo('about_photo_3', 'Photo 3 (small, bottom left)'),
                $photo('about_photo_4', 'Photo 4 (large, bottom right)'),
            ]),
            Section::make('Our story')->schema([$photo('about_story_photo', 'Story photo')]),
            Section::make('Trusted & Accredited logos')->description('Up to 6. Only upload logos you have permission to show.')->schema([
                $photo('about_logos', 'Logos')->multiple()->reorderable()->maxFiles(6),
            ]),
        ]);
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => is_array($value) ? json_encode(array_values($value)) : (string) $value]);
        }

        app(Site::class)->forget();

        Notification::make()->title('About page saved')->success()->send();
    }
}
