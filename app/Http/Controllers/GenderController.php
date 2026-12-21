<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Gender;
use App\Exports\GenderExport;
use App\Imports\GenderImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Gender\StoreRequest;
use App\Http\Requests\Gender\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class GenderController extends Controller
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
    public function index(Request $request, Gender $gender)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $genders = Gender::all();
            return Datatables::of($genders)->addIndexColumn()
                ->addColumn('action', function($gender){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.gender.show", $gender).'" data-gender="'.$gender.'" data-code="'.$gender->code.'" data-id="'.$gender->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.gender.edit", $gender).'" data-gender="'.$gender.'" data-code="'.$gender->code.'" data-id="'.$gender->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$gender->name.'" data-gender="'.$gender.'" data-id="'.$gender->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.gender.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Gender::class);
        return view('theme.backoffice.pages.gender.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Gender $gender)
    {
        $gender = $gender->store($request);
        $gender->save();
        alert()->success('Éxito','El género se ha creado.');
        return redirect()->route('backoffice.gender.show', $gender);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Gender  $gender
     * @return \Illuminate\Http\Response
     */
    public function show(Gender $gender)
    {
        $this->authorize('view',$gender);
        return view('theme.backoffice.pages.gender.show', [
            'gender' => $gender,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Gender  $gender
     * @return \Illuminate\Http\Response
     */
    public function edit(Gender $gender)
    {
        $this->authorize('update', $gender);
        return view('theme.backoffice.pages.gender.edit', [
            'gender' => $gender,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Gender  $gender
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Gender $gender)
    {
        $gender->my_update($request);
        $gender->update();
        alert()->success('Éxito','El género se ha actualizado.');
        return redirect()->route('backoffice.gender.show', $gender);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Gender  $gender
     * @return \Illuminate\Http\Response
     */
    public function destroy(Gender $gender)
    {
        $this->authorize('delete', $gender);
        $gender->delete();
        return response()->json(['success' => true, 'message' => "Género eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Gender::class, 'Géneros', 'backoffice.gender.index', 'backoffice.gender.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Gender::class, 'backoffice.gender.index', 'Géneros', $id);
    }

    public function forcedelete(Gender $gender)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.gender.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new GenderExport, 'Géneros.xlsx');
        return redirect()->route('backoffice.gender.index');
        alert('Éxito','Géneros exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.gender.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new GenderImport, $request->file('excel'));
        return redirect()->route('backoffice.gender.index');
        alert('Éxito','Géneros importados','success');
    }
}
