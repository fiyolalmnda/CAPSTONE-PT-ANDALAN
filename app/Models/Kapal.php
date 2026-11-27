<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kapal extends Model
{
    protected $table = 'kapal';

    protected $primaryKey = 'kapal_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kapal_id',
        'nama_kapal',
        'jenis_kapal',
        'lokasi_kapal',
        'kapasitas_kru',
        'status_kapal',
    ];

    public function penempatan(): HasMany
    {
        return $this->hasMany(Penempatan::class, 'kapal_id', 'kapal_id');
    }

    public function penempatanAktif(): HasMany
    {
        return $this->hasMany(Penempatan::class, 'kapal_id', 'kapal_id')
            ->whereIn('status_penempatan', ['Onboard', 'Overstay']);
    }

    public function crewChanges(): HasMany
    {
        return $this->hasMany(CrewChange::class, 'kapal_id', 'kapal_id');
    }

    public function riwayatMutasi(): HasMany
    {
        return $this->hasMany(RiwayatMutasi::class, 'kapal_id', 'kapal_id');
    }
}
