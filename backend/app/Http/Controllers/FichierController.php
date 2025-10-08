<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFichierRequest;
use App\Http\Requests\UpdateFichierRequest;
use App\Models\Fichier;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\UnauthorizedException;

class FichierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ["data" => Fichier::all()];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFichierRequest $request)
    {
        $validated = $request->validated();

        $organisationId = $validated['organisation_id'] ?? 'sans_organisation';
        $folder = 'fichiers/' . $organisationId;

        $file = $request->file('fichier');
        $originalName = $file->getClientOriginalName();
        $path = $file->store($folder);

        $fichier = Fichier::create([
            'nom' => $originalName,
            'uri' => $path,
            'organisation_id' => $validated['organisation_id'] === '' ? null : $validated['organisation_id'],
            'type' => '',
        ]);

        return response()->json([
            'message' => 'Fichier uploadé avec succès.',
            'fichier' => $fichier,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Fichier $fichier)
    {
        $user = auth()->user();
        if (
            !$user->admin &&
            $fichier->organisation_id !== null &&
            $fichier->organisation_id !== $user->organisation_id
        ) {
            dd($fichier->organisation_id);
            throw new UnauthorizedException();
        }

        if (!Storage::exists($fichier->uri)) {
            return response()->json(['message' => 'Fichier introuvable sur le serveur.'], 404);
        }

        return Storage::download($fichier->uri, $fichier->nom);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFichierRequest $request, Fichier $fichier)
    {
        $validated = $request->validated();

        $user = auth()->user();

        if (
            !$user->admin &&
            $fichier->organisation_id !== null &&
            $fichier->organisation_id !== $user->organisation_id
        ) {
            throw new UnauthorizedException();
        }

        // Supprimer l'ancien fichier s'il existe
        if (Storage::exists($fichier->uri)) {
            Storage::delete($fichier->uri);
        }

        $newFile = $request->file('fichier');
        $originalName = $newFile->getClientOriginalName();

        $organisationId = $validated['organisation_id'] ?? $fichier->organisation_id ?? 'sans_organisation';
        $folder = 'fichiers/' . $organisationId;

        $newPath = $newFile->store($folder);

        $fichier->update([
            'nom' => $originalName,
            'uri' => $newPath,
            'organisation_id' => $validated['organisation_id'] === '' ? null : $validated['organisation_id'],
        ]);

        return response()->json([
            'message' => 'Fichier mis à jour avec succès.',
            'fichier' => $fichier,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fichier $fichier)
    {
        if (Storage::exists($fichier->uri)) {
            Storage::delete($fichier->uri);
        }

        $fichier->delete();

        return response()->json([
            'message' => 'Fichier supprimé avec succès.'
        ]);
    }
}
