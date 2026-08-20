<?php
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Player\PhotoController;
use App\Http\Controllers\Player\PlayerProfileController;
use App\Http\Controllers\Player\VideoController;
use App\Http\Controllers\Premium\PremiumController;
use App\Http\Controllers\Recruiter\RecruiterProfileController;
use App\Http\Controllers\Recruiter\SearchController;
use App\Http\Controllers\Recruiter\ShortlistController;
use App\Http\Controllers\Shared\LikeController;
use App\Http\Controllers\Shared\MessageController;
use App\Http\Controllers\Shared\NotificationController;
use Illuminate\Support\Facades\Route;
 
/*
|--------------------------------------------------------------------------
| Web Routes - Football Scouting Platform (Blade + Tailwind)
|--------------------------------------------------------------------------
|
| NB : les middlewares appliqués ici remplacent les appels $this->middleware()
| présents dans les constructeurs de vos contrôleurs (non supportés tels
| quels sur Laravel 13). Vous pouvez supprimer ces lignes dans vos
| contrôleurs, elles sont désormais inutiles et redondantes.
|
*/
 
Route::get('/', function () {
    return view('welcome');
})->name('home');
 
// -------- Authentification (invités uniquement) --------
Route::middleware('guest')->prefix('inscription')->name('auth.')->group(function () {
    Route::get('/', [AuthController::class, 'showRoleChoice'])->name('role-choice');
 
    Route::get('/joueur', [AuthController::class, 'showRegisterPlayer'])->name('register-player');
    Route::post('/joueur', [AuthController::class, 'registerPlayer'])->name('register-player.store');
 
    Route::get('/recruteur', [AuthController::class, 'showRegisterRecruiter'])->name('register-recruiter');
    Route::post('/recruteur', [AuthController::class, 'registerRecruiter'])->name('register-recruiter.store');
});
 
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('auth.login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('auth.login.store');

    Route::get('/connexion/recruteur', [AuthController::class, 'showRecruiterLogin'])->name('auth.login-recruiter');

    Route::get('/admin/connexion', [AuthController::class, 'showAdminLogin'])->name('auth.admin-login');

    // Mot de passe oublié
    Route::get('/mot-de-passe-oublie', [AuthController::class, 'showForgotPassword'])->name('auth.password.request');
    Route::post('/mot-de-passe-oublie', [AuthController::class, 'sendResetLink'])->name('auth.password.email');

    Route::get('/reinitialiser-mot-de-passe/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reinitialiser-mot-de-passe', [AuthController::class, 'resetPassword'])->name('auth.password.update');
});

// -------- Connexion / Inscription via réseaux sociaux --------
// NB : non utilisé côté joueur actuellement (boutons retirés de l'UI),
// conservé au cas où on l'active plus tard pour les recruteurs.
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
    Route::get('/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');
});
 
Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');

// Page d'attente de validation pour recruteurs (connecté mais non vérifié)
Route::get('/recruteur/en-attente', [AuthController::class, 'pendingApproval'])
    ->middleware(['auth', 'role:recruiter'])
    ->name('recruiter.pending');

// -------- Profil joueur : vitrine publique (recruteurs, visiteurs) --------
Route::get('/joueurs/{id}', [PlayerProfileController::class, 'show'])->name('player.profile.show');

// -------- Fichiers média protégés (photos & vidéos) --------
// Volontairement HORS du groupe 'auth'/'role:player' : un recruteur ou un visiteur
// doit pouvoir charger ces fichiers. L'autorisation (propriétaire OU profil Premium
// actif, + is_approved pour les vidéos) est vérifiée à l'intérieur des contrôleurs.
Route::get('/media/photos/{id}', [PhotoController::class, 'serve'])->name('photos.serve');
Route::get('/media/videos/{id}/stream', [VideoController::class, 'stream'])->name('videos.stream');
 
