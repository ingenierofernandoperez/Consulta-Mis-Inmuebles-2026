<?php

namespace App\Services;

use App\Models\AccAccount;
use App\Models\AccJournalEntry;
use App\Models\AccJournalLine;
use App\Models\AccVoucher;
use App\Models\CashReceipt;
use App\Models\HrPayroll;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Motor Contable de Partida Doble (PUC Colombia · NIIF Pymes):
 * - Crea asientos balanceados con validación estricta Débito == Crédito
 * - Contabiliza automáticamente nóminas RRHH (Ley 2466/2025)
 * - Sincroniza Recaudos/Pagos y Recibos de Caja existentes desde Tesorería
 * - Genera Balance de Prueba, Estado de Resultados (P&G), Balance General y Resumen Tributario 2026
 */
class AccountingService
{
    public const ACCOUNT_CLASSES = [
        1 => ['name' => 'Activo', 'nature' => 'debito', 'color' => '#15803d'],
        2 => ['name' => 'Pasivo', 'nature' => 'credito', 'color' => '#b91c1c'],
        3 => ['name' => 'Patrimonio', 'nature' => 'credito', 'color' => '#1d4ed8'],
        4 => ['name' => 'Ingresos', 'nature' => 'credito', 'color' => '#047857'],
        5 => ['name' => 'Gastos', 'nature' => 'debito', 'color' => '#b45309'],
        6 => ['name' => 'Costos', 'nature' => 'debito', 'color' => '#7c3aed'],
    ];

    /**
     * Crea un comprobante contable con validación obligatoria de partida doble.
     */
    public static function createBalancedEntry(array $header, array $lines): AccJournalEntry
    {
        AccountingSchemaService::ensureSchemaReady();

        $normalized = [];
        $totalDebit = 0.0;
        $totalCredit = 0.0;

        foreach ($lines as $line) {
            $debit = round(max(0, (float) ($line['debit'] ?? 0)), 2);
            $credit = round(max(0, (float) ($line['credit'] ?? 0)), 2);
            if ($debit <= 0 && $credit <= 0) {
                continue;
            }

            $account = null;
            if (!empty($line['account_id'])) {
                $account = AccAccount::find($line['account_id']);
            } elseif (!empty($line['account_code'])) {
                $account = AccAccount::where('code', trim((string) $line['account_code']))->first();
            }

            if (!$account) {
                throw new \InvalidArgumentException('Cuenta PUC no encontrada: ' . ($line['account_code'] ?? $line['account_id'] ?? 'N/A'));
            }

            $totalDebit = round($totalDebit + $debit, 2);
            $totalCredit = round($totalCredit + $credit, 2);

            $normalized[] = [
                'account_id' => $account->id,
                'account_code' => $account->code,
                'third_party_name' => $line['third_party_name'] ?? ($header['third_party_name'] ?? null),
                'third_party_doc' => $line['third_party_doc'] ?? ($header['third_party_doc'] ?? null),
                'cost_center' => $line['cost_center'] ?? null,
                'detail' => $line['detail'] ?? ($header['description'] ?? ''),
                'debit' => $debit,
                'credit' => $credit,
            ];
        }

        if (count($normalized) < 2) {
            throw new \InvalidArgumentException('Un comprobante contable requiere mínimo dos líneas de movimiento (débito y crédito).');
        }

        if (abs($totalDebit - $totalCredit) > 0.05) {
            throw new \InvalidArgumentException(
                'Partida doble descuadrada: Débitos ($' . number_format($totalDebit, 2, ',', '.') . ') ≠ Créditos ($' . number_format($totalCredit, 2, ',', '.') . ').'
            );
        }

        return DB::transaction(function () use ($header, $normalized, $totalDebit, $totalCredit) {
            $entry = new AccJournalEntry();
            $entry->fill([
                'code' => $header['code'] ?? AccJournalEntry::generateCode($header['entry_type'] ?? 'diario'),
                'entry_type' => $header['entry_type'] ?? 'diario',
                'entry_date' => $header['entry_date'] ?? date('Y-m-d'),
                'reference' => $header['reference'] ?? null,
                'third_party_user_id' => $header['third_party_user_id'] ?? null,
                'third_party_name' => $header['third_party_name'] ?? null,
                'third_party_doc' => $header['third_party_doc'] ?? null,
                'property_id' => $header['property_id'] ?? null,
                'bank_account_id' => $header['bank_account_id'] ?? null,
                'source_module' => $header['source_module'] ?? 'manual',
                'source_id' => $header['source_id'] ?? null,
                'description' => $header['description'] ?? 'Comprobante contable',
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'status' => $header['status'] ?? 'contabilizado',
                'created_by' => $header['created_by'] ?? auth()->id(),
            ]);
            $entry->refreshVerificationHash();
            $entry->save();

            foreach ($normalized as $ln) {
                $ln['journal_entry_id'] = $entry->id;
                AccJournalLine::create($ln);
            }

            return $entry->load('lines.account');
        });
    }

