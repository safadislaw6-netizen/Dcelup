@extends('layouts.app')

@section('content')

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-slate-950 py-20 text-slate-100 sm:py-28 border-b border-slate-800">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -left-20 -top-20 h-96 w-96 rounded-full bg-red-600/15 blur-3xl"></div>
            <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full bg-amber-600/15 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-2">

                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-500/30 bg-amber-500/10 px-4 py-2 text-xs font-bold uppercase tracking-widest text-amber-400 shadow-inner">
                        <span class="h-2 w-2 rounded-full bg-amber-400 animate-pulse"></span>
                        D'Celup Chicken Crispy Official
                    </span>

                    <h1 class="mt-6 max-w-3xl text-4xl font-black leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Ayam Crispy Renyah
                        <span class="bg-gradient-to-r from-red-500 via-amber-400 to-yellow-400 bg-clip-text text-transparent">dengan Saus Celup Pilihan.</span>
                    </h1>

                    <p class="mt-6 max-w-xl text-base leading-7 text-slate-400 sm:text-lg">
                        Jelajahi berbagai menu lezat D'Celup dengan proses pemesanan praktis, cepat, dan hangat langsung diantar ke lokasi Anda.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="#produk"
                           class="rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                            Lihat Menu Pilihan
                        </a>

                        <a href="#promo"
                           class="rounded-xl border border-slate-700 bg-slate-900 px-6 py-3.5 text-sm font-bold text-slate-200 transition hover:bg-slate-800 hover:text-white">
                            Lihat Promo
                        </a>
                    </div>

                    <div class="mt-10 flex flex-wrap gap-8 border-t border-slate-800 pt-8">
                        <div>
                            <p class="text-3xl font-black text-amber-400">
                                {{ $categories->count() }}
                            </p>
                            <p class="mt-1 text-xs uppercase tracking-wider text-slate-400">
                                Kategori
                            </p>
                        </div>

                        <div>
                            <p class="text-3xl font-black text-white">
                                {{ $latestProducts->count() }}
                            </p>
                            <p class="mt-1 text-xs uppercase tracking-wider text-slate-400">
                                Menu Pilihan
                            </p>
                        </div>

                        <div>
                            <p class="text-3xl font-black text-amber-400">
                                {{ $promotions->count() }}
                            </p>
                            <p class="mt-1 text-xs uppercase tracking-wider text-slate-400">
                                Promo Aktif
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Hero Visual --}}
                <div class="hidden lg:block">
                    <div class="relative mx-auto max-w-md">
                        <div class="absolute -inset-4 rounded-[2.5rem] bg-gradient-to-r from-red-600/20 to-amber-600/20 blur-2xl"></div>

                        <div class="relative rounded-[2.5rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl">
                            <div class="rounded-2xl border border-slate-800/80 bg-slate-950 p-8 shadow-inner">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-amber-400">
                                        Pilihan Terbaik D'Celup
                                    </span>

                                    <span class="rounded-full bg-gradient-to-r from-red-600 to-amber-600 px-3 py-1 text-xs font-black text-white shadow-sm">
                                        Original
                                    </span>
                                </div>

                                <div class="my-10 flex justify-center">
                                    <div class="flex h-44 w-44 items-center justify-center overflow-hidden rounded-[2rem] border-2 border-amber-500/30 bg-slate-900 shadow-2xl">
                                        <img src="{{ asset('images/logo-dcelup.jpg') }}" alt="D'Celup Chicken Crispy" class="h-full w-full object-cover">
                                    </div>
                                </div>

                                <div>
                                    <p class="text-xl font-black text-white">
                                        D'Celup Chicken Crispy
                                    </p>
                                    <p class="mt-2 text-xs leading-5 text-slate-400">
                                        Gurih, renyah di luar, empuk dan juicy di dalam dengan bumbu celup istimewa.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Category Section --}}
    <section class="bg-slate-950 py-20 text-slate-100 border-b border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-400">
                        Kategori Menu
                    </p>

                    <h2 class="mt-2 text-3xl font-black tracking-tight text-white">
                        Jelajahi Kategori
                    </h2>

                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-400">
                        Temukan menu favorit berdasarkan kategori yang tersedia di D'Celup Chicken Crispy.
                    </p>
                </div>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($categories as $category)
                    <div class="group rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl transition duration-300 hover:-translate-y-1 hover:border-amber-500/40 hover:shadow-2xl">

                        <div class="flex items-center justify-between">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-amber-500/30 bg-amber-500/10 text-lg font-black text-amber-400">
                                {{ strtoupper(substr($category->name, 0, 1)) }}
                            </div>

                            <span class="rounded-full border border-slate-700 bg-slate-950 px-3 py-1 text-xs font-semibold text-slate-300">
                                {{ $category->products_count }} Menu
                            </span>
                        </div>

                        <h3 class="mt-6 text-lg font-bold text-white group-hover:text-amber-400 transition">
                            {{ $category->name }}
                        </h3>

                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-slate-400">
                            {{ $category->description ?: "Koleksi menu renyah pilihan D'Celup." }}
                        </p>
                    </div>
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-800 bg-slate-900/40 p-8 text-center sm:col-span-2 lg:col-span-3">
                        <p class="text-sm text-slate-400">
                            Belum terdapat kategori produk.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    {{-- Featured Products --}}
    <section id="produk" class="bg-slate-950 py-20 text-slate-100 border-b border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-400">
                        Pilihan Terbaik
                    </p>

                    <h2 class="mt-2 text-3xl font-black tracking-tight text-white">
                        Menu Unggulan
                    </h2>

                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-400">
                        Menu yang ditampilkan sebagai pilihan terfavorit di D'Celup.
                    </p>
                </div>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($featuredProducts as $product)
                    <article class="group overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/90 shadow-xl transition duration-300 hover:-translate-y-1 hover:border-slate-700 hover:shadow-2xl">

                        {{-- Product Image --}}
                        <a href="{{ route('products.show', $product) }}" class="block relative aspect-square overflow-hidden bg-slate-950">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-red-950/40 to-slate-900">
                                    <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-amber-500/30 bg-slate-950 text-3xl font-black text-amber-400">
                                        D
                                    </div>
                                </div>
                            @endif

                            <span class="absolute left-4 top-4 rounded-full bg-gradient-to-r from-red-600 to-amber-600 px-3 py-1 text-xs font-bold text-white shadow-sm">
                                Unggulan
                            </span>
                        </a>

                        {{-- Product Information --}}
                        <div class="p-5">
                            <p class="text-xs font-semibold uppercase tracking-wide text-amber-400">
                                {{ $product->category->name ?? "D'Celup" }}
                            </p>

                            <a href="{{ route('products.show', $product) }}">
                                <h3 class="mt-2 line-clamp-2 min-h-12 text-base font-bold text-white group-hover:text-amber-400 transition">
                                    {{ $product->name }}
                                </h3>
                            </a>

                            <div class="mt-4 flex items-end gap-2">
                                <span class="text-xl font-black text-amber-400">
                                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                </span>

                                @if ($product->compare_price)
                                    <span class="text-xs text-slate-500 line-through">
                                        Rp {{ number_format((float) $product->compare_price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-slate-800 pt-4 text-xs">
                                <span class="text-slate-400">
                                    Stok: <strong class="text-white">{{ $product->stock }} porsi</strong>
                                </span>

                                <a href="{{ route('products.show', $product) }}" class="font-bold text-amber-400 hover:text-amber-300">
                                    Lihat Detail →
                                </a>
                            </div>
                        </div>

                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-800 bg-slate-900/40 p-10 text-center sm:col-span-2 lg:col-span-4">
                        <p class="text-sm text-slate-400">
                            Belum terdapat menu unggulan.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    {{-- Latest Products --}}
    <section class="bg-slate-950 py-20 text-slate-100 border-b border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-amber-400">
                    Koleksi Terbaru
                </p>

                <h2 class="mt-2 text-3xl font-black tracking-tight text-white">
                    Menu Terbaru
                </h2>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($latestProducts as $product)
                    <article class="group overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/90 shadow-xl transition duration-300 hover:-translate-y-1 hover:border-slate-700 hover:shadow-2xl">

                        <a href="{{ route('products.show', $product) }}" class="block aspect-square overflow-hidden bg-slate-950">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-red-950/40 to-slate-900">
                                    <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-amber-500/30 bg-slate-950 text-3xl font-black text-amber-400">
                                        D
                                    </div>
                                </div>
                            @endif
                        </a>

                        <div class="p-5">
                            <p class="text-xs font-semibold uppercase tracking-wide text-amber-400">
                                {{ $product->category->name ?? "D'Celup" }}
                            </p>

                            <a href="{{ route('products.show', $product) }}">
                                <h3 class="mt-2 line-clamp-2 min-h-12 font-bold text-white group-hover:text-amber-400 transition">
                                    {{ $product->name }}
                                </h3>
                            </a>

                            <p class="mt-3 text-lg font-black text-amber-400">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </p>
                        </div>

                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-800 bg-slate-900/40 p-10 text-center sm:col-span-2 lg:col-span-4">
                        <p class="text-sm text-slate-400">
                            Belum terdapat menu.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    {{-- Promotion Section --}}
    <section id="promo" class="bg-slate-950 py-20 text-slate-100 border-b border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-400">
                        Penawaran Khusus
                    </p>

                    <h2 class="mt-2 text-3xl font-black tracking-tight text-white">
                        Promo D'Celup
                    </h2>
                </div>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @forelse ($promotions as $promotion)
                    <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/90 p-7 text-white shadow-xl">
                        <div class="flex items-start justify-between gap-5">
                            <div>
                                <span class="inline-flex rounded-full bg-gradient-to-r from-red-600 to-amber-600 px-3.5 py-1 text-xs font-bold text-white shadow-sm">
                                    {{ $promotion->type === 'percentage'
                                        ? $promotion->value . '% OFF'
                                        : 'Rp ' . number_format((float) $promotion->value, 0, ',', '.') . ' OFF' }}
                                </span>

                                <h3 class="mt-5 text-2xl font-black text-white">
                                    {{ $promotion->name }}
                                </h3>

                                <p class="mt-3 text-sm leading-6 text-slate-300">
                                    {{ $promotion->description ?: "Nikmati penawaran menarik dari D'Celup Chicken Crispy." }}
                                </p>
                            </div>

                            <div class="hidden h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-amber-500/30 bg-amber-500/10 text-amber-400 sm:flex">
                                <span class="text-2xl font-black">
                                    %
                                </span>
                            </div>
                        </div>

                        <div class="mt-7 border-t border-slate-800 pt-5">
                            <p class="text-xs uppercase tracking-wider text-slate-400">
                                Berlaku hingga
                            </p>

                            <p class="mt-1 text-sm font-bold text-amber-400">
                                {{ $promotion->end_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-800 bg-slate-900/40 p-10 text-center md:col-span-2">
                        <p class="text-sm text-slate-400">
                            Belum terdapat promo aktif saat ini.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-slate-950 py-20 text-slate-100">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-red-500/30 bg-gradient-to-r from-red-950/80 via-slate-900 to-amber-950/80 px-6 py-14 text-center sm:px-12 shadow-2xl">
                <p class="text-xs font-bold uppercase tracking-widest text-amber-400">
                    Mulai Sekarang
                </p>

                <h2 class="mx-auto mt-4 max-w-2xl text-3xl font-black tracking-tight text-white sm:text-4xl">
                    Nikmati Kelezatan Ayam Crispy D'Celup
                </h2>

                <p class="mx-auto mt-4 max-w-xl text-sm leading-6 text-slate-300">
                    Jelajahi katalog menu renyah dan pesan makanan favorit Anda sekarang.
                </p>

                <a href="{{ route('products.index') }}"
                   class="mt-8 inline-flex rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                    Jelajahi Menu Sekarang
                </a>
            </div>
        </div>
    </section>

@endsection
