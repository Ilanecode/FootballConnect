@extends('layouts.app')

@section('title', ($video->title ?? 'Vidéo') . ' — Football Connect')
@section('page-title', 'Visionnage')

@section('content')

{{-- Retour --}}
<a href="{{ route('player.videos.index') }}"
   class="inline-flex items-center gap-2 text-sm font-mono text-ink-soft hover:text-ink uppercase tracking-[0.05em] transition-colors mb-6">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
        <path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    Retour aux vidéos
</a>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">

    {{-- Colonne principale (lecteur + infos) --}}
    <div class="xl:col-span-2 space-y-4">

        {{-- Lecteur --}}
        <div class="w-full bg-black rounded-xl overflow-hidden" style="aspect-ratio: 16/9;">
            @if($video->video_type === 'youtube' && $video->youtube_url)
                @php
                    preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/', $video->youtube_url, $m);
                    $ytId = $m[1] ?? null;
                @endphp
                @if($ytId)
                    <iframe
                        src="https://www.youtube.com/embed/{{ $ytId }}?rel=0"
                        class="w-full h-full"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                @else
                    <div class="w-full h-full flex items-center justify-center text-ink-soft text-sm">
                        Lien YouTube invalide.
                    </div>
                @endif

            @elseif($video->video_path)
                <video
                    src="{{ asset('storage/'.$video->video_path) }}"
                    controls
                    class="w-full h-full"
                    preload="metadata"
                    @if($video->thumbnail)
                        poster="{{ asset('storage/'.$video->thumbnail) }}"
                    @endif>
                    Votre navigateur ne supporte pas la lecture vidéo.
                </video>

            @else
                <div class="w-full h-full flex flex-col items-center justify-center text-ink-soft gap-3">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" class="opacity-30">
                        <rect x="2" y="5" width="14" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M16 10l6-3v10l-6-3" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                    <p class="text-sm">Aucune vidéo disponible.</p>
                </div>
            @endif
        </div>

        {{-- Titre & Infos --}}
        <div class="px-1">
            <h1 class="text-xl font-bold text-ink mb-1">{{ $video->title }}</h1>
            <div class="flex flex-wrap items-center gap-3 text-sm text-ink-soft mb-4">
                <span class="text-accent font-mono font-semibold">{{ $video->category }}</span>
                <span>·</span>
                <span>{{ $video->views_count }} vue(s)</span>
                <span>·</span>
                <span>{{ $video->created_at ? $video->created_at->format('d/m/Y') : '' }}</span>
                @if($video->is_approved)
                    <span class="inline-flex items-center gap-1 text-green-400 text-xs font-mono">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 inline-block"></span> Approuvée
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 text-yellow-400 text-xs font-mono">
                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse inline-block"></span> En attente de validation
                    </span>
                @endif
            </div>

            {{-- Description --}}
            <div class="border-t border-card-border pt-4">
                @if($video->description)
                    <p class="text-sm text-ink-soft leading-relaxed">{{ $video->description }}</p>
                @else
                    <p class="text-sm text-ink-soft italic">Aucune description.</p>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap gap-3 px-1">
            <a href="{{ route('player.videos.edit', $video->id) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-card-border text-ink text-sm font-medium hover:border-accent hover:text-accent transition-colors no-underline">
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
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-red/30 text-red text-sm font-medium hover:bg-red/10 transition-colors cursor-pointer">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                        <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    Supprimer
                </button>
            </form>
        </div>
    </div>

    {{-- Sidebar : Actions clés --}}
    <div class="bg-card border border-card-border rounded-xl overflow-hidden">
        <div class="px-4 py-3 border-b border-card-border">
            <h3 class="text-base font-semibold text-ink">Actions clés</h3>
        </div>

        <div class="divide-y divide-card-border">
            @if($video->relationLoaded('actions') && $video->actions->isNotEmpty())
                @foreach($video->actions as $action)
                    <div class="flex items-center gap-3 px-4 py-3 hover:bg-sidebar transition-colors">
                        <span class="font-mono text-sm font-bold text-ink-soft w-[45px] shrink-0">
                            {{ $action->formattedTime }}
                        </span>
                        <span class="text-sm text-ink flex-1">
                            {{ $action->label ?? $action->action_type }}
                        </span>
                        <span class="w-2 h-2 rounded-full bg-accent shrink-0"></span>
                    </div>
                @endforeach
            @else
                <div class="px-4 py-8 text-center">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" class="mx-auto mb-3 text-ink-soft opacity-30">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <p class="text-sm text-ink-soft">Aucune action clé définie.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
