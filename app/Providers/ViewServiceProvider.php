<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\GeneralSetting;
use Auth;
use DB;
use Illuminate\Support\ServiceProvider;
use View;

class ViewServiceProvider extends ServiceProvider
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
        View::composer('*', function ($view) {
            $categories = Category::orderBy('order')->get();
            $generalSettings = GeneralSetting::first();

            $cartProductsCount = 0;
            $cartTotal = 0;
            $favorites = [];
            $favoritesCount = 0;
            if (Auth::check()) {
                $cartProductsCount = Cart::where('user_id', Auth::id())->count();

                $cartTotal = Cart::join('products', 'carts.product_id', '=', 'products.id')
                    ->where('carts.user_id', Auth::id())
                    ->sum(DB::raw('products.new_price * carts.quantity'));

                $favorites = Favorite::where('user_id', Auth::id())
                    ->pluck('product_id')
                    ->toArray();

                $favoritesCount = Favorite::where('user_id', Auth::id())->count();
            }

            $view->with([
                'categories' => $categories,
                'cartProductsCount' => $cartProductsCount,
                'cartTotal' => (int) $cartTotal,
                'favorites' => $favorites,
                'favoritesCount' => $favoritesCount,
                'generalSettings' => $generalSettings,
            ]);
        });
    }
}
