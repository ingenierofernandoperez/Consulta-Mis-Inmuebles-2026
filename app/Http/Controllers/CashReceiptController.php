<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CashReceiptController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $receipts = \App\Models\CashReceipt::all();
            return \DataTables::of($receipts)->addIndexColumn()
                ->addColumn('action', function($receipt){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.cashreceipt.show", $receipt).'" data-id="'.$receipt->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a target="_blank" href="'.route("backoffice.cashreceipt.pdf", $receipt).'" class="dt-button text-black">Pdf</a>';
                    $actions .= '<a href="'.route("backoffice.cashreceipt.edit", $receipt).'" data-id="'.$receipt->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$receipt->id.'" data-id="'.$receipt->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.cashreceipt.index');
    }

    public function create()
    {
        return view('theme.backoffice.pages.cashreceipt.create');
    }

    public function store(Request $request, \App\Models\CashReceipt $cashreceipt)
    {
        $cashreceipt->store($request);
        alert()->success('Éxito','El recibo se ha creado.');
        return redirect()->route('backoffice.cashreceipt.index');
    }

    public function show(\App\Models\CashReceipt $cashreceipt)
    {
        $gateways = \App\Models\PaymentGateway::where('active', 'Si')->get();
        return view('theme.backoffice.pages.cashreceipt.show', [
            'cashreceipt' => $cashreceipt,
            'gateways' => $gateways,
        ]);
    }

    public function edit(\App\Models\CashReceipt $cashreceipt)
    {
        return view('theme.backoffice.pages.cashreceipt.edit', [
            'cashreceipt' => $cashreceipt,
        ]);
    }

    public function update(Request $request, \App\Models\CashReceipt $cashreceipt)
    {
        $cashreceipt->my_update($request);
        alert()->success('Éxito','El recibo se ha actualizado.');
        return redirect()->route('backoffice.cashreceipt.index');
    }

    public function destroy(\App\Models\CashReceipt $cashreceipt)
    {
        $cashreceipt->delete();
        return response()->json(['success' => true, 'message' => "Recibo eliminado exitosamente."], 200);
    }

    public function restore()
    {
        return view('theme.backoffice.pages.cashreceipt.restore', [
            'receipts' => \App\Models\CashReceipt::onlyTrashed()->get(),
        ]);
    }

    public function make_restore($id)
    {
        $receipt = \App\Models\CashReceipt::onlyTrashed()->where('id', $id)->first();
        $receipt->restore();
        alert('Éxito','Recibo restaurado','success');
        return redirect()->route('backoffice.cashreceipt.index');
    }

    public function pdf(\App\Models\CashReceipt $cashreceipt)
    {
        $pdf = \PDF::loadView('theme.backoffice.pages.cashreceipt.pdf', compact('cashreceipt'))->setPaper('letter', 'portrait');
        return $pdf->stream('receipt-'.$cashreceipt->id.'.pdf');
    }
}
