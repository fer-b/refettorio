<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserRoleHistory extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'user_role_histories';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'role_id',
        'realizado_por',
        'fecha_inicio',
        'fecha_fin',
        'motivo',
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
     * Get the role assigned in this history.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the user who performed the assignment.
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
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
            'created_at' => 'datetime',
        ];
    }
}