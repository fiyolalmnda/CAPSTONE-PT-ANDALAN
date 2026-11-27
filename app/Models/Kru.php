<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kru extends Model
{
    protected $table = 'kru';

    protected $primaryKey = 'kru_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kru_id',
        'user_id',
        'nik',
        'nama_lengkap',
        'posisi_id',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'domisili',
        'no_hp',
        'email',
        'nik_nama',
        'nik_hubungan',
        'nik_telp',
        'nama_bank',
        'no_rekening',
        'status_kru',
        'tgl_kontrak_mulai',
        'tgl_kontrak_selesai',
        'kapal_terakhir_id',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tgl_kontrak_mulai' => 'date',
            'tgl_kontrak_selesai' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function posisi(): BelongsTo
    {
        return $this->belongsTo(Posisi::class, 'posisi_id', 'posisi_id');
    }

    public function kapalTerakhir(): BelongsTo
    {
        return $this->belongsTo(Kapal::class, 'kapal_terakhir_id', 'kapal_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenKru::class, 'kru_id', 'kru_id');
    }

    public function penempatan(): HasMany
    {
        return $this->hasMany(Penempatan::class, 'kru_id', 'kru_id');
    }

    public function penempatanAktif(): HasOne
    {
        return $this->hasOne(Penempatan::class, 'kru_id', 'kru_id')
            ->whereIn('status_penempatan', ['Onboard', 'Overstay'])
            ->latest('tanggal_onboard');
    }

    public function riwayatMutasi(): HasMany
    {
        return $this->hasMany(RiwayatMutasi::class, 'kru_id', 'kru_id');
    }

    public function callingKru(): HasMany
    {
        return $this->hasMany(CallingKru::class, 'kru_id', 'kru_id');
    }

    public static function cleanDisplayName(string $name): string
    {
        return trim((string) preg_replace('/\s+/', ' ', $name));
    }

    public static function normalizeName(?string $name): string
    {
        return strtolower(self::cleanDisplayName((string) $name));
    }

    public static function findByNormalizedName(?string $name): ?self
    {
        $needle = self::normalizeName($name);
        if ($needle === '') {
            return null;
        }

        $exact = self::with('posisi')->whereRaw('LOWER(nama_lengkap) = ?', [$needle])->first();
        if ($exact) {
            return $exact;
        }

        return self::with('posisi')->get()->first(
            fn (self $k) => self::normalizeName($k->nama_lengkap) === $needle
        );
    }

    public static function findMatchingKruUser(?string $namaLengkap, ?string $email = null, bool $onlyActive = false): ?User
    {
        $kruRole = Role::where('slug', 'kru-kapal')->first();
        if (! $kruRole) {
            return null;
        }

        $query = User::where('role_id', $kruRole->role_id)->whereDoesntHave('kru');
        if ($onlyActive) {
            $query->where('status', 'Aktif');
        }

        $candidates = $query->get();
        $cleanEmail = strtolower(trim((string) $email));
        $cleanName = self::normalizeName($namaLengkap);

        if ($cleanEmail !== '') {
            $byEmail = $candidates->first(fn (User $u) => strtolower(trim((string) $u->email)) === $cleanEmail);
            if ($byEmail) {
                return $byEmail;
            }
        }

        if ($cleanName !== '') {
            $byName = $candidates->first(fn (User $u) => self::normalizeName($u->name) === $cleanName);
            if ($byName) {
                return $byName;
            }
        }

        return null;
    }

    public static function findUnlinkedForUser(User $user, array $relations = []): ?self
    {
        $candidates = self::with($relations)->whereNull('user_id')->get();
        $userEmail = strtolower(trim((string) $user->email));
        $userName = self::normalizeName($user->name);

        if ($userEmail !== '') {
            $byEmail = $candidates->first(
                fn (self $k) => ! empty($k->email) && strtolower(trim((string) $k->email)) === $userEmail
            );
            if ($byEmail) {
                return $byEmail;
            }
        }

        if ($userName !== '') {
            $byName = $candidates->first(fn (self $k) => self::normalizeName($k->nama_lengkap) === $userName);
            if ($byName) {
                return $byName;
            }
        }

        return null;
    }
}
