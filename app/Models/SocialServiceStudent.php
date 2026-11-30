<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialServiceStudent extends Model
{
    protected $fillable = [
        'paternal_surname',
        'maternal_surname',
        'first_names',
        'phone',
        'email',
        'institution',
        'start_date',
        'end_date',
        'task',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function getStatusAttribute(): string
    {
        return now()->startOfDay()->gt($this->end_date->copy()->endOfDay())
            ? 'Finalizado'
            : 'En curso';
    }
}