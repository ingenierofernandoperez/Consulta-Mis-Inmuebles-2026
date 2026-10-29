<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->string('last_name', 60);
            $table->string('fullname', 150);
            $table->date('dob')->nullable();
            $table->unsignedBigInteger('gender_id')->nullable();
            $table->string('email', 255)->unique();
            $table->string('phone', 20);
            $table->unsignedBigInteger('type_people_id')->nullable();
            $table->unsignedBigInteger('type_document_id')->nullable();
            $table->string('document', 15)->nullable();
            $table->string('address')->nullable();
            $table->string('fulladdress', 255)->nullable();
            $table->unsignedBigInteger('country_id')->index()->nullable();
            $table->unsignedBigInteger('state_id')->index()->nullable();
            $table->unsignedBigInteger('city_id')->index()->nullable();
            $table->integer('zipcode', 10)->nullable();
            $table->text('description')->nullable();
            $table->boolean('online')->default(false)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('photo')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('type_people_id')->references('id')->on('type_people')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('type_document_id')->references('id')->on('type_documents')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('gender_id')->references('id')->on('genders')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('country_id')->references('id')->on('countries')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('state_id')->references('id')->on('states')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('city_id')->references('id')->on('cities')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