    /**
     * Contabiliza automáticamente una nómina del módulo RRHH en el PUC Colombia.
     */
    public static function postPayroll(HrPayroll $payroll): AccJournalEntry
    {
        AccountingSchemaService::ensureSchemaReady();

        if ($payroll->accounting_entry_id) {
            $existing = AccJournalEntry::find($payroll->accounting_entry_id);
            if ($existing && $existing->status !== 'anulado') {
                return $existing;
            }
        }

        $empName = optional($payroll->user)->fullname ?: ('Empleado #' . $payroll->user_id);
        $empDoc = optional($payroll->user)->document ?: '';
        $period = $payroll->periodLabel();

        $lines = [];
        // DÉBITOS — Gastos de Personal (5105)
        if ($payroll->basic_salary_earned > 0) {
            $lines[] = ['account_code' => '510506', 'debit' => $payroll->basic_salary_earned, 'credit' => 0, 'detail' => "Sueldo básico {$period} — {$empName}"];
        }
        if ($payroll->overtime_surcharges_total > 0) {
            $lines[] = ['account_code' => '510515', 'debit' => $payroll->overtime_surcharges_total, 'credit' => 0, 'detail' => "Horas extras y recargos Ley 2466/2025 — {$period}"];
        }
        if (($payroll->commissions + $payroll->bonuses) > 0) {
            $lines[] = ['account_code' => '510518', 'debit' => round($payroll->commissions + $payroll->bonuses, 2), 'credit' => 0, 'detail' => "Comisiones y bonificaciones — {$period}"];
        }
        if ($payroll->transport_allowance > 0) {
            $lines[] = ['account_code' => '510527', 'debit' => $payroll->transport_allowance, 'credit' => 0, 'detail' => "Auxilio de transporte/conectividad — {$period}"];
        }
        if ($payroll->health_employer > 0) {
            $lines[] = ['account_code' => '510569', 'debit' => $payroll->health_employer, 'credit' => 0, 'detail' => "Aporte salud empleador — {$period}"];
        }
        if ($payroll->pension_employer > 0) {
            $lines[] = ['account_code' => '510570', 'debit' => $payroll->pension_employer, 'credit' => 0, 'detail' => "Aporte pensión empleador (12%) — {$period}"];
        }
        if ($payroll->arl_employer > 0) {
            $lines[] = ['account_code' => '510568', 'debit' => $payroll->arl_employer, 'credit' => 0, 'detail' => "Aporte ARL empleador — {$period}"];
        }
        if ($payroll->ccf_employer > 0) {
            $lines[] = ['account_code' => '510572', 'debit' => $payroll->ccf_employer, 'credit' => 0, 'detail' => "Aporte Caja de Compensación (4%) — {$period}"];
        }
        if ($payroll->sena_employer > 0) {
            $lines[] = ['account_code' => '510578', 'debit' => $payroll->sena_employer, 'credit' => 0, 'detail' => "Aporte SENA (2%) — {$period}"];
        }
        if ($payroll->icbf_employer > 0) {
            $lines[] = ['account_code' => '510575', 'debit' => $payroll->icbf_employer, 'credit' => 0, 'detail' => "Aporte ICBF (3%) — {$period}"];
        }
        if ($payroll->cesantias_provision > 0) {
            $lines[] = ['account_code' => '510530', 'debit' => $payroll->cesantias_provision, 'credit' => 0, 'detail' => "Provisión cesantías (8,33%) — {$period}"];
        }
        if ($payroll->intereses_cesantias_provision > 0) {
            $lines[] = ['account_code' => '510533', 'debit' => $payroll->intereses_cesantias_provision, 'credit' => 0, 'detail' => "Provisión intereses cesantías — {$period}"];
        }
        if ($payroll->prima_provision > 0) {
            $lines[] = ['account_code' => '510536', 'debit' => $payroll->prima_provision, 'credit' => 0, 'detail' => "Provisión prima de servicios (8,33%) — {$period}"];
        }
        if ($payroll->vacaciones_provision > 0) {
            $lines[] = ['account_code' => '510539', 'debit' => $payroll->vacaciones_provision, 'credit' => 0, 'detail' => "Provisión vacaciones (4,17%) — {$period}"];
        }
        if ($payroll->dotacion_provision > 0) {
            $lines[] = ['account_code' => '510551', 'debit' => $payroll->dotacion_provision, 'credit' => 0, 'detail' => "Provisión dotación legal — {$period}"];
        }

        // CRÉDITOS — Obligaciones Laborales, Aportes y Provisiones
        if ($payroll->net_pay > 0) {
            $lines[] = ['account_code' => '250505', 'debit' => 0, 'credit' => $payroll->net_pay, 'detail' => "Neto nómina por pagar a {$empName}"];
        }
        $totalEps = round($payroll->health_employee + $payroll->health_employer, 2);
        if ($totalEps > 0) {
            $lines[] = ['account_code' => '237005', 'debit' => 0, 'credit' => $totalEps, 'detail' => "Aportes EPS (empleado + empleador)"];
        }
        if ($payroll->arl_employer > 0) {
            $lines[] = ['account_code' => '237006', 'debit' => 0, 'credit' => $payroll->arl_employer, 'detail' => "Aportes ARL por pagar"];
        }
        $totalParaf = round($payroll->ccf_employer + $payroll->sena_employer + $payroll->icbf_employer, 2);
        if ($totalParaf > 0) {
            $lines[] = ['account_code' => '237010', 'debit' => 0, 'credit' => $totalParaf, 'detail' => "Parafiscales CCF / SENA / ICBF"];
        }
        $totalPension = round($payroll->pension_employee + $payroll->fsp_employee + $payroll->pension_employer, 2);
        if ($totalPension > 0) {
            $lines[] = ['account_code' => '238030', 'debit' => 0, 'credit' => $totalPension, 'detail' => "Aportes Pensión y FSP por pagar"];
        }
        if ($payroll->retencion_fuente > 0) {
            $lines[] = ['account_code' => '236505', 'debit' => 0, 'credit' => $payroll->retencion_fuente, 'detail' => "Retención en la fuente salarios"];
        }
        if ($payroll->other_deductions > 0) {
            $lines[] = ['account_code' => '238095', 'debit' => 0, 'credit' => $payroll->other_deductions, 'detail' => "Otros descuentos de nómina"];
        }
        if ($payroll->cesantias_provision > 0) {
            $lines[] = ['account_code' => '261005', 'debit' => 0, 'credit' => $payroll->cesantias_provision, 'detail' => "Pasivo estimado cesantías"];
        }
        if ($payroll->intereses_cesantias_provision > 0) {
            $lines[] = ['account_code' => '261010', 'debit' => 0, 'credit' => $payroll->intereses_cesantias_provision, 'detail' => "Pasivo estimado intereses cesantías"];
        }
        if ($payroll->vacaciones_provision > 0) {
            $lines[] = ['account_code' => '261015', 'debit' => 0, 'credit' => $payroll->vacaciones_provision, 'detail' => "Pasivo estimado vacaciones"];
        }
        $primaAndDot = round($payroll->prima_provision + $payroll->dotacion_provision, 2);
        if ($primaAndDot > 0) {
            $lines[] = ['account_code' => '261020', 'debit' => 0, 'credit' => $primaAndDot, 'detail' => "Pasivo estimado prima de servicios y dotación"];
        }

        // Ajuste de redondeo centavos si difiere por ±0.02
        $sumD = array_sum(array_column($lines, 'debit'));
        $sumC = array_sum(array_column($lines, 'credit'));
        $diff = round($sumD - $sumC, 2);
        if (abs($diff) > 0 && abs($diff) <= 0.05) {
            if ($diff > 0) {
                $lines[] = ['account_code' => '250505', 'debit' => 0, 'credit' => $diff, 'detail' => 'Ajuste por redondeo'];
            } else {
                $lines[] = ['account_code' => '510506', 'debit' => abs($diff), 'credit' => 0, 'detail' => 'Ajuste por redondeo'];
            }
        }

        $entry = self::createBalancedEntry([
            'entry_type' => 'nomina',
            'entry_date' => date('Y-m-d'),
            'reference' => $payroll->code,
            'third_party_user_id' => $payroll->user_id,
            'third_party_name' => $empName,
            'third_party_doc' => $empDoc,
            'source_module' => 'rrhh_nomina',
            'source_id' => $payroll->id,
            'description' => "Causación nómina y costos laborales {$payroll->code} ({$period}) — {$empName}",
        ], $lines);

        $payroll->accounting_entry_id = $entry->id;
        $payroll->status = 'contabilizada';
        $payroll->save();

        return $entry;
    }

