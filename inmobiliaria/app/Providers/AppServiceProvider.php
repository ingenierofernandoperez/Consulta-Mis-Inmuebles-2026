<?php

namespace App\Providers;
use App\Models\Agency;
use App\Models\Category;
use App\Models\Country;
use App\Models\Glossary;
use App\Models\State;
use App\Models\City;
use App\Models\Gender;
use App\Models\Property;
use App\Models\Speciality;
use App\Models\Status;
use App\Models\TypeAgency;
use App\Models\TypeDocument;
use App\Models\TypePeople;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Config::set('app.locale', 'es_CO');
        date_default_timezone_set('America/Bogota');
        setlocale(LC_TIME, 'es_CO.utf8');
        Carbon::setLocale('es');
        //Carbon::setToStringFormat('d-m-Y H:m:s A');
        //Paginator::useBootstrap();
    }
}
