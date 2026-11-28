<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestRelationship extends Model
{
    protected $fillable = [
        'guest_id',
        'related_guest_id',
        'kinship_type_id',
    ];

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function relatedGuest(): BelongsTo
    {
        return $this->belongsTo(Guest::class, 'related_guest_id');
    }

    public function kinshipType(): BelongsTo
    {
        return $this->belongsTo(KinshipType::class);
    }
}