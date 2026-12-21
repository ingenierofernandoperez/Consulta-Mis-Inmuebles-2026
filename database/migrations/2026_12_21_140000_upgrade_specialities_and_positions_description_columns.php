<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpgradeSpecialitiesAndPositionsDescriptionColumns extends Migration
{
    public function up()
    {
        $driver = DB::getDriverName();

        if (Schema::hasTable('specialities')) {
            if (!Schema::hasColumn('specialities', 'active')) {
                Schema::table('specialities', function (Blueprint $table) {
                    $table->string('active', 10)->default('Si')->after('description');
                });
            }
            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE `specialities` MODIFY `description` LONGTEXT NULL');
            }
        }

        if (Schema::hasTable('positions')) {
            if (!Schema::hasColumn('positions', 'active')) {
                Schema::table('positions', function (Blueprint $table) {
                    $table->string('active', 10)->default('Si')->after('description');
                });
            }
            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE `positions` MODIFY `description` LONGTEXT NULL');
            }
        }
    }

    public function down()
    {
        // Conserva LONGTEXT para evitar truncamiento de descripciones existentes.
    }
}
