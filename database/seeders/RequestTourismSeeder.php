<?php

namespace Database\Seeders;

use App\Models\RequestTourism;
use App\Models\User;
use App\Models\Village;
use Database\Seeders\Support\SeedImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RequestTourismSeeder extends Seeder
{
    /**
     * Seed demo tourism requests submitted by regular users.
     */
    public function run(): void
    {
        $villages = Village::all()->keyBy('slug');

        if ($villages->isEmpty()) {
            $this->call(VillageSeeder::class);
            $villages = Village::all()->keyBy('slug');
        }

        $requesters = User::where('isAdmin', false)->orderBy('id')->get();

        if ($requesters->isEmpty()) {
            $requesters = User::factory()->count(5)->create();
        }

        $requests = [
            ['Curug Cimandala', 'Tambah', 'Purasari'],
            ['Telaga Biru Puraseda', 'Tambah', 'Puraseda'],
            ['Bukit Bintang Leuwiliang', 'Tambah', 'Leuwiliang'],
            ['Kebun Jeruk Karyasari', 'Tambah', 'Karyasari'],
            ['Taman Anggrek Karehkel', 'Tambah', 'Karehkel'],
            ['Saung Kopi Pabangbon', 'Tambah', 'Pabangbon'],
            ['Air Terjun Cihideung', 'Tambah', 'Cibeber-II'],
            ['Bukit Camping Karacak', 'Tambah', 'Karacak'],
            ['Kolam Pancing Cibeber', 'Tambah', 'Cibeber-I'],
            ['Kebun Durian Purasari', 'Tambah', 'Purasari'],
            ['Taman Bambu Barengkok', 'Tambah', 'Barengkok'],
            ['Agrowisata Melon Leuwimekar', 'Tambah', 'Leuwimekar'],
            ['Curug Cianten', 'Ubah', 'Cibeber-I'],
            ['Telaga Warna Leuwiliang', 'Ubah', 'Leuwiliang'],
            ['Bukit Cinta Pabangbon', 'Ubah', 'Pabangbon'],
            ['Danau Situ Leuwimekar', 'Ubah', 'Leuwimekar'],
            ['Pemandian Air Jernih Karyasari', 'Ubah', 'Karyasari'],
            ['Hutan Pinus Leuwiliang', 'Ubah', 'Leuwiliang'],
            ['Desa Wisata Puraseda', 'Ubah', 'Puraseda'],
            ['Bukit Panorama Purasari', 'Ubah', 'Purasari'],
        ];

        $openingDays = ['Setiap Hari', 'Senin - Minggu', 'Selasa - Minggu', 'Rabu - Minggu', 'Senin - Jumat'];
        $openingHours = ['07.00 - 16.00 WIB', '08.00 - 17.00 WIB', '08.00 - 18.00 WIB', '09.00 - 17.00 WIB'];
        $fees = ['5.000', '10.000', '15.000', '20.000', '25.000'];
        $facilities = [
            'Parkir, Toilet, Mushola',
            'Parkir, Toilet, Mushola, Gazebo',
            'Parkir, Toilet, Mushola, Gazebo, Warung',
            'Parkir, Gazebo, Spot Foto, Warung',
            'Toilet, Mushola, Area Camping, Air Bersih',
        ];

        $tambahDescriptions = [
            'Mohon menambahkan data wisata :name di Desa :village. Lokasi ini memiliki pemandangan alam yang menarik dan ramai dikunjungi warga sekitar.',
            'Kami mengusulkan :name masuk dalam daftar wisata Desa :village karena potensi alam dan fasilitasnya sudah memadai.',
            'Mohon menambahkan :name sebagai destinasi wisata baru di Desa :village agar lebih dikenal oleh pengunjung.',
        ];

        $ubahDescriptions = [
            'Mohon memperbarui data :name karena jam operasional dan fasilitas di lokasi sudah berubah sejak kunjungan terakhir.',
            'Informasi :name di Desa :village perlu diperbarui, terutama biaya masuk dan fasilitas yang tersedia saat ini.',
            'Mohon mengubah data :name agar sesuai dengan kondisi terbaru di lapangan, termasuk hari buka dan fasilitas.',
        ];

        foreach ($requests as $index => [$name, $type, $villageSlug]) {
            $village = $villages->get($villageSlug) ?? $villages->first();
            $user = $requesters[$index % $requesters->count()];
            $slug = Str::slug($name);

            $templates = $type === 'Tambah' ? $tambahDescriptions : $ubahDescriptions;
            $description = strtr($templates[$index % count($templates)], [
                ':name' => $name,
                ':village' => $village->name,
            ]);

            $image = SeedImage::create(
                "req-tourism-img/request-{$index}-{$slug}.svg",
                $name,
                'Permintaan '.$type.' · Desa '.$village->name,
                $index + 2,
            );

            RequestTourism::updateOrCreate(
                ['name' => $name],
                [
                    'village_id' => $village->id,
                    'user_id' => $user->id,
                    'image' => $image,
                    'daysOpen' => $openingDays[$index % count($openingDays)],
                    'hoursOpen' => $openingHours[$index % count($openingHours)],
                    'fee' => $fees[$index % count($fees)],
                    'facility' => $facilities[$index % count($facilities)],
                    'type' => $type,
                    'desc' => $description,
                ],
            );
        }
    }
}
