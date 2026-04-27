<?php

declare(strict_types=1);

use App\Models\Agriculteur;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->organisation = Organisation::factory()->create(['nom' => 'SIS Test', 'type' => 'SIS']);
    $this->user = User::factory()->create(['admin' => false, 'organisation_id' => $this->organisation->id]);
    $this->actingAs($this->user);
});

it('reorders agriculteur with valid tri', function () {
    $agriculteur1 = Agriculteur::create([
        'organisation_id' => $this->organisation->id,
        'communes' => 'TestCommune',
        'agriculteur' => 'Dupont',
        'reference' => false,
        'traite' => false,
        'tri' => 1,
    ]);
    $agriculteur2 = Agriculteur::create([
        'organisation_id' => $this->organisation->id,
        'communes' => 'TestCommune',
        'agriculteur' => 'Martin',
        'reference' => false,
        'traite' => false,
        'tri' => 2,
    ]);

    $response = $this->putJson(route('agriculteurs.tri', $agriculteur1), ['tri' => 2]);

    $response->assertStatus(200);
    expect($agriculteur2->fresh()->tri)->toBe(1);
    expect($agriculteur1->fresh()->tri)->toBe(2);
});

it('rejects tri less than 1 with validation error', function () {
    $agriculteur = Agriculteur::create([
        'organisation_id' => $this->organisation->id,
        'communes' => 'TestCommune',
        'agriculteur' => 'Dupont',
        'reference' => false,
        'traite' => false,
        'tri' => 1,
    ]);

    $response = $this->putJson(route('agriculteurs.tri', $agriculteur), ['tri' => 0]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors('tri');
});

it('rejects non-integer tri with validation error', function () {
    $agriculteur = Agriculteur::create([
        'organisation_id' => $this->organisation->id,
        'communes' => 'TestCommune',
        'agriculteur' => 'Dupont',
        'reference' => false,
        'traite' => false,
        'tri' => 1,
    ]);

    $response = $this->putJson(route('agriculteurs.tri', $agriculteur), ['tri' => 'not-a-number']);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors('tri');
});

it('rejects missing tri with validation error', function () {
    $agriculteur = Agriculteur::create([
        'organisation_id' => $this->organisation->id,
        'communes' => 'TestCommune',
        'agriculteur' => 'Dupont',
        'reference' => false,
        'traite' => false,
        'tri' => 1,
    ]);

    $response = $this->putJson(route('agriculteurs.tri', $agriculteur), []);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors('tri');
});

it('denies access when user has no organisation on index route', function () {
    $orphan = User::factory()->create(['admin' => false, 'organisation_id' => null]);
    $this->actingAs($orphan);

    $response = $this->getJson('/api/v2/agriculteurs');

    $response->assertStatus(403);
});

it('allows admin with no organisation to access index route', function () {
    $admin = User::factory()->create(['admin' => true, 'organisation_id' => null]);
    $this->actingAs($admin);

    $response = $this->getJson('/api/v2/agriculteurs');

    $response->assertStatus(200);
});
