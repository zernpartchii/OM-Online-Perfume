<?php

namespace App\Providers;

use App\Models\Contact;
use App\Models\Item;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(CartService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.shop.header', function ($view) {
            $view->with('cartCount', app(CartService::class)->count());

            // Search suggestions come from real catalogue data only.
            $suggestions = Item::whereNotNull('brand')->where('brand', '!=', '')->distinct()->orderBy('brand')->limit(4)->pluck('brand')
                ->merge(Item::whereNotNull('fragrance_family')->distinct()->limit(3)->pluck('fragrance_family'))
                ->unique()
                ->values();

            $view->with('searchSuggestions', $suggestions);
        });

        // Admin sidebar badges and notifications — live counts only.
        View::composer('layouts.admin', function ($view) {
            $view->with('adminAlerts', [
                'pendingOrders' => Order::where('status', 'pending')->count(),
                'lowStock' => Item::where('qty', '>', 0)->where('qty', '<=', Item::LOW_STOCK)->count(),
                'outOfStock' => Item::where('qty', '<=', 0)->count(),
                'newMessages' => Contact::where('created_at', '>=', now()->subDays(7))->count(),
            ]);
        });
    }
}
