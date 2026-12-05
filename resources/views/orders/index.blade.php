@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 py-10 text-slate-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-400">
                AKUN PELANGGAN
            </p>

            <h1 class="mt-2 text-3xl font-black tracking-tight text-white">
                Riwayat Pesanan
            </h1>

            <p class="mt-2 text-slate-400">
                Pantau pesanan dan status pembayaran produk Dcelup.
            </p>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-950/50 p-4 text-sm font-medium text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="mb-6 rounded-xl border border-blue-500/30 bg-blue-950/50 p-4 text-sm font-medium text-blue-300">
                {{ session('info') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-500/30 bg-red-950/50 p-4 text-sm font-medium text-red-300">
                {{ session('error') }}
            </div>
        @endif

        @auth
            @if (Auth::user()->isStaff())
                <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-red-500/30 bg-gradient-to-r from-red-950/60 to-slate-900 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2">
                        <span class="rounded-lg bg-gradient-to-r from-red-600 to-amber-600 px-2.5 py-1 text-xs font-bold text-white uppercase tracking-wider shadow-sm">
                            Mode Admin
                        </span>
                        <p class="text-sm font-medium text-slate-200">
                            Kelola dan konfirmasi pembayaran pesanan pelanggan secara langsung.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('orders.index', ['view' => 'all']) }}"
                           class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ ($viewMode ?? 'all') === 'all' ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-md' : 'border border-slate-700 bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                            Semua Pesanan Masuk
                        </a>
                        <a href="{{ route('orders.index', ['view' => 'my']) }}"
                           class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ ($viewMode ?? 'all') === 'my' ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-md' : 'border border-slate-700 bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                            Pesanan Saya
                        </a>
                        <a href="{{ route('admin.orders.index') }}"
                           class="rounded-lg border border-slate-700 bg-slate-800 px-3 py-1.5 text-xs font-bold text-amber-400 shadow-sm transition hover:border-amber-500 hover:text-white">
                            Buka Panel Kelola Pesanan &rarr;
                        </a>
                    </div>
                </div>
            @endif
        @endauth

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
        @endphp

        {{-- Daftar Pesanan --}}
        @forelse ($orders as $order)
            <div class="mb-5 overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/90 shadow-xl">

                {{-- Informasi pesanan --}}
                <div class="flex flex-col gap-4 border-b border-slate-800 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">
                            Nomor Pesanan
                        </p>

                        <p class="mt-1 font-bold text-amber-400">
                            {{ $order->order_number }}
                        </p>

                        <p class="mt-1 text-sm text-slate-400">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @if (($order->delivery_type ?? 'delivery') === 'pickup')
                            <span class="inline-flex items-center rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-300">
                                🏪 Ambil di Tempat
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full border border-blue-500/30 bg-blue-500/10 px-3 py-1.5 text-xs font-semibold text-blue-300">
                                🛵 Dikirim
                            </span>
                        @endif

                        @if ($order->status === 'shipping')
                            <span class="inline-flex items-center gap-1 rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1.5 text-xs font-bold text-cyan-300 ring-2 ring-cyan-400 animate-pulse">
                                🛵 Dalam Pengiriman
                            </span>
                        @elseif ($order->status === 'processing')
                            <span class="inline-flex items-center gap-1 rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3 py-1.5 text-xs font-bold text-indigo-300">
                                🍳 Diproses
                            </span>
                        @else
                            <span class="inline-flex rounded-full border border-slate-700 bg-slate-800 px-3 py-1.5 text-xs font-semibold text-slate-300">
                                {{ $orderStatuses[$order->status] ?? ucfirst($order->status) }}
                            </span>
                        @endif

                        <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-semibold
                            {{ $order->payment_status === 'paid'
                                ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300'
                                : ($order->payment_status === 'failed'
                                    ? 'border-red-500/30 bg-red-500/10 text-red-300'
                                    : ($order->payment_status === 'refunded'
                                        ? 'border-purple-500/30 bg-purple-500/10 text-purple-300'
                                        : 'border-amber-500/30 bg-amber-500/10 text-amber-300')) }}">
                            {{ $paymentStatuses[$order->payment_status] ?? ucfirst($order->payment_status) }}
                        </span>
                    </div>
                </div>

                {{-- Ringkasan pesanan --}}
                <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-slate-400">
                            Jumlah jenis produk
                        </p>

                        <p class="mt-1 font-medium text-white">
                            {{ $order->order_details_count }} jenis produk
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">
                            Total pesanan
                        </p>

                        <p class="mt-1 text-xl font-extrabold text-amber-400">
                            Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @auth
                            @if (Auth::user()->isStaff() && $order->payment_status !== 'paid')
                                <form method="POST" action="{{ route('admin.orders.confirm-payment', $order) }}" onsubmit="return confirm('Konfirmasi bahwa pesanan #{{ $order->order_number }} senilai Rp{{ number_format((float) $order->total, 0, ',', '.') }} sudah DIBAYAR LUNAS?')">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-emerald-500/30 bg-emerald-950/60 px-4 py-3 text-sm font-semibold text-emerald-300 shadow-sm transition hover:bg-emerald-900/80 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Konfirmasi Pembayaran
                                    </button>
                                </form>
                            @endif
                        @endauth

                        <a
                            href="{{ route('orders.show', $order) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-3 text-sm font-bold text-white shadow-md shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500"
                        >
                            Lihat Detail
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 12h14m-7-7 7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            {{-- Kondisi belum ada pesanan --}}
            <div class="rounded-2xl border border-dashed border-slate-800 bg-slate-900/50 px-6 py-16 text-center shadow-xl">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-800 text-amber-400">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-8 w-8"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 2-1.6L21 8H6"/>
                        <circle cx="10" cy="20" r="1"/>
                        <circle cx="18" cy="20" r="1"/>
                    </svg>
                </div>

                <h2 class="mt-5 text-xl font-bold text-gray-900">
                    Belum Ada Pesanan
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-gray-500">
                    Pesanan yang dibuat akan muncul di halaman ini.
                    Jelajahi katalog Dcelup untuk menemukan produk pilihan.
                </p>

                <a
                    href="{{ route('products.index') }}"
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                >
                    Jelajahi Produk
                </a>
            </div>
        @endforelse

        {{-- Pagination --}}
        @if ($orders->hasPages())
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif

        {{-- Kembali ke katalog --}}
        <div class="mt-8">
            <a href="{{ route('products.index') }}"
               class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                &larr; Kembali ke katalog produk
            </a>
        </div>

    </div>
</div>
@endsection
