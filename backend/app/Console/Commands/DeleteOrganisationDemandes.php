<?php

namespace App\Console\Commands;

use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Organisation;
use Illuminate\Console\Command;

class DeleteOrganisationDemandes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demandes:delete-organisation 
                            {organisation : ID ou nom de l\'organisation}
                            {--force : Supprimer sans confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Supprimer toutes les demandes d\'une organisation (sauf les références)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $organisationInput = $this->argument('organisation');
        
        // Rechercher l'organisation par ID ou nom
        $organisation = null;
        if (is_numeric($organisationInput)) {
            $organisation = Organisation::find($organisationInput);
        }
        
        if (!$organisation) {
            $organisation = Organisation::where('nom', 'LIKE', "%{$organisationInput}%")->first();
        }
        
        if (!$organisation) {
            $this->error("Organisation '{$organisationInput}' introuvable.");
            return Command::FAILURE;
        }
        
        // Compter les demandes (sauf les références)
        $demandesCount = Demande::where('organisation_id', $organisation->id)
            ->where('statut', '!=', DemandeStatut::Reference->value)
            ->count();
        
        if ($demandesCount === 0) {
            $this->info("Aucune demande (hors références) trouvée pour l'organisation '{$organisation->nom}' (ID: {$organisation->id}).");
            return Command::SUCCESS;
        }
        
        $this->info("Organisation: {$organisation->nom} (ID: {$organisation->id})");
        $this->info("Nombre de demandes à supprimer: {$demandesCount} (les références sont exclues)");
        
        // Demander confirmation si --force n'est pas utilisé
        if (!$this->option('force')) {
            if (!$this->confirm('Êtes-vous sûr de vouloir supprimer toutes ces demandes ?')) {
                $this->info('Suppression annulée.');
                return Command::SUCCESS;
            }
        }
        
        // Supprimer les demandes
        $this->info('Suppression en cours...');
        
        $deleted = 0;
        Demande::where('organisation_id', $organisation->id)
            ->where('statut', '!=', DemandeStatut::Reference->value)
            ->chunk(100, function ($demandes) use (&$deleted) {
                foreach ($demandes as $demande) {
                    // Les sapeurs, groupes et moyens de contact seront supprimés
                    // automatiquement via les cascades de la base de données
                    // ou via les événements de modèle si configurés
                    $demande->delete();
                    $deleted++;
                    
                    if ($deleted % 10 === 0) {
                        $this->output->write('.');
                    }
                }
            });
        
        $this->newLine();
        $this->info("✓ {$deleted} demande(s) supprimée(s) avec succès pour '{$organisation->nom}' (références préservées).");
        
        return Command::SUCCESS;
    }
}
