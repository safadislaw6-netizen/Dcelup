<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Menampilkan isi keranjang pelanggan.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->isStaff()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Role administrator tidak memiliki keranjang belanja. Fitur pembelian hanya untuk role pelanggan.');
        }

        $cart = $request->user()
            ->cart()
            ->with(['items.product.category'])
            ->first();

        $items = $cart?->items ?? collect();

        $subtotal = $items->sum(function (CartItem $item) {
            return $item->price * $item->quantity;
        });

        return view('cart.index', compact(
            'cart',
            'items',
            'subtotal'
        ));
    }

    /**
     * Menambahkan produk ke keranjang.
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        if ($request->user()->isStaff()) {
            return back()->with('error', 'Role administrator tidak dapat membeli produk. Transaksi pembelian hanya untuk role pelanggan.');
        }

        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $quantity = (int) $validated['quantity'];

        if ($product->stock < $quantity) {
            return back()->with('error', 'Jumlah produk melebihi stok yang tersedia.');
        }

        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $newQuantity = $item->quantity + $quantity;

            if ($newQuantity > $product->stock) {
                return back()->with(
                    'error',
                    'Jumlah produk di keranjang melebihi stok yang tersedia.'
                );
            }

            $item->update([
                'quantity' => $newQuantity,
                'price' => $product->price,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
            ]);
        }

        if ($request->boolean('buy_now')) {
            return redirect()
                ->route('checkout.index')
                ->with('success', 'Produk siap dipesan. Silakan lengkapi data pemesanan.');
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Memperbarui jumlah produk dalam keranjang.
     */
    public function update(
        Request $request,
        CartItem $cartItem
    ): RedirectResponse {
        if ($request->user()->isStaff()) {
            return back()->with('error', 'Aksi tidak diizinkan untuk akun administrator.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem->load('product');

        abort_unless(
            $cartItem->cart->user_id === $request->user()->id,
            403
        );

        $quantity = (int) $validated['quantity'];

        if ($quantity > $cartItem->product->stock) {
            return back()->with(
                'error',
                'Jumlah produk melebihi stok yang tersedia.'
            );
        }

        $cartItem->update([
            'quantity' => $quantity,
            'price' => $cartItem->product->price,
        ]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk dari keranjang.
     */
    public function destroy(
        Request $request,
        CartItem $cartItem
    ): RedirectResponse {
        if ($request->user()->isStaff()) {
            return back()->with('error', 'Aksi tidak diizinkan untuk akun administrator.');
        }

        abort_unless(
            $cartItem->cart->user_id === $request->user()->id,
            403
        );

        $cartItem->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
