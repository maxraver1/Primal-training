@extends('layouts.primal')

@section('content')
<main class="max-w-full">
    <!-- HEADER BAR -->
    <div class="border-b border-black p-10 md:p-16 bg-white reveal">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-12">
            <div>
                <p class="text-[10px] font-mono font-bold tracking-[0.4em] uppercase opacity-40 mb-2">Subject_Identification</p>
                <h1 class="text-6xl md:text-8xl font-black-caps leading-none uppercase">CITIZEN_<span class="text-primal-blue">{{ strtoupper(auth()->user()->last_name) }}</span></h1>
            </div>
            <div class="flex flex-col items-end gap-2">
                <a href="{{ route('public.warcard', auth()->id()) }}" class="font-mono text-[10px] font-black uppercase opacity-40 hover:opacity-100 hover:text-primal-blue transition">/VIEW_PUBLIC_WARCARD</a>
                <div class="bg-black text-white px-6 py-2 font-black-caps text-xl uppercase inline-block">ID: <span class="text-primal-blue">{{ auth()->user()->last_name }}</span></div>
            </div>
        </div>
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
            <div>
                <p class="text-[10px] font-mono font-bold tracking-[0.4em] uppercase opacity-40 mb-2">Trainee Portal</p>
                <h1 class="text-6xl md:text-8xl font-black-caps leading-none uppercase"><span class="text-[#7E99FF]">WAR</span> ROOM</h1>
            </div>
            <div class="flex flex-col items-end gap-2">
                <span class="bg-[#F0F4FF] text-black px-4 py-2 font-mono text-[10px] border border-black uppercase font-bold tracking-widest">RANK: {{ strtoupper(auth()->user()->role) }}</span>
                <span class="bg-black text-white px-4 py-2 font-mono text-[10px] border border-black uppercase font-bold tracking-widest">ID: <span class="text-[#7E99FF]">{{ auth()->user()->last_name }}</span>, {{ substr(auth()->user()->first_name, 0, 1) }}.</span>
            </div>
        </div>
    </div>

    @if(session('status') === 'initiated')
        <div class="bg-primal-blue text-black p-6 font-black-caps text-center border-b border-black text-lg animate-pulse">
            INITIATION COMPLETE. YOUR WAR PLAN IS READY.
        </div>
    @endif

    @if(session('status') === 'completed')
        <div class="bg-black text-white p-6 font-black-caps text-center border-b border-black text-lg">
            VICTORY EARNED. WORKOUT LOGGED TO YOUR LEGACY.
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 max-w-full">
        <!-- SIDEBAR: PERSONAL BESTS -->
        <div class="lg:col-span-4 border-r border-black reveal">
            <div class="p-10 md:p-16 border-b border-black bg-[#F0F4FF]">
                <h2 class="font-black-caps text-3xl mb-12 flex items-center gap-4">
                    <span class="w-8 h-1 bg-black"></span> STATS
                </h2>
                <div class="space-y-10">
                    @foreach($stats as $lift => $weight)
                    <div class="flex justify-between items-end border-b border-black/10 pb-4">
                        <span class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] opacity-40">{{ $lift }}</span>
                        <span class="text-4xl font-black-caps leading-none text-black">{{ $weight }}<small class="text-xs ml-1 opacity-40">KG</small></span>
                    </div>
                    @endforeach
                </div>
                <button class="w-full mt-16 btn-black">UPDATE_METRICS</button>
            </div>
            <div class="hidden lg:block h-[400px] bg-white relative overflow-hidden p-10">
                 <div class="absolute inset-0 opacity-5 pointer-events-none p-4">
                    <div class="w-full h-full border-2 border-black border-dashed"></div>
                 </div>
                 <p class="text-[11px] font-mono leading-relaxed opacity-50 uppercase font-bold italic">
                    "Strength is a matter of the mind, but its evidence is found in the iron."
                 </p>
            </div>
        </div>

        <!-- MAIN AREA: ACTIVE PROGRAM -->
        <div class="lg:col-span-8 reveal">
            @if($activeProgram)
                <div class="bg-white">
                    <div class="border-b border-black p-10 md:p-16 bg-black text-white flex flex-col md:flex-row justify-between items-center gap-8">
                        <div>
                            <p class="text-[10px] font-mono font-bold uppercase tracking-[0.3em] opacity-40 mb-2">ACTIVE_PROTOCOL</p>
                            <h3 class="text-4xl md:text-6xl font-black-caps leading-none">{{ $activeProgram->name }}</h3>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-mono font-bold uppercase tracking-[0.3em] opacity-40 mb-2">OPERATIONAL_FOCUS</p>
                            <p class="font-black-caps text-2xl text-primal-blue">{{ $activeProgram->focus }}</p>
                        </div>
                    </div>
                    
                    <div class="p-10 md:p-16 border-b border-black bg-white">
                        <div class="flex justify-between items-center mb-12">
                            <h4 class="text-[12px] font-mono font-bold uppercase tracking-[0.3em]">— OBJECTIVES_DAY_{{ sprintf('%02d', $currentDay) }}</h4>
                            <span class="text-[11px] font-mono opacity-40 uppercase font-bold">In_Progress</span>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-0 border border-black">
                            @foreach ($exercises as $exercise)
                                <div class="flex justify-between items-center bg-white border-b border-black last:border-0 p-8 hover:bg-[#F0F4FF] transition-all">
                                    <div>
                                        <h5 class="font-black-caps text-2xl leading-none mb-2">{{ $exercise->exercise_name }}</h5>
                                        <p class="text-[10px] font-mono font-bold uppercase text-black opacity-30 tracking-widest">Target // Hypertrophy</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="font-black-caps text-4xl text-black/20 group-hover:text-black transition-colors">{{ $exercise->sets }}X{{ $exercise->reps }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="p-10 md:p-16 flex flex-col md:flex-row justify-between items-center bg-white gap-8">
                        <div class="max-w-md">
                            <p class="text-[12px] font-mono font-bold italic opacity-40 uppercase">"The only bad workout is the one that didn't happen."</p>
                        </div>
                        <a href="{{ route('session.start') }}" class="btn-black !bg-primal-blue !text-black text-xl px-16 py-8 shadow-[10px_10px_0px_#000000] hover:shadow-none transition-all">INITIATE_SESSION</a>
                    </div>
                </div>
            @else
                <div class="p-10 md:p-32 bg-white text-center h-full flex flex-col justify-center items-center relative overflow-hidden">
                    <!-- Industrial Watermark -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-[0.03] pointer-events-none select-none">
                        <h4 class="text-[20rem] font-black-caps uppercase rotate-[-15deg]">STDBY</h4>
                    </div>

                    <div class="relative z-10">
                        <div class="mb-12 inline-block border-2 border-red-600 p-8 shadow-[10px_10px_0px_#fca5a5]">
                            <svg class="w-24 h-24 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <p class="text-[12px] font-mono font-black text-red-600 uppercase tracking-[0.4em] mb-4">!! WARNING: ZERO_READINESS_DETECTED !!</p>
                        <h3 class="text-5xl md:text-7xl font-black-caps leading-none mb-8 uppercase tracking-tighter">THE FORGE <br>IS <span class="text-black/20">COLD.</span></h3>
                        <p class="text-[14px] leading-relaxed text-black/60 max-w-md mx-auto mb-16 font-mono uppercase font-bold">
                            Your potential is currently offline. The war room requires a validated protocol to initialize combat readiness. Complete the diagnostic initiation now.
                        </p>
                        <a href="{{ route('initiation') }}" class="btn-black text-2xl px-20 py-10 !bg-black !text-white hover:!bg-[#7E99FF] hover:!text-black transition-all shadow-[15px_15px_0px_#7E99FF]">BEGIN_INITIATION</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
