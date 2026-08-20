<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PlayerProfile;
use App\Models\RecruiterProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Affiche le formulaire de choix du rôle
     */
    public function showRoleChoice()
    {
        return view('auth.role-choice');
    }

    /**
     * Affiche le formulaire d'inscription joueur
     */
    public function showRegisterPlayer()
    {
        return view('auth.register-player');
    }

    /**
     * Affiche le formulaire d'inscription recruteur
     */
    public function showRegisterRecruiter()
    {
        return view('auth.register-recruiter');
    }

    /**
     * Affiche le formulaire de connexion
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    /**
     * Affiche le formulaire de connexion recruteur
     */
    public function showRecruiterLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login-recruiter');
    }

    /**
     * Affiche le formulaire de connexion administrateur (sans réseaux sociaux)
     */
    public function showAdminLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login-admin');
    }

    /**
     * Inscription d'un joueur
     */
    public function registerPlayer(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:100',
            'email'                 => 'required|email|unique:users,email',
            'password'              => ['required', Password::min(8)],
            'terms'                 => 'accepted',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
            'role'     => 'player',
        ]);

        PlayerProfile::create([
            'user_id'            => $user->id,
            'is_premium'         => false,
            'profile_views'      => 0,
        ]);

        Auth::login($user);

        return redirect()->route('player.profile.edit')
            ->with('success', 'Bienvenue sur Football Connect ! Complétez votre profil pour être visible des recruteurs.');
    }

    /**
     * Inscription d'un recruteur
     */
    public function registerRecruiter(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:100',
            'email'              => 'required|email|unique:users,email',
            'password'           => ['required', 'confirmed', Password::min(8)],
            'club_or_federation' => 'required|string|max:200',
            'role_in_club'       => 'required|string|max:100',
            'country'            => 'required|string|max:100',
            'proof_document'     => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'terms'              => 'accepted',
        ]);

        // Upload sécurisé sur le disque private (non accessible publiquement)
        $proofPath = $request->file('proof_document')
            ->store('proof_documents', 'private');

        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => $request->password,
            'role'        => 'recruiter',
            'is_verified' => false,
        ]);

        RecruiterProfile::create([
            'user_id'            => $user->id,
            'club_or_federation' => $request->club_or_federation,
            'role_in_club'       => $request->role_in_club,
            'country'            => $request->country,
            'proof_document'     => $proofPath,
            'status'             => 'pending',
        ]);

        // Notifier les admins d'une nouvelle demande
        \Illuminate\Support\Facades\Notification::send(
            User::admins()->get(),
            new \App\Notifications\NewRecruiterRegistration($user)
        );

        // Connecter l'utilisateur pour qu'il puisse voir sa page d'attente
        Auth::login($user);

        return redirect()->route('recruiter.pending');
    }

    /**
     * Page d'attente pour le recruteur en cours de validation
     */
    public function pendingApproval()
    {
        $user = Auth::user();

        // Si le recruteur est déjà approuvé, on le redirige vers son dashboard
        if ($user && $user->is_verified) {
            return redirect()->route('recruiter.dashboard');
        }

        $profile = $user?->recruiterProfile;

        return view('auth.pending-approval', compact('user', 'profile'));
    }

    /**
     * Connexion
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $loginType = $request->input('login_type', 'player');

            // Vérifier que le rôle correspond à la page de connexion utilisée
            if ($loginType === 'recruiter' && $user->role !== 'recruiter') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Ce compte n\'est pas un compte recruteur. Veuillez utiliser l\'espace joueur.',
                ]);
            }

            if ($loginType === 'player' && $user->role === 'recruiter') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Ce compte est un compte recruteur. Veuillez utiliser l\'espace recruteur.',
                ]);
            }

            // Recruteur non encore validé → page d'attente (reste connecté)
            if ($user->role === 'recruiter' && !$user->is_verified) {
                return redirect()->route('recruiter.pending');
            }

            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'Ces identifiants ne correspondent à aucun compte.',
        ])->withInput($request->only('email'));
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Vous avez été déconnecté.');
    }

    /**
     * Rediriger selon le rôle
     */
    private function redirectBasedOnRole(User $user): \Illuminate\Http\RedirectResponse
    {
        return match ($user->role) {
            'player'    => redirect()->route('player.dashboard'),
            'recruiter' => redirect()->route('recruiter.dashboard'),
            'admin'     => redirect()->route('admin.dashboard'),
            default     => redirect()->route('home'),
        };
    }

    /**
     * Affiche le formulaire de mot de passe oublié
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Envoie le lien de réinitialisation
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = \Illuminate\Support\Facades\Password::sendResetLink(
            $request->only('email')
        );

        return $status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT
            ? back()->with(['success' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * Affiche le formulaire de réinitialisation
     */
    public function showResetPassword(Request $request, $token = null)
    {
        return view('auth.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    /**
     * Réinitialise le mot de passe
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)],
        ]);

        $status = \Illuminate\Support\Facades\Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => $password
                ])->setRememberToken(\Illuminate\Support\Str::random(60));
                $user->save();
            }
        );

        return $status === \Illuminate\Support\Facades\Password::PASSWORD_RESET
            ? redirect()->route('auth.login')->with('success', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
 