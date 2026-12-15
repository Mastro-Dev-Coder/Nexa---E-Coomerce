<?php

namespace App\Providers;

use App\Models\Category;
use App\Support\Cart;
use App\Support\RelativeUrlGenerator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->extend('url', function ($url, $app) {
            return new RelativeUrlGenerator(
                $app['router']->getRoutes(),
                $app['request'],
                $app['config']['app.asset_url'],
            );
        });
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $view->with([
                'navCategories' => Category::orderBy('sort_order')->get(),
                'cartCount' => app(Cart::class)->count(),
            ]);
        });
    }
}
