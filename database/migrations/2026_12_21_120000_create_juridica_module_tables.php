<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJuridicaModuleTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('legal_document_templates')) {
            Schema::create('legal_document_templates', function (Blueprint $table) {
                $table->id();
                $table->string('code', 32)->nullable()->index();
                $table->string('title', 350);
                $table->string('slug', 220)->unique();
                $table->unsignedTinyInteger('part_number')->default(1)->index();
                $table->string('part_name', 180)->nullable();
                $table->string('title_section', 200)->nullable();
                $table->string('sub_section', 220)->nullable();
                $table->string('item_number', 30)->nullable();
                $table->unsignedInteger('source_page')->nullable();
                $table->string('area_tag', 80)->nullable()->index();
                $table->string('contracting_category', 40)->nullable()->index(); // venta, arriendo, corretaje, avaluo, otro
                $table->boolean('is_real_estate_core')->default(false)->index();
                $table->string('status', 30)->default('pendiente_modelo')->index(); // pendiente_modelo, parametrizado, publicado
                $table->string('legal_basis', 255)->nullable();
                $table->longText('body_html')->nullable();
                $table->longText('variables_schema')->nullable();
                $table->text('notes')->nullable();
                $table->unsignedInteger('version')->default(1);
                $table->unsignedInteger('usage_count')->default(0);
                $table->string('active', 10)->default('Si');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('legal_contracts')) {
            Schema::create('legal_contracts', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('contract_type', 30)->index(); // venta, arriendo, corretaje, avaluo
                $table->string('title', 255);
                $table->unsignedBigInteger('template_id')->nullable()->index();
                $table->unsignedBigInteger('property_id')->nullable()->index();
                $table->unsignedBigInteger('agency_id')->nullable()->index();
                $table->unsignedBigInteger('agent_id')->nullable()->index();
                $table->unsignedBigInteger('primary_party_user_id')->nullable()->index();
                $table->unsignedBigInteger('secondary_party_user_id')->nullable()->index();
                $table->unsignedBigInteger('guarantor_user_id')->nullable()->index();
                $table->longText('parties_json')->nullable();
                $table->longText('financial_json')->nullable();
                $table->longText('variables_data')->nullable();
                $table->longText('rendered_html')->nullable();
                $table->decimal('amount', 15, 2)->default(0);
                $table->decimal('commission_amount', 15, 2)->default(0);
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->timestamp('signed_at')->nullable();
                $table->string('status', 30)->default('borrador')->index(); // borrador, en_revision, enviado_firma, vigente, finalizado, anulado
                $table->string('verification_hash', 64)->nullable()->index();
                $table->longText('attachments_json')->nullable();
                $table->text('observations')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        // Idempotent migration: do not drop legal archive tables automatically
    }
}
