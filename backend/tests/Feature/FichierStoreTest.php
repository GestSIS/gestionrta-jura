<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use App\Models\User;
use App\Models\Fichier;

class FichierStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_fichier_creates_record_and_file(): void
    {
        $user = User::factory()->create(['admin' => true]);
        $this->actingAs($user);

        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => '',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'message',
            'fichier' => [
                'id',
                'nom',
                'uri',
                'organisation_id',
                'type',
            ],
        ]);

        $fichier = Fichier::first();
        $this->assertEquals('document.pdf', $fichier->nom);
        $this->assertStringContainsString('document', $fichier->uri);
        $this->assertTrue(\Illuminate\Support\Facades\Storage::exists($fichier->uri));
    }

    public function test_store_fichier_without_file_returns_error(): void
    {
        $user = User::factory()->create(['admin' => true]);
        $this->actingAs($user);

        $response = $this->postJson(route('fichiers.store'), [
            'organisation_id' => null,
        ]);

        $response->assertStatus(422);
        $response->assertJson(['message' => 'The fichier field is required.']);
    }
}
