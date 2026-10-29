<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name',100);
            $table->string('country_id', 3)->index();
            $table->string('state_id', 3)->index();
            $table->string('city_id', 6)->index();
            $table->text('address')->nullable();
            $table->string('contact',100);
            $table->unsignedBigInteger('phone');
            $table->string('url',100)->nullable();
            $table->string('email',100)->unique();
            $table->text('description')->nullable();
            $table->string('logo',100)->nullable();
            $table->foreign('country_id')->references('country_code')->on('countries')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('state_id')->references('state_code')->on('states')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('city_id')->references('city_code')->on('cities')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('companies');
    }
}
