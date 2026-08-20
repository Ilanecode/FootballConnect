<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Alias déclaré : "role". Usage : ->middleware('role:admin')
     * ou ->middleware('role:recruiter,admin') pour plusieurs rôles autorisés.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Non connecté → redirection vers la page de connexion
        if (!$user) {
            return redirect()->route('auth.login');
        }

        if ($user->is_banned) {
            abort(403, 'Ce compte a été banni.');
        }

        if ($user->is_suspended) {
            abort(403, 'Ce compte est suspendu.');
        }

        abort_unless(in_array($user->role, $roles, true), 403, "Accès réservé aux rôles : " . implode(', ', $roles));

        return $next($request);
    }
}
