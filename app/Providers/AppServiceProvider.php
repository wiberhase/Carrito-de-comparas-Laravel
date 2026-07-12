<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Cart;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('components.app-layout', function ($view) {
            $count = 0;

            if (auth()->check()) {
                $cart = Cart::where('user_id', auth()->id())->first();
                $count = $cart ? $cart->items()->sum('quantity') : 0;
            }

            $view->with('cartCount', $count);
        });
    }
}