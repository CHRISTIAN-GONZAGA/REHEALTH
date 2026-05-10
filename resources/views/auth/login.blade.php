@extends('layouts.app')

@section('title', 'Sign in – PinPoint')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="relative rounded-3xl border border-white/10 bg-black/70 backdrop-blur-2xl shadow-[0_0_40px_rgba(0,0,0,0.9)] overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_0%_0%,rgba(0,168,255,0.4),transparent_55%),radial-gradient(circle_at_100%_100%,rgba(15,246,230,0.3),transparent_60%)] opacity-70 pointer-events-none"></div>
        <div class="absolute inset-0 bg-[linear-gradient(120deg,rgba(255,255,255,0.06)_1px,transparent_1px),linear-gradient(210deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[length:80px_80px] mix-blend-soft-light opacity-40 pointer-events-none"></div>

        <div class="relative px-6 sm:px-10 py-10 sm:py-12 space-y-8">
            <header class="space-y-2 text-center">
                <p class="text-[11px] font-semibold tracking-[0.32em] text-cyan-300/80 uppercase">Sign in to PinPoint</p>
                <h1 class="text-2xl sm:text-3xl font-semibold text-slate-50">
                    Sign-in is temporarily unavailable
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 max-w-xl mx-auto">
                    Google sign-in has been disabled for now while local SSL issues are being resolved.
                </p>
            </header>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div class="space-y-3 text-xs sm:text-sm text-slate-300 max-w-md">
                    <div class="flex items-center space-x-2">
                        <span class="w-5 h-5 rounded-full bg-emerald-400/20 border border-emerald-300/60 flex items-center justify-center text-[10px] text-emerald-200">1</span>
                        <p>Trip planning and route lookup continue to work without login.</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-5 h-5 rounded-full bg-cyan-400/20 border border-cyan-300/60 flex items-center justify-center text-[10px] text-cyan-200">2</span>
                        <p>You can still browse jeepney routes, destinations, and safety guides.</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-5 h-5 rounded-full bg-sky-400/20 border border-sky-300/60 flex items-center justify-center text-[10px] text-sky-200">3</span>
                        <p>Sign-in can be re-enabled later after SSL certificate setup is fixed.</p>
                    </div>
                </div>

                <div class="flex-1 flex flex-col items-center sm:items-end space-y-4">
                    <span class="inline-flex items-center justify-center px-5 sm:px-6 py-3 rounded-2xl bg-slate-800 text-slate-300 font-semibold text-sm border border-slate-700 cursor-not-allowed">
                        Google sign-in disabled
                    </span>
                    <p class="text-[11px] text-slate-500 max-w-xs text-center sm:text-right">
                        You can continue using PinPoint as a guest while authentication is turned off.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


