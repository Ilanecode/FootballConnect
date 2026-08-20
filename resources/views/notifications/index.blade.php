@extends('layouts.app')

@section('title', 'Notifications — Football Connect')
@section('page-title', 'Mes notifications')

@section('content')
<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="font-display font-extrabold tracking-tight text-[28px] leading-tight text-ink mb-1">Notifications</h1>
        <p class="text-sm text-ink-soft">Suivez l'activité de votre compte et de vos contacts.</p>
    </div>
    
    @if($notifications->count() > 0)
        <form method="POST" action="{{ route('notifications.markAllAsRead') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 text-sm text-accent hover:text-accent-hover transition-colors font-medium">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                    <path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Tout marquer comme lu
            </button>
        </form>
    @endif
</div>

<div class="bg-card border border-card-border rounded-2xl overflow-hidden shadow-[0_4px_24px_rgba(16,36,26,0.06)]">
    @if($notifications->isEmpty())
        <div class="p-12 text-center">
            <div class="w-16 h-16 bg-sidebar border border-card-border rounded-full flex items-center justify-center mx-auto mb-4 text-ink-soft">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M13.73 21a2 2 0 01-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h3 class="text-base font-bold text-ink mb-1">Aucune notification</h3>
            <p class="text-sm text-ink-soft">Vous n'avez pas de nouvelles notifications pour le moment.</p>
        </div>
    @else
        <div class="divide-y divide-card-border">
            @foreach($notifications as $notification)
                @php
                    $isUnread = is_null($notification->read_at);
                    $bgColor = $isUnread ? 'bg-accent/5' : 'bg-transparent';
                    $data = $notification->data;
                    $title = $data['title'] ?? 'Nouvelle notification';
                    $message = $data['message'] ?? '';
                    $url = $data['action_url'] ?? '#';
                @endphp
                <div class="flex items-start gap-4 p-5 hover:bg-sidebar transition-colors {{ $bgColor }}">
                    {{-- Icon based on read status --}}
                    <div class="mt-1 shrink-0">
                        @if($isUnread)
                            <div class="w-2.5 h-2.5 rounded-full bg-accent mt-1.5 shadow-[0_0_8px_rgba(57,211,83,0.6)]"></div>
                        @else
                            <div class="w-2.5 h-2.5 rounded-full bg-card-border mt-1.5"></div>
                        @endif
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-1">
                            <h4 class="text-sm font-bold text-ink truncate">{{ $title }}</h4>
                            <span class="text-xs font-mono text-ink-soft whitespace-nowrap">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-ink-soft leading-relaxed mb-3">
                            {{ $message }}
                        </p>
                        
                        <div class="flex items-center gap-4">
                            @if($url !== '#')
                                <a href="{{ route('notifications.markAsRead', $notification->id) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-blue hover:text-blue-400 transition-colors">
                                    Voir les détails
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            @endif
                            
                            @if($isUnread)
                                <a href="{{ route('notifications.markAsRead', $notification->id) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-soft hover:text-ink transition-colors">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M22 4L12 14.01l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Marquer comme lu
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="p-4 border-t border-card-border bg-sidebar/50">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
