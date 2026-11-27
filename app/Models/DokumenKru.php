<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenKru extends Model
{
    protected $table = 'dokumen_kru';

    protected $primaryKey = 'dokumen_id';

    protected $fillable = [
        'kru_id',
        'jenis_dokumen',
        'nomor_dokumen',
        'tanggal_terbit',
        'tanggal_kadaluwarsa',
        'file_path',
        'status_validasi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'tanggal_kadaluwarsa' => 'date',
        ];
    }

    public function kru(): BelongsTo
    {
        return $this->belongsTo(Kru::class, 'kru_id', 'kru_id');
    }
}
