<?php

namespace Tests\Feature;

use App\Models\Sapeur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SapeurControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_updates_traite_field_and_returns_sapeur_with_relations()
    {
        $admin = User::factory()->create(['admin' => true]);
        $sapeur = Sapeur::factory()->create(['traite' => false]);
        $payload = ['traite' => true];

        $this->actingAs($admin);
        $response = $this->putJson(route('sapeurs.traite', $sapeur), $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'traite',
                    'groupes',
                    'moyens_contact',
                ]
            ]);

        $this->assertTrue($sapeur->fresh()->traite);
    }

    /** @test */
    public function test_validates_traite_field_is_required()
    {
        $admin = User::factory()->create(['admin' => true]);
        $sapeur = Sapeur::factory()->create();
        $this->actingAs($admin);
        $response = $this->putJson(route('sapeurs.traite', $sapeur), []);
        $response->assertStatus(422)
            ->assertJsonValidationErrors('traite');
    }
}
