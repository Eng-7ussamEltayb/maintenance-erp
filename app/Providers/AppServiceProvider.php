<?php

namespace App\Providers;


use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Customer;
use App\Models\Site;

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
        // هذا الكود يجعل هذه المتغيرات متاحة وحقيقية في "جميع صفحات النظام"
        View::composer('*', function ($view) {
            $view->with('global_customers_count', Customer::count());
            $view->with('global_sites_count', Site::count());
        });
    }
}

