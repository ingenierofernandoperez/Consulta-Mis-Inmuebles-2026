<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Swap;
use App\Exports\SwapExport;
use App\Imports\SwapImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Swap\StoreRequest;
use App\Http\Requests\Swap\UpdateRequest;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use DataTables;

class SwapController extends Controller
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
            $swaps = Swap::all();
            return Datatables::of($swaps)->addIndexColumn()
                ->addColumn('action', function($swap){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.swap.show", $swap).'" data-swap="'.$swap.'" data-code="'.$swap->code.'" data-id="'.$swap->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.swap.edit", $swap).'" data-swap="'.$swap.'" data-code="'.$swap->code.'" data-id="'.$swap->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$swap->name.'" data-swap="'.$swap.'" data-id="'.$swap->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.swap.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Swap::class);
        return view('theme.backoffice.pages.swap.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Swap $swap)
    {
        $swap = $swap->store($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/swaps/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, null, 200);
            $swap->image = $namePhoto;
        }
        $swap->save();
        alert()->success('Éxito','El banco se ha creado.');
        return redirect()->route('backoffice.swap.show', $swap);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Swap  $swap
     * @return \Illuminate\Http\Response
     */
    public function show(Swap $swap)
    {
        $this->authorize('view',$swap);
        return view('theme.backoffice.pages.swap.show', [
            'swap' => $swap,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Swap  $swap
     * @return \Illuminate\Http\Response
     */
    public function edit(Swap $swap)
    {
        $this->authorize('update', $swap);
        return view('theme.backoffice.pages.swap.edit', [
            'swap' => $swap,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Swap  $swap
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Swap $swap)
    {
        $swap->my_update($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/swaps/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, null, 200);
            $swap->image = $namePhoto;
        }
        $swap->update();
        alert()->success('Éxito','La venta se ha actualizado.');
        return redirect()->route('backoffice.swap.show', $swap);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Swap  $swap
     * @return \Illuminate\Http\Response
     */
    public function destroy(Swap $swap)
    {
        $this->authorize('delete', $swap);
        $swap->delete();
        return response()->json(['success' => true, 'message' => "Permuta eliminada exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Swap::class, 'Permutas', 'backoffice.swap.index', 'backoffice.swap.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Swap::class, 'backoffice.swap.index', 'Permutas', $id);
    }

    public function forcedelete(Swap $swap)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.swap.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new SwapExport, 'Permutas.xlsx');
        return redirect()->route('backoffice.swap.index');
        alert('Éxito','Permutas exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.swap.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new SwapImport, $request->file('excel'));
        return redirect()->route('backoffice.swap.index');
        alert('Éxito','Permutas importadas','success');
    }
}
