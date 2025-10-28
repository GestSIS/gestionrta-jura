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
}
