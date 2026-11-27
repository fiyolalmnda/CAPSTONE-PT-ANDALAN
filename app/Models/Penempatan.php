<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penempatan extends Model
{
    protected $table = 'penempatan';

    protected $primaryKey = 'penempatan_id';

    protected $fillable = [
        'kru_id',
        'kapal_id',
        'posisi_id',
        'tanggal_onboard',
        'rencana_offboard',
        'tanggal_offboard',
        'durasi_kontrak_bulan',
        'status_penempatan',
        'pelabuhan_sandar',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_onboard' => 'date',
            'rencana_offboard' => 'date',
            'tanggal_offboard' => 'date',
        ];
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
}
