<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmiAppointmentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('cmi_appointments')) {
            return;
        }

        Schema::create('cmi_appointments', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->nullable()->unique();
            $table->string('title', 220);
            $table->string('appointment_type', 40)->default('visita_inmueble');
            $table->string('location_type', 30)->default('inmueble');
            $table->string('location_address', 300)->nullable();
            $table->date('appointment_date');
            $table->string('start_time', 10);
            $table->string('end_time', 10)->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->string('status', 30)->default('pendiente');
            $table->string('priority', 20)->default('normal');

            $table->unsignedBigInteger('property_id')->nullable()->index();
            $table->unsignedBigInteger('service_id')->nullable()->index();
            $table->unsignedBigInteger('agent_id')->nullable()->index();
            $table->unsignedBigInteger('client_user_id')->nullable()->index();
            $table->json('attendees_ids')->nullable();

            $table->string('client_name', 180)->nullable();
            $table->string('client_phone', 60)->nullable();
            $table->string('client_email', 180)->nullable();

            $table->string('source', 30)->default('backoffice');
            $table->unsignedBigInteger('index_id')->nullable()->index();
            $table->unsignedBigInteger('notification_id')->nullable()->index();
            $table->longText('notes')->nullable();

            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->string('active', 5)->default('Si');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['appointment_date', 'status']);
            $table->index(['appointment_date', 'property_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('cmi_appointments');
    }
}
