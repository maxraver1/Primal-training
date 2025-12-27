<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use App\Models\Program;
use App\Models\ProgramAssignment;
use Illuminate\Http\Request;

class InitiationController extends Controller
{
    public function index()
    {
        // Check if already initiated
        if (auth()->user()->assignment) {
            return redirect()->route('dashboard');
        }
        return view('initiation');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'age' => 'required|integer|min:16|max:100',
            'weight' => 'required|integer|min:40|max:250',
            'goal' => 'required|in:strength,esthetics,endurance',
            'days_available' => 'required|in:3,4,6',
        ]);

        $user = auth()->user();

        // 1. Save or Update Profile
        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        // 2. Intelligent Program Assignment
        // Find a program that matches the goal
        $targetFocus = 'STRENGTH';
        if ($validated['goal'] === 'esthetics') $targetFocus = 'ESTHETICS';
        if ($validated['goal'] === 'endurance') $targetFocus = 'ENDURANCE';

        $program = Program::where('focus', $targetFocus)->first();

        // Fallback if no specific program found
        if (!$program) {
            $program = Program::first();
        }

        // 3. Create Assignment
        ProgramAssignment::create([
            'user_id' => $user->id,
            'program_id' => $program->id,
            'start_date' => now()
        ]);

        return redirect()->route('dashboard')->with('status', 'initiated');
    }
}
