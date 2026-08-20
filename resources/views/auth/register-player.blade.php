@extends('layouts.guest')

@section('title', 'Inscription joueur — Football Connect')

@section('content')
    <div class="mb-6">
        <h2 class="font-display font-extrabold text-[28px] leading-tight tracking-tight text-ink mb-1">Créer mon profil joueur</h2>
        <p class="text-sm text-ink-soft">Quelques infos pour démarrer votre CV sportif digital.</p>
    </div>

    <form method="POST" action="{{ route('auth.register-player.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Nom complet</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2 text-sm text-ink outline-none transition-colors focus:border-accent placeholder:text-ink-soft" placeholder="Prénom Nom">
        </div>

        <div>
            <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Adresse e-mail</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2 text-sm text-ink outline-none transition-colors focus:border-accent placeholder:text-ink-soft" placeholder="vous@exemple.com">
        </div>

        <div class="relative">
            <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Mot de passe</label>
            <div class="relative">
                <input type="password" name="password" id="password" required class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2 text-sm text-ink outline-none transition-colors focus:border-accent placeholder:text-ink-soft" placeholder="••••••••">
                <button type="button" onclick="togglePassword('password', 'eye-icon')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-ink-soft hover:text-ink transition-colors cursor-pointer">
                    <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </button>
            </div>
        </div>

        <script>
            function togglePassword(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
                if (input.type === "password") {
                    input.type = "text";
                    icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
                } else {
                    input.type = "password";
                    icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
                }
            }
        </script>

        <div class="flex items-start gap-2.5 mt-2 mb-5">
            <input type="checkbox" name="terms" id="terms" required class="w-[15px] h-[15px] accent-accent mt-0.5 shrink-0 cursor-pointer">
            <label for="terms" class="text-sm text-ink-soft cursor-pointer leading-[1.5]">
                J'accepte les <a href="#" class="text-accent hover:text-accent-hover transition-colors">conditions d'utilisation</a> et la <a href="#" class="text-accent hover:text-accent-hover transition-colors">politique de confidentialité</a> (RGPD).
            </label>
        </div>

        <button type="submit" class="block w-full py-3 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-semibold text-center border-none rounded-full cursor-pointer transition-colors">
            Créer mon profil joueur
        </button>
    </form>

    <div class="text-center mt-5 pt-5 border-t border-card-border">
        <p class="text-sm text-ink-soft">
            Déjà inscrit ?
            <a href="{{ route('auth.login') }}" class="text-accent font-semibold ml-1 hover:text-accent-hover transition-colors">Se connecter →</a>
        </p>
    </div>
@endsection