<?php

namespace Tests\Unit;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Models\Queue;
use App\Models\Schedule;
use App\Models\User;
use App\Services\QueueService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class QueueServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_remaining_quota_ignores_cancelled_and_igd_queues(): void
    {
        [$patient, $schedule] = $this->patientAndSchedule(quota: 3);
        $this->queue($patient, $schedule, 'menunggu_verifikasi');
        $this->queue($patient, $schedule, 'batal');
        $this->queue($patient, $schedule, 'diarahkan_igd');

        $this->assertSame(2, app(QueueService::class)->remainingQuota($schedule, today()->toDateString()));
    }

    public function test_register_online_rejects_duplicate_active_booking(): void
    {
        [$patient, $schedule] = $this->patientAndSchedule();
        $service = app(QueueService::class);
        $data = [
            'schedule_id' => $schedule->id,
            'visit_date' => today()->toDateString(),
            'main_complaint' => 'Keluhan pertama pasien',
            'duration' => '2 hari',
            'symptoms' => ['Demam'],
            'severity' => 5,
        ];

        $service->registerOnline($patient, $data);

        $this->expectException(ValidationException::class);
        $service->registerOnline($patient, $data);
    }

    public function test_cancel_by_patient_only_allows_active_queue_statuses(): void
    {
        [$patient, $schedule] = $this->patientAndSchedule();
        $service = app(QueueService::class);
        $queue = $this->queue($patient, $schedule, 'menunggu');

        $service->cancelByPatient($queue);

        $this->assertSame('batal', $queue->fresh()->status);

        $finished = $this->queue($patient, $schedule, 'selesai');
        $this->expectException(ValidationException::class);
        $service->cancelByPatient($finished);
    }

    private function patientAndSchedule(int $quota = 5): array
    {
        $patientUser = User::factory()->create(['role' => 'pasien', 'is_active' => true]);
        $patient = Patient::create([
            'user_id' => $patientUser->id,
            'nik' => fake()->unique()->numerify('################'),
            'name' => 'Pasien Queue Service',
        ]);
        $polyclinic = Polyclinic::create([
            'name' => 'Poli Umum',
            'code' => 'UMM01',
        ]);
        $doctorUser = User::factory()->create(['role' => 'dokter', 'is_active' => true]);
        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'polyclinic_id' => $polyclinic->id,
        ]);
        $schedule = Schedule::create([
            'doctor_id' => $doctor->id,
            'day' => 1,
            'start_time' => '08:00',
            'end_time' => '12:00',
            'quota' => $quota,
        ]);

        return [$patient, $schedule];
    }

    private function queue(Patient $patient, Schedule $schedule, string $status): Queue
    {
        return Queue::create([
            'patient_id' => $patient->id,
            'schedule_id' => $schedule->id,
            'visit_date' => Carbon::today(),
            'token' => fake()->uuid(),
            'source' => 'online',
            'status' => $status,
        ]);
    }
}
