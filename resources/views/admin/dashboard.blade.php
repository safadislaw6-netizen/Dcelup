<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                    Dashboard Admin
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Ringkasan pengelolaan bisnis Dcelup.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300">
                Administrator
            </span>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8 dark:bg-gray-900">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Sambutan --}}
            <section class="overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-700 to-blue-600 p-6 text-white shadow-lg sm:p-8">
                <p class="text-sm font-medium text-indigo-100">
                    PANEL ADMINISTRATOR
                </p>

                <h1 class="mt-2 text-2xl font-bold sm:text-3xl">
                    Selamat datang, {{ auth()->user()->name }}
                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-6 text-indigo-100 sm:text-base">
                    Pantau aktivitas toko, periksa pesanan terbaru, dan
                    kelola operasional Dcelup melalui panel administrasi.
                </p>

                <a href="{{ route('home') }}"
                   class="mt-5 inline-flex items-center rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-50">
                    Lihat halaman toko
                    <span class="ml-2">→</span>
                </a>
            </section>

            {{-- Statistik --}}
            <section>
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                        Ringkasan Bisnis
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Data berdasarkan isi database saat ini.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                    @php
                        $cards = [
                            [
                                'label' => 'Total Produk',
                                'value' => $stats['products'],
                                'description' => 'Produk terdaftar',
                                'color' => 'indigo',
                            ],
                            [
                                'label' => 'Kategori',
                                'value' => $stats['categories'],
                                'description' => 'Kategori terdaftar',
                                'color' => 'blue',
                            ],
                            [
                                'label' => 'Pelanggan',
                                'value' => $stats['customers'],
                                'description' => 'Akun pelanggan',
                                'color' => 'emerald',
                            ],
                            [
                                'label' => 'Total Pesanan',
                                'value' => $stats['orders'],
                                'description' => 'Pesanan tercatat',
                                'color' => 'violet',
                            ],
                            [
                                'label' => 'Pesanan Menunggu',
                                'value' => $stats['pending_orders'],
                                'description' => 'Perlu ditindaklanjuti',
                                'color' => 'amber',
                            ],
                            [
                                'label' => 'Stok Menipis',
                                'value' => $stats['low_stock'],
                                'description' => 'Stok di bawah batas aman',
                                'color' => 'rose',
                            ],
                        ];
                    @endphp

                    @foreach ($cards as $card)
                        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                {{ $card['label'] }}
                            </p>

                            <p class="mt-3 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ number_format($card['value'], 0, ',', '.') }}
                            </p>

                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                {{ $card['description'] }}
                            </p>
                        </div>
                    @endforeach

                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:col-span-2">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            Pendapatan dari Pesanan Dibayar
                        </p>

                        <p class="mt-3 text-2xl font-bold text-emerald-600 dark:text-emerald-400 sm:text-3xl">
                            Rp{{ number_format($stats['revenue'], 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                            Akumulasi total pesanan dengan status pembayaran lunas.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Pesanan Terbaru --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex flex-col gap-2 border-b border-gray-200 p-5 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                            Pesanan Terbaru
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Pesanan terakhir yang masuk ke toko.
                        </p>
                    </div>

                    <a href="{{ route('admin.orders.index') }}"
                       class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">
                        Kelola Semua Pesanan & Konfirmasi &rarr;
                    </a>
                </div>

                @if ($recentOrders->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900/50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Nomor Pesanan
                                    </th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Pelanggan
                                    </th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Total
                                    </th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status Pesanan
                                    </th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Pembayaran
                                    </th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Tanggal
                                    </th>
                                    <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach ($recentOrders as $order)
                                    <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                        <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                                            {{ $order->order_number }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                            {{ $order->customer_name }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                            Rp{{ number_format($order->total, 0, ',', '.') }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            @php
                                                $statusColors = [
                                                    'pending' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                                                    'confirmed' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
                                                    'processing' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300',
                                                    'ready' => 'bg-violet-100 text-violet-800 dark:bg-violet-900/40 dark:text-violet-300',
                                                    'completed' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                                                    'cancelled' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
                                                ];

                                                $statusLabels = [
                                                    'pending' => 'Menunggu',
                                                    'confirmed' => 'Dikonfirmasi',
                                                    'processing' => 'Diproses',
                                                    'ready' => 'Siap',
                                                    'completed' => 'Selesai',
                                                    'cancelled' => 'Dibatalkan',
                                                ];
                                            @endphp

                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                                {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            @if ($order->payment_status === 'paid')
                                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Lunas
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                                                    Belum Dibayar
                                                </span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-500 dark:text-gray-400">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-center text-sm">
                                            <div class="flex items-center justify-center gap-2">
                                                @if ($order->payment_status !== 'paid')
                                                    <form method="POST" action="{{ route('admin.orders.confirm-payment', $order) }}" onsubmit="return confirm('Konfirmasi bahwa pesanan #{{ $order->order_number }} sudah DIBAYAR LUNAS?')">
                                                        @csrf
                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                                            ✓ Konfirmasi
                                                        </button>
                                                    </form>
                                                @endif
                                                <a href="{{ route('admin.orders.show', $order) }}"
                                                   class="rounded-lg border border-gray-300 px-2.5 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                                                    Detail
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <p class="font-medium text-gray-700 dark:text-gray-300">
                            Belum ada pesanan.
                        </p>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Pesanan pelanggan akan ditampilkan di bagian ini.
                        </p>
                    </div>
                @endif
            </section>

        </div>
    </div>
</x-app-layout>
