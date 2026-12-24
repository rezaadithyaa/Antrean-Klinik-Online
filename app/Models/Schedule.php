<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['doctor_id', 'day', 'start_time', 'end_time', 'quota'])]
class Schedule extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'day' => 'integer',
            'quota' => 'integer',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class);
    }
}
