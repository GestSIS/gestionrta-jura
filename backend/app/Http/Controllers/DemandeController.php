<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDemandeRequest;
use App\Http\Requests\UpdateDemandeRequest;
use App\Models\Demande;
use Illuminate\Validation\UnauthorizedException;

enum DemandeStatut: int
{
    case Reference = -1;
    case Edition = 0;
    case Soumise = 1;
    case Traite = 2;
}

class DemandeController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        if ($user->organisation_id !== null) {
            return [
                "data" => Demande::where('organisation_id', '=', $user->organisation_id)
                    ->where('statut', '!=', DemandeStatut::Reference)->get()
            ];
        } else {
            return ["data" => Demande::whereIn('statut', [DemandeStatut::Soumise, DemandeStatut::Reference])->get()];
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDemandeRequest $request)
    {
        $user = auth()->user();
        $organisationId = $user->organisation_id;
        if ($organisationId === null) {
            throw new UnauthorizedException("Vous n'êtes pas authorisé à créer un demande");
        }
        $data = $request->validated();
        if (count($data['sapeurs'] ?? []) > 0) {
            // TODO: insert sapeurs
            $demande = [];
        } else {
            $demande = Demande::create(['organisation_id' => $organisationId, 'statut' => DemandeStatut::Edition, $data['message'] ?? '']);
            // TODO: Load sapeurs from latest demande
        }
        return ["data" => $demande];
    }

    /**
     * Display the specified resource.
     */
    public function show(Demande $demande)
    {
        $user = auth()->user();
        if (!$user->admin && $demande->organisation_id !== $user->organisation_id) {
            throw new UnauthorizedException();
        }
        $demande = $demande->with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])->find($demande->id);
        return ["data" => $demande];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDemandeRequest $request, Demande $demande)
    {
        // $user = auth()->user();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Demande $demande)
    {
        $user = auth()->user();
        if (
            !($user->admin || (
                $user->organisation_id === $demande->organisation_id
                && $demande->statut === DemandeStatut::Edition
            ))
        ) {
            throw new UnauthorizedException("Vous n'êtes pas autorisé à supprimer cette demande");
        }

        $demande->delete();
        return ['data' => 'ok'];
    }
}
