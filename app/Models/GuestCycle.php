<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuestCycle extends Model
{
    protected $fillable = [
        'guest_id',
        'cycle_number',
        'started_at',
        'completed_at',
        'pause_ends_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'date',
            'completed_at' => 'date',
            'pause_ends_at' => 'date',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(GuestAttendance::class);
    }
}