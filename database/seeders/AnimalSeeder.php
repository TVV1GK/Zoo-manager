<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Enclosure;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnimalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $enclosures = Enclosure::all();
        $predators = [];
        $herbivores = [];
        foreach ($enclosures as $enclosure) {
            $numberOfAnimals = fake()->numberBetween(0, $enclosure->limit);
            $is_predator = fake()->boolean(50);

            for ($i = 0; $i < $numberOfAnimals; $i++) {
                do {
                    $species = fake()->word();
                } while (($is_predator && AnimalSeeder::contains($herbivores, $species)) ||
                         (!$is_predator && AnimalSeeder::contains($predators, $species)));
                if ($is_predator) {
                    $predators[] = $species;
                } else {
                    $herbivores[] = $species;
                }
                Animal::factory()->for($enclosure)->create([
                    'species' => $species,
                    'is_predator' => $is_predator,
                ]);
            }
        }
    }

    private function contains($collection, $value)
    {
        foreach ($collection as $item) {
            if ($item == $value) {
                return true;
            }
        }
        return false;
    }
}
