<?php

namespace App\Console\Commands;

use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Console\Command;

class GenerateTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tokens:generate 
                            {user : ID ou email de l\'utilisateur}
                            {organisation : ID ou nom de l\'organisation}';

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
        $organisationInput = $this->argument('organisation');
        $userInput = $this->argument('user');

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

        $user = null;
        if (is_numeric($userInput)) {
            $user = User::find($userInput);
        }
        if (!$user) {
            $user = User::where('email', 'LIKE', "%{$userInput}%")->first();
        }
        if (!$user) {
            $this->error("user '{$userInput}' introuvable.");
            return Command::FAILURE;
        }

        $this->info("Organisation: {$organisation->nom} (ID: {$organisation->id})");
        $this->info("User: {$user->email} (ID: {$user->id})");

        // if (!$this->confirm('Êtes-vous sûr de vouloir générer ces tokens ?')) {
        //     $this->info('Création annulée.');
        //     return Command::SUCCESS;
        // }

        // Supprimer les demandes
        $this->info('Création en cours...');

        // Définir les abilities automatiquement en fonction de l'organisation
        $abilities = ['*'];
        $abilities[] = "organisation:{$organisation->id}";

        $token = $user->createToken("Organisation token {$organisation->nom}", $abilities);

        $this->newLine();
        $this->info("✓ Token créé avec succès pour '{$user->email}' et l'organisation '{$organisation->nom}'.");
        $this->info("ID du token : {$token->accessToken->id}");
        $this->info("Token (à conserver, non récupérable plus tard) : {$token->plainTextToken}");

        return Command::SUCCESS;
    }
}
