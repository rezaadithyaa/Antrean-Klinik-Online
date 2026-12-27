<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PasienQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_register_an_online_queue_with_complaint(): void
    {
        [$user, $schedule] = $this->patientAndSchedule();

        $response = $this->actingAs($user)->post(route('pasien.daftar-antrean.store'), $this->queuePayload($schedule));

        $response->assertRedirect(route('pasien.dashboard'));
        $this->assertDatabaseHas('queues', [
            'patient_id' => $user->patient->id,
            'schedule_id' => $schedule->id,
            'status' => 'menunggu_verifikasi',
            'source' => 'online',
        ]);
        $this->assertDatabaseHas('complaints', [
            'main_complaint' => 'Demam dan batuk sejak kemarin',
            'severity' => 4,
        ]);
    }

    public function test_patient_cannot_register_when_schedule_quota_is_full(): void
    {
        [$user, $schedule] = $this->patientAndSchedule(quota: 1);
        $otherUser = User::factory()->create(['role' => 'pasien', 'is_active' => true]);
        Patient::create([
            'user_id' => $otherUser->id,
            'nik' => '3273010101990003',
            'name' => 'Pasien Lain',
        ]);

        $this->actingAs($otherUser)->post(route('pasien.daftar-antrean.store'), $this->queuePayload($schedule));

        $response = $this->actingAs($user)->post(route('pasien.daftar-antrean.store'), $this->queuePayload($schedule));

        $response->assertSessionHasErrors('schedule_id');
        $this->assertDatabaseCount('queues', 1);
    }

    public function test_patient_can_cancel_an_active_queue(): void
    {
        [$user, $schedule] = $this->patientAndSchedule();
        $this->actingAs($user)->post(route('pasien.daftar-antrean.store'), $this->queuePayload($schedule));
        $queue = $user->patient->queues()->firstOrFail();

        $response = $this->actingAs($user)->post(route('pasien.antrean.batal', $queue));

        $response->assertRedirect(route('pasien.dashboard'));
        $this->assertDatabaseHas('queues', [
            'id' => $queue->id,
            'status' => 'batal',
        ]);
    }

    private function patientAndSchedule(int $quota = 5): array
    {
        $user = User::factory()->create(['role' => 'pasien', 'is_active' => true]);
        Patient::create([
            'user_id' => $user->id,
            'nik' => fake()->unique()->numerify('################'),
            'name' => $user->name,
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

        return [$user->fresh('patient'), $schedule];
    }

    private function queuePayload(Schedule $schedule): array
    {
        return [
            'schedule_id' => $schedule->id,
            'visit_date' => Carbon::today()->toDateString(),
            'main_complaint' => 'Demam dan batuk sejak kemarin',
            'duration' => '1 hari',
            'symptoms' => ['Demam', 'Batuk'],
            'severity' => 4,
            'consent' => '1',
        ];
    }
}
