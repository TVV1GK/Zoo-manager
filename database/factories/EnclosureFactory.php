<?php

namespace Database\Factories;

use DateTime;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Enclosure>
 */
class EnclosureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'limit' => fake()->numberBetween(1, 10),
            'feeding_at' => fake()->dateTimeBetween(new DateTime('2000-01-01 08:00:00'), new DateTime('2000-01-01 20:00:00')),
        ];
    }
}
