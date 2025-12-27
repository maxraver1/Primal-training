<main class="max-w-[1400px] mx-auto px-6 md:px-10 pb-20">
    <!-- Header Section -->
    <div class="pt-16 pb-12 reveal">
        <h1 class="text-6xl md:text-8xl font-black-caps leading-none mb-4">THE <span class="text-primal-blue">COACHES</span></h1>
        <p class="text-xs uppercase tracking-[0.3em] font-bold text-gray-400">Elite guidance for your transformation</p>
    </div>

    <!-- Coaches Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mt-12">
        
        <?php foreach ($coaches as $coach): ?>
        <div class="reveal group">
            <div class="border-2 border-black overflow-hidden shadow-[15px_15px_0px_#0A0A0A] group-hover:shadow-[15px_15px_0px_#6D8FFF] transition-all duration-500">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-0">
                    <div class="md:col-span-5 h-[400px] relative bg-gray-100">
                        <?php 
                            $imagePath = $coach['profile_image'] ? "/uploads/coaches/" . $coach['profile_image'] : "https://images.unsplash.com/photo-1567013127542-490d757e51fe?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80";
                        ?>
                        <img src="<?php echo $imagePath; ?>" 
                             class="w-full h-full object-cover grayscale brightness-110 group-hover:grayscale-0 transition-all duration-700">
                    </div>
                    <div class="md:col-span-7 p-8 bg-white flex flex-col justify-between border-t-2 md:border-t-0 md:border-l-2 border-black">
                        <div>
                            <span class="text-[10px] font-bold bg-primal-blue text-black px-2 py-1 uppercase tracking-widest"><?php echo $coach['specialty']; ?></span>
                            <h2 class="text-4xl font-black-caps mt-4 mb-2 leading-none uppercase"><?php echo $coach['first_name'] . ' ' . $coach['last_name']; ?></h2>
                            <p class="text-[11px] text-gray-400 uppercase tracking-widest font-bold mb-6"><?php echo $coach['experience_years']; ?>+ Years Experience</p>
                            <p class="text-sm text-gray-600 leading-relaxed mb-8 italic">
                                "<?php echo $coach['bio']; ?>"
                            </p>
                        </div>
                        <div class="space-y-4">
                            <h3 class="text-xs font-black uppercase tracking-widest">— Philosophy:</h3>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-black opacity-80"><?php echo $coach['philosophy']; ?></p>
                            <a href="/reserve" class="inline-block mt-4 text-[11px] font-bold tracking-[0.2em] border-b-2 border-black pb-1 hover:text-primal-blue hover:border-primal-blue transition uppercase">Reserve Session</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>

    <!-- Secondary CTA -->
    <div class="mt-32 text-center reveal">
        <h2 class="text-4xl md:text-6xl font-black-caps leading-none mb-8">WANT TO RUN <br> YOUR OWN TRIBE?</h2>
        <a href="/register" class="inline-block bg-black text-white px-12 py-5 font-black-caps text-[13px] border-2 border-black shadow-[8px_8px_0px_#6D8FFF] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
            APPLY AS A COACH
        </a>
    </div>
</main>
