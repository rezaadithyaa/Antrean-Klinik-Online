<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function adjustStock(Medicine $medicine, string $type, int $quantity, User $user, ?string $note = null): StockMovement
    {
        return DB::transaction(function () use ($medicine, $type, $quantity, $user, $note) {
            $locked = Medicine::lockForUpdate()->findOrFail($medicine->id);

            if ($type === 'keluar' && $locked->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$locked->name} tidak mencukupi (tersedia: {$locked->stock}).",
                ]);
            }

            $newStock = $type === 'masuk'
                ? $locked->stock + $quantity
                : $locked->stock - $quantity;

            $locked->update(['stock' => $newStock]);

            return StockMovement::create([
                'medicine_id' => $locked->id,
                'type' => $type,
                'quantity' => $quantity,
                'note' => $note,
                'user_id' => $user->id,
            ]);
        });
    }

    /**
     * Penyerahan obat resep ke pasien: otomatis potong stok & catat stock_movements.
     */
    public function dispensePrescription(Prescription $prescription, User $user): Prescription
    {
        return DB::transaction(function () use ($prescription, $user) {
            $lockedPrescription = Prescription::with('items')
                ->lockForUpdate()
                ->findOrFail($prescription->id);

            if ($lockedPrescription->status === 'diserahkan') {
                throw ValidationException::withMessages([
                    'prescription' => 'Resep ini sudah pernah diserahkan.',
                ]);
            }

            foreach ($lockedPrescription->items as $item) {
                $medicine = Medicine::lockForUpdate()->findOrFail($item->medicine_id);

                if ($medicine->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'prescription' => "Stok {$medicine->name} kurang (butuh {$item->quantity}, tersedia {$medicine->stock}).",
                    ]);
                }

                $medicine->decrement('stock', $item->quantity);

                StockMovement::create([
                    'medicine_id' => $medicine->id,
                    'type' => 'keluar',
                    'quantity' => $item->quantity,
                    'note' => "Penyerahan resep #{$lockedPrescription->id}",
                    'user_id' => $user->id,
                ]);
            }

            $lockedPrescription->update([
                'status' => 'diserahkan',
                'dispensed_by' => $user->id,
                'dispensed_at' => now(),
            ]);

            return $lockedPrescription->fresh(['items.medicine', 'dispenser']);
        });
    }
}
