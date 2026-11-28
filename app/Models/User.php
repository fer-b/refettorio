<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'fecha_inicio_vigencia' => 'date',
            'fecha_fin_vigencia' => 'date',
            'debe_cambiar_password' => 'boolean',
            'password_temporal_expira_at' => 'datetime',
        ];
    }

    /**
     * Get the role assigned to the user.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the role assignment histories of the user.
     */
    public function roleHistories(): HasMany
    {
        return $this->hasMany(UserRoleHistory::class);
    }

    /**
     * Get the status and validity histories of the user.
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(UserStatusHistory::class);
    }

    /**
     * Get the activities performed by the user.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Get the password reset histories of the user.
     */
    public function passwordResetHistories(): HasMany
    {
        return $this->hasMany(PasswordResetHistory::class);
    }


    /**
     * Get the individual volunteers registered by the user.
     */
    public function volunteers(): HasMany
    {
        return $this->hasMany(Volunteer::class, 'registrado_por');
    }

    /**
     * Get the volunteer organizations registered by the user.
     */
    public function volunteerOrganizations(): HasMany
    {
        return $this->hasMany(VolunteerOrganization::class, 'registrado_por');
    }

}