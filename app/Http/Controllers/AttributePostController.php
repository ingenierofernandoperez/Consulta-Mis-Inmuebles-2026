<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\AttributePost;
use App\Exports\AttributePostExport;
use App\Imports\AttributePostImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\AttributePost\StoreRequest;
use App\Http\Requests\AttributePost\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class AttributePostController extends Controller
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
            $data = AttributePost::all();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = "<a href=".route('backoffice.attributepost.show', $row)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.attributepost.edit', $row)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.attributepost.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',AttributePost::class);
        return view('theme.backoffice.pages.attributepost.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, AttributePost $attributepost)
    {
        $attributepost = $attributepost->store($request);
        $attributepost->save();
        alert()->success('Éxito','El atributo de entrada se ha creado.');
        return redirect()->route('backoffice.attributepost.show', $attributepost);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AttributePost  $attributepost
     * @return \Illuminate\Http\Response
     */
    public function show(AttributePost $attributepost)
    {
        $this->authorize('view',$attributepost);
        return view('theme.backoffice.pages.attributepost.show', [
            'attributepost' => $attributepost,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AttributePost  $attributepost
     * @return \Illuminate\Http\Response
     */
    public function edit(AttributePost $attributepost)
    {
        $this->authorize('update', $attributepost);
        return view('theme.backoffice.pages.attributepost.edit', [
            'attributepost' => $attributepost,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AttributePost  $attributepost
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, AttributePost $attributepost)
    {
        $attributepost->my_update($request);
        $attributepost->update();
        alert()->success('Éxito','El atributo de entrada se ha actualizado.');
        return redirect()->route('backoffice.attributepost.show', $attributepost);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AttributePost  $attributepost
     * @return \Illuminate\Http\Response
     */
    public function destroy(AttributePost $attributepost)
    {
        $this->authorize('delete', $attributepost);
        $attributepost->delete();
        return redirect()->route('backoffice.attributepost.index');
    }

    public function restore(AttributePost $attributepost, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.attributepost.restore', [
            'attributeposts' => AttributePost::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(AttributePost $attributepost, User $user)
    {
        $this->authorize('make-restore-attributepost', $user);
        $attributepost->restore();
        alert('Éxito','Atributo restaurado','success');
        return redirect()->route('backoffice.attributepost.index');
    }

    public function forcedelete(AttributePost $attributepost)
    {
        //
    }

    public function print(AttributePost $attributepost)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new AttributePostExport, 'Atributos de Entrada.xlsx');
        return redirect()->route('backoffice.attributepost.index');
        alert('Éxito','Atributos de entrada exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.attributepost.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new AttributePostImport, $request->file('excel'));
        return redirect()->route('backoffice.attributepost.index');
        alert('Éxito','Atributos de entrada importados','success');
    }
}
