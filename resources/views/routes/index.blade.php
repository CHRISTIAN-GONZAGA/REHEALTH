@extends('layouts.app')

@section('title', 'Jeepney Routes - PinPoint')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-8">
    <header class="text-center">
        <p class="text-[11px] font-semibold tracking-[0.32em] text-cyan-300/80 uppercase mb-2">
            Route Database
        </p>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-semibold text-slate-50">
            Butuan City Jeepney Routes (R1–R7)
        </h1>
        <p class="mt-2 text-sm sm:text-base text-slate-400">
            Complete stops, terminals, landmarks, and ordinance mapping for each route.
        </p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
        @foreach($routes as $route)
            <article class="pp-destination-card">
                <div class="pp-destination-inner">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div>
                            <div class="text-[11px] uppercase tracking-[0.22em] text-emerald-300/80">Jeepney Route</div>
                            <h2 class="text-3xl font-black text-slate-50">{{ $route->route_number }}</h2>
                            <p class="text-sm font-semibold text-slate-200/90">{{ $route->name }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-slate-900/70 border border-slate-600/70 text-[11px] text-slate-200">
                            {{ $route->direction }}
                        </span>
                    </div>

                    @if($route->description)
                        <p class="text-xs text-slate-400 mb-3">{{ \Illuminate\Support\Str::limit($route->description, 110) }}</p>
                    @endif

                    <div class="grid grid-cols-2 gap-3 text-[11px] text-slate-300">
                        <div class="rounded-xl bg-black/40 border border-white/10 p-3">
                            <div class="text-slate-500 uppercase tracking-[0.16em]">Base Fare</div>
                            <div class="mt-1 text-lg font-semibold text-cyan-300">₱{{ number_format($route->base_fare, 2) }}</div>
                        </div>
                        <div class="rounded-xl bg-black/40 border border-white/10 p-3">
                            <div class="text-slate-500 uppercase tracking-[0.16em]">Terminals</div>
                            <div class="mt-1 text-xs text-slate-300">
                                {{ $route->origin_terminal ?? '—' }} → {{ $route->destination_terminal ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center gap-2">
                        <a href="{{ route('routes.show', $route->route_number) }}"
                           class="inline-flex flex-1 items-center justify-center rounded-xl bg-gradient-to-r from-cyan-400 via-sky-500 to-emerald-400 text-slate-900 font-semibold py-2.5 text-sm">
                            View details
                        </a>
                        <a href="{{ route('brochure.routes.show', $route->route_number) }}"
                           class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 text-slate-100 px-3 py-2.5 text-sm font-semibold hover:bg-white/10 transition-colors">
                            Brochure
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection

