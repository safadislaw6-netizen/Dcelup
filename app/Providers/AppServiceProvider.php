<?php

namespace App\Providers;

use App\Models\CartItem;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\StoreSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         if (request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }
        View::composer('*', function ($view) {
            // Bagikan pengaturan outlet toko ke seluruh tampilan (termasuk portal resmi)
            $view->with('storeSetting', StoreSetting::current());

            if (!Auth::check()) {
                return;
            }

            $user = Auth::user();

            if ($user->isStaff()) {
                if (Schema::hasTable('orders')) {
                    $pendingOrdersCount = Order::where('status', 'pending')->count();
                    $view->with('pendingOrdersCount', $pendingOrdersCount);
                }

                return;
            }

            // Bagikan lokasi alamat aktif & jumlah keranjang untuk role pelanggan
            $activeCustomerAddress = null;
            if (Schema::hasTable('customer_addresses')) {
                $activeCustomerAddress = CustomerAddress::where('user_id', $user->id)
                    ->orderByDesc('is_active')
                    ->orderByDesc('last_used_at')
                    ->latest('id')
                    ->first();
            }

            $gpsPreview = request()->hasSession() ? request()->session()->get('gps_preview') : null;

            $customerLocationText = 'Pilih Alamat Pengiriman Anda';
            if ($activeCustomerAddress) {
                $customerLocationText = $activeCustomerAddress->shortSummary(46);
            } elseif (is_array($gpsPreview) && !empty($gpsPreview['address'])) {
                $label = !empty($gpsPreview['label']) ? $gpsPreview['label'] . ', ' : '';
                $customerLocationText = Str::limit($label . $gpsPreview['address'], 46);
            }

            $customerCartCount = 0;
            if (Schema::hasTable('carts') && Schema::hasTable('cart_items')) {
                $customerCartCount = (int) CartItem::whereHas('cart', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->sum('quantity');
            }

            $view->with([
                'activeCustomerAddress' => $activeCustomerAddress,
                'customerGpsPreview' => $gpsPreview,
                'customerLocationText' => $customerLocationText,
                'customerCartCount' => $customerCartCount,
            ]);
        });
    }
}
