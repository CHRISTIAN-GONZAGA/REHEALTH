<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrochureController;
use App\Http\Controllers\GeoapifyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// Splash screen
Route::get('/', [HomeController::class, 'splash'])->name('splash');

// Home
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes
Route::get('/routes', [RouteController::class, 'index'])->name('routes.index');
Route::get('/routes/{routeNumber}', [RouteController::class, 'show'])->name('routes.show');

// Brochures (printable / PDF-ready)
Route::get('/brochure/routes/{routeNumber}', [BrochureController::class, 'route'])->name('brochure.routes.show');
Route::get('/brochure/destinations/{slug}', [BrochureController::class, 'destination'])->name('brochure.destinations.show');

// API Routes
Route::prefix('api')->group(function () {
    Route::post('/trip/plan', [TripController::class, 'plan'])->name('api.trip.plan');
    Route::get('/autocomplete', [TripController::class, 'autocomplete'])->name('api.autocomplete');
    Route::post('/chat', [AiController::class, 'chat'])->name('api.chat');
    Route::post('/itinerary/generate', [ItineraryController::class, 'generate'])->name('api.itinerary.generate');
    Route::post('/itinerary/print', [ItineraryController::class, 'printable'])->name('api.itinerary.print');
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('api.vehicles.index');

    // Geoapify proxy endpoints (no API key exposed to frontend)
    Route::get('/geoapify/autocomplete', [GeoapifyController::class, 'autocomplete'])->name('api.geoapify.autocomplete');
    Route::get('/geoapify/geocode', [GeoapifyController::class, 'geocode'])->name('api.geoapify.geocode');
    Route::get('/geoapify/reverse', [GeoapifyController::class, 'reverse'])->name('api.geoapify.reverse');
    Route::get('/geoapify/route', [GeoapifyController::class, 'route'])->name('api.geoapify.route');
});

// Safety & Complaints
Route::get('/safety', function () {
    return view('safety');
})->name('safety');
