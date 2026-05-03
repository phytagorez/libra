<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejak Portfolio | Umar Rezaq</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] } } }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { transition: background-color 0.4s ease; min-height: 100vh; overflow-x: hidden; }

        /* --- BACKGROUND ECOSYSTEM --- */
        .bg-fixed-layer { position: fixed; inset: 0; z-index: -50; pointer-events: none; }
        .bg-grid {
            position: absolute; inset: 0;
            background-image: linear-gradient(to right, rgba(37, 99, 235, 0.05) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(37, 99, 235, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        .dark .bg-grid {
            background-image: linear-gradient(to right, rgba(59, 130, 246, 0.03) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(59, 130, 246, 0.03) 1px, transparent 1px);
        }

        /* Sapuan Biru Tipis (Aura Blobs) */
        .aura { position: absolute; border-radius: 50%; filter: blur(100px); opacity: 0.15; animation: aura-float 20s infinite alternate ease-in-out; }
        .aura-1 { width: 50vw; height: 50vw; background: #3b82f6; top: -10%; left: -10%; }
        .aura-2 { width: 40vw; height: 40vw; background: #1d4ed8; bottom: 0; right: -5%; animation-delay: -5s; }
        .dark .aura { opacity: 0.1; }

        @keyframes aura-float { 
            0% { transform: translate(0,0) scale(1); } 
            100% { transform: translate(60px, 40px) scale(1.05); } 
        }

        /* --- BOUNDARIES --- */
        .section-boundary { border-top: 5px solid #1d4ed8; }
        .dark .section-boundary { border-top: 5px solid #3b82f6; }

        /* --- NAVIGATION --- */
        .nav-link { position: relative; color: #64748b; font-weight: 700; font-size: 11px; transition: 0.3s; }
        .nav-link::after { 
            content: ''; position: absolute; width: 0; height: 4px; 
            bottom: -8px; left: 0; background-color: #1d4ed8; 
            transition: width 0.3s ease; 
        }
        .nav-link.active { color: #1d4ed8; font-weight: 800; }
        .nav-link.active::after { width: 100%; }

        .sticky-nav { backdrop-filter: blur(15px); background: rgba(255, 255, 255, 0.85); border-bottom: 5px solid #1d4ed8; }
        .dark .sticky-nav { background: rgba(2, 6, 23, 0.85); border-bottom: 5px solid #3b82f6; }

        .reveal { opacity: 0; transform: translateY(30px); }
        
        .media-placeholder { background: #f8fafc; border: 3px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-weight: 800; font-size: 10px; text-transform: uppercase; letter-spacing: 0.1em; }
        .dark .media-placeholder { background: #0f172a; border: 3px dashed #334155; color: #475569; }
    </style>
</head>
<body class="bg-[#fcfcfc] dark:bg-[#020617] text-slate-900 dark:text-slate-100 antialiased font-sans">

    <div class="bg-fixed-layer">
        <div class="bg-grid"></div>
        <div class="aura aura-1"></div>
        <div class="aura aura-2"></div>
    </div>

    <nav id="navbar" class="fixed top-0 w-full z-[100] transition-all duration-500 py-8">
        <div class="max-w-7xl mx-auto px-6 md:px-10 flex justify-between items-center">
            <div class="text-xl font-black tracking-tighter italic uppercase">Ejak Portfolio</div>
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ url('/') }}#home" class="nav-link uppercase tracking-widest" data-section="home">Home</a>
                <a href="{{ url('/') }}#about" class="nav-link uppercase tracking-widest" data-section="about">About</a>
                <a href="{{ url('/') }}#skill" class="nav-link uppercase tracking-widest" data-section="skill">Skill</a>
                <a href="{{ url('/') }}#project" class="nav-link uppercase tracking-widest" data-section="project">Project</a>
                <a href="{{ url('/') }}#experience" class="nav-link uppercase tracking-widest" data-section="experience">Experience</a>
                <a href="{{ url('/') }}#certificate" class="nav-link uppercase tracking-widest" data-section="certificate">Certificate</a>
                <a href="{{ url('/') }}#contact" class="nav-link uppercase tracking-widest" data-section="contact">Contact</a>
                <button id="theme-toggle" class="p-2 ml-4 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <svg id="sun-icon" class="w-4 h-4 hidden dark:block text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path></svg>
                    <svg id="moon-icon" class="w-4 h-4 block dark:hidden text-slate-700" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                </button>
            </div>
        </div>
    </nav>

    @yield('content')

    <script>
        gsap.registerPlugin(ScrollTrigger);
        document.getElementById('theme-toggle').addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        });
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            nav.classList.toggle('sticky-nav', window.scrollY > 40);
            nav.classList.toggle('py-5', window.scrollY > 40);
        });
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    const id = e.target.getAttribute('id');
                    document.querySelectorAll('.nav-link').forEach(l => l.classList.toggle('active', l.getAttribute('data-section') === id));
                }
            });
        }, { rootMargin: '-40% 0px -40% 0px' });
        document.querySelectorAll('section').forEach(s => observer.observe(s));
        document.querySelectorAll('.reveal').forEach((el) => {
            gsap.to(el, { scrollTrigger: { trigger: el, start: "top 92%" }, opacity: 1, y: 0, duration: 1, ease: "power2.out" });
        });
    </script>
</body>
</html>