<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\PaymentGateway;
use App\Models\TypeAccountBank;
use App\Services\ColombiaPaymentGatewayService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PaymentGatewayController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        if (!$request->ajax()) {
            ColombiaPaymentGatewayService::seedColombiaDefaults(false);
        }

        if ($request->ajax()) {
            $gateways = PaymentGateway::withTrashed()
                ->orderBy('display_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->get();

            return DataTables::of($gateways)
                ->addIndexColumn()
                ->addColumn('provider_badge', function (PaymentGateway $g) {
                    $meta = $g->providerMeta();
                    $cat = $g->isOnlineGateway() ? 'Pasarela Online' : 'Canal Directo';
                    $methods = implode(' · ', array_slice($g->methodsList(), 0, 3));
                    return '<div style="display:flex;align-items:center;gap:10px;text-align:left;">'
                        . '<span style="width:36px;height:36px;border-radius:10px;background:' . e($meta['color']) . ';color:#fff;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">'
                        . '<i class="material-icons" style="font-size:19px;">' . e($meta['material_icon'] ?? 'payment') . '</i>'
                        . '</span>'
                        . '<div>'
                        . '<strong style="color:#0f172a;font-size:13.5px;">' . e($g->name) . '</strong>'
                        . ($g->trashed() ? ' <span style="background:#fee2e2;color:#991b1b;padding:2px 7px;border-radius:999px;font-size:10px;font-weight:700;">En papelera</span>' : '')
                        . '<div style="font-size:11.5px;color:#64748b;">' . e($cat) . ' · ' . e($methods) . '</div>'
                        . '</div></div>';
                })
                ->addColumn('readiness', function (PaymentGateway $g) {
                    $info = $g->readinessSummary();
                    if ($info['ready']) {
                        return '<span style="display:inline-flex;align-items:center;gap:4px;background:#dcfce7;color:#166534;padding:4px 10px;border-radius:999px;font-size:11.5px;font-weight:700;">'
                            . '<i class="material-icons" style="font-size:14px;">check_circle</i> Lista</span>';
                    }
                    $miss = e(implode(', ', $info['missing']));
                    return '<span title="Falta: ' . $miss . '" style="display:inline-flex;align-items:center;gap:4px;background:#fef3c7;color:#92400e;padding:4px 10px;border-radius:999px;font-size:11.5px;font-weight:700;">'
                        . '<i class="material-icons" style="font-size:14px;">warning</i> Faltan datos</span>';
                })
                ->addColumn('mode_badge', function (PaymentGateway $g) {
                    if ($g->isManualGateway()) {
                        return '<span style="background:#f1f5f9;color:#475569;padding:4px 10px;border-radius:999px;font-size:11.5px;font-weight:700;">Directo</span>';
                    }
                    $isTest = $g->test_mode === 'Si';
                    $bg = $isTest ? '#fef3c7' : '#dcfce7';
                    $fg = $isTest ? '#92400e' : '#166534';
                    $lbl = $isTest ? 'Pruebas (Sandbox)' : 'Producción (Live)';
                    return '<button type="button" class="btnToggleMode" data-id="' . $g->id . '" style="border:none;cursor:pointer;background:' . $bg . ';color:' . $fg . ';padding:4px 10px;border-radius:999px;font-size:11.5px;font-weight:700;">' . $lbl . '</button>';
                })
                ->addColumn('active_badge', function (PaymentGateway $g) {
                    $isOn = $g->active === 'Si' && !$g->trashed();
                    $bg = $isOn ? '#dcfce7' : '#f1f5f9';
                    $fg = $isOn ? '#166534' : '#64748b';
                    $lbl = $isOn ? 'Activa en Web' : 'Inactiva';
                    return '<button type="button" class="btnToggleActive" data-id="' . $g->id . '" ' . ($g->trashed() ? 'disabled' : '') . ' style="border:none;cursor:pointer;background:' . $bg . ';color:' . $fg . ';padding:4px 10px;border-radius:999px;font-size:11.5px;font-weight:700;">' . $lbl . '</button>';
                })
                ->addColumn('action', function (PaymentGateway $gateway) {
                    $actions = '<div class="divAcciones" style="display:flex;gap:5px;justify-content:center;flex-wrap:wrap;">';
                    $actions .= '<a href="' . route('backoffice.paymentgateway.show', $gateway) . '" class="btn btn-small blue darken-1 white-text" title="Ver detalles" style="padding:0 9px;"><i class="material-icons" style="font-size:16px;">visibility</i></a>';
                    $actions .= '<a href="' . route('backoffice.paymentgateway.edit', $gateway) . '" class="btn btn-small amber darken-2 white-text" title="Configurar" style="padding:0 9px;"><i class="material-icons" style="font-size:16px;">settings</i></a>';
                    if ($gateway->trashed()) {
                        $actions .= '<a href="javascript:void(0)" data-name="' . e($gateway->name) . '" data-id="' . $gateway->id . '" class="btn btn-small green darken-1 white-text botonRestaurar" title="Restaurar" style="padding:0 9px;"><i class="material-icons" style="font-size:16px;">restore</i></a>';
                    } else {
                        $actions .= '<a href="javascript:void(0)" data-name="' . e($gateway->name) . '" data-id="' . $gateway->id . '" class="btn btn-small red darken-1 white-text botonEliminar" title="Eliminar" style="padding:0 9px;"><i class="material-icons" style="font-size:16px;">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['provider_badge', 'readiness', 'mode_badge', 'active_badge', 'action'])
                ->make(true);
        }

        $all = PaymentGateway::withTrashed()->get();
        $stats = [
            'total' => $all->count(),
            'active' => $all->whereNull('deleted_at')->where('active', 'Si')->count(),
            'ready' => $all->whereNull('deleted_at')->filter(fn($g) => $g->isReadyForCheckout())->count(),
            'production' => $all->whereNull('deleted_at')->where('active', 'Si')->where('test_mode', 'No')->count(),
        ];

        return view('theme.backoffice.pages.paymentgateway.index', compact('stats'));
    }

    public function create()
    {
        Bank::seedColombiaBanks(false);
        $catalog = ColombiaPaymentGatewayService::catalog();
        $paymentgateway = new PaymentGateway(['test_mode' => 'Si', 'active' => 'Si', 'display_order' => 10]);
        $banks = Bank::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $accountTypes = TypeAccountBank::where('active', 'Si')->orderBy('name', 'ASC')->get();
        return view('theme.backoffice.pages.paymentgateway.create', compact('catalog', 'paymentgateway', 'banks', 'accountTypes'));
    }

    public function store(Request $request)
    {
        $data = $this->validateGateway($request);
        $gateway = PaymentGateway::create($data);
        alert()->success('Éxito', 'La pasarela "' . $gateway->name . '" se creó correctamente.');
        return redirect()->route('backoffice.paymentgateway.show', $gateway);
    }

    public function show($id)
    {
        $paymentgateway = PaymentGateway::withTrashed()->findOrFail($id);
        $meta = $paymentgateway->providerMeta();
        $readiness = $paymentgateway->readinessSummary();
        $recentPayments = $paymentgateway->payments()->orderBy('id', 'DESC')->take(8)->get();

        return view('theme.backoffice.pages.paymentgateway.show', compact('paymentgateway', 'meta', 'readiness', 'recentPayments'));
    }

    public function edit($id)
    {
        Bank::seedColombiaBanks(false);
        $paymentgateway = PaymentGateway::withTrashed()->findOrFail($id);
        $catalog = ColombiaPaymentGatewayService::catalog();
        $banks = Bank::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $accountTypes = TypeAccountBank::where('active', 'Si')->orderBy('name', 'ASC')->get();
        return view('theme.backoffice.pages.paymentgateway.edit', compact('paymentgateway', 'catalog', 'banks', 'accountTypes'));
    }

    public function update(Request $request, $id)
    {
        $paymentgateway = PaymentGateway::withTrashed()->findOrFail($id);
        $data = $this->validateGateway($request);
        $paymentgateway->update($data);
        alert()->success('Éxito', 'La configuración de "' . $paymentgateway->name . '" fue actualizada.');
        return redirect()->route('backoffice.paymentgateway.show', $paymentgateway);
    }

    public function destroy(PaymentGateway $paymentgateway)
    {
        $paymentgateway->delete();
        return response()->json(['success' => true, 'message' => 'Pasarela de pago movida a la papelera.'], 200);
    }

    public function restore($id)
    {
        $paymentgateway = PaymentGateway::withTrashed()->findOrFail($id);
        $paymentgateway->restore();
        return response()->json(['success' => true, 'message' => 'Pasarela de pago restaurada exitosamente.'], 200);
    }

    public function toggleActive($id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        $gateway->active = $gateway->active === 'Si' ? 'No' : 'Si';
        $gateway->save();

        return response()->json([
            'success' => true,
            'active' => $gateway->active,
            'message' => $gateway->active === 'Si'
                ? 'Pasarela activada en la página pública de Pagos.'
                : 'Pasarela desactivada temporalmente.',
        ]);
    }

    public function toggleTestMode($id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        $gateway->test_mode = $gateway->test_mode === 'Si' ? 'No' : 'Si';
        $gateway->save();

        return response()->json([
            'success' => true,
            'test_mode' => $gateway->test_mode,
            'message' => $gateway->test_mode === 'Si'
                ? 'Pasarela cambiada a Modo Pruebas (Sandbox).'
                : 'Pasarela cambiada a Modo Producción (Live).',
        ]);
    }

    public function seedColombia()
    {
        $result = ColombiaPaymentGatewayService::seedColombiaDefaults(true);
        if ($result['created'] > 0) {
            alert()->success('¡Pasarelas de Colombia cargadas!', "Se agregaron {$result['created']} pasarelas colombianas listas para configurar ({$result['total']} en total).");
        } else {
            alert()->info('Catálogo completo', "Todas las pasarelas estándar de Colombia ya están registradas ({$result['total']} en total).");
        }
        return redirect()->route('backoffice.paymentgateway.index');
    }

    private function validateGateway(Request $request): array
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:150',
            'type' => 'nullable|string|max:80',
            'public_key' => 'nullable|string|max:255',
            'private_key' => 'nullable|string|max:255',
            'extra_key' => 'nullable|string|max:255',
            'merchant_id' => 'nullable|string|max:120',
            'account_id' => 'nullable|string|max:150',
            'integrity_secret' => 'nullable|string|max:255',
            'events_secret' => 'nullable|string|max:255',
            'payment_url' => 'nullable|url|max:500',
            'bank_name' => 'nullable|string|max:120',
            'account_type' => 'nullable|string|max:120',
            'account_holder' => 'nullable|string|max:200',
            'supported_methods' => 'nullable|string|max:500',
            'commission_note' => 'nullable|string|max:180',
            'test_mode' => 'required|in:Si,No',
            'active' => 'required|in:Si,No',
            'display_order' => 'nullable|integer|min:1|max:999',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
        ], [
            'code.required' => 'Selecciona el proveedor de la pasarela.',
            'name.required' => 'Ingresa el nombre visible de la pasarela.',
            'payment_url.url' => 'El enlace directo de pago debe ser una URL válida (https://...).',
        ]);

        $meta = ColombiaPaymentGatewayService::providerMeta($validated['code']);
        $validated['type'] = $validated['type'] ?: $meta['type'];
        $validated['display_order'] = $validated['display_order'] ?? ($meta['display_order'] ?? 10);

        if (!empty($validated['supported_methods'])) {
            $arr = array_values(array_filter(array_map('trim', explode(',', $validated['supported_methods']))));
            $validated['supported_methods'] = json_encode($arr, JSON_UNESCAPED_UNICODE);
        } else {
            $validated['supported_methods'] = json_encode($meta['methods'], JSON_UNESCAPED_UNICODE);
        }

        return $validated;
    }
}
