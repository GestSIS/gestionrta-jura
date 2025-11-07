<?php

namespace Tests\Feature;

use App\Models\Organisation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTokenControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_user_can_list_their_tokens()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token');

        $this->actingAs($user);
        $response = $this->getJson(route('tokens.index'));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'last_used_at', 'created_at', 'updated_at']
                ]
            ])
            ->assertJsonFragment(['name' => 'test-token']);
    }

    /** @test */
    public function test_user_can_create_a_token()
    {
        $user = User::factory()->create();
        $organisation = Organisation::factory()->create();
        $user->organisation_id = $organisation->id;
        $user->save();

        $this->actingAs($user);
        $response = $this->postJson(route('tokens.store'), [
            'name' => 'my-api-token',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => ['token', 'id', 'name', 'created_at']
            ])
            ->assertJsonFragment(['name' => 'my-api-token']);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'my-api-token',
        ]);
    }

    /** @test */
    public function test_user_can_create_token_with_organisation()
    {
        $user = User::factory()->create();
        $organisation = Organisation::factory()->create();
        $user->organisation_id = $organisation->id;
        $user->save();

        $this->actingAs($user);
        $response = $this->postJson(route('tokens.store'), [
            'name' => 'org-token',
            'organisation_id' => $organisation->id,
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'org-token',
                'organisation_id' => $organisation->id
            ]);
    }

    /** @test */
    public function test_token_creation_requires_name()
    {
        $user = User::factory()->create();
        $organisation = Organisation::factory()->create();
        $user->organisation_id = $organisation->id;
        $user->save();

        $this->actingAs($user);
        $response = $this->postJson(route('tokens.store'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('name');
    }

    /** @test */
    public function test_user_can_view_specific_token()
    {
        $user = User::factory()->create();
        $token = $user->createToken('view-token');

        $this->actingAs($user);
        $response = $this->getJson(route('tokens.show', $token->accessToken->id));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => ['id', 'name', 'last_used_at', 'created_at', 'updated_at']
            ])
            ->assertJsonFragment(['name' => 'view-token']);
    }

    /** @test */
    public function test_user_cannot_view_another_users_token()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $otherToken = $otherUser->createToken('other-token');

        $this->actingAs($user);
        $response = $this->getJson(route('tokens.show', $otherToken->accessToken->id));

        $response->assertStatus(404);
    }

    /** @test */
    public function test_user_can_delete_their_token()
    {
        $user = User::factory()->create();
        $token = $user->createToken('delete-me');

        $this->actingAs($user);
        $response = $this->deleteJson(route('tokens.destroy', $token->accessToken->id));

        $response->assertStatus(200)
            ->assertJson(['data' => 'ok']);

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $token->accessToken->id,
        ]);
    }

    /** @test */
    public function test_user_cannot_delete_another_users_token()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $otherToken = $otherUser->createToken('protected-token');

        $this->actingAs($user);
        $response = $this->deleteJson(route('tokens.destroy', $otherToken->accessToken->id));

        $response->assertStatus(404);
        $this->assertDatabaseHas('personal_access_tokens', [
            'id' => $otherToken->accessToken->id,
        ]);
    }

    /** @test */
    public function test_created_token_is_returned_only_once()
    {
        $user = User::factory()->create();
        $organisation = Organisation::factory()->create();
        $user->organisation_id = $organisation->id;
        $user->save();

        $this->actingAs($user);
        $response = $this->postJson(route('tokens.store'), [
            'name' => 'one-time-token',
        ]);

        $response->assertStatus(200);
        $token = $response->json('data.token');
        $tokenId = $response->json('data.id');

        // Attempting to view the token should not show the plaintext token
        $viewResponse = $this->getJson(route('tokens.show', $tokenId));
        $viewResponse->assertStatus(200)
            ->assertJsonMissing(['token' => $token]);
    }

    /** @test */
    public function test_token_without_organisation_has_null_organisation_id()
    {
        // Admin peut créer un token sans organisation
        $user = User::factory()->create(['admin' => true, 'organisation_id' => null]);

        $this->actingAs($user);
        $response = $this->postJson(route('tokens.store'), [
            'name' => 'no-org-token',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'no-org-token',
                'organisation_id' => null
            ]);
    }

    /** @test */
    public function test_token_with_organisation_has_correct_abilities()
    {
        $organisation = Organisation::factory()->create();
        // User avec organisation - on spécifie explicitement l'organisation dans la requête
        $user = User::factory()->create(['organisation_id' => $organisation->id]);

        $this->actingAs($user);
        $response = $this->postJson(route('tokens.store'), [
            'name' => 'org-token',
            'organisation_id' => $organisation->id, // Spécifié explicitement
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['organisation_id' => $organisation->id]);

        // Vérifier que le token a l'ability 'organisation:{id}'
        $tokenId = $response->json('data.id');
        $token = \Laravel\Sanctum\PersonalAccessToken::find($tokenId);
        $this->assertContains("organisation:{$organisation->id}", $token->abilities);
    }

    /** @test */
    public function test_token_with_invalid_organisation_fails()
    {
        // Admin peut essayer de spécifier une organisation invalide
        $user = User::factory()->create(['admin' => true]);

        $this->actingAs($user);
        $response = $this->postJson(route('tokens.store'), [
            'name' => 'invalid-org-token',
            'organisation_id' => 99999, // ID qui n'existe pas
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('organisation_id');
    }

    /** @test */
    public function test_admin_can_create_token_with_any_organisation()
    {
        $admin = User::factory()->create(['admin' => true, 'organisation_id' => null]);
        $organisation1 = Organisation::factory()->create();
        $organisation2 = Organisation::factory()->create();

        $this->actingAs($admin);

        // Admin peut créer un token pour l'organisation 1
        $response1 = $this->postJson(route('tokens.store'), [
            'name' => 'admin-token-org1',
            'organisation_id' => $organisation1->id,
        ]);
        $response1->assertStatus(200)
            ->assertJsonFragment(['organisation_id' => $organisation1->id]);

        // Admin peut créer un token pour l'organisation 2
        $response2 = $this->postJson(route('tokens.store'), [
            'name' => 'admin-token-org2',
            'organisation_id' => $organisation2->id,
        ]);
        $response2->assertStatus(200)
            ->assertJsonFragment(['organisation_id' => $organisation2->id]);

        // Admin peut créer un token sans organisation
        $response3 = $this->postJson(route('tokens.store'), [
            'name' => 'admin-token-no-org',
        ]);
        $response3->assertStatus(200)
            ->assertJsonFragment(['organisation_id' => null]);
    }

    /** @test */
    public function test_user_with_organisation_can_create_token()
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);

        $this->actingAs($user);
        $response = $this->postJson(route('tokens.store'), [
            'name' => 'user-org-token',
            'organisation_id' => $organisation->id,
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['organisation_id' => $organisation->id]);

        // Vérifier que le token a l'ability organisation
        $tokenId = $response->json('data.id');
        $token = \Laravel\Sanctum\PersonalAccessToken::find($tokenId);
        $this->assertContains("organisation:{$organisation->id}", $token->abilities);
    }
}

