@extends('layouts.primal')

@section('content')
<main class="min-h-screen bg-black text-white py-20 px-6">
    <div class="max-w-4xl mx-auto">
        <!-- War Session Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end border-b-2 border-[#7E99FF] pb-12 mb-16 reveal active">
            <div>
                <p class="text-[12px] font-mono font-black tracking-[0.4em] uppercase text-[#7E99FF] mb-3">// LIVE_WAR_PROTOCOL // DAY_{{ sprintf('%02d', $currentDay) }}</p>
                <h1 class="text-6xl md:text-8xl font-black-caps leading-none uppercase">DESTROY THE <span class="text-[#7E99FF]">PLAN</span></h1>
            </div>
            <div class="mt-8 md:mt-0 md:text-right">
                <div id="session-timer" class="text-5xl font-black-caps text-white mb-2 tabular-nums">00:00:00</div>
                <p class="text-[10px] font-mono font-black uppercase tracking-[0.3em] opacity-40">ELAPSED_COMBAT_TIME</p>
            </div>
        </div>

        <form action="{{ route('session.finish', $session) }}" method="POST" class="space-y-16">
            @csrf
            
            <div class="space-y-16">
                @foreach ($exercises as $index => $exercise)
                    <div class="reveal active border-2 border-white/10 bg-[#0A0A0A] p-10 md:p-14 relative transition-all hover:border-[#7E99FF]">
                        <!-- Exercise Label -->
                        <div class="absolute -top-4 -left-1 bg-[#7E99FF] text-black px-4 py-1 font-mono font-black text-[10px] uppercase tracking-widest">
                            EXERCISE_{{ sprintf('%02d', $index + 1) }}
                        </div>

                        <div class="flex flex-col md:flex-row justify-between gap-8 mb-14">
                            <div class="max-w-xl">
                                <h2 class="text-4xl md:text-5xl font-black-caps leading-tight uppercase mb-4">{{ $exercise->exercise_name }}</h2>
                                <p class="text-[10px] font-mono font-black uppercase tracking-widest text-[#7E99FF]">PROTOCOL: {{ strtoupper($exercise->sets) }} SETS // {{ strtoupper($exercise->reps) }} REPS</p>
                            </div>
                            <div class="flex gap-10">
                                <div class="text-center">
                                    <p class="text-[10px] font-mono font-black uppercase opacity-30 mb-2">TARGET_SETS</p>
                                    <p class="text-4xl font-black-caps text-white">{{ $exercise->sets }}</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-[10px] font-mono font-black uppercase opacity-30 mb-2">TARGET_REPS</p>
                                    <p class="text-4xl font-black-caps text-white">{{ $exercise->reps }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Logging Station -->
                        <div class="space-y-6">
                            @for ($s = 1; $s <= $exercise->sets; $s++)
                                <div class="grid grid-cols-12 gap-6 items-center border-b border-white/5 pb-4 last:border-0">
                                    <div class="col-span-2">
                                        <span class="text-[11px] font-mono font-black uppercase opacity-40 tracking-widest text-white">SET_{{ $s }}</span>
                                    </div>
                                    <div class="col-span-5 relative group">
                                        <label class="absolute -top-3 left-0 text-[8px] font-mono font-black text-[#7E99FF] uppercase tracking-widest opacity-0 group-focus-within:opacity-100 transition-opacity">MASS_KG</label>
                                        <input type="number" step="0.5" name="logs[{{ $exercise->id }}][{{ $s }}][weight]" placeholder="0.0 KG" required
                                               class="w-full bg-transparent border-b-2 border-white/20 py-3 font-black-caps text-3xl focus:border-[#7E99FF] outline-none text-left transition-colors placeholder:text-white placeholder:opacity-10">
                                    </div>
                                    <div class="col-span-5 relative group">
                                        <label class="absolute -top-3 left-0 text-[8px] font-mono font-black text-[#7E99FF] uppercase tracking-widest opacity-0 group-focus-within:opacity-100 transition-opacity">REPETITIONS</label>
                                        <input type="number" name="logs[{{ $exercise->id }}][{{ $s }}][reps]" placeholder="0 REPS" required
                                               class="w-full bg-transparent border-b-2 border-white/20 py-3 font-black-caps text-3xl focus:border-[#7E99FF] outline-none text-left transition-colors placeholder:text-white placeholder:opacity-10">
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Finish Session Station -->
            <div class="mt-32 pt-20 border-t-2 border-white/10 text-center reveal active">
                <h2 class="text-5xl md:text-7xl font-black-caps mb-12 uppercase tracking-tight">VICTORY IS <span class="text-[#7E99FF]">EARNED.</span></h2>
                <div class="relative inline-block group">
                    <button type="submit" class="relative z-10 bg-[#7E99FF] text-black px-20 py-10 font-black-caps text-2xl border-2 border-black uppercase cursor-pointer hover:bg-white transition-all active:translate-y-2">
                        FINISH_WAR_SESSION
                    </button>
                    <!-- Industrial Shadow -->
                    <div class="absolute inset-0 bg-white translate-x-4 translate-y-4 -z-0"></div>
                </div>
                <p class="text-[10px] font-mono font-black uppercase mt-12 tracking-[0.5em] opacity-30 italic">All data will be committed to your legacy logs.</p>
            </div>
        </form>
    </div>
</main>

<script>
    // Live Tactical Timer
    let seconds = 0;
    const timerDisplay = document.getElementById('session-timer');
    
    setInterval(() => {
        seconds++;
        let hrs = Math.floor(seconds / 3600);
        let mins = Math.floor((seconds - (hrs * 3600)) / 60);
        let secs = seconds % 60;
        
        timerDisplay.innerHTML = 
            (hrs < 10 ? '0' + hrs : hrs) + ":" + 
            (mins < 10 ? '0' + mins : mins) + ":" + 
            (secs < 10 ? '0' + secs : secs);
    }, 1000);
</script>
@endsection
