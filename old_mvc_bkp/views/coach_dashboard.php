<main class="max-w-[1400px] mx-auto px-6 py-16">
    <div class="flex justify-between items-end border-b-2 border-black pb-10 mb-12 reveal">
        <div>
            <p class="text-[10px] font-bold tracking-[0.4em] uppercase text-gray-400 mb-2">Coach Control Center</p>
            <h1 class="text-6xl font-black-caps leading-none uppercase">COMMAND <span class="text-primal-blue">CENTER</span></h1>
        </div>
        <div class="flex gap-4">
             <a href="#roster" class="text-[10px] font-bold uppercase tracking-widest border-2 border-black px-4 py-2 hover:bg-black hover:text-white transition">Athlete Roster</a>
             <a href="#forge" class="text-[10px] font-bold uppercase tracking-widest border-2 border-black px-4 py-2 hover:bg-black hover:text-white transition">Profile Forge</a>
        </div>
    </div>

    <!-- Tab 1: Athlete Roster -->
    <section id="roster" class="mb-32 reveal">
        <div class="flex items-center gap-4 mb-10">
            <span class="w-12 h-[2px] bg-primal-blue"></span>
            <h2 class="text-3xl font-black-caps uppercase">YOUR ACTIVE <span class="text-primal-blue">TRIBE</span></h2>
        </div>

        <?php if (empty($trainees)): ?>
            <div class="border-2 border-black p-20 text-center bg-gray-50">
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-6 italic">No athletes have initiated your programs yet.</p>
                <p class="text-2xl font-black-caps">THE FORGE IS COLD. WAIT FOR RECRUITS.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($trainees as $athlete): ?>
                    <div class="border-2 border-black bg-white p-6 shadow-[8px_8px_0px_#0A0A0A] hover:shadow-[8px_8px_0px_#6D8FFF] transition-all">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h3 class="text-2xl font-black-caps leading-none mb-1"><?php echo $athlete['first_name'] . ' ' . $athlete['last_name']; ?></h3>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest"><?php echo $athlete['email']; ?></p>
                            </div>
                            <span class="text-[8px] font-bold uppercase bg-black text-white px-2 py-1">Active</span>
                        </div>
                        <div class="border-t-2 border-black pt-4">
                            <p class="text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">Assigned Plan</p>
                            <p class="font-black-caps text-sm mb-4"><?php echo $athlete['program_name']; ?></p>
                            <p class="text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">Joined</p>
                            <p class="font-bold text-xs"><?php echo date('M d, Y', strtotime($athlete['start_date'])); ?></p>
                        </div>
                        <button class="w-full mt-6 bg-black text-white py-3 font-black-caps text-[10px] tracking-widest hover:bg-primal-blue hover:text-black transition">VIEW WAR LOGS</button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Tab 2: Profile Forge -->
    <section id="forge" class="reveal">
        <div class="flex items-center gap-4 mb-10">
            <span class="w-12 h-[2px] bg-primal-blue"></span>
            <h2 class="text-3xl font-black-caps uppercase">PROFILE <span class="text-primal-blue">FORGE</span></h2>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
            <div class="mb-12 bg-primal-blue text-black p-4 font-black-caps text-center border-2 border-black uppercase">
                Identity hardened. Changes committed to the scrolls.
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Sidebar: Identity Preview -->
            <div class="lg:col-span-4">
                <div class="border-2 border-black p-4 bg-white shadow-[10px_10px_0px_#0A0A0A]">
                    <p class="text-[9px] font-bold uppercase tracking-widest mb-4 opacity-50">Identity Pulse</p>
                    <div class="aspect-square bg-gray-100 border-2 border-black overflow-hidden mb-6">
                        <?php if ($coach && $coach['profile_image']): ?>
                            <img src="/uploads/coaches/<?php echo $coach['profile_image']; ?>" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-gray-300 italic">No Identity Set</div>
                        <?php endif; ?>
                    </div>
                    <p class="text-[9px] leading-relaxed text-gray-400 font-bold uppercase italic">
                        Your image is your banner. Choose a portrait that commands respect and embodies the primal aesthetic.
                    </p>
                </div>
            </div>

            <!-- Main Forge Form -->
            <div class="lg:col-span-8">
                <form action="/coach/update-profile" method="POST" enctype="multipart/form-data" class="space-y-8 bg-white border-2 border-black p-10 shadow-[15px_15px_0px_#6D8FFF]">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <input type="hidden" name="existing_image" value="<?php echo $coach['profile_image'] ?? ''; ?>">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest mb-2 text-gray-400">Specialty Line</label>
                            <input type="text" name="specialty" value="<?php echo $coach['specialty'] ?? ''; ?>" required
                                   class="w-full border-2 border-black p-4 font-bold text-sm focus:bg-primal-blue/10 outline-none uppercase">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest mb-2 text-gray-400">Experience Years</label>
                            <input type="number" name="experience_years" value="<?php echo $coach['experience_years'] ?? ''; ?>" required
                                   class="w-full border-2 border-black p-4 font-bold text-sm focus:bg-primal-blue/10 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest mb-2 text-gray-400">Update Identity Image</label>
                        <input type="file" name="profile_image" class="w-full border-2 border-black p-4 font-bold text-[10px] uppercase cursor-pointer hover:bg-gray-50 transition">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest mb-2 text-gray-400">Public Bio</label>
                        <textarea name="bio" rows="4" class="w-full border-2 border-black p-4 font-bold text-sm focus:bg-primal-blue/10 outline-none"><?php echo $coach['bio'] ?? ''; ?></textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest mb-2 text-gray-400">Your Core Philosophy</label>
                        <textarea name="philosophy" rows="3" class="w-full border-2 border-black p-4 font-bold text-sm focus:bg-primal-blue/10 outline-none"><?php echo $coach['philosophy'] ?? ''; ?></textarea>
                    </div>

                    <button type="submit" class="w-full bg-black text-white p-6 font-black-caps text-lg tracking-[0.2em] border-2 border-black hover:bg-primal-blue hover:text-black transition-all shadow-[10px_10px_0px_#0A0A0A] active:translate-y-1 active:shadow-none uppercase">
                        REFORGE IDENTITY
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