    /**
     * Contabiliza automáticamente una Factura / Cuenta por Cobrar / Cuenta por Pagar (AccVoucher).
     */
    public static function postVoucher(AccVoucher $voucher, bool $markAsPaid = false): AccJournalEntry
    {
        AccountingSchemaService::ensureSchemaReady();

        $isIncome = in_array($voucher->voucher_type, ['cxc_ingreso', 'factura_venta'], true);
        $accountCode = optional($voucher->account)->code ?: ($isIncome ? '415515' : '519560');
        $lines = [];

        if ($isIncome) {
            // Ingreso / Factura de Venta / Cuenta por Cobrar
            $counterpartCode = $markAsPaid ? '111005' : '130505';
            $lines[] = ['account_code' => $counterpartCode, 'debit' => $voucher->total_amount, 'credit' => 0, 'detail' => ($markAsPaid ? 'Recaudo ' : 'CxC ') . $voucher->code . ' — ' . $voucher->concept];
            if ($voucher->retefuente_amount > 0) {
                $lines[] = ['account_code' => '135515', 'debit' => $voucher->retefuente_amount, 'credit' => 0, 'detail' => 'Anticipo Retefuente ' . $voucher->code];
            }
            if ($voucher->reteica_amount > 0) {
                $lines[] = ['account_code' => '135518', 'debit' => $voucher->reteica_amount, 'credit' => 0, 'detail' => 'Anticipo ReteICA ' . $voucher->code];
            }
            $lines[] = ['account_code' => $accountCode, 'debit' => 0, 'credit' => $voucher->subtotal, 'detail' => $voucher->concept];
            if ($voucher->iva_amount > 0) {
                $lines[] = ['account_code' => '240805', 'debit' => 0, 'credit' => $voucher->iva_amount, 'detail' => 'IVA generado (' . $voucher->iva_rate . '%)'];
            }
        } else {
            // Gasto / Cuenta por Pagar / Cuenta de Cobro
            $counterpartCode = $markAsPaid ? '111005' : '220505';
            $lines[] = ['account_code' => $accountCode, 'debit' => $voucher->subtotal, 'credit' => 0, 'detail' => $voucher->concept];
            if ($voucher->iva_amount > 0) {
                $lines[] = ['account_code' => '240810', 'debit' => $voucher->iva_amount, 'credit' => 0, 'detail' => 'IVA descontable (' . $voucher->iva_rate . '%)'];
            }
            if ($voucher->retefuente_amount > 0) {
                $lines[] = ['account_code' => '236515', 'debit' => 0, 'credit' => $voucher->retefuente_amount, 'detail' => 'Retefuente practicada ' . $voucher->code];
            }
            if ($voucher->reteica_amount > 0) {
                $lines[] = ['account_code' => '236805', 'debit' => 0, 'credit' => $voucher->reteica_amount, 'detail' => 'ReteICA practicado ' . $voucher->code];
            }
            $lines[] = ['account_code' => $counterpartCode, 'debit' => 0, 'credit' => $voucher->total_amount, 'detail' => ($markAsPaid ? 'Pago ' : 'CxP ') . $voucher->code . ' — ' . $voucher->third_party_name];
        }

        $entry = self::createBalancedEntry([
            'entry_type' => $isIncome ? 'ingreso' : 'egreso',
            'entry_date' => optional($voucher->issue_date)->format('Y-m-d') ?: date('Y-m-d'),
            'reference' => $voucher->code,
            'third_party_user_id' => $voucher->third_party_user_id,
            'third_party_name' => $voucher->third_party_name,
            'third_party_doc' => $voucher->third_party_doc,
            'property_id' => $voucher->property_id,
            'source_module' => $isIncome ? 'factura_cxc' : 'gasto_cxp',
            'source_id' => $voucher->id,
            'description' => ($isIncome ? 'Causación ingreso ' : 'Causación gasto ') . $voucher->code . ': ' . $voucher->concept,
        ], $lines);

        $voucher->journal_entry_id = $entry->id;
        if ($markAsPaid) {
            $voucher->paid_amount = $voucher->total_amount;
            $voucher->balance_due = 0;
            $voucher->status = 'pagada';
        }
        $voucher->save();

        return $entry;
    }

