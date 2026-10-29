<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $payments = Payment::all();
            return \DataTables::of($payments)->addIndexColumn()
                ->addColumn('action', function($payment){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.payment.show", $payment).'" data-id="'.$payment->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.payment.edit", $payment).'" data-id="'.$payment->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$payment->id.'" data-id="'.$payment->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.payment.index');
    }

    public function create()
    {
        return view('theme.backoffice.pages.payment.create');
    }

    public function store(Request $request)
    {
        Payment::create($request->all());
        alert()->success('Éxito','El recaudo se ha creado.');
        return redirect()->route('backoffice.payment.index');
    }

    public function show(Payment $payment)
    {
        return view('theme.backoffice.pages.payment.show', [
            'payment' => $payment,
        ]);
    }

    public function edit(Payment $payment)
    {
        return view('theme.backoffice.pages.payment.edit', [
            'payment' => $payment,
        ]);
    }

    public function update(Request $request, Payment $payment)
    {
        $payment->update($request->all());
        alert()->success('Éxito','El recaudo se ha actualizado.');
        return redirect()->route('backoffice.payment.index');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return response()->json(['success' => true, 'message' => "Recaudo eliminado exitosamente."], 200);
    }
}
