@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 py-10 text-slate-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8">
            <a href="{{ route('cart.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-400 transition hover:text-amber-300">
                ← Kembali ke Keranjang
            </a>

            <h1 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl">
                Checkout Pesanan
            </h1>

            <p class="mt-2 text-sm text-slate-400">
                Periksa pesanan Anda dan lengkapi informasi penerima sebelum pesanan diantarkan atau disiapkan di gerai D'Celup.
            </p>
        </div>

        {{-- Notifikasi --}}
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-500/30 bg-red-500/10 p-5 text-sm text-red-300 shadow-sm">
                <p class="font-bold text-red-200">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-2xl border border-red-500/30 bg-red-500/10 p-5 text-sm font-medium text-red-300 shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

            {{-- Form data penerima --}}
            <section class="lg:col-span-2">
                <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl sm:p-8">
                    <h2 class="text-xl font-bold text-white">
                        Informasi Penerima
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Masukkan data yang benar untuk keperluan pemrosesan pesanan.
                    </p>

                    <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="mt-6 space-y-6">
                        @csrf

                        {{-- Pilihan Jenis Pengambilan / Pengiriman --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-200">
                                Metode Penyerahan Pesanan
                            </label>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="delivery-option-card relative flex cursor-pointer rounded-2xl border-2 border-slate-800 bg-slate-950/70 p-4 transition focus:outline-none hover:border-slate-700" id="card-delivery">
                                    <input type="radio" name="delivery_type" value="delivery" class="sr-only" {{ old('delivery_type', 'delivery') === 'delivery' ? 'checked' : '' }} onchange="toggleDeliveryType('delivery')">
                                    <div class="flex items-start gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-red-500/30 bg-gradient-to-br from-red-600/20 to-amber-600/20 text-xl text-amber-400">
                                            🛵
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-white">Dikirim (Pesan Antar)</p>
                                            <p class="mt-0.5 text-xs text-slate-400">Makanan diantar kurir ke titik lokasi peta Anda.</p>
                                        </div>
                                    </div>
                                </label>

                                <label class="delivery-option-card relative flex cursor-pointer rounded-2xl border-2 border-slate-800 bg-slate-950/70 p-4 transition focus:outline-none hover:border-slate-700" id="card-pickup">
                                    <input type="radio" name="delivery_type" value="pickup" class="sr-only" {{ old('delivery_type') === 'pickup' ? 'checked' : '' }} onchange="toggleDeliveryType('pickup')">
                                    <div class="flex items-start gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-amber-500/30 bg-amber-500/20 text-xl text-amber-400">
                                            🏪
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-white">Ambil di Tempat</p>
                                            <p class="mt-0.5 text-xs text-slate-400">Ambil langsung di Outlet D'Celup Chicken Crispy.</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        @php
                            $defaultRecipientName = old('customer_name', $activeAddress->recipient_name ?? auth()->user()->name);
                            $defaultRecipientPhone = old('customer_phone', $activeAddress->recipient_phone ?? '');
                            $defaultAddress = old('customer_address', $activeAddress->address ?? ($gpsPreview['address'] ?? ''));
                            $defaultLat = old('latitude', $activeAddress->latitude ?? ($gpsPreview['latitude'] ?? $storeSetting->effectiveLatitude()));
                            $defaultLng = old('longitude', $activeAddress->longitude ?? ($gpsPreview['longitude'] ?? $storeSetting->effectiveLongitude()));
                            $outletLat = $storeSetting->effectiveLatitude();
                            $outletLng = $storeSetting->effectiveLongitude();
                            $radiusKm = $storeSetting->effectiveRadiusKm();
                            $extraFeePerKm = $storeSetting->effectiveExtraFeePerKm();
                        @endphp

                        <div>
                            <label for="customer_name"
                                   class="mb-2 block text-sm font-semibold text-slate-300">
                                Nama Lengkap
                            </label>
                            <input
                                id="customer_name"
                                name="customer_name"
                                type="text"
                                value="{{ $defaultRecipientName }}"
                                autocomplete="name"
                                required
                                maxlength="255"
                                class="w-full rounded-xl border border-slate-800 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                                placeholder="Nama penerima pesanan"
                            >
                        </div>

                        <div>
                            <label for="customer_phone"
                                   class="mb-2 block text-sm font-semibold text-slate-300">
                                Nomor Telepon / WhatsApp
                            </label>
                            <input
                                id="customer_phone"
                                name="customer_phone"
                                type="tel"
                                value="{{ $defaultRecipientPhone }}"
                                autocomplete="tel"
                                required
                                maxlength="30"
                                class="w-full rounded-xl border border-slate-800 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                                placeholder="Contoh: 08xxxxxxxxxx"
                            >
                        </div>

                        {{-- Bagian Alamat & Peta jika DIKIRIM --}}
                        <div id="section-delivery" class="space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-amber-500/30 bg-amber-500/10 p-3.5 text-xs">
                                <div class="flex items-center gap-2 text-amber-300">
                                    <span>📍</span>
                                    <span>
                                        @if (!empty($activeAddress))
                                            Menggunakan alamat aktif: <strong class="text-white">{{ $activeAddress->displayTitle() }}</strong>
                                        @elseif (!empty($gpsPreview['address']))
                                            Menggunakan lokasi GPS terdeteksi
                                        @else
                                            Belum ada alamat tersimpan yang dipilih
                                        @endif
                                    </span>
                                </div>
                                <a href="{{ route('addresses.index', ['redirect_to' => route('checkout.index')]) }}"
                                   class="inline-flex items-center gap-1 rounded-lg bg-amber-500 px-3 py-1.5 font-bold text-slate-950 transition hover:bg-amber-400">
                                    Ganti / Pilih Alamat &rarr;
                                </a>
                            </div>

                            <div>
                                <label for="customer_address"
                                       class="mb-2 block text-sm font-semibold text-slate-300">
                                    Alamat Lengkap Pengiriman
                                </label>
                                <textarea
                                    id="customer_address"
                                    name="customer_address"
                                    rows="3"
                                    autocomplete="street-address"
                                    maxlength="2000"
                                    class="w-full rounded-xl border border-slate-800 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                                    placeholder="Contoh: Jl. Mawar No. 12 RT 02/03"
                                >{{ $defaultAddress }}</textarea>
                            </div>

                            <div>
                                <label for="address_landmark"
                                       class="mb-2 block text-sm font-semibold text-slate-300">
                                    Alamat Tambahan / Patokan
                                    <span class="font-normal text-slate-400">(Opsional)</span>
                                </label>
                                <input
                                    id="address_landmark"
                                    name="address_landmark"
                                    type="text"
                                    value="{{ old('address_landmark') }}"
                                    maxlength="500"
                                    class="w-full rounded-xl border border-slate-800 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                                    placeholder="Contoh: Rumah cat putih pagar hitam, depan Masjid Al-Ikhlas, lantai 2"
                                >
                            </div>

                            <input type="hidden" id="latitude" name="latitude" value="{{ $defaultLat }}">
                            <input type="hidden" id="longitude" name="longitude" value="{{ $defaultLng }}">

                            {{-- Info Jarak & Radius Ongkir dari Alamat Aktif --}}
                            <div id="shipping-radius-banner"
                                 class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs text-emerald-300">
                                Menghitung jarak dari {{ $storeSetting->outlet_name }} (Radius gratis ongkir: {{ rtrim(rtrim(number_format($radiusKm, 2, ',', '.'), '0'), ',') }} km)...
                            </div>
                        </div>

                        {{-- Bagian jika AMBIL DI TEMPAT --}}
                        <div id="section-pickup" class="hidden rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5">
                            <div class="flex items-start gap-3">
                                <span class="text-2xl">🏪</span>
                                <div class="flex-1">
                                    <h4 class="text-sm font-bold text-amber-300">
                                        Pengambilan Langsung di {{ $storeSetting->outlet_name }}
                                    </h4>
                                    @if (!empty($storeSetting->outlet_address))
                                        <p class="mt-1 text-xs font-semibold text-amber-100">
                                            📍 {{ $storeSetting->outlet_address }}
                                        </p>
                                    @endif
                                    <p class="mt-1 text-xs leading-5 text-amber-200/80">
                                        Pesanan akan segera disiapkan oleh kru D'Celup. Anda tidak perlu memasukkan alamat kirim. Cukup datang ke gerai dan tunjukkan Nomor Pesanan saat mengambil makanan.
                                    </p>
                                    <a href="{{ $storeSetting->resolvedMapsUrl() }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-amber-500/40 bg-amber-500/20 px-3 py-1.5 text-xs font-bold text-amber-300 transition hover:bg-amber-500/30">
                                        📍 Buka Lokasi Toko di Google Maps ↗
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="notes"
                                   class="mb-2 block text-sm font-semibold text-slate-300">
                                Catatan Pesanan
                                <span class="font-normal text-slate-500">(Opsional)</span>
                            </label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="3"
                                maxlength="1000"
                                class="w-full rounded-xl border border-slate-800 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                                placeholder="Contoh: Saus dipisah, ayam tidak terlalu pedas, dll."
                            >{{ old('notes') }}</textarea>
                        </div>

                        <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-4 text-sm leading-6 text-amber-300">
                            <strong>Informasi:</strong>
                            Tahap ini masih berupa formulir checkout.
                            Pesanan belum dibuat dan pembayaran belum diproses
                            sampai tombol checkout dihubungkan dengan proses penyimpanan pesanan.
                        </div>

                        {{-- Voucher Akun Pelanggan (Tanpa Kode Voucher) --}}
                        @php
                            $vouchersList = $voucherSummary['vouchers'] ?? [];
                            $shippingVoucher = $vouchersList[\App\Services\CustomerVoucherService::TYPE_SHIPPING] ?? null;
                            $foodVoucher = $vouchersList[\App\Services\CustomerVoucherService::TYPE_FOOD] ?? null;
                            $cycleTarget = (int) ($voucherSummary['purchases_per_cycle'] ?? 10);
                            $shippingVoucherAmount = (float) ($shippingVoucher['amount'] ?? 5000);
                            $foodVoucherAmount = (float) ($foodVoucher['amount'] ?? 5000);
                            $selectedVoucherOld = old('voucher_type', '');
                        @endphp

                        <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h3 class="text-sm font-bold text-white">
                                        🎟️ Voucher Pelanggan (Tanpa Kode)
                                    </h3>
                                    <p class="mt-0.5 text-xs text-slate-400">
                                        {{ $voucherSummary['period_label'] ?? 'Voucher Pengguna Baru (1x Pakai)' }} &bull; Terpakai di siklus ini atau setelah {{ $cycleTarget }}x pembelian otomatis terbuka lagi.
                                    </p>
                                </div>
                                <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-[11px] font-bold text-amber-300">
                                    Pembelian: {{ $voucherSummary['orders_count'] ?? 0 }}x ({{ $voucherSummary['orders_in_cycle'] ?? 0 }}/{{ $cycleTarget }})
                                </span>
                            </div>

                            <div class="mt-4 space-y-2.5">
                                {{-- Tidak Pakai Voucher --}}
                                <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-800 bg-slate-900/70 px-4 py-3 text-xs transition hover:border-slate-700">
                                    <div class="flex items-center gap-3">
                                        <input type="radio"
                                               name="voucher_type"
                                               value=""
                                               {{ $selectedVoucherOld === '' ? 'checked' : '' }}
                                               onchange="updateShippingEstimate()"
                                               class="h-4 w-4 text-amber-500 focus:ring-amber-500">
                                        <span class="font-semibold text-slate-200">Tidak menggunakan voucher</span>
                                    </div>
                                    <span class="text-slate-400">Rp 0</span>
                                </label>

                                {{-- Voucher Gratis Ongkir Rp 5.000 --}}
                                @if ($shippingVoucher)
                                    @php $canUseShippingVoucher = (bool) ($shippingVoucher['available'] ?? false); @endphp
                                    <label id="voucher-option-shipping"
                                           class="flex items-center justify-between gap-3 rounded-xl border px-4 py-3 text-xs transition {{ $canUseShippingVoucher ? 'cursor-pointer border-slate-800 bg-slate-900/70 hover:border-amber-500/50' : 'cursor-not-allowed border-slate-800/60 bg-slate-950/60 opacity-60' }}">
                                        <div class="flex items-start gap-3">
                                            <input type="radio"
                                                   id="radio-voucher-shipping"
                                                   name="voucher_type"
                                                   value="{{ \App\Services\CustomerVoucherService::TYPE_SHIPPING }}"
                                                   data-available="{{ $canUseShippingVoucher ? '1' : '0' }}"
                                                   {{ !$canUseShippingVoucher ? 'disabled' : '' }}
                                                   {{ $selectedVoucherOld === \App\Services\CustomerVoucherService::TYPE_SHIPPING && $canUseShippingVoucher ? 'checked' : '' }}
                                                   onchange="updateShippingEstimate()"
                                                   class="mt-0.5 h-4 w-4 text-amber-500 focus:ring-amber-500">
                                            <div>
                                                <div class="font-bold text-white">
                                                    🚚 {{ $shippingVoucher['title'] }} ({{ $shippingVoucher['benefit'] }})
                                                </div>
                                                <div id="voucher-shipping-note" class="mt-0.5 text-[11px] {{ $canUseShippingVoucher ? 'text-emerald-400' : 'text-red-400' }}">
                                                    {{ $shippingVoucher['status_label'] }}
                                                </div>
                                            </div>
                                        </div>
                                        <span class="shrink-0 rounded-lg border {{ $canUseShippingVoucher ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300' : 'border-red-500/30 bg-red-500/10 text-red-300' }} px-2.5 py-1 font-bold">
                                            {{ $canUseShippingVoucher ? '-Rp ' . number_format($shippingVoucherAmount, 0, ',', '.') . ' Ongkir' : (($shippingVoucher['is_active'] ?? true) ? 'Hangus' : 'Nonaktif') }}
                                        </span>
                                    </label>
                                @endif

                                {{-- Voucher Potongan Harga Makanan Rp 5.000 --}}
                                @if ($foodVoucher)
                                    @php $canUseFoodVoucher = (bool) ($foodVoucher['available'] ?? false); @endphp
                                    <label id="voucher-option-food"
                                           class="flex items-center justify-between gap-3 rounded-xl border px-4 py-3 text-xs transition {{ $canUseFoodVoucher ? 'cursor-pointer border-slate-800 bg-slate-900/70 hover:border-amber-500/50' : 'cursor-not-allowed border-slate-800/60 bg-slate-950/60 opacity-60' }}">
                                        <div class="flex items-start gap-3">
                                            <input type="radio"
                                                   id="radio-voucher-food"
                                                   name="voucher_type"
                                                   value="{{ \App\Services\CustomerVoucherService::TYPE_FOOD }}"
                                                   data-available="{{ $canUseFoodVoucher ? '1' : '0' }}"
                                                   {{ !$canUseFoodVoucher ? 'disabled' : '' }}
                                                   {{ $selectedVoucherOld === \App\Services\CustomerVoucherService::TYPE_FOOD && $canUseFoodVoucher ? 'checked' : '' }}
                                                   onchange="updateShippingEstimate()"
                                                   class="mt-0.5 h-4 w-4 text-amber-500 focus:ring-amber-500">
                                            <div>
                                                <div class="font-bold text-white">
                                                    🍗 {{ $foodVoucher['title'] }} ({{ $foodVoucher['benefit'] }})
                                                </div>
                                                <div class="mt-0.5 text-[11px] {{ $canUseFoodVoucher ? 'text-emerald-400' : 'text-red-400' }}">
                                                    {{ $foodVoucher['status_label'] }}
                                                </div>
                                            </div>
                                        </div>
                                        <span class="shrink-0 rounded-lg border {{ $canUseFoodVoucher ? 'border-amber-500/30 bg-amber-500/10 text-amber-300' : 'border-red-500/30 bg-red-500/10 text-red-300' }} px-2.5 py-1 font-bold">
                                            {{ $canUseFoodVoucher ? '-Rp ' . number_format($foodVoucherAmount, 0, ',', '.') . ' Menu' : (($foodVoucher['is_active'] ?? true) ? 'Hangus' : 'Nonaktif') }}
                                        </span>
                                    </label>
                                @endif
                            </div>
                        </div>

                        {{-- Metode Pembayaran --}}
                        <div>
                            <label for="payment_method"
                                class="mb-2 block text-sm font-semibold text-slate-300">
                                Metode Pembayaran
                            </label>

                            <select
                                id="payment_method"
                                name="payment_method"
                                required
                                class="w-full rounded-xl border border-slate-800 bg-slate-950 px-4 py-3 text-white outline-none transition focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                            >
                                <option value="cash" selected class="bg-slate-900 text-white">
                                    Tunai
                                </option>
                            </select>

                            <p class="mt-2 text-xs leading-5 text-slate-400">
                                Saat ini toko hanya menerima metode pembayaran <strong>Tunai</strong> (Cash / Bayar di Tempat).
                            </p>
                        </div>

                        {{-- Tombol Buat Pesanan --}}
                        <div class="mt-6 border-t border-slate-800 pt-6">
                            <button type="submit"
                                class="flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:ring-offset-slate-950">
                                Buat Pesanan
                            </button>
                            <p class="mt-3 text-center text-xs text-slate-400">
                                Periksa kembali data penerima dan metode pembayaran sebelum membuat pesanan.
                            </p>
                        </div>
                    </form>
                </div>
            </section>

            {{-- Ringkasan pesanan --}}
            <aside class="lg:col-span-1">
                <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl lg:sticky lg:top-24">
                    <h2 class="text-xl font-bold text-white">
                        Ringkasan Pesanan
                    </h2>

                    <div class="mt-6 space-y-5">
                        @foreach ($items as $item)
                            <div class="flex gap-4">
                                <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-800 bg-slate-950">
                                    @if ($item->product->image)
                                        <img
                                            src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product->name }}"
                                            class="h-full w-full object-cover"
                                        >
                                    @else
                                        <span class="text-xl font-bold text-amber-500/50">
                                            D
                                        </span>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-2 font-semibold text-white">
                                        {{ $item->product->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $item->quantity }} ×
                                        Rp{{ number_format($item->product->price, 0, ',', '.') }}
                                    </p>

                                    <p class="mt-1 font-bold text-amber-400">
                                        Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="my-6 border-t border-slate-800"></div>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-400">Jumlah item</span>
                            <span class="font-medium text-white">
                                {{ $items->sum('quantity') }} item
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-slate-400">Subtotal</span>
                            <span class="font-medium text-white">
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div id="summary-food-discount-row" class="hidden flex justify-between gap-4">
                            <span class="text-emerald-400">Potongan Makanan (Voucher)</span>
                            <span id="summary-food-discount" class="font-bold text-emerald-400">-Rp0</span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-slate-400">Biaya pengiriman</span>
                            <span id="summary-shipping-cost" class="text-right font-semibold text-emerald-400">
                                Gratis (Dalam radius {{ rtrim(rtrim(number_format($radiusKm, 2, ',', '.'), '0'), ',') }} km)
                            </span>
                        </div>
                    </div>

                    <div class="my-5 border-t border-slate-800"></div>

                    <div class="flex items-start justify-between gap-4">
                        <span class="font-bold text-slate-200">Total Pembayaran</span>
                        <span id="summary-grand-total" class="text-right text-xl font-black text-amber-400">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <a
                        href="{{ route('cart.index') }}"
                        class="mt-6 block w-full rounded-xl border border-slate-700 bg-slate-950/80 px-5 py-3 text-center font-semibold text-slate-300 transition hover:bg-slate-800 hover:text-white"
                    >
                        Ubah Keranjang
                    </a>
                </div>
            </aside>

        </div>
    </div>
