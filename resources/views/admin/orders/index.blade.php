<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-black text-white">
                    Kelola Pesanan & Konfirmasi Pembayaran
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Pantau pesanan masuk dan lakukan verifikasi pembayaran pelanggan secara langsung.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center rounded-xl border border-slate-700 bg-slate-900/80 px-4 py-2 text-sm font-semibold text-slate-200 shadow-sm transition hover:border-slate-500 hover:bg-slate-800 hover:text-white">
                    &larr; Dashboard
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

            @if (session('error'))
                <div class="rounded-2xl border border-red-500/30 bg-red-500/10 p-4 text-sm font-medium text-red-400 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Statistik Cepat --}}
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-4 shadow-xl">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pesanan</p>
                    <p class="mt-2 text-2xl font-black text-white">{{ number_format($stats['total'] ?? 0, 0, ',', '.') }}</p>
                </div>

                <div class="rounded-3xl border border-amber-500/30 bg-amber-500/10 p-4 shadow-xl">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-400">Menunggu Dikonfirmasi</p>
                    <p class="mt-2 text-2xl font-black text-amber-300">{{ number_format($stats['pending'] ?? 0, 0, ',', '.') }}</p>
                </div>

                <div class="rounded-3xl border border-amber-500/20 bg-slate-900/90 p-4 shadow-xl">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-400">Sedang Diproses</p>
                    <p class="mt-2 text-2xl font-black text-amber-300">{{ number_format($stats['processing'] ?? 0, 0, ',', '.') }}</p>
                </div>

                <div class="rounded-3xl border border-cyan-500/30 bg-cyan-500/10 p-4 shadow-xl">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-cyan-400">Dalam Kirim / Siap</p>
                    <p class="mt-2 text-2xl font-black text-cyan-300">{{ number_format($stats['shipping'] ?? 0, 0, ',', '.') }}</p>
                </div>

                <div class="rounded-3xl border border-emerald-500/30 bg-emerald-500/10 p-4 shadow-xl">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-400">Selesai (Kurir Kembali)</p>
                    <p class="mt-2 text-2xl font-black text-emerald-300">{{ number_format($stats['completed'] ?? 0, 0, ',', '.') }}</p>
                </div>

                <div class="rounded-3xl border border-red-500/30 bg-red-950/30 p-4 shadow-xl">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-red-400">Belum Dibayar</p>
                    <p class="mt-2 text-2xl font-black text-red-300">{{ number_format($stats['unpaid'] ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>

            {{-- Filter & Pencarian --}}
            <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-5 shadow-xl">
                <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.orders.index') }}"
                           class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ empty($paymentStatus) && empty($status) ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-md' : 'border border-slate-700 bg-slate-950 text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Semua
                        </a>
                        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                           class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $status === 'pending' ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-md' : 'border border-amber-500/30 bg-amber-500/10 text-amber-400 hover:bg-amber-500/20' }}">
                            ⏳ Menunggu ({{ $stats['pending'] ?? 0 }})
                        </a>
                        <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}"
                           class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $status === 'processing' ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-md' : 'border border-amber-500/30 bg-slate-950 text-amber-400 hover:bg-slate-800' }}">
                            🍳 Diproses ({{ $stats['processing'] ?? 0 }})
                        </a>
                        <a href="{{ route('admin.orders.index', ['status' => 'shipping']) }}"
                           class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $status === 'shipping' ? 'bg-cyan-600 text-white shadow-md' : 'border border-cyan-500/30 bg-cyan-500/10 text-cyan-300 hover:bg-cyan-500/20' }}">
                            🛵 Dikirim
                        </a>
                        <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}"
                           class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $status === 'completed' ? 'bg-emerald-600 text-white shadow-md' : 'border border-emerald-500/30 bg-emerald-500/10 text-emerald-300 hover:bg-emerald-500/20' }}">
                            🎉 Selesai
                        </a>
                        <a href="{{ route('admin.orders.index', ['payment_status' => 'unpaid']) }}"
                           class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $paymentStatus === 'unpaid' ? 'bg-red-600 text-white shadow-md' : 'border border-red-500/30 bg-red-950/40 text-red-300 hover:bg-red-900/60' }}">
                            Belum Dibayar
                        </a>
                        <a href="{{ route('admin.orders.index', ['payment_status' => 'paid']) }}"
                           class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $paymentStatus === 'paid' ? 'bg-emerald-600 text-white shadow-md' : 'border border-emerald-500/30 bg-emerald-500/10 text-emerald-300 hover:bg-emerald-500/20' }}">
                            Lunas
                        </a>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari no. pesanan / pelanggan..."
                               class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white placeholder-slate-500 outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 sm:w-64">
                        <button type="submit"
                                class="rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-4 py-2 text-sm font-bold text-white shadow-md shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                            Cari
                        </button>
                        @if ($search || $paymentStatus || $status)
                            <a href="{{ route('admin.orders.index') }}"
                               class="rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 text-sm font-semibold text-slate-300 hover:bg-slate-800 hover:text-white">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Daftar Pesanan --}}
            <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/90 shadow-xl">
                @if ($orders->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-800">
                            <thead class="bg-slate-950/80">
                                <tr>
                                    <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Nomor Pesanan
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Pelanggan & Kontak
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Produk
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Total & Metode
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Status Pesanan
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Status Pembayaran
                                    </th>
                                    <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Aksi Konfirmasi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-800">
                                @php
                                    $orderStatuses = [
                                        'pending' => ['label' => 'Menunggu Dikonfirmasi', 'color' => 'border border-amber-500/30 bg-amber-500/10 text-amber-400'],
                                        'confirmed' => ['label' => 'Dikonfirmasi', 'color' => 'border border-blue-500/30 bg-blue-500/10 text-blue-300'],
                                        'processing' => ['label' => 'Diproses', 'color' => 'border border-amber-500/30 bg-amber-500/10 text-amber-400'],
                                        'shipping' => ['label' => 'Dalam Pengiriman', 'color' => 'border border-cyan-500/30 bg-cyan-500/10 text-cyan-300 ring-1 ring-cyan-400'],
                                        'ready' => ['label' => 'Siap Diambil', 'color' => 'border border-violet-500/30 bg-violet-500/10 text-violet-300'],
                                        'completed' => ['label' => 'Selesai', 'color' => 'border border-emerald-500/30 bg-emerald-500/10 text-emerald-400'],
                                        'cancelled' => ['label' => 'Dibatalkan', 'color' => 'border border-red-500/30 bg-red-950/40 text-red-400'],
                                    ];

                                    $paymentStatusBadges = [
                                        'unpaid' => ['label' => 'Belum Dibayar', 'color' => 'border border-amber-500/30 bg-amber-500/10 text-amber-400'],
                                        'paid' => ['label' => 'Sudah Dibayar (Lunas)', 'color' => 'border border-emerald-500/30 bg-emerald-500/10 text-emerald-400'],
                                        'failed' => ['label' => 'Gagal', 'color' => 'border border-red-500/30 bg-red-950/40 text-red-400'],
                                        'refunded' => ['label' => 'Dikembalikan', 'color' => 'border border-purple-500/30 bg-purple-500/10 text-purple-300'],
                                    ];
                                @endphp

                                @foreach ($orders as $order)
                                    <tr class="transition hover:bg-slate-800/40">
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <p class="font-mono font-bold text-amber-400">
                                                {{ $order->order_number }}
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                {{ $order->created_at->format('d/m/Y H:i') }}
                                            </p>
                                        </td>

                                        <td class="px-5 py-4 text-sm">
                                            <p class="font-bold text-white">
                                                {{ $order->customer_name }}
                                            </p>
                                            <p class="text-xs font-mono text-slate-400">
                                                📞 {{ $order->customer_phone }}
                                            </p>
                                            <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                                @if (($order->delivery_type ?? 'delivery') === 'pickup')
                                                    <span class="inline-flex items-center rounded-md border border-amber-500/30 bg-amber-500/10 px-2 py-0.5 text-xs font-semibold text-amber-400">
                                                        🏪 Ambil di Tempat
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center rounded-md border border-cyan-500/30 bg-cyan-500/10 px-2 py-0.5 text-xs font-semibold text-cyan-300">
                                                        🛵 Dikirim
                                                    </span>
                                                    @if ($order->latitude && $order->longitude)
                                                        <a href="{{ $order->maps_url ?? 'https://www.google.com/maps?q=' . $order->latitude . ',' . $order->longitude }}"
                                                           target="_blank"
                                                           rel="noopener noreferrer"
                                                           class="inline-flex items-center gap-0.5 text-xs font-semibold text-amber-400 hover:underline">
                                                            📍 Titik Maps ↗
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>
                                            <p class="mt-1 line-clamp-1 max-w-xs text-xs text-slate-400" title="{{ $order->customer_address }}">
                                                {{ $order->customer_address }}
                                            </p>
                                        </td>

                                        <td class="px-5 py-4 text-sm text-slate-300">
                                            <p class="font-medium text-white">
                                                {{ $order->order_details_count }} jenis item
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                {{ $order->orderDetails->sum('quantity') }} unit total
                                            </p>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm">
                                            <p class="font-black text-amber-400">
                                                Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                                            </p>
                                            <span class="inline-flex items-center rounded-md border border-slate-700 bg-slate-950 px-2 py-0.5 text-[11px] font-medium text-slate-300">
                                                Tunai
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            @php
                                                $os = $orderStatuses[$order->status] ?? ['label' => ucfirst($order->status), 'color' => 'border border-slate-700 bg-slate-800 text-slate-300'];
                                            @endphp
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $os['color'] }}">
                                                {{ $os['label'] }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            @php
                                                $ps = $paymentStatusBadges[$order->payment_status] ?? ['label' => ucfirst($order->payment_status), 'color' => 'border border-slate-700 bg-slate-800 text-slate-300'];
                                            @endphp
                                            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-bold {{ $ps['color'] }}">
                                                @if ($order->payment_status === 'paid')
                                                    <svg class="h-3.5 w-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                @else
                                                    <svg class="h-3.5 w-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                @endif
                                                {{ $ps['label'] }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-center">
                                            <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                                {{-- Alur Status Pesanan Sesuai Tahapan --}}
                                                @if ($order->status === 'pending')
                                                    <form method="POST" action="{{ route('admin.orders.confirm', $order) }}" onsubmit="return confirm('Konfirmasi pesanan #{{ $order->order_number }} agar mulai diproses di dapur?')">
                                                        @csrf
                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1 rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-3 py-1.5 text-xs font-bold text-white shadow-md shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                                                            ✓ Konfirmasi Pesanan
                                                        </button>
                                                    </form>
                                                @elseif ($order->status === 'processing')
                                                    <form method="POST" action="{{ route('admin.orders.ship', $order) }}" onsubmit="return confirm('Makanan sudah jadi. Ubah status pesanan #{{ $order->order_number }} ke {{ ($order->delivery_type ?? 'delivery') === 'pickup' ? 'Siap Diambil' : 'Pesanan Dikirim' }}?')">
                                                        @csrf
                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1 rounded-xl bg-cyan-600 px-3 py-1.5 text-xs font-bold text-white shadow-md transition hover:bg-cyan-500">
                                                            @if (($order->delivery_type ?? 'delivery') === 'pickup')
                                                                🏪 Siap Diambil
                                                            @else
                                                                🛵 Pesanan Dikirim
                                                            @endif
                                                        </button>
                                                    </form>
                                                @elseif (in_array($order->status, ['shipping', 'ready']))
                                                    <form method="POST" action="{{ route('admin.orders.complete', $order) }}" onsubmit="return confirm('Selesaikan pesanan #{{ $order->order_number }} (kurir kembali ke toko / makanan sudah diserahkan)?')">
                                                        @csrf
                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white shadow-md transition hover:bg-emerald-500">
                                                            ✓ Selesaikan (Kurir Kembali)
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($order->payment_status !== 'paid')
                                                    <form method="POST" action="{{ route('admin.orders.confirm-payment', $order) }}" onsubmit="return confirm('Konfirmasi bahwa pesanan #{{ $order->order_number }} senilai Rp{{ number_format((float) $order->total, 0, ',', '.') }} sudah DIBAYAR LUNAS?')">
                                                        @csrf
                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3 py-1.5 text-xs font-bold text-emerald-400 shadow-sm transition hover:bg-emerald-500/20 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                            Konfirmasi Pembayaran
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-400">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        Terverifikasi
                                                    </span>
                                                @endif

                                                <a href="{{ route('admin.orders.show', $order) }}"
                                                   class="rounded-xl border border-slate-700 bg-slate-950 px-3 py-1.5 text-xs font-semibold text-slate-300 transition hover:bg-slate-800 hover:text-white">
                                                    Detail
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="border-t border-slate-800 p-4">
                        {{ $orders->links() }}
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <p class="mt-3 font-bold text-white">
                            Tidak ada pesanan ditemukan.
                        </p>
                        <p class="mt-1 text-sm text-slate-400">
                            Belum ada pesanan yang sesuai dengan filter pencarian.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
