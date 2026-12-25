<?php

namespace Database\Seeders;

use App\Models\Tourism;
use App\Models\Village;
use Database\Seeders\Support\SeedImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TourismSeeder extends Seeder
{
    /**
     * Seed demo tourism destinations across all villages.
     */
    public function run(): void
    {
        $villages = Village::all()->keyBy('slug');

        if ($villages->isEmpty()) {
            $this->call(VillageSeeder::class);
            $villages = Village::all()->keyBy('slug');
        }

        $centers = [
            'Barengkok' => [-6.6143, 106.6221],
            'Cibeber-I' => [-6.6012, 106.6410],
            'Cibeber-II' => [-6.5900, 106.6350],
            'Karacak' => [-6.6250, 106.6100],
            'Karehkel' => [-6.6350, 106.6650],
            'Karyasari' => [-6.6200, 106.6700],
            'Leuwiliang' => [-6.6305, 106.6300],
            'Leuwimekar' => [-6.6450, 106.6400],
            'Pabangbon' => [-6.6550, 106.6150],
            'Purasari' => [-6.6650, 106.6550],
            'Puraseda' => [-6.6750, 106.6300],
        ];

        $destinations = [
            ['Curug Cianten', 'Cibeber-I'],
            ['Curug Ngumpet', 'Cibeber-II'],
            ['Curug Halimun', 'Purasari'],
            ['Curug Cikaracak', 'Karacak'],
            ['Curug Cibaliung', 'Karehkel'],
            ['Telaga Warna Leuwiliang', 'Leuwiliang'],
            ['Situ Cibeber', 'Cibeber-I'],
            ['Danau Situ Leuwimekar', 'Leuwimekar'],
            ['Bukit Cinta Pabangbon', 'Pabangbon'],
            ['Bukit Panorama Purasari', 'Purasari'],
            ['Bukit Hijau Barengkok', 'Barengkok'],
            ['Puncak Bukit Karacak', 'Karacak'],
            ['Hutan Pinus Leuwiliang', 'Leuwiliang'],
            ['Desa Wisata Puraseda', 'Puraseda'],
            ['Kampung Wisata Pabangbon', 'Pabangbon'],
            ['Pemandian Air Jernih Karyasari', 'Karyasari'],
            ['Kolam Renang Tirta Kencana', 'Leuwiliang'],
            ['Arung Jeram Sungai Cianten', 'Cibeber-II'],
            ['Wisata Edukasi Kebun Teh Leuwimekar', 'Leuwimekar'],
            ['Wisata Petik Buah Karyasari', 'Karyasari'],
            ['Saung Budaya Barengkok', 'Barengkok'],
            ['Taman Kupu-Kupu Puraseda', 'Puraseda'],
            ['Agro Wisata Leuwimekar', 'Leuwimekar'],
            ['Taman Bermain Ceria Leuwiliang', 'Leuwiliang'],
            ['Camping Ground Karehkel', 'Karehkel'],
            ['Goa Bumi Pabangbon', 'Pabangbon'],
            ['Tracking Hutan Purasari', 'Purasari'],
            ['Pemandian Cibeber Asri', 'Cibeber-I'],
            ['Kebun Stroberi Cibeber', 'Cibeber-II'],
            ['Taman Bunga Karyasari', 'Karyasari'],
        ];

        $openingDays = ['Setiap Hari', 'Senin - Minggu', 'Selasa - Minggu', 'Rabu - Minggu', 'Senin - Jumat'];
        $openingHours = ['07.00 - 16.00 WIB', '08.00 - 17.00 WIB', '08.00 - 18.00 WIB', '09.00 - 17.00 WIB', '06.00 - 18.00 WIB'];
        $fees = ['5.000', '10.000', '15.000', '20.000', '25.000', '35.000', '50.000'];
        $facilities = [
            'Parkir, Toilet, Mushola',
            'Parkir, Toilet, Mushola, Gazebo',
            'Parkir, Toilet, Mushola, Gazebo, Warung',
            'Parkir, Gazebo, Spot Foto, Warung',
            'Toilet, Mushola, Area Camping, Air Bersih',
            'Parkir, Toilet, Mushola, Kolam Renang, Kantin',
        ];

        foreach ($destinations as $index => [$name, $villageSlug]) {
            $village = $villages->get($villageSlug) ?? $villages->first();
            $center = $centers[$villageSlug] ?? [-6.6305, 106.6300];
            $slug = Str::slug($name);

            $image = SeedImage::create(
                "tourism-images/{$slug}.svg",
                $name,
                'Desa '.$village->name,
                $index,
            );

            Tourism::updateOrCreate(
                ['slug' => $slug],
                [
                    'village_id' => $village->id,
                    'name' => $name,
                    'image' => $image,
                    'daysOpen' => $openingDays[$index % count($openingDays)],
                    'hoursOpen' => $openingHours[$index % count($openingHours)],
                    'fee' => $fees[$index % count($fees)],
                    'facility' => $facilities[$index % count($facilities)],
                    'lat' => round($center[0] + fake()->randomFloat(4, -0.006, 0.006), 6),
                    'lng' => round($center[1] + fake()->randomFloat(4, -0.006, 0.006), 6),
                ],
            );
        }
    }
}
