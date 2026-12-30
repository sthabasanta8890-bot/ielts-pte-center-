<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class Site
{
    /** @var array<string, string>|null */
    private ?array $values = null;

    public function get(string $key): string
    {
        $this->values ??= Setting::query()->pluck('value', 'key')->map(fn ($v) => (string) $v)->all();

        return $this->values[$key] ?? (string) config("site.defaults.$key", '');
    }

    public function forget(): void
    {
        $this->values = null;
    }

    public function telLink(): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', $this->get('phone'));
    }

    public function whatsappLink(): ?string
    {
        $number = preg_replace('/\D/', '', $this->get('whatsapp'));

        return $number ? "https://wa.me/$number" : null;
    }

    /** Only http(s) links entered by staff are ever rendered. */
    public function url(string $key): ?string
    {
        $value = trim($this->get($key));

        return preg_match('#^https?://#i', $value) ? $value : null;
    }

    public function heroImage(): string
    {
        $custom = $this->get('hero_image');

        return $custom ? Storage::disk('public')->url($custom) : asset('images/hero.jpg');
    }
}
