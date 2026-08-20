@extends('layouts.app')

@section('title', 'Tableau de bord — Football Connect')
@section('page-title', 'Tableau de bord')

@section('content')

{{-- Header Banner --}}
<div class="relative w-full h-72 sm:h-64 md:h-80 rounded-xl overflow-hidden mb-6 group">
    {{-- Background image --}}
    <img src="https://images.unsplash.com/photo-1579952363873-27f3bade9f55?q=80&w=2000&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover" alt="Background">
    <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a]/90 via-[#0f172a]/40 to-transparent"></div>

    <div class="absolute bottom-6 left-6 right-6 flex flex-col md:flex-row items-center md:items-end gap-4 md:gap-6 text-center md:text-left">
        <div class="w-24 h-24 sm:w-32 sm:h-32 md:w-40 md:h-40 rounded-xl border-4 border-white overflow-hidden bg-white shrink-0 shadow-lg">
            @if($profile->avatar)
                <img src="{{ asset('storage/'.$profile->avatar) }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-500 font-bold text-4xl">
                    {{ substr($user->name, 0, 1) }}
                </div>
            @endif
        </div>

        <div class="mb-2 text-white">
            <div class="font-display font-bold text-5xl md:text-6xl mb-2">{{ number_format($viewsTotal) }}</div>
            <div class="flex flex-wrap items-center gap-3">
                @if($profile->isCurrentlyPremium())
                    <span class="bg-accent text-white px-3.5 py-1.5 rounded-full text-sm font-semibold flex items-center gap-1.5">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                        Visibilité Premium
                    </span>
                @else
                    <a href="{{ route('premium.index') }}" class="bg-accent text-white px-3.5 py-1.5 rounded-full text-sm font-semibold flex items-center gap-1.5 hover:bg-accent-hover transition-colors">
                        Mettre à niveau
                    </a>
                @endif
                <span class="text-white/90 text-base font-medium">
                    {{ $profile->position_main ?? 'Non défini' }} • {{ $profile->current_club ?? 'Sans club' }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Left Column --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Professional CV --}}
        <div class="bg-card border border-card-border rounded-xl p-7 shadow-sm">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-card-border">
                <h3 class="font-display font-bold text-2xl text-ink">CV Professionnel</h3>
                <a href="{{ route('player.profile.edit') }}" class="text-accent hover:text-accent-hover font-bold flex items-center gap-1.5 text-sm">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Modifier le profil
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-y-8 gap-x-6 mb-8">
                <div>
                    <div class="text-ink-soft text-xs font-bold tracking-wider mb-2 uppercase">Âge</div>
                    <div class="text-ink font-medium text-base">{{ $profile->age ?? '-' }} ans</div>
                </div>
                <div>
                    <div class="text-ink-soft text-xs font-bold tracking-wider mb-2 uppercase">Nationalité</div>
                    <div class="text-ink font-medium text-base">{{ $profile->nationality ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-ink-soft text-xs font-bold tracking-wider mb-2 uppercase">Taille</div>
                    <div class="text-ink font-medium text-base">{{ $profile->height ? $profile->height.' cm' : '-' }}</div>
                </div>
                <div>
                    <div class="text-ink-soft text-xs font-bold tracking-wider mb-2 uppercase">Pied Fort</div>
                    <div class="text-ink font-medium text-base">{{ $profile->strong_foot ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-ink-soft text-xs font-bold tracking-wider mb-2 uppercase">Poids</div>
                    <div class="text-ink font-medium text-base">{{ $profile->weight ? $profile->weight.' kg' : '-' }}</div>
                </div>
                <div class="col-span-3">
                    <div class="text-ink-soft text-xs font-bold tracking-wider mb-2 uppercase">Position Principale</div>
                    <div class="text-accent font-bold text-base">{{ $profile->position_main ?? '-' }}</div>
                </div>
            </div>

            @if(count($profile->technical_qualities_array) > 0)
            <div class="border-t border-card-border pt-6 mt-2">
                <h4 class="text-ink-soft text-xs font-bold tracking-wider mb-5 uppercase">Attributs Clés</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-5">
                    @foreach(array_slice($profile->technical_qualities_array, 0, 2) as $quality)
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-ink font-medium">{{ $quality }}</span>
                            <span class="text-ink-soft font-mono text-xs">92%</span>
                        </div>
                        <div class="w-full h-1.5 bg-sidebar rounded-full overflow-hidden">
                            <div class="h-full bg-accent rounded-full" style="width: 92%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Media Gallery --}}
        <div class="bg-card border border-card-border rounded-xl p-7 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-display font-bold text-2xl text-ink">Galerie Médias</h3>
                <a href="{{ route('player.videos.index') }}" class="text-accent hover:text-accent-hover font-bold flex items-center gap-1.5 text-sm border border-card-border px-4 py-2 rounded-lg hover:bg-sidebar transition-colors">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    Voir tout
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @forelse($profile->videos->take(3) as $video)
                <div class="relative aspect-video bg-gray-900 rounded-lg overflow-hidden group cursor-pointer border border-card-border">
                    @if($video->thumbnail)
                        <img src="{{ asset('storage/'.$video->thumbnail) }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-800 text-gray-500 font-medium text-sm">Vidéo</div>
                    @endif
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/40 group-hover:bg-white/40 transition-colors text-white shadow-lg">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                    <div class="absolute bottom-2.5 left-2.5 bg-black/70 text-white text-xs px-2 py-0.5 rounded font-mono tracking-wider">
                        {{ $video->duration ?? '0:45' }}
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-10 bg-sidebar rounded-lg border border-card-border">
                    <p class="text-ink-soft text-sm mb-3">Aucune vidéo pour le moment.</p>
                    <a href="{{ route('player.videos.create') }}" class="text-accent hover:underline text-sm font-bold">Ajouter une vidéo</a>
                </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Right Column --}}
    <div class="space-y-6">

        {{-- Profile Visibility --}}
        <div class="bg-card border border-card-border rounded-xl p-7 shadow-sm">
            <h3 class="text-ink font-bold text-sm tracking-wider mb-6 uppercase">Visibilité du Profil</h3>

            <div class="mb-6 pb-6 border-b border-card-border">
                <div class="flex items-baseline gap-3 mb-1">
                    <span class="font-display font-bold text-5xl text-accent">{{ number_format($viewsTotal) }}</span>
                    @if($viewsThisWeek > 0)
                    <span class="text-accent text-sm font-bold flex items-center gap-0.5">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        +{{ $viewsThisWeek }}%
                    </span>
                    @endif
                </div>
                <div class="text-ink-soft text-sm">Total des vues sur les 30 derniers jours</div>
            </div>

            <div class="space-y-3">
                <div class="flex items-center gap-4 bg-sidebar p-4 rounded-lg border border-card-border">
                    <div class="w-11 h-11 rounded-full bg-white flex items-center justify-center text-accent shrink-0 border border-card-border shadow-sm">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2"/><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <div>
                        <div class="text-ink font-bold text-sm">Demandes de Recruteurs</div>
                        <div class="text-ink-soft text-xs mt-1">{{ $unreadMessages }} nouvelles depuis mardi</div>
                    </div>
                </div>

                <div class="flex items-center gap-4 bg-sidebar p-4 rounded-lg border border-card-border">
                    <div class="w-11 h-11 rounded-full bg-white flex items-center justify-center text-accent shrink-0 border border-card-border shadow-sm">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="16" height="16" rx="2" ry="2" stroke="currentColor" stroke-width="2"/><rect x="9" y="9" width="6" height="6" stroke="currentColor" stroke-width="2"/></svg>
                    </div>
                    <div>
                        <div class="text-ink font-bold text-sm">Vues par des Clubs</div>
                        <div class="text-ink-soft text-xs mt-1">{{ $recentViewers->count() }} clubs intéressés +4</div>
                    </div>
                </div>
            </div>

            <!--<div class="mt-8 pt-6 border-t border-card-border">
                <h4 class="text-ink font-bold text-sm mb-5">Origines du trafic</h4>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-xs mb-2">
                            <span class="text-ink-soft">Europe de l'Ouest</span>
                            <span class="text-ink font-bold">65%</span>
                        </div>
                        <div class="w-full h-1.5 bg-sidebar rounded-full overflow-hidden">
                            <div class="h-full bg-accent rounded-full" style="width: 65%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs mb-2">
                            <span class="text-ink-soft">Amérique du Nord</span>
                            <span class="text-ink font-bold">20%</span>
                        </div>
                        <div class="w-full h-1.5 bg-sidebar rounded-full overflow-hidden">
                            <div class="h-full bg-gray-200 rounded-full" style="width: 20%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->

        {{-- Upcoming Schedule --}}
        <!--<div class="bg-card border border-card-border rounded-xl p-7 shadow-sm">
            <h3 class="text-ink font-bold text-sm tracking-wider mb-6 uppercase">Programme à venir</h3>

            <div class="space-y-4">
                <div class="flex items-center gap-4">
                    <div class="w-13 h-13 rounded-lg border border-card-border bg-sidebar flex flex-col items-center justify-center shrink-0" style="width:52px;height:52px;">
                        <span class="text-[10px] text-ink-soft font-bold uppercase tracking-wider">OCT</span>
                        <span class="text-xl text-ink font-bold leading-none mt-0.5">14</span>
                    </div>
                    <div>
                        <div class="text-ink font-bold text-sm">Match de Ligue U19</div>
                        <div class="text-ink-soft text-xs mt-1">vs FC Sion (Extérieur)</div>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-13 h-13 rounded-lg border border-card-border bg-sidebar flex flex-col items-center justify-center shrink-0" style="width:52px;height:52px;">
                        <span class="text-[10px] text-ink-soft font-bold uppercase tracking-wider">OCT</span>
                        <span class="text-xl text-ink font-bold leading-none mt-0.5">16</span>
                    </div>
                    <div>
                        <div class="text-ink font-bold text-sm">Tournoi de Détection</div>
                        <div class="text-ink-soft text-xs mt-1">Centre National d'Entraînement</div>
                    </div>
                </div>
            </div>
        </div>-->

    </div>
</div>

@endsection
