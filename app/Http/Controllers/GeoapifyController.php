<?php

namespace App\Http\Controllers;

use App\Services\GeoapifyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeoapifyController extends Controller
{
    public function autocomplete(Request $request, GeoapifyService $geoapify): JsonResponse
    {
        $data = $request->validate([
            'text' => 'required|string|min:2|max:200',
            'limit' => 'nullable|integer|min:1|max:15',
        ]);

        if (!$geoapify->isEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Geoapify is not configured on the server.',
            ], 503);
        }

        $limit = $data['limit'] ?? 8;
        $results = $geoapify->autocomplete($data['text'], $limit);

        return response()->json([
            'success' => true,
            'results' => $results ?? [],
        ]);
    }

    public function geocode(Request $request, GeoapifyService $geoapify): JsonResponse
    {
        $data = $request->validate([
            'text' => 'required|string|min:2|max:200',
            'limit' => 'nullable|integer|min:1|max:15',
        ]);

        if (!$geoapify->isEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Geoapify is not configured on the server.',
            ], 503);
        }

        $limit = $data['limit'] ?? 5;
        $results = $geoapify->geocode($data['text'], $limit);

        return response()->json([
            'success' => true,
            'results' => $results ?? [],
        ]);
    }

    public function reverse(Request $request, GeoapifyService $geoapify): JsonResponse
    {
        $data = $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lon' => 'required|numeric|between:-180,180',
        ]);

        if (!$geoapify->isEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Geoapify is not configured on the server.',
            ], 503);
        }

        $results = $geoapify->reverse((float) $data['lat'], (float) $data['lon']);

        return response()->json([
            'success' => true,
            'results' => $results ?? [],
        ]);
    }

    public function route(Request $request, GeoapifyService $geoapify): JsonResponse
    {
        $request->merge([
            'fromLat' => $request->input('fromLat', $request->input('from_lat')),
            'fromLon' => $request->input('fromLon', $request->input('from_lon')),
            'toLat' => $request->input('toLat', $request->input('to_lat')),
            'toLon' => $request->input('toLon', $request->input('to_lon')),
        ]);

        $data = $request->validate([
            'fromLat' => 'required|numeric|between:-90,90',
            'fromLon' => 'required|numeric|between:-180,180',
            'toLat' => 'required|numeric|between:-90,90',
            'toLon' => 'required|numeric|between:-180,180',
            'mode' => 'nullable|string|in:drive,walk,bicycle',
        ]);

        if (!$geoapify->isEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Geoapify is not configured on the server.',
            ], 503);
        }

        $mode = $data['mode'] ?? 'drive';

        $route = $geoapify->route(
            (float) $data['fromLat'],
            (float) $data['fromLon'],
            (float) $data['toLat'],
            (float) $data['toLon'],
            $mode,
        );

        if (!$route) {
            return response()->json([
                'success' => false,
                'message' => 'No route found for the given coordinates.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'route' => $route,
        ]);
    }
}

