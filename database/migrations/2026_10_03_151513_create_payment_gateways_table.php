<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentGatewaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->nullable(); // ePayco, Wompi, etc
            $table->string('public_key')->nullable();
            $table->string('private_key')->nullable();
            $table->string('extra_key')->nullable();
            $table->enum('test_mode', ['Si', 'No'])->default('Si');
            $table->enum('active', ['Si', 'No'])->default('Si');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payment_gateways');
    }
}
