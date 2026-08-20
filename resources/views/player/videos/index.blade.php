@extends('layouts.app')

@section('title', 'Mes vidéos — Football Connect')
@section('page-title', 'Mes vidéos')

@section('content')

{{-- Header --}}
<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="font-display font-extrabold tracking-tight text-[28px] leading-tight text-ink mb-1">Mes Vidéos</h1>
        <p class="text-sm text-ink-soft">
            @if(auth()->user()->playerProfile->isCurrentlyPremium())
                {{ $videos->count() }} vidéo(s) · illimité (Premium)
            @else
                {{ $videos->count() }} / 5 vidéos utilisées
            @endif
        </p>
    </div>
    <a href="{{ route('player.videos.create') }}"
       class="inline-flex items-center gap-2 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold px-4 py-2.5 rounded-lg uppercase tracking-[0.06em] font-mono transition-colors">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
        Ajouter une vidéo
    </a>
</div>



@if ($videos->isEmpty())
    {{-- État vide --}}
    <div class="bg-card border border-dashed border-card-border rounded-xl p-12 text-center">
        <div class="w-16 h-16 rounded-2xl bg-bg border border-card-border flex items-center justify-center mx-auto mb-4">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-ink-soft opacity-60">
                <rect x="2" y="5" width="14" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/>
                <path d="M16 10l6-3v10l-6-3" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            </svg>
        </div>
        <h3 class="text-lg font-bold text-ink mb-2">Aucune vidéo pour l'instant</h3>
        <p class="text-sm text-ink-soft mb-6 max-w-sm mx-auto">Une vidéo d'exploits (match, entraînement, buts) augmente fortement vos chances d'être repéré par un recruteur.</p>
        <a href="{{ route('player.videos.create') }}"
           class="inline-flex items-center gap-2 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold px-6 py-3 rounded-lg no-underline uppercase font-mono tracking-[0.05em] transition-colors">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            Ajouter ma première vidéo
        </a>
    </div>
@else
    {{-- Grille style YouTube --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach ($videos as $video)
            @php
                $ytId = null;
                if ($video->video_type === 'youtube' && $video->youtube_url) {
                    preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/', $video->youtube_url, $ytMatch);
                    $ytId = $ytMatch[1] ?? null;
                }
                $watchUrl = route('player.videos.watch', $video->id);
            @endphp

            <div class="group">

                {{-- Miniature cliquable --}}
                <a href="{{ $watchUrl }}" class="block relative w-full rounded-xl overflow-hidden bg-[#0f0f0f] no-underline mb-3"
                   style="aspect-ratio: 16/9;">

                    @if ($ytId)
                        <img src="https://img.youtube.com/vi/{{ $ytId }}/mqdefault.jpg"
                             class="w-full h-full object-cover group-hover:opacity-90 transition-opacity"
                             alt="{{ e($video->title) }}"
                             loading="lazy">
                        {{-- Bouton play YouTube --}}
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-black/50 group-hover:bg-red-600 flex items-center justify-center transition-colors duration-200">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="white">
                                    <path d="M5 3l14 9-14 9V3z"/>
                                </svg>
                            </div>
                        </div>

                    @elseif ($video->thumbnail)
                        <img src="{{ asset('storage/'.$video->thumbnail) }}"
                             class="w-full h-full object-cover group-hover:opacity-90 transition-opacity"
                             alt="{{ e($video->title) }}"
                             loading="lazy">
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <div class="w-12 h-12 rounded-full bg-black/60 flex items-center justify-center">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="white">
                                    <path d="M5 3l14 9-14 9V3z"/>
                                </svg>
                            </div>
                        </div>

                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-ink-soft">
                            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" class="opacity-30">
                                <rect x="2" y="5" width="14" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/>
                                <path d="M16 10l6-3v10l-6-3" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <div class="w-12 h-12 rounded-full bg-black/60 flex items-center justify-center">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="white">
                                        <path d="M5 3l14 9-14 9V3z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Badge statut --}}
                    <div class="absolute top-2 left-2">
                        @if ($video->is_approved)
                            <span class="inline-flex items-center gap-1 bg-black/70 text-green-400 text-xs font-mono font-bold px-2 py-0.5 rounded">
                                ✓ Approuvée
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-black/70 text-yellow-400 text-xs font-mono font-bold px-2 py-0.5 rounded">
                                ⏳ En attente
                            </span>
                        @endif
                    </div>

                    {{-- Badge type --}}
                    <div class="absolute bottom-2 right-2">
                        <span class="bg-black/80 text-white text-xs font-mono font-bold px-1.5 py-0.5 rounded">
                            {{ $video->video_type === 'youtube' ? 'YouTube' : 'MP4' }}
                        </span>
                    </div>
                </a>

                {{-- Infos sous la miniature (style YouTube) --}}
                <div class="flex gap-3 px-1">
                    {{-- Avatar canal --}}
                    <div class="w-9 h-9 rounded-full bg-accent/20 border border-accent/30 flex items-center justify-center shrink-0 mt-0.5">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-accent">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0">
                        {{-- Titre --}}
                        <a href="{{ $watchUrl }}" class="no-underline">
                            <p class="text-sm font-semibold text-ink leading-snug mb-1 group-hover:text-accent transition-colors"
                               style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $video->title }}
                            </p>
                        </a>
                        {{-- Meta --}}
                        <p class="text-sm text-ink-soft">{{ $video->category }}</p>
                        <p class="text-sm text-ink-soft">
                            {{ $video->views_count }} vue(s)
                            @if($video->created_at)
                                · {{ $video->created_at->diffForHumans() }}
                            @endif
                        </p>
                    </div>

                    {{-- Menu 3 points --}}
                    <div class="relative shrink-0">
                        <button type="button"
                                onclick="event.stopPropagation(); toggleVideoMenu({{ $video->id }})"
                                class="w-8 h-8 rounded-full hover:bg-card-border flex items-center justify-center transition-colors opacity-0 group-hover:opacity-100">
                            <svg width="4" height="18" viewBox="0 0 4 18" fill="currentColor" class="text-ink-soft">
                                <circle cx="2" cy="2" r="2"/><circle cx="2" cy="9" r="2"/><circle cx="2" cy="16" r="2"/>
                            </svg>
                        </button>

                        <div id="video-menu-{{ $video->id }}"
                             class="hidden absolute right-0 top-9 z-10 bg-card border border-card-border rounded-xl shadow-xl min-w-[150px] py-1 text-sm">
                            <a href="{{ route('player.videos.edit', $video->id) }}"
                               class="flex items-center gap-2 px-4 py-2.5 text-ink hover:bg-sidebar transition-colors no-underline">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                Modifier
                            </a>
                            <form method="POST" action="{{ route('player.videos.destroy', $video->id) }}"
                                  onsubmit="return confirm('Supprimer cette vidéo définitivement ?');">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="w-full flex items-center gap-2 px-4 py-2.5 text-red hover:bg-sidebar transition-colors cursor-pointer text-left">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                        <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

@push('scripts')
<script>
function toggleVideoMenu(id) {
    document.querySelectorAll('[id^="video-menu-"]').forEach(function(m) {
        if (m.id !== 'video-menu-' + id) m.classList.add('hidden');
    });
    document.getElementById('video-menu-' + id).classList.toggle('hidden');
}

document.addEventListener('click', function() {
    document.querySelectorAll('[id^="video-menu-"]').forEach(function(m) {
        m.classList.add('hidden');
    });
});
</script>
@endpush

@endsection