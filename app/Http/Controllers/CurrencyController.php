<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Currency;
use App\Exports\CurrencyExport;
use App\Imports\CurrencyImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Currency\StoreRequest;
use App\Http\Requests\Currency\UpdateRequest;
use App\Models\Country;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;

class CurrencyController extends Controller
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
            $currencies = Currency::select(
                'currencies.id',
                'currencies.name',
                'currencies.slug',
                'currencies.country_code',
                'currencies.iso',
                'currencies.symbol',
                'countries.country_name',
            )
            ->join('countries', 'currencies.country_code', '=', 'countries.country_code')
            ->get();
            return Datatables::of($currencies)->addIndexColumn()
                ->addColumn('action', function($currency){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.currency.show", $currency).'" data-currency="'.$currency.'" data-code="'.$currency->code.'" data-id="'.$currency->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.currency.edit", $currency).'" data-currency="'.$currency.'" data-code="'.$currency->code.'" data-id="'.$currency->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$currency->name.'" data-currency="'.$currency.'" data-id="'.$currency->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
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
        return view('theme.backoffice.pages.currency.create', [
            'currencies' => Currency::all(),
            'countries' => Country::all()
        ]);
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
        alert()->success('Éxito','La moneda se ha creado.');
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
            'countries' => Country::all()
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
            'countries' => Country::all()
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
        alert()->success('Éxito','La moneda se ha actualizado.');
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
        return response()->json(['success' => true, 'message' => "Moneda eliminada exitosamente."], 200);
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
        return Excel::download(new CurrencyExport, 'Monedas.xlsx');
        return redirect()->route('backoffice.currency.index');
        alert('Éxito','Monedas exportadas','success');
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
        alert('Éxito','Monedas importadas','success');
    }
}
