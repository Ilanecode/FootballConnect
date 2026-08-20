@extends('layouts.app')

@section('title', 'Politique de Confidentialité — Football Connect')
@section('page-title', 'Politique de confidentialité')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <h1 class="font-display font-extrabold text-[28px] text-ink mb-2">Politique de Confidentialité</h1>
        <p class="text-sm text-ink-soft">Dernière mise à jour : {{ date('d/m/Y') }}</p>
    </div>

    <div class="bg-card border border-card-border rounded-2xl p-8 space-y-8 text-sm text-ink leading-[1.8]">

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">1. Responsable du traitement</h2>
            <p class="text-ink-soft">
                Football Connect est responsable du traitement de vos données personnelles. Pour toute question relative à vos données,
                vous pouvez nous contacter via la messagerie intégrée à la plateforme.
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">2. Données collectées</h2>
            <p class="text-ink-soft mb-3">Nous collectons les données suivantes :</p>
            <ul class="list-none space-y-2 text-ink-soft">
                @foreach([
                    'Données d\'identité : nom, prénom, adresse e-mail, date de naissance',
                    'Données de profil sportif : poste, nationalité, taille, poids, pied fort, historique en club',
                    'Contenus multimédias : vidéos d\'exploits, photos de profil et en action',
                    'Données de connexion : adresse IP, logs de connexion, horodatages',
                    'Données de paiement : référence de transaction (aucun numéro de carte n\'est stocké)',
                    'Pour les recruteurs : document justificatif d\'appartenance à un club ou une fédération',
                ] as $item)
                    <li class="flex items-start gap-2">
                        <span class="text-accent mt-1 shrink-0">→</span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">3. Finalités du traitement</h2>
            <p class="text-ink-soft mb-3">Vos données sont utilisées pour :</p>
            <ul class="list-none space-y-2 text-ink-soft">
                @foreach([
                    'Créer et gérer votre compte utilisateur',
                    'Permettre la mise en relation entre joueurs et recruteurs',
                    'Gérer les paiements de visibilité Premium (350 FCFA)',
                    'Assurer la sécurité et prévenir la fraude',
                    'Respecter nos obligations légales',
                ] as $item)
                    <li class="flex items-start gap-2">
                        <span class="text-accent mt-1 shrink-0">→</span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">4. Protection des mineurs</h2>
            <p class="text-ink-soft">
                Conformément au RGPD, nous n'acceptons pas les inscriptions de personnes âgées de moins de 14 ans.
                Un contrôle est effectué lors de l'inscription via la date de naissance. Si nous découvrons qu'un
                utilisateur mineur (de moins de 14 ans) s'est inscrit, son compte sera supprimé immédiatement.
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">5. Durée de conservation</h2>
            <ul class="list-none space-y-2 text-ink-soft">
                <li class="flex items-start gap-2"><span class="text-accent mt-1 shrink-0">→</span><span>Données de compte actif : durée de la relation contractuelle</span></li>
                <li class="flex items-start gap-2"><span class="text-accent mt-1 shrink-0">→</span><span>Données de compte supprimé : 3 ans maximum après suppression</span></li>
                <li class="flex items-start gap-2"><span class="text-accent mt-1 shrink-0">→</span><span>Documents justificatifs recruteurs : 1 an après validation</span></li>
                <li class="flex items-start gap-2"><span class="text-accent mt-1 shrink-0">→</span><span>Données de paiement : 5 ans (obligations comptables)</span></li>
            </ul>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">6. Vos droits</h2>
            <p class="text-ink-soft mb-3">Conformément au RGPD, vous disposez des droits suivants :</p>
            <ul class="list-none space-y-2 text-ink-soft">
                @foreach([
                    'Droit d\'accès à vos données personnelles',
                    'Droit de rectification des données inexactes',
                    'Droit à l\'effacement (droit à l\'oubli)',
                    'Droit à la portabilité de vos données',
                    'Droit d\'opposition au traitement',
                    'Droit à la limitation du traitement',
                ] as $item)
                    <li class="flex items-start gap-2">
                        <span class="text-accent mt-1 shrink-0">→</span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="text-ink-soft mt-3">Pour exercer ces droits, contactez-nous via la messagerie de la plateforme.</p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">7. Cookies</h2>
            <p class="text-ink-soft">
                Nous utilisons des cookies essentiels au fonctionnement de la plateforme (session, sécurité CSRF).
                Aucun cookie de tracking ou publicitaire tiers n'est utilisé.
            </p>
        </section>

        <section>
            <h2 class="font-display font-bold text-lg text-ink mb-3">8. Sécurité</h2>
            <p class="text-ink-soft">
                Vos données sont stockées sur des serveurs sécurisés. Les mots de passe sont hachés (bcrypt).
                Les communications sont chiffrées via HTTPS. Les documents justificatifs des recruteurs sont
                stockés dans un espace privé non accessible publiquement.
            </p>
        </section>

        <div class="border-t border-card-border pt-6 flex flex-wrap gap-4">
            <a href="{{ route('legal.terms') }}" class="text-sm text-accent hover:underline">Conditions d'utilisation →</a>
            <a href="{{ route('legal.mentions') }}" class="text-sm text-ink-soft hover:text-ink transition-colors">Mentions légales →</a>
        </div>
    </div>
</div>
@endsection
