@extends('layouts.primal')

@section('content')
<main class="max-w-full">
    <!-- HEADER BAR -->
    <div class="border-b border-black p-10 md:p-16 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 bg-white reveal">
        <div>
            <p class="text-[10px] font-mono font-bold tracking-[0.4em] uppercase opacity-40 mb-2">Coach Control Center</p>
            <h1 class="text-6xl md:text-8xl font-black-caps leading-none uppercase tracking-tighter"><span class="text-[#7E99FF]">COMMAND</span> CENTER</h1>
        </div>
        <div class="flex flex-wrap gap-4">
             <button onclick="openModal('addAthleteModal')" class="btn-black">ADD_NEW_ATHLETE</button>
             <a href="{{ route('coach.programs.index') }}" class="btn-black !bg-[#7E99FF] !text-black shadow-[10px_10px_0px_#000000]">PROGRAM_FORGE</a>
             <a href="{{ route('identity.edit') }}" class="btn-black !bg-[#F0F4FF] !text-black">MANAGE_IDENTITY</a>
        </div>
    </div>

    <!-- ATHLETE MANAGEMENT HUB -->
    <section id="roster" class="reveal">
        <div class="border-b border-black bg-white p-10 md:p-16 font-mono text-[12px] font-bold uppercase tracking-widest flex justify-between items-center">
            <div class="flex items-center gap-4">
                <span class="w-8 h-1 bg-black"></span> YOUR ACTIVE TRIBE
            </div>
            <div class="text-[10px] opacity-40">TOTAL_ACTIVE: {{ count($trainees) }}</div>
        </div>

        @if(session('status') === 'athlete_added')
            <div class="bg-[#7E99FF] text-black p-4 font-black-caps text-center border-b border-black">NEW RECRUIT ASSIGNED TO THE FORGE.</div>
        @endif
        @if(session('status') === 'athlete_updated')
            <div class="bg-black text-white p-4 font-black-caps text-center border-b border-black">ATHLETE INTEL UPDATED.</div>
        @endif
        @if(session('status') === 'athlete_removed')
            <div class="bg-red-600 text-white p-4 font-black-caps text-center border-b border-black">RECRUIT REMOVED FROM ROSTER.</div>
        @endif

        @if($trainees->isEmpty())
            <div class="border-b border-black p-32 text-center bg-[#F0F4FF]">
                <p class="text-xs font-mono font-bold uppercase tracking-widest opacity-30 mb-8">No athletes have initiated your programs yet.</p>
                <h2 class="text-5xl font-black-caps text-black/10">THE FORGE IS COLD.</h2>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 border-b border-black bg-black gap-[1px]">
                @foreach ($trainees as $athlete)
                    <div class="bg-white p-10 flex flex-col justify-between group h-full hover:bg-[#F0F4FF] transition-colors relative">
                        <div>
                            <div class="flex justify-between items-start mb-10">
                                <div>
                                    <h3 class="text-3xl font-black-caps leading-none mb-2">{{ $athlete->first_name }} <span class="text-[#7E99FF]">{{ $athlete->last_name }}</span></h3>
                                    <p class="text-[10px] font-mono font-bold opacity-30 uppercase tracking-widest">{{ $athlete->email }}</p>
                                </div>
                                <div class="flex flex-col items-end gap-2">
                                    <span class="text-[9px] font-mono font-bold uppercase bg-black text-white px-2 py-1">ACTIVE</span>
                                    <button onclick="openEditModal({{ json_encode($athlete) }})" class="text-[10px] font-mono font-bold uppercase opacity-30 hover:opacity-100 transition underline">/EDIT</button>
                                </div>
                            </div>
                            <div class="space-y-6">
                                <div>
                                    <p class="text-[10px] font-mono font-bold uppercase opacity-30 mb-1">ASSIGNED_PLAN</p>
                                    <p class="font-black-caps text-lg">{{ $athlete->program_name }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-mono font-bold uppercase opacity-30 mb-1">JOINED_DATE</p>
                                    <p class="font-mono font-bold text-xs uppercase">{{ \Carbon\Carbon::parse($athlete->start_date)->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-12 flex flex-col gap-2">
                            <a href="{{ route('coach.athletes.intel', $athlete->id) }}" class="w-full btn-black text-center">VIEW_WAR_LOGS</a>
                            <form action="{{ route('coach.athletes.destroy', $athlete->id) }}" method="POST" onsubmit="return confirm('EXTERMINATE THIS RECRUIT FROM THE SYSTEM?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full font-mono text-[10px] font-bold uppercase py-2 opacity-20 hover:opacity-100 hover:text-red-600 transition">/REMOVE_ATHLETE</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- ADD ATHLETE MODAL -->
    <div id="addAthleteModal" class="hidden fixed inset-0 z-[100] bg-black/80 flex items-center justify-center p-6 backdrop-blur-sm">
        <div class="bg-white border-2 border-black max-w-lg w-full p-10 relative reveal active" style="box-shadow: 20px 20px 0px #7E99FF;">
            <button onclick="closeModal('addAthleteModal')" class="absolute top-4 right-4 font-mono font-bold opacity-30 hover:opacity-100 text-xl">X</button>
            <h2 class="text-4xl font-black-caps mb-10">NEW RECRUIT</h2>
            <form action="{{ route('coach.athletes.store') }}" method="POST" class="space-y-8">
                @csrf
                <div class="grid grid-cols-2 gap-6">
                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[10px] font-mono font-bold uppercase opacity-30 mb-2">FIRST_NAME</label>
                        <input type="text" name="first_name" required class="w-full bg-transparent font-black-caps focus:outline-none uppercase">
                    </div>
                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[10px] font-mono font-bold uppercase opacity-30 mb-2">LAST_NAME</label>
                        <input type="text" name="last_name" required class="w-full bg-transparent font-black-caps focus:outline-none uppercase">
                    </div>
                </div>
                <div class="border-b-2 border-black pb-2">
                    <label class="block text-[10px] font-mono font-bold uppercase opacity-30 mb-2">IDENTITY_EMAIL</label>
                    <input type="email" name="email" required class="w-full bg-transparent font-black-caps focus:outline-none uppercase">
                </div>
                <div class="border-b-2 border-black pb-2">
                    <label class="block text-[10px] font-mono font-bold uppercase opacity-30 mb-2">ASSIGN_PROTOCOL</label>
                    <select name="program_id" required class="w-full bg-transparent font-black-caps focus:outline-none uppercase cursor-pointer">
                        @foreach($availablePrograms as $program)
                            <option value="{{ $program->id }}">{{ strtoupper($program->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <p class="text-[10px] font-mono opacity-40 font-bold uppercase">Note: Recruits are issued default access key 'password123'</p>
                <button type="submit" class="w-full btn-black text-lg py-5">ENLIST_ATHLETE</button>
            </form>
        </div>
    </div>

    <!-- EDIT ATHLETE MODAL -->
    <div id="editAthleteModal" class="hidden fixed inset-0 z-[100] bg-black/80 flex items-center justify-center p-6 backdrop-blur-sm">
        <div class="bg-white border-2 border-black max-w-lg w-full p-10 relative reveal active" style="box-shadow: 20px 20px 0px #000000;">
            <button onclick="closeModal('editAthleteModal')" class="absolute top-4 right-4 font-mono font-bold opacity-30 hover:opacity-100 text-xl">X</button>
            <h2 class="text-4xl font-black-caps mb-10">REFORGE INTEL</h2>
            <form id="editAthleteForm" method="POST" class="space-y-8">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-6">
                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[10px] font-mono font-bold uppercase opacity-30 mb-2">FIRST_NAME</label>
                        <input type="text" id="edit_first_name" name="first_name" required class="w-full bg-transparent font-black-caps focus:outline-none uppercase">
                    </div>
                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[10px] font-mono font-bold uppercase opacity-30 mb-2">LAST_NAME</label>
                        <input type="text" id="edit_last_name" name="last_name" required class="w-full bg-transparent font-black-caps focus:outline-none uppercase">
                    </div>
                </div>
                <div class="border-b-2 border-black pb-2">
                    <label class="block text-[10px] font-mono font-bold uppercase opacity-30 mb-2">REASSIGN_PROTOCOL</label>
                    <select id="edit_program_id" name="program_id" required class="w-full bg-transparent font-black-caps focus:outline-none uppercase cursor-pointer">
                        @foreach($availablePrograms as $program)
                            <option value="{{ $program->id }}">{{ strtoupper($program->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full btn-black text-lg py-5">COMMIT_CHANGES</button>
            </form>
        </div>
    </div>
</main>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    function openEditModal(athlete) {
        const form = document.getElementById('editAthleteForm');
        form.action = `/coach/athletes/${athlete.id}`;
        document.getElementById('edit_first_name').value = athlete.first_name;
        document.getElementById('edit_last_name').value = athlete.last_name;
        document.getElementById('edit_program_id').value = athlete.program_id;
        openModal('editAthleteModal');
    }
</script>
@endsection
