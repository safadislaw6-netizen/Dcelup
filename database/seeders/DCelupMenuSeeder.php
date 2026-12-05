<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DCelupMenuSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori Menu Sesuai Menu D'Celup Chicken Crispy
        $categoriesData = [
            [
                'name' => 'Ayam Crispy Celup',
                'slug' => 'ayam-crispy-celup',
                'description' => 'Ayam goreng crispy renyah berpadu dengan aneka saus celup istimewa khas Dcelup.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Kentang Krwil',
                'slug' => 'kentang-krwil',
                'description' => 'Kentang curly/keriting goreng garing renyah dengan lumuran saus lezat.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Matcha',
                'slug' => 'matcha',
                'description' => 'Minuman olahan matcha segar dan dingin dengan kombinasi rasa kekinian.',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cData) {
            $categories[$cData['slug']] = Category::updateOrCreate(
                ['slug' => $cData['slug']],
                $cData
            );
        }

        // 2. Daftar Menu Lengkap Berdasarkan Gambar Menu
        $productsData = [
            // --- AYAM CRISPY CELUP ---
            [
                'category_slug' => 'ayam-crispy-celup',
                'name' => 'Ayam Crispy Saus Barbeque Spicy',
                'slug' => 'ayam-crispy-saus-barbeque-spicy',
                'sku' => 'AYM-BBQ-SPICY',
                'description' => 'Ayam goreng crispy renyah dengan balutan saus Barbeque Spicy khas Dcelup yang gurih dan pedas mantap. Porsi lezat yang pas untuk dinikmati kapan saja. (Tersedia opsi + Nasi Rp 17.000).',
                'price' => 13000,
                'compare_price' => 17000,
                'stock' => 50,
                'minimum_stock' => 5,
                'image' => 'products/ayam-bbq-spicy.png',
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'category_slug' => 'ayam-crispy-celup',
                'name' => 'Ayam Crispy Saus Keju',
                'slug' => 'ayam-crispy-saus-keju',
                'sku' => 'AYM-KEJU',
                'description' => 'Ayam crispy gurih renyah dengan siraman saus keju lumer yang creamy, asin, dan gurih berlimpah. (Tersedia opsi + Nasi Rp 17.000).',
                'price' => 13000,
                'compare_price' => 17000,
                'stock' => 45,
                'minimum_stock' => 5,
                'image' => 'products/ayam-keju.png',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'category_slug' => 'ayam-crispy-celup',
                'name' => 'Ayam Crispy Saus Sadis',
                'slug' => 'ayam-crispy-saus-sadis',
                'sku' => 'AYM-SADIS',
                'description' => 'Ayam crispy berbalut saus sadis dengan level kepedasan ekstra nampol yang menggigit di lidah para pecinta pedas. (Tersedia opsi + Nasi Rp 17.000).',
                'price' => 13000,
                'compare_price' => 17000,
                'stock' => 40,
                'minimum_stock' => 5,
                'image' => 'products/ayam-sadis.png',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'category_slug' => 'ayam-crispy-celup',
                'name' => 'Ayam Crispy Saus Teriyaki',
                'slug' => 'ayam-crispy-saus-teriyaki',
                'sku' => 'AYM-TERIYAKI',
                'description' => 'Ayam crispy renyah berpadu saus teriyaki manis gurih khas oriental dan taburan wijen harum. (Tersedia opsi + Nasi Rp 17.000).',
                'price' => 13000,
                'compare_price' => 17000,
                'stock' => 40,
                'minimum_stock' => 5,
                'image' => 'products/ayam-teriyaki.png',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'category_slug' => 'ayam-crispy-celup',
                'name' => 'Ayam Crispy Saus Mentai',
                'slug' => 'ayam-crispy-saus-mentai',
                'sku' => 'AYM-MENTAI',
                'description' => 'Ayam crispy renyah diselimuti saus mentai yang creamy, gurih dan beraroma khas nikmat. (Tersedia opsi + Nasi Rp 17.000).',
                'price' => 13000,
                'compare_price' => 17000,
                'stock' => 35,
                'minimum_stock' => 5,
                'image' => 'products/ayam-mentai.png',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'category_slug' => 'ayam-crispy-celup',
                'name' => 'Ayam Crispy Saus Lada Hitam',
                'slug' => 'ayam-crispy-saus-lada-hitam',
                'sku' => 'AYM-LADA-HITAM',
                'description' => 'Ayam crispy lezat berlumur saus lada hitam pekat yang hangat, gurih, dan beraroma rempah kuat. (Tersedia opsi + Nasi Rp 17.000).',
                'price' => 13000,
                'compare_price' => 17000,
                'stock' => 35,
                'minimum_stock' => 5,
                'image' => 'products/ayam-lada-hitam.png',
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'category_slug' => 'ayam-crispy-celup',
                'name' => 'Ayam Crispy Original',
                'slug' => 'ayam-crispy-original',
                'sku' => 'AYM-ORIGINAL',
                'description' => 'Ayam goreng tepung renyah bumbu original Dcelup, empuk gurih dan juicy di dalam. (Tersedia opsi + Nasi Rp 14.000).',
                'price' => 10000,
                'compare_price' => 14000,
                'stock' => 60,
                'minimum_stock' => 5,
                'image' => 'products/ayam-original.png',
                'is_featured' => true,
                'sort_order' => 7,
            ],

            // --- KENTANG KRWIL ---
            [
                'category_slug' => 'kentang-krwil',
                'name' => 'Kentang Krwil Saus Barbeque Spicy',
                'slug' => 'kentang-krwil-saus-barbeque-spicy',
                'sku' => 'KTG-BBQ-SPICY',
                'description' => 'Kentang goreng keriting renyah dengan lumuran saus Barbeque Spicy gurih pedas. (Tersedia porsi Large Rp 14.000).',
                'price' => 10000,
                'compare_price' => 14000,
                'stock' => 45,
                'minimum_stock' => 5,
                'image' => 'products/kentang-bbq-spicy.png',
                'is_featured' => true,
                'sort_order' => 8,
            ],
            [
                'category_slug' => 'kentang-krwil',
                'name' => 'Kentang Krwil Saus Keju',
                'slug' => 'kentang-krwil-saus-keju',
                'sku' => 'KTG-KEJU',
                'description' => 'Kentang keriting renyah disiram saus keju melimpah yang gurih dan nikmat. (Tersedia porsi Large Rp 14.000).',
                'price' => 10000,
                'compare_price' => 14000,
                'stock' => 40,
                'minimum_stock' => 5,
                'image' => 'products/kentang-keju.png',
                'is_featured' => true,
                'sort_order' => 9,
            ],
            [
                'category_slug' => 'kentang-krwil',
                'name' => 'Kentang Krwil Saus Sadis',
                'slug' => 'kentang-krwil-saus-sadis',
                'sku' => 'KTG-SADIS',
                'description' => 'Kentang keriting renyah bertabur saus sadis pedas menggoda. (Tersedia porsi Large Rp 14.000).',
                'price' => 10000,
                'compare_price' => 14000,
                'stock' => 35,
                'minimum_stock' => 5,
                'image' => 'products/kentang-sadis.png',
                'is_featured' => false,
                'sort_order' => 10,
            ],
            [
                'category_slug' => 'kentang-krwil',
                'name' => 'Kentang Krwil Saus Teriyaki',
                'slug' => 'kentang-krwil-saus-teriyaki',
                'sku' => 'KTG-TERIYAKI',
                'description' => 'Kentang keriting garing dengan saus teriyaki manis gurih dan taburan wijen. (Tersedia porsi Large Rp 14.000).',
                'price' => 10000,
                'compare_price' => 14000,
                'stock' => 35,
                'minimum_stock' => 5,
                'image' => 'products/kentang-teriyaki.png',
                'is_featured' => false,
                'sort_order' => 11,
            ],
            [
                'category_slug' => 'kentang-krwil',
                'name' => 'Kentang Krwil Saus Mentai',
                'slug' => 'kentang-krwil-saus-mentai',
                'sku' => 'KTG-MENTAI',
                'description' => 'Kentang keriting garing dibalut saus mentai creamy yang lezat. (Tersedia porsi Large Rp 14.000).',
                'price' => 10000,
                'compare_price' => 14000,
                'stock' => 35,
                'minimum_stock' => 5,
                'image' => 'products/kentang-mentai.png',
                'is_featured' => false,
                'sort_order' => 12,
            ],
            [
                'category_slug' => 'kentang-krwil',
                'name' => 'Kentang Krwil Saus Lada Hitam',
                'slug' => 'kentang-krwil-saus-lada-hitam',
                'sku' => 'KTG-LADA-HITAM',
                'description' => 'Kentang keriting renyah dengan aroma pedas lada hitam pekat yang nikmat. (Tersedia porsi Large Rp 14.000).',
                'price' => 10000,
                'compare_price' => 14000,
                'stock' => 35,
                'minimum_stock' => 5,
                'image' => 'products/kentang-lada-hitam.png',
                'is_featured' => false,
                'sort_order' => 13,
            ],
            [
                'category_slug' => 'kentang-krwil',
                'name' => 'Kentang Krwil Original',
                'slug' => 'kentang-krwil-original',
                'sku' => 'KTG-ORIGINAL',
                'description' => 'Kentang keriting renyah original gurih asin pas. (Tersedia porsi Large Rp 11.000).',
                'price' => 8000,
                'compare_price' => 11000,
                'stock' => 50,
                'minimum_stock' => 5,
                'image' => 'products/kentang-original.png',
                'is_featured' => false,
                'sort_order' => 14,
            ],

            // --- MATCHA ---
            [
                'category_slug' => 'matcha',
                'name' => 'Matcha Latte',
                'slug' => 'matcha-latte',
                'sku' => 'MTC-LATTE',
                'description' => 'Minuman matcha asli berpadu kesegaran susu creamy disajikan dingin menyegarkan.',
                'price' => 13000,
                'compare_price' => null,
                'stock' => 40,
                'minimum_stock' => 5,
                'image' => 'products/matcha-latte.png',
                'is_featured' => true,
                'sort_order' => 15,
            ],
            [
                'category_slug' => 'matcha',
                'name' => 'Matcha Coklat',
                'slug' => 'matcha-coklat',
                'sku' => 'MTC-COKLAT',
                'description' => 'Kombinasi nikmat teh hijau matcha aromatik dengan rasa coklat manis legit yang pas.',
                'price' => 15000,
                'compare_price' => null,
                'stock' => 40,
                'minimum_stock' => 5,
                'image' => 'products/matcha-coklat.png',
                'is_featured' => true,
                'sort_order' => 16,
            ],
            [
                'category_slug' => 'matcha',
                'name' => 'Matcha Taro',
                'slug' => 'matcha-taro',
                'sku' => 'MTC-TARO',
                'description' => 'Perpaduan spesial teh hijau matcha dengan keharuman dan manis lembut taro ungu dingin.',
                'price' => 15000,
                'compare_price' => null,
                'stock' => 40,
                'minimum_stock' => 5,
                'image' => 'products/matcha-taro.png',
                'is_featured' => false,
                'sort_order' => 17,
            ],
        ];

        // Jika produk #1 ada (karena dipakai transaksi sebelumnya), update produk #1
        $existingFirst = Product::find(1);
        if ($existingFirst) {
            $firstItem = $productsData[0];
            $existingFirst->update([
                'category_id' => $categories[$firstItem['category_slug']]->id,
                'name' => $firstItem['name'],
                'slug' => $firstItem['slug'],
                'sku' => $firstItem['sku'],
                'description' => $firstItem['description'],
                'price' => $firstItem['price'],
                'compare_price' => $firstItem['compare_price'],
                'stock' => $firstItem['stock'],
                'minimum_stock' => $firstItem['minimum_stock'],
                'image' => $firstItem['image'],
                'is_active' => $firstItem['is_active'],
                'is_featured' => $firstItem['is_featured'],
                'sort_order' => $firstItem['sort_order'],
            ]);
            array_shift($productsData);
        }

        // Simpan / update produk-produk lainnya
        foreach ($productsData as $item) {
            $catId = $categories[$item['category_slug']]->id;
            unset($item['category_slug']);
            $item['category_id'] = $catId;

            Product::updateOrCreate(
                ['sku' => $item['sku']],
                $item
            );
        }

        // Nonaktifkan produk dummy awal yang tidak ada di menu jika masih tersisa
        Product::whereNotIn('sku', [
            'AYM-BBQ-SPICY', 'AYM-KEJU', 'AYM-SADIS', 'AYM-TERIYAKI', 'AYM-MENTAI', 'AYM-LADA-HITAM', 'AYM-ORIGINAL',
            'KTG-BBQ-SPICY', 'KTG-KEJU', 'KTG-SADIS', 'KTG-TERIYAKI', 'KTG-MENTAI', 'KTG-LADA-HITAM', 'KTG-ORIGINAL',
            'MTC-LATTE', 'MTC-COKLAT', 'MTC-TARO',
        ])->update(['is_active' => false]);
    }
}
