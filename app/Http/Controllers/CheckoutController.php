<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\StoreSetting;
use App\Models\User;
use App\Services\CustomerVoucherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function index(Request $request, CustomerVoucherService $voucherService): View|RedirectResponse
    {
        if ($request->user()->isStaff()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Role administrator tidak dapat melakukan checkout pesanan. Fitur pembelian hanya untuk role pelanggan.');
        }

        $cart = $request->user()
            ->cart()
            ->with(['items.product.category'])
            ->first();

        $items = $cart?->items ?? collect();

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $subtotal = $items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $activeAddress = $request->user()->activeAddress()->first();
        $gpsPreview = $request->session()->get('gps_preview');
        $voucherSummary = $voucherService->summaryForUser($request->user());

        return view('checkout.index', compact(
            'cart',
            'items',
            'subtotal',
            'activeAddress',
            'gpsPreview',
            'voucherSummary'
        ));
    }

    /**
     * Menyimpan pesanan dan pembayaran.
     */
    public function store(Request $request, CustomerVoucherService $voucherService): RedirectResponse
    {
        if ($request->user()->isStaff()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Role administrator tidak dapat melakukan checkout pesanan. Fitur pembelian hanya untuk role pelanggan.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'delivery_type' => ['nullable', Rule::in(['delivery', 'pickup'])],
            'customer_address' => ['nullable', 'string', 'max:2000'],
            'address_landmark' => ['nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'voucher_type' => [
                'nullable',
                Rule::in([CustomerVoucherService::TYPE_SHIPPING, CustomerVoucherService::TYPE_FOOD]),
            ],
            'payment_method' => [
                'required',
                Rule::in(['cash']),
            ],
        ]);

        $deliveryType = $validated['delivery_type'] ?? 'delivery';

        if ($deliveryType === 'delivery' && empty(trim($validated['customer_address'] ?? ''))) {
            return back()
                ->withInput()
                ->withErrors(['customer_address' => 'Alamat lengkap wajib diisi untuk opsi pesanan dikirim.']);
        }

        $storeSetting = StoreSetting::current();
        $defaultPickupAddress = 'Pengambilan di Tempat (' . $storeSetting->outlet_name . (!empty($storeSetting->outlet_address) ? ' - ' . $storeSetting->outlet_address : '') . ')';

        $landmark = trim((string) ($validated['address_landmark'] ?? ''));

        $customerAddress = $deliveryType === 'pickup'
            ? (!empty(trim($validated['customer_address'] ?? '')) ? $validated['customer_address'] : $defaultPickupAddress)
            : (trim((string) $validated['customer_address']) . ($landmark !== '' ? "\nPatokan: " . $landmark : ''));

        $latitude = $deliveryType === 'delivery' && isset($validated['latitude']) && $validated['latitude'] !== ''
            ? (float) $validated['latitude']
            : null;
        $longitude = $deliveryType === 'delivery' && isset($validated['longitude']) && $validated['longitude'] !== ''
            ? (float) $validated['longitude']
            : null;
        $mapsUrl = $deliveryType === 'pickup'
            ? $storeSetting->resolvedMapsUrl()
            : (($latitude !== null && $longitude !== null) ? "https://www.google.com/maps?q={$latitude},{$longitude}" : null);

        $shippingInfo = $storeSetting->calculateShipping($latitude, $longitude, $deliveryType);
        $rawShippingCost = (float) $shippingInfo['shipping_cost'];

        try {
            $order = DB::transaction(function () use ($request, $validated, $deliveryType, $customerAddress, $latitude, $longitude, $mapsUrl, $rawShippingCost, $voucherService) {
                $lockedUser = User::whereKey($request->user()->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $cart = Cart::where('user_id', $lockedUser->id)
                    ->lockForUpdate()
                    ->first();

                if (!$cart) {
                    throw new RuntimeException(
                        'Keranjang tidak ditemukan. Silakan tambahkan produk terlebih dahulu.'
                    );
                }

                $items = $cart->items()
                    ->with('product')
                    ->get();

                if ($items->isEmpty()) {
                    throw new RuntimeException(
                        'Keranjang kosong. Tidak ada pesanan yang dibuat.'
                    );
                }

                $subtotal = 0;
                $orderItems = [];

                foreach ($items as $item) {
                    $product = DB::table('products')
                        ->where('id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product || !$product->is_active) {
                        throw new RuntimeException(
                            'Salah satu produk sudah tidak tersedia. Periksa kembali keranjang.'
                        );
                    }

                    if ($item->quantity < 1 || $product->stock < $item->quantity) {
                        throw new RuntimeException(
                            'Stok produk "' . $product->name .
                            '" tidak mencukupi. Silakan perbarui keranjang.'
                        );
                    }

                    $price = (float) $product->price;
                    $lineSubtotal = $price * $item->quantity;

                    $subtotal += $lineSubtotal;

                    $orderItems[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'quantity' => $item->quantity,
                        'price' => $price,
                        'discount' => 0,
                        'subtotal' => $lineSubtotal,
                    ];

                    // Stok dikurangi di dalam transaksi agar tidak terjual berlebih.
                    DB::table('products')
                        ->where('id', $product->id)
                        ->decrement('stock', $item->quantity);
                }

                $voucherResult = $voucherService->applyForOrder(
                    $lockedUser,
                    $validated['voucher_type'] ?? null,
                    (float) $subtotal,
                    $rawShippingCost,
                    $deliveryType
                );

                $total = $voucherResult['total'];

                $order = Order::create([
                    'user_id' => $lockedUser->id,
                    'order_number' => 'DCL-' .
                        now()->format('YmdHis') . '-' .
                        Str::upper(Str::random(6)),
                    'delivery_type' => $deliveryType,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'subtotal' => $subtotal,
                    'discount' => $voucherResult['food_discount'],
                    'voucher_type' => $voucherResult['voucher_type'],
                    'voucher_label' => $voucherResult['voucher_label'],
                    'voucher_cycle' => $voucherResult['voucher_cycle'],
                    'shipping_cost' => $voucherResult['final_shipping_cost'],
                    'shipping_discount' => $voucherResult['shipping_discount'],
                    'total' => $total,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'customer_address' => $customerAddress,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'maps_url' => $mapsUrl,
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($orderItems as $orderItem) {
                    $order->orderDetails()->create($orderItem);
                }

                $order->payments()->create([
                    'payment_number' => 'PAY-' .
                        now()->format('YmdHis') . '-' .
                        Str::upper(Str::random(6)),
                    'method' => $validated['payment_method'],
                    'status' => 'pending',
                    'amount' => $total,
                    'notes' => null,
                ]);

                // Keranjang dikosongkan setelah seluruh data berhasil dibuat.
                $cart->items()->delete();

                return $order;
            }, 3);
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('checkout.index')
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('checkout.success', $order)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    /**
     * Menampilkan konfirmasi pesanan.
     */
    public function success(Request $request, Order $order): View
    {
        abort_unless(
            $order->user_id === $request->user()->id,
            404
        );

        $order->load(['orderDetails', 'payments']);

        return view('checkout.success', compact('order'));
    }
}
