<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::firstOrCreate(
            ['email' => 'admin@klinik.test'],
            [
                'name' => 'Admin Klinik',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // 2. Akun Dokter (4 anggota kelompok sesuai resources/views/public/home.blade.php)
        $doctors = [
            [
                'name' => 'Reza Adithya Wijaya', // NRP: 152025054
                'email' => 'reza.dokter@klinik.test',
                'photo' => 'images/reza.png',
            ],
            [
                'name' => 'Nurizki', // NRP: 152025035
                'email' => 'nurizki.dokter@klinik.test',
                'photo' => 'images/nurizki.png',
            ],
            [
                'name' => 'Rexa Nafis Pragata', // NRP: 152025055
                'email' => 'rexa.dokter@klinik.test',
                'photo' => 'images/rexa.png',
            ],
            [
                'name' => 'Rakan Danendra Darmawan', // NRP: 152025099
                'email' => 'rakan.dokter@klinik.test',
                'photo' => 'images/rakan.png',
            ],
        ];

        foreach ($doctors as $doc) {
            User::firstOrCreate(
                ['email' => $doc['email']],
                [
                    'name' => $doc['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'dokter',
                    'photo' => $doc['photo'],
                    'is_active' => true,
                ]
            );
        }

        // 3. Akun Pasien + Profil di tabel patients
        $patients = [
            [
                'name' => 'Rina Kartika',
                'email' => 'rina.pasien@klinik.test',
                'nik' => '3273010101990001',
                'birth_date' => '1999-01-01',
                'gender' => 'P',
                'phone' => '081234567801',
                'address' => 'Jl. Merdeka No. 12, Bandung',
            ],
            [
                'name' => 'Dimas Saputra',
                'email' => 'dimas.pasien@klinik.test',
                'nik' => '3273011505980002',
                'birth_date' => '1998-05-15',
                'gender' => 'L',
                'phone' => '081234567802',
                'address' => 'Jl. Braga No. 45, Bandung',
            ],
        ];

        foreach ($patients as $item) {
            $user = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'pasien',
                    'is_active' => true,
                ]
            );

            Patient::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nik' => $item['nik'],
                    'name' => $item['name'],
                    'birth_date' => $item['birth_date'],
                    'gender' => $item['gender'],
                    'phone' => $item['phone'],
                    'address' => $item['address'],
                ]
            );
        }
    }
}
