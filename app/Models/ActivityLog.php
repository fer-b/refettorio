<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'activity_logs';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'accion',
        'descripcion',
        'modulo',
        'resultado',
        'fecha_hora',
        'ip_address',
    ];

    /**
     * The model does not use an updated_at column.
     */
    public const UPDATED_AT = null;

    /**
     * Get the user associated with this activity.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attribute casting definitions.
     */
    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
            'created_at' => 'datetime',
        ];
    }
}