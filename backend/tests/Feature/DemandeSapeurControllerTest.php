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
}
