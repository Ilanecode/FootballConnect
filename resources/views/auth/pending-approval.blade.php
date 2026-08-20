@extends('layouts.guest')

@section('title', 'Demande en cours de validation — Football Connect')

@section('content')

{{-- Statut de la demande --}}
@php
    $status = $profile?->status ?? 'pending';
@endphp

@if ($status === 'rejected')
    {{-- ===== REJETÉ ===== --}}
    <div class="flex flex-col items-center text-center mb-6">
        <div class="w-16 h-16 rounded-full bg-red/10 border-2 border-red/30 flex items-center justify-center mb-4">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                <line x1="18" y1="6" x2="6" y2="18" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="6" y1="6" x2="18" y2="18" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
        </div>
        <h2 class="font-display font-extrabold text-[26px] leading-tight tracking-tight text-ink mb-2">
            Demande refusée
        </h2>
        <p class="text-sm text-ink-soft max-w-xs">
            Votre demande d'accès recruteur n'a pas pu être validée.
        </p>
    </div>

    @if ($profile?->rejection_reason)
        <div class="bg-red/5 border border-red/20 rounded-xl p-4 mb-5">
            <div class="flex items-start gap-3">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-red shrink-0 mt-0.5">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                    <path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <div>
                    <div class="font-mono text-xs uppercase tracking-[0.06em] text-red mb-1">Motif du refus</div>
                    <p class="text-sm text-ink-soft leading-[1.6]">{{ $profile->rejection_reason }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="space-y-3">
        <a href="{{ route('auth.register-recruiter') }}"
           class="flex items-center justify-center gap-2 w-full py-3 bg-brand-blue hover:opacity-90 text-[#0D1117] text-sm font-semibold rounded-full transition-opacity">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Soumettre une nouvelle demande
        </a>
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            <button type="submit"
                class="w-full py-2.5 text-sm text-ink-soft hover:text-ink border border-card-border hover:border-accent rounded-full transition-colors">
                Se déconnecter
            </button>
        </form>
    </div>

@else
    {{-- ===== EN ATTENTE ===== --}}
    <div class="flex flex-col items-center text-center mb-6">
        {{-- Icône animée --}}
        <div class="relative w-16 h-16 mb-4">
            <div class="absolute inset-0 rounded-full bg-brand-blue/15 animate-ping opacity-60"></div>
            <div class="relative w-16 h-16 rounded-full bg-brand-blue/10 border-2 border-brand-blue/30 flex items-center justify-center">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" class="text-brand-blue" stroke-width="2"/>
                    <path d="M12 6v6l4 2" stroke="currentColor" class="text-brand-blue" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </div>

        <div class="inline-flex items-center gap-1.5 bg-yellow-500/10 border border-yellow-500/25 rounded-full px-3 py-1 mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span>
            <span class="font-mono text-xs text-yellow-400 uppercase tracking-[0.08em]">En attente de validation</span>
        </div>

        <h2 class="font-display font-extrabold text-[26px] leading-tight tracking-tight text-ink mb-2">
            Demande bien reçue !
        </h2>
        <p class="text-sm text-ink-soft max-w-xs leading-[1.7]">
            Notre équipe examine votre dossier. Vous serez notifié dès qu'une décision sera prise.
        </p>
    </div>

    {{-- Récapitulatif de la demande --}}
    @if ($profile)
        <div class="bg-card border border-card-border rounded-xl p-4 mb-5 space-y-3">
            <div class="font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-2">Récapitulatif de votre demande</div>

            <div class="flex items-center justify-between py-2 border-b border-card-border">
                <span class="text-sm text-ink-soft">Nom</span>
                <span class="text-sm text-ink font-medium">{{ $user?->name }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-card-border">
                <span class="text-sm text-ink-soft">Club / Fédération</span>
                <span class="text-sm text-ink font-medium">{{ $profile->club_or_federation }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-card-border">
                <span class="text-sm text-ink-soft">Rôle</span>
                <span class="text-sm text-ink font-medium">{{ $profile->role_in_club }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-card-border">
                <span class="text-sm text-ink-soft">Pays</span>
                <span class="text-sm text-ink font-medium">{{ $profile->country }}</span>
            </div>
            <div class="flex items-center justify-between py-2">
                <span class="text-sm text-ink-soft">Document</span>
                <span class="inline-flex items-center gap-1.5 text-sm text-accent font-medium">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Transmis
                </span>
            </div>
        </div>
    @endif

    {{-- Info délai --}}
    <div class="flex items-start gap-3 bg-brand-blue/5 border border-brand-blue/15 rounded-xl p-4 mb-5">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-brand-blue shrink-0 mt-0.5">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
            <path d="M12 6v6l4 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <p class="text-sm text-ink-soft leading-[1.7]">
            La validation prend généralement <strong class="text-brand-blue font-semibold">moins de 48h</strong>.
            Vous recevrez une notification dans l'application dès qu'une décision sera prise.
        </p>
    </div>

    <form method="POST" action="{{ route('auth.logout') }}">
        @csrf
        <button type="submit"
            class="w-full py-2.5 text-sm text-ink-soft hover:text-ink border border-card-border hover:border-accent rounded-full transition-colors">
            Se déconnecter
        </button>
    </form>
@endif

@endsection
