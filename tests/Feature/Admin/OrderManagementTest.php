<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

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

        $this->order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'DCL-TEST-123456',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'subtotal' => 30000,
            'discount' => 0,
            'shipping_cost' => 0,
            'total' => 30000,
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_address' => 'Jl. Merdeka No. 10',
            'notes' => 'Catatan test',
        ]);

        Payment::create([
            'order_id' => $this->order->id,
            'payment_number' => 'PAY-TEST-123456',
            'method' => 'cash',
            'status' => 'pending',
            'amount' => 30000,
        ]);
    }

    public function test_non_admin_cannot_access_admin_orders_page(): void
    {
        $response = $this->actingAs($this->customer)->get(route('admin.orders.index'));
        $response->assertStatus(403);

        $response = $this->actingAs($this->customer)->post(route('admin.orders.confirm-payment', $this->order));
        $response->assertStatus(403);
    }

    public function test_admin_can_view_admin_orders_list(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.orders.index'));
        $response->assertStatus(200);
        $response->assertSee('Kelola Pesanan');
        $response->assertSee('DCL-TEST-123456');
        $response->assertSee('Konfirmasi Pembayaran');
    }

    public function test_admin_can_view_admin_order_detail(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.orders.show', $this->order));
        $response->assertStatus(200);
        $response->assertSee('DCL-TEST-123456');
        $response->assertSee('Konfirmasi Pembayaran Lunas');
    }

    public function test_admin_can_confirm_payment(): void
    {
        $this->assertEquals('unpaid', $this->order->payment_status);
        $this->assertEquals('pending', $this->order->status);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.orders.confirm-payment', $this->order));

        $response->assertSessionHas('success');

        $this->order->refresh();
        $this->assertEquals('paid', $this->order->payment_status);
        $this->assertEquals('processing', $this->order->status);
        $this->assertNotNull($this->order->confirmed_at);

        $payment = $this->order->payments()->first();
        $this->assertEquals('paid', $payment->status);
        $this->assertNotNull($payment->paid_at);
    }

    public function test_order_lifecycle_from_pending_to_processing_shipping_and_completed(): void
    {
        $this->assertEquals('pending', $this->order->status);

        // 1. Admin mengonfirmasi pesanan -> Status berubah menjadi Diproses
        $response = $this->actingAs($this->admin)->post(route('admin.orders.confirm', $this->order));
        $response->assertSessionHas('success');
        $this->order->refresh();
        $this->assertEquals('processing', $this->order->status);

        // Pelanggan melihat status berubah menjadi Diproses
        $customerView = $this->actingAs($this->customer)->get(route('orders.show', $this->order));
        $customerView->assertStatus(200);
        $customerView->assertSee('Makanan Sedang Disiapkan di Dapur');

        // 2. Makanan jadi -> Admin menekan tombol Pesanan Dikirim
        $shipResponse = $this->actingAs($this->admin)->post(route('admin.orders.ship', $this->order));
        $shipResponse->assertSessionHas('success');
        $this->order->refresh();
        $this->assertEquals('shipping', $this->order->status);

        // Pelanggan menerima notifikasi Dalam Pengiriman
        $deliveryView = $this->actingAs($this->customer)->get(route('orders.show', $this->order));
        $deliveryView->assertStatus(200);
        $deliveryView->assertSee('Pesanan Anda Dalam Pengiriman!');

        // 3. Kurir kembali ke toko -> Admin menyelesaikan pesanan
        $completeResponse = $this->actingAs($this->admin)->post(route('admin.orders.complete', $this->order));
        $completeResponse->assertSessionHas('success');
        $this->order->refresh();
        $this->assertEquals('completed', $this->order->status);
        $this->assertEquals('paid', $this->order->payment_status);
        $this->assertNotNull($this->order->completed_at);
    }

    public function test_customer_order_page_shows_admin_controls_for_admin_only(): void
    {
        // Admin sees admin bar and confirm button
        $response = $this->actingAs($this->admin)->get(route('orders.index'));
        $response->assertStatus(200);
        $response->assertSee('Mode Admin');
        $response->assertSee('Konfirmasi Pembayaran');

        // Customer does not see admin controls
        $response = $this->actingAs($this->customer)->get(route('orders.index'));
        $response->assertStatus(200);
        $response->assertDontSee('Mode Admin');
    }

    public function test_admin_navbar_shows_notification_badge_count_for_incoming_orders(): void
    {
        // One pending order exists from setUp()
        $response = $this->actingAs($this->admin)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Kelola Pesanan');
        $response->assertSee('bg-red-600');
        $response->assertSee('1');

        // Customer does not see Kelola Pesanan or admin notification badge
        $response = $this->actingAs($this->customer)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertDontSee('Kelola Pesanan');
    }
}
