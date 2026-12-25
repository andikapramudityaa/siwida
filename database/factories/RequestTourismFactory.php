<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Village;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RequestTourism>
 */
class RequestTourismFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->words(2, true);
        $slug = Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999);

        return [
            'village_id' => Village::query()->inRandomOrder()->value('id') ?? Village::factory(),
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory(),
            'name' => $name,
            'image' => 'req-tourism-img/'.$slug.'.svg',
            'daysOpen' => fake()->randomElement(['Setiap Hari', 'Senin - Minggu', 'Selasa - Minggu', 'Rabu - Minggu']),
            'hoursOpen' => fake()->randomElement(['07.00 - 16.00 WIB', '08.00 - 17.00 WIB', '08.00 - 18.00 WIB', '09.00 - 17.00 WIB']),
            'fee' => fake()->randomElement(['5.000', '10.000', '15.000', '20.000', '25.000']),
            'facility' => fake()->randomElement([
                'Parkir, Toilet, Mushola',
                'Parkir, Toilet, Mushola, Gazebo',
                'Parkir, Gazebo, Spot Foto, Warung',
                'Toilet, Mushola, Area Camping, Air Bersih',
            ]),
            'type' => fake()->randomElement(['Tambah', 'Ubah']),
            'desc' => fake()->sentence(14),
        ];
    }
}
