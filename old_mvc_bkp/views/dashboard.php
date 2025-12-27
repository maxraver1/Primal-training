<main class="max-w-[1400px] mx-auto px-6 md:px-10 py-16">
    <!-- Dashboard Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 border-b-2 border-black pb-10 mb-12 reveal">
        <div>
            <p class="text-[10px] font-bold tracking-[0.4em] uppercase text-gray-400 mb-2">Trainee Portal</p>
            <h1 class="text-6xl md:text-7xl font-black-caps leading-none uppercase">WAR ROOM</h1>
        </div>
        <div class="flex gap-4">
            <span class="bg-primal-blue text-black px-4 py-2 font-black-caps text-[10px] border-2 border-black uppercase">Role: <?php echo $_SESSION['user_role']; ?></span>
            <span class="bg-black text-white px-4 py-2 font-black-caps text-[10px] border-2 border-black uppercase">Welcome, <?php echo $_SESSION['user_name']; ?></span>
        </div>
    </div>

    <!-- Status Messages -->
    <?php if (isset($_GET['status']) && $_GET['status'] === 'initiated'): ?>
        <div class="mb-12 bg-primal-blue border-2 border-black p-6 font-black-caps text-center animate-pulse">
            INITIATION COMPLETE. YOUR WAR PLAN IS READY.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'completed'): ?>
        <div class="mb-12 bg-black text-white border-2 border-primal-blue p-6 font-black-caps text-center shadow-[10px_10px_0px_#6D8FFF]">
            VICTORY EARNED. WORKOUT LOGGED TO YOUR LEGACY.
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Sidebar: Stats -->
        <div class="lg:col-span-4 space-y-10 reveal">
            <div class="border-2 border-black p-8 bg-white shadow-[10px_10px_0px_#0A0A0A]">
                <h2 class="font-black-caps text-xl mb-6 border-b-2 border-black pb-2">PERSONAL BESTS</h2>
                <div class="space-y-6">
                    <div class="flex justify-between items-end">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Deadlift</span>
                        <span class="text-3xl font-black-caps leading-none">--<small class="text-xs">KG</small></span>
                    </div>
                    <div class="flex justify-between items-end">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Back Squat</span>
                        <span class="text-3xl font-black-caps leading-none">--<small class="text-xs">KG</small></span>
                    </div>
                    <div class="flex justify-between items-end">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Bench Press</span>
                        <span class="text-3xl font-black-caps leading-none">--<small class="text-xs">KG</small></span>
                    </div>
                </div>
                <button class="w-full mt-8 bg-black text-white py-3 font-black-caps text-[10px] tracking-widest hover:bg-primal-blue hover:text-black transition border-2 border-black uppercase">Update Stats</button>
            </div>
        </div>

        <!-- Main Content: Active Program -->
        <div class="lg:col-span-8 space-y-10 reveal">
            <?php if ($activeProgram): ?>
                <div class="border-2 border-black bg-white overflow-hidden shadow-[15px_15px_0px_#6D8FFF]">
                    <div class="bg-black text-white p-6 flex justify-between items-center">
                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-[0.2em] opacity-50 mb-1">Active Program</p>
                            <h3 class="text-3xl font-black-caps leading-none"><?php echo $activeProgram['name']; ?></h3>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] font-bold uppercase tracking-[0.2em] opacity-50 mb-1">Focus</p>
                            <p class="font-black-caps text-sm text-primal-blue"><?php echo $activeProgram['focus']; ?></p>
                        </div>
                    </div>
                    
                    <div class="p-8 border-b-2 border-black bg-[#F8F9FA]">
                        <h4 class="text-[10px] font-bold uppercase tracking-widest mb-6">— TODAY'S OBJECTIVES (DAY 01)</h4>
                        <div class="grid grid-cols-1 gap-4">
                            <?php foreach ($exercises as $exercise): ?>
                                <div class="flex justify-between items-center bg-white border-2 border-black p-5 hover:translate-x-1 hover:-translate-y-1 transition-all">
                                    <div>
                                        <h5 class="font-black-caps text-lg leading-none mb-1"><?php echo $exercise['exercise_name']; ?></h5>
                                        <p class="text-[9px] font-bold uppercase text-gray-400 tracking-widest">Target Focus: Hypertrophy</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="font-black-caps text-2xl"><?php echo $exercise['sets']; ?>X<?php echo $exercise['reps']; ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="p-8 flex justify-between items-center bg-white">
                        <p class="text-xs text-gray-500 italic">"The only bad workout is the one that didn't happen."</p>
                        <a href="/session/start" class="bg-black text-white px-10 py-5 font-black-caps text-xs tracking-widest border-2 border-black hover:bg-primal-blue hover:text-black transition shadow-[6px_6px_0px_#6D8FFF] uppercase">Start Today's Lift</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- No Program Assigned -->
                <div class="border-2 border-black p-12 bg-white text-center shadow-[15px_15px_0px_#6D8FFF]">
                    <div class="mb-8">
                        <svg class="w-16 h-16 mx-auto text-primal-blue mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <h3 class="text-4xl font-black-caps leading-none mb-4 uppercase">NO ACTIVE WAR PLAN</h3>
                        <p class="text-sm text-gray-500 max-w-sm mx-auto leading-relaxed">
                            Your potential is currently untapped. Complete the initiation to generate a science-backed training program tailored to your goals.
                        </p>
                    </div>
                    <a href="/initiation" class="inline-block bg-black text-white px-12 py-6 font-black-caps text-sm tracking-[0.2em] border-2 border-black hover:bg-primal-blue hover:text-black transition-all shadow-[8px_8px_0px_#0A0A0A] hover:shadow-none translate-x-1 translate-y-1">
                        BEGIN THE INITIATION
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
