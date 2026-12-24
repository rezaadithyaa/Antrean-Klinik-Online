<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $doctor = $request->user()->doctor;
        abort_if(! $doctor, 403, 'Profil dokter belum terdaftar.');

        $scheduleIds = $doctor->schedules()->pluck('id');

        // Antrean yang menunggu verifikasi triase dokter
        $pendingVerifications = Queue::with(['patient', 'complaint', 'schedule'])
            ->whereIn('schedule_id', $scheduleIds)
            ->whereIn('status', ['menunggu_verifikasi', 'perlu_info'])
            ->orderBy('visit_date')
            ->orderBy('created_at')
            ->get();

        // Antrean hari ini yang sudah disetujui
        $todayQueues = Queue::with(['patient', 'complaint', 'medicalRecord'])
            ->whereIn('schedule_id', $scheduleIds)
            ->whereDate('visit_date', today())
            ->whereIn('status', ['menunggu', 'dipanggil', 'dilewati', 'selesai'])
            ->orderBy('number')
            ->get();

        return view('dokter.dashboard', compact('doctor', 'pendingVerifications', 'todayQueues'));
    }
}
