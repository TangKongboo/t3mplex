<?php

namespace App\Providers;
use App\Models\Solution;
use App\Models\Service;
use Illuminate\Support\Facades\View;

use Illuminate\Support\ServiceProvider;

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
            View::composer('partials.navbar', function ($view) {
                $view->with([
                    'navSolutions' => Solution::where('is_active', true)->orderBy('title')->take(8)->get(),
                    'navServices'  => Service::where('is_active', true)->orderBy('title')->take(8)->get(),
                ]);
            });
        }
}
