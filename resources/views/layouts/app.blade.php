<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PinPoint - Butuan City Commuter Guide')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        window.PinPointConfig = {
            map: {
                provider: @json(config('pinpoint.map.provider')),
                defaultZoom: @json(config('pinpoint.map.default_zoom')),
                defaultCenter: @json(config('pinpoint.map.default_center')),
                mapboxToken: @json(config('pinpoint.api_keys.mapbox')),
                geoapifyKey: @json(config('pinpoint.api_keys.geoapify')),
            }
        };
    </script>
</head>
<body class="bg-gradient-to-b from-[#050B18] via-black to-[#050B18] text-slate-100 min-h-screen relative">
    <!-- Cinematic holographic background -->
    <div id="pp-bg-layers" class="pointer-events-none fixed inset-0 z-0">
        <div class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_top,_rgba(0,168,255,0.35),_transparent_55%),radial-gradient(circle_at_bottom,_rgba(15,246,230,0.2),_transparent_60%)]"></div>
        <canvas id="pp-particle-canvas" class="absolute inset-0 w-full h-full"></canvas>
        <div class="absolute inset-0 bg-[linear-gradient(120deg,rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(210deg,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[length:80px_80px] mix-blend-soft-light opacity-30"></div>
    </div>

    <div class="relative z-10 flex flex-col min-h-screen">
        <nav class="backdrop-blur-xl bg-white/5 border-b border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-[#00A8FF] to-[#0FF6E6] shadow-[0_0_25px_rgba(0,168,255,0.8)] flex items-center justify-center">
                            <span class="text-xs font-black tracking-widest text-black">PP</span>
                        </div>
                        <a href="{{ route('home') }}" class="text-xl sm:text-2xl font-semibold tracking-wide text-slate-50">
                            PinPoint
                            <span class="ml-1 text-xs font-normal text-slate-400 hidden sm:inline">Butuan City</span>
                        </a>
                    </div>
                    <div class="flex items-center space-x-1 sm:space-x-3 text-sm">
                        <a href="{{ route('home') }}" class="px-3 py-2 rounded-full text-slate-200/80 hover:text-white hover:bg-white/10 transition-colors">
                            Home
                        </a>
                        <a href="{{ route('routes.index') }}" class="px-3 py-2 rounded-full text-slate-200/80 hover:text-white hover:bg-white/10 transition-colors">
                            Routes
                        </a>
                        <a href="{{ route('safety') }}" class="px-3 py-2 rounded-full text-slate-200/80 hover:text-white hover:bg-white/10 transition-colors">
                            Safety
                        </a>
                        @guest
                            <a href="{{ route('login') }}" class="px-3 py-2 rounded-full text-slate-200/80 hover:text-white hover:bg-white/10 transition-colors">
                                Sign in
                            </a>
                        @endguest
                        @auth
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="px-3 py-2 rounded-full text-slate-200/80 hover:text-white hover:bg-white/10 transition-colors">
                                    {{ Str::of(auth()->user()->name)->words(1, '') }}
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="mt-10 border-t border-white/10 bg-black/40 backdrop-blur-xl">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                <div class="flex flex-col sm:flex-row items-center justify-between space-y-3 sm:space-y-0">
                    <div class="text-center sm:text-left text-xs sm:text-sm text-slate-400">
                        <p>PinPoint – Butuan City Commuter Guide</p>
                        <p class="mt-1 text-slate-500">Service Area: Butuan City, Agusan del Norte, 8600</p>
                    </div>
                    <div class="flex items-center space-x-3 text-[11px] sm:text-xs text-slate-500">
                        <span class="px-3 py-1 rounded-full border border-emerald-400/40 text-emerald-300/90 bg-emerald-500/5">
                            Live-ready routes R1–R7
                        </span>
                        <span class="px-3 py-1 rounded-full border border-cyan-400/40 text-cyan-300/90 bg-cyan-500/5 hidden sm:inline">
                            Navigation · Traffic-ready · Safety-first
                        </span>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>

