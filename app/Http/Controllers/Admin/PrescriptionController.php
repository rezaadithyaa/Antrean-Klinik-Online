<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function dispense(Request $request, Prescription $prescription): RedirectResponse
    {
        $this->inventoryService->dispensePrescription($prescription, $request->user());

        return back()->with('success', 'Resep berhasil diserahkan dan stok obat otomatis diperbarui.');
    }
}
