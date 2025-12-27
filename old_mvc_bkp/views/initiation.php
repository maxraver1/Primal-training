<main class="min-h-screen flex items-center justify-center py-20 px-6 bg-white">
    <div class="max-w-2xl w-full">
        <!-- Progress Bar -->
        <div class="mb-12 reveal">
            <div class="flex justify-between items-end mb-4">
                <h1 class="text-5xl md:text-6xl font-black-caps leading-none">THE <span class="text-primal-blue">INITIATION</span></h1>
                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Step 01 / 01</span>
            </div>
            <div class="w-full bg-gray-100 h-2 border border-black">
                <div class="bg-primal-blue h-full w-full"></div>
            </div>
        </div>

        <div class="mb-10 reveal">
            <p class="text-sm leading-relaxed text-gray-600 max-w-lg">
                To build the perfect machine, we need the right data. Tell us where you are, and where you want to go. The algorithm will handle the rest.
            </p>
        </div>

        <form action="/submit-initiation" method="POST" class="space-y-12 reveal">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">

            <!-- Section 1: Physicals -->
            <div class="space-y-6">
                <h2 class="font-black-caps text-xl border-l-4 border-black pl-4 uppercase">Physical Stats</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest mb-2">Age</label>
                        <input type="number" name="age" placeholder="25" required 
                               class="w-full bg-white border-2 border-black p-4 font-bold text-sm focus:shadow-[6px_6px_0px_#6D8FFF] outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest mb-2">Current Weight (KG)</label>
                        <input type="number" name="weight" placeholder="85" required 
                               class="w-full bg-white border-2 border-black p-4 font-bold text-sm focus:shadow-[6px_6px_0px_#6D8FFF] outline-none transition-all">
                    </div>
                </div>
            </div>

            <!-- Section 2: Objectives -->
            <div class="space-y-6">
                <h2 class="font-black-caps text-xl border-l-4 border-black pl-4 uppercase">Objectives</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="goal" value="strength" class="peer hidden" required>
                        <div class="border-2 border-black p-6 text-center peer-checked:bg-black peer-checked:text-white transition-all group-hover:bg-gray-50">
                            <h3 class="font-black-caps text-sm mb-1">STRENGTH</h3>
                            <p class="text-[8px] font-bold uppercase opacity-50">Power & Mass</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="goal" value="esthetics" class="peer hidden">
                        <div class="border-2 border-black p-6 text-center peer-checked:bg-black peer-checked:text-white transition-all group-hover:bg-gray-50">
                            <h3 class="font-black-caps text-sm mb-1">ESTHETICS</h3>
                            <p class="text-[8px] font-bold uppercase opacity-50">Definition</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="goal" value="endurance" class="peer hidden">
                        <div class="border-2 border-black p-6 text-center peer-checked:bg-black peer-checked:text-white transition-all group-hover:bg-gray-50">
                            <h3 class="font-black-caps text-sm mb-1">STAMINA</h3>
                            <p class="text-[8px] font-bold uppercase opacity-50">Heart & Will</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Section 3: Availability -->
            <div class="space-y-6">
                <h2 class="font-black-caps text-xl border-l-4 border-black pl-4 uppercase">War Frequency</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="days" value="3" class="peer hidden" required>
                        <div class="border-2 border-black p-6 text-center peer-checked:bg-primal-blue transition-all group-hover:bg-gray-50">
                            <span class="font-black-caps text-2xl">03</span>
                            <p class="text-[8px] font-bold uppercase opacity-50">Days / Week</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="days" value="4" class="peer hidden">
                        <div class="border-2 border-black p-6 text-center peer-checked:bg-primal-blue transition-all group-hover:bg-gray-50">
                            <span class="font-black-caps text-2xl">04</span>
                            <p class="text-[8px] font-bold uppercase opacity-50">Days / Week</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="days" value="6" class="peer hidden">
                        <div class="border-2 border-black p-6 text-center peer-checked:bg-primal-blue transition-all group-hover:bg-gray-50">
                            <span class="font-black-caps text-2xl">06</span>
                            <p class="text-[8px] font-bold uppercase opacity-50">Days / Week</p>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full bg-black text-white p-6 font-black-caps text-lg tracking-[0.2em] hover:bg-primal-blue hover:text-black transition-all border-2 border-black shadow-[10px_10px_0px_#0A0A0A] active:translate-y-1 active:shadow-none">
                GENERATE MY PROGRAM
            </button>
        </form>
    </div>
</main>
