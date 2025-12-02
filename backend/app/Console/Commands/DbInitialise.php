<?php

namespace App\Console\Commands;

use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Organisation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DbInitialise extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:initialise';

    /**
     * The console command description.
     *
     * @var string
     */


    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Supprimer toutes les demandes
        Demande::where('statut', '!=', DemandeStatut::Reference->value)->delete();

        // foreach (Organisation::where('type', '=', 'SIS Entreprise')->get() as $organisation) {
        //     $demande = Demande::create([
        //         'organisation_id' => $organisation->id,
        //         'statut' => DemandeStatut::Soumise->value,
        //         'soumise' => Carbon::now(),
        //         'message' => "Demande initiale",
        //     ]);

        //     // Import data from latest demande
        //     $latestDemande = Demande::where('organisation_id', '=', $organisation->id)
        //         ->where('statut', '!=', DemandeStatut::Edition->value)
        //         ->with(['sapeurs', 'sapeurs.groupes', 'sapeurs.moyensContact'])
        //         ->orderBy('created_at', 'desc')
        //         ->first();
        //     if ($latestDemande !== null) {
        //         foreach ($latestDemande->sapeurs as $sap) {
        //             $sapeur = $demande->sapeurs()->create([...$sap->toArray(), 'traite' => false]);

        //             $sapeur->groupes()->createMany($sap->groupes->toArray());
        //             $sapeur->moyensContact()->createMany($sap->moyensContact->toArray());
        //         }
        //     }
        // }
        return Command::SUCCESS;
    }
}
