<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class OptionalOrganisation
{
    /**
     * Middleware qui résout l'organisation_id si disponible, mais ne bloque pas si absente.
     * 
     * Utilisé pour les routes où l'organisation est optionnelle (ex: fichiers.index)
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            abort(401, 'Authentification requise.');
        }

        $organisationId = $this->resolveOrganisationId($user);

        if ($organisationId === null && ! $user->admin) {
            abort(403, 'Vous devez être lié à une organisation pour effectuer cette action.');
        }

        // Injecter l'organisation_id dans la requête (peut être null pour les admins)
        $request->merge(['_resolved_organisation_id' => $organisationId]);

        return $next($request);
    }

    /**
     * Résout l'organisation_id depuis l'utilisateur ou le token
     */
    private function resolveOrganisationId($user): ?int
    {
        // Si utilisateur normal avec organisation
        if ($user->organisation_id !== null) {
            return $user->organisation_id;
        }

        // Si admin avec token API ayant une organisation
        $token = $user->currentAccessToken();

        if ($token && $user->admin && $token instanceof PersonalAccessToken) {
            foreach ($token->abilities as $ability) {
                if (str_starts_with($ability, 'organisation:')) {
                    return (int) str_replace('organisation:', '', $ability);
                }
            }
        }

        return null;
    }
}
