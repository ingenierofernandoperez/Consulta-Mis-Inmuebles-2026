<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Attribute;
use App\Exports\AttributeExport;
use App\Imports\AttributeImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Attribute\StoreRequest;
use App\Http\Requests\Attribute\UpdateRequest;
use App\Models\TypeAttribute;
use Illuminate\Http\Request;
use DataTables;

class AttributeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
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
    public function index(Request $request, Attribute $attribute)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $attributes = Attribute::all();
            return Datatables::of($attributes)->addIndexColumn()
                ->addColumn('action', function($attribute){
                    $actions = '<div class="divAcciones"><a href="'.route("backoffice.attribute.show", $attribute->id).'"><button class="dt-button text-green" tabindex="0" aria-controls="agencies" type="button"><span>Ver</span></button></a>';
                    $actions .= '<a href="'.route("backoffice.attribute.edit", $attribute->id).'"><button class="dt-button text-black" tabindex="1" aria-controls="agencies" type="button"><span>Editar</span></button></a>';
                    $actions .= '<a href="javascript:void(0)"><button onclick="javascript:enviar_formulario()" id="'.$attribute->id.'" name="delete-attribute" class="dt-button text-red" tabindex="2" aria-controls="agencies" type="button"><span>Eliminar</span></button></a></div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.attribute.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Attribute::class);
        return view('theme.backoffice.pages.attribute.create', [
            'type_attributes' => TypeAttribute::all(),
        ]);
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Attribute $attribute)
    {
        $attribute = $attribute->store($request);
        $attribute->save();
        alert()->success('Éxito','El atributo se ha creado.');
        return redirect()->route('backoffice.attribute.show', $attribute);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Attribute  $attribute
     * @return \Illuminate\Http\Response
     */
    public function show(Attribute $attribute)
    {
        $this->authorize('view',$attribute);
        return view('theme.backoffice.pages.attribute.show', [
            'attribute' => $attribute,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Attribute  $attribute
     * @return \Illuminate\Http\Response
     */
    public function edit(Attribute $attribute)
    {
        $this->authorize('update', $attribute);
        return view('theme.backoffice.pages.attribute.edit', [
            'attribute' => $attribute,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Attribute  $attribute
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Attribute $attribute)
    {
        $attribute->my_update($request);
        $attribute->update();
        alert()->success('Éxito','El atributo se ha actualizado.');
        return redirect()->route('backoffice.attribute.show', $attribute);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Attribute  $attribute
     * @return \Illuminate\Http\Response
     */
    public function destroy(Attribute $attribute)
    {
        $this->authorize('delete', $attribute);
        $attribute->delete();
        return redirect()->route('backoffice.attribute.index');
    }

    public function restore(Attribute $attribute, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.attribute.restore', [
            'attributes' => Attribute::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Attribute $attribute, User $user)
    {
        $this->authorize('make-restore-attribute', $user);
        $attribute->restore();
        alert('Éxito','Atributo restaurado','success');
        return redirect()->route('backoffice.attribute.index');
    }

    public function forcedelete(Attribute $attribute)
    {
        //
    }

    public function print(Attribute $attribute)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new AttributeExport, 'Atributos.xlsx');
        return redirect()->route('backoffice.attribute.index');
        alert('Éxito','Atributos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.attribute.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new AttributeImport, $request->file('excel'));
        return redirect()->route('backoffice.attribute.index');
        alert('Éxito','Atributos importados','success');
    }
}
