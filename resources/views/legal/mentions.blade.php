@extends('layouts.app')

@section('title', 'Mentions Légales — Football Connect')
@section('page-title', 'Mentions légales')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <h1 class="font-display font-extrabold text-[28px] text-ink mb-2">Mentions Légales</h1>
        <p class="text-sm text-ink-soft">Dernière mise à jour : {{ date('d/m/Y') }}</p>
    </div>

    <div class="bg-card border border-card-border rounded-2xl p-8 space-y-8 text-sm text-ink leading-[1.8]">

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">Éditeur de la plateforme</h2>
            <p class="text-ink-soft">
                <strong class="text-ink">Football Connect</strong><br>
                Plateforme de scouting sportif<br>
                Service de mise en relation footballeurs / recruteurs
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">Hébergement</h2>
            <p class="text-ink-soft">
                La plateforme Football Connect est hébergée sur des serveurs Cloud haute performance
                garantissant une lecture fluide des vidéos sans latence.
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">Traitement des paiements</h2>
            <p class="text-ink-soft">
                Les paiements sont traités par <strong class="text-ink">GeniusPay</strong>, opérateur de paiement mobile agréé.
                Football Connect ne stocke aucune donnée bancaire ou de carte de paiement.
                Moyens de paiement acceptés : Wave, Orange Money, MTN Money, Moov Money.
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">Propriété intellectuelle</h2>
            <p class="text-ink-soft">
                La marque "Football Connect", le logo et l'ensemble des éléments graphiques de la plateforme sont
                protégés par le droit de la propriété intellectuelle. Toute reproduction sans autorisation est interdite.
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">Données personnelles</h2>
            <p class="text-ink-soft">
                Conformément au Règlement Général sur la Protection des Données (RGPD), vous disposez d'un droit d'accès,
                de rectification et de suppression de vos données. Pour exercer ces droits, utilisez la messagerie
                intégrée de la plateforme.
            </p>
        </section>

        <div class="border-t border-card-border pt-6 flex flex-wrap gap-4">
            <a href="{{ route('legal.privacy') }}" class="text-sm text-accent hover:underline">Politique de confidentialité →</a>
            <a href="{{ route('legal.terms') }}" class="text-sm text-ink-soft hover:text-ink transition-colors">CGU →</a>
        </div>
    </div>
</div>
@endsection
