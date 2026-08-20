<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Rediriger vers notre propre page de connexion
        $middleware->redirectGuestsTo(fn (Request $request) => route('auth.login'));

        $middleware->alias([
            'role'               => \App\Http\Middleware\EnsureUserHasRole::class,
            'verified.recruiter' => \App\Http\Middleware\EnsureRecruiterIsVerified::class,
            'premium.player'     => \App\Http\Middleware\EnsurePlayerHasPremium::class,
        ]);

        // Le callback GeniusPay est appelé directement par leur serveur
        // (webhook IPN) : pas de session, pas de token CSRF Laravel possible.
        $middleware->validateCsrfTokens(except: [
            'premium/callback',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();