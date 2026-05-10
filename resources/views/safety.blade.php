@extends('layouts.app')

@section('title', 'Safety & Complaints - PinPoint')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-6">
    <header class="text-center">
        <p class="text-[11px] font-semibold tracking-[0.32em] text-emerald-300/80 uppercase mb-2">
            Safety-first commuting
        </p>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-semibold text-slate-50">
            Commuter Safety & Complaints
        </h1>
        <p class="mt-2 text-sm sm:text-base text-slate-400">
            Quick guidance for reporting violations and protecting your rights while commuting in Butuan City.
        </p>
    </header>

    <section class="rounded-3xl border border-white/10 bg-black/70 backdrop-blur-2xl p-6 sm:p-7">
        <h2 class="text-xl font-semibold text-slate-50">Your rights as a commuter</h2>
        <p class="mt-3 text-sm text-slate-300">
            As a commuter in Butuan City, you have the right to safe, reliable, and fair public transportation services.
            The local transport ordinance protects your rights and ensures quality service from public utility jeepney (PUJ) operators.
        </p>
    </section>

    <section class="rounded-3xl border border-white/10 bg-black/70 backdrop-blur-2xl p-6 sm:p-7">
        <h2 class="text-xl font-semibold text-slate-50">Common violations</h2>
        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="rounded-2xl border border-red-400/30 bg-red-500/10 p-4">
                <h3 class="font-semibold text-red-200">Trip cutting</h3>
                <p class="mt-1 text-sm text-red-100/90">
                    Driver ends the trip before the designated terminal/destination, forcing passengers to transfer.
                </p>
            </div>
            <div class="rounded-2xl border border-red-400/30 bg-red-500/10 p-4">
                <h3 class="font-semibold text-red-200">Overcharging</h3>
                <p class="mt-1 text-sm text-red-100/90">
                    Charging more than the official fare rate set by the ordinance.
                </p>
            </div>
            <div class="rounded-2xl border border-red-400/30 bg-red-500/10 p-4">
                <h3 class="font-semibold text-red-200">Passenger offloading</h3>
                <p class="mt-1 text-sm text-red-100/90">
                    Unjustly removing passengers before reaching their destination without valid reason.
                </p>
            </div>
            <div class="rounded-2xl border border-red-400/30 bg-red-500/10 p-4">
                <h3 class="font-semibold text-red-200">Reckless driving</h3>
                <p class="mt-1 text-sm text-red-100/90">
                    Operating the vehicle in a manner that endangers passengers, pedestrians, or other motorists.
                </p>
            </div>
        </div>
    </section>

    <section class="rounded-3xl border border-white/10 bg-black/70 backdrop-blur-2xl p-6 sm:p-7">
        <h2 class="text-xl font-semibold text-slate-50">How to file a complaint</h2>
        <div class="mt-4 rounded-2xl border border-cyan-400/30 bg-cyan-500/10 p-5">
            <h3 class="font-semibold text-cyan-200">LTFRB (Land Transportation Franchising and Regulatory Board)</h3>
            <div class="mt-3 space-y-2 text-sm text-slate-200">
                <p><span class="font-semibold text-slate-100">Regional Office:</span> LTFRB Caraga Regional Office</p>
                <p><span class="font-semibold text-slate-100">Address:</span> Butuan City, Agusan del Norte</p>
                <p><span class="font-semibold text-slate-100">Contact:</span> Check the LTFRB official website for updated contact details.</p>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                <a href="https://ltfrb.gov.ph"
                   target="_blank"
                   class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-cyan-400 via-sky-500 to-emerald-400 text-slate-900 font-semibold px-4 py-2.5 text-sm">
                    Visit LTFRB website
                </a>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center rounded-2xl border border-white/15 bg-white/5 text-slate-100 font-semibold px-4 py-2.5 text-sm hover:bg-white/10 transition-colors">
                    Back to Home
                </a>
            </div>
        </div>
    </section>

    <section class="rounded-3xl border border-white/10 bg-black/70 backdrop-blur-2xl p-6 sm:p-7">
        <h2 class="text-xl font-semibold text-slate-50">What to include in your complaint</h2>
        <ul class="mt-4 space-y-2 text-sm text-slate-300">
            <li class="flex gap-2"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-emerald-300"></span><span>Date and time of the incident</span></li>
            <li class="flex gap-2"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-emerald-300"></span><span>Route number (R1–R7) or jeepney number</span></li>
            <li class="flex gap-2"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-emerald-300"></span><span>Location where the incident occurred</span></li>
            <li class="flex gap-2"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-emerald-300"></span><span>Description of the violation</span></li>
            <li class="flex gap-2"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-emerald-300"></span><span>Driver’s name/description (if available)</span></li>
            <li class="flex gap-2"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-emerald-300"></span><span>Plate number of the vehicle (if available)</span></li>
            <li class="flex gap-2"><span class="mt-2 w-1.5 h-1.5 rounded-full bg-emerald-300"></span><span>Your contact information for follow-up</span></li>
        </ul>
    </section>

    <section class="rounded-3xl border border-amber-400/30 bg-amber-500/10 backdrop-blur-2xl p-6 sm:p-7">
        <h2 class="text-xl font-semibold text-amber-200">Important notes</h2>
        <ul class="mt-4 space-y-2 text-sm text-amber-100/90">
            <li>File complaints as soon as possible after the incident.</li>
            <li>Keep receipts, photos, or any evidence related to the incident.</li>
            <li>Be specific and factual in your complaint report.</li>
            <li>Follow up on your complaint if needed.</li>
        </ul>
    </section>
</section>
@endsection

