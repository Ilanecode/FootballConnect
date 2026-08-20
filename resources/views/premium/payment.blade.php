@extends('layouts.app')

@section('title', 'Paiement')
@section('page-title', 'Paiement Visibilité Premium')

@section('content')

    <div class="max-w-md mx-auto bg-card rounded-2xl border border-card-border p-8 text-center shadow-[0_4px_24px_rgba(16,36,26,0.06)]">
        <p class="text-xs font-mono uppercase tracking-[0.1em] text-ink-soft mb-2">Référence {{ $reference }}</p>
        <p class="font-display font-extrabold text-[44px] text-ink mb-4">350 FCFA</p>
        <p class="text-sm text-ink-soft mb-6 leading-relaxed">
            Intégration de paiement à venir (Orange Money / MTN Money / Moov Money / Wave). Ceci est une page de simulation
            en attendant le branchement de la passerelle réelle.
        </p>

        <form method="POST" action="{{ route('premium.callback') }}">
            @csrf
            <input type="hidden" name="reference" value="{{ $reference }}">
            <button type="submit" class="w-full py-3.5 rounded-full bg-accent hover:bg-accent-hover text-[#0D1117] font-semibold text-sm border-none cursor-pointer transition-colors">
                Simuler un paiement réussi
            </button>
        </form>

        <a href="{{ route('premium.index') }}" class="block mt-4 text-sm text-ink-soft hover:text-accent transition-colors">Annuler</a>
    </div>

@endsection
