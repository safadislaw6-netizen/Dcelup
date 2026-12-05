@extends('layouts.app')

@section('content')
@php
    $initialLat = $activeAddress->latitude ?? ($gpsPreview['latitude'] ?? -7.816500);
    $initialLng = $activeAddress->longitude ?? ($gpsPreview['longitude'] ?? 110.382200);
    $initialTitle = $activeAddress ? $activeAddress->displayTitle() : ($gpsPreview['label'] ?? 'Lokasi Peta Saat Ini');
    $initialAddress = $activeAddress ? $activeAddress->address : ($gpsPreview['address'] ?? 'Geser pin peta atau tekan Lokasi untuk mendeteksi alamat real-time');
@endphp

<div class="min-h-screen bg-slate-50 pb-14 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    {{-- Top Sticky Header Pencarian Lokasi (Gambar 2 Atas) --}}
    <div class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur-md dark:border-slate-800 dark:bg-slate-900/95">
        <div class="mx-auto flex max-w-4xl items-center gap-3 px-4 py-3 sm:px-6">
            <a href="{{ $redirectTo }}"
               class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-orange-600 transition hover:bg-orange-50 dark:text-amber-400 dark:hover:bg-slate-800"
               title="Kembali"
               aria-label="Kembali">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            {{-- Kotak Cari Lokasi Real-time --}}
            <div class="relative flex-1">
                <div class="flex items-center rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 focus-within:border-amber-500 focus-within:bg-white focus-within:ring-2 focus-within:ring-amber-500/20 dark:border-slate-700 dark:bg-slate-950 dark:focus-within:bg-slate-900">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input id="location-search-input"
                           type="search"
                           autocomplete="off"
                           placeholder="Cari lokasi, nama jalan, perumahan, atau landmark..."
                           class="ml-2 w-full border-0 bg-transparent p-0 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-0 dark:text-white dark:placeholder-slate-500">
                    <button type="button"
                            id="location-search-clear"
                            class="hidden ml-1 rounded-full p-0.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                            aria-label="Hapus pencarian">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Dropdown Hasil Pencarian Lokasi --}}
                <div id="location-search-results"
                     class="hidden absolute left-0 right-0 top-full z-50 mt-2 max-h-72 overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                </div>
            </div>

            <button type="button"
                    onclick="triggerRealtimeGps(true)"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-orange-200 bg-orange-50 text-orange-600 transition hover:bg-orange-100 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-400 dark:hover:bg-amber-500/20"
                    title="Deteksi Posisi GPS Saat Ini">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
            </button>
        </div>
    </div>

    <div class="mx-auto max-w-4xl space-y-5 px-4 pt-5 sm:px-6">

        {{-- Validasi Error --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-red-300 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-950/50 dark:text-red-300">
                <p class="font-bold">Periksa kembali data alamat:</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Bagian 1: Real-Time Google Maps + Strip "Antar Ke:" (Gambar 2 Atas) --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900/95 dark:shadow-xl">
            {{-- Toolbar Mode Peta & Live GPS --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-950/60">
                <div class="flex items-center gap-1.5">
                    <button type="button"
                            id="tab-interactive-map"
                            onclick="switchMapMode('interactive')"
                            class="rounded-lg bg-gradient-to-r from-red-600 to-amber-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition">
                        📍 Peta Interaktif (Pin)
                    </button>
                    <button type="button"
                            id="tab-google-embed"
                            onclick="switchMapMode('google')"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                        🗺️ Google Maps Live
                    </button>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button"
                            id="btn-live-watch"
                            onclick="toggleLiveGpsWatch()"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-300 bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <span id="live-gps-dot" class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        <span id="live-gps-text">Live GPS: Mati</span>
                    </button>

                    <a id="external-gmaps-link"
                       href="https://www.google.com/maps?q={{ $initialLat }},{{ $initialLng }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 transition hover:border-amber-500 hover:text-amber-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:text-amber-400">
                        Buka Maps ↗
                    </a>
                </div>
            </div>

            {{-- Kanvas Peta --}}
            <div class="relative">
                <div id="address-picker-map" class="relative z-10 h-60 w-full sm:h-72"></div>

                <div id="google-maps-embed-wrapper" class="hidden relative z-10 h-60 w-full sm:h-72 bg-slate-100 dark:bg-slate-950">
                    <iframe
                        id="google-maps-iframe"
                        src="https://maps.google.com/maps?q={{ $initialLat }},{{ $initialLng }}&hl=id&z=16&output=embed"
                        class="h-full w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>

                {{-- Badge Koordinat Real-Time --}}
                <div class="pointer-events-none absolute bottom-2 left-2 z-20 rounded-lg bg-slate-950/80 px-2.5 py-1 font-mono text-[11px] font-semibold text-amber-300 backdrop-blur">
                    <span id="live-coords-badge">{{ number_format((float) $initialLat, 6, '.', '') }}, {{ number_format((float) $initialLng, 6, '.', '') }}</span>
                </div>
            </div>

            {{-- Strip "Antar Ke:" & Tombol Lokasi (Persis Gambar 2) --}}
            <div class="border-t border-slate-200 p-4 sm:p-5 dark:border-slate-800">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 flex-1 items-start gap-2.5">
                        <span class="mt-0.5 shrink-0 text-red-600 dark:text-red-400">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-extrabold text-slate-900 sm:text-base dark:text-white">
                                Antar Ke: <span id="antar-ke-title">{{ $initialTitle }}</span>
                            </p>
                            <p id="antar-ke-address" class="mt-0.5 line-clamp-2 text-xs leading-relaxed text-slate-600 sm:text-sm dark:text-slate-400">
                                {{ $initialAddress }}
                            </p>
                        </div>
                    </div>

                    <button type="button"
                            id="btn-snap-gps"
                            onclick="triggerRealtimeGps(true)"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-bold text-sky-700 transition hover:bg-sky-100 dark:border-sky-500/30 dark:bg-sky-500/10 dark:text-sky-300 dark:hover:bg-sky-500/20">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 0v4m0-4h4m-4 0H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Lokasi</span>
                    </button>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2.5">
                    <button type="button"
                            onclick="openAddressModalFromMap()"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-4 py-2 text-xs font-bold text-white shadow-md shadow-red-600/20 transition hover:from-red-500 hover:to-amber-500 sm:text-sm">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan &amp; Gunakan Titik Ini
                    </button>

                    <span id="reverse-geocode-status" class="text-xs text-slate-500 dark:text-slate-400">
                        Klik peta atau geser pin merah untuk memilih titik pengantaran.
                    </span>
                </div>
            </div>
        </section>

        {{-- Bagian 2: Alamat Saya (Persis Gambar 2 Tengah) --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900/95 dark:shadow-xl">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3.5 dark:border-slate-800">
                <h2 class="text-base font-extrabold text-slate-900 sm:text-lg dark:text-white">
                    Alamat Saya
                </h2>

                <button type="button"
                        onclick="openNewAddressModal()"
                        class="inline-flex items-center gap-1.5 rounded-xl px-2.5 py-1.5 text-xs font-bold text-orange-600 transition hover:bg-orange-50 sm:text-sm dark:text-amber-400 dark:hover:bg-amber-500/10">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-orange-600 text-xs font-black text-white dark:bg-amber-500 dark:text-slate-950">+</span>
                    Tambahkan Alamat Baru
                </button>
            </div>

            @if ($addresses->isNotEmpty())
                <div class="divide-y divide-slate-100 dark:divide-slate-800" id="saved-addresses-list">
                    @foreach ($addresses as $index => $addr)
                        <div class="saved-address-row group flex items-start gap-3 py-4 {{ $index >= 3 ? 'hidden extra-address-row' : '' }}"
                             data-lat="{{ $addr->latitude }}"
                             data-lng="{{ $addr->longitude }}">
                            {{-- Kolom Kiri: Ikon Bookmark + Jarak Dinamis --}}
                            <div class="flex w-11 shrink-0 flex-col items-center pt-0.5 text-center">
                                <svg class="h-5 w-5 {{ $addr->is_active ? 'text-orange-600 dark:text-amber-400' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                </svg>
                                <span class="address-distance-label mt-1 text-[11px] font-semibold text-slate-500 dark:text-slate-400"
                                      data-lat="{{ $addr->latitude }}"
                                      data-lng="{{ $addr->longitude }}">
                                    {{ $addr->is_active ? '0m' : '...' }}
                                </span>
                            </div>

                            {{-- Tengah: Klik untuk memilih sebagai alamat aktif --}}
                            <form method="POST" action="{{ route('addresses.select', $addr) }}" class="min-w-0 flex-1">
                                @csrf
                                <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
                                <button type="submit" class="w-full text-left focus:outline-none">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-extrabold text-slate-900 transition group-hover:text-orange-600 sm:text-base dark:text-white dark:group-hover:text-amber-400">
                                            {{ $addr->displayTitle() }}
                                        </span>
                                        @if ($addr->is_active)
                                            <span class="rounded border border-orange-300 bg-orange-50 px-1.5 py-0.5 text-[10px] font-bold text-orange-700 dark:border-amber-500/40 dark:bg-amber-500/15 dark:text-amber-300">
                                                Terakhir Digunakan
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-600 sm:text-sm dark:text-slate-400">
                                        {{ $addr->address }}
                                    </p>
                                    <p class="mt-1.5 text-xs font-medium text-slate-700 dark:text-slate-300">
                                        {{ $addr->recipient_name }} | {{ $addr->recipient_phone }}
                                    </p>
                                </button>
                            </form>

                            {{-- Kanan: Ikon Pensil Edit --}}
                            <button type="button"
                                    onclick='openEditAddressModal(@json($addr))'
                                    class="shrink-0 rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-orange-600 dark:text-slate-500 dark:hover:bg-slate-800 dark:hover:text-amber-400"
                                    title="Edit Alamat">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>

                @if ($addresses->count() > 3)
                    <div class="border-t border-slate-100 pt-3 text-center dark:border-slate-800">
                        <button type="button"
                                id="btn-toggle-extra-addresses"
                                onclick="toggleExtraAddresses({{ $addresses->count() - 3 }})"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600 transition hover:text-orange-600 sm:text-sm dark:text-slate-400 dark:hover:text-amber-400">
                            <span id="extra-addresses-text">Lihat Lainnya ({{ $addresses->count() - 3 }})</span>
                            <svg id="extra-addresses-chevron" class="h-4 w-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>
                @endif
            @else
                <div class="py-8 text-center">
                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Anda belum memiliki alamat tersimpan.
                    </p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Klik <strong>+ Tambahkan Alamat Baru</strong> atau pilih lokasi dari peta &amp; saran lokasi terdekat di bawah.
                    </p>
                </div>
            @endif
        </section>

        {{-- Bagian 3: Saran Lokasi Terdekat (Persis Gambar 2 Bawah) --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900/95 dark:shadow-xl">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3 dark:border-slate-800">
                <h2 class="text-base font-extrabold text-slate-900 sm:text-lg dark:text-white">
                    Saran Lokasi Terdekat
                </h2>
                <span id="nearby-status-badge" class="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                    Memuat lokasi terdekat...
                </span>
            </div>

            <div id="nearby-locations-list" class="divide-y divide-slate-100 dark:divide-slate-800">
                <div class="py-6 text-center text-xs text-slate-500 dark:text-slate-400">
                    Sedang mencari titik lokasi terdekat dari koordinat peta Anda...
                </div>
            </div>
        </section>

    </div>
</div>

{{-- Modal Tambah / Edit Alamat --}}
<div id="address-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
     role="dialog"
     aria-modal="true"
     aria-labelledby="address-modal-title">
    <div class="w-full max-w-lg overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4 dark:border-slate-800">
            <h3 id="address-modal-title" class="text-lg font-extrabold text-slate-900 dark:text-white">
                Tambahkan Alamat Baru
            </h3>
            <button type="button"
                    onclick="closeAddressModal()"
                    class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-white"
                    aria-label="Tutup">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="address-modal-form" method="POST" action="{{ route('addresses.store') }}" class="space-y-4 p-6">
            @csrf
            <input type="hidden" name="_method" id="address-form-method" value="POST">
            <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">

            <div>
                <label for="modal-label" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                    Label Alamat / Nama Tempat
                </label>
                <input id="modal-label"
                       name="label"
                       type="text"
                       maxlength="120"
                       placeholder="Contoh: Rumah, Kost Putri, Perumahan Empire Regency"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="modal-recipient-name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                        Nama Penerima
                    </label>
                    <input id="modal-recipient-name"
                           name="recipient_name"
                           type="text"
                           required
                           maxlength="255"
                           value="{{ auth()->user()->name }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                </div>

                <div>
                    <label for="modal-recipient-phone" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                        Nomor Telepon / WhatsApp
                    </label>
                    <input id="modal-recipient-phone"
                           name="recipient_phone"
                           type="tel"
                           required
                           maxlength="30"
                           placeholder="085870121170"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                </div>
            </div>

            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="modal-address" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                        Alamat Lengkap
                    </label>
                    <button type="button"
                            onclick="fillModalFromCurrentPin()"
                            class="text-xs font-semibold text-orange-600 hover:underline dark:text-amber-400">
                        Ambil dari Titik Peta Saat Ini
                    </button>
                </div>
                <textarea id="modal-address"
                          name="address"
                          rows="3"
                          required
                          maxlength="2000"
                          placeholder="Jalan, Nomor Rumah, RT/RW, Kelurahan, Kecamatan, Patokan"
                          class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs dark:border-slate-800 dark:bg-slate-950/70">
                <div>
                    <span class="block text-[10px] font-bold uppercase text-slate-500">Latitude</span>
                    <input id="modal-latitude"
                           name="latitude"
                           type="text"
                           readonly
                           value="{{ $initialLat }}"
                           class="mt-0.5 w-full border-0 bg-transparent p-0 font-mono text-xs font-bold text-slate-800 focus:ring-0 dark:text-amber-400">
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase text-slate-500">Longitude</span>
                    <input id="modal-longitude"
                           name="longitude"
                           type="text"
                           readonly
                           value="{{ $initialLng }}"
                           class="mt-0.5 w-full border-0 bg-transparent p-0 font-mono text-xs font-bold text-slate-800 focus:ring-0 dark:text-amber-400">
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                <input id="modal-set-active"
                       type="checkbox"
                       name="set_active"
                       value="1"
                       checked
                       class="rounded border-slate-300 text-orange-600 focus:ring-orange-500">
                <span>Jadikan sebagai alamat pengiriman aktif sekarang</span>
            </label>

            <div class="flex items-center justify-between gap-3 border-t border-slate-200 pt-4 dark:border-slate-800">
                <div id="delete-address-container" class="hidden">
                    <button type="button"
                            onclick="submitDeleteAddress()"
                            class="rounded-xl border border-red-300 bg-red-50 px-3.5 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100 dark:border-red-500/30 dark:bg-red-950/50 dark:text-red-300">
                        Hapus Alamat
                    </button>
                </div>

                <div class="ml-auto flex items-center gap-2.5">
                    <button type="button"
                            onclick="closeAddressModal()"
                            class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-2 text-xs font-bold text-white shadow-md transition hover:from-red-500 hover:to-amber-500">
                        Simpan Alamat
                    </button>
                </div>
            </div>
        </form>

        <form id="delete-address-form" method="POST" action="" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    const defaultUserName = @json(auth()->user()->name);
    const defaultUserPhone = @json($activeAddress->recipient_phone ?? '');
    const storeUrl = @json(route('addresses.store'));
    const updateUrlTemplate = @json(route('addresses.update', ['address' => '__ID__']));
    const deleteUrlTemplate = @json(route('addresses.destroy', ['address' => '__ID__']));

    let pickerMap = null;
    let pickerMarker = null;
    let osmFallbackLayer = null;
    let googleTileLayer = null;
    let currentLat = {{ (float) $initialLat }};
    let currentLng = {{ (float) $initialLng }};
    let currentShortTitle = @json($initialTitle);
    let currentFullAddress = @json($initialAddress);
    let watchId = null;
    let searchDebounceTimer = null;
    let reverseDebounceTimer = null;

    function haversineMeters(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const toRad = d => d * Math.PI / 180;
        const dLat = toRad(lat2 - lat1);
        const dLon = toRad(lon2 - lon1);
        const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function formatDistance(meters) {
        if (meters < 1000) return `${Math.round(meters)}m`;
        return `${(meters / 1000).toFixed(1)}km`;
    }

    function refreshSavedAddressDistances() {
        document.querySelectorAll('.address-distance-label').forEach(el => {
            const lat = parseFloat(el.dataset.lat);
            const lng = parseFloat(el.dataset.lng);
            if (!isNaN(lat) && !isNaN(lng)) {
                const dist = haversineMeters(currentLat, currentLng, lat, lng);
                el.textContent = formatDistance(dist);
            }
        });
    }

    function initAddressPickerMap() {
        const container = document.getElementById('address-picker-map');
        if (!container || pickerMap) return;

        pickerMap = L.map('address-picker-map', { zoomControl: true }).setView([currentLat, currentLng], 17);

        // Gunakan tile Google Maps sebagai utama, otomatis fallback ke OpenStreetMap bila gagal memuat
        googleTileLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&hl=id&x={x}&y={y}&z={z}', {
            subdomains: ['0', '1', '2', '3'],
            maxZoom: 20,
            attribution: '&copy; Google Maps'
        });

        osmFallbackLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        });

        let switchedToOsm = false;
        googleTileLayer.on('tileerror', function () {
            if (!switchedToOsm) {
                switchedToOsm = true;
                pickerMap.removeLayer(googleTileLayer);
                osmFallbackLayer.addTo(pickerMap);
            }
        });
        googleTileLayer.addTo(pickerMap);

        const redPinIcon = L.divIcon({
            className: 'custom-red-pin',
            html: `<div style="display:flex;align-items:center;justify-content:center;width:32px;height:32px;filter:drop-shadow(0 3px 6px rgba(0,0,0,0.4));">
                <svg viewBox="0 0 24 24" fill="#dc2626" stroke="#ffffff" stroke-width="1.5" style="width:32px;height:32px;">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/>
                </svg>
            </div>`,
            iconSize: [32, 32],
            iconAnchor: [16, 32],
        });

        pickerMarker = L.marker([currentLat, currentLng], {
            draggable: true,
            icon: redPinIcon
        }).addTo(pickerMap);

        pickerMarker.on('dragend', function () {
            const pos = pickerMarker.getLatLng();
            setPinPosition(pos.lat, pos.lng, true, true);
        });

        pickerMap.on('click', function (e) {
            setPinPosition(e.latlng.lat, e.latlng.lng, true, true);
        });

        refreshSavedAddressDistances();
        fetchNearbyLocations(currentLat, currentLng);
    }

    function setPinPosition(lat, lng, doReverse = true, doNearby = true) {
        currentLat = parseFloat(lat);
        currentLng = parseFloat(lng);

        const latStr = currentLat.toFixed(6);
        const lngStr = currentLng.toFixed(6);

        if (pickerMarker) pickerMarker.setLatLng([currentLat, currentLng]);
        if (pickerMap) pickerMap.panTo([currentLat, currentLng]);

        const badge = document.getElementById('live-coords-badge');
        if (badge) badge.textContent = `${latStr}, ${lngStr}`;

        const extLink = document.getElementById('external-gmaps-link');
        if (extLink) extLink.href = `https://www.google.com/maps?q=${latStr},${lngStr}`;

        const iframe = document.getElementById('google-maps-iframe');
        if (iframe && !document.getElementById('google-maps-embed-wrapper').classList.contains('hidden')) {
            iframe.src = `https://maps.google.com/maps?q=${latStr},${lngStr}&hl=id&z=16&output=embed`;
        }

        refreshSavedAddressDistances();

        if (doReverse) {
            clearTimeout(reverseDebounceTimer);
            reverseDebounceTimer = setTimeout(() => reverseGeocodePin(currentLat, currentLng), 350);
        }

        if (doNearby) {
            fetchNearbyLocations(currentLat, currentLng);
        }
    }

    async function reverseGeocodePin(lat, lng) {
        const statusEl = document.getElementById('reverse-geocode-status');
        if (statusEl) statusEl.textContent = '⏳ Mendeteksi nama jalan & alamat...';

        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1&accept-language=id`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) throw new Error('Network error');
            const data = await res.json();
            const addr = data.address || {};

            const shortTitle = data.name || addr.road || addr.residential || addr.neighbourhood || addr.suburb || addr.village || 'Titik Lokasi Dipilih';
            const fullAddress = data.display_name || `${lat.toFixed(6)}, ${lng.toFixed(6)}`;

            updateSelectedLocationDisplay(shortTitle, fullAddress);
            if (statusEl) statusEl.textContent = 'Alamat titik peta diperbarui secara real-time.';
        } catch (e) {
            if (statusEl) statusEl.textContent = 'Koordinat dipilih. Anda dapat melengkapi detail alamat di form.';
        }
    }

    function updateSelectedLocationDisplay(title, fullAddress) {
        currentShortTitle = title;
        currentFullAddress = fullAddress;

        const titleEl = document.getElementById('antar-ke-title');
        const addrEl = document.getElementById('antar-ke-address');
        if (titleEl) titleEl.textContent = title;
        if (addrEl) addrEl.textContent = fullAddress;
    }

    async function fetchNearbyLocations(lat, lng) {
        const container = document.getElementById('nearby-locations-list');
        const badge = document.getElementById('nearby-status-badge');
        if (!container) return;

        if (badge) badge.textContent = 'Mencari lokasi sekitar...';

        try {
            const query = `[out:json][timeout:10];(node(around:450,${lat},${lng})["name"];way(around:450,${lat},${lng})["name"]["highway"];);out center 8;`;
            const res = await fetch(`https://overpass-api.de/api/interpreter?data=${encodeURIComponent(query)}`);
            if (!res.ok) throw new Error('Overpass error');
            const json = await res.json();

            const seen = new Set();
            const items = [];
            for (const el of (json.elements || [])) {
                const name = el.tags?.name;
                const elLat = el.lat ?? el.center?.lat;
                const elLng = el.lon ?? el.center?.lon;
                if (!name || !elLat || !elLng || seen.has(name.toLowerCase())) continue;
                seen.add(name.toLowerCase());
                const dist = haversineMeters(lat, lng, elLat, elLng);
                const street = el.tags?.['addr:street'] || el.tags?.['addr:suburb'] || currentFullAddress;
                items.push({ name, lat: elLat, lng: elLng, dist, address: street });
            }

            items.sort((a, b) => a.dist - b.dist);
            const topItems = items.slice(0, 6);

            if (topItems.length === 0) {
                renderFallbackNearby(lat, lng, container, badge);
                return;
            }

            container.innerHTML = '';
            topItems.forEach(item => {
                const row = document.createElement('button');
                row.type = 'button';
                row.className = 'flex w-full items-start gap-3 py-3.5 text-left transition hover:bg-slate-50 dark:hover:bg-slate-800/40 rounded-xl px-2';
                row.innerHTML = `
                    <div class="flex w-11 shrink-0 flex-col items-center pt-0.5 text-center">
                        <svg class="h-4 w-4 text-slate-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="mt-1 text-[11px] font-semibold text-slate-500 dark:text-slate-400">${formatDistance(item.dist)}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-900 dark:text-white">${escapeHtml(item.name)}</p>
                        <p class="mt-0.5 line-clamp-2 text-xs text-slate-600 dark:text-slate-400">${escapeHtml(item.address)}</p>
                    </div>
                    <span class="shrink-0 self-center text-xs font-bold text-orange-600 dark:text-amber-400">Pilih</span>
                `;
                row.addEventListener('click', () => {
                    setPinPosition(item.lat, item.lng, false, false);
                    updateSelectedLocationDisplay(item.name, item.address);
                    openAddressModalFromValues(item.name, item.address, item.lat, item.lng);
                });
                container.appendChild(row);
            });

            if (badge) badge.textContent = `${topItems.length} lokasi terdekat ditemukan`;
        } catch (err) {
            renderFallbackNearby(lat, lng, container, badge);
        }
    }

    function renderFallbackNearby(lat, lng, container, badge) {
        if (badge) badge.textContent = 'Lokasi sekitar peta';
        container.innerHTML = `
            <button type="button"
                    onclick="openAddressModalFromMap()"
                    class="flex w-full items-start gap-3 py-3.5 text-left transition hover:bg-slate-50 dark:hover:bg-slate-800/40 rounded-xl px-2">
                <div class="flex w-11 shrink-0 flex-col items-center pt-0.5 text-center">
                    <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="mt-1 text-[11px] font-semibold text-slate-500">0m</span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-slate-900 dark:text-white">${escapeHtml(currentShortTitle)}</p>
                    <p class="mt-0.5 line-clamp-2 text-xs text-slate-600 dark:text-slate-400">${escapeHtml(currentFullAddress)}</p>
                </div>
                <span class="shrink-0 self-center text-xs font-bold text-orange-600 dark:text-amber-400">Pilih</span>
            </button>
        `;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function triggerRealtimeGps(showAlertOnError = false) {
        if (!navigator.geolocation) {
            if (showAlertOnError) alert('Browser Anda tidak mendukung deteksi GPS real-time.');
            return;
        }

        const btn = document.getElementById('btn-snap-gps');
        const originalHtml = btn ? btn.innerHTML : '';
        if (btn) btn.innerHTML = '<span>⏳ GPS...</span>';

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                if (pickerMap) pickerMap.setZoom(17);
                setPinPosition(pos.coords.latitude, pos.coords.longitude, true, true);
                if (btn) btn.innerHTML = originalHtml;
            },
            function () {
                if (btn) btn.innerHTML = originalHtml;
                if (showAlertOnError) {
                    alert('Gagal mengakses GPS. Pastikan izin lokasi diaktifkan atau geser pin di peta secara manual.');
                }
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    function toggleLiveGpsWatch() {
        const textEl = document.getElementById('live-gps-text');
        const dotEl = document.getElementById('live-gps-dot');

        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
            watchId = null;
            if (textEl) textEl.textContent = 'Live GPS: Mati';
            if (dotEl) dotEl.classList.remove('animate-ping');
            return;
        }

        if (!navigator.geolocation) {
            alert('Perangkat tidak mendukung Live GPS tracking.');
            return;
        }

        if (textEl) textEl.textContent = 'Live GPS: Aktif';
        if (dotEl) dotEl.classList.add('animate-ping');

        watchId = navigator.geolocation.watchPosition(
            function (pos) {
                setPinPosition(pos.coords.latitude, pos.coords.longitude, true, false);
            },
            function () {
                if (watchId !== null) {
                    navigator.geolocation.clearWatch(watchId);
                    watchId = null;
                }
                if (textEl) textEl.textContent = 'Live GPS: Mati';
                if (dotEl) dotEl.classList.remove('animate-ping');
            },
            { enableHighAccuracy: true, maximumAge: 5000 }
        );
    }

    function switchMapMode(mode) {
        const interactiveEl = document.getElementById('address-picker-map');
        const googleWrap = document.getElementById('google-maps-embed-wrapper');
        const tabInteractive = document.getElementById('tab-interactive-map');
        const tabGoogle = document.getElementById('tab-google-embed');
        const iframe = document.getElementById('google-maps-iframe');

        if (mode === 'google') {
            interactiveEl.classList.add('hidden');
            googleWrap.classList.remove('hidden');
            iframe.src = `https://maps.google.com/maps?q=${currentLat.toFixed(6)},${currentLng.toFixed(6)}&hl=id&z=16&output=embed`;

            tabGoogle.className = 'rounded-lg bg-gradient-to-r from-red-600 to-amber-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition';
            tabInteractive.className = 'rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700';
        } else {
            googleWrap.classList.add('hidden');
            interactiveEl.classList.remove('hidden');
            if (pickerMap) setTimeout(() => pickerMap.invalidateSize(), 100);

            tabInteractive.className = 'rounded-lg bg-gradient-to-r from-red-600 to-amber-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition';
            tabGoogle.className = 'rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700';
        }
    }

    function toggleExtraAddresses(extraCount) {
        const rows = document.querySelectorAll('.extra-address-row');
        const textEl = document.getElementById('extra-addresses-text');
        const chevEl = document.getElementById('extra-addresses-chevron');
        const isHidden = rows[0]?.classList.contains('hidden');

        rows.forEach(r => r.classList.toggle('hidden'));
        if (textEl) textEl.textContent = isHidden ? 'Tampilkan Lebih Sedikit' : `Lihat Lainnya (${extraCount})`;
        if (chevEl) chevEl.classList.toggle('rotate-180', isHidden);
    }

    function openNewAddressModal() {
        openAddressModalFromValues('', '', currentLat, currentLng);
    }

    function openAddressModalFromMap() {
        openAddressModalFromValues(currentShortTitle, currentFullAddress, currentLat, currentLng);
    }

    function openAddressModalFromValues(label, address, lat, lng) {
        const modal = document.getElementById('address-modal');
        const form = document.getElementById('address-modal-form');
        const methodInput = document.getElementById('address-form-method');
        const titleEl = document.getElementById('address-modal-title');
        const deleteWrap = document.getElementById('delete-address-container');

        form.action = storeUrl;
        methodInput.value = 'POST';
        titleEl.textContent = 'Tambahkan Alamat Baru';
        deleteWrap.classList.add('hidden');

        document.getElementById('modal-label').value = label || '';
        document.getElementById('modal-recipient-name').value = defaultUserName;
        document.getElementById('modal-recipient-phone').value = defaultUserPhone;
        document.getElementById('modal-address').value = address || '';
        document.getElementById('modal-latitude').value = parseFloat(lat).toFixed(6);
        document.getElementById('modal-longitude').value = parseFloat(lng).toFixed(6);
        document.getElementById('modal-set-active').checked = true;

        modal.classList.remove('hidden');
    }

    function openEditAddressModal(addr) {
        const modal = document.getElementById('address-modal');
        const form = document.getElementById('address-modal-form');
        const methodInput = document.getElementById('address-form-method');
        const titleEl = document.getElementById('address-modal-title');
        const deleteWrap = document.getElementById('delete-address-container');
        const deleteForm = document.getElementById('delete-address-form');

        form.action = updateUrlTemplate.replace('__ID__', addr.id);
        methodInput.value = 'PATCH';
        titleEl.textContent = 'Ubah Alamat Tersimpan';
        deleteForm.action = deleteUrlTemplate.replace('__ID__', addr.id);
        deleteWrap.classList.remove('hidden');

        document.getElementById('modal-label').value = addr.label || '';
        document.getElementById('modal-recipient-name').value = addr.recipient_name || defaultUserName;
        document.getElementById('modal-recipient-phone').value = addr.recipient_phone || '';
        document.getElementById('modal-address').value = addr.address || '';
        document.getElementById('modal-latitude').value = parseFloat(addr.latitude).toFixed(6);
        document.getElementById('modal-longitude').value = parseFloat(addr.longitude).toFixed(6);
        document.getElementById('modal-set-active').checked = Boolean(addr.is_active);

        setPinPosition(addr.latitude, addr.longitude, false, false);
        updateSelectedLocationDisplay(addr.label || addr.address, addr.address);

        modal.classList.remove('hidden');
    }

    function closeAddressModal() {
        document.getElementById('address-modal').classList.add('hidden');
    }

    function fillModalFromCurrentPin() {
        document.getElementById('modal-label').value = document.getElementById('modal-label').value || currentShortTitle;
        document.getElementById('modal-address').value = currentFullAddress;
        document.getElementById('modal-latitude').value = currentLat.toFixed(6);
        document.getElementById('modal-longitude').value = currentLng.toFixed(6);
    }

    function submitDeleteAddress() {
        if (confirm('Yakin ingin menghapus alamat ini?')) {
            document.getElementById('delete-address-form').submit();
        }
    }

    // Autocomplete Pencarian Lokasi (Nominatim)
    document.addEventListener('DOMContentLoaded', function () {
        initAddressPickerMap();

        @if (!$activeAddress && empty($gpsPreview))
            triggerRealtimeGps(false);
        @endif

        const searchInput = document.getElementById('location-search-input');
        const clearBtn = document.getElementById('location-search-clear');
        const resultsBox = document.getElementById('location-search-results');

        if (searchInput && resultsBox) {
            searchInput.addEventListener('input', function () {
                const q = searchInput.value.trim();
                clearBtn.classList.toggle('hidden', q.length === 0);

                if (q.length < 3) {
                    resultsBox.classList.add('hidden');
                    resultsBox.innerHTML = '';
                    return;
                }

                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(async () => {
                    try {
                        const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&countrycodes=id&limit=6&accept-language=id&q=${encodeURIComponent(q)}`, {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!res.ok) return;
                        const places = await res.json();

                        if (!places.length) {
                            resultsBox.innerHTML = '<div class="p-4 text-center text-xs text-slate-500">Lokasi tidak ditemukan. Coba kata kunci jalan/kota lain.</div>';
                            resultsBox.classList.remove('hidden');
                            return;
                        }

                        resultsBox.innerHTML = '';
                        places.forEach(place => {
                            const title = place.name || place.display_name.split(',')[0];
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'flex w-full items-start gap-2.5 border-b border-slate-100 px-4 py-3 text-left last:border-0 hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/70';
                            btn.innerHTML = `
                                <span class="mt-0.5 text-orange-500">📍</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-bold text-slate-900 dark:text-white">${escapeHtml(title)}</p>
                                    <p class="line-clamp-2 text-xs text-slate-500 dark:text-slate-400">${escapeHtml(place.display_name)}</p>
                                </div>
                            `;
                            btn.addEventListener('click', () => {
                                resultsBox.classList.add('hidden');
                                searchInput.value = title;
                                if (pickerMap) pickerMap.setZoom(17);
                                setPinPosition(place.lat, place.lon, false, true);
                                updateSelectedLocationDisplay(title, place.display_name);
                            });
                            resultsBox.appendChild(btn);
                        });
                        resultsBox.classList.remove('hidden');
                    } catch (e) {
                        // Abaikan kesalahan jaringan sementara
                    }
                }, 400);
            });

            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                clearBtn.classList.add('hidden');
                resultsBox.classList.add('hidden');
                resultsBox.innerHTML = '';
            });

            document.addEventListener('click', function (e) {
                if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
                    resultsBox.classList.add('hidden');
                }
            });
        }
    });
</script>
@endpush
@endsection
