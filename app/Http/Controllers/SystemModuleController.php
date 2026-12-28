<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\SysAsset;
use App\Models\SysAuditLog;
use App\Models\SysSetting;
use App\Models\SysTicket;
use App\Models\User;
use App\Services\ColombiaLegalParamsService;
use App\Services\SystemModuleService;
use App\Support\BarcodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SystemModuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function authorizeSystems(): void
    {
        $user = auth()->user();
        if (!$user || !$user->has_role(config('app.administrador_role'))) {
            abort(403, 'Acceso exclusivo para Administradores de Sistemas.');
        }
        SystemModuleService::ensureSchemaReady();
    }

    /**
     * Panel Central de Sistemas, Infraestructura, Base de Datos y Mantenimiento.
     */
    public function index()
    {
        $this->authorizeSystems();

        $health = SystemModuleService::collectSystemHealth();
        $assetsCount = SysAsset::count();
        $assetsExpiring = SysAsset::whereNotNull('renewal_date')
            ->where('renewal_date', '<=', Carbon::now()->addDays(45))
            ->where('status', '!=', 'baja')
            ->count();
        $openTickets = SysTicket::whereNotIn('status', ['resuelto', 'cerrado'])->count();
        $recentLogs = SysAuditLog::orderByDesc('id')->limit(12)->get();

        return view('theme.backoffice.pages.sistemas.index', [
            'health' => $health,
            'assetsCount' => $assetsCount,
            'assetsExpiring' => $assetsExpiring,
            'openTickets' => $openTickets,
            'recentLogs' => $recentLogs,
        ]);
    }

    /**
     * Consola de acciones seguras de mantenimiento en 1 clic.
     */
    public function maintenanceAction(Request $request)
    {
        $this->authorizeSystems();
        $action = (string) $request->input('action');

        try {
            switch ($action) {
                case 'clear_all_cache':
                    Artisan::call('optimize:clear');
                    Artisan::call('cache:clear');
                    Artisan::call('view:clear');
                    Artisan::call('route:clear');
                    SystemModuleService::clearSettingsCache();
                    SystemModuleService::log('sistemas', 'limpiar_cache', 'Limpieza integral de caché, vistas y rutas ejecutada');
                    alert()->success('Caché Limpiado', 'Se depuraron caché de aplicación, vistas compiladas, rutas y configuración.');
                    break;

                case 'regenerate_barcodes':
                    $stats = BarcodeService::regenerateAll();
                    $msg = sprintf(
                        'Usuarios: %d · Inmuebles: %d · Enseres: %d · Servicios: %d · Inventarios: %d · Agencias: %d',
                        $stats['users'], $stats['properties'], $stats['products'], $stats['services'], $stats['inventories'], $stats['agencies']
                    );
                    SystemModuleService::log('sistemas', 'regenerar_barcodes', 'Regeneración masiva Code 128: ' . $msg);
                    alert()->success('Códigos de Barras Regenerados', $msg);
                    break;

                case 'clear_log':
                    $logFile = storage_path('logs/laravel.log');
                    if (is_file($logFile) && is_writable($logFile)) {
                        @file_put_contents($logFile, '[' . now()->format('Y-m-d H:i:s') . "] production.INFO: Log depurado desde Módulo de Sistemas por " . (auth()->user()->fullname ?? 'Admin') . PHP_EOL);
                    }
                    SystemModuleService::log('sistemas', 'depurar_laravel_log', 'Archivo storage/logs/laravel.log rotado/limpiado', 'warning');
                    alert()->success('Log Depurado', 'El archivo laravel.log fue rotado y limpiado con éxito.');
                    break;

                case 'export_snapshot':
                    $health = SystemModuleService::collectSystemHealth();
                    $payload = [
                        'generated_at' => now()->toIso8601String(),
                        'generated_by' => auth()->user()->fullname ?? 'Admin',
                        'health' => $health,
                        'settings' => SysSetting::orderBy('setting_group')->get()->toArray(),
                        'assets' => SysAsset::orderBy('code')->get()->toArray(),
                        'open_tickets' => SysTicket::whereNotIn('status', ['cerrado'])->get()->toArray(),
                    ];
                    SystemModuleService::log('sistemas', 'exportar_snapshot', 'Instantánea técnica JSON de infraestructura y parámetros descargada');
                    return response()->json($payload, 200, [
                        'Content-Disposition' => 'attachment; filename="cmi-snapshot-sistemas-' . date('Ymd-His') . '.json"',
                    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

                default:
                    alert()->warning('Acción desconocida', 'No se reconoció la tarea de mantenimiento solicitada.');
            }
        } catch (\Throwable $e) {
            SystemModuleService::log('sistemas', 'error_mantenimiento', $e->getMessage(), 'error');
            alert()->error('Error de Mantenimiento', $e->getMessage());
        }

        return redirect()->route('backoffice.sistemas.index');
    }

    // =========================================================================
    // 1. INVENTARIO DE ACTIVOS TI, LICENCIAS, DOMINIOS Y SSL (CMDB)
    // =========================================================================

    public function assets()
    {
        $this->authorizeSystems();
        return view('theme.backoffice.pages.sistemas.assets', [
            'assets' => SysAsset::with('assignedUser')->orderByDesc('id')->get(),
            'users' => User::where('active', 'Si')->orderBy('fullname')->get(),
        ]);
    }

    public function storeAsset(Request $request)
    {
        $this->authorizeSystems();
        $data = $request->validate([
            'asset_type' => 'required|string|max:40',
            'name' => 'required|string|max:180',
            'brand_model' => 'nullable|string|max:160',
            'serial_or_key' => 'nullable|string|max:180',
            'assigned_user_id' => 'nullable|integer',
            'provider_name' => 'nullable|string|max:160',
            'purchase_date' => 'nullable|date',
            'renewal_date' => 'nullable|date',
            'annual_cost' => 'nullable|numeric|min:0',
            'status' => 'required|in:activo,mantenimiento,por_vencer,baja',
            'notes' => 'nullable|string',
        ]);

        $asset = SysAsset::create(array_merge($data, [
            'code' => SysAsset::generateCode(),
            'annual_cost' => (float) ($data['annual_cost'] ?? 0),
            'created_by' => auth()->id(),
        ]));

        $savedBc = BarcodeService::savePngFile($asset->code, 'images/sistemas/barcodes', 'barcode-' . strtolower($asset->code) . '.png', 2, 52, true);
        if ($savedBc) {
            $asset->barcode = $savedBc;
            $asset->save();
        }

        SystemModuleService::log('sistemas', 'crear_activo_ti', "Activo TI {$asset->code} ({$asset->name}) registrado");
        alert()->success('Activo TI Registrado', "{$asset->code} · {$asset->name} guardado con código de barras Code 128.");
        return redirect()->route('backoffice.sistemas.assets');
    }

    public function destroyAsset($id)
    {
        $this->authorizeSystems();
        $asset = SysAsset::findOrFail($id);
        $code = $asset->code;
        $asset->delete();
        SystemModuleService::log('sistemas', 'eliminar_activo_ti', "Activo TI {$code} dado de baja", 'warning');
        alert()->success('Eliminado', "Activo TI {$code} eliminado.");
        return redirect()->route('backoffice.sistemas.assets');
    }

    // =========================================================================
    // 2. MESA DE AYUDA Y TICKETS DE SOPORTE TI
    // =========================================================================

    public function tickets()
    {
        $this->authorizeSystems();
        return view('theme.backoffice.pages.sistemas.tickets', [
            'tickets' => SysTicket::with(['requester', 'assignee'])->orderByDesc('id')->get(),
            'users' => User::where('active', 'Si')->orderBy('fullname')->get(),
        ]);
    }

    public function storeTicket(Request $request)
    {
        $this->authorizeSystems();
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:50',
            'priority' => 'required|in:baja,media,alta,critica',
            'requester_user_id' => 'nullable|integer',
            'assigned_user_id' => 'nullable|integer',
            'sla_hours' => 'nullable|integer|min:1|max:720',
            'description' => 'required|string',
        ]);

        $ticket = SysTicket::create(array_merge($data, [
            'code' => SysTicket::generateCode(),
            'requester_user_id' => $data['requester_user_id'] ?: auth()->id(),
            'status' => 'abierto',
            'sla_hours' => (int) ($data['sla_hours'] ?? 24),
            'created_by' => auth()->id(),
        ]));

        SystemModuleService::log('sistemas', 'crear_ticket', "Ticket TI {$ticket->code} ({$ticket->priority}): {$ticket->title}");
        alert()->success('Ticket Creado', "Caso {$ticket->code} registrado en la Mesa de Ayuda TI.");
        return redirect()->route('backoffice.sistemas.tickets');
    }

    public function updateTicket(Request $request, $id)
    {
        $this->authorizeSystems();
        $ticket = SysTicket::findOrFail($id);
        $ticket->status = $request->input('status', $ticket->status);
        $ticket->resolution_notes = $request->input('resolution_notes', $ticket->resolution_notes);
        if (in_array($ticket->status, ['resuelto', 'cerrado'], true) && !$ticket->resolved_at) {
            $ticket->resolved_at = now();
        }
        $ticket->save();

        SystemModuleService::log('sistemas', 'actualizar_ticket', "Ticket {$ticket->code} actualizado a estado {$ticket->status}");
        alert()->success('Ticket Actualizado', "Caso {$ticket->code} actualizado a {$ticket->status}.");
        return redirect()->route('backoffice.sistemas.tickets');
    }

    // =========================================================================
    // 3. BITÁCORA DE AUDITORÍA Y VISOR DE LARAVEL.LOG
    // =========================================================================

    public function audit(Request $request)
    {
        $this->authorizeSystems();

        $query = SysAuditLog::orderByDesc('id');
        if ($request->filled('module')) {
            $query->where('module', $request->input('module'));
        }
        if ($request->filled('severity')) {
            $query->where('severity', $request->input('severity'));
        }

        return view('theme.backoffice.pages.sistemas.audit', [
            'logs' => $query->limit(250)->get(),
            'laravelLogs' => SystemModuleService::tailLaravelLog(40),
            'selectedModule' => $request->input('module'),
            'selectedSeverity' => $request->input('severity'),
        ]);
    }

    // =========================================================================
    // 4. CENTRO DE PARÁMETROS GLOBALES POR VIGENCIA (COLOMBIA 2020 - 2026+)
    // =========================================================================

    public function settings(Request $request)
    {
        $this->authorizeSystems();
        ColombiaLegalParamsService::seedAllYears(false);

        $availableYears = ColombiaLegalParamsService::availableYears();
        $activeYear = ColombiaLegalParamsService::activeYear();
        $selectedYear = (int) $request->input('year', $activeYear);
        if (!in_array($selectedYear, $availableYears, true)) {
            $selectedYear = in_array($activeYear, $availableYears, true) ? $activeYear : ($availableYears[0] ?? 2026);
        }

        $yearSummary = ColombiaLegalParamsService::forYear($selectedYear);
        $allYearsSummary = ColombiaLegalParamsService::allYearsSummary();
        $yearSettingsByGroup = ColombiaLegalParamsService::settingsForYearGrouped($selectedYear);
        $globalSettingsByGroup = SysSetting::whereIn('setting_group', ['general', 'seguridad'])
            ->orderBy('setting_group')
            ->orderBy('id')
            ->get()
            ->groupBy('setting_group');

        return view('theme.backoffice.pages.sistemas.settings', [
            'availableYears' => $availableYears,
            'activeYear' => $activeYear,
            'selectedYear' => $selectedYear,
            'yearSummary' => $yearSummary,
            'allYearsSummary' => $allYearsSummary,
            'yearSettingsByGroup' => $yearSettingsByGroup,
            'globalSettingsByGroup' => $globalSettingsByGroup,
        ]);
    }

    public function updateSettings(Request $request)
    {
        $this->authorizeSystems();
        $selectedYear = (int) $request->input('fiscal_year', ColombiaLegalParamsService::activeYear());
        $values = (array) $request->input('settings', []);
        $updated = 0;

        foreach ($values as $key => $val) {
            $row = SysSetting::where('setting_key', $key)->first();
            if ($row && (string) $row->setting_value !== (string) $val) {
                $row->setting_value = (string) $val;
                $row->updated_by = auth()->id();
                $row->save();
                $updated++;
            }
        }

        ColombiaLegalParamsService::syncLegacy2026Keys();
        SystemModuleService::clearSettingsCache();

        SystemModuleService::log('sistemas', 'actualizar_parametros', "Se actualizaron {$updated} parámetro(s) globales (vigencia {$selectedYear})");
        alert()->success('Parámetros Actualizados', "Se guardaron {$updated} cambio(s) en la vigencia {$selectedYear} y parámetros globales (aplican de inmediato en Nómina y Contabilidad).");
        return redirect()->route('backoffice.sistemas.settings', ['year' => $selectedYear]);
    }

    public function restoreSettings(Request $request)
    {
        $this->authorizeSystems();
        $scope = (string) $request->input('scope', 'year');
        $year = (int) $request->input('fiscal_year', ColombiaLegalParamsService::activeYear());

        if ($scope === 'all') {
            $count = ColombiaLegalParamsService::seedAllYears(true, null);
            SystemModuleService::log('sistemas', 'restaurar_parametros_todos', "Restauración oficial de todas las vigencias 2020-2026 ({$count} registros)");
            alert()->success('Catálogo Legal 2020–2026 Restaurado', "Se restauraron los {$count} parámetros oficiales de ley colombiana para las vigencias 2020 a 2026.");
        } else {
            $count = ColombiaLegalParamsService::seedAllYears(true, $year);
            SystemModuleService::log('sistemas', 'restaurar_parametros_anio', "Restauración oficial de vigencia {$year} ({$count} registros)");
            alert()->success("Vigencia {$year} Restaurada", "Se restablecieron los {$count} parámetros oficiales de ley colombiana correspondientes al año {$year}.");
        }

        return redirect()->route('backoffice.sistemas.settings', ['year' => $year]);
    }

    public function createYear(Request $request)
    {
        $this->authorizeSystems();
        $data = $request->validate([
            'new_year' => 'required|integer|min:2015|max:2040',
            'copy_from_year' => 'nullable|integer|min:2015|max:2040',
        ]);

        $newYear = (int) $data['new_year'];
        $copyFrom = !empty($data['copy_from_year']) ? (int) $data['copy_from_year'] : null;
        $created = ColombiaLegalParamsService::createCustomYear($newYear, $copyFrom);

        SystemModuleService::log('sistemas', 'crear_vigencia_parametros', "Vigencia {$newYear} creada con {$created} parámetros");
        alert()->success("Vigencia {$newYear} Lista", $created > 0
            ? "Se generaron {$created} parámetros para la vigencia {$newYear}. Ya puedes ajustarlos según los decretos oficiales."
            : "La vigencia {$newYear} ya existía en el sistema.");

        return redirect()->route('backoffice.sistemas.settings', ['year' => $newYear]);
    }

    public function printSettings(Request $request)
    {
        $this->authorizeSystems();
        ColombiaLegalParamsService::seedAllYears(false);

        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $allYearsSummary = ColombiaLegalParamsService::allYearsSummary();
        $selectedYear = $request->filled('year') ? (int) $request->input('year') : null;
        $code = $selectedYear ? ('PAR-COL-' . $selectedYear) : ('PAR-COL-2020-' . max(array_keys($allYearsSummary)));

        return view('theme.backoffice.pages.sistemas.print-settings', [
            'agency' => $agency,
            'allYearsSummary' => $allYearsSummary,
            'selectedYear' => $selectedYear,
            'selectedSummary' => $selectedYear ? ColombiaLegalParamsService::forYear($selectedYear) : null,
            'reportCode' => $code,
            'barcodeUri' => BarcodeService::toDataUri($code, 2, 34, true, 10, 5),
        ]);
    }

    public function printAuditReport()
    {
        $this->authorizeSystems();
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $code = 'AUD-TI-' . date('Ymd');

        return view('theme.backoffice.pages.sistemas.print-report', [
            'agency' => $agency,
            'health' => SystemModuleService::collectSystemHealth(),
            'assets' => SysAsset::with('assignedUser')->orderBy('code')->get(),
            'openTickets' => SysTicket::whereNotIn('status', ['cerrado'])->orderByDesc('id')->get(),
            'recentLogs' => SysAuditLog::orderByDesc('id')->limit(25)->get(),
            'reportCode' => $code,
            'barcodeUri' => BarcodeService::toDataUri($code, 2, 34, true, 10, 5),
        ]);
    }
}
