@extends('layouts.primal')

@section('content')
<main class="max-w-full min-h-screen bg-[#F0F4FF]">
    <!-- HEADER BAR -->
    <div class="border-b border-black p-10 md:p-16 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 bg-white reveal">
        <div>
            <p class="text-[10px] font-mono font-bold tracking-[0.4em] uppercase opacity-40 mb-2">Protocol Management</p>
            <h1 class="text-6xl md:text-8xl font-black-caps leading-none uppercase tracking-tighter">PROGRAM <span class="text-[#7E99FF]">FORGE</span></h1>
        </div>
        <div class="flex gap-4">
             <a href="{{ route('coach.programs.create') }}" class="btn-black">FORGE_NEW_PROTOCOL</a>
             <a href="{{ route('coach.dashboard') }}" class="btn-black !bg-[#F0F4FF] !text-black">BACK_TO_COMMAND</a>
        </div>
    </div>

    @if(session('status') === 'program_forged')
        <div class="bg-primal-blue text-black p-4 font-black-caps text-center border-b border-black text-xs">NEW PROTOCOL FORGED AND READY FOR DEPLOYMENT.</div>
    @endif
    @if(session('status') === 'program_reforged')
        <div class="bg-black text-white p-4 font-black-caps text-center border-b border-black text-xs">PROTOCOL DATA SYNCHRONIZED.</div>
    @endif
    @if(session('status') === 'program_liquidated')
        <div class="bg-red-600 text-white p-4 font-black-caps text-center border-b border-black text-xs">PROTOCOL LIQUIDATED FROM SERVERS.</div>
    @endif
    @if(session('status') === 'athletes_assigned')
        <div class="bg-[#7E99FF] text-black p-4 font-black-caps text-center border-b border-black text-xs">PROTOCOL DEPLOYED TO RECRUIT ROSTER.</div>
    @endif

    <section class="p-10 md:p-16 reveal">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($programs as $program)
                <div class="bg-white border-2 border-black p-10 flex flex-col justify-between group h-full relative overflow-hidden" style="box-shadow: 10px 10px 0px #000000;">
                    <div>
                        <div class="flex justify-between items-start mb-10">
                            <div>
                                <h3 class="text-4xl font-black-caps leading-none mb-2">{{ $program->name }}</h3>
                                <p class="text-[10px] font-mono font-bold opacity-40 uppercase tracking-widest">{{ $program->focus }} // {{ $program->difficulty }}</p>
                            </div>
                            <span class="text-[9px] font-mono font-bold bg-[#7E99FF] text-black px-2 py-1 uppercase tracking-widest">STABLE</span>
                        </div>
                        <p class="text-xs font-mono font-bold uppercase opacity-30 leading-relaxed mb-10 min-h-[40px]">
                            {{ $program->description ?? 'NO_INTEL_PROVIDED_FOR_THIS_PROTOCOL' }}
                        </p>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="flex justify-between items-center border-b-2 border-black/5 pb-4">
                            <span class="text-[10px] font-mono font-bold uppercase opacity-40 tracking-widest">EXERCISE_CAPACITY</span>
                            <span class="font-black-caps text-3xl">{{ $program->exercises_count }}</span>
                        </div>
                        <div class="grid grid-cols-1 gap-2">
                            <button onclick="openAssignModal({{ $program->id }}, '{{ $program->name }}')" class="w-full btn-black !bg-[#7E99FF] !text-black !py-4 shadow-none hover:!bg-black hover:!text-white transition-all">/DEPLOY_TO_RECRUITS</button>
                            <div class="flex gap-2">
                                <a href="{{ route('coach.programs.edit', $program->id) }}" class="flex-1 btn-black !py-3 text-center !bg-white !text-black hover:!bg-black hover:!text-white">/EDIT</a>
                                <form action="{{ route('coach.programs.destroy', $program->id) }}" method="POST" class="flex-1" onsubmit="return confirm('LIQUIDATE THIS PROTOCOL?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full btn-black !bg-white !text-black hover:!bg-red-600 hover:!text-white !py-3 transition-all">/DELETE</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ASSIGN MODAL -->
    <div id="assignModal" class="hidden fixed inset-0 z-[100] bg-black/80 flex items-center justify-center p-6 backdrop-blur-md">
        <div class="bg-white border-2 border-black max-w-xl w-full p-12 relative reveal active" style="box-shadow: 20px 20px 0px #7E99FF;">
            <button onclick="closeAssignModal()" class="absolute top-6 right-6 font-mono font-bold opacity-30 hover:opacity-100 text-xl">X</button>
            <h2 class="text-4xl font-black-caps mb-4 uppercase">DEPLOY PROTOCOL</h2>
            <p id="modal_program_name" class="text-[10px] font-mono font-black text-[#7E99FF] uppercase tracking-[0.4em] mb-12 border-b-2 border-[#7E99FF] pb-2 inline-block">PROGRAM_NAME</p>
            
            <form id="assignForm" method="POST" class="space-y-10">
                @csrf
                <div class="max-h-[300px] overflow-y-auto space-y-4 pr-4 custom-scrollbar">
                    @forelse($athletes as $athlete)
                        <label class="flex items-center justify-between p-4 border-2 border-black group cursor-pointer hover:bg-[#F0F4FF] transition-all">
                            <div class="flex items-center gap-4">
                                <input type="checkbox" name="athlete_ids[]" value="{{ $athlete->id }}" class="w-5 h-5 accent-black">
                                <div>
                                    <span class="font-black-caps text-xl block">{{ $athlete->first_name }} {{ $athlete->last_name }}</span>
                                    <span class="text-[9px] font-mono font-bold opacity-30 uppercase tracking-widest">CURRENT: {{ $athlete->current_program }}</span>
                                </div>
                            </div>
                        </label>
                    @empty
                        <p class="text-center font-mono text-xs opacity-30 uppercase">No recruits detected in roster.</p>
                    @endforelse
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full btn-black text-2xl py-8 !bg-black !text-white hover:!bg-[#7E99FF] hover:!text-black transition-all">
                        CONFIRM_DEPLOYMENT
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    function openAssignModal(programId, programName) {
        const form = document.getElementById('assignForm');
        form.action = `/coach/programs/${programId}/assign`;
        document.getElementById('modal_program_name').innerText = programName;
        document.getElementById('assignModal').classList.remove('hidden');
    }

    function closeAssignModal() {
        document.getElementById('assignModal').classList.add('hidden');
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #000; }
</style>
@endsection
