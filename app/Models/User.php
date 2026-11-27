<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'username',
        'name',
        'email',
        'password',
        'status',
        'last_login',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    public function kru(): HasOne
    {
        return $this->hasOne(Kru::class, 'user_id', 'id');
    }

    public function logAktivitas(): HasMany
    {
        return $this->hasMany(LogAktivitas::class, 'user_id', 'id');
    }

    public function crewChangesDibuat(): HasMany
    {
        return $this->hasMany(CrewChange::class, 'dibuat_oleh', 'id');
    }

    public function crewChangesDireview(): HasMany
    {
        return $this->hasMany(CrewChange::class, 'direview_oleh', 'id');
    }

    public function mutasiDiterbitkan(): HasMany
    {
        return $this->hasMany(RiwayatMutasi::class, 'diterbitkan_oleh', 'id');
    }

    public function callingDilakukan(): HasMany
    {
        return $this->hasMany(CallingKru::class, 'dipanggil_oleh', 'id');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'user_id', 'id');
    }
}
