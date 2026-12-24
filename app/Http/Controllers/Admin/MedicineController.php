<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\StockMovement;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function index(Request $request): View
    {
        $medicines = Medicine::query()
            ->when($request->string('filter')->toString() === 'low', fn ($q) => $q->whereColumn('stock', '<=', 'min_stock'))
            ->when($request->string('filter')->toString() === 'expiring', fn ($q) => $q->whereDate('expiry_date', '<=', now()->addDays(60)))
            ->orderBy('name')
            ->get();

        $pendingPrescriptions = Prescription::with([
            'medicalRecord.queue.patient',
            'medicalRecord.doctor.user',
            'items.medicine',
        ])
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        $recentMovements = StockMovement::with(['medicine', 'user'])
            ->latest()
            ->limit(15)
            ->get();

        return view('admin.inventory', compact('medicines', 'pendingPrescriptions', 'recentMovements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'expiry_date' => ['required', 'date'],
        ]);

        Medicine::create($data);

        return back()->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'expiry_date' => ['required', 'date'],
        ]);

        $medicine->update($data);

        return back()->with('success', 'Data obat berhasil diperbarui.');
    }

    public function adjustStock(Request $request, Medicine $medicine): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:masuk,keluar'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $this->inventoryService->adjustStock(
            $medicine,
            $data['type'],
            $data['quantity'],
            $request->user(),
            $data['note'] ?? null
        );

        return back()->with('success', 'Perubahan stok obat berhasil dicatat.');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        if ($medicine->prescriptionItems()->exists()) {
            return back()->with('error', 'Obat tidak dapat dihapus karena sudah tercatat pada resep pasien.');
        }

        $medicine->delete();

        return back()->with('success', 'Data obat berhasil dihapus.');
    }
}
