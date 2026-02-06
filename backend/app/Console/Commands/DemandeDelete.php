<?php

namespace App\Console\Commands;

use App\Models\Demande;
use Illuminate\Console\Command;

class DemandeDelete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demande:delete {id : L\'ID de la demande à supprimer}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Supprime une demande par son ID';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $id = $this->argument('id');
        $demande = Demande::find($id);
        if (!$demande) {
            $this->error("Demande avec l'ID $id non trouvée.");
            return Command::FAILURE;
        }

        if (!$this->confirm("Êtes-vous sûr de vouloir supprimer la demande avec l'ID $id ?")) {
            $this->info("Suppression annulée.");
            return Command::SUCCESS;
        }

        $demande->delete();
        $this->info("Demande avec l'ID $id supprimée avec succès.");
        return Command::SUCCESS;
    }
}
