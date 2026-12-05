<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeeklySalesReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_staff_cannot_access_weekly_sales_report(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->get(route('admin.reports.weekly'))->assertRedirect(route('login'));
        $this->actingAs($customer)->get(route('admin.reports.weekly'))->assertForbidden();

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Rekapan Mingguan Penjualan');
    }

    public function test_admin_and_outlet_manager_can_view_weekly_sales_recap_on_dashboard_and_report_page(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $outletManager = User::factory()->create(['role' => User::ROLE_OUTLET_MANAGER]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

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
            'sku' => 'DCL-WEEK-01',
            'price' => 15000,
            'stock' => 50,
            'minimum_stock' => 5,
            'is_active' => true,
        ]);

        // Paid order in current week (2 x 15000 = 30000 - 5000 voucher = 25000)
        $thisWeekStart = CarbonImmutable::now()->startOfWeek(CarbonImmutable::MONDAY)->addHours(10);
        $paidOrder = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'DCL-WEEK-CUR-1',
            'delivery_type' => 'pickup',
            'status' => 'completed',
            'payment_status' => 'paid',
            'subtotal' => 30000,
            'discount' => 5000,
            'voucher_type' => 'food_5000',
            'voucher_cycle' => 0,
            'shipping_cost' => 0,
            'shipping_discount' => 0,
            'total' => 25000,
            'customer_name' => $customer->name,
            'customer_phone' => '085870121170',
            'customer_address' => 'Outlet',
        ]);
        $paidOrder->forceFill(['created_at' => $thisWeekStart, 'updated_at' => $thisWeekStart])->save();
        $paidOrder->orderDetails()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => 2,
            'price' => 15000,
            'discount' => 0,
            'subtotal' => 30000,
        ]);

        // Cancelled order in current week must be excluded from active count & revenue
        $cancelledOrder = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'DCL-WEEK-CUR-CANCEL',
            'delivery_type' => 'pickup',
            'status' => 'cancelled',
            'payment_status' => 'unpaid',
            'subtotal' => 15000,
            'discount' => 0,
            'shipping_cost' => 0,
            'shipping_discount' => 0,
            'total' => 15000,
            'customer_name' => $customer->name,
            'customer_phone' => '085870121170',
            'customer_address' => 'Outlet',
        ]);
        $cancelledOrder->forceFill(['created_at' => $thisWeekStart, 'updated_at' => $thisWeekStart])->save();

        // Paid order in last week (1 x 15000 = 15000)
        $lastWeekDate = CarbonImmutable::now()->startOfWeek(CarbonImmutable::MONDAY)->subWeek()->addDays(2)->addHours(12);
        $lastWeekOrder = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'DCL-WEEK-PREV-1',
            'delivery_type' => 'pickup',
            'status' => 'completed',
            'payment_status' => 'paid',
            'subtotal' => 15000,
            'discount' => 0,
            'shipping_cost' => 0,
            'shipping_discount' => 0,
            'total' => 15000,
            'customer_name' => $customer->name,
            'customer_phone' => '085870121170',
            'customer_address' => 'Outlet',
        ]);
        $lastWeekOrder->forceFill(['created_at' => $lastWeekDate, 'updated_at' => $lastWeekDate])->save();
        $lastWeekOrder->orderDetails()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => 1,
            'price' => 15000,
            'discount' => 0,
            'subtotal' => 15000,
        ]);

        foreach ([$admin, $outletManager] as $staff) {
            $this->actingAs($staff)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertSee('Rekapan Mingguan Penjualan')
                ->assertSee(route('admin.reports.weekly'))
                ->assertSee('Rp25.000')
                ->assertSee('Rp15.000');

            $this->actingAs($staff)
                ->get(route('admin.reports.weekly'))
                ->assertOk()
                ->assertSee('Rekapan Mingguan Penjualan')
                ->assertSee('Rp25.000')
                ->assertSee('2 Porsi')
                ->assertSee('Rp5.000')
                ->assertSee('Ayam Crispy Saus Keju');

            // Filter explicitly to last week
            $this->actingAs($staff)
                ->get(route('admin.reports.weekly', ['week' => $lastWeekDate->format('o-\WW')]))
                ->assertOk()
                ->assertSee('1 Porsi')
                ->assertSee('Rp15.000');
        }
    }
}
