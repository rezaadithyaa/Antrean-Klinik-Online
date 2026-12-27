<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Queue;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PharmacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_dispense_prescription_and_stock_is_decreased(): void
    {
        [$admin, $prescription, $medicine] = $this->prescriptionFixture(stock: 10, quantity: 3);

        $response = $this->actingAs($admin)->post(route('admin.resep.serahkan', $prescription));

        $response->assertRedirect();
        $this->assertDatabaseHas('prescriptions', [
            'id' => $prescription->id,
            'status' => 'diserahkan',
            'dispensed_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('medicines', [
            'id' => $medicine->id,
            'stock' => 7,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'medicine_id' => $medicine->id,
            'type' => 'keluar',
            'quantity' => 3,
            'user_id' => $admin->id,
        ]);
    }

    public function test_dispensing_fails_atomically_when_stock_is_insufficient(): void
    {
        [$admin, $prescription, $medicine] = $this->prescriptionFixture(stock: 2, quantity: 3);

        $response = $this->actingAs($admin)->from(route('admin.inventory'))
            ->post(route('admin.resep.serahkan', $prescription));

        $response->assertSessionHasErrors('prescription');
        $this->assertDatabaseHas('prescriptions', [
            'id' => $prescription->id,
            'status' => 'menunggu',
        ]);
        $this->assertDatabaseHas('medicines', [
            'id' => $medicine->id,
            'stock' => 2,
        ]);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    private function prescriptionFixture(int $stock, int $quantity): array
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $patientUser = User::factory()->create(['role' => 'pasien', 'is_active' => true]);
        $patient = Patient::create([
            'user_id' => $patientUser->id,
            'nik' => fake()->unique()->numerify('################'),
            'name' => 'Pasien Farmasi',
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
            'quota' => 10,
        ]);
        $queue = Queue::create([
            'patient_id' => $patient->id,
            'schedule_id' => $schedule->id,
            'visit_date' => Carbon::today(),
            'token' => fake()->uuid(),
            'source' => 'online',
            'number' => 1,
            'status' => 'selesai',
        ]);
        $record = MedicalRecord::create([
            'queue_id' => $queue->id,
            'doctor_id' => $doctor->id,
            'examination' => 'Pemeriksaan umum.',
            'diagnosis' => 'Demam',
        ]);
        $medicine = Medicine::create([
            'name' => 'Paracetamol',
            'unit' => 'tablet',
            'stock' => $stock,
            'min_stock' => 2,
            'expiry_date' => Carbon::today()->addYear(),
        ]);
        $prescription = Prescription::create([
            'medical_record_id' => $record->id,
            'status' => 'menunggu',
        ]);
        PrescriptionItem::create([
            'prescription_id' => $prescription->id,
            'medicine_id' => $medicine->id,
            'quantity' => $quantity,
            'instructions' => '3 kali sehari setelah makan',
        ]);

        return [$admin, $prescription, $medicine];
    }
}
