<?php

namespace App\Services;

use App\Models\AccAccount;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Inicialización idempotente del Módulo de Contabilidad (PUC Colombia — Decreto 2650 / NIIF Pymes)
 * integrado con Nómina RRHH, Recibos de Caja y Pagos de Consulta Mis Inmuebles S.A.S.
 */
class AccountingSchemaService
{
    protected static bool $bootstrapped = false;

    public static function ensureSchemaReady(): void
    {
        if (self::$bootstrapped) {
            return;
        }

        if (!Schema::hasTable('acc_accounts')) {
            Schema::create('acc_accounts', function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->string('name', 180);
                $table->unsignedTinyInteger('account_class')->index(); // 1 Activo, 2 Pasivo, 3 Patrimonio, 4 Ingresos, 5 Gastos, 6 Costos
                $table->string('nature', 15)->default('debito'); // debito | credito
                $table->string('parent_code', 20)->nullable()->index();
                $table->boolean('is_auxiliary')->default(true);
                $table->boolean('allows_movements')->default(true);
                $table->string('tax_type', 40)->nullable(); // iva | retefuente | reteica | ninguno
                $table->string('active', 5)->default('Si');
                $table->text('description')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('acc_journal_entries')) {
            Schema::create('acc_journal_entries', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('entry_type', 25)->default('diario')->index(); // diario | ingreso | egreso | nomina | ajuste | cierre
                $table->date('entry_date')->index();
                $table->string('reference', 120)->nullable();
                $table->unsignedBigInteger('third_party_user_id')->nullable()->index();
                $table->string('third_party_name', 180)->nullable();
                $table->string('third_party_doc', 60)->nullable();
                $table->unsignedBigInteger('property_id')->nullable()->index();
                $table->unsignedBigInteger('bank_account_id')->nullable()->index();
                $table->string('source_module', 40)->default('manual')->index(); // manual | rrhh_nomina | tesoreria_pago | recibo_caja | factura_cxc | gasto_cxp
                $table->unsignedBigInteger('source_id')->nullable()->index();
                $table->text('description');
                $table->decimal('total_debit', 15, 2)->default(0);
                $table->decimal('total_credit', 15, 2)->default(0);
                $table->string('status', 25)->default('contabilizado')->index(); // borrador | contabilizado | anulado
                $table->string('verification_hash', 80)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('acc_journal_lines')) {
            Schema::create('acc_journal_lines', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('journal_entry_id')->index();
                $table->unsignedBigInteger('account_id')->index();
                $table->string('account_code', 20)->index();
                $table->string('third_party_name', 180)->nullable();
                $table->string('third_party_doc', 60)->nullable();
                $table->string('cost_center', 80)->nullable();
                $table->string('detail', 255)->nullable();
                $table->decimal('debit', 15, 2)->default(0);
                $table->decimal('credit', 15, 2)->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('acc_vouchers')) {
            Schema::create('acc_vouchers', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('voucher_type', 30)->index(); // cxc_ingreso | cxp_gasto | factura_venta | cuenta_cobro
                $table->date('issue_date')->index();
                $table->date('due_date')->nullable()->index();
                $table->unsignedBigInteger('third_party_user_id')->nullable()->index();
                $table->string('third_party_name', 180);
                $table->string('third_party_doc', 60)->nullable();
                $table->unsignedBigInteger('property_id')->nullable()->index();
                $table->unsignedBigInteger('account_id')->nullable(); // Cuenta PUC de ingreso/gasto
                $table->string('concept', 255);
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->decimal('iva_rate', 5, 2)->default(0);
                $table->decimal('iva_amount', 15, 2)->default(0);
                $table->decimal('retefuente_rate', 5, 2)->default(0);
                $table->decimal('retefuente_amount', 15, 2)->default(0);
                $table->decimal('reteica_rate', 6, 3)->default(0);
                $table->decimal('reteica_amount', 15, 2)->default(0);
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->decimal('paid_amount', 15, 2)->default(0);
                $table->decimal('balance_due', 15, 2)->default(0);
                $table->string('payment_method', 60)->nullable();
                $table->string('status', 25)->default('pendiente')->index(); // pendiente | parcial | pagada | vencida | anulada
                $table->unsignedBigInteger('journal_entry_id')->nullable()->index();
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        self::$bootstrapped = true;
        self::seedColombianPuc();
    }

    /**
     * Siembra el Plan Único de Cuentas (PUC Colombia) esencial para operación inmobiliaria, jurídica y nómina.
     */
    public static function seedColombianPuc(): void
    {
        try {
            if (AccAccount::count() >= 40) {
                return;
            }

            $rows = [
                // CLASE 1 · ACTIVO
                ['1105', 'Caja', 1, 'debito', null, false, false, null],
                ['110505', 'Caja General', 1, 'debito', '1105', true, true, null],
                ['110510', 'Cajas Menores', 1, 'debito', '1105', true, true, null],
                ['1110', 'Bancos', 1, 'debito', null, false, false, null],
                ['111005', 'Bancos Moneda Nacional (Cuentas Bancarias)', 1, 'debito', '1110', true, true, null],
                ['111010', 'Billeteras Digitales y Pasarelas (Nequi / Daviplata / PSE / Bre-B)', 1, 'debito', '1110', true, true, null],
                ['1305', 'Clientes', 1, 'debito', null, false, false, null],
                ['130505', 'Clientes Nacionales — Inmobiliaria', 1, 'debito', '1305', true, true, null],
                ['134510', 'Cánones y Comisiones por Cobrar', 1, 'debito', '1305', true, true, null],
                ['135515', 'Anticipo Retención en la Fuente a Favor', 1, 'debito', '1305', true, true, 'retefuente'],
                ['135518', 'Anticipo Impuesto de Industria y Comercio (ReteICA)', 1, 'debito', '1305', true, true, 'reteica'],
                ['151605', 'Construcciones y Edificaciones', 1, 'debito', null, true, true, null],
                ['152405', 'Muebles y Enseres de Oficina', 1, 'debito', null, true, true, null],
                ['152805', 'Equipos de Cómputo y Tecnología (TI)', 1, 'debito', null, true, true, null],

                // CLASE 2 · PASIVO
                ['220505', 'Proveedores Nacionales', 2, 'credito', null, true, true, null],
                ['2335', 'Costos y Gastos por Pagar', 2, 'credito', null, false, false, null],
                ['233525', 'Honorarios por Pagar', 2, 'credito', '2335', true, true, null],
                ['233530', 'Servicios Técnicos y Mantenimiento por Pagar', 2, 'credito', '2335', true, true, null],
                ['233550', 'Servicios Públicos por Pagar', 2, 'credito', '2335', true, true, null],
                ['2365', 'Retención en la Fuente por Pagar', 2, 'credito', null, true, true, 'retefuente'],
                ['236505', 'Retención por Salarios y Pagos Laborales', 2, 'credito', '2365', true, true, 'retefuente'],
                ['236515', 'Retención por Honorarios y Comisiones', 2, 'credito', '2365', true, true, 'retefuente'],
                ['236525', 'Retención por Servicios', 2, 'credito', '2365', true, true, 'retefuente'],
                ['236530', 'Retención por Arrendamientos', 2, 'credito', '2365', true, true, 'retefuente'],
                ['236805', 'Impuesto de Industria y Comercio Retenido (ReteICA)', 2, 'credito', null, true, true, 'reteica'],
                ['237005', 'Aportes a Entidades Promotoras de Salud (EPS)', 2, 'credito', null, true, true, null],
                ['237006', 'Aportes a Administradoras de Riesgos Laborales (ARL)', 2, 'credito', null, true, true, null],
                ['237010', 'Aportes al ICBF, SENA y Cajas de Compensación', 2, 'credito', null, true, true, null],
                ['238030', 'Fondos de Cesantías y/o Pensiones (AFP / FSP)', 2, 'credito', null, true, true, null],
                ['238095', 'Propietarios por Pagar (Cánones en Mandato)', 2, 'credito', null, true, true, null],
                ['240805', 'IVA Generado en Servicios (19%)', 2, 'credito', null, true, true, 'iva'],
                ['240810', 'IVA Descontable en Compras y Gastos', 2, 'debito', null, true, true, 'iva'],
                ['250505', 'Salarios y Nómina por Pagar', 2, 'credito', null, true, true, null],
                ['261005', 'Provisión Cesantías', 2, 'credito', null, true, true, null],
                ['261010', 'Provisión Intereses sobre Cesantías', 2, 'credito', null, true, true, null],
                ['261015', 'Provisión Vacaciones', 2, 'credito', null, true, true, null],
                ['261020', 'Provisión Prima de Servicios', 2, 'credito', null, true, true, null],
                ['280505', 'Anticipos y Depósitos de Clientes / Arrendatarios', 2, 'credito', null, true, true, null],

                // CLASE 3 · PATRIMONIO
                ['311505', 'Aportes Sociales / Capital Suscrito y Pagado', 3, 'credito', null, true, true, null],
                ['330505', 'Reserva Legal (10%)', 3, 'credito', null, true, true, null],
                ['360505', 'Utilidad del Ejercicio', 3, 'credito', null, true, true, null],
                ['370505', 'Utilidades Acumuladas', 3, 'credito', null, true, true, null],

                // CLASE 4 · INGRESOS
                ['415515', 'Comisiones Inmobiliarias y Corretaje de Ventas', 4, 'credito', null, true, true, null],
                ['415520', 'Administración de Inmuebles en Arriendo', 4, 'credito', null, true, true, null],
                ['415525', 'Ingresos por Avalúos Certificados R.A.A. / A.N.A.', 4, 'credito', null, true, true, null],
                ['415530', 'Asesoría Jurídica Inmobiliaria y Propiedad Horizontal', 4, 'credito', null, true, true, null],
                ['415535', 'Servicios de Marketing, Fotografía y Desarrollo Web', 4, 'credito', null, true, true, null],
                ['415595', 'Otros Ingresos Operacionales y Enseres', 4, 'credito', null, true, true, null],
                ['421005', 'Ingresos Financieros e Intereses', 4, 'credito', null, true, true, null],

                // CLASE 5 · GASTOS
                ['510506', 'Sueldos y Salarios Personal', 5, 'debito', null, true, true, null],
                ['510515', 'Horas Extras y Recargos (Nocturno 7pm / Dom 90%)', 5, 'debito', null, true, true, null],
                ['510518', 'Comisiones a Agentes y Asesores', 5, 'debito', null, true, true, null],
                ['510527', 'Auxilio de Transporte y Conectividad Digital', 5, 'debito', null, true, true, null],
                ['510530', 'Gasto Cesantías (8,33%)', 5, 'debito', null, true, true, null],
                ['510533', 'Gasto Intereses sobre Cesantías (12% anual)', 5, 'debito', null, true, true, null],
                ['510536', 'Gasto Prima de Servicios (8,33%)', 5, 'debito', null, true, true, null],
                ['510539', 'Gasto Vacaciones (4,17%)', 5, 'debito', null, true, true, null],
                ['510551', 'Dotación y Suministro a Trabajadores', 5, 'debito', null, true, true, null],
                ['510568', 'Aportes a Administradoras de Riesgos Laborales (ARL)', 5, 'debito', null, true, true, null],
                ['510569', 'Aportes a Entidades Promotoras de Salud (EPS)', 5, 'debito', null, true, true, null],
                ['510570', 'Aportes a Fondos de Pensiones (12%)', 5, 'debito', null, true, true, null],
                ['510572', 'Aportes Cajas de Compensación Familiar (4%)', 5, 'debito', null, true, true, null],
                ['510575', 'Aportes ICBF (3%)', 5, 'debito', null, true, true, null],
                ['510578', 'Aportes SENA / Monetización Aprendizaje (1,5 SMMLV)', 5, 'debito', null, true, true, null],
                ['511025', 'Honorarios Asesoría Jurídica y Contable', 5, 'debito', null, true, true, null],
                ['511505', 'Impuesto de Industria y Comercio (ICA) y Avisos', 5, 'debito', null, true, true, null],
                ['512010', 'Arrendamiento de Oficinas y Locales', 5, 'debito', null, true, true, null],
                ['513025', 'Seguros y Pólizas de Arrendamiento / Cumplimiento', 5, 'debito', null, true, true, null],
                ['513525', 'Servicios Públicos, Internet, Hosting y Tecnología', 5, 'debito', null, true, true, null],
                ['514520', 'Mantenimiento y Reparaciones Locativas', 5, 'debito', null, true, true, null],
                ['519530', 'Útiles, Papelería y Fotocopias', 5, 'debito', null, true, true, null],
                ['519560', 'Publicidad, Portales Inmobiliarios y Marketing Digital', 5, 'debito', null, true, true, null],
                ['530505', 'Gastos Bancarios, GMF (4x1000) y Comisiones Pasarelas', 5, 'debito', null, true, true, null],

                // CLASE 6 · COSTOS
                ['615505', 'Costos Directos de Operación Inmobiliaria y Avalúos', 6, 'debito', null, true, true, null],
            ];

            foreach ($rows as $r) {
                AccAccount::firstOrCreate(
                    ['code' => $r[0]],
                    [
                        'name' => $r[1],
                        'account_class' => $r[2],
                        'nature' => $r[3],
                        'parent_code' => $r[4],
                        'is_auxiliary' => $r[5],
                        'allows_movements' => $r[6],
                        'tax_type' => $r[7],
                        'active' => 'Si',
                    ]
                );
            }
        } catch (\Throwable $e) {
            // No interrumpir si la BD es de solo lectura
        }
    }
}
