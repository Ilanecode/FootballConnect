@extends('layouts.app')

@section('title', 'Utilisateurs — Admin')
@section('page-title', 'Gestion des utilisateurs')

@section('content')

{{-- Header + Filtres --}}
<div class="mb-6">
    <h1 class="font-display font-extrabold tracking-tight text-[28px] leading-tight text-ink mb-1">Gestion des utilisateurs</h1>
    <p class="text-sm text-ink-soft mb-5">Recherchez, filtrez et gérez les comptes de la plateforme.</p>

    <form method="GET" action="{{ route('admin.users.index') }}"
        class="bg-card border border-card-border rounded-xl p-4 flex flex-wrap gap-3 items-end">
        <div>
            <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Rôle</label>
            <select name="role"
                class="bg-bg border border-card-border rounded-lg px-3 py-2 text-sm text-ink outline-none focus:border-accent transition-colors appearance-none cursor-pointer">
                <option value="">Tous</option>
                <option value="player"    @selected(request('role') === 'player')>Joueur</option>
                <option value="recruiter" @selected(request('role') === 'recruiter')>Recruteur</option>
                <option value="admin"     @selected(request('role') === 'admin')>Admin</option>
            </select>
        </div>
        <div class="flex-1 min-w-[220px]">
            <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Recherche (nom ou email)</label>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Rechercher..."
                class="w-full bg-bg border border-card-border rounded-lg px-3 py-2 text-sm text-ink placeholder:text-ink-soft outline-none focus:border-accent transition-colors">
        </div>
        <button type="submit"
            class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold uppercase tracking-[0.04em] font-mono transition-colors">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.5"/><path d="M21 21l-4-4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            Filtrer
        </button>
    </form>
</div>

{{-- Table --}}
<div class="bg-card border border-card-border rounded-xl overflow-x-auto">
    <table class="w-full min-w-[600px]">
        <thead>
            <tr class="border-b border-card-border bg-sidebar">
                <th class="py-3 px-5 text-left font-mono text-xs uppercase tracking-[0.1em] text-ink-soft">Nom</th>
                <th class="py-3 px-5 text-left font-mono text-xs uppercase tracking-[0.1em] text-ink-soft hidden md:table-cell">Email</th>
                <th class="py-3 px-5 text-left font-mono text-xs uppercase tracking-[0.1em] text-ink-soft">Rôle</th>
                <th class="py-3 px-5 text-left font-mono text-xs uppercase tracking-[0.1em] text-ink-soft">Statut</th>
                <th class="py-3 px-5 text-left font-mono text-xs uppercase tracking-[0.1em] text-ink-soft">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-card-border">
            @foreach ($users as $user)
                <tr class="hover:bg-card-hover transition-colors">
                    <td class="py-3 px-5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-accent-dim border border-accent/20 flex items-center justify-center text-sm font-bold text-accent shrink-0 font-mono">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-semibold text-ink">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="py-3 px-5 hidden md:table-cell">
                        <span class="text-sm text-ink-soft">{{ $user->email }}</span>
                    </td>
                    <td class="py-3 px-5">
                        @php
                            $roleColors = [
                                'player'    => 'bg-accent-dim text-accent border-accent/20',
                                'recruiter' => 'bg-brand-blue/10 text-brand-blue border-brand-blue/20',
                                'admin'     => 'bg-red/10 text-red border-red/20',
                            ];
                            $roleColor = $roleColors[$user->role] ?? 'bg-card-hover text-ink-soft border-card-border';
                        @endphp
                        <span class="font-mono text-xs px-2 py-0.5 rounded-full border {{ $roleColor }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="py-3 px-5">
                        @if ($user->is_banned)
                            <span class="font-mono text-xs px-2 py-0.5 rounded-full bg-red/10 text-red border border-red/20">Banni</span>
                        @elseif ($user->is_suspended)
                            <span class="font-mono text-xs px-2 py-0.5 rounded-full bg-brand-orange/10 text-brand-orange border border-brand-orange/20">Suspendu</span>
                        @else
                            <span class="font-mono text-xs px-2 py-0.5 rounded-full bg-accent-dim text-accent border border-accent/20">Actif</span>
                        @endif
                    </td>
                    <td class="py-3 px-5">
                        @if ($user->id !== auth()->id())
                            <div class="flex items-center gap-3">
                                <form method="POST" action="{{ route('admin.users.toggle-status', $user->id) }}"
                                    onsubmit="return confirm('Confirmer ce changement de statut ?');">
                                    @csrf
                                    <button type="submit"
                                        class="text-sm font-semibold transition-colors {{ $user->is_suspended ? 'text-accent hover:text-accent-hover' : 'text-brand-orange hover:text-orange-400' }}">
                                        {{ $user->is_suspended ? 'Réactiver' : 'Suspendre' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ? Cette action est irréversible.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-sm font-semibold text-red hover:text-red/80 transition-colors">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-sm text-ink-soft font-mono">—</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $users->links() }}</div>

@endsection
