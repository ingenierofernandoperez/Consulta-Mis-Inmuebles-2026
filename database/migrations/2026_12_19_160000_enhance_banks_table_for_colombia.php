<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnhanceBanksTableForColombia extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('banks')) {
            Schema::create('banks', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('slug', 191)->nullable()->index();
                $table->string('code', 30)->nullable();
                $table->string('entity_type', 40)->default('Banco');
                $table->string('image', 255)->nullable();
                $table->string('website', 255)->nullable();
                $table->string('color', 20)->nullable();
                $table->text('description')->nullable();
                $table->string('active', 10)->default('Si');
                $table->softDeletes();
                $table->timestamps();
            });
        } else {
            Schema::table('banks', function (Blueprint $table) {
                if (!Schema::hasColumn('banks', 'slug')) {
                    $table->string('slug', 191)->nullable()->index();
                }
                if (!Schema::hasColumn('banks', 'code')) {
                    $table->string('code', 30)->nullable();
                }
                if (!Schema::hasColumn('banks', 'entity_type')) {
                    $table->string('entity_type', 40)->default('Banco');
                }
                if (!Schema::hasColumn('banks', 'image')) {
                    $table->string('image', 255)->nullable();
                }
                if (!Schema::hasColumn('banks', 'website')) {
                    $table->string('website', 255)->nullable();
                }
                if (!Schema::hasColumn('banks', 'color')) {
                    $table->string('color', 20)->nullable();
                }
                if (!Schema::hasColumn('banks', 'description')) {
                    $table->text('description')->nullable();
                }
                if (!Schema::hasColumn('banks', 'active')) {
                    $table->string('active', 10)->default('Si');
                }
                if (!Schema::hasColumn('banks', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        if (!Schema::hasTable('type_accounts_banks')) {
            Schema::create('type_accounts_banks', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('active', 10)->default('Si');
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        // Idempotent migration: do not drop existing bank data on rollback
    }
}
