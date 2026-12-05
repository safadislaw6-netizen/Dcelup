<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $category = Category::firstOrCreate(
            ['slug' => 'ayam-crispy-celup'],
            ['name' => 'Ayam Crispy Celup', 'sort_order' => 1, 'is_active' => true]
        );
        $this->product = Product::firstOrCreate(
            ['sku' => 'TEST-CHECKOUT'],
            [
                'category_id' => $category->id,
                'name' => 'Ayam Crispy Barbeque Spicy Test',
                'slug' => 'ayam-crispy-bbq-test',
                'price' => 13000,
                'stock' => 20,
                'minimum_stock' => 2,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );
    }

    public function test_checkout_page_displays_cash_payment_method_only(): void
    {
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee('Tunai');
        $response->assertDontSee('Transfer Bank');
        $response->assertDontSee('E-Wallet');
    }

    public function test_checkout_accepts_cash_payment_method(): void
    {
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_address' => 'Jl. Merdeka No. 10',
            'notes' => 'Tolong pedas sedang',
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $this->assertDatabaseHas('payments', [
            'method' => 'cash',
        ]);
    }

    public function test_checkout_rejects_non_cash_payment_method(): void
    {
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_address' => 'Jl. Merdeka No. 10',
            'payment_method' => 'bank_transfer',
        ]);

        $response->assertSessionHasErrors(['payment_method']);
    }

    public function test_checkout_can_submit_delivery_with_map_coordinates(): void
    {
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'delivery_type' => 'delivery',
            'customer_address' => 'Jl. Sudirman No. 45, Jakarta',
            'latitude' => -6.208800,
            'longitude' => 106.845600,
            'notes' => 'Pagar warna hitam',
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'delivery_type' => 'delivery',
            'customer_address' => 'Jl. Sudirman No. 45, Jakarta',
            'latitude' => -6.208800,
            'longitude' => 106.845600,
            'maps_url' => 'https://www.google.com/maps?q=-6.2088,106.8456',
        ]);
    }

    public function test_checkout_can_submit_pickup_order(): void
    {
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Siti Aminah',
            'customer_phone' => '089876543210',
            'delivery_type' => 'pickup',
            'notes' => 'Diambil jam 13.00',
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'delivery_type' => 'pickup',
            'customer_name' => 'Siti Aminah',
        ]);
    }

    public function test_checkout_requires_address_for_delivery(): void
    {
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'delivery_type' => 'delivery',
            'customer_address' => '',
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHasErrors(['customer_address']);
    }

    public function test_admin_cannot_access_checkout_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('checkout.index'));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_admin_cannot_submit_checkout_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('checkout.store'), [
            'customer_name' => 'Admin Test',
            'customer_phone' => '081234567890',
            'delivery_type' => 'pickup',
            'payment_method' => 'cash',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_checkout_page_renders_confirmation_modal_before_submission(): void
    {
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee('checkout-confirm-modal', false);
        $response->assertSee('Apakah Anda sudah yakin dengan pesanan ini?');
        $response->assertSee('Periksa Kembali');
        $response->assertSee('Ya, Yakin &amp; Buat Pesanan', false);
    }

    public function test_delivery_within_2km_outlet_radius_has_free_shipping(): void
    {
        \App\Models\StoreSetting::create([
            'outlet_name' => "D'Celup Pusat",
            'outlet_address' => 'Jl. Sidokabul',
            'latitude' => -7.816500,
            'longitude' => 110.382200,
            'free_shipping_radius_km' => 2.0,
            'extra_shipping_fee_per_km' => 3000,
        ]);

        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        // ~1.0 km south of outlet (-7.8255, 110.3822) -> within 2 km radius
        $response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Dekat',
            'customer_phone' => '085870121170',
            'delivery_type' => 'delivery',
            'customer_address' => 'Jl. Dekat Outlet No. 5',
            'latitude' => -7.825500,
            'longitude' => 110.382200,
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Pelanggan Dekat',
            'subtotal' => 13000,
            'shipping_cost' => 0,
            'total' => 13000,
        ]);
    }

    public function test_delivery_exceeding_2km_outlet_radius_adds_extra_shipping_fee(): void
    {
        $setting = \App\Models\StoreSetting::create([
            'outlet_name' => "D'Celup Pusat",
            'outlet_address' => 'Jl. Sidokabul',
            'latitude' => -7.816500,
            'longitude' => 110.382200,
            'free_shipping_radius_km' => 2.0,
            'extra_shipping_fee_per_km' => 3000,
        ]);

        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        // ~3.50 km south of outlet (-7.8480, 110.3822) -> exceeds 2 km by 1.50 km -> ceil = 2 km * 3000 = 6000
        $shippingCalc = $setting->calculateShipping(-7.848000, 110.382200, 'delivery');
        $this->assertFalse($shippingCalc['within_radius']);
        $this->assertGreaterThan(2.0, $shippingCalc['distance_km']);
        $this->assertEquals(6000, $shippingCalc['shipping_cost']);

        $response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Jauh',
            'customer_phone' => '085870121170',
            'delivery_type' => 'delivery',
            'customer_address' => 'Jl. Luar Radius No. 99',
            'latitude' => -7.848000,
            'longitude' => 110.382200,
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Pelanggan Jauh',
            'subtotal' => 13000,
            'shipping_cost' => 6000,
            'total' => 19000,
        ]);

        $this->assertDatabaseHas('payments', [
            'amount' => 19000,
        ]);
    }

    public function test_checkout_hides_map_widget_and_saves_additional_landmark(): void
    {
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $page = $this->actingAs($this->user)->get(route('checkout.index'));
        $page->assertOk();
        $page->assertDontSee('Titik Lokasi Peta (Google Maps)');
        $page->assertDontSee('id="map"', false);
        $page->assertDontSee('Gunakan Lokasi Saya Saat Ini (GPS)');
        $page->assertSee('Alamat Tambahan / Patokan');
        $page->assertSee('address_landmark', false);

        $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Patokan',
            'customer_phone' => '085870121170',
            'delivery_type' => 'delivery',
            'customer_address' => 'Jalan Parangtritis, Sewon, Bantul',
            'address_landmark' => 'Rumah pagar hitam sebelah masjid',
            'latitude' => -7.832789,
            'longitude' => 110.366405,
            'payment_method' => 'cash',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Pelanggan Patokan',
            'customer_address' => "Jalan Parangtritis, Sewon, Bantul\nPatokan: Rumah pagar hitam sebelah masjid",
        ]);
    }

    public function test_new_user_can_use_food_voucher_5000_once_then_it_burns(): void
    {
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Baru Makanan',
            'customer_phone' => '085870121170',
            'delivery_type' => 'pickup',
            'voucher_type' => 'food_5000',
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'subtotal' => 13000,
            'discount' => 5000,
            'voucher_type' => 'food_5000',
            'voucher_cycle' => 0,
            'shipping_cost' => 0,
            'total' => 8000,
        ]);

        // Second checkout attempt with same new-user food voucher must be rejected (1x use)
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $secondResponse = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Baru Kedua',
            'customer_phone' => '085870121170',
            'delivery_type' => 'pickup',
            'voucher_type' => 'food_5000',
            'payment_method' => 'cash',
        ]);

        $secondResponse->assertRedirect(route('checkout.index'));
        $secondResponse->assertSessionHas('error');
        $this->assertSame(1, \App\Models\Order::where('user_id', $this->user->id)->count());
    }

    public function test_new_user_can_use_shipping_voucher_5000_and_unlocks_again_after_10_orders(): void
    {
        \App\Models\StoreSetting::current()->update([
            'outlet_latitude' => -7.832789,
            'outlet_longitude' => 110.366405,
            'free_shipping_radius_km' => 2,
            'shipping_fee_per_km' => 3000,
        ]);

        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        // Outside 2km radius -> raw shipping = Rp 6.000, voucher deducts Rp 5.000 -> final shipping = Rp 1.000
        $response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Voucher Ongkir',
            'customer_phone' => '085870121170',
            'delivery_type' => 'delivery',
            'customer_address' => 'Jl. Luar Radius',
            'latitude' => -7.848000,
            'longitude' => 110.382200,
            'voucher_type' => 'shipping_5000',
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'subtotal' => 13000,
            'discount' => 0,
            'voucher_type' => 'shipping_5000',
            'voucher_cycle' => 0,
            'shipping_cost' => 1000,
            'shipping_discount' => 5000,
            'total' => 14000,
        ]);

        // Add 9 more completed orders so total = 10 purchases -> cycle 1 unlocks!
        for ($i = 2; $i <= 10; $i++) {
            \App\Models\Order::create([
                'user_id' => $this->user->id,
                'order_number' => 'DCL-CYCLE-' . $i,
                'delivery_type' => 'pickup',
                'status' => 'completed',
                'payment_status' => 'paid',
                'subtotal' => 13000,
                'discount' => 0,
                'shipping_cost' => 0,
                'shipping_discount' => 0,
                'total' => 13000,
                'customer_name' => 'Pelanggan Cycle',
                'customer_phone' => '085870121170',
                'customer_address' => 'Outlet',
            ]);
        }

        // Order #11 can use shipping_5000 again under cycle 1!
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $cycle1Response = $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Cycle 1',
            'customer_phone' => '085870121170',
            'delivery_type' => 'delivery',
            'customer_address' => 'Jl. Luar Radius',
            'latitude' => -7.848000,
            'longitude' => 110.382200,
            'voucher_type' => 'shipping_5000',
            'payment_method' => 'cash',
        ]);

        $cycle1Response->assertSessionHasNoErrors();
        $cycle1Response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Pelanggan Cycle 1',
            'voucher_type' => 'shipping_5000',
            'voucher_cycle' => 1,
            'shipping_cost' => 1000,
            'shipping_discount' => 5000,
            'total' => 14000,
        ]);

        // Even though cycle 0 food_5000 was never used by this account, after 10 purchases
        // cycle 0 vouchers are hangus; cycle 1 food_5000 can be used ONCE and then burns.
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Cycle 1 Food',
            'customer_phone' => '085870121170',
            'delivery_type' => 'pickup',
            'voucher_type' => 'food_5000',
            'payment_method' => 'cash',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Pelanggan Cycle 1 Food',
            'voucher_type' => 'food_5000',
            'voucher_cycle' => 1,
            'discount' => 5000,
            'total' => 8000,
        ]);

        // Re-attempting food_5000 before reaching 20 purchases must fail (cycle 0 is hangus!)
        $this->actingAs($this->user)->post(route('cart.store', $this->product), [
            'quantity' => 1,
        ]);

        $this->actingAs($this->user)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Cycle 1 Retry',
            'customer_phone' => '085870121170',
            'delivery_type' => 'pickup',
            'voucher_type' => 'food_5000',
            'payment_method' => 'cash',
        ])->assertRedirect(route('checkout.index'))->assertSessionHas('error');
    }
}
