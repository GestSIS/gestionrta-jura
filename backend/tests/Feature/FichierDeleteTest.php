<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\Fichier;
use Illuminate\Http\UploadedFile;

class FichierDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_delete_fichier_removes_record_and_file(): void
    {
        $user = User::factory()->create(['admin' => true]);
        $this->actingAs($user);

        $file = UploadedFile::fake()->create('delete.pdf', 100, 'application/pdf');
        $response = $this->postJson(route('fichiers.store'), [
            'fichier' => $file,
            'organisation_id' => '',
        ]);
        $fichierId = $response->json('fichier.id');
        $fichier = Fichier::find($fichierId);

        $this->assertNotNull($fichier);
        $this->assertTrue(Storage::exists($fichier->uri));

        $deleteResponse = $this->deleteJson(route('fichiers.destroy', $fichier));
        $deleteResponse->assertStatus(200);
        $deleteResponse->assertJson(['message' => 'Fichier supprimé avec succès.']);

        $this->assertNull(Fichier::find($fichierId));
        $this->assertFalse(Storage::exists($fichier->uri));
    }
}
