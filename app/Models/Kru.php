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

    public static function generateNextKruId(): string
    {
        $maxNum = 1039;
        foreach (self::pluck('kru_id') as $existingId) {
            if (preg_match('/^BRL(\d+)$/i', (string) $existingId, $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $next = $maxNum + 1;
        while (self::where('kru_id', 'BRL' . $next)->exists()) {
            $next++;
        }

        return 'BRL' . $next;
    }

    public static function generateUniqueNik(): string
    {
        do {
            $nik = '3578' . str_pad((string) random_int(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);
        } while (self::where('nik', $nik)->exists());

        return $nik;
    }

    /**
     * Cari data kru dasar (placeholder) yang otomatis dibuat saat Super Admin membuat akun Kru Kapal
     * namun biodata & dokumennya belum dilengkapi oleh Staff Crewing.
     */
    public static function findBaselineForCompletion(string $namaLengkap, ?string $email = null): ?self
    {
        $cleanName = self::normalizeName($namaLengkap);
        $cleanEmail = strtolower(trim((string) $email));

        $candidates = self::with('dokumen')
            ->whereNotNull('user_id')
            ->where(function ($q) {
                $q->whereNull('no_hp')->orWhere('no_hp', '');
            })
            ->whereDoesntHave('dokumen')
            ->get();

        if ($cleanEmail !== '') {
            $byEmail = $candidates->first(
                fn (self $k) => ! empty($k->email) && strtolower(trim((string) $k->email)) === $cleanEmail
            );
            if ($byEmail) {
                return $byEmail;
            }
        }

        if ($cleanName !== '') {
            return $candidates->first(fn (self $k) => self::normalizeName($k->nama_lengkap) === $cleanName);
        }

        return null;
    }

    /**
     * Cegah duplikasi ID kru akibat double-submit, retry setelah error jaringan, atau input berulang.
     */
    public static function findExistingDuplicate(
        string $namaLengkap,
        ?string $noHp = null,
        ?string $email = null,
        array $docNumbers = [],
    ): ?self {
        $cleanName = self::normalizeName($namaLengkap);
        if ($cleanName === '') {
            return null;
        }

        $cleanPhone = preg_replace('/[^0-9]/', '', (string) $noHp);
        $cleanEmail = strtolower(trim((string) $email));
        $normalizedDocs = array_values(array_filter(array_map(
            fn ($v) => strtolower(trim((string) $v)),
            $docNumbers
        )));

        $sameNameCrews = self::with('dokumen')
            ->get()
            ->filter(fn (self $k) => self::normalizeName($k->nama_lengkap) === $cleanName);

        foreach ($sameNameCrews as $existing) {
            // Abaikan baseline kosong dari Super Admin (akan dilengkapi in-place)
            if ($existing->user_id !== null && empty($existing->no_hp) && $existing->dokumen->isEmpty()) {
                continue;
            }

            $existingPhone = preg_replace('/[^0-9]/', '', (string) $existing->no_hp);
            if ($cleanPhone !== '' && $existingPhone !== '' && $existingPhone === $cleanPhone) {
                return $existing;
            }

            if ($cleanEmail !== '' && ! empty($existing->email) && strtolower(trim((string) $existing->email)) === $cleanEmail) {
                return $existing;
            }

            if ($normalizedDocs !== []) {
                $existingDocs = $existing->dokumen
                    ->pluck('nomor_dokumen')
                    ->map(fn ($v) => strtolower(trim((string) $v)))
                    ->filter()
                    ->all();
                if (array_intersect($normalizedDocs, $existingDocs) !== []) {
                    return $existing;
                }
            }

            if ($existing->created_at && $existing->created_at->gte(now()->subMinutes(5))) {
                return $existing;
            }
        }

        return null;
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
