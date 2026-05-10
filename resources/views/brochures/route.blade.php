@extends('layouts.print')

@section('title', 'Route ' . $route->route_number . ' Brochure - PinPoint')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <header class="rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <div class="text-[11px] uppercase tracking-[0.22em] text-slate-500">PinPoint · Butuan City Commuter Guide</div>
                <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900">
                    Jeepney Route {{ $route->route_number }}
                </h1>
                <p class="mt-1 text-slate-700 font-semibold">{{ $route->name }}</p>
                @if($route->description)
                    <p class="mt-3 text-sm text-slate-600">{{ $route->description }}</p>
                @endif
            </div>
            <div class="text-right">
                <div class="inline-flex items-center px-3 py-1 rounded-full border border-emerald-300 bg-emerald-50 text-emerald-800 text-xs font-semibold">
                    Direction: {{ $route->direction }}
                </div>
                <div class="mt-3 text-sm text-slate-700">
                    <div class="text-[11px] text-slate-500 uppercase tracking-[0.16em]">Base Fare</div>
                    <div class="text-2xl font-black text-slate-900">₱{{ number_format($route->base_fare, 2) }}</div>
                </div>
            </div>
        </div>

        @if($route->origin_terminal || $route->destination_terminal)
            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-[11px] text-slate-500 uppercase tracking-[0.16em]">Origin Terminal</div>
                    <div class="mt-1 font-semibold text-slate-900">{{ $route->origin_terminal ?? '—' }}</div>
                </div>
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-[11px] text-slate-500 uppercase tracking-[0.16em]">Destination Terminal</div>
                    <div class="mt-1 font-semibold text-slate-900">{{ $route->destination_terminal ?? '—' }}</div>
                </div>
            </div>
        @endif
    </header>

    <section class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-lg font-black text-slate-900">Stops (in order)</h2>
            <p class="mt-1 text-xs text-slate-500">This stop list is based on the ordinance mapping in PinPoint’s local database.</p>

            @if($route->destinations && $route->destinations->count())
                <ol class="mt-4 space-y-2">
                    @foreach($route->destinations as $destination)
                        <li class="flex items-start gap-3">
                            <div class="mt-0.5 w-7 h-7 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs font-bold">
                                {{ $loop->iteration }}
                            </div>
                            <div class="flex-1">
                                <div class="font-semibold text-slate-900">{{ $destination->name }}</div>
                                @if($destination->type)
                                    <div class="text-xs text-slate-500">{{ $destination->type }}</div>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @else
                <div class="mt-4 text-sm text-slate-600">No stops recorded yet for this route.</div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-black text-slate-900">Landmarks passed</h2>
                @if($route->landmarks && count($route->landmarks))
                    <ul class="mt-3 list-disc list-inside space-y-1.5 text-sm text-slate-700">
                        @foreach($route->landmarks as $landmark)
                            <li>{{ $landmark }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 text-sm text-slate-600">No landmarks recorded yet for this route.</p>
                @endif
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-black text-slate-900">Commuter tips</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-700">
                    <li><span class="font-semibold">Text-only planning:</span> Use official place names (e.g., “Integrated Jeepney Terminal”, “City Proper”).</li>
                    <li><span class="font-semibold">Transfers:</span> If your destination isn’t directly served, transfer at City Proper or major terminals.</li>
                    <li><span class="font-semibold">Safety:</span> Note the route number and time in case you need to report overcharging or trip cutting.</li>
                </ul>
            </div>
        </div>
    </section>

    @if($route->old_route_reference)
        <section class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-6">
            <h2 class="text-lg font-black text-amber-900">Old route reference notes</h2>
            <p class="mt-2 text-sm text-amber-900">{{ $route->old_route_reference }}</p>
        </section>
    @endif

    <footer class="mt-8 pb-10 text-center text-[11px] text-slate-500">
        Generated by PinPoint · Butuan City, Agusan del Norte (8600) · Print-ready brochure
    </footer>
</div>
@endsection

