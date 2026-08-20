<?php
 
namespace App\Http\Controllers\Player;
 
use App\Http\Controllers\Controller;
use App\Models\PlayerProfile;
use App\Models\ClubHistory;
use App\Models\ProfileView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
 
class PlayerProfileController extends Controller
{
 
    /**
     * Tableau de bord principal du joueur
     */
    public function dashboard()
    {
        $user    = Auth::user();
        $profile = $user->playerProfile()->with(['videos', 'photos', 'clubHistories'])->firstOrFail();
 
        // Statistiques de visibilité
        $viewsThisWeek  = ProfileView::where('player_profile_id', $profile->id)
            ->whereBetween('viewed_at', [now()->startOfWeek(), now()])
            ->count();
 
        $viewsThisMonth = ProfileView::where('player_profile_id', $profile->id)
            ->whereMonth('viewed_at', now()->month)
            ->count();
 
        $viewsTotal     = $profile->profile_views;
        
        $videoViews = \App\Models\Video::where('player_profile_id', $profile->id)->sum('views_count');
        
        $unreadMessages = \App\Models\Message::where('sender_id', '!=', $user->id)
            ->whereHas('conversation', function($q) use($user) { 
                $q->where('player_id', $user->id); 
            })->where('is_read', false)->count();
            
        $favoritesCount = \App\Models\Shortlist::where('player_profile_id', $profile->id)->count();

        $recentViewers  = ProfileView::where('player_profile_id', $profile->id)
            ->with('recruiter.recruiterProfile')
            ->latest('viewed_at')
            ->take(5)
            ->get();
 
        // Profil complété à X%
        $completionScore = $this->calculateProfileCompletion($profile);
 
        return view('player.dashboard', compact(
            'user',
            'profile',
            'viewsThisWeek',
            'viewsThisMonth',
            'viewsTotal',
            'videoViews',
            'unreadMessages',
            'favoritesCount',
            'recentViewers',
            'completionScore'
        ));
    }
 
    /**
     * Formulaire d'édition du profil
     */
    public function edit()
    {
        $user    = Auth::user();
        $profile = $user->playerProfile()->with('clubHistories')->firstOrFail();
 
        $positions = [
            'Gardien', 'Défenseur central', 'Latéral droit', 'Latéral gauche',
            'Milieu défensif', 'Milieu central', 'Milieu offensif',
            'Ailier droit', 'Ailier gauche', 'Attaquant de pointe', 'Faux 9',
        ];
 
        $technicalQualities = [
            'Vitesse', 'Dribble', 'Passe courte', 'Passe longue',
            'Frappe', 'Jeu de tête', 'Placement', 'Vision du jeu',
            'Pressing', 'Leadership',
        ];
 
        return view('player.profile.edit', compact('user', 'profile', 'positions', 'technicalQualities'));
    }
 
