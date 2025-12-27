<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Coach;
use App\Models\Program;
use App\Models\Exercise;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Coaches
        $marcus = User::create([
            'first_name' => 'Marcus',
            'last_name' => 'Reed',
            'email' => 'marcus@primal.com',
            'password' => Hash::make('coach123'),
            'role' => 'coach'
        ]);

        $elena = User::create([
            'first_name' => 'Elena',
            'last_name' => 'Voss',
            'email' => 'elena@primal.com',
            'password' => Hash::make('coach123'),
            'role' => 'coach'
        ]);

        // 2. Create Coach Profiles
        $marcusCoach = Coach::create([
            'user_id' => $marcus->id,
            'specialty' => 'Strength Lead',
            'experience_years' => 10,
            'bio' => 'Specializing in compound movements and mechanical leverage.',
            'profile_image' => 'coach_marcus.png',
            'philosophy' => 'Master the basics, build the engine.'
        ]);

        $elenaCoach = Coach::create([
            'user_id' => $elena->id,
            'specialty' => 'Mobility Expert',
            'experience_years' => 8,
            'bio' => 'Focused on bulletproofing joints and expanding range of motion.',
            'profile_image' => 'coach_elena.png',
            'philosophy' => 'Strength is useless if you can\'t move.'
        ]);

        // 3. Create Programs
        $strength = Program::create([
            'coach_id' => $marcusCoach->id,
            'name' => 'PRIMAL STRENGTH 5X5',
            'description' => 'Classic compound-heavy strength builder for power athletes.',
            'difficulty' => 'beginner',
            'focus' => 'STRENGTH'
        ]);

        $hypertrophy = Program::create([
            'coach_id' => $elenaCoach->id,
            'name' => 'HYPERTROPHY SPLIT',
            'description' => 'Designed for muscle density and visual definition.',
            'difficulty' => 'intermediate',
            'focus' => 'ESTHETICS'
        ]);

        // 4. Create Exercises for Strength
        $strength->exercises()->createMany([
            ['day_number' => 1, 'exercise_name' => 'Back Squat', 'sets' => 5, 'reps' => '5'],
            ['day_number' => 1, 'exercise_name' => 'Bench Press', 'sets' => 5, 'reps' => '5'],
            ['day_number' => 1, 'exercise_name' => 'Barbell Row', 'sets' => 5, 'reps' => '5'],
            ['day_number' => 2, 'exercise_name' => 'Deadlift', 'sets' => 1, 'reps' => '5'],
            ['day_number' => 2, 'exercise_name' => 'Shoulder Press', 'sets' => 5, 'reps' => '5']
        ]);

        // 5. Create Exercises for Hypertrophy
        $hypertrophy->exercises()->createMany([
            ['day_number' => 1, 'exercise_name' => 'Dumbbell Incline Press', 'sets' => 4, 'reps' => '12'],
            ['day_number' => 1, 'exercise_name' => 'Cable Chest Flys', 'sets' => 4, 'reps' => '15'],
            ['day_number' => 2, 'exercise_name' => 'Barbell Bicep Curls', 'sets' => 3, 'reps' => '12']
        ]);
    }
}
