<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCoursesAndEnrollmentsTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('courses')) {
            Schema::create('courses', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->nullable()->index();
                $table->string('title', 255);
                $table->string('slug', 255)->unique();
                $table->string('subtitle', 300)->nullable();
                $table->string('category', 50)->default('inmobiliario')->index();
                $table->string('course_type', 40)->default('curso')->index();
                $table->string('modality', 40)->default('virtual_en_vivo')->index();
                $table->string('level', 30)->default('intermedio');
                $table->integer('duration_hours')->default(8);
                $table->integer('sessions_count')->default(4);
                $table->string('schedule_text', 180)->nullable();
                $table->date('start_date')->nullable()->index();
                $table->date('end_date')->nullable();
                $table->string('location', 220)->nullable();
                $table->string('meeting_url', 255)->nullable();
                $table->unsignedBigInteger('instructor_user_id')->nullable()->index();
                $table->string('instructor_name', 160)->nullable();
                $table->string('instructor_title', 200)->nullable();
                $table->text('instructor_bio')->nullable();
                $table->decimal('price', 14, 2)->default(0);
                $table->decimal('promo_price', 14, 2)->nullable();
                $table->string('price_note', 200)->nullable();
                $table->integer('capacity')->default(30);
                $table->string('certificate_included', 10)->default('Si');
                $table->string('certificate_hours_label', 120)->nullable();
                $table->string('image', 255)->nullable();
                $table->string('brochure_file', 255)->nullable();
                $table->string('video_preview_url', 255)->nullable();
                $table->text('summary')->nullable();
                $table->longText('description')->nullable();
                $table->longText('objectives_json')->nullable();
                $table->string('target_audience', 255)->nullable();
                $table->longText('syllabus_json')->nullable();
                $table->longText('materials_json')->nullable();
                $table->longText('legal_framework_json')->nullable();
                $table->longText('faqs_json')->nullable();
                $table->string('featured', 10)->default('No')->index();
                $table->string('status', 30)->default('publicado')->index();
                $table->string('active', 10)->default('Si')->index();
                $table->unsignedInteger('views')->default(0);
                $table->unsignedBigInteger('creator_id')->nullable();
                $table->unsignedBigInteger('editor_id')->nullable();
                $table->unsignedBigInteger('deleter_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('course_enrollments')) {
            Schema::create('course_enrollments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('course_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('enrollment_code', 40)->unique();
                $table->string('full_name', 180);
                $table->string('document_type', 20)->default('C.C.');
                $table->string('document_number', 40)->nullable()->index();
                $table->string('email', 160)->index();
                $table->string('phone', 40)->nullable();
                $table->string('city', 100)->nullable();
                $table->string('company_or_role', 160)->nullable();
                $table->string('modality_choice', 40)->nullable();
                $table->text('notes')->nullable();
                $table->string('accepted_habeas_data', 10)->default('Si');
                $table->string('accepted_terms', 10)->default('Si');
                $table->string('status', 30)->default('pendiente')->index();
                $table->string('payment_status', 30)->default('pendiente')->index();
                $table->decimal('amount_paid', 14, 2)->default(0);
                $table->string('payment_reference', 120)->nullable();
                $table->integer('attendance_percent')->default(0);
                $table->decimal('grade', 4, 2)->nullable();
                $table->string('certificate_code', 60)->nullable()->unique();
                $table->timestamp('certificate_issued_at')->nullable();
                $table->string('source', 40)->default('web_publico');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('course_enrollments');
        Schema::dropIfExists('courses');
    }
}
