@extends('layouts.primal')

@section('content')
<main class="max-w-full">
    @if(session('status') === 'success')
        <div class="bg-primal-blue text-white p-4 font-bold text-center border-b border-black">
            RESERVATION CONFIRMED! WELCOME TO THE TRIBE.
        </div>
    @endif

    <!-- HERO SLOGAN -->
    <div class="border-b border-black py-12 px-6 md:px-10 bg-white reveal">
        <h1 class="text-[clamp(1.5rem,6.7vw,6.8rem)] font-black-caps leading-none uppercase tracking-tighter text-black whitespace-nowrap pr-10">
            <span class="text-[#7E99FF]">TRAIN</span> HARD. LIVE BETTER
        </h1>
    </div>

    <!-- FEATURE GRID 1: IMAGE + FOR THE COMMITTED -->
    <div class="grid grid-cols-1 md:grid-cols-12 border-b border-black overflow-hidden bg-white reveal">
        <div class="md:col-span-8 h-[400px] md:h-[600px] border-r border-black relative">
            <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80" 
                 class="w-full h-full object-cover grayscale brightness-90">
             <div class="absolute top-8 right-8 writing-vertical font-black-caps text-5xl opacity-10 uppercase tracking-widest hidden md:block">
                RAISE THE BAR
             </div>
        </div>
        <div class="md:col-span-4 p-10 md:p-16 flex flex-col justify-center">
            <h2 class="text-3xl md:text-5xl font-black-caps leading-[0.85] mb-8">FOR THE <br>COMMITTED</h2>
            <p class="text-[14px] leading-relaxed text-black/80 mb-10 max-w-[300px]">
                Train like an athlete with top-tier equipment and expert programming. Whether you're building muscle or breaking PRs, we help you push past limits.
            </p>
            <div class="text-[11px] font-mono tracking-widest opacity-40">#001 // BEAST</div>
        </div>
    </div>

    <!-- FEATURE GRID 2: EXPERTS + GYM + IMAGE -->
    <div class="grid grid-cols-1 md:grid-cols-12 border-b border-black reveal">
        <div class="md:col-span-4 border-r border-black p-10 md:p-16 bg-[#F0F4FF] flex flex-col justify-between min-h-[400px]">
            <div>
                <h3 class="text-3xl md:text-4xl font-black-caps mb-8 leading-none uppercase">GUIDED BY EXPERTS</h3>
                <p class="text-[14px] leading-relaxed text-black/70">
                    We believe in creating a positive environment where you can thrive. We're here to help you achieve your goals and unlock your full potential.
                </p>
            </div>
        </div>
        <div class="md:col-span-4 border-r border-black p-10 md:p-16 bg-white flex flex-col justify-between min-h-[400px]">
            <div>
                <h3 class="text-3xl md:text-4xl font-black-caps mb-8 leading-none uppercase">DYNAMIC OPEN GYM</h3>
                <p class="text-[14px] leading-relaxed text-black/70">
                    Our facility is the optimal environment for strength training and performance, fully equipped with top-of-the-line tools, ample training areas, and a focus on functional movement.
                </p>
            </div>
        </div>
        <div class="md:col-span-4 h-[400px] md:h-auto overflow-hidden">
            <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                 class="w-full h-full object-cover grayscale brightness-110">
        </div>
    </div>

    <!-- COMMUNITY HEADER -->
    <div class="border-b border-black py-12 px-6 md:px-10 bg-white reveal">
        <h2 class="text-[clamp(1.5rem,6.5vw,7rem)] font-black-caps leading-none uppercase text-black whitespace-nowrap pr-4">
            JOIN OUR <span class="text-[#7E99FF]">TRIBE</span>
        </h2>
    </div>

    <!-- COMMUNITY DETAIL: POTENTIAL + ACTION IMAGE -->
    <div class="grid grid-cols-1 md:grid-cols-12 border-b border-black reveal">
        <div class="md:col-span-4 p-12 md:p-16 flex flex-col justify-between bg-[#F0F4FF] border-r border-black">
            <div>
                <h3 class="text-3xl md:text-5xl font-black-caps leading-none mb-12">DISCOVER YOUR <br>POTENTIAL</h3>
                
                <div class="space-y-0">
                    <div class="border-t border-black/20 py-8">
                        <h5 class="font-black-caps text-[16px] mb-2 uppercase">EXPERT COACHING</h5>
                        <p class="text-[13px] text-black/60 leading-relaxed font-bold uppercase italic opacity-70">Trainers who are passionate about your progress.</p>
                    </div>
                    <div class="border-t border-black/20 py-8">
                        <h5 class="font-black-caps text-[16px] mb-2 uppercase">RESULTS-DRIVEN PROGRAMS</h5>
                        <p class="text-[13px] text-black/60 leading-relaxed font-bold uppercase italic opacity-70">Workouts that deliver tangible, measurable results.</p>
                    </div>
                    <div class="border-t border-black/20 py-8">
                        <h5 class="font-black-caps text-[16px] mb-2 uppercase">A SUPPORTIVE TRIBE</h5>
                        <p class="text-[13px] text-black/60 leading-relaxed font-bold uppercase italic opacity-70">A community that pushes you to be your best.</p>
                    </div>
                </div>
            </div>
            <div class="mt-8">
                 <a href="/coaches" class="text-[11px] font-mono tracking-widest border-b border-black pb-1 uppercase">VIEW_CLASSES</a>
            </div>
        </div>
        <div class="md:col-span-8 h-[400px] md:h-[800px] relative">
            <img src="https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80" 
                 class="w-full h-full object-cover grayscale">
        </div>
    </div>

    <!-- CTA SECTION -->
    <div class="bg-[#7E99FF] text-black p-16 md:p-24 text-center border-b border-black reveal">
        <p class="text-[11px] font-mono font-bold tracking-[0.4em] uppercase mb-4 opacity-50 text-black">WHAT WE BELIEVE IN</p>
        <h2 class="text-4xl md:text-7xl font-black-caps leading-none mb-12 uppercase">
            JOIN THE PRIMAL TRIBE TODAY!
        </h2>
        <a href="/reserve" class="inline-block bg-white text-black px-12 py-5 font-mono text-[11px] font-bold border border-black uppercase hover:bg-black hover:text-white transition-all">
            RESERVE_YOUR_SPOT
        </a>
    </div>
</main>
@endsection
