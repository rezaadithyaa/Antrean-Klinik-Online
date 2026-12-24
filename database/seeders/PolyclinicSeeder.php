<?php

namespace Database\Seeders;

use App\Models\Polyclinic;
use Illuminate\Database\Seeder;

class PolyclinicSeeder extends Seeder
{
    public function run(): void
    {
        $polyclinics = [
            ['name' => 'Poli Umum', 'code' => 'UMM'],
            ['name' => 'Poli Gigi', 'code' => 'GIG'],
            ['name' => 'Poli KIA & Anak', 'code' => 'KIA'],
        ];

        foreach ($polyclinics as $poli) {
            Polyclinic::firstOrCreate(
                ['code' => $poli['code']],
                ['name' => $poli['name']]
            );
        }
    }
}
