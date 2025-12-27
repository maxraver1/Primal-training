<?php

namespace App\Http\Controllers;

use App\Models\WorkoutSession;
use App\Models\WorkoutLog;
use App\Models\ProgramAssignment;
use App\Models\Exercise;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    /**
     * Start a new training session.
     */
    public function start()
    {
        $user = auth()->user();
        $assignment = ProgramAssignment::where('user_id', $user->id)->first();

        if (!$assignment) {
            return redirect()->route('initiation');
        }

        // Calculate current day
        $completedSessionsCount = WorkoutSession::where('user_id', $user->id)
            ->where('program_id', $assignment->program_id)
            ->where('status', 'completed')
            ->count();

        $maxDay = $assignment->program->exercises()->max('day_number') ?: 1;
        $currentDay = ($completedSessionsCount % $maxDay) + 1;

        $exercises = $assignment->program->exercises()->where('day_number', $currentDay)->get();

        // Create an active session record
        $session = WorkoutSession::create([
            'user_id' => $user->id,
            'program_id' => $assignment->program_id,
            'status' => 'active',
            'started_at' => now(),
        ]);

        return view('session_active', compact('session', 'exercises', 'currentDay'));
    }

    /**
     * Handle the completion of a training session.
     */
    public function finish(Request $request, WorkoutSession $session)
    {
        // 1. Process Logs
        $logs = $request->input('logs', []);
        
        foreach ($logs as $exerciseId => $sets) {
            foreach ($sets as $setNumber => $data) {
                if (!empty($data['weight']) && !empty($data['reps'])) {
                    WorkoutLog::create([
                        'session_id' => $session->id,
                        'exercise_id' => $exerciseId,
                        'set_number' => $setNumber,
                        'weight' => $data['weight'],
                        'reps' => $data['reps'],
                    ]);
                }
            }
        }

        // 2. Mark Session as Completed
        $session->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('status', 'completed');
    }
}
