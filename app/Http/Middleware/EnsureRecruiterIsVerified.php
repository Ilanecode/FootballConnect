<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRecruiterIsVerified
{
    /**
     * Alias déclaré : "verified.recruiter".
     * Sécurité en profondeur : la connexion bloque déjà les recruteurs non
     * vérifiés (voir AuthController::login), ce middleware protège en plus
     * les routes recruteur si jamais un accès direct survient.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user && $user->isRecruiter(), 403);

        if (! $user->is_verified) {
            return redirect()->route('recruiter.pending');
        }

        return $next($request);
    }
}
