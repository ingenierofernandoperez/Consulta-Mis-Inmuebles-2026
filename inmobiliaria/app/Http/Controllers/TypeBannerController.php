<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeBanner;
use App\Exports\TypeBannerExport;
use App\Imports\TypeBannerImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeBanner\StoreRequest;
use App\Http\Requests\TypeBanner\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class TypeBannerController extends Controller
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
            $typeagencies = TypeBanner::all();
            return Datatables::of($typeagencies)->addIndexColumn()
                ->addColumn('action', function($typebanner){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typebanner.show", $typebanner).'" data-typebanner="'.$typebanner.'" data-code="'.$typebanner->code.'" data-id="'.$typebanner->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typebanner.edit", $typebanner).'" data-typebanner="'.$typebanner.'" data-code="'.$typebanner->code.'" data-id="'.$typebanner->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typebanner->name.'" data-typebanner="'.$typebanner.'" data-id="'.$typebanner->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typebanner.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeBanner::class);
        return view('theme.backoffice.pages.typebanner.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeBanner $typebanner)
    {
        $typebanner = $typebanner->store($request);
        $typebanner->save();
        return redirect()->route('backoffice.typebanner.show', $typebanner);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeBanner  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function show(TypeBanner $typebanner)
    {
        $this->authorize('view',$typebanner);
        return view('theme.backoffice.pages.typebanner.show', [
            'typebanner' => $typebanner,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeBanner  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeBanner $typebanner)
    {
        $this->authorize('update', $typebanner);
        return view('theme.backoffice.pages.typebanner.edit', [
            'typebanner' => $typebanner,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeBanner  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeBanner $typebanner)
    {
        $typebanner->my_update($request);
        $typebanner->update();
        return redirect()->route('backoffice.typebanner.show', $typebanner);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeBanner  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeBanner $typebanner)
    {
        $this->authorize('delete', $typebanner);
        $typebanner->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Banner eliminado exitosamente."], 200);
    }

    public function restore(TypeBanner $typebanner, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typebanner.restore', [
            'typebanners' => TypeBanner::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypeBanner $typebanner, User $user)
    {
        $this->authorize('make-restore-typebanner', $user);
        $typebanner->restore();
        alert('Éxito','El tipo de banner se ha restaurado','success');
        return redirect()->route('backoffice.typebanner.index');
    }

    public function forcedelete(TypeBanner $typebanner)
    {
        //
    }

    public function print(TypeBanner $typebanner)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeBannerExport, 'Tipo de Banners.xlsx');
        return redirect()->route('backoffice.typebanner.index');
        alert('Éxito','Tipo de Banners exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typebanner.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeBannerImport, $request->file('excel'));
        return redirect()->route('backoffice.typebanner.index');
        alert('Éxito','Tipo de Banners importados','success');
    }
}
