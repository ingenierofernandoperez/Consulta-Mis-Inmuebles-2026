<?php

namespace App\Http\Controllers;

use App\Exports\AgencyExport;
use App\Http\Requests\Agency\StoreRequest;
use App\Http\Requests\Agency\UpdateRequest;
use App\Imports\AgencyImport;
use App\Models\Agency;
use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\TypeAgency;
use App\Models\TypeDirection;
use App\Models\User;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;

class AgencyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function viewAny()
    {
        return redirect()->route('backoffice.agency.index');
    }

    protected function formLookups(?Agency $agency = null): array
    {
        BankAccount::ensureSchemaReady();
        Bank::seedColombiaBanks(false);

        $countries = Country::where(function ($q) {
            $q->where('active', 'Si')->orWhereNull('active');
        })->orderBy('country_name', 'ASC')->get(['country_code', 'country_name']);

        $selectedCountry = old('country_id', optional($agency)->country_id)
            ?: optional($countries->firstWhere('country_code', 'COL'))->country_code
            ?: optional($countries->first())->country_code;

        $selectedState = old('state_id', optional($agency)->state_id);

        $states = $selectedCountry
            ? State::where('country_code', $selectedCountry)->orderBy('state_name', 'ASC')->get(['state_code', 'state_name'])
            : State::orderBy('state_name', 'ASC')->get(['state_code', 'state_name']);

        $cities = $selectedState
            ? City::where('state_code', $selectedState)->orderBy('city_name', 'ASC')->get(['city_code', 'city_name'])
            : collect();

        $users = User::where(function ($q) {
            $q->where('active', 'Si')->orWhereNull('active');
        })->orderBy('fullname', 'ASC')->get(['id', 'fullname', 'name', 'last_name', 'email']);

        $typeAccountsBanks = collect();
        try {
            $typeAccountsBanks = DB::table('type_accounts_banks')
                ->where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                })
                ->orderBy('name', 'ASC')
                ->get();
        } catch (\Throwable $e) {}

        return [
            'ceos' => $users,
            'contacts' => $users,
            'countries' => $countries,
            'selectedCountry' => $selectedCountry,
            'selectedState' => $selectedState,
            'states' => $states,
            'cities' => $cities,
            'banks' => Bank::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_agencies' => TypeAgency::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_directions' => TypeDirection::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_accounts_banks' => $typeAccountsBanks,
            'bankAccounts' => ($agency && $agency->exists)
                ? BankAccount::forOwner('agency', (int) $agency->id, $agency)
                : collect(),
        ];
    }

    protected function handleAgencyUploads(Request $request, Agency $agency): void
    {
        $slugBase = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($agency->nit ?: ($agency->slug ?: 'agencia_' . $agency->id)));
        if ($slugBase === '') {
            $slugBase = 'agencia_' . $agency->id;
        }

        if ($request->hasFile('long_logo')) {
            $dir = public_path('images/agencies/long_logo');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $agency->long_logo = \App\Support\ImageUploadHelper::moveAndProcess(
                $request->file('long_logo'),
                $dir,
                $slugBase . '_long_' . time(),
                ['max_width' => 900, 'max_height' => null, 'quality' => 90]
            );
        }

        if ($request->hasFile('short_logo')) {
            $dir = public_path('images/agencies/short_logo');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $agency->short_logo = \App\Support\ImageUploadHelper::moveAndProcess(
                $request->file('short_logo'),
                $dir,
                $slugBase . '_short_' . time(),
                ['max_width' => 600, 'max_height' => null, 'quality' => 90]
            );
        }

        if ($request->hasFile('rut')) {
            $dir = public_path('archives/agencies/rut');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('rut');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            if ($ext === 'pdf') {
                $rutName = $slugBase . '_rut_' . time() . '.pdf';
                $file->move($dir, $rutName);
                $agency->rut = $rutName;
            } else {
                $agency->rut = \App\Support\ImageUploadHelper::moveAndProcess(
                    $file,
                    $dir,
                    $slugBase . '_rut_' . time(),
                    ['max_width' => 1800, 'max_height' => null, 'quality' => 90]
                );
            }
        }
    }

    public function index(Request $request)
    {
        $this->authorize('index', User::class);

        if ($request->ajax()) {
            $status = $request->input('status', 'active');
            $query = Agency::with(['city', 'state', 'type_agency', 'ceo']);

            if ($status === 'trashed') {
                $query->onlyTrashed();
            } elseif ($status === 'inactive') {
                $query->where('active', '!=', 'Si');
            } elseif ($status === 'all') {
                $query->withTrashed();
            } else {
                $query->where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                });
            }

            $agencies = $query->orderBy('id', 'DESC')->get();
            $fallbackLogo = url('assets/frontoffice/img/logo.png');

            return DataTables::of($agencies)
                ->addIndexColumn()
                ->addColumn('logo_html', function ($ag) use ($fallbackLogo) {
                    $src = !empty($ag->short_logo)
                        ? url('images/agencies/short_logo/' . $ag->short_logo)
                        : (!empty($ag->long_logo) ? url('images/agencies/long_logo/' . $ag->long_logo) : $fallbackLogo);
                    return '<img src="' . e($src) . '" onerror="this.onerror=null;this.src=\'' . e($fallbackLogo) . '\';" alt="' . e($ag->name) . '" style="width:52px;height:40px;object-fit:contain;border-radius:8px;border:1px solid #e2e8f0;background:#fff;padding:3px;">';
                })
                ->addColumn('agency_info', function ($ag) {
                    $code = $ag->code ? '<span class="cmi-code-mini">' . e($ag->code) . '</span> ' : '';
                    $hq = $ag->headquarters ? ' · ' . e($ag->headquarters) : '';
                    $city = optional($ag->city)->city_name;
                    $sub = trim(implode(' · ', array_filter([optional($ag->type_agency)->name, $city]))) . $hq;
                    return '<div class="cmi-user-cell"><strong>' . $code . e($ag->name) . '</strong><small>' . ($sub ?: e((string) $ag->email)) . '</small></div>';
                })
                ->addColumn('contact_html', function ($ag) {
                    $phone = e((string) ($ag->phone ?: ($ag->movil ?? '')));
                    $email = e((string) ($ag->email ?? ''));
                    return '<div class="cmi-user-cell"><strong>' . ($phone ?: '—') . '</strong><small>' . ($email ?: 'Sin correo') . '</small></div>';
                })
                ->addColumn('rut_html', function ($ag) {
                    if (!empty($ag->rut)) {
                        $url = url('archives/agencies/rut/' . $ag->rut);
                        return '<a href="' . e($url) . '" target="_blank" rel="noopener" class="cmi-badge-green" style="text-decoration:none;">Ver RUT ↗</a>';
                    }
                    return '<span class="cmi-badge-slate">Sin RUT</span>';
                })
                ->addColumn('status_badge', function ($ag) {
                    if ($ag->deleted_at) {
                        return '<span class="cmi-badge-red">Papelera</span>';
                    }
                    return ($ag->active ?? 'Si') === 'Si'
                        ? '<span class="cmi-badge-green">Activa</span>'
                        : '<span class="cmi-badge-amber">Inactiva</span>';
                })
                ->addColumn('action', function ($ag) {
                    $nameEsc = e((string) $ag->name);
                    $actions = '<div class="cmi-tbl-actions">';
                    $actions .= '<a href="' . route('backoffice.agency.show', $ag->id) . '" class="cmi-act-btn cmi-act-view" title="Ver ficha"><i class="material-icons">visibility</i></a>';
                    $actions .= '<a href="' . route('backoffice.agency.edit', $ag->id) . '" class="cmi-act-btn cmi-act-edit" title="Editar"><i class="material-icons">edit</i></a>';
                    if ($ag->deleted_at) {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $ag->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar"><i class="material-icons">restore</i></a>';
                    } else {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $ag->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-del botonEliminar" title="Eliminar"><i class="material-icons">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['logo_html', 'agency_info', 'contact_html', 'rut_html', 'status_badge', 'action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.agency.index', [
            'activeCount' => Agency::where(function ($q) { $q->where('active', 'Si')->orWhereNull('active'); })->count(),
            'inactiveCount' => Agency::where('active', '!=', 'Si')->count(),
            'trashedCount' => Agency::onlyTrashed()->count(),
            'initialStatus' => $request->input('status', 'active'),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Agency::class);
        $nextSeq = ((int) Agency::withTrashed()->max('id')) + 1;
        $suggestedCode = 'AG-' . str_pad((string) $nextSeq, 2, '0', STR_PAD_LEFT);

        return view('theme.backoffice.pages.agency.create', array_merge([
            'agency' => new Agency(['active' => 'Si', 'code' => $suggestedCode]),
        ], $this->formLookups()));
    }

    public function store(StoreRequest $request, Agency $agency)
    {
        $created = $agency->store($request);
        $this->handleAgencyUploads($request, $created);
        $created->save();

        if ($request->has('bank_accounts_present') || $request->has('bank_accounts')) {
            BankAccount::syncForOwner(
                'agency',
                (int) $created->id,
                (array) $request->input('bank_accounts', []),
                $request->input('bank_accounts_default'),
                $created
            );
        }

        return redirect()->route('backoffice.agency.show', $created);
    }

    public function show($agency)
    {
        $record = ($agency instanceof Agency)
            ? $agency
            : Agency::withTrashed()->findOrFail((int) $agency);

        $this->authorize('view', $record);

        $record->loadMissing([
            'country',
            'state',
            'city',
            'bank',
            'type_account_bank',
            'type_direction',
            'ceo',
            'type_agency',
            'contact_user',
        ]);

        $stats = [
            'properties_active' => 0,
            'properties_total' => 0,
            'contracts_total' => 0,
            'signatures_total' => 0,
            'inventories_total' => 0,
            'gateways_active' => 0,
            'agents_active' => 0,
        ];

        try {
            $stats['properties_total'] = \App\Models\Property::count();
            $stats['properties_active'] = \App\Models\Property::where('active', 'Si')->count();
        } catch (\Throwable $e) {}
        try {
            $stats['contracts_total'] = \App\Models\LegalContract::where(function ($q) use ($record) {
                $q->where('agency_id', $record->id)->orWhereNull('agency_id');
            })->count();
        } catch (\Throwable $e) {}
        try {
            $stats['signatures_total'] = \App\Models\SignatureEnvelope::where(function ($q) use ($record) {
                $q->where('agency_id', $record->id)->orWhereNull('agency_id');
            })->count();
        } catch (\Throwable $e) {}
        try {
            $stats['inventories_total'] = \App\Models\Inventory::where(function ($q) use ($record) {
                $q->where('agency_id', $record->id)->orWhereNull('agency_id');
            })->count();
        } catch (\Throwable $e) {}
        try {
            $stats['gateways_active'] = \App\Models\PaymentGateway::where('active', 'Si')->count();
        } catch (\Throwable $e) {}
        try {
            $stats['agents_active'] = User::where('active', 'Si')
                ->whereHas('roles', function ($q) {
                    $q->where('roles.slug', config('app.agente_role', 'agente'));
                })->count();
        } catch (\Throwable $e) {}

        return view('theme.backoffice.pages.agency.show', [
            'agency' => $record,
            'stats' => $stats,
            'bankAccounts' => BankAccount::forOwner('agency', (int) $record->id, $record),
        ]);
    }

    public function edit($agency)
    {
        $record = ($agency instanceof Agency)
            ? $agency
            : Agency::withTrashed()->findOrFail((int) $agency);

        $this->authorize('update', $record);

        return view('theme.backoffice.pages.agency.edit', array_merge([
            'agency' => $record,
        ], $this->formLookups($record)));
    }

    public function update(UpdateRequest $request, Agency $agency)
    {
        $agency->my_update($request);
        $this->handleAgencyUploads($request, $agency);
        $agency->save();

        if ($request->has('bank_accounts_present') || $request->has('bank_accounts')) {
            BankAccount::syncForOwner(
                'agency',
                (int) $agency->id,
                (array) $request->input('bank_accounts', []),
                $request->input('bank_accounts_default'),
                $agency
            );
        }

        return redirect()->route('backoffice.agency.show', $agency);
    }

    public function setDefaultBankAccount(Request $request, $agency, $account)
    {
        $record = ($agency instanceof Agency)
            ? $agency
            : Agency::withTrashed()->findOrFail((int) $agency);

        $this->authorize('update', $record);

        $updated = BankAccount::markAsDefault('agency', (int) $record->id, (int) $account, $record);
        if ($updated) {
            alert('Éxito', 'Cuenta bancaria predeterminada actualizada correctamente.', 'success');
        } else {
            alert('Aviso', 'No se encontró la cuenta bancaria seleccionada.', 'warning');
        }
        return redirect()->route('backoffice.agency.show', $record->id);
    }

    public function destroy(Request $request, $agency)
    {
        $record = ($agency instanceof Agency)
            ? $agency
            : Agency::withTrashed()->findOrFail((int) $agency);

        $this->authorize('delete', $record);
        $record->delete();

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Agencia enviada a la papelera correctamente.'], 200);
        }
        alert('Éxito', 'Agencia enviada a la papelera correctamente.', 'success');
        return redirect()->route('backoffice.agency.index');
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(Agency::class, 'Agencias', 'backoffice.agency.index', 'backoffice.agency.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, Agency::class, 'backoffice.agency.index', 'Agencias', $id);
    }

    public function forcedelete(Agency $agency)
    {
        $this->authorize('forcedelete', $agency);
        foreach ([
            public_path('images/agencies/long_logo/' . $agency->long_logo),
            public_path('images/agencies/short_logo/' . $agency->short_logo),
            public_path('archives/agencies/rut/' . $agency->rut),
        ] as $path) {
            if ($path && File::isFile($path)) {
                File::delete($path);
            }
        }
        $agency->forceDelete();
        alert('Éxito', 'Agencia eliminada permanentemente.', 'success')->showConfirmButton();
        return redirect()->route('backoffice.agency.index');
    }

    public function print()
    {
        return redirect()->route('backoffice.agency.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return $this->export(request(), auth()->user());
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.agency.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'excel.required' => 'Debes seleccionar un archivo Excel (.xlsx, .xls o .csv).',
            'excel.mimes' => 'Formato no permitido. Usa archivos .xlsx, .xls o .csv.',
        ]);

        try {
            Excel::import(new AgencyImport, $request->file('excel'));
            alert('Éxito', 'Agencias importadas correctamente.', 'success');
        } catch (\Throwable $e) {
            alert('Error', 'No se pudo importar el archivo: ' . $e->getMessage(), 'error');
            return back();
        }
        return redirect()->route('backoffice.agency.index');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new AgencyExport, 'Agencias-' . date('Y-m-d') . '.xlsx');
    }

    public function states($country_id)
    {
        return State::where('country_code', trim((string) $country_id))
            ->orderBy('state_name', 'ASC')
            ->get();
    }

    public function cities($state_id)
    {
        return City::where('state_code', trim((string) $state_id))
            ->orderBy('city_name', 'ASC')
            ->get();
    }
}
