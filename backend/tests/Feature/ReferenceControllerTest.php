<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Groupe;
use App\Models\Organisation;
use App\Models\Sapeur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Tests pour le ReferenceController
 *
 * Vérifie l'import de la référence des sapeurs depuis l'export CSV de SAGA.
 */
class ReferenceControllerTest extends TestCase
{
    use RefreshDatabase;

    private const HEADER = 'Nom;Prénom;Naissance;svcTypes_Description;Rue;No;Localité;Fonction;Groupes;TypeMoyen;Moyens;Actif;Abo rapport mob SMS';

    protected function setUp(): void
    {
        parent::setUp();

        Organisation::factory()->create(['nom' => 'SIS FMO', 'type' => 'SIS']);

        $this->actingAs(User::factory()->create(['admin' => true, 'organisation_id' => null]));
    }

    private function createCsvFile(array $lines): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('reference.csv', implode("\n", [self::HEADER, ...$lines]));
    }

    public function test_abonnement_rapport_mob_est_importe_par_groupe(): void
    {
        $file = $this->createCsvFile([
            'Cattin;Gaëtan;01.01.1990;FMO;Rue;1;Delémont;Sapeur;90N Groupe A;Mobile;41791234567;Vrai;Vrai',
            'Cattin;Gaëtan;01.01.1990;FMO;Rue;1;Delémont;Sapeur;91N Groupe B;Mobile;41791234567;Vrai;Faux',
            'Cattin;Gaëtan;01.01.1990;FMO;Rue;1;Delémont;Sapeur;99N Groupe C;Mobile;41791234567;Vrai;Faux',
        ]);

        $response = $this->postJson(route('references.store'), ['file' => $file]);

        $response->assertStatus(200);

        $sapeur = Sapeur::where('nom', 'Cattin')->sole();
        $abonnements = Groupe::where('sapeur_id', $sapeur->id)->pluck('abo_rapport_mob', 'numero')->all();

        $this->assertSame(['90N' => true, '91N' => false, '99N' => false], $abonnements);
    }
}
