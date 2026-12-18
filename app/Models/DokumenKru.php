<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    /**
     * Sinkronkan otomatis status_validasi seluruh dokumen berdasarkan tanggal_kadaluwarsa hari ini.
     */
    public static function syncStatuses(): void
    {
        $today = now()->toDateString();
        $warningLimit = now()->addDays(30)->toDateString();

        static::whereNotNull('tanggal_kadaluwarsa')
            ->whereDate('tanggal_kadaluwarsa', '<', $today)
            ->where('status_validasi', '!=', 'Kedaluwarsa')
            ->update(['status_validasi' => 'Kedaluwarsa']);

        static::whereNotNull('tanggal_kadaluwarsa')
            ->whereDate('tanggal_kadaluwarsa', '>=', $today)
            ->whereDate('tanggal_kadaluwarsa', '<=', $warningLimit)
            ->where('status_validasi', '!=', 'Mendekati Expire')
            ->update(['status_validasi' => 'Mendekati Expire']);

        static::whereNotNull('tanggal_kadaluwarsa')
            ->whereDate('tanggal_kadaluwarsa', '>', $warningLimit)
            ->where('status_validasi', '!=', 'Valid')
            ->update(['status_validasi' => 'Valid']);
    }

    public static function storageDiskName(): string
    {
        return (string) config('filesystems.dokumen_disk', 'public');
    }

    /**
     * @return \Illuminate\Filesystem\FilesystemAdapter
     */
    public static function storageDisk()
    {
        return Storage::disk(static::storageDiskName());
    }

    public static function isRemoteStorage(): bool
    {
        return config('filesystems.disks.' . static::storageDiskName() . '.driver') !== 'local';
    }

    public static function maxUploadKb(): int
    {
        return (int) config('filesystems.vercel_max_upload_kb', 10240);
    }

    public static function maxUploadLabel(): string
    {
        $kb = static::maxUploadKb();

        return $kb >= 1024
            ? rtrim(rtrim(number_format($kb / 1024, 1, '.', ''), '0'), '.') . ' MB'
            : $kb . ' KB';
    }

    public function fileExistsInStorage(): bool
    {
        return ! empty($this->file_path) && static::storageDisk()->exists($this->file_path);
    }

    public function hasPhysicalFile(): bool
    {
        if (empty($this->file_path)) {
            return false;
        }

        // Pada disk remote (mis. Supabase S3), hindari N+1 HEAD request saat merender daftar tabel.
        if (static::isRemoteStorage() && ! app()->runningUnitTests()) {
            return preg_match('/^dokumen\/[A-Za-z0-9]{30,}\.[a-z0-9]+$/i', (string) $this->file_path) === 1;
        }

        return static::storageDisk()->exists($this->file_path);
    }

    public function isImageFile(): bool
    {
        if (empty($this->file_path)) {
            return false;
        }

        $ext = strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
    }

    /**
     * Validasi fleksibel: menerima file nyata (multipart/FormData PDF/JPG/PNG <= 10MB)
     * maupun string nama berkas untuk kompatibilitas payload JSON lama.
     */
    public static function fileValidationRule(Request $request, string $field): array
    {
        if ($request->hasFile($field)) {
            return ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:' . static::maxUploadKb()];
        }

        return ['nullable', 'string', 'max:255'];
    }

    /**
     * Simpan berkas fisik yang diunggah ke disk dokumen aktif dan hapus berkas lama jika diganti.
     */
    public static function storeUploadedOrKeep(
        Request $request,
        string $field,
        ?string $existingPath,
        string $defaultName,
    ): string {
        $diskName = static::storageDiskName();
        $disk = static::storageDisk();

        if ($request->hasFile($field) && $request->file($field)?->isValid()) {
            $stored = $request->file($field)->store('dokumen', $diskName);
            if ($existingPath && $existingPath !== $stored && $disk->exists($existingPath)) {
                $disk->delete($existingPath);
            }

            return $stored;
        }

        $raw = $request->input($field);
        $rawName = is_string($raw) ? trim($raw) : '';

        if ($existingPath) {
            if (
                $rawName !== ''
                && $rawName !== '-'
                && $rawName !== basename($existingPath)
                && ! $disk->exists($existingPath)
            ) {
                return 'dokumen/' . basename($rawName);
            }

            return $existingPath;
        }

        if ($rawName !== '' && $rawName !== '-') {
            return 'dokumen/' . basename($rawName);
        }

        return 'dokumen/' . $defaultName;
    }

    public function deletePhysicalFile(): void
    {
        if ($this->fileExistsInStorage()) {
            static::storageDisk()->delete($this->file_path);
        }
    }
}
