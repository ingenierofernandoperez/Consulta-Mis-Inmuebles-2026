<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Lease;
use App\Exports\LeaseExport;
use App\Imports\LeaseImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Lease\StoreRequest;
use App\Http\Requests\Lease\UpdateRequest;
use App\Models\Management;
use App\Models\Property;
use App\Models\Status;
use App\Models\Stratum;
use App\Models\TypePeriod;
use App\Models\Zone;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LeaseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function viewany()
    {
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('index', User::class);

        if ($request->ajax()) {
            $auth = Auth::user();
            $isAuthorized = $auth && (
                $auth->has_role(config('app.administrador_role')) ||
                $auth->has_role(config('app.secretario_role')) ||
                $auth->has_role(config('app.agente_role'))
            );
            if (!$isAuthorized) {
                abort(403);
            }

            $cols = Schema::hasTable('leases') ? Schema::getColumnListing('leases') : [];
            $hasCol = fn (string $c): bool => in_array($c, $cols, true);

            $query = DB::table('leases')
                ->select('leases.*')
                ->orderByDesc('leases.id');
            if ($hasCol('deleted_at')) {
                $query->whereNull('leases.deleted_at');
            }

            if ($hasCol('property_id') && Schema::hasTable('properties')) {
                $query->leftJoin('properties', 'leases.property_id', '=', 'properties.id')
                    ->addSelect('properties.slug AS property_slug', 'properties.code AS property_code');
            }
            if ($hasCol('type_period_id') && Schema::hasTable('type_periods')) {
                $query->leftJoin('type_periods', 'leases.type_period_id', '=', 'type_periods.id')
                    ->addSelect('type_periods.name AS periodo');
            }

            $rawLeases = $query->get();

            // Recolectar todos los IDs de usuarios en un solo lote (soporta tanto *_id como columnas JSON/serializadas plurales)
            $roleFieldPairs = [
                'owner'   => ['owner_id', 'owners'],
                'tenant'  => ['tenant_id', 'tenants'],
                'debtor'  => ['debtor_id', 'debtors'],
                'agent'   => ['agent_id', 'agents'],
                'referer' => ['referer_id', 'referers'],
            ];

            $allUserIds = [];
            $parsedPerRow = [];

            foreach ($rawLeases as $row) {
                $rowIds = [];
                foreach ($roleFieldPairs as $alias => [$singular, $plural]) {
                    $ids = [];
                    if ($hasCol($singular) && !empty($row->{$singular})) {
                        $ids = array_merge($ids, Lease::extractUserIds($row->{$singular}));
                    }
                    if ($hasCol($plural) && !empty($row->{$plural})) {
                        $ids = array_merge($ids, Lease::extractUserIds($row->{$plural}));
                    }
                    $ids = array_values(array_unique($ids));
                    $rowIds[$alias] = $ids;
                    foreach ($ids as $uid) {
                        $allUserIds[$uid] = true;
                    }
                }
                $parsedPerRow[$row->id] = $rowIds;
            }

            $usersMap = !empty($allUserIds)
                ? User::withTrashed()->whereIn('id', array_keys($allUserIds))->pluck('fullname', 'id')->all()
                : [];

            $formatUsers = function (array $ids, $fallbackRaw = null) use ($usersMap): string {
                if (!empty($ids)) {
                    $names = [];
                    foreach ($ids as $uid) {
                        if (!empty($usersMap[$uid])) {
                            $names[] = e($usersMap[$uid]);
                        }
                    }
                    if (!empty($names)) {
                        return implode('<br>', $names);
                    }
                }
                if (is_string($fallbackRaw)) {
                    $clean = trim($fallbackRaw);
                    if ($clean !== '' && !in_array($clean, ['[]', 'b:1;', 'b:0;', 'N;'], true) && !preg_match('/^[\[\]\d,\s"]+$/', $clean)) {
                        return e($clean);
                    }
                }
                return '<span style="color:#94a3b8;">—</span>';
            };

            $rows = $rawLeases->map(function ($row) use ($parsedPerRow, $formatUsers, $hasCol) {
                $rIds = $parsedPerRow[$row->id] ?? [];
                $codeLease = !empty($row->code_lease) ? strtoupper((string) $row->code_lease) : ('CMI-ARR-' . $row->id);
                $propCode = $row->property_code ?? null;
                $propSlug = $row->property_slug ?? null;

                return [
                    'id' => (int) $row->id,
                    'code_lease' => $codeLease,
                    'code' => $propCode ?: '',
                    'property_slug' => $propSlug ?: ($row->property_id ?? ''),
                    'owner' => $formatUsers($rIds['owner'] ?? [], $hasCol('owners') ? ($row->owners ?? null) : null),
                    'tenant' => $formatUsers($rIds['tenant'] ?? [], $hasCol('tenants') ? ($row->tenants ?? null) : null),
                    'debtor' => $formatUsers($rIds['debtor'] ?? [], $hasCol('debtors') ? ($row->debtors ?? null) : null),
                    'agent' => $formatUsers($rIds['agent'] ?? [], $hasCol('agents') ? ($row->agents ?? null) : null),
                    'referer' => $formatUsers($rIds['referer'] ?? [], $hasCol('referers') ? ($row->referers ?? null) : null),
                    'periodo' => $row->periodo ?? '—',
                    'date_ini' => $row->date_ini ?? '',
                    'date_end' => $row->date_end ?? '',
                    'canon' => (float) ($row->canon ?? 0),
                    'active' => (string) ($row->active ?? 'Si'),
                ];
            });

            return Datatables::of($rows)
                ->addIndexColumn()
                ->addColumn('action', function ($lease) {
                    $id = $lease['id'];
                    $code = e($lease['code_lease']);
                    return '<div class="divAcciones">'
                        . '<a href="' . route('backoffice.lease.show', $id) . '" class="dt-button text-black">Ver</a>'
                        . '<a href="' . route('backoffice.lease.edit', $id) . '" class="dt-button text-black">Editar</a>'
                        . '<a href="javascript:void(0)" data-id="' . $id . '" data-code="' . $code . '" class="dt-button text-black botonEliminar">Eliminar</a>'
                        . '</div>';
                })
                ->rawColumns(['owner', 'tenant', 'debtor', 'agent', 'referer', 'action'])
                ->make(true)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        return view('theme.backoffice.pages.lease.index');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', Lease::class);
        return view('theme.backoffice.pages.lease.create', [
            'managements' => Management::withTrashed()->where('id', 1)->get(),
            'periods' => TypePeriod::withTrashed()->orderBy('id', 'ASC')->get(),
            'properties' => Property::withTrashed()->orderBy('code', 'ASC')->get(),
            'stratums' => Stratum::withTrashed()->orderBy('name', 'ASC')->get(),
            'status' => Status::withTrashed()->whereIn('id', Property::rentalStatusIds())->orderBy('name', 'ASC')->get(),
            'zones' => Zone::withTrashed()->orderBy('name', 'ASC')->get(),
            'agents' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'referers' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'owners' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'tenants' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'debtors' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'id' => Property::orderBy('id', 'desc')->value('id'),
            'code' => Property::orderBy('code', 'desc')->value('code'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Lease $lease)
    {
        $lease = $lease->store($request);
        $lease->date_ini = substr($lease->date_ini,0,10);
        $lease->date_end = substr($lease->date_end,0,10);
        $lease->code_lease = 'CMI-ARR-'.$lease->property_id.'-'.$lease->id;
        $lease->creator_id = Auth::user()->id;
        $lease->save();
        alert()->success('Éxito','El arrendamiento se ha creado.');
        return redirect()->route('backoffice.lease.show', $lease);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Lease  $lease
     * @return \Illuminate\Http\Response
     */
    public function show(Lease $lease)
    {
        $this->authorize('view',$lease);
        return view('theme.backoffice.pages.lease.show', [
            'lease' => $lease,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Lease  $lease
     * @return \Illuminate\Http\Response
     */
    public function edit(Lease $lease)
    {
        $this->authorize('update', $lease);
        return view('theme.backoffice.pages.lease.edit', [
            'lease' => $lease,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lease  $lease
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Lease $lease)
    {
        $lease->my_update($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/leases/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, null, 200);
            $lease->image = $namePhoto;
        }
        $lease->update();
        alert()->success('Éxito','El arrendamiento se ha actualizado.');
        return redirect()->route('backoffice.lease.show', $lease);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Lease  $lease
     * @return \Illuminate\Http\Response
     */
    public function destroy(Lease $lease)
    {
        $this->authorize('delete', $lease);
        $lease->delete();
        return response()->json(['success' => true, 'message' => "Arrendamiento eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Lease::class, 'Arrendamientos', 'backoffice.lease.index', 'backoffice.lease.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Lease::class, 'backoffice.lease.index', 'Arrendamientos', $id);
    }

    public function forcedelete(Lease $lease)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.lease.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.lease.index', ['auto_pdf' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new LeaseExport, 'Arrendamientos.xlsx');
        return redirect()->route('backoffice.lease.index');
        alert('Éxito','Arrendamientos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.lease.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new LeaseImport, $request->file('excel'));
        return redirect()->route('backoffice.lease.index');
        alert('Éxito','Arrendamientos importados','success');
    }
}
