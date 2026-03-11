<?php

namespace Database\Factories;

use DateTime;
use Illuminate\Database\Eloquent\Factories\Factory;
use Storage;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Animal>
 */
class AnimalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            // 'species' => fake()->word(), // AnimalSeederben van beállítva, hogy egy ragadozó vagy növényevő faj ne lehessen a másik
            // 'is_predator' => fake()->boolean(50), // AnimalSeederben van beállítva
            'born_at' => fake()->dateTimeBetween('-5 year')->getTimestamp(),
            'deleted_at' => null,
            'imagename'=> null,
            'imagename_hash' => null,
        ];
    }
}