    /**
     * Sincroniza Recibos de Caja y Pagos aprobados de Tesorería hacia el Libro Diario (sin duplicar).
     */
    public static function syncFromTreasury(): array
    {
        AccountingSchemaService::ensureSchemaReady();
        $synced = ['payments' => 0, 'receipts' => 0];

        if (Schema::hasTable('payments')) {
            try {
                $payments = Payment::whereIn('status', ['aprobado', 'approved', 'pagado', 'paid', 'completado'])
                    ->orderBy('id', 'ASC')
                    ->limit(250)
                    ->get();

                foreach ($payments as $pay) {
                    $amount = (float) ($pay->amount ?? $pay->total ?? 0);
                    if ($amount <= 0) continue;
                    $exists = AccJournalEntry::where('source_module', 'tesoreria_pago')
                        ->where('source_id', $pay->id)
                        ->exists();
                    if ($exists) continue;

                    $bankCode = stripos((string) ($pay->gateway ?? $pay->method ?? ''), 'efectivo') !== false ? '110505' : '111010';
                    $concept = trim((string) ($pay->concept ?? $pay->description ?? ('Recaudo pago #' . $pay->id)));
                    $incomeCode = stripos($concept, 'avaluo') !== false || stripos($concept, 'avalúo') !== false
                        ? '415525'
                        : (stripos($concept, 'arriendo') !== false ? '415520' : '415515');

                    self::createBalancedEntry([
                        'entry_type' => 'ingreso',
                        'entry_date' => optional($pay->created_at)->format('Y-m-d') ?: date('Y-m-d'),
                        'reference' => $pay->reference ?? ('PAG-' . $pay->id),
                        'third_party_name' => $pay->payer_name ?? ($pay->name ?? 'Cliente Web'),
                        'third_party_doc' => $pay->payer_document ?? ($pay->document ?? null),
                        'source_module' => 'tesoreria_pago',
                        'source_id' => $pay->id,
                        'description' => 'Sincronización recaudo pasarela: ' . $concept,
                    ], [
                        ['account_code' => $bankCode, 'debit' => $amount, 'credit' => 0, 'detail' => 'Ingreso recaudo ' . ($pay->reference ?? ('#' . $pay->id))],
                        ['account_code' => $incomeCode, 'debit' => 0, 'credit' => $amount, 'detail' => $concept],
                    ]);
                    $synced['payments']++;
                }
            } catch (\Throwable $e) {
            }
        }

        if (Schema::hasTable('cash_receipts')) {
            try {
                $receipts = CashReceipt::orderBy('id', 'ASC')->limit(250)->get();
                foreach ($receipts as $rc) {
                    $rawAmount = preg_replace('/[^0-9\.]/', '', str_replace(',', '', (string) ($rc->value ?? $rc->amount ?? $rc->total ?? 0)));
                    $amount = (float) $rawAmount;
                    if ($amount <= 0) continue;
                    $exists = AccJournalEntry::where('source_module', 'recibo_caja')
                        ->where('source_id', $rc->id)
                        ->exists();
                    if ($exists) continue;

                    $concept = trim((string) ($rc->concept ?? $rc->description ?? ('Recibo de Caja #' . ($rc->consecutive ?? $rc->id))));
                    self::createBalancedEntry([
                        'entry_type' => 'ingreso',
                        'entry_date' => !empty($rc->date) ? date('Y-m-d', strtotime((string) $rc->date)) : (optional($rc->created_at)->format('Y-m-d') ?: date('Y-m-d')),
                        'reference' => 'RC-' . ($rc->consecutive ?? $rc->id),
                        'third_party_name' => $rc->received_from ?? ($rc->client_name ?? 'Cliente Recibo de Caja'),
                        'third_party_doc' => $rc->document ?? null,
                        'source_module' => 'recibo_caja',
                        'source_id' => $rc->id,
                        'description' => 'Sincronización Recibo de Caja: ' . $concept,
                    ], [
                        ['account_code' => '110505', 'debit' => $amount, 'credit' => 0, 'detail' => 'Ingreso Caja RC-' . ($rc->consecutive ?? $rc->id)],
                        ['account_code' => '415520', 'debit' => 0, 'credit' => $amount, 'detail' => $concept],
                    ]);
                    $synced['receipts']++;
                }
            } catch (\Throwable $e) {
            }
        }

        return $synced;
    }

