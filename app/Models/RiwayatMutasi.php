<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RiwayatMutasi extends Model
{
    protected $table = 'riwayat_mutasi';

    protected $primaryKey = 'mutasi_id';

    protected $fillable = [
        'no_spm',
        'cc_id',
        'kru_id',
        'kapal_id',
        'pelabuhan',
        'posisi_id',
        'tanggal_input',
        'tanggal_surat',
        'tanggal_mutasi',
        'diterbitkan_oleh',
        'penandatangan',
        'posisi_penandatangan',
        'jenis_mutasi',
        'status_onoff_mutasi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_input' => 'datetime',
            'tanggal_surat' => 'date',
            'tanggal_mutasi' => 'date',
        ];
    }

    public function crewChange(): BelongsTo
    {
        return $this->belongsTo(CrewChange::class, 'cc_id', 'cc_id');
    }

    public function kru(): BelongsTo
    {
        return $this->belongsTo(Kru::class, 'kru_id', 'kru_id');
    }

    public function kapal(): BelongsTo
    {
        return $this->belongsTo(Kapal::class, 'kapal_id', 'kapal_id');
    }

    public function posisi(): BelongsTo
    {
        return $this->belongsTo(Posisi::class, 'posisi_id', 'posisi_id');
    }

    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diterbitkan_oleh', 'id');
    }

    public function calling(): HasMany
    {
        return $this->hasMany(CallingKru::class, 'mutasi_id', 'mutasi_id');
    }
}
