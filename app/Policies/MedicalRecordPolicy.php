<?php

namespace App\Policies;

use App\Models\MedicalRecord;
use App\Models\User;

class MedicalRecordPolicy
{
    public function view(User $user, MedicalRecord $record): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDokter()) {
            return $user->doctor?->id === $record->doctor_id;
        }

        if ($user->isPasien()) {
            return $user->patient?->id === $record->queue->patient_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isDokter();
    }

    public function update(User $user, MedicalRecord $record): bool
    {
        return $user->isDokter()
            && $user->doctor?->id === $record->doctor_id;
    }
}
