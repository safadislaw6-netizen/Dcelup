<?php

namespace App\Services;

use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class SalesRecapService
{
    /**
     * Menghitung ringkasan rekapan penjualan mingguan untuk N minggu terakhir.
     *
     * @return array<int, array<string, mixed>>
     */
    public function recentWeeks(int $weeks = 4): array
    {
        $weeks = max(1, min($weeks, 24));
        $currentWeekStart = CarbonImmutable::now()->startOfWeek(CarbonImmutable::MONDAY);
        $oldestStart = $currentWeekStart->subWeeks($weeks - 1)->startOfDay();
        $newestEnd = $currentWeekStart->endOfWeek(CarbonImmutable::SUNDAY)->endOfDay();

        $orders = Order::query()
            ->whereBetween('created_at', [$oldestStart, $newestEnd])
            ->with('orderDetails')
            ->get();

        $recaps = [];

        for ($offset = 0; $offset < $weeks; $offset++) {
            $weekStart = $currentWeekStart->subWeeks($offset)->startOfDay();
            $weekEnd = $weekStart->endOfWeek(CarbonImmutable::SUNDAY)->endOfDay();

            $weekOrders = $orders->filter(
                fn (Order $order) => $order->created_at >= $weekStart && $order->created_at <= $weekEnd
            );

            $recaps[] = $this->summarizePeriod(
                orders: $weekOrders,
                start: $weekStart,
                end: $weekEnd,
                label: $offset === 0
                    ? 'Minggu Ini'
                    : ($offset === 1 ? '1 Minggu Lalu' : "{$offset} Minggu Lalu"),
                weekKey: $weekStart->format('o-\WW'),
                isCurrent: $offset === 0
            );
        }

        return $recaps;
    }

    /**
     * Menghitung laporan detail untuk satu minggu tertentu beserta rincian harian & produk terlaris.
     *
     * @return array<string, mixed>
     */
    public function weeklyDetail(?string $weekKey = null): array
    {
        $weekStart = $this->resolveWeekStart($weekKey);
        $weekEnd = $weekStart->endOfWeek(CarbonImmutable::SUNDAY)->endOfDay();

        $orders = Order::query()
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->with('orderDetails')
            ->get();

        $isCurrent = $weekStart->equalTo(CarbonImmutable::now()->startOfWeek(CarbonImmutable::MONDAY));

        $summary = $this->summarizePeriod(
            orders: $orders,
            start: $weekStart,
            end: $weekEnd,
            label: $isCurrent ? 'Minggu Ini' : 'Periode Minggu ' . $weekStart->format('d M Y'),
            weekKey: $weekStart->format('o-\WW'),
            isCurrent: $isCurrent
        );

        $dailyBreakdown = [];
        $dayNames = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        for ($dayIndex = 0; $dayIndex < 7; $dayIndex++) {
            $dayStart = $weekStart->addDays($dayIndex)->startOfDay();
            $dayEnd = $dayStart->endOfDay();

            $dayOrders = $orders->filter(
                fn (Order $order) => $order->created_at >= $dayStart && $order->created_at <= $dayEnd
            );

            $dailyBreakdown[] = $this->summarizePeriod(
                orders: $dayOrders,
                start: $dayStart,
                end: $dayEnd,
                label: $dayNames[$dayIndex] . ', ' . $dayStart->format('d M Y'),
                weekKey: $dayStart->format('Y-m-d'),
                isCurrent: $dayStart->isToday()
            );
        }

        $topProducts = $orders
            ->where('status', '!=', 'cancelled')
            ->flatMap(fn (Order $order) => $order->orderDetails)
            ->groupBy('product_name')
            ->map(function (Collection $details, string $name) {
                return [
                    'product_name' => $name,
                    'quantity_sold' => (int) $details->sum('quantity'),
                    'gross_sales' => (float) $details->sum('subtotal'),
                ];
            })
            ->sortByDesc('quantity_sold')
            ->take(5)
            ->values()
            ->all();

        return [
            'selected_week_key' => $weekStart->format('o-\WW'),
            'summary' => $summary,
            'daily_breakdown' => $dailyBreakdown,
            'top_products' => $topProducts,
            'recent_weeks' => $this->recentWeeks(8),
        ];
    }

    protected function resolveWeekStart(?string $weekKey): CarbonImmutable
    {
        if ($weekKey && preg_match('/^(\d{4})-W(\d{2})$/', trim($weekKey), $matches)) {
            return CarbonImmutable::now()
                ->setISODate((int) $matches[1], (int) $matches[2], 1)
                ->startOfDay();
        }

        return CarbonImmutable::now()->startOfWeek(CarbonImmutable::MONDAY)->startOfDay();
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return array<string, mixed>
     */
    protected function summarizePeriod(
        Collection $orders,
        CarbonImmutable $start,
        CarbonImmutable $end,
        string $label,
        string $weekKey,
        bool $isCurrent
    ): array {
        $activeOrders = $orders->where('status', '!=', 'cancelled');
        $paidOrders = $activeOrders->where('payment_status', 'paid');
        $cancelledCount = $orders->where('status', 'cancelled')->count();

        $itemsSold = (int) $activeOrders->sum(
            fn (Order $order) => $order->orderDetails->sum('quantity')
        );

        $voucherDiscount = (float) $activeOrders->sum(
            fn (Order $order) => (float) $order->discount + (float) ($order->shipping_discount ?? 0)
        );

        return [
            'week_key' => $weekKey,
            'label' => $label,
            'date_range' => $start->format('d M') . ' - ' . $end->format('d M Y'),
            'is_current' => $isCurrent,
            'orders_count' => $activeOrders->count(),
            'paid_orders_count' => $paidOrders->count(),
            'cancelled_count' => $cancelledCount,
            'items_sold' => $itemsSold,
            'gross_orders_total' => (float) $activeOrders->sum('total'),
            'paid_revenue' => (float) $paidOrders->sum('total'),
            'voucher_discount' => $voucherDiscount,
        ];
    }
}
