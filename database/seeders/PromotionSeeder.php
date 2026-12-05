<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $promotions = [
            [
                'name' => 'Flash Sale Spesial Dcelup',
                'slug' => 'flash-sale-spesial-dcelup',
                'description' => 'Diskon super hemat 20% untuk produk-produk terbaik Dcelup. Kuota terbatas setiap harinya!',
                'type' => 'percentage',
                'value' => 20.00,
                'minimum_purchase' => 50000.00,
                'maximum_discount' => 30000.00,
                'start_at' => now()->subDays(2),
                'end_at' => now()->addDays(14),
                'banner' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Diskon Pengguna Baru Dcelup',
                'slug' => 'diskon-pengguna-baru-dcelup',
                'description' => 'Selamat datang di Dcelup! Dapatkan potongan langsung Rp 15.000 untuk pembelian pertama Anda.',
                'type' => 'fixed',
                'value' => 15000.00,
                'minimum_purchase' => 0.00,
                'maximum_discount' => 15000.00,
                'start_at' => now()->subDays(5),
                'end_at' => now()->addDays(30),
                'banner' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Voucher Belanja Sehat Hemat',
                'slug' => 'voucher-belanja-sehat-hemat',
                'description' => 'Potongan 15% untuk seluruh varian teh celup herbal pilihan dengan belanja minimal Rp 100.000.',
                'type' => 'percentage',
                'value' => 15.00,
                'minimum_purchase' => 100000.00,
                'maximum_discount' => 25000.00,
                'start_at' => now()->subDays(1),
                'end_at' => now()->addDays(21),
                'banner' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Voucher Subsidi Ongkir Merata',
                'slug' => 'voucher-subsidi-ongkir-merata',
                'description' => 'Subsidi ongkos kirim hingga Rp 20.000 untuk pengiriman ke seluruh kota di Indonesia.',
                'type' => 'fixed',
                'value' => 20000.00,
                'minimum_purchase' => 75000.00,
                'maximum_discount' => 20000.00,
                'start_at' => now()->subDays(7),
                'end_at' => now()->addDays(40),
                'banner' => null,
                'is_active' => true,
            ],
        ];

        $products = Product::where('is_active', true)->get();

        foreach ($promotions as $promoData) {
            $promo = Promotion::updateOrCreate(
                ['slug' => $promoData['slug']],
                $promoData
            );

            // Hubungkan dengan beberapa produk jika ada
            if ($products->isNotEmpty()) {
                $promo->products()->syncWithoutDetaching($products->pluck('id'));
            }
        }
    }
}
