<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use \Illuminate\Http\Request;
use Sentry\Laravel\Integration;
use App\Exceptions\AlreadyAuthenticatedException;
use Spatie\HttpLogger\Middlewares\HttpLogger;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->use([
            \Illuminate\Foundation\Http\Middleware\InvokeDeferredCallbacks::class,
            // \Illuminate\Http\Middleware\TrustHosts::class,
            \Illuminate\Http\Middleware\TrustProxies::class,
            \Illuminate\Http\Middleware\HandleCors::class,
            \Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance::class,
            \Illuminate\Http\Middleware\ValidatePostSize::class,
            \Illuminate\Foundation\Http\Middleware\TrimStrings::class,
            // \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
            HttpLogger::class,
        ]);
        $middleware->statefulApi();

        // Enregistrer les middlewares personnalisés
        $middleware->alias([
            'require.admin' => \App\Http\Middleware\RequireAdmin::class,
            'require.org' => \App\Http\Middleware\RequireOrganisation::class,
            'optional.org' => \App\Http\Middleware\OptionalOrganisation::class,
            'validate.token' => \App\Http\Middleware\ValidateTokenCreation::class,
        ]);

        // Exclure la route XML de la protection CSRF (API externe avec auth basique)
        $middleware->validateCsrfTokens(except: [
            'gestionRtaJura/interfaceXML/*',
        ]);

        // Le callback doit retourner un chemin : une Response serait convertie en texte
        // (avec ses en-têtes) dans l'en-tête Location → "Header may not contain more than
        // a single header". Pour le JSON, on interrompt donc avec la réponse voulue.
        $middleware->redirectUsersTo(function (Request $request) {
            if ($request->expectsJson()) {
                throw new HttpResponseException(response()->json(['message' => 'Already authenticated.'], 200));
            }

            return '/';
        });

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return '/';
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        Integration::handles($exceptions);
    })->create();
