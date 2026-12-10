<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemNotificationsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('system_notifications')) {
            Schema::create('system_notifications', function (Blueprint $table) {
                $table->id();
                $table->string('title', 180);
                $table->longText('message');
                $table->string('type', 30)->default('info'); // info, announcement, success, warning, urgent
                $table->string('priority', 20)->default('normal'); // low, normal, high, urgent
                $table->string('icon', 60)->nullable();
                $table->string('action_label', 80)->nullable();
                $table->string('action_url', 500)->nullable();
                $table->string('target_type', 20)->default('all'); // all, roles, users
                $table->text('target_role_ids')->nullable(); // JSON array of role IDs
                $table->boolean('show_on_dashboard')->default(true);
                $table->boolean('show_on_login_modal')->default(true);
                $table->boolean('require_read_confirmation')->default(true);
                $table->timestamp('starts_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->string('active', 2)->default('Si');
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['active', 'target_type']);
                $table->index(['starts_at', 'expires_at']);
            });
        }

        if (!Schema::hasTable('system_notification_recipients')) {
            Schema::create('system_notification_recipients', function (Blueprint $table) {
                $table->id();
                $table->foreignId('system_notification_id')
                    ->constrained('system_notifications')
                    ->onDelete('cascade');
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->onDelete('cascade');
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->string('read_ip', 45)->nullable();
                $table->timestamp('modal_dismissed_at')->nullable();
                $table->timestamps();

                $table->unique(['system_notification_id', 'user_id'], 'sys_notif_recipient_unique');
                $table->index(['user_id', 'is_read'], 'sys_notif_user_read_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('system_notification_recipients');
        Schema::dropIfExists('system_notifications');
    }
}
