@extends('layouts.app')

@section('title', 'Tableau de bord — Football Connect')
@section('page-title', 'Tableau de bord Recruteur')

@section('content')

{{-- Header --}}
<div class="mb-6 flex items-end justify-between flex-wrap gap-4">
    <div>
        <h1 id="welcome-message" class="font-display font-extrabold tracking-tight text-[32px] leading-tight text-ink mb-1 transition-opacity duration-1000">
            Bienvenue, {{ auth()->user()->name }}
        </h1>
        <p class="text-sm text-ink-soft">
            {{ $profile->role_in_club }} @if($profile->club_or_federation) — {{ $profile->club_or_federation }} @endif
        </p>
    </div>
    
    @if(auth()->user()->is_verified)
        <div class="inline-flex items-center gap-2 bg-brand-blue/10 border border-brand-blue/30 text-brand-blue font-mono text-xs font-bold px-3 py-1.5 rounded-md uppercase tracking-[0.05em]">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Compte Vérifié
        </div>
    @else
        <div class="inline-flex items-center gap-2 bg-brand-orange/10 border border-brand-orange/30 text-brand-orange font-mono text-xs font-bold px-3 py-1.5 rounded-md uppercase tracking-[0.05em]">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v4l3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            En attente de vérification
        </div>
    @endif
</div>

@if(!auth()->user()->is_verified)
<div class="bg-brand-orange/10 border border-brand-orange/30 rounded-xl p-4 mb-6 flex items-start gap-3">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="shrink-0 mt-0.5"><circle cx="12" cy="12" r="10" stroke="currentColor" class="text-brand-orange" stroke-width="2"/><path d="M12 8v4M12 16h.01" stroke="currentColor" class="text-brand-orange" stroke-width="2" stroke-linecap="round"/></svg>
    <div>
        <h4 class="text-sm font-bold text-ink mb-1">Votre compte est en cours de vérification</h4>
        <p class="text-sm text-ink-soft leading-[1.5]">Vous avez accès à la recherche et à votre shortlist, mais vous ne pourrez pas envoyer de messages directs aux joueurs tant que votre identité n'est pas confirmée par notre équipe (généralement sous 48h).</p>
    </div>
</div>
@endif

{{-- Quick actions --}}
<div class="flex flex-col sm:flex-row gap-3 mb-6">
    <a href="{{ route('recruiter.search.index') }}" class="flex-1 bg-accent hover:bg-accent-hover text-[#0D1117] no-underline font-mono text-sm font-bold uppercase tracking-[0.05em] px-4 py-3 rounded-lg flex items-center justify-center gap-2 transition-colors">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Rechercher un joueur
    </a>
    <a href="{{ route('recruiter.shortlist.index') }}" class="flex-1 bg-card border border-card-border text-ink hover:border-accent hover:text-accent no-underline font-mono text-sm font-bold uppercase tracking-[0.05em] px-4 py-3 rounded-lg flex items-center justify-center gap-2 transition-colors">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
        Ma Shortlist ({{ $shortlistCount }})
    </a>
</div>

