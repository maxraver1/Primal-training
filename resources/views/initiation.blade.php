@extends('layouts.primal')

@section('content')
<main class="min-h-screen py-20 px-6 bg-[#F0F4FF]">
    <div class="max-w-2xl mx-auto">
        <!-- Progress Bar Station -->
        <div class="mb-16 reveal">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <p class="text-[10px] font-mono font-black tracking-[0.4em] uppercase text-black/40 mb-2">// DATA_INGESTION_V01</p>
                    <h1 class="text-6xl font-black-caps leading-none uppercase">THE <span class="text-[#7E99FF]">INITIATION</span></h1>
                </div>
                <span class="text-[11px] font-mono font-black uppercase tracking-widest text-black/30">Step 01 / 01</span>
            </div>
            <div class="w-full bg-white h-3 border-2 border-black">
                <div class="bg-[#7E99FF] h-full w-full"></div>
            </div>
        </div>

        <div class="mb-14 reveal">
            <p class="text-[15px] font-mono font-black uppercase leading-relaxed text-black/60 max-w-lg">
                To forge the elite machine, we require precise metrics. Provide your data; the protocol will calculate your deployment strategy.
            </p>
        </div>

        <form action="{{ route('initiation.store') }}" method="POST" class="space-y-16 reveal">
            @csrf

            <!-- Section 1: Physical Metrics -->
            <div class="space-y-8">
                <h2 class="font-black-caps text-3xl flex items-center gap-4">
                    <span class="w-10 h-1 bg-black"></span> PHYSICAL_METRICS
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[11px] font-mono font-black uppercase tracking-widest mb-2 opacity-50">AGE_CYCLE</label>
                        <input type="number" name="age" placeholder="25" required value="{{ old('age') }}"
                               class="w-full bg-transparent font-black-caps text-2xl focus:outline-none placeholder:opacity-10">
                        @error('age') <p class="text-red-500 text-[10px] font-mono font-bold mt-2 uppercase tracking-tight">{{ $message }}</p> @enderror
                    </div>
                    <div class="border-b-2 border-black pb-2">
                        <label class="block text-[11px] font-mono font-black uppercase tracking-widest mb-2 opacity-50">MASS_KG</label>
                        <input type="number" name="weight" placeholder="85" required value="{{ old('weight') }}"
                               class="w-full bg-transparent font-black-caps text-2xl focus:outline-none placeholder:opacity-10">
                        @error('weight') <p class="text-red-500 text-[10px] font-mono font-bold mt-2 uppercase tracking-tight">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Deployment Objective -->
            <div class="space-y-8">
                <h2 class="font-black-caps text-3xl flex items-center gap-4">
                    <span class="w-10 h-1 bg-black"></span> STRATEGIC_GOAL
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-0 border-2 border-black">
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="goal" value="strength" class="peer hidden" required {{ old('goal') == 'strength' ? 'checked' : '' }}>
                        <div class="p-8 text-center peer-checked:bg-black peer-checked:text-white transition-all bg-white hover:bg-[#F0F4FF] border-r-2 border-black last:border-r-0 h-full flex flex-col justify-center">
                            <h3 class="font-black-caps text-sm mb-2">STRENGTH</h3>
                            <p class="text-[9px] font-mono font-black uppercase opacity-50">Power & Mass</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="goal" value="esthetics" class="peer hidden" {{ old('goal') == 'esthetics' ? 'checked' : '' }}>
                        <div class="p-8 text-center peer-checked:bg-black peer-checked:text-white transition-all bg-white hover:bg-[#F0F4FF] border-r-2 border-black last:border-r-0 h-full flex flex-col justify-center">
                            <h3 class="font-black-caps text-sm mb-2">ESTHETICS</h3>
                            <p class="text-[9px] font-mono font-black uppercase opacity-50">Clinical Clarity</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="goal" value="endurance" class="peer hidden" {{ old('goal') == 'endurance' ? 'checked' : '' }}>
                        <div class="p-8 text-center peer-checked:bg-black peer-checked:text-white transition-all bg-white hover:bg-[#F0F4FF] h-full flex flex-col justify-center">
                            <h3 class="font-black-caps text-sm mb-2">STAMINA</h3>
                            <p class="text-[9px] font-mono font-black uppercase opacity-50">Resilience</p>
                        </div>
                    </label>
                </div>
                @error('goal') <p class="text-red-500 text-[10px] font-mono font-bold mt-2 uppercase tracking-tight">{{ $message }}</p> @enderror
            </div>

            <!-- Section 3: War Frequency -->
            <div class="space-y-8">
                <h2 class="font-black-caps text-3xl flex items-center gap-4">
                    <span class="w-10 h-1 bg-black"></span> DEPLOYMENT_FREQUENCY
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-0 border-2 border-black">
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="days_available" value="3" class="peer hidden" required {{ old('days_available') == '3' ? 'checked' : '' }}>
                        <div class="p-8 text-center peer-checked:bg-[#7E99FF] peer-checked:text-black transition-all bg-white hover:bg-[#F0F4FF] border-r-2 border-black last:border-r-0">
                            <span class="font-black-caps text-4xl">03</span>
                            <p class="text-[9px] font-mono font-black uppercase opacity-50 mt-1">Days / Week</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="days_available" value="4" class="peer hidden" {{ old('days_available') == '4' ? 'checked' : '' }}>
                        <div class="p-8 text-center peer-checked:bg-[#7E99FF] peer-checked:text-black transition-all bg-white hover:bg-[#F0F4FF] border-r-2 border-black last:border-r-0">
                            <span class="font-black-caps text-4xl">04</span>
                            <p class="text-[9px] font-mono font-black uppercase opacity-50 mt-1">Days / Week</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="days_available" value="6" class="peer hidden" {{ old('days_available') == '6' ? 'checked' : '' }}>
                        <div class="p-8 text-center peer-checked:bg-[#7E99FF] peer-checked:text-black transition-all bg-white hover:bg-[#F0F4FF]">
                            <span class="font-black-caps text-4xl">06</span>
                            <p class="text-[9px] font-mono font-black uppercase opacity-50 mt-1">Days / Week</p>
                        </div>
                    </label>
                </div>
                @error('days_available') <p class="text-red-500 text-[10px] font-mono font-bold mt-2 uppercase tracking-tight">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full btn-black text-2xl py-10 !bg-black !text-white hover:!bg-[#7E99FF] hover:!text-black transition-all active:translate-y-1" style="box-shadow: 15px 15px 0px #7E99FF;">
                INITIALIZE_WAR_PLAN
            </button>
        </form>
    </div>
</main>
@endsection
