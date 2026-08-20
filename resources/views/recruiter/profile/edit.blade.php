@extends('layouts.app')

@section('title', 'Mon organisation — Football Connect')
@section('page-title', 'Mon organisation')

@section('content')

<div class="mb-6 flex items-end justify-between flex-wrap gap-4">
    <div>
        <h1 class="font-display font-extrabold tracking-tight text-[28px] leading-tight text-ink mb-1">Mon Organisation</h1>
        <p class="text-sm text-ink-soft">Mettez à jour vos informations pour rassurer les joueurs.</p>
    </div>
</div>

<div class="max-w-2xl">


    <div class="bg-card border border-card-border rounded-xl p-6">
        <form method="POST" action="{{ route('recruiter.profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Photo de profil --}}
            <div class="flex items-center gap-5 pb-5 border-b border-card-border">
                @if($profile->avatar)
                    <img src="{{ asset('storage/'.$profile->avatar) }}" class="w-20 h-20 rounded-[12px] bg-bg border border-card-border object-cover shrink-0" alt="{{ $user->name }}">
                @else
                    <div class="w-20 h-20 rounded-[12px] bg-accent-dim border border-accent/30 flex items-center justify-center text-2xl font-bold text-accent shrink-0 font-mono">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                
                <div class="flex-1">
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Changer la photo</label>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" 
                           class="block w-full text-sm text-ink-soft file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-card-border file:text-sm file:font-mono file:font-semibold file:text-ink-soft file:bg-bg file:cursor-pointer hover:file:border-accent hover:file:text-accent file:transition-colors">
                    <p class="text-xs text-ink-soft mt-1.5">JPG, PNG, WEBP — 2 Mo max.</p>
                </div>
            </div>

            {{-- Nom complet --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Nom complet *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors">
            </div>

            {{-- Club ou fédé --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Club ou fédération *</label>
                <input type="text" name="club_or_federation" value="{{ old('club_or_federation', $profile->club_or_federation) }}" required
                       placeholder="Ex: Paris Saint-Germain"
                       class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors">
            </div>

            {{-- Rôle et Pays --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Fonction *</label>
                    <input type="text" name="role_in_club" value="{{ old('role_in_club', $profile->role_in_club) }}" required 
                           placeholder="Ex: Scout, Directeur Sportif..."
                           class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors">
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Pays *</label>
                    <input type="text" name="country" value="{{ old('country', $profile->country) }}" required
                           placeholder="Ex: France"
                           class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors">
                </div>
            </div>

            {{-- Bio --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-2">Présentation</label>
                <textarea name="bio" rows="4" maxlength="800" placeholder="Décrivez votre rôle, ce que vous recherchez..."
                          class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors resize-none">{{ old('bio', $profile->bio) }}</textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold rounded-lg border-none cursor-pointer uppercase tracking-[0.05em] font-mono transition-colors">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
