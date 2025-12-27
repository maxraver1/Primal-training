<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'PrimalTraining') }} | Elite Performance</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;700;900&family=Roboto+Mono:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primal-blue: #7E99FF;
            --ice-blue: #F0F4FF;
            --off-white: #FFFFFF;
            --primal-black: #000000;
            --transition-smooth: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; background-color: var(--off-white); color: var(--primal-black); overflow-x: hidden; }
        
        .font-black-caps { font-family: 'Archivo Black', sans-serif; text-transform: uppercase; letter-spacing: -0.05em; }
        .font-branding { font-family: 'Archivo Black', sans-serif; letter-spacing: -0.01em; }
        
        /* Tactical Grid System */
        .grid-locked { 
            border: 1px solid var(--primal-black);
            display: grid;
        }
        .cell {
            border: 1px solid var(--primal-black);
            padding: 2rem;
            background: white;
        }
        .cell-blue {
            background-color: var(--ice-blue);
        }

        .header-glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid black;
        }

        .nav-link {
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }
        .nav-link:hover { 
            background: black;
            color: white !important;
        }

        .btn-black {
            background: var(--primal-black);
            color: white;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            border: 1px solid black;
            display: inline-block;
        }
        
        #scroll-progress {
            height: 2px;
            background: var(--primal-black);
            width: 0%;
            position: absolute;
            bottom: -1px;
            left: 0;
            transition: width 0.1s linear;
        }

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
    </style>
</head>
<body class="bg-[#F0F4FF] text-[#000000] antialiased">

<header class="w-full sticky top-0 z-50 header-glass">
    <nav class="flex justify-between items-center py-4 px-6 md:px-10 max-w-full">
        <a href="/" class="flex items-center gap-2 relative z-[60]">
            <svg width="28" height="28" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="65" cy="50" r="35" fill="black"/>
                <circle cx="35" cy="50" r="25" fill="black"/>
                <circle cx="15" cy="50" r="15" fill="black"/>
            </svg>
            <span class="text-lg font-branding leading-none text-black uppercase">Primal<span class="text-[#7E99FF]">Training</span></span>
        </a>

        <input type="checkbox" id="menu-toggle" class="hidden peer">
        <label for="menu-toggle" class="md:hidden relative z-[70] cursor-pointer p-2 flex flex-col gap-1.5">
            <div class="w-8 h-[2px] bg-black transition-all duration-500 peer-checked:bg-white peer-checked:rotate-45 peer-checked:translate-y-[8px]"></div>
            <div class="w-8 h-[2px] bg-black transition-all duration-500 peer-checked:opacity-0"></div>
            <div class="w-8 h-[2px] bg-black transition-all duration-500 peer-checked:bg-white peer-checked:-rotate-45 peer-checked:-translate-y-[8px]"></div>
        </label>

        <!-- MECHANICAL SHUTTER MENU -->
        <div class="fixed inset-0 bg-black z-[60] flex flex-col items-center justify-center translate-y-[-100%] transition-all duration-700 ease-[cubic-bezier(0.85,0,0.15,1)] peer-checked:translate-y-0 md:bg-transparent md:static md:translate-y-0 md:flex-row md:z-auto md:h-auto gap-12 md:gap-4 md:w-auto">
            <!-- BACKGROUND WATERMARK -->
            <div class="absolute inset-0 flex items-center justify-center opacity-[0.05] pointer-events-none select-none md:hidden">
                <h4 class="text-[12rem] font-black-caps uppercase rotate-[-90deg] leading-none">PRIMAL</h4>
            </div>

            <div class="flex flex-col md:flex-row gap-8 md:gap-2 items-center relative z-10 w-full md:w-auto px-10">
                <a href="/" class="text-4xl md:text-sm font-black-caps md:font-mono md:font-bold md:px-4 md:py-2 text-white md:text-black hover:text-[#7E99FF] transition-colors">HOME</a>
                <a href="/coaches" class="text-4xl md:text-sm font-black-caps md:font-mono md:font-bold md:px-4 md:py-2 text-[#7E99FF] hover:text-white transition-colors">COACHES</a>
                <a href="/locations" class="text-4xl md:text-sm font-black-caps md:font-mono md:font-bold md:px-4 md:py-2 text-white md:text-black hover:text-[#7E99FF] transition-colors">LOCATIONS</a>
            </div>

            <div class="w-20 h-px bg-white/20 md:w-px md:h-6 md:bg-black hidden md:block md:opacity-10 mx-2"></div>

            <div class="flex flex-col md:flex-row gap-8 md:gap-4 items-center relative z-10 w-full md:w-auto px-10">
                @auth
                    <div class="flex flex-col md:flex-row items-center gap-8 md:gap-4 w-full md:w-auto">
                        @if(auth()->user()->role === 'coach')
                            <a href="/coach/dashboard" class="btn-black !bg-[#7E99FF] !text-black border-2 border-[#7E99FF] md:border-none w-full md:w-auto text-center">COMMAND_CENTER</a>
                        @else
                            <a href="/dashboard" class="btn-black !bg-[#7E99FF] !text-black border-2 border-[#7E99FF] md:border-none w-full md:w-auto text-center">WAR_ROOM</a>
                        @endif
                        
                        <div class="flex flex-col md:flex-row items-center gap-6">
                            <a href="{{ route('identity.edit') }}" class="font-mono text-sm md:text-[10px] font-black uppercase text-white/40 md:text-black/40 hover:text-white md:hover:text-black transition">/IDENTITY_FORGE</a>

                            <form method="POST" action="{{ route('logout') }}" class="w-full md:w-auto">
                                @csrf
                                <button type="submit" class="w-full md:w-auto font-mono text-sm md:text-[10px] font-black uppercase text-red-500/50 md:text-black/20 hover:text-red-500 md:hover:text-black transition cursor-pointer">/EXIT_STATION</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="/login" class="text-2xl md:text-sm font-black-caps md:font-mono text-white md:text-black hover:text-[#7E99FF]">LOGIN</a>
                    <a href="/reserve" class="btn-black !bg-[#7E99FF] !text-black w-full md:w-auto text-center">RESERVE_SPOT</a>
                @endauth
            </div>

            <!-- MOBILE STATUS BAR -->
            <div class="absolute bottom-10 left-10 right-10 flex justify-between items-end md:hidden">
                <div class="font-mono text-[9px] font-black text-white/20 uppercase tracking-[0.3em]">
                    SYSTEM_STATUS: <span class="text-[#7E99FF]">REINFORCED</span><br>
                    ENCRYPTION: 0x{{ bin2hex(random_bytes(4)) }}
                </div>
                <div class="font-black-caps text-xl text-white/10 uppercase">v2.0</div>
            </div>
        </div>
    </nav>
    <div id="scroll-progress"></div>
