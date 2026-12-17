<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Simulasi & Saringan APC (Vue 3) - e-Prestasi</title>
    <link rel="icon" type="image/png" href="{{ asset('img/management.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <!-- Navigation bar -->
        <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white font-black text-xl shadow-md">
                    P
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900 leading-tight">e-Prestasi v2</h1>
                    <p class="text-xs text-slate-500 font-medium">Portal Penilaian & Simulasi Calon APC</p>
                </div>
            </div>
            <div>
                <a href="{{ url('/admin') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm">
                    Kembali ke Papan Pemuka Admin &rarr;
                </a>
            </div>
        </div>

        <!-- Vue.js Mount Element -->
        <div id="vue-simulator-apc">
            <div class="p-12 text-center text-slate-500">
                <svg class="animate-spin h-8 w-8 mx-auto text-blue-600 mb-3" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="font-semibold text-sm">Memuatkan Aplikasi Vue 3...</p>
            </div>
        </div>
    </div>
</body>
</html>
