<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;
use App\Models\User;
use App\Models\Organisation;
use App\Notifications\WelcomeMessage;

/**
 * Tests pour le UserController
 * 
 * Teste l'ensemble des opérations CRUD sur les utilisateurs :
 * - Création (store) avec génération de mot de passe et notification
 * - Lecture (index, show)
 * - Mise à jour (update)
 * - Suppression (destroy)
 */
class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['admin' => true, 'name' => 'Admin']);
        $this->actingAs($this->admin);
    }

    // Tests pour index()

    public function test_index_returns_all_users_ordered_by_name(): void
    {
        User::factory()->create(['name' => 'Charlie']);
        User::factory()->create(['name' => 'Alice']);
        User::factory()->create(['name' => 'Bob']);

        $response = $this->getJson(route('users.index'));

        $response->assertStatus(200);
        $response->assertJsonStructure(['data' => [['id', 'name', 'email', 'admin', 'organisation_id']]]);

        $users = $response->json('data');
        $this->assertEquals('Admin', $users[0]['name']);
        $this->assertEquals('Alice', $users[1]['name']);
        $this->assertEquals('Bob', $users[2]['name']);
        $this->assertEquals('Charlie', $users[3]['name']);
    }

    public function test_index_returns_empty_array_when_no_users(): void
    {
        User::query()->delete(); // Supprimer tous les users y compris l'admin de test

        $response = $this->getJson(route('users.index'));

        $response->assertStatus(200);
        $response->assertJson(['data' => []]);
    }

    public function test_index_requires_authentication(): void
    {
        $this->app['auth']->forgetGuards();

        $response = $this->getJson(route('users.index'));

        $response->assertStatus(401);
    }

    // Tests pour store()

    public function test_store_creates_user_with_valid_data(): void
    {
        Notification::fake();

        $organisation = Organisation::factory()->create();
        $userData = [
            'name' => 'John',
            'lastname' => 'Doe',
            'fonction' => 'Manager',
            'email' => 'john.doe@example.com',
            'admin' => false,
            'organisation_id' => $organisation->id,
        ];

        $response = $this->postJson(route('users.store'), $userData);

        $response->assertStatus(200);
        $response->assertJsonStructure(['data' => ['id', 'name', 'email', 'admin', 'organisation_id']]);

        $this->assertDatabaseHas('users', [
            'name' => 'John',
            'lastname' => 'Doe',
            'fonction' => 'Manager',
            'email' => 'john.doe@example.com',
            'admin' => false,
            'organisation_id' => $organisation->id,
        ]);

        $user = User::where('email', 'john.doe@example.com')->first();
        $this->assertNotNull($user->password);

        Notification::assertSentTo($user, WelcomeMessage::class);
    }

    public function test_store_creates_admin_user(): void
    {
        Notification::fake();

        $userData = [
            'name' => 'Admin',
            'lastname' => 'User',
            'fonction' => 'Administrator',
            'email' => 'admin@example.com',
            'admin' => true,
            'organisation_id' => null,
        ];

        $response = $this->postJson(route('users.store'), $userData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('users', [
            'name' => 'Admin',
            'lastname' => 'User',
            'fonction' => 'Administrator',
            'email' => 'admin@example.com',
            'admin' => true,
            'organisation_id' => null,
        ]);
    }

    public function test_store_creates_user_without_organisation(): void
    {
        Notification::fake();

        $userData = [
            'name' => 'No Org User',
            'lastname' => 'Solo',
            'fonction' => 'Freelancer',
            'email' => 'noorg@example.com',
            'admin' => false,
            'organisation_id' => null,
        ];

        $response = $this->postJson(route('users.store'), $userData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('users', [
            'name' => 'No Org User',
            'lastname' => 'Solo',
            'fonction' => 'Freelancer',
            'email' => 'noorg@example.com',
            'organisation_id' => null,
        ]);
    }

    public function test_store_generates_random_password(): void
    {
        Notification::fake();

        $userData = [
            'name' => 'Test User',
            'lastname' => 'Userlast',
            'fonction' => 'Tester',
            'email' => 'test@example.com',
            'admin' => false,
            'organisation_id' => null,
        ];

        $response = $this->postJson(route('users.store'), $userData);

        $response->assertStatus(200);

        $user = User::where('email', 'test@example.com')->first();
        $this->assertNotNull($user->password);
        $this->assertNotEmpty($user->password);
    }

    public function test_store_requires_email(): void
    {
        $userData = [
            'name' => 'Test User',
            'lastname' => 'Userlast',
            'fonction' => 'Tester',
            'admin' => false,
        ];

        $response = $this->postJson(route('users.store'), $userData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('email');
    }

    public function test_store_requires_valid_email(): void
    {
        $userData = [
            'name' => 'Test User',
            'lastname' => 'Userlast',
            'fonction' => 'Tester',
            'email' => 'invalid-email',
            'admin' => false,
        ];

        $response = $this->postJson(route('users.store'), $userData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('email');
    }

    public function test_store_requires_admin_field(): void
    {
        $userData = [
            'name' => 'Test User',
            'lastname' => 'Userlast',
            'fonction' => 'Tester',
            'email' => 'test@example.com',
        ];

        $response = $this->postJson(route('users.store'), $userData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('admin');
    }

    public function test_store_requires_name_min_2_chars(): void
    {
        $userData = [
            'name' => 'A',
            'lastname' => 'Userlast',
            'fonction' => 'Tester',
            'email' => 'test@example.com',
            'admin' => false,
        ];

        $response = $this->postJson(route('users.store'), $userData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('name');
    }

    public function test_store_sends_welcome_notification(): void
    {
        Notification::fake();

        $userData = [
            'name' => 'Test User',
            'lastname' => 'Userlast',
            'fonction' => 'Tester',
            'email' => 'test@example.com',
            'admin' => false,
            'organisation_id' => null,
        ];

        $this->postJson(route('users.store'), $userData);

        $user = User::where('email', 'test@example.com')->first();

        Notification::assertSentTo($user, WelcomeMessage::class);
        Notification::assertCount(1);
    }

    // Tests pour update()

    public function test_update_modifies_user_data(): void
    {
        $user = User::factory()->create([
            'name' => 'Original Name',
            'lastname' => 'Original Lastname',
            'fonction' => 'Original Fonction',
            'email' => 'original@example.com',
            'admin' => false,
        ]);

        $organisation = Organisation::factory()->create();
        $updateData = [
            'name' => 'Updated Name',
            'lastname' => 'Updated Lastname',
            'fonction' => 'Updated Fonction',
            'email' => 'updated@example.com',
            'admin' => true,
            'organisation_id' => $organisation->id,
        ];

        $response = $this->putJson(route('users.update', $user), $updateData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'lastname' => 'Updated Lastname',
            'fonction' => 'Updated Fonction',
            'email' => 'updated@example.com',
            'admin' => true,
            'organisation_id' => $organisation->id,
        ]);
    }

    public function test_update_can_change_admin_status(): void
    {
        $user = User::factory()->create(['admin' => false]);

        $updateData = [
            'name' => $user->name,
            'lastname' => $user->lastname,
            'fonction' => $user->fonction,
            'email' => $user->email,
            'admin' => true,
            'organisation_id' => null,
        ];

        $response = $this->putJson(route('users.update', $user), $updateData);

        $response->assertStatus(200);

        $user->refresh();
        $this->assertTrue($user->admin);
    }

    public function test_update_can_change_organisation(): void
    {
        $org1 = Organisation::factory()->create();
        $org2 = Organisation::factory()->create();

        $user = User::factory()->create(['organisation_id' => $org1->id]);

        $updateData = [
            'name' => $user->name,
            'lastname' => $user->lastname,
            'fonction' => $user->fonction,
            'email' => $user->email,
            'admin' => $user->admin,
            'organisation_id' => $org2->id,
        ];

        $response = $this->putJson(route('users.update', $user), $updateData);

        $response->assertStatus(200);

        $user->refresh();
        $this->assertEquals($org2->id, $user->organisation_id);
    }

    public function test_update_can_remove_organisation(): void
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);

        $updateData = [
            'name' => $user->name,
            'lastname' => $user->lastname,
            'fonction' => $user->fonction,
            'email' => $user->email,
            'admin' => $user->admin,
            'organisation_id' => null,
        ];

        $response = $this->putJson(route('users.update', $user), $updateData);

        $response->assertStatus(200);

        $user->refresh();
        $this->assertNull($user->organisation_id);
    }

    public function test_update_requires_valid_email(): void
    {
        $user = User::factory()->create();

        $updateData = [
            'name' => $user->name,
            'lastname' => $user->lastname,
            'fonction' => $user->fonction,
            'email' => 'invalid-email',
            'admin' => $user->admin,
        ];

        $response = $this->putJson(route('users.update', $user), $updateData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('email');
    }

    public function test_update_returns_404_for_nonexistent_user(): void
    {
        $updateData = [
            'name' => 'Test',
            'lastname' => 'Userlast',
            'fonction' => 'Tester',
            'email' => 'test@example.com',
            'admin' => false,
        ];

        $response = $this->putJson(route('users.update', 99999), $updateData);

        $response->assertStatus(404);
    }

    // Tests pour destroy()

    public function test_destroy_deletes_user(): void
    {
        $user = User::factory()->create();

        $response = $this->deleteJson(route('users.destroy', $user));

        $response->assertStatus(200);
        $response->assertJson(['data' => true]);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_destroy_returns_404_for_nonexistent_user(): void
    {
        $response = $this->deleteJson(route('users.destroy', 99999));

        $response->assertStatus(404);
    }

    public function test_destroy_can_delete_user_with_organisation(): void
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create(['organisation_id' => $organisation->id]);

        $response = $this->deleteJson(route('users.destroy', $user));

        $response->assertStatus(200);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        // L'organisation ne doit pas être supprimée
        $this->assertDatabaseHas('organisations', ['id' => $organisation->id]);
    }

    // Tests d'autorisations

    public function test_non_admin_cannot_access_user_routes(): void
    {
        $nonAdmin = User::factory()->create(['admin' => false]);
        $this->actingAs($nonAdmin);

        $user = User::factory()->create();

        // index
        $response = $this->getJson(route('users.index'));
        $response->assertStatus(403);

        // store
        $response = $this->postJson(route('users.store'), [
            'name' => 'Test',
            'lastname' => 'Userlast',
            'fonction' => 'Tester',
            'email' => 'test@example.com',
            'admin' => false,
        ]);
        $response->assertStatus(403);

        // update
        $response = $this->putJson(route('users.update', $user), [
            'name' => 'Updated',
            'lastname' => 'Updated Lastname',
            'fonction' => 'Updated Fonction',
            'email' => 'updated@example.com',
            'admin' => false,
        ]);
        $response->assertStatus(403);

        // destroy
        $response = $this->deleteJson(route('users.destroy', $user));
        $response->assertStatus(403);
    }

    public function test_unauthenticated_user_cannot_access_user_routes(): void
    {
        $this->app['auth']->forgetGuards();

        $user = User::factory()->create();

        $response = $this->getJson(route('users.index'));
        $response->assertStatus(401);

        $response = $this->postJson(route('users.store'), [
            'name' => 'Test',
            'lastname' => 'Userlast',
            'fonction' => 'Tester',
            'email' => 'test@example.com',
            'admin' => false,
        ]);
        $response->assertStatus(401);

        $response = $this->putJson(route('users.update', $user), [
            'name' => 'Updated',
            'lastname' => 'Updated Lastname',
            'fonction' => 'Updated Fonction',
            'email' => 'updated@example.com',
            'admin' => false,
        ]);
        $response->assertStatus(401);

        $response = $this->deleteJson(route('users.destroy', $user));
        $response->assertStatus(401);
    }
}
