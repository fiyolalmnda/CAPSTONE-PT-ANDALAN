<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrewChangeDetail extends Model
{
    protected $table = 'crew_change_detail';

    protected $primaryKey = 'detail_id';

    public $timestamps = false;

    protected $fillable = [
        'cc_id',
        'posisi_id',
        'tipe_perubahan',
        'kru_naik_id',
        'kru_turun_id',
        'alasan',
        'dokumen_check',
        'catatan',
    ];

    public function crewChange(): BelongsTo
    {
        return $this->belongsTo(CrewChange::class, 'cc_id', 'cc_id');
    }

    public function posisi(): BelongsTo
    {
        return $this->belongsTo(Posisi::class, 'posisi_id', 'posisi_id');
    }

    public function kruNaik(): BelongsTo
    {
        return $this->belongsTo(Kru::class, 'kru_naik_id', 'kru_id');
    }

    public function kruTurun(): BelongsTo
    {
        return $this->belongsTo(Kru::class, 'kru_turun_id', 'kru_id');
    }
}
