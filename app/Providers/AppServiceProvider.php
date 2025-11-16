<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $logoPath = null;
            if (file_exists(public_path('images/logo.png'))) {
                $logoPath = asset('images/logo.png');
            } elseif (file_exists(public_path('images/logo.jpg'))) {
                $logoPath = asset('images/logo.jpg');
            } elseif (file_exists(public_path('images/logo.svg'))) {
                $logoPath = asset('images/logo.svg');
            }
            $view->with('logoPath', $logoPath);
        });
    }
}
