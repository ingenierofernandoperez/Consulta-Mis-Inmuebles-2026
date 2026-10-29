<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Glossary;
use App\Models\TypeGlossary;
use App\Exports\GlossaryExport;
use App\Imports\GlossaryImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Glossary\StoreRequest;
use App\Http\Requests\Glossary\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class GlossaryController extends Controller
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
    public function index(Request $request, Glossary $glossary)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $glossaries = Glossary::select(
                'glossaries.id',
                'glossaries.name',
                'glossaries.slug',
                'glossaries.font',
                'glossaries.link',
                'glossaries.active',
                'type_glossaries.name AS type_glossary'
            )
            ->join('type_glossaries', 'glossaries.type_glossary_id', '=', 'type_glossaries.id')
            ->get();
            return Datatables::of($glossaries)->addIndexColumn()
                ->addColumn('action', function($glossary){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.glossary.show", $glossary).'" data-glossary="'.$glossary.'" data-slug="'.$glossary->slug.'" data-id="'.$glossary->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.glossary.edit", $glossary).'" data-glossary="'.$glossary.'" data-slug="'.$glossary->slug.'" data-id="'.$glossary->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$glossary->name.'" data-glossary="'.$glossary.'" data-id="'.$glossary->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.glossary.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Glossary::class);
        return view('theme.backoffice.pages.glossary.create', [
            'type_glossaries' => TypeGlossary::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
        ]);
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Glossary $glossary)
    {
        $glossary = $glossary->store($request);
        $glossary->save();
        //alert()->success('Éxito','El término del glosario se ha creado.');
        //return redirect()->route('backoffice.glossary.show', $glossary);
        return redirect()->route('backoffice.glossary.create');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Glossary  $glossary
     * @return \Illuminate\Http\Response
     */
    public function show(Glossary $glossary)
    {
        $this->authorize('view',$glossary);
        return view('theme.backoffice.pages.glossary.show', [
            'glossary' => $glossary,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Glossary  $glossary
     * @return \Illuminate\Http\Response
     */
    public function edit(Glossary $glossary)
    {
        $this->authorize('update', $glossary);
        return view('theme.backoffice.pages.glossary.edit', [
            'glossary' => $glossary,
            'type_glossaries' => TypeGlossary::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Glossary  $glossary
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Glossary $glossary)
    {
        $glossary->my_update($request);
        $glossary->update();
        alert()->success('Éxito','El término del glosario se ha actualizado.');
        return redirect()->route('backoffice.glossary.show', $glossary);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Glossary  $glossary
     * @return \Illuminate\Http\Response
     */
    public function destroy(Glossary $glossary)
    {
        $this->authorize('delete', $glossary);
        $glossary->delete();
        return response()->json(['success' => true, 'message' => "Término del glosario eliminado exitosamente."], 200);
    }

    public function restore(Glossary $glossary, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.glossary.restore', [
            'glossaries' => Glossary::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Glossary $glossary, User $user)
    {
        $this->authorize('make-restore-glossary', $user);
        $glossary->restore();
        alert('Éxito','Término del glosario restaurado','success');
        return redirect()->route('backoffice.glossary.index');
    }

    public function forcedelete(Glossary $glossary)
    {
        //
    }

    public function print(Glossary $glossary)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new GlossaryExport, 'Glosario.xlsx');
        return redirect()->route('backoffice.glossary.index');
        alert('Éxito','Glosario exportado','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.glossary.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new GlossaryImport, $request->file('excel'));
        return redirect()->route('backoffice.glossary.index');
        alert('Éxito','Glosario importado','success');
    }
}
