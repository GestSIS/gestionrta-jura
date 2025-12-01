<?php

namespace App\Console\Commands;

use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Organisation;
use App\Models\User;
use App\Notifications\WelcomeMessage;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Str;

class SendInvite extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:invite';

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
        $accounts = [
            ['lastname' => 'Gisiger', 'name' => 'Didier', 'fonction' => 'Cdt', 'email' => 'didier.gisiger@delemont.ch', 'organisation_id' => 4, 'admin' => false],
            ['lastname' => 'De Santa', 'name' => 'Stéphane', 'fonction' => 'Cdt', 'email' => 'cdt@sis-hs.ch', 'organisation_id' => 6, 'admin' => false],
            ['lastname' => 'Seuret', 'name' => 'Antoine', 'fonction' => 'Fourier', 'email' => 'antoineseuret@bluewin.ch', 'organisation_id' => 7, 'admin' => false],
            ['lastname' => 'Surmont', 'name' => 'Mathieu', 'fonction' => 'Cdt', 'email' => 'matstarmix@gmail.com', 'organisation_id' => 8, 'admin' => false],
            ['lastname' => 'Cayla', 'name' => 'Sébastien', 'fonction' => 'Cdt', 'email' => 'commandant@sisba.ch', 'organisation_id' => 9, 'admin' => false],
            ['lastname' => 'Clerc', 'name' => 'Nathan', 'fonction' => 'Cdt', 'email' => 'nathan.clerc@bluewin.ch', 'organisation_id' => 10, 'admin' => false],
            ['lastname' => 'Marchand', 'name' => 'Ludovic', 'fonction' => 'Cdt', 'email' => 'ludomarchand82@yahoo.fr', 'organisation_id' => 11, 'admin' => false],
            ['lastname' => 'Brahier', 'name' => 'Xavier', 'fonction' => 'Cdt', 'email' => 'xavier.brahier@bluewin.ch', 'organisation_id' => 12, 'admin' => false],
            ['lastname' => 'Bailat', 'name' => 'Christophe', 'fonction' => 'Cdt', 'email' => 'christophe.bailat@edu.jura.ch', 'organisation_id' => 12, 'admin' => false],
            ['lastname' => 'Willemin', 'name' => 'Sophie', 'fonction' => 'Fourrier', 'email' => 'sisfmc@outlook.com', 'organisation_id' => 13, 'admin' => false],
            ['lastname' => 'Ruch', 'name' => 'Séverine', 'fonction' => 'Fourrier', 'email' => 'fourrier@sis-fm-est.ch', 'organisation_id' => 14, 'admin' => false],
            ['lastname' => 'Chavanne', 'name' => 'Benjamin', 'fonction' => 'Cdt', 'email' => 'ben.chavanne@bluewin.ch', 'organisation_id' => 16, 'admin' => false],
            ['lastname' => 'Borruat', 'name' => 'Patrick', 'fonction' => 'Cdt', 'email' => 'pboelec@bluewin.ch', 'organisation_id' => 18, 'admin' => false],
            ['lastname' => 'Kübler', 'name' => 'Rolf', 'fonction' => 'Fourrier', 'email' => 'sis15hp@bluewin.ch', 'organisation_id' => 18, 'admin' => false],
            ['lastname' => 'Frossard', 'name' => 'Olivier', 'fonction' => 'Cdt', 'email' => 'olifrossard@bluewin.ch', 'organisation_id' => 19, 'admin' => false],
            ['lastname' => 'Comastri', 'name' => 'Eddy', 'fonction' => 'Fourrier', 'email' => 'eddy.comastri@bluewin.ch', 'organisation_id' => 20, 'admin' => false],
            ['lastname' => 'Gury', 'name' => 'Karine', 'fonction' => 'Fourrier', 'email' => 'kmgury@bluewin.ch', 'organisation_id' => 21, 'admin' => false],
            ['lastname' => 'Etienne', 'name' => 'Claude', 'fonction' => 'Cdt', 'email' => 'claude.etienne@vol.be.ch', 'organisation_id' => 5, 'admin' => false],
            ['lastname' => 'Cuche', 'name' => 'Delphine', 'fonction' => 'Fourrier', 'email' => 'delphine.cuche@csp-tramelan.ch', 'organisation_id' => 5, 'admin' => false],
            ['lastname' => 'Vuilleumier', 'name' => 'Jean-Marc', 'fonction' => 'Cdt', 'email' => 'jean-marc.vuilleumier@alcosuisse.ch', 'organisation_id' => 22, 'admin' => false],
            ['lastname' => 'Wegmüller', 'name' => 'Damien', 'fonction' => 'Cdt', 'email' => 'damien.wegmuller@busch.ch', 'organisation_id' => 23, 'admin' => false],
            ['lastname' => 'Carpinteiro', 'name' => 'Patrick', 'fonction' => 'Fourrier', 'email' => 'patrick.carpinteiro@thalesgroup.com', 'organisation_id' => 24, 'admin' => false],
            ['lastname' => 'Braun', 'name' => 'Pierre-Yves', 'fonction' => 'Cdt', 'email' => 'py.braun@flasa.ch', 'organisation_id' => 25, 'admin' => false],
            ['lastname' => 'Kaiser', 'name' => 'Christophe', 'fonction' => 'Cdt', 'email' => 'christophe.kaiser@h-ju.ch', 'organisation_id' => 26, 'admin' => false],
            ['lastname' => 'Fleury', 'name' => 'Richard', 'fonction' => 'Vice-Cdt', 'email' => 'richard.fleury@louis-lang.ch', 'organisation_id' => 28, 'admin' => false],
            ['lastname' => 'Sauser', 'name' => 'Frédéric', 'fonction' => 'Cdt', 'email' => 'f.sauser@groupe-corbat.ch', 'organisation_id' => 29, 'admin' => false],
            ['lastname' => 'Comastri', 'name' => 'Eddy', 'fonction' => 'Cdt', 'email' => 'eddy.comastri@vonroll-casting.world', 'organisation_id' => 31, 'admin' => false],
            ['lastname' => 'Froidevaux', 'name' => 'Marius', 'fonction' => 'Officier', 'email' => 'marius.froidevaux@mfxsoftware.ch', 'oragnisation_id' => 2, 'admin' => false],
            ['lastname' => 'CRISD', 'name' => 'CRISD', 'fonction' => '--', 'email' => 'rta@crisd.ch', 'organisation_id' => 2, 'admin' => false],
            ['lastname' => 'Berthold', 'name' => 'Christophe', 'fonction' => 'Cdt', 'email' => 'christophe.berthold@h-ju.ch', 'organisation_id' => 27, 'admin' => false],
            ['lastname' => 'CRISP', 'name' => 'CRISP', 'fonction' => '--', 'email' => 'rta@crisp.ch', 'organisation_id' => 3, 'admin' => false],
            ['lastname' => 'Michel', 'name' => 'Johan', 'fonction' => 'Cdt', 'email' => 'johan.michel@thalesgroup.com', 'organisation_id' => 24, 'admin' => false],
            ['lastname' => 'Choulat', 'name' => 'Loïc', 'fonction' => 'Fourrier', 'email' => 'sisclosdudoubs@gmail.com', 'organisation_id' => 11, 'admin' => false],
            ['lastname' => 'Voillat', 'name' => 'Anthony', 'fonction' => 'Cdt', 'email' => 'a.voillat@bluewin.ch', 'organisation_id' => 20, 'admin' => false],
            ['lastname' => 'Guenat', 'name' => 'Florent', 'fonction' => 'Fourrier', 'email' => 'fourrier@sisba.ch', 'organisation_id' => 9, 'admin' => false],
            ['lastname' => 'Guerdat', 'name' => 'Lionel', 'fonction' => 'Fourrier', 'email' => 'l.guerdat@gmail.com', 'organisation_id' => 8, 'admin' => false],
            ['lastname' => 'Comment', 'name' => 'Richard', 'fonction' => 'Fourrier', 'email' => 'sishauteajoie@gmail.com', 'organisation_id' => 16, 'admin' => false],
            ['lastname' => 'Vallat', 'name' => 'Océane', 'fonction' => 'Fourrier', 'email' => 'vallat.oceane@gmail.com', 'organisation_id' => 17, 'admin' => false],
            ['lastname' => 'Mosser', 'name' => 'Damien', 'fonction' => 'Fourrier', 'email' => 'damien.mosser@bluewin.ch', 'organisation_id' => 21, 'admin' => false],
            ['lastname' => 'Leuenberger', 'name' => 'Dustin', 'fonction' => 'Fourrier', 'email' => 'fourrier@sis-hs.ch', 'organisation_id' => 6, 'admin' => false],
            ['lastname' => 'Aubry', 'name' => 'Quentin', 'fonction' => 'Fourrier', 'email' => 'aubry.quentin@hotmail.com', 'organisation_id' => 15, 'admin' => false],
            ['fonction' => 'Cdt', 'lastname' => 'Aubry', 'name' => 'Simon', 'email' => 'commandant@sis-fm-est.ch', 'organisation_id' => 14, 'admin' => false],
            ['fonction' => 'Cdt', 'lastname' => 'Brunner', 'name' => 'Thierry', 'email' => 'commandant@sis6-12.ch', 'organisation_id' => 7, 'admin' => false],
            ['fonction' => 'Cdt', 'lastname' => 'Buxases', 'name' => 'David', 'email' => 'commandant@sis-vendline.ch', 'organisation_id' => 21, 'admin' => false],
            ['fonction' => 'Cdt', 'lastname' => 'Dobler', 'name' => 'Nicolas', 'email' => 'nicolas.dobler@porrentruy.ch', 'organisation_id' => 3, 'admin' => false],
            ['fonction' => 'Cdt', 'lastname' => 'Froidevaux', 'name' => 'Thierry', 'email' => 'thierry.froidevaux@bluewin.ch', 'organisation_id' => 13, 'admin' => false],
            ['fonction' => 'Cdt', 'lastname' => 'Lab', 'name' => 'John', 'email' => 'john.lab@bluewin.ch', 'organisation_id' => 15, 'admin' => false],
            ['fonction' => 'Cdt', 'lastname' => 'Maret', 'name' => 'Frédéric', 'email' => 'commandant@crism.ch', 'organisation_id' => 4, 'admin' => false],
            ['fonction' => 'Cdt', 'lastname' => 'Périat', 'name' => 'David', 'email' => 'davidperiat@bluewin.ch', 'organisation_id' => 16, 'admin' => false],
            ['fonction' => 'Cdt', 'lastname' => 'Roussel', 'name' => 'Christophe', 'email' => 'christophe.roussel@louis-lang.ch', 'organisation_id' => 28, 'admin' => false],
            ['fonction' => 'Cdt', 'lastname' => 'Vonlanthen', 'name' => 'Tony', 'email' => 'tony.vonlanthen@vrproduction.world', 'organisation_id' => 30, 'admin' => false],
        ];

        foreach ($accounts as $acc) {
            $user = User::create([
                ...$acc,
                'password' => Str::password(),
            ]);

            $user->notify(new WelcomeMessage());
        }

        return Command::SUCCESS;
    }
}
