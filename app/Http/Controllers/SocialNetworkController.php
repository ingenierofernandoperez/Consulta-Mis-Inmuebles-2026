<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\SocialNetwork;
use App\Exports\SocialNetworkExport;
use App\Imports\SocialNetworkImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\SocialNetwork\StoreRequest;
use App\Http\Requests\SocialNetwork\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class SocialNetworkController extends Controller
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
    public function index(Request $request, SocialNetwork $socialnetwork)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $socialnetworks = SocialNetwork::all();
            return Datatables::of($socialnetworks)->addIndexColumn()
                ->addColumn('action', function($socialnetwork){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.socialnetwork.show", $socialnetwork).'" data-socialnetwork="'.$socialnetwork.'" data-code="'.$socialnetwork->code.'" data-id="'.$socialnetwork->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.socialnetwork.edit", $socialnetwork).'" data-socialnetwork="'.$socialnetwork.'" data-code="'.$socialnetwork->code.'" data-id="'.$socialnetwork->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$socialnetwork->name.'" data-socialnetwork="'.$socialnetwork.'" data-id="'.$socialnetwork->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.socialnetwork.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',SocialNetwork::class);
        return view('theme.backoffice.pages.socialnetwork.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, SocialNetwork $socialnetwork)
    {
        $socialnetwork = $socialnetwork->store($request);
        $socialnetwork->save();
        alert()->success('Éxito','La red social se ha creado.');
        return redirect()->route('backoffice.socialnetwork.show', $socialnetwork);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SocialNetwork  $socialnetwork
     * @return \Illuminate\Http\Response
     */
    public function show(SocialNetwork $socialnetwork)
    {
        $this->authorize('view',$socialnetwork);
        return view('theme.backoffice.pages.socialnetwork.show', [
            'socialnetwork' => $socialnetwork,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SocialNetwork  $socialnetwork
     * @return \Illuminate\Http\Response
     */
    public function edit(SocialNetwork $socialnetwork)
    {
        $this->authorize('update', $socialnetwork);
        return view('theme.backoffice.pages.socialnetwork.edit', [
            'socialnetwork' => $socialnetwork,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SocialNetwork  $socialnetwork
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, SocialNetwork $socialnetwork)
    {
        $socialnetwork->my_update($request);
        $socialnetwork->update();
        alert()->success('Éxito','La red social se ha actualizado.');
        return redirect()->route('backoffice.socialnetwork.show', $socialnetwork);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SocialNetwork  $socialnetwork
     * @return \Illuminate\Http\Response
     */
    public function destroy(SocialNetwork $socialnetwork)
    {
        $this->authorize('delete', $socialnetwork);
        $socialnetwork->delete();
        return response()->json(['success' => true, 'message' => "Red social eliminada exitosamente."], 200);
    }

    public function restore(SocialNetwork $socialnetwork, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.socialnetwork.restore', [
            'socialnetworks' => SocialNetwork::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(SocialNetwork $socialnetwork, User $user)
    {
        $this->authorize('make-restore-socialnetwork', $user);
        $socialnetwork->restore();
        alert('Éxito','Red social restaurada','success');
        return redirect()->route('backoffice.socialnetwork.index');
    }

    public function forcedelete(SocialNetwork $socialnetwork)
    {
        //
    }

    public function print(SocialNetwork $socialnetwork)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new SocialNetworkExport, 'Redes Sociales.xlsx');
        return redirect()->route('backoffice.socialnetwork.index');
        alert('Éxito','Redes sociales exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.socialnetwork.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new SocialNetworkImport, $request->file('excel'));
        return redirect()->route('backoffice.socialnetwork.index');
        alert('Éxito','Redes sociales importadas','success');
    }
}
