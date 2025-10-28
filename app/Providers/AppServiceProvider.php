<?php

namespace App\Providers;

use App\Http\View\Composers\FooterViewComposer;
use App\Http\View\Composers\MenuViewComposer;
use App\Http\View\Composers\OtherVacanciesComposer;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }


    public function boot()
    {
        View::composer(['frontend.header', 'frontend.menu', 'frontend.includes.footer'], function ($view) {
            static $tabIndex = 1;
            $view->with('tabIndex', $tabIndex);
        });
        View::composer('*', MenuViewComposer::class);
        View::composer('*', FooterViewComposer::class);
        Paginator::useBootstrap();
    }
}