</div>

{{-- Modal Notifikasi Konfirmasi Sebelum Memproses Checkout --}}
<div id="checkout-confirm-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm"
     role="dialog"
     aria-modal="true"
     aria-labelledby="checkout-confirm-title">
    <div class="w-full max-w-md overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900">
        <div class="border-b border-slate-200 bg-amber-50/70 px-6 py-5 dark:border-slate-800 dark:bg-slate-950/70">
            <div class="flex items-start gap-3.5">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-red-600 to-amber-500 text-xl text-white shadow-md">
                    ⚠️
                </div>
                <div>
                    <h3 id="checkout-confirm-title" class="text-base font-extrabold text-slate-900 sm:text-lg dark:text-white">
                        Apakah Anda sudah yakin dengan pesanan ini?
                    </h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                        Periksa kembali detail pesanan di bawah sebelum melanjutkan agar tidak terjadi kesalahan pengiriman atau salah tekan.
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-3.5 p-6 text-sm">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 space-y-2.5 dark:border-slate-800 dark:bg-slate-950/70">
                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-slate-500 dark:text-slate-400">Metode Penyerahan</span>
                    <span id="confirm-delivery-method" class="font-bold text-slate-900 dark:text-white text-right">-</span>
                </div>
                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-slate-500 dark:text-slate-400">Nama Penerima</span>
                    <span id="confirm-recipient" class="font-bold text-slate-900 dark:text-white text-right">-</span>
                </div>
                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-slate-500 dark:text-slate-400">Nomor WhatsApp</span>
                    <span id="confirm-phone" class="font-mono font-bold text-amber-600 dark:text-amber-400 text-right">-</span>
                </div>
                <div class="border-t border-slate-200 pt-2 text-xs dark:border-slate-800">
                    <span class="block text-slate-500 dark:text-slate-400">Alamat / Lokasi</span>
                    <span id="confirm-address" class="mt-0.5 block font-medium text-slate-800 dark:text-slate-200 leading-relaxed">-</span>
                </div>
                <div id="confirm-notes-wrap" class="hidden border-t border-slate-200 pt-2 text-xs dark:border-slate-800">
                    <span class="block text-slate-500 dark:text-slate-400">Catatan</span>
                    <span id="confirm-notes" class="mt-0.5 block italic text-slate-700 dark:text-slate-300">-</span>
                </div>
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-amber-300 bg-amber-50 px-4 py-3 dark:border-amber-500/30 dark:bg-amber-500/10">
                <div>
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-amber-800 dark:text-amber-300">
                        Total Pesanan ({{ $items->sum('quantity') }} item)
                    </span>
                    <span id="confirm-shipping-detail" class="text-xs text-amber-700 dark:text-amber-200/80">Ongkir: Rp0 &bull; Tunai</span>
                </div>
                <span id="confirm-grand-total" class="text-lg font-black text-amber-700 dark:text-amber-400">
                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex flex-col-reverse gap-2.5 pt-2 sm:flex-row">
                <button type="button"
                        onclick="closeCheckoutConfirmModal()"
                        class="flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-3 text-xs font-bold text-slate-700 transition hover:bg-slate-100 sm:w-1/2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    Periksa Kembali
                </button>
                <button type="button"
                        id="btn-confirm-checkout-submit"
                        onclick="confirmAndSubmitCheckout()"
                        class="flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-4 py-3 text-xs font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500 sm:w-1/2">
                    Ya, Yakin &amp; Buat Pesanan
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .delivery-option-card.active {
        border-color: #f59e0b !important;
        background-color: rgba(245, 158, 11, 0.1) !important;
        box-shadow: 0 0 15px rgba(245, 158, 11, 0.2);
    }
