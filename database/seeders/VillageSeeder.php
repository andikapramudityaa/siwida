<?php

namespace Database\Seeders;

use App\Models\Village;
use Illuminate\Database\Seeder;

class VillageSeeder extends Seeder
{
    /**
     * Seed the application's villages.
     */
    public function run(): void
    {
        $villages = [
            ['name' => 'Barengkok', 'slug' => 'Barengkok'],
            ['name' => 'Cibeber I', 'slug' => 'Cibeber-I'],
            ['name' => 'Cibeber II', 'slug' => 'Cibeber-II'],
            ['name' => 'Karacak', 'slug' => 'Karacak'],
            ['name' => 'Karehkel', 'slug' => 'Karehkel'],
            ['name' => 'Karyasari', 'slug' => 'Karyasari'],
            ['name' => 'Leuwiliang', 'slug' => 'Leuwiliang'],
            ['name' => 'Leuwimekar', 'slug' => 'Leuwimekar'],
            ['name' => 'Pabangbon', 'slug' => 'Pabangbon'],
            ['name' => 'Purasari', 'slug' => 'Purasari'],
            ['name' => 'Puraseda', 'slug' => 'Puraseda'],
        ];

        foreach ($villages as $village) {
            Village::updateOrCreate(
                ['slug' => $village['slug']],
                $village,
            );
        }
    }
}
