<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSapeurRequest;
use App\Http\Requests\UpdateSapeurRequest;
use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Sapeur;
use Illuminate\Database\Eloquent\Builder;

class SapeurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Demande $demande)
    {
        $user = auth()->user();
        if ($user->organisation_id !== null) {
            return [
                "data" => Sapeur::whereHas(Demande::class, function (Builder $query) {
                    $query->where('statut', '=', DemandeStatut::Reference);
                })->get()
            ];
        } else {
            // TODO: Require organisation_id param ?
            // return ["data" => Sapeur::whereHas()->where('statut', '!=', DemandeStatut::Reference)->get()];
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSapeurRequest $request)
    {
        $user = auth()->user();
        if ($user->organisation_id !== null) {
            // TODO: Check organisation_id
            Sapeur::create($request->validated());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Sapeur $sapeur)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSapeurRequest $request, Sapeur $sapeur)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sapeur $sapeur)
    {
        //
    }
}
