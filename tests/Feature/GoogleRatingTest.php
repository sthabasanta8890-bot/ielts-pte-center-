<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleRatingTest extends TestCase
{
    use RefreshDatabase;

    private function configure(int $limit = 30): void
    {
        config(['services.google_places' => ['key' => 'secret-key', 'place_id' => 'PLACE123', 'daily_limit' => $limit]]);
    }

    public function test_nothing_is_requested_until_it_is_set_up(): void
    {
        config(['services.google_places' => ['key' => null, 'place_id' => null, 'daily_limit' => 30]]);
        Http::fake();

        $this->get('/google-rating')->assertOk()->assertExactJson([]);
        Http::assertNothingSent();
    }

    public function test_returns_live_rating_without_exposing_the_key(): void
    {
        $this->configure();
        Http::fake(['places.googleapis.com/*' => Http::response(['rating' => 4.66, 'userRatingCount' => 123, 'googleMapsUri' => 'https://maps.google.com/?cid=1'])]);

        $this->get('/google-rating')->assertOk()->assertExactJson(['rating' => 4.7, 'count' => 123, 'url' => 'https://maps.google.com/?cid=1']);
        Http::assertSent(fn ($request) => $request->url() === 'https://places.googleapis.com/v1/places/PLACE123'
            && $request->hasHeader('X-Goog-Api-Key', 'secret-key'));
        $this->get('/')->assertOk()->assertDontSee('secret-key');
    }

    public function test_daily_limit_and_google_errors_give_an_empty_answer(): void
    {
        $this->configure(limit: 1);
        Http::fake(['places.googleapis.com/*' => Http::response([], 403)]);

        $this->get('/google-rating')->assertOk()->assertExactJson([]);
        $this->get('/google-rating')->assertOk()->assertExactJson([]);
        Http::assertSentCount(1);
    }
}
