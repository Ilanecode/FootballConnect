@extends('layouts.app')

@section('title', "Conditions d'utilisation — Football Connect")
@section('page-title', "Conditions d'utilisation")

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <h1 class="font-display font-extrabold text-[28px] text-ink mb-2">Conditions Générales d'Utilisation</h1>
        <p class="text-sm text-ink-soft">Dernière mise à jour : {{ date('d/m/Y') }}</p>
    </div>

    <div class="bg-card border border-card-border rounded-2xl p-8 space-y-8 text-sm text-ink leading-[1.8]">

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">1. Objet</h2>
            <p class="text-ink-soft">
                Football Connect est une plateforme de scouting sportif permettant la mise en relation de footballeurs amateurs
                avec des recruteurs de clubs professionnels et des responsables de sélections nationales. Les présentes
                conditions régissent l'utilisation de la plateforme.
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">2. Inscription et comptes</h2>
            <ul class="space-y-3 text-ink-soft">
                <li><strong class="text-ink">Joueurs :</strong> L'inscription est gratuite. Vous devez avoir au moins 14 ans. Un abonnement Premium (350 FCFA/semaine) permet de rendre votre profil visible aux recruteurs.</li>
                <li><strong class="text-ink">Recruteurs :</strong> L'inscription et l'utilisation de la plateforme sont gratuites. L'accès est soumis à vérification d'identité professionnelle (document justificatif). Un recruteur vérifié a accès à l'ensemble des joueurs Premium et à la messagerie.</li>
                <li><strong class="text-ink">Administrateurs :</strong> Comptes internes uniquement, non accessibles à l'inscription publique.</li>
            </ul>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">3. Modèle économique</h2>
            <div class="space-y-3 text-ink-soft">
                <div class="bg-bg border border-card-border rounded-xl p-4">
                    <div class="font-bold text-ink mb-1">Joueurs — Visibilité Premium</div>
                    <p>350 FCFA par semaine. Permet de rendre votre profil visible et prioritaire auprès des recruteurs pendant 7 jours. Sans cet abonnement, vos photos, vidéos et votre profil détaillé ne sont pas accessibles aux recruteurs.</p>
                </div>
                <div class="bg-bg border border-card-border rounded-xl p-4">
                    <div class="font-bold text-ink mb-1">Recruteurs — Gratuit</div>
                    <p>Les recruteurs vérifiés (clubs et fédérations) accèdent gratuitement à la plateforme pour détecter les talents et les contacter.</p>
                </div>
            </div>
            <p class="text-ink-soft mt-3">Les paiements des joueurs sont effectués via GeniusPay (Wave, Orange Money, MTN Money, Moov Money). Aucun remboursement n'est possible après activation d'un abonnement.</p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">4. Contenu et comportement</h2>
            <p class="text-ink-soft mb-3">En utilisant Football Connect, vous vous engagez à :</p>
            <ul class="list-none space-y-2 text-ink-soft">
                @foreach([
                    'Fournir des informations exactes et à jour',
                    'Ne pas usurper l\'identité d\'un tiers',
                    'Ne pas publier de contenu illicite, offensant ou trompeur',
                    'Ne pas utiliser la plateforme à des fins commerciales non autorisées',
                    'Respecter la vie privée des autres utilisateurs',
                    'Ne pas contacter des joueurs à des fins autres que le recrutement sportif',
                ] as $item)
                    <li class="flex items-start gap-2">
                        <span class="text-accent mt-1 shrink-0">✓</span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">5. Modération et sanctions</h2>
            <p class="text-ink-soft">
                Football Connect se réserve le droit de supprimer tout contenu non conforme et de suspendre ou bannir
                tout compte en cas de violation des présentes conditions. Les recruteurs dont le justificatif n'est pas
                validé par notre équipe ne pourront pas accéder aux fonctionnalités de contact.
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">6. Propriété intellectuelle</h2>
            <p class="text-ink-soft">
                Le contenu que vous publiez (vidéos, photos, textes) reste votre propriété. En le publiant sur Football Connect,
                vous nous accordez une licence non exclusive pour l'afficher aux recruteurs dans le cadre du service.
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">7. Limitation de responsabilité</h2>
            <p class="text-ink-soft">
                Football Connect est une plateforme de mise en relation. Nous ne garantissons pas qu'un joueur sera contacté
                ou recruté. La décision finale d'engagement appartient entièrement aux clubs et fédérations. Nous ne sommes
                pas partie aux négociations contractuelles entre joueurs et recruteurs.
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">8. Modification des CGU</h2>
            <p class="text-ink-soft">
                Nous nous réservons le droit de modifier ces conditions à tout moment. Vous serez notifié de tout changement
                significatif. La poursuite de l'utilisation de la plateforme après notification vaut acceptation des nouvelles conditions.
            </p>
        </section>

        <div class="border-t border-card-border pt-6 flex flex-wrap gap-4">
            <a href="{{ route('legal.privacy') }}" class="text-sm text-accent hover:underline">Politique de confidentialité →</a>
            <a href="{{ route('legal.mentions') }}" class="text-sm text-ink-soft hover:text-ink transition-colors">Mentions légales →</a>
        </div>
    </div>
</div>
@endsection
