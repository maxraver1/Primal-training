<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\ProgramAssignment;
use App\Models\WorkoutSession;
use App\Models\WorkoutLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // 1. Get Active Program
        $assignment = ProgramAssignment::where('user_id', $user->id)
            ->with('program')
            ->first();

        $activeProgram = $assignment ? $assignment->program : null;
        $exercises = [];
        $currentDay = 1;

        if ($activeProgram) {
            // 2. Intelligent Day Calculation
            // Count completed sessions for this specific program and user
            $completedSessionsCount = WorkoutSession::where('user_id', $user->id)
                ->where('program_id', $activeProgram->id)
                ->where('status', 'completed')
                ->count();

            // Total days in this program
            $maxDay = $activeProgram->exercises()->max('day_number') ?: 1;
            
            // Calculate which day the user is on
            // (e.g. if they finished Day 1 and Day 2 of a 2-day program, next is Day 1 again)
            $currentDay = ($completedSessionsCount % $maxDay) + 1;

            $exercises = $activeProgram->exercises()
                ->where('day_number', $currentDay)
                ->get();
        }

        // 3. Automated Personal Bests (PRs)
        // We look for specific movement patterns in the logs
        $stats = [
            'Deadlift' => $this->getBestWeight($user->id, 'Deadlift'),
            'Back Squat' => $this->getBestWeight($user->id, 'Back Squat'),
            'Bench Press' => $this->getBestWeight($user->id, 'Bench Press'),
        ];

        return view('dashboard', compact('activeProgram', 'exercises', 'currentDay', 'stats'));
    }

    /**
     * Helper to fetch the peak load for a specific exercise from the user's history.
     */
    private function getBestWeight($userId, $exerciseName)
    {
        return DB::table('workout_logs')
            ->join('workout_sessions', 'workout_logs.session_id', '=', 'workout_sessions.id')
            ->join('exercises', 'workout_logs.exercise_id', '=', 'exercises.id')
            ->where('workout_sessions.user_id', $userId)
            ->where('exercises.exercise_name', 'LIKE', '%' . $exerciseName . '%')
            ->max('workout_logs.weight') ?: '--';
    }
}
