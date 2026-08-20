<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\Shortlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    /**
     * Page de recherche simplifiée — affiche les vidéos des joueurs premium
     * Filtres : Poste + Nationalité uniquement
     */
    public function index(Request $request)
    {
        $positions = [
            'Gardien', 'Défenseur central', 'Latéral droit', 'Latéral gauche',
            'Milieu défensif', 'Milieu central', 'Milieu offensif',
            'Ailier droit', 'Ailier gauche', 'Attaquant de pointe', 'Faux 9',
        ];

        // Liste de nationalités courantes pour un menu déroulant
        // (à adapter selon ta base de joueurs réelle)
        $nationalities = [
            'Ivoirienne', 'Sénégalaise', 'Malienne', 'Burkinabè', 'Ghanéenne',
            'Camerounaise', 'Guinéenne', 'Togolaise', 'Béninoise', 'Nigériane',
            'Marocaine', 'Algérienne', 'Tunisienne', 'Française',
        ];

        // On recherche les vidéos approuvées de joueurs PREMIUM actifs
        $query = Video::with(['playerProfile.user'])
            ->where('is_approved', true)
            ->whereHas('playerProfile', function ($pq) use ($request) {
                $pq->where('is_premium', true)
                   ->where('premium_expires_at', '>=', now())
                   ->whereHas('user', fn($q) => $q->where('role', 'player'));

                // --- Filtres simplifiés ---

                // Poste
                if ($request->filled('position')) {
                    $pq->where(function ($q) use ($request) {
                        $q->where('position_main', $request->position)
                          ->orWhere('position_secondary', $request->position);
                    });
                }

                // Nationalité
                if ($request->filled('nationality')) {
                    $pq->where(function ($q) use ($request) {
                        $q->where('nationality', $request->nationality)
                          ->orWhere('second_nationality', $request->nationality);
                    });
                }
            });

        // Tri : les plus récentes en premier
        $query->orderByDesc('created_at');

        $videos = $query->paginate(12)->withQueryString();

        // Récupérer les IDs en shortlist du recruteur courant
        $shortlistedIds = Shortlist::where('recruiter_id', Auth::id())
            ->pluck('player_profile_id')
            ->toArray();

        return view('recruiter.search.index', compact(
            'videos',
            'positions',
            'nationalities',
            'shortlistedIds'
        ));
    }
}