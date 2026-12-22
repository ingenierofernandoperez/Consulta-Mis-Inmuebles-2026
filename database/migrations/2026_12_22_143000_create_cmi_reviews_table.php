<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmiReviewsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('cmi_reviews')) {
            return;
        }

        Schema::create('cmi_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('source', 20)->default('manual'); // manual, google
            $table->string('google_review_id', 120)->nullable()->unique();
            $table->string('author_name', 180);
            $table->string('author_role', 140)->nullable()->default('Cliente Verificado');
            $table->string('author_photo', 500)->nullable();
            $table->string('author_url', 500)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->longText('comment');
            $table->string('relative_time_description', 120)->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('placement', 20)->default('both'); // home, nosotros, both
            $table->string('featured', 5)->default('No'); // Si, No
            $table->integer('display_order')->default(100);
            $table->string('active', 5)->default('Si'); // Si (visible), No (oculto)
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['active', 'placement', 'display_order']);
            $table->index(['source', 'active']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('cmi_reviews');
    }
}