    /**
     * Mise à jour du profil
     */
    public function update(Request $request)
    {
        $user    = Auth::user();
        $profile = $user->playerProfile;
 
        $request->validate([
            'name'               => 'required|string|max:100',
            'date_of_birth'      => 'required|date|before:-14 years',
            'nationality'        => 'required|string|max:100',
            'second_nationality' => 'nullable|string|max:100',
            'position_main'      => 'required|string|max:60',
            'position_secondary' => 'nullable|string|max:60',
            'strong_foot'        => 'required|in:Droit,Gauche,Les deux',
            'height'             => 'required|numeric|min:140|max:220',
            'weight'             => 'required|numeric|min:40|max:130',
            'bio'                => 'nullable|string|max:1000',
            'technical_qualities' => 'nullable|string|max:255',
            'behavioral_qualities'=> 'nullable|string|max:255',
            'city'               => 'nullable|string|max:100',
            'country_of_residence' => 'required|string|max:100',
            'current_club'       => 'nullable|string|max:150',
            'current_club_matches' => 'nullable|integer|min:0',
            'current_club_goals' => 'nullable|integer|min:0',
            'current_club_assists' => 'nullable|integer|min:0',
            'current_level'      => 'nullable|string|max:100',
            'availability'       => 'nullable|in:Immédiate,Sous 3 mois,Sous 6 mois,Non disponible',
            'youtube_link'       => 'nullable|url|max:255',
            'instagram_link'     => 'nullable|url|max:255',
            'phone'              => 'nullable|string|max:20',
        ]);
 
        // Mise à jour du nom et téléphone (sur User)
        $user->update([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);
 
        // Mise à jour du profil joueur
        $profile->update([
            'date_of_birth'       => $request->date_of_birth,
            'nationality'         => $request->nationality,
            'second_nationality'  => $request->second_nationality,
            'position_main'       => $request->position_main,
            'position_secondary'  => $request->position_secondary,
            'strong_foot'         => $request->strong_foot,
            'height'              => $request->height,
            'weight'              => $request->weight,
            'bio'                 => $request->bio,
            'technical_qualities' => json_encode($request->technical_qualities ? array_map('trim', explode(',', $request->technical_qualities)) : []),
            'behavioral_qualities'=> json_encode($request->behavioral_qualities ? array_map('trim', explode(',', $request->behavioral_qualities)) : []),
            'city'                => $request->city,
            'country_of_residence' => $request->country_of_residence,
            'current_club'        => $request->current_club,
            'current_club_matches'=> $request->current_club_matches,
            'current_club_goals'  => $request->current_club_goals,
            'current_club_assists'=> $request->current_club_assists,
            'current_level'       => $request->current_level,
            'availability'        => $request->availability,
            'youtube_link'        => $request->youtube_link,
            'instagram_link'      => $request->instagram_link,
        ]);
 
        return redirect()->route('player.profile.edit')
            ->with('success', 'Votre profil a été mis à jour avec succès.');
    }
 
    /**
     * Upload photo de profil
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);
 
        $user    = Auth::user();
        $profile = $user->playerProfile;
 
        // Supprimer l'ancienne photo
        if ($profile->avatar && Storage::disk('public')->exists($profile->avatar)) {
            Storage::disk('public')->delete($profile->avatar);
        }
 
        $path = $request->file('avatar')->store('avatars/players', 'public');
        $profile->update(['avatar' => $path]);
 
        return redirect()->back()->with('success', 'Photo de profil mise à jour.');
    }
 
    /**
     * Profil public d'un joueur (vu par les recruteurs)
     */
    public function show(int $id)
    {
        $profile = PlayerProfile::with([
            'user',
            'videos'    => fn($q) => $q->where('is_approved', true)->orderBy('created_at', 'desc'),
            'photos',
            'clubHistories' => fn($q) => $q->orderBy('start_year', 'desc'),
        ])->findOrFail($id);

        // Le joueur lui-même peut toujours voir son propre profil en entier
        $isOwner = Auth::check() && Auth::id() === $profile->user_id;

        // Le contenu (CV détaillé, photos, vidéos, parcours) n'est visible
        // aux recruteurs que si le Premium est actif au moment de la consultation
        $contentVisible = $isOwner || $profile->isCurrentlyPremium();

        if (!$contentVisible) {
            // On vide les collections pour ne rien exposer à la vue,
            // sans casser le rendu (les relations restent des collections vides)
            $profile->setRelation('videos', $profile->videos->take(0));
            $profile->setRelation('photos', $profile->photos->take(0));
            $profile->setRelation('clubHistories', $profile->clubHistories->take(0));
        }

        // Enregistrer la vue si c'est un recruteur authentifié
        if (Auth::check() && Auth::user()->role === 'recruiter') {
            $alreadyViewed = ProfileView::where('player_profile_id', $profile->id)
                ->where('recruiter_id', Auth::id())
                ->whereDate('viewed_at', today())
                ->exists();

            if (!$alreadyViewed) {
                ProfileView::create([
                    'player_profile_id' => $profile->id,
                    'recruiter_id'      => Auth::id(),
                    'viewed_at'         => now(),
                ]);

                $profile->increment('profile_views');
            }
        }

        $user = $profile->user;

        return view('player.profile.show', compact('profile', 'user', 'contentVisible'));
    }
 
    /**
     * Ajouter une entrée au parcours club
     */
    public function addClubHistory(Request $request)
    {
        $request->validate([
            'club_name'  => 'required|string|max:150',
            'level'      => 'required|string|max:100',
            'start_year' => 'required|integer|min:1990|max:' . date('Y'),
            'end_year'   => 'nullable|integer|min:1990|max:' . (date('Y') + 1),
            'is_current' => 'boolean',
            'achievements' => 'nullable|string|max:500',
            'matches'    => 'nullable|integer|min:0',
            'goals'      => 'nullable|integer|min:0',
            'assists'    => 'nullable|integer|min:0',
        ]);
 
        $profile = Auth::user()->playerProfile;
 
        ClubHistory::create([
            'player_profile_id' => $profile->id,
            'club_name'         => $request->club_name,
            'level'             => $request->level,
            'start_year'        => $request->start_year,
            'end_year'          => $request->is_current ? null : $request->end_year,
            'is_current'        => $request->boolean('is_current'),
            'achievements'      => $request->achievements,
            'matches'           => $request->matches,
            'goals'             => $request->goals,
            'assists'           => $request->assists,
        ]);
 
        return redirect()->back()->with('success', 'Expérience en club ajoutée.');
    }
 
    /**
     * Supprimer une entrée du parcours club
     */
    public function deleteClubHistory(int $historyId)
    {
        $profile = Auth::user()->playerProfile;
 
        $history = ClubHistory::where('id', $historyId)
            ->where('player_profile_id', $profile->id)
            ->firstOrFail();
 
        $history->delete();
 
        return redirect()->back()->with('success', 'Entrée supprimée.');
    }
 
    /**
     * Calcul du score de complétion du profil
     */
    private function calculateProfileCompletion(PlayerProfile $profile): int
    {
        $fields = [
            $profile->avatar,
            $profile->bio,
            $profile->date_of_birth,
            $profile->nationality,
            $profile->position_main,
            $profile->strong_foot,
            $profile->height,
            $profile->weight,
            $profile->current_club,
            $profile->technical_qualities,
            $profile->clubHistories->count() > 0,
            $profile->videos->count() > 0,
        ];
 
        $filled = count(array_filter($fields));
 
        return (int) round(($filled / count($fields)) * 100);
    }
}