<?php

namespace App\Http\Controllers;

use App\Models\CashReceipt;
use App\Models\PaymentGateway;
use App\Models\SignatureEnvelope;
use App\Services\CorporateSignatureService;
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
            $receipts = CashReceipt::latest('id')->get();
            return \DataTables::of($receipts)->addIndexColumn()
                ->addColumn('action', function ($receipt) {
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="' . route('backoffice.cashreceipt.show', $receipt) . '" data-id="' . $receipt->id . '" class="dt-button text-black">Ver</a>';
                    $actions .= '<a target="_blank" href="' . route('backoffice.cashreceipt.pdf', $receipt) . '" class="dt-button text-black">Pdf</a>';
                    $actions .= '<a href="' . route('backoffice.juridica.firmas.create', ['source' => 'recibo_caja', 'id' => $receipt->id]) . '" class="dt-button text-black" title="Enviar a Firma Electrónica">Firmar</a>';
                    $actions .= '<a href="' . route('backoffice.cashreceipt.edit', $receipt) . '" data-id="' . $receipt->id . '" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="' . $receipt->id . '" data-id="' . $receipt->id . '" class="dt-button text-black botonEliminar">Eliminar</a>';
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

    public function store(Request $request, CashReceipt $cashreceipt)
    {
        $cashreceipt->store($request);
        alert()->success('Éxito', 'El recibo se ha creado.');
        return redirect()->route('backoffice.cashreceipt.index');
    }

    public function show(CashReceipt $cashreceipt)
    {
        $gateways = PaymentGateway::where('active', 'Si')->get();
        $managerSig = CorporateSignatureService::payload();
        $logoDataUri = CorporateSignatureService::longLogoDataUri();

        $signatureEnvelopes = collect();
        try {
            SignatureEnvelope::ensureSchemaReady();
            $signatureEnvelopes = SignatureEnvelope::with('signers')
                ->where('signable_type', CashReceipt::class)
                ->where('signable_id', $cashreceipt->id)
                ->latest('id')
                ->get();
        } catch (\Throwable $e) {
            $signatureEnvelopes = collect();
        }

        return view('theme.backoffice.pages.cashreceipt.show', [
            'cashreceipt' => $cashreceipt,
            'gateways' => $gateways,
            'managerSig' => $managerSig,
            'logoDataUri' => $logoDataUri,
            'signatureEnvelopes' => $signatureEnvelopes,
        ]);
    }

    public function edit(CashReceipt $cashreceipt)
    {
        return view('theme.backoffice.pages.cashreceipt.edit', [
            'cashreceipt' => $cashreceipt,
        ]);
    }

    public function update(Request $request, CashReceipt $cashreceipt)
    {
        $cashreceipt->my_update($request);
        alert()->success('Éxito', 'El recibo se ha actualizado.');
        return redirect()->route('backoffice.cashreceipt.index');
    }

    public function destroy(CashReceipt $cashreceipt)
    {
        $cashreceipt->delete();
        return response()->json(['success' => true, 'message' => 'Recibo eliminado exitosamente.'], 200);
    }

    public function restore()
    {
        return view('theme.backoffice.pages.cashreceipt.restore', [
            'receipts' => CashReceipt::onlyTrashed()->get(),
        ]);
    }

    public function make_restore($id)
    {
        $receipt = CashReceipt::onlyTrashed()->where('id', $id)->firstOrFail();
        $receipt->restore();
        alert('Éxito', 'Recibo restaurado', 'success');
        return redirect()->route('backoffice.cashreceipt.index');
    }

    public function pdf(CashReceipt $cashreceipt)
    {
        $managerSig = CorporateSignatureService::payload();
        $logoDataUri = CorporateSignatureService::longLogoDataUri();

        $pdf = \PDF::loadView('theme.backoffice.pages.cashreceipt.pdf', compact('cashreceipt', 'managerSig', 'logoDataUri'))
            ->setPaper('letter', 'portrait')
            ->setWarnings(false)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'defaultFont' => 'DejaVu Sans',
            ]);

        return $pdf->stream('Recibo-Caja-CMI-' . str_pad((string) $cashreceipt->id, 5, '0', STR_PAD_LEFT) . '.pdf');
    }
}
