<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('behaviour_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('record_type', ['positive', 'disciplinary', 'counselling'])->default('positive');
            $table->date('incident_date');
            $table->string('title');
            $table->text('description');
            $table->text('action_taken')->nullable();
            $table->boolean('parent_notified')->default(false);
            $table->timestamps();
        });

        Schema::create('health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('blood_group', 10)->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->text('allergies')->nullable();
            $table->text('medical_conditions')->nullable();
            $table->string('emergency_contact', 30)->nullable();
            $table->text('doctor_notes')->nullable();
            $table->date('last_checkup_date')->nullable();
            $table->timestamps();
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('title');
            $table->enum('category', ['academic', 'sports', 'cultural', 'attendance', 'other'])->default('academic');
            $table->string('award_level', 60)->default('School');
            $table->date('award_date');
            $table->string('certificate_path')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('feedback_complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category', 60)->default('general');
            $table->boolean('is_anonymous')->default(false);
            $table->string('subject');
            $table->text('message');
            $table->enum('type', ['feedback', 'complaint'])->default('feedback');
            $table->enum('status', ['open', 'in_review', 'resolved', 'closed'])->default('open');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('admin_response')->nullable();
            $table->timestamps();
        });

        Schema::create('transport_vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_number', 30)->unique();
            $table->string('vehicle_type', 40)->default('Bus');
            $table->unsignedSmallInteger('capacity')->default(40);
            $table->string('driver_name');
            $table->string('driver_phone', 20);
            $table->string('driver_license', 50)->nullable();
            $table->date('maintenance_due_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('transport_routes', function (Blueprint $table) {
            $table->id();
            $table->string('route_name');
            $table->foreignId('transport_vehicle_id')->nullable()->constrained('transport_vehicles')->nullOnDelete();
            $table->json('stops_json')->nullable();
            $table->decimal('monthly_fee', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('transport_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('transport_route_id')->constrained('transport_routes')->cascadeOnDelete();
            $table->string('stop_name');
            $table->time('pickup_time')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('hostel_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('hostel_name', 80);
            $table->string('room_number', 20);
            $table->string('room_type', 40)->default('Shared');
            $table->unsignedTinyInteger('capacity')->default(4);
            $table->unsignedTinyInteger('occupied_beds')->default(0);
            $table->decimal('monthly_fee', 10, 2)->default(0);
            $table->timestamps();
            $table->unique(['hostel_name', 'room_number']);
        });

        Schema::create('hostel_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('hostel_room_id')->constrained('hostel_rooms')->cascadeOnDelete();
            $table->string('bed_number', 20)->nullable();
            $table->date('allocated_date');
            $table->date('vacated_date')->nullable();
            $table->enum('status', ['active', 'vacated'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hostel_allocations');
        Schema::dropIfExists('hostel_rooms');
        Schema::dropIfExists('transport_allocations');
        Schema::dropIfExists('transport_routes');
        Schema::dropIfExists('transport_vehicles');
        Schema::dropIfExists('feedback_complaints');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('health_records');
        Schema::dropIfExists('behaviour_records');
    }
};
