@extends('layouts.app')

@section('title', 'Mon CV sportif — Football Connect')
@section('page-title', 'Mon CV sportif')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <h1 class="font-display font-extrabold tracking-tight text-[32px] leading-tight text-ink mb-1">Mon CV Sportif</h1>
        <p class="text-sm text-ink-soft">Complétez votre profil pour générer un CV parfaitement structuré pour les recruteurs.</p>
    </div>
    <a href="{{ route('player.profile.show', $profile->id) }}" class="inline-flex items-center gap-2 bg-bg border border-card-border hover:border-accent text-ink hover:text-accent text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors no-underline">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Voir mon profil public
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-6 items-start">
    
    {{-- Photo de profil --}}
    <div class="bg-card border border-card-border rounded-xl p-6 mb-6 lg:mb-0 shadow-[0_4px_24px_rgba(16,36,26,0.06)]">
        <h2 class="font-display text-xl text-ink mb-5 tracking-[0.02em] flex items-center gap-2.5 after:content-[''] after:flex-1 after:h-[1px] after:bg-card-border">Photo</h2>
        
        <form method="POST" action="{{ route('player.profile.avatar') }}" enctype="multipart/form-data" class="flex flex-col items-center gap-4">
            @csrf
            <div class="w-[120px] h-[120px] rounded-full bg-bg border-2 border-dashed border-card-border flex items-center justify-center overflow-hidden">
                @if($profile->avatar)
                    <img src="{{ asset('storage/'.$profile->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                @else
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" class="opacity-20"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke="currentColor" class="text-ink" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="7" r="4" stroke="currentColor" class="text-ink" stroke-width="2" stroke-linecap="round"/></svg>
                @endif
            </div>
            
            <div class="w-full">
                <label class="block bg-white/5 border border-card-border hover:border-accent text-ink hover:text-accent text-sm font-semibold px-4 py-2 rounded-md cursor-pointer transition-colors text-center">
                    Choisir une image
                    <input type="file" name="avatar" accept="image/*" required class="hidden" onchange="this.form.submit()">
                </label>
                <div class="text-xs text-ink-soft text-center mt-2">JPG, PNG max 2Mo. L'image sera sauvegardée automatiquement.</div>
            </div>
        </form>
    </div>

    {{-- Formulaire principal CV --}}
    <div class="bg-card border border-card-border rounded-xl p-6 shadow-[0_4px_24px_rgba(16,36,26,0.06)]">
        <form method="POST" action="{{ route('player.profile.update') }}">
            @csrf

            {{-- SECTION 1 : INFORMATIONS --}}
            <h2 class="font-display text-2xl text-ink mb-5 tracking-[0.02em] flex items-center gap-2.5 after:content-[''] after:flex-1 after:h-[1px] after:bg-card-border uppercase">Informations</h2>
            
            <div class="mb-4">
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Nom complet</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Date de naissance</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($profile->date_of_birth)->format('Y-m-d')) }}" required class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Nationalité</label>
                    <input type="text" name="nationality" value="{{ old('nationality', $profile->nationality) }}" required class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors">
                </div>
            </div>

            @php
                $positions = ['Gardien', 'Défenseur central', 'Latéral droit', 'Latéral gauche', 'Milieu défensif', 'Milieu central', 'Milieu offensif', 'Ailier droit', 'Ailier gauche', 'Attaquant de pointe', 'Faux 9'];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Poste principal</label>
                    <select name="position_main" required class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors appearance-none cursor-pointer">
                        @foreach ($positions as $pos)
                            <option value="{{ $pos }}" @selected(old('position_main', $profile->position_main) === $pos) class="bg-bg">{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Poste secondaire</label>
                    <select name="position_secondary" class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors appearance-none cursor-pointer">
                        <option value="" class="bg-bg">Aucun</option>
                        @foreach ($positions as $pos)
                            <option value="{{ $pos }}" @selected(old('position_secondary', $profile->position_secondary) === $pos) class="bg-bg">{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Pied fort</label>
                    <select name="strong_foot" required class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors appearance-none cursor-pointer">
                        <option value="Droit" @selected(old('strong_foot', $profile->strong_foot) === 'Droit') class="bg-bg">Droit</option>
                        <option value="Gauche" @selected(old('strong_foot', $profile->strong_foot) === 'Gauche') class="bg-bg">Gauche</option>
                        <option value="Les deux" @selected(old('strong_foot', $profile->strong_foot) === 'Les deux') class="bg-bg">Les deux</option>
                    </select>
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Taille (cm)</label>
                    <input type="number" step="0.1" name="height" value="{{ old('height', $profile->height) }}" required class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Poids (kg)</label>
                    <input type="number" step="0.1" name="weight" value="{{ old('weight', $profile->weight) }}" required class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors">
                </div>
            </div>

            {{-- SECTION 2 : CONTACT --}}
            <h2 class="font-display text-2xl text-ink mt-8 mb-5 tracking-[0.02em] flex items-center gap-2.5 after:content-[''] after:flex-1 after:h-[1px] after:bg-card-border uppercase">Contact</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Email</label>
                    <input type="email" value="{{ $user->email }}" readonly class="w-full bg-bg/50 border border-card-border rounded-lg px-3.5 py-2.5 text-sm text-ink-soft outline-none cursor-not-allowed">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Téléphone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors" placeholder="+225 07 00 00 00 00">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Ville de résidence</label>
                    <input type="text" name="city" value="{{ old('city', $profile->city) }}" class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors" placeholder="Abidjan">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Pays de résidence</label>
                    <input type="text" name="country_of_residence" value="{{ old('country_of_residence', $profile->country_of_residence) }}" required class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors" placeholder="Côte d'Ivoire">
                </div>
            </div>

            {{-- SECTION 3 : CLUB ACTUEL --}}
            <h2 class="font-display text-2xl text-ink mt-8 mb-5 tracking-[0.02em] flex items-center gap-2.5 after:content-[''] after:flex-1 after:h-[1px] after:bg-card-border uppercase">Club actuel</h2>

            <div class="mb-4">
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Nom du club actuel</label>
                <input type="text" name="current_club" value="{{ old('current_club', $profile->current_club) }}" class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft" placeholder="Ex: ASEC Mimosas">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Matchs joués (saison)</label>
                    <input type="number" min="0" name="current_club_matches" value="{{ old('current_club_matches', $profile->current_club_matches) }}" class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft" placeholder="0">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Buts</label>
                    <input type="number" min="0" name="current_club_goals" value="{{ old('current_club_goals', $profile->current_club_goals) }}" class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft" placeholder="0">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Passes décisives</label>
                    <input type="number" min="0" name="current_club_assists" value="{{ old('current_club_assists', $profile->current_club_assists) }}" class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft" placeholder="0">
                </div>
            </div>

            {{-- SECTION 4 : COMPÉTENCES & QUALITÉS --}}
            <h2 class="font-display text-2xl text-ink mt-8 mb-5 tracking-[0.02em] flex items-center gap-2.5 after:content-[''] after:flex-1 after:h-[1px] after:bg-card-border uppercase">Compétences & Qualités</h2>
            
            <div class="mb-4">
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Compétences techniques (séparez par des virgules)</label>
                <input type="text" name="technical_qualities" value="{{ old('technical_qualities', is_array($profile->technical_qualities) ? implode(', ', $profile->technical_qualities) : (is_string($profile->technical_qualities) && json_decode($profile->technical_qualities) ? implode(', ', json_decode($profile->technical_qualities, true)) : $profile->technical_qualities)) }}" class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft" placeholder="Dribble, Vitesse, Finition, Centres, Vision de jeu">
                <div class="text-xs text-ink-soft mt-1.5">S'affichera dans la section "COMPÉTENCES" du CV.</div>
            </div>

            <div class="mb-6">
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Qualités humaines/mentales (séparez par des virgules)</label>
                <input type="text" name="behavioral_qualities" value="{{ old('behavioral_qualities', is_array($profile->behavioral_qualities) ? implode(', ', $profile->behavioral_qualities) : (is_string($profile->behavioral_qualities) && json_decode($profile->behavioral_qualities) ? implode(', ', json_decode($profile->behavioral_qualities, true)) : $profile->behavioral_qualities)) }}" class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft" placeholder="Créativité, Esprit d'équipe, Détermination, Sang-froid, Leadership">
                <div class="text-xs text-ink-soft mt-1.5">S'affichera dans la section "QUALITÉS" du CV.</div>
            </div>

            <div class="pt-6 text-right">
                <button type="submit" class="inline-flex items-center justify-center gap-2 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold px-6 py-3 rounded-lg border-none cursor-pointer uppercase tracking-[0.05em] font-mono transition-colors">
                    Enregistrer les informations
                </button>
            </div>
        </form>
    </div>

    {{-- SECTION 5 : HISTORIQUE DES CLUBS --}}
    <div class="bg-card border border-card-border rounded-xl p-6 lg:col-start-2 shadow-[0_4px_24px_rgba(16,36,26,0.06)] mt-[-1.5rem]">
        <h2 class="font-display text-2xl text-ink mb-5 tracking-[0.02em] flex items-center gap-2.5 after:content-[''] after:flex-1 after:h-[1px] after:bg-card-border uppercase">Parcours en club</h2>

        {{-- Liste des anciens clubs --}}
        @if($profile->clubHistories->count() > 0)
            <div class="mb-8 space-y-4">
                @foreach($profile->clubHistories as $history)
                    <div class="border border-card-border rounded-lg p-4 bg-bg/50 relative group">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="font-bold text-base text-ink">{{ $history->club_name }}</h3>
                                <div class="text-sm text-ink-soft">
                                    {{ $history->start_year }} — {{ $history->is_current ? "aujourd'hui" : $history->end_year }}
                                    <span class="mx-1">•</span> {{ $history->level }}
                                </div>
                            </div>
                            <form action="{{ route('player.profile.club-history.destroy', $history->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-ink-soft hover:text-red-400 transition-colors cursor-pointer" onclick="return confirm('Supprimer ce club ?')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                            </form>
                        </div>
                        <div class="flex items-center gap-4 text-sm text-ink mt-2">
                            @if($history->matches !== null)
                                <span class="bg-sidebar px-2 py-1 rounded"><strong>{{ $history->matches }}</strong> matchs</span>
                            @endif
                            @if($history->goals !== null)
                                <span class="bg-sidebar px-2 py-1 rounded"><strong>{{ $history->goals }}</strong> buts</span>
                            @endif
                            @if($history->assists !== null)
                                <span class="bg-sidebar px-2 py-1 rounded"><strong>{{ $history->assists }}</strong> passes décisives</span>
                            @endif
                        </div>
                        @if($history->achievements)
                            <p class="text-sm text-ink-soft mt-2 italic">{{ $history->achievements }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-ink-soft mb-6">Ajoutez votre historique de clubs pour étoffer votre CV (ex: Racing Club d'Abidjan, Académie JMG...)</p>
        @endif

        {{-- Formulaire d'ajout --}}
        <form method="POST" action="{{ route('player.profile.club-history.store') }}" class="bg-sidebar/30 border border-card-border p-4 rounded-lg">
            @csrf
            <h3 class="font-bold text-sm text-ink mb-4">Ajouter une expérience en club</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Nom du club</label>
                    <input type="text" name="club_name" required class="w-full bg-bg border border-card-border focus:border-accent rounded-md px-3 py-2 text-sm text-ink outline-none" placeholder="Ex: Racing Club d'Abidjan">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Niveau / Championnat</label>
                    <input type="text" name="level" required class="w-full bg-bg border border-card-border focus:border-accent rounded-md px-3 py-2 text-sm text-ink outline-none" placeholder="Ex: Ligue 1 Ivoirienne">
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 items-end">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Année de début</label>
                    <input type="number" name="start_year" required min="1990" max="{{ date('Y') }}" value="{{ date('Y') - 2 }}" class="w-full bg-bg border border-card-border focus:border-accent rounded-md px-3 py-2 text-sm text-ink outline-none">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Année de fin</label>
                    <input type="number" name="end_year" id="end_year" min="1990" max="{{ date('Y') + 1 }}" value="{{ date('Y') }}" class="w-full bg-bg border border-card-border focus:border-accent rounded-md px-3 py-2 text-sm text-ink outline-none">
                </div>
                <div class="col-span-2 flex items-center h-[36px]">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_current" value="1" onchange="document.getElementById('end_year').disabled = this.checked;" class="w-4 h-4 accent-accent rounded cursor-pointer">
                        <span class="text-sm text-ink-soft">J'y joue actuellement</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Matchs joués</label>
                    <input type="number" min="0" name="matches" class="w-full bg-bg border border-card-border focus:border-accent rounded-md px-3 py-2 text-sm text-ink outline-none" placeholder="0">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Buts</label>
                    <input type="number" min="0" name="goals" class="w-full bg-bg border border-card-border focus:border-accent rounded-md px-3 py-2 text-sm text-ink outline-none" placeholder="0">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Passes décisives</label>
                    <input type="number" min="0" name="assists" class="w-full bg-bg border border-card-border focus:border-accent rounded-md px-3 py-2 text-sm text-ink outline-none" placeholder="0">
                </div>
            </div>

            <div class="mb-4">
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Infos complémentaires (Optionnel)</label>
                <input type="text" name="achievements" class="w-full bg-bg border border-card-border focus:border-accent rounded-md px-3 py-2 text-sm text-ink outline-none" placeholder="Ex: Formation technique et physique, capitaine des U19">
            </div>

            <div class="text-right">
                <button type="submit" class="bg-brand-blue hover:bg-blue-400 text-[#0D1117] text-sm font-bold px-4 py-2 rounded-md border-none cursor-pointer transition-colors">
                    Ajouter au parcours
                </button>
            </div>
        </form>
    </div>

</div>

@endsection