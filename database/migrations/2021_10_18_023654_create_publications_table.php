<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePublicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('property_id')->index();
            $table->unsignedBigInteger('type_publication_id')->index();
            $table->text('websites')->nullable();
            $table->tinyInteger('on_real_state');
            $table->tinyInteger('agents_share');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            // Foreign key to properties will be added in create_properties_table.php to avoid circular dependency
            $table->foreign('type_publication_id')->references('id')->on('type_publications')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('publications');
    }
}
