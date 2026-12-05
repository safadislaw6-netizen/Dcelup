<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    /**
     * Menampilkan riwayat pesanan pelanggan (atau semua pesanan jika diakses admin).
     */
    public function index(Request $request): View
    {
        $query = Order::query()
            ->withCount('orderDetails')
            ->latest();

        $viewMode = $request->query('view', $request->user()->isStaff() ? 'all' : 'my');

        if (!$request->user()->isStaff() || $viewMode === 'my') {
            $query->where('user_id', $request->user()->id);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders', 'viewMode'));
    }

    /**
     * Menampilkan detail pesanan milik pelanggan atau untuk admin.
     */
    public function show(Request $request, Order $order): View
    {
        // Pastikan pesanan merupakan milik pengguna yang login atau pengguna adalah admin.
        abort_unless(
            (int) $order->user_id === (int) $request->user()->id || $request->user()->isStaff(),
            404
        );

        $order->load(['orderDetails', 'payments', 'user']);

        return view('orders.show', compact('order'));
    }

    /**
     * Membatalkan pesanan oleh pelanggan selama status masih menunggu konfirmasi / belum diproses.
     */
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if ($request->user()->isStaff()) {
            return back()->with('error', 'Pembatalan dari halaman ini hanya untuk role pelanggan.');
        }

        abort_unless(
            (int) $order->user_id === (int) $request->user()->id,
            404
        );

        try {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::whereKey($order->id)
                    ->with('orderDetails')
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!in_array($lockedOrder->status, ['pending', 'confirmed'], true)) {
                    throw new RuntimeException(
                        'Pesanan yang sudah diproses, dikirim, selesai, atau dibatalkan tidak dapat dibatalkan.'
                    );
                }

                // Kembalikan stok produk yang sempat dikurangi saat checkout
                foreach ($lockedOrder->orderDetails as $detail) {
                    if ($detail->product_id) {
                        DB::table('products')
                            ->where('id', $detail->product_id)
                            ->increment('stock', $detail->quantity);
                    }
                }

                $lockedOrder->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                    'payment_status' => $lockedOrder->payment_status === 'paid'
                        ? 'refunded'
                        : $lockedOrder->payment_status,
                ]);

                $lockedOrder->payments()
                    ->where('status', 'pending')
                    ->update(['status' => 'failed']);
            }, 3);
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Pesanan #{$order->order_number} berhasil dibatalkan.");
    }
}
