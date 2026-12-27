<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Polyclinic;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = [
            [
                'email' => 'reza.dokter@klinik.test',
                'poli_code' => 'UMM',
                'schedules' => [
                    ['day' => 1, 'start_time' => '08:00:00', 'end_time' => '12:00:00', 'quota' => 20],
                    ['day' => 3, 'start_time' => '08:00:00', 'end_time' => '12:00:00', 'quota' => 20],
                    ['day' => 5, 'start_time' => '08:00:00', 'end_time' => '11:30:00', 'quota' => 15],
                ],
            ],
            [
                'email' => 'nurizki.dokter@klinik.test',
                'poli_code' => 'GIG',
                'schedules' => [
                    ['day' => 2, 'start_time' => '09:00:00', 'end_time' => '13:00:00', 'quota' => 12],
                    ['day' => 4, 'start_time' => '09:00:00', 'end_time' => '13:00:00', 'quota' => 12],
                    ['day' => 6, 'start_time' => '09:00:00', 'end_time' => '12:00:00', 'quota' => 10],
                ],
            ],
            [
                'email' => 'rexa.dokter@klinik.test',
                'poli_code' => 'KIA',
                'schedules' => [
                    ['day' => 1, 'start_time' => '13:00:00', 'end_time' => '16:00:00', 'quota' => 15],
                    ['day' => 4, 'start_time' => '13:00:00', 'end_time' => '16:00:00', 'quota' => 15],
                ],
            ],
            [
                'email' => 'rakan.dokter@klinik.test',
                'poli_code' => 'PDM',
                'schedules' => [
                    ['day' => 2, 'start_time' => '13:00:00', 'end_time' => '16:00:00', 'quota' => 15],
                    ['day' => 5, 'start_time' => '13:00:00', 'end_time' => '16:00:00', 'quota' => 15],
                ],
            ],
        ];

        foreach ($assignments as $item) {
            $user = User::where('email', $item['email'])->first();
            $poli = Polyclinic::where('code', $item['poli_code'])->first();

            if (! $user || ! $poli) {
                continue;
            }

            $doctor = Doctor::firstOrCreate(
                ['user_id' => $user->id],
                ['polyclinic_id' => $poli->id]
            );

            foreach ($item['schedules'] as $sched) {
                Schedule::firstOrCreate(
                    [
                        'doctor_id' => $doctor->id,
                        'day' => $sched['day'],
                        'start_time' => $sched['start_time'],
                    ],
                    [
                        'end_time' => $sched['end_time'],
                        'quota' => $sched['quota'],
                    ]
                );
            }
        }
    }
}
