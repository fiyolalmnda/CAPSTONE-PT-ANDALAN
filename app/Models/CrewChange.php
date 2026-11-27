<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CrewChange extends Model
{
    protected $table = 'crew_change';

    protected $primaryKey = 'cc_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'cc_id',
        'kapal_id',
        'pelabuhan',
        'tanggal_rencana',
        'tanggal_pelaksanaan',
        'jenis_cc',
        'dibuat_oleh',
        'catatan_staff',
        'direview_oleh',
        'tgl_review',
        'catatan_manager',
        'status_crew_change',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_rencana' => 'date',
            'tanggal_pelaksanaan' => 'date',
            'tgl_review' => 'datetime',
        ];
    }

    public function kapal(): BelongsTo
    {
        return $this->belongsTo(Kapal::class, 'kapal_id', 'kapal_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh', 'id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'direview_oleh', 'id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(CrewChangeDetail::class, 'cc_id', 'cc_id');
    }

    public function mutasi(): HasMany
    {
        return $this->hasMany(RiwayatMutasi::class, 'cc_id', 'cc_id');
    }
}
