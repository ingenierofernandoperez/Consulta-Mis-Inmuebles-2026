<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnhancePaymentsAndGatewaysForColombia extends Migration
{
    public function up()
    {
        if (Schema::hasTable('payment_gateways')) {
            Schema::table('payment_gateways', function (Blueprint $table) {
                if (!Schema::hasColumn('payment_gateways', 'code')) {
                    $table->string('code', 50)->nullable()->index()->after('id');
                }
                if (!Schema::hasColumn('payment_gateways', 'merchant_id')) {
                    $table->string('merchant_id')->nullable()->after('extra_key');
                }
                if (!Schema::hasColumn('payment_gateways', 'account_id')) {
                    $table->string('account_id')->nullable()->after('merchant_id');
                }
                if (!Schema::hasColumn('payment_gateways', 'integrity_secret')) {
                    $table->string('integrity_secret')->nullable()->after('account_id');
                }
                if (!Schema::hasColumn('payment_gateways', 'events_secret')) {
                    $table->string('events_secret')->nullable()->after('integrity_secret');
                }
                if (!Schema::hasColumn('payment_gateways', 'payment_url')) {
                    $table->string('payment_url', 500)->nullable()->after('events_secret');
                }
                if (!Schema::hasColumn('payment_gateways', 'bank_name')) {
                    $table->string('bank_name')->nullable()->after('payment_url');
                }
                if (!Schema::hasColumn('payment_gateways', 'account_type')) {
                    $table->string('account_type')->nullable()->after('bank_name');
                }
                if (!Schema::hasColumn('payment_gateways', 'account_holder')) {
                    $table->string('account_holder')->nullable()->after('account_type');
                }
                if (!Schema::hasColumn('payment_gateways', 'supported_methods')) {
                    $table->text('supported_methods')->nullable()->after('account_holder');
                }
                if (!Schema::hasColumn('payment_gateways', 'commission_note')) {
                    $table->string('commission_note')->nullable()->after('supported_methods');
                }
                if (!Schema::hasColumn('payment_gateways', 'instructions')) {
                    $table->text('instructions')->nullable()->after('description');
                }
                if (!Schema::hasColumn('payment_gateways', 'display_order')) {
                    $table->integer('display_order')->default(10)->after('active');
                }
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'reference')) {
                    $table->string('reference', 80)->nullable()->index()->after('id');
                }
                if (!Schema::hasColumn('payments', 'payment_gateway_id')) {
                    $table->unsignedBigInteger('payment_gateway_id')->nullable()->index()->after('user_id');
                }
                if (!Schema::hasColumn('payments', 'cash_receipt_id')) {
                    $table->unsignedBigInteger('cash_receipt_id')->nullable()->index()->after('payment_gateway_id');
                }
                if (!Schema::hasColumn('payments', 'gateway_code')) {
                    $table->string('gateway_code', 50)->nullable()->after('cash_receipt_id');
                }
                if (!Schema::hasColumn('payments', 'gateway_reference')) {
                    $table->string('gateway_reference', 120)->nullable()->index()->after('gateway_code');
                }
                if (!Schema::hasColumn('payments', 'payment_method')) {
                    $table->string('payment_method', 80)->nullable()->after('gateway_reference');
                }
                if (!Schema::hasColumn('payments', 'currency')) {
                    $table->string('currency', 10)->default('COP')->after('amount');
                }
                if (!Schema::hasColumn('payments', 'receipt_file')) {
                    $table->string('receipt_file', 255)->nullable()->after('observations');
                }
                if (!Schema::hasColumn('payments', 'gateway_payload')) {
                    $table->longText('gateway_payload')->nullable()->after('receipt_file');
                }
                if (!Schema::hasColumn('payments', 'paid_at')) {
                    $table->timestamp('paid_at')->nullable()->after('payment_date');
                }
                if (!Schema::hasColumn('payments', 'ip_address')) {
                    $table->string('ip_address', 45)->nullable()->after('paid_at');
                }
                if (!Schema::hasColumn('payments', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('payment_gateways')) {
            Schema::table('payment_gateways', function (Blueprint $table) {
                $cols = [
                    'code', 'merchant_id', 'account_id', 'integrity_secret', 'events_secret',
                    'payment_url', 'bank_name', 'account_type', 'account_holder',
                    'supported_methods', 'commission_note', 'instructions', 'display_order',
                ];
                $existing = array_filter($cols, fn($c) => Schema::hasColumn('payment_gateways', $c));
                if (!empty($existing)) {
                    $table->dropColumn($existing);
                }
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                $cols = [
                    'reference', 'payment_gateway_id', 'cash_receipt_id', 'gateway_code',
                    'gateway_reference', 'payment_method', 'currency', 'receipt_file',
                    'gateway_payload', 'paid_at', 'ip_address', 'deleted_at',
                ];
                $existing = array_filter($cols, fn($c) => Schema::hasColumn('payments', $c));
                if (!empty($existing)) {
                    $table->dropColumn($existing);
                }
            });
        }
    }
}
