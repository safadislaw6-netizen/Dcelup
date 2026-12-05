<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Produk Unggulan',
                'name' => 'Produk Dcelup Premium',
                'sku' => 'DC-PREM-001',
                'description' => 'Produk unggulan Dcelup dengan kualitas premium.',
                'price' => 150000,
                'compare_price' => 175000,
                'stock' => 25,
                'minimum_stock' => 5,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'Produk Terbaru',
                'name' => 'Produk Dcelup Terbaru',
                'sku' => 'DC-NEW-001',
                'description' => 'Produk terbaru yang tersedia di Dcelup.',
                'price' => 125000,
                'compare_price' => null,
                'stock' => 30,
                'minimum_stock' => 5,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'Produk Populer',
                'name' => 'Produk Dcelup Favorit',
                'sku' => 'DC-FAV-001',
                'description' => 'Produk yang populer dan banyak diminati pelanggan.',
                'price' => 100000,
                'compare_price' => 120000,
                'stock' => 40,
                'minimum_stock' => 10,
                'is_featured' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($products as $product) {
            $category = Category::where('name', $product['category'])->first();

            Product::updateOrCreate(
                ['sku' => $product['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $product['name'],
                    'slug' => Str::slug($product['name']),
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'compare_price' => $product['compare_price'],
                    'stock' => $product['stock'],
                    'minimum_stock' => $product['minimum_stock'],
                    'is_active' => true,
                    'is_featured' => $product['is_featured'],
                    'sort_order' => $product['sort_order'],
                ]
            );
        }
    }
}
