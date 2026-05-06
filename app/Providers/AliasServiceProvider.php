<?php

namespace App\Providers;

use Darryldecode\Cart\Facades\CartFacade;
use Illuminate\Support\ServiceProvider;

class AliasServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        class_alias(CartFacade::class, 'Cart');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
