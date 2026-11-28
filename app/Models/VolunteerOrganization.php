<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerOrganization extends Model
{
    protected $fillable = [
        'nombre_organizacion',
        'razon_social',
        'total_voluntarios',
        'comen_aqui',
        'para_llevar',
        'fecha',
        'registrado_por',
    ];

    protected function casts(): array
    {
        return [
            'total_voluntarios' => 'integer',
            'comen_aqui' => 'integer',
            'para_llevar' => 'integer',
            'fecha' => 'date',
        ];
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
