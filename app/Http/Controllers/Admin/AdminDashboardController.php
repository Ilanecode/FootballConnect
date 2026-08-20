<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PlayerProfile;
use App\Models\RecruiterProfile;
use App\Models\Video;
use App\Models\Report;
use App\Models\PremiumBoost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{

    /**
     * Tableau de bord admin principal
     */
    public function index()
    {
        // Statistiques globales
        $stats = [
            'total_players'          => User::where('role', 'player')->count(),
            'total_recruiters'       => User::where('role', 'recruiter')->count(),
            'pending_recruiters'     => RecruiterProfile::where('status', 'pending')->count(),
            'pending_videos'         => Video::where('is_approved', false)->count(),
            'open_reports'           => Report::where('status', 'open')->count(),
            'active_premium_players' => PlayerProfile::where('is_premium', true)
                ->where('premium_expires_at', '>=', now())
                ->count(),
            'total_revenue_fcfa'     => PremiumBoost::where('status', 'paid')->sum('amount'),
        ];

        // Nombre de clubs/fédérations uniques
        $stats['total_clubs'] = RecruiterProfile::distinct('club_or_federation')
            ->whereNotNull('club_or_federation')
            ->count('club_or_federation');

        // Derniers recruteurs en attente
        $pendingRecruiters = RecruiterProfile::where('status', 'pending')
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        // Derniers signalements ouverts
        $openReports = Report::where('status', 'open')
            ->with('reporter', 'reportedUser')
            ->latest()
            ->take(5)
            ->get();

        // Dernières vidéos en attente de modération
        $pendingVideos = Video::where('is_approved', false)
            ->with('playerProfile.user')
            ->latest()
            ->take(5)
            ->get();

        // Données pour le graphique des inscriptions (7 derniers mois)
        $months = [];
        $playerSignups = [];
        $recruiterSignups = [];

        for ($i = 6; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $months[] = $month->translatedFormat('M'); // ex: 'Jan', 'Fév'

            $playerSignups[] = User::where('role', 'player')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();

            $recruiterSignups[] = User::where('role', 'recruiter')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        $inscriptionsChart = [
            'labels' => $months,
            'players' => $playerSignups,
            'recruiters' => $recruiterSignups,
        ];

        // Données pour le graphique de répartition par pays (top 4 pays + autres)
        $topCountries = PlayerProfile::select('country_of_residence as country', DB::raw('count(*) as total'))
            ->whereNotNull('country_of_residence')
            ->groupBy('country_of_residence')
            ->orderByDesc('total')
            ->take(4)
            ->get();

        $otherCountriesCount = PlayerProfile::whereNotNull('country_of_residence')
            ->whereNotIn('country_of_residence', $topCountries->pluck('country'))
            ->count();

        $countriesLabels = $topCountries->pluck('country')->toArray();
        $countriesData = $topCountries->pluck('total')->toArray();

        if ($otherCountriesCount > 0) {
            $countriesLabels[] = 'Autres';
            $countriesData[] = $otherCountriesCount;
        }

        // On garde une trace explicite : y a-t-il de vraies données ou pas ?
        // (avant, ce bloc injectait des chiffres factices [35, 25, 15, 15, 10]
        // qui affichaient un total de 100 même quand la base était vide/incomplète)
        $hasCountryData = !empty($countriesData);

        $countriesChart = [
            'labels' => $countriesLabels,
            'data' => $countriesData,
            'total' => array_sum($countriesData),
            'has_data' => $hasCountryData,
        ];

        return view('admin.dashboard', compact('stats', 'pendingRecruiters', 'openReports', 'pendingVideos', 'inscriptionsChart', 'countriesChart'));
    }

    /**
     * Liste de tous les utilisateurs
     */
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->with('recruiterProfile', 'playerProfile')
            ->latest()
            ->paginate(25);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Suspendre / Activer un compte
     */
    public function toggleUserStatus(int $userId)
    {
        $user = User::findOrFail($userId);

        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas suspendre votre propre compte.');
        }

        $user->update(['is_suspended' => !$user->is_suspended]);

        $status = $user->is_suspended ? 'suspendu' : 'réactivé';

        return redirect()->back()->with('success', "Le compte de {$user->name} a été {$status}.");
    }

    /**
     * Supprimer un compte
     */
    public function destroyUser(int $userId)
    {
        $user = User::findOrFail($userId);

        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->back()->with('success', "Le compte de {$user->name} a été supprimé.");
    }
}