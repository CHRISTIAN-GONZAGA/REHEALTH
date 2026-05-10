<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Vehicle tracking endpoint (pluggable).
     *
     * If GPS devices exist, this should be backed by WebSockets/MQTT ingestion.
     * For now, we return an empty list and a clear status so clients can degrade gracefully.
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'status' => 'unavailable',
            'vehicles' => [],
        ]);
    }
}

