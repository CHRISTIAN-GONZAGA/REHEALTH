<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::active()->orderBy('route_number')->get();
        return view('routes.index', compact('routes'));
    }

    public function show($routeNumber)
    {
        $route = Route::where('route_number', $routeNumber)->with('destinations')->firstOrFail();
        return view('routes.show', compact('route'));
    }
}

