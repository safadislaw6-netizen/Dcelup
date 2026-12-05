<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-2.5 py-0.5 text-xs font-bold text-amber-400">
                        ADMIN
                    </span>
                    <h2 class="text-xl font-black text-white">
                        Detail Pesanan #{{ $order->order_number }}
                    </h2>
                </div>
                <p class="mt-1 text-sm text-slate-400">
                    Dibuat pada {{ $order->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.orders.index') }}"
                   class="inline-flex items-center rounded-xl border border-slate-700 bg-slate-900 px-4 py-2 text-sm font-semibold text-slate-200 shadow-sm transition hover:bg-slate-800 hover:text-white">
                    &larr; Kembali ke Kelola Pesanan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-950 py-8 text-slate-100">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi Flash --}}
            @if (session('success'))
                <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm font-medium text-emerald-400 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('info'))
                <div class="rounded-2xl border border-blue-500/30 bg-blue-500/10 p-4 text-sm font-medium text-blue-300 shadow-sm">
                    {{ session('info') }}
                </div>
            @endif

            {{-- Panel Kontrol Tahapan Alur Pesanan --}}
            <div class="overflow-hidden rounded-3xl border border-red-500/30 bg-gradient-to-r from-red-950/60 via-slate-900 to-amber-950/40 p-6 shadow-xl">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider
                            @if ($order->status === 'pending') border border-amber-500/30 bg-amber-500/10 text-amber-400
                            @elseif ($order->status === 'processing') border border-amber-500/30 bg-amber-500/10 text-amber-400
                            @elseif ($order->status === 'shipping') border border-cyan-500/30 bg-cyan-500/10 text-cyan-300
                            @elseif ($order->status === 'ready') border border-violet-500/30 bg-violet-500/10 text-violet-300
                            @elseif ($order->status === 'completed') border border-emerald-500/30 bg-emerald-500/10 text-emerald-400
                            @else border border-slate-700 bg-slate-800 text-slate-300 @endif">
                            Tahap Alur: {{ ucfirst($order->status) }}
                        </span>

                        <h3 class="mt-2 text-xl font-black text-white">
                            @if ($order->status === 'pending')
                                ⏳ Menunggu Dikonfirmasi Admin
                            @elseif ($order->status === 'processing')
                                🍳 Sedang Diproses (Dapur D'Celup)
                            @elseif ($order->status === 'shipping')
                                🛵 Pesanan Dalam Pengiriman Kurir
                            @elseif ($order->status === 'ready')
                                🏪 Makanan Siap Diambil di Gerai
                            @elseif ($order->status === 'completed')
                                🎉 Pesanan Selesai (Kurir Kembali ke Toko)
                            @else
                                {{ ucfirst($order->status) }}
                            @endif
                        </h3>

                        <p class="mt-1 text-sm text-slate-300">
                            @if ($order->status === 'pending')
                                Pesanan baru masuk. Silakan konfirmasi agar dapur mulai memasak dan status di pelanggan berubah menjadi <strong>Diproses</strong>.
                            @elseif ($order->status === 'processing')
                                Makanan sedang disiapkan di dapur. Jika sudah matang/selesai, klik tombol <strong>Pesanan Dikirim</strong> untuk mengabari pelanggan bahwa kurir sedang menuju lokasi.
                            @elseif ($order->status === 'shipping')
                                Kurir sedang membawa makanan ke lokasi pengantaran. Ketika kurir telah selesai mengantar dan <strong>kembali ke toko</strong>, klik tombol <strong>Selesaikan Pesanan</strong>.
                            @elseif ($order->status === 'ready')
                                Makanan siap di gerai. Setelah pelanggan mengambil makanan dan membayar, klik <strong>Selesaikan Pesanan</strong>.
                            @elseif ($order->status === 'completed')
                                Seluruh rangkaian pesanan ini telah selesai tuntas dan uang tunai telah diterima.
                            @endif
                        </p>
                    </div>

                    {{-- Tombol Aksi Tahapan --}}
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($order->status === 'pending')
                            <form method="POST" action="{{ route('admin.orders.confirm', $order) }}" onsubmit="return confirm('Konfirmasi pesanan #{{ $order->order_number }} agar mulai diproses di dapur?')">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                                    ✓ Konfirmasi Pesanan (Mulai Masak)
                                </button>
                            </form>
                        @elseif ($order->status === 'processing')
                            <form method="POST" action="{{ route('admin.orders.ship', $order) }}" onsubmit="return confirm('Makanan sudah jadi. Ubah status pesanan #{{ $order->order_number }} ke {{ ($order->delivery_type ?? 'delivery') === 'pickup' ? 'Siap Diambil' : 'Pesanan Dikirim' }}?')">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-5 py-3 text-sm font-bold text-white shadow-md transition hover:bg-cyan-500">
                                    @if (($order->delivery_type ?? 'delivery') === 'pickup')
                                        🏪 Makanan Jadi & Siap Diambil
                                    @else
                                        🛵 Pesanan Dikirim
                                    @endif
                                </button>
                            </form>
                        @elseif (in_array($order->status, ['shipping', 'ready']))
                            <form method="POST" action="{{ route('admin.orders.complete', $order) }}" onsubmit="return confirm('Selesaikan pesanan #{{ $order->order_number }} (kurir kembali ke toko dan pembayaran lunas)?')">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-md transition hover:bg-emerald-500">
                                    ✓ Selesaikan Pesanan (Kurir Kembali ke Toko)
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Panel Aksi Konfirmasi Pembayaran Admin --}}
            <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl {{ $order->payment_status === 'paid' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30' }}">
                                @if ($order->payment_status === 'paid')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @endif
                            </span>
                            <h3 class="text-lg font-bold text-white">
                                {{ $order->payment_status === 'paid' ? 'Pembayaran Telah Dikonfirmasi (Lunas)' : 'Verifikasi Pembayaran Pesanan' }}
                            </h3>
                        </div>

                        <p class="mt-2 text-sm text-slate-300">
                            @if ($order->payment_status === 'paid')
                                Pembayaran pesanan ini sebesar <strong class="text-amber-400">Rp{{ number_format((float) $order->total, 0, ',', '.') }}</strong> telah diverifikasi dan lunas.
                                @if ($order->confirmed_at)
                                    <span class="block text-xs text-slate-400 mt-0.5">Dikonfirmasi pada: {{ $order->confirmed_at->format('d M Y, H:i') }}</span>
                                @endif
                            @else
                                Pesanan ini berstatus <strong class="text-amber-400">Belum Dibayar</strong>. Pastikan pelanggan telah menyerahkan uang tunai sebesar <strong class="text-amber-400">Rp{{ number_format((float) $order->total, 0, ',', '.') }}</strong> sebelum mengonfirmasi pembayaran.
                            @endif
                        </p>
                    </div>

                    @if ($order->payment_status !== 'paid')
                        <form method="POST" action="{{ route('admin.orders.confirm-payment', $order) }}" onsubmit="return confirm('Apakah Anda yakin ingin mengonfirmasi pembayaran tunai pesanan ini sudah Lunas?')">
                            @csrf
                            <button type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 sm:w-auto">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                Konfirmasi Pembayaran Lunas
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Grid Konten Pesanan --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- Kolom Kiri: Detail Produk & Penerima --}}
                <div class="space-y-6 lg:col-span-2">

                    {{-- Daftar Produk --}}
                    <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/90 shadow-xl">
                        <div class="border-b border-slate-800 p-5">
                            <h3 class="text-base font-bold text-white">
                                Produk yang Dipesan
                            </h3>
                        </div>

                        <div class="divide-y divide-slate-800">
                            @forelse ($order->orderDetails as $detail)
                                <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <h4 class="font-bold text-white">
                                            {{ $detail->product_name }}
                                        </h4>
                                        @if ($detail->product_sku)
                                            <p class="text-xs text-slate-400">
                                                SKU: <span class="font-mono text-slate-300">{{ $detail->product_sku }}</span>
                                            </p>
                                        @endif
                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $detail->quantity }} unit &times; Rp{{ number_format((float) $detail->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div class="text-left sm:text-right">
                                        <p class="text-xs text-slate-400">Subtotal</p>
                                        <p class="font-black text-amber-400">
                                            Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <div class="p-5 text-sm text-slate-400">
                                    Tidak ada item pesanan tercatat.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Data Penerima / Pelanggan & Pengiriman --}}
                    <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <h3 class="text-base font-bold text-white">
                                Data Penerima & Pengiriman
                            </h3>

                            <div>
                                @if (($order->delivery_type ?? 'delivery') === 'pickup')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-xs font-bold text-amber-400">
                                        🏪 Ambil di Tempat (Takeaway)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1 text-xs font-bold text-cyan-300">
                                        🛵 Dikirim (Pesan Antar)
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-5 text-sm sm:grid-cols-2">
                            <div>
                                <p class="text-xs uppercase tracking-wider text-slate-400">Nama Pemesan / Penerima</p>
                                <p class="mt-1 font-semibold text-white">{{ $order->customer_name }}</p>
                            </div>

                            <div>
                                <p class="text-xs uppercase tracking-wider text-slate-400">Nomor Telepon / WhatsApp</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <span class="font-mono font-semibold text-amber-400">{{ $order->customer_phone }}</span>
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $order->customer_phone)) }}"
                                       target="_blank"
                                       class="inline-flex items-center rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-2 py-0.5 text-xs font-semibold text-emerald-400 hover:bg-emerald-500/20">
                                        WhatsApp ↗
                                    </a>
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs uppercase tracking-wider text-slate-400">
                                    {{ ($order->delivery_type ?? 'delivery') === 'pickup' ? 'Status Penyerahan' : 'Alamat Lengkap Pengiriman' }}
                                </p>
                                <p class="mt-1 whitespace-pre-line text-sm text-slate-300">{{ $order->customer_address }}</p>
                            </div>

                            @if (($order->delivery_type ?? 'delivery') === 'delivery')
                                <div class="sm:col-span-2 rounded-2xl border border-slate-800 bg-slate-950/80 p-4">
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <p class="text-xs font-bold uppercase tracking-wider text-amber-400">
                                                📍 Titik Lokasi Peta Pengantaran
                                            </p>
                                            @if ($order->latitude && $order->longitude)
                                                <p class="mt-1 text-xs text-slate-400">
                                                    Koordinat: <span class="font-mono font-semibold text-white">{{ $order->latitude }}, {{ $order->longitude }}</span>
                                                </p>
                                            @else
                                                <p class="mt-1 text-xs text-slate-400">
                                                    Berdasarkan teks alamat tertulis.
                                                </p>
                                            @endif
                                        </div>

                                        @php
                                            $gmapsTargetUrl = ($order->latitude && $order->longitude)
                                                ? ($order->maps_url ?? "https://www.google.com/maps?q={$order->latitude},{$order->longitude}")
                                                : "https://www.google.com/maps/search/?api=1&query=" . urlencode($order->customer_address);
                                        @endphp

                                        <a href="{{ $gmapsTargetUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-amber-500/30 bg-amber-500/10 px-4 py-2 text-xs font-bold text-amber-400 shadow-sm transition hover:bg-amber-500/20">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            Buka di Google Maps ↗
                                        </a>
                                    </div>

                                    @if ($order->latitude && $order->longitude)
                                        <div id="admin-map" class="mt-3 h-52 w-full rounded-xl border border-slate-800 shadow-inner"></div>
                                    @endif
                                </div>
                            @else
                                <div class="sm:col-span-2 rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4">
                                    <p class="text-xs font-bold text-amber-400">
                                        🏪 Ambil Langsung di Outlet D'Celup
                                    </p>
                                    <p class="mt-1 text-xs text-amber-300/80">
                                        Pelanggan akan mengambil makanan langsung ke gerai D'Celup Chicken Crispy saat makanan selesai disiapkan.
                                    </p>
                                </div>
                            @endif

                            @if ($order->notes)
                                <div class="sm:col-span-2 rounded-2xl border border-slate-800 bg-slate-950/80 p-3">
                                    <p class="text-xs font-semibold text-slate-400">Catatan Pesanan:</p>
                                    <p class="mt-1 text-sm text-slate-300">{{ $order->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- Kolom Kanan: Rincian Keuangan & Status --}}
                <div class="space-y-6">

                    {{-- Rincian Biaya --}}
                    <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                        <h3 class="text-base font-bold text-white">
                            Ringkasan Pembayaran
                        </h3>

                        <div class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between text-slate-400">
                                <span>Subtotal</span>
                                <span class="font-semibold text-white">Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between text-slate-400">
                                <span>Diskon</span>
                                <span class="font-semibold text-emerald-400">-Rp{{ number_format((float) $order->discount, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between text-slate-400">
                                <span>Biaya Pengiriman</span>
                                <span class="font-semibold text-slate-300">Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</span>
                            </div>

                            <div class="border-t border-slate-800 pt-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-white">Total Tagihan</span>
                                    <span class="text-2xl font-black text-amber-400">
                                        Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 border-t border-slate-800 pt-4">
                            <p class="text-xs uppercase tracking-wider text-slate-400">Metode Pembayaran</p>
                            <p class="mt-1 font-semibold text-white">Tunai (Bayar di Tempat)</p>
                        </div>
                    </div>

                    {{-- Informasi Log Pembayaran --}}
                    @php
                        $payment = $order->payments->sortByDesc('id')->first();
                    @endphp
                    @if ($payment)
                        <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                            <h3 class="text-sm font-bold text-white">
                                Informasi Transaksi Pembayaran
                            </h3>

                            <div class="mt-4 space-y-2 text-xs">
                                <div>
                                    <span class="text-slate-400">No. Pembayaran:</span>
                                    <span class="font-mono font-bold text-amber-400 ml-1">{{ $payment->payment_number }}</span>
                                </div>

                                <div>
                                    <span class="text-slate-400">Status Pembayaran:</span>
                                    <span class="font-bold ml-1 {{ $payment->status === 'paid' ? 'text-emerald-400' : 'text-amber-400' }}">
                                        {{ $payment->status === 'paid' ? 'LUNAS (Sudah Dikonfirmasi)' : 'BELUM DIBAYAR' }}
                                    </span>
                                </div>

                                @if ($payment->paid_at)
                                    <div>
                                        <span class="text-slate-400">Waktu Konfirmasi:</span>
                                        <span class="text-slate-300 ml-1">{{ $payment->paid_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                @endif

                                @if ($payment->notes)
                                    <div>
                                        <span class="text-slate-400">Catatan:</span>
                                        <span class="text-slate-300 ml-1">{{ $payment->notes }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>

            </div>

        </div>
    </div>

    @if ($order->latitude && $order->longitude)
        @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
        @endpush

        @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const lat = {{ $order->latitude }};
                const lng = {{ $order->longitude }};
                const mapContainer = document.getElementById('admin-map');
                if (!mapContainer) return;

                const map = L.map('admin-map').setView([lat, lng], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                const marker = L.marker([lat, lng]).addTo(map);
                marker.bindPopup("<b>Lokasi Pengantaran</b><br>{{ addslashes($order->customer_name) }}").openPopup();
                setTimeout(() => map.invalidateSize(), 200);
            });
        </script>
        @endpush
    @endif
</x-app-layout>
