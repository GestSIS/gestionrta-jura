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
        $user = auth()->user();
        if ($user->organisation_id !== null) {
            $demandeRequest = Demande::where('organisation_id', '=', $user->organisation_id)
                ->where('statut', '=', DemandeStatut::Reference);
        } else {
            $demandeRequest = Demande::whereIn('statut', [DemandeStatut::Soumise, DemandeStatut::Reference]);
        }

        if ($request->has('limit')) {
            $limit = $request->input('limit');
            $demandeRequest = $demandeRequest->limit($limit);
        }
        if ($request->has('before')) {
            $before = $request->input('before');
            $demandeRequest = $demandeRequest->where('created_at', '<', $before);
        }

        return [
            "data" => $demandeRequest
                ->orderByDesc('created_at')
                ->get()
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReferenceRequest $request)
    {
        $user = auth()->user();
        $organisationId = $user->organisation_id;
        if ($organisationId !== null) {
            throw new UnauthorizedException("Vous n'êtes pas authorisé à uploadé des références");
        }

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
                        'npa' => $items->first()['Npa'] ?? '',
                        'fonction' => substr($items->first()['Fonction'] ?? '', 0, 50),
                        'groupes' => $items->pluck('Groupe')->filter(fn($g) => is_numeric($g) && (int) $g == $g)->unique()->values(),
                        'moyens' => $items
                            ->filter(fn($i) => $i['TypeMoyen'] !== 'Courriel' && $i['TypeMoyen'] !== '3')
                            ->map(fn($m) => [
                                'tri' => 0,
                                'numero' => '+' . $m['Moyens'],
                                'type' => $m['TypeMoyen'] === 'Bureau' ? 'Professionnel' : ($m['TypeMoyen'] === 'Téléphone' ? 'Privé' : 'Mobile')
                            ]),
                        'email' => $items->filter(fn($i) => $i['TypeMoyen'] === 'Courriel')->first()['Moyens'] ?? '',
                    ])
                    ->values()
            );

        $organisations = Organisation::all();

        Sapeur::where('traite', '=', true)->update(['traite' => false]);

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
    public function show(Demande $demande)
    {
        $user = auth()->user();
        if (!$user->admin && $demande->organisation_id !== $user->organisation_id) {
            throw new UnauthorizedException();
        }
        $demande = $demande->with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])
            ->find($demande->id);

        return ["data" => $demande];
    }

    /**
     * Display the specified resource.
     */
    public function showByOrganisation(int $organisationId)
    {
        $user = auth()->user();
        if (!$user->admin && $organisationId !== $user->organisation_id) {
            throw new UnauthorizedException();
        }
        $demande = Demande::with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])
            ->where('statut', '=', DemandeStatut::Reference)
            ->where('organisation_id', '=', $organisationId)
            ->first();

        return ["data" => $demande];
    }
}
