<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Route;
use Illuminate\Http\Response;

class BrochureController extends Controller
{
    public function route(string $routeNumber): Response
    {
        $route = Route::where('route_number', $routeNumber)
            ->with('destinations')
            ->firstOrFail();

        return response()
            ->view('brochures.route', [
                'route' => $route,
            ]);
    }

    public function destination(string $slug): Response
    {
        $destination = Destination::where('slug', $slug)
            ->with('routes')
            ->active()
            ->firstOrFail();

        return response()
            ->view('brochures.destination', [
                'destination' => $destination,
            ]);
    }
}

