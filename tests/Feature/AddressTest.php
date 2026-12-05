<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_address_page(): void
    {
        $this->get(route('addresses.index'))->assertRedirect(route('login'));
    }

    public function test_admin_is_redirected_to_dashboard_from_address_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('addresses.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_customer_sees_location_bar_and_active_address_immediately_on_products_and_dashboard(): void
    {
        $customer = User::factory()->create([
            'name' => 'Safa Pelanggan',
            'role' => 'customer',
        ]);

        // Belum ada alamat -> tampil prompt pilih alamat
        $this->actingAs($customer)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Pilih Alamat Pengiriman Anda')
            ->assertSee(route('addresses.index'));

        // Simpan alamat aktif
        CustomerAddress::create([
            'user_id' => $customer->id,
            'label' => 'Perumahan Empire Regency',
            'recipient_name' => 'Safa',
            'recipient_phone' => '085870121170',
            'address' => 'Jalan Sidokabul, RT.29/RW.8, Kelurahan Sorosutan, Umbulharjo, Yogyakarta',
            'latitude' => -7.816500,
            'longitude' => 110.382200,
            'is_active' => true,
            'last_used_at' => now(),
        ]);

        $this->actingAs($customer)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Perumahan Empire Regency');

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Perumahan Empire Regency')
            ->assertSeeInOrder([
                'Profil Akun',
                'Alamat Saya',
                'Keluar (Logout)',
            ]);
    }

    public function test_customer_can_view_address_picker_page_with_realtime_google_maps_sections(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($customer)->get(route('addresses.index'));

        $response->assertOk();
        $response->assertSee('Cari lokasi, nama jalan, perumahan, atau landmark');
        $response->assertSee('Antar Ke:');
        $response->assertSee('Alamat Saya');
        $response->assertSee('Tambahkan Alamat Baru');
        $response->assertSee('Saran Lokasi Terdekat');
        $response->assertSee('Google Maps Live');
        $response->assertSee('maps.google.com/maps', false);
    }

    public function test_customer_can_create_select_update_and_delete_addresses(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $otherCustomer = User::factory()->create(['role' => 'customer']);

        // Create first address
        $this->actingAs($customer)->post(route('addresses.store'), [
            'label' => 'Rumah Utama',
            'recipient_name' => 'Budi',
            'recipient_phone' => '085870121170',
            'address' => 'Jl. Sidokabul No. 10, Yogyakarta',
            'latitude' => -7.8165,
            'longitude' => 110.3822,
            'set_active' => '1',
        ])->assertRedirect();

        $first = CustomerAddress::where('user_id', $customer->id)->firstOrFail();
        $this->assertTrue($first->is_active);

        // Create second address (becomes active)
        $this->actingAs($customer)->post(route('addresses.store'), [
            'label' => 'Kost Putri Muslimah',
            'recipient_name' => 'Wina',
            'recipient_phone' => '085870121170',
            'address' => 'Jl. Sinduadi RT.2/RW.14, Sleman',
            'latitude' => -7.7520,
            'longitude' => 110.3620,
            'set_active' => '1',
        ])->assertRedirect();

        $first->refresh();
        $second = CustomerAddress::where('user_id', $customer->id)->where('label', 'Kost Putri Muslimah')->firstOrFail();
        $this->assertFalse($first->is_active);
        $this->assertTrue($second->is_active);

        // Select first address again
        $this->actingAs($customer)->post(route('addresses.select', $first), [
            'redirect_to' => route('products.index'),
        ])->assertRedirect(route('products.index'));

        $first->refresh();
        $second->refresh();
        $this->assertTrue($first->is_active);
        $this->assertFalse($second->is_active);

        // Update first address
        $this->actingAs($customer)->patch(route('addresses.update', $first), [
            'label' => 'Rumah Baru Renovasi',
            'recipient_name' => 'Budi Santoso',
            'recipient_phone' => '085870121170',
            'address' => 'Jl. Sidokabul No. 12A, Yogyakarta',
            'latitude' => -7.8170,
            'longitude' => 110.3830,
            'set_active' => '1',
        ])->assertRedirect(route('addresses.index'));

        $this->assertDatabaseHas('customer_addresses', [
            'id' => $first->id,
            'label' => 'Rumah Baru Renovasi',
            'recipient_name' => 'Budi Santoso',
        ]);

        // Authorization check: other user cannot modify/select/delete
        $this->actingAs($otherCustomer)->post(route('addresses.select', $first))->assertForbidden();
        $this->actingAs($otherCustomer)->patch(route('addresses.update', $first), [
            'label' => 'Hack',
            'recipient_name' => 'Hack',
            'recipient_phone' => '0811',
            'address' => 'Hack',
            'latitude' => 0,
            'longitude' => 0,
        ])->assertForbidden();
        $this->actingAs($otherCustomer)->delete(route('addresses.destroy', $first))->assertForbidden();

        // Delete active address -> promotes remaining address
        $this->actingAs($customer)->delete(route('addresses.destroy', $first))->assertRedirect(route('addresses.index'));
        $this->assertDatabaseMissing('customer_addresses', ['id' => $first->id]);
        $second->refresh();
        $this->assertTrue($second->is_active);
    }

    public function test_customer_can_save_gps_preview_and_checkout_prefills_active_address(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->postJson(route('addresses.gps-preview'), [
                'label' => 'Beranda Cafe',
                'address' => 'Jalan Sidokabul No. 2, Sorosutan, Yogyakarta',
                'latitude' => -7.81654,
                'longitude' => 110.38221,
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->actingAs($customer)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Beranda Cafe');

        // Simpan alamat aktif dan cek checkout terisi otomatis
        CustomerAddress::create([
            'user_id' => $customer->id,
            'label' => 'Perumahan Empire Regency',
            'recipient_name' => 'Safa Putri',
            'recipient_phone' => '085870121170',
            'address' => 'Jalan Sidokabul RT.29/RW.8, Yogyakarta',
            'latitude' => -7.816500,
            'longitude' => 110.382200,
            'is_active' => true,
            'last_used_at' => now(),
        ]);

        $category = Category::create([
            'name' => 'Ayam Crispy',
            'slug' => 'ayam-crispy',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Paket Fire Chicken',
            'slug' => 'paket-fire-chicken',
            'sku' => 'FC-01',
            'description' => 'Ayam pedas nikmat',
            'price' => 25000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => $product->price,
        ]);

        $checkoutResponse = $this->actingAs($customer)->get(route('checkout.index'));
        $checkoutResponse->assertOk();
        $checkoutResponse->assertSee('Safa Putri');
        $checkoutResponse->assertSee('085870121170');
        $checkoutResponse->assertSee('Jalan Sidokabul RT.29/RW.8, Yogyakarta');
        $checkoutResponse->assertSee('-7.8165');
        $checkoutResponse->assertSee('110.3822');
    }
}
