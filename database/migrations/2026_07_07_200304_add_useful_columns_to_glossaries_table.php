<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsefulColumnsToGlossariesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('glossaries', function (Blueprint $table) {
            $table->integer('useful_yes')->default(0)->after('useful');
            $table->integer('useful_no')->default(0)->after('useful_yes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('glossaries', function (Blueprint $table) {
            $table->dropColumn(['useful_yes', 'useful_no']);
        });
    }
}
