@extends('layouts.primal')

@section('content')
<main class="max-w-full min-h-screen bg-[#F0F4FF]">
    <!-- HEADER BAR -->
    <div class="border-b border-black p-10 md:p-16 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 bg-white reveal">
        <div>
            <p class="text-[10px] font-mono font-bold tracking-[0.4em] uppercase opacity-40 mb-2">Athlete Intelligence Report</p>
            <h1 class="text-6xl md:text-8xl font-black-caps leading-none uppercase tracking-tighter">INTEL: <span class="text-[#7E99FF]">{{ $user->last_name }}</span></h1>
        </div>
        <div class="flex gap-4">
             <a href="{{ route('coach.dashboard') }}" class="btn-black !bg-[#F0F4FF] !text-black">BACK_TO_COMMAND</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 max-w-full">
        <!-- SIDEBAR: PERFORMANCE PEAKS (PBs) -->
        <div class="lg:col-span-4 border-r border-black p-10 md:p-16 bg-white reveal">
            <h2 class="font-black-caps text-3xl mb-12 flex items-center gap-4">
                <span class="w-8 h-1 bg-black"></span> MAX_DATA_LOG
            </h2>
            
            <div class="space-y-10">
                @forelse($personalBests as $pb)
                    <div class="flex justify-between items-end border-b border-black/10 pb-4">
                        <div>
                            <p class="text-[10px] font-mono font-bold uppercase tracking-widest opacity-30 mb-1">EXERCISE</p>
                            <span class="text-xl font-black-caps uppercase">{{ $pb->exercise_name }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-4xl font-black-caps text-[#7E99FF]">{{ $pb->max_weight }}<small class="text-xs ml-1 opacity-40">KG</small></span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs font-mono font-bold uppercase opacity-30 italic">No combat data recorded yet.</p>
                @endforelse
            </div>
        </div>

        <!-- MAIN AREA: HISTORICAL WAR LOGS -->
        <div class="lg:col-span-8 p-10 md:p-16 bg-[#F0F4FF] reveal">
            <h2 class="font-black-caps text-3xl mb-12 flex items-center gap-4">
                <span class="w-8 h-1 bg-black"></span> ENGAGEMENT_HISTORY
            </h2>

            <div class="space-y-8">
                @forelse($sessions as $session)
                    <div class="bg-white border-2 border-black overflow-hidden shadow-[10px_10px_0px_#000000]">
                        <div class="bg-black text-white p-6 flex justify-between items-center">
                            <div>
                                <p class="text-[9px] font-mono font-black uppercase opacity-50 mb-1">SESSION_STAMP</p>
                                <h3 class="font-black-caps text-xl uppercase">{{ $session->completed_at->format('M d, Y @ H:i') }}</h3>
                            </div>
                            <div class="text-right">
                                <span class="bg-[#7E99FF] text-black px-3 py-1 text-[10px] font-mono font-black uppercase">COMPLETED</span>
                            </div>
                        </div>
                        
                        <div class="p-8">
                            <table class="w-full text-left font-mono text-[11px] font-bold uppercase">
                                <thead class="border-b border-black/10 text-black/40">
                                    <tr>
                                        <th class="py-4">EXERCISE_UNIT</th>
                                        <th class="py-4">SET</th>
                                        <th class="py-4">WEIGHT (KG)</th>
                                        <th class="py-4">REPETITIONS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $lastEx = null; @endphp
                                    @foreach($session->logs as $log)
                                        <tr class="border-b border-black/5 hover:bg-[#F0F4FF] transition-colors">
                                            <td class="py-4 text-[13px] font-black-caps">
                                                @if($lastEx !== $log->exercise->exercise_name)
                                                    {{ $log->exercise->exercise_name }}
                                                    @php $lastEx = $log->exercise->exercise_name; @endphp
                                                @endif
                                            </td>
                                            <td class="py-4 opacity-40">{{ $log->set_number }}</td>
                                            <td class="py-4 text-sm font-black-caps">{{ $log->weight }}</td>
                                            <td class="py-4 text-sm font-black-caps">{{ $log->reps }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-32">
                        <h3 class="text-5xl font-black-caps text-black/10">ZERO_ACTIVITY_DETECTED</h3>
                        <p class="text-[10px] font-mono font-black uppercase opacity-30 mt-4 tracking-widest">This recruit has not initiated any combat protocols.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</main>
@endsection
