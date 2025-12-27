@extends('layouts.primal')

@section('content')
<main class="max-w-full min-h-screen bg-[#F0F4FF]">
    <!-- HEADER BAR -->
    <div class="border-b border-black p-10 md:p-16 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 bg-white reveal">
        <div>
            <p class="text-[10px] font-mono font-bold tracking-[0.4em] uppercase opacity-40 mb-2">Account Hub</p>
            <h1 class="text-6xl md:text-8xl font-black-caps leading-none uppercase tracking-tighter">IDENTITY <span class="text-[#7E99FF]">HUB</span></h1>
        </div>
        <div>
            @if(auth()->user()->role === 'coach')
                <a href="{{ route('coach.dashboard') }}" class="btn-black">BACK_TO_COMMAND</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn-black">BACK_TO_WAR_ROOM</a>
            @endif
        </div>
    </div>

    @if(session('status') === 'identity_hardened')
        <div class="bg-black text-white p-6 font-black-caps text-center border-b border-black text-lg animate-pulse">
            IDENTITY HARDENED. DATA COMMITTED TO SECURE SERVERS.
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 max-w-full">
        <!-- SIDEBAR: PERSONAL INTEL -->
        <div class="lg:col-span-4 border-r border-black p-10 md:p-16 bg-white reveal">
            <h2 class="font-black-caps text-3xl mb-12 flex items-center gap-4">
                <span class="w-8 h-1 bg-black"></span> CORE_INTEL
            </h2>
            <form action="{{ route('identity.update') }}" method="POST" class="space-y-10">
                @csrf
                <div class="border-b-2 border-black pb-2">
                    <label class="block text-[11px] font-mono font-bold uppercase opacity-30 mb-2">FIRST_NAME</label>
                    <input type="text" name="first_name" value="{{ $user->first_name }}" required class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase">
                </div>
                <div class="border-b-2 border-black pb-2">
                    <label class="block text-[11px] font-mono font-bold uppercase opacity-30 mb-2">LAST_NAME</label>
                    <input type="text" name="last_name" value="{{ $user->last_name }}" required class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase">
                </div>
                <div class="border-b-2 border-black pb-2">
                    <label class="block text-[11px] font-mono font-black uppercase opacity-30 mb-2">COMM_CHANNEL (EMAIL)</label>
                    <input type="email" name="email" value="{{ $user->email }}" required class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase">
                </div>
                
                @if($user->role !== 'coach')
                    <div class="pt-10">
                        <button type="submit" class="w-full btn-black text-lg py-5">COMMIT_CHANGES</button>
                    </div>
                @endif
        </div>

        <!-- MAIN AREA: COACH FORGE (ONLY FOR COACHES) -->
        <div class="lg:col-span-8 bg-white reveal">
            @if($user->role === 'coach' && $coach)
                <div class="p-10 md:p-16 border-b border-black bg-[#F0F4FF]">
                    <h2 class="font-black-caps text-3xl mb-12 flex items-center gap-4">
                        <span class="w-8 h-1 bg-black"></span> PROFILE_FORGE
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
                        <!-- Left Sub-panel: Specialty & Bio -->
                        <div class="space-y-10">
                            <div class="border-b-2 border-black pb-2">
                                <label class="block text-[11px] font-mono font-black uppercase opacity-30 mb-2">SPECIALTY_LINE</label>
                                <input type="text" name="specialty" value="{{ $coach->specialty }}" required class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase">
                            </div>
                            <div class="border-b-2 border-black pb-2">
                                <label class="block text-[11px] font-mono font-black uppercase opacity-30 mb-2">EXPERIENCE_YEARS</label>
                                <input type="number" name="experience_years" value="{{ $coach->experience_years }}" required class="w-full bg-transparent font-black-caps text-xl focus:outline-none">
                            </div>
                            <div class="border-b-2 border-black pb-2">
                                <label class="block text-[11px] font-mono font-black uppercase opacity-30 mb-2">INTEL_BIO</label>
                                <textarea name="bio" rows="4" class="w-full bg-transparent font-mono font-bold text-sm focus:outline-none uppercase leading-relaxed">{{ $coach->bio }}</textarea>
                            </div>
                            <div class="border-b-2 border-black pb-2">
                                <label class="block text-[11px] font-mono font-black uppercase opacity-30 mb-2">CORE_PHILOSOPHY</label>
                                <textarea name="philosophy" rows="3" class="w-full bg-transparent font-mono font-bold text-sm focus:outline-none uppercase leading-relaxed">{{ $coach->philosophy }}</textarea>
                            </div>
                        </div>

                        <!-- Right Sub-panel: Image Forge -->
                        <div class="space-y-10">
                            <p class="text-[11px] font-mono font-black uppercase opacity-30 mb-8">IDENTITY_IMAGE</p>
                            <div class="aspect-square bg-white border-2 border-black overflow-hidden relative group">
                                @if($coach->profile_image)
                                    <img src="{{ asset('uploads/coaches/' . $coach->profile_image) }}" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-grayscale duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-black/10 font-black-caps text-3xl uppercase">NO_REMARK_FOUND</div>
                                @endif
                                <div class="absolute inset-0 bg-black/80 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-8 text-center">
                                    <p class="text-[10px] font-mono text-white uppercase font-bold tracking-widest leading-relaxed">Identity images must embody the industrial discipline of the tribe.</p>
                                </div>
                            </div>
                            <div class="mt-8 border-2 border-black p-4 bg-white">
                                <label class="block text-[10px] font-mono font-bold uppercase opacity-30 mb-2">UPGRADE_IDENTITY_VISUAL</label>
                                <input type="file" name="profile_image" class="w-full font-mono text-[11px] font-black uppercase cursor-pointer">
                            </div>
                            
                            <button type="submit" class="w-full btn-black text-xl py-8 mt-12 bg-black text-white hover:bg-[#7E99FF] hover:text-black transition-all">COMMIT_REFORGED_IDENTITY</button>
                        </div>
                    </div>
                </div>
            @else
                <!-- TRAINEE MAIN AREA: STATS RECAP OR ACHIEVEMENTS -->
                <div class="p-10 md:p-32 h-full flex flex-col justify-center items-center text-center">
                    <div class="mb-12 border border-black/10 p-12 rounded-full inline-block">
                        <svg class="w-24 h-24 text-black opacity-10" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                        </svg>
                    </div>
                    <h3 class="text-5xl font-black-caps leading-none mb-6">CITIZEN_<span class="text-[#7E99FF]">{{ strtoupper($user->last_name) }}</span></h3>
                    <p class="text-[14px] leading-relaxed text-black/60 max-w-md mb-12 font-mono uppercase font-bold">
                        Your identity is locked. All training sessions are bound to this cryptographic signature. Update your intel if deployment protocols change.
                    </p>
                </div>
            @endif
        </div>
        </form>
    </div>
</main>
@endsection
