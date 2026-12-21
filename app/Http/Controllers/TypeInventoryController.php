<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeInventory;
use App\Exports\TypeInventoryExport;
use App\Imports\TypeInventoryImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeInventory\StoreRequest;
use App\Http\Requests\TypeInventory\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class TypeInventoryController extends Controller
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
            $typeinventories = TypeInventory::all();
            return Datatables::of($typeinventories)->addIndexColumn()
                ->addColumn('action', function($typeinventory){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typeinventory.show", $typeinventory).'" data-typeinventory="'.$typeinventory.'" data-code="'.$typeinventory->code.'" data-id="'.$typeinventory->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typeinventory.edit", $typeinventory).'" data-typeinventory="'.$typeinventory.'" data-code="'.$typeinventory->code.'" data-id="'.$typeinventory->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typeinventory->name.'" data-typeinventory="'.$typeinventory.'" data-id="'.$typeinventory->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typeinventory.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeInventory::class);
        return view('theme.backoffice.pages.typeinventory.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeInventory $typeinventory)
    {
        $typeinventory = $typeinventory->store($request);
        if ($request->hasFile('icon'))
        {
            $image = $request->file('icon');
            $nameImage = $typeinventory->slug.'.'.$image->getClientOriginalExtension();
            $routeImageImage = 'typeinventories/images/';
            $typeServiceImage = $image->move($routeImageImage, $nameImage);
            \App\Support\BackofficeCrudHelper::safeResize($typeServiceImage, 200, 200);
            $typeinventory->icon = $nameImage;
        }
        $typeinventory->save();
        return redirect()->route('backoffice.typeinventory.show', $typeinventory);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeInventory  $typeinventory
     * @return \Illuminate\Http\Response
     */
    public function show(TypeInventory $typeinventory)
    {
        $this->authorize('view',$typeinventory);
        return view('theme.backoffice.pages.typeinventory.show', [
            'typeinventory' => $typeinventory,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeInventory  $typeinventory
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeInventory $typeinventory)
    {
        $this->authorize('update', $typeinventory);
        return view('theme.backoffice.pages.typeinventory.edit', [
            'typeinventory' => $typeinventory,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeInventory  $typeinventory
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeInventory $typeinventory)
    {
        $typeinventory->my_update($request);
        if ($request->hasFile('icon'))
        {
            $icon = $request->file('icon');
            $namePhoto = $typeinventory->slug.'.'.$icon->getClientOriginalExtension();
            $routeImagePhoto = 'typeinventories/images/';
            $userPhoto = $icon->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, 200, 200);
            $typeinventory->icon = $namePhoto;
        }
        $typeinventory->update();
        return redirect()->route('backoffice.typeinventory.show', $typeinventory);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeInventory  $typeinventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeInventory $typeinventory)
    {
        $this->authorize('delete', $typeinventory);
        $typeinventory->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Inventario eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\TypeInventory::class, 'Tipos de Inventario', 'backoffice.typeinventory.index', 'backoffice.typeinventory.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\TypeInventory::class, 'backoffice.typeinventory.index', 'Tipos de Inventario', $id);
    }

    public function forcedelete(TypeInventory $typeinventory)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.typeinventory.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeInventoryExport, 'Tipo de Inventarios.xlsx');
        return redirect()->route('backoffice.typeinventory.index');
        alert('Éxito','Tipo de Inventarios exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typeinventory.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeInventoryImport, $request->file('excel'));
        return redirect()->route('backoffice.typeinventory.index');
        alert('Éxito','Tipo de Inventarios importados','success');
    }
}
