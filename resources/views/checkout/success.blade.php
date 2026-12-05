@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 py-10 text-slate-100">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

        {{-- Status pesanan --}}
        <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 text-center shadow-xl sm:p-10">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-400 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-10 w-10"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2.5">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h1 class="mt-5 text-3xl font-black tracking-tight text-white sm:text-4xl">
                Pesanan Berhasil Dibuat!
            </h1>

            <p class="mt-3 text-sm text-slate-400">
                Terima kasih telah berbelanja di D'Celup Chicken Crispy.
                Simpan nomor pesanan berikut untuk keperluan pengecekan transaksi dan konfirmasi kurir/kasir.
            </p>

            <div class="mx-auto mt-6 max-w-md rounded-2xl border border-slate-800 bg-slate-950/80 p-5 shadow-inner">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nomor Pesanan</p>

                <p class="mt-2 break-all font-mono text-2xl font-black tracking-wide text-amber-400">
                    {{ $order->order_number }}
                </p>

                <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Status Pesanan</p>

                <span class="mt-2 inline-flex items-center gap-1.5 rounded-full border border-amber-500/30 bg-amber-500/10 px-3.5 py-1 text-xs font-bold text-amber-400">
                    <span class="h-2 w-2 rounded-full bg-amber-400 animate-pulse"></span>
                    Menunggu Konfirmasi
                </span>
            </div>
        </div>

        {{-- Rincian pesanan --}}
        <div class="mt-8 rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl sm:p-8">
            <h2 class="text-xl font-bold text-white">
                Rincian Pesanan
            </h2>

            <div class="mt-6 space-y-4">
                @foreach ($order->orderDetails as $detail)
                    <div class="flex items-start justify-between gap-4 border-b border-slate-800/80 pb-4">
                        <div class="min-w-0">
                            <p class="font-bold text-white">
                                {{ $detail->product_name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $detail->quantity }} ×
                                Rp{{ number_format($detail->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <p class="shrink-0 font-bold text-amber-400">
                            Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 space-y-3">
                <div class="flex justify-between gap-4 text-sm">
                    <span class="text-slate-400">Subtotal</span>
                    <span class="font-semibold text-white">
                        Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between gap-4 text-sm">
                    <span class="text-slate-400">Diskon Makanan</span>
                    <span class="font-semibold text-emerald-400">
                        -Rp{{ number_format($order->discount, 0, ',', '.') }}
                    </span>
                </div>

                @if ((float) ($order->shipping_discount ?? 0) > 0)
                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-slate-400">Voucher Gratis Ongkir</span>
                        <span class="font-semibold text-emerald-400">
                            -Rp{{ number_format((float) $order->shipping_discount, 0, ',', '.') }}
                        </span>
                    </div>
                @endif

                <div class="flex justify-between gap-4 text-sm">
                    <span class="text-slate-400">Biaya Pengiriman</span>
                    <span class="font-semibold text-slate-300">
                        Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}
                    </span>
                </div>

                @if (!empty($order->voucher_label))
                    <div class="flex justify-between gap-4 text-xs">
                        <span class="text-slate-400">Voucher Digunakan</span>
                        <span class="font-semibold text-amber-300">{{ $order->voucher_label }}</span>
                    </div>
                @endif

                <div class="flex justify-between gap-4 border-t border-slate-800 pt-4">
                    <span class="font-bold text-white">Total Pesanan</span>
                    <span class="text-2xl font-black text-amber-400">
                        Rp{{ number_format($order->total, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Informasi penerima --}}
        <div class="mt-6 rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl sm:p-8">
            <h2 class="text-xl font-bold text-white">
                Informasi Penerima
            </h2>

            <dl class="mt-5 space-y-4 text-sm">
                <div>
                    <dt class="text-xs uppercase tracking-wider text-slate-400">Nama Penerima</dt>
                    <dd class="mt-1 font-semibold text-white">
                        {{ $order->customer_name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs uppercase tracking-wider text-slate-400">Nomor Telepon / WA</dt>
                    <dd class="mt-1 font-mono font-semibold text-amber-400">
                        {{ $order->customer_phone }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs uppercase tracking-wider text-slate-400">Alamat</dt>
                    <dd class="mt-1 whitespace-pre-line text-slate-300">
                        {{ $order->customer_address }}
                    </dd>
                </div>

                @if ($order->notes)
                    <div>
                        <dt class="text-xs uppercase tracking-wider text-slate-400">Catatan Khusus</dt>
                        <dd class="mt-1 whitespace-pre-line text-slate-300">
                            {{ $order->notes }}
                        </dd>
                    </div>
                @endif
            </dl>
        </div>

        {{-- Informasi pembayaran --}}
        <div class="mt-6 rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl sm:p-8">
            <h2 class="text-xl font-bold text-white">
                Informasi Pembayaran
            </h2>

            @php
                $payment = $order->payments->first();
                $methods = [
                    'bank_transfer' => 'Transfer Bank',
                    'e_wallet' => 'Dompet Elektronik',
                    'cash' => 'Tunai',
                    'other' => 'Metode Lainnya',
                ];
            @endphp

            @if ($payment)
                <div class="mt-5 space-y-4">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-400">Nomor Pembayaran</p>
                        <p class="mt-1 break-all font-mono font-bold text-amber-400">
                            {{ $payment->payment_number }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-400">Metode Pembayaran</p>
                        <p class="mt-1 font-semibold text-white">
                            {{ $methods[$payment->method] ?? $payment->method }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-400">Status Pembayaran</p>
                        <span class="mt-1 inline-flex items-center rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-xs font-bold text-amber-400">
                            Menunggu Pembayaran
                        </span>
                    </div>

                    <p class="rounded-2xl border border-slate-800 bg-slate-950/80 p-4 text-xs leading-6 text-slate-300">
                        Pesanan sudah tercatat di sistem toko. Mohon siapkan uang pas saat kurir mengantarkan pesanan atau saat Anda mengambil makanan di gerai D'Celup.
                    </p>
                </div>
            @else
                <p class="mt-4 text-sm text-slate-400">
                    Informasi pembayaran belum tersedia.
                </p>
            @endif
        </div>

        {{-- Navigasi --}}
        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('products.index') }}"
               class="flex-1 rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-6 py-3.5 text-center font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                Lanjut Belanja
            </a>

            <a href="{{ route('home') }}"
               class="flex-1 rounded-xl border border-slate-700 bg-slate-950/80 px-6 py-3.5 text-center font-bold text-slate-300 transition hover:bg-slate-800 hover:text-white">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</div>
@endsection
