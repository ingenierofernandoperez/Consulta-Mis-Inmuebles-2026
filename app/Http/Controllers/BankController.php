<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Bank;
use App\Exports\BankExport;
use App\Imports\BankImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Bank\StoreRequest;
use App\Http\Requests\Bank\UpdateRequest;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use DataTables;

class BankController extends Controller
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
            $banks = Bank::all();
            return Datatables::of($banks)->addIndexColumn()
                ->addColumn('action', function($bank){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.bank.show", $bank).'" data-bank="'.$bank.'" data-code="'.$bank->code.'" data-id="'.$bank->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.bank.edit", $bank).'" data-bank="'.$bank.'" data-code="'.$bank->code.'" data-id="'.$bank->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$bank->name.'" data-bank="'.$bank.'" data-id="'.$bank->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.bank.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Bank::class);
        return view('theme.backoffice.pages.bank.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Bank $bank)
    {
        $bank = $bank->store($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/banks/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            Image::make($userPhoto)->resize(null, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($userPhoto);
            $bank->image = $namePhoto;
        }
        $bank->save();
        alert()->success('Éxito','El banco se ha creado.');
        return redirect()->route('backoffice.bank.show', $bank);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Bank  $bank
     * @return \Illuminate\Http\Response
     */
    public function show(Bank $bank)
    {
        $this->authorize('view',$bank);
        return view('theme.backoffice.pages.bank.show', [
            'bank' => $bank,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Bank  $bank
     * @return \Illuminate\Http\Response
     */
    public function edit(Bank $bank)
    {
        $this->authorize('update', $bank);
        return view('theme.backoffice.pages.bank.edit', [
            'bank' => $bank,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Bank  $bank
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Bank $bank)
    {
        $bank->my_update($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/banks/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            Image::make($userPhoto)->resize(null, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($userPhoto);
            $bank->image = $namePhoto;
        }
        $bank->update();
        alert()->success('Éxito','El banco se ha actualizado.');
        return redirect()->route('backoffice.bank.show', $bank);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Bank  $bank
     * @return \Illuminate\Http\Response
     */
    public function destroy(Bank $bank)
    {
        $this->authorize('delete', $bank);
        $bank->delete();
        return response()->json(['success' => true, 'message' => "Banco eliminado exitosamente."], 200);
    }

    public function restore(Bank $bank, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.bank.restore', [
            'banks' => Bank::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Bank $bank, User $user)
    {
        $this->authorize('make-restore-bank', $user);
        $bank->restore();
        alert('Éxito','Banco restaurado','success');
        return redirect()->route('backoffice.bank.index');
    }

    public function forcedelete(Bank $bank)
    {
        //
    }

    public function print(Bank $bank)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new BankExport, 'Bancos.xlsx');
        return redirect()->route('backoffice.bank.index');
        alert('Éxito','Bancos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.bank.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new BankImport, $request->file('excel'));
        return redirect()->route('backoffice.bank.index');
        alert('Éxito','Bancos importados','success');
    }
}
