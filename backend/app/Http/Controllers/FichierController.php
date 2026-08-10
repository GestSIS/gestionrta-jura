<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkUploadFichierRequest;
use App\Http\Requests\StoreFichierRequest;
use App\Http\Requests\UpdateFichierRequest;
use App\Models\Fichier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\UnauthorizedException;

class FichierController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // L'organisation_id est injectée par le middleware RequireOrganisation
        $organisationId = $request->input('_resolved_organisation_id');

        if ($organisationId === null) {
            return ["data" => Fichier::all()];
        } else {
            return [
                "data" => Fichier::where('organisation_id', $organisationId)
                    ->orWhereNull('organisation_id')
                    ->get()
            ];
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFichierRequest $request)
    {
        $validated = $request->validated();

        $organisationId = $validated['organisation_id'] ?? null;

        // Convertir chaîne vide en null
        if ($organisationId === '') {
            $organisationId = null;
        }

        $folder = 'fichiers/' . ($organisationId ?? 'sans_organisation');

        $file = $request->file('fichier');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);

        // Sanitize the original name before storing
        $sanitizedName = self::sanitizeFilename($originalName);

        $finalUri = self::generateUniqueName($baseName, $extension, $folder);
        $path = $file->storeAs($folder, $finalUri);

        $fichier = Fichier::create([
            'nom' => $sanitizedName, // nom original conservé
            'uri' => $path,         // uri unique
            'organisation_id' => $organisationId,
        ]);

        return response()->json([
            'message' => 'Fichier uploadé avec succès.',
            'fichier' => $fichier,
        ]);
    }

    /**
     * Sanitize filename to prevent header injection
     */
    private static function sanitizeFilename(string $filename): string
    {
        // Remove newlines, carriage returns, and other control characters
        return preg_replace('/[\x00-\x1F\x7F]/', '', $filename);
    }

    /**
     * Génère un nom de fichier unique dans le dossier donné
     */
    private static function generateUniqueName(string $base, string $ext, string $folder): string
    {
        $i = 1;
        $candidate = "$base.$ext";
        while (Storage::exists("$folder/$candidate")) {
            $candidate = "$base" . '_' . $i . ".$ext";
            $i++;
        }
        return $candidate;
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Fichier $fichier)
    {
        $user = $request->user();

        // L'organisation_id résolu par le middleware OptionalOrganisation
        $organisationId = $request->input('_resolved_organisation_id');

        // Si le fichier est lié à une organisation, vérifier l'accès
        if ($fichier->organisation_id !== null) {
            // Admin : accès si pas d'organisation spécifiée OU organisation correspondante
            if ($user->admin) {
                if ($organisationId !== null && $organisationId !== $fichier->organisation_id) {
                    throw new UnauthorizedException('Accès refusé à ce fichier.');
                }
            }
            // User normal : vérifier que l'organisation correspond
            elseif ($fichier->organisation_id !== $user->organisation_id) {
                throw new UnauthorizedException('Accès refusé à ce fichier.');
            }
        }

        // Fichier sans organisation : accessible par tous les authentifiés

        if (!Storage::exists($fichier->uri)) {
            return response()->json(['message' => 'Fichier introuvable sur le serveur.'], 404);
        }

        // Sanitize filename to prevent header injection
        $safeFilename = self::sanitizeFilename($fichier->nom);
        return Storage::download($fichier->uri, $safeFilename);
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

        if (Storage::exists($fichier->uri)) {
            Storage::delete($fichier->uri);
        }

        $newFile = $request->file('fichier');

        $originalName = $newFile->getClientOriginalName();
        $extension = $newFile->getClientOriginalExtension();
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);

        // Sanitize the original name before storing
        $sanitizedName = self::sanitizeFilename($originalName);

        $organisationId = $validated['organisation_id'] ?? $fichier->organisation_id ?? 'sans_organisation';
        $folder = 'fichiers/' . $organisationId;

        $finalUri = self::generateUniqueName($baseName, $extension, $folder);
        $newPath = $newFile->storeAs($folder, $finalUri);

        $updatedOrganisationId = $validated['organisation_id'] ?? null;

        $fichier->update([
            'nom' => $sanitizedName,
            'uri' => $newPath,
            'organisation_id' => $updatedOrganisationId === '' ? null : $updatedOrganisationId,
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Fichier mis à jour avec succès.',
            'fichier' => $fichier,
        ]);
    }

    /**
     * Upload ou mise à jour de plusieurs fichiers à la fois.
     */
    public function bulkUpload(BulkUploadFichierRequest $request)
    {
        $validated = $request->validated();

        $files = $request->file('file') ?? [];
        $ids = $request->input('id', []);
        $organisationIds = $request->input('organisation_id', []);

        $results = [];
        $errors = [];

        foreach ($files as $index => $file) {
            try {
                $fichierId = $ids[$index] ?? null;
                $organisationId = $organisationIds[$index] ?? null;

                // Convertir chaîne vide en null
                if ($organisationId === '') {
                    $organisationId = null;
                }

                // Récupérer le nom et l'extension du fichier
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $baseName = pathinfo($originalName, PATHINFO_FILENAME);

                // Sanitize the original name before storing
                $sanitizedName = self::sanitizeFilename($originalName);

                $folder = 'fichiers/' . ($organisationId ?? 'sans_organisation');

                // Si un ID est fourni, mise à jour du fichier existant
                if ($fichierId) {
                    $fichier = Fichier::find($fichierId);

                    if (!$fichier) {
                        $errors[] = [
                            'index' => $index,
                            'message' => "Fichier avec ID $fichierId introuvable.",
                        ];
                        continue;
                    }

                    // Vérifier les permissions
                    $user = auth()->user();
                    if (
                        !$user->admin &&
                        $fichier->organisation_id !== null &&
                        $fichier->organisation_id !== $user->organisation_id
                    ) {
                        $errors[] = [
                            'index' => $index,
                            'message' => "Accès refusé pour le fichier ID $fichierId.",
                        ];
                        continue;
                    }

                    // Supprimer l'ancien fichier
                    if (Storage::exists($fichier->uri)) {
                        Storage::delete($fichier->uri);
                    }

                    // Stocker le nouveau fichier
                    $finalUri = self::generateUniqueName($baseName, $extension, $folder);
                    $newPath = $file->storeAs($folder, $finalUri);

                    // Mettre à jour le fichier
                    $fichier->update([
                        'nom' => $sanitizedName,
                        'uri' => $newPath,
                        'organisation_id' => $organisationId,
                        'updated_at' => now(),
                    ]);

                    $results[] = [
                        'action' => 'updated',
                        'fichier' => $fichier,
                    ];
                } else {
                    // Créer un nouveau fichier
                    $finalUri = self::generateUniqueName($baseName, $extension, $folder);
                    $path = $file->storeAs($folder, $finalUri);

                    $fichier = Fichier::create([
                        'nom' => $sanitizedName,
                        'uri' => $path,
                        'organisation_id' => $organisationId,
                    ]);

                    $results[] = [
                        'action' => 'created',
                        'fichier' => $fichier,
                    ];
                }
            } catch (\Exception $e) {
                $errors[] = [
                    'index' => $index,
                    'message' => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'message' => 'Upload multiple terminé.',
            'success' => $results,
            'errors' => $errors,
            'total' => count($files),
            'success_count' => count($results),
            'error_count' => count($errors),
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
