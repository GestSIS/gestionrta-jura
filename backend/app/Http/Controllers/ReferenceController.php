<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReferenceRequest;
use App\Models\Demande;
use App\Models\DemandeStatut;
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

        $demandeRequest = Demande::where('statut', '=', DemandeStatut::Reference);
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

        $file = $request->file('file');

        // Read all lines
        $lines = file($file->getRealPath());

        // Remove BOM from the first line
        if (!empty($lines)) {
            $lines[0] = preg_replace('/^\xEF\xBB\xBF/', '', $lines[0]);
        }

        // Parse CSV with semicolon delimiter
        $csv = array_map(fn($line) => str_getcsv($line, ';'), $lines);
        $csv = array_filter($csv); // remove empty rows
        $header = array_map('trim', array_shift($csv)); // First row as header

        $data = collect($csv)
            ->filter(fn($row) => count($row) === count($header))
            ->map(fn($row) => tap(array_combine($header, $row), function (&$item) {
                $nom = trim($item['Nom'] ?? '');
                $prenom = trim($item['Prénom'] ?? '');
                $dateNaissance = ($item['Naissance'] != '' && $item['Naissance'][2] === '.') ? substr(trim($item['Naissance'] ?? ''), 0, 10) : '';
                $item['date_naissance'] = $dateNaissance !== '' ? Carbon::createFromFormat('d.m.Y', $dateNaissance)->format('Y-m-d') : null;
                $item['uuid'] = Str::slug("{$nom}_{$prenom}_{$dateNaissance}", '_');
                $item['Groupe'] = explode(" ", $item['Groupes'])[0];
            }))
            ->values();

        // Groupe by SIS
        $sisGrouped = collect($data)
            ->groupBy('svcTypes_Description')
            ->map(
                fn($group) =>
                $group->groupBy('uuid')
                    ->map(fn($items) => [
                        'uuid' => $items->first()['uuid'] ?? '',
                        'nom' => $items->first()['Nom'] ?? '',
                        'prenom' => $items->first()['Prénom'] ?? '',
                        'date_naissance' => $items->first()['date_naissance'],
                        'adresse' => ($items->first()['Rue'] ?? '') . ' ' . ($items->first()['No'] ?? ''),
                        'localite' => $items->first()['Localité'] ?? '',
                        'fonction' => substr($items->first()['Fonction'] ?? '', 0, 50),
                        'groupes' => $items->pluck('Groupe')->filter(fn($g) => is_numeric($g) && (int) $g == $g)->unique()->values(),
                        'moyens' => $items
                            ->filter(fn($i) => $i['TypeMoyen'] !== 'Courriel' && $i['TypeMoyen'] !== '3')
                            ->map(fn($m) => [
                                'tri' => 0,
                                'numero' => '+' . $m['Moyens'],
                                'type' => $m['TypeMoyen'] === 'Bureau' ? 'Professionnel' : ($m['TypeMoyen'] === 'Téléphone' ? 'Privé' : 'Mobile')
                            ])
                            ->unique('numero')
                            ->values(),
                        'email' => $items->filter(fn($i) => $i['TypeMoyen'] === 'Courriel')->first()['Moyens'] ?? '',
                    ])
                    ->values()
            );

        $organisations = Organisation::all();

        Sapeur::where('traite', '=', true)->update(['traite' => false]);

        // TODO: Mapper UUID avec organisation

        foreach ($sisGrouped as $sis => $sapeurs) {
            $sis = strtolower(explode(",", $sis)[0]);
            try {
                $organisationId = $organisations->first(fn($o) => str_contains(strtolower($o->nom), $sis))->id;
            } catch (\Exception $e) {
                $organisationId = null;
                dd($sis);
            }

            if ($organisationId == null) {
                return response()->json([
                    'data' => $sis
                ]);
            }
            $demande = Demande::updateOrCreate(
                ['organisation_id' => $organisationId, 'statut' => DemandeStatut::Reference],
                ['soumise' => null, 'message' => '']
            );

            // Suppression des anciens sapeurs
            $demande->sapeurs()->delete();

            foreach ($sapeurs as $sapeur) {
                $sap = $demande->sapeurs()->create($sapeur);
                $sap->groupes()->insert($sapeur['groupes']->map(fn($g) => ['numero' => $g, 'sapeur_id' => $sap->id])->toArray());
                $sap->moyensContact()->insert($sapeur['moyens']->map(fn($g) => [...$g, 'sapeur_id' => $sap->id])->toArray());

                $sap->with(['moyensContact', 'groupes'])->find($sap->id);
            }
        }

        return response()->json([
            'message' => 'Référence importée avec succès.'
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
            ->where('statut', '=', DemandeStatut::Reference)
            ->where('organisation_id', '=', $organisationId)
            ->first();

        return ["data" => $demande];
    }
}
