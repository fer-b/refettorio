<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    /**
     * Usuarios que pertenecen actualmente a este rol.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Historial de asignaciones de este rol.
     */
    public function userRoleHistories(): HasMany
    {
        return $this->hasMany(UserRoleHistory::class);
    }
}