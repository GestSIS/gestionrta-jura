<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReferenceRequest;
use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Groupe;
use App\Models\MoyenContact;
use App\Models\Organisation;
use App\Models\Sapeur;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\UnauthorizedException;
use Str;


class ReferenceController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // L'organisation_id est injectée par le middleware RequireOrganisation
        // FIXME: optionnal organisationId
        $organisationId = $request->input('_resolved_organisation_id');

        $demandeRequest = Demande::where('statut', '=', DemandeStatut::Reference->value);
        if ($organisationId !== null) {
            $demandeRequest = $demandeRequest->where('organisation_id', '=', $organisationId);
        }

        return [
            "data" => $demandeRequest->get()
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReferenceRequest $request)
    {
        // Cette route doit être accessible uniquement aux admins (middleware require.admin)
        // Pas besoin de vérifier _resolved_organisation_id car les admins n'en ont pas

        $startTotal = microtime(true);
        $stats = [];

        // Étape 1: Lecture du fichier
        $start = microtime(true);
        $file = $request->file('file');

        // Lecture complète du fichier pour gérer correctement les champs multi-lignes
        $content = file_get_contents($file->getRealPath());

        // Suppression du BOM UTF-8 si présent
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);

        $stats['1_lecture_fichier'] = round((microtime(true) - $start) * 1000, 2) . 'ms';

        // Étape 2: Parsing CSV robuste avec gestion des champs multi-lignes
        $start = microtime(true);

        // Utilisation de str_getcsv sur le contenu complet pour gérer les guillemets et retours à la ligne
        $lines = explode("\n", $content);
        $csv = [];
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $content);
        rewind($handle);

        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            // Nettoyer les retours à la ligne dans les cellules
            $row = array_map(function ($cell) {
                return str_replace(["\r\n", "\r", "\n"], ' ', trim($cell));
            }, $row);
            $csv[] = $row;
        }
        fclose($handle);

        $csv = array_filter($csv, fn($row) => !empty(array_filter($row)));
        $header = array_map('trim', array_shift($csv));

        $stats['2_parsing_csv'] = round((microtime(true) - $start) * 1000, 2) . 'ms';


        // Etape 2.5 : Vérification des colonnes requises
        $requiredColumns = [
            'Nom',
            'Prénom',
            'Naissance',
            'svcTypes_Description',
            'Rue',
            'No',
            'Localité',
            'Fonction',
            'Groupes',
            'TypeMoyen',
            'Moyens',
            'Actif'
        ];
        $missingColumns = array_filter($requiredColumns, fn($col) => !in_array($col, $header));
        if (!empty($missingColumns)) {
            return response()->json([
                'message' => 'Structure du fichier invalide, colonnes requises manquantes dans le fichier CSV: ' . implode(', ', $missingColumns)
            ], 400);
        }

        // Étape 3: Transformation des données
        $start = microtime(true);
        $data = collect($csv)
            ->map(
                fn($row) => tap(array_combine($header, $row), function (&$item) {
                    $nom = trim($item['Nom'] ?? '');
                    $prenom = trim($item['Prénom'] ?? '');
                    $dateNaissance = (($item['Naissance'] ?? '') !== '' && ($item['Naissance'] ?? '')[2] === '.') ? substr(trim($item['Naissance'] ?? ''), 0, 10) : '';
                    $item['no-import-rta'] = str_contains(str_replace(" ", "", strtolower($item['Naissance'] ?? '')), "import-rta:faux");
                    $item['date_naissance'] = $dateNaissance !== '' ? Carbon::createFromFormat('d.m.Y', $dateNaissance)->format('Y-m-d') : null;
                    $item['abo_rapport_mob'] = $item['Abo rapport mob SMS'] === 'Vrai';
                    $item['uuid'] = Str::slug("{$nom}_{$prenom}_{$dateNaissance}", '_');
                    $item['Groupe'] = explode(" ", $item['Groupes'])[0];
                })
            )
            ->values();

        $stats['3_transformation_donnees'] = round((microtime(true) - $start) * 1000, 2) . 'ms';
        $stats['3_nombre_lignes'] = $data->count();

        // Étape 4: Groupement par SIS
        $start = microtime(true);
        $sisGrouped = collect($data)
            ->filter(fn($item) => strtolower(trim($item['Actif'] ?? '')) === 'vrai')
            ->groupBy('svcTypes_Description')
            ->map(
                fn($group) =>
                $group->groupBy('uuid')
                    ->map(fn($items) => [
                        'uuid' => $items->first()['uuid'] ?? '',
                        'nom' => $items->first()['Nom'] ?? '',
                        'prenom' => $items->first()['Prénom'] ?? '',
                        'hors_effectif' => $items->contains(fn($i) => $i['no-import-rta'] === true),
                        'date_naissance' => $items->first()['date_naissance'],
                        'adresse' => ($items->first()['Rue'] ?? '') . ' ' . ($items->first()['No'] ?? ''),
                        'localite' => $items->first()['Localité'] ?? '',
                        'fonction' => substr($items->first()['Fonction'] ?? '', 0, 50),
                        // L'abonnement au rapport mob est défini par groupe dans SAGA
                        'groupes' => $items
                            ->filter(fn($i) => is_numeric($i['Groupe'][0]))
                            ->groupBy('Groupe')
                            ->map(fn($rows, $numero) => [
                                'numero' => (string) $numero,
                                'abo_rapport_mob' => $rows->contains(fn($i) => $i['abo_rapport_mob'] === true),
                            ])
                            ->values(),
                        'moyens' => $items
                            ->filter(fn($i) => $i['TypeMoyen'] !== 'Courriel' && $i['TypeMoyen'] !== '3')
                            ->map(fn($m) => [
                                'tri' => $m['TypeMoyen'] === 'Bureau' ? 2 : ($m['TypeMoyen'] === 'Téléphone' ? 3 : 1),
                                'numero' => $m['Moyens'][0] !== '+' ? '+' . $m['Moyens'] : $m['Moyens'],
                                'type' => $m['TypeMoyen'] === 'Bureau' ? 'Professionnel' : ($m['TypeMoyen'] === 'Téléphone' ? 'Privé' : 'Mobile')
                            ])
                            ->unique('numero')
                            ->values(),
                        'email' => $items->filter(fn($i) => $i['TypeMoyen'] === 'Courriel')->first()['Moyens'] ?? '',
                    ])
                    ->filter(fn($sapeur) => count($sapeur['moyens']) > 0)
                    ->values()
            );
        $stats['4_groupement_sis'] = round((microtime(true) - $start) * 1000, 2) . 'ms';
        $stats['4_nombre_organisations'] = $sisGrouped->count();

        // Étape 5: Chargement des organisations
        $start = microtime(true);
        $organisations = Organisation::all();
        $stats['5_chargement_organisations'] = round((microtime(true) - $start) * 1000, 2) . 'ms';

        // Étape 6: Reset du flag traité
        $start = microtime(true);
        $resetCount = Sapeur::where('traite', '=', true)->update(['traite' => false]);
        $stats['6_reset_traite'] = round((microtime(true) - $start) * 1000, 2) . 'ms';
        $stats['6_sapeurs_reset'] = $resetCount;

        // Étape 7: Insertion des sapeurs
        $start = microtime(true);
        $sapeursCount = 0;
        $bulkSapeurs = [];
        $bulkGroups = [];
        $bulkMoyens = [];

        foreach ($sisGrouped as $sis => $sapeurs) {
            $sis = strtolower(explode(",", $sis)[0]);
            try {
                $organisationId = $organisations->first(fn($o) => str_ends_with(strtolower($o->nom), $sis))->id;
            } catch (\Exception $e) {
                $organisationId = null;
                return response()->json([
                    'message' => "Organisation introuvable pour le SIS : $sis"
                ], 500);
            }

            if ($organisationId == null) {
                return response()->json([
                    'data' => $sis
                ]);
            }
            $demande = Demande::updateOrCreate(
                ['organisation_id' => $organisationId, 'statut' => DemandeStatut::Reference->value],
                ['soumise' => null, 'message' => '', 'updated_at' => now()]
            );

            // Suppression des anciens sapeurs
            $demande->sapeurs()->delete();

            foreach ($sapeurs as $sapeur) {
                $sapeursCount++;
                array_push($bulkSapeurs, [
                    'demande_id' => $demande->id,
                    'uuid' => $sapeur['uuid'],
                    'nom' => $sapeur['nom'],
                    'prenom' => $sapeur['prenom'],
                    'email' => $sapeur['email'],
                    'fonction' => $sapeur['fonction'],
                    'adresse' => $sapeur['adresse'],
                    'localite' => $sapeur['localite'],
                    'date_naissance' => $sapeur['date_naissance'],
                    'hors_effectif' => $sapeur['hors_effectif'],
                    'traite' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Clé composite demande_id:uuid pour identifier le sapeur de manière unique
                $compositeKey = $demande->id . ':' . $sapeur['uuid'];
                array_push($bulkGroups, ...$sapeur['groupes']->map(fn($g) => [...$g, 'sapeur_key' => $compositeKey])->toArray());
                array_push($bulkMoyens, ...$sapeur['moyens']->map(fn($m) => [...$m, 'sapeur_key' => $compositeKey])->toArray());
            }
        }

        // Insertion bulk de tous les sapeurs
        if (!empty($bulkSapeurs)) {
            Sapeur::insert($bulkSapeurs);
        }

        $stats['7_insertion_sapeurs'] = round((microtime(true) - $start) * 1000, 2) . 'ms';
        $stats['7_nombre_sapeurs'] = $sapeursCount;

        // Récupération des sapeurs insérés avec demande_id et uuid pour créer le mapping composite
        $insertedSapeurs = Sapeur::whereHas('demande', function ($query) {
            $query->where('statut', '=', DemandeStatut::Reference->value);
        })
            ->orderBy('id')
            ->get(['id', 'demande_id', 'uuid']);

        // Création du mapping avec clé composite demande_id:uuid => sapeur_id
        $compositeToIdMap = [];
        foreach ($insertedSapeurs as $sapeur) {
            $compositeKey = $sapeur->demande_id . ':' . $sapeur->uuid;
            $compositeToIdMap[$compositeKey] = $sapeur->id;
        }

        // Remplacement des sapeur_key par les vrais sapeur_id
        foreach ($bulkGroups as $index => $groupe) {
            $bulkGroups[$index]['sapeur_id'] = $compositeToIdMap[$groupe['sapeur_key']];
            unset($bulkGroups[$index]['sapeur_key']);
        }
        foreach ($bulkMoyens as $index => $moyen) {
            $bulkMoyens[$index]['sapeur_id'] = $compositeToIdMap[$moyen['sapeur_key']];
            unset($bulkMoyens[$index]['sapeur_key']);
        }

        // Dédupliquer les groupes et moyens pour éviter les violations de contrainte d'unicité
        $bulkGroups = collect($bulkGroups)
            ->unique(fn($g) => $g['sapeur_id'] . '-' . $g['numero'])
            ->values()
            ->toArray();

        $bulkMoyens = collect($bulkMoyens)
            ->unique(fn($m) => $m['sapeur_id'] . '-' . $m['numero'])
            ->values()
            ->toArray();

        // Étape 8: Insertion bulk des groupes
        $start = microtime(true);
        if (!empty($bulkGroups)) {
            Groupe::insert($bulkGroups);
        }
        $stats['8_insertion_groupes'] = round((microtime(true) - $start) * 1000, 2) . 'ms';
        $stats['8_nombre_groupes'] = count($bulkGroups);

        // Étape 9: Insertion bulk des moyens de contact
        $start = microtime(true);
        if (!empty($bulkMoyens)) {
            MoyenContact::insert($bulkMoyens);
        }
        $stats['9_insertion_moyens'] = round((microtime(true) - $start) * 1000, 2) . 'ms';
        $stats['9_nombre_moyens'] = count($bulkMoyens);

        $stats['TOTAL'] = round((microtime(true) - $startTotal) * 1000, 2) . 'ms';

        return response()->json([
            'message' => 'Référence importée avec succès.',
            'stats' => $stats
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Demande $demande)
    {
        // Vérifier que la demande appartient à l'organisation (si pas admin)
        $organisationId = $request->input('_resolved_organisation_id');
        if ($organisationId && $demande->organisation_id !== $organisationId) {
            throw new UnauthorizedException();
        }
        $demande = $demande->with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])
            ->find($demande->id);

        return ["data" => $demande];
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
        $demande = Demande::with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])
            ->where('statut', '=', DemandeStatut::Reference->value)
            ->where('organisation_id', '=', $organisationId)
            ->first();

        return ["data" => $demande];
    }
}
