<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\Validation\UnauthorizedException;


class OrganisationDemandeController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Organisation $organisation)
    {
        return [
            "data" => $organisation->demandes()
                ->whereIn('statut', [
                    DemandeStatut::Soumise->value,
                    DemandeStatut::EnCours->value,
                    DemandeStatut::Traitee->value
                ])
                ->orderByDesc('created_at')
                ->get()
        ];
    }

    /**
     * Display the latest submitted specified resource.
     */
    public function latest(int $organisationId)
    {
        $demande = Demande::with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])
            ->where('organisation_id', '=', $organisationId)
            ->whereIn('statut', [
                DemandeStatut::Soumise->value,
                DemandeStatut::EnCours->value,
                DemandeStatut::Traitee->value
            ])
            ->orderBy('created_at', 'desc')
            ->first();

        return ["data" => $demande];
    }
}
