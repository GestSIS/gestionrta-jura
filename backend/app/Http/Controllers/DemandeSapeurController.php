<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDemandeSapeurRequest;
use App\Http\Requests\UpdateDemandeSapeurRequest;
use App\Models\Demande;
use App\Models\Sapeur;
use Illuminate\Validation\UnauthorizedException;

class DemandeSapeurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Demande $demande)
    {
        return ["data" => $demande->sapeurs()];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDemandeSapeurRequest $request, Demande $demande)
    {
        if (!auth()->user()->admin && auth()->user()->organisation_id !== $demande->organisation_id) {
            throw new UnauthorizedException();
        }
        $sapeur = $demande->sapeurs()->create($request->validated());
        return ["data" => $sapeur];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDemandeSapeurRequest $request, Demande $demande, Sapeur $sapeur)
    {
        if (!auth()->user()->admin && auth()->user()->organisation_id !== $demande->organisation_id) {
            throw new UnauthorizedException();
        }
        $sapeur->update($request->validated());
        return ["data" => $sapeur];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Demande $demande, Sapeur $sapeur)
    {
        if (!auth()->user()->admin && auth()->user()->organisation_id !== $demande->organisation_id) {
            throw new UnauthorizedException();
        }
        $sapeur->delete();
        return ["data" => "ok"];
    }
}
