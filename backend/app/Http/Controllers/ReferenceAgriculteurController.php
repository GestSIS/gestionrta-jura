<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReferenceAgriculteurRequest;
use App\Models\Agriculteur;
use App\Models\MoyenContact;
use App\Models\Organisation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\UnauthorizedException;

class ReferenceAgriculteurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // L'organisation_id est injectée par le middleware RequireOrganisation
        // FIXME: optionnal organisationId
        $organisationId = $request->input('_resolved_organisation_id');

        $agriculteurRequest = Agriculteur::with(['moyensContact', 'capacites'])->where('reference', '=', True);
        if ($organisationId !== null) {
            $agriculteurRequest = $agriculteurRequest->where('organisation_id', '=', $organisationId);
        }

        return [
            "data" => $agriculteurRequest->orderBy('tri')->orderBy('communes')->get()
        ];
    }

    private const ORGANISATION_PREFIX = "Agriculteurs - Transport d'eau ";

    /**
     * Map TypeMoyen + Type columns to the moyen_contacts type enum.
     */
    private function mapType(string $typeMoyen, string $type): string
    {
        if (strtolower($typeMoyen) === 'natel') {
            return 'Mobile';
        }
        if (strtolower($type) === 'bureau') {
            return 'Prof';
        }
        return 'Privé';
    }

    /**
     * Parse the "Agriculteur - Contenance citerne" composite field.
     * Returns ['lieudit' => string, 'agriculteur' => string, 'capacites' => int[]]
     */
    private function parseAgriculteurField(string $field): array
    {
        // Split by " - " (with spaces)
        $parts = explode(' - ', $field);

        if (count($parts) >= 3) {
            // Format: "LIEUDIT - Nom Prénom - X litres [+ Y litres]"
            $lieudit = trim($parts[0]);
            $agriculteur = trim($parts[1]);
            $capaciteRaw = trim(implode(' - ', array_slice($parts, 2)));
        } else {
            // Format: "Nom Prénom - X litres" or "Nom Prénom - contenance inconnue"
            $lieudit = '';
            $agriculteur = trim($parts[0]);
            $capaciteRaw = isset($parts[1]) ? trim($parts[1]) : '';
        }

        // Parse capacities: extract all integers before "litre"
        $capacites = [];
        if (!str_contains(strtolower($capaciteRaw), 'inconnue')) {
            preg_match_all('/(\d[\d\s]*)\s*litres?/i', $capaciteRaw, $matches);
            foreach ($matches[1] as $val) {
                $capacites[] = (int) str_replace(' ', '', $val);
            }
        }

        return compact('lieudit', 'agriculteur', 'capacites');
    }

    /**
     * Upload a CSV file to set agriculteur references.
     */
    public function store(StoreReferenceAgriculteurRequest $request): JsonResponse
    {
        $startTotal = microtime(true);
        $stats = [];

        // Étape 1: Lecture du fichier
        $start = microtime(true);
        $file = $request->file('file');
        $content = file_get_contents($file->getRealPath());
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $stats['1_lecture_fichier'] = round((microtime(true) - $start) * 1000, 2) . 'ms';

        // Étape 2: Parsing CSV robuste avec gestion des champs multi-lignes
        $start = microtime(true);
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $content);
        rewind($handle);

        $csv = [];
        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            $row = array_map(fn($cell) => str_replace(["\r\n", "\r", "\n"], ' ', trim($cell)), $row);
            $csv[] = $row;
        }
        fclose($handle);

        $csv = array_filter($csv, fn($row) => !empty(array_filter($row)));
        array_shift($csv); // Ignorer la ligne d'en-tête
        $stats['2_parsing_csv'] = round((microtime(true) - $start) * 1000, 2) . 'ms';

        // Étape 3: Transformation des données
        $start = microtime(true);
        $rows = collect($csv)
            ->filter(fn($cols) => count($cols) >= 6)
            ->map(fn($cols) => [
                'organisation' => trim($cols[0]),
                'communes' => trim($cols[1]),
                'agriculteur_field' => trim($cols[2]),
                'numero' => trim($cols[3]),
                'type_moyen' => trim($cols[4]),
                'type' => trim($cols[5]),
                'ordre' => isset($cols[6]) && $cols[6] !== '' ? (int) $cols[6] : null,
            ])
            ->values();
        $stats['3_transformation_donnees'] = round((microtime(true) - $start) * 1000, 2) . 'ms';
        $stats['3_nombre_lignes'] = $rows->count();

        // Étape 4: Groupement par (organisation, communes, agriculteur_field)
        $start = microtime(true);
        $grouped = $rows->groupBy(
            fn($row) => $row['organisation'] . '||' . $row['communes'] . '||' . $row['agriculteur_field']
        )->sortBy(function ($rows) {
            $first = $rows->first();
            // Sort by organisation, communes, then ordre (default to high value if missing)
            return sprintf(
                '%s||%s||%05d',
                $first['organisation'],
                $first['communes'],
                $first['ordre'] ?? 99999
            );
        });

        $orgNames = $rows
            ->pluck('organisation')
            ->unique()
            ->map(fn($name) => trim(str_replace(self::ORGANISATION_PREFIX, '', $name)));
        $stats['4_groupement'] = round((microtime(true) - $start) * 1000, 2) . 'ms';

        $stats['agriculteurs'] = 0;
        $stats['capacites'] = 0;
        $stats['moyens_contact'] = 0;
        $stats['organisations_not_found'] = [];

        // Étape 5: Insertion en base
        $start = microtime(true);

        $tri = [];

        DB::transaction(function () use ($grouped, $orgNames, &$stats) {
            // Suppression des agriculteurs de référence existants pour les organisations du fichier
            $orgIds = Organisation::whereIn('nom', $orgNames)->pluck('id');
            $existingIds = Agriculteur::whereIn('organisation_id', $orgIds)
                ->where('reference', true)
                ->pluck('id');

            MoyenContact::whereIn('agriculteur_id', $existingIds)->delete();
            Agriculteur::whereIn('id', $existingIds)->delete();

            $organisations = Organisation::all()->keyBy('nom');

            $moyens = $grouped
                ->map(function ($rows) use ($organisations, &$stats, &$tri) {
                    $first = $rows->first();
                    $orgName = trim(str_replace(self::ORGANISATION_PREFIX, '', $first['organisation']));
                    $organisation = $organisations->get($orgName);

                    if (!$organisation) {
                        if (!in_array($orgName, $stats['organisations_not_found'])) {
                            $stats['organisations_not_found'][] = $orgName;
                        }
                        return null;
                    }

                    $parsed = $this->parseAgriculteurField($first['agriculteur_field']);

                    $triKey = $organisation->id . "_" . $first['communes'];
                    $tri[$triKey] = ($tri[$triKey] ?? 0) + 1;
                    $localTri = $tri[$triKey];

                    $agriculteur = Agriculteur::create([
                        'organisation_id' => $organisation->id,
                        'reference' => true,
                        'communes' => $first['communes'],
                        'lieudit' => $parsed['lieudit'],
                        'agriculteur' => $parsed['agriculteur'],
                        'traite' => false,
                        'tri' => $localTri,
                    ]);
                    $stats['agriculteurs']++;

                    collect($parsed['capacites'])->each(function ($capacite) use ($agriculteur, &$stats) {
                        $agriculteur->capacites()->create(['capacite' => $capacite]);
                        $stats['capacites']++;
                    });

                    return $rows->map(fn($row) => [
                        'agriculteur_id' => $agriculteur->id,
                        'sapeur_id' => null,
                        'tri' => $row['ordre'] ?? 0,
                        'numero' => $row['numero'],
                        'type' => $this->mapType($row['type_moyen'], $row['type']),
                    ]);
                })
                ->filter()
                ->flatten(1)
                ->values()
                ->toArray();

            $stats['moyens_contact'] = count($moyens);
            MoyenContact::insert($moyens);
        });
        $stats['5_insertion_base'] = round((microtime(true) - $start) * 1000, 2) . 'ms';

        $stats['TOTAL'] = round((microtime(true) - $startTotal) * 1000, 2) . 'ms';

        return response()->json([
            'message' => 'Import terminé',
            'stats' => $stats,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function showByOrganisation(Request $request, int $organisationId)
    {
        // Vérifier que l'organisation demandée correspond à celle du token/user (si pas admin)
        $resolvedOrganisationId = $request->input('_resolved_organisation_id');
        if ($resolvedOrganisationId && $organisationId !== $resolvedOrganisationId) {
            throw new UnauthorizedException();
        }
        $demande = Agriculteur::with(['moyensContact', 'capacites'])
            ->where('reference', '=', True)
            ->where('organisation_id', '=', $organisationId)
            ->orderBy('tri')
            ->orderBy('communes')
            ->get();

        return ["data" => $demande];
    }
}
