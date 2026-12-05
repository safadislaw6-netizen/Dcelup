<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutletUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_outlet_user_management(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $manager = User::factory()->create(['role' => User::ROLE_OUTLET_MANAGER]);

        $this->get(route('admin.users.index'))->assertRedirect(route('login'));

        $this->actingAs($customer)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($customer)->post(route('admin.users.store'), [])->assertForbidden();

        // Pengelola outlet tidak bisa menambah/mengelola user pengelola outlet lain
        $this->actingAs($manager)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($manager)->post(route('admin.users.store'), [])->assertForbidden();
    }

    public function test_admin_can_create_edit_and_delete_outlet_manager_user(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // Admin melihat menu Pengelola Outlet di sidebar
        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pengelola Outlet')
            ->assertSee(route('admin.users.index'));

        // Admin membuka daftar & form tambah user pengelola outlet
        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengelola Outlet')
            ->assertSee('Tambah Pengelola Outlet');

        $this->actingAs($admin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Tambah User Pengelola Outlet');

        // Admin menambahkan user baru dengan peran Pengelola Outlet
        $createResponse = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Rina Pengelola Outlet',
            'email' => 'rina.outlet@dcelup.com',
            'role' => User::ROLE_OUTLET_MANAGER,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $createResponse->assertRedirect(route('admin.users.index'));
        $createResponse->assertSessionHas('success');

        $manager = User::where('email', 'rina.outlet@dcelup.com')->firstOrFail();
        $this->assertEquals(User::ROLE_OUTLET_MANAGER, $manager->role);
        $this->assertNotNull($manager->email_verified_at);

        // Admin memperbarui data user pengelola outlet
        $this->actingAs($admin)
            ->get(route('admin.users.edit', $manager))
            ->assertOk()
            ->assertSee('Rina Pengelola Outlet');

        $updateResponse = $this->actingAs($admin)->put(route('admin.users.update', $manager), [
            'name' => 'Rina Outlet Pusat',
            'email' => 'rina.outlet@dcelup.com',
            'role' => User::ROLE_OUTLET_MANAGER,
            'password' => '',
            'password_confirmation' => '',
        ]);

        $updateResponse->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $manager->id,
            'name' => 'Rina Outlet Pusat',
        ]);

        // Admin tidak bisa menghapus dirinya sendiri
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Admin bisa menghapus akun pengelola outlet
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $manager))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $manager->id]);
    }

    public function test_created_outlet_manager_can_login_and_manage_orders_and_products(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Operator Dapur',
            'email' => 'operator@dcelup.com',
            'role' => User::ROLE_OUTLET_MANAGER,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.users.index'));

        auth()->logout();

        // Login sebagai pengelola outlet langsung diarahkan ke dashboard
        $loginResponse = $this->post('/login', [
            'email' => 'operator@dcelup.com',
            'password' => 'rahasia123',
        ]);

        $loginResponse->assertRedirect(route('dashboard', absolute: false));

        // Dapat mengakses dashboard, kelola pesanan, kelola produk
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Pengelola Outlet')
            ->assertSee('Pengelola Outlet')
            ->assertDontSee(route('admin.users.index'));

        $this->get(route('admin.orders.index'))->assertOk();
        $this->get(route('admin.products.index'))->assertOk();

        // Tidak dapat mengakses pengaturan alamat outlet utama atau manajemen user pengelola
        $this->get(route('admin.store.edit'))->assertForbidden();
        $this->get(route('admin.users.index'))->assertForbidden();

        // Tidak dapat mengakses fitur pembelian/keranjang pelanggan
        $this->get(route('cart.index'))->assertRedirect(route('dashboard'));
    }
}
