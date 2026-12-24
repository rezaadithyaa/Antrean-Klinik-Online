<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Services\QueueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function __construct(protected QueueService $queueService) {}

    public function verify(Request $request, Queue $queue): RedirectResponse
    {
        $doctor = $request->user()->doctor;
        abort_if(! $doctor || $queue->schedule->doctor_id !== $doctor->id, 403, 'Anda bukan dokter untuk jadwal ini.');

        $data = $request->validate([
            'decision' => ['required', 'in:setujui,minta_info,igd'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->queueService->verifyQueue($queue, $doctor, $data['decision'], $data['note'] ?? null);

        $message = match ($data['decision']) {
            'setujui' => 'Antrean disetujui dan nomor urut telah diterbitkan.',
            'minta_info' => 'Permintaan informasi tambahan telah dikirim ke pasien.',
            'igd' => 'Pasien telah diarahkan ke IGD.',
        };

        return back()->with('success', $message);
    }

    public function call(Request $request, Queue $queue): RedirectResponse
    {
        $this->ensureDoctorOwnsQueue($request, $queue);

        $queue->update([
            'status' => 'dipanggil',
            'called_at' => now(),
        ]);

        return back()->with('success', "Pasien nomor antrean {$queue->number} sedang dipanggil.");
    }

    public function skip(Request $request, Queue $queue): RedirectResponse
    {
        $this->ensureDoctorOwnsQueue($request, $queue);

        $queue->update(['status' => 'dilewati']);

        return back()->with('success', "Antrean nomor {$queue->number} dilewati.");
    }

    public function finish(Request $request, Queue $queue): RedirectResponse
    {
        $this->ensureDoctorOwnsQueue($request, $queue);

        $queue->update([
            'status' => 'selesai',
            'finished_at' => now(),
        ]);

        return back()->with('success', "Pemeriksaan antrean nomor {$queue->number} selesai.");
    }

    protected function ensureDoctorOwnsQueue(Request $request, Queue $queue): void
    {
        $doctor = $request->user()->doctor;
        abort_if(! $doctor || $queue->schedule->doctor_id !== $doctor->id, 403, 'Akses ditolak.');
    }
}
