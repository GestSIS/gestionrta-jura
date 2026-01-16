<?php

namespace App\Console\Commands;

use App\Models\Demande;
use App\Models\DemandeStatut;
use Illuminate\Console\Command;

class MigrateDemandeDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demandes:migrate-dates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migre les dates en_traitement et traitee à partir de updated_at pour les demandes traitées';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Début de la migration des dates...');

        $demandes = Demande::where('statut', DemandeStatut::Traitee->value)
            ->whereNull('traitee')
            ->get();

        $count = $demandes->count();

        if ($count === 0) {
            $this->info('Aucune demande à migrer.');
            return 0;
        }

        $this->info("Trouvé {$count} demande(s) à migrer.");

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        foreach ($demandes as $demande) {
            $demande->en_traitement = $demande->updated_at;
            $demande->traitee = $demande->updated_at;
            $demande->save();
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Migration terminée avec succès ! {$count} demande(s) mise(s) à jour.");

        return 0;
    }
}
