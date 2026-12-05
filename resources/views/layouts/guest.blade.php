<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', "D'Celup Chicken Crispy") }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        {{-- Halaman login/register tetap menggunakan tema gelap orisinal --}}
        <script>
            document.documentElement.classList.remove('light');
            document.documentElement.classList.add('dark');
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-slate-950 text-slate-100 min-h-screen selection:bg-red-600 selection:text-white">
        <div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">

            {{-- Ambient glow background --}}
            <div class="pointer-events-none absolute -top-40 -left-40 h-96 w-96 rounded-full bg-red-600/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-40 -right-40 h-96 w-96 rounded-full bg-amber-600/15 blur-3xl"></div>

            {{-- Tombol Kembali ke Halaman Pengantar --}}
            <div class="mb-6">
                <a href="{{ route('portal') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-slate-700 bg-slate-900/80 px-4 py-1.5 text-xs font-semibold text-slate-300 backdrop-blur transition hover:border-amber-500 hover:text-amber-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Halaman Pengantar (Portal Resmi)
                </a>
            </div>

            <div class="text-center mb-6">
                <a href="{{ route('portal') }}" class="inline-flex flex-col items-center group">
                    <x-application-logo class="w-20 h-20 shadow-2xl ring-2 ring-slate-800 transition group-hover:scale-105" />
                    <h1 class="mt-4 text-2xl font-black tracking-wider text-white">
                        D'CELUP
                    </h1>
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-400">
                        Chicken Crispy
                    </span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-8 bg-slate-900/90 border border-slate-800 shadow-2xl backdrop-blur-xl rounded-3xl">
                {{ $slot }}
            </div>

            {{-- Footer kecil --}}
            <div class="mt-8 text-center text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} D'Celup Chicken Crispy. Hak Cipta Dilindungi.</p>
                <div class="mt-2 flex items-center justify-center gap-4 text-slate-400">
                    <a href="{{ route('portal') }}" class="hover:text-amber-400">Portal Pengantar</a>
                    <span>&bull;</span>
                    <a href="{{ route('home') }}" class="hover:text-amber-400">Katalog Toko</a>
                </div>
            </div>
        </div>
    </body>
</html>
