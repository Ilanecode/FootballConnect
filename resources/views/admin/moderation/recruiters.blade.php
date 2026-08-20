@extends('layouts.app')

@section('title', 'Recruteurs à valider — Admin')
@section('page-title', 'Recruteurs à valider')

@section('content')

<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="font-display font-extrabold tracking-tight text-[28px] leading-tight text-ink mb-1">Recruteurs à valider</h1>
        <p class="text-sm text-ink-soft">Vérifiez les justificatifs et approuvez ou rejetez les demandes.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-ink-soft hover:text-ink border border-card-border hover:border-accent px-4 py-2 rounded-lg transition-colors">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Retour au dashboard
    </a>
</div>

@if ($recruiters->isEmpty())
    <div class="bg-card border border-card-border rounded-xl p-12 text-center">
        <div class="w-14 h-14 bg-accent-dim border border-accent/25 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" class="text-accent" stroke-width="2" stroke-linecap="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" class="text-accent" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h3 class="text-base font-bold text-ink mb-2">Tout est à jour !</h3>
        <p class="text-sm text-ink-soft">Aucune demande de recruteur en attente.</p>
    </div>
@else
    <div class="space-y-4">
        @foreach ($recruiters as $recruiter)
            <div class="bg-card border border-card-border rounded-xl p-5 hover:border-brand-blue/40 transition-colors">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-4">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-brand-blue/10 border border-brand-blue/25 flex items-center justify-center text-base font-bold text-brand-blue shrink-0 font-mono">
                            {{ strtoupper(substr($recruiter->club_or_federation ?? 'R', 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-base font-bold text-ink mb-0.5">{{ $recruiter->user->name }}</div>
                            <div class="text-sm text-ink-soft">{{ $recruiter->club_or_federation }} — {{ $recruiter->role_in_club }}</div>
                            <div class="flex items-center gap-3 mt-1.5">
                                <span class="font-mono text-xs text-ink-soft">{{ $recruiter->user->email }}</span>
                                @if($recruiter->country)
                                <span class="font-mono text-xs bg-card-hover border border-card-border text-ink-soft px-2 py-0.5 rounded-full">{{ $recruiter->country }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.moderation.recruiters.proof', $recruiter->id) }}" target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-brand-blue/40 text-brand-blue text-sm font-medium hover:bg-brand-blue/10 whitespace-nowrap transition-colors">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><polyline points="14 2 14 8 20 8" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                        Voir le justificatif
                    </a>
                </div>

                @if ($recruiter->bio)
                    <p class="text-sm text-ink-soft bg-bg border border-card-border rounded-lg px-4 py-3 mb-4 leading-[1.6]">{{ $recruiter->bio }}</p>
                @endif

                <div class="flex flex-col sm:flex-row gap-3">
                    <form method="POST" action="{{ route('admin.moderation.recruiters.approve', $recruiter->id) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold uppercase tracking-[0.04em] font-mono transition-colors">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Approuver
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.moderation.recruiters.reject', $recruiter->id) }}" class="flex-1 flex gap-2"
                        onsubmit="return document.getElementById('reason-{{ $recruiter->id }}').value.trim() !== '';">
                        @csrf
                        <input type="text" id="reason-{{ $recruiter->id }}" name="rejection_reason" required maxlength="500"
                            placeholder="Motif du rejet (obligatoire)..."
                            class="flex-1 bg-bg border border-card-border rounded-lg px-4 py-2 text-sm text-ink placeholder:text-ink-soft outline-none focus:border-red/50 transition-colors">
                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2 rounded-lg border border-red/40 text-red text-sm font-bold hover:bg-red/10 transition-colors font-mono uppercase tracking-[0.04em]">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><line x1="18" y1="6" x2="6" y2="18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><line x1="6" y1="6" x2="18" y2="18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                            Rejeter
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $recruiters->links() }}</div>
@endif

@endsection
