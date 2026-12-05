<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;

test('promo page renders only two code-free vouchers', function () {
    $category = Category::firstOrCreate(
        ['slug' => 'teh-herbal'],
        ['name' => 'Teh Herbal', 'sort_order' => 1, 'is_active' => true]
    );

    Promotion::firstOrCreate(
        ['slug' => 'promo-spesial-test'],
        [
            'name' => 'Promo Spesial Test',
            'description' => 'Diskon promo pengujian.',
            'type' => 'percentage',
            'value' => 20,
            'minimum_purchase' => 50000,
            'maximum_discount' => 20000,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(10),
            'is_active' => true,
        ]
    );

    Product::firstOrCreate(
        ['sku' => 'TEST-PROMO-PROD'],
        [
            'category_id' => $category->id,
            'name' => 'Produk Diskon Uji Coba',
            'slug' => 'produk-diskon-uji-coba',
            'price' => 40000,
            'compare_price' => 50000,
            'stock' => 15,
            'minimum_stock' => 2,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
        ]
    );

    $response = $this->get(route('promos.index'));

    $response->assertStatus(200);
    $response->assertSee('PESTA DISKON');
    $response->assertSee('Voucher Gratis Ongkir');
    $response->assertSee('Voucher Potongan Harga Makanan');
    $response->assertSee('Rp 5.000');
    $response->assertSee('Tanpa Kode Voucher');
    $response->assertDontSee('DCELUPHEMAT20');
    $response->assertDontSee('BARUDCELUP15');
    $response->assertDontSee('GRATISONGKIR20');
    $response->assertDontSee('KOMBOHEMAT15');
    $response->assertDontSee('Kode terkunci');
    $response->assertSee('FLASH SALE');
});

test('promo page reflects new user voucher usage and unlocks again after 10 purchases', function () {
    $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

    $this->actingAs($customer)
        ->get(route('promos.index'))
        ->assertOk()
        ->assertSee('Tersedia • Pengguna Baru (1x Pakai)', false)
        ->assertSee('2 Voucher Tersedia');

    Order::create([
        'user_id' => $customer->id,
        'order_number' => 'DCL-TEST-V1',
        'delivery_type' => 'pickup',
        'status' => 'completed',
        'payment_status' => 'paid',
        'subtotal' => 15000,
        'discount' => 5000,
        'voucher_type' => 'food_5000',
        'voucher_label' => 'Voucher Potongan Harga Makanan (Potongan Rp 5.000)',
        'voucher_cycle' => 0,
        'shipping_cost' => 0,
        'shipping_discount' => 0,
        'total' => 10000,
        'customer_name' => $customer->name,
        'customer_phone' => '081234567890',
        'customer_address' => 'Outlet',
    ]);

    $this->actingAs($customer)
        ->get(route('promos.index'))
        ->assertOk()
        ->assertSee('Hangus (Sudah Terpakai)')
        ->assertSee('1 Voucher Tersedia');

    for ($i = 2; $i <= 10; $i++) {
        Order::create([
            'user_id' => $customer->id,
            'order_number' => 'DCL-TEST-V' . $i,
            'delivery_type' => 'pickup',
            'status' => 'completed',
            'payment_status' => 'paid',
            'subtotal' => 15000,
            'discount' => 0,
            'shipping_cost' => 0,
            'shipping_discount' => 0,
            'total' => 15000,
            'customer_name' => $customer->name,
            'customer_phone' => '081234567890',
            'customer_address' => 'Outlet',
        ]);
    }

    $this->actingAs($customer)
        ->get(route('promos.index'))
        ->assertOk()
        ->assertSee('Tersedia • Reward 10x Pembelian', false)
        ->assertSee('2 Voucher Tersedia')
        ->assertDontSee('Hangus (Sudah Terpakai)');
});
