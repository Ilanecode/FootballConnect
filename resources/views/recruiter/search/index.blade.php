@extends('layouts.app')

@section('title', 'Recherche de joueurs — Football Connect')
@section('page-title', 'Recherche de joueurs')

@section('content')

{{-- Header --}}
<div class="mb-6">
    <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
        <div>
            <h1 class="font-display font-extrabold tracking-tight text-[30px] leading-tight text-ink mb-1">
                Recherche de joueurs
            </h1>
            <p class="text-sm text-ink-soft">Filtrez parmi les joueurs à visibilité premium disponibles.</p>
        </div>

        {{-- Toggle Mode Sélection Nationale --}}
        <a href="{{ route('recruiter.search.index', array_merge(request()->query(), ['mode' => request('mode') === 'national' ? '' : 'national'])) }}"
           id="btn-national-mode"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border font-mono text-xs font-bold uppercase tracking-[0.06em] transition-all
                  {{ request('mode') === 'national'
                     ? 'bg-accent text-[#0D1117] border-accent shadow-[0_4px_14px_rgba(57,211,83,0.3)]'
                     : 'bg-card border-card-border text-ink-soft hover:text-accent hover:border-accent' }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                <line x1="4" y1="22" x2="4" y2="15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            {{ request('mode') === 'national' ? '🏳️ Mode Sélection Nationale — Actif' : 'Mode Sélection Nationale' }}
        </a>
    </div>

    @if(request('mode') === 'national')
        <div class="flash-message bg-accent/10 border border-accent/30 rounded-xl px-4 py-3 flex items-center gap-3 text-sm mb-2">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-accent shrink-0">
                <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                <line x1="4" y1="22" x2="4" y2="15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span class="text-accent font-medium">Mode Sélection Nationale activé — Les filtres Nationalité sont mis en avant pour faciliter la détection de talents éligibles.</span>
        </div>
    @endif
</div>

{{-- Filters Bar --}}
<div class="bg-card border border-card-border rounded-xl p-5 mb-6 shadow-[0_2px_12px_rgba(0,0,0,0.06)]">
    <form action="{{ route('recruiter.search.index') }}" method="GET" id="search-form">
        {{-- Conserver le mode --}}
        @if(request('mode') === 'national')
            <input type="hidden" name="mode" value="national">
        @endif

        {{-- Filtres : Poste + Nationalité --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">

            {{-- Poste --}}
            <div>
                <label class="block text-[10px] font-mono uppercase tracking-[0.08em] text-ink-soft mb-1.5">Poste</label>
                <div class="relative">
                    <select name="position" class="w-full bg-bg border border-card-border rounded-lg pl-3 pr-8 py-2 text-sm text-ink appearance-none focus:outline-none focus:border-accent transition-colors">
                        <option value="">Tous</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos }}" {{ request('position') === $pos ? 'selected' : '' }}>{{ $pos }}</option>
                        @endforeach
                    </select>
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" class="absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-ink-soft"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>

            {{-- Nationalité (liste déroulante, mise en avant en mode national) --}}
            <div class="{{ request('mode') === 'national' ? 'ring-1 ring-accent/50 rounded-lg' : '' }}">
                <label class="block text-[10px] font-mono uppercase tracking-[0.08em] mb-1.5 {{ request('mode') === 'national' ? 'text-accent' : 'text-ink-soft' }}">
                    {{ request('mode') === 'national' ? '🏳️ Nationalité' : 'Nationalité' }}
                </label>
                <div class="relative">
                    <select name="nationality" class="w-full bg-bg border rounded-lg pl-3 pr-8 py-2 text-sm text-ink appearance-none focus:outline-none transition-colors
                                  {{ request('mode') === 'national' ? 'border-accent/50 focus:border-accent' : 'border-card-border focus:border-accent' }}">
                        <option value="">Toutes</option>
                        @foreach($nationalities as $nat)
                            <option value="{{ $nat }}" {{ request('nationality') === $nat ? 'selected' : '' }}>{{ $nat }}</option>
                        @endforeach
                    </select>
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" class="absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-ink-soft"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            @if(request()->hasAny(['position','nationality']))
                <a href="{{ route('recruiter.search.index', request('mode') ? ['mode' => request('mode')] : []) }}"
                   class="text-xs font-mono text-red-400 hover:text-red-300 transition-colors flex items-center gap-1.5">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    Effacer les filtres
                </a>
            @endif

            <div class="ml-auto flex items-center gap-2">
                <button type="submit"
                        class="bg-accent hover:bg-accent-hover text-[#0D1117] font-mono font-bold uppercase tracking-[0.06em] text-sm px-6 py-2 rounded-lg transition-all hover:scale-[1.01] active:scale-[0.99] shadow-[0_4px_14px_rgba(57,211,83,0.2)]">
                    Rechercher
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Results Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 gap-3">
    <div class="flex items-center gap-2">
        <span class="font-display font-bold text-lg text-ink">{{ $videos->total() }} vidéo{{ $videos->total() > 1 ? 's' : '' }}</span>
        @if(request()->hasAny(['position','nationality']))
            <span class="text-xs font-mono text-ink-soft">(filtrées)</span>
        @endif
    </div>
</div>

{{-- Video Grid (YouTube-style) --}}
@if($videos->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 mb-8">
        @foreach($videos as $video)
            @php
                $player = $video->playerProfile;
                $ytId = null;
                if ($video->video_type === 'youtube' && $video->youtube_url) {
                    preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/', $video->youtube_url, $ytMatch);
                    $ytId = $ytMatch[1] ?? null;
                }
                $watchUrl = route('player.videos.watch', $video->id);
                $inList = in_array($player->id, $shortlistedIds ?? []);
            @endphp

            <div class="group bg-card border border-card-border rounded-xl overflow-hidden hover:border-accent/40 transition-all hover:shadow-[0_8px_30px_rgba(0,0,0,0.12)]">

                {{-- Thumbnail --}}
                <a href="{{ $watchUrl }}" class="block relative w-full overflow-hidden bg-[#0f0f0f] no-underline"
                   style="aspect-ratio: 16/9;">

                    @if ($ytId)
                        <img src="https://img.youtube.com/vi/{{ $ytId }}/mqdefault.jpg"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                             alt="{{ e($video->title) }}" loading="lazy">
                    @elseif ($video->thumbnail)
                        <img src="{{ asset('storage/'.$video->thumbnail) }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                             alt="{{ e($video->title) }}" loading="lazy">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-ink-soft">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" class="opacity-30">
                                <rect x="2" y="5" width="14" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/>
                                <path d="M16 10l6-3v10l-6-3" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    @endif

                    {{-- Play button overlay --}}
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                        <div class="w-14 h-14 rounded-full bg-black/60 backdrop-blur-sm flex items-center justify-center shadow-lg">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="white">
                                <path d="M5 3l14 9-14 9V3z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Badge type --}}
                    <div class="absolute bottom-2 right-2">
                        <span class="bg-black/80 text-white text-[10px] font-mono font-bold px-1.5 py-0.5 rounded">
                            {{ $video->video_type === 'youtube' ? 'YouTube' : 'MP4' }}
                        </span>
                    </div>

                    {{-- Badge poste du joueur --}}
                    <div class="absolute top-2 left-2">
                        <span class="bg-accent/90 text-[#0D1117] text-[10px] font-mono font-bold px-2 py-0.5 rounded">
                            {{ $player->position_main ?? 'N/A' }}
                        </span>
                    </div>

                    {{-- Shortlist (heart) --}}
                    <div class="absolute top-2 right-2">
                        <form method="POST" action="{{ route('recruiter.shortlist.toggle') }}" class="m-0">
                            @csrf
                            <input type="hidden" name="player_profile_id" value="{{ $player->id }}">
                            <button type="submit" title="{{ $inList ? 'Retirer de la shortlist' : 'Ajouter à la shortlist' }}"
                                    class="w-8 h-8 rounded-full flex items-center justify-center transition-all backdrop-blur-sm
                                           {{ $inList ? 'bg-accent text-[#0D1117]' : 'bg-black/50 text-white hover:bg-accent hover:text-[#0D1117]' }}">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ $inList ? 'currentColor' : 'none' }}">
                                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </a>

                {{-- Video Info --}}
                <div class="p-3">
                    <div class="flex gap-3">
                        {{-- Avatar joueur --}}
                        <a href="{{ route('player.profile.show', $player->id) }}" class="shrink-0">
                            @if($player->avatar)
                                <img src="{{ asset('storage/'.$player->avatar) }}" alt="{{ $player->user->name }}"
                                     class="w-9 h-9 rounded-full object-cover border border-card-border">
                            @else
                                <div class="w-9 h-9 rounded-full bg-accent/20 border border-accent/30 flex items-center justify-center text-xs font-bold text-accent font-mono">
                                    {{ strtoupper(substr($player->user->name, 0, 1)) }}
                                </div>
                            @endif
                        </a>

                        <div class="flex-1 min-w-0">
                            {{-- Titre vidéo --}}
                            <a href="{{ $watchUrl }}" class="no-underline">
                                <p class="text-sm font-semibold text-ink leading-snug mb-0.5 group-hover:text-accent transition-colors"
                                   style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ $video->title }}
                                </p>
                            </a>

                            {{-- Nom du joueur --}}
                            <a href="{{ route('player.profile.show', $player->id) }}" class="no-underline">
                                <p class="text-xs text-ink-soft hover:text-accent transition-colors flex items-center gap-1">
                                    {{ $player->user->name }}
                                    @if($player->isCurrentlyPremium())
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" class="text-accent shrink-0">
                                            <path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                                            <path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @endif
                                </p>
                            </a>

                            {{-- Meta --}}
                            <div class="flex items-center gap-2 mt-0.5 text-[11px] text-ink-soft font-mono">
                                @if($player->nationality)
                                    <span class="flex items-center gap-0.5">
                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><line x1="4" y1="22" x2="4" y2="15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                        {{ $player->nationality }}
                                    </span>
                                @endif
                                @if($video->category)
                                    <span>· {{ $video->category }}</span>
                                @endif
                                <span>· {{ $video->views_count ?? 0 }} vue{{ ($video->views_count ?? 0) > 1 ? 's' : '' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-card border border-card-border rounded-xl p-12 text-center mb-8">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" class="mx-auto mb-4 text-ink-soft/40">
            <rect x="2" y="5" width="14" height="14" rx="2" stroke="currentColor" stroke-width="2"/>
            <path d="M16 10l6-3v10l-6-3" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
        </svg>
        <div class="text-base font-bold text-ink mb-2">Aucune vidéo trouvée</div>
        <p class="text-sm text-ink-soft">Modifiez vos critères ou désactivez certains filtres.</p>
        @if(request()->hasAny(['position','nationality']))
            <a href="{{ route('recruiter.search.index') }}" class="inline-block mt-4 text-xs font-mono text-accent hover:underline">Effacer tous les filtres</a>
        @endif
    </div>
@endif

{{-- Pagination --}}
<div class="mb-12 flex justify-center">
    {{ $videos->links('pagination::tailwind') }}
</div>

@endsection