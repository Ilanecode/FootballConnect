@extends('layouts.app')

@section('title', 'CV de ' . $user->name)
@section('page-title', 'CV Joueur')

@section('content')

{{-- Top Actions --}}
<div class="flex justify-between items-center mb-6">
    <a href="javascript:history.back()" class="text-sm font-bold text-ink-soft hover:text-ink font-mono uppercase tracking-[0.05em] flex items-center gap-2 transition-colors">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Retour
    </a>
    <div class="flex items-center gap-3">
        @if (auth()->id() === $user->id)
            <a href="{{ route('player.profile.edit') }}" class="text-sm font-bold text-ink-soft hover:text-ink border border-card-border hover:border-ink px-4 py-2 rounded-lg transition-colors">Modifier mon CV</a>
        @endif
        @if ($contentVisible)
            {{-- Bouton Contacter (recruteurs vérifiés uniquement) --}}
            @if (auth()->check() && auth()->user()->isRecruiter() && auth()->user()->is_verified && auth()->id() !== $user->id)
                <form method="POST" action="{{ route('messages.initiate') }}" id="contact-form">
                    @csrf
                    <input type="hidden" name="player_id" value="{{ $user->id }}">
                    <input type="hidden" name="initial_message" id="initial-message-input">
                </form>
                <button onclick="openContactModal()"
                        class="flex items-center gap-2 text-sm font-bold text-[#0D1117] bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition-colors shadow-[0_4px_14px_rgba(37,99,235,0.25)]">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    Contacter
                </button>
            @endif
            <button type="button" onclick="openShareModal()"
                    class="flex items-center gap-2 text-sm font-bold text-[#0D1117] bg-accent hover:bg-accent-hover px-4 py-2 rounded-lg transition-colors shadow-[0_4px_14px_rgba(57,211,83,0.2)]">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M4 12v8a2 2 0 002 2h12a2 2 0 002-2v-8M16 6l-4-4-4 4M12 2v13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Partager
            </button>
        @endif
    </div>
</div>

@if (!$contentVisible)
    {{-- ============ CONTENU VERROUILLÉ (Premium expiré ou jamais activé) ============ --}}
    <div class="max-w-2xl mx-auto bg-card border border-card-border rounded-xl p-12 text-center">
        <div class="w-16 h-16 rounded-full bg-accent-dim border border-accent/30 flex items-center justify-center mx-auto mb-5">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" class="text-accent"><rect x="3" y="11" width="18" height="10" rx="2" stroke="currentColor" stroke-width="2"/><path d="M7 11V7a5 5 0 0110 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </div>
        <h2 class="font-display font-extrabold text-2xl text-ink mb-2">Profil non disponible</h2>
        <p class="text-sm text-ink-soft max-w-md mx-auto leading-relaxed">
            @if (auth()->id() === $user->id)
                Votre profil (CV, photos, vidéos) n'est actuellement pas visible par les recruteurs.
                Activez votre Visibilité Premium pour être repéré.
            @else
                Le CV, les photos et les vidéos de {{ $user->name }} ne sont pas disponibles pour le moment.
            @endif
        </p>
        @if (auth()->id() === $user->id)
            <a href="{{ route('premium.index') }}" class="inline-flex items-center gap-2 mt-6 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold px-6 py-3 rounded-full transition-colors">
                Activer ma Visibilité Premium
            </a>
        @endif
    </div>
