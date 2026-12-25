<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Seed demo administrators and regular users.
     */
    public function run(): void
    {
        $admins = [
            [
                'username' => 'adminsiwida',
                'name' => 'Admin Siwida',
                'phoneNumber' => '081234567890',
                'password' => 'admin2022',
            ],
            [
                'username' => 'operator_desa',
                'name' => 'Operator Desa',
                'phoneNumber' => '081298765432',
                'password' => 'admin2022',
            ],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['username' => $admin['username']],
                [
                    'name' => $admin['name'],
                    'phoneNumber' => $admin['phoneNumber'],
                    'password' => Hash::make($admin['password']),
                    'isAdmin' => true,
                    'remember_token' => Str::random(10),
                ],
            );
        }

        $regularUsers = [
            ['budi_santoso', 'Budi Santoso'],
            ['siti_rahmawati', 'Siti Rahmawati'],
            ['andi_pratama', 'Andi Pratama'],
            ['dewi_lestari', 'Dewi Lestari'],
            ['rizky_hidayat', 'Rizky Hidayat'],
            ['nur_aulia', 'Nur Aulia'],
            ['fajar_nugraha', 'Fajar Nugraha'],
            ['putri_maharani', 'Putri Maharani'],
            ['agus_setiawan', 'Agus Setiawan'],
            ['intan_permata', 'Intan Permata'],
        ];

        foreach ($regularUsers as [$username, $name]) {
            User::updateOrCreate(
                ['username' => $username],
                [
                    'name' => $name,
                    'phoneNumber' => $this->uniquePhoneNumber(),
                    'password' => Hash::make('password'),
                    'isAdmin' => false,
                    'remember_token' => Str::random(10),
                ],
            );
        }
    }

    /**
     * Generate a unique Indonesian mobile phone number.
     */
    private function uniquePhoneNumber(): string
    {
        do {
            $phoneNumber = '08'.fake()->numberBetween(1000000000, 9999999999);
        } while (User::where('phoneNumber', $phoneNumber)->exists());

        return $phoneNumber;
    }
}
