<?php

namespace Database\Factories;

use App\Models\DemandeStatut;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Demande>
 */
class DemandeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organisation_id' => \App\Models\Organisation::factory(),
            'statut' => DemandeStatut::Edition->value,
            'soumise' => false,
            'message' => $this->faker->sentence(),
        ];
    }
}