    /**
     * Calcula Estados Financieros reales (Balance de Prueba, P&G, Balance General y Resumen Tributario) para un rango de fechas.
     */
    public static function financialStatements(?string $fromDate = null, ?string $toDate = null): array
    {
        AccountingSchemaService::ensureSchemaReady();

        $from = $fromDate ?: date('Y-01-01');
        $to = $toDate ?: date('Y-12-31');

        $rows = DB::table('acc_journal_lines as l')
            ->join('acc_journal_entries as e', 'e.id', '=', 'l.journal_entry_id')
            ->join('acc_accounts as a', 'a.id', '=', 'l.account_id')
            ->where('e.status', 'contabilizado')
            ->whereNull('e.deleted_at')
            ->whereBetween('e.entry_date', [$from, $to])
            ->select(
                'a.id', 'a.code', 'a.name', 'a.account_class', 'a.nature', 'a.tax_type',
                DB::raw('SUM(l.debit) as total_debit'),
                DB::raw('SUM(l.credit) as total_credit')
            )
            ->groupBy('a.id', 'a.code', 'a.name', 'a.account_class', 'a.nature', 'a.tax_type')
            ->orderBy('a.code', 'ASC')
            ->get();

        $trialBalance = [];
        $totalsByClass = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0, 5 => 0.0, 6 => 0.0];
        $sumDebit = 0.0;
        $sumCredit = 0.0;
        $taxes = ['iva_generado' => 0.0, 'iva_descontable' => 0.0, 'retefuente_pagar' => 0.0, 'reteica_pagar' => 0.0, 'anticipos_retencion' => 0.0];

