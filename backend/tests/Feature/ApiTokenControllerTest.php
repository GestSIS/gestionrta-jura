<?php

namespace Tests\Feature;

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
                    '*' => ['id', 'name', 'abilities', 'last_used_at', 'created_at', 'updated_at']
                ]
            ])
            ->assertJsonFragment(['name' => 'test-token']);
    }

    /** @test */
    public function test_user_can_create_a_token()
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $response = $this->postJson(route('tokens.store'), [
            'name' => 'my-api-token',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => ['token', 'id', 'name', 'abilities', 'created_at']
            ])
            ->assertJsonFragment(['name' => 'my-api-token']);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'my-api-token',
        ]);
    }

    /** @test */
    public function test_user_can_create_token_with_specific_abilities()
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $response = $this->postJson(route('tokens.store'), [
            'name' => 'limited-token',
            'abilities' => ['read', 'write'],
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'limited-token',
                'abilities' => ['read', 'write']
            ]);
    }

    /** @test */
    public function test_token_creation_requires_name()
    {
        $user = User::factory()->create();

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
                'data' => ['id', 'name', 'abilities', 'last_used_at', 'created_at', 'updated_at']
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
}
