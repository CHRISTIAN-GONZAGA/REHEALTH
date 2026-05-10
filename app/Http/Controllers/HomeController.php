<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $popularDestinations = Destination::popular()
            ->active()
            ->with('routes')
            ->get();

        $frequentDestinations = null;

        if (Auth::check()) {
            $frequentDestinations = Auth::user()
                ->favoriteDestinations()
                ->with('routes')
                ->orderByDesc('pivot_visit_count')
                ->orderByDesc('pivot_last_visited_at')
                ->limit(6)
                ->get();
        }

        return view('home', compact('popularDestinations', 'frequentDestinations'));
    }

    public function splash()
    {
        return view('splash');
    }
}

