<?php

namespace App\Http\Controllers;

use App\Services\ItineraryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

class ItineraryController extends Controller
{
    public function generate(Request $request, ItineraryService $itineraryService): JsonResponse
    {
        $data = $request->validate([
            'prompt' => 'nullable|string|max:1000',
            'budget' => 'nullable|numeric|min:0',
            'days' => 'nullable|integer|min:1|max:7',
            'preferred_transport' => 'nullable|string|max:50',
            'travel_style' => 'nullable|string|max:50',
            'group_type' => 'nullable|string|max:50',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'must_visit' => 'nullable|array',
            'must_visit.*' => 'string|max:150',
        ]);

        $result = $itineraryService->generate($data);
        if (!($result['success'] ?? false)) {
            return response()->json($result, 422);
        }
        return response()->json($result);
    }

    public function printable(Request $request, ItineraryService $itineraryService): Response
    {
        $data = $request->validate([
            'prompt' => 'nullable|string|max:1000',
            'budget' => 'nullable|numeric|min:0',
            'days' => 'nullable|integer|min:1|max:7',
            'preferred_transport' => 'nullable|string|max:50',
            'travel_style' => 'nullable|string|max:50',
            'group_type' => 'nullable|string|max:50',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'must_visit' => 'nullable|array',
            'must_visit.*' => 'string|max:150',
        ]);

        $result = $itineraryService->generate($data);
        if (!($result['success'] ?? false)) {
            abort(422, $result['message'] ?? 'Unable to generate itinerary.');
        }

        return response()
            ->view('itinerary.print', ['itinerary' => $result['itinerary']])
            ->header('Content-Type', 'text/html; charset=UTF-8');
    }
}
