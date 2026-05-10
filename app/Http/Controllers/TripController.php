<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Route;
use App\Models\TricycleZone;
use App\Services\DistanceService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TripController extends Controller
{
    public function plan(Request $request, DistanceService $distanceService)
    {
        $request->validate([
            'from' => 'required|string',
            'to' => 'required|string',
        ]);

        $from = $this->findDestination($request->from);
        $to = $this->findDestination($request->to);

        if (!$from || !$to) {
            return response()->json([
                'success' => false,
                'message' => 'One or both locations not found. Please try different location names.',
            ], 404);
        }

        // Optional: enhance with external distance matrix
        $distance = $distanceService->getDistance($from, $to);

        // Track user preferences when authenticated
        if (Auth::check()) {
            $user = Auth::user();
            $user->favoriteDestinations()->syncWithoutDetaching([
                $from->id => [
                    'visit_count' => ($user->favoriteDestinations()->find($from->id)->pivot->visit_count ?? 0) + 1,
                    'last_visited_at' => now(),
                ],
                $to->id => [
                    'visit_count' => ($user->favoriteDestinations()->find($to->id)->pivot->visit_count ?? 0) + 1,
                    'last_visited_at' => now(),
                ],
            ]);
        }

        // Find routes that pass through both origin and destination
        $matchingRoutes = Route::whereHas('destinations', function ($query) use ($from) {
            $query->where('destinations.id', $from->id);
        })
        ->whereHas('destinations', function ($query) use ($to) {
            $query->where('destinations.id', $to->id);
        })
        ->with(['destinations' => function ($query) use ($from, $to) {
            $query->whereIn('destinations.id', [$from->id, $to->id])
                  ->orderByPivot('stop_order');
        }])
        ->active()
        ->get();

        // Calculate fare and estimated time for each jeepney route
        $suggestions = $matchingRoutes->map(function ($route) use ($from, $to, $distance) {
            $fromOrder = $route->destinations->firstWhere('id', $from->id)?->pivot->stop_order ?? 0;
            $toOrder = $route->destinations->firstWhere('id', $to->id)?->pivot->stop_order ?? 0;
            
            // Estimate travel time (rough calculation: 2 minutes per stop)
            $stopsBetween = abs($toOrder - $fromOrder);
            $estimatedMinutes = max(10, $stopsBetween * 2);

            // If we have real duration from API, prefer that
            if ($distance && isset($distance['duration_seconds'])) {
                $estimatedMinutes = max(5, (int) round($distance['duration_seconds'] / 60));
            }
            
            return [
                'mode' => 'jeepney',
                'route' => $route,
                'estimated_duration' => $estimatedMinutes,
                'estimated_fare' => $route->base_fare,
                'direction' => $fromOrder < $toOrder ? $route->direction : ($route->direction === 'Eastbound' ? 'Westbound' : 'Eastbound'),
                'vehicle_type' => 'Jeepney / Multicab',
                'distance_meters' => $distance['distance_meters'] ?? null,
            ];
        });

        // Tricycle option(s) based on zone mapping (text-only; no user coordinates required)
        $fromZones = $from->tricycleZones()->active()->get();
        $toZones = $to->tricycleZones()->active()->get();

        // Direct tricycle if both points share a zone
        $sharedZone = $fromZones->first(function (TricycleZone $zone) use ($toZones) {
            return $toZones->contains('id', $zone->id);
        });

        if ($sharedZone) {
            $suggestions->push([
                'mode' => 'tricycle',
                'route' => [
                    'route_number' => 'TRICYCLE',
                    'name' => $sharedZone->name,
                    'description' => $sharedZone->coverage_description,
                ],
                'estimated_duration' => $distance && isset($distance['duration_seconds'])
                    ? max(5, (int) round($distance['duration_seconds'] / 60))
                    : 12,
                'estimated_fare' => $sharedZone->fare_min ?? 0,
                'fare_range' => [
                    'min' => $sharedZone->fare_min,
                    'max' => $sharedZone->fare_max,
                ],
                'direction' => 'Zone-based',
                'vehicle_type' => 'Tricycle',
                'distance_meters' => $distance['distance_meters'] ?? null,
                'transfer_notes' => null,
            ]);
        } else {
            // If not shared, suggest a tricycle-to-terminal transfer (best-effort)
            $transferCandidates = Destination::whereIn('name', [
                    'City Proper',
                    'Integrated Jeepney Terminal',
                    'Ampayon Triangle Terminal',
                ])
                ->active()
                ->get();

            if ($fromZones->isNotEmpty() || $toZones->isNotEmpty()) {
                $suggestions->push([
                    'mode' => 'tricycle',
                    'route' => [
                        'route_number' => 'TRICYCLE+TRANSFER',
                        'name' => 'Tricycle with transfer',
                        'description' => 'Zone-based tricycle ride to a major terminal, then continue via jeepney or another tricycle zone.',
                    ],
                    'estimated_duration' => 15,
                    'estimated_fare' => 20,
                    'fare_range' => [
                        'min' => 20,
                        'max' => 90,
                    ],
                    'direction' => 'Multi-leg',
                    'vehicle_type' => 'Tricycle',
                    'distance_meters' => $distance['distance_meters'] ?? null,
                    'transfer_notes' => $transferCandidates->pluck('name')->take(3)->implode(' / '),
                ]);
            }
        }

        // Add a dynamic taxi option that can go anywhere in the city
        if ($distance && isset($distance['distance_meters'])) {
            $km = $distance['distance_meters'] / 1000;
            $startingFare = 50; // base flag-down
            $perKm = 13.50;
            $additionalFare = max(0, $km) * $perKm;
            $taxiFare = round($startingFare + $additionalFare);

            $estimatedMinutes = isset($distance['duration_seconds'])
                ? max(5, (int) round($distance['duration_seconds'] / 60))
                : 10;

            $suggestions->push([
                'mode' => 'taxi',
                'route' => [
                    'route_number' => 'TAXI',
                    'name' => 'Citywide Metered Taxi (Anywhere in Butuan)',
                    'description' => 'Point-to-point taxi that can take you directly between any two locations in Butuan City.',
                ],
                'estimated_duration' => $estimatedMinutes,
                'estimated_fare' => $taxiFare,
                'direction' => 'Point-to-point',
                'vehicle_type' => 'Taxi',
                'distance_meters' => $distance['distance_meters'],
            ]);
        }

        return response()->json([
            'success' => true,
            'from' => $from,
            'to' => $to,
            'distance' => $distance,
            'suggestions' => $suggestions,
        ]);
    }

    public function autocomplete(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $destinations = Destination::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->active()
            ->limit(10)
            ->get()
            ->map(function ($destination) {
                return [
                    'id' => $destination->id,
                    'name' => $destination->name,
                    'type' => $destination->type,
                    'routes' => $destination->routes->pluck('route_number')->toArray(),
                ];
            });

        return response()->json($destinations);
    }

    private function findDestination($input)
    {
        // Try exact match first
        $destination = Destination::where('name', $input)
            ->orWhere('slug', Str::slug($input))
            ->active()
            ->first();

        if ($destination) {
            return $destination;
        }

        // Try partial match
        $destination = Destination::where('name', 'like', "%{$input}%")
            ->active()
            ->first();

        return $destination;
    }
}

