@extends('layouts.app')

@section('title', 'Ajouter une vidéo — Football Connect')
@section('page-title', 'Ajouter une vidéo')

@section('content')

<div class="max-w-2xl">
    {{-- Quota bar --}}
    @php
        $profile = auth()->user()->playerProfile;
        $count = $profile->videos()->count();
        $max = $profile->is_premium ? 20 : 5;
        $pct = min(100, round($count / $max * 100));
    @endphp
    <div class="bg-card border border-card-border rounded-xl p-4 mb-6 flex items-center gap-4">
        <div class="flex-1">
            <div class="flex justify-between text-xs font-mono text-ink-soft mb-1.5 uppercase tracking-[0.08em]">
                <span>Vidéos utilisées</span>
                <span class="{{ $count >= $max ? 'text-red' : 'text-accent' }}">{{ $count }} / {{ $max }}</span>
            </div>
            <div class="h-1.5 bg-bg rounded-full overflow-hidden">
                <div class="h-full rounded-full transition-all {{ $count >= $max ? 'bg-red' : 'bg-accent' }}"
                     style="width: {{ $pct }}%"></div>
            </div>
        </div>
        @if(!$profile->is_premium)
            <a href="{{ route('premium.index') }}"
               class="shrink-0 flex items-center gap-1.5 text-xs font-mono font-bold text-accent hover:text-accent-hover transition-colors no-underline">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                Premium (20 vidéos) →
            </a>
        @endif
    </div>

    {{-- Erreurs --}}


    <div class="bg-card border border-card-border rounded-xl p-6">
        <h2 class="font-display text-2xl text-ink mb-5 tracking-[0.02em] flex items-center gap-2.5 after:content-[''] after:flex-1 after:h-[1px] after:bg-card-border">
            Nouvelle vidéo
        </h2>

        <form method="POST" action="{{ route('player.videos.store') }}" enctype="multipart/form-data" class="space-y-5" id="video-form">
            @csrf

            {{-- Titre --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Titre *</label>
                <input type="text" name="title" value="{{ old('title') }}" required maxlength="150"
                       placeholder="Ex: But du coude contre l'Espoir FC – Octobre 2025"
                       class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft/50">
            </div>

            {{-- Description --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Description (optionnel)</label>
                <textarea name="description" rows="3" maxlength="500"
                          placeholder="Décrivez le contexte : compétition, adversaire, votre rôle..."
                          class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors resize-none placeholder:text-ink-soft/50">{{ old('description') }}</textarea>
            </div>

            {{-- Catégorie --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Catégorie *</label>
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                    @foreach (['Match', 'Entrainement', 'Compilation', 'But', 'Passe décisive', 'Défense', 'Autre'] as $cat)
                        <label class="cursor-pointer">
                            <input type="radio" name="category" value="{{ $cat }}"
                                   class="sr-only peer" {{ old('category', 'Match') === $cat ? 'checked' : '' }}>
                            <div class="text-center py-2 px-1 rounded-lg border border-card-border text-xs font-mono font-semibold text-ink-soft
                                        peer-checked:border-accent peer-checked:text-accent peer-checked:bg-accent/10
                                        hover:border-accent/50 hover:text-ink transition-all cursor-pointer">
                                {{ $cat }}
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Type de vidéo --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-3">Source *</label>
                <div class="flex gap-3 mb-4">
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="video_type" value="upload" id="type-upload"
                               class="sr-only peer" {{ old('video_type', 'upload') === 'upload' ? 'checked' : '' }}
                               onchange="toggleVideoType('upload')">
                        <div class="flex items-center justify-center gap-2 py-3 rounded-xl border border-card-border
                                    peer-checked:border-accent peer-checked:bg-accent/10 peer-checked:text-accent
                                    text-ink-soft text-sm font-semibold hover:border-accent/50 transition-all">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Fichier vidéo
                        </div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="video_type" value="youtube" id="type-youtube"
                               class="sr-only peer" {{ old('video_type') === 'youtube' ? 'checked' : '' }}
                               onchange="toggleVideoType('youtube')">
                        <div class="flex items-center justify-center gap-2 py-3 rounded-xl border border-card-border
                                    peer-checked:border-red-500 peer-checked:bg-red-500/10 peer-checked:text-red-400
                                    text-ink-soft text-sm font-semibold hover:border-red-500/50 transition-all">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            Lien YouTube
                        </div>
                    </label>
                </div>

                {{-- Zone upload --}}
                <div id="field-upload">
                    <div id="drop-zone"
                         class="border-2 border-dashed border-card-border hover:border-accent rounded-xl p-8 text-center cursor-pointer transition-all"
                         onclick="document.getElementById('video-file-input').click()"
                         ondragover="event.preventDefault(); this.classList.add('border-accent', 'bg-accent/5')"
                         ondragleave="this.classList.remove('border-accent', 'bg-accent/5')"
                         ondrop="handleDrop(event)">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" class="mx-auto mb-3 text-ink-soft opacity-50">
                            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <p class="text-sm font-semibold text-ink mb-1">Glissez votre vidéo ici</p>
                        <p class="text-sm text-ink-soft mb-3">ou cliquez pour choisir un fichier</p>
                        <p class="text-xs font-mono text-ink-soft/60">MP4, MOV, AVI, WEBM — 200 Mo max</p>
                        <input type="file" id="video-file-input" name="video_file"
                               accept="video/mp4,video/quicktime,video/x-msvideo,video/webm"
                               class="hidden" onchange="showFileName(this)">
                    </div>
                    <div id="file-name-display" class="hidden mt-2 flex items-center gap-2 bg-accent/10 border border-accent/30 text-accent text-sm font-mono px-3 py-2 rounded-lg">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span id="file-name-text"></span>
                    </div>
                </div>

                {{-- Champ YouTube --}}
                <div id="field-youtube" class="hidden">
                    <input type="url" name="youtube_url" value="{{ old('youtube_url') }}"
                           placeholder="https://www.youtube.com/watch?v=..."
                           class="w-full bg-bg border border-card-border focus:border-red-500 rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft/50">
                    <p class="text-xs text-ink-soft mt-1.5">Collez l'URL complète de votre vidéo YouTube ou YouTube Shorts.</p>
                </div>
            </div>

            {{-- Miniature personnalisée --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Miniature personnalisée (optionnel)</label>
                <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-sm text-ink-soft file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-card-border file:text-sm file:font-mono file:font-semibold file:text-ink-soft file:bg-bg file:cursor-pointer hover:file:border-accent hover:file:text-accent file:transition-colors">
                <p class="text-xs text-ink-soft mt-1.5">JPG, PNG, WEBP — 2 Mo max. Si absente, la miniature YouTube sera utilisée automatiquement.</p>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-2">
                <a href="{{ route('player.videos.index') }}"
                   class="flex-1 text-center py-3 rounded-lg border border-card-border text-ink text-sm font-semibold hover:border-accent hover:text-accent transition-colors no-underline font-mono">
                    Annuler
                </a>
                <button type="submit"
                        class="flex-1 py-3 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold rounded-lg border-none cursor-pointer uppercase tracking-[0.05em] font-mono transition-colors">
                    Soumettre la vidéo
                </button>
            </div>
            <p class="text-xs text-ink-soft text-center flex items-center justify-center gap-1.5">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 6v6l4 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Votre vidéo sera visible après validation par notre équipe (généralement sous 24h).
            </p>
        </form>
    </div>
</div>

<script>
function toggleVideoType(type) {
    const uploadDiv = document.getElementById('field-upload');
    const youtubeDiv = document.getElementById('field-youtube');
    if (type === 'upload') {
        uploadDiv.classList.remove('hidden');
        youtubeDiv.classList.add('hidden');
    } else {
        uploadDiv.classList.add('hidden');
        youtubeDiv.classList.remove('hidden');
    }
}

function showFileName(input) {
    const display = document.getElementById('file-name-display');
    const nameText = document.getElementById('file-name-text');
    if (input.files && input.files[0]) {
        nameText.textContent = input.files[0].name;
        display.classList.remove('hidden');
        display.classList.add('flex');
    }
}

function handleDrop(event) {
    event.preventDefault();
    const dz = document.getElementById('drop-zone');
    dz.classList.remove('border-accent', 'bg-accent/5');
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        const input = document.getElementById('video-file-input');
        input.files = files;
        showFileName(input);
    }
}

// Init selon old() value
document.addEventListener('DOMContentLoaded', function() {
    const checked = document.querySelector('input[name="video_type"]:checked');
    if (checked) toggleVideoType(checked.value);
});
</script>

@endsection
