<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-wide text-slate-900 dark:text-white">
                    Pengaturan Alamat Outlet Toko
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Perbarui alamat dan titik lokasi Google Maps outlet D'Celup. Perubahan otomatis tampil di halaman portal dan checkout pelanggan.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="inline-flex w-fit items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    @php
        $initialLat = old('latitude', $storeSetting->latitude ?? -7.816500);
        $initialLng = old('longitude', $storeSetting->longitude ?? 110.382200);
        $currentMapsUrl = old('maps_url', $storeSetting->maps_url ?? $storeSetting->resolvedMapsUrl());
    @endphp

    <div class="min-h-screen bg-slate-50 py-8 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="rounded-2xl border border-red-300 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-950/50 dark:text-red-300">
                    <p class="font-bold">Periksa kembali data outlet berikut:</p>
                    <ul class="mt-1.5 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                {{-- Form Pengaturan Outlet --}}
                <section class="lg:col-span-2 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                    <form method="POST" action="{{ route('admin.store.update') }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="outlet_name" class="mb-2 block text-sm font-bold text-slate-800 dark:text-slate-200">
                                Nama Outlet / Toko
                            </label>
                            <input id="outlet_name"
                                   name="outlet_name"
                                   type="text"
                                   required
                                   maxlength="255"
                                   value="{{ old('outlet_name', $storeSetting->outlet_name) }}"
                                   placeholder="Contoh: Outlet Pusat D'Celup Chicken Crispy"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        </div>

                        <div>
                            <label for="outlet_address" class="mb-2 block text-sm font-bold text-slate-800 dark:text-slate-200">
                                Alamat Lengkap Outlet Toko
                            </label>
                            <textarea id="outlet_address"
                                      name="outlet_address"
                                      rows="3"
                                      required
                                      maxlength="2000"
                                      placeholder="Contoh: Jl. Sidokabul No. 8, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta"
                                      class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">{{ old('outlet_address', $storeSetting->outlet_address) }}</textarea>
                        </div>

                        {{-- Peta Interaktif Penentu Titik Lokasi Outlet --}}
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950/70">
                            <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">
                                        📍 Titik Lokasi Outlet di Peta (Google Maps)
                                    </p>
                                    <p class="text-xs text-slate-600 dark:text-slate-400">
                                        Cari lokasi, klik peta, atau geser pin merah untuk menentukan titik outlet secara akurat.
                                    </p>
                                </div>

                                <button type="button"
                                        onclick="detectStoreGps()"
                                        class="inline-flex w-fit items-center gap-1.5 rounded-xl border border-amber-400/50 bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-800 transition hover:bg-amber-200 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300 dark:hover:bg-amber-500/20">
                                    🎯 Lokasi Saat Ini
                                </button>
                            </div>

                            {{-- Cari Lokasi di Peta --}}
                            <div class="relative mb-3">
                                <input id="store-map-search"
                                       type="search"
                                       autocomplete="off"
                                       placeholder="Cari alamat atau nama jalan outlet..."
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                <div id="store-map-search-results"
                                     class="hidden absolute left-0 right-0 top-full z-30 mt-1 max-h-56 overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                                </div>
                            </div>

                            <div id="store-map" class="relative z-10 h-64 w-full rounded-xl border border-slate-300 dark:border-slate-800"></div>

                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label for="store_latitude" class="mb-1 block text-xs font-bold uppercase text-slate-500 dark:text-slate-400">
                                        Latitude
                                    </label>
                                    <input id="store_latitude"
                                           name="latitude"
                                           type="text"
                                           value="{{ $initialLat }}"
                                           class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 font-mono text-xs font-bold text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-amber-400">
                                </div>
                                <div>
                                    <label for="store_longitude" class="mb-1 block text-xs font-bold uppercase text-slate-500 dark:text-slate-400">
                                        Longitude
                                    </label>
                                    <input id="store_longitude"
                                           name="longitude"
                                           type="text"
                                           value="{{ $initialLng }}"
                                           class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 font-mono text-xs font-bold text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-amber-400">
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <label for="maps_url" class="block text-sm font-bold text-slate-800 dark:text-slate-200">
                                    Link Google Maps Toko
                                    <span class="text-xs font-normal text-slate-500">(Otomatis terisi dari peta atau tempel link manual)</span>
                                </label>
                                <a id="store-gmaps-test-link"
                                   href="{{ $currentMapsUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="text-xs font-bold text-amber-700 hover:underline dark:text-amber-400">
                                    Uji Link Maps ↗
                                </a>
                            </div>
                            <input id="maps_url"
                                   name="maps_url"
                                   type="url"
                                   maxlength="1000"
                                   value="{{ $currentMapsUrl }}"
                                   placeholder="https://www.google.com/maps?q=-7.816500,110.382200"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 font-mono text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        </div>

                        {{-- Pengaturan Radius Pengiriman & Biaya Ongkir Tambahan --}}
                        <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-4 dark:border-amber-500/30 dark:bg-amber-950/20">
                            <p class="text-sm font-bold text-slate-900 dark:text-white">
                                🛵 Radius Outlet &amp; Biaya Ongkir Tambahan
                            </p>
                            <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">
                                Pesanan antar di dalam radius gratis tidak dikenakan ongkir (Rp0). Jika melebihi radius, sistem otomatis menambahkan biaya ongkir pengiriman per km tambahan.
                            </p>

                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="free_shipping_radius_km" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                                        Radius Gratis Ongkir (km)
                                    </label>
                                    <input id="free_shipping_radius_km"
                                           name="free_shipping_radius_km"
                                           type="number"
                                           step="0.1"
                                           min="0"
                                           max="100"
                                           required
                                           value="{{ old('free_shipping_radius_km', $storeSetting->effectiveRadiusKm()) }}"
                                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                </div>

                                <div>
                                    <label for="extra_shipping_fee_per_km" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                                        Biaya Tambahan per Km (Rp)
                                    </label>
                                    <input id="extra_shipping_fee_per_km"
                                           name="extra_shipping_fee_per_km"
                                           type="number"
                                           step="500"
                                           min="0"
                                           max="500000"
                                           required
                                           value="{{ old('extra_shipping_fee_per_km', (int) $storeSetting->effectiveExtraFeePerKm()) }}"
                                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5 dark:border-slate-800">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                                Simpan Alamat Outlet Toko
                            </button>
                        </div>
                    </form>
                </section>

                {{-- Pratinjau Tampilan di Halaman Portal --}}
                <aside class="space-y-5">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-300 bg-amber-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
                            Pratinjau Portal Resmi
                        </span>

                        <h3 class="mt-3 text-base font-extrabold text-slate-900 dark:text-white">
                            Kontak &amp; Lokasi di Portal
                        </h3>

                        <div class="mt-4 rounded-2xl border border-slate-800 bg-slate-950 p-4 text-xs text-slate-300">
                            <p class="font-bold uppercase tracking-wider text-slate-200">Kontak &amp; Lokasi</p>
                            <a id="preview-portal-link"
                               href="{{ $currentMapsUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mt-3 block rounded-xl border border-slate-800 bg-slate-900/80 p-3 transition hover:border-amber-500/50">
                                <span id="preview-outlet-name" class="block font-bold text-amber-400">
                                    📍 {{ $storeSetting->outlet_name }} (Google Maps ↗)
                                </span>
                                <span id="preview-outlet-address" class="mt-1 block text-slate-300 leading-relaxed">
                                    {{ $storeSetting->outlet_address ?: 'Alamat lengkap belum diisi' }}
                                </span>
                            </a>
                            <p class="mt-3 text-slate-400">📞 WhatsApp: 0858-7012-1170</p>
                            <p class="mt-1 text-slate-400">🕒 Buka: 10.00 - 20.00 WIB</p>
                        </div>

                        <p class="mt-4 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                            Saat admin menyimpan perubahan, alamat outlet di halaman Portal, Footer, Checkout (Ambil di Tempat), dan Detail Pesanan otomatis terbarui.
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        let storeMap = null;
        let storeMarker = null;
        let storeRadiusCircle = null;
        let storeSearchTimer = null;

        function getRadiusMeters() {
            const km = parseFloat(document.getElementById('free_shipping_radius_km')?.value);
            return (!isNaN(km) && km >= 0 ? km : 2) * 1000;
        }

        function updateStoreCoordinates(lat, lng, updateAddressIfEmpty = true) {
            const latStr = parseFloat(lat).toFixed(6);
            const lngStr = parseFloat(lng).toFixed(6);
            const gmapsUrl = `https://www.google.com/maps?q=${latStr},${lngStr}`;

            document.getElementById('store_latitude').value = latStr;
            document.getElementById('store_longitude').value = lngStr;
            document.getElementById('maps_url').value = gmapsUrl;
            document.getElementById('store-gmaps-test-link').href = gmapsUrl;
            document.getElementById('preview-portal-link').href = gmapsUrl;

            if (storeMarker) storeMarker.setLatLng([latStr, lngStr]);
            if (storeRadiusCircle) storeRadiusCircle.setLatLng([latStr, lngStr]);
            if (storeMap) storeMap.panTo([latStr, lngStr]);

            if (updateAddressIfEmpty) {
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latStr}&lon=${lngStr}&accept-language=id`, {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(r => r.ok ? r.json() : null)
                    .then(data => {
                        if (data && data.display_name) {
                            const addrField = document.getElementById('outlet_address');
                            addrField.value = data.display_name;
                            syncStorePreview();
                        }
                    })
                    .catch(() => {});
            }
        }

        function syncStorePreview() {
            const nameVal = document.getElementById('outlet_name')?.value.trim() || "Outlet Pusat D'Celup Chicken Crispy";
            const addrVal = document.getElementById('outlet_address')?.value.trim() || 'Alamat lengkap belum diisi';
            const urlVal = document.getElementById('maps_url')?.value.trim() || '#';

            document.getElementById('preview-outlet-name').textContent = `📍 ${nameVal} (Google Maps ↗)`;
            document.getElementById('preview-outlet-address').textContent = addrVal;
            document.getElementById('preview-portal-link').href = urlVal;
            document.getElementById('store-gmaps-test-link').href = urlVal;
        }

        function detectStoreGps() {
            if (!navigator.geolocation) {
                alert('Perangkat tidak mendukung GPS.');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                pos => {
                    if (storeMap) storeMap.setZoom(17);
                    updateStoreCoordinates(pos.coords.latitude, pos.coords.longitude, true);
                },
                () => alert('Gagal mendeteksi GPS. Silakan cari alamat atau klik langsung di peta.'),
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }

        document.addEventListener('DOMContentLoaded', function () {
            const lat = parseFloat(document.getElementById('store_latitude').value) || -7.816500;
            const lng = parseFloat(document.getElementById('store_longitude').value) || 110.382200;

            storeMap = L.map('store-map').setView([lat, lng], 16);
            const gTile = L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&hl=id&x={x}&y={y}&z={z}', {
                subdomains: ['0', '1', '2', '3'],
                maxZoom: 20,
                attribution: '&copy; Google Maps'
            });
            const osmTile = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            });
            let switched = false;
            gTile.on('tileerror', () => {
                if (!switched) {
                    switched = true;
                    storeMap.removeLayer(gTile);
                    osmTile.addTo(storeMap);
                }
            });
            gTile.addTo(storeMap);

            storeMarker = L.marker([lat, lng], { draggable: true }).addTo(storeMap);
            storeRadiusCircle = L.circle([lat, lng], {
                color: '#f59e0b',
                fillColor: '#f59e0b',
                fillOpacity: 0.14,
                weight: 2,
                radius: getRadiusMeters()
            }).addTo(storeMap);

            document.getElementById('free_shipping_radius_km')?.addEventListener('input', () => {
                if (storeRadiusCircle) storeRadiusCircle.setRadius(getRadiusMeters());
            });

            storeMarker.on('dragend', () => {
                const pos = storeMarker.getLatLng();
                updateStoreCoordinates(pos.lat, pos.lng, true);
            });
            storeMap.on('click', e => {
                updateStoreCoordinates(e.latlng.lat, e.latlng.lng, true);
            });

            ['outlet_name', 'outlet_address', 'maps_url'].forEach(id => {
                document.getElementById(id)?.addEventListener('input', syncStorePreview);
            });

            const searchInput = document.getElementById('store-map-search');
            const resultsBox = document.getElementById('store-map-search-results');
            if (searchInput && resultsBox) {
                searchInput.addEventListener('input', () => {
                    const q = searchInput.value.trim();
                    if (q.length < 3) {
                        resultsBox.classList.add('hidden');
                        return;
                    }
                    clearTimeout(storeSearchTimer);
                    storeSearchTimer = setTimeout(async () => {
                        try {
                            const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&countrycodes=id&limit=5&accept-language=id&q=${encodeURIComponent(q)}`);
                            if (!res.ok) return;
                            const items = await res.json();
                            resultsBox.innerHTML = '';
                            if (!items.length) {
                                resultsBox.innerHTML = '<div class="p-3 text-xs text-slate-500">Lokasi tidak ditemukan.</div>';
                            } else {
                                items.forEach(item => {
                                    const btn = document.createElement('button');
                                    btn.type = 'button';
                                    btn.className = 'block w-full border-b border-slate-100 px-3.5 py-2.5 text-left text-xs hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800';
                                    btn.textContent = item.display_name;
                                    btn.addEventListener('click', () => {
                                        resultsBox.classList.add('hidden');
                                        searchInput.value = item.display_name;
                                        if (storeMap) storeMap.setZoom(17);
                                        document.getElementById('outlet_address').value = item.display_name;
                                        updateStoreCoordinates(item.lat, item.lon, false);
                                        syncStorePreview();
                                    });
                                    resultsBox.appendChild(btn);
                                });
                            }
                            resultsBox.classList.remove('hidden');
                        } catch (e) {}
                    }, 400);
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
