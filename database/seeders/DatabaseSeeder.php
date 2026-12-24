<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PolyclinicSeeder::class,
            UserSeeder::class,
            DoctorScheduleSeeder::class,
            MedicineSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
