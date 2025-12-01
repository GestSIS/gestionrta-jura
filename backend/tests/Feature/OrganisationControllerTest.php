<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Organisation;
use App\Models\Demande;

/**
 * Tests pour le OrganisationController
 * 
 * Teste l'ensemble des opérations CRUD sur les organisations :
 * - Création avec validation
 * - Mise à jour avec validation
 * - Suppression avec gestion des relations
 * - Contrôle d'accès (admin uniquement)
 */
class OrganisationControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create(['admin' => true]);
        $this->actingAs($this->adminUser);
    }

    public function test_create_organisation(): void
    {
        $response = $this->postJson(route('organisations.store'), [
            'nom' => 'Nouvelle Organisation',
            'type' => 'SIS',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => ['id', 'nom', 'type']
        ]);

        $this->assertDatabaseHas('organisations', [
            'nom' => 'Nouvelle Organisation',
            'type' => 'SIS'
        ]);

        $organisation = Organisation::where('nom', 'Nouvelle Organisation')->first();
        $this->assertNotNull($organisation);
        $this->assertEquals('SIS', $organisation->type);
    }

    public function test_create_organisation_validates_required_fields(): void
    {
        $response = $this->postJson(route('organisations.store'), [
            // Champs manquants
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['type']);
    }

    public function test_create_organisation_validates_type(): void
    {
        $response = $this->postJson(route('organisations.store'), [
            'nom' => 'Test Organisation',
            'type' => 'INVALID_TYPE',
        ]);

        $this->assertTrue($response->status() === 422);
    }

    public function test_update_organisation(): void
    {
        $organisation = Organisation::factory()->create([
            'nom' => 'Ancienne Organisation',
            'type' => 'SIS',
        ]);

        $response = $this->putJson(route('organisations.update', $organisation), [
            'nom' => 'Organisation Modifiée',
            'type' => 'SIS',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => ['id', 'nom', 'type']
        ]);

        $this->assertDatabaseHas('organisations', [
            'id' => $organisation->id,
            'nom' => 'Organisation Modifiée'
        ]);

        $organisation->refresh();
        $this->assertEquals('Organisation Modifiée', $organisation->nom);
    }

    public function test_update_organisation_validates_fields(): void
    {
        $organisation = Organisation::factory()->create([
            'nom' => 'Test Org',
            'type' => 'SIS'
        ]);

        $response = $this->putJson(route('organisations.update', $organisation), [
            'nom' => '', // Nom vide
            'type' => '',
        ]);

        $response->assertStatus(422);
    }

    public function test_update_nonexistent_organisation_returns_404(): void
    {
        $response = $this->putJson(route('organisations.update', 99999), [
            'nom' => 'Test',
            'type' => 'SIS',
        ]);

        $response->assertStatus(404);
    }

    public function test_delete_organisation(): void
    {
        $organisation = Organisation::factory()->create([
            'nom' => 'Organisation à Supprimer',
            'type' => 'SIS',
        ]);

        $organisationId = $organisation->id;

        $response = $this->deleteJson(route('organisations.destroy', $organisation));

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Organisation supprimée avec succès.']);

        $this->assertDatabaseMissing('organisations', ['id' => $organisationId]);
        $this->assertNull(Organisation::find($organisationId));
    }

    public function test_delete_organisation_with_related_demandes(): void
    {
        $organisation = Organisation::factory()->create([
            'nom' => 'Org with Demandes',
            'type' => 'SIS'
        ]);

        // Créer des demandes liées à l'organisation avec statut requis
        for ($i = 0; $i < 2; $i++) {
            Demande::create([
                'organisation_id' => $organisation->id,
                'statut' => \App\Models\DemandeStatut::Edition->value,
            ]);
        }

        $response = $this->deleteJson(route('organisations.destroy', $organisation));

        $this->assertTrue($response->status() === 200);
    }

    public function test_delete_nonexistent_organisation_returns_404(): void
    {
        $response = $this->deleteJson(route('organisations.destroy', 99999));

        $response->assertStatus(404);
    }

    public function test_non_admin_cannot_create_organisation(): void
    {
        $normalUser = User::factory()->create(['admin' => false]);
        $this->actingAs($normalUser);

        $response = $this->postJson(route('organisations.store'), [
            'nom' => 'Nouvelle Organisation',
            'type' => 'SIS',
        ]);

        // Vérifier que l'accès est refusé (403) ou non autorisé (401)
        $this->assertTrue($response->status() === 403 || $response->status() === 401);
    }

    // Tests supplémentaires pour index()

    public function test_index_returns_all_organisations_ordered_by_type_and_name(): void
    {
        Organisation::factory()->create(['nom' => 'Zeta', 'type' => 'SIS']);
        Organisation::factory()->create(['nom' => 'Alpha', 'type' => 'Centre de Renfort']);
        Organisation::factory()->create(['nom' => 'Beta', 'type' => 'SIS']);

        $response = $this->getJson(route('organisations.index'));

        $response->assertStatus(200);
        $response->assertJsonStructure(['data' => [['id', 'nom', 'type']]]);

        $organisations = $response->json('data');
        // Vérifie l'ordre: Centre de Renfort puis SIS, puis par nom
        $this->assertEquals('Centre de Renfort', $organisations[0]['type']);
        $this->assertEquals('SIS', $organisations[1]['type']);
        $this->assertEquals('Beta', $organisations[1]['nom']);
        $this->assertEquals('Zeta', $organisations[2]['nom']);
    }

    public function test_index_returns_empty_array_when_no_organisations(): void
    {
        Organisation::query()->delete();

        $response = $this->getJson(route('organisations.index'));

        $response->assertStatus(200);
        $response->assertJson(['data' => []]);
    }

    // Tests supplémentaires pour show()

    public function test_show_returns_organisation(): void
    {
        $organisation = Organisation::factory()->create([
            'nom' => 'Test Org',
            'type' => 'SIS',
        ]);

        $response = $this->getJson(route('organisations.show', $organisation));

        $response->assertStatus(200);
        $response->assertJson([
            'data' => [
                'id' => $organisation->id,
                'nom' => 'Test Org',
                'type' => 'SIS',
            ]
        ]);
    }

    public function test_show_returns_404_for_nonexistent_organisation(): void
    {
        $response = $this->getJson(route('organisations.show', 99999));

        $response->assertStatus(404);
    }

    // Tests de validation pour store()

    public function test_store_creates_demande_reference(): void
    {
        $response = $this->postJson(route('organisations.store'), [
            'nom' => 'Org avec Demande',
            'type' => 'SIS',
        ]);

        $response->assertStatus(200);

        $organisation = Organisation::where('nom', 'Org avec Demande')->first();
        $this->assertNotNull($organisation);

        // Vérifie qu'une demande de référence a été créée
        $this->assertDatabaseHas('demandes', [
            'organisation_id' => $organisation->id,
            'statut' => \App\Models\DemandeStatut::Reference->value,
        ]);
    }

    public function test_store_accepts_valid_types(): void
    {
        $validTypes = ['Centre de Renfort', 'SIS', 'SIS Entreprise'];

        foreach ($validTypes as $type) {
            $response = $this->postJson(route('organisations.store'), [
                'nom' => "Organisation {$type}",
                'type' => $type,
            ]);

            $response->assertStatus(200);
            $this->assertDatabaseHas('organisations', ['type' => $type]);
        }
    }

    public function test_store_rejects_invalid_type(): void
    {
        $response = $this->postJson(route('organisations.store'), [
            'nom' => 'Test Org',
            'type' => 'Type Invalide',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('type');
    }

    public function test_store_requires_type(): void
    {
        $response = $this->postJson(route('organisations.store'), [
            'nom' => 'Test Org',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('type');
    }

    public function test_store_validates_nom_min_length(): void
    {
        $response = $this->postJson(route('organisations.store'), [
            'nom' => 'A',
            'type' => 'SIS',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('nom');
    }

    // Tests de validation pour update()

    public function test_update_accepts_valid_types(): void
    {
        $organisation = Organisation::factory()->create(['type' => 'SIS']);
        $validTypes = ['Centre de Renfort', 'SIS', 'SIS Entreprise'];

        foreach ($validTypes as $type) {
            $response = $this->putJson(route('organisations.update', $organisation), [
                'nom' => $organisation->nom,
                'type' => $type,
            ]);

            $response->assertStatus(200);

            $organisation->refresh();
            $this->assertEquals($type, $organisation->type);
        }
    }

    public function test_update_rejects_invalid_type(): void
    {
        $organisation = Organisation::factory()->create();

        $response = $this->putJson(route('organisations.update', $organisation), [
            'nom' => $organisation->nom,
            'type' => 'Type Invalide',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('type');
    }

    // Tests d'autorisations

    public function test_non_admin_cannot_update_organisation(): void
    {
        $normalUser = User::factory()->create(['admin' => false]);
        $this->actingAs($normalUser);

        $organisation = Organisation::factory()->create();

        $response = $this->putJson(route('organisations.update', $organisation), [
            'nom' => 'Updated Name',
            'type' => 'SIS',
        ]);

        $this->assertTrue($response->status() === 403 || $response->status() === 401);
    }

    public function test_non_admin_cannot_delete_organisation(): void
    {
        $normalUser = User::factory()->create(['admin' => false]);
        $this->actingAs($normalUser);

        $organisation = Organisation::factory()->create();

        $response = $this->deleteJson(route('organisations.destroy', $organisation));

        $this->assertTrue($response->status() === 403 || $response->status() === 401);
    }

    public function test_unauthenticated_user_cannot_access_organisation_routes(): void
    {
        $this->app['auth']->forgetGuards();

        $organisation = Organisation::factory()->create();

        $response = $this->getJson(route('organisations.index'));
        $response->assertStatus(401);

        $response = $this->postJson(route('organisations.store'), [
            'nom' => 'Test',
            'type' => 'SIS',
        ]);
        $response->assertStatus(401);

        $response = $this->getJson(route('organisations.show', $organisation));
        $response->assertStatus(401);

        $response = $this->putJson(route('organisations.update', $organisation), [
            'nom' => 'Updated',
            'type' => 'SIS',
        ]);
        $response->assertStatus(401);

        $response = $this->deleteJson(route('organisations.destroy', $organisation));
        $response->assertStatus(401);
    }

    // Tests de relations

    public function test_delete_organisation_also_deletes_related_users(): void
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);

        $response = $this->deleteJson(route('organisations.destroy', $organisation));

        $response->assertStatus(200);

        // Vérifie que l'organisation est supprimée
        $this->assertDatabaseMissing('organisations', ['id' => $organisation->id]);

        // Les utilisateurs pourraient être supprimés en cascade ou avoir organisation_id mis à null
        // selon la configuration des foreign keys
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
