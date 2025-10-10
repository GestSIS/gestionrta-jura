<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Organisation;

class OrganisationCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_organisation(): void
    {
        $user = User::factory()->create(['admin' => true]);
        $this->actingAs($user);

        $response = $this->postJson(route('organisations.store'), [
            'nom' => 'Nouvelle Organisation',
            'type' => 'SIS',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => ['id', 'nom', 'type']
        ]);
        $this->assertDatabaseHas('organisations', ['nom' => 'Nouvelle Organisation']);
    }

    public function test_update_organisation(): void
    {
        $user = User::factory()->create(['admin' => true]);
        $this->actingAs($user);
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
        $this->assertDatabaseHas('organisations', ['nom' => 'Organisation Modifiée']);
    }

    public function test_delete_organisation(): void
    {
        $user = User::factory()->create(['admin' => true]);
        $this->actingAs($user);
        $organisation = Organisation::factory()->create([
            'nom' => 'Organisation à Supprimer',
            'type' => 'SIS',
        ]);

        $response = $this->deleteJson(route('organisations.destroy', $organisation));

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Organisation supprimée avec succès.']);
        $this->assertDatabaseMissing('organisations', ['id' => $organisation->id]);
    }
}
