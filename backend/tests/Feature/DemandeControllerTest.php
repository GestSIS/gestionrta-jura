<?php

namespace Tests\Feature;

use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemandeControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_index_returns_demandes_for_user_organisation()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);

        $demande1 = Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Edition->value,
        ]);
        $demande2 = Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Soumise->value,
        ]);

        // Create demande for another organisation (should not be in results)
        $otherOrganisation = Organisation::factory()->create();
        Demande::factory()->create([
            'organisation_id' => $otherOrganisation->id,
            'statut' => DemandeStatut::Soumise->value,
        ]);

        $this->actingAs($user);
        $response = $this->getJson(route('demandes.index'));

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['id' => $demande1->id])
            ->assertJsonFragment(['id' => $demande2->id]);
    }

    /** @test */
    public function test_index_returns_submitted_demandes_for_admin()
    {
        $admin = User::factory()->create(['admin' => true, 'organisation_id' => null]);

        $demande1 = Demande::factory()->create(['statut' => DemandeStatut::Soumise->value]);
        $demande2 = Demande::factory()->create(['statut' => DemandeStatut::Traitee->value]);
        Demande::factory()->create(['statut' => DemandeStatut::Edition->value]); // Should not appear

        $this->actingAs($admin);
        $response = $this->getJson(route('demandes.index'));

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['id' => $demande1->id])
            ->assertJsonFragment(['id' => $demande2->id]);
    }

    /** @test */
    public function test_index_returns_demandes_for_given_organisation_for_admin()
    {
        $admin = User::factory()->create(['admin' => true, 'organisation_id' => null]);

        $organisation = Organisation::factory()->create();
        $otherOrganisation = Organisation::factory()->create();

        $editionDemande = Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Edition->value,
        ]);
        $soumiseDemande = Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Soumise->value,
        ]);
        Demande::factory()->create([
            'organisation_id' => $otherOrganisation->id,
            'statut' => DemandeStatut::Soumise->value,
        ]);

        $this->actingAs($admin);
        $response = $this->getJson(route('demandes.index', ['organisation_id' => $organisation->id]));

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['id' => $editionDemande->id])
            ->assertJsonFragment(['id' => $soumiseDemande->id]);
    }

    /** @test */
    public function test_store_creates_empty_demande_without_sapeurs()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);

        $payload = [
            'message' => 'Test demande',
            'soumettre' => false,
        ];

        $this->actingAs($user);
        $response = $this->postJson(route('demandes.store'), $payload);

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => ['id', 'organisation_id', 'statut', 'message']]);

        $this->assertDatabaseHas('demandes', [
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Edition->value,
            'message' => 'Test demande',
        ]);
    }

    /** @test */
    public function test_store_prevents_multiple_editing_demandes()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);

        // Create an existing demande in Edition status
        Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Edition->value,
        ]);

        $payload = ['message' => 'Another demande', 'soumettre' => false];

        $this->actingAs($user);
        $response = $this->postJson(route('demandes.store'), $payload);

        $response->assertStatus(400)
            ->assertJson(['erreur' => "Une demande en cours d'édition existe déjà"]);
    }

    /** @test */
    public function test_store_allows_direct_submission_with_existing_editing_demande()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);

        // Create an existing demande in Edition status (e.g. an abandoned draft)
        Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Edition->value,
        ]);

        $payload = [
            'message' => 'Demande soumise directement',
            'soumettre' => true,
            'sapeurs' => [
                [
                    'uuid' => 'dupont_jean',
                    'nom' => 'Dupont',
                    'prenom' => 'Jean',
                    'adresse' => 'Rue de la Gare 1',
                    'email' => 'jean.dupont@example.com',
                    'localite' => 'Delémont',
                    'fonction' => 'Sapeur',
                    'date_naissance' => '1990-01-01',
                    'hors_effectif' => false,
                    'groupes' => [
                        ['numero' => '1'],
                    ],
                    'moyens_contact' => [
                        ['tri' => 1, 'type' => 'Mobile', 'numero' => '+41791234567'],
                    ],
                ],
            ],
        ];

        $this->actingAs($user);
        $response = $this->postJson(route('demandes.store'), $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('demandes', [
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Soumise->value,
            'message' => 'Demande soumise directement',
        ]);
    }

    /** @test */
    public function test_store_requires_organisation_id()
    {
        $user = User::factory()->create(['organisation_id' => null, 'admin' => true]);

        $payload = ['message' => 'Test', 'soumettre' => false];

        $this->actingAs($user);
        $response = $this->postJson(route('demandes.store'), $payload);

        $response->assertStatus(403);
    }

    /** @test */
    public function test_show_returns_demande_with_relations()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);
        $demande = Demande::factory()->create(['organisation_id' => $organisation->id]);

        $this->actingAs($user);
        $response = $this->getJson(route('demandes.show', $demande));

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => ['id', 'organisation_id', 'statut']]);
    }

    /** @test */
    public function test_show_denies_access_to_other_organisation_demande()
    {
        $organisation = Organisation::factory()->create();
        $otherOrganisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);
        $demande = Demande::factory()->create(['organisation_id' => $otherOrganisation->id]);

        $this->actingAs($user);
        $response = $this->getJson(route('demandes.show', $demande));

        $response->assertStatus(500); // UnauthorizedException returns 500
    }

    /** @test */
    public function test_update_modifies_demande()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);
        $demande = Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Edition->value,
            'message' => 'Old message',
        ]);

        $payload = [
            'soumettre' => false,
            'message' => 'Updated message',
        ];

        $this->actingAs($user);
        $response = $this->putJson(route('demandes.update', $demande), $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('demandes', [
            'id' => $demande->id,
            'message' => 'Updated message',
        ]);
    }

    /** @test */
    public function test_update_prevents_submission_of_empty_demande()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);
        $demande = Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Edition->value,
        ]);

        $payload = ['soumettre' => true, 'message' => 'Test'];

        $this->actingAs($user);
        $response = $this->putJson(route('demandes.update', $demande), $payload);

        $response->assertStatus(400)
            ->assertJson(['error' => 'Une demande ne peut pas êre soumise vide']);
    }

    /** @test */
    public function test_destroy_deletes_demande_in_edition()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);
        $demande = Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Edition->value,
        ]);

        $this->actingAs($user);
        $response = $this->deleteJson(route('demandes.destroy', $demande));

        $response->assertStatus(200)
            ->assertJson(['data' => 'ok']);
        $this->assertDatabaseMissing('demandes', ['id' => $demande->id]);
    }

    /** @test */
    public function test_destroy_denies_deletion_of_submitted_demande_by_non_admin()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id, 'admin' => false]);
        $demande = Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Soumise->value,
        ]);

        $this->actingAs($user);
        $response = $this->deleteJson(route('demandes.destroy', $demande));

        $response->assertStatus(500); // UnauthorizedException
        $this->assertDatabaseHas('demandes', ['id' => $demande->id]);
    }

    /** @test */
    public function test_latest_returns_most_recent_submitted_demande()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id, 'admin' => true]);

        $oldDemande = Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Soumise->value,
            'created_at' => now()->subDays(5),
        ]);

        $latestDemande = Demande::factory()->create([
            'organisation_id' => $organisation->id,
            'statut' => DemandeStatut::Traitee->value,
            'created_at' => now()->subDay(),
        ]);

        $this->actingAs($user);
        $response = $this->getJson(route('demandes.latest', $organisation->id));

        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $latestDemande->id]);
    }

    /** @test */
    public function test_latest_denies_access_to_other_organisation()
    {
        $organisation = Organisation::factory()->create();
        $otherOrganisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id, 'admin' => false]);

        $this->actingAs($user);
        $response = $this->getJson(route('demandes.latest', $otherOrganisation->id));

        $response->assertStatus(403); // Non-admin ne peut pas accéder
    }
}
