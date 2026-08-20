@extends('layouts.app')

@section('title', 'Signalements — Admin')
@section('page-title', 'Signalements')

@section('content')

<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="font-display font-extrabold tracking-tight text-[28px] leading-tight text-ink mb-1">Signalements</h1>
        <p class="text-sm text-ink-soft">Traitez les signalements soumis par les utilisateurs.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-ink-soft hover:text-ink border border-card-border hover:border-accent px-4 py-2 rounded-lg transition-colors">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Retour au dashboard
    </a>
</div>

{{-- Filtres --}}
<form method="GET" action="{{ route('admin.reports.index') }}"
    class="bg-card border border-card-border rounded-xl p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div>
        <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Statut</label>
        <select name="status"
            class="bg-bg border border-card-border rounded-lg px-3 py-2 text-sm text-ink outline-none focus:border-accent transition-colors appearance-none cursor-pointer">
            <option value="">Tous</option>
            <option value="open"     @selected(request('status') === 'open')>Ouverts</option>
            <option value="resolved" @selected(request('status') === 'resolved')>Résolus</option>
        </select>
    </div>
    <div>
        <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">Motif</label>
        <select name="reason"
            class="bg-bg border border-card-border rounded-lg px-3 py-2 text-sm text-ink outline-none focus:border-accent transition-colors appearance-none cursor-pointer">
            <option value="">Tous</option>
            @foreach (['Faux profil', 'Contenu inapproprié', 'Harcèlement', 'Spam', 'Autre'] as $reason)
                <option value="{{ $reason }}" @selected(request('reason') === $reason)>{{ $reason }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit"
        class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold uppercase tracking-[0.04em] font-mono transition-colors">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.5"/><path d="M21 21l-4-4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
        Filtrer
    </button>
</form>

@if ($reports->isEmpty())
    <div class="bg-card border border-card-border rounded-xl p-12 text-center">
        <div class="w-14 h-14 bg-accent-dim border border-accent/25 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" class="text-accent" stroke-width="2" stroke-linecap="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" class="text-accent" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h3 class="text-base font-bold text-ink mb-2">Aucun signalement</h3>
        <p class="text-sm text-ink-soft">Aucun signalement ne correspond à vos filtres.</p>
    </div>
@else
    <div class="space-y-4">
        @foreach ($reports as $report)
            <div class="bg-card border border-card-border rounded-xl p-5 {{ $report->status === 'open' ? 'border-l-[3px] border-l-red' : '' }} hover:bg-card-hover transition-colors">
                <div class="flex items-start justify-between gap-4 mb-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <span class="text-sm font-bold text-ink">{{ $report->reportedUser->name }}</span>
                            <span class="text-sm text-ink-soft">signalé par <span class="text-ink">{{ $report->reporter->name }}</span></span>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono text-xs bg-red/10 text-red border border-red/20 px-2 py-0.5 rounded-full">{{ $report->reason }}</span>
                            <span class="font-mono text-xs text-ink-soft">{{ $report->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <span class="font-mono text-xs px-2.5 py-1 rounded-full shrink-0 {{ $report->status === 'open' ? 'bg-brand-orange/10 text-brand-orange border border-brand-orange/20' : 'bg-accent-dim text-accent border border-accent/20' }}">
                        {{ $report->status === 'open' ? 'Ouvert' : 'Résolu' }}
                    </span>
                </div>

                @if ($report->details)
                    <p class="text-sm text-ink-soft bg-bg border border-card-border rounded-lg px-4 py-3 mb-4 leading-[1.6]">{{ $report->details }}</p>
                @endif

                @if ($report->status === 'open')
                    <form method="POST" action="{{ route('admin.reports.resolve', $report->id) }}"
                        class="flex flex-col sm:flex-row gap-2">
                        @csrf
                        <select name="action" required
                            class="bg-bg border border-card-border rounded-lg px-3 py-2 text-sm text-ink outline-none focus:border-accent transition-colors appearance-none cursor-pointer">
                            <option value="dismissed">Classer sans suite</option>
                            <option value="warned">Avertir l'utilisateur</option>
                            <option value="suspended">Suspendre le compte</option>
                            <option value="banned">Bannir définitivement</option>
                        </select>
                        <input type="text" name="resolution_note" maxlength="500"
                            placeholder="Note de résolution (optionnel)"
                            class="flex-1 bg-bg border border-card-border rounded-lg px-3 py-2 text-sm text-ink placeholder:text-ink-soft outline-none focus:border-accent transition-colors">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-brand-blue hover:opacity-90 text-white text-sm font-bold uppercase tracking-[0.04em] font-mono transition-opacity whitespace-nowrap">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Résoudre
                        </button>
                    </form>
                @else
                    <div class="flex items-center gap-2 text-sm text-ink-soft">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" class="text-accent" stroke-width="2" stroke-linecap="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" class="text-accent" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Résolu par <span class="text-ink mx-1">{{ $report->resolver->name ?? '—' }}</span>
                        le {{ optional($report->resolved_at)->format('d/m/Y') }}
                        @if ($report->resolution_note)
                            — <span class="italic">{{ $report->resolution_note }}</span>
                        @endif
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $reports->links() }}</div>
@endif

@endsection
