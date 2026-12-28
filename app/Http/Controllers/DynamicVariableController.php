<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\CashReceipt;
use App\Models\DynamicVariable;
use App\Models\HrContract;
use App\Models\LegalContract;
use App\Models\Property;
use App\Models\Service;
use App\Models\User;
use App\Services\ColombiaLegalParamsService;
use App\Services\DynamicVariableService;
use App\Services\SystemModuleService;
use App\Support\BarcodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DynamicVariableController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function authorizeManage(): void
    {
        $user = auth()->user();
        $allowed = $user && (
            $user->has_role(config('app.administrador_role')) ||
            $user->has_role(config('app.secretario_role'))
        );
        if (!$allowed) {
            abort(403, 'Acceso reservado para Administración y Sistemas.');
        }
        DynamicVariableService::ensureSchemaReady();
    }

    /**
     * Centro Maestro de Variables Dinámicas Multi-Módulo + Compilador Universal.
     */
    public function index(Request $request)
    {
        $this->authorizeManage();

        $moduleFilter = (string) $request->input('module', 'all');
        $search = trim((string) $request->input('q', ''));
        $tab = (string) $request->input('tab', 'catalog');

        $query = DynamicVariable::orderBy('sort_order')->orderBy('id');
        if ($moduleFilter !== '' && $moduleFilter !== 'all') {
            $query->where('module_key', $moduleFilter);
        }
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('var_key', 'like', $like)
                    ->orWhere('label', 'like', $like)
                    ->orWhere('group_name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('source_table', 'like', $like)
                    ->orWhere('source_column', 'like', $like);
            });
        }

        $variables = $query->get();
        $totalActive = DynamicVariable::where('active', 'Si')->count();
        $totalCustom = DynamicVariable::where('is_system', false)->count();
        $countsByModule = DynamicVariable::selectRaw('module_key, COUNT(*) as total')
            ->groupBy('module_key')
            ->pluck('total', 'module_key')
            ->all();

        $safeList = function (callable $fn) {
            try {
                return $fn();
            } catch (\Throwable $e) {
                return collect();
            }
        };

        // Registros reales ligeros para probar el Compilador Universal Multi-Módulo
        $agencies = $safeList(fn () => Agency::orderBy('name')->limit(20)->get(['id', 'name', 'nit']));
        $properties = $safeList(fn () => Property::orderByDesc('id')->limit(60)->get(['id', 'code', 'title', 'address']));
        $users = $safeList(fn () => User::where('active', 'Si')->orderBy('fullname')->limit(80)->get(['id', 'fullname', 'document']));
        $contracts = $safeList(fn () => Schema::hasTable('legal_contracts') ? LegalContract::orderByDesc('id')->limit(40)->get(['id', 'code', 'title', 'contract_type']) : collect());
        $hrContracts = $safeList(fn () => Schema::hasTable('hr_contracts') ? HrContract::orderByDesc('id')->limit(40)->get(['id', 'code', 'employee_name', 'position_title']) : collect());
        $receipts = $safeList(fn () => Schema::hasTable('cash_receipts') ? CashReceipt::orderByDesc('id')->limit(40)->get(['id', 'code']) : collect());
        $services = $safeList(fn () => Schema::hasTable('services') ? Service::orderBy('name')->limit(40)->get(['id', 'name']) : collect());

        return view('theme.backoffice.pages.sistemas.variables', [
            'variables' => $variables,
            'groupedVariables' => DynamicVariableService::groupedForModule(null),
            'modulesMeta' => DynamicVariableService::MODULES,
            'valueTypes' => DynamicVariableService::VALUE_TYPES,
            'sourceTables' => DynamicVariableService::SOURCE_TABLES,
            'moduleFilter' => $moduleFilter,
            'search' => $search,
            'tab' => $tab,
            'totalActive' => $totalActive,
            'totalCustom' => $totalCustom,
            'countsByModule' => $countsByModule,
            'availableYears' => ColombiaLegalParamsService::availableYears(),
            'activeYear' => ColombiaLegalParamsService::activeYear(),
            'agencies' => $agencies,
            'properties' => $properties,
            'users' => $users,
            'contracts' => $contracts,
            'hrContracts' => $hrContracts,
            'receipts' => $receipts,
            'services' => $services,
        ]);
    }

    /**
     * Crea una nueva variable dinámica (soporta formulario estándar y AJAX desde cualquier editor).
     */
    public function store(Request $request)
    {
        $this->authorizeManage();

        $rawKey = strtolower(trim((string) $request->input('var_key', '')));
        $cleanKey = preg_replace('/[^a-z0-9_.\-]/', '_', $rawKey);
        $cleanKey = trim((string) $cleanKey, '._-');
        $request->merge(['var_key' => $cleanKey]);

        $data = $request->validate([
            'var_key' => 'required|string|max:120|regex:/^[a-z0-9_.\-]+$/',
            'label' => 'required|string|max:180',
            'module_key' => 'required|string|max:50',
            'group_name' => 'nullable|string|max:120',
            'source_table' => 'nullable|string|max:80',
            'source_column' => 'nullable|string|max:120',
            'value_type' => 'required|string|max:30',
            'default_value' => 'nullable|string',
            'applicable_modules' => 'nullable',
            'description' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:1|max:9999',
        ]);

        $applicable = $request->input('applicable_modules');
        if (empty($applicable)) {
            $applicable = ['todos'];
        } elseif (is_string($applicable)) {
            $applicable = array_values(array_filter(array_map('trim', explode(',', $applicable))));
        }
        if (in_array('todos', (array) $applicable, true)) {
            $applicable = ['todos'];
        }

        $groupName = trim((string) ($data['group_name'] ?? ''));
        if ($groupName === '') {
            $groupName = DynamicVariableService::MODULES[$data['module_key']]['label'] ?? 'Variables Personalizadas';
        }

        $existing = DynamicVariable::withTrashed()->where('var_key', $data['var_key'])->first();
        if ($existing && !$existing->trashed()) {
            $msg = "La variable {{{$data['var_key']}}} ya existe en el catálogo.";
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 422);
            }
            alert()->warning('Variable Duplicada', $msg);
            return redirect()->back()->withInput();
        }

        $payload = [
            'var_key' => $data['var_key'],
            'label' => trim($data['label']),
            'module_key' => $data['module_key'],
            'group_name' => $groupName,
            'source_table' => $data['source_table'] ?: null,
            'source_column' => $data['source_column'] ?: null,
            'value_type' => $data['value_type'],
            'default_value' => $data['default_value'] ?? '',
            'applicable_modules' => json_encode(array_values((array) $applicable), JSON_UNESCAPED_UNICODE),
            'description' => $data['description'] ?? null,
            'is_system' => false,
            'active' => 'Si',
            'sort_order' => (int) ($data['sort_order'] ?? 300),
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ];

        if ($existing && $existing->trashed()) {
            $existing->restore();
            $existing->fill($payload);
            $existing->save();
            $var = $existing;
        } else {
            $var = DynamicVariable::create($payload);
        }

        SystemModuleService::log('sistemas', 'crear_variable_dinamica', "Variable dinámica {{{$var->var_key}}} ({$var->label}) creada para {$var->group_name}");

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Variable creada y disponible en todos los editores.',
                'variable' => [
                    'id' => $var->id,
                    'key' => $var->var_key,
                    'token' => $var->token(),
                    'label' => $var->label,
                    'group_name' => $var->group_name,
                    'module_key' => $var->module_key,
                ],
            ]);
        }

        alert()->success('Variable Dinámica Creada', "La variable {$var->token()} ya está disponible en los módulos seleccionados.");
        return redirect()->route('backoffice.sistemas.variables', ['module' => $var->module_key]);
    }

    /**
     * Actualiza una variable existente.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeManage();
        $var = DynamicVariable::findOrFail($id);

        $data = $request->validate([
            'label' => 'required|string|max:180',
            'module_key' => 'required|string|max:50',
            'group_name' => 'nullable|string|max:120',
            'source_table' => 'nullable|string|max:80',
            'source_column' => 'nullable|string|max:120',
            'value_type' => 'required|string|max:30',
            'default_value' => 'nullable|string',
            'applicable_modules' => 'nullable',
            'description' => 'nullable|string|max:255',
            'active' => 'nullable|in:Si,No',
        ]);

        $applicable = $request->input('applicable_modules');
        if (empty($applicable)) {
            $applicable = ['todos'];
        } elseif (in_array('todos', (array) $applicable, true)) {
            $applicable = ['todos'];
        }

        $var->label = trim($data['label']);
        $var->module_key = $data['module_key'];
        $var->group_name = trim((string) ($data['group_name'] ?? '')) ?: (DynamicVariableService::MODULES[$data['module_key']]['label'] ?? $var->group_name);
        $var->source_table = $data['source_table'] ?: null;
        $var->source_column = $data['source_column'] ?: null;
        $var->value_type = $data['value_type'];
        $var->default_value = $data['default_value'] ?? '';
        $var->applicable_modules = json_encode(array_values((array) $applicable), JSON_UNESCAPED_UNICODE);
        $var->description = $data['description'] ?? null;
        if (!empty($data['active'])) {
            $var->active = $data['active'];
        }
        $var->updated_by = auth()->id();
        $var->save();

        SystemModuleService::log('sistemas', 'editar_variable_dinamica', "Variable dinámica {$var->token()} actualizada");
        alert()->success('Variable Actualizada', "Se guardaron los cambios en {$var->token()}.");
        return redirect()->route('backoffice.sistemas.variables', ['module' => $request->input('return_module', 'all')]);
    }

    public function toggleActive($id)
    {
        $this->authorizeManage();
        $var = DynamicVariable::findOrFail($id);
        $var->active = $var->active === 'Si' ? 'No' : 'Si';
        $var->updated_by = auth()->id();
        $var->save();

        alert()->success('Estado Actualizado', "Variable {$var->token()} marcada como " . ($var->active === 'Si' ? 'Activa' : 'Inactiva') . '.');
        return redirect()->back();
    }

    public function destroy($id)
    {
        $this->authorizeManage();
        $var = DynamicVariable::findOrFail($id);
        $token = $var->token();
        $var->delete();

        SystemModuleService::log('sistemas', 'eliminar_variable_dinamica', "Variable dinámica {$token} eliminada", 'warning');
        alert()->success('Variable Eliminada', "La variable {$token} fue eliminada del catálogo.");
        return redirect()->back();
    }

    public function restoreDefaults()
    {
        $this->authorizeManage();
        $count = DynamicVariableService::seedDefaultVariables(true);
        SystemModuleService::log('sistemas', 'restaurar_variables_base', "Catálogo maestro de variables base restaurado ({$count} registros)");
        alert()->success('Catálogo Base Restaurado', "Se sincronizaron {$count} variables dinámicas oficiales de todos los módulos (tus variables personalizadas se mantienen intactas).");
        return redirect()->route('backoffice.sistemas.variables');
    }

    /**
     * API AJAX: devuelve columnas reales de una tabla para enlazar variables sin adivinar nombres.
     */
    public function tableColumns(Request $request)
    {
        $this->authorizeManage();
        $table = (string) $request->input('table', '');
        return response()->json([
            'ok' => true,
            'table' => $table,
            'columns' => DynamicVariableService::inspectTableColumns($table),
        ]);
    }

    /**
     * API AJAX global: entrega el catálogo activo de variables para el selector universal en cualquier módulo del panel.
     */
    public function apiCatalog(Request $request)
    {
        DynamicVariableService::ensureSchemaReady();
        $targetModule = $request->input('module');
        return response()->json([
            'ok' => true,
            'groups' => DynamicVariableService::groupedForModule($targetModule ?: null),
            'modules' => DynamicVariableService::MODULES,
        ]);
    }

    /**
     * API AJAX: compila cualquier texto/plantilla con registros reales seleccionados de cualquier módulo.
     */
    public function compileUniversal(Request $request)
    {
        $this->authorizeManage();

        $templateHtml = (string) $request->input('template_html', '');
        $fiscalYear = (int) $request->input('fiscal_year', ColombiaLegalParamsService::activeYear());
        $entities = [
            'agency' => $request->input('agency_id'),
            'property' => $request->input('property_id'),
            'user' => $request->input('user_id'),
            'contract' => $request->input('contract_id'),
            'hr_contract' => $request->input('hr_contract_id'),
            'cash_receipt' => $request->input('cash_receipt_id'),
            'service' => $request->input('service_id'),
            'custom' => (array) $request->input('custom', []),
        ];

        $context = DynamicVariableService::buildContext($entities, $fiscalYear);
        $compiled = DynamicVariableService::compile($templateHtml, $context, true);

        preg_match_all('/\{\{\s*([a-zA-Z0-9_\.\-]+)\s*\}\}/', $templateHtml, $m);
        $used = array_values(array_unique($m[1] ?? []));
        $missing = [];
        foreach ($used as $k) {
            if (!isset($context[$k]) || trim((string) $context[$k]) === '') {
                $missing[] = $k;
            }
        }

        return response()->json([
            'ok' => true,
            'compiled_html' => $compiled,
            'used_count' => count($used),
            'missing_keys' => $missing,
        ]);
    }

    /**
     * Imprime en papelería oficial CMI cualquier documento compilado desde el Compilador Universal.
     */
    public function printCompiled(Request $request)
    {
        $this->authorizeManage();

        $title = trim((string) $request->input('doc_title', 'DOCUMENTO DINÁMICO CORPORATIVO'));
        $templateHtml = (string) $request->input('template_html', '');
        $fiscalYear = (int) $request->input('fiscal_year', ColombiaLegalParamsService::activeYear());

        $context = DynamicVariableService::buildContext([
            'agency' => $request->input('agency_id'),
            'property' => $request->input('property_id'),
            'user' => $request->input('user_id'),
            'contract' => $request->input('contract_id'),
            'hr_contract' => $request->input('hr_contract_id'),
            'cash_receipt' => $request->input('cash_receipt_id'),
            'service' => $request->input('service_id'),
        ], $fiscalYear);

        $compiled = DynamicVariableService::compile($templateHtml, $context, false);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $code = 'DOC-VAR-' . date('Ymd-His');

        return view('theme.backoffice.pages.sistemas.print-compiled', [
            'agency' => $agency,
            'docTitle' => $title,
            'compiledHtml' => $compiled,
            'reportCode' => $code,
            'barcodeUri' => BarcodeService::toDataUri($code, 2, 34, true, 10, 5),
        ]);
    }

    /**
     * Descarga en Word (.doc) cualquier documento compilado desde el Compilador Universal.
     */
    public function exportWordCompiled(Request $request)
    {
        $this->authorizeManage();

        $title = trim((string) $request->input('doc_title', 'Documento Dinamico CMI'));
        $templateHtml = (string) $request->input('template_html', '');
        $fiscalYear = (int) $request->input('fiscal_year', ColombiaLegalParamsService::activeYear());

        $context = DynamicVariableService::buildContext([
            'agency' => $request->input('agency_id'),
            'property' => $request->input('property_id'),
            'user' => $request->input('user_id'),
            'contract' => $request->input('contract_id'),
            'hr_contract' => $request->input('hr_contract_id'),
            'cash_receipt' => $request->input('cash_receipt_id'),
            'service' => $request->input('service_id'),
        ], $fiscalYear);

        $compiled = DynamicVariableService::compile($templateHtml, $context, false);
        $filename = Str::slug($title ?: 'documento-dinamico') . '-' . date('Ymd') . '.doc';

        $doc = '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><style>'
            . 'body{font-family:Georgia,"Times New Roman",serif;font-size:12pt;line-height:1.65;color:#111;margin:2.2cm;}'
            . 'h1,h2,h3{font-family:Arial,sans-serif;color:#14532d;}p{text-align:justify;}'
            . '</style></head><body>' . $compiled . '</body></html>';

        return response($doc, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
