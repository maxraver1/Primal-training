<main class="min-h-[85vh] flex items-center justify-center py-12 px-6 bg-[#6D8FFF]">
    <div class="max-w-2xl w-full bg-[#F2F2F2] border-4 border-black p-8 md:p-12 shadow-[12px_12px_0px_black] relative overflow-hidden">
        <!-- Background Ghost Text -->
        <span class="absolute top-0 right-0 text-9xl font-black-caps opacity-[0.03] pointer-events-none translate-x-1/2 -translate-y-1/2 uppercase">Reserv</span>
        
        <div class="relative z-10">
            <div class="mb-10 text-center md:text-left">
                <p class="text-[10px] font-bold tracking-[0.4em] uppercase mb-3 opacity-50">Reservation Form</p>
                <h1 class="text-4xl md:text-5xl font-black-caps leading-none mb-2">RESERVE YOUR SPOT</h1>
                <div class="w-16 h-1.5 bg-black mt-4 mx-auto md:mx-0"></div>
            </div>

            <form action="/submit-booking" method="POST" class="space-y-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-3">
                        <label class="text-[11px] font-bold uppercase tracking-widest text-black">First Name</label>
                        <input type="text" name="first_name" placeholder="E.G. JOHN" required 
                               class="w-full bg-transparent border-b-4 border-black py-2 focus:outline-none focus:border-white transition-all text-sm font-bold uppercase placeholder:opacity-30">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[11px] font-bold uppercase tracking-widest text-black">Last Name</label>
                        <input type="text" name="last_name" placeholder="E.G. DOE" required 
                               class="w-full bg-transparent border-b-4 border-black py-2 focus:outline-none focus:border-white transition-all text-sm font-bold uppercase placeholder:opacity-30">
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="text-[11px] font-bold uppercase tracking-widest text-black">Email Address</label>
                    <input type="email" name="email" placeholder="YOUR@EMAIL.COM" required 
                           class="w-full bg-transparent border-b-4 border-black py-2 focus:outline-none focus:border-white transition-all text-sm font-bold uppercase placeholder:opacity-30">
                </div>

                <div class="space-y-3">
                    <label class="text-[11px] font-bold uppercase tracking-widest text-black">Select Class</label>
                    <div class="relative">
                        <select name="class_type" required 
                                class="w-full bg-transparent border-b-4 border-black py-2 focus:outline-none focus:border-white transition-all text-sm font-bold uppercase appearance-none cursor-pointer">
                            <option value="strength">Strength & Conditioning</option>
                            <option value="mobility">Mobility / Yoga</option>
                            <option value="open_gym">Open Gym Session</option>
                            <option value="pt">Private Coaching</option>
                        </select>
                        <div class="absolute right-0 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="pt-8">
                    <button type="submit" class="w-full bg-black text-white py-6 font-black-caps text-sm tracking-[0.2em] hover:bg-white hover:text-black transition-all border-2 border-black">
                        CONFIRM RESERVATION
                    </button>
                    <p class="text-[10px] text-center mt-6 uppercase tracking-widest opacity-40 italic">
                        By submitting, you agree to join the Primal tribe environment.
                    </p>
                </div>
            </form>
        </div>
    </div>
</main>