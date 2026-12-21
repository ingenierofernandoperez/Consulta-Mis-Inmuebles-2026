<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpgradeInventoriesAndCreateDigitalSignaturesTables extends Migration
{
    public function up()
    {
        // 1. Extender tabla `inventories` para Acta Dinámica de Inventario Inmobiliario
        if (Schema::hasTable('inventories')) {
            Schema::table('inventories', function (Blueprint $table) {
                if (!Schema::hasColumn('inventories', 'property_id')) {
                    $table->unsignedBigInteger('property_id')->nullable()->index();
                }
                if (!Schema::hasColumn('inventories', 'contract_id')) {
                    $table->unsignedBigInteger('contract_id')->nullable()->index();
                }
                if (!Schema::hasColumn('inventories', 'agency_id')) {
                    $table->unsignedBigInteger('agency_id')->nullable()->index();
                }
                if (!Schema::hasColumn('inventories', 'landlord_user_id')) {
                    $table->unsignedBigInteger('landlord_user_id')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'tenant_user_id')) {
                    $table->unsignedBigInteger('tenant_user_id')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'owner_user_id')) {
                    $table->unsignedBigInteger('owner_user_id')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'inventory_type')) {
                    $table->string('inventory_type', 40)->default('entrega_inicial');
                }
                if (!Schema::hasColumn('inventories', 'initial_date')) {
                    $table->date('initial_date')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'final_date')) {
                    $table->date('final_date')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'property_name')) {
                    $table->string('property_name', 255)->nullable();
                }
                if (!Schema::hasColumn('inventories', 'property_code')) {
                    $table->string('property_code', 60)->nullable();
                }
                if (!Schema::hasColumn('inventories', 'property_address')) {
                    $table->string('property_address', 255)->nullable();
                }
                if (!Schema::hasColumn('inventories', 'parties_json')) {
                    $table->longText('parties_json')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'spaces_json')) {
                    $table->longText('spaces_json')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'utilities_json')) {
                    $table->longText('utilities_json')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'keys_json')) {
                    $table->longText('keys_json')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'evidences_json')) {
                    $table->longText('evidences_json')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'legal_clause_text')) {
                    $table->longText('legal_clause_text')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'observations')) {
                    $table->longText('observations')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'status')) {
                    $table->string('status', 30)->default('borrador')->index();
                }
                if (!Schema::hasColumn('inventories', 'verification_hash')) {
                    $table->string('verification_hash', 64)->nullable()->index();
                }
                if (!Schema::hasColumn('inventories', 'created_by')) {
                    $table->unsignedBigInteger('created_by')->nullable();
                }
                if (!Schema::hasColumn('inventories', 'updated_by')) {
                    $table->unsignedBigInteger('updated_by')->nullable();
                }
            });

            if (DB::getDriverName() === 'mysql') {
                try {
                    DB::statement('ALTER TABLE `inventories` MODIFY `type_inventory_id` BIGINT UNSIGNED NULL');
                    DB::statement('ALTER TABLE `inventories` MODIFY `sale_price` DECIMAL(15,2) NULL DEFAULT 0');
                    DB::statement('ALTER TABLE `inventories` MODIFY `stock` INT NULL DEFAULT 0');
                } catch (\Throwable $e) {
                    // Ignorar si la tabla ya tiene definiciones compatibles
                }
            }
        }

        // 2. Sobres de Firma Electrónica (Ley 527/1999 y Decreto 2364/2012)
        if (!Schema::hasTable('signature_envelopes')) {
            Schema::create('signature_envelopes', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('title', 255);
                $table->string('document_type', 40)->default('contrato')->index(); // contrato, inventario, modelo, libre
                $table->string('signable_type', 120)->nullable()->index();
                $table->unsignedBigInteger('signable_id')->nullable()->index();
                $table->unsignedBigInteger('agency_id')->nullable()->index();
                $table->string('document_hash', 64)->nullable()->index();
                $table->string('final_hash', 64)->nullable()->index();
                $table->longText('document_html_snapshot')->nullable();
                $table->string('attachment_path', 255)->nullable();
                $table->boolean('require_otp')->default(false);
                $table->string('status', 30)->default('pendiente')->index(); // borrador, pendiente, parcialmente_firmado, completado, rechazado, expirado, anulado
                $table->text('message')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        // 3. Firmantes individuales con token seguro, OTP, firma manuscrita y sello forense
        if (!Schema::hasTable('signature_signers')) {
            Schema::create('signature_signers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('envelope_id')->index();
                $table->unsignedSmallInteger('signing_order')->default(1);
                $table->string('role_label', 120);
                $table->string('name', 180);
                $table->string('doc_type', 30)->default('C.C.');
                $table->string('doc_number', 60)->nullable();
                $table->string('email', 180)->nullable();
                $table->string('phone', 40)->nullable();
                $table->string('token', 80)->unique();
                $table->string('otp_code', 10)->nullable();
                $table->timestamp('otp_expires_at')->nullable();
                $table->timestamp('otp_verified_at')->nullable();
                $table->string('signature_type', 30)->nullable(); // manuscrita, tipografica
                $table->longText('signature_image')->nullable();
                $table->string('typed_signature', 180)->nullable();
                $table->boolean('accepted_terms')->default(false);
                $table->string('status', 30)->default('pendiente')->index(); // pendiente, firmado, rechazado
                $table->text('rejection_reason')->nullable();
                $table->timestamp('viewed_at')->nullable();
                $table->timestamp('signed_at')->nullable();
                $table->string('ip_address', 64)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('geolocation', 120)->nullable();
                $table->string('signer_hash', 64)->nullable();
                $table->timestamps();
            });
        }

        // 4. Bitácora Forense de Auditoría (Inmutabilidad probatoria Art. 244 CGP)
        if (!Schema::hasTable('signature_audit_logs')) {
            Schema::create('signature_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('envelope_id')->index();
                $table->unsignedBigInteger('signer_id')->nullable()->index();
                $table->string('event', 60)->index();
                $table->text('description')->nullable();
                $table->string('ip_address', 64)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('event_hash', 64)->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('signature_audit_logs');
        Schema::dropIfExists('signature_signers');
        Schema::dropIfExists('signature_envelopes');
    }
}
