@extends('layouts.guest')

@section('title', 'Mot de passe oublié — Football Connect')

@section('content')
    <div class="mb-7">
        <h2 class="font-display font-extrabold text-[32px] leading-tight tracking-tight text-ink mb-1.5">Mot de passe oublié</h2>
        <p class="text-sm text-ink-soft">Entrez votre adresse e-mail et nous vous enverrons un lien pour réinitialiser votre mot de passe.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 rounded-lg bg-green-500/10 border border-green-500/20 text-green-600 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('auth.password.email') }}">
        @csrf

        <div class="mb-5">
            <label class="block font-mono text-xs uppercase tracking-[0.06em] text-ink-soft mb-1.5">Adresse e-mail</label>
            <input type="email" name="email" value="{{ old('email') }}" autofocus required
                class="block w-full bg-bg border border-card-border rounded-lg px-3.5 py-2.5 text-sm text-ink outline-none transition-colors focus:border-accent placeholder:text-ink-soft" placeholder="vous@exemple.com">
            @error('email')
                <p class="mt-2 text-sm text-red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="block w-full py-3 bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-semibold text-center border-none rounded-full cursor-pointer transition-colors mb-6">
            Envoyer le lien de réinitialisation
        </button>
    </form>

    <div class="mt-5 pt-5 border-t border-card-border text-center">
        <p class="text-sm text-ink-soft">
            <a href="{{ route('auth.login') }}" class="text-accent font-semibold hover:text-accent-hover transition-colors">← Retour à la connexion</a>
        </p>
    </div>
@endsection
