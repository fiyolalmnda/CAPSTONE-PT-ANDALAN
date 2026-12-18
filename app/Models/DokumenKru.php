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

    public function hasPhysicalFile(): bool
    {
        return ! empty($this->file_path) && Storage::disk('public')->exists($this->file_path);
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
            return ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'];
        }

        return ['nullable', 'string', 'max:255'];
    }

    /**
     * Simpan berkas fisik yang diunggah ke disk public/dokumen dan hapus berkas lama jika diganti.
     */
    public static function storeUploadedOrKeep(
        Request $request,
        string $field,
        ?string $existingPath,
        string $defaultName,
    ): string {
        if ($request->hasFile($field) && $request->file($field)?->isValid()) {
            $stored = $request->file($field)->store('dokumen', 'public');
            if ($existingPath && $existingPath !== $stored && Storage::disk('public')->exists($existingPath)) {
                Storage::disk('public')->delete($existingPath);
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
                && ! Storage::disk('public')->exists($existingPath)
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
        if ($this->hasPhysicalFile()) {
            Storage::disk('public')->delete($this->file_path);
        }
    }
}
