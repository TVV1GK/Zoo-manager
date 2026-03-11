<?php

namespace Database\Seeders;

use App\Models\Enclosure;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnclosureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $numberOfEnclosures = fake()->numberBetween(10, 15);
        for ($i = 0; $i < $numberOfEnclosures; $i++) {
            $zookeepers = $users->random(fake()->numberBetween(1, 5));
            Enclosure::factory()->hasAttached($zookeepers)->create();
        }

        $zookeepers = $users->where('id', 1)->merge($users->where('id', 2));
        Enclosure::factory()->hasAttached($zookeepers)->create([
            'feeding_at' => new \DateTime('2000-01-01 01:00:00'),
        ]);
    }
}
