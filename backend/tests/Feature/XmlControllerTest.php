<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\DemandeStatut;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use App\Models\User;
use App\Models\Demande;
use App\Models\Organisation;

/**
 * Tests pour le XmlController
 * 
 * Ce controller gère l'import de fichiers XML de mutations de sapeurs.
 * Il supporte trois types de mutations:
 * - Type 1 (Ajout): Ajouter un nouveau sapeur
 * - Type 2 (Modification): Modifier un sapeur existant
 * - Type 3 (Suppression): Supprimer un sapeur
 * 
 * Lors de l'import, le controller:
 * 1. Crée une nouvelle demande avec le statut "Soumise"
 * 2. Copie tous les sapeurs de la dernière demande "Traitée"
 * 3. Applique les mutations du fichier XML sur cette nouvelle demande
 * 4. Les anciennes demandes ne sont jamais modifiées
 */
class XmlControllerTest extends TestCase
{
    use RefreshDatabase;

    private Organisation $organisation;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organisation = Organisation::factory()->create([
            'nom' => 'SIS Test',
            'type' => 'SIS'
        ]);

        $this->user = User::factory()->create([
            'admin' => false,
            'organisation_id' => $this->organisation->id
        ]);

        $this->actingAs($this->user);
    }

    private function createXmlFile(string $content, string $filename = 'mutation.xml'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($filename, $content);
    }

    private function getBasicXmlContent(): string
    {
        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Mutations>
    <SIS>SIS Test</SIS>
    <DateMutation>27.10.2025</DateMutation>
    <Info>Test mutation</Info>
    <Sapeurs>
        <Sapeur>
            <Mutation>1</Mutation>
            <Nom>Dupont</Nom>
            <Prenom>Jean</Prenom>
            <Suffixe></Suffixe>
            <Fonction>Sapeur</Fonction>
            <Date>01.01.1990</Date>
            <Adresse>Rue de la Paix 10</Adresse>
            <Localite>Test Ville</Localite>
            <TelNatel>+41791234567</TelNatel>
            <TelPriv>+41221234567</TelPriv>
            <TelProf></TelProf>
            <Groupes>
                <Groupe No="1">Groupe 1</Groupe>
                <Groupe No="2">Groupe 2</Groupe>
            </Groupes>
        </Sapeur>
    </Sapeurs>
</Mutations>
XML;
    }

    public function test_store_xml_creates_demande_with_sapeurs(): void
    {
        $xmlContent = $this->getBasicXmlContent();
        $file = $this->createXmlFile($xmlContent);

        $response = $this->postJson(route('xml.store'), [
            'fichier' => $file,
            'message' => 'Test import XML'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['message' => '[CNX]OK \n [TRS]OK']);

        $this->assertDatabaseHas('demandes', [
            'organisation_id' => $this->organisation->id,
            'statut' => DemandeStatut::Soumise->value,
            'message' => 'Test mutation'
        ]);

        $demande = Demande::where('organisation_id', $this->organisation->id)->first();
        $this->assertNotNull($demande);
        $this->assertNotNull($demande->soumise);

        $this->assertDatabaseHas('sapeurs', [
            'demande_id' => $demande->id,
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'fonction' => 'Sapeur',
            'date_naissance' => '1990-01-01',
            'adresse' => 'Rue de la Paix 10',
            'localite' => 'Test Ville',
            'traite' => false
        ]);

        $sapeur = $demande->sapeurs()->first();
        $this->assertNotNull($sapeur);
        $this->assertEquals('dupont_jean_1990_01_01', $sapeur->uuid);
        $this->assertCount(2, $sapeur->moyensContact);
        $this->assertCount(2, $sapeur->groupes);

        // Vérifier les moyens de contact
        $moyensContact = $sapeur->moyensContact;
        $this->assertTrue($moyensContact->contains('numero', '+41791234567'));
        $this->assertTrue($moyensContact->contains('numero', '+41221234567'));

        // Vérifier les groupes
        $groupes = $sapeur->groupes;
        $this->assertTrue($groupes->contains('numero', '1'));
        $this->assertTrue($groupes->contains('numero', '2'));
    }

    public function test_store_xml_with_mutation_update_and_delete(): void
    {
        // Créer une demande traitée avec des sapeurs existants
        $demande = Demande::factory()->create([
            'organisation_id' => $this->organisation->id,
            'statut' => DemandeStatut::Traitee->value,
        ]);

        $sapeurExistant = $demande->sapeurs()->create([
            'uuid' => 'martin_pierre_1985-05-15',
            'nom' => 'Martin',
            'prenom' => 'Pierre',
            'fonction' => 'Caporal',
            'date_naissance' => '1985-05-15',
            'adresse' => 'Rue Principale 5',
            'localite' => 'Neuchâtel',
            'traite' => true
        ]);

        $sapeurExistant->moyensContact()->create([
            'type' => 'Mobile',
            'numero' => '+41791111111',
            'tri' => 0
        ]);

        $sapeurExistant->groupes()->create(['numero' => '5']);

        $sapeurASupprimer = $demande->sapeurs()->create([
            'uuid' => 'durand_alice_1992-03-20',
            'nom' => 'Durand',
            'prenom' => 'Alice',
            'fonction' => 'Sergent',
            'date_naissance' => '1992-03-20',
            'adresse' => 'Avenue du Lac 12',
            'localite' => 'Neuchâtel',
            'traite' => true
        ]);

        // XML avec mutations: modification (type 2) et suppression (type 3)
        $xmlContent = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Mutations>
    <SIS>SIS Update Test</SIS>
    <DateMutation>27.10.2025</DateMutation>
    <Info>Test mutations</Info>
    <Sapeurs>
        <Sapeur>
            <Mutation>2</Mutation>
            <Nom>Dupond</Nom>
            <Prenom>Pierre</Prenom>
            <Suffixe></Suffixe>
            <Fonction>Lieutenant</Fonction>
            <Date>15.05.1985</Date>
            <Adresse>Nouvelle Rue 20</Adresse>
            <Localite>Neuchâtel</Localite>
            <TelNatel>+41792222222</TelNatel>
            <TelPriv></TelPriv>
            <TelProf></TelProf>
            <Groupes>
                <Groupe No="6">Groupe 6</Groupe>
            </Groupes>
        </Sapeur>
        <Sapeur>
            <Mutation>3</Mutation>
            <Nom>Dupond</Nom>
            <Prenom>Alice</Prenom>
            <Suffixe></Suffixe>
            <Fonction>Sergent</Fonction>
            <Date>20.03.1992</Date>
            <Adresse>Avenue du Lac 12</Adresse>
            <Localite>Neuchâtel</Localite>
            <TelNatel></TelNatel>
            <TelPriv></TelPriv>
            <TelProf></TelProf>
            <Groupes></Groupes>
        </Sapeur>
    </Sapeurs>
</Mutations>
XML;

        $file = $this->createXmlFile($xmlContent, 'mutation_update_delete.xml');

        $response = $this->postJson(route('xml.store'), [
            'fichier' => $file,
            'message' => 'Test mutations update et delete'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['message' => '[CNX]OK \n [TRS]OK']);

        // Récupérer la nouvelle demande créée
        $nouvelleDemande = Demande::where('organisation_id', $this->organisation->id)
            ->where('statut', DemandeStatut::Soumise->value)
            ->latest()
            ->first();

        $this->assertNotNull($nouvelleDemande);
        $this->assertEquals('Test mutations', $nouvelleDemande->message);

        // Vérifier que le sapeur Martin a été modifié dans la nouvelle demande
        $sapeurModifie = $nouvelleDemande->sapeurs()
            ->where('uuid', $sapeurExistant->uuid)
            ->where('prenom', 'Pierre')
            ->first();

        $this->assertNotNull($sapeurModifie);
        $this->assertEquals('Dupond', $sapeurModifie->nom);
        $this->assertEquals('Lieutenant', $sapeurModifie->fonction);
        $this->assertEquals('Nouvelle Rue 20', $sapeurModifie->adresse);
        $this->assertEquals('Neuchâtel', $sapeurModifie->localite);
        $this->assertFalse($sapeurModifie->traite);
        $this->assertCount(1, $sapeurModifie->moyensContact()->get());
        $this->assertEquals('+41792222222', $sapeurModifie->moyensContact->first()->numero);
        $this->assertEquals('Mobile', $sapeurModifie->moyensContact->first()->type);
        $this->assertCount(1, $sapeurModifie->groupes()->get());
        $this->assertEquals('6', $sapeurModifie->groupes->first()->numero);

        // Vérifier que le sapeur Durand a été supprimé (pas dans la nouvelle demande)
        $sapeurSupprime = $nouvelleDemande->sapeurs()
            ->where('nom', 'Durand')
            ->where('prenom', 'Alice')
            ->first();

        $this->assertNull($sapeurSupprime);

        // Vérifier que l'ancienne demande n'a pas été modifiée
        $sapeurExistant->refresh();
        $this->assertEquals('Caporal', $sapeurExistant->fonction);
        $this->assertEquals('Rue Principale 5', $sapeurExistant->adresse);
        $this->assertTrue($sapeurExistant->traite);

        // Vérifier que le sapeur à supprimer existe toujours dans l'ancienne demande
        $this->assertNotNull($demande->sapeurs()->find($sapeurASupprimer->id));
    }

    public function test_store_xml_with_sapeur_without_phone_numbers(): void
    {
        $xmlContent = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Mutations>
    <SIS>SIS Test</SIS>
    <DateMutation>27.10.2025</DateMutation>
    <Info>Sapeur sans téléphones</Info>
    <Sapeurs>
        <Sapeur>
            <Mutation>1</Mutation>
            <Nom>Bernard</Nom>
            <Prenom>Sophie</Prenom>
            <Suffixe></Suffixe>
            <Fonction>Caporal</Fonction>
            <Date>12.08.1988</Date>
            <Adresse>Rue Neuve 15</Adresse>
            <Localite>Lausanne</Localite>
            <TelNatel></TelNatel>
            <TelPriv></TelPriv>
            <TelProf></TelProf>
            <Groupes>
                <Groupe No="3">Groupe 3</Groupe>
            </Groupes>
        </Sapeur>
    </Sapeurs>
</Mutations>
XML;

        $file = $this->createXmlFile($xmlContent);
        $response = $this->postJson(route('xml.store'), [
            'fichier' => $file,
            'message' => 'Test sapeur sans téléphone'
        ]);

        $response->assertStatus(200);

        $demande = Demande::where('organisation_id', $this->organisation->id)->first();
        $sapeur = $demande->sapeurs()->where('nom', 'Bernard')->first();

        $this->assertNotNull($sapeur);
        $this->assertCount(0, $sapeur->moyensContact()->get());
        $this->assertCount(1, $sapeur->groupes()->get());
    }

    public function test_store_xml_with_sapeur_without_groupes(): void
    {
        $xmlContent = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Mutations>
    <SIS>SIS Test</SIS>
    <DateMutation>27.10.2025</DateMutation>
    <Info>Sapeur sans groupes</Info>
    <Sapeurs>
        <Sapeur>
            <Mutation>1</Mutation>
            <Nom>Lefebvre</Nom>
            <Prenom>Marc</Prenom>
            <Suffixe></Suffixe>
            <Fonction>Sergent</Fonction>
            <Date>25.11.1985</Date>
            <Adresse>Avenue Centrale 42</Adresse>
            <Localite>Genève</Localite>
            <TelNatel>+41793333333</TelNatel>
            <TelPriv></TelPriv>
            <TelProf></TelProf>
            <Groupes></Groupes>
        </Sapeur>
    </Sapeurs>
</Mutations>
XML;

        $file = $this->createXmlFile($xmlContent);
        $response = $this->postJson(route('xml.store'), [
            'fichier' => $file,
            'message' => 'Test sapeur sans groupes'
        ]);

        $response->assertStatus(200);

        $demande = Demande::where('organisation_id', $this->organisation->id)->first();
        $sapeur = $demande->sapeurs()->where('nom', 'Lefebvre')->first();

        $this->assertNotNull($sapeur);
        $this->assertCount(1, $sapeur->moyensContact()->get());
        $this->assertCount(0, $sapeur->groupes()->get());
    }

    public function test_store_xml_with_multiple_sapeurs(): void
    {
        $xmlContent = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Mutations>
    <SIS>SIS Test</SIS>
    <DateMutation>27.10.2025</DateMutation>
    <Info>Plusieurs sapeurs</Info>
    <Sapeurs>
        <Sapeur>
            <Mutation>1</Mutation>
            <Nom>Petit</Nom>
            <Prenom>Luc</Prenom>
            <Suffixe></Suffixe>
            <Fonction>Sapeur</Fonction>
            <Date>10.05.1992</Date>
            <Adresse>Rue A 1</Adresse>
            <Localite>Ville A</Localite>
            <TelNatel>+41791111111</TelNatel>
            <TelPriv></TelPriv>
            <TelProf></TelProf>
            <Groupes>
                <Groupe No="1">Groupe 1</Groupe>
            </Groupes>
        </Sapeur>
        <Sapeur>
            <Mutation>1</Mutation>
            <Nom>Grand</Nom>
            <Prenom>Emma</Prenom>
            <Suffixe></Suffixe>
            <Fonction>Lieutenant</Fonction>
            <Date>15.07.1987</Date>
            <Adresse>Rue B 2</Adresse>
            <Localite>Ville B</Localite>
            <TelNatel>+41792222222</TelNatel>
            <TelPriv></TelPriv>
            <TelProf></TelProf>
            <Groupes>
                <Groupe No="2">Groupe 2</Groupe>
            </Groupes>
        </Sapeur>
        <Sapeur>
            <Mutation>1</Mutation>
            <Nom>Moyen</Nom>
            <Prenom>Paul</Prenom>
            <Suffixe></Suffixe>
            <Fonction>Caporal</Fonction>
            <Date>20.12.1990</Date>
            <Adresse>Rue C 3</Adresse>
            <Localite>Ville C</Localite>
            <TelNatel>+41793333333</TelNatel>
            <TelPriv></TelPriv>
            <TelProf></TelProf>
            <Groupes>
                <Groupe No="3">Groupe 3</Groupe>
            </Groupes>
        </Sapeur>
    </Sapeurs>
</Mutations>
XML;

        $file = $this->createXmlFile($xmlContent);
        $response = $this->postJson(route('xml.store'), [
            'fichier' => $file,
            'message' => 'Test plusieurs sapeurs'
        ]);

        $response->assertStatus(200);

        $demande = Demande::where('organisation_id', $this->organisation->id)->first();

        $this->assertCount(3, $demande->sapeurs()->get());
        $this->assertDatabaseHas('sapeurs', ['nom' => 'Petit', 'prenom' => 'Luc']);
        $this->assertDatabaseHas('sapeurs', ['nom' => 'Grand', 'prenom' => 'Emma']);
        $this->assertDatabaseHas('sapeurs', ['nom' => 'Moyen', 'prenom' => 'Paul']);
    }

    public function test_store_xml_copies_sapeurs_from_previous_demande(): void
    {
        // Créer une demande traitée avec des sapeurs
        $previousDemande = Demande::factory()->create([
            'organisation_id' => $this->organisation->id,
            'statut' => DemandeStatut::Traitee->value,
        ]);

        $previousDemande->sapeurs()->create([
            'uuid' => 'existing_sapeur_1990-01-01',
            'nom' => 'Existing',
            'prenom' => 'Sapeur',
            'fonction' => 'Caporal',
            'date_naissance' => '1990-01-01',
            'adresse' => 'Old Address',
            'localite' => 'Old City',
            'traite' => true
        ]);

        // Créer une nouvelle demande XML sans sapeurs (ou avec mutation d'ajout)
        $xmlContent = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Mutations>
    <SIS>SIS Test</SIS>
    <DateMutation>27.10.2025</DateMutation>
    <Info>Import avec copie</Info>
    <Sapeurs>
        <Sapeur>
            <Mutation>1</Mutation>
            <Nom>Nouveau</Nom>
            <Prenom>Sapeur</Prenom>
            <Suffixe></Suffixe>
            <Fonction>Sapeur</Fonction>
            <Date>15.03.1995</Date>
            <Adresse>New Address</Adresse>
            <Localite>New City</Localite>
            <TelNatel>+41791234567</TelNatel>
            <TelPriv></TelPriv>
            <TelProf></TelProf>
            <Groupes></Groupes>
        </Sapeur>
    </Sapeurs>
</Mutations>
XML;

        $file = $this->createXmlFile($xmlContent);
        $response = $this->postJson(route('xml.store'), [
            'fichier' => $file,
            'message' => 'Test copie sapeurs'
        ]);

        $response->assertStatus(200);

        $newDemande = Demande::where('organisation_id', $this->organisation->id)
            ->where('statut', DemandeStatut::Soumise->value)
            ->latest()
            ->first();

        // Vérifier que les 2 sapeurs sont présents (1 copié + 1 nouveau)
        $this->assertCount(2, $newDemande->sapeurs()->get());

        // Vérifier que le sapeur existant a été copié avec traite=false
        $copiedSapeur = $newDemande->sapeurs()->where('nom', 'Existing')->first();
        $this->assertNotNull($copiedSapeur);
        $this->assertFalse($copiedSapeur->traite);
        $this->assertEquals('Old Address', $copiedSapeur->adresse);

        // Vérifier que le nouveau sapeur existe
        $newSapeur = $newDemande->sapeurs()->where('nom', 'Nouveau')->first();
        $this->assertNotNull($newSapeur);
        $this->assertFalse($newSapeur->traite);
    }

    public function test_store_xml_with_invalid_xml_structure(): void
    {
        $xmlContent = '<?xml version="1.0"?><Invalid>This is not valid</Invalid>';
        $file = $this->createXmlFile($xmlContent);

        $response = $this->postJson(route('xml.store'), [
            'fichier' => $file,
            'message' => 'Test XML invalide'
        ]);

        $response->assertStatus(422);
    }

    public function test_store_xml_with_malformed_xml_returns_422(): void
    {
        $xmlContent = '<?xml version="1.0"?><Unclosed>';
        $file = $this->createXmlFile($xmlContent);

        $response = $this->postJson(route('xml.store'), [
            'fichier' => $file,
        ]);

        $response->assertStatus(422);
        $response->assertJsonFragment(['message' => 'Format XML invalide.']);
    }

    public function test_store_xml_with_invalid_date_returns_422(): void
    {
        $xmlContent = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Mutations>
    <SIS>SIS Test</SIS>
    <DateMutation>not-a-date</DateMutation>
    <Info>Test</Info>
    <Sapeurs></Sapeurs>
</Mutations>
XML;
        $file = $this->createXmlFile($xmlContent);

        $response = $this->postJson(route('xml.store'), [
            'fichier' => $file,
        ]);

        $response->assertStatus(422);
        $response->assertJsonFragment(['message' => 'Format de date invalide pour DateMutation.']);
    }

    public function test_store_xml_requires_file(): void
    {
        $response = $this->postJson(route('xml.store'), [
            'message' => 'Test sans fichier'
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('fichier');
    }

    public function test_store_xml_validates_file_extension(): void
    {
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('xml.store'), [
            'fichier' => $file,
            'message' => 'Test mauvais type de fichier'
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('fichier');
    }
}
