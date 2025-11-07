<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDemandeRequest;
use App\Http\Requests\UpdateDemandeRequest;
use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Organisation;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\UnauthorizedException;


class DemandeController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // L'organisation_id est injectée par le middleware OptionalOrganisation
        $organisationId = $request->input('_resolved_organisation_id');

        $demandeRequest = Demande::query();

        // Si organisation_id est null (admin sans org), retourner toutes les demandes soumises/traitées
        if ($organisationId !== null) {
            $demandeRequest->where('organisation_id', '=', $organisationId);
        } else {
            // Admin sans organisation : voir uniquement les demandes soumises/traitées
            $demandeRequest->whereIn('statut', [
                DemandeStatut::Soumise->value,
                DemandeStatut::Traite->value
            ]);
        }

        $demandeRequest->whereNot('statut', '=', DemandeStatut::Reference->value);

        if ($request->has('limit')) {
            $limit = $request->input('limit');
            $demandeRequest = $demandeRequest->limit($limit);
        }
        if ($request->has('before')) {
            $before = $request->input('before');
            $demandeRequest = $demandeRequest->where('created_at', '<', $before);
        }

        return [
            "data" => $demandeRequest
                ->orderByDesc('created_at')
                ->get()
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDemandeRequest $request)
    {
        // L'organisation_id est injectée par le middleware RequireOrganisation
        $organisationId = $request->input('_resolved_organisation_id');

        if ($organisationId === null) {
            throw new UnauthorizedException("Vous n'êtes pas authorisé à créer une demande");
        }

        $existingEditingDemande = Demande::where('organisation_id', '=', $organisationId)->where('statut', '=', DemandeStatut::Edition)->first();
        if ($existingEditingDemande !== null) {
            return new JsonResponse(["erreur" => "Une demande en cours d'édition existe déjà"], 400);
        }

        $data = $request->validated();
        $soumettre = $data['soumettre'] ?? false;
        if (count($data['sapeurs'] ?? []) > 0) {
            $demande = Demande::create([
                'organisation_id' => $organisationId,
                'statut' => $soumettre ? DemandeStatut::Edition : DemandeStatut::Soumise,
                'soumise' => $soumettre ? Carbon::now() : null,
                $data['message'] ?? ''
            ]);
            foreach ($data['sapeurs'] as $sapeur) {
                $sapeur = $demande->sapeurs()->create([...$sapeur, 'traite' => false]);

                $sapeur->groupes()->createMany($sapeur['groupes']);
                $sapeur->moyensContact()->createMany($sapeur['moyens_contact']);
            }
        } else {
            $demande = Demande::create([
                'organisation_id' => $organisationId,
                'statut' => $soumettre ? DemandeStatut::Soumise : DemandeStatut::Edition,
                'soumise' => $soumettre ? Carbon::now() : null,
                'message' => $data['message'] ?? '',
            ]);

            // Import data from latest demande
            $latestDemande = Demande::where('organisation_id', '=', $organisationId)
                ->where('statut', '!=', DemandeStatut::Edition)
                ->with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])
                ->orderBy('created_at', 'desc')
                ->first();
            if ($latestDemande !== null) {
                foreach ($latestDemande->sapeurs as $sap) {
                    $sapeur = $demande->sapeurs()->create([...$sap->toArray(), 'traite' => false]);

                    $sapeur->groupes()->createMany($sap->groupes->toArray());
                    $sapeur->moyensContact()->createMany($sap->moyensContact->toArray());
                }
            }
        }
        return ["data" => $demande];
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Demande $demande)
    {
        // Vérifier que la demande appartient à l'organisation (si pas admin)
        $organisationId = $request->input('_resolved_organisation_id');
        if ($organisationId && $demande->organisation_id !== $organisationId) {
            throw new UnauthorizedException();
        }

        $demande = $demande->with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])->find($demande->id);
        return ["data" => $demande];
    }

    /**
     * Display the latest submitted specified resource.
     */
    public function latest(Request $request, int $organisationId)
    {
        // Vérifier que l'organisation demandée correspond à celle du token/user
        $resolvedOrganisationId = $request->input('_resolved_organisation_id');
        if ($resolvedOrganisationId && $organisationId !== $resolvedOrganisationId) {
            throw new UnauthorizedException();
        }

        $demande = Demande::with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])
            ->where('organisation_id', '=', $organisationId)
            ->whereIn('statut', [DemandeStatut::Soumise, DemandeStatut::Traite])
            ->orderBy('created_at', 'desc')
            ->first();

        return ["data" => $demande];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDemandeRequest $request, Demande $demande)
    {
        // L'organisation_id est injectée par le middleware RequireOrganisation
        $organisationId = $request->input('_resolved_organisation_id');

        if ($organisationId !== $demande->organisation_id) {
            throw new UnauthorizedException("Vous n'êtes pas authorisé à modifier cette demande");
        }

        if ($demande->statut !== DemandeStatut::Edition->value) {
            throw new UnauthorizedException("Demande déjà soumise, vous ne pouvez plus la modifier");
        }

        $data = $request->validated();
        $soumettre = $data['soumettre'] ?? false;
        if ($soumettre === true && !$demande->sapeurs()->exists()) {
            return new JsonResponse(['error' => 'Une demande ne peut pas êre soumise vide'], 400);
        }

        $demande->update([
            'statut' => $soumettre ? DemandeStatut::Soumise : DemandeStatut::Edition,
            'soumise' => $soumettre ? Carbon::now() : null,
            'message' => $data['message'] ?? '',
        ]);
        return ["data" => $demande];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Demande $demande)
    {
        // L'organisation_id est injectée par le middleware RequireOrganisation
        $organisationId = $request->input('_resolved_organisation_id');

        // Seules les demandes en édition de son organisation peuvent être supprimées
        if ($organisationId !== $demande->organisation_id || $demande->statut !== DemandeStatut::Edition->value) {
            throw new UnauthorizedException("Vous n'êtes pas autorisé à supprimer cette demande");
        }

        $demande->delete();
        return ['data' => 'ok'];
    }
}
