<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-wide text-slate-900 dark:text-white">
                    Rekapan Mingguan Penjualan
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Laporan transaksi, item terjual, potongan voucher, dan omset penjualan mingguan untuk Admin &amp; Pengelola Outlet.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="inline-flex w-fit items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    @php
        $summary = $report['summary'];
        $dailyBreakdown = $report['daily_breakdown'] ?? [];
        $recentWeeks = $report['recent_weeks'] ?? [];
        $topProducts = $report['top_products'] ?? [];
    @endphp

    <div class="min-h-screen bg-slate-50 py-8 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Filter Pilih Minggu --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                <form method="GET" action="{{ route('admin.reports.weekly') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">
                            Periode Terpilih
                        </span>
                        <h3 class="mt-1 text-lg font-extrabold text-slate-900 dark:text-white">
                            {{ $summary['label'] }} ({{ $summary['date_range'] }})
                        </h3>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <select name="week"
                                aria-label="Pilih Minggu Laporan"
                                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                            @foreach ($recentWeeks as $option)
                                <option value="{{ $option['week_key'] }}" {{ $option['week_key'] === $report['selected_week_key'] ? 'selected' : '' }}>
                                    {{ $option['label'] }} ({{ $option['date_range'] }})
                                </option>
                            @endforeach
                        </select>

                        <button type="submit"
                                class="rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-2.5 text-sm font-bold text-white shadow-md transition hover:from-red-500 hover:to-amber-500">
                            Tampilkan
                        </button>
                    </div>
                </form>
            </section>

            {{-- Ringkasan Angka Minggu Terpilih --}}
            <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-emerald-300 bg-emerald-50/40 p-5 shadow-sm dark:border-emerald-500/30 dark:bg-emerald-950/20">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-800 dark:text-emerald-400">
                        Omset Penjualan Lunas
                    </p>
                    <p class="mt-2 text-2xl font-black text-emerald-700 dark:text-emerald-300">
                        Rp{{ number_format((float) $summary['paid_revenue'], 0, ',', '.') }}
                    </p>
                    <p class="mt-1.5 text-xs text-slate-600 dark:text-slate-400">
                        Dari {{ $summary['paid_orders_count'] }} pesanan berstatus Lunas
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/90">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Total Nilai Pesanan Aktif
                    </p>
                    <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">
                        Rp{{ number_format((float) $summary['gross_orders_total'], 0, ',', '.') }}
                    </p>
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                        {{ $summary['orders_count'] }} aktif &bull; {{ $summary['cancelled_count'] }} dibatalkan
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/90">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Total Item Terjual
                    </p>
                    <p class="mt-2 text-2xl font-black text-amber-700 dark:text-amber-400">
                        {{ number_format($summary['items_sold'], 0, ',', '.') }} Porsi
                    </p>
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                        Akumulasi kuantitas pesanan non-batal
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/90">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Total Potongan Voucher
                    </p>
                    <p class="mt-2 text-2xl font-black text-rose-600 dark:text-rose-400">
                        Rp{{ number_format((float) $summary['voucher_discount'], 0, ',', '.') }}
                    </p>
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                        Diskon makanan &amp; subsidi ongkir
                    </p>
                </div>
            </section>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                {{-- Rincian Harian (Senin s/d Minggu) --}}
                <section class="lg:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900/90">
                    <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">
                            Rincian Penjualan Harian ({{ $summary['date_range'] }})
                        </h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                            <thead class="bg-slate-50 dark:bg-slate-950/80">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Hari &amp; Tanggal</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Pesanan</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Lunas</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Item</th>
                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Omset Lunas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                                @foreach ($dailyBreakdown as $day)
                                    <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40 {{ $day['is_current'] ? 'bg-amber-50/40 dark:bg-amber-950/15' : '' }}">
                                        <td class="whitespace-nowrap px-5 py-3 text-sm font-semibold text-slate-900 dark:text-white">
                                            {{ $day['label'] }}
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-center text-sm text-slate-700 dark:text-slate-300">
                                            {{ $day['orders_count'] }}
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-center text-sm font-semibold text-emerald-700 dark:text-emerald-400">
                                            {{ $day['paid_orders_count'] }}
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-center text-sm text-slate-700 dark:text-slate-300">
                                            {{ $day['items_sold'] }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3 text-right text-sm font-bold text-slate-900 dark:text-white">
                                            Rp{{ number_format((float) $day['paid_revenue'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Produk Terlaris Minggu Terpilih --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900/90">
                    <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">
                            Menu Terlaris Minggu Ini
                        </h3>
                    </div>

                    <div class="p-5">
                        @if (count($topProducts) > 0)
                            <div class="space-y-4">
                                @foreach ($topProducts as $idx => $item)
                                    <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5 dark:border-slate-800 dark:bg-slate-950/70">
                                        <div class="min-w-0">
                                            <span class="text-[11px] font-extrabold text-amber-700 dark:text-amber-400">
                                                #{{ $idx + 1 }} Terlaris
                                            </span>
                                            <p class="truncate text-sm font-bold text-slate-900 dark:text-white">
                                                {{ $item['product_name'] }}
                                            </p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                Nilai: Rp{{ number_format((float) $item['gross_sales'], 0, ',', '.') }}
                                            </p>
                                        </div>
                                        <span class="shrink-0 rounded-lg bg-amber-100 px-2.5 py-1 text-xs font-black text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">
                                            {{ $item['quantity_sold'] }} porsi
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Belum ada transaksi penjualan pada minggu yang dipilih.
                            </p>
                        @endif
                    </div>
                </section>
            </div>

            {{-- Perbandingan 8 Minggu Terakhir --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900/90">
                <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">
                        Rekapan Perbandingan 8 Minggu Terakhir
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                        <thead class="bg-slate-50 dark:bg-slate-950/80">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Periode</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Pesanan Aktif</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Pesanan Lunas</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Item Terjual</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Potongan Voucher</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Omset Lunas</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-400">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                            @foreach ($recentWeeks as $week)
                                <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40 {{ $week['week_key'] === $report['selected_week_key'] ? 'bg-amber-50/50 dark:bg-amber-950/20' : '' }}">
                                    <td class="whitespace-nowrap px-5 py-3.5 text-sm">
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $week['label'] }}</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $week['date_range'] }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-center text-sm font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $week['orders_count'] }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-center text-sm font-semibold text-emerald-700 dark:text-emerald-400">
                                        {{ $week['paid_orders_count'] }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-center text-sm text-slate-800 dark:text-slate-200">
                                        {{ $week['items_sold'] }} porsi
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right text-sm text-rose-600 dark:text-rose-400">
                                        Rp{{ number_format((float) $week['voucher_discount'], 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right text-sm font-extrabold text-emerald-700 dark:text-emerald-400">
                                        Rp{{ number_format((float) $week['paid_revenue'], 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-center text-sm">
                                        <a href="{{ route('admin.reports.weekly', ['week' => $week['week_key']]) }}"
                                           class="inline-flex rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
