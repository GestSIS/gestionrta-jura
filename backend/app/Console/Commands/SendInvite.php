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
            ['name' => 'Gisiger Didier', 'email' => 'didier.gisiger@delemont.ch', 'organisation_id' => 4, 'admin' => false],
            ['name' => 'De Santa Stéphane', 'email' => 'stephane.desanta@bluewin.ch', 'organisation_id' => 6, 'admin' => false],
            ['name' => 'Seuret Antoine', 'email' => 'antoineseuret@bluewin.ch', 'organisation_id' => 7, 'admin' => false],
            ['name' => 'Surmont Mathieu', 'email' => 'matstarmix@gmail.com', 'organisation_id' => 8, 'admin' => false],
            ['name' => 'Cayla Sébastien', 'email' => 'sebastiencayla@bluewin.ch', 'organisation_id' => 9, 'admin' => false],
            ['name' => 'Clerc Nathan', 'email' => 'nathan.clerc@bluewin.ch', 'organisation_id' => 10, 'admin' => false],
            ['name' => 'Marchand Ludovic', 'email' => 'ludomarchand82@yahoo.fr', 'organisation_id' => 11, 'admin' => false],
            ['name' => 'Lapaire Anthony', 'email' => 'Anthony.Lapaire@valiant.ch', 'organisation_id' => 11, 'admin' => false],
            ['name' => 'Brahier Xavier', 'email' => 'xavier.brahier@bluewin.ch', 'organisation_id' => 12, 'admin' => false],
            ['name' => 'Bailat Christophe', 'email' => 'christophe.bailat@ju.educanet2.ch', 'organisation_id' => 12, 'admin' => false],
            ['name' => 'Froidevaux Thierry', 'email' => '', 'organisation_id' => 13, 'admin' => false],
            ['name' => 'Willemin Sophie', 'email' => 'sisfmc@outlook.com', 'organisation_id' => 13, 'admin' => false],
            ['name' => 'Ruch Séverine', 'email' => 'fourrier@sis-fm-est.ch', 'organisation_id' => 14, 'admin' => false],
            ['name' => 'Zahnd Olivier', 'email' => 'ozahnd@bluewin.ch', 'organisation_id' => 15, 'admin' => false],
            ['name' => 'Piquerez Mathieu', 'email' => 'mathbaby89@hotmail.com', 'organisation_id' => 17, 'admin' => false],
            ['name' => 'Chavanne Benjamin', 'email' => 'sisha@bluewin.ch', 'organisation_id' => 16, 'admin' => false],
            ['name' => 'Borruat Patrick', 'email' => 'pboelec@bluewin.ch', 'organisation_id' => 18, 'admin' => false],
            ['name' => 'Kübler Rolf', 'email' => 'sis15hp@bluewin.ch', 'organisation_id' => 18, 'admin' => false],
            ['name' => 'Frossard Olivier', 'email' => 'olifrossard@bluewin.ch', 'organisation_id' => 19, 'admin' => false],
            ['name' => 'Comastri Eddy', 'email' => 'eddy.comastri@jura.ch', 'organisation_id' => 20, 'admin' => false],
            ['name' => 'Gury Karine', 'email' => 'kmgury@bluewin.ch', 'organisation_id' => 21, 'admin' => false],
            ['name' => 'Etienne Claude', 'email' => 'claude.etienne@vol.be.ch', 'organisation_id' => 5, 'admin' => false],
            ['name' => 'Cuche Delphine', 'email' => 'delphine.cuche@csp-tramelan.ch', 'organisation_id' => 5, 'admin' => false],
            ['name' => 'Vuilleumier Jean-Marc', 'email' => 'jean-marc.vuilleumier@alcosuisse.ch', 'organisation_id' => 22, 'admin' => false],
            ['name' => 'Wegmüller Damien', 'email' => 'damien.wegmuller@busch.ch', 'organisation_id' => 23, 'admin' => false],
            ['name' => 'Carpinteiro Patrick', 'email' => 'patrick.carpinteiro@thalesgroup.com', 'organisation_id' => 24, 'admin' => false],
            ['name' => 'Mougin Gérard', 'email' => 'gerard.mougin@flasa.ch', 'organisation_id' => 25, 'admin' => false],
            ['name' => 'Rohrbach Sabine', 'email' => 'evelyne.juillerat@flasa.ch', 'organisation_id' => 25, 'admin' => false],
            ['name' => 'Kaiser Christophe', 'email' => 'christophe.kaiser@h-ju.ch', 'organisation_id' => 26, 'admin' => false],
            ['name' => 'Comment Sébastien', 'email' => 'sebastien.comment@h-ju.ch', 'organisation_id' => 27, 'admin' => false],
            ['name' => 'Fleury Richard', 'email' => 'richard.fleury@louis-lang.ch', 'organisation_id' => 28, 'admin' => false],
            ['name' => 'Sauser Frédéric', 'email' => 'frederic.sauser@etsroethlisberger.ch', 'organisation_id' => 29, 'admin' => false],
            ['name' => 'Van Schilt Thierry', 'email' => 'thierry.vanschilt@vonroll-casting.ch', 'organisation_id' => 30, 'admin' => false],
            ['name' => 'Comastri Eddy', 'email' => 'eddy.comastri@vonroll-casting.world', 'organisation_id' => 31, 'admin' => false],
            ['name' => 'Froidevaux Marius', 'email' => 'marius.froidevaux@mfxsoftware.ch', 'oragnisation_id' => 2, 'admin' => false],
            ['name' => 'CRISD', 'email' => 'rta@crisd.ch', 'organisation_id' => 2, 'admin' => false],
            ['name' => 'Berthold Christophe', 'email' => 'christophe.berthold@h-ju.ch', 'organisation_id' => 27, 'admin' => false],
            ['name' => 'Bibler Coline', 'email' => 'biblercoline@gmail.com', 'organisation_id' => 10, 'admin' => false],
            ['name' => 'CRISP', 'email' => 'rta@crisp.ch', 'organisation_id' => 3, 'admin' => false],
            ['name' => 'Beyl Frédéric', 'email' => 'frederic.beyl@bluewin.ch', 'organisation_id' => 19, 'admin' => false],
            ['name' => 'Michel Johan', 'email' => 'johan.michel@ruag.com', 'organisation_id' => 24, 'admin' => false],
            ['name' => 'Choulat Loïc', 'email' => 'sisclosdudoubs@gmail.com', 'organisation_id' => 11, 'admin' => false],
            ['name' => 'Voillat Anthony', 'email' => 'a.voillat@bluewin.ch', 'organisation_id' => 20, 'admin' => false],
            ['name' => 'Basset Nicolas', 'email' => 'n.basset@bluewin.ch', 'organisation_id' => 20, 'admin' => false],
            ['name' => 'Guenat Florent', 'email' => 'fourrier@sisba.ch', 'organisation_id' => 9, 'admin' => false],
            ['name' => 'Guerdat Lionel', 'email' => 'l.guerdat@gmail.com', 'organisation_id' => 8, 'admin' => false],
            ['name' => 'EM CRISP', 'email' => 'em-crisp@porrentruy.ch', 'organisation_id' => 3, 'admin' => false],
            ['name' => 'Comment Richard', 'email' => 'sishauteajoie@gmail.com', 'organisation_id' => 16, 'admin' => false],
            ['name' => 'Vallat Océane', 'email' => 'vallat.oceane@gmail.com', 'organisation_id' => 17, 'admin' => false],
            ['name' => 'Mosser Damien', 'email' => 'damien.mosser@bluewin.ch', 'organisation_id' => 21, 'admin' => false],
            ['name' => 'Leuenberger Dustin', 'email' => 'fourrier@sis-hs.ch', 'organisation_id' => 6, 'admin' => false],
            ['name' => 'Aubry Quentin', 'email' => 'aubry.quentin@hotmail.com', 'organisation_id' => 15, 'admin' => false],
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
