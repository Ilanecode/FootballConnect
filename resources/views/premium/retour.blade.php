@extends('layouts.app')

@section('title', 'Paiement en cours')
@section('page-title', 'Vérification du paiement')

@section('content')
<div class="max-w-md mx-auto bg-card rounded-2xl border border-card-border p-8 text-center shadow-[0_4px_24px_rgba(16,36,26,0.06)]">
    <p class="font-display font-extrabold text-2xl text-ink mb-3">Paiement en cours de vérification</p>
    <p class="text-sm text-ink-soft mb-6 leading-relaxed">
        Ton paiement est en cours de confirmation. Ton profil sera automatiquement activé dès que GeniusPay
        aura validé la transaction — généralement en quelques secondes.
    </p>
    <a href="{{ route('premium.index') }}"
       class="inline-block w-full py-3.5 rounded-full bg-accent hover:bg-accent-hover text-[#0D1117] font-semibold text-sm transition-colors">
        Retour à mon profil
    </a>
</div>

<script>
    // Rafraîchit automatiquement au cas où le webhook arrive pendant que la page est ouverte
    setTimeout(() => window.location.href = "{{ route('premium.index') }}", 5000);
</script>
@endsection