<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PlayerProfile;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected array $allowedProviders = ['google', 'facebook', 'linkedin-openid'];

    public function redirect(string $provider)
    {
        if (!in_array($provider, $this->allowedProviders)) {
            abort(404);
        }

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        if (!in_array($provider, $this->allowedProviders)) {
            abort(404);
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('auth.role-choice')
                ->with('error', 'La connexion a échoué. Veuillez réessayer.');
        }

        $user = User::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if (!$user) {
            $user = User::where('email', $socialUser->getEmail())->first();

            if ($user) {
                $user->update([
                    'provider'    => $provider,
                    'provider_id' => $socialUser->getId(),
                ]);
            } else {
                $user = User::create([
                    'name'        => $socialUser->getName() ?? $socialUser->getNickname(),
                    'email'       => $socialUser->getEmail(),
                    'password'    => null,
                    'role'        => 'player',
                    'provider'    => $provider,
                    'provider_id' => $socialUser->getId(),
                    'email_verified_at' => now(),
                ]);

                PlayerProfile::create([
                    'user_id' => $user->id,
                    'avatar'  => null,
                ]);
            }
        }

        Auth::login($user, true);

        return redirect()->route('player.dashboard')
            ->with('success', 'Bienvenue sur Football Connect !');
    }
}