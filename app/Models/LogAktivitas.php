<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    protected $primaryKey = 'log_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'aksi',
        'modul',
        'referensi_id',
        'deskripsi',
        'ip_address',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public static function record(int $userId, string $aksi, string $modul, ?string $referensiId = null, ?string $deskripsi = null, ?string $ipAddress = null): self
    {
        return self::create([
            'user_id' => $userId,
            'aksi' => $aksi,
            'modul' => $modul,
            'referensi_id' => $referensiId,
            'deskripsi' => $deskripsi,
            'ip_address' => $ipAddress ?? request()?->ip(),
            'created_at' => now(),
        ]);
    }
}
