<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\Speciality;
use App\Services\AccessMatrixService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AccessMatrixController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Centro Maestro de Roles, Permisos, Módulos, Cargos, Especialidades y Simulador por Rol.
     */
    public function index(Request $request)
    {
        $profiles = AccessMatrixService::effectiveRoleProfiles();
        $modules = AccessMatrixService::MODULES;
        $levels = AccessMatrixService::LEVELS;

        // Agrupar módulos por las 5 áreas corporativas
        $modulesByArea = [];
        foreach ($modules as $mKey => $mMeta) {
            $modulesByArea[$mMeta['area']][$mKey] = $mMeta;
        }

        // Conteo real de usuarios por rol en BD
        $userCountsBySlug = [];
        try {
            $rows = DB::table('roles')
                ->leftJoin('role_user', 'roles.id', '=', 'role_user.role_id')
                ->whereNull('roles.deleted_at')
                ->select('roles.slug', 'roles.name', DB::raw('COUNT(DISTINCT role_user.user_id) as users_count'))
                ->groupBy('roles.id', 'roles.slug', 'roles.name')
                ->get();
            foreach ($rows as $r) {
                $sl = Str::slug((string) ($r->slug ?: $r->name), '-');
                $userCountsBySlug[$sl] = (int) $r->users_count;
            }
        } catch (\Throwable $e) {
        }

        // Cargos y Especialidades actuales con su rol coherente asociado
        $positions = collect();
        $positionRoles = [];
        try {
            Position::ensureSchemaReady();
            $positions = Position::withCount('users')->orderBy('area')->orderBy('name')->get();
            foreach ($positions as $pos) {
                $positionRoles[$pos->id] = AccessMatrixService::suggestRoleForPosition($pos);
            }
        } catch (\Throwable $e) {
        }

        $specialities = collect();
        $specialityRoles = [];
        try {
            Speciality::ensureSchemaReady();
            $specialities = Speciality::withCount('users')->orderBy('name')->get();
            foreach ($specialities as $sp) {
                $specialityRoles[$sp->id] = AccessMatrixService::suggestRoleForSpeciality($sp);
            }
        } catch (\Throwable $e) {
        }

        // Roles activos en BD vs permisos totales
        $dbRolesCount = 0;
        $dbPermsCount = 0;
        try {
            $dbRolesCount = Role::count();
            $dbPermsCount = Permission::count();
        } catch (\Throwable $e) {
        }

        return view('theme.backoffice.pages.sistemas.access-matrix', [
            'profiles' => $profiles,
            'modules' => $modules,
            'modulesByArea' => $modulesByArea,
            'levels' => $levels,
            'userCountsBySlug' => $userCountsBySlug,
            'positions' => $positions,
            'positionRoles' => $positionRoles,
            'specialities' => $specialities,
            'specialityRoles' => $specialityRoles,
            'dbRolesCount' => $dbRolesCount,
            'dbPermsCount' => $dbPermsCount,
            'activeTab' => $request->get('tab', 'simulator'),
            'activePreview' => AccessMatrixService::activePreviewRole(),
        ]);
    }

    /**
     * Guarda cambios personalizados en la matriz Roles × Módulos.
     */
    public function saveMatrix(Request $request)
    {
        $matrix = $request->input('matrix', []);
        if (!is_array($matrix)) {
            $matrix = [];
        }

        $cfg = AccessMatrixService::loadConfig();
        $cleanMatrix = [];

        foreach ($matrix as $rSlug => $mods) {
            $rSlug = Str::slug((string) $rSlug, '-');
            if ($rSlug === '' || in_array($rSlug, AccessMatrixService::SUPER_ADMIN_SLUGS, true)) {
                continue;
            }
            if (!is_array($mods)) continue;
            $cleanMatrix[$rSlug] = [];
            foreach (array_keys(AccessMatrixService::MODULES) as $mk) {
                if (!empty(AccessMatrixService::MODULES[$mk]['always_allowed'])) {
                    $cleanMatrix[$rSlug][$mk] = 'manage';
                    continue;
                }
                $lvl = (string) ($mods[$mk] ?? 'none');
                if (isset(AccessMatrixService::LEVELS[$lvl]) && $lvl !== 'none') {
                    $cleanMatrix[$rSlug][$mk] = $lvl;
                }
            }
        }

        $cfg['role_modules'] = $cleanMatrix;
        AccessMatrixService::saveConfig($cfg);

        return redirect()
            ->route('backoffice.sistemas.access_matrix', ['tab' => 'matrix'])
            ->with('success', 'Matriz de accesos Roles × Módulos guardada y aplicada inmediatamente en toda la plataforma.');
    }

    /**
     * Guarda asociaciones coherentes de Cargos y Especialidades ↔ Roles recomendados.
     */
    public function saveAssociations(Request $request)
    {
        $cfg = AccessMatrixService::loadConfig();

        $posRoles = $request->input('position_roles', []);
        if (is_array($posRoles)) {
            foreach ($posRoles as $posId => $rSlug) {
                $cleanSlug = Str::slug((string) $rSlug, '-');
                if ($cleanSlug !== '') {
                    $cfg['position_roles'][(int) $posId] = $cleanSlug;
                }
            }
        }

        $spRoles = $request->input('speciality_roles', []);
        if (is_array($spRoles)) {
            foreach ($spRoles as $spId => $rSlug) {
                $cleanSlug = Str::slug((string) $rSlug, '-');
                if ($cleanSlug !== '') {
                    $cfg['speciality_roles'][(int) $spId] = $cleanSlug;
                }
            }
        }

        AccessMatrixService::saveConfig($cfg);

        return redirect()
            ->route('backoffice.sistemas.access_matrix', ['tab' => 'associations'])
            ->with('success', 'Asociaciones coherentes de Cargos y Especialidades con sus Roles guardadas correctamente.');
    }

    /**
     * Sincroniza en base de datos los roles corporativos faltantes (Gerente, Contador, Abogado, Admin P.H., Marketing, Sistemas)
     * y los permisos coherentes por módulo.
     */
    public function syncCatalog(Request $request)
    {
        $res = AccessMatrixService::syncDatabaseCatalog();

        return redirect()
            ->route('backoffice.sistemas.access_matrix', ['tab' => $request->input('tab', 'simulator')])
            ->with('success', 'Sincronización BD completada: ' . $res['roles_created'] . ' rol(es) creados, ' . $res['permissions_created'] . ' permiso(s) de módulo creados, ' . $res['positions_mapped'] . ' cargos y ' . $res['specialities_mapped'] . ' especialidades mapeadas.');
    }

    /**
     * Restaura la matriz recomendada de fábrica (sin borrar datos en BD).
     */
    public function resetMatrix()
    {
        AccessMatrixService::resetConfig();

        return redirect()
            ->route('backoffice.sistemas.access_matrix', ['tab' => 'matrix'])
            ->with('success', 'Matriz restaurada a los perfiles recomendados para la plataforma inmobiliaria.');
    }

    /**
     * Activa el Modo Prueba de Rol para el Administrador/Gerente real sin cerrar sesión.
     */
    public function startPreview(Request $request, ?string $roleSlug = null)
    {
        $user = $request->user();
        if (!AccessMatrixService::realUserIsSuperAdmin($user)) {
            abort(403, 'Solo Administrador o Gerente puede probar el acceso como otros roles.');
        }

        $slug = Str::slug((string) ($roleSlug ?: $request->input('role_slug', '')), '-');
        if ($slug === '' || in_array($slug, ['__stop__', 'real', 'salir'], true)) {
            return $this->stopPreview($request);
        }

        session([AccessMatrixService::SESSION_PREVIEW_KEY => $slug]);

        $meta = AccessMatrixService::activePreviewMeta($user);
        $name = $meta['name'] ?? ucfirst($slug);

        return redirect()
            ->route('backoffice.administracion.show')
            ->with('success', 'Modo Prueba activado: ahora estás navegando la plataforma exactamente como el rol "' . $name . '".');
    }

    /**
     * Finaliza el Modo Prueba y devuelve al Administrador/Gerente su acceso real completo.
     */
    public function stopPreview(Request $request)
    {
        session()->forget(AccessMatrixService::SESSION_PREVIEW_KEY);

        return redirect()
            ->route('backoffice.sistemas.access_matrix')
            ->with('success', 'Saliste del Modo Prueba. Has regresado a tu sesión real de Administrador / Gerente.');
    }
}
