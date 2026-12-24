<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pasien\StoreQueueRequest;
use App\Models\Queue;
use App\Models\Schedule;
use App\Services\QueueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function __construct(protected QueueService $queueService) {}

    public function create(): View
    {
        $schedules = Schedule::with(['doctor.user', 'doctor.polyclinic'])
            ->orderBy('day')
            ->orderBy('start_time')
            ->get()
            ->map(function (Schedule $schedule) {
                $schedule->remaining_today = $this->queueService->remainingQuota($schedule, today()->toDateString());

                return $schedule;
            });

        return view('pasien.daftar-antrean', compact('schedules'));
    }

    public function store(StoreQueueRequest $request): RedirectResponse
    {
        $patient = $request->user()->patient;
        abort_if(! $patient, 403, 'Profil pasien belum tersedia.');

        $this->queueService->registerOnline($patient, $request->validated());

        return redirect()->route('pasien.dashboard')
            ->with('success', 'Pendaftaran antrean dan keluhan berhasil dikirim. Menunggu verifikasi dokter.');
    }

    public function show(Request $request, string $token): View
    {
        $patient = $request->user()->patient;
        $queue = Queue::with(['schedule.doctor.user', 'schedule.doctor.polyclinic', 'complaint', 'verifications'])
            ->where('token', $token)
            ->firstOrFail();

        abort_if(! $patient || $queue->patient_id !== $patient->id, 403, 'Akses ditolak.');

        return view('pasien.dashboard', ['activeQueue' => $queue, 'patient' => $patient, 'queuesAhead' => 0]);
    }

    public function updateComplaint(Request $request, Queue $queue): RedirectResponse
    {
        $patient = $request->user()->patient;
        abort_if(! $patient || $queue->patient_id !== $patient->id, 403, 'Akses ditolak.');
        abort_if($queue->status !== 'perlu_info', 422, 'Antrean tidak sedang meminta informasi tambahan.');

        $data = $request->validate([
            'main_complaint' => ['required', 'string', 'min:5', 'max:2000'],
            'history' => ['nullable', 'string', 'max:1000'],
            'allergies' => ['nullable', 'string', 'max:1000'],
            'medications' => ['nullable', 'string', 'max:1000'],
        ]);

        $queue->complaint()->update($data);
        $queue->update(['status' => 'menunggu_verifikasi']);

        return redirect()->route('pasien.dashboard')
            ->with('success', 'Informasi keluhan tambahan berhasil dikirim ulang ke dokter.');
    }

    public function cancel(Request $request, Queue $queue): RedirectResponse
    {
        $patient = $request->user()->patient;
        abort_if(! $patient || $queue->patient_id !== $patient->id, 403, 'Akses ditolak.');

        $this->queueService->cancelByPatient($queue);

        return redirect()->route('pasien.dashboard')
            ->with('success', 'Antrean berhasil dibatalkan.');
    }
}
