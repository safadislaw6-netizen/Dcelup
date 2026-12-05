<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\OutletUserAdminController;
use App\Http\Controllers\Admin\PortalBannerAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\SalesReportAdminController;
use App\Http\Controllers\Admin\StoreSettingAdminController;
use App\Http\Controllers\Admin\VoucherPromoAdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Utama & Halaman Pengantar (Portal)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/portal', [HomeController::class, 'portal'])
    ->name('portal');

Route::get('/pengantar', function () {
    return redirect()->route('home');
});

/*
|--------------------------------------------------------------------------
| Katalog Produk Pelanggan
|--------------------------------------------------------------------------
*/

Route::get('/produk', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/produk/{product}', [ProductController::class, 'show'])
    ->name('products.show');

/*
|--------------------------------------------------------------------------
| Promo & Penawaran Spesial
|--------------------------------------------------------------------------
*/

Route::get('/promo', [PromoController::class, 'index'])
    ->name('promos.index');

/*
|--------------------------------------------------------------------------
| Dashboard Pelanggan
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Dashboard dan Manajemen Admin
|--------------------------------------------------------------------------
|
| Semua route di dalam grup ini memerlukan:
| 1. Pengguna sudah login.
| 2. Email sudah terverifikasi.
| 3. Pengguna memiliki role admin.
|
*/

Route::middleware(['auth', 'verified', 'outlet_staff'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |------------------------------------------------------------------
        | Redirect Admin Panel ke Dashboard Terpadu
        |------------------------------------------------------------------
        */

        Route::get('/', function () {
            return redirect()->route('dashboard');
        })->name('dashboard');

        /*
        |------------------------------------------------------------------
        | Manajemen Produk
        |------------------------------------------------------------------
        |
        | URL:
        | GET       /admin/products
        | GET       /admin/products/create
        | POST      /admin/products
        | GET       /admin/products/{product}/edit
        | PUT/PATCH /admin/products/{product}
        | DELETE    /admin/products/{product}
        |
        */

        Route::resource('products', ProductAdminController::class)
            ->except(['show']);

        /*
        |------------------------------------------------------------------
        | Manajemen & Konfirmasi Pesanan Admin
        |------------------------------------------------------------------
        |
        | URL:
        | GET  /admin/orders
        | GET  /admin/orders/{order}
        | POST /admin/orders/{order}/confirm-payment
        |
        */

        Route::get('/orders', [OrderAdminController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [OrderAdminController::class, 'show'])
            ->name('orders.show');

        Route::post('/orders/{order}/confirm-payment', [OrderAdminController::class, 'confirmPayment'])
            ->name('orders.confirm-payment');

        Route::post('/orders/{order}/confirm', [OrderAdminController::class, 'confirmOrder'])
            ->name('orders.confirm');

        Route::post('/orders/{order}/ship', [OrderAdminController::class, 'shipOrder'])
            ->name('orders.ship');

        Route::post('/orders/{order}/complete', [OrderAdminController::class, 'completeOrder'])
            ->name('orders.complete');

        /*
        |------------------------------------------------------------------
        | Rekapan Mingguan Penjualan (Admin & Pengelola Outlet)
        |------------------------------------------------------------------
        */

        Route::get('/laporan-mingguan', [SalesReportAdminController::class, 'weekly'])
            ->name('reports.weekly');
    });

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |------------------------------------------------------------------
        | Pengaturan Alamat Outlet Toko (Khusus Administrator)
        |------------------------------------------------------------------
        */

        Route::get('/outlet', [StoreSettingAdminController::class, 'edit'])
            ->name('store.edit');

        Route::put('/outlet', [StoreSettingAdminController::class, 'update'])
            ->name('store.update');

        /*
        |------------------------------------------------------------------
        | Manajemen User Pengelola Outlet (Khusus Administrator)
        |------------------------------------------------------------------
        */

        Route::resource('pengelola-outlet', OutletUserAdminController::class)
            ->names('users')
            ->parameters(['pengelola-outlet' => 'user'])
            ->except(['show']);

        /*
        |------------------------------------------------------------------
        | Pengaturan Voucher & Promo Toko (Khusus Administrator)
        |------------------------------------------------------------------
        */

        Route::get('/voucher-promo', [VoucherPromoAdminController::class, 'edit'])
            ->name('vouchers.edit');

        Route::put('/voucher-promo', [VoucherPromoAdminController::class, 'updateVouchers'])
            ->name('vouchers.update');

        Route::post('/voucher-promo/promosi', [VoucherPromoAdminController::class, 'storePromotion'])
            ->name('vouchers.promotions.store');

        Route::put('/voucher-promo/promosi/{promotion}', [VoucherPromoAdminController::class, 'updatePromotion'])
            ->name('vouchers.promotions.update');

        Route::delete('/voucher-promo/promosi/{promotion}', [VoucherPromoAdminController::class, 'destroyPromotion'])
            ->name('vouchers.promotions.destroy');

        /*
        |------------------------------------------------------------------
        | Pengaturan Banner Portal (Khusus Administrator)
        |------------------------------------------------------------------
        */

        Route::get('/banner-portal', [PortalBannerAdminController::class, 'index'])
            ->name('banners.index');

        Route::post('/banner-portal', [PortalBannerAdminController::class, 'store'])
            ->name('banners.store');

        Route::post('/banner-portal/sinkronkan', [PortalBannerAdminController::class, 'syncFromProducts'])
            ->name('banners.sync');

        Route::put('/banner-portal/{banner}', [PortalBannerAdminController::class, 'update'])
            ->name('banners.update');

        Route::delete('/banner-portal/{banner}', [PortalBannerAdminController::class, 'destroy'])
            ->name('banners.destroy');
    });

