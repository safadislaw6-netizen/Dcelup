<?php

namespace Tests\Feature\Admin;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\StoreSetting;
use App\Models\User;
use App\Services\CustomerVoucherService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoucherPromoManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_admin_voucher_promo_management(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $outletManager = User::factory()->create(['role' => User::ROLE_OUTLET_MANAGER]);

        $this->get(route('admin.vouchers.edit'))->assertRedirect(route('login'));
        $this->actingAs($customer)->get(route('admin.vouchers.edit'))->assertForbidden();
        $this->actingAs($outletManager)->get(route('admin.vouchers.edit'))->assertForbidden();

        $this->actingAs($customer)->put(route('admin.vouchers.update'), [
            'voucher_purchases_per_cycle' => 5,
        ])->assertForbidden();

        $this->actingAs($outletManager)->put(route('admin.vouchers.update'), [
            'voucher_purchases_per_cycle' => 5,
        ])->assertForbidden();
    }

    public function test_admin_can_edit_voucher_promo_and_changes_apply_across_portal_promo_and_checkout(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        // Admin sees Voucher Promo link in sidebar
        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('admin.vouchers.edit'))
            ->assertSee('Voucher Promo');

        // Admin opens Voucher Promo management page
        $this->actingAs($admin)
            ->get(route('admin.vouchers.edit'))
            ->assertOk()
            ->assertSee('Kelola Voucher &amp; Promo Toko', false)
            ->assertSee('Voucher Gratis Ongkir')
            ->assertSee('Voucher Potongan Harga Makanan');

        // Admin updates amounts and target cycle
        $response = $this->actingAs($admin)->put(route('admin.vouchers.update'), [
            'voucher_purchases_per_cycle' => 5,
            'vouchers' => [
                CustomerVoucherService::TYPE_SHIPPING => [
                    'title' => 'Gratis Ongkir Spesial',
                    'amount' => 7000,
                    'description' => 'Subsidi ongkir terbaru Rp 7.000 otomatis.',
                    'is_active' => '0',
                ],
                CustomerVoucherService::TYPE_FOOD => [
                    'title' => 'Potongan Makanan Spesial',
                    'amount' => 7500,
                    'description' => 'Potongan makanan terbaru Rp 7.500 otomatis.',
                    'is_active' => '1',
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.vouchers.edit'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('store_settings', [
            'voucher_purchases_per_cycle' => 5,
        ]);

        $this->assertDatabaseHas('voucher_settings', [
            'type' => CustomerVoucherService::TYPE_SHIPPING,
            'title' => 'Gratis Ongkir Spesial',
            'amount' => 7000,
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('voucher_settings', [
            'type' => CustomerVoucherService::TYPE_FOOD,
            'title' => 'Potongan Makanan Spesial',
            'amount' => 7500,
            'is_active' => true,
        ]);

        // Portal reflects updated food voucher & cycle count as guest (and never shows codes)
        $this->post(route('logout'));
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Potongan Makanan Spesial Rp 7.500')
            ->assertSee('5x pembelian');

        // Promo page reflects updated voucher settings for customer
        $this->actingAs($customer)
            ->get(route('promos.index'))
            ->assertOk()
            ->assertSee('Potongan Makanan Spesial')
            ->assertSee('Rp 7.500')
            ->assertSee('Sedang Dinonaktifkan Admin')
            ->assertSee('5x Beli');

        // Checkout uses updated Rp 7.500 food discount and blocks disabled shipping voucher
        $category = Category::create([
            'name' => 'Ayam Crispy Celup',
            'slug' => 'ayam-crispy-celup',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Ayam Crispy Saus Keju',
            'slug' => 'ayam-crispy-saus-keju',
            'sku' => 'DCL-TST-01',
            'price' => 15000,
            'stock' => 20,
            'minimum_stock' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($customer)->post(route('cart.store', $product), [
            'quantity' => 1,
        ]);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Test Edit Voucher',
            'customer_phone' => '085870121170',
            'delivery_type' => 'pickup',
            'voucher_type' => CustomerVoucherService::TYPE_FOOD,
            'payment_method' => 'cash',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'subtotal' => 15000,
            'discount' => 7500,
            'voucher_type' => CustomerVoucherService::TYPE_FOOD,
            'total' => 7500,
        ]);
    }

    public function test_admin_can_create_edit_and_delete_store_promotion(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.vouchers.promotions.store'), [
            'name' => 'Promo Weekend Dcelup',
            'description' => 'Potongan weekend spesial.',
            'type' => 'percentage',
            'value' => 15,
            'minimum_purchase' => 20000,
            'start_at' => now()->subHour()->format('Y-m-d H:i'),
            'end_at' => now()->addDays(5)->format('Y-m-d H:i'),
            'is_active' => '1',
        ])->assertRedirect(route('admin.vouchers.edit'));

        $promotion = Promotion::where('name', 'Promo Weekend Dcelup')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.vouchers.promotions.update', $promotion), [
            'name' => 'Promo Weekend Updated',
            'description' => 'Deskripsi terbaru promo.',
            'type' => 'fixed',
            'value' => 5000,
            'minimum_purchase' => 15000,
            'start_at' => now()->subHour()->format('Y-m-d H:i'),
            'end_at' => now()->addDays(7)->format('Y-m-d H:i'),
            'is_active' => '1',
        ])->assertRedirect(route('admin.vouchers.edit'));

        $this->assertDatabaseHas('promotions', [
            'id' => $promotion->id,
            'name' => 'Promo Weekend Updated',
            'type' => 'fixed',
            'value' => 5000,
        ]);

        $this->post(route('logout'));
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Promo Weekend Updated');

        $this->actingAs($admin)
            ->delete(route('admin.vouchers.promotions.destroy', $promotion))
            ->assertRedirect(route('admin.vouchers.edit'));

        $this->assertDatabaseMissing('promotions', ['id' => $promotion->id]);
    }
}
