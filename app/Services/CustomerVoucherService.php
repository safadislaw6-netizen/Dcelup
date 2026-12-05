<?php

namespace App\Services;

use App\Models\Order;
use App\Models\StoreSetting;
use App\Models\User;
use App\Models\VoucherSetting;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class CustomerVoucherService
{
    public const TYPE_SHIPPING = 'shipping_5000';
    public const TYPE_FOOD = 'food_5000';
    public const VOUCHER_VALUE = 5000.0;
    public const PURCHASES_PER_CYCLE = 10;

    public function purchasesPerCycle(): int
    {
        return StoreSetting::current()->effectiveVoucherPurchasesPerCycle();
    }

    /**
     * Daftar 2 voucher resmi D'Celup tanpa kode voucher (dibaca dinamis dari pengaturan Admin).
     *
     * @return array<string, array<string, mixed>>
     */
    public function catalog(): array
    {
        $cycle = $this->purchasesPerCycle();

        $defaults = [
            self::TYPE_SHIPPING => [
                'type' => self::TYPE_SHIPPING,
                'title' => 'Voucher Gratis Ongkir',
                'category' => 'Gratis Ongkir',
                'amount' => self::VOUCHER_VALUE,
                'description' => "Potongan biaya pengiriman otomatis per akun tanpa kode voucher. Berlaku 1 kali pakai untuk pengguna baru, hangus setelah dipakai atau saat mencapai {$cycle} kali pembelian, lalu terbuka lagi setelah {$cycle} kali pembelian.",
                'is_active' => true,
            ],
            self::TYPE_FOOD => [
                'type' => self::TYPE_FOOD,
                'title' => 'Voucher Potongan Harga Makanan',
                'category' => 'Potongan Makanan',
                'amount' => self::VOUCHER_VALUE,
                'description' => "Potongan harga makanan otomatis per akun tanpa kode voucher. Berlaku 1 kali pakai untuk pengguna baru, hangus setelah dipakai atau saat mencapai {$cycle} kali pembelian, lalu terbuka lagi setelah {$cycle} kali pembelian.",
                'is_active' => true,
            ],
        ];

        if (Schema::hasTable('voucher_settings')) {
            $rows = VoucherSetting::query()
                ->whereIn('type', [self::TYPE_SHIPPING, self::TYPE_FOOD])
                ->get()
                ->keyBy('type');

            foreach ($defaults as $type => $default) {
                if (isset($rows[$type])) {
                    $row = $rows[$type];
                    $defaults[$type]['title'] = $row->title;
                    $defaults[$type]['category'] = $row->category;
                    $defaults[$type]['amount'] = (float) $row->amount;
                    $defaults[$type]['description'] = (string) ($row->description ?? $default['description']);
                    $defaults[$type]['is_active'] = (bool) $row->is_active;
                }
            }
        }

        foreach ($defaults as $type => $item) {
            $formattedAmount = number_format((float) $item['amount'], 0, ',', '.');
            $defaults[$type]['benefit'] = $type === self::TYPE_SHIPPING
                ? "Gratis Ongkir Rp {$formattedAmount}"
                : "Potongan Rp {$formattedAmount}";
        }

        return $defaults;
    }

    /**
     * Ringkasan status voucher untuk akun pelanggan (atau preview untuk tamu).
     *
     * @return array<string, mixed>
     */
    public function summaryForUser(?User $user): array
    {
        $catalog = $this->catalog();
        $purchasesPerCycle = $this->purchasesPerCycle();

        if (! $user || $user->isStaff()) {
            $vouchers = collect($catalog)->map(function (array $item) {
                $isActive = (bool) ($item['is_active'] ?? true);

                return array_merge($item, [
                    'available' => false,
                    'used_in_cycle' => false,
                    'status_label' => $isActive
                        ? 'Khusus Akun Pelanggan (1x Pakai)'
                        : 'Sedang Dinonaktifkan Admin',
                ]);
            })->all();

            return [
                'is_guest' => true,
                'orders_count' => 0,
                'current_cycle' => 0,
                'orders_in_cycle' => 0,
                'orders_remaining' => $purchasesPerCycle,
                'purchases_per_cycle' => $purchasesPerCycle,
                'period_label' => "Pengguna Baru (1x Pakai) & Setiap {$purchasesPerCycle}x Pembelian",
                'available_count' => 0,
                'vouchers' => $vouchers,
            ];
        }

        $ordersCount = Order::query()
            ->where('user_id', $user->id)
            ->where('status', '!=', 'cancelled')
            ->count();

        $currentCycle = intdiv($ordersCount, $purchasesPerCycle);
        $ordersInCycle = $ordersCount % $purchasesPerCycle;
        $ordersRemaining = $purchasesPerCycle - $ordersInCycle;

        $usedTypes = Order::query()
            ->where('user_id', $user->id)
            ->where('status', '!=', 'cancelled')
            ->where('voucher_cycle', $currentCycle)
            ->whereNotNull('voucher_type')
            ->pluck('voucher_type')
            ->unique()
            ->all();

        $periodLabel = $currentCycle === 0
            ? 'Voucher Pengguna Baru (1x Pakai)'
            : 'Voucher Reward ' . ($currentCycle * $purchasesPerCycle) . 'x Pembelian (1x Pakai)';

        $availableCount = 0;
        $vouchers = [];

        foreach ($catalog as $type => $item) {
            $isActive = (bool) ($item['is_active'] ?? true);
            $usedInCycle = in_array($type, $usedTypes, true);
            $available = $isActive && ! $usedInCycle;

            if ($available) {
                $availableCount++;
            }

            if (! $isActive) {
                $statusLabel = 'Sedang Dinonaktifkan Admin';
            } elseif ($usedInCycle) {
                $statusLabel = 'Hangus (Sudah Terpakai)';
            } else {
                $statusLabel = $currentCycle === 0
                    ? 'Tersedia • Pengguna Baru (1x Pakai)'
                    : "Tersedia • Reward {$purchasesPerCycle}x Pembelian";
            }

            $vouchers[$type] = array_merge($item, [
                'available' => $available,
                'used_in_cycle' => $usedInCycle,
                'status_label' => $statusLabel,
            ]);
        }

        return [
            'is_guest' => false,
            'orders_count' => $ordersCount,
            'current_cycle' => $currentCycle,
            'orders_in_cycle' => $ordersInCycle,
            'orders_remaining' => $ordersRemaining,
            'purchases_per_cycle' => $purchasesPerCycle,
            'period_label' => $periodLabel,
            'available_count' => $availableCount,
            'vouchers' => $vouchers,
        ];
    }

    /**
     * Memvalidasi dan menghitung potongan voucher pada saat checkout di dalam transaksi.
     *
     * @return array<string, mixed>
     */
    public function applyForOrder(
        User $user,
        ?string $voucherType,
        float $subtotal,
        float $rawShippingCost,
        string $deliveryType
    ): array {
        $voucherType = $voucherType ? trim($voucherType) : null;

        if (! $voucherType) {
            return [
                'voucher_type' => null,
                'voucher_label' => null,
                'voucher_cycle' => null,
                'food_discount' => 0.0,
                'shipping_discount' => 0.0,
                'final_shipping_cost' => $rawShippingCost,
                'total' => $subtotal + $rawShippingCost,
            ];
        }

        $summary = $this->summaryForUser($user);
        $voucher = $summary['vouchers'][$voucherType] ?? null;

        if (! $voucher) {
            throw new RuntimeException('Jenis voucher yang dipilih tidak valid.');
        }

        if (! ($voucher['is_active'] ?? true)) {
            throw new RuntimeException('Voucher ini sedang dinonaktifkan oleh admin toko.');
        }

        if (! $voucher['available']) {
            $cycleTarget = $summary['purchases_per_cycle'] ?? self::PURCHASES_PER_CYCLE;

            throw new RuntimeException(
                "Voucher sudah digunakan dan hangus. Voucher baru akan terbuka kembali setelah mencapai {$cycleTarget} kali pembelian per akun."
            );
        }

        $voucherAmount = (float) ($voucher['amount'] ?? self::VOUCHER_VALUE);
        $foodDiscount = 0.0;
        $shippingDiscount = 0.0;
        $finalShippingCost = $rawShippingCost;

        if ($voucherType === self::TYPE_SHIPPING) {
            if ($deliveryType !== 'delivery' || $rawShippingCost <= 0) {
                throw new RuntimeException(
                    "{$voucher['title']} ({$voucher['benefit']}) hanya dapat digunakan untuk pesanan antar yang memiliki biaya ongkir."
                );
            }

            $shippingDiscount = min($rawShippingCost, $voucherAmount);
            $finalShippingCost = max(0.0, $rawShippingCost - $shippingDiscount);
        } elseif ($voucherType === self::TYPE_FOOD) {
            $foodDiscount = min($subtotal, $voucherAmount);
        }

        $total = max(0.0, $subtotal - $foodDiscount) + $finalShippingCost;

        return [
            'voucher_type' => $voucherType,
            'voucher_label' => $voucher['title'] . ' (' . $voucher['benefit'] . ')',
            'voucher_cycle' => $summary['current_cycle'],
            'food_discount' => $foodDiscount,
            'shipping_discount' => $shippingDiscount,
            'final_shipping_cost' => $finalShippingCost,
            'total' => $total,
        ];
    }
}
