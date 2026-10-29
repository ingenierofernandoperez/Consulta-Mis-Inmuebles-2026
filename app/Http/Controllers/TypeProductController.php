<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeProduct;
use App\Exports\TypeProductExport;
use App\Imports\TypeProductImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeProduct\StoreRequest;
use App\Http\Requests\TypeProduct\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class TypeProductController extends Controller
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
            $typeproducts = TypeProduct::all();
            return Datatables::of($typeproducts)->addIndexColumn()
                ->addColumn('action', function($typeproduct){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typeproduct.show", $typeproduct).'" data-typeproduct="'.$typeproduct.'" data-code="'.$typeproduct->code.'" data-id="'.$typeproduct->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typeproduct.edit", $typeproduct).'" data-typeproduct="'.$typeproduct.'" data-code="'.$typeproduct->code.'" data-id="'.$typeproduct->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typeproduct->name.'" data-typeproduct="'.$typeproduct.'" data-id="'.$typeproduct->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typeproduct.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeProduct::class);
        return view('theme.backoffice.pages.typeproduct.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeProduct $typeproduct)
    {
        $typeproduct = $typeproduct->store($request);
        if ($request->hasFile('icon'))
        {
            $image = $request->file('icon');
            $nameImage = $typeproduct->slug.'.'.$image->getClientOriginalExtension();
            $routeImageImage = 'typeproducts/images/';
            $typeServiceImage = $image->move($routeImageImage, $nameImage);
            Image::make($typeServiceImage)->resize(200, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($typeServiceImage);
            $typeproduct->icon = $nameImage;
        }
        $typeproduct->save();
        return redirect()->route('backoffice.typeproduct.show', $typeproduct);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeProduct  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function show(TypeProduct $typeproduct)
    {
        $this->authorize('view',$typeproduct);
        return view('theme.backoffice.pages.typeproduct.show', [
            'typeproduct' => $typeproduct,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeProduct  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeProduct $typeproduct)
    {
        $this->authorize('update', $typeproduct);
        return view('theme.backoffice.pages.typeproduct.edit', [
            'typeproduct' => $typeproduct,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeProduct  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeProduct $typeproduct)
    {
        $typeproduct->my_update($request);
        if ($request->hasFile('icon'))
        {
            $icon = $request->file('icon');
            $namePhoto = $typeproduct->slug.'.'.$icon->getClientOriginalExtension();
            $routeImagePhoto = 'typeproducts/images/';
            $userPhoto = $icon->move($routeImagePhoto, $namePhoto);
            Image::make($userPhoto)->resize(200, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($userPhoto);
            $typeproduct->icon = $namePhoto;
        }
        $typeproduct->update();
        return redirect()->route('backoffice.typeproduct.show', $typeproduct);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeProduct  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeProduct $typeproduct)
    {
        $this->authorize('delete', $typeproduct);
        $typeproduct->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Producto eliminado exitosamente."], 200);
    }

    public function restore(TypeProduct $typeproduct, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typeproduct.restore', [
            'typeproducts' => TypeProduct::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypeProduct $typeproduct, User $user)
    {
        $this->authorize('make-restore-typeproduct', $user);
        $typeproduct->restore();
        alert('Éxito','El tipo de producto se ha restaurado','success');
        return redirect()->route('backoffice.typeproduct.index');
    }

    public function forcedelete(TypeProduct $typeproduct)
    {
        //
    }

    public function print(TypeProduct $typeproduct)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeProductExport, 'Tipo de Productos.xlsx');
        return redirect()->route('backoffice.typeproduct.index');
        alert('Éxito','Tipo de Productos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typeproduct.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeProductImport, $request->file('excel'));
        return redirect()->route('backoffice.typeproduct.index');
        alert('Éxito','Tipo de Productos importados','success');
    }
}
