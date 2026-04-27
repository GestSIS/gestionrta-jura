<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAgriculteurRequest;
use App\Http\Requests\UpdateAgriculteurRequest;
use App\Models\Agriculteur;
use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\Validation\UnauthorizedException;


class AgriculteurController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // L'organisation_id est injectée par le middleware RequireOrganisation
        // FIXME: optionnal organisationId
        $organisationId = $request->input('_resolved_organisation_id');

        $agriculteursRequest = Agriculteur::with(['moyensContact', 'capacites'])->where('reference', '=', False);
        if ($organisationId !== null) {
            $agriculteursRequest = $agriculteursRequest->where('organisation_id', '=', $organisationId);
        }

        return [
            "data" => $agriculteursRequest->orderBy('communes')->orderBy('tri')->get()
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAgriculteurRequest $request)
    {
        $organisationId = $request->input('_resolved_organisation_id');
        $organisation = Organisation::findOrFail($organisationId);
        if ($organisation->type === 'SIS Entreprise') {
            throw new UnauthorizedException("Vous ne pouvez pas créer d'agriculteur pour une organisation de type SIS Entreprise");
        }

        $latestAgriculteur = Agriculteur::where('organisation_id', $organisationId)
            ->where('reference', false)
            ->where('communes', '=', $request->validated()['communes'])
            ->orderBy('tri', 'desc')
            ->first();

        $agriculteur = new Agriculteur();
        $agriculteur->fill($request->validated());
        $agriculteur->tri = $latestAgriculteur ? $latestAgriculteur->tri + 1 : 1;
        $agriculteur->traite = false;
        $agriculteur->organisation_id = $organisationId;

        $agriculteur->save();

        $agriculteur->capacites()->createMany($request->validated()['capacites']);
        $agriculteur->moyensContact()->createMany($request->validated()['moyens_contact']);

        $agriculteur->load(['moyensContact', 'capacites'])->refresh();
        return response()->json($agriculteur, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAgriculteurRequest $request, Agriculteur $agriculteur)
    {
        $organisationId = $request->input('_resolved_organisation_id');
        if ($organisationId !== $agriculteur->organisation_id) {
            throw new UnauthorizedException();
        }

        $previousCommunes = $agriculteur->communes;
        $reorder = $agriculteur->communes !== $request->validated()['communes'];

        $agriculteur->fill($request->validated());
        if ($reorder) {
            $latestAgriculteur = Agriculteur::where('organisation_id', $agriculteur->organisation_id)
                ->where('reference', false)
                ->where('communes', '=', $request->validated()['communes'])
                ->orderBy('tri', 'desc')
                ->first();
            $agriculteur->tri = $latestAgriculteur ? $latestAgriculteur->tri + 1 : 1;
        }

        $agriculteur->save();

        $agriculteur->capacites()->delete();
        $agriculteur->capacites()->createMany($request->validated()['capacites'] ?? []);
        $agriculteur->moyensContact()->delete();
        $agriculteur->moyensContact()->createMany($request->validated()['moyens_contact'] ?? []);

        if ($reorder) {
            $this->reorderAgriculteurs($agriculteur->organisation_id, $previousCommunes);
            $this->reorderAgriculteurs($agriculteur->organisation_id, $request->validated()['communes']);
        }

        $agriculteur->load(['moyensContact', 'capacites'])->refresh();
        return response()->json($agriculteur);
    }

    public function tri(Request $request, Agriculteur $agriculteur)
    {
        $organisationId = $request->input('_resolved_organisation_id');
        if ($organisationId !== $agriculteur->organisation_id) {
            throw new UnauthorizedException();
        }

        $newTri = $request->input('tri');
        if ($newTri < 1) {
            throw new \InvalidArgumentException("Le tri doit être supérieur ou égal à 1");
        }

        $sameCommunesAgriculteurs = Agriculteur::where('organisation_id', '=', $organisationId)
            ->where('communes', '=', $agriculteur->communes)
            ->where('reference', '=', false)
            ->orderBy('tri')
            ->get();

        if ($newTri < 1 || $newTri > $sameCommunesAgriculteurs->count()) {
            throw new \InvalidArgumentException("Le tri doit être inférieur ou égal au nombre d'agriculteurs dans la même commune");
        }

        // Réordonner les agriculteurs
        foreach ($sameCommunesAgriculteurs as $otherAgriculteur) {
            if ($otherAgriculteur->id === $agriculteur->id) {
                $otherAgriculteur->tri = $newTri;
            } elseif ($otherAgriculteur->tri >= $newTri && $otherAgriculteur->tri < $agriculteur->tri) {
                $otherAgriculteur->tri += 1;
            } elseif ($otherAgriculteur->tri <= $newTri && $otherAgriculteur->tri > $agriculteur->tri) {
                $otherAgriculteur->tri -= 1;
            }
            $otherAgriculteur->save();
        }

        return response()->json($agriculteur);
    }

    private function reorderAgriculteurs($organisationId, $communes)
    {
        $agriculteurs = Agriculteur::where('organisation_id', '=', $organisationId)
            ->where('communes', '=', $communes)
            ->where('reference', '=', false)
            ->orderBy('tri')
            ->get();

        foreach ($agriculteurs as $index => $agriculteur) {
            $agriculteur->tri = $index + 1;
            $agriculteur->save();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Agriculteur $agriculteur)
    {
        // Vérifier que l'agriculteur appartient à l'organisation
        $organisationId = $request->input('_resolved_organisation_id');
        if ($organisationId !== $agriculteur->organisation_id) {
            throw new UnauthorizedException();
        }

        // Seules les demandes en édition peuvent être modifiées
        if ($agriculteur->reference) {
            throw new UnauthorizedException("Agriculteur de référence, vous ne pouvez pas le supprimer");
        }
        $agriculteur->delete();
        return response()->json(null, 204);
    }
}
