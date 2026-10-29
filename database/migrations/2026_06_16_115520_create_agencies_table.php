<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgenciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agencies', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            $table->string('nit')->nullable();
            $table->string('slogan')->nullable();
            $table->foreignId('ceo_id')->nullable()->constrained('users');
            $table->foreignId('type_agency_id')->nullable()->constrained('type_agencies');
            $table->foreignId('bank_id')->nullable()->constrained('banks');
            $table->foreignId('type_account_bank_id')->nullable()->constrained('type_accounts_banks');
            $table->string('account_number')->nullable();
            $table->foreignId('contact_id')->nullable()->constrained('users');
            $table->string('country_id', 5)->nullable();
            $table->string('state_id', 5)->nullable();
            $table->string('city_id', 5)->nullable();
            $table->foreignId('type_direction_id')->nullable()->constrained('type_directions');
            $table->string('headquarters')->nullable();
            $table->string('complement')->nullable();
            $table->string('numeral')->nullable();
            $table->string('stripe')->nullable();
            $table->string('address')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->text('map_link')->nullable();
            $table->text('map_code')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('url')->nullable();
            $table->string('zipcode')->nullable();
            $table->text('description')->nullable();
            $table->string('long_logo')->nullable();
            $table->string('short_logo')->nullable();
            $table->string('rut')->nullable();
            $table->string('active')->default('Si');
            $table->softDeletes();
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
        Schema::dropIfExists('agencies');
    }
}
