<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderAdminController extends Controller
{
    /**
     * Menampilkan daftar seluruh pesanan toko untuk dikelola oleh Admin.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $paymentStatus = $request->query('payment_status');
        $search = $request->query('search');

        $query = Order::query()
            ->with(['user', 'orderDetails', 'payments'])
            ->withCount('orderDetails')
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($status && in_array($status, ['pending', 'confirmed', 'processing', 'ready', 'shipping', 'completed', 'cancelled'])) {
            $query->where('status', $status);
        }

        if ($paymentStatus && in_array($paymentStatus, ['unpaid', 'paid', 'failed', 'refunded'])) {
            $query->where('payment_status', $paymentStatus);
        }

        $orders = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipping' => Order::whereIn('status', ['shipping', 'ready'])->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'unpaid' => Order::where('payment_status', 'unpaid')->count(),
            'paid' => Order::where('payment_status', 'paid')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'stats', 'status', 'paymentStatus', 'search'));
    }

    /**
     * Menampilkan detail pesanan khusus tampilan Admin.
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'orderDetails', 'payments']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Konfirmasi pesanan oleh Admin: status berubah menjadi "Diproses" (processing).
     * Makanan mulai dimasak/disiapkan di dapur.
     */
    public function confirmOrder(Request $request, Order $order): RedirectResponse
    {
        if ($order->status !== 'pending') {
            return back()->with('info', "Pesanan #{$order->order_number} sudah berstatus " . ucfirst($order->status) . ".");
        }

        $order->update([
            'status' => 'processing',
            'confirmed_at' => $order->confirmed_at ?? now(),
        ]);

        return back()->with('success', "Pesanan #{$order->order_number} berhasil dikonfirmasi. Status pesanan kini DIPROSES (makanan sedang disiapkan di dapur).");
    }

    /**
     * Pesanan Dikirim oleh Admin ketika makanan sudah jadi:
     * - Untuk Delivery: status berubah menjadi "shipping" (Dalam Pengiriman).
     * - Untuk Pickup: status berubah menjadi "ready" (Siap Diambil).
     */
    public function shipOrder(Request $request, Order $order): RedirectResponse
    {
        if (!in_array($order->status, ['processing', 'confirmed', 'pending'])) {
            return back()->with('info', "Pesanan #{$order->order_number} tidak dapat diubah ke pengiriman dari status {$order->status}.");
        }

        if (($order->delivery_type ?? 'delivery') === 'pickup') {
            $order->update([
                'status' => 'ready',
            ]);

            return back()->with('success', "Makanan pesanan #{$order->order_number} sudah jadi dan berstatus SIAP DIAMBIL di gerai.");
        }

        $order->update([
            'status' => 'shipping',
        ]);

        return back()->with('success', "Pesanan #{$order->order_number} berhasil DIKIRIM. Pelanggan kini menerima pemberitahuan 'Pesanan Dalam Pengiriman'.");
    }

    /**
     * Selesaikan pesanan oleh Admin ketika kurir kembali ke toko (atau makanan sudah diserahkan):
     * - Status berubah menjadi "completed".
     * - Mengisi completed_at.
     * - Memastikan status pembayaran tunai terkonfirmasi LUNAS (paid) karena kurir telah membawa uang tunai kembali ke toko.
     */
    public function completeOrder(Request $request, Order $order): RedirectResponse
    {
        if ($order->status === 'completed') {
            return back()->with('info', "Pesanan #{$order->order_number} sudah diselesaikan sebelumnya.");
        }

        DB::transaction(function () use ($order) {
            $order->update([
                'status' => 'completed',
                'payment_status' => 'paid',
                'completed_at' => now(),
                'confirmed_at' => $order->confirmed_at ?? now(),
            ]);

            // Pastikan data record pembayaran diperbarui menjadi paid
            $payments = $order->payments()->where('status', '!=', 'paid')->get();
            if ($payments->isNotEmpty()) {
                foreach ($payments as $payment) {
                    $payment->update([
                        'status' => 'paid',
                        'paid_at' => $payment->paid_at ?? now(),
                        'notes' => 'Pesanan selesai & pembayaran tunai diserahkan oleh kurir ke kasir toko.',
                    ]);
                }
            } else {
                $order->payments()->create([
                    'payment_number' => 'PAY-' . now()->format('YmdHis') . '-' . strtoupper(\Illuminate\Support\Str::random(6)),
                    'method' => 'cash',
                    'status' => 'paid',
                    'amount' => $order->total,
                    'paid_at' => now(),
                    'notes' => 'Pesanan selesai & pembayaran tunai diserahkan oleh kurir ke kasir toko.',
                ]);
            }
        });

        return back()->with('success', "Pesanan #{$order->order_number} telah diselesaikan. Kurir telah kembali ke toko dan pembayaran terkonfirmasi LUNAS.");
    }

    /**
     * Konfirmasi bahwa pesanan telah dibayar (Lunas).
     * Jika pesanan masih berstatus pending, status otomatis dialihkan menjadi 'processing' (Diproses).
     */
    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        if ($order->payment_status === 'paid') {
            return back()->with('info', "Pesanan #{$order->order_number} sudah berstatus Lunas sebelumnya.");
        }

        DB::transaction(function () use ($order) {
            $newStatus = in_array($order->status, ['pending', 'cancelled']) ? 'processing' : $order->status;

            $order->update([
                'payment_status' => 'paid',
                'status' => $newStatus,
                'confirmed_at' => $order->confirmed_at ?? now(),
            ]);

            // Update record pembayaran yang terkait
            $payments = $order->payments()->where('status', '!=', 'paid')->get();
            if ($payments->isNotEmpty()) {
                foreach ($payments as $payment) {
                    $payment->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                        'notes' => 'Pembayaran tunai telah diverifikasi lunas oleh Admin.',
                    ]);
                }
            } else {
                $order->payments()->create([
                    'payment_number' => 'PAY-' . now()->format('YmdHis') . '-' . strtoupper(\Illuminate\Support\Str::random(6)),
                    'method' => 'cash',
                    'status' => 'paid',
                    'amount' => $order->total,
                    'paid_at' => now(),
                    'notes' => 'Pembayaran tunai telah diverifikasi lunas oleh Admin.',
                ]);
            }
        });

        return back()->with('success', "Pembayaran untuk pesanan #{$order->order_number} berhasil dikonfirmasi LUNAS dan pesanan kini DIPROSES.");
    }
}
