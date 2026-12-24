<?php

namespace App\Services;

use App\Models\AccessLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AccessLogService
{
    public function record(User $user, string $action, Model $model): AccessLog
    {
        return AccessLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'record_type' => $model::class,
            'record_id' => $model->getKey(),
        ]);
    }
}
