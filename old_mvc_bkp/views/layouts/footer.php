<footer class="bg-white border-t border-gray-100 pt-20 pb-10">
    <div class="max-w-screen-2xl mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-12 gap-12">
        <!-- Logo Column -->
        <div class="md:col-span-6">
            <div class="flex items-center mb-8">
                <svg width="80" height="80" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="65" cy="50" r="35" fill="black"/>
                    <circle cx="35" cy="50" r="25" fill="black"/>
                    <circle cx="15" cy="50" r="15" fill="black"/>
                </svg>
                <span class="text-5xl font-[900] tracking-[-0.1em] italic ml-3">PrimalTraining</span>
            </div>
            <p class="text-xs text-gray-400 max-w-sm leading-relaxed">
                Empowering individuals to reach their peak physical and mental potential through elite functional training and a dedicated community.
            </p>
        </div>

        <!-- Contact Info -->
        <div class="md:col-span-2">
            <h5 class="text-[10px] font-black uppercase tracking-[0.2em] mb-6 text-gray-400">Contact</h5>
            <ul class="space-y-4 text-xs font-bold">
                <li><a href="mailto:hello@primal.com" class="hover:text-primal-blue transition">hello@primal.com</a></li>
                <li><a href="tel:+1234567890" class="hover:text-primal-blue transition">+1 (234) 567-890</a></li>
                <li class="text-gray-500 leading-relaxed font-normal">123 Fitness Ave, <br>Performance City, ST 90210</li>
            </ul>
        </div>

        <!-- Opening Hours -->
        <div class="md:col-span-2">
            <h5 class="text-[10px] font-black uppercase tracking-[0.2em] mb-6 text-gray-400">Opening Hours</h5>
            <ul class="space-y-4 text-xs">
                <li>
                    <span class="block font-bold">Mon — Fri</span>
                    <span class="text-gray-500">6:00 AM — 10:00 PM</span>
                </li>
                <li>
                    <span class="block font-bold">Saturday</span>
                    <span class="text-gray-500">8:00 AM — 6:00 PM</span>
                </li>
                <li>
                    <span class="block font-bold">Sunday</span>
                    <span class="text-gray-500">9:00 AM — 4:00 PM</span>
                </li>
            </ul>
        </div>

        <!-- Social -->
        <div class="md:col-span-2">
            <h5 class="text-[10px] font-black uppercase tracking-[0.2em] mb-6 text-gray-400">Social</h5>
            <ul class="space-y-4 text-xs font-bold uppercase tracking-widest">
                <li><a href="#" class="hover:text-primal-blue transition">Instagram</a></li>
                <li><a href="#" class="hover:text-primal-blue transition">Facebook</a></li>
                <li><a href="#" class="hover:text-primal-blue transition">LinkedIn</a></li>
            </ul>
        </div>
    </div>

    <div class="max-w-screen-2xl mx-auto px-6 md:px-12 mt-20 pt-8 border-t border-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-[10px] text-gray-400 uppercase tracking-widest">
            &copy; 2025 Primal Training. All rights reserved.
        </p>
        <div class="flex gap-8">
            <a href="#" class="text-[10px] text-gray-400 uppercase tracking-widest hover:text-black transition">Privacy Policy</a>
            <a href="#" class="text-[10px] text-gray-400 uppercase tracking-widest hover:text-black transition">Terms of Service</a>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                } else {
                    entry.target.classList.remove('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal').forEach((el) => {
            observer.observe(el);
        });
    });
</script>

</body>
</html>
