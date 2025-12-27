<main class="max-w-[1400px] mx-auto px-6 md:px-10 pb-20">
    <!-- Success Message -->
    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <div class="mt-8 bg-[#6D8FFF] text-white p-4 font-bold text-center animate-pulse border-2 border-black">
            RESERVATION CONFIRMED! WELCOME TO THE TRIBE.
        </div>
    <?php endif; ?>

    <!-- Hero Header -->
    <div class="pt-8 pb-12 reveal">
        <h1 class="text-5xl md:text-7xl lg:text-[clamp(4.5rem,8.5vw,9rem)] font-black-caps leading-[0.85] md:leading-none mb-4 uppercase">
            TRAIN HARD. <span class="text-primal-blue">LIVE BETTER</span>
        </h1>
    </div>

    <!-- First Block: Box Jump & For the Committed -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-0 border-t-2 border-black reveal">
        <div class="md:col-span-8 h-[350px] md:h-[500px] relative overflow-hidden group border-b-2 md:border-b-0 md:border-r-2 border-black">
            <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80" 
                 class="w-full h-full object-cover grayscale brightness-90 group-hover:grayscale-0 transition duration-1000">
            <div class="absolute inset-0 bg-black/5"></div>
            <!-- Diagonal Text Overlay -->
            <div class="hidden sm:block absolute bottom-12 right-0 origin-bottom-right rotate-[-90deg] translate-x-4">
                <span class="text-white/20 text-5xl md:text-7xl font-black-caps leading-none tracking-tighter">RAISE THE BAR</span>
            </div>
        </div>
        <div class="md:col-span-4 bg-[#F2F2F2] p-8 md:p-12 flex flex-col justify-center h-auto md:h-[500px]">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-black-caps leading-[0.9] mb-6 md:mb-8">FOR THE <br class="hidden md:block">COMMITTED</h2>
            <p class="text-[14px] leading-relaxed text-[#444] mb-8 md:mb-10 max-w-[300px]">
                Train like an athlete with top-tier equipment and expert programming. Whether you're building muscle or breaking PRs, we help you push past limits.
            </p>
            <a href="/about" class="text-[12px] font-bold tracking-[0.2em] border-b-2 border-black self-start pb-1 hover:text-primal-blue hover:border-primal-blue transition uppercase">
                ABOUT US
            </a>
        </div>
    </div>

    <!-- Second Block: Service Features & Grid Interlock -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-0 border-t-2 border-black reveal">
        <div class="md:col-span-4 border-b-2 md:border-b-0 md:border-r-2 border-black p-8 md:p-12 bg-white flex flex-col justify-between min-h-[250px]">
            <div>
                <h3 class="text-xl md:text-2xl lg:text-3xl font-black-caps mb-4 md:mb-6 leading-none uppercase">Guided by Experts</h3>
                <p class="text-[13px] leading-relaxed text-[#666] max-w-[280px]">
                    Achieve your fitness goals with our top-tier equipment and expert-led programming.
                </p>
            </div>
            <a href="#" class="text-[10px] font-bold tracking-[0.1em] border-b-2 border-black self-start pb-1 hover:text-primal-blue transition uppercase mt-6">View Profiles</a>
        </div>
        <div class="md:col-span-4 border-b-2 md:border-b-0 md:border-r-2 border-black p-8 md:p-12 bg-white flex flex-col justify-between min-h-[250px]">
            <div>
                <h3 class="text-xl md:text-2xl lg:text-3xl font-black-caps mb-4 md:mb-6 leading-none uppercase">Dynamic Open Gym</h3>
                <p class="text-[13px] leading-relaxed text-[#666] max-w-[280px]">
                    Our facility is designed for athletes of all levels. From functional training down to the core basics.
                </p>
            </div>
            <a href="#" class="text-[10px] font-bold tracking-[0.1em] border-b-2 border-black self-start pb-1 hover:text-primal-blue transition uppercase mt-6">Tour Facility</a>
        </div>
        <div class="md:col-span-4 h-[300px] md:h-auto overflow-hidden">
            <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                 class="w-full h-full object-cover grayscale brightness-110">
        </div>
    </div>

    <!-- Join the Community Section -->
    <div class="mt-20 md:mt-24 reveal">
        <h2 class="text-4xl md:text-6xl lg:text-[clamp(3.5rem,8vw,6.5rem)] font-black-caps leading-none mb-8 md:mb-12">
            JOIN THE <span class="text-primal-blue">COMMUNITY</span>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-0 border-2 border-black overflow-hidden md:shadow-[20px_20px_0px_#6D8FFF]">
            <div class="md:col-span-7 h-[350px] md:h-[650px] relative">
                <img src="https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80" 
                     class="w-full h-full object-cover grayscale">
            </div>
            <div class="md:col-span-5 p-10 md:p-16 flex flex-col justify-center bg-[#E6E6E6] border-t-2 md:border-t-0 md:border-l-2 border-black">
                <h4 class="text-[10px] md:text-xs font-bold tracking-[0.3em] uppercase mb-6 md:mb-10 text-gray-400">DISCOVER YOUR POTENTIAL</h4>
                <div class="space-y-8 md:space-y-10">
                    <div>
                        <h5 class="font-black-caps text-[14px] mb-2 md:mb-3">EXPERT COACHING</h5>
                        <p class="text-[12px] text-[#555] leading-relaxed max-w-[320px]">We provide elite-level training adapted to your personal goals and physical capabilities.</p>
                    </div>
                    <div>
                        <h5 class="font-black-caps text-[14px] mb-2 md:mb-3">RESULTS-DRIVEN PROGRAMS</h5>
                        <p class="text-[12px] text-[#555] leading-relaxed max-w-[320px]">Science-backed training cycles designed to make you stronger, faster, and more resilient.</p>
                    </div>
                    <div>
                        <h5 class="font-black-caps text-[14px] mb-2 md:mb-3">A SUPPORTIVE TRIBE</h5>
                        <p class="text-[12px] text-[#555] leading-relaxed max-w-[320px]">Join a locker room environment where everyone pushes each other to be their best.</p>
                    </div>
                </div>
                <a href="/reserve" class="mt-10 md:mt-12 text-[12px] font-bold tracking-[0.2em] border-b-2 border-black self-start pb-1 hover:text-primal-blue hover:border-primal-blue transition uppercase">
                    JOIN THE TRIBE
                </a>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="mt-24 md:mt-40 bg-primal-blue text-black p-10 md:p-20 text-center relative overflow-hidden border-2 border-black reveal">
        <div class="relative z-10">
            <p class="text-[10px] md:text-[11px] font-bold tracking-[0.4em] uppercase mb-6 opacity-60">Ready to start?</p>
            <h2 class="text-4xl md:text-8xl font-black-caps leading-[0.9] md:leading-[0.8] mb-10 md:mb-12">
                JOIN THE PRIMAL <br> TRIBE TODAY!
            </h2>
            <a href="/reserve" class="inline-block bg-white text-black px-10 md:px-14 py-4 md:py-5 font-black-caps text-[12px] md:text-[13px] border-2 border-black shadow-[6px_6px_0px_black] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                RESERVE YOUR SPOT
            </a>
        </div>
        <!-- Ghost Text - Hidden on Mobile -->
        <div class="hidden lg:flex absolute inset-0 items-center justify-center opacity-[0.05] pointer-events-none">
            <span class="text-[25rem] font-black-caps whitespace-nowrap">PRIMAL</span>
        </div>
    </div>
</main>