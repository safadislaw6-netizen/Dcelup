@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 py-10 text-slate-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        @php
            $orderStatuses = [
                'pending' => 'Menunggu Konfirmasi',
                'confirmed' => 'Dikonfirmasi',
                'processing' => 'Diproses',
                'ready' => 'Siap Diambil',
                'shipping' => 'Dalam Pengiriman',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];

            $paymentStatuses = [
                'unpaid' => 'Belum Dibayar',
                'paid' => 'Sudah Dibayar',
                'failed' => 'Pembayaran Gagal',
                'refunded' => 'Dana Dikembalikan',
            ];

            $paymentMethods = [
                'bank_transfer' => 'Transfer Bank',
                'e_wallet' => 'Dompet Elektronik',
                'cash' => 'Tunai',
                'other' => 'Metode Lainnya',
            ];

            $payment = $order->payments->sortByDesc('id')->first();
        @endphp

        {{-- Navigasi kembali --}}
        <div class="mb-6">
            <a href="{{ route('orders.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-amber-400 hover:text-amber-300 transition">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m15 18-6-6 6-6"/>
                </svg>
                Kembali ke Riwayat Pesanan
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm font-medium text-emerald-400 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="mb-6 rounded-2xl border border-blue-500/30 bg-blue-500/10 p-4 text-sm font-medium text-blue-300 shadow-sm">
                {{ session('info') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-2xl border border-red-500/30 bg-red-500/10 p-4 text-sm font-medium text-red-400 shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        @auth
            @if (Auth::user()->isStaff())
                <div class="mb-8 overflow-hidden rounded-3xl border border-red-500/30 bg-gradient-to-r from-red-950/60 via-slate-900 to-amber-950/40 p-6 shadow-xl">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-lg bg-gradient-to-r from-red-600 to-amber-600 px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-white shadow-sm">
                                    Panel Kontrol Admin
                                </span>
                                <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-2.5 py-0.5 text-xs font-semibold text-amber-400">
                                    Status: {{ ucfirst($order->status) }}
                                </span>
                            </div>

                            <p class="mt-2 text-sm text-slate-300">
                                @if ($order->status === 'pending')
                                    Pesanan berstatus <strong>Menunggu Dikonfirmasi</strong>. Klik tombol konfirmasi agar pesanan berubah menjadi <strong>Diproses</strong> di akun pelanggan.
                                @elseif ($order->status === 'processing')
                                    Makanan sedang disiapkan di dapur. Jika sudah selesai, klik tombol <strong>Pesanan Dikirim</strong> agar pelanggan menerima notifikasi pengiriman.
                                @elseif ($order->status === 'shipping')
                                    Kurir sedang menuju alamat pelanggan. Ketika kurir telah kembali ke toko, klik tombol <strong>Selesaikan Pesanan</strong>.
                                @elseif ($order->status === 'ready')
                                    Makanan siap diambil di toko. Setelah diserahkan ke pelanggan, klik tombol <strong>Selesaikan Pesanan</strong>.
                                @elseif ($order->status === 'completed')
                                    Pesanan telah selesai tuntas dan transaksi ditutup.
                                @endif
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if ($order->status === 'pending')
                                <form method="POST" action="{{ route('admin.orders.confirm', $order) }}" onsubmit="return confirm('Konfirmasi pesanan #{{ $order->order_number }} agar mulai diproses di dapur?')">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                                        ✓ Konfirmasi Pesanan (Diproses)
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
                                        ✓ Selesaikan Pesanan (Kurir Kembali)
                                    </button>
                                </form>
                            @endif

                            @if ($order->payment_status !== 'paid')
                                <form method="POST" action="{{ route('admin.orders.confirm-payment', $order) }}" onsubmit="return confirm('Konfirmasi bahwa pesanan #{{ $order->order_number }} senilai Rp{{ number_format((float) $order->total, 0, ',', '.') }} sudah DIBAYAR LUNAS?')">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-500/40 bg-emerald-500/20 px-5 py-3 text-sm font-bold text-emerald-300 shadow-md transition hover:bg-emerald-500/30 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Konfirmasi Pembayaran Lunas
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        @endauth

        {{-- Notifikasi Status Pesanan untuk Pelanggan --}}
        @if ($order->status === 'shipping')
            <div class="mb-8 rounded-3xl border border-cyan-500/40 bg-gradient-to-r from-cyan-950/60 via-slate-900 to-slate-950 p-6 shadow-xl">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-cyan-600 text-3xl text-white shadow-md animate-bounce">
                        🛵
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="rounded-full bg-cyan-600 px-3 py-0.5 text-xs font-extrabold uppercase tracking-wider text-white">
                                NOTIFIKASI PENGANTARAN
                            </span>
                            <span class="flex h-2 w-2 rounded-full bg-cyan-400 animate-ping"></span>
                        </div>
                        <h3 class="mt-1 text-xl font-black text-white">
                            Pesanan Anda Dalam Pengiriman!
                        </h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-300">
                            Makanan Anda sudah selesai dimasak dan kurir D'Celup Chicken Crispy sedang dalam perjalanan mengantarkan pesanan ke alamat Anda. Mohon pastikan nomor telepon Anda dapat dihubungi dan siapkan uang pas jika memilih metode tunai.
                        </p>
                    </div>
                </div>
            </div>
        @elseif ($order->status === 'processing')
            <div class="mb-8 rounded-3xl border border-amber-500/30 bg-gradient-to-r from-amber-950/40 via-slate-900 to-slate-950 p-6 shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-2xl text-slate-950 shadow-sm font-bold">
                        🍳
                    </div>
                    <div>
                        <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-2.5 py-0.5 text-xs font-bold text-amber-400 uppercase tracking-wider">
                            Pesanan Diproses
                        </span>
                        <h3 class="mt-1 text-lg font-bold text-white">
                            Makanan Sedang Disiapkan di Dapur
                        </h3>
                        <p class="mt-1 text-sm text-slate-300">
                            Pesanan Anda telah dikonfirmasi oleh admin dan sedang digoreng renyah serta disiapkan dengan higienis oleh tim dapur D'Celup.
                        </p>
                    </div>
                </div>
            </div>
        @elseif ($order->status === 'pending')
            <div class="mb-8 rounded-3xl border border-amber-500/30 bg-gradient-to-r from-amber-950/40 via-slate-900 to-slate-950 p-6 shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-2xl text-slate-950 shadow-sm font-bold">
                        ⏳
                    </div>
                    <div>
                        <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-2.5 py-0.5 text-xs font-bold text-amber-400 uppercase tracking-wider">
                            Menunggu Konfirmasi
                        </span>
                        <h3 class="mt-1 text-lg font-bold text-white">
                            Menunggu Konfirmasi Admin Toko
                        </h3>
                        <p class="mt-1 text-sm text-slate-300">
                            Pesanan Anda telah diterima sistem. Kasir kami akan segera mengonfirmasi pesanan Anda agar dapat langsung dimasak di dapur.
                        </p>
                    </div>
                </div>
            </div>
        @elseif ($order->status === 'ready')
            <div class="mb-8 rounded-3xl border border-violet-500/40 bg-gradient-to-r from-violet-950/50 via-slate-900 to-slate-950 p-6 shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-2xl text-white shadow-sm">
                        🏪
                    </div>
                    <div>
                        <span class="rounded-full border border-violet-500/30 bg-violet-500/10 px-2.5 py-0.5 text-xs font-bold text-violet-300 uppercase tracking-wider">
                            Siap Diambil
                        </span>
                        <h3 class="mt-1 text-lg font-bold text-white">
                            Makanan Sudah Siap di Gerai!
                        </h3>
                        <p class="mt-1 text-sm text-slate-300">
                            Makanan Anda sudah matang dan siap diambil di outlet D'Celup Chicken Crispy. Silakan tunjukkan nomor pesanan saat pengambilan.
                        </p>
                    </div>
                </div>
            </div>
        @elseif ($order->status === 'completed')
            <div class="mb-8 rounded-3xl border border-emerald-500/40 bg-gradient-to-r from-emerald-950/50 via-slate-900 to-slate-950 p-6 shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-2xl text-white shadow-sm">
                        🎉
                    </div>
                    <div>
                        <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-0.5 text-xs font-bold text-emerald-400 uppercase tracking-wider">
                            Pesanan Selesai
                        </span>
                        <h3 class="mt-1 text-lg font-bold text-white">
                            Pesanan Telah Selesai
                        </h3>
                        <p class="mt-1 text-sm text-slate-300">
                            Pesanan telah berhasil diterima dan diselesaikan oleh admin (kurir telah kembali ke toko). Terima kasih atas pesanan Anda di D'Celup!
                        </p>
                    </div>
                </div>
            </div>
        @elseif ($order->status === 'cancelled')
            <div class="mb-8 rounded-3xl border border-red-500/40 bg-gradient-to-r from-red-950/50 via-slate-900 to-slate-950 p-6 shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-red-600 text-2xl text-white shadow-sm">
                        ✕
                    </div>
                    <div>
                        <span class="rounded-full border border-red-500/30 bg-red-500/10 px-2.5 py-0.5 text-xs font-bold text-red-400 uppercase tracking-wider">
                            Pesanan Dibatalkan
                        </span>
                        <h3 class="mt-1 text-lg font-bold text-white">
                            Pesanan Ini Telah Dibatalkan
                        </h3>
                        <p class="mt-1 text-sm text-slate-300">
                            Pesanan telah dibatalkan{{ $order->cancelled_at ? ' pada ' . $order->cancelled_at->format('d M Y, H:i') : '' }} dan stok produk telah dikembalikan ke toko.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-amber-400">
                    DETAIL TRANSAKSI
                </p>

                <h1 class="mt-2 text-3xl font-black tracking-tight text-white sm:text-4xl">
                    Detail Pesanan
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Pesanan dibuat pada
                    {{ $order->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <span class="inline-flex rounded-full border border-amber-500/30 bg-amber-500/10 px-3.5 py-1.5 text-xs font-bold text-amber-400">
                    {{ $orderStatuses[$order->status] ?? ucfirst($order->status) }}
                </span>

                <span class="inline-flex rounded-full border px-3.5 py-1.5 text-xs font-bold
                    {{ $order->payment_status === 'paid'
                        ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-400'
                        : ($order->payment_status === 'failed'
                            ? 'border-red-500/30 bg-red-500/10 text-red-400'
                            : ($order->payment_status === 'refunded'
                                ? 'border-purple-500/30 bg-purple-500/10 text-purple-300'
                                : 'border-amber-500/30 bg-amber-500/10 text-amber-400')) }}">
                    {{ $paymentStatuses[$order->payment_status] ?? ucfirst($order->payment_status) }}
                </span>
            </div>
        </div>

        {{-- Nomor Pesanan --}}
        <div class="mb-6 rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nomor Pesanan</p>

            <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="break-all font-mono text-2xl font-black text-amber-400">
                    {{ $order->order_number }}
                </p>

                <span class="text-xs text-slate-400">
                    {{ $order->orderDetails->sum('quantity') }} unit produk
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- Kolom kiri --}}
            <div class="space-y-6 lg:col-span-2">

                {{-- Produk yang dipesan --}}
                <section class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/90 shadow-xl">
                    <div class="border-b border-slate-800 px-6 py-5">
                        <h2 class="text-lg font-bold text-white">
                            Produk yang Dipesan
                        </h2>
                    </div>

                    <div class="divide-y divide-slate-800">
                        @forelse ($order->orderDetails as $detail)
                            <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-bold text-white">
                                        {{ $detail->product_name }}
                                    </h3>

                                    @if ($detail->product_sku)
                                        <p class="mt-1 text-xs text-slate-400">
                                            SKU: <span class="font-mono text-slate-300">{{ $detail->product_sku }}</span>
                                        </p>
                                    @endif

                                    <p class="mt-2 text-xs text-slate-400">
                                        {{ $detail->quantity }} unit
                                        &times;
                                        Rp{{ number_format((float) $detail->price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="sm:text-right">
                                    <p class="text-xs text-slate-400">Subtotal item</p>
                                    <p class="mt-1 font-black text-amber-400">
                                        Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-sm text-slate-400">
                                Detail produk tidak tersedia.
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- Informasi penerima & Pengiriman --}}
                <section class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="text-lg font-bold text-white">
                            Informasi Penerima & Pengiriman
                        </h2>

                        <div>
                            @if (($order->delivery_type ?? 'delivery') === 'pickup')
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-xs font-bold text-amber-400">
                                    🏪 Pengambilan di Tempat (Takeaway)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1 text-xs font-bold text-cyan-300">
                                    🛵 Dikirim (Pesan Antar)
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 space-y-5 text-sm">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-400">Nama Penerima</p>
                            <p class="mt-1 font-semibold text-white">
                                {{ $order->customer_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-400">Nomor Telepon</p>
                            <p class="mt-1 font-mono font-semibold text-amber-400">
                                {{ $order->customer_phone }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-400">
                                {{ ($order->delivery_type ?? 'delivery') === 'pickup' ? 'Informasi Lokasi Pengambilan' : 'Alamat Pengiriman' }}
                            </p>
                            <p class="mt-1 whitespace-pre-line leading-6 text-slate-300">{{ $order->customer_address }}</p>
                            @if (($order->delivery_type ?? 'delivery') === 'pickup')
                                <a href="{{ $storeSetting->resolvedMapsUrl() }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="mt-2.5 inline-flex items-center gap-1.5 rounded-lg border border-amber-500/30 bg-amber-500/10 px-3 py-1.5 text-xs font-bold text-amber-400 transition hover:bg-amber-500/20">
                                    📍 Buka Lokasi Toko di Google Maps ↗
                                </a>
                            @endif
                        </div>

                        @if (($order->delivery_type ?? 'delivery') === 'delivery' && $order->latitude && $order->longitude)
                            <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-4">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-amber-400">
                                            📍 Titik Lokasi Peta Terpilih
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-400">
                                            Koordinat: <span class="font-mono font-semibold text-white">{{ $order->latitude }}, {{ $order->longitude }}</span>
                                        </p>
                                    </div>

                                    <a href="{{ $order->maps_url ?? 'https://www.google.com/maps?q=' . $order->latitude . ',' . $order->longitude }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-amber-500/30 bg-amber-500/10 px-3 py-1.5 text-xs font-bold text-amber-400 shadow-sm hover:bg-amber-500/20">
                                        Buka di Google Maps ↗
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if ($order->notes)
                            <div>
                                <p class="text-xs uppercase tracking-wider text-slate-400">Catatan Pesanan</p>
                                <p class="mt-1 whitespace-pre-line leading-6 text-slate-300">{{ $order->notes }}</p>
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            {{-- Kolom kanan --}}
            <div class="space-y-6">

                {{-- Ringkasan pembayaran --}}
                <section class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                    <h2 class="text-lg font-bold text-white">
                        Ringkasan Pembayaran
                    </h2>

                    <div class="mt-5 space-y-4">
                        <div class="flex items-start justify-between gap-4 text-sm">
                            <span class="text-slate-400">Subtotal</span>
                            <span class="text-right font-semibold text-white">
                                Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex items-start justify-between gap-4 text-sm">
                            <span class="text-slate-400">Diskon Makanan</span>
                            <span class="text-right font-semibold text-emerald-400">
                                -Rp{{ number_format((float) $order->discount, 0, ',', '.') }}
                            </span>
                        </div>

                        @if ((float) ($order->shipping_discount ?? 0) > 0)
                            <div class="flex items-start justify-between gap-4 text-sm">
                                <span class="text-slate-400">Voucher Gratis Ongkir</span>
                                <span class="text-right font-semibold text-emerald-400">
                                    -Rp{{ number_format((float) $order->shipping_discount, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif

                        <div class="flex items-start justify-between gap-4 text-sm">
                            <span class="text-slate-400">Biaya Pengiriman</span>
                            <span class="text-right font-semibold text-slate-300">
                                Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}
                            </span>
                        </div>

                        @if (!empty($order->voucher_label))
                            <div class="flex items-start justify-between gap-4 text-xs">
                                <span class="text-slate-400">Voucher Digunakan</span>
                                <span class="text-right font-semibold text-amber-300">{{ $order->voucher_label }}</span>
                            </div>
                        @endif

                        <div class="border-t border-slate-800 pt-4">
                            <div class="flex items-start justify-between gap-4">
                                <span class="font-bold text-white">Total</span>
                                <span class="text-right text-2xl font-black text-amber-400">
                                    Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Informasi pembayaran --}}
                <section class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                    <h2 class="text-lg font-bold text-white">
                        Informasi Pembayaran
                    </h2>

                    @if ($payment)
                        <div class="mt-5 space-y-4 text-sm">
                            <div>
                                <p class="text-xs uppercase tracking-wider text-slate-400">Nomor Pembayaran</p>
                                <p class="mt-1 break-all font-mono font-bold text-amber-400">
                                    {{ $payment->payment_number }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs uppercase tracking-wider text-slate-400">Metode</p>
                                <p class="mt-1 font-semibold text-white">
                                    {{ $paymentMethods[$payment->method] ?? ucfirst($payment->method) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs uppercase tracking-wider text-slate-400">Status Pembayaran</p>
                                <p class="mt-1 font-bold text-amber-400">
                                    {{ $paymentStatuses[$payment->status] ?? ucfirst($payment->status) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs uppercase tracking-wider text-slate-400">Nominal</p>
                                <p class="mt-1 font-black text-amber-400">
                                    Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}
                                </p>
                            </div>

                            @if ($payment->transaction_reference)
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-slate-400">Referensi Transaksi</p>
                                    <p class="mt-1 break-all font-mono text-slate-300">
                                        {{ $payment->transaction_reference }}
                                    </p>
                                </div>
                            @endif

                            @if ($payment->paid_at)
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-slate-400">Waktu Pembayaran</p>
                                    <p class="mt-1 text-slate-300">
                                        {{ $payment->paid_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        @if ($payment->status === 'pending')
                            <div class="mt-5 rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4">
                                <p class="text-sm font-bold text-amber-400">
                                    Pembayaran Menunggu Konfirmasi
                                </p>
                                <p class="mt-1 text-xs leading-5 text-amber-300/80">
                                    Ikuti instruksi kasir/kurir resmi dari pihak D'Celup.
                                    Status ini belum menunjukkan bahwa pembayaran telah diterima.
                                </p>
                            </div>
                        @endif
                    @else
                        <p class="mt-4 text-sm leading-6 text-slate-400">
                            Informasi pembayaran belum tersedia untuk pesanan ini.
                        </p>
                    @endif
                </section>

                {{-- Tombol navigasi --}}
                <a href="{{ route('orders.index') }}"
                   class="flex w-full items-center justify-center rounded-xl border border-slate-700 bg-slate-950/80 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-slate-800 hover:text-white">
                    Kembali ke Riwayat Pesanan
                </a>

                @auth
                    @if (!Auth::user()->isStaff() && (int) $order->user_id === (int) Auth::id() && in_array($order->status, ['pending', 'confirmed'], true))
                        <form method="POST"
                              action="{{ route('orders.cancel', $order) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan #{{ $order->order_number }}?')">
                            @csrf
                            <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-300 bg-red-50 px-5 py-3 text-sm font-bold text-red-700 transition hover:bg-red-600 hover:text-white dark:border-red-500/40 dark:bg-red-950/40 dark:text-red-300 dark:hover:bg-red-600 dark:hover:text-white">
                                Batalkan Pesanan
                            </button>
                        </form>
                    @endif
                @endauth

                <a href="{{ route('products.index') }}"
                   class="flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                    Belanja Produk Lainnya
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
