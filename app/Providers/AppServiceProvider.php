<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema; // <- add this

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Avoid "Specified key was too long" on older MySQL / MariaDB setups
        Schema::defaultStringLength(191);

        // other boot logic...
    }
}
