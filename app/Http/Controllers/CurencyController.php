<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Currency;
use App\Exports\CurrencyExport;
use App\Imports\CurrencyImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Currency\StoreRequest;
use App\Http\Requests\Currency\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class CurrencyController extends Controller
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
            $data = Currency::all();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = "<a href=".route('backoffice.currency.show', $row)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.currency.edit', $row)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.currency.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Currency::class);
        return view('theme.backoffice.pages.currency.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Currency $currency)
    {
        $currency = $currency->store($request);
        $currency->save();
        alert()->success('Éxito','La zona se ha creado.');
        return redirect()->route('backoffice.currency.show', $currency);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Currency  $currency
     * @return \Illuminate\Http\Response
     */
    public function show(Currency $currency)
    {
        $this->authorize('view',$currency);
        return view('theme.backoffice.pages.currency.show', [
            'currency' => $currency,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Currency  $currency
     * @return \Illuminate\Http\Response
     */
    public function edit(Currency $currency)
    {
        $this->authorize('update', $currency);
        return view('theme.backoffice.pages.currency.edit', [
            'currency' => $currency,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Currency  $currency
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Currency $currency)
    {
        $currency->my_update($request);
        $currency->update();
        alert()->success('Éxito','La zona se ha actualizado.');
        return redirect()->route('backoffice.currency.show', $currency);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Currency  $currency
     * @return \Illuminate\Http\Response
     */
    public function destroy(Currency $currency)
    {
        $this->authorize('delete', $currency);
        $currency->delete();
        return redirect()->route('backoffice.currency.index');
    }

    public function restore(Currency $currency, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.currency.restore', [
            'currencys' => Currency::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Currency $currency, User $user)
    {
        $this->authorize('make-restore-currency', $user);
        $currency->restore();
        alert('Éxito','Zona restaurada','success');
        return redirect()->route('backoffice.currency.index');
    }

    public function forcedelete(Currency $currency)
    {
        //
    }

    public function print(Currency $currency)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new CurrencyExport, 'Zonas.xlsx');
        return redirect()->route('backoffice.currency.index');
        alert('Éxito','Zonas exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.currency.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new CurrencyImport, $request->file('excel'));
        return redirect()->route('backoffice.currency.index');
        alert('Éxito','Zonas importadas','success');
    }
}
