<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class ValidateTokenCreation
{
    /**
     * Valide la création de tokens :
     * - Admin réel (session) : peut créer n'importe quel token
     * - User avec org : peut créer token uniquement pour son org
     * - Token (admin ou org) : NE PEUT PAS créer de tokens
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Authentification requise.');
        }

        // Les tokens API ne peuvent PAS créer d'autres tokens
        $token = $user->currentAccessToken();
        if ($token instanceof PersonalAccessToken) {
            abort(403, 'Vous ne pouvez pas créer de tokens via un token API. Utilisez une session.');
        }

        // Admin réel (session) : peut créer n'importe quel token
        if ($user->admin) {
            return $next($request);
        }

        // User normal avec organisation
        if ($user->organisation_id !== null) {
            $requestedOrgId = $request->input('organisation_id');

            // Vérifie que c'est bien son organisation
            if ($requestedOrgId !== null && $requestedOrgId != $user->organisation_id) {
                abort(403, 'Vous ne pouvez créer des tokens que pour votre organisation.');
            }

            // Force l'organisation si non fournie
            $request->merge(['organisation_id' => $user->organisation_id]);

            return $next($request);
        }

        abort(403, 'Vous ne pouvez pas créer de tokens.');
    }
}
