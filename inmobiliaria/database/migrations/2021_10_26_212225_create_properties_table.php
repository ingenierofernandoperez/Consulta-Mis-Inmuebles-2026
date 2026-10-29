<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('real_estate_registration')->nullable();
            $table->string('title');
            $table->string('subtitle');
            $table->string('slug');
            $table->enum('exclusive', ['No','Si'])->default('No');
            $table->unsignedBigInteger('category_id')->index();
            $table->unsignedBigInteger('zone_id')->index();
            $table->unsignedBigInteger('stratum_id')->index();
            $table->unsignedBigInteger('status_id')->index();
            $table->unsignedBigInteger('condition_id')->index();
            $table->unsignedBigInteger('agent_id')->index();
            $table->tinyInteger('bedrooms',2)->nullable();
            $table->tinyInteger('bathrooms',2)->nullable();
            $table->tinyInteger('garages',2)->nullable();
            $table->string('country_code',3)->index();
            $table->string('state_code',3)->index();
            $table->string('city_code',6)->index();
            $table->string('inspection_code',60)->index();
            $table->string('neighborhood_code',60)->index();
            $table->text('address')->nullable();
            $table->integer('zipcode',5)->nullable();
            $table->unsignedBigInteger('sale_price',10)->nullable();
            $table->unsignedBigInteger('sale_rental',10)->nullable();
            $table->string('latitude',60)->nullable();
            $table->string('length',60)->nullable();
            $table->text('map_code')->nullable();
            $table->smallInteger('area',5);
            $table->smallInteger('built_area',5)->nullable();
            $table->smallInteger('total_area',5)->nullable();
            $table->smallInteger('antiquity',5)->nullable();
            $table->text('entities')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('publication_id')->index();
            $table->integer('views',11)->nullable();
            $table->tinyInteger('stars',3)->nullable();
            $table->enum('rating', ['1','2','3','4','5'])->nullable();
            $table->enum('active', ['No','Si'])->default('Si')->nullable();
            $table->string('main_photo')->nullable();
            $table->text('photos')->nullable();
            $table->string('main_audio')->nullable();
            $table->text('audios')->nullable();
            $table->string('main_video')->nullable();
            $table->text('videos')->nullable();
            $table->unsignedBigInteger('creator_id')->nullable()->index();
            $table->unsignedBigInteger('editor_id')->nullable()->index();
            $table->unsignedBigInteger('deleter_id')->nullable()->index();
            $table->foreign('category_id')->references('id')->on('categories')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('zone_id')->references('id')->on('zones')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('stratum_id')->references('id')->on('stratums')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('status_id')->references('id')->on('statuss')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('condition_id')->references('id')->on('conditions')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('agent_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('publication_id')->references('id')->on('publications')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('country_code')->references('country_code')->on('countries')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('state_code')->references('state_code')->on('states')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('city_code')->references('city_code')->on('cities')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('inspection_code')->references('inspection_code')->on('inspections')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('neighborhood_code')->references('neighborhood_code')->on('neighborhoods')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('creator_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('editor_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('deleter_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('properties');
    }
}
