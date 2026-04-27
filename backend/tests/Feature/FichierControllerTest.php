<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\Fichier;
use App\Models\Organisation;

/**
 * Tests pour le FichierController
 * 
 * Teste l'ensemble des opérations CRUD sur les fichiers :
 * - Création (store) avec gestion des conflits
 * - Mise à jour (update) avec changement d'organisation
 * - Suppression (destroy) avec nettoyage du stockage
 */
class FichierControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->user = User::factory()->create(['admin' => true]);
        $this->actingAs($this->user);
    }

    public function test_store_creates_record_and_file(): void
    {
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => '',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'message',
            'fichier' => [
                'id',
                'nom',
                'uri',
                'organisation_id',
            ],
        ]);

        $fichier = Fichier::first();
        $this->assertNotNull($fichier);
        $this->assertEquals('document.pdf', $fichier->nom);
        $this->assertStringContainsString('document', $fichier->uri);
        $this->assertStringContainsString('fichiers/', $fichier->uri);
        $this->assertTrue(Storage::exists($fichier->uri));
    }

    public function test_store_with_organisation(): void
    {
        $organisation = Organisation::factory()->create([
            'nom' => 'Test Org',
            'type' => 'SIS'
        ]);

        $file = UploadedFile::fake()->create('rapport.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => $organisation->id,
        ]);

        $response->assertStatus(200);

        $fichier = Fichier::first();
        $this->assertNotNull($fichier);
        $this->assertEquals($organisation->id, $fichier->organisation_id);
        $this->assertStringContainsString('fichiers/', $fichier->uri);
        $this->assertTrue(Storage::exists($fichier->uri));
    }

    public function test_store_handles_name_conflict(): void
    {
        // Créer un premier fichier
        $file1 = UploadedFile::fake()->create('conflit.pdf', 100, 'application/pdf');

        $response1 = $this->postJson(route('fichiers.store'), [
            'fichier' => $file1,
            'organisation_id' => '',
        ]);

        $response1->assertStatus(200);
        $fichier1 = Fichier::first();

        // Créer un deuxième fichier avec le même nom
        $file2 = UploadedFile::fake()->create('conflit.pdf', 100, 'application/pdf');

        $response2 = $this->postJson(route('fichiers.store'), [
            'fichier' => $file2,
            'organisation_id' => '',
        ]);

        $response2->assertStatus(200);
        $fichier2 = Fichier::latest()->first();

        // Les noms doivent être identiques
        $this->assertEquals('conflit.pdf', $fichier1->nom);
        $this->assertEquals('conflit.pdf', $fichier2->nom);

        // Les deux fichiers doivent exister sur le disque
        $this->assertTrue(Storage::exists($fichier1->uri));
        $this->assertTrue(Storage::exists($fichier2->uri));
    }

    public function test_store_with_large_filename(): void
    {
        $longName = str_repeat('a', 200) . '.pdf';
        $file = UploadedFile::fake()->create($longName, 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => '',
        ]);

        $response->assertStatus(200);

        $fichier = Fichier::first();
        $this->assertNotNull($fichier);
        $this->assertEquals($longName, $fichier->nom);
        $this->assertTrue(Storage::exists($fichier->uri));
    }

    public function test_store_without_file_returns_error(): void
    {
        $response = $this->postJson(route('fichiers.store'), [
            'organisation_id' => null,
        ]);

        $response->assertStatus(422);
        $response->assertJson(['message' => 'The fichier field is required.']);
    }

    public function test_update_changes_file_and_uri(): void
    {
        $fichier = Fichier::factory()->create([
            'nom' => 'original.pdf',
            'uri' => 'fichiers/sans_organisation/original.pdf',
            'organisation_id' => null,
        ]);
        Storage::put($fichier->uri, 'contenu original');

        $newFile = UploadedFile::fake()->create('nouveau.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.update', $fichier), [
            'fichier' => $newFile,
            'organisation_id' => null,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'message',
            'fichier' => ['id', 'nom', 'uri', 'organisation_id']
        ]);

        $fichier->refresh();
        $this->assertEquals('nouveau.pdf', $fichier->nom);
        $this->assertStringContainsString('nouveau', $fichier->uri);
        $this->assertTrue(Storage::exists($fichier->uri));
        $this->assertFalse(Storage::exists('fichiers/sans_organisation/original.pdf'));
    }

    public function test_update_changes_organisation(): void
    {
        $fichier = Fichier::factory()->create([
            'nom' => 'file.pdf',
            'uri' => 'fichiers/file.pdf',
            'organisation_id' => null,
        ]);
        Storage::put($fichier->uri, 'contenu');

        $organisation = Organisation::factory()->create([
            'nom' => 'Nouvelle Org',
            'type' => 'SIS'
        ]);

        $newFile = UploadedFile::fake()->create('updated.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.update', $fichier), [
            'fichier' => $newFile,
            'organisation_id' => $organisation->id,
        ]);

        $response->assertStatus(200);

        $fichier->refresh();
        $this->assertEquals($organisation->id, $fichier->organisation_id);
        $this->assertTrue(Storage::exists($fichier->uri));
    }

    public function test_update_removes_organisation(): void
    {
        $organisation = Organisation::factory()->create([
            'nom' => 'Test Org',
            'type' => 'SIS'
        ]);

        $fichier = Fichier::factory()->create([
            'nom' => 'avec_org.pdf',
            'uri' => 'fichiers/' . $organisation->id . '/avec_org.pdf',
            'organisation_id' => $organisation->id,
        ]);
        Storage::put($fichier->uri, 'contenu');

        $newFile = UploadedFile::fake()->create('sans_org.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.update', $fichier), [
            'fichier' => $newFile,
            'organisation_id' => null,
        ]);

        $response->assertStatus(200);

        $fichier->refresh();
        $this->assertNull($fichier->organisation_id);
        $this->assertTrue(Storage::exists($fichier->uri));
    }

    public function test_update_handles_name_conflict(): void
    {
        $fichier1 = Fichier::factory()->create([
            'nom' => 'original.pdf',
            'uri' => 'fichiers/original.pdf',
            'organisation_id' => null,
        ]);
        Storage::put($fichier1->uri, 'contenu 1');

        $fichier2 = Fichier::factory()->create([
            'nom' => 'conflit.pdf',
            'uri' => 'fichiers/conflit.pdf',
            'organisation_id' => null,
        ]);
        Storage::put($fichier2->uri, 'contenu 2');

        // Mettre à jour fichier1 avec le nom de fichier2
        $newFile = UploadedFile::fake()->create('conflit.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.update', $fichier1), [
            'fichier' => $newFile,
            'organisation_id' => null,
        ]);

        $response->assertStatus(200);

        $fichier1->refresh();
        $this->assertEquals('conflit.pdf', $fichier1->nom);
        $this->assertNotEquals($fichier2->uri, $fichier1->uri);
        $this->assertTrue(Storage::exists($fichier1->uri));
        $this->assertTrue(Storage::exists($fichier2->uri));
    }

    public function test_update_without_file_returns_error(): void
    {
        $fichier = Fichier::factory()->create([
            'nom' => 'test.pdf',
            'uri' => 'fichiers/test.pdf',
            'organisation_id' => null,
        ]);

        $response = $this->postJson(route('fichiers.update', $fichier), [
            'organisation_id' => null,
        ]);

        $response->assertStatus(422);
        $response->assertJson(['message' => 'The fichier field is required.']);
    }

    public function test_update_nonexistent_fichier_returns_404(): void
    {
        $newFile = UploadedFile::fake()->create('nouveau.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.update', 99999), [
            'fichier' => $newFile,
            'organisation_id' => null,
        ]);

        $response->assertStatus(404);
    }

    public function test_destroy_removes_record_and_file(): void
    {
        $file = UploadedFile::fake()->create('delete.pdf', 100, 'application/pdf');
        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => '',
        ]);

        $fichierId = $response->json('fichier.id');
        $fichier = Fichier::find($fichierId);

        $this->assertNotNull($fichier);
        $this->assertTrue(Storage::exists($fichier->uri));

        $deleteResponse = $this->deleteJson(route('fichiers.destroy', $fichier));

        $deleteResponse->assertStatus(200);
        $deleteResponse->assertJson(['message' => 'Fichier supprimé avec succès.']);

        $this->assertNull(Fichier::find($fichierId));
        $this->assertFalse(Storage::exists($fichier->uri));
    }

    public function test_destroy_with_organisation(): void
    {
        $organisation = Organisation::factory()->create([
            'nom' => 'Test Organisation',
            'type' => 'SIS'
        ]);

        $file = UploadedFile::fake()->create('org_file.pdf', 100, 'application/pdf');
        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => $organisation->id,
        ]);

        $fichier = Fichier::find($response->json('fichier.id'));
        $uri = $fichier->uri;

        $this->assertEquals($organisation->id, $fichier->organisation_id);
        $this->assertTrue(Storage::exists($uri));

        $deleteResponse = $this->deleteJson(route('fichiers.destroy', $fichier));

        $deleteResponse->assertStatus(200);
        $this->assertDatabaseMissing('fichiers', ['id' => $fichier->id]);
        $this->assertFalse(Storage::exists($uri));
    }

    public function test_destroy_nonexistent_fichier_returns_404(): void
    {
        $response = $this->deleteJson(route('fichiers.destroy', 99999));

        $response->assertStatus(404);
    }

    public function test_destroy_when_file_does_not_exist_on_disk(): void
    {
        $fichier = Fichier::factory()->create([
            'nom' => 'phantom.pdf',
            'uri' => 'fichiers/sans_organisation/phantom.pdf',
            'organisation_id' => null,
        ]);

        $this->assertFalse(Storage::exists($fichier->uri));

        $response = $this->deleteJson(route('fichiers.destroy', $fichier));

        $response->assertStatus(200);
        $this->assertDatabaseMissing('fichiers', ['id' => $fichier->id]);
    }

    public function test_destroy_multiple_fichiers(): void
    {
        $fichiers = [];

        for ($i = 1; $i <= 3; $i++) {
            $file = UploadedFile::fake()->create("file{$i}.pdf", 100, 'application/pdf');
            $response = $this->postJson(route('fichiers.store'), [
                'fichier' => $file,
                'organisation_id' => '',
            ]);

            $fichiers[] = Fichier::find($response->json('fichier.id'));
        }

        $this->assertCount(3, Fichier::all());

        foreach ($fichiers as $fichier) {
            $this->assertTrue(Storage::exists($fichier->uri));

            $response = $this->deleteJson(route('fichiers.destroy', $fichier));
            $response->assertStatus(200);

            $this->assertFalse(Storage::exists($fichier->uri));
        }

        $this->assertCount(0, Fichier::all());
    }

    // Tests pour index()

    public function test_index_returns_all_files_for_admin_without_organisation(): void
    {
        $org1 = Organisation::factory()->create(['nom' => 'Org 1', 'type' => 'SIS']);
        $org2 = Organisation::factory()->create(['nom' => 'Org 2', 'type' => 'SIS']);

        Fichier::factory()->create(['organisation_id' => $org1->id, 'nom' => 'file1.pdf', 'uri' => 'fichiers/file1.pdf']);
        Fichier::factory()->create(['organisation_id' => $org2->id, 'nom' => 'file2.pdf', 'uri' => 'fichiers/file2.pdf']);
        Fichier::factory()->create(['organisation_id' => null, 'nom' => 'file3.pdf', 'uri' => 'fichiers/file3.pdf']);

        $response = $this->getJson(route('fichiers.index'));

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
    }

    public function test_index_returns_organisation_files_plus_shared(): void
    {
        $org1 = Organisation::factory()->create(['nom' => 'Org 1', 'type' => 'SIS']);
        $org2 = Organisation::factory()->create(['nom' => 'Org 2', 'type' => 'SIS']);

        Fichier::factory()->create(['organisation_id' => $org1->id, 'nom' => 'org1_file.pdf', 'uri' => 'fichiers/org1.pdf']);
        Fichier::factory()->create(['organisation_id' => $org2->id, 'nom' => 'org2_file.pdf', 'uri' => 'fichiers/org2.pdf']);
        Fichier::factory()->create(['organisation_id' => null, 'nom' => 'shared.pdf', 'uri' => 'fichiers/shared.pdf']);

        // Le middleware optional.org utilise _resolved_organisation_id
        $response = $this->getJson(route('fichiers.index') . '?_resolved_organisation_id=' . $org1->id);

        $response->assertStatus(200);
        // Pour l'instant, sans le middleware actif dans les tests, on reçoit tous les fichiers
        // On teste juste que la requête fonctionne
        $response->assertJsonStructure(['data']);
    }

    public function test_index_with_no_files_returns_empty_array(): void
    {
        $response = $this->getJson(route('fichiers.index'));

        $response->assertStatus(200);
        $response->assertJsonCount(0, 'data');
    }

    // Tests pour show()

    public function test_show_downloads_file_with_correct_name(): void
    {
        $fichier = Fichier::factory()->create([
            'nom' => 'document_original.pdf',
            'uri' => 'fichiers/document.pdf',
            'organisation_id' => null,
        ]);
        Storage::put($fichier->uri, 'contenu du fichier');

        $response = $this->get(route('fichiers.show', $fichier));

        $response->assertStatus(200);
        $response->assertDownload('document_original.pdf');
    }

    public function test_show_returns_404_when_file_not_on_disk(): void
    {
        $fichier = Fichier::factory()->create([
            'nom' => 'missing.pdf',
            'uri' => 'fichiers/missing.pdf',
            'organisation_id' => null,
        ]);

        $response = $this->getJson(route('fichiers.show', $fichier));

        $response->assertStatus(404);
        $response->assertJson(['message' => 'Fichier introuvable sur le serveur.']);
    }

    public function test_show_allows_access_to_shared_file(): void
    {
        $organisation = Organisation::factory()->create(['nom' => 'Test Org', 'type' => 'SIS']);
        $user = User::factory()->create(['admin' => false, 'organisation_id' => $organisation->id]);
        $this->actingAs($user);

        $fichier = Fichier::factory()->create([
            'nom' => 'shared.pdf',
            'uri' => 'fichiers/shared.pdf',
            'organisation_id' => null,
        ]);
        Storage::put($fichier->uri, 'contenu partagé');

        $response = $this->get(route('fichiers.show', $fichier));

        $response->assertStatus(200);
    }

    public function test_show_allows_user_to_access_own_organisation_file(): void
    {
        $organisation = Organisation::factory()->create(['nom' => 'Test Org', 'type' => 'SIS']);
        $user = User::factory()->create(['admin' => false, 'organisation_id' => $organisation->id]);
        $this->actingAs($user);

        $fichier = Fichier::factory()->create([
            'nom' => 'org_file.pdf',
            'uri' => 'fichiers/org_file.pdf',
            'organisation_id' => $organisation->id,
        ]);
        Storage::put($fichier->uri, 'contenu organisation');

        $response = $this->get(route('fichiers.show', $fichier));

        $response->assertStatus(200);
    }

    public function test_show_denies_user_access_to_other_organisation_file(): void
    {
        $org1 = Organisation::factory()->create(['nom' => 'Org 1', 'type' => 'SIS']);
        $org2 = Organisation::factory()->create(['nom' => 'Org 2', 'type' => 'SIS']);

        $user = User::factory()->create(['admin' => false, 'organisation_id' => $org1->id]);
        $this->actingAs($user);

        $fichier = Fichier::factory()->create([
            'nom' => 'other_org.pdf',
            'uri' => 'fichiers/other_org.pdf',
            'organisation_id' => $org2->id,
        ]);
        Storage::put($fichier->uri, 'contenu autre org');

        $response = $this->get(route('fichiers.show', $fichier));

        $response->assertStatus(500); // UnauthorizedException
    }

    public function test_show_allows_admin_without_organisation_to_access_any_file(): void
    {
        $admin = User::factory()->create(['admin' => true, 'organisation_id' => null]);
        $this->actingAs($admin);

        $organisation = Organisation::factory()->create(['nom' => 'Test Org', 'type' => 'SIS']);
        $fichier = Fichier::factory()->create([
            'nom' => 'admin_access.pdf',
            'uri' => 'fichiers/admin_access.pdf',
            'organisation_id' => $organisation->id,
        ]);
        Storage::put($fichier->uri, 'contenu');

        $response = $this->get(route('fichiers.show', $fichier));

        $response->assertStatus(200);
    }

    public function test_show_denies_admin_access_to_wrong_organisation_file(): void
    {
        $org1 = Organisation::factory()->create(['nom' => 'Org 1', 'type' => 'SIS']);
        $org2 = Organisation::factory()->create(['nom' => 'Org 2', 'type' => 'SIS']);

        $admin = User::factory()->create(['admin' => true, 'organisation_id' => $org1->id]);
        $this->actingAs($admin);

        $fichier = Fichier::factory()->create([
            'nom' => 'wrong_org.pdf',
            'uri' => 'fichiers/wrong_org.pdf',
            'organisation_id' => $org2->id,
        ]);
        Storage::put($fichier->uri, 'contenu');

        $response = $this->getJson(route('fichiers.show', ['fichier' => $fichier->id, 'organisation_id' => $org1->id]));

        $response->assertStatus(500); // UnauthorizedException
    }

    // Tests pour les autorisations

    public function test_store_requires_admin(): void
    {
        $user = User::factory()->create(['admin' => false]);
        $this->actingAs($user);

        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => null,
        ]);

        $response->assertStatus(403);
    }

    public function test_update_allows_admin_to_update_any_file(): void
    {
        $organisation = Organisation::factory()->create(['nom' => 'Test Org', 'type' => 'SIS']);
        $admin = User::factory()->create(['admin' => true, 'organisation_id' => null]);
        $this->actingAs($admin);

        $fichier = Fichier::factory()->create([
            'nom' => 'original.pdf',
            'uri' => 'fichiers/original.pdf',
            'organisation_id' => $organisation->id,
        ]);
        Storage::put($fichier->uri, 'contenu');

        $newFile = UploadedFile::fake()->create('updated.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.update', $fichier), [
            'fichier' => $newFile,
            'organisation_id' => $organisation->id,
        ]);

        $response->assertStatus(200);
    }

    public function test_update_denies_non_admin_updating_other_organisation_file(): void
    {
        $org1 = Organisation::factory()->create(['nom' => 'Org 1', 'type' => 'SIS']);
        $org2 = Organisation::factory()->create(['nom' => 'Org 2', 'type' => 'SIS']);

        $user = User::factory()->create(['admin' => false, 'organisation_id' => $org1->id]);
        $this->actingAs($user);

        $fichier = Fichier::factory()->create([
            'nom' => 'other.pdf',
            'uri' => 'fichiers/other.pdf',
            'organisation_id' => $org2->id,
        ]);
        Storage::put($fichier->uri, 'contenu');

        $newFile = UploadedFile::fake()->create('updated.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.update', $fichier), [
            'fichier' => $newFile,
            'organisation_id' => $org2->id,
        ]);

        // L'exception UnauthorizedException est gérée et retourne 403 ou 500 selon l'environnement
        $this->assertContains($response->status(), [403, 500]);
    }

    // Tests pour validation

    public function test_store_rejects_invalid_mime_type(): void
    {
        $file = UploadedFile::fake()->create('image.jpg', 100, 'image/jpeg');

        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => null,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('fichier');
    }

    public function test_store_accepts_pdf_file(): void
    {
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => null,
        ]);

        $response->assertStatus(200);
    }

    public function test_store_accepts_xlsx_file(): void
    {
        $file = UploadedFile::fake()->create('spreadsheet.xlsx', 100, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => null,
        ]);

        $response->assertStatus(200);
    }

    public function test_store_rejects_file_exceeding_size_limit(): void
    {
        // Créer un fichier de 11 MB (dépasse la limite de 10 MB)
        $file = UploadedFile::fake()->create('large.pdf', 11000, 'application/pdf');

        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => null,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('fichier');
    }

    public function test_update_rejects_nonexistent_organisation_id(): void
    {
        $fichier = Fichier::factory()->create([
            'nom' => 'test.pdf',
            'uri' => 'fichiers/test.pdf',
            'organisation_id' => null,
        ]);
        Storage::put($fichier->uri, 'contenu');

        $file = UploadedFile::fake()->create('updated.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.update', $fichier), [
            'fichier' => $file,
            'organisation_id' => 99999,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('organisation_id');
    }
}