@else
    {{-- ============ CONTENU COMPLET (Premium actif) ============ --}}
    @php
        $nameParts = explode(' ', trim($user->name), 2);
        $firstName = $nameParts[0] ?? $user->name;
        $lastName = $nameParts[1] ?? '';
        $technical = $profile->technical_qualities_array ?? [];
        $behavioral = $profile->behavioral_qualities_array ?? [];
    @endphp

    {{-- CV Card --}}
    <div class="max-w-6xl mx-auto bg-white overflow-hidden rounded-xl shadow-[0_8px_30px_rgba(0,0,0,0.15)] relative font-sans text-[#1a2634]">
        <div class="grid grid-cols-1 md:grid-cols-[38%_62%]">

            {{-- ============ LEFT COLUMN (dark sidebar) ============ --}}
            <div class="bg-[#1C2A39] text-white p-9 flex flex-col items-center md:items-start">

                {{-- Photo --}}
                <div class="w-36 h-36 rounded-full border-4 border-white/90 overflow-hidden shadow-xl bg-[#d9d9d9] flex items-center justify-center mb-8 shrink-0">
                    @if($profile->avatar)
                        <img src="{{ asset('storage/'.$profile->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-4xl font-bold text-gray-500 font-mono">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    @endif
                </div>

                {{-- Contact --}}
                <div class="w-full mb-8">
                    <h3 class="text-lg font-bold uppercase tracking-wider mb-3 pb-2 border-b-2 border-accent inline-block">Contact</h3>
                    <div class="space-y-3 text-sm mt-3">
                        <p class="flex items-center gap-3">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" class="shrink-0 text-accent"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ $profile->phone ?? 'Non renseigné' }}
                        </p>
                        <p class="flex items-center gap-3 break-all">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" class="shrink-0 text-accent"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M22 6l-10 7L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ $user->email }}
                        </p>
                        <p class="flex items-center gap-3">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" class="shrink-0 text-accent"><path d="M21 10c0 6-9 13-9 13s-9-7-9-13a9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="2"/></svg>
                            {{ $profile->city ?? $profile->country_of_residence ?? 'Non renseigné' }}
                        </p>
                    </div>
                </div>

                {{-- Informations --}}
                <div class="w-full mb-8">
                    <h3 class="text-lg font-bold uppercase tracking-wider mb-3 pb-2 border-b-2 border-accent inline-block">Informations</h3>
                    <div class="space-y-2 text-sm mt-3">
                        <p><span class="text-white/60">Âge :</span> <span class="font-bold">{{ $profile->age ?? 'Non renseigné' }}</span></p>
                        <p><span class="text-white/60">Nationalité :</span> <span class="font-bold">{{ $profile->nationality ?? 'Non renseignée' }}</span></p>
                        <p><span class="text-white/60">Poste :</span> <span class="font-bold">{{ $profile->position_main ?? 'Non défini' }}</span></p>
                        <p><span class="text-white/60">Taille :</span> <span class="font-bold">{{ $profile->height ? round($profile->height).' cm' : 'Non renseignée' }}</span></p>
                        <p><span class="text-white/60">Poids :</span> <span class="font-bold">{{ $profile->weight ? round($profile->weight).' kg' : 'Non renseigné' }}</span></p>
                        <p><span class="text-white/60">Pied fort :</span> <span class="font-bold">{{ $profile->strong_foot ?? 'Non renseigné' }}</span></p>
                    </div>
                </div>

                {{-- Compétences techniques (Areas of Expertise) --}}
                <div class="w-full mb-8">
                    <h3 class="text-lg font-bold uppercase tracking-wider mb-3 pb-2 border-b-2 border-accent inline-block">Compétences</h3>
                    <ul class="space-y-2 text-sm mt-3">
                        @forelse($technical as $skill)
                            <li class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-accent mt-1.5 shrink-0"></span>
                                {{ $skill }}
                            </li>
                        @empty
                            <li class="text-white/50 italic">Non renseigné</li>
                        @endforelse
                    </ul>
                </div>

                {{-- Qualités humaines (Skills) --}}
                <div class="w-full mb-8">
                    <h3 class="text-lg font-bold uppercase tracking-wider mb-3 pb-2 border-b-2 border-accent inline-block">Qualités</h3>
                    <ul class="space-y-2 text-sm mt-3">
                        @forelse($behavioral as $quality)
                            <li class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-accent mt-1.5 shrink-0"></span>
                                {{ $quality }}
                            </li>
                        @empty
                            <li class="text-white/50 italic">Non renseigné</li>
                        @endforelse
                    </ul>
                </div>

                {{-- Club actuel (Certification) --}}
                <div class="w-full">
                    <h3 class="text-lg font-bold uppercase tracking-wider mb-3 pb-2 border-b-2 border-accent inline-block">Club actuel</h3>
                    <div class="text-sm mt-3">
                        @if($profile->current_club)
                            <p class="font-bold text-base mb-2">{{ $profile->current_club }}</p>
                            <ul class="space-y-1.5">
                                <li>{{ $profile->current_club_matches ?? 0 }} matchs disputés</li>
                                <li>{{ $profile->current_club_goals ?? 0 }} buts marqués</li>
                                <li>{{ $profile->current_club_assists ?? 0 }} passes décisives</li>
                            </ul>
                        @else
                            <p class="italic text-white/50">Actuellement libre</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ============ RIGHT COLUMN (white) ============ --}}
            <div class="bg-white text-[#1C2A39] p-9 md:p-12">

                {{-- Name --}}
                <div class="mb-8">
                    <h1 class="text-4xl md:text-5xl font-extrabold uppercase tracking-tight leading-none text-[#1C2A39]">{{ $firstName }}</h1>
                    @if($lastName)
                        <h2 class="text-3xl md:text-4xl font-light uppercase tracking-wide text-accent mt-1">{{ $lastName }}</h2>
                    @endif
                </div>

                {{-- Profile --}}
                <div class="mb-10">
                    <h3 class="text-xl font-bold uppercase tracking-wider text-[#1C2A39] border-b-2 border-accent inline-block pb-1 mb-4">Profil</h3>
                    <p class="text-base text-gray-700 leading-relaxed">
                        @if($profile->age)Un joueur de {{ $profile->age }} ans @else Un joueur @endif
                        évoluant au poste {{ $profile->position_main ? 'de '.$profile->position_main : 'non défini' }}{{ $profile->nationality ? ', de nationalité '.$profile->nationality : '' }}{{ $profile->current_club ? ', actuellement à '.$profile->current_club : ', actuellement libre' }}.
                        À la recherche d'une nouvelle opportunité pour progresser et s'exprimer pleinement sur le terrain.
                    </p>
                </div>

                {{-- Parcours (Work Experience) --}}
                <div class="mb-10">
                    <h3 class="text-xl font-bold uppercase tracking-wider text-[#1C2A39] border-b-2 border-accent inline-block pb-1 mb-6">Parcours</h3>

                    @if(isset($profile->clubHistories) && $profile->clubHistories->count() > 0)
                        <div class="relative pl-6 border-l-2 border-gray-200 space-y-8">
                            @foreach($profile->clubHistories as $history)
                                <div class="relative">
                                    <div class="absolute -left-[29px] top-1 w-3.5 h-3.5 rounded-full bg-accent border-2 border-white shadow"></div>
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-baseline gap-1 mb-1">
                                        <h4 class="font-bold text-base text-[#1C2A39]">{{ $history->club_name }}</h4>
                                        <span class="text-sm text-gray-500 font-medium shrink-0">{{ $history->start_year }} — {{ $history->is_current ? "aujourd'hui" : $history->end_year }}</span>
                                    </div>
                                    @if($history->level)
                                        <div class="text-sm text-gray-500 italic mb-2">{{ $history->level }}</div>
                                    @endif
                                    <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
                                        @if($history->matches !== null)
                                            <li>{{ $history->matches }} matchs joués</li>
                                        @endif
                                        @if($history->goals !== null)
                                            <li>{{ $history->goals }} buts marqués</li>
                                        @endif
                                        @if($history->assists !== null)
                                            <li>{{ $history->assists }} passes décisives</li>
                                        @endif
                                        @if($history->achievements)
                                            <li>{{ $history->achievements }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 italic">Aucune expérience renseignée</p>
                    @endif
                </div>

            </div>
        </div>
    </div>

    {{-- Media Section: Videos and Photos --}}
    <div class="max-w-6xl mx-auto mt-12 mb-20 font-sans">

        {{-- Videos Section --}}
        @if($profile->videos && $profile->videos->count() > 0)
        <div class="mb-12">
            <h3 class="text-3xl font-extrabold text-[#1C2A39] uppercase tracking-wide mb-6 border-l-4 border-accent pl-4">Vidéos</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($profile->videos as $video)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden relative group">
                        @if($video->video_type === 'youtube' && $video->youtube_url)
                            @php
                                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $video->youtube_url, $match);
                                $youtubeId = $match[1] ?? null;
                            @endphp
                            @if($youtubeId)
                                <div class="relative pt-[56.25%] bg-black">
                                    <iframe class="absolute inset-0 w-full h-full" src="https://www.youtube.com/embed/{{ $youtubeId }}" frameborder="0" allowfullscreen></iframe>
                                </div>
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500 font-medium">Lien YouTube invalide</div>
                            @endif
                        @elseif($video->video_path)
                            <video class="w-full h-auto bg-black" controls controlsList="nodownload">
                                <source src="{{ asset('storage/'.$video->video_path) }}" type="video/mp4">
                                Votre navigateur ne supporte pas la vidéo.
                            </video>
                        @endif

                        <div class="p-5">
                            <div class="flex justify-between items-start gap-4">
                                <div>
                                    <h4 class="font-bold text-lg text-[#1C2A39]">{{ $video->title }}</h4>
                                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $video->description }}</p>
                                </div>

                                {{-- Like Button for Video --}}
                                @php
                                    $likesCount = $video->likes()->count();
                                    $hasLiked = auth()->check() ? $video->likes()->where('user_id', auth()->id())->exists() : false;
                                @endphp
                                <button class="like-btn flex flex-col items-center justify-center shrink-0 w-12 h-12 rounded-full bg-gray-50 hover:bg-gray-100 transition-colors {{ $hasLiked ? 'text-red-500' : 'text-gray-400 hover:text-red-400' }}"
                                        data-id="{{ $video->id }}" data-type="App\Models\Video">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="{{ $hasLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                    </svg>
                                    <span class="text-xs font-bold mt-0.5 like-count">{{ $likesCount }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Photos Section --}}
        @if($profile->photos && $profile->photos->count() > 0)
        <div>
            <h3 class="text-3xl font-extrabold text-[#1C2A39] uppercase tracking-wide mb-6 border-l-4 border-accent pl-4">Galerie Photos</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($profile->photos as $photo)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden group relative aspect-square">
                        <img src="{{ asset('storage/'.$photo->path) }}" alt="{{ $photo->caption ?? 'Photo du joueur' }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">

                        {{-- Caption & Like Overlay --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                            @if($photo->caption)
                                <p class="text-white text-sm font-medium mb-3 truncate">{{ $photo->caption }}</p>
                            @endif

                            {{-- Like Button for Photo --}}
                            @php
                                $likesCount = $photo->likes()->count();
                                $hasLiked = auth()->check() ? $photo->likes()->where('user_id', auth()->id())->exists() : false;
                            @endphp
                            <div class="flex items-center justify-between">
                                <button class="like-btn flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-sm transition-colors {{ $hasLiked ? 'text-red-500' : 'text-white' }}"
                                        data-id="{{ $photo->id }}" data-type="App\Models\Photo">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="{{ $hasLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                    </svg>
                                    <span class="text-xs font-bold like-count">{{ $likesCount }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
@endif

{{-- Modal de contact (recruteur → joueur) --}}
@if (auth()->check() && auth()->user()->isRecruiter() && auth()->user()->is_verified && $contentVisible && auth()->id() !== $user->id)
<div id="contact-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background: rgba(0,0,0,0.7); backdrop-filter: blur(4px);">
    <div class="bg-card border border-card-border rounded-2xl shadow-2xl w-full max-w-lg p-0 overflow-hidden">
        {{-- Header --}}
        <div class="bg-[#1C2A39] px-6 py-5 flex items-center gap-4">
            @if($profile->avatar)
                <img src="{{ asset('storage/'.$profile->avatar) }}" class="w-12 h-12 rounded-full object-cover border-2 border-accent/40" alt="{{ $user->name }}">
            @else
                <div class="w-12 h-12 rounded-full bg-accent-dim border-2 border-accent/30 flex items-center justify-center text-lg font-bold text-accent font-mono">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h3 class="text-white font-bold text-lg">Contacter {{ $user->name }}</h3>
                <p class="text-white/60 text-sm">{{ $profile->position_main ?? 'Joueur' }} · {{ $profile->current_club ?? 'Libre' }}</p>
            </div>
            <button onclick="closeContactModal()" class="ml-auto w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors cursor-pointer border-none">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="p-6">
            <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Votre message</label>
            <textarea id="contact-message" rows="4" maxlength="1000" placeholder="Bonjour {{ explode(' ', $user->name)[0] }}, je suis intéressé par votre profil..."
                      class="w-full bg-bg border border-card-border focus:border-accent rounded-xl px-4 py-3 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft/50 resize-none"></textarea>
            <p class="text-xs text-ink-soft mt-2">Ce message sera envoyé directement au joueur dans sa messagerie.</p>
        </div>

        {{-- Actions --}}
        <div class="px-6 pb-6 flex gap-3 justify-end">
            <button onclick="closeContactModal()" class="px-5 py-2.5 text-sm font-bold text-ink-soft border border-card-border rounded-lg hover:bg-sidebar transition-colors cursor-pointer bg-transparent">Annuler</button>
            <button onclick="submitContact()" class="px-5 py-2.5 text-sm font-bold text-[#0D1117] bg-accent hover:bg-accent-hover rounded-lg transition-colors cursor-pointer border-none shadow-[0_4px_14px_rgba(57,211,83,0.2)] flex items-center gap-2">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Envoyer
            </button>
        </div>
    </div>
</div>

<script>
function openContactModal() {
    var modal = document.getElementById('contact-modal');
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    document.getElementById('contact-message').focus();
}

function closeContactModal() {
    var modal = document.getElementById('contact-modal');
    modal.style.display = 'none';
    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

function submitContact() {
    var message = document.getElementById('contact-message').value.trim();
    if (!message) {
        alert('Veuillez écrire un message avant d\'envoyer.');
        return;
    }
    document.getElementById('initial-message-input').value = message;
    document.getElementById('contact-form').submit();
}

// Fermer avec Échap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeContactModal();
});

// Fermer en cliquant en dehors
document.getElementById('contact-modal').addEventListener('click', function(e) {
    if (e.target === this) closeContactModal();
});
</script>
@endif

{{-- Modal de partage --}}
@if ($contentVisible)
<div id="share-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background: rgba(0,0,0,0.7); backdrop-filter: blur(4px);">
    <div class="bg-card border border-card-border rounded-2xl shadow-2xl w-full max-w-md p-0 overflow-hidden">
        <div class="bg-[#1C2A39] px-6 py-5 flex items-center justify-between">
            <h3 class="text-white font-bold text-lg">Partager ce CV</h3>
            <button onclick="closeShareModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors cursor-pointer border-none">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <div class="p-6">
            <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Lien du CV</label>
            <div class="flex gap-2">
                <input id="share-link-input" type="text" readonly value="{{ url()->current() }}"
                       class="flex-1 bg-bg border border-card-border rounded-xl px-4 py-3 text-sm text-ink outline-none">
                <button onclick="copyShareLink()" id="copy-btn"
                        class="px-4 py-2 text-sm font-bold text-[#0D1117] bg-accent hover:bg-accent-hover rounded-xl transition-colors cursor-pointer border-none shrink-0">
                    Copier
                </button>
            </div>

            <div class="flex gap-3 mt-5">
                <a href="https://wa.me/?text={{ urlencode('Découvre le profil de '.$user->name.' : '.url()->current()) }}" target="_blank"
                   class="flex-1 text-center px-4 py-2.5 text-sm font-bold text-white bg-[#25D366] hover:opacity-90 rounded-lg transition-opacity">
                    WhatsApp
                </a>
                <a href="mailto:?subject={{ urlencode('CV de '.$user->name) }}&body={{ urlencode(url()->current()) }}"
                   class="flex-1 text-center px-4 py-2.5 text-sm font-bold text-ink-soft border border-card-border rounded-lg hover:bg-sidebar transition-colors">
                    Email
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function openShareModal() {
    var modal = document.getElementById('share-modal');
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeShareModal() {
    var modal = document.getElementById('share-modal');
    modal.style.display = 'none';
    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

function copyShareLink() {
    var input = document.getElementById('share-link-input');
    input.select();
    input.setSelectionRange(0, 99999);

    navigator.clipboard.writeText(input.value).then(function() {
        var btn = document.getElementById('copy-btn');
        var original = btn.textContent;
        btn.textContent = 'Copié !';
        setTimeout(function() { btn.textContent = original; }, 2000);
    });
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeShareModal();
});

document.getElementById('share-modal').addEventListener('click', function(e) {
    if (e.target === this) closeShareModal();
});
</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    const likeBtns = document.querySelectorAll('.like-btn');

    likeBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();

            const likeableId = this.dataset.id;
            const likeableType = this.dataset.type;
            const btnEl = this;
            const countEl = this.querySelector('.like-count');
            const svgEl = this.querySelector('svg');

            fetch("{{ route('likes.toggle') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    likeable_id: likeableId,
                    likeable_type: likeableType
                })
            })
            .then(response => {
                if (!response.ok) {
                    if(response.status === 401) {
                        alert("Vous devez être connecté pour aimer ce contenu.");
                    }
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                countEl.textContent = data.likes_count;

                if (data.liked) {
                    btnEl.classList.remove('text-gray-400', 'hover:text-red-400', 'text-white');
                    btnEl.classList.add('text-red-500');
                    svgEl.setAttribute('fill', 'currentColor');
                } else {
                    btnEl.classList.remove('text-red-500');
                    if(likeableType === 'App\\Models\\Video') {
                        btnEl.classList.add('text-gray-400', 'hover:text-red-400');
                    } else {
                        btnEl.classList.add('text-white');
                    }
                    svgEl.setAttribute('fill', 'none');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
});
</script>

@endsection