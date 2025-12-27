<main class="min-h-screen bg-black text-white py-12 px-6">
    <div class="max-w-4xl mx-auto">
        <!-- War Session Header -->
        <div class="flex justify-between items-end border-b-2 border-primal-blue pb-8 mb-12 reveal">
            <div>
                <p class="text-[10px] font-bold tracking-[0.4em] uppercase text-primal-blue mb-2">Live War Session</p>
                <h1 class="text-5xl font-black-caps leading-none">DESTROY THE <span class="text-primal-blue">PLAN</span></h1>
            </div>
            <div class="text-right">
                <div id="session-timer" class="text-3xl font-black-caps text-white mb-1">00:00:00</div>
                <p class="text-[8px] font-bold uppercase tracking-widest opacity-50">Elapsed Time</p>
            </div>
        </div>

        <div class="space-y-12">
            <?php foreach ($exercises as $index => $exercise): ?>
                <div class="reveal border-2 border-white/10 bg-white/5 p-8 transition-all hover:border-primal-blue">
                    <div class="flex flex-col md:flex-row justify-between gap-6 mb-10">
                        <div>
                            <span class="text-[10px] bg-primal-blue text-black px-2 py-1 font-bold uppercase mb-4 inline-block">Exercise <?php echo ($index + 1); ?></span>
                            <h2 class="text-4xl font-black-caps leading-none uppercase"><?php echo $exercise['exercise_name']; ?></h2>
                        </div>
                        <div class="flex gap-4 md:text-right">
                            <div>
                                <p class="text-[8px] font-bold uppercase opacity-50">Target Sets</p>
                                <p class="text-xl font-black-caps"><?php echo $exercise['sets']; ?></p>
                            </div>
                            <div>
                                <p class="text-[8px] font-bold uppercase opacity-50">Target Reps</p>
                                <p class="text-xl font-black-caps"><?php echo $exercise['reps']; ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Logging Table -->
                    <div class="space-y-4">
                        <?php for ($s = 1; $s <= $exercise['sets']; $s++): ?>
                            <form action="/session/log-set" method="POST" class="grid grid-cols-12 gap-4 items-center">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <input type="hidden" name="session_id" value="<?php echo $session['id']; ?>">
                                <input type="hidden" name="exercise_id" value="<?php echo $exercise['id']; ?>">
                                <input type="hidden" name="set_number" value="<?php echo $s; ?>">

                                <div class="col-span-2 text-center">
                                    <span class="text-xs font-black-caps opacity-50">SET <?php echo $s; ?></span>
                                </div>
                                <div class="col-span-4">
                                    <input type="number" name="weight" placeholder="KG" class="w-full bg-transparent border-b-2 border-white/20 p-2 font-black-caps text-xl focus:border-primal-blue outline-none text-center">
                                </div>
                                <div class="col-span-4">
                                    <input type="number" name="reps" placeholder="REPS" class="w-full bg-transparent border-b-2 border-white/20 p-2 font-black-caps text-xl focus:border-primal-blue outline-none text-center">
                                </div>
                                <div class="col-span-2">
                                    <button type="submit" class="w-full bg-white text-black py-2 font-bold text-[10px] uppercase hover:bg-primal-blue transition">SAVE</button>
                                </div>
                            </form>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Finish Session -->
        <div class="mt-20 pt-12 border-t-2 border-white/10 text-center reveal">
            <h2 class="text-3xl font-black-caps mb-8">VICTORY IS EARNED.</h2>
            <a href="/session/finish/<?php echo $session['id']; ?>" class="inline-block bg-primal-blue text-black px-12 py-6 font-black-caps text-lg border-2 border-black shadow-[10px_10px_0px_#FFFFFF] hover:shadow-none translate-x-1 translate-y-1 transition-all uppercase">
                FINISH WAR SESSION
            </a>
        </div>
    </div>
</main>

<script>
    // Live Timer
    let seconds = 0;
    const timerDisplay = document.getElementById('session-timer');
    
    setInterval(() => {
        seconds++;
        let hrs = Math.floor(seconds / 3600);
        let mins = Math.floor((seconds - (hrs * 3600)) / 60);
        let secs = seconds % 60;
        
        timerDisplay.innerHTML = 
            (hrs < 10 ? '0' + hrs : hrs) + ":" + 
            (mins < 10 ? '0' + mins : mins) + ":" + 
            (secs < 10 ? '0' + secs : secs);
    }, 1000);
</script>
