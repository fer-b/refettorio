<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $fillable = [
        'guest_code',
        'paternal_surname',
        'maternal_surname',
        'first_names',
        'birth_date',
        'sex',
        'phone',
        'address',
        'observations',
        'emergency_contact_name',
        'emergency_contact_phone',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }

    public function relationships(): HasMany
    {
        return $this->hasMany(GuestRelationship::class);
    }

    public function relatedRelationships(): HasMany
    {
        return $this->hasMany(GuestRelationship::class, 'related_guest_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(GuestAttendance::class);
    }

    public function cycles(): HasMany
    {
        return $this->hasMany(GuestCycle::class);
    }

    public function changeHistories(): HasMany
    {
        return $this->hasMany(GuestChangeHistory::class);
    }
}