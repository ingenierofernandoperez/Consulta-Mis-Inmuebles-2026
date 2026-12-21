<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnhanceServicesTableWithLegalContent extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('services')) {
            return;
        }

        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'subtitle')) {
                $table->string('subtitle', 255)->nullable();
            }
            if (!Schema::hasColumn('services', 'badge')) {
                $table->string('badge', 100)->nullable();
            }
            if (!Schema::hasColumn('services', 'legal_framework')) {
                $table->longText('legal_framework')->nullable();
            }
            if (!Schema::hasColumn('services', 'deliverables')) {
                $table->longText('deliverables')->nullable();
            }
            if (!Schema::hasColumn('services', 'requirements')) {
                $table->longText('requirements')->nullable();
            }
            if (!Schema::hasColumn('services', 'process_steps')) {
                $table->longText('process_steps')->nullable();
            }
            if (!Schema::hasColumn('services', 'faqs')) {
                $table->longText('faqs')->nullable();
            }
            if (!Schema::hasColumn('services', 'coverage')) {
                $table->string('coverage', 180)->nullable();
            }
            if (!Schema::hasColumn('services', 'estimated_time')) {
                $table->string('estimated_time', 140)->nullable();
            }
            if (!Schema::hasColumn('services', 'target_audience')) {
                $table->string('target_audience', 255)->nullable();
            }
            if (!Schema::hasColumn('services', 'price_note')) {
                $table->string('price_note', 180)->nullable();
            }
            if (!Schema::hasColumn('services', 'cta_text')) {
                $table->string('cta_text', 120)->nullable();
            }
            if (!Schema::hasColumn('services', 'legal_updated_at')) {
                $table->date('legal_updated_at')->nullable();
            }
            if (!Schema::hasColumn('services', 'image_style')) {
                $table->string('image_style', 40)->nullable();
            }
            if (!Schema::hasColumn('services', 'image_caption')) {
                $table->string('image_caption', 255)->nullable();
            }
        });
    }

    public function down()
    {
        // Idempotent enhancement migration: preserve service records on rollback
    }
}
