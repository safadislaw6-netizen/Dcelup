<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->category = Category::firstOrCreate(
        ['slug' => 'ayam-crispy-celup'],
        ['name' => 'Ayam Crispy Celup', 'sort_order' => 1, 'is_active' => true]
    );
    $this->product = Product::firstOrCreate(
        ['sku' => 'TEST-BUY-NOW'],
        [
            'category_id' => $this->category->id,
            'name' => 'Ayam Crispy Barbeque Spicy Test',
            'slug' => 'ayam-crispy-bbq-test',
            'price' => 13000,
            'stock' => 20,
            'minimum_stock' => 2,
            'is_active' => true,
            'sort_order' => 1,
        ]
    );
});

test('user can add product to cart and redirect to cart index', function () {
    $response = $this->actingAs($this->user)
        ->post(route('cart.store', $this->product), [
            'quantity' => 2,
            'buy_now' => 0,
        ]);

    $response->assertRedirect(route('cart.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('cart_items', [
        'product_id' => $this->product->id,
        'quantity' => 2,
    ]);
});

test('user can click buy now and redirect directly to checkout', function () {
    $response = $this->actingAs($this->user)
        ->post(route('cart.store', $this->product), [
            'quantity' => 1,
            'buy_now' => 1,
        ]);

    $response->assertRedirect(route('checkout.index'));
    $response->assertSessionHas('success');
});

test('admin cannot add product to cart and is redirected back with error', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)
        ->post(route('cart.store', $this->product), [
            'quantity' => 1,
            'buy_now' => 0,
        ]);

    $response->assertSessionHas('error');
    $this->assertDatabaseMissing('cart_items', [
        'product_id' => $this->product->id,
    ]);
});

test('admin cannot view cart index and is redirected to dashboard', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)->get(route('cart.index'));

    $response->assertRedirect(route('dashboard'));
    $response->assertSessionHas('error');
});

test('admin sidebar does not show cart menu item', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)->get(route('dashboard'));

    $response->assertStatus(200);
    $response->assertDontSee('aria-label="Keranjang"', false);
    $response->assertDontSee('<span>Keranjang</span>', false);
});

test('admin views product detail and sees admin mode notice instead of purchase buttons', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)->get(route('products.show', $this->product));

    $response->assertStatus(200);
    $response->assertSee('Mode Pengelolaan Administrator');
    $response->assertDontSee('Tambahkan ke Keranjang');
    $response->assertDontSee('Beli Sekarang');
});

