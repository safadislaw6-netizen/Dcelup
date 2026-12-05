<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Ayam Crispy Celup',
                'description' => 'Ayam goreng crispy renyah berpadu dengan aneka saus celup istimewa khas Dcelup.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Kentang Krwil',
                'description' => 'Kentang curly/keriting goreng garing renyah dengan lumuran saus lezat.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Matcha',
                'description' => 'Minuman olahan matcha segar dan dingin dengan kombinasi rasa kekinian.',
                'sort_order' => 3,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                    'sort_order' => $category['sort_order'],
                ]
            );
        }
    }
}
