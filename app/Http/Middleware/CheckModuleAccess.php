<?php

namespace App\Http\Middleware;

use App\Services\AccessMatrixService;
use Closure;
use Illuminate\Http\Request;

class CheckModuleAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) {
            return $next($request);
        }

        $route = $request->route();
        $routeName = $route ? $route->getName() : null;
        if (!$routeName || strpos($routeName, 'backoffice.') !== 0) {
            return $next($request);
        }

        // Permitir siempre al Administrador/Gerente real activar, cambiar o salir del Modo Prueba de Rol
        if (strpos($routeName, 'backoffice.sistemas.access_matrix.preview') === 0) {
            if (!AccessMatrixService::realUserIsSuperAdmin($user)) {
                abort(403, 'Solo Administrador o Gerente puede utilizar el simulador de acceso por rol.');
            }
            return $next($request);
        }

        $moduleKey = AccessMatrixService::resolveModuleForRoute($routeName);
        if (!$moduleKey) {
            return $next($request);
        }

        $action = $this->resolveAction($request, $routeName);
        if (!AccessMatrixService::canPerformAction($user, $moduleKey, $action)) {
            $mLabel = AccessMatrixService::MODULES[$moduleKey]['label'] ?? $moduleKey;
            $rolesList = implode(', ', AccessMatrixService::effectiveRoleSlugs($user)) ?: 'sin rol';
            $actionLabels = [
                'view' => 'consultar',
                'create' => 'crear registros en',
                'edit' => 'modificar registros en',
                'delete' => 'eliminar registros en',
            ];
            $actText = $actionLabels[$action] ?? 'acceder a';
            abort(403, 'El rol activo (' . $rolesList . ') no tiene permiso para ' . $actText . ' el módulo "' . $mLabel . '".');
        }

        return $next($request);
    }

    protected function resolveAction(Request $request, string $routeName): string
    {
        $method = strtoupper($request->getMethod());

        // Endpoints AJAX de solo consulta/simulación
        $readOnlySuffixes = ['.compile_ajax', '.preview_compile', '.simulator.calc', '.columns', '.catalog_json', '.property_owners', '.discover', '.states', '.cities', '.neighborhoods'];
        foreach ($readOnlySuffixes as $suf) {
            if (substr($routeName, -strlen($suf)) === $suf) {
                return 'view';
            }
        }

        if ($method === 'DELETE' || preg_match('/\.(destroy|forcedelete|delete)$/', $routeName)) {
            return 'delete';
        }
        if ($method === 'PUT' || $method === 'PATCH' || preg_match('/\.(edit|update|restore|restore_ajax|toggle|status|update_status|anular|void)$/', $routeName)) {
            return 'edit';
        }
        if ($method === 'POST' || preg_match('/\.(create|store)$/', $routeName)) {
            return 'create';
        }
        return 'view';
    }
}
