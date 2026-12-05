<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalBanner;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortalBannerAdminController extends Controller
{
    /**
     * Menampilkan daftar banner portal yang dapat dikelola oleh Admin.
     */
    public function index(): View
    {
        $banners = PortalBanner::query()
            ->with('product')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $products = Product::query()
            ->where('is_active', true)
            ->with('category')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get();

        return view('admin.banners.index', compact('banners', 'products'));
    }

    /**
     * Menyimpan slide banner portal baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBanner($request);

        $product = ! empty($validated['product_id'])
            ? Product::with('category')->find($validated['product_id'])
            : null;

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('banners', 'public');
        }

        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '' && $product) {
            $title = Str::upper($product->name);
        }

        $subtitle = trim((string) ($validated['subtitle'] ?? ''));
        if ($subtitle === '' && $product) {
            $subtitle = (string) $product->description;
        }

        $badgeText = trim((string) ($validated['badge_text'] ?? ''));
        if ($badgeText === '' && $product) {
            $categoryName = $product->category?->name ?? 'Menu Toko';
            $badgeText = $categoryName . ' • Rp ' . number_format((float) $product->price, 0, ',', '.');
        }

        PortalBanner::create([
            'product_id' => $product?->id,
            'title' => $title !== '' ? $title : 'MENU SPESIAL D\'CELUP',
            'subtitle' => $subtitle,
            'badge_text' => $badgeText !== '' ? $badgeText : null,
            'button_text' => trim((string) ($validated['button_text'] ?? '')) ?: 'JELAJAH MENU',
            'button_url' => trim((string) ($validated['button_url'] ?? '')) ?: null,
            'image' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner portal baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui slide banner portal yang sudah ada.
     */
    public function update(Request $request, PortalBanner $banner): RedirectResponse
    {
        $validated = $this->validateBanner($request);

        $product = ! empty($validated['product_id'])
            ? Product::with('category')->find($validated['product_id'])
            : null;

        $imagePath = $banner->image;
        if ($request->hasFile('image')) {
            if ($imagePath && Str::startsWith($imagePath, 'banners/')) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('banners', 'public');
        }

        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '' && $product) {
            $title = Str::upper($product->name);
        }

        $banner->update([
            'product_id' => $product?->id,
            'title' => $title !== '' ? $title : $banner->title,
            'subtitle' => trim((string) ($validated['subtitle'] ?? '')),
            'badge_text' => trim((string) ($validated['badge_text'] ?? '')) ?: null,
            'button_text' => trim((string) ($validated['button_text'] ?? '')) ?: 'JELAJAH MENU',
            'button_url' => trim((string) ($validated['button_url'] ?? '')) ?: null,
            'image' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', "Banner \"{$banner->title}\" berhasil diperbarui.");
    }

    /**
     * Mengisi banner portal secara otomatis dari 4 produk menu unggulan toko untuk diedit Admin.
     */
    public function syncFromProducts(): RedirectResponse
    {
        $products = Product::query()
            ->where('is_active', true)
            ->with('category')
            ->orderByRaw('CASE WHEN compare_price IS NOT NULL AND compare_price > price THEN 0 ELSE 1 END')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        if ($products->isEmpty()) {
            return redirect()
                ->route('admin.banners.index')
                ->with('error', 'Belum ada produk aktif di toko untuk disinkronkan menjadi banner.');
        }

        PortalBanner::query()->delete();

        $fallbackImages = [
            'images/banner-chicken-1.jpg',
            'images/banner-chicken-2.jpg',
            'images/banner-chicken-4.jpg',
            'images/banner-richeese-fire.jpg',
        ];

        foreach ($products->values() as $index => $product) {
            $categoryName = $product->category?->name ?? 'Menu Toko D\'Celup';
            $priceText = 'Rp ' . number_format((float) $product->price, 0, ',', '.');

            PortalBanner::create([
                'product_id' => $product->id,
                'title' => Str::upper($product->name),
                'subtitle' => (string) ($product->description ?: "Menu andalan D'Celup kategori {$categoryName}."),
                'badge_text' => "{$categoryName} • {$priceText}",
                'button_text' => $index === 0 ? 'JELAJAH MENU' : 'PESAN MENU INI',
                'button_url' => null,
                'image' => $product->image ?: $fallbackImages[$index % count($fallbackImages)],
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner portal berhasil disinkronkan dari menu produk toko dan siap diedit.');
    }

    /**
     * Menghapus slide banner portal.
     */
    public function destroy(PortalBanner $banner): RedirectResponse
    {
        if ($banner->image && Str::startsWith($banner->image, 'banners/')) {
            Storage::disk('public')->delete($banner->image);
        }

        $title = $banner->title;
        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('success', "Banner \"{$title}\" berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateBanner(Request $request): array
    {
        return $request->validate([
            'product_id' => ['nullable', 'exists:products,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:2000'],
            'badge_text' => ['nullable', 'string', 'max:120'],
            'button_text' => ['nullable', 'string', 'max:80'],
            'button_url' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
