<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_customer_can_view_customer_dashboard(): void
    {
        $customer = User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Selamat datang di Dcelup');
        $response->assertSee('Katalog Produk');
        $response->assertDontSee('Dashboard Administrator');
        $response->assertDontSee('Ringkasan Bisnis');
    }

    public function test_admin_can_view_business_summary_on_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@dcelup.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $category = Category::create([
            'name' => 'Ayam Crispy',
            'slug' => 'ayam-crispy',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Ayam Geprek',
            'slug' => 'ayam-geprek',
            'sku' => 'AYAM-001',
            'description' => 'Ayam lezat',
            'price' => 15000,
            'stock' => 2,
            'is_available' => true,
        ]);

        Order::create([
            'user_id' => $admin->id,
            'order_number' => 'DCL-ADMIN-001',
            'delivery_type' => 'pickup',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'subtotal' => 15000,
            'shipping_cost' => 0,
            'discount' => 0,
            'total' => 15000,
            'customer_name' => 'Admin Utama',
            'customer_phone' => '081234567890',
            'customer_address' => 'Ambil di Toko',
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Administrator');
        $response->assertSee('Ringkasan Bisnis');
        $response->assertSee('Total Pesanan');
        $response->assertSee('Hari Ini:');
        $response->assertSee('Minggu Ini:');
        $response->assertSee('Bulan Ini:');
        $response->assertSee('Pendapatan dari Pesanan Dibayar');
        $response->assertSee('Pesanan Menunggu');
        $response->assertSee('Stok Menipis');
        $response->assertSee('Pesanan Terbaru');
        $response->assertSee('Kelola Pesanan');
        $response->assertSee('Kelola Produk');
        $response->assertDontSee('Admin Panel');
    }

    public function test_admin_dashboard_route_alias_redirects_to_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin2@dcelup.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertRedirect(route('dashboard'));
    }

    public function test_admin_and_customer_layouts_render_theme_switcher(): void
    {
        $customer = User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi_theme@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $admin = User::create([
            'name' => 'Admin Theme',
            'email' => 'admin_theme@dcelup.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Customer dashboard renders theme switcher
        $customerResponse = $this->actingAs($customer)->get('/dashboard');
        $customerResponse->assertStatus(200);
        $customerResponse->assertSee('toggleTheme()', false);
        $customerResponse->assertSee('Mode Gelap');
        $customerResponse->assertSee('Mode Terang');

        // Admin dashboard renders theme switcher
        $adminResponse = $this->actingAs($admin)->get('/dashboard');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('toggleTheme()', false);
        $adminResponse->assertSee('Mode Gelap');
        $adminResponse->assertSee('Mode Terang');
    }

    public function test_top_right_header_renders_profile_and_logout_popup_menu(): void
    {
        $admin = User::create([
            'name' => 'Admin Header Menu',
            'email' => 'admin_header@dcelup.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('userMenuOpen', false);
        $response->assertSee('Profil Akun');
        $response->assertSee('Keluar (Logout)');
    }

    public function test_dashboard_renders_contrast_classes_for_light_mode_visibility(): void
    {
        $admin = User::create([
            'name' => 'Admin Kontras',
            'email' => 'admin_kontras@dcelup.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertStatus(200);

        // Body and main have light/dark adaptive classes
        $response->assertSee('dark:bg-slate-950');
        $response->assertSee('dark:text-slate-100');

        // Welcome banner text is visible with dark slate text in light mode
        $response->assertSee('Selamat datang kembali, Admin Kontras!');
        $response->assertSee('text-slate-900');

        // Status workflow section uses light mode card styles with dark mode fallbacks
        $response->assertSee('Status Alur Operasional Pesanan');
        $response->assertSee('Pesanan Terbaru');
    }
}
