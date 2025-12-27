<main class="min-h-[90vh] flex items-center justify-center py-20 px-6 bg-white">
    <div class="max-w-xl w-full">
        <div class="mb-12 text-center reveal">
            <h1 class="text-5xl font-black-caps leading-none mb-4">JOIN THE <span class="text-primal-blue">TRIBE</span></h1>
            <p class="text-xs uppercase tracking-[0.3em] font-bold text-gray-400">Step into the elite performance circle</p>
        </div>

        <form action="/handle-register" method="POST" class="space-y-6 reveal">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <input type="text" name="first_name" placeholder="FIRST NAME" required 
                       class="w-full bg-white border-2 border-black p-4 font-bold text-sm focus:shadow-[6px_6px_0px_#6D8FFF] outline-none transition-all uppercase">
                <input type="text" name="last_name" placeholder="LAST NAME" required 
                       class="w-full bg-white border-2 border-black p-4 font-bold text-sm focus:shadow-[6px_6px_0px_#6D8FFF] outline-none transition-all uppercase">
            </div>
            
            <input type="email" name="email" placeholder="EMAIL ADDRESS" required 
                   class="w-full bg-white border-2 border-black p-4 font-bold text-sm focus:shadow-[6px_6px_0px_#6D8FFF] outline-none transition-all uppercase">
            
            <input type="password" name="password" placeholder="PASSWORD" required 
                   class="w-full bg-white border-2 border-black p-4 font-bold text-sm focus:shadow-[6px_6px_0px_#6D8FFF] outline-none transition-all">

            <div class="flex items-center gap-3 py-2">
                <input type="checkbox" id="terms" required class="w-4 h-4 accent-black">
                <label for="terms" class="text-[10px] font-bold uppercase tracking-widest leading-none">I agree to the primal code of conduct</label>
            </div>

            <button type="submit" class="w-full bg-black text-white p-5 font-black-caps text-sm tracking-[0.2em] hover:bg-primal-blue hover:text-black transition-all border-2 border-black shadow-[8px_8px_0px_#6D8FFF] active:translate-y-1 active:shadow-none">
                CREATE ACCOUNT
            </button>

            <div class="text-center pt-6">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                    Already part of the tribe? <a href="/login" class="text-black border-b border-black">LOGIN HERE</a>
                </p>
            </div>
        </form>
    </div>
</main>
