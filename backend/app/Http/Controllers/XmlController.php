<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreXmlRequest;
use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Groupe;
use App\Models\MoyenContact;
use App\Models\Sapeur;
use Carbon\Carbon;
use SimpleXMLElement;

class XmlController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreXmlRequest $request)
    {
        $file = $request->file('fichier');

        // Read and parse XML
        $xmlContent = file_get_contents($file->getRealPath());
        $xml = new SimpleXMLElement($xmlContent);

        // Extract root-level data
        $data = [
            'sis' => (string) $xml->SIS,
            'date_mutation' => Carbon::createFromFormat('d.m.Y', (string) $xml->DateMutation),
            'info' => (string) $xml->Info,
            'sapeurs' => []
        ];

        // Extract sapeurs
        foreach ($xml->Sapeurs->Sapeur as $sapeurXml) {
            $sapeurData = [
                'mutation' => (string) $sapeurXml->Mutation,
                'nom' => (string) $sapeurXml->Nom,
                'prenom' => (string) $sapeurXml->Prenom,
                'suffixe' => (string) $sapeurXml->Suffixe,
                'fonction' => (string) $sapeurXml->Fonction,
                'date_naissance' => Carbon::createFromFormat('d.m.Y', (string) $sapeurXml->Date),
                'adresse' => (string) $sapeurXml->Adresse,
                'localite' => (string) $sapeurXml->Localite,
                'numeros' => [],
                'groupes' => []
            ];

            // Extract phone numbers
            if (!empty((string) $sapeurXml->TelNatel)) {
                $sapeurData['numeros'][] = [
                    'type' => 'Natel',
                    'numero' => (string) $sapeurXml->TelNatel
                ];
            }
            if (!empty((string) $sapeurXml->TelPriv)) {
                $sapeurData['numeros'][] = [
                    'type' => 'Privé',
                    'numero' => (string) $sapeurXml->TelPriv
                ];
            }
            if (!empty((string) $sapeurXml->TelProf)) {
                $sapeurData['numeros'][] = [
                    'type' => 'Professionnel',
                    'numero' => (string) $sapeurXml->TelProf
                ];
            }

            // Extract groupes
            if (isset($sapeurXml->Groupes)) {
                foreach ($sapeurXml->Groupes->Groupe as $groupeXml) {
                    $sapeurData['groupes'][] = [
                        'no' => (string) $groupeXml['No'],
                        'designation' => (string) $groupeXml
                    ];
                }
            }

            $data['sapeurs'][] = $sapeurData;
        }

        // TODO: Charger mutations depuis dernière demande

        $demande = Demande::create([
            'organisation_id' => auth()->user()->organisation_id,
            'statut' => DemandeStatut::Soumise,
            'soumise' => Carbon::now(),
            $request->validated()['message'] ?? ''
        ]);
        foreach ($data['sapeurs'] as $sapeur) {
            $sapeur = $demande->sapeurs()->create([...$sapeur, 'traite' => false]);

            $sapeur->groupes()->createMany($sapeur['groupes']);
            $sapeur->moyensContact()->createMany($sapeur['moyens_contact']);
        }

        // TODO: Appliquer les changements

        // Here you can save the data to your database
        // Example:

        foreach ($data['sapeurs'] as $sapeurData) {
            switch ($sapeurData['mutation']) {
                case 1: // Ajouté
                    $sapeur = $demande->sapeurs()->create([
                        'nom' => $sapeurData['nom'],
                        'prenom' => $sapeurData['prenom'],
                        'fonction' => $sapeurData['fonction'],
                        'date_naissance' => $sapeurData['date_naissance'],
                        'adresse' => $sapeurData['adresse'],
                        'localite' => $sapeurData['localite'],
                        'traite' => false
                    ]);

                    $sapeur->moyensContact()->insert(
                        collect($sapeurData['numeros'])->map(fn($numero) => [
                            'type' => $numero['type'],
                            'numero' => $numero['numero'],
                            'tri' => 0
                        ])->toArray()
                    );

                    $sapeur->groupes()->insert(
                        collect($sapeurData['groupes'])->map(fn($groupe) => [
                            'numero' => $groupe['no']
                        ])->toArray()
                    );
                    break;
                case 2: // Modifié
                    $sapeur = $demande->sapeurs()
                        ->where('nom', $sapeurData['nom'])
                        ->where('prenom', $sapeurData['prenom'])
                        ->where('date_naissance', $sapeurData['date_naissance'])
                        ->first();
                    if ($sapeur === null) {
                        $sapeur = $demande->sapeurs()
                            ->where('nom', $sapeurData['nom'])
                            ->where('prenom', $sapeurData['prenom'])
                            ->first();
                    }
                    if ($sapeur === null) {
                        $sapeur = $demande->sapeurs()
                            ->where('prenom', $sapeurData['prenom'])
                            ->where('date_naissance', $sapeurData['date_naissance'])
                            ->first();
                    }

                    if ($sapeur) {
                        $sapeur->update([
                            'fonction' => $sapeurData['fonction'],
                            'adresse' => $sapeurData['adresse'],
                            'localite' => $sapeurData['localite'],
                            'traite' => false
                        ]);

                        $sapeur->moyensContact()->delete();
                        $sapeur->moyensContact()->insert(
                            collect($sapeurData['numeros'])->map(fn($numero) => [
                                'sapeur_id' => $sapeur->id,
                                'type' => $numero['type'],
                                'numero' => $numero['numero'],
                                'tri' => 0
                            ])->toArray()
                        );

                        $sapeur->groupes()->delete();
                        $sapeur->groupes()->insert(
                            collect($sapeurData['groupes'])->map(fn($groupe) => [
                                'sapeur_id' => $sapeur->id,
                                'numero' => $groupe['no']
                            ])->toArray()
                        );
                    }
                    break;
                case 3: // Supprimé
                    $sapeur = $demande->sapeurs()
                        ->where('nom', $sapeurData['nom'])
                        ->where('prenom', $sapeurData['prenom'])
                        ->where('date_naissance', $sapeurData['date_naissance'])
                        ->first();
                    if ($sapeur === null) {
                        $sapeur = $demande->sapeurs()
                            ->where('nom', $sapeurData['nom'])
                            ->where('prenom', $sapeurData['prenom'])
                            ->first();
                    }
                    if ($sapeur === null) {
                        $sapeur = $demande->sapeurs()
                            ->where('prenom', $sapeurData['prenom'])
                            ->where('date_naissance', $sapeurData['date_naissance'])
                            ->first();
                    }

                    if ($sapeur) {
                        $sapeur->delete();
                    }
                    break;
            }
        }

        return response()->json([
            'message' => '[TRS]OK',
            'data' => $data
        ]);
    }
}
