<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreXmlRequest;
use App\Models\Demande;
use App\Models\DemandeStatut;
use Carbon\Carbon;
use SimpleXMLElement;
use Str;

class XmlController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreXmlRequest $request)
    {
        $file = $request->file('fichier');

        // Read and parse XML — external entities and network access are disabled
        $xmlContent = file_get_contents($file->getRealPath());
        libxml_use_internal_errors(true);
        libxml_set_external_entity_loader(null);
        try {
            $xml = new SimpleXMLElement($xmlContent, LIBXML_NONET);
        } catch (\Exception) {
            libxml_clear_errors();
            return response()->json(['message' => 'Format XML invalide.'], 422);
        }
        libxml_clear_errors();

        // Extract root-level data
        try {
            $dateMutation = Carbon::createFromFormat('d.m.Y', (string) $xml->DateMutation);
        } catch (\Exception) {
            return response()->json(['message' => 'Format de date invalide pour DateMutation.'], 422);
        }

        $data = [
            'sis' => (string) $xml->SIS,
            'date_mutation' => $dateMutation,
            'info' => (string) $xml->Info,
            'sapeurs' => [],
        ];

        // Extract sapeurs
        foreach ($xml->Sapeurs->Sapeur as $sapeurXml) {
            try {
                $dateNaissance = Carbon::createFromFormat('d.m.Y', (string) $sapeurXml->Date);
            } catch (\Exception) {
                return response()->json(['message' => 'Format de date invalide pour un sapeur.'], 422);
            }

            $sapeurData = [
                'mutation' => (string) $sapeurXml->Mutation,
                'nom' => (string) $sapeurXml->Nom,
                'prenom' => (string) $sapeurXml->Prenom,
                'suffixe' => (string) $sapeurXml->Suffixe,
                'fonction' => (string) $sapeurXml->Fonction,
                'date_naissance' => $dateNaissance,
                'adresse' => (string) $sapeurXml->Adresse,
                'localite' => (string) $sapeurXml->Localite,
                'numeros' => [],
                'groupes' => [],
            ];

            // Extract phone numbers
            if (! empty((string) $sapeurXml->TelNatel)) {
                $sapeurData['numeros'][] = [
                    'type' => 'Mobile',
                    'numero' => (string) $sapeurXml->TelNatel,
                ];
            }
            if (! empty((string) $sapeurXml->TelPriv)) {
                $sapeurData['numeros'][] = [
                    'type' => 'Privé',
                    'numero' => (string) $sapeurXml->TelPriv,
                ];
            }
            if (! empty((string) $sapeurXml->TelProf)) {
                $sapeurData['numeros'][] = [
                    'type' => 'Prof',
                    'numero' => (string) $sapeurXml->TelProf,
                ];
            }

            // Extract groupes
            if (isset($sapeurXml->Groupes)) {
                foreach ($sapeurXml->Groupes->Groupe as $groupeXml) {
                    $sapeurData['groupes'][] = [
                        'no' => (string) $groupeXml['No'],
                        'designation' => (string) $groupeXml,
                    ];
                }
            }

            $data['sapeurs'][] = $sapeurData;
        }

        $demande = Demande::create([
            'organisation_id' => auth()->user()->organisation_id,
            'statut' => DemandeStatut::Soumise->value,
            'soumise' => Carbon::now(),
            'message' => (string) $xml->Info,
        ]);

        // Import data from latest demande
        $latestDemande = Demande::where('organisation_id', '=', auth()->user()->organisation_id)
            ->where('statut', '!=', DemandeStatut::Edition->value)
            ->where('statut', '!=', DemandeStatut::Reference->value)
            ->where('id', '!=', $demande->id)
            ->with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])
            ->orderBy('created_at', 'desc')
            ->first();
        if ($latestDemande !== null) {
            foreach ($latestDemande->sapeurs as $sap) {
                $sapeur = $demande->sapeurs()->create([...$sap->toArray(), 'traite' => false]);

                $sapeur->groupes()->createMany($sap->groupes->toArray());
                $sapeur->moyensContact()->createMany($sap->moyensContact->toArray());
            }
        }

        foreach ($data['sapeurs'] as $sapeurData) {
            // Convertir la date de naissance de Carbon en format Y-m-d pour comparaison
            $sapeurData['date_naissance'] = $sapeurData['date_naissance']->format('Y-m-d');

            switch ($sapeurData['mutation']) {
                case 1: // Ajouté
                    $uuid = Str::slug("{$sapeurData['nom']}_{$sapeurData['prenom']}_{$sapeurData['date_naissance']}", '_');

                    $sapeur = $demande->sapeurs()->create([
                        'uuid' => $uuid,
                        'nom' => $sapeurData['nom'],
                        'prenom' => $sapeurData['prenom'],
                        'fonction' => $sapeurData['fonction'],
                        'date_naissance' => $sapeurData['date_naissance'],
                        'adresse' => $sapeurData['adresse'],
                        'localite' => $sapeurData['localite'],
                        'traite' => false,
                    ]);

                    $sapeur->moyensContact()->insert(
                        collect($sapeurData['numeros'])->map(fn ($numero) => [
                            'sapeur_id' => $sapeur->id,
                            'type' => $numero['type'],
                            'numero' => $numero['numero'],
                            'tri' => 0,
                        ])->toArray()
                    );

                    $sapeur->groupes()->insert(
                        collect($sapeurData['groupes'])->map(fn ($groupe) => [
                            'sapeur_id' => $sapeur->id,
                            'numero' => $groupe['no'],
                        ])->toArray()
                    );
                    break;
                case 2: // Modifié
                    $sapeur = $demande->sapeurs()
                        ->where('nom', '=', $sapeurData['nom'])
                        ->where('prenom', '=', $sapeurData['prenom'])
                        ->where('date_naissance', '=', $sapeurData['date_naissance'])
                        ->first();
                    if ($sapeur === null) {
                        $sapeur = $demande->sapeurs()
                            ->where('nom', '=', $sapeurData['nom'])
                            ->where('prenom', '=', $sapeurData['prenom'])
                            ->first();
                    }
                    if ($sapeur === null) {
                        $sapeur = $demande->sapeurs()
                            ->where('prenom', '=', $sapeurData['prenom'])
                            ->where('date_naissance', '=', $sapeurData['date_naissance'])
                            ->first();
                    }
                    if ($sapeur === null) {
                        $sapeur = $demande->sapeurs()
                            ->where('nom', '=', $sapeurData['nom'])
                            ->where('date_naissance', '=', $sapeurData['date_naissance'])
                            ->first();
                    }

                    if ($sapeur) {
                        $sapeur->update([
                            'nom' => $sapeurData['nom'],
                            'prenom' => $sapeurData['prenom'],
                            'date_naissance' => $sapeurData['date_naissance'],
                            'fonction' => $sapeurData['fonction'],
                            'adresse' => $sapeurData['adresse'],
                            'localite' => $sapeurData['localite'],
                            'traite' => false,
                        ]);

                        $sapeur->moyensContact()->delete();
                        $sapeur->moyensContact()->insert(
                            collect($sapeurData['numeros'])->map(fn ($numero) => [
                                'sapeur_id' => $sapeur->id,
                                'type' => $numero['type'],
                                'numero' => $numero['numero'],
                                'tri' => 0,
                            ])->toArray()
                        );

                        $sapeur->groupes()->delete();
                        $sapeur->groupes()->insert(
                            collect($sapeurData['groupes'])->map(fn ($groupe) => [
                                'sapeur_id' => $sapeur->id,
                                'numero' => $groupe['no'],
                            ])->toArray()
                        );
                    }
                    break;
                case 3: // Supprimé
                    $sapeur = $demande->sapeurs()
                        ->where('nom', '=', $sapeurData['nom'])
                        ->where('prenom', '=', $sapeurData['prenom'])
                        ->first();
                    if ($sapeur === null) {
                        $sapeur = $demande->sapeurs()
                            ->where('prenom', '=', $sapeurData['prenom'])
                            ->where('date_naissance', '=', $sapeurData['date_naissance'])
                            ->first();
                    }
                    if ($sapeur === null) {
                        $sapeur = $demande->sapeurs()
                            ->where('nom', '=', $sapeurData['nom'])
                            ->where('date_naissance', '=', $sapeurData['date_naissance'])
                            ->first();
                    }

                    if ($sapeur) {
                        $sapeur->delete();
                    }
                    break;
            }
        }

        return response()->json([
            'message' => '[CNX]OK \n [TRS]OK',
            'data' => $data,
        ]);
    }
}
