@extends('layouts.app')

@section('title', 'Visibilité Premium — Football Connect')
@section('page-title', 'Visibilité Premium')

@section('content')

{{-- Header --}}
<div class="mb-6 flex items-center justify-between">
    <a href="{{ route('player.dashboard') }}" class="text-sm font-bold text-ink-soft hover:text-ink font-mono uppercase tracking-[0.05em] flex items-center gap-2 transition-colors mb-4">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Retour
    </a>
</div>

<div class="mb-12 text-center max-w-2xl mx-auto">
    <h1 class="font-display font-extrabold tracking-tight text-[36px] md:text-[42px] leading-tight text-ink mb-3">
        Augmente ta visibilité
    </h1>
    <p class="text-base text-ink-soft font-medium leading-relaxed">
        Passe en Premium pour rendre tes photos et vidéos visibles auprès des recruteurs et des clubs.
    </p>
</div>

{{-- Pricing Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl mx-auto mb-16 relative z-10">

    {{-- Standard --}}
    <div class="bg-card border border-card-border rounded-3xl p-8 shadow-[0_8px_30px_rgba(16,36,26,0.06)] flex flex-col mt-4 md:mt-8">
        <div class="text-xl font-display font-bold text-ink mb-1">Standard</div>
        <div class="font-display font-extrabold text-[36px] text-ink mb-8 leading-none">Gratuit</div>

        <ul class="space-y-4 mb-8 flex-1">
            <li class="flex items-start gap-3 text-sm text-ink">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-accent shrink-0 mt-0.5"><path d="M5 12l4 4 10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Profil de base
            </li>
            <li class="flex items-start gap-3 text-sm text-ink">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-brand-orange shrink-0 mt-0.5">
                    <rect x="5" y="11" width="14" height="9" rx="2" stroke="currentColor" stroke-width="2"/>
                    <path d="M8 11V7a4 4 0 0 1 8 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span class="text-brand-orange font-bold">Photos et vidéos masquées</span>&nbsp;pour les recruteurs
            </li>
        </ul>

        <button disabled class="w-full py-3.5 rounded-xl border-2 border-card-border bg-sidebar text-ink font-bold text-sm uppercase tracking-[0.05em] font-mono cursor-not-allowed">
            Actuel
        </button>
    </div>

    {{-- Premium 1 semaine (Highlighted, offre unique) --}}
    <div class="bg-card border-2 border-[#E8A146] rounded-3xl p-8 shadow-[0_12px_40px_rgba(232,161,70,0.15)] flex flex-col relative transform md:-translate-y-4 z-20">
        {{-- Crown --}}
        <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-card p-1 rounded-full">
            <div class="w-10 h-10 bg-[#E8A146]/20 rounded-full flex items-center justify-center">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="#E8A146" stroke-width="2" stroke-linejoin="round"/></svg>
            </div>
        </div>

        <div class="text-xl font-display font-bold text-ink mb-1 mt-2 text-center">Visibilité Premium</div>
        <div class="font-display font-extrabold text-[36px] text-accent mb-1 leading-none text-center">350 FCFA</div>
        <div class="text-xs font-mono uppercase tracking-[0.05em] text-ink-soft text-center mb-8">Paiement unique · 1 semaine</div>

        <ul class="space-y-4 mb-8 flex-1">
            <li class="flex items-start gap-3 text-sm text-ink">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-accent shrink-0 mt-0.5"><path d="M5 12l4 4 10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span class="font-bold">Photos et vidéos visibles par les recruteurs</span>
            </li>
            <li class="flex items-start gap-3 text-sm text-ink">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-accent shrink-0 mt-0.5"><path d="M5 12l4 4 10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Vues illimitées
            </li>
            <li class="flex items-start gap-3 text-sm text-ink">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-accent shrink-0 mt-0.5"><path d="M5 12l4 4 10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Badge Premium
            </li>
            <li class="flex items-start gap-3 text-sm text-ink">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-accent shrink-0 mt-0.5"><path d="M5 12l4 4 10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Accès aux statistiques
            </li>
            <li class="flex items-start gap-3 text-sm text-ink">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-accent shrink-0 mt-0.5"><path d="M5 12l4 4 10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Support prioritaire
            </li>
        </ul>

        <form method="POST" action="{{ route('premium.initiate') }}">
            @csrf
            <button type="submit" class="w-full py-3.5 rounded-xl bg-accent hover:bg-accent-hover text-[#0D1117] font-bold text-sm uppercase tracking-[0.05em] font-mono transition-colors shadow-[0_4px_14px_rgba(57,211,83,0.25)]">
                Choisir ce plan
            </button>
        </form>
    </div>

</div>

{{-- Payment Methods --}}
<div class="text-center pb-8">
    <p class="text-xs font-mono uppercase tracking-[0.1em] text-ink-soft mb-4">Paiement sécurisé avec</p>
    <div class="flex items-center justify-center gap-6 flex-wrap opacity-60 grayscale hover:grayscale-0 transition-all duration-300">

        {{-- Orange Money --}}
        <div class="flex items-center gap-1.5 bg-black px-3 py-1.5 rounded-lg border border-white/10">
            <div class="w-6 h-6 bg-[#FF6600] rounded-sm flex items-center justify-center">
                <div class="w-3 h-3 bg-white rounded-sm"></div>
            </div>
            <div class="flex flex-col leading-none">
                <span class="text-[10px] font-bold text-[#FF6600] uppercase tracking-wider">Orange</span>
                <span class="text-[11px] font-bold text-white uppercase tracking-wider">Money</span>
            </div>
        </div>

        {{-- MTN MoMo --}}
        <div class="flex items-center bg-[#FFCC00] px-3 py-1.5 rounded-full border border-white/10">
            <div class="flex items-center gap-1">
                <span class="text-[13px] font-black text-[#000000] tracking-tighter">MTN</span>
                <div class="w-4 h-4 bg-white rounded-full flex items-center justify-center">
                    <span class="text-[8px] font-bold text-[#000000]">m</span>
                </div>
                <span class="text-[12px] font-bold text-[#000000]">MoMo</span>
            </div>
        </div>

        {{-- Wave --}}
        <div class="flex items-center bg-[#15c5f8] px-3 py-1.5 rounded-xl border border-white/10">
            <div class="flex items-center gap-1.5">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-white shrink-0">
                    <!-- Silhouette pingouin -->
                    <path d="M12 2C8.5 2 6 5 6 10.5V18C6 20.2 7.8 22 10 22H14C16.2 22 18 20.2 18 18V10.5C18 5 15.5 2 12 2Z" fill="currentColor"/>
                    <!-- Ventre blanc (ici de la couleur du fond bleu) -->
                    <path d="M8 11C8 8.5 9.5 7 12 7C14.5 7 16 8.5 16 11V18C16 19.1 15.1 20 14 20H10C8.9 20 8 19.1 8 18V11Z" fill="#15c5f8"/>
                    <!-- Yeux -->
                    <circle cx="10" cy="11" r="1.5" fill="white"/>
                    <circle cx="14" cy="11" r="1.5" fill="white"/>
                    <!-- Bec -->
                    <path d="M11 13H13L12 15L11 13Z" fill="#FFCC00"/>
                </svg>
                <span class="text-[14px] font-black text-white tracking-wide">Wave</span>
            </div>
        </div>

        {{-- Moov Money --}}
        <div class="flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-lg border border-white/10">
            <div class="flex items-center">
                <span class="text-[14px] font-black text-[#0055A5] italic pr-0.5">moov</span>
                <span class="text-[12px] font-bold text-[#FF6600] uppercase">money</span>
            </div>
        </div>

        {{-- GeniusPay --}}
        <div class="flex items-center gap-1 bg-[#1A1A1A] px-3 py-1.5 rounded-lg border border-white/10">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-accent">
                <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <span class="text-[14px] font-bold text-white tracking-wide">Genius<span class="text-accent">Pay</span></span>
        </div>

    </div>
</div>

@endsection