        foreach ($rows as $r) {
            $d = round((float) $r->total_debit, 2);
            $c = round((float) $r->total_credit, 2);
            $sumDebit = round($sumDebit + $d, 2);
            $sumCredit = round($sumCredit + $c, 2);
            $balance = $r->nature === 'debito' ? round($d - $c, 2) : round($c - $d, 2);

            $cls = (int) $r->account_class;
            if (isset($totalsByClass[$cls])) {
                $totalsByClass[$cls] = round($totalsByClass[$cls] + $balance, 2);
            }

            if ($r->code === '240805') $taxes['iva_generado'] += $balance;
            if ($r->code === '240810') $taxes['iva_descontable'] += $balance;
            if (strpos((string) $r->code, '2365') === 0) $taxes['retefuente_pagar'] += $balance;
            if (strpos((string) $r->code, '2368') === 0) $taxes['reteica_pagar'] += $balance;
            if (strpos((string) $r->code, '1355') === 0) $taxes['anticipos_retencion'] += $balance;

            $trialBalance[] = [
                'id' => $r->id,
                'code' => $r->code,
                'name' => $r->name,
                'class' => $cls,
                'nature' => $r->nature,
                'debit' => $d,
                'credit' => $c,
                'balance' => $balance,
            ];
        }

        $ingresos = $totalsByClass[4];
        $gastos = $totalsByClass[5];
        $costos = $totalsByClass[6];
        $utilidadNeta = round($ingresos - $gastos - $costos, 2);

