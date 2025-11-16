<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\Extension\DebugExtension;

class TwigServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('twig', function ($app) {
            $loader = new FilesystemLoader(resource_path('views/twig'));
            $twig = new Environment($loader, [
                'cache' => storage_path('framework/views/twig'),
                'debug' => config('app.debug', false),
                'auto_reload' => true,
            ]);

            if (config('app.debug', false)) {
                $twig->addExtension(new DebugExtension());
            }

            $twig->addFunction(new \Twig\TwigFunction('csrf_token', function() {
                return csrf_token();
            }));

            $twig->addFunction(new \Twig\TwigFunction('route', function($name, $params = []) {
                return route($name, $params);
            }));

            $twig->addFunction(new \Twig\TwigFunction('asset', function($path) {
                return asset($path);
            }));

            $logoPath = null;
            if (file_exists(public_path('images/logo.png'))) {
                $logoPath = asset('images/logo.png');
            } elseif (file_exists(public_path('images/logo.jpg'))) {
                $logoPath = asset('images/logo.jpg');
            } elseif (file_exists(public_path('images/logo.svg'))) {
                $logoPath = asset('images/logo.svg');
            }
            $twig->addGlobal('logoPath', $logoPath);

            return $twig;
        });
    }

    public function boot(): void
    {
    }
}

