<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('houses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->string('color_code', 20)->default('#ef4444');
            $table->string('motto')->nullable();
            $table->foreignId('house_teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->foreignId('captain_student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->integer('points')->default(0);
            $table->timestamps();
        });

        Schema::create('house_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_id')->constrained('houses')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['student_id', 'academic_year_id']);
        });

        Schema::create('house_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_id')->constrained('houses')->cascadeOnDelete();
            $table->integer('points');
            $table->string('reason');
            $table->string('category', 50)->default('competition');
            $table->foreignId('awarded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('awarded_date');
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('activity_type', ['curricular', 'co_curricular'])->default('curricular')->index();
            $table->string('category', 80);
            $table->foreignId('school_class_id')->nullable()->constrained('school_classes')->nullOnDelete();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->date('activity_date');
            $table->string('venue')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['upcoming', 'ongoing', 'completed', 'cancelled'])->default('upcoming');
            $table->timestamps();
        });

        Schema::create('activity_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('position', 40)->nullable();
            $table->string('marks_or_score', 40)->nullable();
            $table->string('remarks')->nullable();
            $table->boolean('certificate_issued')->default(false);
            $table->timestamps();
            $table->unique(['activity_id', 'student_id']);
        });

        Schema::create('sports_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('sport_category', 60);
            $table->date('event_date');
            $table->string('venue')->nullable();
            $table->boolean('house_based')->default(true);
            $table->foreignId('coach_teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->text('description')->nullable();
            $table->enum('status', ['upcoming', 'ongoing', 'completed'])->default('upcoming');
            $table->timestamps();
        });

        Schema::create('sports_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sports_event_id')->constrained('sports_events')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('house_id')->nullable()->constrained('houses')->nullOnDelete();
            $table->string('team_name')->nullable();
            $table->string('score', 40)->nullable();
            $table->string('position', 40)->nullable();
            $table->enum('attendance_status', ['registered', 'present', 'absent'])->default('registered');
            $table->timestamps();
            $table->unique(['sports_event_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sports_participants');
        Schema::dropIfExists('sports_events');
        Schema::dropIfExists('activity_participants');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('house_points');
        Schema::dropIfExists('house_members');
        Schema::dropIfExists('houses');
    }
};
