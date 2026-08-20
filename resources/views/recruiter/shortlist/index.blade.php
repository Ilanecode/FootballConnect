@extends('layouts.app')

@section('title', 'Ma Shortlist — Football Connect')
@section('page-title', 'Ma Shortlist')

@section('content')

<div class="mb-6 flex items-end justify-between flex-wrap gap-4">
    <div>
        <h1 class="font-display font-extrabold tracking-tight text-[32px] leading-tight text-ink mb-1">Ma Shortlist</h1>
        <p class="text-sm text-ink-soft">Gérez les profils qui vous intéressent et ajoutez des notes privées.</p>
    </div>
    <div class="flex items-center gap-4">
        <div class="font-mono text-xs font-bold text-accent uppercase tracking-[0.05em]">
            {{ $shortlistEntries->count() }} JOUEUR(S)
        </div>
        <a href="{{ route('recruiter.search.index') }}" class="bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold px-5 py-2.5 rounded-lg no-underline font-mono uppercase tracking-[0.05em] transition-colors flex items-center gap-2">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            Rechercher
        </a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse ($shortlistEntries as $entry)
        @php $player = $entry->playerProfile; @endphp
        <div class="bg-card border border-card-border rounded-xl p-5 flex flex-col transition-all hover:border-accent hover:-translate-y-1 hover:shadow-[0_8px_24px_rgba(0,0,0,0.2)]">
            
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    @if($player->avatar)
                        <img src="{{ asset('storage/'.$player->avatar) }}" alt="{{ $player->user->name }}" class="w-12 h-12 rounded-[10px] bg-bg border border-card-border object-cover shrink-0">
                    @else
                        <div class="w-12 h-12 rounded-[10px] bg-accent-dim border border-accent/30 flex items-center justify-center text-lg font-bold text-accent shrink-0 font-mono">
                            {{ strtoupper(substr($player->user->name, 0, 1)) }}
                        </div>
                    @endif
                    
                    <div>
                        <a href="{{ route('player.profile.show', $player->id) }}" class="text-base font-bold text-ink no-underline mb-0 block hover:text-accent transition-colors">{{ $player->user->name }}</a>
                        <div class="text-xs text-ink-soft">{{ $player->age }} ans · {{ $player->nationality }}</div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-1.5 mb-5">
                <span class="bg-accent/10 border border-accent/30 text-accent font-bold text-xs px-1.5 py-0.5 rounded font-mono">{{ $player->position_main }}</span>
                @if($player->position_secondary)
                    <span class="bg-bg border border-card-border text-ink-soft text-xs px-1.5 py-0.5 rounded font-mono">{{ $player->position_secondary }}</span>
                @endif
                <span class="bg-bg border border-card-border text-ink-soft text-xs px-1.5 py-0.5 rounded font-mono">{{ $player->height }}cm</span>
                <span class="bg-bg border border-card-border text-ink-soft text-xs px-1.5 py-0.5 rounded font-mono">{{ $player->strong_foot }}</span>
            </div>

            <form method="POST" action="{{ route('recruiter.shortlist.notes', $entry->id) }}" class="flex-1 bg-bg border border-card-border rounded-lg p-3.5 mb-5 flex flex-col focus-within:border-accent focus-within:ring-1 focus-within:ring-accent/50 transition-all">
                @csrf
                @method('PATCH')
                <div class="font-mono text-xs text-ink-soft uppercase tracking-[0.05em] mb-2 flex justify-between items-center">
                    <span>Notes de scouting privées</span>
                    <button type="submit" class="bg-transparent border-none text-accent font-mono text-xs font-bold cursor-pointer px-2 py-1 rounded hover:bg-accent-dim transition-colors uppercase">Sauver</button>
                </div>
                <textarea name="notes" class="w-full flex-1 bg-transparent border-none text-ink text-sm font-sans resize-y min-h-[70px] outline-none placeholder:text-ink-soft/40" placeholder="Ajoutez vos impressions, points forts, axes d'amélioration...">{{ $entry->notes }}</textarea>
            </form>

            <div class="flex gap-2 pt-4 border-t border-card-border mt-auto">
                <a href="{{ route('player.profile.show', $player->id) }}" class="flex-1 py-2.5 rounded-lg text-xs font-bold text-center no-underline cursor-pointer transition-colors border border-card-border bg-bg text-ink hover:border-accent hover:text-accent uppercase tracking-[0.05em] font-mono">
                    Profil complet
                </a>
                
                <form method="POST" action="{{ route('recruiter.shortlist.toggle') }}" class="flex-1" onsubmit="return confirm('Retirer ce joueur de votre shortlist ? Les notes seront conservées si vous le rajoutez plus tard.');">
                    @csrf
                    <input type="hidden" name="player_profile_id" value="{{ $player->id }}">
                    <button type="submit" class="w-full py-2.5 rounded-lg text-xs font-bold text-center cursor-pointer transition-colors border border-red/20 bg-red/5 text-red hover:bg-red hover:border-red hover:text-white uppercase tracking-[0.05em] font-mono">
                        Retirer
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full py-16 px-5 text-center bg-card border border-dashed border-card-border rounded-xl">
            <div class="w-16 h-16 rounded-2xl bg-bg border border-card-border flex items-center justify-center mx-auto mb-4 text-ink-soft opacity-60">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            </div>
            <h3 class="text-lg font-bold text-ink mb-2">Votre shortlist est vide</h3>
            <p class="text-sm text-ink-soft max-w-sm mx-auto mb-6">Sauvegardez les profils intéressants lors de vos recherches pour les retrouver ici et ajouter des notes privées.</p>
            <a href="{{ route('recruiter.search.index') }}" class="inline-flex items-center gap-2 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold px-6 py-3 rounded-lg no-underline uppercase font-mono tracking-[0.05em] transition-colors">
                Lancer une recherche
            </a>
        </div>
    @endforelse
</div>

@endsection
