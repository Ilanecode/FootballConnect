@extends('layouts.guest')

@section('title', 'Connexion — Football Connect')

@section('content')
    <div class="mb-7 flex justify-between items-end">
        <div>
            <h2 class="font-display font-extrabold text-[32px] leading-tight tracking-tight text-ink mb-1.5">Connexion Joueur</h2>
            <p class="text-sm text-ink-soft">Accédez à votre espace joueur.</p>
        </div>
        <a href="{{ route('auth.login-recruiter') }}" class="text-sm text-accent hover:text-accent-hover transition-colors font-semibold">
            Je suis recruteur →
        </a>
    </div>

    <form method="POST" action="{{ route('auth.login.store') }}">
        @csrf
        <input type="hidden" name="login_type" value="player">

        <div class="mb-4">
            <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Adresse e-mail</label>
            <input type="email" name="email" value="{{ old('email') }}" autofocus
                class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors focus:border-accent placeholder:text-ink-soft" placeholder="vous@exemple.com">
        </div>

        <div class="mb-4">
            <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Mot de passe</label>
            <div class="relative">
                <input type="password" name="password"
                    class="block w-full bg-bg border border-card-border rounded-lg pl-3.5 pr-10 py-2.5 text-sm text-ink outline-none transition-colors focus:border-accent placeholder:text-ink-soft" placeholder="••••••••">
                <button type="button" class="absolute inset-y-0 right-0 px-3 flex items-center text-ink-soft hover:text-ink transition-colors" onclick="const input = this.previousElementSibling; const isPwd = input.type === 'password'; input.type = isPwd ? 'text' : 'password'; this.innerHTML = isPwd ? '<svg width=\'16\' height=\'16\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\'><path d=\'M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24\'></path><line x1=\'1\' y1=\'1\' x2=\'23\' y2=\'23\'></line></svg>' : '<svg width=\'16\' height=\'16\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\'><path d=\'M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z\'></path><circle cx=\'12\' cy=\'12\' r=\'3\'></circle></svg>'">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </button>
            </div>
        </div>

        <div class="flex items-center justify-between mb-5">
            <label class="flex items-center gap-2 cursor-pointer group">
                <input type="checkbox" name="remember" value="1" class="w-[15px] h-[15px] accent-accent rounded cursor-pointer">
                <span class="text-sm text-ink-soft group-hover:text-ink transition-colors">Se souvenir de moi</span>
            </label>
            <a href="{{ route('auth.password.request') }}" class="text-sm text-accent hover:text-accent-hover transition-colors">Mot de passe oublié ?</a>
        </div>

        <button type="submit" class="block w-full py-3 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-semibold text-center border-none rounded-full cursor-pointer transition-colors mb-6">
            Se connecter
        </button>

        {{-- Social Login Options --}}
        <!--<div class="relative flex items-center justify-center mb-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-card-border"></div>
            </div>
            <div class="relative bg-card px-4 font-mono text-xs uppercase tracking-[0.1em] text-ink-soft">
                Ou se connecter avec
            </div>
        </div>-->

        <!--<div class="grid grid-cols-4 gap-3">
            {{-- TikTok --}}
            <a href="#" class="flex items-center justify-center h-[42px] bg-bg border border-card-border rounded-lg hover:border-accent hover:text-accent text-ink transition-colors group">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.04-.1z"/></svg>
            </a>
            {{-- Facebook --}}
            <a href="#" class="flex items-center justify-center h-[42px] bg-bg border border-card-border rounded-lg hover:border-brand-blue hover:text-brand-blue text-ink transition-colors group">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
            </a>
            {{-- Instagram --}}
            <a href="#" class="flex items-center justify-center h-[42px] bg-bg border border-card-border rounded-lg hover:border-[#E1306C] hover:text-[#E1306C] text-ink transition-colors group">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6zm9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25zM12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg>
            </a>
            {{-- X (Twitter) --}}
            <a href="#" class="flex items-center justify-center h-[42px] bg-bg border border-card-border rounded-lg hover:border-ink hover:text-ink text-ink transition-colors group">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
        </div>-->
    </form>

    <div class="mt-5 pt-5 border-t border-card-border text-center">
        <p class="text-sm text-ink-soft">
            Pas encore de compte ?
            <a href="{{ route('auth.role-choice') }}" class="text-accent font-semibold ml-1 hover:text-accent-hover transition-colors">Créer un compte →</a>
        </p>
    </div>
@endsection
