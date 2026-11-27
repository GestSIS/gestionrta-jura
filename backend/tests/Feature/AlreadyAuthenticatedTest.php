<?php

declare(strict_types=1);

use App\Models\User;

it('répond en JSON sans redirection quand un utilisateur déjà connecté appelle une route invité', function (string $uri, array $payload) {
    $this->actingAs(User::factory()->create());

    $this->postJson($uri, $payload)
        ->assertOk()
        ->assertExactJson(['message' => 'Already authenticated.'])
        ->assertHeaderMissing('Location');
})->with([
    'login' => ['/login', ['email' => 'jean@example.com', 'password' => 'secret']],
    'mot de passe oublié' => ['/forgot-password', ['email' => 'jean@example.com']],
    'réinitialisation' => ['/reset-password', ['email' => 'jean@example.com', 'token' => 'x', 'password' => 'x', 'password_confirmation' => 'x']],
]);

it('redirige vers l\'accueil quand la requête n\'attend pas de JSON', function () {
    $this->actingAs(User::factory()->create());

    $this->post('/login', ['email' => 'jean@example.com', 'password' => 'secret'])
        ->assertRedirect('/');
});
