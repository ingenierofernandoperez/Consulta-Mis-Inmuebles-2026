<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Publication;
use App\Exports\PublicationExport;
use App\Imports\PublicationImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Publication\StoreRequest;
use App\Http\Requests\Publication\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class PublicationController extends Controller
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
            $data = Publication::all();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = "<a href=".route('backoffice.publication.show', $row)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.publication.edit', $row)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.publication.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Publication::class);
        return view('theme.backoffice.pages.publication.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Publication $publication)
    {
        $publication = $publication->store($request);
        $publication->save();
        alert()->success('Éxito','El atributo se ha creado.');
        return redirect()->route('backoffice.publication.show', $publication);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Publication  $publication
     * @return \Illuminate\Http\Response
     */
    public function show(Publication $publication)
    {
        $this->authorize('view',$publication);
        return view('theme.backoffice.pages.publication.show', [
            'publication' => $publication,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Publication  $publication
     * @return \Illuminate\Http\Response
     */
    public function edit(Publication $publication)
    {
        $this->authorize('update', $publication);
        return view('theme.backoffice.pages.publication.edit', [
            'publication' => $publication,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Publication  $publication
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Publication $publication)
    {
        $publication->my_update($request);
        $publication->update();
        alert()->success('Éxito','El atributo se ha actualizado.');
        return redirect()->route('backoffice.publication.show', $publication);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Publication  $publication
     * @return \Illuminate\Http\Response
     */
    public function destroy(Publication $publication)
    {
        $this->authorize('delete', $publication);
        $publication->delete();
        return redirect()->route('backoffice.publication.index');
    }

    public function restore(Publication $publication, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.publication.restore', [
            'publications' => Publication::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Publication $publication, User $user)
    {
        $this->authorize('make-restore-publication', $user);
        $publication->restore();
        alert('Éxito','Atributo restaurado','success');
        return redirect()->route('backoffice.publication.index');
    }

    public function forcedelete(Publication $publication)
    {
        //
    }

    public function print(Publication $publication)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new PublicationExport, 'Atributos.xlsx');
        return redirect()->route('backoffice.publication.index');
        alert('Éxito','Atributos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.publication.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new PublicationImport, $request->file('excel'));
        return redirect()->route('backoffice.publication.index');
        alert('Éxito','Atributos importados','success');
    }
}
