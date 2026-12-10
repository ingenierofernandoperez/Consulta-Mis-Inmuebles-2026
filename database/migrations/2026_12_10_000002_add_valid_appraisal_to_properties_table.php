<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddValidAppraisalToPropertiesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('properties') && !Schema::hasColumn('properties', 'valid_appraisal')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->string('valid_appraisal', 10)->default('No')->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('properties') && Schema::hasColumn('properties', 'valid_appraisal')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->dropColumn('valid_appraisal');
            });
        }
    }
}
