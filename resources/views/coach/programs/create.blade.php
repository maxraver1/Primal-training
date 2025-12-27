@extends('layouts.primal')

@section('content')
<main class="max-w-full min-h-screen bg-[#F0F4FF]">
    <div class="border-b border-black p-10 md:p-16 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 bg-white reveal">
        <div>
            <p class="text-[10px] font-mono font-bold tracking-[0.4em] uppercase opacity-40 mb-2">Protocol Foundry</p>
            <h1 class="text-6xl md:text-8xl font-black-caps leading-none uppercase tracking-tighter">FORGE <span class="text-[#7E99FF]">PROTOCOL</span></h1>
        </div>
        <a href="{{ route('coach.programs.index') }}" class="btn-black !bg-[#F0F4FF] !text-black">BACK_TO_ARCHIVE</a>
    </div>

    <form action="{{ route('coach.programs.store') }}" method="POST" class="reveal">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <!-- SIDEBAR: PROTOCOL INTEL -->
            <div class="lg:col-span-4 border-r border-black p-10 md:p-16 bg-white">
                <h2 class="font-black-caps text-3xl mb-12 flex items-center gap-4">
                    <span class="w-10 h-1 bg-black"></span> CORE_INTEL
                </h2>
                
                <div class="space-y-10">
                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black/30 mb-2">PROTOCOL_NAME</label>
                        <input type="text" name="name" placeholder="E.G. HYPER-DASH V1" required 
                               class="w-full bg-transparent font-black-caps text-2xl focus:outline-none uppercase">
                    </div>

                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black/30 mb-2">OPERATIONAL_FOCUS</label>
                        <input type="text" name="focus" placeholder="E.G. HYPERTROPHY / POWER" required 
                               class="w-full bg-transparent font-black-caps text-2xl focus:outline-none uppercase">
                    </div>

                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black/30 mb-2">DIFFICULTY_RATING</label>
                        <select name="difficulty" class="w-full bg-transparent font-black-caps text-2xl focus:outline-none uppercase appearance-none cursor-pointer">
                            <option value="RECRUIT">RECRUIT (EASY)</option>
                            <option value="OPERATIVE">OPERATIVE (MED)</option>
                            <option value="ELITE">ELITE (HARD)</option>
                        </select>
                    </div>

                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black/30 mb-2">MISSION_BRIEF (DESC)</label>
                        <textarea name="description" rows="4" placeholder="DESCRIBE THE OBJECTIVE..." class="w-full bg-transparent font-mono font-bold text-sm focus:outline-none uppercase italic"></textarea>
                    </div>
                </div>

                <div class="mt-20">
                    <button type="submit" class="w-full btn-black text-2xl py-8 !bg-black !text-white hover:!bg-[#7E99FF] hover:!text-black transition-all" style="box-shadow: 15px 15px 0px #7E99FF;">
                        FORGE_PROTOCOL
                    </button>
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
                    <!-- Exercise units will be injected here -->
                    <div class="bg-white border-2 border-black p-8 reveal" id="ex-0">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-end">
                            <div class="md:col-span-1">
                                <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">DAY</label>
                                <input type="number" name="exercises[0][day]" value="1" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none">
                            </div>
                            <div class="md:col-span-5">
                                <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">EXERCISE_NAME</label>
                                <input type="text" name="exercises[0][name]" placeholder="E.G. BENCH PRESS" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none uppercase">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">SETS</label>
                                <input type="number" name="exercises[0][sets]" value="4" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-mono font-black text-black/30 uppercase mb-2">REPS</label>
                                <input type="number" name="exercises[0][reps]" value="10" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none">
                            </div>
                            <div class="md:col-span-2 text-right">
                                <button type="button" onclick="removeExercise(0)" class="text-[10px] font-mono font-black text-red-600 uppercase">/REMOVE</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</main>

<script>
    let exerciseCount = 1;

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
                    <input type="text" name="exercises[${exerciseCount}][name]" placeholder="E.G. SQUAT" required class="w-full bg-transparent font-black-caps text-2xl border-b border-black outline-none uppercase">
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
