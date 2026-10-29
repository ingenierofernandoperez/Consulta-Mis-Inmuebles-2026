<?php

namespace App\Providers;
use App\Models\Agency;
use App\Models\Category;
use App\Models\Property;
use App\Models\Speciality;
use App\Models\Status;
use App\Models\User;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function($view)
        {
            $view
            ->with('agencies', Agency::all())
            ->with('categories', Category::all())
            ->with('properties', Property::select(
                'properties.id',
                'properties.code AS code',
                'properties.main_photo',
                'properties.sale_price',
                'properties.title',
                'status.name AS statusName',
                'status.slug AS status',
                'categories.name AS categoryName',
                'categories.slug AS category',
                'zones.name AS zoneName',
                'zones.slug AS zone',
                'conditions.name AS conditionName',
                'conditions.slug AS condition',
                'stratums.name AS stratum',
                'properties.exclusive',
                'properties.featured',
                'users.fullname AS agent',
                'properties.antiquity',
                'countries.country_name AS countryName',
                'countries.country_slug AS country',
                'states.state_name AS stateName',
                'states.state_slug AS state',
                'cities.city_name AS cityName',
                'cities.city_slug AS city',
                'neighborhoods.neighborhood_name AS neighborhoodName',
                'neighborhoods.neighborhood_slug AS neighborhood',
                'properties.active'
            )
            ->join('status', 'properties.status_id', '=', 'status.id')
            ->join('categories', 'properties.category_id', '=', 'categories.id')
            ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
            ->join('zones', 'properties.zone_id', '=', 'zones.id')
            ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
            ->join('users', 'properties.agent_id', '=', 'users.id')
            ->join('countries', 'properties.country_code', '=', 'countries.country_code')
            ->join('states', 'properties.state_code', '=', 'states.state_code')
            ->join('cities', 'properties.city_code', '=', 'cities.city_code')
            ->join('neighborhoods', 'properties.neighborhood_id', '=', 'neighborhoods.id')
            ->get())
            ->with('status', Status::all())
            ->with('specialities', Speciality::all())
            ->with('users', User::all());
        });
    }
}
