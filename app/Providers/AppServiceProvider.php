<?php

namespace App\Providers;

use App\Models\Collection;
use App\Models\Product;
use App\Policies\ProductPolicy;
use App\Policies\CollectionPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Collection::class, CollectionPolicy::class);
    }
}
