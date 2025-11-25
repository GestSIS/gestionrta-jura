<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class RequireOrganisation
{
    /**
     * L'utilisateur doit avoir accès à une organisation.
     * 
     * Accepte :
     * - Session user normal (avec organisation_id)
     * - Token avec organisation_id (admin ou user normal)
     * 
     * Refuse :
     * - Admin sans organisation (session ou token)
     * - User sans organisation
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            abort(401, 'Authentification requise.');
        }

        $organisationId = $this->resolveOrganisationId($user);

        if ($organisationId === null) {
            abort(403, 'Vous devez être lié à une organisation pour effectuer cette action.');
        }

        // Injecter l'organisation_id dans la requête pour les controllers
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
