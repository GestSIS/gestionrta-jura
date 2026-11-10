<?php

namespace App\Http\Controllers;

use App\Http\Requests\RenommerListeAgriculteurRequest;
use App\Http\Requests\StoreAgriculteurRequest;
use App\Http\Requests\TriAgriculteurRequest;
use App\Http\Requests\UpdateAgriculteurRequest;
use App\Models\Agriculteur;
use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $agriculteursRequest = Agriculteur::with(['moyensContact', 'capacites'])->where('reference', '=', false);
        if ($organisationId !== null) {
            $agriculteursRequest = $agriculteursRequest->where('organisation_id', '=', $organisationId);
        }

        return [
            'data' => $agriculteursRequest->orderBy('communes')->orderBy('tri')->get(),
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAgriculteurRequest $request)
    {
        $organisationId = $request->input('_resolved_organisation_id');
        $organisation = Organisation::findOrFail($organisationId);

        $latestAgriculteur = Agriculteur::where('organisation_id', $organisationId)
            ->where('reference', false)
            ->where('communes', '=', $request->validated()['communes'])
            ->orderBy('tri', 'desc')
            ->first();

        $agriculteur = new Agriculteur;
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
            throw new UnauthorizedException;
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

        $agriculteur->touch();

        if ($reorder) {
            $this->reorderAgriculteurs($agriculteur->organisation_id, $previousCommunes);
            $this->reorderAgriculteurs($agriculteur->organisation_id, $request->validated()['communes']);
        }

        $agriculteur->load(['moyensContact', 'capacites'])->refresh();

        return response()->json($agriculteur);
    }

    public function tri(TriAgriculteurRequest $request, Agriculteur $agriculteur)
    {
        $organisationId = $request->input('_resolved_organisation_id');
        if ($organisationId !== $agriculteur->organisation_id) {
            throw new UnauthorizedException;
        }

        $sameCommunesAgriculteurs = Agriculteur::where('organisation_id', '=', $organisationId)
            ->where('communes', '=', $agriculteur->communes)
            ->where('reference', '=', false)
            ->orderBy('tri')
            ->get();

        // Les tri stockés peuvent avoir des trous (suppressions passées) : un tri
        // au-delà de la fin signifie « placer en dernier », et la renumérotation
        // par index remet la commune en séquence 1..N.
        $newTri = min($request->validated()['tri'], $sameCommunesAgriculteurs->count());

        $ordered = $sameCommunesAgriculteurs->reject(fn ($other) => $other->id === $agriculteur->id)->values();
        $ordered->splice($newTri - 1, 0, [$agriculteur]);

        DB::transaction(function () use ($ordered) {
            foreach ($ordered as $index => $otherAgriculteur) {
                $otherAgriculteur->tri = $index + 1;
                $otherAgriculteur->save();
            }
        });

        return response()->json($agriculteur);
    }

    /**
     * Renomme une liste (communes) en conservant l'ordre de ses agriculteurs.
     * Si une liste du même nom existe déjà, les agriculteurs sont ajoutés à sa suite.
     */
    public function renommerListe(RenommerListeAgriculteurRequest $request)
    {
        $organisationId = $request->input('_resolved_organisation_id');
        $communes = $request->validated()['communes'];
        $nouvellesCommunes = $request->validated()['nouvelles_communes'];

        DB::transaction(function () use ($organisationId, $communes, $nouvellesCommunes) {
            $agriculteurs = Agriculteur::where('organisation_id', '=', $organisationId)
                ->where('communes', '=', $communes)
                ->where('reference', '=', false)
                ->orderBy('tri')
                ->lockForUpdate()
                ->get();

            $offset = (int) Agriculteur::where('organisation_id', '=', $organisationId)
                ->where('communes', '=', $nouvellesCommunes)
                ->where('reference', '=', false)
                ->whereNotIn('id', $agriculteurs->pluck('id'))
                ->max('tri');

            foreach ($agriculteurs as $index => $agriculteur) {
                $agriculteur->communes = $nouvellesCommunes;
                $agriculteur->tri = $offset + $index + 1;
                $agriculteur->save();
            }

            $this->reorderAgriculteurs($organisationId, $nouvellesCommunes);
        });

        return response()->json(null, 204);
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
            throw new UnauthorizedException;
        }

        // Seules les demandes en édition peuvent être modifiées
        if ($agriculteur->reference) {
            throw new UnauthorizedException('Agriculteur de référence, vous ne pouvez pas le supprimer');
        }
        $agriculteur->delete();
        $this->reorderAgriculteurs($agriculteur->organisation_id, $agriculteur->communes);

        return response()->json(null, 204);
    }
}
