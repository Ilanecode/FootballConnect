@extends('layouts.app')

@section('title', 'Messagerie — Football Connect')
@section('page-title', 'Messages')

@section('content')
<div class="h-[calc(100vh-140px)] flex bg-card border border-card-border rounded-2xl overflow-hidden shadow-[0_8px_30px_rgba(16,36,26,0.06)]">
    
    {{-- Left Sidebar: Conversations List --}}
    <div class="w-full md:w-[320px] lg:w-[380px] border-r border-card-border flex-col shrink-0 {{ isset($activeConversation) ? 'hidden md:flex' : 'flex' }}">
        {{-- Search Header --}}
        <div class="p-5 border-b border-card-border">
            <h2 class="font-display font-bold text-2xl text-ink mb-4">Messages</h2>
            <div class="relative">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="absolute left-3 top-1/2 -translate-y-1/2 text-ink-soft"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <input type="text" placeholder="Rechercher une conversation" class="w-full bg-sidebar border border-card-border rounded-xl pl-9 pr-4 py-2.5 text-sm text-ink focus:outline-none focus:border-accent transition-colors">
            </div>
        </div>

        {{-- Conversations --}}
        <div class="flex-1 overflow-y-auto">
            @if($conversations->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-sm text-ink-soft">Aucune conversation pour le moment.</p>
                </div>
            @else
                <div class="divide-y divide-card-border">
                    @foreach($conversations as $conversation)
                        @php
                            $otherUser = auth()->user()->isPlayer() ? $conversation->recruiter : $conversation->player;
                            $isActive = isset($activeConversation) && $activeConversation->id === $conversation->id;
                            $lastMsg = $conversation->messages->last();
                            
                            $unreadCount = 0;
                            if ($conversation->relationLoaded('messages')) {
                                $unreadCount = $conversation->messages->where('sender_id', '!=', auth()->id())->where('is_read', false)->count();
                            }
                            
                            // Avatar logic
                            $avatarSrc = null;
                            if ($otherUser->isPlayer() && $otherUser->playerProfile && $otherUser->playerProfile->avatar) {
                                $avatarSrc = asset('storage/'.$otherUser->playerProfile->avatar);
                            }
                        @endphp
                        
                        <a href="{{ route('messages.show', $conversation->id) }}" class="block p-4 transition-colors relative no-underline hover:bg-sidebar {{ $isActive ? 'bg-sidebar' : '' }}">
                            @if($isActive)
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-accent"></div>
                            @endif
                            <div class="flex gap-3">
                                {{-- Avatar --}}
                                <div class="relative shrink-0 mt-1">
                                    @if($avatarSrc)
                                        <img src="{{ $avatarSrc }}" class="w-11 h-11 rounded-full object-cover border border-card-border">
                                    @else
                                        <div class="w-11 h-11 rounded-full bg-accent-dim border border-accent/20 flex items-center justify-center text-base font-bold text-accent font-mono">
                                            {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    {{-- Online status --}}
                                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-accent rounded-full border-2 border-card"></div>
                                </div>
                                
                                {{-- Content --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start mb-0.5">
                                        <h4 class="text-sm font-bold text-ink truncate pr-2 {{ $unreadCount > 0 ? 'text-ink' : '' }}">{{ $otherUser->name }}</h4>
                                        <span class="text-xs font-mono text-ink-soft shrink-0 mt-1">{{ $lastMsg ? $lastMsg->created_at->shortAbsoluteDiffForHumans() : '' }}</span>
                                    </div>
                                    <div class="flex justify-between items-center gap-2">
                                        <p class="text-sm truncate {{ $unreadCount > 0 ? 'text-ink font-semibold' : 'text-ink-soft' }}">
                                            @if($lastMsg)
                                                @if($lastMsg->sender_id === auth()->id())
                                                    <span class="opacity-60">Vous:</span> 
                                                @endif
                                                {{ $lastMsg->body }}
                                            @else
                                                <span class="italic">Nouvelle conversation</span>
                                            @endif
                                        </p>
                                        @if($unreadCount > 0)
                                            <div class="w-5 h-5 rounded-full bg-accent text-[#0D1117] text-xs font-bold flex items-center justify-center shrink-0 font-mono">
                                                {{ $unreadCount }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Right Area: Chat Content --}}
    <div class="{{ isset($activeConversation) ? 'flex' : 'hidden md:flex' }} flex-1 bg-bg flex-col relative">
        @if(isset($activeConversation))
            @php
                $otherUser = auth()->user()->isPlayer() ? $activeConversation->recruiter : $activeConversation->player;
                $avatarSrc = null;
                if ($otherUser->isPlayer() && $otherUser->playerProfile && $otherUser->playerProfile->avatar) {
                    $avatarSrc = asset('storage/'.$otherUser->playerProfile->avatar);
                }
            @endphp
            
            {{-- Chat Header --}}
            <div class="h-[75px] bg-card border-b border-card-border px-6 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('messages.index') }}" class="md:hidden w-8 h-8 flex items-center justify-center text-ink-soft hover:text-ink hover:bg-sidebar rounded-full transition-colors mr-1">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="relative shrink-0">
                        @if($avatarSrc)
                            <img src="{{ $avatarSrc }}" class="w-10 h-10 rounded-full object-cover border border-card-border">
                        @else
                            <div class="w-10 h-10 rounded-full bg-accent-dim border border-accent/20 flex items-center justify-center text-sm font-bold text-accent font-mono">
                                {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-accent rounded-full border-2 border-card"></div>
                    </div>
                    <div>
                        <div class="text-base font-bold text-ink">{{ $otherUser->name }}</div>
                        <div class="text-xs text-accent font-medium">En ligne</div>
                    </div>
                </div>
                
                <button class="w-9 h-9 flex items-center justify-center text-ink-soft hover:text-ink hover:bg-sidebar rounded-full transition-colors">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="5" r="1.5" fill="currentColor"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/><circle cx="12" cy="19" r="1.5" fill="currentColor"/></svg>
                </button>
            </div>
            
            {{-- Chat Messages Area --}}
            <div class="flex-1 overflow-y-auto p-6 space-y-6" id="messages-container">
                @foreach($activeConversation->messages as $msg)
                    @php
                        $isMe = $msg->sender_id === auth()->id();
                    @endphp
                    
                    <div class="flex w-full {{ $isMe ? 'justify-end' : 'justify-start' }}">
                        <div class="flex max-w-[75%] gap-3 {{ $isMe ? 'flex-row-reverse' : 'flex-row' }}">
                            {{-- Bubble --}}
                            <div class="flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}">
                                <div class="px-5 py-3 text-sm leading-relaxed shadow-sm
                                    {{ $isMe 
                                        ? 'bg-accent text-[#0D1117] rounded-2xl rounded-tr-sm' 
                                        : 'bg-card border border-card-border text-ink rounded-2xl rounded-tl-sm' }}">
                                    {!! nl2br(e($msg->body)) !!}
                                </div>
                                <span class="text-xs font-mono text-ink-soft mt-1.5 px-1">
                                    {{ $msg->created_at->format('H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            {{-- Input Area --}}
            <div class="bg-card border-t border-card-border p-4">
                @if (auth()->user()->isPlayer() && !$otherUser->is_verified)
                    <div class="bg-brand-orange/10 border border-brand-orange/30 text-brand-orange rounded-lg p-3 text-sm text-center flex justify-center items-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v4l3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        Le profil de ce recruteur est actuellement en cours de vérification. Vous ne pouvez pas lui envoyer de message pour le moment.
                    </div>
                @else
                    <form id="message-form" action="{{ route('messages.send', $activeConversation->id) }}" method="POST" class="flex gap-3 m-0">
                        @csrf
                        <div class="flex-1 relative flex items-end bg-sidebar border border-card-border rounded-xl focus-within:border-accent transition-colors overflow-hidden p-1">
                            <button type="button" class="w-10 h-10 flex items-center justify-center shrink-0 text-ink-soft hover:text-ink transition-colors">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm-3-9.5a1.5 1.5 0 100-3 1.5 1.5 0 000 3zm6 0a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM8 15a5.98 5.98 0 008 0H8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <textarea id="message-input" name="body" rows="1" placeholder="Tapez votre message..." class="flex-1 max-h-32 bg-transparent text-sm text-ink border-none focus:outline-none resize-none py-3 min-h-[44px]" required></textarea>
                        </div>
                        <button type="submit" class="w-12 h-12 bg-accent hover:bg-accent-hover text-[#0D1117] rounded-xl flex items-center justify-center shrink-0 transition-colors shadow-[0_4px_14px_rgba(57,211,83,0.2)]">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </form>
                @endif
            </div>
            
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-center p-8">
                <div class="w-16 h-16 bg-sidebar rounded-full flex items-center justify-center mb-4">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-ink-soft"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                </div>
                <h3 class="font-display font-bold text-xl text-ink mb-2">Vos messages</h3>
                <p class="text-sm text-ink-soft max-w-sm">Sélectionnez une conversation à gauche pour lire les messages ou en envoyer un nouveau.</p>
            </div>
        @endif
    </div>
</div>

@if(isset($activeConversation))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container   = document.getElementById('messages-container');
        const form        = document.getElementById('message-form');
        const input       = document.getElementById('message-input');
        const conversationId = {{ $activeConversation->id }};
        const currentUserId  = {{ auth()->id() }};

        if (container) {
            container.scrollTop = container.scrollHeight;
        }

        let lastMessageId = {{ $activeConversation->messages->last()?->id ?? 0 }};

        // --- Envoi sans recharger ---
        if (form && input) {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const body = input.value.trim();
                if (!body) return;

                input.disabled = true;

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: new URLSearchParams({ body })
                    });

                    if (!response.ok) throw new Error('Erreur envoi');

                    const message = await response.json();
                    appendMessage(message, true);
                    lastMessageId = message.id;
                    input.value = '';
                } catch (err) {
                    console.error(err);
                    alert("Le message n'a pas pu être envoyé.");
                } finally {
                    input.disabled = false;
                    input.focus();
                }
            });
            
            // Soumission sur "Entrée" sans shift
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    form.dispatchEvent(new Event('submit'));
                }
            });
        }

        // --- Vérifie les nouveaux messages toutes les 3 secondes ---
        async function pollMessages() {
            try {
                const response = await fetch(`/messagerie/${conversationId}/nouveaux?after_id=${lastMessageId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const newMessages = await response.json();

                if (newMessages.length > 0) {
                    newMessages.forEach(msg => {
                        if (msg.sender_id !== currentUserId) {
                            appendMessage(msg, false);
                        }
                        lastMessageId = msg.id;
                    });
                }
            } catch (err) {
                console.error('Erreur polling', err);
            }
        }

        function appendMessage(msg, isMine) {
            const wrapper = document.createElement('div');
            wrapper.className = `flex w-full ${isMine ? 'justify-end' : 'justify-start'}`;

            wrapper.innerHTML = `
                <div class="flex max-w-[75%] gap-3 ${isMine ? 'flex-row-reverse' : 'flex-row'}">
                    <div class="flex flex-col ${isMine ? 'items-end' : 'items-start'}">
                        <div class="px-5 py-3 text-sm leading-relaxed shadow-sm ${
                            isMine
                                ? 'bg-accent text-[#0D1117] rounded-2xl rounded-tr-sm'
                                : 'bg-card border border-card-border text-ink rounded-2xl rounded-tl-sm'
                        }">
                            ${escapeHtml(msg.body).replace(/\n/g, '<br>')}
                        </div>
                        <span class="text-xs font-mono text-ink-soft mt-1.5 px-1">
                            ${msg.created_at}
                        </span>
                    </div>
                </div>
            `;
            container.appendChild(wrapper);
            container.scrollTop = container.scrollHeight;
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        setInterval(pollMessages, 3000);
    });
</script>
@endif

@endsection
