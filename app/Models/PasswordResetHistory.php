<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PasswordResetHistory extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'password_reset_histories';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'realizado_por',
        'fecha_hora',
        'resultado',
        'contraseña_temporal_generada',
    ];

    /**
     * The model does not use an updated_at column.
     */
    public const UPDATED_AT = null;

    /**
     * Get the user whose password was reset.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who performed the password reset.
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
            'contraseña_temporal_generada' => 'boolean',
            'created_at' => 'datetime',
        ];
    }
}