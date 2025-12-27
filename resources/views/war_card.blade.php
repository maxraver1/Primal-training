@extends('layouts.primal')

@section('content')
<main class="min-h-screen bg-black flex items-center justify-center py-20 px-6">
    <!-- THE WAR CARD: THE PHYSICAL ASSET -->
    <div class="max-w-4xl w-full bg-white border-2 border-black overflow-hidden relative shadow-[25px_25px_0px_#7E99FF] reveal active">
        
        <!-- VERTICAL SIDEBAR (ID STRIPE) -->
        <div class="absolute left-0 top-0 bottom-0 w-16 bg-black flex flex-col items-center justify-between py-10">
            <div class="writing-vertical font-mono text-[10px] font-black text-white uppercase tracking-[0.5em] opacity-30">
                PRIMAL_IDENTITY_V.2.0
            </div>
            <div class="writing-vertical font-black-caps text-3xl text-[#7E99FF] uppercase tracking-tighter">
                WAR_CARD
            </div>
        </div>

        <div class="ml-16">
            <!-- TOP BAR: NAME & RANK -->
            <div class="border-b-2 border-black p-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
                <div>
                    <p class="text-[10px] font-mono font-black text-black/30 uppercase tracking-[0.4em] mb-2">Subject_Identification</p>
                    <h1 class="text-6xl md:text-8xl font-black-caps leading-none uppercase">
                        {{ $user->first_name }} <span class="text-[#7E99FF]">{{ $user->last_name }}</span>
                    </h1>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-mono font-black text-black/30 uppercase tracking-[0.4em] mb-2">Operational_Rank</p>
                    <span class="bg-black text-white px-6 py-2 font-black-caps text-xl uppercase inline-block">CITIZEN_RECRUIT</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12">
                <!-- LEFT PANEL: STATS -->
                <div class="md:col-span-5 border-r-2 border-black p-10 bg-[#F0F4FF]">
                    <h2 class="font-black-caps text-2xl mb-10 flex items-center gap-4">
                        <span class="w-8 h-1 bg-black"></span> SURGICAL_METRICS
                    </h2>
                    
                    <div class="space-y-8">
                        <div class="flex justify-between border-b border-black/10 pb-2">
                            <span class="text-[11px] font-mono font-black uppercase opacity-40">Age</span>
                            <span class="font-black-caps text-xl">{{ $profile->age ?? '??' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-black/10 pb-2">
                            <span class="text-[11px] font-mono font-black uppercase opacity-40">Weight</span>
                            <span class="font-black-caps text-xl">{{ $profile->weight ?? '??' }} KG</span>
                        </div>
                        <div class="flex justify-between border-b border-black/10 pb-2">
                            <span class="text-[11px] font-mono font-black uppercase opacity-40">Goal</span>
                            <span class="font-black-caps text-xl">{{ strtoupper($profile->goal ?? 'UNKNOWN') }}</span>
                        </div>
                        <div class="flex justify-between border-b border-black/10 pb-2">
                            <span class="text-[11px] font-mono font-black uppercase opacity-40">Engagements</span>
                            <span class="font-black-caps text-xl">{{ $sessionCount }} SESSIONS</span>
                        </div>
                    </div>

                    <div class="mt-16 pt-10 border-t-2 border-black">
                        <p class="text-[9px] font-mono font-black uppercase text-black/30 mb-4">Current_Protocol</p>
                        <h3 class="font-black-caps text-2xl leading-tight">{{ $activeProgram }}</h3>
                    </div>
                </div>

                <!-- RIGHT PANEL: COMBAT RECORDS (PBs) -->
                <div class="md:col-span-7 p-10 bg-white">
                    <h2 class="font-black-caps text-2xl mb-10 flex items-center gap-4">
                        <span class="w-8 h-1 bg-black"></span> COMBAT_RECORDS
                    </h2>

                    <div class="grid grid-cols-1 gap-6">
                        @forelse($personalBests as $pb)
                            <div class="flex justify-between items-center border-b-2 border-black/5 pb-6">
                                <div>
                                    <p class="text-[9px] font-mono font-black uppercase opacity-30 mb-1">UNIT</p>
                                    <span class="font-black-caps text-xl uppercase">{{ $pb->exercise_name }}</span>
                                </div>
                                <div class="text-right">
                                    <p class="text-[9px] font-mono font-black uppercase opacity-30 mb-1">PEAK_MASS</p>
                                    <span class="text-4xl font-black-caps text-[#7E99FF]">{{ $pb->max_weight }}<small class="text-xs ml-1 opacity-40 text-black">KG</small></span>
                                </div>
                            </div>
                        @empty
                            <div class="py-20 text-center opacity-10">
                                <h3 class="font-black-caps text-4xl">NO_DATA_LOGGED</h3>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-12 p-6 border-2 border-black bg-black text-white text-center">
                        <p class="text-[10px] font-mono font-black uppercase tracking-[0.3em] mb-2 text-[#7E99FF]">STATION_ENCRYPTION</p>
                        <p class="text-[8px] font-mono break-all opacity-40">0x{{ bin2hex(random_bytes(16)) }}99FF7EARC</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
