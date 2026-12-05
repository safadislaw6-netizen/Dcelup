<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerOrderCancelTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_sees_cancel_button_below_back_to_history_for_pending_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'DCL-CANCEL-001',
            'delivery_type' => 'delivery',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'subtotal' => 15000,
            'shipping_cost' => 0,
            'discount' => 0,
            'total' => 15000,
            'customer_name' => 'Pelanggan Uji',
            'customer_phone' => '085870121170',
            'customer_address' => 'Jl. Sidokabul No. 1',
        ]);

        // Pelanggan melihat tombol Batalkan Pesanan di antara Kembali ke Riwayat Pesanan dan Belanja Produk Lainnya
        $response = $this->actingAs($customer)->get(route('orders.show', $order));
        $response->assertOk();
        $response->assertSeeInOrder([
            'Kembali ke Riwayat Pesanan',
            'Batalkan Pesanan',
            'Belanja Produk Lainnya',
        ]);

        // Admin tidak melihat tombol Batalkan Pesanan milik pelanggan
        $adminResponse = $this->actingAs($admin)->get(route('orders.show', $order));
        $adminResponse->assertOk();
        $adminResponse->assertDontSee('Batalkan Pesanan');
    }

    public function test_customer_can_cancel_pending_order_and_restore_product_stock(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $category = Category::create([
            'name' => 'Ayam Crispy',
            'slug' => 'ayam-crispy',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Paket Crispy',
            'slug' => 'paket-crispy',
            'sku' => 'CRP-01',
            'description' => 'Crispy lezat',
            'price' => 15000,
            'stock' => 7,
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'DCL-CANCEL-002',
            'delivery_type' => 'delivery',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'subtotal' => 45000,
            'shipping_cost' => 0,
            'discount' => 0,
            'total' => 45000,
            'customer_name' => 'Pelanggan Uji',
            'customer_phone' => '085870121170',
            'customer_address' => 'Jl. Sidokabul No. 1',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => 3,
            'price' => 15000,
            'discount' => 0,
            'subtotal' => 45000,
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_number' => 'PAY-CANCEL-002',
            'method' => 'cash',
            'status' => 'pending',
            'amount' => 45000,
        ]);

        $response = $this->actingAs($customer)->post(route('orders.cancel', $order));

        $response->assertRedirect(route('orders.show', $order));
        $response->assertSessionHas('success');

        $order->refresh();
        $product->refresh();
        $payment->refresh();

        $this->assertEquals('cancelled', $order->status);
        $this->assertNotNull($order->cancelled_at);
        $this->assertEquals(10, $product->stock);
        $this->assertEquals('failed', $payment->status);
    }

    public function test_customer_cannot_cancel_processing_or_other_users_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $otherCustomer = User::factory()->create(['role' => 'customer']);

        $processingOrder = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'DCL-PROC-003',
            'delivery_type' => 'delivery',
            'status' => 'processing',
            'payment_status' => 'unpaid',
            'subtotal' => 20000,
            'shipping_cost' => 0,
            'discount' => 0,
            'total' => 20000,
            'customer_name' => 'Pelanggan Uji',
            'customer_phone' => '085870121170',
            'customer_address' => 'Jl. Sidokabul No. 1',
        ]);

        // Tombol tidak ditampilkan bila sudah diproses
        $this->actingAs($customer)
            ->get(route('orders.show', $processingOrder))
            ->assertOk()
            ->assertDontSee('Batalkan Pesanan');

        // POST langsung ditolak
        $this->actingAs($customer)
            ->post(route('orders.cancel', $processingOrder))
            ->assertRedirect(route('orders.show', $processingOrder))
            ->assertSessionHas('error');

        $processingOrder->refresh();
        $this->assertEquals('processing', $processingOrder->status);

        // Pelanggan lain tidak dapat membatalkan pesanan orang lain
        $pendingOrder = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'DCL-PEND-004',
            'delivery_type' => 'delivery',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'subtotal' => 20000,
            'shipping_cost' => 0,
            'discount' => 0,
            'total' => 20000,
            'customer_name' => 'Pelanggan Uji',
            'customer_phone' => '085870121170',
            'customer_address' => 'Jl. Sidokabul No. 1',
        ]);

        $this->actingAs($otherCustomer)
            ->post(route('orders.cancel', $pendingOrder))
            ->assertNotFound();

        $pendingOrder->refresh();
        $this->assertEquals('pending', $pendingOrder->status);
    }
}
