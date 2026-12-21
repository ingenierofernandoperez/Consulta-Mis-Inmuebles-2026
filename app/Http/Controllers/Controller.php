<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Respaldo universal para rutas backoffice.*.generate (botón "Pdf" del menú Acciones).
     * Evita Error 500 en módulos que usan la exportación PDF corporativa integrada de DataTables.
     */
    public function generate()
    {
        $name = optional(request()->route())->getName();
        if ($name && substr($name, -9) === '.generate') {
            $indexRoute = substr($name, 0, -9) . '.index';
            if (\Illuminate\Support\Facades\Route::has($indexRoute)) {
                return redirect()->route($indexRoute, ['auto_pdf' => 1]);
            }
        }
        return back();
    }

    /**
     * Respaldo dinámico vía __call para rutas backoffice.*.print sin romper firmas de controladores hijos.
     */
    public function __call($method, $parameters)
    {
        if ($method === 'print') {
            $name = optional(request()->route())->getName();
            if ($name && substr($name, -6) === '.print') {
                $indexRoute = substr($name, 0, -6) . '.index';
                if (\Illuminate\Support\Facades\Route::has($indexRoute)) {
                    return redirect()->route($indexRoute, ['auto_print' => 1]);
                }
            }
            return back();
        }

        return parent::__call($method, $parameters);
    }
}
