<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreSettingManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_store_outlet_settings(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->get(route('admin.store.edit'))->assertRedirect(route('login'));
        $this->actingAs($customer)->get(route('admin.store.edit'))->assertForbidden();
        $this->actingAs($customer)->put(route('admin.store.update'), [
            'outlet_name' => 'Hack Outlet',
            'outlet_address' => 'Hack Address',
        ])->assertForbidden();
    }

    public function test_admin_can_update_outlet_address_and_portal_updates_automatically(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Admin melihat menu Alamat Outlet Toko di pop-up profil di bawah Dashboard Bisnis
        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('admin.store.edit'))
            ->assertSeeInOrder([
                'Profil Akun',
                'Dashboard Bisnis',
                'Alamat Outlet Toko',
                'Keluar (Logout)',
            ]);

        // Admin membuka halaman pengaturan alamat outlet
        $this->actingAs($admin)
            ->get(route('admin.store.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Alamat Outlet Toko');

        // Admin mengubah alamat outlet toko (maps_url kosong -> otomatis dibuat dari lat/lng)
        $response = $this->actingAs($admin)->put(route('admin.store.update'), [
            'outlet_name' => "D'Celup Cabang Sidokabul",
            'outlet_address' => 'Jl. Sidokabul No. 88, Sorosutan, Umbulharjo, Yogyakarta',
            'latitude' => -7.816500,
            'longitude' => 110.382200,
            'maps_url' => '',
            'free_shipping_radius_km' => 2,
            'extra_shipping_fee_per_km' => 4000,
        ]);

        $response->assertRedirect(route('admin.store.edit'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('store_settings', [
            'outlet_name' => "D'Celup Cabang Sidokabul",
            'outlet_address' => 'Jl. Sidokabul No. 88, Sorosutan, Umbulharjo, Yogyakarta',
            'maps_url' => 'https://www.google.com/maps?q=-7.8165,110.3822',
            'free_shipping_radius_km' => 2.0,
            'extra_shipping_fee_per_km' => 4000.0,
        ]);

        // Logout admin agar dapat mengakses halaman Portal publik
        auth()->logout();

        // Halaman Portal otomatis menampilkan nama, alamat outlet baru, dan link Google Maps baru
        $portalResponse = $this->get(route('home'));
        $portalResponse->assertOk();
        $portalResponse->assertSee("D'Celup Cabang Sidokabul");
        $portalResponse->assertSee('Jl. Sidokabul No. 88, Sorosutan, Umbulharjo, Yogyakarta');
        $portalResponse->assertSee('https://www.google.com/maps?q=-7.8165,110.3822');

        $portalAliasResponse = $this->get(route('portal'));
        $portalAliasResponse->assertOk();
        $portalAliasResponse->assertSee("D'Celup Cabang Sidokabul");
        $portalAliasResponse->assertSee('Jl. Sidokabul No. 88, Sorosutan, Umbulharjo, Yogyakarta');
    }

    public function test_pickup_checkout_reflects_updated_outlet_address_and_maps_url(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        StoreSetting::create([
            'outlet_name' => "D'Celup Utama Malioboro",
            'outlet_address' => 'Jl. Malioboro No. 123, Yogyakarta',
            'latitude' => -7.792600,
            'longitude' => 110.365800,
            'maps_url' => 'https://www.google.com/maps?q=-7.7926,110.3658',
        ]);

        $category = Category::firstOrCreate(
            ['slug' => 'ayam-crispy'],
            ['name' => 'Ayam Crispy', 'sort_order' => 1, 'is_active' => true]
        );
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Ayam Original',
            'slug' => 'ayam-original',
            'sku' => 'ORG-01',
            'description' => 'Crispy',
            'price' => 15000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 1]);

        $checkoutPage = $this->actingAs($customer)->get(route('checkout.index'));
        $checkoutPage->assertOk();
        $checkoutPage->assertSee("D'Celup Utama Malioboro");
        $checkoutPage->assertSee('Jl. Malioboro No. 123, Yogyakarta');
        $checkoutPage->assertSee('https://www.google.com/maps?q=-7.7926,110.3658');

        $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Pickup',
            'customer_phone' => '085870121170',
            'delivery_type' => 'pickup',
            'payment_method' => 'cash',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'delivery_type' => 'pickup',
            'customer_address' => "Pengambilan di Tempat (D'Celup Utama Malioboro - Jl. Malioboro No. 123, Yogyakarta)",
            'maps_url' => 'https://www.google.com/maps?q=-7.7926,110.3658',
        ]);
    }
}
