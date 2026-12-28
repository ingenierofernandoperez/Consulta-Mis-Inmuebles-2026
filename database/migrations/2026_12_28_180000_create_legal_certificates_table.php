<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLegalCertificatesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('legal_certificates')) {
            Schema::create('legal_certificates', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('certificate_type', 50)->index();
                $table->string('has_ph', 10)->default('No')->index();
                $table->string('title', 255);
                $table->string('directed_to', 220)->nullable();
                $table->string('city_issued', 100)->default('Ibagué');
                $table->date('issued_date')->nullable();
                $table->date('valid_until')->nullable();

                $table->unsignedBigInteger('agency_id')->nullable()->index();
                $table->unsignedBigInteger('property_id')->nullable()->index();
                $table->unsignedBigInteger('contract_id')->nullable()->index();
                $table->unsignedBigInteger('inventory_id')->nullable()->index();
                $table->unsignedBigInteger('subject_user_id')->nullable()->index();
                $table->unsignedBigInteger('co_debtor_user_id')->nullable()->index();
                $table->unsignedBigInteger('owner_user_id')->nullable()->index();

                $table->longText('subject_json')->nullable();
                $table->longText('co_debtor_json')->nullable();
                $table->longText('owner_json')->nullable();
                $table->longText('property_json')->nullable();
                $table->longText('checklist_json')->nullable();
                $table->longText('details_json')->nullable();

                $table->string('legal_basis', 320)->nullable();
                $table->longText('body_html')->nullable();
                $table->text('observations')->nullable();

                $table->string('include_manager_signature', 10)->default('Si');
                $table->string('signer_name', 160)->nullable();
                $table->string('signer_title', 180)->nullable();

                $table->string('status', 30)->default('emitido')->index();
                $table->string('verification_code', 50)->unique();
                $table->string('verification_hash', 64)->nullable()->index();
                $table->timestamp('emitted_at')->nullable();

                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('legal_certificates');
    }
}
