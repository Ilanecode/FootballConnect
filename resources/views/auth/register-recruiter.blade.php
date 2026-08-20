@extends('layouts.guest')

@section('title', 'Inscription recruteur — Football Connect')

@section('content')
    <div class="mb-6">
        <div class="inline-flex items-center gap-1.5 bg-brand-blue/10 border border-brand-blue/25 rounded-md px-2.5 py-1 mb-3">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" class="text-brand-blue" stroke-width="2" stroke-linejoin="round"/></svg>
            <span class="font-mono text-xs text-brand-blue uppercase tracking-[0.08em]">Accès vérifié requis</span>
        </div>
        <h2 class="font-display font-extrabold text-[28px] leading-tight tracking-tight text-ink mb-1">Devenir recruteur vérifié</h2>
        <p class="text-sm text-ink-soft">Une preuve d'appartenance à un club ou une fédération est requise.</p>
    </div>

    <form method="POST" action="{{ route('auth.register-recruiter.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Nom complet</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2 text-sm text-ink outline-none transition-colors focus:border-brand-blue placeholder:text-ink-soft" placeholder="Prénom Nom">
        </div>

        <div>
            <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Adresse e-mail professionnelle</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2 text-sm text-ink outline-none transition-colors focus:border-brand-blue placeholder:text-ink-soft" placeholder="vous@club.com">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="relative">
                <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Mot de passe</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2 text-sm text-ink outline-none transition-colors focus:border-brand-blue placeholder:text-ink-soft pr-10" placeholder="••••••••">
                    <button type="button" onclick="togglePassword('password', 'eye-icon-pwd')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-ink-soft hover:text-ink transition-colors cursor-pointer">
                        <svg id="eye-icon-pwd" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="relative">
                <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Confirmation</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2 text-sm text-ink outline-none transition-colors focus:border-brand-blue placeholder:text-ink-soft pr-10" placeholder="••••••••">
                    <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-conf')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-ink-soft hover:text-ink transition-colors cursor-pointer">
                        <svg id="eye-icon-conf" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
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

        <div>
            <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Club ou fédération</label>
            <input type="text" name="club_or_federation" value="{{ old('club_or_federation') }}" required class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2 text-sm text-ink outline-none transition-colors focus:border-brand-blue placeholder:text-ink-soft" placeholder="ex : Fédération Ivoirienne de Football">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Votre rôle</label>
                <input type="text" name="role_in_club" value="{{ old('role_in_club') }}" required class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2 text-sm text-ink outline-none transition-colors focus:border-brand-blue placeholder:text-ink-soft" placeholder="ex : Scout, Sélectionneur">
            </div>
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Pays</label>
                <input type="text" name="country" value="{{ old('country') }}" required class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2 text-sm text-ink outline-none transition-colors focus:border-brand-blue placeholder:text-ink-soft" placeholder="France, Côte d'Ivoire...">
            </div>
        </div>

        {{-- Upload preuve --}}
        <div>
            <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Preuve d'appartenance</label>
            <div class="border border-dashed border-card-border hover:border-brand-blue rounded-lg p-5 text-center bg-bg transition-colors">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="mx-auto mb-2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12" stroke="currentColor" class="text-brand-blue" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <div class="text-sm text-ink-soft mb-2">Glissez votre fichier ici ou</div>
                <label class="inline-block cursor-pointer bg-brand-blue/10 border border-brand-blue/30 text-brand-blue text-sm font-semibold px-4 py-1.5 rounded-md font-mono uppercase tracking-[0.06em] hover:bg-brand-blue/20 transition-colors">
                    Parcourir
                    <input type="file" name="proof_document" required accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                </label>
                <div class="text-xs text-ink-soft mt-2">PDF, JPG ou PNG — 5 Mo maximum</div>
            </div>
        </div>

        <div class="flex items-start gap-2.5 mt-2 mb-5">
            <input type="checkbox" name="terms" id="terms" required class="w-[15px] h-[15px] accent-brand-blue mt-0.5 shrink-0 cursor-pointer">
            <label for="terms" class="text-sm text-ink-soft cursor-pointer leading-[1.5]">
                J'accepte les <a href="#" class="text-brand-blue hover:text-blue-400 transition-colors">conditions d'utilisation</a> et la <a href="#" class="text-brand-blue hover:text-blue-400 transition-colors">politique de confidentialité</a> (RGPD).
            </label>
        </div>

        <button type="submit" class="block w-full py-3 bg-brand-blue hover:opacity-90 text-[#0D1117] text-sm font-semibold text-center border-none rounded-full cursor-pointer transition-opacity">
            Soumettre ma demande
        </button>
    </form>

    <div class="mt-4 p-3 bg-brand-blue/5 border border-brand-blue/15 rounded-lg text-center">
        <p class="text-sm text-ink-soft flex items-center justify-center gap-1.5">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 6v6l4 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            Votre compte sera examiné par notre équipe sous <strong class="text-brand-blue font-semibold">48h</strong>.
        </p>
    </div>

    <div class="text-center mt-5 pt-4 border-t border-card-border">
        <p class="text-sm text-ink-soft">
            Déjà inscrit ?
            <a href="{{ route('auth.login') }}" class="text-brand-blue font-semibold ml-1 hover:text-blue-400 transition-colors">Se connecter →</a>
        </p>
    </div>
@endsection
