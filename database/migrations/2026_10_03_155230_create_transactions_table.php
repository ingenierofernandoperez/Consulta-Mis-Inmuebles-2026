<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cash_receipt_id');
            $table->unsignedBigInteger('payment_gateway_id')->nullable();
            
            $table->string('reference')->unique(); // Our internal reference, e.g. RECIBO-123-123456789
            $table->string('gateway_reference')->nullable(); // Reference provided by the gateway (e.g. ref_payco)
            
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('COP');
            
            $table->string('status')->default('pending'); // pending, approved, rejected, failed, etc.
            $table->string('payment_method')->nullable(); // e.g. Visa, Mastercard, Nequi, PSE
            $table->text('gateway_response')->nullable(); // Store the full JSON response for debugging
            
            $table->timestamps();

            // Relaciones
            // $table->foreign('cash_receipt_id')->references('id')->on('cash_receipts')->onDelete('cascade');
            // $table->foreign('payment_gateway_id')->references('id')->on('payment_gateways')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
}
