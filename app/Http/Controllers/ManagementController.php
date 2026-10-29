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
use Intervention\Image\Facades\Image;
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
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/managements/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            Image::make($userPhoto)->resize(null, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($userPhoto);
            $management->image = $namePhoto;
        }
        $management->save();
        alert()->success('Éxito','El banco se ha creado.');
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
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/managements/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            Image::make($userPhoto)->resize(null, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($userPhoto);
            $management->image = $namePhoto;
        }
        $management->update();
        alert()->success('Éxito','El banco se ha actualizado.');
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
        return response()->json(['success' => true, 'message' => "Banco eliminado exitosamente."], 200);
    }

    public function restore(Management $management, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.management.restore', [
            'managements' => Management::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Management $management, User $user)
    {
        $this->authorize('make-restore-management', $user);
        $management->restore();
        alert('Éxito','Banco restaurado','success');
        return redirect()->route('backoffice.management.index');
    }

    public function forcedelete(Management $management)
    {
        //
    }

    public function print(Management $management)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new ManagementExport, 'Bancos.xlsx');
        return redirect()->route('backoffice.management.index');
        alert('Éxito','Bancos exportados','success');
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
        return redirect()->route('backoffice.management.index');
        alert('Éxito','Bancos importados','success');
    }
}
