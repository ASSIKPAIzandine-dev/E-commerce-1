<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Order;
use App\Services\CartService;
use App\Support\Settings;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        View::composer('*', function ($view): void {
            $view->with([
                'storeSettings' => Settings::all(),
                'storeCategories' => rescue(
                    fn () => Category::query()->active()->withCount('products')->orderBy('name')->get(),
                    collect(),
                    false,
                ),
                'cartCount' => $this->app->make(CartService::class)->count(),
            ]);
        });

        View::composer('components.layouts.admin', function ($view): void {
            $view->with('pendingOrdersCount', rescue(
                fn () => Order::query()->where('status', 'pending')->count(),
                0,
                false,
            ));
        });
    }
}
