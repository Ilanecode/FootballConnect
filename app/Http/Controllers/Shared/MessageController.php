<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Conversation;
use App\Models\User;
use App\Models\PlayerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Liste des conversations
     */
    public function index()
    {
        $user = Auth::user();

        $conversations = Conversation::where(function ($q) use ($user) {
                $q->where('player_id', $user->id)
                  ->orWhere('recruiter_id', $user->id);
            })
            ->with([
                'player',
                'recruiter.recruiterProfile',
                'lastMessage',
            ])
            ->orderByDesc('updated_at')
            ->paginate(20);

        return view('shared.messages.index', compact('conversations'));
    }

    /**
     * Afficher une conversation
     */
    public function show(int $conversationId)
    {
        $user         = Auth::user();
        
        // Fetch all conversations for the sidebar
        $conversations = Conversation::where(function ($q) use ($user) {
                $q->where('player_id', $user->id)
                  ->orWhere('recruiter_id', $user->id);
            })
            ->with([
                'player',
                'recruiter.recruiterProfile',
                'lastMessage',
            ])
            ->orderByDesc('updated_at')
            ->paginate(20);

        // Fetch the active conversation
        $activeConversation = Conversation::where(function ($q) use ($user) {
            $q->where('player_id', $user->id)
              ->orWhere('recruiter_id', $user->id);
        })->findOrFail($conversationId);

        // Marquer les messages comme lus
        Message::where('conversation_id', $conversationId)
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Attacher les messages triés à la conversation active
        $activeConversation->setRelation('messages', Message::where('conversation_id', $conversationId)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get());

        return view('shared.messages.index', compact('conversations', 'activeConversation'));
    }

    /**
     * Initier une conversation (recruteur -> joueur uniquement)
     */
    public function initiate(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'recruiter' || !$user->is_verified) {
            abort(403, 'Seuls les recruteurs vérifiés peuvent initier une conversation.');
        }

        $request->validate([
            'player_id'     => 'required|exists:users,id',
            'initial_message' => 'required|string|max:1000',
        ]);

        $player = User::where('id', $request->player_id)
            ->where('role', 'player')
            ->firstOrFail();

        // Vérifier si une conversation existe déjà
        $conversation = Conversation::where('recruiter_id', $user->id)
            ->where('player_id', $player->id)
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'recruiter_id' => $user->id,
                'player_id'    => $player->id,
            ]);
        }

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $user->id,
            'body'            => $request->initial_message,
            'is_read'         => false,
        ]);

        $conversation->touch();

        return redirect()->route('messages.show', $conversation->id)
            ->with('success', 'Message envoyé.');
    }

    /**
     * Envoyer un message dans une conversation existante
     */
    public function send(Request $request, int $conversationId)
    {
        $user         = Auth::user();
        $conversation = Conversation::where(function ($q) use ($user) {
            $q->where('player_id', $user->id)
              ->orWhere('recruiter_id', $user->id);
        })->findOrFail($conversationId);

        // Un joueur ne peut répondre qu'à un recruteur vérifié
        if ($user->role === 'player') {
            $recruiter = User::find($conversation->recruiter_id);
            if (!$recruiter || !$recruiter->is_verified) {
                abort(403);
            }
        }

        $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $user->id,
            'body'            => $request->body,
            'is_read'         => false,
        ]);

        $conversation->touch();

        // Si la requête vient du JS (AJAX), on répond en JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'id'         => $message->id,
                'body'       => $message->body,
                'sender_id'  => $message->sender_id,
                'is_read'    => $message->is_read,
                'created_at' => $message->created_at->format('d/m à H:i'),
            ]);
        }

        // Fallback si JS désactivé
        return redirect()->route('messages.show', $conversationId);
    }

    /**
     * Récupérer les nouveaux messages depuis le dernier connu (polling)
     */
    public function poll(Request $request, int $conversationId)
    {
        $user         = Auth::user();
        $conversation = Conversation::where(function ($q) use ($user) {
            $q->where('player_id', $user->id)
              ->orWhere('recruiter_id', $user->id);
        })->findOrFail($conversationId);

        $lastId = (int) $request->query('after_id', 0);

        $messages = Message::where('conversation_id', $conversation->id)
            ->where('id', '>', $lastId)
            ->orderBy('created_at', 'asc')
            ->get();

        // Marquer comme lus les messages reçus (pas envoyés par moi)
        Message::where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(
            $messages->map(fn($m) => [
                'id'         => $m->id,
                'body'       => $m->body,
                'sender_id'  => $m->sender_id,
                'is_read'    => $m->is_read,
                'created_at' => $m->created_at->format('d/m à H:i'),
            ])
        );
    }

    /**
     * Nombre de messages non lus (pour le badge de notification)
     */
    public function unreadCount()
    {
        $count = Message::whereHas('conversation', function ($q) {
            $user = Auth::user();
            $q->where('player_id', $user->id)->orWhere('recruiter_id', $user->id);
        })
        ->where('sender_id', '!=', Auth::id())
        ->where('is_read', false)
        ->count();

        return response()->json(['count' => $count]);
    }
}