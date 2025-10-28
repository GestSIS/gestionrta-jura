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
                'type',
            ],
        ]);

        $fichier = Fichier::first();
        $this->assertNotNull($fichier);
        $this->assertEquals('document.pdf', $fichier->nom);
        $this->assertStringContainsString('document', $fichier->uri);
        $this->assertStringContainsString('fichiers/', $fichier->uri);
        $this->assertTrue(Storage::exists($fichier->uri));
        $this->assertNotNull($fichier->type);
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
            'type' => 'application/pdf',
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
            'fichier' => ['id', 'nom', 'uri', 'organisation_id', 'type']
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
            'type' => 'application/pdf',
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
            'type' => 'application/pdf',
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
            'type' => 'application/pdf',
        ]);
        Storage::put($fichier1->uri, 'contenu 1');

        $fichier2 = Fichier::factory()->create([
            'nom' => 'conflit.pdf',
            'uri' => 'fichiers/conflit.pdf',
            'organisation_id' => null,
            'type' => 'application/pdf',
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
            'type' => 'application/pdf',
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
            'type' => 'application/pdf',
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
}
