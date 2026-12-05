<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class StoreSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'outlet_name',
        'outlet_address',
        'latitude',
        'longitude',
        'maps_url',
        'free_shipping_radius_km',
        'extra_shipping_fee_per_km',
        'voucher_purchases_per_cycle',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'free_shipping_radius_km' => 'float',
            'extra_shipping_fee_per_km' => 'float',
            'voucher_purchases_per_cycle' => 'integer',
        ];
    }

    /**
     * Ambil pengaturan alamat outlet toko aktif atau nilai default dari konfigurasi.
     */
    public static function current(): self
    {
        if (Schema::hasTable('store_settings')) {
            $setting = self::query()->first();
            if ($setting) {
                return $setting;
            }
        }

        return new self([
            'outlet_name' => config('store.name', "Outlet Pusat D'Celup Chicken Crispy"),
            'outlet_address' => null,
            'latitude' => config('store.latitude', -7.816500),
            'longitude' => config('store.longitude', 110.382200),
            'maps_url' => config('store.maps_url'),
            'free_shipping_radius_km' => config('store.free_shipping_radius_km', 2.0),
            'extra_shipping_fee_per_km' => config('store.extra_shipping_fee_per_km', 3000.0),
            'voucher_purchases_per_cycle' => 10,
        ]);
    }

    /**
     * Menghasilkan tautan Google Maps terbaik berdasarkan pengaturan outlet saat ini.
     */
    public function resolvedMapsUrl(): string
    {
        if (!empty(trim((string) $this->maps_url))) {
            return trim((string) $this->maps_url);
        }

        if ($this->latitude !== null && $this->longitude !== null) {
            return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
        }

        if (!empty(trim((string) $this->outlet_address))) {
            return 'https://www.google.com/maps/search/?api=1&query=' . urlencode(trim((string) $this->outlet_address));
        }

        return config('store.maps_url', "https://www.google.com/maps/search/?api=1&query=D%27Celup+Chicken+Crispy");
    }

    public function effectiveLatitude(): float
    {
        return $this->latitude !== null
            ? (float) $this->latitude
            : (float) config('store.latitude', -7.816500);
    }

    public function effectiveLongitude(): float
    {
        return $this->longitude !== null
            ? (float) $this->longitude
            : (float) config('store.longitude', 110.382200);
    }

    public function effectiveRadiusKm(): float
    {
        return $this->free_shipping_radius_km !== null
            ? (float) $this->free_shipping_radius_km
            : (float) config('store.free_shipping_radius_km', 2.0);
    }

    public function effectiveExtraFeePerKm(): float
    {
        return $this->extra_shipping_fee_per_km !== null
            ? (float) $this->extra_shipping_fee_per_km
            : (float) config('store.extra_shipping_fee_per_km', 3000.0);
    }

    public function effectiveVoucherPurchasesPerCycle(): int
    {
        return max(1, (int) ($this->voucher_purchases_per_cycle ?: 10));
    }

    /**
     * Hitung jarak (km) antara koordinat outlet toko dan titik koordinat pelanggan (Haversine).
     */
    public function distanceKmFrom(float $lat, float $lng): float
    {
        $outletLat = $this->effectiveLatitude();
        $outletLng = $this->effectiveLongitude();

        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat - $outletLat);
        $dLng = deg2rad($lng - $outletLng);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($outletLat)) * cos(deg2rad($lat))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadiusKm * $c, 2);
    }

    /**
     * Hitung biaya ongkir pengiriman berdasarkan radius outlet (default 2 km).
     *
     * @return array{distance_km: float|null, radius_km: float, excess_km: int, within_radius: bool, shipping_cost: float, fee_per_km: float}
     */
    public function calculateShipping(?float $lat, ?float $lng, string $deliveryType = 'delivery'): array
    {
        $radiusKm = $this->effectiveRadiusKm();
        $feePerKm = $this->effectiveExtraFeePerKm();

        if ($deliveryType === 'pickup' || $lat === null || $lng === null) {
            return [
                'distance_km' => null,
                'radius_km' => $radiusKm,
                'excess_km' => 0,
                'within_radius' => true,
                'shipping_cost' => 0.0,
                'fee_per_km' => $feePerKm,
            ];
        }

        $distanceKm = $this->distanceKmFrom($lat, $lng);

        if ($distanceKm <= $radiusKm) {
            return [
                'distance_km' => $distanceKm,
                'radius_km' => $radiusKm,
                'excess_km' => 0,
                'within_radius' => true,
                'shipping_cost' => 0.0,
                'fee_per_km' => $feePerKm,
            ];
        }

        $excessKm = (int) max(1, ceil($distanceKm - $radiusKm));
        $shippingCost = round($excessKm * $feePerKm, 2);

        return [
            'distance_km' => $distanceKm,
            'radius_km' => $radiusKm,
            'excess_km' => $excessKm,
            'within_radius' => false,
            'shipping_cost' => $shippingCost,
            'fee_per_km' => $feePerKm,
        ];
    }
}
