<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Management;
use App\Exports\ManagementExport;
use App\Imports\ManagementImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Management\StoreRequest;
use App\Http\Requests\Management\UpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use DataTables;

class ManagementController extends Controller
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
            $managements = Management::all();
            return Datatables::of($managements)->addIndexColumn()
                ->addColumn('action', function($management){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.management.show", $management).'" data-management="'.$management.'" data-code="'.$management->code.'" data-id="'.$management->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.management.edit", $management).'" data-management="'.$management.'" data-code="'.$management->code.'" data-id="'.$management->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$management->name.'" data-management="'.$management.'" data-id="'.$management->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.management.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Management::class);
        return view('theme.backoffice.pages.management.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Management $management)
    {
        $management = $management->store($request);
        if ($request->hasFile('image') && $request->file('image')->isValid())
        {
            $image = $request->file('image');
            $slug = Str::slug($request->input('slug') ?: $management->name ?: ('gestion-' . $management->id));
            $namePhoto = $slug . '-' . time() . '.' . $image->getClientOriginalExtension();
            $dir = public_path('images/managements/images');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $image->move($dir, $namePhoto);
            $management->image = $namePhoto;
        }
        $management->save();
        alert()->success('Éxito', 'La gestión se ha creado correctamente.');
        return redirect()->route('backoffice.management.show', $management);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Management  $management
     * @return \Illuminate\Http\Response
     */
    public function show(Management $management)
    {
        $this->authorize('view',$management);
        return view('theme.backoffice.pages.management.show', [
            'management' => $management,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Management  $management
     * @return \Illuminate\Http\Response
     */
    public function edit(Management $management)
    {
        $this->authorize('update', $management);
        return view('theme.backoffice.pages.management.edit', [
            'management' => $management,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Management  $management
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Management $management)
    {
        $management->my_update($request);
        if ($request->hasFile('image') && $request->file('image')->isValid())
        {
            $image = $request->file('image');
            $slug = Str::slug($request->input('slug') ?: $management->name ?: ('gestion-' . $management->id));
            $namePhoto = $slug . '-' . time() . '.' . $image->getClientOriginalExtension();
            $dir = public_path('images/managements/images');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $image->move($dir, $namePhoto);
            $management->image = $namePhoto;
        }
        $management->save();
        alert()->success('Éxito', 'La gestión se ha actualizado correctamente.');
        return redirect()->route('backoffice.management.show', $management);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Management  $management
     * @return \Illuminate\Http\Response
     */
    public function destroy(Management $management)
    {
        $this->authorize('delete', $management);
        $management->delete();
        return response()->json(['success' => true, 'message' => 'Gestión eliminada exitosamente.'], 200);
    }

    public function restore(Management $management, User $user)
    {
        $this->authorize('restore', $user);
        return view('theme.backoffice.pages.management.restore', [
            'managements' => Management::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Management $management, User $user)
    {
        $this->authorize('make-restore-management', $user);
        $management->restore();
        alert('Éxito', 'Gestión restaurada correctamente.', 'success');
        return redirect()->route('backoffice.management.index');
    }

    public function forcedelete(Management $management)
    {
        //
    }

    public function print(Management $management)
    {
        return redirect()->route('backoffice.management.index');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new ManagementExport, 'Gestiones-' . date('Y-m-d') . '.xlsx');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.management.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new ManagementImport, $request->file('excel'));
        alert('Éxito', 'Gestiones importadas correctamente.', 'success');
        return redirect()->route('backoffice.management.index');
    }
}
