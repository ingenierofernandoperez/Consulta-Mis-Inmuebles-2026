<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('city_name',100);
            $table->string('city_code',6)->unique();
            $table->string('state_code',3)->index();
            $table->string('country_code',3)->index();
            $table->string('flag',100)->nullable();
            $table->foreign('country_code')->references('country_code')->on('countries')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('state_code')->references('state_code')->on('states')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('cities');
    }
}
