@extends('layouts.app')

@section('title', 'Vidéos à modérer — Admin')
@section('page-title', 'Vidéos à modérer')

@section('content')

<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="font-display font-extrabold tracking-tight text-[28px] leading-tight text-ink mb-1">Vidéos à modérer</h1>
        <p class="text-sm text-ink-soft">Visionnez et approuvez ou refusez les vidéos soumises par les joueurs.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-ink-soft hover:text-ink border border-card-border hover:border-accent px-4 py-2 rounded-lg transition-colors">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Retour au dashboard
    </a>
</div>

@if ($videos->isEmpty())
    <div class="bg-card border border-card-border rounded-xl p-12 text-center">
        <div class="w-14 h-14 bg-accent-dim border border-accent/25 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" class="text-accent" stroke-width="2" stroke-linecap="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" class="text-accent" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h3 class="text-base font-bold text-ink mb-2">File d'attente vide !</h3>
        <p class="text-sm text-ink-soft">Aucune vidéo en attente de modération.</p>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($videos as $video)
            <div class="bg-card border border-card-border rounded-xl overflow-hidden hover:border-accent/30 transition-colors">
                {{-- Player --}}
                <div class="aspect-video bg-bg">
                    @if ($video->video_type === 'youtube')
                        @php
                            preg_match('/(?:v=|youtu\.be\/)([\w-]{11})/', $video->youtube_url, $m);
                            $ytId = $m[1] ?? null;
                        @endphp
                        @if ($ytId)
                            <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $ytId }}" allowfullscreen></iframe>
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-sm text-ink-soft font-mono">URL invalide</span>
                            </div>
                        @endif
                    @else
                        <video controls class="w-full h-full">
                            <source src="{{ asset('storage/'.$video->video_path) }}">
                        </video>
                    @endif
                </div>

                {{-- Info + Actions --}}
                <div class="p-4">
                    <div class="mb-3">
                        <div class="text-sm font-bold text-ink mb-1">{{ $video->title }}</div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono text-xs bg-accent-dim text-accent px-2 py-0.5 rounded-full">{{ $video->category }}</span>
                            <span class="text-xs text-ink-soft">par {{ $video->playerProfile->user->name }}</span>
                        </div>
                        @if ($video->description)
                            <p class="text-sm text-ink-soft mt-2 leading-[1.5] line-clamp-2">{{ $video->description }}</p>
                        @endif
                    </div>

                    <div class="flex gap-2 mb-2">
                        <form method="POST" action="{{ route('admin.moderation.videos.approve', $video->id) }}" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full py-2 rounded-lg bg-accent hover:bg-accent-hover text-[#0D1117] text-sm font-bold uppercase tracking-[0.04em] font-mono transition-colors flex items-center justify-center gap-1.5">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                Approuver
                            </button>
                        </form>
                        <button type="button"
                            onclick="document.getElementById('reject-{{ $video->id }}').classList.toggle('hidden')"
                            class="flex-1 py-2 rounded-lg border border-red/40 text-red text-sm font-bold hover:bg-red/10 transition-colors font-mono uppercase tracking-[0.04em] flex items-center justify-center gap-1.5">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            Refuser
                        </button>
                    </div>

                    <form id="reject-{{ $video->id }}" method="POST" action="{{ route('admin.moderation.videos.reject', $video->id) }}" class="hidden flex gap-2 mt-2">
                        @csrf
                        <input type="text" name="reason" required maxlength="300"
                            placeholder="Motif du refus..."
                            class="flex-1 bg-bg border border-card-border rounded-lg px-3 py-1.5 text-sm text-ink placeholder:text-ink-soft outline-none focus:border-red/50 transition-colors">
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-red hover:opacity-90 text-white text-sm font-bold font-mono transition-opacity">OK</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $videos->links() }}</div>
@endif

@endsection
