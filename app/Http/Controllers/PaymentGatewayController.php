<?php

namespace App\Http\Controllers;

use App\Models\PaymentGateway;
use App\Models\User;
use Illuminate\Http\Request;
use DataTables;

class PaymentGatewayController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        // $this->authorize('index', User::class); // Descomentar si se usa policy

        if ($request->ajax()) {
            $gateways = PaymentGateway::withTrashed()->get();
            return Datatables::of($gateways)->addIndexColumn()
                ->addColumn('action', function($gateway){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.paymentgateway.show", $gateway).'" data-id="'.$gateway->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.paymentgateway.edit", $gateway).'" data-id="'.$gateway->id.'" class="dt-button text-black">Editar</a>';
                    if ($gateway->trashed()) {
                        $actions .= '<a href="javascript:void(0)" data-name="'.htmlspecialchars($gateway->name, ENT_QUOTES, 'UTF-8').'" data-id="'.$gateway->id.'" class="dt-button text-black botonRestaurar">Restaurar</a>';
                    } else {
                        $actions .= '<a href="javascript:void(0)" data-name="'.htmlspecialchars($gateway->name, ENT_QUOTES, 'UTF-8').'" data-id="'.$gateway->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.paymentgateway.index');
    }

    public function create()
    {
        // $this->authorize('create', PaymentGateway::class);
        return view('theme.backoffice.pages.paymentgateway.create');
    }

    public function store(Request $request, PaymentGateway $paymentgateway)
    {
        $paymentgateway = $paymentgateway->store($request);
        return redirect()->route('backoffice.paymentgateway.show', $paymentgateway);
    }

    public function show(PaymentGateway $paymentgateway)
    {
        // $this->authorize('view', $paymentgateway);
        return view('theme.backoffice.pages.paymentgateway.show', [
            'paymentgateway' => PaymentGateway::withTrashed()->find($paymentgateway->id),
        ]);
    }

    public function edit(PaymentGateway $paymentgateway)
    {
        // $this->authorize('update', $paymentgateway);
        return view('theme.backoffice.pages.paymentgateway.edit', [
            'paymentgateway' => $paymentgateway,
        ]);
    }

    public function update(Request $request, PaymentGateway $paymentgateway)
    {
        $paymentgateway->my_update($request);
        return redirect()->route('backoffice.paymentgateway.show', $paymentgateway);
    }

    public function destroy(PaymentGateway $paymentgateway)
    {
        // $this->authorize('delete', $paymentgateway);
        $paymentgateway->delete();
        return response()->json(['success' => true, 'message' => "Pasarela de pago eliminada exitosamente."], 200);
    }
    
    public function restore($id)
    {
        // $this->authorize('restore', PaymentGateway::class);
        $paymentgateway = PaymentGateway::withTrashed()->findOrFail($id);
        $paymentgateway->restore();
        return response()->json(['success' => true, 'message' => "Pasarela de pago restaurada exitosamente."], 200);
    }
}
