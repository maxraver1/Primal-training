<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. User Profiles
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('age')->nullable();
            $table->integer('weight')->nullable();
            $table->enum('goal', ['strength', 'esthetics', 'endurance']);
            $table->enum('experience', ['beginner', 'intermediate', 'advanced'])->default('beginner');
            $table->integer('days_available')->default(3);
            $table->timestamps();
        });

        // 2. Coaches Profiles
        Schema::create('coaches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('specialty')->nullable();
            $table->integer('experience_years')->nullable();
            $table->text('bio')->nullable();
            $table->string('profile_image')->nullable();
            $table->text('philosophy')->nullable();
            $table->timestamps();
        });

        // 3. Programs
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coach_id')->nullable()->constrained('coaches')->onDelete('set null');
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('difficulty', ['beginner', 'intermediate', 'advanced']);
            $table->string('focus')->nullable();
            $table->timestamps();
        });

        // 4. Program Assignments
        Schema::create('program_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->timestamps();
        });

        // 5. Exercises
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->integer('day_number');
            $table->string('exercise_name');
            $table->integer('sets')->default(3);
            $table->string('reps')->default('10');
            $table->timestamps();
        });

        // 6. Workout Sessions
        Schema::create('workout_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['active', 'completed'])->default('active');
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // 7. Workout Logs
        Schema::create('workout_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('workout_sessions')->onDelete('cascade');
            $table->foreignId('exercise_id')->constrained()->onDelete('cascade');
            $table->integer('set_number');
            $table->decimal('weight', 10, 2);
            $table->integer('reps');
            $table->timestamps();
        });

        // 8. Bookings
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('class_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('workout_logs');
        Schema::dropIfExists('workout_sessions');
        Schema::dropIfExists('exercises');
        Schema::dropIfExists('program_assignments');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('coaches');
        Schema::dropIfExists('user_profiles');
    }
};
