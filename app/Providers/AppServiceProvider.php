<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Gunakan custom pagination view untuk tampilan admin LAkost
        Paginator::defaultView('vendor.pagination.lakost');
    }
}
