<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Shortlist;
use App\Models\PlayerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShortlistController extends Controller
{

    /**
     * Liste de la shortlist du recruteur
     */
    public function index()
    {
        $shortlist = Shortlist::where('recruiter_id', Auth::id())
            ->with('playerProfile.user', 'playerProfile.videos')
            ->latest()
            ->paginate(15);

        return view('recruiter.shortlist.index', ['shortlistEntries' => $shortlist]);
    }

    /**
     * Ajouter un joueur à la shortlist
     */
    public function store(Request $request)
    {
        $request->validate([
            'player_profile_id' => 'required|exists:player_profiles,id',
            'notes'             => 'nullable|string|max:1000',
        ]);

        $exists = Shortlist::where('recruiter_id', Auth::id())
            ->where('player_profile_id', $request->player_profile_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('info', 'Ce joueur est déjà dans votre shortlist.');
        }

        Shortlist::create([
            'recruiter_id'      => Auth::id(),
            'player_profile_id' => $request->player_profile_id,
            'notes'             => $request->notes,
        ]);

        $playerProfile = PlayerProfile::find($request->player_profile_id);
        if ($playerProfile && $playerProfile->user) {
            $playerProfile->user->notify(new \App\Notifications\PlayerShortlisted(Auth::user()));
        }

        return redirect()->back()->with('success', 'Joueur ajouté à votre shortlist.');
    }

    /**
     * Mettre à jour les notes privées
     */
    public function updateNotes(Request $request, int $id)
    {
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $entry = Shortlist::where('id', $id)
            ->where('recruiter_id', Auth::id())
            ->firstOrFail();

        $entry->update(['notes' => $request->notes]);

        return redirect()->back()->with('success', 'Notes mises à jour.');
    }

    /**
     * Supprimer un joueur de la shortlist
     */
    public function destroy(int $id)
    {
        $entry = Shortlist::where('id', $id)
            ->where('recruiter_id', Auth::id())
            ->firstOrFail();

        $entry->delete();

        return redirect()->route('recruiter.shortlist.index')
            ->with('success', 'Joueur retiré de votre shortlist.');
    }

    /**
     * Toggle shortlist (AJAX friendly)
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'player_profile_id' => 'required|exists:player_profiles,id',
        ]);

        $entry = Shortlist::where('recruiter_id', Auth::id())
            ->where('player_profile_id', $request->player_profile_id)
            ->first();

        if ($entry) {
            $entry->delete();
            $message = 'Retiré de votre shortlist.';
            $inList  = false;
        } else {
            Shortlist::create([
                'recruiter_id'      => Auth::id(),
                'player_profile_id' => $request->player_profile_id,
                'notes'             => null,
            ]);
            $message = 'Ajouté à votre shortlist.';
            $inList  = true;

            $playerProfile = PlayerProfile::find($request->player_profile_id);
            if ($playerProfile && $playerProfile->user) {
                $playerProfile->user->notify(new \App\Notifications\PlayerShortlisted(Auth::user()));
            }
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => $message, 'in_list' => $inList]);
        }

        return redirect()->back()->with('success', $message);
    }
}
