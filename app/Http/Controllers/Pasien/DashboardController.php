<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $patient = $request->user()->patient;

        $activeQueue = $patient
            ? Queue::with(['schedule.doctor.user', 'schedule.doctor.polyclinic', 'complaint', 'verifications'])
                ->where('patient_id', $patient->id)
                ->whereDate('visit_date', '>=', today())
                ->whereNotIn('status', ['selesai', 'batal'])
                ->latest()
                ->first()
            : null;

        $queuesAhead = 0;
        if ($activeQueue && $activeQueue->number && $activeQueue->status === 'menunggu') {
            $queuesAhead = Queue::where('schedule_id', $activeQueue->schedule_id)
                ->whereDate('visit_date', $activeQueue->visit_date)
                ->whereIn('status', ['menunggu', 'dipanggil'])
                ->whereNotNull('number')
                ->where('number', '<', $activeQueue->number)
                ->count();
        }

        return view('pasien.dashboard', compact('patient', 'activeQueue', 'queuesAhead'));
    }
}
