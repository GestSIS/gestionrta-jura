<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sapeur>
 */
class SapeurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'demande_id' => \App\Models\Demande::factory(),
            'uuid' => $this->faker->uuid(),
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'email' => $this->faker->unique()->safeEmail(),
            'fonction' => $this->faker->jobTitle(),
            'adresse' => $this->faker->address(),
            'localite' => $this->faker->city(),
            'date_naissance' => $this->faker->date(),
            'traite' => false,
        ];
    }
}
