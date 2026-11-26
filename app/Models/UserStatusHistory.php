<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserStatusHistory extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'user_status_histories';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'estado_anterior',
        'estado_nuevo',
        'motivo',
        'realizado_por',
        'fecha_hora',
        'fecha_inicio_anterior',
        'fecha_fin_anterior',
        'fecha_inicio_nueva',
        'fecha_fin_nueva',
    ];

    /**
     * The model does not use an updated_at column.
     */
    public const UPDATED_AT = null;

    /**
     * Get the user associated with this history.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who performed the change.
     */
    public function realizadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'realizado_por');
    }

    /**
     * Get the attribute casting definitions.
     */
    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
            'fecha_inicio_anterior' => 'date',
            'fecha_fin_anterior' => 'date',
            'fecha_inicio_nueva' => 'date',
            'fecha_fin_nueva' => 'date',
            'created_at' => 'datetime',
        ];
    }
}