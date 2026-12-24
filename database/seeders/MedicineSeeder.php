<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            ['name' => 'Paracetamol 500mg', 'unit' => 'tablet', 'stock' => 120, 'min_stock' => 30, 'expiry_date' => '2027-08-31'],
            ['name' => 'Amoxicillin 500mg', 'unit' => 'kapsul', 'stock' => 80, 'min_stock' => 25, 'expiry_date' => '2027-06-30'],
            ['name' => 'Antasida Doen', 'unit' => 'tablet', 'stock' => 60, 'min_stock' => 20, 'expiry_date' => '2027-05-15'],
            ['name' => 'Cetirizine 10mg', 'unit' => 'tablet', 'stock' => 15, 'min_stock' => 20, 'expiry_date' => '2027-03-31'], // sengaja stok menipis untuk tes alert admin
            ['name' => 'OBH Combi 100ml', 'unit' => 'botol', 'stock' => 25, 'min_stock' => 10, 'expiry_date' => '2027-02-28'],
        ];

        foreach ($medicines as $med) {
            Medicine::firstOrCreate(
                ['name' => $med['name']],
                [
                    'unit' => $med['unit'],
                    'stock' => $med['stock'],
                    'min_stock' => $med['min_stock'],
                    'expiry_date' => $med['expiry_date'],
                ]
            );
        }
    }
}
