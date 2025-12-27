<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Exercise;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $coach = auth()->user()->coach;
        $programs = Program::where('coach_id', $coach->id)->withCount('exercises')->get();
        
        // Fetch all athletes under this coach for assignment
        $athletes = \App\Models\User::join('program_assignments', 'users.id', '=', 'program_assignments.user_id')
            ->join('programs', 'program_assignments.program_id', '=', 'programs.id')
            ->where('programs.coach_id', $coach->id)
            ->select('users.*', 'programs.name as current_program')
            ->distinct()
            ->get();

        return view('coach.programs.index', compact('programs', 'athletes'));
    }

    public function create()
    {
        return view('coach.programs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'focus' => 'required|string|max:255',
            'difficulty' => 'required|string',
            'description' => 'nullable|string',
            'exercises' => 'required|array',
            'exercises.*.name' => 'required|string',
            'exercises.*.day' => 'required|integer|min:1',
            'exercises.*.sets' => 'required|integer|min:1',
            'exercises.*.reps' => 'required|integer|min:1',
        ]);

        $coach = auth()->user()->coach;

        $program = Program::create([
            'coach_id' => $coach->id,
            'name' => $request->name,
            'focus' => $request->focus,
            'difficulty' => $request->difficulty,
            'description' => $request->description,
        ]);

        foreach ($request->exercises as $ex) {
            Exercise::create([
                'program_id' => $program->id,
                'day_number' => $ex['day'],
                'exercise_name' => $ex['name'],
                'sets' => $ex['sets'],
                'reps' => $ex['reps'],
            ]);
        }

        return redirect()->route('coach.programs.index')->with('status', 'program_forged');
    }

    public function edit(Program $program)
    {
        $this->authorizeCoach($program);
        $exercises = $program->exercises()->orderBy('day_number')->get();
        return view('coach.programs.edit', compact('program', 'exercises'));
    }

    public function update(Request $request, Program $program)
    {
        $this->authorizeCoach($program);

        $request->validate([
            'name' => 'required|string|max:255',
            'focus' => 'required|string|max:255',
            'difficulty' => 'required|string',
            'exercises' => 'required|array',
        ]);

        $program->update([
            'name' => $request->name,
            'focus' => $request->focus,
            'difficulty' => $request->difficulty,
            'description' => $request->description,
        ]);

        // Simple sync: delete old and create new for now to save time, 
        // in a production app we would diff them.
        $program->exercises()->delete();

        foreach ($request->exercises as $ex) {
            Exercise::create([
                'program_id' => $program->id,
                'day_number' => $ex['day'],
                'exercise_name' => $ex['name'],
                'sets' => $ex['sets'],
                'reps' => $ex['reps'],
            ]);
        }

        return redirect()->route('coach.programs.index')->with('status', 'program_reforged');
    }

    public function destroy(Program $program)
    {
        $this->authorizeCoach($program);
        $program->delete(); // Cascading delete should handle exercises if set up, otherwise manually delete
        return redirect()->route('coach.programs.index')->with('status', 'program_liquidated');
    }

    public function assign(Request $request, Program $program)
    {
        $this->authorizeCoach($program);
        
        $request->validate([
            'athlete_ids' => 'required|array',
            'athlete_ids.*' => 'exists:users,id',
        ]);

        foreach ($request->athlete_ids as $userId) {
            \App\Models\ProgramAssignment::updateOrCreate(
                ['user_id' => $userId],
                [
                    'program_id' => $program->id,
                    'start_date' => now()
                ]
            );
        }

        return redirect()->route('coach.programs.index')->with('status', 'athletes_assigned');
    }

    private function authorizeCoach(Program $program)
    {
        if ($program->coach_id !== auth()->user()->coach->id) {
            abort(403);
        }
    }
}
