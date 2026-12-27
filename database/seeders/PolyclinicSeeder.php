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
            ['name' => 'Poli Gigi & Mulut', 'code' => 'GIG'],
            ['name' => 'Poli Anak', 'code' => 'KIA'],
            ['name' => 'Penyakit Dalam', 'code' => 'PDM'],
        ];

        foreach ($polyclinics as $poli) {
            Polyclinic::firstOrCreate(
                ['code' => $poli['code']],
                ['name' => $poli['name']]
            );
        }
    }
}
