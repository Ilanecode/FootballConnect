<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Football Connect') — Football Connect</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--color-bg); }
        ::-webkit-scrollbar-thumb { background: var(--color-card-border); border-radius: 4px; }
    </style>
</head>
<body class="font-sans bg-bg text-ink min-h-screen flex m-0 p-0 overflow-x-hidden">
<div class="flex min-h-screen w-full">

    {{-- Overlay mobile (visible seulement quand le menu est ouvert) --}}
    <div id="sidebar-overlay" onclick="toggleSidebar()"
         class="hidden fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

    {{-- ===== SIDEBAR ===== --}}
    <aside id="sidebar"
           class="w-[260px] min-h-screen bg-[#0A2A4F] border-r border-white/10 flex flex-col fixed inset-y-0 left-0 z-50
                  -translate-x-full transition-transform duration-300 ease-in-out
                  lg:translate-x-0">
        <div class="px-6 py-6 pb-5 border-b border-white/10 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 no-underline">
                <img src="{{ asset('images/logo2.png') }}" alt="FootballConnect"
                     style="height:56px; width:auto; max-width:200px;"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div style="display:none; align-items:center; gap:8px;">
                    <div class="w-[34px] h-[34px] bg-accent rounded-[7px] flex items-center justify-center shrink-0">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="9" stroke="#0D1117" stroke-width="2"/>
                            <path d="M12 6l3 2.2-1.1 3.5H10.1L9 8.2 12 6z" stroke="#0D1117" stroke-width="1.5" stroke-linejoin="round"/>
                            <path d="M6.5 15.5l2.3-1.8h6.4l2.3 1.8" stroke="#0D1117" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-display font-extrabold text-lg tracking-tight text-white leading-none">Football Connect</div>
                        <div class="font-mono text-[10px] text-white/50 tracking-[0.1em] uppercase mt-0.5">Portail de scouting</div>
                    </div>
                </div>
            </a>
            {{-- Bouton fermer, mobile uniquement --}}
            <button onclick="toggleSidebar()" class="lg:hidden text-white/60 hover:text-white p-1">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <nav class="flex-1 py-2 overflow-y-auto">
            @auth
                @php
                    $unreadMessagesCount = 0;
                    if (auth()->user()->isPlayer() || auth()->user()->isRecruiter()) {
                        $unreadMessagesCount = \App\Models\Message::whereHas('conversation', function ($q) {
                            $q->where('player_id', auth()->id())->orWhere('recruiter_id', auth()->id());
                        })->where('sender_id', '!=', auth()->id())->where('is_read', false)->count();
                    }
                @endphp
                @if (auth()->user()->isPlayer())
                    <div class="font-mono text-xs uppercase tracking-[0.12em] text-white/40 px-6 pt-5 pb-2.5 font-semibold">Joueur</div>

                    <a href="{{ route('player.dashboard') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('player.dashboard') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('player.dashboard')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/></svg>
                        Tableau de bord
                    </a>
                    <a href="{{ route('player.profile.edit') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('player.profile.edit') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('player.profile.edit')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.8"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        Mon CV sportif
                    </a>
                    <a href="{{ route('player.videos.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('player.videos.*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('player.videos.*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><rect x="2" y="5" width="14" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M16 10l6-3v10l-6-3" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        Mes vidéos
                    </a>
                    <a href="{{ route('player.photos.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('player.photos.*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('player.photos.*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><circle cx="8.5" cy="10.5" r="1.5" stroke="currentColor" stroke-width="1.5"/><path d="M3 17l5-5 4 4 3-3 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Mes photos
                    </a>
                    <a href="{{ route('messages.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('messages.*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('messages.*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        Messagerie
                        @if($unreadMessagesCount > 0)
                            <span class="ml-auto bg-accent text-[#0D1117] text-xs font-bold font-mono rounded-full px-2 py-0.5 leading-none">{{ $unreadMessagesCount }}</span>
                        @endif
                    </a>

                    <div class="font-mono text-xs uppercase tracking-[0.12em] text-white/40 px-6 pt-5 pb-2.5 mt-2 font-semibold">Premium</div>
                    <a href="{{ route('premium.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('premium.*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('premium.*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        Visibilité Premium
                    </a>

                @elseif (auth()->user()->isRecruiter())
                    <div class="font-mono text-xs uppercase tracking-[0.12em] text-white/40 px-6 pt-5 pb-2.5 font-semibold">Recruteur</div>

                    <a href="{{ route('recruiter.dashboard') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('recruiter.dashboard') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('recruiter.dashboard')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/></svg>
                        Tableau de bord
                    </a>
                    <a href="{{ route('recruiter.profile.edit') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('recruiter.profile.edit') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('recruiter.profile.edit')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><rect x="2" y="7" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" stroke="currentColor" stroke-width="1.8"/></svg>
                        Mon organisation
                    </a>
                    <a href="{{ route('recruiter.search.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('recruiter.search.*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('recruiter.search.*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/><path d="M21 21l-4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        Recherche joueurs
                    </a>
                    <a href="{{ route('recruiter.shortlist.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('recruiter.shortlist.*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('recruiter.shortlist.*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        Ma shortlist
                    </a>
                    <a href="{{ route('messages.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('messages.*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('messages.*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        Messagerie
                        @if($unreadMessagesCount > 0)
                            <span class="ml-auto bg-accent text-[#0D1117] text-xs font-bold font-mono rounded-full px-2 py-0.5 leading-none">{{ $unreadMessagesCount }}</span>
                        @endif
                    </a>

                @elseif (auth()->user()->isAdmin())
                    <div class="font-mono text-xs uppercase tracking-[0.12em] text-white/40 px-6 pt-5 pb-2.5 font-semibold">Administration</div>

                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('admin.dashboard') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('admin.dashboard')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/></svg>
                        Tableau de bord
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('admin.users.*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('admin.users.*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="1.8"/><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="1.8"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        Utilisateurs
                    </a>
                    <a href="{{ route('admin.moderation.recruiters') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('admin.moderation.recruiters*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('admin.moderation.recruiters*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        Recruteurs à valider
                    </a>
                    <a href="{{ route('admin.moderation.videos') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('admin.moderation.videos*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('admin.moderation.videos*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><rect x="2" y="5" width="14" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M16 10l6-3v10l-6-3" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        Vidéos à modérer
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('admin.reports.*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('admin.reports.*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><line x1="12" y1="9" x2="12" y2="13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><line x1="12" y1="17" x2="12.01" y2="17" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                        Signalements
                    </a>
                    <!--<a href="{{ route('messages.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('messages.*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('messages.*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        Messagerie
                    </a>-->
                    <a href="{{ route('admin.settings') }}" class="group flex items-center gap-3 px-6 py-3 text-sm font-medium transition-colors relative {{ request()->routeIs('admin.settings*') ? 'text-white bg-white/10' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if(request()->routeIs('admin.settings*')) <div class="absolute left-0 top-1 bottom-1 w-[3px] bg-accent rounded-r-sm"></div> @endif
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Paramètres
                    </a>
                @endif
            @endauth

            <!--<div class="mt-4 px-6 py-3.5 border-t border-white/10">
                <a href="#" class="group flex items-center gap-3 py-2 text-sm font-medium text-white/70 hover:text-white transition-colors">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="shrink-0"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.8"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    Support
                </a>
            </div>-->
        </nav>

        @auth
            @if (auth()->user()->isPlayer())
                @php $playerProfile = auth()->user()->playerProfile; @endphp
                @if ($playerProfile && !$playerProfile->isCurrentlyPremium())
                <div class="px-4 pb-3">
                    <a href="{{ route('premium.index') }}" class="block w-full p-3 bg-accent hover:bg-accent-hover text-[#0D1117] text-xs font-bold text-center rounded-lg uppercase tracking-[0.08em] font-mono transition-colors">
                        + Passer en Premium
                    </a>
                </div>
                @endif
            @endif

            <div class="flex items-center gap-3 px-6 py-4 border-t border-white/10 mt-auto">
                @php
                    $avatar = null;
                    if (auth()->user()->isPlayer() && auth()->user()->playerProfile && auth()->user()->playerProfile->avatar) {
                        $avatar = auth()->user()->playerProfile->avatar;
                    }
                @endphp
                @if($avatar)
                    <img src="{{ asset('storage/'.$avatar) }}" alt="Avatar" class="w-9 h-9 rounded-full border border-accent/30 object-cover shrink-0">
                @else
                    <div class="w-9 h-9 rounded-full bg-accent-dim border border-accent/30 flex items-center justify-center text-sm font-bold text-accent shrink-0 font-mono">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                    <form method="POST" action="{{ route('auth.logout') }}">
                        @csrf
                        <button type="submit" class="bg-transparent border-none p-0 text-xs text-white/50 hover:text-white cursor-pointer font-sans text-left transition-colors">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </aside>

    {{-- ===== MAIN ===== --}}
    <div class="flex-1 flex flex-col min-h-screen w-full lg:ml-[260px]">

        {{-- Topbar --}}
        <header class="h-[64px] bg-sidebar border-b border-card-border flex items-center justify-between px-4 sm:px-8 sticky top-0 z-30">
            {{-- Bouton hamburger, mobile/tablette uniquement --}}
            <button onclick="toggleSidebar()" class="lg:hidden w-10 h-10 rounded-lg bg-card border border-card-border flex items-center justify-center text-ink-soft hover:text-ink shrink-0 mr-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>

            @if(auth()->check() && !auth()->user()->isPlayer() && !auth()->user()->isAdmin())
            <div class="hidden sm:flex items-center gap-2 bg-card border border-card-border rounded-lg px-4 py-2 flex-1 max-w-[440px]">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" class="shrink-0"><circle cx="11" cy="11" r="7" stroke="currentColor" class="text-ink-soft" stroke-width="2"/><path d="M21 21l-4-4" stroke="currentColor" class="text-ink-soft" stroke-width="2" stroke-linecap="round"/></svg>
                <input type="text" placeholder="Rechercher joueurs, clubs, régions..." class="bg-transparent border-none outline-none text-sm text-ink w-full placeholder:text-ink-soft">
            </div>
            @else
            <div class="flex-1"></div>
            @endif

            <div class="flex items-center gap-2 sm:gap-3">
                {{-- Filtres rapides --}}
                @if(auth()->check() && auth()->user()->isRecruiter())
                <a href="{{ route('recruiter.search.index') }}" class="hidden sm:flex items-center gap-1.5 bg-card hover:border-accent border border-card-border rounded-lg px-4 py-2 text-xs text-ink-soft hover:text-accent font-mono transition-colors">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><line x1="4" y1="6" x2="20" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="8" y1="12" x2="16" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><line x1="11" y1="18" x2="13" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    Filtres
                </a>
                @endif

                {{-- Notif bell --}}
                @auth
                    @php
                        $unreadNotificationsCount = auth()->user()->unreadNotifications->count();
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="relative w-10 h-10 rounded-lg bg-card border border-card-border hover:border-accent flex items-center justify-center cursor-pointer transition-colors text-ink-soft hover:text-accent shrink-0">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @if($unreadNotificationsCount > 0)
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full border-[1.5px] border-bg flex items-center justify-center text-[10px] font-bold text-white leading-none" style="background-color: #ef4444;">
                                {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                            </span>
                        @endif
                    </a>
                @endauth

                {{-- User avatar --}}
                @auth
                @php
                    $avatarTop = null;
                    if (auth()->user()->isPlayer() && auth()->user()->playerProfile && auth()->user()->playerProfile->avatar) {
                        $avatarTop = auth()->user()->playerProfile->avatar;
                    }
                @endphp
                <div class="relative shrink-0 ml-1">
                    @if($avatarTop)
                        <img src="{{ asset('storage/'.$avatarTop) }}" alt="Avatar" class="w-9 h-9 rounded-full border border-accent/30 object-cover cursor-pointer">
                    @else
                        <div class="w-9 h-9 rounded-full bg-accent-dim border border-accent/30 flex items-center justify-center text-sm font-bold text-accent cursor-pointer font-mono">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    {{-- Point vert "Connecté" --}}
                    <div class="absolute w-2.5 h-2.5 bg-accent border-[1.5px] border-card rounded-full right-0 bottom-0 shadow-[0_0_5px_rgba(57,211,83,0.8)]"></div>
                </div>
                @endauth
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('success'))
                <div class="flash-message bg-[rgba(57,211,83,0.1)] border border-[rgba(57,211,83,0.3)] text-accent rounded-lg px-4 py-3 text-sm mb-5 flex items-center gap-2.5">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="shrink-0"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('info'))
                <div class="flash-message bg-[rgba(88,166,255,0.1)] border border-[rgba(88,166,255,0.3)] text-brand-blue rounded-lg px-4 py-3 text-sm mb-5 flex items-center gap-2.5">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="shrink-0"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    {{ session('info') }}
                </div>
            @endif
            @if (session('error'))
                <div class="flash-message bg-[rgba(248,81,73,0.1)] border border-[rgba(248,81,73,0.3)] text-red rounded-lg px-4 py-3 text-sm mb-5 flex items-center gap-2.5">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="shrink-0"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="flash-message bg-[rgba(248,81,73,0.1)] border border-[rgba(248,81,73,0.3)] text-red rounded-lg px-4 py-3 text-sm mb-5">
                    <ul class="list-none m-0 p-0 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="flex items-center gap-2">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="shrink-0"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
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

    // Toggle du sidebar mobile/tablette
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // Ferme le sidebar automatiquement si on repasse en desktop (≥1024px)
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            document.getElementById('sidebar').classList.remove('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.add('hidden');
        }
    });
</script>

{{-- Slot pour les scripts injectés depuis les vues enfants --}}
@stack('scripts')
</body>
</html>