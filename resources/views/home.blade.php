@extends('layouts.app')

@section('title', 'PinPoint – Cinematic Trip Planner')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 lg:py-16 space-y-10">
    <!-- Cinematic hero / command center -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 items-stretch">
        <!-- Live map / holographic overview -->
        <div class="relative rounded-3xl overflow-hidden border border-cyan-400/30 bg-gradient-to-b from-white/5 via-white/3 to-white/5 backdrop-blur-2xl shadow-[0_0_40px_rgba(0,168,255,0.45)]">
            <div class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_top,_rgba(0,168,255,0.5),_transparent_55%),radial-gradient(circle_at_bottom,_rgba(15,246,230,0.35),_transparent_60%)] pointer-events-none"></div>
            <div class="absolute inset-0 bg-[linear-gradient(120deg,rgba(255,255,255,0.07)_1px,transparent_1px),linear-gradient(210deg,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[length:90px_90px] mix-blend-soft-light opacity-30 pointer-events-none"></div>

            <header class="relative z-10 flex items-center justify-between px-6 pt-5 pb-3">
                <div>
                    <p class="text-[11px] font-semibold tracking-[0.32em] text-emerald-300/80 uppercase mb-1">Live Butuan Grid</p>
                    <h1 class="text-xl sm:text-2xl font-semibold text-slate-50">Cinematic Jeepney Navigation</h1>
                </div>
                <div class="flex items-center space-x-2 text-[11px] text-slate-200">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-400/15 border border-emerald-300/50">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse mr-1.5"></span>
                        R1–R7 Online
                    </span>
                </div>
            </header>

            <div id="pp-hero-map" class="relative z-10 px-6 pb-6">
                <div class="relative rounded-2xl border border-white/10 bg-black/50 h-72 sm:h-80 lg:h-96 overflow-hidden">
                    <div id="map" class="absolute inset-0"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_10%_20%,rgba(0,168,255,0.22),transparent_55%),radial-gradient(circle_at_80%_80%,rgba(15,246,230,0.16),transparent_60%)] pointer-events-none"></div>

                    <!-- Hero map controls -->
                    <div class="absolute top-3 right-3 z-20 flex flex-col space-y-2">
                        <button
                            type="button"
                            id="pp-map-locate-me"
                            class="px-3 py-1.5 rounded-full bg-slate-900/85 border border-emerald-400/60 text-[11px] font-semibold text-emerald-200 hover:bg-slate-800/95 transition-colors"
                        >
                            Locate me
                        </button>
                        <button
                            type="button"
                            id="pp-map-clear-route"
                            class="px-3 py-1.5 rounded-full bg-slate-900/85 border border-slate-600/70 text-[11px] font-semibold text-slate-200 hover:bg-slate-800/95 transition-colors"
                        >
                            Clear route
                        </button>
                    </div>

                    <!-- Mini HUD -->
                    <div class="absolute left-4 bottom-4 flex flex-col space-y-1 text-[11px] text-slate-200">
                        <div class="inline-flex items-center px-2.5 py-1 rounded-full bg-black/60 border border-white/15">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 mr-1.5"></span>
                            Traffic · Stable
                        </div>
                        <div class="inline-flex items-center px-2.5 py-1 rounded-full bg-black/60 border border-white/10">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-300 mr-1.5"></span>
                            PUJ Density · Moderate
                        </div>
                        <div class="inline-flex items-center px-2.5 py-1 rounded-full bg-black/60 border border-cyan-400/30">
                            <span class="mr-1.5">🚐</span>
                            Multicab · Route spine
                        </div>
                        <div class="inline-flex items-center px-2.5 py-1 rounded-full bg-black/60 border border-amber-400/30">
                            <span class="mr-1.5">🚕</span>
                            Taxi · Express route
                        </div>
                        <div class="inline-flex items-center px-2.5 py-1 rounded-full bg-black/60 border border-fuchsia-400/30">
                            <span class="mr-1.5">🛺</span>
                            Tricycle · Local feeder
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trip planner command panel -->
        <div class="relative">
            <div class="absolute -inset-0.5 rounded-3xl bg-gradient-to-tr from-cyan-400/40 via-sky-500/30 to-emerald-400/40 blur-xl opacity-60 pointer-events-none"></div>
            <div class="relative rounded-3xl border border-white/10 bg-black/70 backdrop-blur-2xl shadow-[0_0_30px_rgba(0,0,0,0.8)] px-6 sm:px-7 py-6 sm:py-7 space-y-6">
                <header class="space-y-1">
                    <p class="text-[11px] font-semibold tracking-[0.32em] text-cyan-300/80 uppercase">Trip Planner</p>
                    <h2 class="text-2xl sm:text-3xl font-semibold text-slate-50">
                        Plan a jeepney route
                        <span class="text-cyan-300/80">like a sci‑fi HUD</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1">
                        Type any landmark, terminal, or area in Butuan and PinPoint will magnetically snap you to the best route across R1–R7.
                    </p>
                </header>

                <form id="trip-form" class="space-y-5">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <label for="from" class="block text-xs font-semibold tracking-[0.22em] text-slate-300 uppercase">Location</label>
                            <button
                                type="button"
                                id="pp-use-current-location"
                                class="text-[10px] px-2 py-1 rounded-full border border-cyan-400/50 text-cyan-200 bg-cyan-500/10 hover:bg-cyan-500/20 transition-colors"
                            >
                                Use my current location
                            </button>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-cyan-400/40 to-emerald-400/40 opacity-0 group-focus-within:opacity-100 blur-xl transition-opacity duration-300 pointer-events-none"></div>
                            <div class="relative flex items-center rounded-2xl border border-white/15 bg-white/5 px-3 py-2.5 shadow-[0_0_25px_rgba(15,246,230,0.25)]">
                                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-cyan-500/20 border border-cyan-300/40 mr-2.5">
                                    <span class="w-2.5 h-2.5 rounded-full border-2 border-cyan-300 shadow-[0_0_12px_rgba(15,246,230,0.9)] animate-spin-slow"></span>
                                </div>
                                <input type="text"
                                       id="from"
                                       name="from"
                                       placeholder="e.g., Ampayon Triangle Terminal"
                                       class="w-full bg-transparent border-none outline-none text-sm sm:text-base text-slate-50 placeholder:text-slate-500"
                                       autocomplete="off">
                            </div>
                            <div id="from-suggestions" class="mt-2 hidden bg-slate-900/95 border border-white/10 rounded-2xl shadow-2xl max-h-60 overflow-y-auto backdrop-blur-2xl"></div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="to" class="block text-xs font-semibold tracking-[0.22em] text-slate-300 uppercase">Destination</label>
                        <div class="relative group">
                            <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-sky-500/35 to-indigo-400/35 opacity-0 group-focus-within:opacity-100 blur-xl transition-opacity duration-300 pointer-events-none"></div>
                            <div class="relative flex items-center rounded-2xl border border-white/15 bg-white/5 px-3 py-2.5 shadow-[0_0_25px_rgba(0,168,255,0.25)]">
                                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-sky-500/25 border border-sky-300/40 mr-2.5">
                                    <span class="w-1.5 h-5 rounded-full bg-sky-300 shadow-[0_0_18px_rgba(0,168,255,0.9)]"></span>
                                </div>
                                <input type="text"
                                       id="to"
                                       name="to"
                                       placeholder="e.g., Provincial Capitol"
                                       class="w-full bg-transparent border-none outline-none text-sm sm:text-base text-slate-50 placeholder:text-slate-500"
                                       autocomplete="off">
                            </div>
                            <div id="to-suggestions" class="mt-2 hidden bg-slate-900/95 border border-white/10 rounded-2xl shadow-2xl max-h-60 overflow-y-auto backdrop-blur-2xl"></div>
                        </div>
                    </div>

                    <button type="submit"
                            class="relative w-full overflow-hidden rounded-2xl bg-gradient-to-r from-cyan-400 via-sky-500 to-emerald-400 text-slate-900 font-semibold py-3.5 text-sm sm:text-base shadow-[0_0_35px_rgba(0,168,255,0.8)]">
                        <span class="absolute inset-0 bg-[linear-gradient(120deg,rgba(255,255,255,0.5)_0%,rgba(255,255,255,0)_40%,rgba(255,255,255,0)_60%,rgba(255,255,255,0.7)_100%)] opacity-0 hover:opacity-100 transition-opacity duration-500 translate-x-[-40%] hover:translate-x-[40%]"></span>
                        <span class="relative flex items-center justify-center space-x-2">
                            <span>Plot Cinematic Route</span>
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-900 shadow-[0_0_14px_rgba(15,246,230,0.8)] animate-pulse"></span>
                        </span>
                    </button>
                </form>

                <!-- Quick status chips -->
                <div class="flex flex-wrap gap-2 mt-3 text-[11px] text-slate-300">
                    <span class="px-2.5 py-1 rounded-full bg-slate-900/70 border border-slate-700/70">Text-only locations · No GPS required</span>
                    <span class="px-2.5 py-1 rounded-full bg-slate-900/70 border border-slate-700/70">Smart R1–R7 route engine</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Route Suggestions -->
    <section id="route-suggestions" class="hidden space-y-4">
        <header class="flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.32em] text-emerald-300/80 uppercase mb-1">Results</p>
                <h3 class="text-xl sm:text-2xl font-semibold text-slate-50">Suggested jeepney routes</h3>
            </div>
        </header>
        <div id="suggestions-container" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
    </section>

    @if(isset($frequentDestinations) && $frequentDestinations && $frequentDestinations->count())
    <!-- Frequent Destinations (per user) -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.32em] text-emerald-300/80 uppercase mb-1">For You</p>
                <h3 class="text-xl sm:text-2xl font-semibold text-slate-50">Your frequent destinations</h3>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Based on your recent trips planned with PinPoint.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($frequentDestinations as $destination)
                <article class="pp-destination-card cursor-pointer"
                         data-destination="{{ $destination->name }}">
                    <div class="pp-destination-inner">
                        <div class="flex items-start justify-between mb-3">
                            <h4 class="text-lg font-semibold text-slate-50">{{ $destination->name }}</h4>
                            <span class="px-2 py-0.5 rounded-full text-[10px] uppercase tracking-[0.18em] bg-emerald-500/10 border border-emerald-400/40 text-emerald-200">
                                Frequent
                            </span>
                        </div>
                        @if($destination->type)
                            <p class="text-xs text-slate-400 mb-2">{{ $destination->type }}</p>
                        @endif
                        <div class="flex flex-wrap gap-1.5 mb-2">
                            @foreach($destination->routes as $route)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-cyan-500/15 text-cyan-300 border border-cyan-400/40">
                                    {{ $route->route_number }}
                                </span>
                            @endforeach
                        </div>
                        <div class="mt-1 text-[11px] text-slate-500 flex items-center justify-between">
                            <span>Tap to send into planner</span>
                            <span class="text-emerald-300">{{ $destination->pivot->visit_count ?? 1 }}× used</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Common Destinations -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.32em] text-cyan-300/80 uppercase mb-1">Popular Hubs</p>
                <h3 class="text-xl sm:text-2xl font-semibold text-slate-50">Tap a destination to auto-fill</h3>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($popularDestinations as $destination)
                <article class="pp-destination-card cursor-pointer"
                         data-destination="{{ $destination->name }}">
                    <div class="pp-destination-inner">
                        <div class="flex items-start justify-between mb-3">
                            <h4 class="text-lg font-semibold text-slate-50">{{ $destination->name }}</h4>
                            <span class="px-2 py-0.5 rounded-full text-[10px] uppercase tracking-[0.18em] bg-white/5 border border-white/10 text-slate-300">
                                {{ $destination->type ?? 'Stop' }}
                            </span>
                        </div>
                        @if($destination->description)
                            <p class="text-xs text-slate-400 mb-3">{{ \Illuminate\Support\Str::limit($destination->description, 100) }}</p>
                        @endif
                        <div class="flex flex-wrap gap-1.5 mb-2">
                            @foreach($destination->routes as $route)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-cyan-500/15 text-cyan-300 border border-cyan-400/40">
                                    {{ $route->route_number }}
                                </span>
                            @endforeach
                        </div>
                        <div class="mt-1 text-[11px] text-slate-500 flex items-center justify-between">
                            <span>Tap to send into planner</span>
                            <span class="text-cyan-300">Plan ↗</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- AI Itinerary Generator -->
    <section class="space-y-4">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.32em] text-fuchsia-300/80 uppercase mb-1">AI Itinerary</p>
            <h3 class="text-xl sm:text-2xl font-semibold text-slate-50">Generate itinerary from your own input</h3>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">
                Tell PinPoint what you want to do, your budget, preferred transport, and must-visit spots.
            </p>
        </div>

        <div class="rounded-3xl border border-white/10 bg-black/70 backdrop-blur-2xl p-4 sm:p-5">
            <div class="mb-4">
                <p class="text-[11px] font-semibold tracking-[0.22em] text-fuchsia-300/80 uppercase mb-2">Predefined Itinerary Styles</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                    <button type="button"
                        class="itinerary-template text-left rounded-2xl border border-fuchsia-400/35 bg-[linear-gradient(135deg,rgba(168,85,247,0.24),rgba(30,41,59,0.75))] px-3 py-2.5 hover:border-fuchsia-300/70 transition-colors"
                        data-prompt="Create a family-friendly Butuan day with gentle pacing and easy transfers."
                        data-budget="4500"
                        data-days="1"
                        data-style="Relaxed"
                        data-transport="Mixed"
                        data-group="Family"
                        data-start="09:00"
                        data-end="18:00"
                        data-must-visit="Butuan National Museum, Guingona Park">
                        <p class="text-xs font-semibold text-fuchsia-100">Family Discovery Day</p>
                        <p class="text-[11px] text-slate-300 mt-1">Relaxed pace + kid-friendly flow (multi-day ready)</p>
                    </button>
                    <button type="button"
                        class="itinerary-template text-left rounded-2xl border border-cyan-400/35 bg-[linear-gradient(135deg,rgba(6,182,212,0.22),rgba(15,23,42,0.78))] px-3 py-2.5 hover:border-cyan-300/70 transition-colors"
                        data-prompt="Build a budget-first city tour that minimizes fare and keeps activities practical."
                        data-budget="2500"
                        data-days="1"
                        data-style="Budget Saver"
                        data-transport="Jeepney Priority"
                        data-group="Solo"
                        data-start="08:30"
                        data-end="17:30"
                        data-must-visit="City Proper, Butuan National Museum">
                        <p class="text-xs font-semibold text-cyan-100">Budget Explorer</p>
                        <p class="text-[11px] text-slate-300 mt-1">Low-cost route stacking across days</p>
                    </button>
                    <button type="button"
                        class="itinerary-template text-left rounded-2xl border border-emerald-400/35 bg-[linear-gradient(135deg,rgba(16,185,129,0.24),rgba(15,23,42,0.78))] px-3 py-2.5 hover:border-emerald-300/70 transition-colors"
                        data-prompt="Plan a premium fast-track city itinerary with minimal waiting and direct transfers."
                        data-budget="9000"
                        data-days="1"
                        data-style="Fast-paced"
                        data-transport="Taxi Priority"
                        data-group="Couple"
                        data-start="09:00"
                        data-end="20:00"
                        data-must-visit="Provincial Capitol, City Proper">
                        <p class="text-xs font-semibold text-emerald-100">Premium Fast Track</p>
                        <p class="text-[11px] text-slate-300 mt-1">High comfort + faster legs across schedule</p>
                    </button>
                    <button type="button"
                        class="itinerary-template text-left rounded-2xl border border-amber-400/35 bg-[linear-gradient(135deg,rgba(251,191,36,0.22),rgba(15,23,42,0.78))] px-3 py-2.5 hover:border-amber-300/70 transition-colors"
                        data-prompt="Design a 2-day culture and food weekend with balanced travel effort."
                        data-budget="7000"
                        data-days="2"
                        data-style="Balanced"
                        data-transport="Mixed"
                        data-group="Friends"
                        data-start="09:00"
                        data-end="19:00"
                        data-must-visit="Butuan National Museum, Guingona Park, City Proper">
                        <p class="text-xs font-semibold text-amber-100">Culture + Food Weekend</p>
                        <p class="text-[11px] text-slate-300 mt-1">2-day curated city mix</p>
                    </button>
                </div>
                <p class="mt-2 text-[11px] text-slate-400">Pick a template to auto-fill settings, then tweak anything before generating.</p>
            </div>

            <form id="itinerary-form" class="space-y-3">
                <p class="rounded-2xl bg-slate-900/60 border border-fuchsia-400/30 px-3 py-2 text-xs text-fuchsia-100">
                    PinPoint will auto-craft your brochure based on budget, duration, travel style, and must-visit places.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input id="itinerary-budget" type="number" min="0" class="rounded-2xl bg-slate-900/80 border border-white/15 px-3 py-2 text-sm text-slate-100" placeholder="Budget (PHP)">
                    <input id="itinerary-days" type="number" min="1" max="7" value="3" class="rounded-2xl bg-slate-900/80 border border-white/15 px-3 py-2 text-sm text-slate-100" placeholder="Days">
                    <select id="itinerary-travel-style" class="rounded-2xl bg-slate-900/80 border border-white/15 px-3 py-2 text-sm text-slate-100">
                        <option value="Balanced">Style: Balanced</option>
                        <option value="Budget Saver">Style: Budget Saver</option>
                        <option value="Relaxed">Style: Relaxed</option>
                        <option value="Fast-paced">Style: Fast-paced</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <select id="itinerary-transport" class="rounded-2xl bg-slate-900/80 border border-white/15 px-3 py-2 text-sm text-slate-100">
                        <option value="Auto">Transport: Auto</option>
                        <option value="Jeepney Priority">Jeepney Priority</option>
                        <option value="Mixed">Mixed Transport</option>
                        <option value="Taxi Priority">Taxi Priority</option>
                    </select>
                    <select id="itinerary-group" class="rounded-2xl bg-slate-900/80 border border-white/15 px-3 py-2 text-sm text-slate-100">
                        <option value="Solo">Group: Solo</option>
                        <option value="Couple">Group: Couple</option>
                        <option value="Family">Group: Family</option>
                        <option value="Friends">Group: Friends</option>
                    </select>
                    <div class="grid grid-cols-2 gap-2">
                        <input id="itinerary-start-time" type="time" value="09:00" class="rounded-2xl bg-slate-900/80 border border-white/15 px-2 py-2 text-xs text-slate-100">
                        <input id="itinerary-end-time" type="time" value="18:00" class="rounded-2xl bg-slate-900/80 border border-white/15 px-2 py-2 text-xs text-slate-100">
                    </div>
                </div>
                <input id="itinerary-must-visit" type="text" class="w-full rounded-2xl bg-slate-900/80 border border-white/15 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500" placeholder="Must-visit spots (comma-separated)">
                <div class="flex items-center gap-2">
                    <button type="submit" id="itinerary-generate-btn" class="rounded-2xl bg-fuchsia-400 text-slate-950 text-sm font-semibold px-4 py-2.5 hover:bg-fuchsia-300 transition-colors">
                        Generate AI Itinerary
                    </button>
                    <button type="button" id="itinerary-print-btn" class="rounded-2xl bg-slate-800 text-slate-100 text-sm font-semibold px-4 py-2.5 border border-white/10">
                        Print Brochure
                    </button>
                </div>
            </form>
            <div id="itinerary-result" class="mt-4 hidden rounded-2xl border border-fuchsia-400/30 bg-slate-900/60 p-3 text-xs sm:text-sm text-slate-100"></div>
        </div>
    </section>

    <!-- PinPoint Assistant (AI Chatbot) -->
    <section class="fixed inset-x-0 bottom-0 z-20 px-4 pb-4 sm:right-6 sm:bottom-6 sm:left-auto sm:w-80">
        <div class="max-w-md mx-auto sm:max-w-none">
            <div id="pp-assistant-toggle"
                 class="flex items-center justify-between px-4 py-2 rounded-2xl bg-slate-900/80 border border-white/10 shadow-lg text-xs text-slate-200 cursor-pointer">
                <div class="flex items-center space-x-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                    <span class="font-semibold tracking-[0.18em] uppercase">PinPoint Assistant</span>
                </div>
                <span class="text-[10px] text-slate-400">Ask routes & fares</span>
            </div>

            <div id="pp-assistant-panel"
                 class="mt-3 sm:mt-0 sm:rounded-2xl rounded-3xl bg-slate-950/95 border border-white/10 shadow-2xl backdrop-blur-2xl max-h-[65vh] sm:max-h-[70vh] flex flex-col overflow-hidden hidden">
                <header class="px-4 py-3 border-b border-white/10 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] font-semibold tracking-[0.22em] text-emerald-300/80 uppercase">
                            PinPoint Assistant
                        </div>
                        <p class="text-[11px] text-slate-400">
                            Ask “How do I get to Provincial Capitol?”
                        </p>
                    </div>
                    <button type="button"
                            id="pp-assistant-close"
                            class="ml-2 px-2 py-1 rounded-lg border border-white/10 text-slate-400 hover:text-slate-200 hover:border-white/20 text-[10px] uppercase tracking-[0.14em]">
                        Hide
                    </button>
                </header>
                <div id="pp-assistant-messages" class="flex-1 px-4 py-3 space-y-2 overflow-y-auto text-[11px] text-slate-100">
                    <div class="bg-slate-900/80 border border-emerald-400/40 rounded-2xl px-3 py-2">
                        <div class="text-[10px] uppercase tracking-[0.16em] text-emerald-300 mb-0.5">
                            Assistant
                        </div>
                        <p class="text-slate-100">
                            Hi! I can explain jeepney routes R1–R7, fares, and the best way to get between named places in Butuan City—
                            no GPS needed. Try “How do I get from Bancasi Airport to Provincial Capitol?”.
                        </p>
                    </div>
                </div>
                <form id="pp-assistant-form" class="px-3 pt-1 pb-3 border-t border-white/10 bg-slate-950/80">
                    <div class="flex items-center space-x-2">
                        <input
                            id="pp-assistant-input"
                            type="text"
                            name="message"
                            autocomplete="off"
                            placeholder="Ask about routes, fares, ETAs…"
                            class="flex-1 bg-slate-900/80 border border-white/15 rounded-2xl px-3 py-2 text-[11px] text-slate-100 placeholder:text-slate-500 focus:outline-none focus:border-emerald-400/60"
                        >
                        <button
                            type="submit"
                            id="pp-assistant-send"
                            class="shrink-0 px-3 py-2 rounded-2xl bg-emerald-400 text-slate-950 text-[11px] font-semibold hover:bg-emerald-300 transition-colors"
                        >
                            Send
                        </button>
                    </div>
                    <div class="mt-2 flex flex-wrap gap-1.5 text-[10px]">
                        <button type="button" class="assistant-quick px-2 py-1 rounded-full border border-emerald-400/40 text-emerald-300" data-message="How do I get from City Proper to Bancasi Airport?">Route Help</button>
                        <button type="button" class="assistant-quick px-2 py-1 rounded-full border border-emerald-400/40 text-emerald-300" data-message="What are the active jeepney routes in Butuan?">List Routes</button>
                        <button type="button" class="assistant-quick px-2 py-1 rounded-full border border-emerald-400/40 text-emerald-300" data-message="Suggest tourist spots with low budget transport.">Tourism Tips</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fromInput = document.getElementById('from');
    const toInput = document.getElementById('to');
    const fromSuggestions = document.getElementById('from-suggestions');
    const toSuggestions = document.getElementById('to-suggestions');
    const useCurrentLocationBtn = document.getElementById('pp-use-current-location');
    const tripForm = document.getElementById('trip-form');
    const routeSuggestions = document.getElementById('route-suggestions');
    const suggestionsContainer = document.getElementById('suggestions-container');

    // Autocomplete functionality
    function setupAutocomplete(input, suggestionsDiv) {
        let timeout;
        input.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value.trim();
            
            if (query.length < 2) {
                suggestionsDiv.classList.add('hidden');
                return;
            }

            timeout = setTimeout(() => {
                fetch(`/api/autocomplete?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length === 0) {
                            suggestionsDiv.classList.add('hidden');
                            return;
                        }

                        suggestionsDiv.innerHTML = data.map(item => `
                            <div class="p-3 hover:bg-slate-800/80 cursor-pointer border-b border-white/5 last:border-b-0 transition-colors" 
                                 onclick="selectDestination('${item.name}', '${input.id}')">
                                <div class="font-semibold text-slate-50">${item.name}</div>
                                ${item.type ? `<div class="text-xs text-slate-400 mt-0.5">${item.type}</div>` : ''}
                                ${item.routes.length > 0 ? `<div class="text-[11px] text-cyan-300 mt-1">Routes: ${item.routes.join(', ')}</div>` : ''}
                            </div>
                        `).join('');
                        suggestionsDiv.classList.remove('hidden');
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            }, 300);
        });

        // Hide suggestions when clicking outside
        document.addEventListener('click', function(e) {
            if (!input.contains(e.target) && !suggestionsDiv.contains(e.target)) {
                suggestionsDiv.classList.add('hidden');
            }
        });
    }

    setupAutocomplete(fromInput, fromSuggestions);
    setupAutocomplete(toInput, toSuggestions);

    if (useCurrentLocationBtn) {
        useCurrentLocationBtn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }

            const originalText = useCurrentLocationBtn.textContent;
            useCurrentLocationBtn.disabled = true;
            useCurrentLocationBtn.textContent = 'Locating...';

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;

                    fetch(`/api/geoapify/reverse?lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lon)}`)
                        .then(r => r.json())
                        .then(data => {
                            const place = data?.results?.[0]?.name;
                            fromInput.value = place || `Current location (${lat.toFixed(4)}, ${lon.toFixed(4)})`;
                            fromSuggestions.classList.add('hidden');
                            useCurrentLocationBtn.disabled = false;
                            useCurrentLocationBtn.textContent = originalText;
                        })
                        .catch(() => {
                            fromInput.value = `Current location (${lat.toFixed(4)}, ${lon.toFixed(4)})`;
                            fromSuggestions.classList.add('hidden');
                            useCurrentLocationBtn.disabled = false;
                            useCurrentLocationBtn.textContent = originalText;
                        });
                },
                function () {
                    useCurrentLocationBtn.disabled = false;
                    useCurrentLocationBtn.textContent = originalText;
                    alert('Unable to access your current location.');
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });
    }

    // Select destination from autocomplete
    window.selectDestination = function(name, inputId) {
        document.getElementById(inputId).value = name;
        document.getElementById(inputId === 'from' ? 'from-suggestions' : 'to-suggestions').classList.add('hidden');
    };

    // Handle form submission
    tripForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const from = fromInput.value.trim();
        const to = toInput.value.trim();

        if (!from || !to) {
            alert('Please enter both origin and destination');
            return;
        }

        // Show loading state
        const submitBtn = tripForm.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Plotting cinematic route…';

        fetch('/api/trip/plan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ from, to })
        })
        .then(response => response.json())
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Plot Cinematic Route';

            if (data.success) {
                displaySuggestions(data);
                const geo = data.distance?.route_geojson || null;
                if (geo && window.PinPoint?.renderRouteOnMap) {
                    window.PinPoint.renderRouteOnMap(geo);
                } else if (window.PinPoint?.startAmbientTraffic) {
                    window.PinPoint.startAmbientTraffic();
                }
            } else {
                alert(data.message || 'No routes found. Please try different locations.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            submitBtn.disabled = false;
            submitBtn.textContent = 'Plot Cinematic Route';
            alert('An error occurred. Please try again.');
        });
    });

    // Display route suggestions
    function displaySuggestions(data) {
        if (data.suggestions.length === 0) {
            alert('No routes found for this trip.');
            return;
        }

        suggestionsContainer.innerHTML = data.suggestions.map((suggestion, index) => {
            const route = suggestion.route;
            const duration = suggestion.estimated_duration;
            const fare = parseFloat(suggestion.estimated_fare).toFixed(2);
            const vehicleType = suggestion.vehicle_type || 'Jeepney / Multicab';
            const mode = suggestion.mode || (route.route_number === 'TAXI' ? 'taxi' : 'jeepney');
            const isTaxi = mode === 'taxi' || route.route_number === 'TAXI';
            const isTricycle = mode === 'tricycle' || route.route_number === 'TRICYCLE' || route.route_number === 'TRICYCLE+TRANSFER';
            const headingLabel = isTaxi ? 'On-demand Taxi' : 'Recommended Route';
            const directionText = suggestion.direction || (isTaxi ? 'Point-to-point' : '');

            const distanceKm = suggestion.distance_meters
                ? (suggestion.distance_meters / 1000).toFixed(1) + ' km'
                : (data.distance?.distance_text || '');

            const displayHeading = isTricycle
                ? 'Tricycle Option'
                : headingLabel;

            const badgeColor = isTaxi
                ? 'text-amber-300/90'
                : (isTricycle ? 'text-fuchsia-300/90' : 'text-cyan-300/80');

            const pillDot = isTaxi
                ? 'bg-amber-300'
                : (isTricycle ? 'bg-fuchsia-300' : 'bg-emerald-300');

            const fareLabel = isTricycle && suggestion.fare_range
                ? `₱${parseFloat(suggestion.fare_range.min || 0).toFixed(0)}–₱${parseFloat(suggestion.fare_range.max || 0).toFixed(0)}`
                : `₱${fare}`;

            return `
                <div class="pp-route-card" style="--pp-delay:${index * 60}ms">
                    <div class="pp-route-card-inner">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <div class="text-[11px] uppercase tracking-[0.22em] ${badgeColor} mb-1">${displayHeading}</div>
                                <h4 class="text-2xl font-semibold text-slate-50">${route.route_number || (isTricycle ? 'TRICYCLE' : '—')}</h4>
                                <p class="text-xs text-slate-400 mt-1">${route.name || ''}</p>
                            </div>
                            <div class="text-right space-y-1">
                                ${directionText ? `
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-900/70 border border-slate-600/70 text-[11px] text-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full ${pillDot} mr-1.5"></span>
                                        ${directionText}
                                    </span>
                                ` : ''}
                                <div class="text-[11px] text-slate-500">${vehicleType}</div>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-3 text-xs text-slate-300 mt-3">
                            <div>
                                <div class="text-[11px] text-slate-400 uppercase tracking-[0.16em] mb-0.5">Duration</div>
                                <div class="text-lg font-semibold ${isTaxi ? 'text-amber-300' : (isTricycle ? 'text-fuchsia-300' : 'text-emerald-300')}">${duration} min</div>
                            </div>
                            <div>
                                <div class="text-[11px] text-slate-400 uppercase tracking-[0.16em] mb-0.5">Estimated Fare</div>
                                <div class="text-lg font-semibold ${isTaxi ? 'text-amber-200' : (isTricycle ? 'text-fuchsia-200' : 'text-cyan-300')}">${fareLabel}</div>
                            </div>
                            <div>
                                <div class="text-[11px] text-slate-400 uppercase tracking-[0.16em] mb-0.5">Distance</div>
                                <div class="inline-flex items-center text-sm">
                                    <span class="w-1.5 h-1.5 rounded-full ${pillDot} mr-1.5"></span>
                                    ${distanceKm || '—'}
                                </div>
                            </div>
                        </div>
                        ${route.description ? `<p class="text-[11px] text-slate-400 mt-3">${route.description}</p>` : ''}
                        ${suggestion.transfer_notes ? `<p class="text-[11px] text-slate-500 mt-2">Transfer notes: ${suggestion.transfer_notes}</p>` : ''}
                        ${!isTaxi ? `
                            <a href="/routes/${route.route_number}" class="inline-flex items-center mt-4 text-xs font-semibold text-cyan-300 hover:text-cyan-200">
                                View full route details
                                <span class="ml-1.5 text-[10px]">↗</span>
                            </a>
                        ` : ''}
                    </div>
                </div>
            `;
        }).join('');

        routeSuggestions.classList.remove('hidden');
        routeSuggestions.scrollIntoView({ behavior: 'smooth' });
    }

    // Handle destination card clicks
    document.querySelectorAll('.pp-destination-card').forEach(card => {
        card.addEventListener('click', function() {
            const destination = this.dataset.destination;
            if (!fromInput.value) {
                fromInput.value = destination;
            } else if (!toInput.value) {
                toInput.value = destination;
            } else {
                fromInput.value = destination;
                toInput.value = '';
            }
        });
    });

    // Map controls (locate me / clear route)
    const mapLocateBtn = document.getElementById('pp-map-locate-me');
    const mapClearBtn = document.getElementById('pp-map-clear-route');

    if (mapLocateBtn && window.PinPoint?.centerOnUser) {
        mapLocateBtn.addEventListener('click', function () {
            window.PinPoint.centerOnUser();
        });
    }

    if (mapClearBtn && window.PinPoint?.clearRouteFromMap) {
        mapClearBtn.addEventListener('click', function () {
            window.PinPoint.clearRouteFromMap();
        });
    }

    // PinPoint Assistant (AI Chatbot)
    const assistantToggle = document.getElementById('pp-assistant-toggle');
    const assistantPanel = document.getElementById('pp-assistant-panel');
    const assistantClose = document.getElementById('pp-assistant-close');
    const assistantForm = document.getElementById('pp-assistant-form');
    const assistantInput = document.getElementById('pp-assistant-input');
    const assistantMessages = document.getElementById('pp-assistant-messages');
    const assistantSendBtn = document.getElementById('pp-assistant-send');
    const itineraryForm = document.getElementById('itinerary-form');
    const itineraryBudget = document.getElementById('itinerary-budget');
    const itineraryDays = document.getElementById('itinerary-days');
    const itineraryMustVisit = document.getElementById('itinerary-must-visit');
    const itineraryTravelStyle = document.getElementById('itinerary-travel-style');
    const itineraryTransport = document.getElementById('itinerary-transport');
    const itineraryGroup = document.getElementById('itinerary-group');
    const itineraryStartTime = document.getElementById('itinerary-start-time');
    const itineraryEndTime = document.getElementById('itinerary-end-time');
    const itineraryResult = document.getElementById('itinerary-result');
    const itineraryGenerateBtn = document.getElementById('itinerary-generate-btn');
    const itineraryPrintBtn = document.getElementById('itinerary-print-btn');
    const itineraryTemplateButtons = document.querySelectorAll('.itinerary-template');
    const assistantQuickButtons = document.querySelectorAll('.assistant-quick');

    // Keep assistant open by default on desktop, collapsible via Hide button.
    if (assistantPanel && window.matchMedia('(min-width: 640px)').matches) {
        assistantPanel.classList.remove('hidden');
    }
    let itineraryTemplatePrompt = '';

    function appendMessage(role, text) {
        if (!assistantMessages) return;
        const wrapper = document.createElement('div');
        const isUser = role === 'user';

        wrapper.className = [
            'max-w-full',
            isUser ? 'ml-auto text-right' : 'mr-auto text-left'
        ].join(' ');

        const bubble = document.createElement('div');
        bubble.className = [
            'inline-block',
            'px-3',
            'py-2',
            'rounded-2xl',
            'border',
            isUser
                ? 'bg-cyan-500/20 border-cyan-400/50 text-slate-50'
                : 'bg-slate-900/80 border-emerald-400/40 text-slate-100'
        ].join(' ');

        const label = document.createElement('div');
        label.className = 'text-[9px] uppercase tracking-[0.14em] mb-0.5 text-slate-400';
        label.textContent = isUser ? 'You' : 'Assistant';

        const body = document.createElement('p');
        body.className = 'whitespace-pre-line';
        body.textContent = text;

        bubble.appendChild(label);
        bubble.appendChild(body);
        wrapper.appendChild(bubble);

        assistantMessages.appendChild(wrapper);
        assistantMessages.scrollTop = assistantMessages.scrollHeight;
    }

    function setAssistantLoading(loading) {
        if (!assistantSendBtn) return;
        assistantSendBtn.disabled = loading;
        assistantSendBtn.textContent = loading ? 'Thinking…' : 'Send';
    }

    if (assistantToggle && assistantPanel) {
        assistantToggle.addEventListener('click', function () {
            assistantPanel.classList.toggle('hidden');
        });
    }

    if (assistantClose && assistantPanel) {
        assistantClose.addEventListener('click', function () {
            assistantPanel.classList.add('hidden');
        });
    }

    if (assistantForm && assistantInput) {
        assistantForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const message = assistantInput.value.trim();
            if (!message) return;

            appendMessage('user', message);
            assistantInput.value = '';
            setAssistantLoading(true);

            fetch('/api/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ message })
            })
                .then(response => response.json())
                .then(data => {
                    setAssistantLoading(false);
                    if (data && data.success && data.answer) {
                        appendMessage('assistant', data.answer);
                    } else {
                        appendMessage('assistant', 'Sorry, I could not process that question right now.');
                    }
                })
                .catch(() => {
                    setAssistantLoading(false);
                    appendMessage('assistant', 'Network error while contacting PinPoint Assistant. Please try again.');
                });
        });
    }

    assistantQuickButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const message = this.dataset.message || '';
            if (!message || !assistantInput) return;
            assistantInput.value = message;
            assistantForm?.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
        });
    });

    itineraryTemplateButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            itineraryTemplateButtons.forEach(item => item.classList.remove('ring-2', 'ring-fuchsia-300', 'border-fuchsia-300/80'));
            this.classList.add('ring-2', 'ring-fuchsia-300', 'border-fuchsia-300/80');

            itineraryTemplatePrompt = this.dataset.prompt || '';
            if (itineraryBudget && this.dataset.budget) itineraryBudget.value = this.dataset.budget;
            if (itineraryDays && this.dataset.days) itineraryDays.value = this.dataset.days;
            if (itineraryTravelStyle && this.dataset.style) itineraryTravelStyle.value = this.dataset.style;
            if (itineraryTransport && this.dataset.transport) itineraryTransport.value = this.dataset.transport;
            if (itineraryGroup && this.dataset.group) itineraryGroup.value = this.dataset.group;
            if (itineraryStartTime && this.dataset.start) itineraryStartTime.value = this.dataset.start;
            if (itineraryEndTime && this.dataset.end) itineraryEndTime.value = this.dataset.end;
            if (itineraryMustVisit && this.dataset.mustVisit) itineraryMustVisit.value = this.dataset.mustVisit;
        });
    });

    if (itineraryForm) {
        itineraryForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const budgetRaw = itineraryBudget?.value?.trim() || '';
            const budget = budgetRaw === '' ? null : parseFloat(budgetRaw);
            const days = parseInt(itineraryDays?.value || '1', 10);
            const mustVisit = (itineraryMustVisit?.value || '')
                .split(',')
                .map(v => v.trim())
                .filter(Boolean);
            const travelStyle = itineraryTravelStyle?.value || 'Balanced';
            const preferredTransport = itineraryTransport?.value || 'Auto';
            const groupType = itineraryGroup?.value || 'Solo';
            const startTime = itineraryStartTime?.value || '09:00';
            const endTime = itineraryEndTime?.value || '18:00';

            if (budget !== null && (!Number.isFinite(budget) || budget < 0)) {
                alert('Please provide a valid budget.');
                return;
            }

            itineraryGenerateBtn.disabled = true;
            itineraryGenerateBtn.textContent = 'Generating…';

            fetch('/api/itinerary/generate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({
                    prompt: itineraryTemplatePrompt || null,
                    budget,
                    days,
                    preferred_transport: preferredTransport,
                    travel_style: travelStyle,
                    group_type: groupType,
                    start_time: startTime,
                    end_time: endTime,
                    must_visit: mustVisit
                })
            })
            .then(r => r.json())
            .then(data => {
                itineraryGenerateBtn.disabled = false;
                itineraryGenerateBtn.textContent = 'Generate AI Itinerary';

                if (!data?.success || !data?.itinerary) {
                    alert(data?.message || 'Failed to generate itinerary.');
                    return;
                }

                const it = data.itinerary;
                const daysHtml = (it.days || []).map(day => {
                    const rows = (day.activities || []).map(a => `
                        <article class="rounded-xl border border-white/10 bg-slate-950/60 p-3">
                            <div class="flex items-start justify-between gap-2">
                                <h5 class="text-sm font-semibold text-slate-100">${a.order}. ${a.spot}</h5>
                                <span class="text-[10px] px-2 py-1 rounded-full bg-cyan-500/20 border border-cyan-400/50 text-cyan-200">${a.transport}</span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">${a.from} to ${a.to}</p>
                            <p class="text-[11px] text-slate-300 mt-1">${a.route_hint || ''}</p>
                            <div class="mt-2 grid grid-cols-2 gap-2 text-[11px]">
                                <div class="rounded-lg bg-slate-900/80 border border-white/10 px-2 py-1 text-slate-300">${a.time_window}</div>
                                <div class="rounded-lg bg-slate-900/80 border border-white/10 px-2 py-1 text-emerald-300">PHP ${a.fare_estimate ?? 0}</div>
                            </div>
                            ${a.experience_note ? `<p class="text-[11px] text-fuchsia-200 mt-2">${a.experience_note}</p>` : ''}
                        </article>
                    `).join('');
                    return `
                        <div class="mt-3 rounded-2xl border border-fuchsia-400/30 bg-slate-950/50 p-3">
                            <div class="flex items-center justify-between">
                                <div class="font-semibold text-fuchsia-200">Day ${day.day}: ${day.theme || 'City Plan'}</div>
                                <div class="text-[11px] text-slate-300">${day.day_window || ''}</div>
                            </div>
                            <div class="mt-2 space-y-2">${rows}</div>
                        </div>
                    `;
                }).join('');

                itineraryResult.innerHTML = `
                    <section class="rounded-2xl border border-cyan-400/40 bg-[radial-gradient(circle_at_top_left,rgba(34,211,238,0.18),transparent_45%),linear-gradient(180deg,rgba(15,23,42,0.95),rgba(2,6,23,0.98))] p-4 sm:p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-[10px] tracking-[0.2em] uppercase text-cyan-300/80">PinPoint Brochure</p>
                                <h4 class="text-lg sm:text-xl font-semibold text-slate-50 mt-1">${it.title || 'AI Itinerary'}</h4>
                                <p class="text-xs text-slate-300 mt-1">${it.summary || ''}</p>
                            </div>
                            <span class="text-[11px] px-2.5 py-1 rounded-full ${it.within_budget ? 'bg-emerald-500/20 border border-emerald-400/50 text-emerald-200' : 'bg-amber-500/20 border border-amber-400/50 text-amber-200'}">
                                ${it.budget_status || (it.within_budget ? 'On budget' : 'Over budget')}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mt-3 text-[11px]">
                            <div class="rounded-xl border border-white/10 bg-slate-900/70 px-2 py-2 text-slate-300">Budget<br><span class="text-slate-100 font-semibold">PHP ${it.budget}</span></div>
                            <div class="rounded-xl border border-white/10 bg-slate-900/70 px-2 py-2 text-slate-300">Est. Cost<br><span class="text-slate-100 font-semibold">PHP ${it.estimated_cost}</span></div>
                            <div class="rounded-xl border border-white/10 bg-slate-900/70 px-2 py-2 text-slate-300">Duration<br><span class="text-slate-100 font-semibold">${it.duration_days || days} day(s)</span></div>
                            <div class="rounded-xl border border-white/10 bg-slate-900/70 px-2 py-2 text-slate-300">Window<br><span class="text-slate-100 font-semibold">${it.daily_window || ''}</span></div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 mt-2 text-[11px]">
                            <div class="rounded-xl border border-white/10 bg-slate-900/60 px-2 py-2 text-slate-300">Style: <span class="text-slate-100 font-semibold">${it.travel_style || ''}</span></div>
                            <div class="rounded-xl border border-white/10 bg-slate-900/60 px-2 py-2 text-slate-300">Group: <span class="text-slate-100 font-semibold">${it.group_type || ''}</span></div>
                            <div class="rounded-xl border border-white/10 bg-slate-900/60 px-2 py-2 text-slate-300">Transport: <span class="text-slate-100 font-semibold">${it.recommended_transport || ''}</span></div>
                        </div>
                        ${daysHtml}
                        <div class="mt-3 rounded-xl border border-white/10 bg-slate-950/50 p-3">
                            <p class="text-[11px] uppercase tracking-[0.16em] text-cyan-300/80 mb-2">Budget Notes</p>
                            <ul class="text-xs text-slate-300 space-y-1">
                                ${(it.budget_tips || []).map(t => `<li>- ${t}</li>`).join('')}
                            </ul>
                        </div>
                    </section>
                    <div class="mt-2 text-[11px] text-slate-500">
                        Brochure preview ready. Click <strong>Print Brochure</strong> for the styled printable layout.
                    </div>
                `;
                itineraryResult.classList.remove('hidden');
                itineraryResult.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            })
            .catch(() => {
                itineraryGenerateBtn.disabled = false;
                itineraryGenerateBtn.textContent = 'Generate AI Itinerary';
                alert('Network error while generating itinerary.');
            });
        });
    }

    if (itineraryPrintBtn) {
        itineraryPrintBtn.addEventListener('click', function () {
            const budgetRaw = itineraryBudget?.value?.trim() || '';
            const budget = budgetRaw === '' ? null : parseFloat(budgetRaw);
            const days = parseInt(itineraryDays?.value || '1', 10);
            const mustVisit = (itineraryMustVisit?.value || '')
                .split(',')
                .map(v => v.trim())
                .filter(Boolean);
            const travelStyle = itineraryTravelStyle?.value || 'Balanced';
            const preferredTransport = itineraryTransport?.value || 'Auto';
            const groupType = itineraryGroup?.value || 'Solo';
            const startTime = itineraryStartTime?.value || '09:00';
            const endTime = itineraryEndTime?.value || '18:00';

            fetch('/api/itinerary/print', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({
                    prompt: itineraryTemplatePrompt || null,
                    budget,
                    days,
                    preferred_transport: preferredTransport,
                    travel_style: travelStyle,
                    group_type: groupType,
                    start_time: startTime,
                    end_time: endTime,
                    must_visit: mustVisit
                })
            })
            .then(r => r.text())
            .then(html => {
                const win = window.open('', '_blank');
                if (!win) {
                    alert('Please allow popups to open printable brochure.');
                    return;
                }
                win.document.open();
                win.document.write(html);
                win.document.close();
            })
            .catch(() => {
                alert('Unable to open printable brochure right now.');
            });
        });
    }
});
</script>
@endsection