        $activos = $totalsByClass[1];
        $pasivos = $totalsByClass[2];
        $patrimonio = round($totalsByClass[3] + $utilidadNeta, 2);

        return [
            'from' => $from,
            'to' => $to,
            'trial_balance' => $trialBalance,
            'sum_debit' => $sumDebit,
            'sum_credit' => $sumCredit,
            'is_balanced' => abs($sumDebit - $sumCredit) < 0.05,
            'totals_by_class' => $totalsByClass,
            'income_statement' => [
                'ingresos' => $ingresos,
                'costos' => $costos,
                'utilidad_bruta' => round($ingresos - $costos, 2),
                'gastos' => $gastos,
                'utilidad_neta' => $utilidadNeta,
                'margen_neto_pct' => $ingresos > 0 ? round(($utilidadNeta / $ingresos) * 100, 2) : 0.0,
            ],
            'balance_sheet' => [
                'activos' => $activos,
                'pasivos' => $pasivos,
                'patrimonio_base' => $totalsByClass[3],
                'resultado_ejercicio' => $utilidadNeta,
                'patrimonio_total' => $patrimonio,
                'pasivo_mas_patrimonio' => round($pasivos + $patrimonio, 2),
                'ecuacion_cuadrada' => abs($activos - ($pasivos + $patrimonio)) < 0.05,
            ],
            'taxes' => array_merge($taxes, [
                'iva_neto_pagar' => round($taxes['iva_generado'] - $taxes['iva_descontable'], 2),
                'uvt_2026' => (float) (class_exists(ColombiaLegalParamsService::class)
                    ? ColombiaLegalParamsService::forYear((int) substr((string) $to, 0, 4) ?: 2026)['uvt']
                    : config('colombia_real_estate.uvt', 52374)),
            ]),
        ];
    }
}
