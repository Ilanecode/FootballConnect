@extends('layouts.app')

@section('title', 'Paramètres du compte — Football Connect Admin')
@section('page-title', 'Paramètres')

@section('content')

{{-- Header --}}
<div class="mb-8">
    <h1 class="font-display font-extrabold tracking-tight text-[28px] leading-tight text-ink mb-1">
        Paramètres du compte
    </h1>
    <p class="text-sm text-ink-soft">Modifier vos identifiants de connexion administrateur.</p>
</div>

{{-- Flash messages globaux --}}
@if(session('success_email'))
    <div class="bg-accent/10 border border-accent/30 text-accent rounded-xl px-4 py-3 text-sm mb-6 flex items-center gap-2">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
            <path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        {{ session('success_email') }}
    </div>
@endif
@if(session('success_password'))
    <div class="bg-accent/10 border border-accent/30 text-accent rounded-xl px-4 py-3 text-sm mb-6 flex items-center gap-2">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
            <path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        {{ session('success_password') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-4xl">

    {{-- ===== Carte : Informations du compte ===== --}}
    <div class="bg-card border border-card-border rounded-xl p-6 lg:col-span-2">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-accent/15 border border-accent/30 flex items-center justify-center font-bold text-accent font-mono text-lg shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <p class="text-base font-bold text-ink">{{ $user->name }}</p>
                <p class="text-sm text-ink-soft">{{ $user->email }}</p>
                <span class="inline-block mt-1 text-xs font-mono font-bold uppercase tracking-[0.1em] bg-accent/10 text-accent border border-accent/20 px-2 py-0.5 rounded-full">
                    Administrateur
                </span>
            </div>
        </div>
    </div>

    {{-- ===== Carte : Modifier l'email ===== --}}
    <div class="bg-card border border-card-border rounded-xl p-6">
        <h2 class="font-display text-lg font-semibold text-ink mb-1">Adresse email</h2>
        <p class="text-sm text-ink-soft mb-5">Modifiez l'email utilisé pour vous connecter.</p>

        {{-- Erreurs email --}}
        @if($errors->hasBag('default') || $errors->any())
            @php $emailErrors = $errors->get('email') + $errors->get('current_password'); @endphp
        @endif

        <form method="POST" action="{{ route('admin.settings.email') }}" class="space-y-4" id="form-email">
            @csrf

            {{-- Email actuel (affiché) --}}
            <div>
                <label class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">
                    Email actuel
                </label>
                <div class="w-full bg-bg/50 border border-card-border rounded-lg px-3.5 py-2.5 text-sm text-ink-soft select-all">
                    {{ $user->email }}
                </div>
            </div>

            {{-- Nouvel email --}}
            <div>
                <label for="email" class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">
                    Nouvel email *
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autocomplete="email"
                       placeholder="nouveau@exemple.com"
                       class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft/40
                              {{ $errors->has('email') ? 'border-red' : '' }}">
                @error('email')
                    <p class="text-red text-xs mt-1 flex items-center gap-1">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Mot de passe de confirmation --}}
            <div>
                <label for="current_password_email" class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">
                    Mot de passe actuel (confirmation) *
                </label>
                <div class="relative">
                    <input type="password"
                           id="current_password_email"
                           name="current_password"
                           required
                           autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 pr-10 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft/40
                                  {{ $errors->has('current_password') ? 'border-red' : '' }}">
                    <button type="button"
                            onclick="togglePassword('current_password_email', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-soft hover:text-ink transition-colors cursor-pointer">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="eye-icon">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
                @error('current_password')
                    <p class="text-red text-xs mt-1 flex items-center gap-1">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full py-2.5 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold rounded-lg border-none cursor-pointer uppercase tracking-[0.05em] font-mono transition-colors mt-2">
                Mettre à jour l'email
            </button>
        </form>
    </div>

    {{-- ===== Carte : Modifier le mot de passe ===== --}}
    <div class="bg-card border border-card-border rounded-xl p-6">
        <h2 class="font-display text-lg font-semibold text-ink mb-1">Mot de passe</h2>
        <p class="text-sm text-ink-soft mb-5">Choisissez un mot de passe sécurisé (min. 8 caractères, lettres + chiffres).</p>

        <form method="POST" action="{{ route('admin.settings.password') }}" class="space-y-4" id="form-password">
            @csrf

            {{-- Mot de passe actuel --}}
            <div>
                <label for="current_password_pwd" class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">
                    Mot de passe actuel *
                </label>
                <div class="relative">
                    <input type="password"
                           id="current_password_pwd"
                           name="current_password"
                           required
                           autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 pr-10 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft/40">
                    <button type="button"
                            onclick="togglePassword('current_password_pwd', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-soft hover:text-ink transition-colors cursor-pointer">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="eye-icon">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Nouveau mot de passe --}}
            <div>
                <label for="password" class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">
                    Nouveau mot de passe *
                </label>
                <div class="relative">
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="••••••••"
                           oninput="checkPasswordStrength(this.value)"
                           class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 pr-10 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft/40
                                  {{ $errors->has('password') ? 'border-red' : '' }}">
                    <button type="button"
                            onclick="togglePassword('password', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-soft hover:text-ink transition-colors cursor-pointer">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="eye-icon">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-red text-xs mt-1 flex items-center gap-1">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        {{ $message }}
                    </p>
                @enderror

                {{-- Indicateur de force --}}
                <div class="mt-2 flex gap-1.5" id="strength-bars">
                    <div class="flex-1 h-1 rounded-full bg-card-border" id="bar-1"></div>
                    <div class="flex-1 h-1 rounded-full bg-card-border" id="bar-2"></div>
                    <div class="flex-1 h-1 rounded-full bg-card-border" id="bar-3"></div>
                    <div class="flex-1 h-1 rounded-full bg-card-border" id="bar-4"></div>
                </div>
                <p class="text-xs text-ink-soft mt-1" id="strength-label"></p>
            </div>

            {{-- Confirmer le nouveau mot de passe --}}
            <div>
                <label for="password_confirmation" class="block font-mono text-xs uppercase tracking-[0.1em] text-ink-soft mb-1.5">
                    Confirmer le nouveau mot de passe *
                </label>
                <div class="relative">
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="••••••••"
                           class="w-full bg-bg border border-card-border focus:border-accent rounded-lg px-3.5 py-2.5 pr-10 text-sm text-ink outline-none transition-colors placeholder:text-ink-soft/40">
                    <button type="button"
                            onclick="togglePassword('password_confirmation', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-soft hover:text-ink transition-colors cursor-pointer">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="eye-icon">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-2.5 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold rounded-lg border-none cursor-pointer uppercase tracking-[0.05em] font-mono transition-colors mt-2">
                Modifier le mot de passe
            </button>
        </form>
    </div>

    {{-- ===== Carte : Zone de danger ===== --}}
    <div class="bg-card border border-red/20 rounded-xl p-6 lg:col-span-2">
        <h2 class="font-display text-base font-semibold text-red mb-1 flex items-center gap-2">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M12 9v4M12 17h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Zone de sécurité
        </h2>
        <p class="text-sm text-ink-soft">
            Si vous pensez que votre compte a été compromis, changez immédiatement votre mot de passe et votre email.
            Toutes les sessions actives seront invalidées après modification du mot de passe.
        </p>
    </div>
