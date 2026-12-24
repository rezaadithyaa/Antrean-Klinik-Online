<?php

namespace App\Policies;

use App\Models\Queue;
use App\Models\User;

class QueuePolicy
{
    public function view(User $user, Queue $queue): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isPasien()) {
            return $user->patient?->id === $queue->patient_id;
        }

        if ($user->isDokter()) {
            return $user->doctor?->id === $queue->schedule->doctor_id;
        }

        return false;
    }

    public function updateComplaint(User $user, Queue $queue): bool
    {
        return $user->isPasien()
            && $user->patient?->id === $queue->patient_id
            && $queue->status === 'perlu_info';
    }

    public function cancel(User $user, Queue $queue): bool
    {
        return $user->isPasien()
            && $user->patient?->id === $queue->patient_id
            && in_array($queue->status, ['menunggu_verifikasi', 'perlu_info', 'menunggu'], true);
    }

    public function verify(User $user, Queue $queue): bool
    {
        return $user->isDokter()
            && $user->doctor?->id === $queue->schedule->doctor_id;
    }
}
