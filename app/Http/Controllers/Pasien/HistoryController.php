<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $patient = $request->user()->patient;

        $histories = $patient
            ? Queue::with([
                'schedule.doctor.user',
                'schedule.doctor.polyclinic',
                'complaint',
                'medicalRecord.prescription.items.medicine',
            ])
                ->where('patient_id', $patient->id)
                ->latest('visit_date')
                ->paginate(10)
            : collect();

        return view('pasien.riwayat', compact('histories'));
    }
}
