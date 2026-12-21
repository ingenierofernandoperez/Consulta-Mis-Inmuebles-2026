<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeService;
use App\Exports\TypeServiceExport;
use App\Imports\TypeServiceImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeService\StoreRequest;
use App\Http\Requests\TypeService\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class TypeServiceController extends Controller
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
            $typeservices = TypeService::all();
            return Datatables::of($typeservices)->addIndexColumn()
                ->addColumn('action', function($typeservice){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typeservice.show", $typeservice).'" data-typeservice="'.$typeservice.'" data-code="'.$typeservice->code.'" data-id="'.$typeservice->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typeservice.edit", $typeservice).'" data-typeservice="'.$typeservice.'" data-code="'.$typeservice->code.'" data-id="'.$typeservice->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typeservice->name.'" data-typeservice="'.$typeservice.'" data-id="'.$typeservice->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typeservice.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeService::class);
        return view('theme.backoffice.pages.typeservice.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeService $typeservice)
    {
        $typeservice = $typeservice->store($request);
        if ($request->hasFile('icon'))
        {
            $image = $request->file('icon');
            $nameImage = $typeservice->slug.'.'.$image->getClientOriginalExtension();
            $routeImageImage = 'typeservices/images/';
            $typeServiceImage = $image->move($routeImageImage, $nameImage);
            \App\Support\BackofficeCrudHelper::safeResize($typeServiceImage, 200, 200);
            $typeservice->icon = $nameImage;
        }
        $typeservice->save();
        return redirect()->route('backoffice.typeservice.show', $typeservice);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeService  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function show(TypeService $typeservice)
    {
        $this->authorize('view',$typeservice);
        return view('theme.backoffice.pages.typeservice.show', [
            'typeservice' => $typeservice,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeService  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeService $typeservice)
    {
        $this->authorize('update', $typeservice);
        return view('theme.backoffice.pages.typeservice.edit', [
            'typeservice' => $typeservice,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeService  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeService $typeservice)
    {
        $typeservice->my_update($request);
        if ($request->hasFile('icon'))
        {
            $icon = $request->file('icon');
            $namePhoto = $typeservice->slug.'.'.$icon->getClientOriginalExtension();
            $routeImagePhoto = 'typeservices/images/';
            $userPhoto = $icon->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, 200, 200);
            $typeservice->icon = $namePhoto;
        }
        $typeservice->update();
        return redirect()->route('backoffice.typeservice.show', $typeservice);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeService  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeService $typeservice)
    {
        $this->authorize('delete', $typeservice);
        $typeservice->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Servicio eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\TypeService::class, 'Tipos de Servicio', 'backoffice.typeservice.index', 'backoffice.typeservice.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\TypeService::class, 'backoffice.typeservice.index', 'Tipos de Servicio', $id);
    }

    public function forcedelete(TypeService $typeservice)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.typeservice.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeServiceExport, 'Tipo de Servicios.xlsx');
        return redirect()->route('backoffice.typeservice.index');
        alert('Éxito','Tipo de Servicios exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typeservice.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeServiceImport, $request->file('excel'));
        return redirect()->route('backoffice.typeservice.index');
        alert('Éxito','Tipo de Servicios importados','success');
    }
}
