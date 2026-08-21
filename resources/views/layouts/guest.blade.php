<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Football Connect')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600&family=Poppins:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-bg text-ink min-h-screen flex m-0 p-0">
 
    {{-- Left decorative panel --}}
    <div class="w-[420px] shrink-0 bg-sidebar border-r border-card-border flex flex-col p-10 relative overflow-hidden hidden md:flex">
        <div class="absolute inset-0 dot-grid"></div>
        {{-- Green glow --}}
        <div class="absolute -bottom-[100px] -right-[100px] w-[300px] h-[300px] bg-[radial-gradient(circle,rgba(57,211,83,0.15)_0%,transparent_70%)] pointer-events-none"></div>
 
        <div class="relative z-10 flex-1 flex flex-col">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 no-underline mb-[60px]">
                <div class="w-[34px] h-[34px] bg-accent rounded-lg flex items-center justify-center shrink-0">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="9" stroke="#0D1117" stroke-width="2"/>
                        <path d="M12 6l3 2.2-1.1 3.5H10.1L9 8.2 12 6z" stroke="#0D1117" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M6.5 15.5l2.3-1.8h6.4l2.3 1.8" stroke="#0D1117" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <div class="font-display font-extrabold text-lg text-ink tracking-tight leading-none">Football Connect</div>
                    <div class="font-mono text-xs text-ink-soft tracking-[0.1em] uppercase mt-0.5">Plateforme de scouting</div>
                </div>
            </a>
 
            {{-- Hero text --}}
            <div class="flex-1 flex flex-col justify-center">
                <h1 class="font-display font-extrabold text-[42px] leading-[1.15] text-ink mb-5 tracking-tight">
                    Sois vu.<br>
                    <span class="text-accent">Sois repéré.</span>
                </h1>
                <p class="text-sm text-ink-soft leading-[1.7] max-w-[300px] mb-8">
                    La plateforme qui connecte les footballeurs amateurs aux recruteurs professionnels et aux sélections nationales.
                </p>
 
                {{-- Stats --}}
                <div class="flex gap-3">
                    <div class="bg-card border border-card-border rounded-2xl px-4 py-3 flex-1">
                        <div class="font-display font-extrabold text-2xl text-accent leading-none">5K+</div>
                        <div class="font-mono text-xs text-ink-soft uppercase tracking-[0.06em] mt-1">Joueurs</div>
                    </div>
                    <div class="bg-card border border-card-border rounded-2xl px-4 py-3 flex-1">
                        <div class="font-display font-extrabold text-2xl text-brand-blue leading-none">120+</div>
                        <div class="font-mono text-xs text-ink-soft uppercase tracking-[0.06em] mt-1">Recruteurs</div>
                    </div>
                    <div class="bg-card border border-card-border rounded-2xl px-4 py-3 flex-1">
                        <div class="font-display font-extrabold text-2xl text-brand-orange leading-none">45+</div>
                        <div class="font-mono text-xs text-ink-soft uppercase tracking-[0.06em] mt-1">Pays</div>
                    </div>
                </div>
            </div>
 
            {{-- RGPD notice --}}
            <p class="text-xs text-ink-soft mt-10">Conforme RGPD — Protection des données personnelles et des mineurs.</p>
        </div>
    </div>
 
    {{-- Right form panel --}}
    <div class="flex-1 flex items-center justify-center p-6 md:p-10 bg-bg">
        <div class="bg-card border border-card-border rounded-3xl shadow-[0_4px_24px_rgba(16,36,26,0.06)] p-6 md:p-9 w-full max-w-[440px]">
            @if (session('info'))
                <div class="flash-message bg-[rgba(88,166,255,0.1)] border border-[rgba(88,166,255,0.3)] text-brand-blue rounded-lg px-4 py-3 text-sm mb-5 flex items-center gap-2.5">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" class="shrink-0"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    {{ session('info') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="flash-message bg-[rgba(248,81,73,0.1)] border border-[rgba(248,81,73,0.3)] text-red rounded-lg px-4 py-3 text-sm mb-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" class="shrink-0"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            {{ $error }}
                        </div>
                    @endforeach
                </div>
            @endif
 
            @yield('content')
        </div>
    </div>
 
    {{-- Disparition automatique des messages flash après 5 secondes --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const flashes = document.querySelectorAll('.flash-message');
            if (flashes.length > 0) {
                setTimeout(() => {
                    flashes.forEach(flash => {
                        flash.style.transition = "opacity 0.5s ease";
                        flash.style.opacity = "0";
                        setTimeout(() => flash.remove(), 500);
                    });
                }, 5000);
            }
        });
    </script>
</body>
</html>