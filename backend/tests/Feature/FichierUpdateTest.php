<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use App\Models\Fichier;
use App\Models\User;

class FichierUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_fichier_changes_uri_and_keeps_nom(): void
    {
        $user = User::factory()->create(['admin' => true]);
        $this->actingAs($user);

        $fichier = Fichier::factory()->create([
            'nom' => 'original.pdf',
            'uri' => 'fichiers/sans_organisation/original.pdf',
            'organisation_id' => null,
            'type' => '',
        ]);

        $newFile = UploadedFile::fake()->create('nouveau.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.update', $fichier), [
            'fichier' => $newFile,
            'organisation_id' => null,
        ]);

        $response->assertStatus(200);
        $fichier->refresh();
        $this->assertEquals('nouveau.pdf', $fichier->nom);
        $this->assertStringContainsString('nouveau', $fichier->uri);
    }

    public function test_update_fichier_without_file_returns_error(): void
    {
        $user = User::factory()->create(['admin' => true]);
        $this->actingAs($user);

        $fichier = Fichier::factory()->create([
            'nom' => 'original.pdf',
            'uri' => 'fichiers/sans_organisation/original.pdf',
            'organisation_id' => null,
            'type' => ''
        ]);

        $response = $this->postJson(route('fichiers.update', $fichier), [
            // pas de fichier
        ]);

        $response->assertStatus(422);
        $response->assertJson(['message' => 'The fichier field is required.']);
    }
}
