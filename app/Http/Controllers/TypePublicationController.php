<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypePublication;
use App\Exports\TypePublicationExport;
use App\Imports\TypePublicationImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypePublication\StoreRequest;
use App\Http\Requests\TypePublication\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class TypePublicationController extends Controller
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
            $data = TypePublication::all();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = "<a href=".route('backoffice.typepublication.show', $row)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.typepublication.edit', $row)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typepublication.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypePublication::class);
        return view('theme.backoffice.pages.typepublication.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypePublication $typepublication)
    {
        $typepublication = $typepublication->store($request);
        $typepublication->save();
        alert()->success('Éxito','El atributo se ha creado.');
        return redirect()->route('backoffice.typepublication.show', $typepublication);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypePublication  $typepublication
     * @return \Illuminate\Http\Response
     */
    public function show(TypePublication $typepublication)
    {
        $this->authorize('view',$typepublication);
        return view('theme.backoffice.pages.typepublication.show', [
            'typepublication' => $typepublication,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypePublication  $typepublication
     * @return \Illuminate\Http\Response
     */
    public function edit(TypePublication $typepublication)
    {
        $this->authorize('update', $typepublication);
        return view('theme.backoffice.pages.typepublication.edit', [
            'typepublication' => $typepublication,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypePublication  $typepublication
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypePublication $typepublication)
    {
        $typepublication->my_update($request);
        $typepublication->update();
        alert()->success('Éxito','El atributo se ha actualizado.');
        return redirect()->route('backoffice.typepublication.show', $typepublication);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypePublication  $typepublication
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypePublication $typepublication)
    {
        $this->authorize('delete', $typepublication);
        $typepublication->delete();
        return redirect()->route('backoffice.typepublication.index');
    }

    public function restore(TypePublication $typepublication, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typepublication.restore', [
            'typepublications' => TypePublication::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypePublication $typepublication, User $user)
    {
        $this->authorize('make-restore-typepublication', $user);
        $typepublication->restore();
        alert('Éxito','Atributo restaurado','success');
        return redirect()->route('backoffice.typepublication.index');
    }

    public function forcedelete(TypePublication $typepublication)
    {
        //
    }

    public function print(TypePublication $typepublication)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypePublicationExport, 'Atributos.xlsx');
        return redirect()->route('backoffice.typepublication.index');
        alert('Éxito','Atributos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typepublication.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypePublicationImport, $request->file('excel'));
        return redirect()->route('backoffice.typepublication.index');
        alert('Éxito','Atributos importados','success');
    }
}
