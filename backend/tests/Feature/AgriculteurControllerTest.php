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

it('reorders agriculteur even when tri values have gaps', function () {
    $agriculteurs = collect([1, 2, 3, 5, 6])->map(
        (fn ($tri) => Agriculteur::create([
            'organisation_id' => $this->organisation->id,
            'communes' => 'TestCommune',
            'agriculteur' => "Agriculteur {$tri}",
            'reference' => false,
            'traite' => false,
            'tri' => $tri,
        ])),
    );

    // Scénario production : la ligne tri=5 n'est pas la dernière affichée,
    // le frontend envoie tri+1=6 alors que la commune ne compte que 5 lignes
    $deplace = $agriculteurs->firstWhere('tri', 5);
    $response = $this->putJson(route('agriculteurs.tri', $deplace), ['tri' => 6]);

    $response->assertSuccessful();
    expect($deplace->fresh()->tri)->toBe(5);

    $tris = Agriculteur::where('communes', 'TestCommune')->orderBy('tri')->pluck('tri');
    expect($tris->all())->toBe([1, 2, 3, 4, 5]);
});

it('renumbers the commune after deleting an agriculteur', function () {
    $agriculteurs = collect([1, 2, 3])->map(
        (fn ($tri) => Agriculteur::create([
            'organisation_id' => $this->organisation->id,
            'communes' => 'TestCommune',
            'agriculteur' => "Agriculteur {$tri}",
            'reference' => false,
            'traite' => false,
            'tri' => $tri,
        ])),
    );

    $response = $this->deleteJson(route('agriculteurs.destroy', $agriculteurs[1]));

    $response->assertNoContent();
    $tris = Agriculteur::where('communes', 'TestCommune')->orderBy('tri')->pluck('tri');
    expect($tris->all())->toBe([1, 2]);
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

function creerListe(int $organisationId, string $communes, array $tris, bool $reference = false)
{
    return collect($tris)->map(fn ($tri) => Agriculteur::create([
        'organisation_id' => $organisationId,
        'communes' => $communes,
        'agriculteur' => "{$communes} {$tri}",
        'reference' => $reference,
        'traite' => false,
        'tri' => $tri,
    ]));
}

it('renames a liste while preserving the order of its agriculteurs', function () {
    // Les tri sont volontairement créés dans le désordre (id ≠ ordre)
    creerListe($this->organisation->id, 'ANCIENNE', [3, 1, 2]);

    $response = $this->putJson(route('agriculteurs.listes.renommer'), [
        'communes' => 'ANCIENNE',
        'nouvelles_communes' => 'NOUVELLE',
    ]);

    $response->assertSuccessful();
    expect(Agriculteur::where('communes', 'ANCIENNE')->count())->toBe(0);
    $liste = Agriculteur::where('communes', 'NOUVELLE')->orderBy('tri')->get();
    expect($liste->pluck('agriculteur')->all())->toBe(['ANCIENNE 1', 'ANCIENNE 2', 'ANCIENNE 3']);
    expect($liste->pluck('tri')->all())->toBe([1, 2, 3]);
});

it('appends a renamed liste after an existing liste of the same name, keeping its order', function () {
    creerListe($this->organisation->id, 'CIBLE', [1, 2]);
    creerListe($this->organisation->id, 'ANCIENNE', [2, 1]);

    $this->putJson(route('agriculteurs.listes.renommer'), [
        'communes' => 'ANCIENNE',
        'nouvelles_communes' => 'CIBLE',
    ])->assertSuccessful();

    $liste = Agriculteur::where('communes', 'CIBLE')->orderBy('tri')->get();
    expect($liste->pluck('agriculteur')->all())->toBe(['CIBLE 1', 'CIBLE 2', 'ANCIENNE 1', 'ANCIENNE 2']);
    expect($liste->pluck('tri')->all())->toBe([1, 2, 3, 4]);
});

it('only renames the liste of the current organisation and ignores references', function () {
    $autre = Organisation::factory()->create(['nom' => 'SIS Autre', 'type' => 'SIS']);
    creerListe($autre->id, 'ANCIENNE', [1]);
    creerListe($this->organisation->id, 'ANCIENNE', [1], reference: true);
    creerListe($this->organisation->id, 'ANCIENNE', [1]);

    $this->putJson(route('agriculteurs.listes.renommer'), [
        'communes' => 'ANCIENNE',
        'nouvelles_communes' => 'NOUVELLE',
    ])->assertSuccessful();

    expect(Agriculteur::where('communes', 'NOUVELLE')->count())->toBe(1);
    expect(Agriculteur::where('communes', 'ANCIENNE')->count())->toBe(2);
});

it('rejects renaming a liste without a new name', function () {
    $this->putJson(route('agriculteurs.listes.renommer'), ['communes' => 'ANCIENNE'])
        ->assertStatus(422)
        ->assertJsonValidationErrors('nouvelles_communes');
});
