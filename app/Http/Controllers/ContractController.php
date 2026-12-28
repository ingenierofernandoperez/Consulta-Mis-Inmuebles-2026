<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContractController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function resolveContract($contract): Contract
    {
        if ($contract instanceof Contract) {
            return $contract;
        }
        return Contract::withTrashed()->findOrFail((int) $contract);
    }

    protected function formLookups(): array
    {
        $properties = Property::orderBy('id', 'DESC')->limit(200)->get(['id', 'code', 'title']);
        $users = User::orderBy('fullname', 'ASC')->get(['id', 'fullname', 'name', 'last_name', 'document']);
        return [
            'properties' => $properties,
            'owners' => $users,
            'agents' => $users,
            'tenants' => $users,
            'debtors' => $users,
        ];
    }

    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $contracts = Contract::withTrashed()->orderBy('id', 'DESC')->get();
            return DataTables::of($contracts)
                ->addIndexColumn()
                ->addColumn('action', function ($contract) {
                    $actions = '<div class="cmi-tbl-actions">';
                    $actions .= '<a href="' . route('backoffice.contract.show', $contract->id) . '" class="cmi-act-btn cmi-act-view" title="Ver"><i class="material-icons">visibility</i></a>';
                    $actions .= '<a href="' . route('backoffice.contract.edit', $contract->id) . '" class="cmi-act-btn cmi-act-edit" title="Editar"><i class="material-icons">edit</i></a>';
                    if ($contract->deleted_at) {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $contract->id . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar"><i class="material-icons">restore</i></a>';
                    } else {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $contract->id . '" class="cmi-act-btn cmi-act-del botonEliminar" title="Eliminar"><i class="material-icons">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.contract.index');
    }

    public function create()
    {
        return view('theme.backoffice.pages.contract.edit', array_merge([
            'contract' => new Contract(['active' => 'Si']),
            'isCreate' => true,
        ], $this->formLookups()));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:190',
            'symbol' => 'nullable|string|max:60',
            'date_ini' => 'nullable|date',
            'date_end' => 'nullable|date',
            'property_id' => 'nullable|integer',
            'owner_id' => 'nullable|integer',
            'agent_id' => 'nullable|integer',
            'tenant_id' => 'nullable|integer',
            'debot_id' => 'nullable|integer',
            'active' => 'nullable|in:Si,No',
        ]);
        $validated['active'] = $validated['active'] ?? 'Si';
        $validated['agent_id'] = $validated['agent_id'] ?? Auth::id();

        $contract = Contract::create($validated);
        alert('Éxito', 'Contrato registrado correctamente.', 'success');
        return redirect()->route('backoffice.contract.show', $contract->id);
    }

    public function show($contract)
    {
        $record = $this->resolveContract($contract);
        $property = $record->property_id ? Property::withTrashed()->find($record->property_id) : null;
        $owner = $record->owner_id ? User::withTrashed()->find($record->owner_id) : null;
        $agent = $record->agent_id ? User::withTrashed()->find($record->agent_id) : null;
        $tenant = $record->tenant_id ? User::withTrashed()->find($record->tenant_id) : null;
        $debtor = $record->debot_id ? User::withTrashed()->find($record->debot_id) : null;

        return view('theme.backoffice.pages.contract.show', [
            'contract' => $record,
            'property' => $property,
            'owner' => $owner,
            'agent' => $agent,
            'tenant' => $tenant,
            'debtor' => $debtor,
        ]);
    }

    public function edit($contract)
    {
        $record = $this->resolveContract($contract);
        return view('theme.backoffice.pages.contract.edit', array_merge([
            'contract' => $record,
            'isCreate' => false,
        ], $this->formLookups()));
    }

    public function update(Request $request, $contract)
    {
        $record = $this->resolveContract($contract);
        $validated = $request->validate([
            'name' => 'required|string|max:190',
            'symbol' => 'nullable|string|max:60',
            'date_ini' => 'nullable|date',
            'date_end' => 'nullable|date',
            'property_id' => 'nullable|integer',
            'owner_id' => 'nullable|integer',
            'agent_id' => 'nullable|integer',
            'tenant_id' => 'nullable|integer',
            'debot_id' => 'nullable|integer',
            'active' => 'nullable|in:Si,No',
        ]);
        $record->update($validated);
        alert('Éxito', 'Contrato actualizado correctamente.', 'success');
        return redirect()->route('backoffice.contract.show', $record->id);
    }

    public function destroy(Request $request, $contract)
    {
        $record = $this->resolveContract($contract);
        $record->delete();
        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Contrato eliminado correctamente.']);
        }
        alert('Éxito', 'Contrato enviado a la papelera.', 'success');
        return redirect()->route('backoffice.contract.index');
    }

    public function restore()
    {
        return redirect()->route('backoffice.contract.index');
    }

    public function make_restore(Request $request, $id = null)
    {
        $target = $id ?: $request->input('id');
        $record = Contract::onlyTrashed()->findOrFail((int) $target);
        $record->restore();
        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Contrato restaurado.']);
        }
        alert('Éxito', 'Contrato restaurado correctamente.', 'success');
        return redirect()->route('backoffice.contract.show', $record->id);
    }

    public function export()
    {
        return redirect()->route('backoffice.contract.index');
    }

    public function import()
    {
        return redirect()->route('backoffice.contract.index');
    }

    public function make_import(Request $request)
    {
        return redirect()->route('backoffice.contract.index');
    }

    public function print()
    {
        return redirect()->route('backoffice.contract.index');
    }

    public function generate()
    {
        return redirect()->route('backoffice.contract.index');
    }
}