</style>
@endpush

@push('scripts')
<script>
    const outletLat = {{ (float) $outletLat }};
    const outletLng = {{ (float) $outletLng }};
    const freeRadiusKm = {{ (float) $radiusKm }};
    const extraFeePerKm = {{ (float) $extraFeePerKm }};
    const productSubtotal = {{ (float) $subtotal }};
    const shippingVoucherAmount = {{ (float) ($shippingVoucherAmount ?? 5000) }};
    const foodVoucherAmount = {{ (float) ($foodVoucherAmount ?? 5000) }};

    function formatRupiah(amount) {
        return 'Rp' + Math.round(amount).toLocaleString('id-ID');
    }

    function haversineKm(lat1, lng1, lat2, lng2) {
        const R = 6371.0;
        const toRad = d => d * Math.PI / 180;
        const dLat = toRad(lat2 - lat1);
        const dLng = toRad(lng2 - lng1);
        const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
        return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)) * 100) / 100;
    }

    function getShippingCalculation() {
        const checkedType = document.querySelector('input[name="delivery_type"]:checked')?.value || 'delivery';
        if (checkedType === 'pickup') {
            return { deliveryType: 'pickup', distanceKm: 0, withinRadius: true, excessKm: 0, shippingCost: 0 };
        }

        const lat = parseFloat(document.getElementById('latitude')?.value);
        const lng = parseFloat(document.getElementById('longitude')?.value);
        if (isNaN(lat) || isNaN(lng)) {
            return { deliveryType: 'delivery', distanceKm: 0, withinRadius: true, excessKm: 0, shippingCost: 0 };
        }

        const distanceKm = haversineKm(outletLat, outletLng, lat, lng);
        if (distanceKm <= freeRadiusKm) {
            return { deliveryType: 'delivery', distanceKm, withinRadius: true, excessKm: 0, shippingCost: 0 };
        }

        const excessKm = Math.max(1, Math.ceil(distanceKm - freeRadiusKm));
        return {
            deliveryType: 'delivery',
            distanceKm,
            withinRadius: false,
            excessKm,
            shippingCost: excessKm * extraFeePerKm
        };
    }

    function getVoucherBreakdown(calc) {
        const shippingRadio = document.getElementById('radio-voucher-shipping');
        const shippingWrapper = document.getElementById('voucher-option-shipping');
        const shippingNote = document.getElementById('voucher-shipping-note');

        if (shippingRadio && shippingRadio.dataset.available === '1') {
            const shippingApplicable = calc.deliveryType === 'delivery' && calc.shippingCost > 0;
            shippingRadio.disabled = !shippingApplicable;
            if (!shippingApplicable && shippingRadio.checked) {
                const noneRadio = document.querySelector('input[name="voucher_type"][value=""]');
                if (noneRadio) noneRadio.checked = true;
            }
            if (shippingWrapper) {
                shippingWrapper.classList.toggle('opacity-60', !shippingApplicable);
                shippingWrapper.classList.toggle('cursor-not-allowed', !shippingApplicable);
                shippingWrapper.classList.toggle('cursor-pointer', shippingApplicable);
            }
            if (shippingNote) {
                shippingNote.textContent = shippingApplicable
                    ? `Tersedia • Potong ongkir ${formatRupiah(shippingVoucherAmount)} otomatis`
                    : 'Aktif otomatis jika ongkir > Rp 0 (saat ini ongkir sudah gratis)';
            }
        }

        const selectedVoucher = document.querySelector('input[name="voucher_type"]:checked')?.value || '';
        let foodDiscount = 0;
        let shippingDiscount = 0;

        if (selectedVoucher === 'food_5000') {
            foodDiscount = Math.min(productSubtotal, foodVoucherAmount);
        } else if (selectedVoucher === 'shipping_5000' && calc.deliveryType === 'delivery' && calc.shippingCost > 0) {
            shippingDiscount = Math.min(calc.shippingCost, shippingVoucherAmount);
        }

        const finalShippingCost = Math.max(0, calc.shippingCost - shippingDiscount);
        const grandTotal = Math.max(0, productSubtotal - foodDiscount) + finalShippingCost;

        return {
            selectedVoucher,
            foodDiscount,
            shippingDiscount,
            finalShippingCost,
            grandTotal
        };
    }

    function updateShippingEstimate() {
        const calc = getShippingCalculation();
        const voucher = getVoucherBreakdown(calc);
        const banner = document.getElementById('shipping-radius-banner');
        const foodDiscountRow = document.getElementById('summary-food-discount-row');
        const foodDiscountEl = document.getElementById('summary-food-discount');
        const shippingSummaryEl = document.getElementById('summary-shipping-cost');
        const grandTotalEl = document.getElementById('summary-grand-total');

        if (foodDiscountRow && foodDiscountEl) {
            if (voucher.foodDiscount > 0) {
                foodDiscountRow.classList.remove('hidden');
                foodDiscountEl.textContent = `-${formatRupiah(voucher.foodDiscount)}`;
            } else {
                foodDiscountRow.classList.add('hidden');
            }
        }

        if (calc.deliveryType === 'pickup') {
            if (shippingSummaryEl) {
                shippingSummaryEl.textContent = 'Gratis (Ambil di Outlet)';
                shippingSummaryEl.className = 'text-right font-semibold text-emerald-400';
            }
            if (grandTotalEl) grandTotalEl.textContent = formatRupiah(voucher.grandTotal);
            return;
        }

        if (calc.withinRadius) {
            if (banner) {
                banner.className = 'mt-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2.5 text-xs text-emerald-300';
                banner.innerHTML = `✅ Jarak <strong>${calc.distanceKm.toFixed(2)} km</strong> dari outlet (Dalam radius gratis ${freeRadiusKm} km &mdash; <strong>Gratis Ongkir</strong>).`;
            }
            if (shippingSummaryEl) {
                shippingSummaryEl.textContent = `Gratis (Dalam radius ${freeRadiusKm} km)`;
                shippingSummaryEl.className = 'text-right font-semibold text-emerald-400';
            }
        } else {
            if (banner) {
                banner.className = 'mt-3 rounded-xl border border-red-500/40 bg-red-500/10 px-3.5 py-2.5 text-xs text-red-300';
                banner.innerHTML = `⚠️ Jarak <strong>${calc.distanceKm.toFixed(2)} km</strong> melebihi radius outlet ${freeRadiusKm} km (kelebihan <strong>${calc.excessKm} km</strong>). Dikenakan tambahan ongkir <strong>+${formatRupiah(calc.shippingCost)}</strong> (${formatRupiah(extraFeePerKm)}/km).`;
            }
            if (shippingSummaryEl) {
                if (voucher.shippingDiscount > 0) {
                    shippingSummaryEl.textContent = voucher.finalShippingCost > 0
                        ? `${formatRupiah(voucher.finalShippingCost)} (Voucher Ongkir -${formatRupiah(voucher.shippingDiscount)})`
                        : `Gratis (Voucher Ongkir -${formatRupiah(voucher.shippingDiscount)})`;
                    shippingSummaryEl.className = 'text-right font-bold text-emerald-400';
                } else {
                    shippingSummaryEl.textContent = `+${formatRupiah(calc.shippingCost)} (${calc.distanceKm.toFixed(2)} km)`;
                    shippingSummaryEl.className = 'text-right font-bold text-amber-400';
                }
            }
        }

        if (grandTotalEl) grandTotalEl.textContent = formatRupiah(voucher.grandTotal);
    }

    function toggleDeliveryType(type) {
        const cardDelivery = document.getElementById('card-delivery');
        const cardPickup = document.getElementById('card-pickup');
        const sectionDelivery = document.getElementById('section-delivery');
        const sectionPickup = document.getElementById('section-pickup');
        const addressInput = document.getElementById('customer_address');

        if (type === 'delivery') {
            if (cardDelivery) {
                cardDelivery.classList.add('active');
                cardDelivery.classList.remove('border-slate-800');
            }
            if (cardPickup) {
                cardPickup.classList.remove('active');
                cardPickup.classList.add('border-slate-800');
            }

            if (sectionDelivery) sectionDelivery.classList.remove('hidden');
            if (sectionPickup) sectionPickup.classList.add('hidden');
            if (addressInput) addressInput.setAttribute('required', 'required');
        } else {
            if (cardPickup) {
                cardPickup.classList.add('active');
                cardPickup.classList.remove('border-slate-800');
            }
            if (cardDelivery) {
                cardDelivery.classList.remove('active');
                cardDelivery.classList.add('border-slate-800');
            }

            if (sectionDelivery) sectionDelivery.classList.add('hidden');
            if (sectionPickup) sectionPickup.classList.remove('hidden');
            if (addressInput) addressInput.removeAttribute('required');
        }

        updateShippingEstimate();
    }

    let checkoutConfirmed = false;

    function openCheckoutConfirmModal() {
        const modal = document.getElementById('checkout-confirm-modal');
        const checkedType = document.querySelector('input[name="delivery_type"]:checked')?.value || 'delivery';
        const recipient = document.getElementById('customer_name')?.value.trim() || '-';
        const phone = document.getElementById('customer_phone')?.value.trim() || '-';
        const address = document.getElementById('customer_address')?.value.trim() || '-';
        const landmark = document.getElementById('address_landmark')?.value.trim() || '';
        const notes = document.getElementById('notes')?.value.trim() || '';

        const fullDeliveryAddress = landmark ? `${address} (Patokan: ${landmark})` : address;

        document.getElementById('confirm-delivery-method').textContent =
            checkedType === 'pickup' ? '🏪 Ambil di Tempat (Takeaway)' : '🛵 Dikirim (Pesan Antar)';
        document.getElementById('confirm-recipient').textContent = recipient;
        document.getElementById('confirm-phone').textContent = phone;
        document.getElementById('confirm-address').textContent =
            checkedType === 'pickup' ? @json($storeSetting->outlet_name . (!empty($storeSetting->outlet_address) ? ' - ' . $storeSetting->outlet_address : '')) : fullDeliveryAddress;

        const notesWrap = document.getElementById('confirm-notes-wrap');
        if (notes.length > 0) {
            document.getElementById('confirm-notes').textContent = notes;
            notesWrap.classList.remove('hidden');
        } else {
            notesWrap.classList.add('hidden');
        }

        const calc = getShippingCalculation();
        const voucher = getVoucherBreakdown(calc);
        const shippingDetailEl = document.getElementById('confirm-shipping-detail');
        const grandTotalEl = document.getElementById('confirm-grand-total');
        if (shippingDetailEl) {
            const parts = [];
            parts.push(voucher.finalShippingCost > 0
                ? `Ongkir: ${formatRupiah(voucher.finalShippingCost)}`
                : 'Ongkir: Gratis');
            if (voucher.foodDiscount > 0) {
                parts.push(`Voucher Makanan: -${formatRupiah(voucher.foodDiscount)}`);
            } else if (voucher.shippingDiscount > 0) {
                parts.push(`Voucher Ongkir: -${formatRupiah(voucher.shippingDiscount)}`);
            }
            parts.push('Tunai');
            shippingDetailEl.textContent = parts.join(' • ');
        }
        if (grandTotalEl) {
            grandTotalEl.textContent = formatRupiah(voucher.grandTotal);
        }

        modal.classList.remove('hidden');
    }

    function closeCheckoutConfirmModal() {
        document.getElementById('checkout-confirm-modal').classList.add('hidden');
    }

    function confirmAndSubmitCheckout() {
        const form = document.getElementById('checkout-form');
        const confirmBtn = document.getElementById('btn-confirm-checkout-submit');
        if (!form) return;

        checkoutConfirmed = true;
        if (confirmBtn) {
            confirmBtn.disabled = true;
            confirmBtn.textContent = '⏳ Memproses Pesanan...';
        }
        form.submit();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const checkedDelivery = document.querySelector('input[name="delivery_type"]:checked');
        const initialType = checkedDelivery ? checkedDelivery.value : 'delivery';
        toggleDeliveryType(initialType);

        const checkoutForm = document.getElementById('checkout-form');
        const modal = document.getElementById('checkout-confirm-modal');

        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function (e) {
                if (checkoutConfirmed) return;
                e.preventDefault();
                if (!checkoutForm.reportValidity()) return;
                openCheckoutConfirmModal();
            });
        }

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeCheckoutConfirmModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeCheckoutConfirmModal();
                }
            });
        }
    });
</script>
@endpush
@endsection
