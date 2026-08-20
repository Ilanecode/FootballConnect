@extends('layouts.guest')

@section('title', 'Connexion Recruteur — Football Connect')

@section('content')
    <div class="mb-7 flex justify-between items-end">
        <div>
            <h2 class="font-display font-extrabold text-[32px] leading-tight tracking-tight text-ink mb-1.5">Connexion Recruteur</h2>
            <p class="text-sm text-ink-soft">Accédez à votre espace de recrutement.</p>
        </div>
        <a href="{{ route('auth.login') }}" class="text-sm text-accent hover:text-accent-hover transition-colors font-semibold">
            Je suis joueur →
        </a>
    </div>



    <form method="POST" action="{{ route('auth.login.store') }}">
        @csrf
        <input type="hidden" name="login_type" value="recruiter">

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
    </form>

    <div class="mt-5 pt-5 border-t border-card-border text-center">
        <p class="text-sm text-ink-soft">
            Pas encore de compte ?
            <a href="{{ route('auth.role-choice') }}" class="text-accent font-semibold ml-1 hover:text-accent-hover transition-colors">Créer un compte →</a>
        </p>
    </div>
@endsection
