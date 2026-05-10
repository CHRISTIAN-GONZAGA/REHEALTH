<?php

namespace App\Services;

use App\Models\Destination;
use Throwable;
use Illuminate\Support\Facades\Http;

class DistanceService
{
    /**
     * Get distance and duration between two destinations.
     *
     * Primary source: Geoapify Routing API (free tier friendly).
     * Fallback: simple heuristic if API key is missing or request fails.
     */
    public function getDistance(Destination $from, Destination $to): ?array
    {
        $apiKey = config('pinpoint.api_keys.geoapify');

        if ($apiKey) {
            $geoapify = $this->fromGeoapify($from, $to, $apiKey);
            if ($geoapify) {
                return $geoapify;
            }
        }

        // Fallback to heuristic estimation if Geoapify is not configured or fails
        return $this->heuristicDistance($from, $to);
    }

    private function fromGeoapify(Destination $from, Destination $to, string $apiKey): ?array
    {
        try {
            // Geoapify routing is most reliable with explicit coordinates.
            // Resolve destination names to coordinates first, then request routing.
            $fromCoords = $this->resolveCoordinates($from, $apiKey);
            $toCoords = $this->resolveCoordinates($to, $apiKey);

            if (!$fromCoords || !$toCoords) {
                return null;
            }

            $waypoints = sprintf(
                '%F,%F|%F,%F',
                $fromCoords['lat'],
                $fromCoords['lon'],
                $toCoords['lat'],
                $toCoords['lon']
            );

            $response = Http::get('https://api.geoapify.com/v1/routing', [
                'waypoints' => $waypoints,
                'mode' => 'drive',
                'apiKey' => $apiKey,
            ]);

            if (!$response->ok()) {
                return null;
            }

            $data = $response->json();

            if (!isset($data['features'][0]['properties']['legs'][0])) {
                return null;
            }

            $feature = $data['features'][0];
            $leg = $feature['properties']['legs'][0];

            $distanceMeters = $leg['distance'] ?? null; // meters
            $durationSeconds = $leg['time'] ?? null; // seconds

            if ($distanceMeters === null || $durationSeconds === null) {
                return null;
            }

            $distanceKm = $distanceMeters / 1000;
            $durationMinutes = (int) round($durationSeconds / 60);

            // GeoJSON linestring geometry (provider-derived, not user-input coordinates)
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
        } catch (Throwable) {
            // Network/SSL errors should never break trip planning.
            return null;
        }
    }

    private function resolveCoordinates(Destination $destination, string $apiKey): ?array
    {
        if (!empty($destination->latitude) && !empty($destination->longitude)) {
            return [
                'lat' => (float) $destination->latitude,
                'lon' => (float) $destination->longitude,
            ];
        }

        $query = $destination->name . ', Butuan City, Philippines';
        $response = Http::get('https://api.geoapify.com/v1/geocode/search', [
            'text' => $query,
            'limit' => 1,
            'apiKey' => $apiKey,
        ]);

        if (!$response->ok()) {
            return null;
        }

        $json = $response->json();
        $props = $json['features'][0]['properties'] ?? null;
        if (!$props || !isset($props['lat'], $props['lon'])) {
            return null;
        }

        return [
            'lat' => (float) $props['lat'],
            'lon' => (float) $props['lon'],
        ];
    }

    private function heuristicDistance(Destination $from, Destination $to): array
    {
        // If origin and destination are the same, treat as minimal distance.
        if ($from->id === $to->id) {
            return [
                'distance_meters' => 300,
                'distance_text' => '0.3 km (estimated)',
                'duration_seconds' => 240,
                'duration_text' => '4 min (estimated)',
            ];
        }

        // Basic heuristic: treat trips within Butuan as 2–8 km.
        // You can refine this later with per-destination rules if needed.
        $baseKm = 2.5;

        // Slightly increase distance the less similar the names are.
        $similarity = 0;
        similar_text(mb_strtolower($from->name), mb_strtolower($to->name), $similarity);
        $similarityRatio = $similarity / 100; // 0–1

        // Less similar names → likely farther apart.
        $scale = 1.0 + (1.5 * (1 - min(1, max(0, $similarityRatio))));
        $estimatedKm = max(2.0, min(8.0, $baseKm * $scale));

        $distanceMeters = (int) round($estimatedKm * 1000);

        // Assume average jeepney speed ~18 km/h including stops.
        $speedMetersPerSec = 18_000 / 3600;
        $durationSeconds = (int) max(300, round($distanceMeters / $speedMetersPerSec));

        $durationMinutes = (int) round($durationSeconds / 60);

        return [
            'distance_meters' => $distanceMeters,
            'distance_text' => number_format($estimatedKm, 1) . ' km (estimated)',
            'duration_seconds' => $durationSeconds,
            'duration_text' => $durationMinutes . ' min (estimated)',
        ];
    }
}


