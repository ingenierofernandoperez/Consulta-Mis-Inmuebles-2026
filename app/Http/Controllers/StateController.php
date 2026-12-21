<?php
namespace App\Http\Controllers;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use App\Exports\StateExport;
use App\Imports\StateImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\State\StoreRequest;
use App\Http\Requests\State\UpdateRequest;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;

class StateController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function viewany()
    {
        //
    }

    public function index(Request $request, State $state)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $states = State::select(
                'states.id',
                'states.state_name',
                'states.state_code',
                'states.flag',
                'states.created_at',
                'states.updated_at',
                'states.deleted_at',
                'countries.country_name',
            )
            ->join('countries', 'states.country_code', '=', 'countries.country_code')
            ->get();
            return Datatables::of($states)->addIndexColumn()
                ->addColumn('action', function($state){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.state.show", $state).'" data-state="'.$state.'" data-code="'.$state->code.'" data-id="'.$state->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.state.edit", $state).'" data-state="'.$state.'" data-code="'.$state->code.'" data-id="'.$state->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$state->state_name.'" data-state="'.$state.'" data-id="'.$state->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.state.index');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', State::class);
        return view('theme.backoffice.pages.state.create', [
            'states' => State::all(),
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, State $state)
    {
        $state = $state->store($request);
        if ($request->hasFile('flag') && $request->file('flag')->isValid()) {
            $str = [' ',',','.','ñ','Ñ','ü','Ü','á','é','í','ó','ú'];
            $rplc = ['-','','','n','n','u','u','a','e','i','o','u'];
            $flag = $request->file('flag');
            $routeImageFlag = public_path('images/states/flags');
            if (!\Illuminate\Support\Facades\File::isDirectory($routeImageFlag)) { \Illuminate\Support\Facades\File::makeDirectory($routeImageFlag, 0755, true); }
            $newNameFlag = strtolower(str_replace($str, $rplc, $state->state_name . '.' . $flag->getClientOriginalExtension()));
            $moved = $flag->move($routeImageFlag, $newNameFlag);
            \App\Support\BackofficeCrudHelper::safeResize($moved, 200, 100);
            $state->flag = $newNameFlag;
            $state->save();
        }
        alert()->success('Éxito', 'Departamento creado correctamente.');
        return redirect()->route('backoffice.state.show', $state);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\State  $state
     * @return \Illuminate\Http\Response
     */
    public function show(State $state)
    {
        $this->authorize('view', $state);
        return view('theme.backoffice.pages.state.show', [
            'state' => $state,
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\State  $state
     * @return \Illuminate\Http\Response
     */
    public function edit(State $state)
    {
        $this->authorize('update', $state);
        return view('theme.backoffice.pages.state.edit', [
            'state' => $state,
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\State  $state
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, State $state)
    {
        $state->my_update($request);
        if ($request->hasFile('flag'))
        {
            $str = [' ',',','.','ñ','Ñ','ü','Ü','á','é','í','ó','ú'];
            $rplc =['-','','','n','n','u','u','a','e','i','o','u'];
            $flag = $request->file('flag');
            $routeImageFlag = 'images/states/flags/';
            $extensionFlag = strtolower($flag->getClientOriginalExtension());
            $newNameFlag = strtolower(str_replace($str, $rplc, $state->state_name).".".$extensionFlag);
            $state->flag = $newNameFlag;
            $nameFlag = $flag->move($routeImageFlag, $newNameFlag);
            \App\Support\BackofficeCrudHelper::safeResize($nameFlag, 200, 100);
        }
        $state->update();
        return redirect()->route('backoffice.state.show',$state);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\State  $state
     * @return \Illuminate\Http\Response
     */
    public function destroy(State $state)
    {
        $this->authorize('delete', $state);
        $state->delete();
        return response()->json(['success' => true, 'message' => "Departamento eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\State::class, 'Departamentos', 'backoffice.state.index', 'backoffice.state.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\State::class, 'backoffice.state.index', 'Departamentos', $id);
    }

    public function forcedelete(State $state)
    {
        /*
        $flag = $state->flag;
        $flag_path = 'images/states/flags/'.$flag;
        if(File::exists($flag_path))
        {
            File::delete($flag_path);
        }
        */
    }

    public function print()
    {
        return redirect()->route('backoffice.state.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.state.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.state.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new StateImport, $request->file('excel'));
        return redirect()->route('backoffice.state.index');
        alert('Éxito','Departamentos importados','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new StateExport, 'Departamentos.xlsx');
        return redirect()->route('backoffice.state.index');
        alert('Éxito','Departamentos exportados','success');
    }

    public function states($country_id)
    {
      $country_id = State::where('country_code', $country_id)->orderBy("state_name")->get();
      return $country_id;
    }

    public function getSates(Request $request)
    {
        $query = State::query()->orderBy('state_name', 'asc');
        if ($request->filled('country_code')) {
            $query->where('country_code', $request->input('country_code'));
        }
        return response()->json($query->get());
    }

    public function states_document($country_document_id)
    {
      $country_document_id = State::where('country_code', $country_document_id)->orderBy("state_name")->get();
      return $country_document_id;
    }
}
