@extends('layouts.app')

@section('title', 'Modifier la vidéo — Football Connect')
@section('page-title', 'Modifier la vidéo')

@section('content')

<div class="max-w-2xl">
    <div class="bg-card border border-card-border rounded-xl p-6">
        <h2 class="font-display text-2xl text-ink mb-5 tracking-[0.02em] flex items-center gap-2.5 after:content-[''] after:flex-1 after:h-[1px] after:bg-card-border">
            Modifier "{{ $video->title }}"
        </h2>

        {{-- Erreurs --}}

        <form method="POST" action="{{ route('player.videos.update', $video->id) }}" class="space-y-5">
            @csrf @method('PUT')

            {{-- Titre --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Titre *</label>
                <input type="text" name="title" value="{{ old('title', $video->title) }}" required maxlength="150"
                       class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors">
            </div>

            {{-- Description --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Description</label>
                <textarea name="description" rows="3" maxlength="500"
                          class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors resize-none">{{ old('description', $video->description) }}</textarea>
            </div>

            {{-- Catégorie --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Catégorie *</label>
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                    @foreach (['Match', 'Entrainement', 'Compilation', 'But', 'Passe décisive', 'Défense', 'Autre'] as $cat)
                        <label class="cursor-pointer">
                            <input type="radio" name="category" value="{{ $cat }}"
                                   class="sr-only peer"
                                   {{ old('category', $video->category) === $cat ? 'checked' : '' }}>
                            <div class="text-center py-2 px-1 rounded-lg border border-card-border text-xs font-mono font-semibold text-ink-soft
                                        peer-checked:border-accent peer-checked:text-accent peer-checked:bg-accent/10
                                        hover:border-accent/50 hover:text-ink transition-all cursor-pointer">
                                {{ $cat }}
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Note info --}}
            <div class="bg-brand-blue/10 border border-brand-blue/30 rounded-lg px-4 py-3 text-sm text-brand-blue flex items-start gap-2">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" class="shrink-0 mt-0.5"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Le fichier vidéo ne peut pas être remplacé. Supprimez et recréez la vidéo si besoin.
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-2">
                <a href="{{ route('player.videos.index') }}"
                   class="flex-1 text-center py-3 rounded-lg border border-card-border text-ink text-sm font-semibold hover:border-accent hover:text-accent transition-colors no-underline font-mono">
                    Annuler
                </a>
                <button type="submit"
                        class="flex-1 py-3 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold rounded-lg border-none cursor-pointer uppercase tracking-[0.05em] font-mono transition-colors">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
