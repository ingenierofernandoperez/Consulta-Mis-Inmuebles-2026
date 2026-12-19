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

        if ($auth->has_role(config('app.administrador_role'))) {
            $leases = Lease::withTrashed()
                ->select(
                    'leases.id',
                    'leases.code_lease',
                    'leases.property_id',
                    'leases.type_period_id',
                    'leases.date_ini',
                    'leases.date_end',
                    'leases.canon',
                    'leases.active',
                    'leases.created_at',
                    'leases.updated_at',
                    'leases.deleted_at',
                    'properties.slug',
                    'properties.code',
                    'type_periods.name AS periodo',
                    'owners.fullname AS owner',
                    'tenants.fullname AS tenant',
                    'debtors.fullname AS debtor',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer'
                )
                ->leftJoin('properties', 'leases.property_id', '=', 'properties.id')
                ->leftJoin('users AS owners', 'leases.owner_id', '=', 'owners.id')
                ->leftJoin('users AS tenants', 'leases.tenant_id', '=', 'tenants.id')
                ->leftJoin('users AS debtors', 'leases.debtor_id', '=', 'debtors.id')
                ->leftJoin('users AS agents', 'leases.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'leases.referer_id', '=', 'referers.id')
                ->leftJoin('type_periods', 'leases.type_period_id', '=', 'type_periods.id'); // CORREGIDO
        } else {
            abort(403); // O manejar según roles
        }

        return Datatables::of($leases)
            ->addIndexColumn()
            ->addColumn('periodo', fn($row) => $row->periodo)
            ->editColumn('owner', fn($row) => is_array($row->owner) ? implode('<br>', $row->owner) : $row->owner)
            ->editColumn('tenant', fn($row) => is_array($row->tenant) ? implode('<br>', $row->tenant) : $row->tenant)
            ->editColumn('debtor', fn($row) => is_array($row->debtor) ? implode('<br>', $row->debtor) : $row->debtor)
            ->editColumn('agent', fn($row) => is_array($row->agent) ? implode('<br>', $row->agent) : $row->agent)
            ->editColumn('referer', fn($row) => is_array($row->referer) ? implode('<br>', $row->referer) : $row->referer)
            ->rawColumns(['owner', 'tenant', 'debtor', 'agent', 'referer']) // IMPORTANTE
            ->addColumn('action', function($lease) {
                return '
                    <div class="divAcciones">
                        <a href="'.route("backoffice.lease.show", $lease).'" class="dt-button text-black">Ver</a>
                        <a href="'.route("backoffice.lease.edit", $lease).'" class="dt-button text-black">Editar</a>
                        <a href="javascript:void(0)" data-id="'.$lease->id.'" class="dt-button text-black botonEliminar">Eliminar</a>
                    </div>
                ';
            })
            ->rawColumns(['action'])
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
            Image::make($userPhoto)->resize(null, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($userPhoto);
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

    public function restore(Lease $lease, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.lease.restore', [
            'leases' => Lease::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Lease $lease, User $user)
    {
        $this->authorize('make-restore-lease', $user);
        $lease->restore();
        alert('Éxito','Arrendamiento restaurado','success');
        return redirect()->route('backoffice.lease.index');
    }

    public function forcedelete(Lease $lease)
    {
        //
    }

    public function print(Lease $lease)
    {
        //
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
