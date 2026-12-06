<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-wide text-slate-900 dark:text-white">
                    {{ Auth::user()->isStaff() ? (Auth::user()->isAdmin() ? 'Dashboard Administrator' : 'Dashboard Pengelola Outlet') : 'Dashboard' }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    {{ Auth::user()->isStaff() ? "Ringkasan pengelolaan dan performa operasional D'Celup Chicken Crispy." : 'Selamat datang di Dcelup' }}
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider border {{ Auth::user()->isStaff() ? 'border-amber-400/50 bg-amber-100 text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-400' : 'border-emerald-400/50 bg-emerald-100 text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-400' }}">
                <span class="mr-1.5 h-1.5 w-1.5 rounded-full {{ Auth::user()->isStaff() ? 'bg-amber-600 dark:bg-amber-400' : 'bg-emerald-600 dark:bg-emerald-400' }}"></span>
                {{ Auth::user()->roleLabel() }}
            </span>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8 text-slate-800 dark:bg-slate-950 dark:text-slate-100">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
xxxxxx
            @if (Auth::user()->isStaff())
                {{-- ==================== TAMPILAN DASHBOARD ROLE ADMIN ==================== --}}

                {{-- Sambutan Administrator (Gaya Portal Resmi) --}}
                <section class="relative overflow-hidden rounded-3xl border border-amber-200/80 bg-gradient-to-r from-amber-50 via-white to-red-50 p-6 text-slate-900 shadow-md sm:p-8 dark:border-red-500/40 dark:bg-gradient-to-r dark:from-red-950 dark:via-slate-900 dark:to-amber-950 dark:text-white dark:shadow-2xl">
                    {{-- Ambient Glow --}}
                    <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-amber-400/10 blur-3xl dark:bg-amber-600/20"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-red-400/10 blur-3xl dark:bg-red-600/20"></div>

                    <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-300 bg-amber-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-800 dark:border-amber-400/40 dark:bg-amber-400/15 dark:text-amber-300">
                                <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse dark:bg-amber-400"></span>
                                PANEL KONTROL UTAMA
                            </span>

                            <h1 class="mt-3 text-2xl font-black text-slate-900 sm:text-3xl dark:text-white">
                                Selamat datang kembali, {{ Auth::user()->name }}!
                            </h1>

                            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-700 sm:text-base dark:text-slate-200">
                                Pantau aktivitas penjualan, verifikasi pembayaran pesanan masuk, dan kelola operasional produk D'Celup secara real-time.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('admin.orders.index') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500 hover:shadow-red-600/50">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                Kelola Pesanan
                                @if (isset($stats['pending_orders']) && $stats['pending_orders'] > 0)
                                    <span class="rounded-full bg-white px-2 py-0.5 text-xs font-extrabold text-red-600 shadow-sm">
                                        {{ $stats['pending_orders'] }}
                                    </span>
                                @endif
                            </a>

                            <a href="{{ route('admin.products.index') }}"
                               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50 hover:border-slate-400 dark:border-slate-600 dark:bg-slate-800/90 dark:text-white dark:hover:bg-slate-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                Kelola Produk
                            </a>
                        </div>
                    </div>
                </section>

                {{-- Statistik Ringkasan Bisnis --}}
                <section>
                    <div class="mb-4">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                            Ringkasan Bisnis
                        </h3>
                        <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-400">
                            Ikhtisar metrik performa toko dan transaksi pelanggan terkini.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
                        {{-- Total Produk --}}
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl dark:hover:border-slate-700">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Total Produk
                            </p>
                            <p class="mt-3 text-3xl font-extrabold text-slate-900 dark:text-white">
                                {{ number_format($stats['products'] ?? 0, 0, ',', '.') }}
                            </p>
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                Produk terdaftar di katalog
                            </p>
                        </div>

                        {{-- Kategori Menu --}}
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl dark:hover:border-slate-700">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Kategori Menu
                            </p>
                            <p class="mt-3 text-3xl font-extrabold text-slate-900 dark:text-white">
                                {{ number_format($stats['categories'] ?? 0, 0, ',', '.') }}
                            </p>
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                Kategori aktif D'Celup
                            </p>
                        </div>

                        {{-- Pelanggan Terdaftar --}}
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl dark:hover:border-slate-700">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Pelanggan Terdaftar
                            </p>
                            <p class="mt-3 text-3xl font-extrabold text-slate-900 dark:text-white">
                                {{ number_format($stats['customers'] ?? 0, 0, ',', '.') }}
                            </p>
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                Akun pelanggan toko
                            </p>
                        </div>

                        {{-- Total Pesanan dengan Rekap Berjenjang (Harian -> Mingguan -> Bulanan) --}}
                        <div class="rounded-2xl border border-amber-300 bg-amber-50/40 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-400 dark:border-amber-500/30 dark:bg-gradient-to-b dark:from-amber-950/20 dark:to-slate-900/90 dark:shadow-xl dark:hover:border-amber-500/50">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">
                                    Total Pesanan
                                </p>
                                <span class="rounded-full border border-amber-300 bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-400">
                                    Rekap Toko
                                </span>
                            </div>

                            <p class="mt-3 text-3xl font-extrabold text-slate-900 dark:text-white">
                                {{ number_format($stats['orders'] ?? 0, 0, ',', '.') }}
                            </p>

                            {{-- Sub Rekap Harian, Mingguan, Bulanan --}}
                            <div class="mt-3 space-y-1.5 border-t border-slate-200 pt-2.5 text-xs text-slate-600 dark:border-slate-800 dark:text-slate-300">
                                <div class="flex items-center justify-between">
                                    <span class="flex items-center gap-1 text-slate-600 dark:text-slate-400">
                                        📅 Hari Ini:
                                    </span>
                                    <span class="font-bold text-amber-700 dark:text-amber-400">
                                        {{ $stats['orders_today'] ?? 0 }} pesanan
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="flex items-center gap-1 text-slate-600 dark:text-slate-400">
                                        📆 Minggu Ini:
                                    </span>
                                    <span class="font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $stats['orders_week'] ?? 0 }} pesanan
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="flex items-center gap-1 text-slate-600 dark:text-slate-400">
                                        🗓️ Bulan Ini:
                                    </span>
                                    <span class="font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $stats['orders_month'] ?? 0 }} pesanan
                                    </span>
                                </div>
                            </div>

                            <p class="mt-2 text-[11px] text-slate-500 dark:text-slate-500">
                                Rekap pesanan harian masuk ke rekap mingguan dan bulanan.
                            </p>
                        </div>

                        {{-- Pesanan Menunggu --}}
                        <div class="rounded-2xl border border-amber-300 bg-amber-50/50 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-400 dark:border-amber-500/40 dark:bg-gradient-to-b dark:from-amber-950/30 dark:to-slate-900/90 dark:shadow-xl dark:hover:border-amber-400">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold uppercase tracking-wider text-amber-800 dark:text-amber-400">
                                    Pesanan Menunggu
                                </p>
                                @if (($stats['pending_orders'] ?? 0) > 0)
                                    <span class="inline-flex h-2.5 w-2.5 animate-ping rounded-full bg-amber-500 dark:bg-amber-400"></span>
                                @endif
                            </div>
                            <p class="mt-3 text-3xl font-extrabold text-amber-700 dark:text-amber-300">
                                {{ number_format($stats['pending_orders'] ?? 0, 0, ',', '.') }}
                            </p>
                            <p class="mt-2 text-xs text-amber-800/80 dark:text-amber-300/80">
                                Menunggu konfirmasi admin untuk diproses ke dapur
                            </p>
                        </div>

                        {{-- Stok Menipis --}}
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl dark:hover:border-slate-700">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Stok Menipis
                            </p>
                            <p class="mt-3 text-3xl font-extrabold {{ ($stats['low_stock'] ?? 0) > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-900 dark:text-white' }}">
                                {{ number_format($stats['low_stock'] ?? 0, 0, ',', '.') }}
                            </p>
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                Stok mendekati batas minimum
                            </p>
                        </div>

                        {{-- Total Pendapatan & Rekap Omset --}}
                        <div class="rounded-2xl border border-emerald-300 bg-emerald-50/40 p-5 shadow-sm sm:col-span-2 dark:border-emerald-500/30 dark:bg-gradient-to-b dark:from-emerald-950/20 dark:to-slate-900/90 dark:shadow-xl">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold uppercase tracking-wider text-emerald-800 dark:text-emerald-400">
                                    Pendapatan dari Pesanan Dibayar
                                </p>
                                <span class="rounded-full border border-emerald-300 bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-400">
                                    Status Lunas
                                </span>
                            </div>

                            <p class="mt-3 text-2xl font-extrabold text-emerald-700 sm:text-3xl dark:text-emerald-400">
                                Rp{{ number_format($stats['revenue'] ?? 0, 0, ',', '.') }}
                            </p>

                            {{-- Rincian Omset Berjenjang --}}
                            <div class="mt-3 grid grid-cols-1 gap-2 border-t border-emerald-200/60 pt-3 text-xs sm:grid-cols-3 dark:border-slate-800">
                                <div class="rounded-xl border border-emerald-200 bg-white p-2.5 dark:border-slate-800 dark:bg-slate-950/60">
                                    <span class="text-slate-600 dark:text-slate-400">Hari Ini:</span>
                                    <p class="mt-0.5 font-bold text-slate-900 dark:text-white">
                                        Rp{{ number_format($stats['revenue_today'] ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="rounded-xl border border-emerald-200 bg-white p-2.5 dark:border-slate-800 dark:bg-slate-950/60">
                                    <span class="text-slate-600 dark:text-slate-400">Minggu Ini:</span>
                                    <p class="mt-0.5 font-bold text-slate-900 dark:text-white">
                                        Rp{{ number_format($stats['revenue_week'] ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="rounded-xl border border-emerald-200 bg-white p-2.5 dark:border-slate-800 dark:bg-slate-950/60">
                                    <span class="text-slate-600 dark:text-slate-400">Bulan Ini:</span>
                                    <p class="mt-0.5 font-bold text-slate-900 dark:text-white">
                                        Rp{{ number_format($stats['revenue_month'] ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-500">
                                Akumulasi total transaksi penjualan yang sudah dikonfirmasi berstatus Lunas.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Status Alur Operasional Pesanan Toko --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                        Status Alur Operasional Pesanan
                    </h4>

                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-center dark:border-amber-500/30 dark:bg-amber-950/30">
                            <span class="text-xs font-bold text-amber-800 dark:text-amber-300">⏳ Menunggu Dikonfirmasi</span>
                            <p class="mt-1 text-2xl font-black text-amber-900 dark:text-amber-300">{{ $stats['pending_orders'] ?? 0 }}</p>
                        </div>

                        <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-3 text-center dark:border-indigo-500/30 dark:bg-indigo-950/30">
                            <span class="text-xs font-bold text-indigo-800 dark:text-indigo-300">🍳 Sedang Diproses</span>
                            <p class="mt-1 text-2xl font-black text-indigo-900 dark:text-indigo-300">{{ $stats['processing_orders'] ?? 0 }}</p>
                        </div>

                        <div class="rounded-xl border border-cyan-200 bg-cyan-50 p-3 text-center dark:border-cyan-500/30 dark:bg-cyan-950/30">
                            <span class="text-xs font-bold text-cyan-800 dark:text-cyan-300">🛵 Dalam Kirim / Siap</span>
                            <p class="mt-1 text-2xl font-black text-cyan-900 dark:text-cyan-300">{{ $stats['shipping_orders'] ?? 0 }}</p>
                        </div>

                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-center dark:border-emerald-500/30 dark:bg-emerald-950/30">
                            <span class="text-xs font-bold text-emerald-800 dark:text-emerald-300">🎉 Selesai (Kurir Kembali)</span>
                            <p class="mt-1 text-2xl font-black text-emerald-900 dark:text-emerald-300">{{ $stats['completed_orders'] ?? 0 }}</p>
                        </div>
                    </div>
                </section>

                {{-- Rekapan Mingguan Penjualan (Admin & Pengelola Outlet) --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                    <div class="flex flex-col gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                Rekapan Mingguan Penjualan
                            </h3>
                            <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-400">
                                Ringkasan penjualan mingguan (pesanan aktif, item terjual, potongan voucher, dan omset lunas).
                            </p>
                        </div>

                        <a href="{{ route('admin.reports.weekly') }}"
                           class="inline-flex items-center text-sm font-semibold text-amber-700 transition hover:text-amber-800 dark:text-amber-400 dark:hover:text-amber-300">
                            Lihat Rekapan Mingguan Lengkap &rarr;
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                            <thead class="bg-slate-50 dark:bg-slate-950/80">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                        Periode Minggu
                                    </th>
                                    <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                        Pesanan Aktif
                                    </th>
                                    <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                        Lunas
                                    </th>
                                    <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                        Item Terjual
                                    </th>
                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                        Omset Lunas
                                    </th>
                                    <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                        Rincian
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                                @foreach (($weeklySalesRecap ?? []) as $week)
                                    <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                        <td class="whitespace-nowrap px-5 py-3.5 text-sm">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-slate-900 dark:text-white">{{ $week['label'] }}</span>
                                                @if ($week['is_current'])
                                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">Berjalan</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $week['date_range'] }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5 text-center text-sm font-semibold text-slate-800 dark:text-slate-200">
                                            {{ number_format($week['orders_count'], 0, ',', '.') }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5 text-center text-sm font-semibold text-emerald-700 dark:text-emerald-400">
                                            {{ number_format($week['paid_orders_count'], 0, ',', '.') }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5 text-center text-sm font-semibold text-slate-800 dark:text-slate-200">
                                            {{ number_format($week['items_sold'], 0, ',', '.') }} porsi
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5 text-right text-sm font-extrabold text-emerald-700 dark:text-emerald-400">
                                            Rp{{ number_format((float) $week['paid_revenue'], 0, ',', '.') }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5 text-center text-sm">
                                            <a href="{{ route('admin.reports.weekly', ['week' => $week['week_key']]) }}"
                                               class="inline-flex rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                                Buka
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Tabel Pesanan Terbaru --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                    <div class="flex flex-col gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                Pesanan Terbaru
                            </h3>
                            <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-400">
                                Lima pesanan terakhir yang masuk ke toko.
                            </p>
                        </div>

                        <a href="{{ route('admin.orders.index') }}"
                           class="inline-flex items-center text-sm font-semibold text-amber-700 transition hover:text-amber-800 dark:text-amber-400 dark:hover:text-amber-300">
                            Kelola Semua Pesanan & Konfirmasi &rarr;
                        </a>
                    </div>

                    @if (isset($recentOrders) && $recentOrders->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                                <thead class="bg-slate-50 dark:bg-slate-950/80">
                                    <tr>
                                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                            Nomor Pesanan
                                        </th>
                                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                            Pelanggan
                                        </th>
                                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                            Total
                                        </th>
                                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                            Status Pesanan
                                        </th>
                                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                            Pembayaran
                                        </th>
                                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                            Tanggal
                                        </th>
                                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                                    @foreach ($recentOrders as $order)
                                        <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                            <td class="whitespace-nowrap px-5 py-4 text-sm font-bold text-amber-700 dark:text-amber-400">
                                                {{ $order->order_number }}
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-slate-900 dark:text-white">
                                                {{ $order->customer_name }}
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4 text-sm font-bold text-slate-900 dark:text-white">
                                                Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4">
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'border border-amber-300 bg-amber-100 text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300',
                                                        'confirmed' => 'border border-blue-300 bg-blue-100 text-blue-800 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-blue-300',
                                                        'processing' => 'border border-indigo-300 bg-indigo-100 text-indigo-800 dark:border-indigo-500/30 dark:bg-indigo-500/10 dark:text-indigo-300',
                                                        'shipping' => 'border border-cyan-300 bg-cyan-100 text-cyan-800 dark:border-cyan-500/30 dark:bg-cyan-500/10 dark:text-cyan-300',
                                                        'ready' => 'border border-purple-300 bg-purple-100 text-purple-800 dark:border-purple-500/30 dark:bg-purple-500/10 dark:text-purple-300',
                                                        'completed' => 'border border-emerald-300 bg-emerald-100 text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300',
                                                        'cancelled' => 'border border-rose-300 bg-rose-100 text-rose-800 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300',
                                                    ];

                                                    $statusLabels = [
                                                        'pending' => 'Menunggu Dikonfirmasi',
                                                        'confirmed' => 'Dikonfirmasi',
                                                        'processing' => 'Diproses',
                                                        'shipping' => 'Dalam Pengiriman',
                                                        'ready' => 'Siap Diambil',
                                                        'completed' => 'Selesai',
                                                        'cancelled' => 'Dibatalkan',
                                                    ];
                                                @endphp

                                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColors[$order->status] ?? 'border border-slate-300 bg-slate-100 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                                </span>
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4">
                                                @if ($order->payment_status === 'paid')
                                                    <span class="inline-flex items-center gap-1 rounded-full border border-emerald-300 bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        Lunas
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 rounded-full border border-amber-300 bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
                                                        Belum Dibayar
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 dark:text-slate-400">
                                                {{ $order->created_at->format('d/m/Y H:i') }}
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4 text-center text-sm">
                                                <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                                    {{-- Aksi Tahapan Alur Pesanan --}}
                                                    @if ($order->status === 'pending')
                                                        <form method="POST" action="{{ route('admin.orders.confirm', $order) }}" onsubmit="return confirm('Konfirmasi pesanan #{{ $order->order_number }} agar mulai diproses di dapur?')">
                                                            @csrf
                                                            <button type="submit"
                                                                    class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-red-600 to-amber-600 px-2.5 py-1 text-xs font-bold text-white shadow-sm transition hover:from-red-500 hover:to-amber-500">
                                                                ✓ Konfirmasi
                                                            </button>
                                                        </form>
                                                    @elseif ($order->status === 'processing')
                                                        <form method="POST" action="{{ route('admin.orders.ship', $order) }}" onsubmit="return confirm('Makanan sudah jadi. Ubah status pesanan #{{ $order->order_number }} ke {{ ($order->delivery_type ?? 'delivery') === 'pickup' ? 'Siap Diambil' : 'Pesanan Dikirim' }}?')">
                                                            @csrf
                                                            <button type="submit"
                                                                    class="inline-flex items-center gap-1 rounded-lg bg-blue-600 px-2.5 py-1 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-500">
                                                                @if (($order->delivery_type ?? 'delivery') === 'pickup')
                                                                    🏪 Siap Diambil
                                                                @else
                                                                    🛵 Pesanan Dikirim
                                                                @endif
                                                            </button>
                                                        </form>
                                                    @elseif (in_array($order->status, ['shipping', 'ready']))
                                                        <form method="POST" action="{{ route('admin.orders.complete', $order) }}" onsubmit="return confirm('Selesaikan pesanan #{{ $order->order_number }} (kurir telah kembali ke toko / makanan sudah diserahkan)?')">
                                                            @csrf
                                                            <button type="submit"
                                                                    class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-500">
                                                                ✓ Selesaikan
                                                            </button>
                                                        </form>
                                                    @endif

                                                    @if ($order->payment_status !== 'paid' && $order->status !== 'completed')
                                                        <form method="POST" action="{{ route('admin.orders.confirm-payment', $order) }}" onsubmit="return confirm('Konfirmasi bahwa pesanan #{{ $order->order_number }} sudah DIBAYAR LUNAS?')">
                                                            @csrf
                                                            <button type="submit"
                                                                    title="Konfirmasi Pembayaran Lunas"
                                                                    class="inline-flex items-center gap-1 rounded-lg border border-emerald-300 bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100 dark:border-emerald-500/30 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-900/60">
                                                                💵 Lunas
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <a href="{{ route('admin.orders.show', $order) }}"
                                                       class="rounded-lg border border-slate-300 bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-800 transition hover:bg-slate-200 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-300 dark:hover:border-slate-500 dark:hover:text-white">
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
                            <p class="font-medium text-slate-700 dark:text-slate-300">
                                Belum ada pesanan terbaru.
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                Pesanan pelanggan yang masuk akan langsung tampil di sini.
                            </p>
                        </div>
                    @endif
                </section>

            @else
                {{-- ==================== TAMPILAN DASHBOARD ROLE PELANGGAN ==================== --}}

                {{-- Sambutan Pelanggan (Gaya Portal Resmi) --}}
                <div class="relative overflow-hidden rounded-3xl border border-amber-200/80 bg-gradient-to-r from-amber-50 via-white to-red-50 p-6 sm:p-8 text-slate-900 shadow-md dark:border-red-500/40 dark:bg-gradient-to-r dark:from-red-950 dark:via-slate-900 dark:to-amber-950 dark:text-white dark:shadow-2xl">
                    {{-- Ambient Glow --}}
                    <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-amber-400/10 blur-3xl dark:bg-amber-600/20"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-red-400/10 blur-3xl dark:bg-red-600/20"></div>

                    <div class="relative">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-300 bg-amber-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-800 dark:border-amber-400/40 dark:bg-amber-400/15 dark:text-amber-300">
                            <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse dark:bg-amber-400"></span>
                            DASHBOARD PELANGGAN
                        </span>

                        <h1 class="mt-3 text-2xl font-black text-slate-900 sm:text-3xl dark:text-white">
                            Halo, {{ Auth::user()->name }}!
                        </h1>

                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-700 sm:text-base dark:text-slate-200">
                            Selamat datang di Dcelup. Jelajahi aneka menu ayam crispy celup, kelola akun, dan pantau status pesanan Anda.
                        </p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('products.index') }}"
                               class="inline-flex items-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                                Lihat Produk
                            </a>

                            <a href="{{ route('orders.index') }}"
                               class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50 hover:border-slate-400 dark:border-slate-600 dark:bg-slate-800/90 dark:text-white dark:hover:bg-slate-700">
                                Riwayat Pesanan
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Menu Dashboard Pelanggan --}}
                <div class="mb-5">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        Menu Utama
                    </h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                        Pilih menu untuk melanjutkan aktivitas.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    {{-- Produk --}}
                    <a href="{{ route('products.index') }}"
                       class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-amber-400 hover:shadow-md dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl dark:hover:border-amber-500/40">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-amber-600 transition group-hover:bg-gradient-to-r group-hover:from-red-600 group-hover:to-amber-600 group-hover:text-white dark:bg-slate-800 dark:text-amber-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6" />
                                <circle cx="10" cy="21" r="1" />
                                <circle cx="18" cy="21" r="1" />
                            </svg>
                        </div>
                        <h4 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">
                            Katalog Produk
                        </h4>
                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">
                            Lihat koleksi produk Dcelup dan temukan produk yang sesuai.
                        </p>
                        <span class="mt-4 inline-flex items-center text-sm font-semibold text-amber-600 transition group-hover:text-amber-700 dark:text-amber-400 dark:group-hover:text-amber-300">
                            Jelajahi produk
                            <span class="ml-2 transition group-hover:translate-x-1">→</span>
                        </span>
                    </a>

                    {{-- Riwayat Pesanan --}}
                    <a href="{{ route('orders.index') }}"
                       class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-emerald-400 hover:shadow-md dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl dark:hover:border-emerald-500/40">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white dark:bg-slate-800 dark:text-emerald-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>
                        </div>
                        <h4 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">
                            Riwayat Pesanan
                        </h4>
                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">
                            Periksa pesanan yang telah dibuat, status pemrosesan, dan total pembayaran.
                        </p>
                        <span class="mt-4 inline-flex items-center text-sm font-semibold text-emerald-600 transition group-hover:text-emerald-700 dark:text-emerald-400 dark:group-hover:text-emerald-300">
                            Lihat pesanan
                            <span class="ml-2 transition group-hover:translate-x-1">→</span>
                        </span>
                    </a>

                    {{-- Keranjang --}}
                    <a href="{{ route('cart.index') }}"
                       class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-amber-400 hover:shadow-md dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl dark:hover:border-amber-500/40">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-amber-600 transition group-hover:bg-amber-600 group-hover:text-white dark:bg-slate-800 dark:text-amber-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h4 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">
                            Keranjang Belanja
                        </h4>
                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">
                            Periksa produk pilihan sebelum melanjutkan ke proses checkout.
                        </p>
                        <span class="mt-4 inline-flex items-center text-sm font-semibold text-amber-600 transition group-hover:text-amber-700 dark:text-amber-400 dark:group-hover:text-amber-300">
                            Buka keranjang
                            <span class="ml-2 transition group-hover:translate-x-1">→</span>
                        </span>
                    </a>

                    {{-- Profil --}}
                    <a href="{{ route('profile.edit') }}"
                       class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-slate-400 hover:shadow-md dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl dark:hover:border-slate-700">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-600 transition group-hover:bg-slate-700 group-hover:text-white dark:bg-slate-800 dark:text-slate-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 00-16 0" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </div>
                        <h4 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">
                            Pengaturan Profil
                        </h4>
                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">
                            Perbarui nama, alamat email, dan informasi akun.
                        </p>
                        <span class="mt-4 inline-flex items-center text-sm font-semibold text-slate-600 transition group-hover:text-slate-900 dark:text-slate-300 dark:group-hover:text-white">
                            Kelola profil
                            <span class="ml-2 transition group-hover:translate-x-1">→</span>
                        </span>
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