{{-- Main Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-[1fr_300px] gap-6 items-start">
    
    {{-- Left: Stats & New players --}}
    <div>
        <h2 class="font-display text-xl text-ink mb-4 flex items-center justify-between tracking-[0.02em]">Aperçu d'activité</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-card border border-card-border border-l-[3px] border-l-brand-blue rounded-xl px-5 py-5 transition-transform hover:-translate-y-1">
                <div class="font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2 flex items-center gap-1.5">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" stroke="currentColor" class="text-brand-blue" stroke-width="2"/><circle cx="9" cy="7" r="4" stroke="currentColor" class="text-brand-blue" stroke-width="2"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" stroke="currentColor" class="text-brand-blue" stroke-width="2" stroke-linecap="round"/></svg>
                    Profils consultés (30j)
                </div>
                <div class="font-display text-[44px] leading-none text-brand-blue">{{ $viewedProfilesCount }}</div>
            </div>
            
            <div class="bg-card border border-card-border border-l-[3px] border-l-accent rounded-xl px-5 py-5 transition-transform hover:-translate-y-1">
                <div class="font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2 flex items-center gap-1.5">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" stroke="currentColor" class="text-accent" stroke-width="2" stroke-linejoin="round"/></svg>
                    Joueurs en Shortlist
                </div>
                <div class="font-display text-[44px] leading-none text-accent">{{ $shortlistCount }}</div>
            </div>
        </div>

        <div class="mt-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-display text-xl text-ink tracking-[0.02em]">Nouveaux talents Premium</h2>
                <a href="{{ route('recruiter.search.index') }}" class="text-sm font-mono font-bold text-accent hover:text-accent-hover transition-colors uppercase tracking-[0.05em] no-underline">Voir tout →</a>
            </div>
            
            @if($recentPremiumPlayers->isEmpty())
                <div class="bg-card border border-card-border rounded-xl p-8 text-center">
                    <p class="text-ink-soft text-sm">Aucun nouveau talent pour le moment.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($recentPremiumPlayers as $player)
                        <div class="bg-card border border-card-border hover:border-accent hover:-translate-y-[2px] hover:shadow-[0_8px_24px_rgba(0,0,0,0.2)] rounded-xl p-4 transition-all relative overflow-hidden group flex flex-col">
                            <div class="absolute top-0 right-0 w-8 h-8 overflow-hidden pointer-events-none">
                                <div class="absolute top-0 right-0 bg-accent text-[#0D1117] text-xs font-bold py-0.5 px-6 translate-x-[18px] translate-y-[6px] rotate-45 font-mono shadow-[0_0_8px_rgba(57,211,83,0.5)]">PRO</div>
                            </div>
                            
                            <div class="flex items-start gap-3 mb-3">
                                @if($player->avatar)
                                    <img src="{{ asset('storage/'.$player->avatar) }}" alt="{{ $player->user->name }}" class="w-10 h-10 rounded-[8px] bg-bg border border-card-border object-cover shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-[8px] bg-accent-dim border border-accent/30 flex items-center justify-center text-base font-bold text-accent shrink-0 font-mono">
                                        {{ strtoupper(substr($player->user->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <a href="{{ route('player.profile.show', $player->id) }}" class="text-sm font-bold text-ink hover:text-accent mb-0 block transition-colors no-underline">{{ $player->user->name }}</a>
                                    <div class="text-xs text-ink-soft">{{ $player->age }} ans · {{ $player->nationality }}</div>
                                </div>
                            </div>
                            
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                <span class="bg-accent/10 border border-accent/30 text-accent font-bold text-xs px-1.5 py-0.5 rounded font-mono">{{ $player->position_main }}</span>
                                @if($player->position_secondary)
                                    <span class="bg-bg border border-card-border text-ink-soft text-xs px-1.5 py-0.5 rounded font-mono">{{ $player->position_secondary }}</span>
                                @endif
                                <span class="bg-bg border border-card-border text-ink-soft text-xs px-1.5 py-0.5 rounded font-mono">{{ $player->height }}cm</span>
                            </div>

                            <a href="{{ route('player.profile.show', $player->id) }}" class="mt-auto block w-full py-2 rounded-md text-xs font-bold text-center no-underline transition-colors border border-card-border bg-bg text-ink hover:border-accent hover:text-accent uppercase tracking-[0.05em] font-mono">
                                Profil complet
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Right: Profile & Action --}}
    <div>
        <div class="bg-card border border-card-border rounded-xl p-5 mb-6">
            <h3 class="font-display text-lg text-ink mb-4 tracking-[0.02em] flex items-center gap-2.5 after:content-[''] after:flex-1 after:h-[1px] after:bg-card-border">Votre profil</h3>
            
            <div class="space-y-3">
                <div>
                    <div class="text-xs font-mono uppercase tracking-[0.1em] text-ink-soft mb-0.5">Club / Organisation</div>
                    <div class="text-sm font-semibold text-ink">{{ $profile->club_or_federation ?? 'Non spécifié' }}</div>
                </div>
                <div>
                    <div class="text-xs font-mono uppercase tracking-[0.1em] text-ink-soft mb-0.5">Pays</div>
                    <div class="text-sm font-semibold text-ink flex items-center gap-1.5">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 22s-8-4.5-8-11.8A8 8 0 0112 2a8 8 0 018 8.2c0 7.3-8 11.8-8 11.8z" stroke="currentColor" class="text-accent" stroke-width="2"/><circle cx="12" cy="10" r="3" stroke="currentColor" class="text-accent" stroke-width="2"/></svg>
                        {{ $profile->country ?? 'Non spécifié' }}
                    </div>
                </div>
            </div>
            
            <a href="{{ route('recruiter.profile.edit') }}" class="mt-5 block w-full py-2.5 rounded-lg text-sm font-bold text-center no-underline transition-colors border border-card-border bg-bg text-ink hover:border-accent hover:text-accent uppercase tracking-[0.05em] font-mono">
                Modifier l'organisation
            </a>
        </div>

        <!--<div class="bg-gradient-to-br from-[#1C2128] to-[#161B22] border border-card-border rounded-xl p-5 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-brand-blue/10 rounded-full blur-xl group-hover:bg-brand-blue/20 transition-all"></div>
            
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="mb-3 text-brand-blue"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            <h3 class="font-bold text-sm text-ink mb-2">Méthodologie de scouting</h3>
            <p class="text-sm text-ink-soft leading-relaxed mb-4">
                Utilisez les filtres avancés (âge, taille, pied fort) pour trouver les profils exacts dont vous avez besoin. N'oubliez pas d'utiliser la shortlist !
            </p>
            <a href="{{ route('recruiter.search.index') }}" class="text-sm font-bold font-mono text-brand-blue hover:text-[#79b8ff] uppercase tracking-[0.05em] no-underline transition-colors flex items-center gap-1.5">
                Commencer à chercher <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>-->
    </div>
</div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            const welcomeMsg = document.getElementById('welcome-message');
            if (welcomeMsg) {
                welcomeMsg.style.opacity = '0';
                setTimeout(() => {
                    welcomeMsg.style.display = 'none';
                }, 1000);
            }
        }, 5000);
    });
</script>

@endsection
