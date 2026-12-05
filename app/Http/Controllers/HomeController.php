<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PortalBanner;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\CustomerVoucherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan Halaman Portal Resmi D'Celup Chicken Crispy sebagai Halaman Utama.
     * Pengguna yang belum login / setelah logout akan langsung melihat halaman portal ini.
     * Pengguna yang sudah login akan diarahkan ke dashboard masing-masing.
     */
    public function index(CustomerVoucherService $voucherService): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $categoriesCount = Category::where('is_active', true)->count();
        $productsCount = Product::where('is_active', true)->count();
        $promotionsCount = Promotion::where('is_active', true)->count();

        $promoProducts = Product::query()
            ->where('is_active', true)
            ->with('category')
            ->orderByRaw('CASE WHEN compare_price IS NOT NULL AND compare_price > price THEN 0 ELSE 1 END')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $headlineProduct = $promoProducts->first(
            fn (Product $product) => $product->is_featured && $product->compare_price && $product->compare_price > $product->price
        ) ?? $promoProducts->first();

        $promoCategories = Category::query()
            ->where('is_active', true)
            ->whereIn('id', $promoProducts->pluck('category_id')->filter()->unique())
            ->orderBy('sort_order')
            ->get();

        $activePromotions = Promotion::query()
            ->where('is_active', true)
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->orderBy('end_at')
            ->take(4)
            ->get();

        $voucherSummary = $voucherService->summaryForUser(null);

        $heroSlides = $this->resolveHeroSlides($promoProducts);

        return view('portal.index', compact(
            'categoriesCount',
            'productsCount',
            'promotionsCount',
            'promoProducts',
            'headlineProduct',
            'promoCategories',
            'activePromotions',
            'voucherSummary',
            'heroSlides'
        ));
    }

    /**
     * Alias untuk rute portal.
     */
    public function portal(CustomerVoucherService $voucherService): View|RedirectResponse
    {
        return $this->index($voucherService);
    }

    /**
     * Bangun daftar slide banner portal dari pengaturan admin atau otomatis dari menu produk toko.
     *
     * @param  \Illuminate\Support\Collection<int, Product>  $promoProducts
     * @return array<int, array<string, string>>
     */
    protected function resolveHeroSlides($promoProducts): array
    {
        if (Schema::hasTable('portal_banners')) {
            $customBanners = PortalBanner::query()
                ->where('is_active', true)
                ->with('product')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($customBanners->isNotEmpty()) {
                return $customBanners->map(function (PortalBanner $banner): array {
                    return [
                        'title' => $banner->title,
                        'subtitle' => (string) ($banner->subtitle ?: ($banner->product?->description ?? "Nikmati menu renyah khas D'Celup Chicken Crispy langsung dari dapur toko kami.")),
                        'badge_text' => (string) ($banner->badge_text ?: ($banner->product ? 'Rp ' . number_format((float) $banner->product->price, 0, ',', '.') : '')),
                        'button_text' => $banner->button_text ?: 'JELAJAH MENU',
                        'button_url' => $banner->resolvedButtonUrl(),
                        'image_url' => $banner->resolvedImageUrl(),
                    ];
                })->values()->all();
            }
        }

        $fallbackImages = [
            'images/banner-chicken-1.jpg',
            'images/banner-chicken-2.jpg',
            'images/banner-chicken-4.jpg',
            'images/banner-richeese-fire.jpg',
        ];

        if ($promoProducts->isNotEmpty()) {
            return $promoProducts->take(4)->values()->map(function (Product $product, int $index) use ($fallbackImages): array {
                $priceText = 'Rp ' . number_format((float) $product->price, 0, ',', '.');
                $categoryName = $product->category?->name ?? 'Menu Toko D\'Celup';

                return [
                    'title' => Str::upper($product->name),
                    'subtitle' => (string) ($product->description ?: "Menu andalan D'Celup Chicken Crispy kategori {$categoryName} dengan cita rasa renyah dan saus celup khas."),
                    'badge_text' => "{$categoryName} • {$priceText}",
                    'button_text' => $index === 0 ? 'JELAJAH MENU' : 'PESAN MENU INI',
                    'button_url' => route('products.show', $product),
                    'image_url' => $product->image
                        ? asset('storage/' . $product->image)
                        : asset($fallbackImages[$index % count($fallbackImages)]),
                ];
            })->all();
        }

        return [
            [
                'title' => 'AYAM CRISPY SAUS KEJU',
                'subtitle' => "Ayam goreng krispi renyah berpadu saus keju gurih lembut khas menu andalan toko D'Celup Chicken Crispy.",
                'badge_text' => "Ayam Crispy Celup • Rp 13.000",
                'button_text' => 'JELAJAH MENU',
                'button_url' => route('products.index'),
                'image_url' => asset('images/banner-chicken-1.jpg'),
            ],
            [
                'title' => 'PAKET AYAM SAMBEL GEPREK',
                'subtitle' => '1 Potong ayam crispy + nasi hangat dengan sambel geprek pedas nikmat siap santap untuk makan siang atau malam.',
                'badge_text' => "Paket Ayam & Nasi • Rp 15.000",
                'button_text' => 'PESAN SEKARANG',
                'button_url' => route('products.index'),
                'image_url' => asset('images/banner-chicken-2.jpg'),
            ],
            [
                'title' => 'PAKET AYAM SADIS',
                'subtitle' => 'Paket lengkap ayam crispy baluran saus sadis pedas membara bersama nasi hangat yang menggugah selera.',
                'badge_text' => "Paket Favorit • Rp 16.000",
                'button_text' => 'LIHAT PROMO',
                'button_url' => route('promos.index'),
                'image_url' => asset('images/banner-chicken-4.jpg'),
            ],
            [
                'title' => 'AYAM CRISPY SAUS BARBEQUE SPICY',
                'subtitle' => 'Ayam goreng renyah dibalut saus barbeque smoky manis pedas khas D\'Celup dengan aroma yang bikin ketagihan.',
                'badge_text' => "Menu Unggulan • Rp 13.000",
                'button_text' => 'JELAJAH MENU',
                'button_url' => route('products.index'),
                'image_url' => asset('images/banner-richeese-fire.jpg'),
            ],
        ];
    }
}

