<?php

namespace App\Models;

use App\Support\FormatTanggal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $primaryKey = 'notifikasi_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'judul',
        'pesan',
        'kategori',
        'tautan',
        'is_read',
        'read_at',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public static function sendToUser(
        int $userId,
        string $judul,
        string $pesan,
        string $kategori = 'sistem',
        ?string $tautan = null
    ): self {
        return self::create([
            'user_id' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'kategori' => $kategori,
            'tautan' => $tautan,
            'is_read' => false,
            'created_at' => now(),
        ]);
    }

    public static function sendToRole(
        string $roleSlug,
        string $judul,
        string $pesan,
        string $kategori = 'sistem',
        ?string $tautan = null,
        ?int $excludeUserId = null
    ): int {
        $role = Role::where('slug', $roleSlug)->first();
        if (! $role) {
            return 0;
        }

        $query = User::where('role_id', $role->role_id)->where('status', 'Aktif');
        if ($excludeUserId) {
            $query->where('id', '!=', $excludeUserId);
        }

        $users = $query->get(['id']);
        foreach ($users as $user) {
            self::sendToUser($user->id, $judul, $pesan, $kategori, $tautan);
        }

        return $users->count();
    }

    /**
     * Kirim notifikasi ke akun Kru Kapal terkait.
     * Jika kru.user_id belum tertaut, otomatis cari akun Kru Kapal aktif dengan email atau nama yang sama lalu tautkan.
     */
    public static function sendToKru(
        ?Kru $kru,
        string $judul,
        string $pesan,
        string $kategori = 'onboard',
        ?string $tautan = null
    ): ?self {
        if (! $kru) {
            return null;
        }

        $userId = $kru->user_id;

        if (! $userId) {
            $matched = Kru::findMatchingKruUser($kru->nama_lengkap, $kru->email, true);
            if ($matched) {
                $kru->update([
                    'user_id' => $matched->id,
                    'email' => $kru->email ?: $matched->email,
                ]);
                $userId = $matched->id;
            }
        }

        if (! $userId) {
            return null;
        }

        return self::sendToUser($userId, $judul, $pesan, $kategori, $tautan);
    }

    public function toUiArray(): array
    {
        return [
            'id' => $this->notifikasi_id,
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'kategori' => $this->kategori,
            'tautan' => $this->tautan,
            'is_read' => (bool) $this->is_read,
            'waktu' => FormatTanggal::tanggalWaktu($this->created_at),
        ];
    }
}
