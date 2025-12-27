<main class="min-h-[90vh] flex items-center justify-center py-20 px-6 bg-[#F2F2F2]">
    <div class="max-w-md w-full bg-white border-2 border-black p-10 shadow-[15px_15px_0px_#0A0A0A]">
        <div class="mb-10 text-center reveal">
            <h1 class="text-4xl font-black-caps leading-none mb-2">WELCOME <span class="text-primal-blue">BACK</span></h1>
            <p class="text-[9px] uppercase tracking-[0.3em] font-bold text-gray-400">Secure entry to your war room</p>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'registered'): ?>
            <div class="mb-8 bg-primal-blue text-black p-3 text-[10px] font-bold text-center border-2 border-black uppercase animate-pulse">
                Account created! Log in to start your journey.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid'): ?>
            <div class="mb-8 bg-black text-white p-3 text-[10px] font-bold text-center border-2 border-red-500 uppercase">
                Invalid email or password. Access Denied.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'stale_session'): ?>
            <div class="mb-8 bg-primal-blue text-black p-3 text-[10px] font-bold text-center border-2 border-black uppercase">
                Session expired due to system update. Please Re-register.
            </div>
        <?php endif; ?>

        <form action="/handle-login" method="POST" class="space-y-6 reveal">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <input type="email" name="email" placeholder="EMAIL" required 
                   class="w-full bg-[#F8F9FA] border-2 border-black p-4 font-bold text-sm focus:bg-white outline-none transition-all uppercase">
            
            <input type="password" name="password" placeholder="PASSWORD" required 
                   class="w-full bg-[#F8F9FA] border-2 border-black p-4 font-bold text-sm focus:bg-white outline-none transition-all">

            <div class="flex justify-between items-center">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" class="w-3 h-3 accent-black">
                    <span class="text-[9px] font-bold uppercase tracking-widest leading-none">Remember Me</span>
                </label>
                <a href="#" class="text-[9px] font-bold uppercase tracking-widest text-gray-400 hover:text-black">Forgot?</a>
            </div>

            <button type="submit" class="w-full bg-black text-white p-5 font-black-caps text-sm tracking-[0.2em] hover:bg-primal-blue hover:text-black transition-all border-2 border-black active:translate-y-1 active:shadow-none">
                ENTER PORTAL
            </button>

            <div class="text-center pt-6">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">
                    New here? <a href="/register" class="text-black border-b border-black">JOIN THE TRIBE</a>
                </p>
            </div>
        </form>
    </div>
</main>
