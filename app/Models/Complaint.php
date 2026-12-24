<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['queue_id', 'main_complaint', 'duration', 'symptoms', 'severity', 'history', 'allergies', 'medications', 'consent_at'])]
class Complaint extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'symptoms' => 'array',
            'severity' => 'integer',
            'consent_at' => 'datetime',
        ];
    }

    public function queue(): BelongsTo
    {
        return $this->belongsTo(Queue::class);
    }
}
