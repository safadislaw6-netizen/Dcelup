<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_page_can_be_rendered_at_root(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee("D'CELUP CHICKEN CRISPY", false);
        $response->assertSee('Portal Resmi Layanan & Pemesanan', false);
        $response->assertSee('Masuk ke Akun');
        $response->assertSee('Daftar Akun Baru');
        $response->assertSee('0858-7012-1170');
        $response->assertSee('10.00 - 20.00 WIB');
        $response->assertDontSee('10.00 - 22.00 WIB');
        $response->assertSee(config('store.maps_url'));
        $response->assertSee('class="dark"', false);
        $response->assertDontSee('toggleTheme()', false);
        $response->assertDontSee('Beralih ke Mode Terang', false);
    }

    public function test_portal_page_can_be_rendered_at_portal_route(): void
    {
        $response = $this->get(route('portal'));

        $response->assertStatus(200);
        $response->assertSee("D'CELUP CHICKEN CRISPY", false);
    }

    public function test_portal_page_renders_hero_carousel_banner(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('AYAM CRISPY SAUS KEJU', false);
        $response->assertSee('PAKET AYAM SAMBEL GEPREK', false);
        $response->assertSee('JELAJAH MENU');
        $response->assertDontSee('MIE PEDAS NO. 1', false);
        $response->assertDontSee('Mie Gacoan', false);
        $response->assertSee('#ec008c', false);
    }

    public function test_portal_page_renders_store_menu_promo_fallback_when_empty(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee("PROMO SPESIAL MENU TOKO D'CELUP", false);
        $response->assertSee('Ayam Crispy Saus Keju', false);
        $response->assertSee('Paket Ayam Sambel Geprek', false);
        $response->assertSee('Gratis Ongkir Rp 5.000', false);
        $response->assertSee('Voucher Potongan Harga Makanan Rp 5.000', false);
        $response->assertDontSee('DCELUPHEMAT20');
        $response->assertDontSee('KOMBOHEMAT15');
        $response->assertDontSee('Kode Kupon Toko');
        $response->assertDontSee('Salin Kode');
        $response->assertDontSee('FIRECHEESE30');
        $response->assertDontSee('COMBO FIRE CHICKEN');
    }

    public function test_portal_page_renders_dynamic_store_products_and_promotions_in_promo_section(): void
    {
        $category = Category::create([
            'name' => 'Ayam Crispy Celup',
            'slug' => 'ayam-crispy-celup',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $featuredProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Ayam Crispy Saus Keju',
            'slug' => 'ayam-crispy-saus-keju',
            'sku' => 'DCL-KEJU-01',
            'description' => 'Ayam crispy baluran saus keju gurih.',
            'price' => 13000,
            'compare_price' => 14700,
            'stock' => 25,
            'minimum_stock' => 5,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        $secondProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Paket Ayam Sambel Geprek',
            'slug' => 'paket-ayam-sambel-geprek',
            'sku' => 'DCL-GEPREK-01',
            'description' => 'Paket ayam crispy + nasi hangat dengan sambel geprek.',
            'price' => 15000,
            'compare_price' => 17000,
            'stock' => 20,
            'minimum_stock' => 5,
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 2,
        ]);

        Promotion::create([
            'name' => 'Flash Sale Spesial Dcelup',
            'slug' => 'flash-sale-spesial-dcelup',
            'description' => 'Diskon khusus menu pilihan toko.',
            'type' => 'percentage',
            'value' => 20,
            'minimum_purchase' => 50000,
            'maximum_discount' => 30000,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(7),
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Ayam Crispy Saus Keju', false);
        $response->assertSee('Paket Ayam Sambel Geprek', false);
        $response->assertSee('Ayam Crispy Celup', false);
        $response->assertSee('Rp 13.000', false);
        $response->assertSee('Rp 15.000', false);
        $response->assertSee('Flash Sale Spesial Dcelup', false);
        $response->assertSee(route('products.show', $featuredProduct), false);
        $response->assertSee(route('products.show', $secondProduct), false);
    }

    public function test_pengantar_alias_route_redirects_to_home(): void
    {
        $response = $this->get('/pengantar');

        $response->assertRedirect(route('home'));
    }

    public function test_login_page_renders_with_link_to_portal(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Halaman Pengantar');
    }

    public function test_authenticated_user_cannot_access_portal_and_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('home'));
        $response->assertRedirect(route('dashboard'));

        $responsePortal = $this->actingAs($user)->get(route('portal'));
        $responsePortal->assertRedirect(route('dashboard'));
    }
}

