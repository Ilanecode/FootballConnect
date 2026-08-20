@extends('layouts.app')

@section('title', 'Mes photos — Football Connect')
@section('page-title', 'Mes photos')

@section('content')

{{-- Header --}}
<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="font-display font-extrabold tracking-tight text-[28px] leading-tight text-ink mb-1">Mes Photos</h1>
        <p class="text-sm text-ink-soft">
            {{ $photos->count() }} / {{ auth()->user()->playerProfile->isCurrentlyPremium() ? 30 : 10 }} photos utilisées
        </p>
    </div>
</div>



<div class="grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-6 items-start">

    {{-- Formulaire Upload --}}
    <div class="bg-card border border-card-border rounded-xl p-6 lg:sticky lg:top-[80px]">
        <h2 class="font-display text-lg font-semibold text-ink mb-5">Ajouter des photos</h2>

        <form method="POST" action="{{ route('player.photos.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Fichiers (10 max)</label>
                <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required
                       class="block w-full text-sm text-ink-soft
                              file:mr-3 file:py-2 file:px-3 file:rounded-lg
                              file:border file:border-card-border
                              file:text-sm file:font-mono file:font-semibold
                              file:text-ink-soft file:bg-bg file:cursor-pointer
                              hover:file:border-accent hover:file:text-accent file:transition-colors cursor-pointer">
                <p class="text-xs text-ink-soft mt-1.5">JPG, PNG, WEBP — 5 Mo max par photo.</p>
            </div>

            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Légende (optionnelle)</label>
                <input type="text" name="caption" maxlength="200" placeholder="S'applique à toutes les photos"
                       class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft/50">
            </div>

            <button type="submit"
                    class="w-full py-3 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold rounded-lg border-none cursor-pointer uppercase tracking-[0.05em] font-mono transition-colors mt-2">
                Uploader
            </button>
        </form>
    </div>

    {{-- Galerie --}}
    <div>
        <h2 class="font-display text-lg font-semibold text-ink mb-4">Galerie</h2>

        @if ($photos->isEmpty())
            <div class="bg-card border border-dashed border-card-border rounded-xl py-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-bg border border-card-border flex items-center justify-center mx-auto mb-4">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="text-ink-soft opacity-60">
                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/>
                        <circle cx="8.5" cy="10.5" r="1.5" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M3 17l5-5 4 4 3-3 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-ink mb-2">Aucune photo</h3>
                <p class="text-sm text-ink-soft max-w-xs mx-auto">Ajoutez des photos de vous en action pour enrichir votre CV sportif.</p>
            </div>
        @else
            {{-- Grille galerie --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3">
                @foreach ($photos as $photo)
                    <div class="relative group rounded-xl overflow-hidden bg-bg"
                         style="aspect-ratio: 1/1;">

                        {{-- Image cliquable pour lightbox via data-attribute --}}
                        <button type="button"
                                class="w-full h-full p-0 border-0 bg-transparent cursor-pointer block"
                                data-lightbox-src="{{ route('photos.serve', $photo->id) }}"
                                data-lightbox-caption="{{ $photo->caption ?? '' }}">
                            <img src="{{ route('photos.serve', $photo->id) }}"
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                 alt="{{ $photo->caption ?? 'Photo' }}"
                                 loading="lazy">
                        </button>

                        {{-- Overlay au survol --}}
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none flex flex-col justify-end p-3">
                            @if ($photo->caption)
                                <p class="text-xs text-white font-medium truncate mb-2">{{ $photo->caption }}</p>
                            @endif
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-white/70">
                                    {{ $photo->created_at ? $photo->created_at->format('d/m/Y') : '' }}
                                </span>
                            </div>
                        </div>

                        {{-- Bouton supprimer (hors overlay pour pointer-events) --}}
                        <div class="absolute bottom-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <form method="POST" action="{{ route('player.photos.destroy', $photo->id) }}"
                                  onsubmit="return confirm('Supprimer cette photo ?');">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="w-7 h-7 rounded-full bg-red/80 text-white flex items-center justify-center hover:bg-red transition-colors cursor-pointer"
                                        title="Supprimer">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                                        <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6"
                                              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox"
     class="fixed inset-0 z-50 bg-black/90 hidden items-center justify-center p-4"
     role="dialog" aria-modal="true">
    <div class="relative max-w-5xl w-full">
        <img id="lightbox-img" src="" alt="Photo agrandie" class="w-full max-h-[85vh] object-contain rounded-lg">
        <p id="lightbox-caption" class="text-center text-sm text-white/60 mt-3 min-h-[1.2em]"></p>
        <button type="button"
                id="lightbox-close"
                class="absolute -top-4 -right-4 w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors cursor-pointer border border-white/20"
                aria-label="Fermer">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>
    </div>
</div>

@push('scripts')
<script>
(function () {
    var lb = document.getElementById('lightbox');
    var lbImg = document.getElementById('lightbox-img');
    var lbCaption = document.getElementById('lightbox-caption');
    var lbClose = document.getElementById('lightbox-close');

    function openLightbox(src, caption) {
        lbImg.src = src;
        lbCaption.textContent = caption || '';
        lb.classList.remove('hidden');
        lb.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lb.classList.add('hidden');
        lb.classList.remove('flex');
        lbImg.src = '';
        document.body.style.overflow = '';
    }

    // Délégation d'événements sur les boutons lightbox
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-lightbox-src]');
        if (btn) {
            e.preventDefault();
            openLightbox(btn.dataset.lightboxSrc, btn.dataset.lightboxCaption);
            return;
        }
        // Clic sur le fond ou le bouton fermer
        if (e.target === lb || e.target === lbClose || lbClose.contains(e.target)) {
            closeLightbox();
        }
    });

    // Touche Échap
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLightbox();
    });
})();
</script>
@endpush

@endsection