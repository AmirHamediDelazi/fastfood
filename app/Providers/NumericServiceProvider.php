<?php

namespace App\Providers;

use App\Helpers\NumberHelper;
use Illuminate\Support\ServiceProvider;

class NumericServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        require_once app_path() . '/Helpers/NumberHelper.php';
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
