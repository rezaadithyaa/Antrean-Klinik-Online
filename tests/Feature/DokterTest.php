<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Models\Queue;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DokterTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_verification_assigns_sequential_queue_numbers(): void
    {
        [$doctorUser, $doctor, $schedule] = $this->doctorWithSchedule();
        $firstQueue = $this->queueForSchedule($schedule, 1);
        $secondQueue = $this->queueForSchedule($schedule, 2);

        $firstResponse = $this->actingAs($doctorUser)->post(
            route('dokter.antrean.verifikasi', $firstQueue),
            ['decision' => 'setujui']
        );
        $secondResponse = $this->actingAs($doctorUser)->post(
            route('dokter.antrean.verifikasi', $secondQueue),
            ['decision' => 'setujui']
        );

        $firstResponse->assertSessionHasNoErrors();
        $secondResponse->assertSessionHasNoErrors();
        $this->assertDatabaseHas('queues', [
            'id' => $firstQueue->id,
            'number' => 1,
            'status' => 'menunggu',
        ]);
        $this->assertDatabaseHas('queues', [
            'id' => $secondQueue->id,
            'number' => 2,
            'status' => 'menunggu',
        ]);
        $this->assertDatabaseCount('verifications', 2);
        $this->assertSame($doctor->id, $firstQueue->schedule->doctor_id);
    }

    public function test_doctor_can_save_medical_record_and_finish_queue(): void
    {
        [$doctorUser, $doctor, $schedule] = $this->doctorWithSchedule();
        $queue = $this->queueForSchedule($schedule, 1);

        $response = $this->actingAs($doctorUser)->post(
            route('dokter.pemeriksaan.store', $queue),
            [
                'examination' => 'Suhu tubuh 38 derajat dan tenggorokan merah.',
                'diagnosis' => 'Infeksi saluran pernapasan atas',
                'notes' => 'Istirahat cukup dan minum air putih.',
            ]
        );

        $response->assertRedirect(route('dokter.dashboard'));
        $this->assertDatabaseHas('medical_records', [
            'queue_id' => $queue->id,
            'doctor_id' => $doctor->id,
            'diagnosis' => 'Infeksi saluran pernapasan atas',
        ]);
        $this->assertDatabaseHas('queues', [
            'id' => $queue->id,
            'status' => 'selesai',
        ]);
        $this->assertDatabaseHas('access_logs', [
            'user_id' => $doctorUser->id,
            'action' => 'create',
            'record_type' => 'App\\Models\\MedicalRecord',
        ]);
    }

    private function doctorWithSchedule(): array
    {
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
            'quota' => 10,
        ]);

        return [$doctorUser->fresh('doctor'), $doctor, $schedule];
    }

    private function queueForSchedule(Schedule $schedule, int $index): Queue
    {
        $patientUser = User::factory()->create(['role' => 'pasien', 'is_active' => true]);
        $patient = Patient::create([
            'user_id' => $patientUser->id,
            'nik' => fake()->unique()->numerify('################'),
            'name' => 'Pasien '.$index,
        ]);

        return Queue::create([
            'patient_id' => $patient->id,
            'schedule_id' => $schedule->id,
            'visit_date' => Carbon::today(),
            'token' => fake()->uuid(),
            'source' => 'online',
            'status' => 'menunggu_verifikasi',
        ]);
    }
}
