<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Portal Resmi - D'Celup Chicken Crispy</title>

    {{-- Portal resmi selalu menggunakan tema khas orisinal D'Celup (dark). Mode terang/gelap hanya ada di dalam aplikasi setelah masuk --}}
    <script>
        document.documentElement.classList.remove('light');
        document.documentElement.classList.add('dark');
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased selection:bg-red-600 selection:text-white">

    {{-- Top Subnav Bar (Gaya Korporat Pertamina) --}}
    <div class="border-b border-slate-800/80 bg-slate-900/60 px-4 py-2 text-xs text-slate-400 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between">
            <div class="hidden items-center gap-6 sm:flex">
                <a href="{{ $storeSetting->resolvedMapsUrl() }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 text-amber-400 transition hover:text-amber-300 hover:underline"
                   title="{{ !empty($storeSetting->outlet_address) ? $storeSetting->outlet_address : 'Klik untuk membuka lokasi toko di Google Maps' }}">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Outlet Buka Setiap Hari (10.00 - 20.00 WIB)
                </a>
                <span>📞 Hotline Layanan: 0858-7012-1170</span>
            </div>

            <div class="flex w-full items-center justify-between gap-4 sm:w-auto sm:justify-end">
                <div class="flex items-center gap-4">
                    <a href="#tentang" class="transition hover:text-slate-200">Tentang Kami</a>
                    <a href="#layanan" class="transition hover:text-slate-200">Layanan</a>
                    <a href="#kontak" class="transition hover:text-slate-200">Hubungi Kami</a>
                </div>

                <div class="flex items-center gap-2 border-l border-slate-700 pl-4">
                    <span class="inline-flex items-center gap-1 font-semibold text-slate-300">
                        <span>🇮🇩</span> ID
                    </span>
                    <a href="{{ route('home') }}" class="rounded-full bg-slate-800 px-2.5 py-0.5 text-[11px] font-semibold text-amber-400 transition hover:bg-slate-700">
                        Buka Toko &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Navbar (Gaya Pertamina) --}}
    <header class="sticky top-0 z-50 border-b border-slate-800 bg-slate-950/90 backdrop-blur-md">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

            {{-- Logo --}}
            <a href="{{ route('portal') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-dcelup.jpg') }}" alt="D'Celup Chicken Crispy" class="h-12 w-12 rounded-2xl object-cover shadow-lg ring-1 ring-amber-500/30">
                <div>
                    <span class="block text-xl font-extrabold tracking-wider text-white">
                        D'CELUP
                    </span>
                    <span class="block text-xs font-semibold tracking-widest text-amber-400 uppercase">
                        Chicken Crispy
                    </span>
                </div>
            </a>

            {{-- Navigation Menu --}}
            <nav class="hidden items-center gap-8 md:flex">
                <a href="#tentang" class="text-sm font-semibold text-slate-300 transition hover:text-white">
                    Tentang D'Celup
                </a>
                <a href="#layanan" class="text-sm font-semibold text-slate-300 transition hover:text-white">
                    Layanan Digital
                </a>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-slate-300 transition hover:text-white">
                    Menu & Produk
                </a>
                <a href="#promo" class="text-sm font-semibold text-slate-300 transition hover:text-white">
                    Promo Spesial
                </a>
                <a href="#kontak" class="text-sm font-semibold text-slate-300 transition hover:text-white">
                    Lokasi & Bantuan
                </a>
            </nav>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/30 transition hover:from-indigo-500 hover:to-blue-500 focus:outline-none">
                        Buka Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-700 bg-slate-900/80 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:border-red-500 hover:bg-red-600/20 hover:text-red-400">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500 hover:shadow-red-600/50 focus:outline-none focus:ring-2 focus:ring-amber-500">
                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Masuk (Login)
                    </a>

                    <a href="{{ route('register') }}"
                       class="hidden rounded-xl border border-slate-700 bg-slate-900/80 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:border-slate-500 hover:bg-slate-800 hover:text-white sm:inline-flex">
                        Daftar Akun
                    </a>
                @endauth
            </div>

        </div>
    </header>

    {{-- Hero Carousel Banner (Menyesuaikan Produk Menu Toko & Dapat Diedit Admin) --}}
    @php
        $slides = $heroSlides ?? [];
        $slidesTotal = max(1, count($slides));
    @endphp
    <section class="relative pt-6 pb-6 sm:pt-10 sm:pb-8 overflow-hidden">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div x-data="{
                activeSlide: 0,
                slidesCount: {{ $slidesTotal }},
                timer: null,
                startAutoSlide() {
                    if (this.slidesCount <= 1) return;
                    this.stopAutoSlide();
                    this.timer = setInterval(() => {
                        this.next();
                    }, 5000);
                },
                stopAutoSlide() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                next() {
                    this.activeSlide = (this.activeSlide + 1) % this.slidesCount;
                },
                prev() {
                    this.activeSlide = (this.activeSlide - 1 + this.slidesCount) % this.slidesCount;
                },
                goTo(index) {
                    this.activeSlide = index;
                }
            }"
            x-init="startAutoSlide()"
            @mouseenter="stopAutoSlide()"
            @mouseleave="startAutoSlide()"
            class="relative">

                {{-- Carousel Viewport Frame --}}
                <div class="group relative min-h-[340px] sm:min-h-[420px] lg:min-h-[460px] w-full overflow-hidden rounded-[2.2rem] sm:rounded-[2.8rem] lg:rounded-[3.2rem] bg-slate-950 shadow-2xl ring-1 ring-white/10">

                    @foreach ($slides as $slideIndex => $slide)
                        <div {{ $slideIndex > 0 ? 'x-cloak' : '' }}
                             x-show="activeSlide === {{ $slideIndex }}"
                             x-transition:enter="transition ease-out duration-700"
                             x-transition:enter-start="opacity-0 scale-98"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-300 absolute inset-0"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             class="relative flex min-h-[340px] sm:min-h-[420px] lg:min-h-[460px] w-full items-center">
                            <img src="{{ $slide['image_url'] }}" alt="{{ $slide['title'] }}" class="absolute inset-0 h-full w-full object-cover object-center">
                            <div class="absolute inset-0 bg-gradient-to-r from-black via-black/85 to-transparent sm:via-black/75"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent sm:hidden"></div>

                            <div class="relative z-10 grid w-full grid-cols-1 items-end gap-6 p-7 sm:p-12 lg:grid-cols-12 lg:items-center lg:p-16">
                                <div class="lg:col-span-8 text-left">
                                    @if (!empty($slide['badge_text']))
                                        <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/40 bg-amber-500/15 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-amber-300">
                                            {{ $slide['badge_text'] }}
                                        </span>
                                    @endif
                                    <h2 class="text-3xl font-black uppercase tracking-tight text-[#ec008c] sm:text-5xl lg:text-6xl leading-[1.05]">
                                        {{ $slide['title'] }}
                                    </h2>
                                    <p class="mt-4 max-w-xl text-xs font-normal leading-relaxed text-slate-100 sm:text-sm lg:text-base">
                                        {{ $slide['subtitle'] }}
                                    </p>
                                </div>
                                <div class="flex items-center justify-start lg:col-span-4 lg:justify-end">
                                    <a href="{{ $slide['button_url'] }}"
                                       class="inline-flex items-center justify-center rounded-full bg-[#ec008c] px-8 py-3.5 text-xs font-black uppercase tracking-wider text-white shadow-xl shadow-[#ec008c]/40 transition hover:bg-[#d6007e] hover:scale-105 active:scale-95 sm:text-sm">
                                        {{ $slide['button_text'] }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if ($slidesTotal > 1)
                        {{-- Next & Prev Arrow Buttons --}}
                        <button type="button"
                                @click="prev()"
                                class="absolute left-3 sm:left-5 top-1/2 z-20 flex h-10 w-10 sm:h-12 sm:w-12 -translate-y-1/2 items-center justify-center rounded-full bg-black/40 text-white backdrop-blur transition hover:bg-black/80 hover:scale-110 focus:outline-none"
                                aria-label="Slide Sebelumnya">
                            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <button type="button"
                                @click="next()"
                                class="absolute right-3 sm:right-5 top-1/2 z-20 flex h-10 w-10 sm:h-12 sm:w-12 -translate-y-1/2 items-center justify-center rounded-full bg-black/40 text-white backdrop-blur transition hover:bg-black/80 hover:scale-110 focus:outline-none"
                                aria-label="Slide Selanjutnya">
                            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @endif
                </div>

                {{-- Carousel Indicator Pills --}}
                @if ($slidesTotal > 1)
                    <div class="mt-5 sm:mt-6 flex items-center justify-center gap-2.5 sm:gap-3">
                        <template x-for="(slide, index) in slidesCount" :key="index">
                            <button type="button"
                                    @click="goTo(index)"
                                    :class="activeSlide === index
                                        ? 'w-12 sm:w-14 bg-[#ec008c] shadow-md shadow-[#ec008c]/50'
                                        : 'w-6 sm:w-7 bg-slate-700/80 hover:bg-slate-500'"
                                    class="h-3 sm:h-3.5 rounded-full transition-all duration-300 focus:outline-none"
                                    :aria-label="'Buka slide ' + (index + 1)">
                            </button>
                        </template>
                    </div>
                @endif

            </div>
        </div>
    </section>

    {{-- Grand Majestic Hero Section (Sesuai Contoh Tampilan Pertamina) --}}
    <section class="relative overflow-hidden py-12 lg:py-20">
        {{-- Ambient Glow --}}
        <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
            <div class="h-[500px] w-[500px] rounded-full bg-gradient-to-tr from-red-600/20 via-amber-600/20 to-transparent blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">

            {{-- Badges --}}
            <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-amber-500/30 bg-amber-500/10 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-amber-400">
                <span class="flex h-2 w-2 rounded-full bg-amber-400"></span>
                Portal Resmi Layanan & Pemesanan
            </div>

            {{-- Logo Besar di Tengah (Mirip Gambar Pertamina) --}}
            <div class="my-8 flex justify-center">
                <div class="group relative">
                    <div class="absolute -inset-4 rounded-3xl bg-gradient-to-r from-red-600 to-amber-600 opacity-30 blur-2xl transition duration-500 group-hover:opacity-60"></div>
                    <img src="{{ asset('images/logo-dcelup.jpg') }}"
                         alt="D'Celup Chicken Crispy Logo"
                         class="relative h-44 w-44 rounded-3xl object-cover shadow-2xl ring-4 ring-slate-800 transition duration-300 group-hover:scale-105 sm:h-56 sm:w-56">
                </div>
            </div>

            {{-- Headline --}}
            <h1 class="mx-auto max-w-4xl text-3xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                D'CELUP CHICKEN CRISPY
            </h1>

            <p class="mx-auto mt-4 max-w-2xl text-lg font-medium text-amber-400 sm:text-xl">
                Sensasi Ayam Crispy Celup Aneka Saus Istimewa
            </p>

            <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-slate-400 sm:text-base">
                Selamat datang di portal informasi resmi D'Celup Chicken Crispy. Masuk ke akun Anda untuk mengelola transaksi, memakai voucher otomatis tanpa kode saat checkout, serta melakukan pemesanan langsung dengan pengantaran berbasis titik lokasi peta.
            </p>

            {{-- Pintu Masuk / Action Cards --}}
            <div class="mx-auto mt-12 grid max-w-3xl grid-cols-1 gap-4 sm:grid-cols-3">
                @auth
                    {{-- Tombol 1: Buka Dashboard --}}
                    <a href="{{ route('dashboard') }}"
                       class="group relative flex flex-col items-center justify-center rounded-2xl border border-indigo-500/40 bg-gradient-to-b from-indigo-950/60 to-slate-900 p-6 shadow-xl transition hover:-translate-y-1 hover:border-indigo-400 hover:shadow-indigo-500/20">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600/20 text-indigo-400 transition group-hover:bg-indigo-600 group-hover:text-white">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                        </div>
                        <span class="mt-4 text-base font-bold text-white group-hover:text-indigo-400">Buka Dashboard</span>
                        <span class="mt-1 text-xs text-slate-400 text-center">Akses panel aktivitas & pesanan</span>
                    </a>

                    {{-- Tombol 2: Pesanan Saya --}}
                    <a href="{{ route('orders.index') }}"
                       class="group relative flex flex-col items-center justify-center rounded-2xl border border-emerald-500/30 bg-gradient-to-b from-emerald-950/40 to-slate-900 p-6 shadow-xl transition hover:-translate-y-1 hover:border-emerald-400 hover:shadow-emerald-500/20">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-600/20 text-emerald-400 transition group-hover:bg-emerald-600 group-hover:text-white">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <span class="mt-4 text-base font-bold text-white group-hover:text-emerald-400">Riwayat Pesanan</span>
                        <span class="mt-1 text-xs text-slate-400 text-center">Pantau proses pengiriman makanan</span>
                    </a>
                @else
                    {{-- Tombol 1: Masuk --}}
                    <a href="{{ route('login') }}"
                       class="group relative flex flex-col items-center justify-center rounded-2xl border border-red-500/40 bg-gradient-to-b from-red-950/60 to-slate-900 p-6 shadow-xl transition hover:-translate-y-1 hover:border-red-400 hover:shadow-red-500/20">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-600/20 text-red-400 transition group-hover:bg-red-600 group-hover:text-white">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                        </div>
                        <span class="mt-4 text-base font-bold text-white group-hover:text-amber-400">Masuk ke Akun</span>
                        <span class="mt-1 text-xs text-slate-400 text-center">Akses pelanggan & manajemen admin</span>
                    </a>

                    {{-- Tombol 2: Daftar --}}
                    <a href="{{ route('register') }}"
                       class="group relative flex flex-col items-center justify-center rounded-2xl border border-amber-500/30 bg-gradient-to-b from-amber-950/40 to-slate-900 p-6 shadow-xl transition hover:-translate-y-1 hover:border-amber-400 hover:shadow-amber-500/20">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-600/20 text-amber-400 transition group-hover:bg-amber-600 group-hover:text-white">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                        </div>
                        <span class="mt-4 text-base font-bold text-white group-hover:text-amber-400">Daftar Akun Baru</span>
                        <span class="mt-1 text-xs text-slate-400 text-center">Registrasi cepat untuk mulai memesan</span>
                    </a>
                @endauth

                {{-- Tombol 3: Belanja Langsung --}}
                <a href="{{ route('products.index') }}"
                   class="group relative flex flex-col items-center justify-center rounded-2xl border border-slate-800 bg-gradient-to-b from-slate-900 to-slate-950 p-6 shadow-xl transition hover:-translate-y-1 hover:border-slate-700 hover:shadow-slate-700/20">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-800 text-slate-300 transition group-hover:bg-indigo-600 group-hover:text-white">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <span class="mt-4 text-base font-bold text-white group-hover:text-indigo-400">Katalog Produk</span>
                    <span class="mt-1 text-xs text-slate-400 text-center">Jelajahi ayam crispy, kentang & matcha</span>
                </a>
            </div>

        </div>
    </section>

    {{-- Section Banner Promo Menu & Voucher Toko --}}
    <section id="promo" class="border-t border-slate-900 bg-gradient-to-b from-slate-950 via-slate-900/80 to-slate-950 py-16 sm:py-24 relative overflow-hidden"
             x-data="{ activeTab: 'all' }">

        {{-- Ambient Red & Cheese Flame Glow --}}
        <div class="pointer-events-none absolute -top-40 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-red-600/15 via-amber-500/10 to-transparent blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header Section Promo --}}
            @php
                $hasDbPromoProducts = isset($promoProducts) && $promoProducts->isNotEmpty();
                $featuredPromo = $headlineProduct ?? null;
                $headlineDiscountPercent = ($featuredPromo && $featuredPromo->compare_price && $featuredPromo->compare_price > $featuredPromo->price)
                    ? (int) round((($featuredPromo->compare_price - $featuredPromo->price) / $featuredPromo->compare_price) * 100)
                    : 0;
                $headlineImage = ($featuredPromo && $featuredPromo->image)
                    ? asset('storage/' . $featuredPromo->image)
                    : asset('images/banner-richeese-fire.jpg');
            @endphp

            <div class="text-center">
                <div class="inline-flex items-center gap-2 rounded-full border border-red-500/40 bg-red-600/20 px-4 py-1.5 text-xs font-black uppercase tracking-wider text-red-400">
                    <span>🔥</span>
                    PROMO SPESIAL MENU TOKO D'CELUP
                    <span>🍗</span>
                </div>
                <h2 class="mt-3 text-3xl font-black uppercase tracking-tight text-white sm:text-4xl lg:text-5xl">
                    MENU FAVORIT & HARGA HEMAT HARI INI
                </h2>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-slate-400 sm:text-base">
                    Pilihan menu asli D'Celup mulai dari Ayam Crispy Celup aneka saus, Paket Ayam + Nasi, Kentang Krwil, hingga minuman Matcha segar dengan harga spesial langsung dari toko.
                </p>
            </div>

            {{-- Grand Banner Utama Produk Unggulan Toko --}}
            <div class="mt-10 overflow-hidden rounded-[2.2rem] sm:rounded-[2.8rem] border border-red-500/30 bg-gradient-to-br from-red-950/90 via-slate-950 to-amber-950/70 p-6 sm:p-10 lg:p-12 shadow-2xl shadow-red-950/60 ring-1 ring-white/10 relative">
                {{-- Fire & Smoke Background Overlay --}}
                <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(239,68,68,0.25),transparent_50%)]"></div>

                <div class="relative z-10 grid grid-cols-1 items-center gap-8 lg:grid-cols-12">

                    {{-- Konten Kiri: Headline & Detail Produk Promo Toko --}}
                    <div class="lg:col-span-7 text-left space-y-4">
                        {{-- Tag Badges --}}
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-red-600 px-3 py-1 text-[11px] font-black uppercase tracking-wider text-white shadow-md shadow-red-600/40">
                                MENU UNGGULAN TOKO
                            </span>
                            <span class="rounded-full border border-amber-400/40 bg-amber-400/20 px-3 py-1 text-[11px] font-bold text-amber-300">
                                🍗 {{ $featuredPromo?->category?->name ?? 'Ayam Crispy Celup' }}
                            </span>
                            @if ($featuredPromo && $featuredPromo->stock > 0)
                                <span class="rounded-full border border-emerald-500/40 bg-emerald-900/40 px-3 py-1 text-[11px] font-bold text-emerald-300">
                                    ✓ Tersedia {{ $featuredPromo->stock }} Porsi
                                </span>
                            @endif
                        </div>

                        <h3 class="text-3xl font-black uppercase tracking-tight text-white sm:text-4xl lg:text-5xl leading-tight">
                            {{ $featuredPromo?->name ?? 'AYAM CRISPY SAUS KEJU' }}<br>
                            <span class="bg-gradient-to-r from-amber-400 via-amber-300 to-yellow-200 bg-clip-text text-transparent">
                                FAVORIT MENU TOKO
                            </span>
                        </h3>

                        <p class="text-sm sm:text-base leading-relaxed text-slate-300 max-w-xl">
                            {{ $featuredPromo?->description ?: 'Ayam goreng crispy renyah khas D\'Celup berpadu dengan saus pilihan andalan toko. Nikmati voucher otomatis di akun Anda langsung saat checkout.' }}
                        </p>

                        {{-- Harga Promo Produk Toko --}}
                        <div class="flex flex-wrap items-baseline gap-3 pt-2">
                            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Harga Menu:</span>
                            <span class="text-3xl sm:text-4xl font-black text-amber-400">
                                Rp {{ number_format((float) ($featuredPromo?->price ?? 13000), 0, ',', '.') }}
                            </span>
                            @if ($featuredPromo && $featuredPromo->compare_price && $featuredPromo->compare_price > $featuredPromo->price)
                                <span class="text-base sm:text-lg font-medium text-slate-500 line-through">
                                    Rp {{ number_format((float) $featuredPromo->compare_price, 0, ',', '.') }}
                                </span>
                                <span class="rounded-full bg-gradient-to-r from-red-600 to-amber-500 px-3 py-0.5 text-xs font-black uppercase text-white shadow">
                                    HEMAT {{ $headlineDiscountPercent }}%
                                </span>
                            @elseif (! $featuredPromo)
                                <span class="text-base sm:text-lg font-medium text-slate-500 line-through">Rp 14.700</span>
                                <span class="rounded-full bg-gradient-to-r from-red-600 to-amber-500 px-3 py-0.5 text-xs font-black uppercase text-white shadow">
                                    HEMAT 12%
                                </span>
                            @endif
                        </div>

                        {{-- Info Benefit Voucher Akun (Tanpa Kode Voucher) --}}
                        @php
                            $portalVouchers = $voucherSummary['vouchers'] ?? [];
                            $portalShippingVoucher = $portalVouchers[\App\Services\CustomerVoucherService::TYPE_SHIPPING] ?? null;
                            $portalFoodVoucher = $portalVouchers[\App\Services\CustomerVoucherService::TYPE_FOOD] ?? null;
                            $portalCycleCount = (int) ($voucherSummary['purchases_per_cycle'] ?? 10);
                        @endphp
                        <div class="pt-2">
                            <div class="rounded-2xl border border-amber-500/35 bg-slate-900/90 p-3.5 sm:px-4">
                                <p class="text-xs font-bold text-amber-300">
                                    🎟️ Benefit Voucher Akun (Tanpa Kode Voucher)
                                </p>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @if ($portalShippingVoucher && ($portalShippingVoucher['is_active'] ?? true))
                                        <span class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-[11px] font-bold text-emerald-300">
                                            🚚 {{ $portalShippingVoucher['benefit'] }}
                                        </span>
                                    @endif
                                    @if ($portalFoodVoucher && ($portalFoodVoucher['is_active'] ?? true))
                                        <span class="rounded-lg border border-amber-500/30 bg-amber-500/10 px-2.5 py-1 text-[11px] font-bold text-amber-300">
                                            🍗 {{ $portalFoodVoucher['title'] }} {{ 'Rp ' . number_format((float) ($portalFoodVoucher['amount'] ?? 5000), 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-2 text-[11px] leading-relaxed text-slate-400">
                                    Khusus pengguna baru (1x pakai, otomatis hangus setelah digunakan atau saat {{ $portalCycleCount }}x pembelian) dan terbuka kembali setelah mencapai {{ $portalCycleCount }} kali pembelian per akun.
                                </p>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex flex-wrap items-center gap-3 pt-3">
                            <a href="{{ $featuredPromo ? route('products.show', $featuredPromo) : route('products.index') }}"
                               class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-red-600 via-rose-600 to-amber-600 px-7 py-3 text-sm font-black uppercase tracking-wider text-white shadow-xl shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500 hover:scale-105 active:scale-95">
                                Pesan Sekarang &rarr;
                            </a>
                            <a href="{{ route('promos.index') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-slate-700 bg-slate-900/80 px-5 py-3 text-sm font-bold text-slate-300 transition hover:border-amber-400 hover:text-amber-400">
                                Lihat Semua Voucher
                            </a>
                        </div>
                    </div>

                    {{-- Visual Kanan: Foto Produk Unggulan Toko --}}
                    <div class="lg:col-span-5 relative flex justify-center">
                        <div class="relative group">
                            {{-- Glow Lingkaran Keju / Api --}}
                            <div class="absolute -inset-4 rounded-full bg-gradient-to-tr from-red-600/40 via-amber-500/40 to-yellow-500/20 blur-2xl transition duration-500 group-hover:scale-105"></div>

                            <div class="relative h-72 w-72 sm:h-88 sm:w-88 rounded-3xl overflow-hidden border-2 border-amber-500/30 shadow-2xl bg-slate-900">
                                <img src="{{ $headlineImage }}"
                                     alt="{{ $featuredPromo?->name ?? 'Ayam Crispy Saus Keju D\'Celup' }}"
                                     class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-110">

                                {{-- Floating Category Badge --}}
                                <div class="absolute top-3 left-3 rounded-xl bg-slate-950/85 backdrop-blur border border-red-500/40 px-3 py-1.5 text-left shadow-lg">
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori Menu</div>
                                    <div class="flex items-center gap-1.5 text-xs font-black text-amber-300">
                                        <span>🍗</span>
                                        <span>{{ $featuredPromo?->category?->name ?? 'Ayam Crispy Celup' }}</span>
                                    </div>
                                </div>

                                {{-- Floating Promo Badge --}}
                                <div class="absolute bottom-3 right-3 rounded-xl bg-amber-500 px-3 py-1 text-xs font-black text-slate-950 shadow-lg">
                                    @if ($headlineDiscountPercent > 0)
                                        🔥 HEMAT {{ $headlineDiscountPercent }}%
                                    @else
                                        🔥 MENU ANDALAN TOKO
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Highlight Promo Aktif Toko (jika ada di database) --}}
            @if (isset($activePromotions) && $activePromotions->isNotEmpty())
                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($activePromotions as $promotion)
                        <div class="rounded-2xl border border-amber-500/25 bg-slate-900/70 p-4 text-left shadow-lg">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-red-600/20 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-red-400 border border-red-500/30">
                                    Promo Aktif Toko
                                </span>
                                <span class="text-xs font-black text-amber-400">
                                    @if ($promotion->type === 'percentage')
                                        Diskon {{ number_format((float) $promotion->value, 0) }}%
                                    @else
                                        Potongan Rp {{ number_format((float) $promotion->value, 0, ',', '.') }}
                                    @endif
                                </span>
                            </div>
                            <h4 class="mt-2.5 text-sm font-extrabold text-white">{{ $promotion->name }}</h4>
                            <p class="mt-1 text-xs text-slate-400 line-clamp-2">{{ $promotion->description }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Filter Tabs Kategori Menu Toko --}}
            <div class="mt-12 flex flex-wrap items-center justify-center gap-2 sm:gap-3">
                <button type="button"
                        @click="activeTab = 'all'"
                        :class="activeTab === 'all'
                            ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30 font-black'
                            : 'bg-slate-900/80 text-slate-400 hover:text-white border border-slate-800'"
                        class="rounded-xl px-5 py-2.5 text-xs sm:text-sm font-bold transition">
                    🔥 Semua Menu Promo
                </button>

                @if ($hasDbPromoProducts && isset($promoCategories) && $promoCategories->isNotEmpty())
                    @foreach ($promoCategories as $promoCategory)
                        <button type="button"
                                @click="activeTab = '{{ $promoCategory->slug }}'"
                                :class="activeTab === '{{ $promoCategory->slug }}'
                                    ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30 font-black'
                                    : 'bg-slate-900/80 text-slate-400 hover:text-white border border-slate-800'"
                                class="rounded-xl px-5 py-2.5 text-xs sm:text-sm font-bold transition">
                            {{ $promoCategory->name }}
                        </button>
                    @endforeach
                @else
                    <button type="button"
                            @click="activeTab = 'ayam-crispy'"
                            :class="activeTab === 'ayam-crispy'
                                ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30 font-black'
                                : 'bg-slate-900/80 text-slate-400 hover:text-white border border-slate-800'"
                            class="rounded-xl px-5 py-2.5 text-xs sm:text-sm font-bold transition">
                        🍗 Ayam Crispy Celup
                    </button>
                    <button type="button"
                            @click="activeTab = 'paket-ayam'"
                            :class="activeTab === 'paket-ayam'
                                ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30 font-black'
                                : 'bg-slate-900/80 text-slate-400 hover:text-white border border-slate-800'"
                            class="rounded-xl px-5 py-2.5 text-xs sm:text-sm font-bold transition">
                        🍱 Paket Ayam & Nasi
                    </button>
                @endif
            </div>

            {{-- Grid Kartu Menu & Produk Promo Toko --}}
            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @if ($hasDbPromoProducts)
                    @foreach ($promoProducts as $product)
                        @php
                            $categorySlug = $product->category?->slug ?? 'menu-toko';
                            $hasDiscount = $product->compare_price && $product->compare_price > $product->price;
                            $discountPercent = $hasDiscount
                                ? (int) round((($product->compare_price - $product->price) / $product->compare_price) * 100)
                                : 0;
                            $cardImage = $product->image
                                ? asset('storage/' . $product->image)
                                : asset('images/banner-richeese-fire.jpg');
                        @endphp

                        <div x-show="activeTab === 'all' || activeTab === '{{ $categorySlug }}'"
                             x-transition
                             class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/80 p-5 shadow-xl transition hover:-translate-y-1 hover:border-red-500/50 hover:shadow-red-600/10">
                            <div>
                                <div class="relative h-44 w-full overflow-hidden rounded-xl bg-slate-950">
                                    <img src="{{ $cardImage }}"
                                         alt="{{ $product->name }}"
                                         class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    <span class="absolute top-2 left-2 rounded-lg {{ $product->is_featured ? 'bg-red-600 text-white' : 'bg-amber-500 text-slate-950' }} px-2.5 py-1 text-[10px] font-black uppercase shadow">
                                        @if ($product->is_featured)
                                            UNGGULAN TOKO
                                        @elseif ($hasDiscount)
                                            PROMO -{{ $discountPercent }}%
                                        @else
                                            MENU TOKO
                                        @endif
                                    </span>
                                    <span class="absolute bottom-2 right-2 rounded-lg bg-slate-950/80 px-2 py-0.5 text-[10px] font-bold text-amber-400 backdrop-blur">
                                        {{ $product->category?->name ?? 'D\'Celup Menu' }}
                                    </span>
                                </div>

                                <h4 class="mt-4 text-base font-extrabold text-white group-hover:text-amber-400 transition">
                                    {{ $product->name }}
                                </h4>
                                <p class="mt-1 text-xs text-slate-400 leading-relaxed line-clamp-2">
                                    {{ $product->description ?: 'Olahan renyah khas D\'Celup dengan balutan saus pilihan dan kualitas terbaik setiap hari.' }}
                                </p>
                            </div>

                            <div class="mt-4 pt-3 border-t border-slate-800">
                                <div class="flex items-baseline justify-between">
                                    <div>
                                        @if ($hasDiscount)
                                            <span class="text-xs text-slate-500 line-through">
                                                Rp {{ number_format((float) $product->compare_price, 0, ',', '.') }}
                                            </span>
                                        @endif
                                        <div class="text-lg font-black text-amber-400">
                                            Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    @if ($hasDiscount)
                                        <span class="rounded bg-red-600/20 px-2 py-0.5 text-[11px] font-bold text-red-400 border border-red-500/30">
                                            -{{ $discountPercent }}%
                                        </span>
                                    @else
                                        <span class="rounded bg-emerald-600/20 px-2 py-0.5 text-[11px] font-bold text-emerald-400 border border-emerald-500/30">
                                            Stok {{ $product->stock }}
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-3">
                                    <a href="{{ route('products.show', $product) }}"
                                       class="flex w-full items-center justify-center rounded-lg bg-red-600 hover:bg-red-500 px-3 py-2 text-xs font-bold text-white transition">
                                        Pesan Menu Ini &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    @php
                        $fallbackStorePromos = [
                            [
                                'tab' => 'ayam-crispy',
                                'image' => 'images/banner-richeese-fire.jpg',
                                'badge' => 'UNGGULAN TOKO',
                                'badge_class' => 'bg-red-600 text-white',
                                'tag' => 'Ayam Crispy Celup',
                                'name' => 'Ayam Crispy Saus Keju',
                                'desc' => 'Ayam crispy goreng renyah berbalut saus keju gurih lembut khas menu andalan D\'Celup.',
                                'price' => 13000,
                                'compare' => 14700,
                                'discount' => '-12%',
                            ],
                            [
                                'tab' => 'paket-ayam',
                                'image' => 'images/banner-chicken-2.jpg',
                                'badge' => 'PAKET FAVORIT',
                                'badge_class' => 'bg-amber-500 text-slate-950',
                                'tag' => 'Paket Ayam & Nasi',
                                'name' => 'Paket Ayam Sambel Geprek',
                                'desc' => '1 Potong ayam crispy + nasi hangat dengan sambel geprek pedas nikmat siap santap.',
                                'price' => 15000,
                                'compare' => 17000,
                                'discount' => '-12%',
                            ],
                            [
                                'tab' => 'paket-ayam',
                                'image' => 'images/banner-chicken-4.jpg',
                                'badge' => 'BEST SELLER',
                                'badge_class' => 'bg-emerald-600 text-white',
                                'tag' => 'Paket Ayam & Nasi',
                                'name' => 'Paket Ayam Sadis',
                                'desc' => 'Paket lengkap ayam crispy baluran saus sadis pedas membara bersama nasi hangat.',
                                'price' => 16000,
                                'compare' => 18000,
                                'discount' => '-11%',
                            ],
                            [
                                'tab' => 'ayam-crispy',
                                'image' => 'images/banner-richeese-combo.jpg',
                                'badge' => 'PROMO MENU',
                                'badge_class' => 'bg-gradient-to-r from-red-600 to-amber-500 text-white',
                                'tag' => 'Ayam Crispy Celup',
                                'name' => 'Ayam Crispy Saus Barbeque Spicy',
                                'desc' => 'Ayam goreng renyah dibalut saus barbeque smoky manis pedas dengan aroma menggugah selera.',
                                'price' => 13000,
                                'compare' => 15000,
                                'discount' => '-13%',
                            ],
                        ];
                    @endphp

                    @foreach ($fallbackStorePromos as $item)
                        <div x-show="activeTab === 'all' || activeTab === '{{ $item['tab'] }}'"
                             x-transition
                             class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/80 p-5 shadow-xl transition hover:-translate-y-1 hover:border-red-500/50 hover:shadow-red-600/10">
                            <div>
                                <div class="relative h-44 w-full overflow-hidden rounded-xl bg-slate-950">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    <span class="absolute top-2 left-2 rounded-lg {{ $item['badge_class'] }} px-2.5 py-1 text-[10px] font-black uppercase shadow">
                                        {{ $item['badge'] }}
                                    </span>
                                    <span class="absolute bottom-2 right-2 rounded-lg bg-slate-950/80 px-2 py-0.5 text-[10px] font-bold text-amber-400 backdrop-blur">
                                        {{ $item['tag'] }}
                                    </span>
                                </div>

                                <h4 class="mt-4 text-base font-extrabold text-white group-hover:text-amber-400 transition">
                                    {{ $item['name'] }}
                                </h4>
                                <p class="mt-1 text-xs text-slate-400 leading-relaxed">
                                    {{ $item['desc'] }}
                                </p>
                            </div>

                            <div class="mt-4 pt-3 border-t border-slate-800">
                                <div class="flex items-baseline justify-between">
                                    <div>
                                        <span class="text-xs text-slate-500 line-through">
                                            Rp {{ number_format($item['compare'], 0, ',', '.') }}
                                        </span>
                                        <div class="text-lg font-black text-amber-400">
                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                    <span class="rounded bg-red-600/20 px-2 py-0.5 text-[11px] font-bold text-red-400 border border-red-500/30">
                                        {{ $item['discount'] }}
                                    </span>
                                </div>

                                <div class="mt-3">
                                    <a href="{{ route('products.index') }}"
                                       class="flex w-full items-center justify-center rounded-lg bg-red-600 hover:bg-red-500 px-3 py-2 text-xs font-bold text-white transition">
                                        Pesan Menu Ini &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- Footer Aksi Promo --}}
            <div class="mt-10 text-center">
                <a href="{{ route('promos.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-slate-700 bg-slate-900/90 px-6 py-3 text-xs sm:text-sm font-bold text-amber-400 transition hover:border-amber-400 hover:bg-slate-800 hover:text-white shadow-lg">
                    <span>Lihat Halaman Promo & Voucher Lengkap</span>
                    <span>&rarr;</span>
                </a>
            </div>

        </div>
    </section>

    {{-- Section Layanan Digital (Model MyPertamina Services) --}}
    <section id="layanan" class="border-t border-slate-900 bg-slate-900/60 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <span class="text-xs font-bold tracking-widest text-amber-400 uppercase">
                    KEMUDAHAN LAYANAN DIGITAL
                </span>
                <h2 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                    Solusi Pemesanan Makanan Terintegrasi
                </h2>
                <p class="mx-auto mt-3 max-w-xl text-sm text-slate-400">
                    D'Celup Chicken Crispy menghadirkan sistem pemesanan modern untuk kenyamanan santap Anda.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Fitur 1 --}}
                <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-6 transition hover:border-red-500/50">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-600/20 text-red-400">
                        📍
                    </div>
                    <h3 class="mt-4 text-base font-bold text-white">Titik Lokasi Google Maps</h3>
                    <p class="mt-2 text-xs leading-5 text-slate-400">
                        Pesan antar dengan ketepatan titik lokasi peta langsung agar kurir mengantar makanan tepat di depan rumah.
                    </p>
                </div>

                {{-- Fitur 2 --}}
                <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-6 transition hover:border-amber-500/50">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-600/20 text-amber-400">
                        🏪
                    </div>
                    <h3 class="mt-4 text-base font-bold text-white">Pengambilan di Tempat</h3>
                    <p class="mt-2 text-xs leading-5 text-slate-400">
                        Pesan terlebih dahulu dari rumah dan ambil pesanan langsung di outlet tanpa perlu mengantre lama.
                    </p>
                </div>

                {{-- Fitur 3 --}}
                <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-6 transition hover:border-emerald-500/50">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-600/20 text-emerald-400">
                        🎟️
                    </div>
                    <h3 class="mt-4 text-base font-bold text-white">Voucher Otomatis Tanpa Kode</h3>
                    <p class="mt-2 text-xs leading-5 text-slate-400">
                        Pengguna baru mendapat 2 voucher Rp 5.000 (gratis ongkir &amp; potongan makanan) 1x pakai, terbuka kembali setiap 10 kali pembelian per akun.
                    </p>
                </div>

                {{-- Fitur 4 --}}
                <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-6 transition hover:border-blue-500/50">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600/20 text-blue-400">
                        💵
                    </div>
                    <h3 class="mt-4 text-base font-bold text-white">Bayar Tunai di Tempat</h3>
                    <p class="mt-2 text-xs leading-5 text-slate-400">
                        Metode pembayaran tunai (Cash on Delivery / Bayar di Kasir) yang aman, praktis, dan terpercaya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Tentang D'Celup --}}
    <section id="tentang" class="py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
                <div>
                    <span class="text-xs font-bold tracking-widest text-amber-400 uppercase">
                        PROFIL & KEUNGGULAN
                    </span>
                    <h2 class="mt-2 text-3xl font-extrabold text-white">
                        Kelezatan Ayam Crispy dengan Racikan Saus Celup Pilihan
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-400">
                        D'Celup Chicken Crispy hadir menyajikan sajian ayam goreng tepung renyah berpadu dengan kelezatan aneka varian saus celup istimewa. Setiap potongan ayam diolah higienis dengan bumbu rempah pilihan yang meresap hingga ke dalam daging.
                    </p>

                    <div class="mt-8 space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">✓</span>
                            <div>
                                <h4 class="text-sm font-bold text-white">Daging Ayam Segar Berkualitas</h4>
                                <p class="text-xs text-slate-400">Dipilih dari peternakan terstandar dan diproses higienis 100% Halal.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">✓</span>
                            <div>
                                <h4 class="text-sm font-bold text-white">Tepung Renyah Tahan Lama</h4>
                                <p class="text-xs text-slate-400">Tekstur crispy yang gurih dan tidak mudah layu saat diantar.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">✓</span>
                            <div>
                                <h4 class="text-sm font-bold text-white">Saus Celup Aneka Rasa</h4>
                                <p class="text-xs text-slate-400">Tersedia saus Barbeque, Saus Keju Gurih, Saus Pedas Spesial, dan Saus Lada Hitam.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-bold text-slate-900 transition hover:bg-slate-200">
                            Masuk ke Portal Pemesanan &rarr;
                        </a>
                    </div>
                </div>

                <div class="relative flex justify-center">
                    <div class="relative overflow-hidden rounded-3xl border border-slate-800 bg-slate-900 p-8 shadow-2xl">
                        <img src="{{ asset('images/logo-dcelup.jpg') }}" alt="Menu D'Celup" class="mx-auto h-72 w-72 rounded-2xl object-cover shadow-xl">
                        <div class="mt-6 text-center">
                            <p class="text-sm font-bold text-amber-400">D'Celup Chicken Crispy Official</p>
                            <p class="mt-1 text-xs text-slate-400">Kombinasi Sempurna Ayam Crispy, Kentang Krwil, dan Minuman Segar Matcha</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Bawah --}}
    <section class="border-t border-slate-900 bg-gradient-to-r from-red-950/40 via-slate-900 to-amber-950/40 py-16">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <h2 class="text-2xl font-black text-white sm:text-3xl">
                Siap Menikmati Kelezatan D'Celup Hari Ini?
            </h2>
            <p class="mt-3 text-sm text-slate-400">
                Silakan masuk dengan akun Anda untuk memesan atau kelola pesanan melalui panel admin.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('login') }}"
                   class="rounded-xl bg-red-600 px-7 py-3 text-sm font-bold text-white shadow-lg transition hover:bg-red-500">
                    Masuk Sekarang (Login)
                </a>
                <a href="{{ route('home') }}"
                   class="rounded-xl border border-slate-700 bg-slate-900 px-7 py-3 text-sm font-semibold text-slate-300 transition hover:bg-slate-800 hover:text-white">
                    Lihat Toko Utama
                </a>
            </div>
        </div>
    </section>

    {{-- Footer Korporat (Gaya Pertamina) --}}
    <footer id="kontak" class="border-t border-slate-900 bg-slate-950 py-12 text-xs text-slate-400">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 md:grid-cols-4">
                <div>
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/logo-dcelup.jpg') }}" alt="Logo" class="h-8 w-8 rounded-lg object-cover">
                        <span class="font-bold text-white">D'Celup Chicken Crispy</span>
                    </div>
                    <p class="mt-3 leading-relaxed text-slate-400">
                        Gerai kuliner ayam crispy celup aneka saus istimewa yang mengutamakan cita rasa, kerenyahan, dan kepuasan pelanggan.
                    </p>
                </div>

                <div>
                    <h4 class="font-bold uppercase tracking-wider text-slate-200">Akses Portal</h4>
                    <ul class="mt-3 space-y-2">
                        <li><a href="{{ route('login') }}" class="hover:text-amber-400">Halaman Masuk (Login)</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-amber-400">Pendaftaran Akun Baru</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-amber-400">Katalog Menu Produk</a></li>
                        <li><a href="{{ route('promos.index') }}" class="hover:text-amber-400">Voucher & Promo</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold uppercase tracking-wider text-slate-200">Layanan Pelanggan</h4>
                    <ul class="mt-3 space-y-2">
                        <li><a href="#layanan" class="hover:text-amber-400">Pesan Antar Google Maps</a></li>
                        <li><a href="#layanan" class="hover:text-amber-400">Ambil di Tempat (Takeaway)</a></li>
                        <li><a href="{{ route('home') }}" class="hover:text-amber-400">Syarat & Ketentuan Pemesanan</a></li>
                        <li><a href="{{ route('home') }}" class="hover:text-amber-400">Kebijakan Privasi</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold uppercase tracking-wider text-slate-200">Kontak & Lokasi</h4>
                    <div class="mt-3">
                        <a href="{{ $storeSetting->resolvedMapsUrl() }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="group inline-flex flex-col gap-1 text-slate-300 transition hover:text-amber-400"
                           title="Buka Lokasi Toko di Google Maps">
                            <span class="inline-flex items-center gap-1 font-semibold group-hover:underline">
                                <span>📍 {{ $storeSetting->outlet_name }}</span>
                                <span class="text-[11px] font-semibold text-amber-400">(Google Maps ↗)</span>
                            </span>
                            @if (!empty($storeSetting->outlet_address))
                                <span class="text-xs leading-relaxed text-slate-400 group-hover:text-slate-300">
                                    {{ $storeSetting->outlet_address }}
                                </span>
                            @endif
                        </a>
                    </div>
                    <p class="mt-2">📞 WhatsApp: 0858-7012-1170</p>
                    <p class="mt-1">🕒 Buka: 10.00 - 20.00 WIB</p>
                </div>
            </div>

            <div class="mt-10 border-t border-slate-900 pt-6 text-center text-slate-400">
                <p>&copy; {{ date('Y') }} D'Celup Chicken Crispy. Hak Cipta Dilindungi Undang-Undang.</p>
            </div>
        </div>
    </footer>

</body>
</html>