</div>

@push('scripts')
<script>
// Afficher/masquer le mot de passe
function togglePassword(inputId, btn) {
    var input = document.getElementById(inputId);
    var icon = btn.querySelector('.eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M1 1l22 22" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>';
    } else {
        input.type = 'password';
        icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>';
    }
}

// Indicateur de force du mot de passe
function checkPasswordStrength(value) {
    var bars = [
        document.getElementById('bar-1'),
        document.getElementById('bar-2'),
        document.getElementById('bar-3'),
        document.getElementById('bar-4'),
    ];
    var label = document.getElementById('strength-label');

    // Reset
    bars.forEach(function(b) { b.style.backgroundColor = ''; });

    if (!value) { label.textContent = ''; return; }

    var score = 0;
    if (value.length >= 8) score++;
    if (value.length >= 12) score++;
    if (/[A-Z]/.test(value) && /[a-z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    var strength = score <= 1 ? 1 : score <= 2 ? 2 : score <= 3 ? 3 : 4;
    var colors = { 1: '#ef4444', 2: '#f97316', 3: '#eab308', 4: '#22c55e' };
    var labels = { 1: 'Trop faible', 2: 'Faible', 3: 'Bon', 4: 'Très fort' };

    for (var i = 0; i < strength; i++) {
        bars[i].style.backgroundColor = colors[strength];
    }
    label.textContent = labels[strength];
    label.style.color = colors[strength];
}
</script>
@endpush

@endsection
