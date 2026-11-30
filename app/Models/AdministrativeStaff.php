<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdministrativeStaff extends Model
{
    protected $table = 'administrative_staff';

    protected $fillable = [
        'paternal_surname',
        'maternal_surname',
        'first_names',
        'phone',
        'email',
        'task',
    ];
}