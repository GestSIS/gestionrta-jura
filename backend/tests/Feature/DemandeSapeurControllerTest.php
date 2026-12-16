<?php

namespace Tests\Feature;

use App\Models\Demande;
use App\Models\Organisation;
use App\Models\Sapeur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemandeSapeurControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_index_returns_sapeurs_for_own_organisation_demande()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);
        $demande = Demande::factory()->create(['organisation_id' => $organisation->id]);
        $sapeur = Sapeur::factory()->create(['demande_id' => $demande->id]);

        $this->actingAs($user);
        $response = $this->getJson(route('demandes.sapeurs.index', $demande));

        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $sapeur->id]);
    }

    /** @test */
    public function test_index_denies_access_to_other_organisation_demande()
    {
        $organisation = Organisation::factory()->create();
        $otherOrganisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);
        $demande = Demande::factory()->create(['organisation_id' => $otherOrganisation->id]);
        Sapeur::factory()->create(['demande_id' => $demande->id]);

        $this->actingAs($user);
        $response = $this->getJson(route('demandes.sapeurs.index', $demande));

        $response->assertStatus(500); // UnauthorizedException
    }

    public function test_store_accepts_group_number_with_letter_suffix(): void
    {
        $organisation = Organisation::factory()->create();
        $demande = Demande::factory()->create(['organisation_id' => $organisation->id]);

        $this->actingAs(User::factory()->create(['organisation_id' => $organisation->id]));
        $response = $this->postJson(route('demandes.sapeurs.store', $demande), $this->sapeurPayload('1A'));

        $response->assertStatus(200)->assertJsonPath('data.groupes.0.numero', '1A');
    }

    public function test_update_accepts_group_number_with_letter_suffix(): void
    {
        $organisation = Organisation::factory()->create();
        $demande = Demande::factory()->create(['organisation_id' => $organisation->id]);
        $sapeur = Sapeur::factory()->create(['demande_id' => $demande->id]);

        $this->actingAs(User::factory()->create(['organisation_id' => $organisation->id]));
        $response = $this->putJson(route('demandes.sapeurs.update', [$demande, $sapeur]), $this->sapeurPayload('1A'));

        $response->assertStatus(200)->assertJsonPath('data.groupes.0.numero', '1A');
    }

    public function test_store_still_accepts_integer_group_number(): void
    {
        $organisation = Organisation::factory()->create();
        $demande = Demande::factory()->create(['organisation_id' => $organisation->id]);

        $this->actingAs(User::factory()->create(['organisation_id' => $organisation->id]));
        $response = $this->postJson(route('demandes.sapeurs.store', $demande), $this->sapeurPayload(91));

        $response->assertStatus(200);
        $this->assertDatabaseHas('groupes', ['numero' => '91']);
    }

    public function test_store_rejects_group_number_with_special_characters(): void
    {
        $organisation = Organisation::factory()->create();
        $demande = Demande::factory()->create(['organisation_id' => $organisation->id]);

        $this->actingAs(User::factory()->create(['organisation_id' => $organisation->id]));
        $response = $this->postJson(route('demandes.sapeurs.store', $demande), $this->sapeurPayload('1A, 2B'));

        $response->assertStatus(422)->assertJsonValidationErrors('groupes.0.numero');
    }

    /** @return array<string, mixed> */
    private function sapeurPayload(string|int $groupe): array
    {
        return [
            'uuid' => 'abc',
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'fonction' => 'Porteur',
            'adresse' => 'Rue du Test 1',
            'localite' => 'Delémont',
            'date_naissance' => '1990-01-01',
            'groupes' => [['numero' => $groupe]],
            'moyens_contact' => [['tri' => 1, 'type' => 'Mobile', 'numero' => '+41791234567']],
        ];
    }
}
