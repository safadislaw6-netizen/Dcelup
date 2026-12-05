<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\SalesRecapService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard sesuai role pengguna (Admin dan Pengelola Outlet mendapatkan ringkasan bisnis & rekapan mingguan, Pelanggan mendapatkan menu akun).
     */
    public function index(Request $request, SalesRecapService $salesRecapService): View
    {
        $user = $request->user();

        if ($user && $user->isStaff()) {
            $today = now()->startOfDay();
            $startOfWeek = now()->startOfWeek();
            $startOfMonth = now()->startOfMonth();

            $stats = [
                'products' => Product::count(),
                'categories' => Category::count(),
                'customers' => User::where('role', 'customer')->count(),
                
                // Total pesanan dan rekap berjenjang (harian masuk ke mingguan dan bulanan)
                'orders' => Order::count(),
                'orders_today' => Order::where('created_at', '>=', $today)->count(),
                'orders_week' => Order::where('created_at', '>=', $startOfWeek)->count(),
                'orders_month' => Order::where('created_at', '>=', $startOfMonth)->count(),

                // Status pesanan operasional
                'pending_orders' => Order::where('status', 'pending')->count(),
                'processing_orders' => Order::where('status', 'processing')->count(),
                'shipping_orders' => Order::whereIn('status', ['shipping', 'ready'])->count(),
                'completed_orders' => Order::where('status', 'completed')->count(),

                // Stok menipis
                'low_stock' => Product::whereColumn('stock', '<=', 'minimum_stock')->count(),

                // Rekap pendapatan dari pesanan yang sudah dibayar lunas
                'revenue' => Order::where('payment_status', 'paid')->sum('total'),
                'revenue_today' => Order::where('payment_status', 'paid')->where('created_at', '>=', $today)->sum('total'),
                'revenue_week' => Order::where('payment_status', 'paid')->where('created_at', '>=', $startOfWeek)->sum('total'),
                'revenue_month' => Order::where('payment_status', 'paid')->where('created_at', '>=', $startOfMonth)->sum('total'),
            ];

            $recentOrders = Order::with('user')
                ->latest()
                ->take(8)
                ->get();

            $weeklySalesRecap = $salesRecapService->recentWeeks(4);

            return view('dashboard', compact('stats', 'recentOrders', 'weeklySalesRecap'));
        }

        return view('dashboard');
    }
}
