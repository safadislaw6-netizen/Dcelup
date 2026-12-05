<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\PortalBanner;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalBannerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_portal_banner_management(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $outletManager = User::factory()->create(['role' => User::ROLE_OUTLET_MANAGER]);

        $this->get(route('admin.banners.index'))->assertRedirect(route('login'));
        $this->actingAs($customer)->get(route('admin.banners.index'))->assertForbidden();
        $this->actingAs($outletManager)->get(route('admin.banners.index'))->assertForbidden();

        $this->actingAs($customer)->post(route('admin.banners.store'), [
            'title' => 'Unauthorized Banner',
        ])->assertForbidden();
    }

    public function test_admin_can_sync_create_edit_and_delete_portal_banners(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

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
            'sku' => 'DCL-BNR-01',
            'description' => 'Ayam crispy renyah baluran saus keju.',
            'price' => 13000,
            'stock' => 20,
            'minimum_stock' => 5,
            'is_active' => true,
            'is_featured' => true,
        ]);

        // Admin sees Banner Portal menu in sidebar
        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('admin.banners.index'))
            ->assertSee('Banner Portal');

        // Sync banners from store menu products
        $this->actingAs($admin)
            ->post(route('admin.banners.sync'))
            ->assertRedirect(route('admin.banners.index'))
            ->assertSessionHas('success');

        $banner = PortalBanner::firstOrFail();
        $this->assertSame('AYAM CRISPY SAUS KEJU', $banner->title);

        // Admin updates banner with custom text and uploaded image
        $file = UploadedFile::fake()->image('banner-baru.jpg', 1200, 500);

        $this->actingAs($admin)
            ->put(route('admin.banners.update', $banner), [
                'product_id' => $product->id,
                'title' => 'PROMO SPESIAL KEJU MELIMPAH',
                'subtitle' => 'Nikmati Ayam Crispy Saus Keju spesial toko.',
                'badge_text' => 'Menu Favorit • Rp 13.000',
                'button_text' => 'PESAN SEKARANG',
                'sort_order' => 1,
                'is_active' => '1',
                'image' => $file,
            ])
            ->assertRedirect(route('admin.banners.index'))
            ->assertSessionHas('success');

        $banner->refresh();
        $this->assertSame('PROMO SPESIAL KEJU MELIMPAH', $banner->title);
        $this->assertNotNull($banner->image);
        Storage::disk('public')->assertExists($banner->image);

        // Guest sees updated banner on portal page
        $this->post(route('logout'));
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('PROMO SPESIAL KEJU MELIMPAH')
            ->assertSee('Menu Favorit • Rp 13.000')
            ->assertSee('PESAN SEKARANG')
            ->assertSee(asset('storage/' . $banner->image), false);

        // Admin creates additional banner and deletes it
        $this->actingAs($admin)
            ->post(route('admin.banners.store'), [
                'product_id' => $product->id,
                'title' => 'BANNER TAMBAHAN',
                'subtitle' => 'Banner ekstra.',
                'button_text' => 'LIHAT MENU',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.banners.index'));

        $extraBanner = PortalBanner::where('title', 'BANNER TAMBAHAN')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.banners.destroy', $extraBanner))
            ->assertRedirect(route('admin.banners.index'));

        $this->assertDatabaseMissing('portal_banners', ['id' => $extraBanner->id]);
    }
}
