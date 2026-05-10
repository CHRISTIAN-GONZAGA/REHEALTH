<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PinPoint Brochure')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
        }
    </style>
</head>
<body class="bg-white text-slate-900 min-h-screen">
    <div class="no-print sticky top-0 z-10 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ url()->previous() }}" class="text-sm font-semibold text-slate-700 hover:text-slate-900">
                ← Back
            </a>
            <div class="text-xs text-slate-500">
                PinPoint · Printable Brochure
            </div>
            <button type="button" onclick="window.print()" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                Print / Save PDF
            </button>
        </div>
    </div>

    <main class="py-6">
        @yield('content')
    </main>
</body>
</html>