// -------- Interface Joueur --------
Route::middleware(['auth', 'role:player'])->prefix('joueur')->name('player.')->group(function () {
    Route::get('/tableau-de-bord', [PlayerProfileController::class, 'dashboard'])->name('dashboard');
 
    Route::get('/profil', [PlayerProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil', [PlayerProfileController::class, 'update'])->name('profile.update')
        ->middleware('premium.player');
    Route::post('/profil/avatar', [PlayerProfileController::class, 'updateAvatar'])->name('profile.avatar')
        ->middleware('premium.player');
 
    Route::post('/profil/parcours', [PlayerProfileController::class, 'addClubHistory'])->name('profile.club-history.store')
        ->middleware('premium.player');
    Route::delete('/profil/parcours/{historyId}', [PlayerProfileController::class, 'deleteClubHistory'])->name('profile.club-history.destroy');
 
    // Photos
    Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');
    Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store')
        ->middleware('premium.player');
    Route::delete('/photos/{id}', [PhotoController::class, 'destroy'])->name('photos.destroy');
 
    // Vidéos
    Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
    Route::get('/videos/ajouter', [VideoController::class, 'create'])->name('videos.create');
    Route::post('/videos', [VideoController::class, 'store'])->name('videos.store')
        ->middleware('premium.player');
    Route::get('/videos/{id}/modifier', [VideoController::class, 'edit'])->name('videos.edit');
    Route::put('/videos/{id}', [VideoController::class, 'update'])->name('videos.update')
        ->middleware('premium.player');
    Route::delete('/videos/{id}', [VideoController::class, 'destroy'])->name('videos.destroy');
    Route::get('/videos/{id}/regarder', [VideoController::class, 'watch'])->name('videos.watch');
});
 
// -------- Visibilité Premium (350 FCFA / 7 jours) --------
Route::middleware(['auth', 'role:player'])->prefix('premium')->name('premium.')->group(function () {
    Route::get('/', [PremiumController::class, 'index'])->name('index');
    Route::post('/initier', [PremiumController::class, 'initiate'])->name('initiate');
});

// Callback GeniusPay : route PUBLIQUE (webhook serveur-à-serveur, hors session/CSRF)
// La sécurité repose entièrement sur GeniusPayService::verifyPayment().
Route::match(['get', 'post'], '/premium/callback', [PremiumController::class, 'callback'])
    ->name('premium.callback');
 
// -------- Interface Recruteur (Clubs & Équipes Nationales) --------
Route::middleware(['auth', 'role:recruiter', 'verified.recruiter'])->prefix('recruteur')->name('recruiter.')->group(function () {
    Route::get('/tableau-de-bord', [RecruiterProfileController::class, 'dashboard'])->name('dashboard');
 
    Route::get('/profil', [RecruiterProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil', [RecruiterProfileController::class, 'update'])->name('profile.update');
 
    Route::get('/recherche', [SearchController::class, 'index'])->name('search.index');
 
    Route::get('/shortlist', [ShortlistController::class, 'index'])->name('shortlist.index');
    Route::post('/shortlist', [ShortlistController::class, 'store'])->name('shortlist.store');
    Route::put('/shortlist/{id}/notes', [ShortlistController::class, 'updateNotes'])->name('shortlist.notes.update');
    Route::delete('/shortlist/{id}', [ShortlistController::class, 'destroy'])->name('shortlist.destroy');
    Route::post('/shortlist/toggle', [ShortlistController::class, 'toggle'])->name('shortlist.toggle');
});

// -------- Pages légales / RGPD (publiques) --------
Route::get('/mentions-legales', function () {
    return view('legal.mentions');
})->name('legal.mentions');
Route::get('/politique-de-confidentialite', function () {
    return view('legal.privacy');
})->name('legal.privacy');
Route::get('/conditions-utilisation', function () {
    return view('legal.terms');
})->name('legal.terms');
 
// -------- Messagerie (Joueur <-> Recruteur vérifié) --------
Route::middleware('auth')->prefix('messagerie')->name('messages.')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::get('/api/non-lus', [MessageController::class, 'unreadCount'])->name('unread-count');
    Route::get('/{conversationId}', [MessageController::class, 'show'])->name('show');
    Route::post('/initier', [MessageController::class, 'initiate'])->name('initiate');
    Route::post('/{conversationId}/envoyer', [MessageController::class, 'send'])->name('send');
    Route::get('/{conversationId}/nouveaux', [MessageController::class, 'poll'])->name('poll');
});
 
// -------- Signalements (tout utilisateur connecté) --------
Route::post('/signalements', [AdminReportController::class, 'store'])
    ->middleware('auth')
    ->name('reports.store');

// -------- Notifications (tout utilisateur connecté) --------
Route::get('/notifications', [NotificationController::class, 'index'])
    ->middleware('auth')
    ->name('notifications.index');
Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
    ->middleware('auth')
    ->name('notifications.markAllAsRead');
Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
    ->middleware('auth')
    ->name('notifications.markAsRead');
Route::post('/likes/toggle', [LikeController::class, 'toggle'])
    ->middleware('auth')
    ->name('likes.toggle');
 
// -------- Back-Office Admin --------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
 
    Route::get('/utilisateurs', [AdminDashboardController::class, 'users'])->name('users.index');
    Route::post('/utilisateurs/{userId}/statut', [AdminDashboardController::class, 'toggleUserStatus'])->name('users.toggle-status');
    Route::delete('/utilisateurs/{userId}', [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');
 
    // Modération recruteurs
    Route::get('/moderation/recruteurs', [ModerationController::class, 'pendingRecruiters'])->name('moderation.recruiters');
    Route::get('/moderation/recruteurs/{profileId}/preuve', [ModerationController::class, 'viewProofDocument'])->name('moderation.recruiters.proof');
    Route::post('/moderation/recruteurs/{profileId}/approuver', [ModerationController::class, 'approveRecruiter'])->name('moderation.recruiters.approve');
    Route::post('/moderation/recruteurs/{profileId}/rejeter', [ModerationController::class, 'rejectRecruiter'])->name('moderation.recruiters.reject');
 
    // Modération vidéos
    Route::get('/moderation/videos', [ModerationController::class, 'pendingVideos'])->name('moderation.videos');
    Route::post('/moderation/videos/{videoId}/approuver', [ModerationController::class, 'approveVideo'])->name('moderation.videos.approve');
    Route::post('/moderation/videos/{videoId}/rejeter', [ModerationController::class, 'rejectVideo'])->name('moderation.videos.reject');
 
    // Signalements
    Route::get('/signalements', [AdminReportController::class, 'index'])->name('reports.index');
    Route::post('/signalements/{reportId}/resoudre', [AdminReportController::class, 'resolve'])->name('reports.resolve');

    // Paramètres du compte admin
    Route::get('/parametres', [AdminSettingsController::class, 'index'])->name('settings');
    Route::post('/parametres/email', [AdminSettingsController::class, 'updateEmail'])->name('settings.email');
    Route::post('/parametres/mot-de-passe', [AdminSettingsController::class, 'updatePassword'])->name('settings.password');
});