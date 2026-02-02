<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use App\Models\Cashier\User;
use Laravel\Cashier\Cashier;
use Auth;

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

        Cashier::useCustomerModel(User::class);



        $categories=DB::table('categorie')->get();
        View::share('categories',$categories);

            View::composer('*', function ($view) {
                if (Auth::check()) {
                    $countPaniers = DB::table('paniers')
                        ->where('user_id', Auth::id())
                        ->count();
                } else {
                    $countPaniers = 0;
                }

                $view->with('countPaniers', $countPaniers);
            });
        
            


        


    }
}
