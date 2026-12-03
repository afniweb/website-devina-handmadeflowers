<?php

namespace App\Providers;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Setting;
use App\Services\WhatsAppService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(WhatsAppService::class, fn () => new WhatsAppService());
    }

    public function boot()
    {
        Paginator::useTailwind();

        if (request()->header('X-Forwarded-Proto') === 'https' || request()->isSecure()) {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view) {
            try {
                if (!Schema::hasTable('settings')) {
                    return;
                }

                $waService = app(WhatsAppService::class);

                $storeName = Setting::getValue('store_name', 'Devina_Handmadeflowers');
                $storeTagline = Setting::getValue('store_tagline', 'Butik Bouquet Elegan & Kustomisasi Kartu Ucapan');
                $storeAddress = Setting::getValue('store_address', 'Jln D.I Panjaitan, Desa Babakan Losari Lot, Kec. Pabedilan, Kab. Cirebon');
                $storeHours = Setting::getValue('store_hours', 'Setiap Hari, 08.00 – 22.00 WIB');
                $storeEmail = Setting::getValue('store_email', 'hello@devinahandmadeflowers.id');
                $storeMapsUrl = Setting::getValue('store_maps_url', 'https://maps.app.goo.gl/XEetHd4w4oLbb6eh7?g_st=a');
                $storeInstagramUrl = Setting::getValue('store_instagram_url', 'https://www.instagram.com/devina_handmadeflowers?avpt=MTE2YmdhY3pqengwbw==');
                $storeFacebookName = Setting::getValue('store_facebook_name', 'Dede Epiiyana III');
                $storeWaNumber = Setting::getValue('wa_store_phone', '6281224249843');
                $storeWaDisplay = str_starts_with($storeWaNumber, '62') ? '0' . substr($storeWaNumber, 2) : $storeWaNumber;
                $waDirectUrl = $waService->buildDirectChatUrl();
                $waStatus = $waService->getConnectionStatus();

                $cartCount = 0;
                if (Auth::check()) {
                    $cartCount = (int) CartItem::where('user_id', Auth::id())->sum('quantity');
                } else {
                    $sessionCart = session('guest_cart', []);
                    foreach ($sessionCart as $entry) {
                        $cartCount += (int) ($entry['quantity'] ?? 0);
                    }
                }

                $pendingOrdersCount = 0;
                if (Auth::check() && Auth::user()->isStaff() && Schema::hasTable('orders')) {
                    $pendingOrdersCount = Order::where('status', Order::STATUS_PENDING)
                        ->where('is_archived', false)
                        ->count();
                }

                $navCategories = Schema::hasTable('categories')
                    ? Category::where('is_active', true)->orderBy('sort_order')->get()
                    : collect();

                $view->with([
                    'storeName' => $storeName,
                    'storeTagline' => $storeTagline,
                    'storeAddress' => $storeAddress,
                    'storeHours' => $storeHours,
                    'storeEmail' => $storeEmail,
                    'storeMapsUrl' => $storeMapsUrl,
                    'storeInstagramUrl' => $storeInstagramUrl,
                    'storeFacebookName' => $storeFacebookName,
                    'storeWaDisplay' => $storeWaDisplay,
                    'waDirectUrl' => $waDirectUrl,
                    'waStatus' => $waStatus,
                    'globalCartCount' => $cartCount,
                    'pendingOrdersCount' => $pendingOrdersCount,
                    'navCategories' => $navCategories,
                ]);
            } catch (\Throwable $e) {
                // Safe fallback during migrations/CLI bootstrap
            }
        });
    }
}
