@extends('layouts.primal')

@section('content')
<main class="max-w-full min-h-screen bg-[#F0F4FF]">
    <div class="border-b border-black p-10 md:p-16 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 bg-white reveal">
        <div>
            <p class="text-[10px] font-mono font-bold tracking-[0.4em] uppercase opacity-40 mb-2">Protocol Modification</p>
            <h1 class="text-6xl md:text-8xl font-black-caps leading-none uppercase tracking-tighter">REFORGE <span class="text-[#7E99FF]">PROTOCOL</span></h1>
        </div>
        <a href="{{ route('coach.programs.index') }}" class="btn-black !bg-[#F0F4FF] !text-black">BACK_TO_ARCHIVE</a>
    </div>

    <form action="{{ route('coach.programs.update', $program->id) }}" method="POST" class="reveal">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <!-- SIDEBAR: PROTOCOL INTEL -->
            <div class="lg:col-span-4 border-r border-black p-10 md:p-16 bg-white">
                <h2 class="font-black-caps text-3xl mb-12 flex items-center gap-4">
                    <span class="w-10 h-1 bg-black"></span> CORE_INTEL
                </h2>
                
                <div class="space-y-10">
                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black/30 mb-2">PROTOCOL_NAME</label>
                        <input type="text" name="name" value="{{ $program->name }}" required 
                               class="w-full bg-transparent font-black-caps text-2xl focus:outline-none uppercase">
                    </div>

                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black/30 mb-2">OPERATIONAL_FOCUS</label>
                        <input type="text" name="focus" value="{{ $program->focus }}" required 
                               class="w-full bg-transparent font-black-caps text-2xl focus:outline-none uppercase">
                    </div>

                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black/30 mb-2">DIFFICULTY_RATING</label>
                        <select name="difficulty" class="w-full bg-transparent font-black-caps text-2xl focus:outline-none uppercase appearance-none cursor-pointer">
                            <option value="RECRUIT" {{ $program->difficulty == 'RECRUIT' ? 'selected' : '' }}>RECRUIT (EASY)</option>
                            <option value="OPERATIVE" {{ $program->difficulty == 'OPERATIVE' ? 'selected' : '' }}>OPERATIVE (MED)</option>
                            <option value="ELITE" {{ $program->difficulty == 'ELITE' ? 'selected' : '' }}>ELITE (HARD)</option>
                        </select>
                    </div>

                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black/30 mb-2">MISSION_BRIEF (DESC)</label>
                        <textarea name="description" rows="4" class="w-full bg-transparent font-mono font-bold text-sm focus:outline-none uppercase italic">{{ $program->description }}</textarea>
                    </div>
                </div>

                <div class="mt-20">
                    <button type="submit" class="w-full btn-black text-2xl py-8 !bg-black !text-white hover:!bg-[#7E99FF] hover:!text-black transition-all" style="box-shadow: 15px 15px 0px #7E99FF;">
                        UPDATE_PROTOCOL
                    </button>
                    <p class="text-[10px] font-mono font-bold uppercase mt-6 opacity-30 text-center italic">Reforging data will instantly synchronize with all assigned recruits.</p>
                </div>
            </div>

            <!-- MAIN AREA: EXERCISE SEQUENCER -->
            <div class="lg:col-span-8 p-10 md:p-16">
                <div class="flex justify-between items-center mb-12">
                    <h2 class="font-black-caps text-3xl flex items-center gap-4">
                        <span class="w-10 h-1 bg-black"></span> EXERCISE_SEQUENCER
                    </h2>
                    <button type="button" onclick="addExercise()" class="font-mono text-[11px] font-black uppercase border-2 border-black px-6 py-2 hover:bg-black hover:text-white transition-all">+ ADD_UNIT</button>
                </div>

                <div id="exercise-list" class="space-y-6">
                    @foreach($exercises as $index => $exercise)
                        <div class="bg-white border-2 border-black p-8 reveal active" id="ex-{{ $index }}">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-end">
                                <div class="md:col-span-1">
                                    <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">DAY</label>
                                    <input type="number" name="exercises[{{ $index }}][day]" value="{{ $exercise->day_number }}" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none">
                                </div>
                                <div class="md:col-span-5">
                                    <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">EXERCISE_NAME</label>
                                    <input type="text" name="exercises[{{ $index }}][name]" value="{{ $exercise->exercise_name }}" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none uppercase">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">SETS</label>
                                    <input type="number" name="exercises[{{ $index }}][sets]" value="{{ $exercise->sets }}" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">REPS</label>
                                    <input type="number" name="exercises[{{ $index }}][reps]" value="{{ $exercise->reps }}" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none">
                                </div>
                                <div class="md:col-span-2 text-right">
                                    <button type="button" onclick="removeExercise({{ $index }})" class="text-[10px] font-mono font-black text-red-600 uppercase">/REMOVE</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </form>
</main>

<script>
    let exerciseCount = {{ count($exercises) }};

    function addExercise() {
        const list = document.getElementById('exercise-list');
        const div = document.createElement('div');
        div.className = 'bg-white border-2 border-black p-8 reveal active';
        div.id = `ex-${exerciseCount}`;
        div.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-end">
                <div class="md:col-span-1">
                    <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">DAY</label>
                    <input type="number" name="exercises[${exerciseCount}][day]" value="1" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none">
                </div>
                <div class="md:col-span-5">
                    <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">EXERCISE_NAME</label>
                    <input type="text" name="exercises[${exerciseCount}][name]" placeholder="E.G. NEW_UNIT" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none uppercase">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">SETS</label>
                    <input type="number" name="exercises[${exerciseCount}][sets]" value="4" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">REPS</label>
                    <input type="number" name="exercises[${exerciseCount}][reps]" value="10" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none">
                </div>
                <div class="md:col-span-2 text-right">
                    <button type="button" onclick="removeExercise(${exerciseCount})" class="text-[10px] font-mono font-black text-red-600 uppercase">/REMOVE</button>
                </div>
            </div>
        `;
        list.appendChild(div);
        exerciseCount++;
    }

    function removeExercise(id) {
        const ex = document.getElementById(`ex-${id}`);
        ex.remove();
    }
</script>
@endsection
