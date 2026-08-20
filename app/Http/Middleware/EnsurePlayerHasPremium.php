<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePlayerHasPremium
{
    public function handle(Request $request, Closure $next): Response
    {
        $user    = Auth::user();
        $profile = $user?->playerProfile;

        if (!$profile || !$profile->isCurrentlyPremium()) {
            $message = 'Vous devez activer votre Visibilité Premium (350 FCFA / semaine) pour publier du contenu.';

            // L'app mobile (iOS/Android) consomme l'API en JSON : pas de redirect HTML pour elle
            if ($request->expectsJson()) {
                return response()->json([
                    'message'  => $message,
                    'redirect' => route('premium.index'),
                ], 402); // 402 Payment Required
            }

            return redirect()
                ->route('premium.index')
                ->with('error', $message);
        }

        return $next($request);
    }
}