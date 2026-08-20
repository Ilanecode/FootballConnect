@extends('layouts.guest')
 
@section('title', 'Créer un compte — Football Connect')
 
@section('content')
    <div class="mb-7">
        <h2 class="font-display font-extrabold text-[32px] leading-tight tracking-tight text-ink mb-1.5">Créer un compte</h2>
        <p class="text-sm text-ink-soft">Dites-nous qui vous êtes pour personnaliser votre inscription.</p>
    </div>
 
    <div class="flex flex-col gap-3 mb-6">
 
        {{-- Joueur --}}
        <a href="{{ route('auth.register-player') }}" class="group flex items-center gap-3.5 bg-bg border border-card-border hover:border-accent hover:bg-accent/5 rounded-xl p-5 transition-colors">
            <div class="w-12 h-12 rounded-xl bg-accent-dim border border-accent/30 flex items-center justify-center shrink-0">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" class="text-accent" stroke-width="1.8"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" stroke="currentColor" class="text-accent" stroke-width="1.8" stroke-linecap="round"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-base font-bold text-ink mb-1 group-hover:text-accent transition-colors">Je suis joueur</div>
                <div class="text-sm text-ink-soft">Créer ma vitrine et être repéré par des recruteurs</div>
            </div>
            <div class="w-8 h-8 rounded-lg bg-accent flex items-center justify-center shrink-0 opacity-50 group-hover:opacity-100 transition-opacity">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M9 6l6 6-6 6" stroke="#0D1117" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        </a>
 
        {{-- Recruteur --}}
        <a href="{{ route('auth.register-recruiter') }}" class="group flex items-center gap-3.5 bg-bg border border-card-border hover:border-brand-blue hover:bg-brand-blue/5 rounded-xl p-5 transition-colors">
            <div class="w-12 h-12 rounded-xl bg-brand-blue/10 border border-brand-blue/30 flex items-center justify-center shrink-0">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" class="text-brand-blue" stroke-width="1.8"/><path d="M21 21l-4-4" stroke="currentColor" class="text-brand-blue" stroke-width="1.8" stroke-linecap="round"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-base font-bold text-ink mb-1 group-hover:text-brand-blue transition-colors">Je suis recruteur</div>
                <div class="text-sm text-ink-soft">Club professionnel ou fédération nationale</div>
            </div>
            <div class="w-8 h-8 rounded-lg bg-brand-blue flex items-center justify-center shrink-0 opacity-50 group-hover:opacity-100 transition-opacity">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M9 6l6 6-6 6" stroke="#0D1117" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        </a>
        {{-- Administrateur (connexion uniquement, pas de création de compte) --}}
        <a href="{{ route('auth.admin-login') }}" class="group flex items-center gap-3.5 bg-bg border border-card-border hover:border-ink-soft hover:bg-ink-soft/5 rounded-xl p-5 transition-colors">
            <div class="w-12 h-12 rounded-xl bg-ink-soft/10 border border-ink-soft/30 flex items-center justify-center shrink-0">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 2l7 3.5v5c0 5-3 9-7 11-4-2-7-6-7-11v-5L12 2z" stroke="currentColor" class="text-ink-soft" stroke-width="1.8" stroke-linejoin="round"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-base font-bold text-ink mb-1 group-hover:text-ink-soft transition-colors">Je suis administrateur</div>
                <div class="text-sm text-ink-soft">Accéder au back-office de gestion de la plateforme</div>
            </div>
            <div class="w-8 h-8 rounded-lg bg-ink-soft flex items-center justify-center shrink-0 opacity-50 group-hover:opacity-100 transition-opacity">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M9 6l6 6-6 6" stroke="#0D1117" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        </a>
    </div>
 
    <div class="text-center pt-4 border-t border-card-border">
        <p class="text-sm text-ink-soft">
            Déjà inscrit ?
            <a href="{{ route('auth.login') }}" class="text-accent font-semibold ml-1 hover:text-accent-hover transition-colors">Se connecter →</a>
        </p>
    </div>
@endsection