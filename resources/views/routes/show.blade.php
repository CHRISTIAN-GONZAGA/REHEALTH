@extends('layouts.app')

@section('title', $route->route_number . ' - PinPoint')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-8">
    <header class="relative rounded-3xl border border-white/10 bg-black/70 backdrop-blur-2xl p-6 sm:p-7 overflow-hidden">
        <div class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_top,_rgba(0,168,255,0.45),_transparent_55%),radial-gradient(circle_at_bottom,_rgba(15,246,230,0.25),_transparent_60%)] pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <div class="text-[11px] uppercase tracking-[0.22em] text-emerald-300/80">Jeepney Route</div>
                <h1 class="mt-1 text-3xl sm:text-4xl font-black text-slate-50">{{ $route->route_number }}</h1>
                <p class="mt-1 text-lg sm:text-xl font-semibold text-slate-200/90">{{ $route->name }}</p>
                @if($route->description)
                    <p class="mt-3 text-sm text-slate-400 max-w-2xl">{{ $route->description }}</p>
                @endif
            </div>
            <div class="text-left sm:text-right space-y-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-900/70 border border-slate-600/70 text-[11px] text-slate-200">
                    Direction: {{ $route->direction }}
                </span>
                <div class="text-[11px] text-slate-500 uppercase tracking-[0.16em]">Base Fare</div>
                <div class="text-2xl font-black text-cyan-300">₱{{ number_format($route->base_fare, 2) }}</div>
            </div>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 space-y-5">
            @if($route->origin_terminal || $route->destination_terminal)
                <section class="rounded-3xl border border-white/10 bg-black/60 backdrop-blur-2xl p-6">
                    <h2 class="text-lg font-semibold text-slate-50">Terminals</h2>
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="text-[11px] text-slate-500 uppercase tracking-[0.16em]">Origin</div>
                            <div class="mt-1 font-semibold text-slate-100">{{ $route->origin_terminal ?? '—' }}</div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="text-[11px] text-slate-500 uppercase tracking-[0.16em]">Destination</div>
                            <div class="mt-1 font-semibold text-slate-100">{{ $route->destination_terminal ?? '—' }}</div>
                        </div>
                    </div>
                </section>
            @endif

            <section class="rounded-3xl border border-white/10 bg-black/60 backdrop-blur-2xl p-6">
                <h2 class="text-lg font-semibold text-slate-50">Stops & Destinations</h2>
                @if($route->destinations->count() > 0)
                    <div class="mt-4 space-y-2.5">
                        @foreach($route->destinations as $destination)
                            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-3.5">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-cyan-400 to-emerald-400 text-slate-900 flex items-center justify-center font-black">
                                    {{ $loop->iteration }}
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold text-slate-100">{{ $destination->name }}</div>
                                    @if($destination->type)
                                        <div class="text-xs text-slate-400">{{ $destination->type }}</div>
                                    @endif
                                </div>
                                <a href="{{ route('brochure.destinations.show', $destination->slug) }}"
                                   class="text-xs font-semibold text-cyan-300 hover:text-cyan-200">
                                    Brochure ↗
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-3 text-sm text-slate-400">No stops recorded yet for this route.</p>
                @endif
            </section>
        </div>

        <aside class="space-y-5">
            <section class="rounded-3xl border border-white/10 bg-black/60 backdrop-blur-2xl p-6">
                <h2 class="text-lg font-semibold text-slate-50">Landmarks</h2>
                @if($route->landmarks && count($route->landmarks) > 0)
                    <ul class="mt-3 space-y-2 text-sm text-slate-300">
                        @foreach($route->landmarks as $landmark)
                            <li class="flex items-start gap-2">
                                <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                                <span>{{ $landmark }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 text-sm text-slate-400">No landmarks recorded yet for this route.</p>
                @endif
            </section>

            @if($route->old_route_reference)
                <section class="rounded-3xl border border-amber-400/30 bg-amber-500/10 backdrop-blur-2xl p-6">
                    <h2 class="text-lg font-semibold text-amber-200">Old route reference notes</h2>
                    <p class="mt-2 text-sm text-amber-100/90">{{ $route->old_route_reference }}</p>
                </section>
            @endif

            <section class="rounded-3xl border border-white/10 bg-black/60 backdrop-blur-2xl p-6 space-y-2">
                <a href="{{ route('brochure.routes.show', $route->route_number) }}"
                   class="inline-flex w-full items-center justify-center rounded-2xl bg-gradient-to-r from-cyan-400 via-sky-500 to-emerald-400 text-slate-900 font-semibold py-3 text-sm shadow-[0_0_35px_rgba(0,168,255,0.35)]">
                    Print / Save brochure
                </a>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('routes.index') }}"
                       class="inline-flex items-center justify-center rounded-2xl border border-white/15 bg-white/5 text-slate-100 py-2.5 text-sm font-semibold hover:bg-white/10 transition-colors">
                        ← Routes
                    </a>
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center justify-center rounded-2xl border border-white/15 bg-white/5 text-slate-100 py-2.5 text-sm font-semibold hover:bg-white/10 transition-colors">
                        Plan trip
                    </a>
                </div>
            </section>
        </aside>
    </div>
</section>
@endsection

