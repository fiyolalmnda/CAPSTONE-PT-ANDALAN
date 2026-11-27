<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallingKru extends Model
{
    protected $table = 'calling_kru';

    protected $primaryKey = 'calling_id';

    protected $fillable = [
        'mutasi_id',
        'kru_id',
        'status_calling',
        'urgensi',
        'tgl_terakhir_dihubungi',
        'pesan_template',
        'pesan_custom',
        'no_wa',
        'dipanggil_oleh',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_terakhir_dihubungi' => 'datetime',
        ];
    }

    public function mutasi(): BelongsTo
    {
        return $this->belongsTo(RiwayatMutasi::class, 'mutasi_id', 'mutasi_id');
    }

    public function kru(): BelongsTo
    {
        return $this->belongsTo(Kru::class, 'kru_id', 'kru_id');
    }

    public function executive(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dipanggil_oleh', 'id');
    }
}
