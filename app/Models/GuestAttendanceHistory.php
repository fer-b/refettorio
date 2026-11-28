<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestAttendanceHistory extends Model
{
    protected $fillable = [
        'guest_attendance_id',
        'user_id',
        'action',
        'old_status',
        'new_status',
        'old_attended_at',
        'new_attended_at',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'old_attended_at' => 'datetime',
            'new_attended_at' => 'datetime',
        ];
    }

    public function attendance(): BelongsTo
    {
        return $this->belongsTo(GuestAttendance::class, 'guest_attendance_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}