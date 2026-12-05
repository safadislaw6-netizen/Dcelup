@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-amber-400">
                D'Celup Chicken Crispy
            </p>

            <h1 class="mt-2 text-3xl font-black tracking-tight text-white sm:text-4xl">
                Keranjang Belanja
            </h1>

            <p class="mt-2 text-sm text-slate-400">
                Periksa menu renyah pilihan Anda dan tentukan porsi sebelum melanjutkan ke kasir/checkout.
            </p>
        </div>

        {{-- Alert --}}
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-5 py-4 text-sm font-medium text-emerald-400 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-2xl border border-red-500/30 bg-red-500/10 px-5 py-4 text-sm font-medium text-red-400 shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($items->isEmpty())

            {{-- Empty Cart --}}
            <div class="rounded-3xl border border-slate-800 bg-slate-900/90 px-6 py-16 text-center shadow-xl">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl border border-slate-800 bg-slate-950 text-amber-400 shadow-inner">
                    <svg class="h-9 w-9 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 7h13L17 13M9 21h.01M19 21h.01"/>
                    </svg>
                </div>

                <h2 class="mt-6 text-xl font-bold text-white">
                    Keranjang masih kosong
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-400">
                    Belum ada menu yang ditambahkan ke keranjang belanja.
                    Silakan eksplorasi kelezatan menu D'Celup sekarang!
                </p>

                <a href="{{ route('products.index') }}"
                   class="mt-7 inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                    Lihat Produk
                </a>
            </div>

        @else

            <div class="grid gap-8 lg:grid-cols-[1fr_380px]">

                {{-- Cart Items --}}
                <div class="space-y-4">

                    @foreach ($items as $item)
                        <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-5 shadow-lg transition hover:border-slate-700 sm:p-6">

                            <div class="flex flex-col gap-5 sm:flex-row">

                                {{-- Product Image --}}
                                <div class="h-28 w-full shrink-0 overflow-hidden rounded-2xl border border-slate-800 bg-slate-950 sm:h-32 sm:w-32">
                                    @if ($item->product->image)
                                        <img
                                            src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product->name }}"
                                            class="h-full w-full object-cover"
                                        >
                                    @else
                                        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-red-950/40 to-slate-900">
                                            <span class="text-4xl font-black text-amber-500/50">
                                                D
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Product Information --}}
                                <div class="min-w-0 flex-1">

                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">

                                        <div>
                                            <p class="text-xs font-bold uppercase tracking-wider text-amber-400">
                                                {{ $item->product->category->name ?? 'Produk' }}
                                            </p>

                                            <h2 class="mt-1 text-lg font-bold text-white">
                                                {{ $item->product->name }}
                                            </h2>

                                            <p class="mt-1 text-xs text-slate-400">
                                                SKU: <span class="font-mono text-slate-300">{{ $item->product->sku }}</span>
                                            </p>
                                        </div>

                                        {{-- Remove --}}
                                        <form method="POST"
                                              action="{{ route('cart.destroy', $item) }}"
                                              onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-500/20 bg-red-950/30 px-3 py-1.5 text-xs font-semibold text-red-400 transition hover:bg-red-900/50 hover:text-red-300">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M6 7h12M9 7V4h6v3m-8 0l1 13h6l1-13M10 11v5M14 11v5"/>
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>

                                    </div>

                                    <div class="mt-5 flex flex-col gap-4 border-t border-slate-800/80 pt-4 sm:flex-row sm:items-end sm:justify-between">

                                        {{-- Quantity --}}
                                        <form method="POST"
                                              action="{{ route('cart.update', $item) }}"
                                              class="flex items-end gap-3">
                                            @csrf
                                            @method('PATCH')

                                            <div>
                                                <label for="quantity-{{ $item->id }}"
                                                       class="mb-2 block text-xs font-semibold text-slate-400">
                                                    Jumlah Porsi
                                                </label>

                                                <div class="flex items-center overflow-hidden rounded-xl border border-slate-800 bg-slate-950">

                                                    <button
                                                        type="button"
                                                        onclick="changeQuantity({{ $item->id }}, -1)"
                                                        class="flex h-10 w-10 items-center justify-center text-slate-300 transition hover:bg-slate-800 hover:text-white">
                                                        −
                                                    </button>

                                                    <input
                                                        id="quantity-{{ $item->id }}"
                                                        name="quantity"
                                                        type="number"
                                                        min="1"
                                                        max="{{ $item->product->stock }}"
                                                        value="{{ $item->quantity }}"
                                                        class="h-10 w-14 border-x border-slate-800 bg-transparent text-center text-sm font-bold text-white focus:outline-none"
                                                    >

                                                    <button
                                                        type="button"
                                                        onclick="changeQuantity({{ $item->id }}, 1)"
                                                        class="flex h-10 w-10 items-center justify-center text-slate-300 transition hover:bg-slate-800 hover:text-white">
                                                        +
                                                    </button>

                                                </div>
                                            </div>

                                            <button
                                                type="submit"
                                                class="h-10 rounded-xl border border-slate-700 bg-slate-800 px-4 text-xs font-bold text-slate-200 transition hover:bg-slate-700 hover:text-white">
                                                Perbarui
                                            </button>
                                        </form>

                                        {{-- Price --}}
                                        <div class="sm:text-right">
                                            <p class="text-xs text-slate-400">
                                                {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}
                                            </p>

                                            <p class="mt-1 text-lg font-black text-amber-400">
                                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                            </p>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

                {{-- Summary --}}
                <aside class="h-fit rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl lg:sticky lg:top-24">

                    <h2 class="text-lg font-bold text-white">
                        Ringkasan Pesanan
                    </h2>

                    <div class="mt-6 space-y-4">

                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-400">
                                Jumlah Produk
                            </span>

                            <span class="font-semibold text-white">
                                {{ $items->sum('quantity') }} item
                            </span>
                        </div>

                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-400">
                                Subtotal
                            </span>

                            <span class="font-semibold text-white">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="border-t border-slate-800 pt-4">
                            <div class="flex items-end justify-between gap-4">
                                <span class="text-sm font-semibold text-slate-300">
                                    Total
                                </span>

                                <span class="text-2xl font-black tracking-tight text-amber-400">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                    </div>

                    {{-- Checkout --}}
                    <a href="{{ route('checkout.index') }}"
                       class="mt-7 flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                        Lanjut ke Checkout
                    </a>

                    <a href="{{ route('products.index') }}"
                       class="mt-3 flex w-full items-center justify-center rounded-xl border border-slate-700 bg-slate-950/80 px-5 py-3.5 text-sm font-bold text-slate-300 transition hover:bg-slate-800 hover:text-white">
                        Lanjut Belanja
                    </a>

                    <div class="mt-6 rounded-2xl border border-slate-800/80 bg-slate-950/60 p-4">
                        <div class="flex gap-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 3l8 4v5c0 4.5-3.1 7.8-8 9-4.9-1.2-8-4.5-8-9V7l8-4z"/>
                            </svg>

                            <p class="text-xs leading-5 text-slate-400">
                                Stok produk dan ketersediaan bumbu celup akan diperiksa kembali secara otomatis saat proses checkout.
                            </p>
                        </div>
                    </div>

                </aside>

            </div>

        @endif

    </div>
</div>
@endsection

@push('scripts')
<script>
    function changeQuantity(itemId, change) {
        const input = document.getElementById('quantity-' + itemId);

        if (!input) {
            return;
        }

        let value = parseInt(input.value) || 1;
        const min = parseInt(input.min) || 1;
        const max = parseInt(input.max) || 999999;

        value += change;

        if (value < min) {
            value = min;
        }

        if (value > max) {
            value = max;
        }

        input.value = value;
    }
</script>
@endpush
