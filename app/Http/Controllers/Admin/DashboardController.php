<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Models\Prescription;
use App\Models\Queue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_patients' => Patient::count(),
            'today_queues' => Queue::whereDate('visit_date', today())->count(),
            'waiting_verification' => Queue::where('status', 'menunggu_verifikasi')->count(),
            'pending_prescriptions' => Prescription::where('status', 'menunggu')->count(),
            'low_stock_medicines' => Medicine::whereColumn('stock', '<=', 'min_stock')->count(),
        ];

        $queuesPerPoli = Polyclinic::withCount([
            'doctors',
        ])->get()->map(function (Polyclinic $poli) {
            $poli->today_queues_count = Queue::whereDate('visit_date', today())
                ->whereHas('schedule.doctor', fn ($q) => $q->where('polyclinic_id', $poli->id))
                ->count();

            return $poli;
        });

        $lowStockMedicines = Medicine::whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'queuesPerPoli', 'lowStockMedicines'));
    }
}
