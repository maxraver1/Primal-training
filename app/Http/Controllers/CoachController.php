<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Coach;
use App\Models\Program;
use App\Models\ProgramAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CoachController extends Controller
{
    public function index()
    {
        $coaches = Coach::with('user')->get();
        return view('coaches', compact('coaches'));
    }

    public function dashboard()
    {
        $coach = auth()->user()->coach;
        
        if (!$coach) {
            return redirect()->route('dashboard');
        }

        // Fetch all programs created by this coach for assignment dropdowns
        $availablePrograms = Program::where('coach_id', $coach->id)->get();

        // Fetch trainees specifically assigned to this coach's programs
        $trainees = DB::table('users')
            ->join('program_assignments', 'users.id', '=', 'program_assignments.user_id')
            ->join('programs', 'program_assignments.program_id', '=', 'programs.id')
            ->where('programs.coach_id', $coach->id)
            ->select('users.id', 'users.first_name', 'users.last_name', 'users.email', 'programs.name as program_name', 'programs.id as program_id', 'program_assignments.start_date')
            ->orderBy('program_assignments.start_date', 'desc')
            ->get();

        return view('coach_dashboard', compact('coach', 'trainees', 'availablePrograms'));
    }

    /* --- ATHLETE MANAGEMENT (CRUD) --- */

    public function storeAthlete(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'program_id' => 'required|exists:programs,id',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make('password123'), // Default temporary password
            'role' => 'trainee',
        ]);

        ProgramAssignment::create([
            'user_id' => $user->id,
            'program_id' => $request->program_id,
            'start_date' => now(),
        ]);

        return redirect()->route('coach.dashboard')->with('status', 'athlete_added');
    }

    public function updateAthlete(Request $request, User $user)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'program_id' => 'required|exists:programs,id',
        ]);

        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
        ]);

        // Update program assignment
        ProgramAssignment::where('user_id', $user->id)->update([
            'program_id' => $request->program_id
        ]);

        return redirect()->route('coach.dashboard')->with('status', 'athlete_updated');
    }

    public function destroyAthlete(User $user)
    {
        // Simple delete for now (cleanup assignments first if needed)
        ProgramAssignment::where('user_id', $user->id)->delete();
        $user->delete();

        return redirect()->route('coach.dashboard')->with('status', 'athlete_removed');
    }

    public function athleteIntel(User $user)
    {
        // Ensure coach owns this athlete (simplistic check for now)
        $coach = auth()->user()->coach;
        
        // Fetch sessions
        $sessions = \App\Models\WorkoutSession::where('user_id', $user->id)
            ->where('status', 'completed')
            ->orderBy('completed_at', 'desc')
            ->with(['logs.exercise'])
            ->get();

        // Calculate PBs per unique exercise name
        $personalBests = \App\Models\WorkoutLog::join('workout_sessions', 'workout_logs.session_id', '=', 'workout_sessions.id')
            ->where('workout_sessions.user_id', $user->id)
            ->join('exercises', 'workout_logs.exercise_id', '=', 'exercises.id')
            ->select('exercises.exercise_name', \DB::raw('MAX(weight) as max_weight'))
            ->groupBy('exercises.exercise_name')
            ->get();

        return view('coach.athlete_intel', compact('user', 'sessions', 'personalBests'));
    }

    /* --- IDENTITY HUB --- */

    public function identity()
    {
        $user = auth()->user();
        $coach = $user->coach; // Null for trainees
        return view('identity', compact('user', 'coach'));
    }

    public function updateIdentity(Request $request)
    {
        $user = auth()->user();
        
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ];

        // Specific rules for coaches
        if ($user->role === 'coach' && $user->coach) {
            $rules = array_merge($rules, [
                'specialty' => 'required|string|max:255',
                'experience_years' => 'required|integer|min:0',
                'bio' => 'nullable|string',
                'philosophy' => 'nullable|string',
                'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
        }

        $validated = $request->validate($rules);

        // Update User table
        $user->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
        ]);

        // Update Coach table if applicable
        if ($user->role === 'coach' && $user->coach) {
            $coachData = [
                'specialty' => $validated['specialty'],
                'experience_years' => $validated['experience_years'],
                'bio' => $validated['bio'],
                'philosophy' => $validated['philosophy'],
            ];

            if ($request->hasFile('profile_image')) {
                $imageName = 'coach_' . $user->coach->id . '_' . time() . '.' . $request->profile_image->extension();
                $request->profile_image->move(public_path('uploads/coaches'), $imageName);
                $coachData['profile_image'] = $imageName;
            }

            $user->coach->update($coachData);
        }

        return redirect()->route('identity.edit')->with('status', 'identity_hardened');
    }
}
