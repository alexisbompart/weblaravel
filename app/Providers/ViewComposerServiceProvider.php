<?php

namespace App\Providers;


use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
        $_categories = Category::orderBy('name')->get(['slug', 'name']);

        View::composer(['layouts.partials.navbar', 'layouts.partials.footer'], function ($view) use ($_categories) {
            $view->with('_categories', $_categories);
        });
    }
}
