<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDemandeSapeurRequest;
use App\Http\Requests\UpdateDemandeSapeurRequest;
use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Sapeur;
use Illuminate\Http\Request;
use Illuminate\Validation\UnauthorizedException;

class DemandeSapeurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Demande $demande)
    {
        // Vérifier que la demande appartient à l'organisation
        $organisationId = $request->input('_resolved_organisation_id');
        if ($organisationId !== $demande->organisation_id) {
            throw new UnauthorizedException;
        }

        return ['data' => $demande->sapeurs()->get()];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDemandeSapeurRequest $request, Demande $demande)
    {
        // Vérifier que la demande appartient à l'organisation
        $organisationId = $request->input('_resolved_organisation_id');
        if ($organisationId !== $demande->organisation_id) {
            throw new UnauthorizedException;
        }

        // Seules les demandes en édition peuvent être modifiées
        if ($demande->statut !== DemandeStatut::Edition->value) {
            throw new UnauthorizedException('Demande déjà soumise, vous ne pouvez plus la modifier');
        }
        $sapeur = $demande->sapeurs()->create($request->validated());

        $sapeur->groupes()->createMany($request->validated()['groupes']);
        $sapeur->moyensContact()->createMany($request->validated()['moyens_contact']);

        $sapeur = Sapeur::with(['groupes', 'moyensContact'])->find($sapeur->id);

        return ['data' => $sapeur];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDemandeSapeurRequest $request, Demande $demande, Sapeur $sapeur)
    {
        // Vérifier que la demande appartient à l'organisation
        $organisationId = $request->input('_resolved_organisation_id');
        if ($organisationId !== $demande->organisation_id) {
            throw new UnauthorizedException;
        }

        if ($sapeur->demande_id !== $demande->id) {
            throw new UnauthorizedException;
        }

        // Seules les demandes en édition peuvent être modifiées
        if ($demande->statut !== DemandeStatut::Edition->value) {
            throw new UnauthorizedException('Demande déjà soumise, vous ne pouvez plus la modifier');
        }
        $sapeur->update($request->validated());

        $sapeur->groupes()->delete();
        $sapeur->groupes()->createMany($request->validated()['groupes']);
        $sapeur->moyensContact()->delete();
        $sapeur->moyensContact()->createMany($request->validated()['moyens_contact']);

        $sapeur = Sapeur::with(['groupes', 'moyensContact'])->find($sapeur->id);

        return ['data' => $sapeur];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Demande $demande, Sapeur $sapeur)
    {
        // Vérifier que la demande appartient à l'organisation
        $organisationId = $request->input('_resolved_organisation_id');
        if ($organisationId !== $demande->organisation_id) {
            throw new UnauthorizedException;
        }

        if ($sapeur->demande_id !== $demande->id) {
            throw new UnauthorizedException;
        }

        $sapeur->delete();

        return ['data' => 'ok'];
    }
}