/*
|--------------------------------------------------------------------------
| Keranjang, Checkout, Pesanan, dan Profil
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |----------------------------------------------------------------------
    | Keranjang Belanja
    |----------------------------------------------------------------------
    */

    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/keranjang/{product}', [CartController::class, 'store'])
        ->name('cart.store');

    Route::patch('/keranjang/item/{cartItem}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/keranjang/item/{cartItem}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    /*
    |----------------------------------------------------------------------
    | Checkout
    |----------------------------------------------------------------------
    */

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    /*
    |----------------------------------------------------------------------
    | Konfirmasi Pesanan
    |----------------------------------------------------------------------
    */

    Route::get('/checkout/sukses/{order}', [CheckoutController::class, 'success'])
        ->name('checkout.success');

    /*
    |----------------------------------------------------------------------
    | Riwayat Pesanan Pelanggan
    |----------------------------------------------------------------------
    */

    Route::get('/pesanan', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/pesanan/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::post('/pesanan/{order}/batalkan', [OrderController::class, 'cancel'])
        ->name('orders.cancel');

    /*
    |----------------------------------------------------------------------
    | Alamat Pengiriman & Lokasi Google Maps Pelanggan
    |----------------------------------------------------------------------
    */

    Route::get('/alamat', [AddressController::class, 'index'])
        ->name('addresses.index');

    Route::post('/alamat', [AddressController::class, 'store'])
        ->name('addresses.store');

    Route::patch('/alamat/{address}', [AddressController::class, 'update'])
        ->name('addresses.update');

    Route::post('/alamat/{address}/pilih', [AddressController::class, 'select'])
        ->name('addresses.select');

    Route::delete('/alamat/{address}', [AddressController::class, 'destroy'])
        ->name('addresses.destroy');

    Route::post('/alamat/gps-preview', [AddressController::class, 'saveGpsPreview'])
        ->name('addresses.gps-preview');

    /*
    |----------------------------------------------------------------------
    | Profil Pelanggan
    |----------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Autentikasi Laravel Breeze
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
