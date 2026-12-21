<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\CashReceipt;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\Property;
use App\Models\User;
use App\Services\ColombiaPaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        ColombiaPaymentGatewayService::ensureSchemaReady();

        if ($request->ajax()) {
            $query = Payment::withTrashed()
                ->with(['gateway', 'property'])
                ->orderBy('id', 'DESC');

            if ($request->filled('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }
            if ($request->filled('gateway_id') && $request->gateway_id !== 'all') {
                $query->where('payment_gateway_id', (int) $request->gateway_id);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('reference_col', function (Payment $p) {
                    $ref = $p->reference ?: ('PAG-' . str_pad((string) $p->id, 5, '0', STR_PAD_LEFT));
                    $gwRef = !empty($p->gateway_reference)
                        ? '<div style="font-size:11px;color:#64748b;">Ref. Pasarela: ' . e($p->gateway_reference) . '</div>'
                        : '';
                    return '<strong style="color:#0f172a;font-family:monospace;font-size:12.5px;">' . e($ref) . '</strong>' . $gwRef;
                })
                ->addColumn('payer_col', function (Payment $p) {
                    $doc = trim(($p->type_document ? $p->type_document . ' ' : '') . ($p->document_number ?? ''));
                    $sub = implode(' · ', array_filter([$doc, $p->phone, $p->email]));
                    return '<div style="text-align:left;">'
                        . '<strong style="color:#0f172a;">' . e($p->name ?: 'Sin nombre') . '</strong>'
                        . ($p->trashed() ? ' <span style="background:#fee2e2;color:#991b1b;padding:1px 6px;border-radius:999px;font-size:10px;font-weight:700;">Eliminado</span>' : '')
                        . ($sub ? '<div style="font-size:11.5px;color:#64748b;">' . e($sub) . '</div>' : '')
                        . '</div>';
                })
                ->addColumn('concept_col', function (Payment $p) {
                    $prop = $p->property ? '<div style="font-size:11px;color:#1b5e20;font-weight:700;">Inmueble: ' . e($p->property->code) . '</div>' : '';
                    return '<div style="text-align:left;"><strong>' . e($p->concept ?: 'Sin concepto') . '</strong>' . $prop . '</div>';
                })
                ->addColumn('gateway_col', function (Payment $p) {
                    $gwName = optional($p->gateway)->name ?: ($p->gateway_code ? ucfirst($p->gateway_code) : 'Manual');
                    $method = $p->payment_method ? '<div style="font-size:11px;color:#64748b;">' . e($p->payment_method) . '</div>' : '';
                    $file = $p->receiptUrl()
                        ? '<div><a href="' . e($p->receiptUrl()) . '" target="_blank" style="font-size:11px;color:#0284c7;font-weight:700;">📎 Ver soporte</a></div>'
                        : '';
                    return '<div><span style="font-weight:700;color:#1e293b;font-size:12.5px;">' . e($gwName) . '</span>' . $method . $file . '</div>';
                })
                ->addColumn('amount_col', function (Payment $p) {
                    return '<strong style="color:#14532d;font-size:13.5px;white-space:nowrap;">' . e($p->formattedAmount()) . '</strong>';
                })
                ->addColumn('status_col', function (Payment $p) {
                    $m = $p->statusMeta();
                    return '<span style="display:inline-flex;align-items:center;gap:4px;background:' . $m['badge_bg'] . ';color:' . $m['badge_color'] . ';padding:4px 10px;border-radius:999px;font-size:11.5px;font-weight:800;white-space:nowrap;">'
                        . '<i class="material-icons" style="font-size:14px;">' . $m['icon'] . '</i> ' . e($m['label'])
                        . '</span>';
                })
                ->addColumn('date_col', function (Payment $p) {
                    return e($p->payment_date ?: optional($p->created_at)->format('Y-m-d'));
                })
                ->addColumn('action', function (Payment $p) {
                    $actions = '<div class="divAcciones" style="display:flex;gap:4px;justify-content:center;flex-wrap:wrap;">';
                    $actions .= '<a href="' . route('backoffice.payment.show', $p) . '" class="btn btn-small blue darken-1 white-text" title="Ver detalle" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">visibility</i></a>';
                    $actions .= '<a href="' . route('backoffice.payment.receipt', $p) . '" target="_blank" class="btn btn-small teal darken-2 white-text" title="Comprobante imprimible" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">print</i></a>';
                    if (!$p->trashed() && $p->status !== 'approved') {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $p->id . '" data-status="approved" class="btn btn-small green darken-2 white-text btnQuickStatus" title="Aprobar pago" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">check</i></a>';
                    }
                    $actions .= '<a href="' . route('backoffice.payment.edit', $p) . '" class="btn btn-small amber darken-2 white-text" title="Editar" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">edit</i></a>';
                    if ($p->trashed()) {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $p->id . '" class="btn btn-small green white-text botonRestaurar" title="Restaurar" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">restore</i></a>';
                    } else {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $p->id . '" class="btn btn-small red darken-1 white-text botonEliminar" title="Eliminar" style="padding:0 8px;"><i class="material-icons" style="font-size:16px;">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['reference_col', 'payer_col', 'concept_col', 'gateway_col', 'amount_col', 'status_col', 'action'])
                ->make(true);
        }

        $stats = [
            'approved_total' => (float) Payment::where('status', 'approved')->sum('amount'),
            'approved_count' => Payment::where('status', 'approved')->count(),
            'in_review_count' => Payment::where('status', 'in_review')->count(),
            'pending_count' => Payment::where('status', 'pending')->count(),
            'month_total' => (float) Payment::where('status', 'approved')
                ->whereYear('created_at', date('Y'))
                ->whereMonth('created_at', date('m'))
                ->sum('amount'),
            'total_count' => Payment::count(),
        ];

        $gateways = PaymentGateway::orderBy('display_order', 'ASC')->orderBy('name', 'ASC')->get();

        return view('theme.backoffice.pages.payment.index', compact('stats', 'gateways'));
    }

    public function create()
    {
        $payment = new Payment([
            'payment_date' => date('Y-m-d'),
            'status' => 'approved',
            'currency' => 'COP',
            'reference' => Payment::generateReference(),
        ]);
        return view('theme.backoffice.pages.payment.create', $this->formLookups($payment));
    }

    public function store(Request $request)
    {
        $data = $this->validatePayment($request);
        if (empty($data['reference'])) {
            $data['reference'] = Payment::generateReference();
        }
        if ($data['status'] === 'approved' && empty($data['paid_at'])) {
            $data['paid_at'] = now();
        }

        if (!empty($data['payment_gateway_id'])) {
            $gw = PaymentGateway::find($data['payment_gateway_id']);
            if ($gw) {
                $data['gateway_code'] = $gw->resolvedCode();
            }
        }

        if ($request->hasFile('receipt_file')) {
            $data['receipt_file'] = $this->storeReceiptFile($request->file('receipt_file'));
        }

        $payment = Payment::create($data);

        // Si se creó aprobado y vinculado a un recibo de caja, descontar saldo
        if ($payment->status === 'approved' && !empty($payment->cash_receipt_id)) {
            $receipt = $payment->cashReceipt;
            if ($receipt && $receipt->balance > 0) {
                $receipt->payment = (float) $receipt->payment + (float) $payment->amount;
                $receipt->balance = max(0, (float) $receipt->balance - (float) $payment->amount);
                $receipt->save();
            }
        }

        alert()->success('Éxito', 'El pago/recaudo ' . $payment->reference . ' se registró correctamente.');
        return redirect()->route('backoffice.payment.show', $payment);
    }

    public function show($id)
    {
        $payment = Payment::withTrashed()->with(['user', 'property', 'gateway', 'cashReceipt'])->findOrFail($id);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        return view('theme.backoffice.pages.payment.show', compact('payment', 'agency'));
    }

    public function edit($id)
    {
        $payment = Payment::withTrashed()->findOrFail($id);
        return view('theme.backoffice.pages.payment.edit', $this->formLookups($payment));
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::withTrashed()->findOrFail($id);
        $wasApproved = $payment->status === 'approved';
        $data = $this->validatePayment($request);

        if (!empty($data['payment_gateway_id'])) {
            $gw = PaymentGateway::find($data['payment_gateway_id']);
            if ($gw) {
                $data['gateway_code'] = $gw->resolvedCode();
            }
        }
        if ($data['status'] === 'approved' && empty($payment->paid_at)) {
            $data['paid_at'] = now();
        }
        if ($request->hasFile('receipt_file')) {
            $data['receipt_file'] = $this->storeReceiptFile($request->file('receipt_file'));
        }

        $payment->update($data);

        if (!$wasApproved && $payment->status === 'approved' && !empty($payment->cash_receipt_id)) {
            $receipt = $payment->cashReceipt;
            if ($receipt && $receipt->balance > 0) {
                $receipt->payment = (float) $receipt->payment + (float) $payment->amount;
                $receipt->balance = max(0, (float) $receipt->balance - (float) $payment->amount);
                $receipt->save();
            }
        }

        alert()->success('Éxito', 'El pago/recaudo se actualizó correctamente.');
        return redirect()->route('backoffice.payment.show', $payment);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,in_review,pending,rejected,cancelled',
        ]);

        $payment = Payment::findOrFail($id);
        ColombiaPaymentGatewayService::applyGatewayStatus($payment, $request->input('status'));

        $meta = $payment->statusMeta();
        return response()->json([
            'success' => true,
            'status' => $payment->status,
            'label' => $meta['label'],
            'message' => 'Estado del pago actualizado a "' . $meta['label'] . '".',
        ]);
    }

    public function receipt($id)
    {
        $payment = Payment::withTrashed()->with(['user', 'property', 'gateway', 'cashReceipt'])->findOrFail($id);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        return view('theme.backoffice.pages.payment.receipt', compact('payment', 'agency'));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return response()->json(['success' => true, 'message' => 'Recaudo movido a la papelera exitosamente.'], 200);
    }

    public function restore($id)
    {
        $payment = Payment::withTrashed()->findOrFail($id);
        $payment->restore();
        return response()->json(['success' => true, 'message' => 'Recaudo restaurado exitosamente.'], 200);
    }

    private function formLookups(Payment $payment): array
    {
        return [
            'payment' => $payment,
            'users' => User::orderBy('fullname', 'ASC')->orderBy('name', 'ASC')->take(300)->get(),
            'properties' => Property::orderBy('code', 'DESC')->take(250)->get(),
            'gateways' => PaymentGateway::orderBy('display_order', 'ASC')->orderBy('name', 'ASC')->get(),
            'cashReceipts' => CashReceipt::orderBy('id', 'DESC')->take(120)->get(),
            'concepts' => Payment::CONCEPTS,
        ];
    }

    private function validatePayment(Request $request): array
    {
        return $request->validate([
            'reference' => 'nullable|string|max:80',
            'user_id' => 'nullable|integer',
            'property_id' => 'nullable|integer',
            'payment_gateway_id' => 'nullable|integer',
            'cash_receipt_id' => 'nullable|integer',
            'gateway_reference' => 'nullable|string|max:120',
            'payment_method' => 'nullable|string|max:80',
            'type_document' => 'nullable|string|max:30',
            'document_number' => 'nullable|string|max:40',
            'name' => 'required|string|max:180',
            'email' => 'nullable|email|max:180',
            'phone' => 'nullable|string|max:40',
            'concept' => 'required|string|max:255',
            'amount' => 'required|numeric|min:100',
            'payment_date' => 'required|date',
            'status' => 'required|in:approved,in_review,pending,rejected,cancelled',
            'observations' => 'nullable|string|max:2000',
            'receipt_file' => 'nullable|file|cmi_image_or_doc:pdf|max:20480',
        ], [
            'name.required' => 'Ingresa el nombre del pagador.',
            'concept.required' => 'Ingresa el concepto del pago.',
            'amount.required' => 'Ingresa el monto del pago.',
            'amount.min' => 'El monto mínimo permitido es $100 COP.',
            'payment_date.required' => 'Selecciona la fecha del pago.',
            'receipt_file.cmi_image_or_doc' => 'El soporte debe ser JPG, PNG, WEBP, DNG o PDF (máx. 20 MB).',
        ]);
    }

    private function storeReceiptFile($file): string
    {
        $dir = public_path('payments/receipts');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $base = 'soporte_' . date('Ymd_His') . '_' . uniqid();
        if ($ext === 'pdf') {
            $filename = $base . '.pdf';
            $file->move($dir, $filename);
            return $filename;
        }
        return \App\Support\ImageUploadHelper::moveAndProcess($file, $dir, $base, [
            'max_width' => 1600,
            'max_height' => null,
            'quality' => 88,
        ]);
    }
}
