<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class RequireAdmin
{
    /**
     * L'utilisateur doit être admin.
     *
     * Accepte :
     * - Session admin (pas de token) = vrai admin
     * - Token admin (sans organisation_id)
     *
     * Refuse :
     * - Token avec organisation_id (même si user est admin)
     * - User non-admin
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || !$user->admin) {
            abort(403, 'Droits administrateur requis.');
        }

        $token = $user->currentAccessToken();

        // Si pas de token OU TransientToken (session) : OK (vrai admin)
        if (! $token || ! $token instanceof PersonalAccessToken) {
            return $next($request);
        }

        // Si token API, vérifier qu'il n'est PAS lié à une organisation
        // Un token est lié à une organisation s'il a une ability "organisation:*"
        foreach ($token->abilities as $ability) {
            if (str_starts_with($ability, 'organisation:')) {
                abort(403, 'Ce token ne peut pas effectuer des actions administrateur. Utilisez un token admin ou connectez-vous.');
            }
        }

        // Token admin valide (sans organisation)
        return $next($request);
    }
}
