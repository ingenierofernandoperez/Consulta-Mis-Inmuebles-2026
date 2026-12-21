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
        Publication::ensureTableExists();
        if ($request->ajax()) {
            $data = Publication::with(['property', 'type_publication'])->get();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('property_label', function ($row) {
                    if ($row->property) {
                        return '[' . e($row->property->code) . '] ' . e(\Illuminate\Support\Str::limit($row->property->title, 50));
                    }
                    return 'Inmueble #' . $row->property_id;
                })
                ->addColumn('type_label', function ($row) {
                    return e(optional($row->type_publication)->name ?? ('Tipo #' . $row->type_publication_id));
                })
                ->addColumn('on_real_state_label', function ($row) {
                    return $row->on_real_state ? 'Sí' : 'No';
                })
                ->addColumn('agents_share_label', function ($row) {
                    return $row->agents_share ? 'Sí' : 'No';
                })
                ->addColumn('action', function($row){
                    $nameEsc = e(optional($row->property)->code ? ('[' . $row->property->code . ']') : ('#' . $row->id));
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route('backoffice.publication.show', $row).'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route('backoffice.publication.edit', $row).'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$nameEsc.'" data-id="'.$row->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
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
        Publication::ensureTableExists();
        return view('theme.backoffice.pages.publication.create', [
            'properties' => \App\Models\Property::orderBy('id', 'desc')->get(['id', 'code', 'title']),
            'type_publications' => \App\Models\TypePublication::orderBy('name', 'asc')->get(),
        ]);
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
        alert()->success('Éxito','La publicación se ha creado.');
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
        $publication->load(['property', 'type_publication']);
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
            'properties' => \App\Models\Property::orderBy('id', 'desc')->get(['id', 'code', 'title']),
            'type_publications' => \App\Models\TypePublication::orderBy('name', 'asc')->get(),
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
        alert()->success('Éxito','La publicación se ha actualizado.');
        return redirect()->route('backoffice.publication.show', $publication);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Publication  $publication
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Publication $publication)
    {
        $this->authorize('delete', $publication);
        $publication->delete();
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Publicación eliminada exitosamente.'], 200);
        }
        return redirect()->route('backoffice.publication.index');
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Publication::class, 'Publicaciones', 'backoffice.publication.index', 'backoffice.publication.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Publication::class, 'backoffice.publication.index', 'Publicaciones', $id);
    }

    public function forcedelete(Publication $publication)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.publication.index', ['auto_print' => 1]);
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
