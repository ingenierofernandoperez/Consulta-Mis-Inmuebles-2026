<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Tag;
use App\Exports\TagExport;
use App\Imports\TagImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Tag\StoreRequest;
use App\Http\Requests\Tag\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class TagController extends Controller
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
            $tags = Tag::all();
            return Datatables::of($tags)->addIndexColumn()
                ->addColumn('action', function($tag){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.tag.show", $tag).'" data-tag="'.$tag.'" data-code="'.$tag->code.'" data-id="'.$tag->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.tag.edit", $tag).'" data-tag="'.$tag.'" data-code="'.$tag->code.'" data-id="'.$tag->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$tag->name.'" data-tag="'.$tag.'" data-id="'.$tag->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.tag.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Tag::class);
        return view('theme.backoffice.pages.tag.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Tag $tag)
    {
        $tag = $tag->store($request);
        $tag->save();
        alert()->success('Éxito','La etiqueta se ha creado.');
        return redirect()->route('backoffice.tag.show', $tag);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tag  $tag
     * @return \Illuminate\Http\Response
     */
    public function show(Tag $tag)
    {
        $this->authorize('view',$tag);
        return view('theme.backoffice.pages.tag.show', [
            'tag' => $tag,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tag  $tag
     * @return \Illuminate\Http\Response
     */
    public function edit(Tag $tag)
    {
        $this->authorize('update', $tag);
        return view('theme.backoffice.pages.tag.edit', [
            'tag' => $tag,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tag  $tag
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Tag $tag)
    {
        $tag->my_update($request);
        $tag->update();
        alert()->success('Éxito','La etiqueta se ha actualizado.');
        return redirect()->route('backoffice.tag.show', $tag);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tag  $tag
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tag $tag)
    {
        $this->authorize('delete', $tag);
        $tag->delete();
        return response()->json(['success' => true, 'message' => "Etiqueta eliminada exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Tag::class, 'Etiquetas', 'backoffice.tag.index', 'backoffice.tag.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Tag::class, 'backoffice.tag.index', 'Etiquetas', $id);
    }

    public function forcedelete(Tag $tag)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.tag.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TagExport, 'Etiquetas.xlsx');
        return redirect()->route('backoffice.tag.index');
        alert('Éxito','Etiquetas exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.tag.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TagImport, $request->file('excel'));
        return redirect()->route('backoffice.tag.index');
        alert('Éxito','Etiquetas importadas','success');
    }
}
