@extends('layouts.primal')

@section('content')
<main class="min-h-[85vh] flex items-center justify-center py-20 px-6 bg-[#F0F4FF]">
    <div class="max-w-2xl w-full bg-white border-2 border-black p-10 md:p-16 relative reveal active" style="box-shadow: 20px 20px 0px #7E99FF;">
        
        <div class="mb-14">
            <p class="text-[12px] font-mono font-black tracking-[0.4em] uppercase text-black/40 mb-3">// DEPLOY_REQUEST_V01</p>
            <h1 class="text-5xl md:text-7xl font-black-caps leading-none mb-4 uppercase">RESERVE YOUR <span class="text-[#7E99FF]">SPOT</span></h1>
            <div class="w-24 h-2 bg-black mt-8"></div>
        </div>

        <form action="{{ route('booking.store') }}" method="POST" class="space-y-12">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="border-b-2 border-black pb-2 transition-all focus-within:border-[#7E99FF]">
                    <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black mb-2 opacity-50">FIRST_NAME</label>
                    <input type="text" name="first_name" placeholder="E.G. MARCUS" required 
                           class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase placeholder:opacity-10">
                </div>
                <div class="border-b-2 border-black pb-2 transition-all focus-within:border-[#7E99FF]">
                    <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black mb-2 opacity-50">LAST_NAME</label>
                    <input type="text" name="last_name" placeholder="E.G. REED" required 
                           class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase placeholder:opacity-10">
                </div>
            </div>

            <div class="border-b-2 border-black pb-2 transition-all focus-within:border-[#7E99FF]">
                <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black mb-2 opacity-50">IDENTITY_EMAIL</label>
                <input type="email" name="email" placeholder="YOUR@TRIBE.COM" required 
                       class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase placeholder:opacity-10">
            </div>

            <div class="border-b-2 border-black pb-2 transition-all focus-within:border-[#7E99FF]">
                <label class="block text-[11px] font-mono font-black uppercase tracking-widest text-black mb-2 opacity-50">STATION_PROTOCOL</label>
                <div class="relative">
                    <select name="class_type" required 
                            class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase appearance-none cursor-pointer">
                        <option value="strength">Strength & Conditioning</option>
                        <option value="mobility">Mobility / Yoga</option>
                        <option value="open_gym">Open Gym Session</option>
                        <option value="pt">Private Coaching</option>
                    </select>
                    <div class="absolute right-0 top-1/2 -translate-y-1/2 pointer-events-none opacity-20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <div class="pt-10">
                <button type="submit" class="w-full btn-black text-2xl py-8 !bg-black !text-white hover:!bg-[#7E99FF] hover:!text-black transition-all">
                    CONFIRM_DEPLOYMENT
                </button>
                <p class="text-[10px] text-center mt-8 font-mono font-bold uppercase tracking-widest opacity-30 italic">
                    By confirming, you acknowledge the discipline of the tribe.
                </p>
            </div>
        </form>
    </div>
</main>
@endsection
