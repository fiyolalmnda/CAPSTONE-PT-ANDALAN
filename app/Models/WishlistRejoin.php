<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WishlistRejoin extends Model
{
    protected $table = 'wishlist_rejoin';

    protected $primaryKey = 'rejoin_id';

    public $timestamps = false;

    protected $fillable = [
        'kru_id',
        'nama_lengkap',
        'no_ijazah',
        'posisi_terakhir',
        'no_hp',
        'email',
        'kapal_terakhir',
        'tgl_daftar',
        'status_rejoin',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_daftar' => 'date',
        ];
    }

    public function kru(): BelongsTo
    {
        return $this->belongsTo(Kru::class, 'kru_id', 'kru_id');
    }
}
