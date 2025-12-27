<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WorkoutLog;
use App\Models\WorkoutSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicProfileController extends Controller
{
    public function show(User $user)
    {
        // Fetch stats from UserProfile
        $profile = $user->profile;
        
        // Fetch Personal Bests
        $personalBests = WorkoutLog::join('workout_sessions', 'workout_logs.session_id', '=', 'workout_sessions.id')
            ->where('workout_sessions.user_id', $user->id)
            ->join('exercises', 'workout_logs.exercise_id', '=', 'exercises.id')
            ->select('exercises.exercise_name', DB::raw('MAX(weight) as max_weight'))
            ->groupBy('exercises.exercise_name')
            ->get();

        // Count completed sessions
        $sessionCount = WorkoutSession::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        // Get active program name
        $activeProgram = $user->assignedProgram()->first()?->program->name ?? 'UNSPECIFIED';

        return view('war_card', compact('user', 'profile', 'personalBests', 'sessionCount', 'activeProgram'));
    }
}
