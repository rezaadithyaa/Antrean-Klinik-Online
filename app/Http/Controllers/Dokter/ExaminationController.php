<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Queue;
use App\Services\AccessLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExaminationController extends Controller
{
    public function __construct(protected AccessLogService $accessLog) {}

    public function index(Request $request): View
    {
        $doctor = $request->user()->doctor;
        abort_if(! $doctor, 403, 'Profil dokter belum terdaftar.');

        $scheduleIds = $doctor->schedules()->pluck('id');

        $activeQueue = Queue::with(['patient', 'complaint', 'medicalRecord.prescription.items.medicine'])
            ->whereIn('schedule_id', $scheduleIds)
            ->whereDate('visit_date', today())
            ->whereIn('status', ['dipanggil', 'menunggu'])
            ->orderByRaw("CASE WHEN status = 'dipanggil' THEN 0 ELSE 1 END")
            ->orderBy('number')
            ->first();

        $medicines = Medicine::where('stock', '>', 0)->orderBy('name')->get();

        return view('dokter.pemeriksaan', compact('doctor', 'activeQueue', 'medicines'));
    }

    public function show(Request $request, Queue $queue): View
    {
        $doctor = $request->user()->doctor;
        abort_if(! $doctor || $queue->schedule->doctor_id !== $doctor->id, 403, 'Akses ditolak.');

        $queue->load(['patient', 'complaint', 'medicalRecord.prescription.items.medicine']);

        if ($queue->medicalRecord) {
            $this->accessLog->record($request->user(), 'view', $queue->medicalRecord);
        }

        $medicines = Medicine::where('stock', '>', 0)->orderBy('name')->get();

        return view('dokter.pemeriksaan', [
            'doctor' => $doctor,
            'activeQueue' => $queue,
            'medicines' => $medicines,
        ]);
    }

    public function store(Request $request, Queue $queue): RedirectResponse
    {
        $doctor = $request->user()->doctor;
        abort_if(! $doctor || $queue->schedule->doctor_id !== $doctor->id, 403, 'Akses ditolak.');

        $data = $request->validate([
            'examination' => ['required', 'string', 'max:5000'],
            'diagnosis' => ['required', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['nullable', 'array'],
            'items.*.medicine_id' => ['required_with:items', 'integer', 'exists:medicines,id'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
            'items.*.instructions' => ['required_with:items', 'string', 'max:255'],
        ], [
            'examination.required' => 'Hasil pemeriksaan wajib diisi.',
            'diagnosis.required' => 'Diagnosis wajib diisi.',
        ]);

        $record = DB::transaction(function () use ($queue, $doctor, $data) {
            $record = MedicalRecord::updateOrCreate(
                ['queue_id' => $queue->id],
                [
                    'doctor_id' => $doctor->id,
                    'examination' => $data['examination'],
                    'diagnosis' => $data['diagnosis'],
                    'notes' => $data['notes'] ?? null,
                ]
            );

            if (! empty($data['items'])) {
                $prescription = Prescription::firstOrCreate(
                    ['medical_record_id' => $record->id],
                    ['status' => 'menunggu']
                );

                $prescription->items()->delete();

                foreach ($data['items'] as $item) {
                    PrescriptionItem::create([
                        'prescription_id' => $prescription->id,
                        'medicine_id' => $item['medicine_id'],
                        'quantity' => $item['quantity'],
                        'instructions' => $item['instructions'],
                    ]);
                }
            }

            $queue->update([
                'status' => 'selesai',
                'finished_at' => now(),
            ]);

            return $record;
        });

        $this->accessLog->record($request->user(), 'create', $record);

        return redirect()->route('dokter.dashboard')
            ->with('success', 'Rekam medis dan resep berhasil disimpan. Pemeriksaan selesai.');
    }
}
