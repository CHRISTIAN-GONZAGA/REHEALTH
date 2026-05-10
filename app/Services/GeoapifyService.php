<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GeoapifyService
{
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = (string) config('pinpoint.api_keys.geoapify', '');
    }

    public function isEnabled(): bool
    {
        return !empty($this->apiKey);
    }

    /**
     * Proxy to Geoapify autocomplete API.
     */
    public function autocomplete(string $text, int $limit = 5): ?array
    {
        if (!$this->isEnabled()) {
            return null;
        }

        $cacheKey = "geoapify_autocomplete_{$limit}_" . md5($text);

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($text, $limit) {
            $response = Http::get('https://api.geoapify.com/v1/geocode/autocomplete', [
                'text' => $text,
                'limit' => $limit,
                'apiKey' => $this->apiKey,
            ]);

            if (!$response->ok()) {
                return null;
            }

            return $this->sanitizeAutocomplete($response->json());
        });
    }

    /**
     * Proxy to Geoapify forward geocoding API.
     */
    public function geocode(string $text, int $limit = 5): ?array
    {
        if (!$this->isEnabled()) {
            return null;
        }

        $cacheKey = "geoapify_geocode_{$limit}_" . md5($text);

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($text, $limit) {
            $response = Http::get('https://api.geoapify.com/v1/geocode/search', [
                'text' => $text,
                'limit' => $limit,
                'apiKey' => $this->apiKey,
            ]);

            if (!$response->ok()) {
                return null;
            }

            return $this->sanitizeGeocode($response->json());
        });
    }

    /**
     * Proxy to Geoapify reverse geocoding API.
     */
    public function reverse(float $lat, float $lon): ?array
    {
        if (!$this->isEnabled()) {
            return null;
        }

        $lat = round($lat, 5);
        $lon = round($lon, 5);

        $cacheKey = "geoapify_reverse_{$lat}_{$lon}";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($lat, $lon) {
            $response = Http::get('https://api.geoapify.com/v1/geocode/reverse', [
                'lat' => $lat,
                'lon' => $lon,
                'apiKey' => $this->apiKey,
            ]);

            if (!$response->ok()) {
                return null;
            }

            return $this->sanitizeGeocode($response->json());
        });
    }

    /**
     * Proxy to Geoapify routing API for a single-leg route.
     */
    public function route(
        float $fromLat,
        float $fromLon,
        float $toLat,
        float $toLon,
        string $mode = 'drive'
    ): ?array {
        if (!$this->isEnabled()) {
            return null;
        }

        $fromLat = round($fromLat, 5);
        $fromLon = round($fromLon, 5);
        $toLat = round($toLat, 5);
        $toLon = round($toLon, 5);

        $mode = in_array($mode, ['drive', 'walk', 'bicycle'], true) ? $mode : 'drive';

        $cacheKey = sprintf(
            'geoapify_route_%s_%s_%s_%s_%s',
            $mode,
            $fromLat,
            $fromLon,
            $toLat,
            $toLon
        );

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($fromLat, $fromLon, $toLat, $toLon, $mode) {
            $waypoints = sprintf('%F,%F|%F,%F', $fromLat, $fromLon, $toLat, $toLon);

            $response = Http::get('https://api.geoapify.com/v1/routing', [
                'waypoints' => $waypoints,
                'mode' => $mode,
                'apiKey' => $this->apiKey,
            ]);

            if (!$response->ok()) {
                return null;
            }

            return $this->sanitizeRoute($response->json());
        });
    }

    protected function sanitizeAutocomplete(array $raw): array
    {
        $features = $raw['features'] ?? [];

        return collect($features)
            ->map(function ($feature) {
                $props = $feature['properties'] ?? [];

                return [
                    'place_id' => $props['place_id'] ?? null,
                    'name' => $props['formatted'] ?? null,
                    'lat' => $props['lat'] ?? null,
                    'lon' => $props['lon'] ?? null,
                    'city' => $props['city'] ?? null,
                    'country' => $props['country'] ?? null,
                    'postcode' => $props['postcode'] ?? null,
                    'type' => $props['result_type'] ?? null,
                    'source' => 'geoapify',
                ];
            })
            ->filter(fn ($item) => $item['name'] && $item['lat'] !== null && $item['lon'] !== null)
            ->values()
            ->all();
    }

    protected function sanitizeGeocode(array $raw): array
    {
        $features = $raw['features'] ?? [];

        return collect($features)
            ->map(function ($feature) {
                $props = $feature['properties'] ?? [];

                return [
                    'place_id' => $props['place_id'] ?? null,
                    'name' => $props['formatted'] ?? null,
                    'lat' => $props['lat'] ?? null,
                    'lon' => $props['lon'] ?? null,
                    'city' => $props['city'] ?? null,
                    'country' => $props['country'] ?? null,
                    'postcode' => $props['postcode'] ?? null,
                    'type' => $props['result_type'] ?? null,
                    'source' => 'geoapify',
                ];
            })
            ->filter(fn ($item) => $item['name'] && $item['lat'] !== null && $item['lon'] !== null)
            ->values()
            ->all();
    }

    protected function sanitizeRoute(array $raw): ?array
    {
        if (!isset($raw['features'][0]['properties']['legs'][0])) {
            return null;
        }

        $feature = $raw['features'][0];
        $leg = $feature['properties']['legs'][0];

        $distanceMeters = $leg['distance'] ?? null;
        $durationSeconds = $leg['time'] ?? null;

        if ($distanceMeters === null || $durationSeconds === null) {
            return null;
        }

        $distanceKm = $distanceMeters / 1000;
        $durationMinutes = (int) round($durationSeconds / 60);

        $routeGeoJson = null;
        if (isset($feature['geometry']) && is_array($feature['geometry'])) {
            $routeGeoJson = [
                'type' => 'Feature',
                'properties' => [
                    'provider' => 'geoapify',
                ],
                'geometry' => $feature['geometry'],
            ];
        }

        return [
            'distance_meters' => (int) $distanceMeters,
            'distance_text' => number_format($distanceKm, 1) . ' km',
            'duration_seconds' => (int) $durationSeconds,
            'duration_text' => $durationMinutes . ' min',
            'route_geojson' => $routeGeoJson,
        ];
    }
}

