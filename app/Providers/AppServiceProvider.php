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
use App\Models\Service;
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
use Illuminate\Support\Facades\Validator;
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

        // Rastreador automático 360° de actividad de usuarios en todos los módulos
        \App\Services\UserActivityTracker::registerListeners();

        // Validador global de imágenes (soporta JPG, PNG, WEBP, GIF, SVG, HEIC, AVIF, TIFF y RAW .DNG)
        Validator::extend('cmi_image', function ($attribute, $value, $parameters, $validator) {
            return \App\Support\ImageUploadHelper::isValidUploadedFile($value, $parameters ?: []);
        }, 'El archivo debe ser una imagen válida (JPG, PNG, WEBP, GIF, SVG, HEIC, AVIF o DNG).');

        Validator::extend('cmi_image_or_doc', function ($attribute, $value, $parameters, $validator) {
            $extras = !empty($parameters) ? $parameters : ['pdf', 'doc', 'docx'];
            return \App\Support\ImageUploadHelper::isValidUploadedFile($value, $extras);
        }, 'El archivo debe ser una imagen (incluyendo DNG) o documento permitido.');

        View::composer([
            'theme.frontoffice.layouts.includes.header',
            'theme.frontoffice.layouts.includes.navbar',
            'theme.frontoffice.layouts.includes.navbar-header',
            'theme.frontoffice.layouts.includes.contact',
            'theme.frontoffice.layouts.includes.actions',
        ], function ($view) {
            if (!app()->bound('cmi.nav_shared')) {
                try {
                    Service::ensureSchemaReady();
                    \App\Services\ServiceLegalCatalogService::ensureBuiltinServicesExist();
                    $navServices = Service::with('type_service')
                        ->where('active', 'Si')
                        ->orderBy('name', 'ASC')
                        ->get();
                } catch (\Throwable $e) {
                    try {
                        $navServices = Service::where('active', 'Si')->orderBy('name', 'ASC')->get();
                    } catch (\Throwable $e2) {
                        $navServices = collect();
                    }
                }

                try {
                    $navCmi = Agency::where('active', 'Si')->orWhere('id', 1)->first();
                } catch (\Throwable $e) {
                    $navCmi = null;
                }

                $navCounts = [
                    'all' => 0,
                    'sale' => 0,
                    'rent' => 0,
                    'services' => $navServices->count(),
                ];
                try {
                    $navCounts['all'] = Property::where('active', 'Si')->count();
                    $navCounts['sale'] = Property::where('active', 'Si')->forSale()->count();
                    $navCounts['rent'] = Property::where('active', 'Si')->forRent()->count();
                } catch (\Throwable $e) {
                    // Fallback seguro si faltan tablas en entornos mínimos
                }

                app()->instance('cmi.nav_shared', [
                    'navServices' => $navServices,
                    'navCmi' => $navCmi,
                    'navCounts' => $navCounts,
                ]);
            }

            $shared = app('cmi.nav_shared');
            $view->with('navServices', $shared['navServices'])
                 ->with('navCmi', $shared['navCmi'])
                 ->with('navCounts', $shared['navCounts']);

            $data = $view->getData();
            if (empty($data['cmi']) && $shared['navCmi']) {
                $view->with('cmi', $shared['navCmi']);
            }
            if (!array_key_exists('services', $data)) {
                $view->with('services', $shared['navServices']);
            }
        });
    }
}
