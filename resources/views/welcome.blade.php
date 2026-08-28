<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Football Connect — Connecter les talents d'aujourd'hui aux clubs de demain</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta name="description" content="La plateforme de scouting qui permet aux joueurs amateurs de montrer leur talent et d'être repérés par les clubs professionnels et les sélections.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600&family=Poppins:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<style>
    #player{
        transform-origin: bottom center;
   }
</style>

<body class="bg-bg text-ink font-sans m-0 p-0 overflow-x-hidden min-h-screen flex flex-col relative">

    {{-- Background elements --}}
    <div class="fixed inset-0 pointer-events-none dot-grid opacity-30"></div>
    <div class="fixed top-[20%] -right-[20%] w-[80%] h-[80%] rounded-full bg-[radial-gradient(circle,rgba(57,211,83,0.08)_0%,transparent_60%)] pointer-events-none"></div>
    
    {{-- Navbar --}}
    <header class="w-full z-50 border-b border-card-border bg-bg/80 backdrop-blur-md sticky top-0">
        <div class="max-w-[1400px] mx-auto px-6 h-[80px] flex items-center justify-between">
            
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline">
                <img src="{{ asset('images/logo.png') }}" alt="FootballConnect"
                    style="height:90px; width:190px ;"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <!--<div class="flex flex-col">
                    <span class="font-display font-extrabold text-[20px] text-ink leading-none tracking-tight">FOOTBALL<br>CONNECT</span>
                </div>-->
            </a>

            {{-- Nav Links --}}
            <!--<nav class="hidden md:flex items-center gap-8">
                <a href="#" class="text-[14px] font-medium text-ink hover:text-accent transition-colors">Accueil</a>
                <a href="#" class="text-[14px] font-medium text-ink-soft hover:text-ink transition-colors">À propos</a>
                <a href="#" class="text-[14px] font-medium text-ink-soft hover:text-ink transition-colors">Fonctionnalités</a>
                <a href="#" class="text-[14px] font-medium text-ink-soft hover:text-ink transition-colors">Tarifs</a>
                <a href="#" class="text-[14px] font-medium text-ink-soft hover:text-ink transition-colors">Contact</a>
            </nav>-->

            {{-- Auth Buttons --}}
            <div class="flex items-center gap-4">
                @guest
                    <a href="{{ route('auth.login') }}" class="text-[14px] font-semibold text-ink hover:text-accent transition-colors px-4 py-2 border border-card-border rounded-full hover:border-accent">Se connecter</a>
                    <a href="{{ route('auth.role-choice') }}" class="text-[14px] font-bold text-[#0D1117] bg-accent hover:bg-accent-hover transition-colors px-6 py-2 rounded-full">S'inscrire</a>
                @else
                    @php
                        $dashboardRoute = 'home';
                        if (auth()->user()->role === 'player') $dashboardRoute = 'player.dashboard';
                        elseif (auth()->user()->role === 'recruiter') $dashboardRoute = 'recruiter.dashboard';
                        elseif (auth()->user()->role === 'admin') $dashboardRoute = 'admin.dashboard';
                    @endphp
                    <a href="{{ route($dashboardRoute) }}" class="text-[14px] font-bold text-[#0D1117] bg-accent hover:bg-accent-hover transition-colors px-6 py-2 rounded-full">Mon Espace</a>
                @endguest
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <main class="flex-1 flex items-center relative z-10">
        <div class="max-w-[1400px] mx-auto px-6 w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center py-12 lg:py-0">
            
            {{-- Left Content --}}
            <div class="flex flex-col justify-center">
                <h1 class="font-display font-extrabold text-[56px] lg:text-[72px] leading-[1.05] tracking-tight text-ink mb-6">
                    Connecter les
                    <span class="text-accent">talents d'aujourd'hui</span>
                    aux clubs de demain
                </h1>
                
                <p class="text-[16px] text-ink-soft leading-relaxed max-w-lg mb-10">
                    La plateforme de scouting qui permet aux joueurs amateurs de montrer leur talent et d'être repérés par les clubs professionnels et les sélections.
                </p>
                
                <div class="flex flex-wrap items-center gap-4 mb-16">
                    <a href="{{ route('auth.register-player') }}" class="inline-flex items-center justify-center bg-accent hover:bg-accent-hover text-[#0D1117] font-bold text-[15px] px-8 py-4 rounded-full transition-all hover:-translate-y-1 shadow-[0_8px_20px_rgba(57,211,83,0.25)]">
                        Je suis joueur
                    </a>
                    <a href="{{ route('auth.register-recruiter') }}" class="inline-flex items-center justify-center bg-transparent border-2 border-card-border hover:border-ink text-ink font-bold text-[15px] px-8 py-4 rounded-full transition-all hover:-translate-y-1">
                        Je suis recruteur
                    </a>
                </div>

                {{-- Stats --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-6" id="stats-section">
                    <div>
                        <div class="font-display font-extrabold text-[32px] text-ink leading-none mb-1"><span class="stat-number" data-target="10">0</span>K+</div>
                        <div class="text-[12px] text-ink-soft font-medium uppercase tracking-wider">Joueurs</div>
                    </div>
                    <div>
                        <div class="font-display font-extrabold text-[32px] text-ink leading-none mb-1"><span class="stat-number" data-target="250">0</span>+</div>
                        <div class="text-[12px] text-ink-soft font-medium uppercase tracking-wider">Clubs</div>
                    </div>
                    <div>
                        <div class="font-display font-extrabold text-[32px] text-ink leading-none mb-1"><span class="stat-number" data-target="50">0</span>+</div>
                        <div class="text-[12px] text-ink-soft font-medium uppercase tracking-wider">Pays</div>
                    </div>
                    <div>
                        <div class="font-display font-extrabold text-[32px] text-ink leading-none mb-1"><span class="stat-number" data-target="500">0</span>+</div>
                        <div class="text-[12px] text-ink-soft font-medium uppercase tracking-wider">Recruteurs</div>
                    </div>
                </div>
            </div>

            {{-- Right Image Area --}}
            <div class="relative h-[400px] sm:h-[500px] lg:h-[600px] block mt-8 lg:mt-0">
                {{-- Decorative circles behind image --}}
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-[300px] h-[300px] sm:w-[400px] sm:h-[400px] lg:w-[500px] lg:h-[500px] rounded-full border border-card-border/50 animate-[spin_60s_linear_infinite] bg-cover" style="background-image: url('{{ asset('images/terrain.png') }}');"></div>
                    <div class="w-[250px] h-[250px] sm:w-[320px] sm:h-[320px] lg:w-[400px] lg:h-[400px] rounded-full border border-accent/20 absolute animate-[spin_40s_linear_infinite_reverse]"></div>
                </div>
                
                {{-- Main Image --}}
                <div id="player" class="absolute bottom-0 right-0 lg:-right-10 w-[90%] h-[110%] bg-bottom bg-contain bg-no-repeat z-10 drop-shadow-[0_20px_50px_rgba(57,211,83,0.15)] pointer-events-none mx-auto left-0" style="background-image: url('{{ asset('images/player.png') }}?v=2');">
                    {{-- If no player.png exists, fallback to placeholder --}}
                    <div class="w-full h-full flex flex-col items-center justify-end pb-20 opacity-0 bg-placeholder">
                         <div class="text-9xl font-display font-bold text-accent opacity-20">10</div>
                    </div>
                </div>
                
                {{-- Floating UI Element 1 --}}
                <div class="absolute top-1/4 left-2 sm:left-10 lg:-left-10 bg-card/80 backdrop-blur-md border border-card-border p-3 lg:p-4 rounded-xl lg:rounded-2xl shadow-xl z-20 flex items-center gap-3 lg:gap-4 animate-[float_6s_ease-in-out_infinite] scale-90 lg:scale-100 origin-left">
                    <div class="w-10 h-10 lg:w-12 lg:h-12 bg-accent rounded-full flex items-center justify-center">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M5 12l5 5L20 7" stroke="#0D1117" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <div>
                        <div class="text-[12px] lg:text-[13px] font-bold text-ink">Profil Vérifié</div>
                        <div class="text-[10px] lg:text-[11px] text-ink-soft">Prêt pour le recrutement</div>
                    </div>
                </div>

                {{-- Floating UI Element 2 --}}
                <div class="absolute bottom-1/4 right-2 sm:right-10 lg:-right-5 bg-card/80 backdrop-blur-md border border-card-border p-3 lg:p-4 rounded-xl lg:rounded-2xl shadow-xl z-20 animate-[float_8s_ease-in-out_infinite_reverse] scale-90 lg:scale-100 origin-right">
                    <div class="flex items-center justify-between mb-2 gap-4">
                        <div class="text-[11px] lg:text-[12px] font-bold text-ink">Score global</div>
                        <div class="text-[11px] lg:text-[12px] font-mono text-accent">85/100</div>
                    </div>
                    <div class="w-24 lg:w-32 h-1.5 bg-sidebar rounded-full overflow-hidden">
                        <div class="h-full bg-accent w-[85%] rounded-full"></div>
                    </div>
                </div>
            </div>
            
        </div>
    </main>

    <style>
        .bg-placeholder { display: none; }
        img[src=""], img:not([src]) { display: none; }
    </style>
    <script>
        // Si l'image n'est pas trouvée (background), le CSS ne gère pas bien le onerror.
        // On laisse tel quel, l'utilisateur verra le fond ou l'image si elle existe.
        
        document.addEventListener('DOMContentLoaded', () => {
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200; // Plus ce chiffre est bas, plus l'animation est rapide

            const animateCounters = () => {
                counters.forEach(counter => {
                    const updateCount = () => {
                        const target = +counter.getAttribute('data-target');
                        const count = +counter.innerText;
                        
                        // Incrément calculé en fonction du nombre cible
                        const inc = target / speed;

                        if (count < target) {
                            counter.innerText = Math.ceil(count + inc);
                            setTimeout(updateCount, 10);
                        } else {
                            counter.innerText = target;
                        }
                    };
                    updateCount();
                });
            };

            // Utilisation d'IntersectionObserver pour démarrer l'animation quand la section devient visible
            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            const statsSection = document.getElementById('stats-section');
            if (statsSection) {
                observer.observe(statsSection);
            }
        });
    </script>
</body>
</html>