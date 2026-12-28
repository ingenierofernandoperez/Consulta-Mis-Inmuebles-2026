<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePropertyPublicServicesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('property_public_services')) {
            Schema::create('property_public_services', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('property_id')->index();
                $table->string('service_type', 40)->default('acueducto')->index();
                $table->unsignedBigInteger('provider_entity_id')->nullable()->index();
                $table->string('provider_name', 180)->nullable();
                $table->string('account_code', 100)->nullable()->index();
                $table->string('meter_number', 80)->nullable();
                $table->string('meter_type', 40)->nullable();
                $table->string('stratum_or_tariff', 60)->nullable();
                $table->string('holder_name', 160)->nullable();
                $table->string('responsible_party', 60)->nullable();
                $table->string('billing_cycle', 40)->nullable();
                $table->string('due_day', 40)->nullable();
                $table->decimal('average_monthly_cost', 14, 2)->nullable();
                $table->string('payment_status', 50)->default('Al día');
                $table->string('last_reading', 80)->nullable();
                $table->string('provider_phone', 80)->nullable();
                $table->string('payment_portal_url', 255)->nullable();
                $table->text('notes')->nullable();
                $table->integer('sort_order')->default(0);
                $table->unsignedBigInteger('creator_id')->nullable();
                $table->unsignedBigInteger('editor_id')->nullable();
                $table->unsignedBigInteger('deleter_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('property_public_services');
    }
}
