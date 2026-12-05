<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::firstOrCreate(
        ['email' => 'admin_test@dcelup.com'],
        [
            'name' => 'Admin Test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]
    );

    $this->customer = User::firstOrCreate(
        ['email' => 'customer_test@dcelup.com'],
        [
            'name' => 'Customer Test',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]
    );

    $this->category = Category::firstOrCreate(
        ['slug' => 'teh-herbal'],
        [
            'name' => 'Teh Herbal',
            'sort_order' => 1,
            'is_active' => true,
        ]
    );
});

test('non-admin cannot access admin product pages', function () {
    $response = $this->actingAs($this->customer)->get(route('admin.products.index'));
    $response->assertStatus(403);

    $response = $this->actingAs($this->customer)->get(route('admin.products.create'));
    $response->assertStatus(403);
});

test('admin can view admin product list and create page', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.products.index'));
    $response->assertStatus(200);
    $response->assertSee('Manajemen Produk');

    $response = $this->actingAs($this->admin)->get(route('admin.products.create'));
    $response->assertStatus(200);
    $response->assertSee('Tambah Produk Baru');
});

test('admin can create a new product', function () {
    $sku = 'TEST-SKU-' . uniqid();

    $response = $this->actingAs($this->admin)->post(route('admin.products.store'), [
        'category_id' => $this->category->id,
        'name' => 'Produk Uji Coba Baru',
        'sku' => $sku,
        'description' => 'Deskripsi untuk produk uji coba',
        'price' => 75000,
        'compare_price' => 90000,
        'stock' => 50,
        'minimum_stock' => 5,
        'is_active' => '1',
        'is_featured' => '0',
        'sort_order' => 0,
    ]);

    $response->assertRedirect(route('admin.products.index'));
    $response->assertSessionHas('success', 'Produk berhasil ditambahkan.');

    $this->assertDatabaseHas('products', [
        'sku' => $sku,
        'name' => 'Produk Uji Coba Baru',
    ]);
});

test('admin can delete a product', function () {
    $product = Product::create([
        'category_id' => $this->category->id,
        'name' => 'Produk Untuk Dihapus',
        'slug' => 'produk-untuk-dihapus-' . uniqid(),
        'sku' => 'DEL-SKU-' . uniqid(),
        'price' => 50000,
        'stock' => 10,
        'minimum_stock' => 2,
        'is_active' => true,
        'is_featured' => false,
        'sort_order' => 0,
    ]);

    $response = $this->actingAs($this->admin)->delete(route('admin.products.destroy', $product));

    $response->assertRedirect(route('admin.products.index'));
    $response->assertSessionHas('success', 'Produk berhasil dihapus.');

    $this->assertDatabaseMissing('products', [
        'id' => $product->id,
    ]);
});

test('validation prevents creating product without required fields', function () {
    $response = $this->actingAs($this->admin)->post(route('admin.products.store'), []);

    $response->assertSessionHasErrors(['name', 'sku', 'category_id', 'price', 'stock', 'minimum_stock', 'is_active', 'is_featured', 'sort_order']);
});

test('admin can view edit page and update a product', function () {
    $product = Product::create([
        'category_id' => $this->category->id,
        'name' => 'Produk Awal',
        'slug' => 'produk-awal-' . uniqid(),
        'sku' => 'EDIT-SKU-' . uniqid(),
        'price' => 45000,
        'stock' => 15,
        'minimum_stock' => 3,
        'is_active' => true,
        'is_featured' => false,
        'sort_order' => 0,
    ]);

    $response = $this->actingAs($this->admin)->get(route('admin.products.edit', $product));
    $response->assertStatus(200);
    $response->assertSee('Edit Produk:');

    $updateResponse = $this->actingAs($this->admin)->put(route('admin.products.update', $product), [
        'category_id' => $this->category->id,
        'name' => 'Produk Telah Diperbarui',
        'sku' => $product->sku,
        'description' => 'Deskripsi baru',
        'price' => 60000,
        'compare_price' => null,
        'stock' => 20,
        'minimum_stock' => 5,
        'is_active' => '1',
        'is_featured' => '1',
        'sort_order' => 1,
    ]);

    $updateResponse->assertRedirect(route('admin.products.index'));
    $updateResponse->assertSessionHas('success', 'Produk berhasil diperbarui.');

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Produk Telah Diperbarui',
        'price' => 60000,
        'is_featured' => true,
    ]);
});
