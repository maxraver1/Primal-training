@extends('layouts.primal')

@section('content')
<style>
    .auth-shadow {
        box-shadow: 20px 20px 0px #7E99FF;
    }
    .input-focus-line {
        transition: width 0.3s ease;
    }
    input:focus + .input-focus-line {
        width: 100% !important;
    }
    /* High Contrast Input Style */
    .field-container {
        border-bottom: 2px solid #000000;
        margin-bottom: 2rem;
    }
    .field-container:focus-within {
        border-color: #7E99FF;
    }
</style>

<main class="min-h-[90vh] flex items-center justify-center p-4 md:p-10 bg-[#F0F4FF]">
    <!-- AUTH CONTAINER -->
    <div class="max-w-[1100px] w-full border-2 border-black bg-white auth-shadow reveal overflow-hidden relative">
        
        <div class="relative grid grid-cols-1 lg:grid-cols-2 min-h-[650px]">
            
            <!-- FORMS LAYER (Bottom) -->
            <!-- LOGIN PANEL (Left) -->
            <div id="login-panel" class="p-10 md:p-16 flex flex-col justify-center transition-all duration-500 bg-white">
                <div class="mb-14">
                    <p class="text-[14px] font-mono font-black tracking-[0.4em] uppercase text-black mb-3">// SECURITY_GATE_01</p>
                    <h2 class="text-6xl md:text-7xl font-black-caps leading-none uppercase text-black">ENTER</h2>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-10">
                    @csrf
                    <div class="field-container transition-all">
                        <label class="block text-[13px] font-mono font-black uppercase tracking-widest text-black mb-2">IDENTITY_EMAIL</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="NAME@DOMAIN.COM" 
                               class="w-full bg-transparent font-black-caps text-2xl focus:outline-none uppercase placeholder:text-black/10 text-black pb-2">
                        @error('email') <p class="text-red-600 text-[10px] font-black mt-2 uppercase font-mono">{{ $message }}</p> @enderror
                    </div>

                    <div class="field-container transition-all">
                        <label class="block text-[13px] font-mono font-black uppercase tracking-widest text-black mb-2">ACCESS_KEY</label>
                        <input type="password" name="password" required placeholder="••••••••" 
                               class="w-full bg-transparent font-black-caps text-2xl focus:outline-none uppercase placeholder:text-black/10 text-black pb-2">
                        @error('password') <p class="text-red-600 text-[10px] font-black mt-2 uppercase font-mono">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-4 cursor-pointer group">
                            <input type="checkbox" name="remember" class="w-6 h-6 border-2 border-black rounded-none checked:bg-black transition-all">
                            <span class="text-[13px] font-mono font-black uppercase tracking-widest text-black group-hover:text-[#7E99FF] transition">STAY_LINKED</span>
                        </label>
                    </div>

                    <div class="pt-8">
                        <button type="submit" class="btn-black text-2xl w-full py-7 bg-black text-white hover:bg-[#7E99FF] hover:text-black transition-all duration-300 font-black-caps">INITIATE_SESSION</button>
                    </div>
                </form>

                <div class="mt-14 text-center pt-8 border-t-2 border-black/10">
                    <p class="text-[11px] font-mono font-black text-black/40 uppercase tracking-widest mb-4">No security clearance?</p>
                    <button onclick="toggleAuth('register')" class="text-[14px] font-mono font-black uppercase border-b-2 border-black pb-1 hover:text-[#7E99FF] hover:border-[#7E99FF] transition-all">RECRUITMENT_PORTAL</button>
                </div>
            </div>

            <!-- REGISTER PANEL (Right) -->
            <div id="register-panel" class="p-10 md:p-16 flex flex-col justify-center bg-white transition-all duration-500">
                <div class="mb-14 text-right lg:text-left">
                    <p class="text-[14px] font-mono font-black tracking-[0.4em] uppercase text-black mb-3">// REGISTRATION_PORT_02</p>
                    <h2 class="text-6xl md:text-7xl font-black-caps leading-none uppercase text-black">RECRUIT</h2>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-8">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="field-container">
                            <label class="block text-[13px] font-mono font-black uppercase tracking-widest text-black mb-2">FIRST_NAME</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="MARCUS" 
                                   class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase placeholder:text-black/10 text-black pb-1">
                            @error('first_name') <p class="text-red-600 text-[10px] font-black mt-2 uppercase font-mono">{{ $message }}</p> @enderror
                        </div>
                        <div class="field-container">
                            <label class="block text-[13px] font-mono font-black uppercase tracking-widest text-black mb-2">LAST_NAME</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="REED" 
                                   class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase placeholder:text-black/10 text-black pb-1">
                            @error('last_name') <p class="text-red-600 text-[10px] font-black mt-2 uppercase font-mono">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="field-container">
                        <label class="block text-[13px] font-mono font-black uppercase tracking-widest text-black mb-2">COMM_CHANNEL (EMAIL)</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="RECRUIT@TRIBE.COM" 
                               class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase placeholder:text-black/10 text-black pb-1">
                        @error('email') <p class="text-red-600 text-[10px] font-black mt-2 uppercase font-mono">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="field-container">
                            <label class="block text-[13px] font-mono font-black uppercase tracking-widest text-black mb-2">ACCESS_KEY</label>
                            <input type="password" name="password" required placeholder="••••••••" 
                                   class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase placeholder:text-black/10 text-black pb-1">
                            @error('password') <p class="text-red-600 text-[10px] font-black mt-2 uppercase font-mono">{{ $message }}</p> @enderror
                        </div>
                        <div class="field-container">
                            <label class="block text-[13px] font-mono font-black uppercase tracking-widest text-black mb-2">VERIFY_KEY</label>
                            <input type="password" name="password_confirmation" required placeholder="••••••••" 
                                   class="w-full bg-transparent font-black-caps text-xl focus:outline-none uppercase placeholder:text-black/10 text-black pb-1">
                        </div>
                    </div>

                    <div class="pt-8">
                        <button type="submit" class="btn-black text-2xl w-full py-7 bg-black text-white hover:bg-[#7E99FF] hover:text-black transition-all duration-300 font-black-caps">COMMIT_TO_TRIBE</button>
                    </div>
                </form>

                <div class="mt-10 text-center pt-8 border-t-2 border-black/10">
                    <p class="text-[11px] font-mono font-black text-black/40 uppercase tracking-widest mb-3 italic">Already a member?</p>
                    <button onclick="toggleAuth('login')" class="text-[14px] font-mono font-black uppercase border-b-2 border-black pb-1 hover:text-[#7E99FF] hover:border-[#7E99FF] transition-all">RETURN_TO_STATION</button>
                </div>
            </div>

            <!-- THE TACTICAL SLIDER (Overlay) -->
            <div id="auth-glider" class="hidden lg:flex absolute top-0 bottom-0 w-1/2 bg-black text-white z-50 transition-all duration-700 ease-[cubic-bezier(0.87,0,0.13,1)] flex-col justify-between p-16 pointer-events-none">
                <div class="overflow-hidden">
                    <h1 class="text-7xl font-black-caps leading-none mb-8 opacity-20">PRIMAL<br>UNIT_01</h1>
                    <div class="w-16 h-2 bg-[#7E99FF] mb-12"></div>
                    <p class="text-[15px] font-mono leading-relaxed opacity-80 uppercase font-black italic max-w-[320px]">
                        "STRENGTH IS NOT AN OPTION. IT IS THE MINIMUM REQUIREMENT FOR ENTRY."
                    </p>
                </div>
                
                <div class="font-mono text-[11px] opacity-50 uppercase tracking-[0.4em] leading-loose">
                    [ ACCESS_SECURED ]<br>
                    [ SYSTEM_READY_V2 ]<br>
                    [ AUTH_STATION_ACTIVE ]
                </div>

                <!-- Animated Grid Pattern Overlay -->
                <div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#ffffff_2px,transparent_2px)] [background-size:30px_30px]"></div>
            </div>

        </div>
    </div>
</main>

<script>
    function toggleAuth(type) {
        const glider = document.getElementById('auth-glider');
        
        if (type === 'register') {
            glider.style.left = '0%';
            window.history.pushState({}, '', '{{ route('register') }}');
        } else {
            glider.style.left = '50%';
            window.history.pushState({}, '', '{{ route('login') }}');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const path = window.location.pathname;
        const glider = document.getElementById('auth-glider');
        
        glider.style.left = '50%';

        if (path.includes('register')) {
            toggleAuth('register');
        }

        @if($errors->has('first_name') || $errors->has('last_name') || $errors->has('password_confirmation'))
            toggleAuth('register');
        @elseif($errors->any())
            toggleAuth('login');
        @endif
    });
</script>
@endsection
