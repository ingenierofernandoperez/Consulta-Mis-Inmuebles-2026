<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Sale;
use App\Exports\SaleExport;
use App\Imports\SaleImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Sale\StoreRequest;
use App\Http\Requests\Sale\UpdateRequest;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use DataTables;

class SaleController extends Controller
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
            $sales = Sale::all();
            return Datatables::of($sales)->addIndexColumn()
                ->addColumn('action', function($sale){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.sale.show", $sale).'" data-sale="'.$sale.'" data-code="'.$sale->code.'" data-id="'.$sale->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.sale.edit", $sale).'" data-sale="'.$sale.'" data-code="'.$sale->code.'" data-id="'.$sale->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$sale->name.'" data-sale="'.$sale.'" data-id="'.$sale->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.sale.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Sale::class);
        return view('theme.backoffice.pages.sale.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Sale $sale)
    {
        $sale = $sale->store($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/sales/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, null, 200);
            $sale->image = $namePhoto;
        }
        $sale->save();
        alert()->success('Éxito','El banco se ha creado.');
        return redirect()->route('backoffice.sale.show', $sale);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Sale  $sale
     * @return \Illuminate\Http\Response
     */
    public function show(Sale $sale)
    {
        $this->authorize('view',$sale);
        return view('theme.backoffice.pages.sale.show', [
            'sale' => $sale,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Sale  $sale
     * @return \Illuminate\Http\Response
     */
    public function edit(Sale $sale)
    {
        $this->authorize('update', $sale);
        return view('theme.backoffice.pages.sale.edit', [
            'sale' => $sale,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Sale  $sale
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Sale $sale)
    {
        $sale->my_update($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/sales/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, null, 200);
            $sale->image = $namePhoto;
        }
        $sale->update();
        alert()->success('Éxito','La venta se ha actualizado.');
        return redirect()->route('backoffice.sale.show', $sale);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Sale  $sale
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sale $sale)
    {
        $this->authorize('delete', $sale);
        $sale->delete();
        return response()->json(['success' => true, 'message' => "Venta eliminada exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Sale::class, 'Ventas', 'backoffice.sale.index', 'backoffice.sale.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Sale::class, 'backoffice.sale.index', 'Ventas', $id);
    }

    public function forcedelete(Sale $sale)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.sale.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new SaleExport, 'Ventas.xlsx');
        return redirect()->route('backoffice.sale.index');
        alert('Éxito','Ventas exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.sale.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new SaleImport, $request->file('excel'));
        return redirect()->route('backoffice.sale.index');
        alert('Éxito','Ventas importadas','success');
    }
}
