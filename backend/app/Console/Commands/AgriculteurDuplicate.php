<?php

namespace App\Console\Commands;

use App\Models\Agriculteur;
use App\Models\MoyenContact;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AgriculteurDuplicate extends Command
{
    protected $signature = 'agriculteurs:duplicate
                            {--organisation= : Limiter la duplication à une organisation (ID)}';

    protected $description = 'Duplique les agriculteurs de référence (reference=true) en copies non-référence (reference=false), avec leurs capacités et moyens de contact.';

    public function handle(): int
    {
        $query = Agriculteur::with(['capacites', 'moyensContact'])
            ->where('reference', true);

        if ($organisationId = $this->option('organisation')) {
            $query->where('organisation_id', $organisationId);
        }

        $references = $query->get();

        if ($references->isEmpty()) {
            $this->warn('Aucun agriculteur de référence trouvé.');
            return self::SUCCESS;
        }

        $this->info("Duplication de {$references->count()} agriculteur(s) de référence...");
        $bar = $this->output->createProgressBar($references->count());
        $bar->start();

        $stats = ['agriculteurs' => 0, 'capacites' => 0, 'moyens_contact' => 0];

        DB::transaction(function () use ($references, $bar, &$stats) {
            // Supprimer les copies non-référence existantes avant duplication
            $orgIds = $references->pluck('organisation_id')->unique();
            $existingCopies = Agriculteur::whereIn('organisation_id', $orgIds)
                ->where('reference', false)
                ->pluck('id');

            MoyenContact::whereIn('agriculteur_id', $existingCopies)->delete();
            Agriculteur::whereIn('id', $existingCopies)->delete();

            foreach ($references as $ref) {
                // Dupliquer l'agriculteur avec reference=false
                $copy = Agriculteur::create([
                    ...$ref->toArray(),
                    'id' => null,
                    'reference' => false,
                ]);
                $stats['agriculteurs']++;

                // Dupliquer les capacités
                foreach ($ref->capacites as $capacite) {
                    $copy->capacites()->create([
                        'capacite' => $capacite->capacite,
                    ]);
                    $stats['capacites']++;
                }

                // Dupliquer les moyens de contact
                foreach ($ref->moyensContact as $moyen) {
                    MoyenContact::create([
                        'agriculteur_id' => $copy->id,
                        'sapeur_id' => null,
                        'tri' => $moyen->tri,
                        'numero' => $moyen->numero,
                        'type' => $moyen->type,
                    ]);
                    $stats['moyens_contact']++;
                }

                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info("Duplication terminée :");
        $this->table(['Agriculteurs', 'Capacités', 'Moyens de contact'], [
            [$stats['agriculteurs'], $stats['capacites'], $stats['moyens_contact']]
        ]);

        return self::SUCCESS;
    }
}
