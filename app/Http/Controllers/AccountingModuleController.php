<?php

namespace App\Http\Controllers;

use App\Models\AccAccount;
use App\Models\AccJournalEntry;
use App\Models\AccVoucher;
use App\Models\Agency;
use App\Models\Property;
use App\Models\User;
use App\Services\AccountingSchemaService;
use App\Services\AccountingService;
use App\Services\SystemModuleService;
use App\Support\BarcodeService;
use Illuminate\Http\Request;

class AccountingModuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function authorizeAccounting(): void
    {
        $user = auth()->user();
        if (!$user || (!$user->has_role(config('app.administrador_role')) && !$user->has_role(config('app.secretario_role')))) {
            abort(403, 'Acceso restringido al módulo de Contabilidad.');
        }
        AccountingSchemaService::ensureSchemaReady();
    }

    /**
     * Dashboard Ejecutivo de Contabilidad (PUC Colombia · NIIF Pymes).
     */
    public function index(Request $request)
    {
        $this->authorizeAccounting();

        $from = $request->input('from', date('Y-01-01'));
        $to = $request->input('to', date('Y-12-31'));

        $statements = AccountingService::financialStatements($from, $to);
        $recentEntries = AccJournalEntry::with('lines.account')->orderByDesc('entry_date')->orderByDesc('id')->limit(10)->get();
        $pendingCxc = AccVoucher::whereIn('voucher_type', ['cxc_ingreso', 'factura_venta'])
            ->whereIn('status', ['pendiente', 'parcial', 'vencida'])
            ->sum('balance_due');
        $pendingCxp = AccVoucher::whereIn('voucher_type', ['cxp_gasto', 'cuenta_cobro'])
            ->whereIn('status', ['pendiente', 'parcial', 'vencida'])
            ->sum('balance_due');
        $entriesCount = AccJournalEntry::where('status', 'contabilizado')->count();
        $accountsCount = AccAccount::where('active', 'Si')->count();

        return view('theme.backoffice.pages.contabilidad.index', [
            'from' => $from,
            'to' => $to,
            'statements' => $statements,
            'recentEntries' => $recentEntries,
            'pendingCxc' => $pendingCxc,
            'pendingCxp' => $pendingCxp,
            'entriesCount' => $entriesCount,
            'accountsCount' => $accountsCount,
            'classes' => AccountingService::ACCOUNT_CLASSES,
        ]);
    }

    // =========================================================================
    // 1. PLAN ÚNICO DE CUENTAS (PUC COLOMBIA)
    // =========================================================================

    public function puc(Request $request)
    {
        $this->authorizeAccounting();

        $query = AccAccount::orderBy('code', 'ASC');
        if ($request->filled('account_class')) {
            $query->where('account_class', (int) $request->input('account_class'));
        }

        return view('theme.backoffice.pages.contabilidad.puc', [
            'accounts' => $query->get(),
            'classes' => AccountingService::ACCOUNT_CLASSES,
            'selectedClass' => $request->input('account_class'),
        ]);
    }

    public function storeAccount(Request $request)
    {
        $this->authorizeAccounting();
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:acc_accounts,code',
            'name' => 'required|string|max:180',
            'account_class' => 'required|integer|min:1|max:6',
            'nature' => 'required|in:debito,credito',
            'parent_code' => 'nullable|string|max:20',
            'tax_type' => 'nullable|string|max:40',
            'description' => 'nullable|string',
        ]);

        $acc = AccAccount::create(array_merge($data, [
            'is_auxiliary' => true,
            'allows_movements' => true,
            'active' => 'Si',
        ]));

        SystemModuleService::log('contabilidad', 'crear_cuenta_puc', "Cuenta PUC {$acc->code} - {$acc->name} creada");
        alert()->success('Cuenta PUC Creada', "{$acc->code} · {$acc->name} agregada al Plan Único de Cuentas.");
        return redirect()->route('backoffice.contabilidad.puc');
    }

    public function toggleAccount($id)
    {
        $this->authorizeAccounting();
        $acc = AccAccount::findOrFail($id);
        $acc->active = $acc->active === 'Si' ? 'No' : 'Si';
        $acc->save();
        alert()->success('Actualizada', "Cuenta {$acc->code} ahora está: {$acc->active}.");
        return redirect()->route('backoffice.contabilidad.puc');
    }

    // =========================================================================
    // 2. LIBRO DIARIO Y COMPROBANTES CONTABLES (PARTIDA DOBLE)
    // =========================================================================

    public function entries(Request $request)
    {
        $this->authorizeAccounting();

        $query = AccJournalEntry::with('lines.account')->orderByDesc('entry_date')->orderByDesc('id');
        if ($request->filled('entry_type')) {
            $query->where('entry_type', $request->input('entry_type'));
        }
        if ($request->filled('from')) {
            $query->where('entry_date', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->where('entry_date', '<=', $request->input('to'));
        }

        return view('theme.backoffice.pages.contabilidad.entries', [
            'entries' => $query->limit(250)->get(),
            'accounts' => AccAccount::where('active', 'Si')->where('allows_movements', true)->orderBy('code')->get(),
            'users' => User::where('active', 'Si')->orderBy('fullname')->get(),
            'properties' => Property::orderByDesc('id')->limit(200)->get(['id', 'code', 'title']),
        ]);
    }

    public function storeEntry(Request $request)
    {
        $this->authorizeAccounting();

        $request->validate([
            'entry_type' => 'required|in:diario,ingreso,egreso,nomina,ajuste,cierre',
            'entry_date' => 'required|date',
            'description' => 'required|string|max:500',
            'lines' => 'required|array|min:2',
        ]);

        try {
            $user = $request->filled('third_party_user_id') ? User::find($request->input('third_party_user_id')) : null;
            $entry = AccountingService::createBalancedEntry([
                'entry_type' => $request->input('entry_type'),
                'entry_date' => $request->input('entry_date'),
                'reference' => $request->input('reference'),
                'third_party_user_id' => $user ? $user->id : null,
                'third_party_name' => $request->input('third_party_name') ?: ($user ? $user->fullname : null),
                'third_party_doc' => $request->input('third_party_doc') ?: ($user ? $user->document : null),
                'property_id' => $request->input('property_id') ?: null,
                'description' => $request->input('description'),
                'source_module' => 'manual',
            ], (array) $request->input('lines', []));

            SystemModuleService::log('contabilidad', 'crear_comprobante', "Comprobante {$entry->code} contabilizado por $" . number_format($entry->total_debit, 0, ',', '.'));
            alert()->success('Comprobante Contabilizado', "Asiento {$entry->code} registrado y cuadrado en partida doble ($" . number_format($entry->total_debit, 0, ',', '.') . ').');
            return redirect()->route('backoffice.contabilidad.entries');
        } catch (\Throwable $e) {
            alert()->error('Error de Partida Doble', $e->getMessage());
            return back()->withInput();
        }
    }

    public function voidEntry($id)
    {
        $this->authorizeAccounting();
        $entry = AccJournalEntry::findOrFail($id);
        $entry->status = 'anulado';
        $entry->save();
        SystemModuleService::log('contabilidad', 'anular_comprobante', "Comprobante {$entry->code} anulado", 'warning');
        alert()->warning('Anulado', "Comprobante {$entry->code} marcado como anulado.");
        return redirect()->route('backoffice.contabilidad.entries');
    }

    public function printEntry($id)
    {
        $this->authorizeAccounting();
        $entry = AccJournalEntry::with(['lines.account', 'creator', 'property'])->findOrFail($id);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.backoffice.pages.contabilidad.print-entry', [
            'entry' => $entry,
            'agency' => $agency,
            'barcodeUri' => BarcodeService::toDataUri($entry->code, 2, 36, true, 12, 6),
            'qrUri' => BarcodeService::makeQrDataUri(route('backoffice.contabilidad.entries.print', $entry->id), 130),
        ]);
    }

    // =========================================================================
    // 3. CUENTAS POR COBRAR (CxC), FACTURAS Y GASTOS / CUENTAS POR PAGAR (CxP)
    // =========================================================================

    public function vouchers(Request $request)
    {
        $this->authorizeAccounting();

        $query = AccVoucher::with(['account', 'journalEntry', 'property'])->orderByDesc('issue_date')->orderByDesc('id');
        if ($request->filled('voucher_type')) {
            $query->where('voucher_type', $request->input('voucher_type'));
        }

        return view('theme.backoffice.pages.contabilidad.vouchers', [
            'vouchers' => $query->limit(250)->get(),
            'incomeAccounts' => AccAccount::where('active', 'Si')->where('account_class', 4)->orderBy('code')->get(),
            'expenseAccounts' => AccAccount::where('active', 'Si')->whereIn('account_class', [5, 6])->orderBy('code')->get(),
            'users' => User::where('active', 'Si')->orderBy('fullname')->get(),
            'properties' => Property::orderByDesc('id')->limit(200)->get(['id', 'code', 'title']),
        ]);
    }

    public function storeVoucher(Request $request)
    {
        $this->authorizeAccounting();

        $data = $request->validate([
            'voucher_type' => 'required|in:cxc_ingreso,factura_venta,cxp_gasto,cuenta_cobro',
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date',
            'third_party_user_id' => 'nullable|integer',
            'third_party_name' => 'required|string|max:180',
            'third_party_doc' => 'nullable|string|max:60',
            'property_id' => 'nullable|integer',
            'account_id' => 'required|integer|exists:acc_accounts,id',
            'concept' => 'required|string|max:255',
            'subtotal' => 'required|numeric|min:1',
            'iva_rate' => 'nullable|numeric|min:0|max:25',
            'retefuente_rate' => 'nullable|numeric|min:0|max:20',
            'reteica_rate' => 'nullable|numeric|min:0|max:5',
            'payment_method' => 'nullable|string|max:60',
            'mark_paid' => 'nullable',
            'auto_post' => 'nullable',
            'notes' => 'nullable|string',
        ]);

        $subtotal = round((float) $data['subtotal'], 2);
        $ivaRate = (float) ($data['iva_rate'] ?? 0);
        $rfRate = (float) ($data['retefuente_rate'] ?? 0);
        $riRate = (float) ($data['reteica_rate'] ?? 0);

        $ivaAmt = round($subtotal * ($ivaRate / 100), 2);
        $rfAmt = round($subtotal * ($rfRate / 100), 2);
        $riAmt = round($subtotal * ($riRate / 100), 2);
        $total = round($subtotal + $ivaAmt - $rfAmt - $riAmt, 2);

        $markPaid = $request->boolean('mark_paid');
        $voucher = AccVoucher::create([
            'code' => AccVoucher::generateCode($data['voucher_type']),
            'voucher_type' => $data['voucher_type'],
            'issue_date' => $data['issue_date'],
            'due_date' => $data['due_date'] ?? null,
            'third_party_user_id' => $data['third_party_user_id'] ?? null,
            'third_party_name' => $data['third_party_name'],
            'third_party_doc' => $data['third_party_doc'] ?? null,
            'property_id' => $data['property_id'] ?? null,
            'account_id' => $data['account_id'],
            'concept' => $data['concept'],
            'subtotal' => $subtotal,
            'iva_rate' => $ivaRate,
            'iva_amount' => $ivaAmt,
            'retefuente_rate' => $rfRate,
            'retefuente_amount' => $rfAmt,
            'reteica_rate' => $riRate,
            'reteica_amount' => $riAmt,
            'total_amount' => $total,
            'paid_amount' => $markPaid ? $total : 0,
            'balance_due' => $markPaid ? 0 : $total,
            'payment_method' => $data['payment_method'] ?? 'Transferencia Bancaria',
            'status' => $markPaid ? 'pagada' : 'pendiente',
            'notes' => $data['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        $msg = "Documento {$voucher->code} registrado por $" . number_format($voucher->total_amount, 0, ',', '.');
        if ($request->boolean('auto_post', true)) {
            try {
                $entry = AccountingService::postVoucher($voucher, $markPaid);
                $msg .= " · Contabilizado en {$entry->code}.";
            } catch (\Throwable $e) {
                $msg .= ' (Pendiente asiento: ' . $e->getMessage() . ')';
            }
        }

        SystemModuleService::log('contabilidad', 'registrar_documento', $msg);
        alert()->success('Documento Guardado', $msg);
        return redirect()->route('backoffice.contabilidad.vouchers');
    }

    public function payVoucher($id)
    {
        $this->authorizeAccounting();
        $voucher = AccVoucher::with('account')->findOrFail($id);
        if ($voucher->status === 'pagada') {
            alert()->info('Ya pagado', "El documento {$voucher->code} ya figura pagado.");
            return redirect()->route('backoffice.contabilidad.vouchers');
        }

        $isIncome = in_array($voucher->voucher_type, ['cxc_ingreso', 'factura_venta'], true);
        try {
            if (!$voucher->journal_entry_id) {
                AccountingService::postVoucher($voucher, true);
            } else {
                // Asiento de cancelación CxC o CxP contra Bancos (111005)
                $lines = $isIncome
                    ? [
                        ['account_code' => '111005', 'debit' => $voucher->balance_due, 'credit' => 0, 'detail' => 'Recaudo cartera ' . $voucher->code],
                        ['account_code' => '130505', 'debit' => 0, 'credit' => $voucher->balance_due, 'detail' => 'Cancelación CxC ' . $voucher->code],
                    ]
                    : [
                        ['account_code' => '220505', 'debit' => $voucher->balance_due, 'credit' => 0, 'detail' => 'Cancelación CxP ' . $voucher->code],
                        ['account_code' => '111005', 'debit' => 0, 'credit' => $voucher->balance_due, 'detail' => 'Egreso pago ' . $voucher->code],
                    ];
                AccountingService::createBalancedEntry([
                    'entry_type' => $isIncome ? 'ingreso' : 'egreso',
                    'entry_date' => date('Y-m-d'),
                    'reference' => $voucher->code,
                    'third_party_name' => $voucher->third_party_name,
                    'third_party_doc' => $voucher->third_party_doc,
                    'source_module' => $isIncome ? 'factura_cxc' : 'gasto_cxp',
                    'source_id' => $voucher->id,
                    'description' => ($isIncome ? 'Recaudo efectivo ' : 'Pago efectivo ') . $voucher->code,
                ], $lines);

                $voucher->paid_amount = $voucher->total_amount;
                $voucher->balance_due = 0;
                $voucher->status = 'pagada';
                $voucher->save();
            }

            SystemModuleService::log('contabilidad', 'pagar_documento', "Documento {$voucher->code} marcado como pagado y contabilizado");
            alert()->success('Pagado y Contabilizado', "Documento {$voucher->code} liquidado contra Bancos (111005).");
        } catch (\Throwable $e) {
            alert()->error('Error contable', $e->getMessage());
        }

        return redirect()->route('backoffice.contabilidad.vouchers');
    }

    public function destroyVoucher($id)
    {
        $this->authorizeAccounting();
        $voucher = AccVoucher::findOrFail($id);
        $voucher->delete();
        alert()->success('Eliminado', 'Documento eliminado.');
        return redirect()->route('backoffice.contabilidad.vouchers');
    }

    public function syncTreasury()
    {
        $this->authorizeAccounting();
        $res = AccountingService::syncFromTreasury();
        $total = $res['payments'] + $res['receipts'];
        SystemModuleService::log('contabilidad', 'sincronizar_tesoreria', "Sincronizados {$res['payments']} pagos y {$res['receipts']} recibos de caja al PUC");
        alert()->success(
            'Sincronización Completada',
            $total > 0
                ? "Se contabilizaron {$res['payments']} pagos de pasarelas y {$res['receipts']} recibos de caja en el Libro Diario."
                : 'Todos los recaudos y recibos de caja ya se encontraban sincronizados en el Libro Diario.'
        );
        return redirect()->route('backoffice.contabilidad.index');
    }

    // =========================================================================
    // 4. ESTADOS FINANCIEROS Y REPORTES OFICIALES (P&G, BALANCE GENERAL, PRUEBA)
    // =========================================================================

    public function reports(Request $request)
    {
        $this->authorizeAccounting();
        $from = $request->input('from', date('Y-01-01'));
        $to = $request->input('to', date('Y-12-31'));

        return view('theme.backoffice.pages.contabilidad.reports', [
            'from' => $from,
            'to' => $to,
            'statements' => AccountingService::financialStatements($from, $to),
            'classes' => AccountingService::ACCOUNT_CLASSES,
        ]);
    }

    public function printReports(Request $request)
    {
        $this->authorizeAccounting();
        $from = $request->input('from', date('Y-01-01'));
        $to = $request->input('to', date('Y-12-31'));
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $reportCode = 'EF-' . date('Ymd');

        return view('theme.backoffice.pages.contabilidad.print-reports', [
            'from' => $from,
            'to' => $to,
            'agency' => $agency,
            'statements' => AccountingService::financialStatements($from, $to),
            'classes' => AccountingService::ACCOUNT_CLASSES,
            'reportCode' => $reportCode,
            'barcodeUri' => BarcodeService::toDataUri($reportCode, 2, 34, true, 10, 5),
        ]);
    }
}
