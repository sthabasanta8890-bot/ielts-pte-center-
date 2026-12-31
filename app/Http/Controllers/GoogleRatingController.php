<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Live rating and review count from Google (Places API).
 *
 * Google's terms do not allow the result to be stored or cached, so it is fetched each time.
 * Only the NUMBER OF CALLS is counted, to stop the bill growing: see GOOGLE_PLACES_DAILY_LIMIT.
 * Any problem returns an empty answer, and the page keeps showing its normal text.
 */
class GoogleRatingController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $config = config('services.google_places');

        if (! $config['key'] || ! $config['place_id'] || ! $this->withinDailyLimit((int) $config['daily_limit'])) {
            return $this->answer([]);
        }

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'X-Goog-Api-Key' => $config['key'],
                    'X-Goog-FieldMask' => 'rating,userRatingCount,googleMapsUri',
                ])
                ->get('https://places.googleapis.com/v1/places/'.rawurlencode($config['place_id']))
                ->throw();
        } catch (Throwable $e) {
            report($e);

            return $this->answer([]);
        }

        if (! is_numeric($response->json('rating'))) {
            return $this->answer([]);
        }

        return $this->answer([
            'rating' => round((float) $response->json('rating'), 1),
            'count' => (int) $response->json('userRatingCount'),
            'url' => (string) $response->json('googleMapsUri'),
        ]);
    }

    private function withinDailyLimit(int $limit): bool
    {
        $key = 'google-rating-calls:'.now()->toDateString();
        Cache::add($key, 0, now()->addDays(2));

        return Cache::increment($key) <= $limit;
    }

    private function answer(array $data): JsonResponse
    {
        return response()->json((object) $data)->header('Cache-Control', 'no-store');
    }
}
