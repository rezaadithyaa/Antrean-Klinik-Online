<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Schedule;
use App\Models\Verification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class QueueService
{
    public function remainingQuota(Schedule $schedule, string $visitDate): int
    {
        $used = Queue::where('schedule_id', $schedule->id)
            ->whereDate('visit_date', $visitDate)
            ->whereNotIn('status', ['batal', 'diarahkan_igd'])
            ->count();

        return max(0, $schedule->quota - $used);
    }

    public function registerOnline(Patient $patient, array $data): Queue
    {
        return DB::transaction(function () use ($patient, $data) {
            $schedule = Schedule::lockForUpdate()->findOrFail($data['schedule_id']);
            $visitDate = $data['visit_date'];

            // 1. Cek sisa kuota
            if ($this->remainingQuota($schedule, $visitDate) <= 0) {
                throw ValidationException::withMessages([
                    'schedule_id' => 'Kuota antrean untuk jadwal dan tanggal tersebut sudah penuh.',
                ]);
            }

            // 2. Cegah double booking pasien di jadwal & tanggal yang sama
            $alreadyBooked = Queue::where('patient_id', $patient->id)
                ->where('schedule_id', $schedule->id)
                ->whereDate('visit_date', $visitDate)
                ->whereNotIn('status', ['batal', 'selesai', 'diarahkan_igd'])
                ->exists();

            if ($alreadyBooked) {
                throw ValidationException::withMessages([
                    'schedule_id' => 'Anda sudah memiliki antrean aktif pada jadwal dan tanggal ini.',
                ]);
            }

            // 3. Simpan antrean (nomor masih null sampai diverifikasi dokter)
            $queue = Queue::create([
                'patient_id' => $patient->id,
                'schedule_id' => $schedule->id,
                'visit_date' => $visitDate,
                'token' => (string) Str::uuid(),
                'source' => 'online',
                'number' => null,
                'status' => 'menunggu_verifikasi',
            ]);

            // 4. Simpan keluhan pasien
            Complaint::create([
                'queue_id' => $queue->id,
                'main_complaint' => $data['main_complaint'],
                'duration' => $data['duration'],
                'symptoms' => $data['symptoms'] ?? [],
                'severity' => $data['severity'],
                'history' => $data['history'] ?? null,
                'allergies' => $data['allergies'] ?? null,
                'medications' => $data['medications'] ?? null,
                'consent_at' => now(),
            ]);

            return $queue->load('complaint', 'schedule.doctor.polyclinic');
        });
    }

    public function cancelByPatient(Queue $queue): void
    {
        if (! in_array($queue->status, ['menunggu_verifikasi', 'perlu_info', 'menunggu'], true)) {
            throw ValidationException::withMessages([
                'queue' => 'Antrean dengan status saat ini tidak dapat dibatalkan.',
            ]);
        }

        $queue->update(['status' => 'batal']);
    }

    /**
     * Verifikasi keluhan oleh dokter dengan lockForUpdate agar nomor antrean tidak bentrok.
     */
    public function verifyQueue(Queue $queue, Doctor $doctor, string $decision, ?string $note = null): Queue
    {
        return DB::transaction(function () use ($queue, $doctor, $decision, $note) {
            $lockedQueue = Queue::lockForUpdate()->findOrFail($queue->id);

            Verification::create([
                'queue_id' => $lockedQueue->id,
                'doctor_id' => $doctor->id,
                'decision' => $decision,
                'note' => $note,
            ]);

            if ($decision === 'setujui') {
                $lastNumber = Queue::where('schedule_id', $lockedQueue->schedule_id)
                    ->whereDate('visit_date', $lockedQueue->visit_date)
                    ->whereNotNull('number')
                    ->lockForUpdate()
                    ->max('number');

                $lockedQueue->update([
                    'number' => ($lastNumber ?? 0) + 1,
                    'status' => 'menunggu',
                ]);
            } elseif ($decision === 'minta_info') {
                $lockedQueue->update(['status' => 'perlu_info']);
            } elseif ($decision === 'igd') {
                $lockedQueue->update(['status' => 'diarahkan_igd']);
            }

            return $lockedQueue->fresh(['complaint', 'verifications', 'schedule.doctor.polyclinic']);
        });
    }
}
