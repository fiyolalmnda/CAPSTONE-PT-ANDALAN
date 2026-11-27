<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Posisi extends Model
{
    protected $table = 'posisi';

    protected $primaryKey = 'posisi_id';

    public $timestamps = false;

    protected $fillable = [
        'kode_posisi',
        'nama_posisi',
        'departemen',
    ];

    public function kru(): HasMany
    {
        return $this->hasMany(Kru::class, 'posisi_id', 'posisi_id');
    }

    public function penempatan(): HasMany
    {
        return $this->hasMany(Penempatan::class, 'posisi_id', 'posisi_id');
    }
}
