<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promotion;
use App\Services\CustomerVoucherService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoController extends Controller
{
    /**
     * Menampilkan halaman promo, voucher otomatis per akun (tanpa kode), dan produk penawaran spesial.
     */
    public function index(Request $request, CustomerVoucherService $voucherService): View
    {
        $now = now();

        // Promosi aktif yang sedang berlangsung
        $promotions = Promotion::query()
            ->where('is_active', true)
            ->where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->withCount('products')
            ->orderBy('end_at', 'asc')
            ->get();

        // Produk dengan potongan harga spesial (harga coret lebih tinggi dari harga jual)
        $discountedProducts = Product::query()
            ->where('is_active', true)
            ->whereNotNull('compare_price')
            ->whereColumn('compare_price', '>', 'price')
            ->with('category')
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->get();

        // Jika produk diskon sedikit, lengkapi dengan produk unggulan
        $featuredProducts = Product::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with('category')
            ->take(4)
            ->get();

        // Hanya 2 voucher resmi per akun tanpa kode voucher
        $voucherSummary = $voucherService->summaryForUser($request->user());
        $vouchers = array_values($voucherSummary['vouchers']);

        return view('promo.index', compact(
            'promotions',
            'discountedProducts',
            'featuredProducts',
            'vouchers',
            'voucherSummary'
        ));
    }
}
