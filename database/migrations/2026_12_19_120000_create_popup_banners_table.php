<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePopupBannersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('popup_banners')) {
            Schema::create('popup_banners', function (Blueprint $table) {
                $table->id();
                $table->string('name', 180);
                $table->string('badge', 80)->nullable();
                $table->string('title', 200)->nullable();
                $table->string('subtitle', 255)->nullable();
                $table->text('description')->nullable();

                // Módulo / Evento a mostrar en la ventana emergente
                $table->string('module_type', 40)->default('custom');
                // property_sale, property_rental, service, post, survey, catalog, glossary, custom
                $table->unsignedBigInteger('target_id')->nullable();
                $table->string('target_key', 100)->nullable();

                // Estilo visual y elegancia
                $table->string('image', 255)->nullable();
                $table->string('theme_style', 30)->default('emerald'); // emerald, midnight, sapphire, gold, light
                $table->string('layout_style', 30)->default('split');  // split, hero_top, overlay
                $table->boolean('show_countdown')->default(false);

                // Botones de participación al visitante
                $table->string('primary_btn_text', 90)->nullable();
                $table->string('primary_btn_url', 500)->nullable();
                $table->string('secondary_btn_text', 90)->nullable();
                $table->string('secondary_btn_url', 500)->nullable();
                $table->boolean('show_flipbook_btn')->default(true);
                $table->boolean('show_whatsapp_btn')->default(true);
                $table->string('whatsapp_text', 255)->nullable();
                $table->boolean('show_subscription_form')->default(false);
                $table->boolean('show_dismiss_today')->default(true);

                // Periodicidad y programación
                $table->string('frequency', 30)->default('once_day');
                // always, once_session, once_day, every_3_days, once_week, once_ever
                $table->unsignedSmallInteger('delay_seconds')->default(3);
                $table->timestamp('starts_at')->nullable();
                $table->timestamp('ends_at')->nullable();
                $table->integer('priority')->default(10);
                $table->string('active', 2)->default('Si');

                // Métricas de interacción
                $table->unsignedBigInteger('views_count')->default(0);
                $table->unsignedBigInteger('clicks_count')->default(0);
                $table->unsignedBigInteger('created_by')->nullable();

                $table->timestamps();
                $table->softDeletes();

                $table->index(['active', 'priority'], 'popup_banners_active_prio_idx');
                $table->index(['starts_at', 'ends_at'], 'popup_banners_schedule_idx');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('popup_banners');
    }
}
