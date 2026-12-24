<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Schedule;
use App\Services\QueueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function __construct(protected QueueService $queueService) {}

    public function index(Request $request): View
    {
        $date = $request->string('date')->toString() ?: today()->toDateString();

        $queues = Queue::with(['patient', 'schedule.doctor.user', 'schedule.doctor.polyclinic'])
            ->whereDate('visit_date', $date)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderByRaw('CASE WHEN number IS NULL THEN 1 ELSE 0 END')
            ->orderBy('number')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $schedules = Schedule::with(['doctor.user', 'doctor.polyclinic'])->get();
        $patients = Patient::orderBy('name')->get();

        return view('admin.antrean', compact('queues', 'schedules', 'patients', 'date'));
    }

    /**
     * Pendaftaran pasien langsung di loket (source = loket, langsung dapat nomor antrean).
     */
    public function storeWalkIn(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['nullable', 'integer', 'exists:patients,id'],
            'name' => ['required_without:patient_id', 'nullable', 'string', 'max:100'],
            'nik' => ['nullable', 'digits:16'],
            'phone' => ['nullable', 'string', 'max:20'],
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        DB::transaction(function () use ($data) {
            $schedule = Schedule::lockForUpdate()->findOrFail($data['schedule_id']);

            if ($this->queueService->remainingQuota($schedule, $data['visit_date']) <= 0) {
                throw ValidationException::withMessages([
                    'schedule_id' => 'Kuota jadwal untuk tanggal tersebut sudah penuh.',
                ]);
            }

            $patient = ! empty($data['patient_id'])
                ? Patient::findOrFail($data['patient_id'])
                : Patient::create([
                    'name' => $data['name'],
                    'nik' => $data['nik'] ?? null,
                    'phone' => $data['phone'] ?? null,
                ]);

            $lastNumber = Queue::where('schedule_id', $schedule->id)
                ->whereDate('visit_date', $data['visit_date'])
                ->whereNotNull('number')
                ->lockForUpdate()
                ->max('number');

            Queue::create([
                'patient_id' => $patient->id,
                'schedule_id' => $schedule->id,
                'visit_date' => $data['visit_date'],
                'token' => (string) Str::uuid(),
                'source' => 'loket',
                'number' => ($lastNumber ?? 0) + 1,
                'status' => 'menunggu',
            ]);
        });

        return back()->with('success', 'Pasien loket berhasil didaftarkan dan nomor antrean diterbitkan.');
    }

    public function updateStatus(Request $request, Queue $queue): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:menunggu_verifikasi,perlu_info,diarahkan_igd,menunggu,dipanggil,dilewati,selesai,batal'],
        ]);

        $payload = ['status' => $data['status']];
        if ($data['status'] === 'dipanggil' && ! $queue->called_at) {
            $payload['called_at'] = now();
        }
        if ($data['status'] === 'selesai' && ! $queue->finished_at) {
            $payload['finished_at'] = now();
        }

        $queue->update($payload);

        return back()->with('success', 'Status antrean berhasil diperbarui.');
    }
}
