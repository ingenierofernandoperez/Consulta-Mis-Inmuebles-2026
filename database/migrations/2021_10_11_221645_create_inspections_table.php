<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInspectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->string('inspection_name',255);
            $table->string('inspection_code',60)->unique();
            $table->string('city_code',6)->index();
            $table->string('state_code',3)->index();
            $table->string('country_code',3)->index();
            $table->foreign('country_code')->references('country_code')->on('countries')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('state_code')->references('state_code')->on('states')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('city_code')->references('city_code')->on('cities')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inspections');
    }
}
