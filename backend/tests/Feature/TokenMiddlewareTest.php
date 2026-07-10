<?php

use App\Models\Organisation;
use App\Models\User;

it('refuse un token lié à une organisation sur une route admin', function () {
    $admin = User::factory()->create(['admin' => true, 'organisation_id' => null]);
    $organisation = Organisation::factory()->create();
    $token = $admin->createToken('sis-token', ['*', "organisation:{$organisation->id}"]);

    $this->withToken($token->plainTextToken)
        ->getJson(route('users.index'))
        ->assertForbidden();
});

it('accepte un token admin sans organisation sur une route admin', function () {
    $admin = User::factory()->create(['admin' => true, 'organisation_id' => null]);
    $token = $admin->createToken('admin-token', ['*']);

    $this->withToken($token->plainTextToken)
        ->getJson(route('users.index'))
        ->assertSuccessful();
});

it('accepte une session admin sur une route admin', function () {
    $admin = User::factory()->create(['admin' => true, 'organisation_id' => null]);

    $this->actingAs($admin)
        ->getJson(route('users.index'))
        ->assertSuccessful();
});

it('refuse la création de token via un token API, même admin', function () {
    $admin = User::factory()->create(['admin' => true, 'organisation_id' => null]);
    $token = $admin->createToken('admin-token', ['*']);

    $this->withToken($token->plainTextToken)
        ->postJson(route('tokens.store'), ['name' => 'nouveau-token'])
        ->assertForbidden();
});

it('refuse la création de token via un token lié à une organisation', function () {
    $organisation = Organisation::factory()->create();
    $user = User::factory()->create(['organisation_id' => $organisation->id]);
    $token = $user->createToken('org-token', ["organisation:{$organisation->id}"]);

    $this->withToken($token->plainTextToken)
        ->postJson(route('tokens.store'), ['name' => 'nouveau-token'])
        ->assertForbidden();
});
