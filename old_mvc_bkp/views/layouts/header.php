<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrimalTraining | Elite Performance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primal-blue: #6D8FFF;
            --off-white: #F8F9FA;
            --dark-gray: #F2F2F2;
            --primal-black: #0A0A0A;
            --transition-smooth: all 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; background-color: var(--off-white); color: var(--primal-black); }
        
        .font-black-caps { font-family: 'Archivo Black', sans-serif; text-transform: uppercase; letter-spacing: -0.05em; }
        .text-primal-blue { color: var(--primal-blue); }
        .bg-primal-blue { background-color: var(--primal-blue); }
        
        /* Responsive Grid System Utilities */
        .grid-primal { display: grid; grid-template-columns: repeat(1, minmax(0, 1fr)); }
        @media (min-width: 768px) { .grid-primal { grid-template-columns: repeat(12, minmax(0, 1fr)); } }

        /* Thick Borders for Brutalist Look */
        .border-primal { border: 2px solid var(--primal-black); }
        .border-t-primal { border-top: 2px solid var(--primal-black); }
        .border-b-primal { border-bottom: 2px solid var(--primal-black); }
        .border-r-primal { border-right: 2px solid var(--primal-black); }
        .border-l-primal { border-left: 2px solid var(--primal-black); }

        /* Smooth reveal on scroll */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: var(--transition-smooth);
            will-change: transform, opacity;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Prevent horizontal scroll on small devices */
        body { overflow-x: hidden; width: 100vw; }
    </style>
</head>
<body class="bg-[#F8F9FA] text-[#0A0A0A] antialiased">

<header class="w-full bg-primal-blue sticky top-0 z-50 border-b-2 border-black">
    <nav class="flex justify-between items-center py-4 px-6 md:px-10 max-w-[1400px] mx-auto">
        <a href="/" class="flex items-center gap-2 relative z-[60]">
            <svg width="32" height="32" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="65" cy="50" r="35" fill="black"/>
                <circle cx="35" cy="50" r="25" fill="black"/>
                <circle cx="15" cy="50" r="15" fill="black"/>
            </svg>
            <span class="text-xl font-[900] tracking-[-0.1em] italic leading-none text-black">PrimalTraining</span>
        </a>

        <!-- Mobile Menu Toggle (Checkbox Hack for no JS) -->
        <input type="checkbox" id="menu-toggle" class="hidden peer">
        <label for="menu-toggle" class="md:hidden relative z-[60] cursor-pointer p-2">
            <div class="w-6 h-0.5 bg-black mb-1 transition-all peer-checked:rotate-45 peer-checked:translate-y-1.5"></div>
            <div class="w-6 h-0.5 bg-black mb-1 transition-all peer-checked:opacity-0"></div>
            <div class="w-6 h-0.5 bg-black transition-all peer-checked:-rotate-45 peer-checked:-translate-y-1.5"></div>
        </label>

        <!-- Navigation Links -->
        <div class="fixed inset-0 bg-primal-blue z-50 flex flex-col items-center justify-center gap-8 translate-x-full transition-transform duration-300 peer-checked:translate-x-0 md:static md:flex-row md:translate-x-0 md:bg-transparent md:z-auto md:h-auto md:gap-12">
            <div class="flex flex-col md:flex-row gap-8 items-center font-bold text-[13px] md:text-[11px] tracking-[0.15em] uppercase text-black/60">
                <a href="/" class="text-black hover:opacity-70 transition">HOME</a>
                <a href="/coaches" class="hover:opacity-70 transition">COACHES</a>
                <a href="/" class="hover:opacity-70 transition">LOCATIONS</a>
            </div>
            <div class="flex flex-col md:flex-row gap-6 items-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] === 'coach'): ?>
                        <a href="/coach/dashboard" class="text-[13px] md:text-[11px] font-bold uppercase tracking-[0.15em] text-white bg-black px-4 py-2 border-2 border-primal-blue hover:bg-primal-blue hover:text-black transition">COMMAND CENTER</a>
                    <?php else: ?>
                        <a href="/dashboard" class="text-[13px] md:text-[11px] font-bold uppercase tracking-[0.15em] hover:text-white transition">WAR ROOM</a>
                    <?php endif; ?>
                    <a href="/logout" class="text-[13px] md:text-[11px] font-bold uppercase tracking-[0.15em] opacity-40 hover:opacity-100 transition">LOGOUT</a>
                <?php else: ?>
                    <a href="/login" class="text-[13px] md:text-[11px] font-bold uppercase tracking-[0.15em] hover:text-white transition">LOGIN</a>
                    <a href="/reserve" class="bg-black text-white px-8 py-4 md:py-3 font-bold text-[13px] md:text-[11px] tracking-[0.15em] uppercase hover:bg-white hover:text-black border-2 border-black transition duration-300 w-[240px] md:w-auto text-center">
                        RESERVE YOUR SPOT
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>