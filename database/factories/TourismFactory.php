<?php

namespace Database\Factories;

use App\Models\Village;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tourism>
 */
class TourismFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);
        $slug = Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999);

        return [
            'village_id' => Village::query()->inRandomOrder()->value('id') ?? Village::factory(),
            'name' => $name,
            'slug' => $slug,
            'image' => 'tourism-images/'.$slug.'.svg',
            'daysOpen' => fake()->randomElement(['Setiap Hari', 'Senin - Minggu', 'Selasa - Minggu', 'Rabu - Minggu', 'Senin - Jumat']),
            'hoursOpen' => fake()->randomElement(['07.00 - 16.00 WIB', '08.00 - 17.00 WIB', '08.00 - 18.00 WIB', '09.00 - 17.00 WIB', '06.00 - 18.00 WIB']),
            'fee' => fake()->randomElement(['5.000', '10.000', '15.000', '20.000', '25.000', '35.000']),
            'facility' => fake()->randomElement([
                'Parkir, Toilet, Mushola',
                'Parkir, Toilet, Mushola, Gazebo',
                'Parkir, Toilet, Mushola, Gazebo, Warung',
                'Parkir, Gazebo, Spot Foto, Warung',
                'Toilet, Mushola, Area Camping, Air Bersih',
            ]),
            'lat' => fake()->randomFloat(6, -6.68, -6.58),
            'lng' => fake()->randomFloat(6, 106.57, 106.68),
        ];
    }
}