</header>

@yield('content')

<footer class="bg-white pt-20 border-t border-black reveal">
    <div class="max-w-full mx-auto px-10 pb-20 grid grid-cols-1 md:grid-cols-12 gap-12">
        <div class="md:col-span-6">
            <div class="mb-8">
                <svg width="60" height="60" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="65" cy="50" r="35" fill="black"/>
                    <circle cx="35" cy="50" r="25" fill="black"/>
                    <circle cx="15" cy="50" r="15" fill="black"/>
                </svg>
                <div class="text-4xl font-branding mt-4">PrimalTraining</div>
            </div>
        </div>

        <div class="md:col-span-2">
            <h5 class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] mb-6">Contact</h5>
            <ul class="space-y-4 text-[12px] font-mono">
                <li><a href="mailto:hello@primal.com">hello@primal.com</a></li>
                <li><a href="tel:+1234567890">+1 (234) 567-890</a></li>
                <li class="opacity-50">123 Fitness Ave, <br>Performance City, ST 90210</li>
            </ul>
        </div>

        <div class="md:col-span-2">
            <h5 class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] mb-6">Social</h5>
            <ul class="space-y-4 text-[12px] font-mono uppercase">
                <li><a href="#">Instagram</a></li>
                <li><a href="#">Facebook</a></li>
                <li><a href="#">LinkedIn</a></li>
            </ul>
        </div>
    </div>

    <div class="bg-black text-white py-6 px-10 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-[10px] font-mono uppercase tracking-widest opacity-60">
            &copy; 2025 Primal Training. All rights reserved.
        </p>
        <div class="flex gap-8">
            <a href="#" class="text-[10px] font-mono uppercase tracking-widest opacity-60">Privacy Policy</a>
            <a href="#" class="text-[10px] font-mono uppercase tracking-widest opacity-60">Terms of Service</a>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Reveal Animations Logic
        const observerOptions = { threshold: 0.1 };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                } else {
                    entry.target.classList.remove('active');
                }
            });
        }, observerOptions);
        document.querySelectorAll('.reveal').forEach((el) => { observer.observe(el); });

        // 2. Scroll Progress Bar Logic
        const progressBar = document.getElementById('scroll-progress');
        window.addEventListener('scroll', () => {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            if (progressBar) progressBar.style.width = scrolled + "%";
        });
    });
</script>

</body>
</html>
