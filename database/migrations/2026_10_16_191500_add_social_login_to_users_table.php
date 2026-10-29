<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddSocialLoginToUsersTable extends Migration
{
    /**
     * Agrega soporte para inicio de sesión con proveedores externos (Google, etc.).
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'provider')) {
                $table->string('provider', 20)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'provider_id')) {
                $table->string('provider_id', 191)->nullable()->after('provider');
                $table->index(['provider', 'provider_id'], 'users_provider_provider_id_index');
            }
        });

        // Google no entrega teléfono: se permite NULL (sin doctrine/dbal, SQL directo para MySQL).
        DB::statement('ALTER TABLE `users` MODIFY `phone` VARCHAR(20) NULL');
    }

    /**
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_provider_provider_id_index');
            $table->dropColumn(['provider', 'provider_id']);
        });

        DB::statement("UPDATE `users` SET `phone` = '' WHERE `phone` IS NULL");
        DB::statement('ALTER TABLE `users` MODIFY `phone` VARCHAR(20) NOT NULL');
    }
}
