<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRoleActor;
use App\Models\CallingKru;
use App\Models\DokumenKru;
use App\Models\Kru;
use App\Models\Notifikasi;
use App\Models\Penempatan;
use App\Models\Posisi;
use App\Support\FormatTanggal;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KruKapalController extends Controller
{
    use ResolvesRoleActor;

    /**
     * Hanya mengembalikan data kru milik akun Kru Kapal yang sedang login.
     * Akun baru yang belum didaftarkan di Data Kru akan mengembalikan null (data kosong).
     */
    protected function resolveKru(): ?Kru
    {
        $authUser = Auth::user();
        if (! $authUser) {
            return null;
        }

        $relations = ['posisi', 'kapalTerakhir', 'dokumen', 'penempatanAktif.kapal', 'penempatanAktif.posisi'];
        $kru = Kru::with($relations)->where('user_id', $authUser->id)->first();
        if ($kru) {
            return $kru;
        }

        // Otomatis tautkan jika Staff Crewing sudah menginput data kru dengan email/nama yang sama (tahan spasi ganda)
        $unlinked = Kru::findUnlinkedForUser($authUser, $relations);

        if ($unlinked) {
            $unlinked->update(['user_id' => $authUser->id, 'email' => $authUser->email]);
            $fresh = $unlinked->fresh($relations);

            if ($fresh && $fresh->penempatanAktif && ! Notifikasi::where('user_id', $authUser->id)->where('kategori', 'onboard')->exists()) {
                $aktif = $fresh->penempatanAktif;
                Notifikasi::sendToUser(
                    $authUser->id,
                    'Anda Dijadwalkan Onboard!',
                    'Anda ditugaskan Onboard di kapal ' . ($aktif->kapal?->nama_kapal ?? '-') . ' sebagai ' . ($aktif->posisi?->nama_posisi ?? '-') . ' efektif ' . FormatTanggal::tanggal($aktif->tanggal_onboard) . ' di ' . ($aktif->pelabuhan_sandar ?? ($aktif->kapal?->lokasi_kapal ?? '-')) . '.',
                    'onboard',
                    '/kru-kapal/jadwal-penugasan'
                );
            }

            return $fresh;
        }

        return null;
    }

    protected function computeValidasiStatus(?string $expiredDate): string
    {
        if (! $expiredDate) {
            return 'Belum Divalidasi';
        }
        $days = (int) now()->startOfDay()->diffInDays(Carbon::parse($expiredDate)->startOfDay(), false);
        if ($days < 0) {
            return 'Kedaluwarsa';
        }
        if ($days <= 60) {
            return 'Mendekati Expire';
        }

        return 'Valid';
    }

    protected function normalizeJenisDokumen(string $jenis): string
    {
        return match ($jenis) {
            'MCU' => 'MCU',
            'Buku Pelaut' => 'Buku Pelaut',
            default => 'Sertifikat',
        };
    }

    public function dashboard(): View
    {
        $authUser = Auth::user();
        $kru = $this->resolveKru();
        $aktif = $kru?->penempatanAktif;

        $docs = $kru?->dokumen ?? collect();
        $sertifDoc = $docs->firstWhere('jenis_dokumen', 'Sertifikat');
        $mcuDoc = $docs->firstWhere('jenis_dokumen', 'MCU');
        $sbDoc = $docs->firstWhere('jenis_dokumen', 'Buku Pelaut');

        $sertifStatus = ! $sertifDoc ? 'Belum Ada' : ($sertifDoc->status_validasi === 'Valid' ? 'Aktif' : $sertifDoc->status_validasi);
        $mcuStatus = ! $mcuDoc ? 'Belum Ada' : ($mcuDoc->status_validasi === 'Valid' ? 'Aktif' : $mcuDoc->status_validasi);
        $sbStatus = ! $sbDoc ? 'Belum Ada' : ($sbDoc->status_validasi === 'Valid' ? 'Lengkap' : $sbDoc->status_validasi);

        return view('roles.kru-kapal.dashboard', [
            'kru' => $kru,
            'aktif' => $aktif,
            'namaKru' => $kru?->nama_lengkap ?? ($authUser?->name ?? 'Kru Kapal'),
            'statusSaatIni' => $kru?->status_kru ?? 'Belum Ada Penugasan',
            'kapalNama' => $aktif?->kapal?->nama_kapal ?? ($kru?->kapalTerakhir?->nama_kapal ?? '-'),
            'posisiNama' => $aktif?->posisi?->nama_posisi ?? ($kru?->posisi?->nama_posisi ?? '-'),
            'tglOnboard' => $aktif?->tanggal_onboard ? FormatTanggal::tanggal($aktif->tanggal_onboard) : '-',
            'rencanaOffboard' => $aktif?->rencana_offboard ? FormatTanggal::tanggal($aktif->rencana_offboard) : '-',
            'sertifStatus' => $sertifStatus,
            'mcuStatus' => $mcuStatus,
            'sbStatus' => $sbStatus,
        ]);
    }

    public function jadwal(): View
    {
        $kru = $this->resolveKru();
        $penempatans = $kru
            ? Penempatan::with(['kapal', 'posisi'])
                ->where('kru_id', $kru->kru_id)
                ->orderByDesc('tanggal_onboard')
                ->get()
            : collect();

        $assignments = $penempatans->values()->map(fn (Penempatan $p, int $idx) => [
            'no' => $idx + 1,
            'kapal' => $p->kapal?->nama_kapal ?? '-',
            'pelabuhan' => $p->pelabuhan_sandar ?? ($p->kapal?->lokasi_kapal ?? '-'),
            'tglOnboard' => FormatTanggal::tanggal($p->tanggal_onboard),
            'tglOffboard' => FormatTanggal::tanggal($p->tanggal_offboard ?? $p->rencana_offboard),
            'status' => in_array($p->status_penempatan, ['Onboard', 'Overstay'], true) ? 'Sedang Berjalan' : 'Selesai Kontrak',
            'rawStatus' => $p->status_penempatan,
        ]);

        return view('roles.kru-kapal.jadwal-penugasan', [
            'kru' => $kru,
            'assignments' => $assignments,
        ]);
    }

    public function dokumen(): View
    {
        $authUser = Auth::user();
        $kru = $this->resolveKru();
        $docs = $kru
            ? DokumenKru::where('kru_id', $kru->kru_id)->latest('created_at')->get()
            : collect();

        $formattedDocs = $docs->map(fn (DokumenKru $d) => [
            'id' => $d->dokumen_id,
            'jenis' => $d->jenis_dokumen,
            'jenisGroup' => $d->jenis_dokumen,
            'nama' => $d->jenis_dokumen,
            'nomor' => $d->nomor_dokumen,
            'instansi' => $d->catatan ?: 'PT Andalan / Instansi Maritim',
            'expired' => FormatTanggal::tanggal($d->tanggal_kadaluwarsa),
            'rawExpired' => $d->tanggal_kadaluwarsa?->format('Y-m-d') ?? '',
            'status' => $d->status_validasi === 'Valid' ? 'Valid Aktif' : $d->status_validasi,
            'file' => $d->file_path ? basename($d->file_path) : 'dokumen_pelaut.pdf',
            'fileUrl' => $d->file_path ? asset('storage/' . $d->file_path) : null,
        ]);

        return view('roles.kru-kapal.dokumen-saya', [
            'kru' => $kru,
            'namaKru' => $kru?->nama_lengkap ?? ($authUser?->name ?? 'Kru Kapal'),
            'posisiKru' => $kru?->posisi?->nama_posisi ?? '-',
            'initialDocs' => $formattedDocs,
        ]);
    }

    public function storeDokumen(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'string'],
            'nomor' => ['required', 'string', 'max:100'],
            'expired' => ['required', 'date'],
            'instansi' => ['nullable', 'string', 'max:255'],
            'file' => ['nullable', 'string', 'max:255'],
        ]);

        $kru = $this->resolveKru();
        $actor = $this->resolveActor('kru-kapal');

        // Jika akun Kru Kapal baru mengunggah dokumen pertama kali sebelum Staff Crewing input biodata
        if (! $kru && $actor) {
            $defaultPosisi = Posisi::where('kode_posisi', 'AB')->first() ?? Posisi::first();
            $nextNumber = 1040 + Kru::count();
            while (Kru::where('kru_id', 'BRL' . $nextNumber)->exists()) {
                $nextNumber++;
            }
            $nik = '3578' . str_pad((string) random_int(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);
            while (Kru::where('nik', $nik)->exists()) {
                $nik = '3578' . str_pad((string) random_int(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);
            }
            $kru = Kru::create([
                'kru_id' => 'BRL' . $nextNumber,
                'user_id' => $actor->id,
                'nik' => $nik,
                'nama_lengkap' => $actor->name,
                'posisi_id' => $defaultPosisi->posisi_id,
                'jenis_kelamin' => 'L',
                'email' => $actor->email,
                'status_kru' => 'Offboard',
            ]);
        }

        if (! $kru) {
            return response()->json(['ok' => false, 'message' => 'Silakan masuk dengan akun Kru Kapal terlebih dahulu.'], 422);
        }

        $jenisEnum = $this->normalizeJenisDokumen($validated['jenis']);
        $statusValidasi = $this->computeValidasiStatus($validated['expired']);

        $doc = DokumenKru::create([
            'kru_id' => $kru->kru_id,
            'jenis_dokumen' => $jenisEnum,
            'nomor_dokumen' => trim($validated['nomor']),
            'tanggal_terbit' => now()->toDateString(),
            'tanggal_kadaluwarsa' => $validated['expired'],
            'file_path' => ! empty($validated['file']) ? ('dokumen/' . basename($validated['file'])) : 'dokumen/berkas_baru.pdf',
            'status_validasi' => $statusValidasi,
            'catatan' => trim($validated['instansi'] ?? ''),
        ]);

        $this->logActivity(
            $actor,
            'CREATE_DOKUMEN',
            'dokumen_kru',
            (string) $doc->dokumen_id,
            "{$kru->nama_lengkap} menambahkan dokumen {$doc->jenis_dokumen} ({$doc->nomor_dokumen})"
        );

        Notifikasi::sendToRole(
            'staff-crewing',
            'Dokumen Baru Diunggah Kru',
            "{$kru->nama_lengkap} mengunggah dokumen {$doc->jenis_dokumen} ({$doc->nomor_dokumen}, status: {$doc->status_validasi}).",
            'dokumen',
            '/staff-crewing/dokumen'
        );

        if ($doc->jenis_dokumen === 'MCU') {
            Notifikasi::sendToRole(
                'head-support',
                'Pembaruan Dokumen MCU Kru',
                "{$kru->nama_lengkap} mengunggah dokumen MCU ({$doc->nomor_dokumen}, status: {$doc->status_validasi}).",
                'dokumen',
                '/head-support/monitoring-mcu'
            );
        }

        return response()->json([
            'ok' => true,
            'message' => 'Dokumen baru berhasil disimpan ke database.',
            'doc' => [
                'id' => $doc->dokumen_id,
                'jenis' => $doc->jenis_dokumen,
                'jenisGroup' => $doc->jenis_dokumen,
                'nama' => $doc->jenis_dokumen,
                'nomor' => $doc->nomor_dokumen,
                'instansi' => $doc->catatan ?: 'PT Andalan / Instansi Maritim',
                'expired' => FormatTanggal::tanggal($doc->tanggal_kadaluwarsa),
                'rawExpired' => $doc->tanggal_kadaluwarsa?->format('Y-m-d') ?? '',
                'status' => $doc->status_validasi === 'Valid' ? 'Valid Aktif' : $doc->status_validasi,
                'file' => basename($doc->file_path ?? 'berkas_baru.pdf'),
            ],
        ], 201);
    }

    public function updateDokumen(Request $request, DokumenKru $dokumen): JsonResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'string'],
            'nomor' => ['required', 'string', 'max:100'],
            'expired' => ['required', 'date'],
            'instansi' => ['nullable', 'string', 'max:255'],
            'file' => ['nullable', 'string', 'max:255'],
        ]);

        $kru = $this->resolveKru();
        if ($kru && $dokumen->kru_id !== $kru->kru_id) {
            return response()->json(['ok' => false, 'message' => 'Anda tidak berhak mengubah dokumen milik pelaut lain.'], 403);
        }

        $jenisEnum = $this->normalizeJenisDokumen($validated['jenis']);

        $dokumen->update([
            'jenis_dokumen' => $jenisEnum,
            'nomor_dokumen' => trim($validated['nomor']),
            'tanggal_kadaluwarsa' => $validated['expired'],
            'file_path' => ! empty($validated['file']) ? ('dokumen/' . basename($validated['file'])) : $dokumen->file_path,
            'status_validasi' => $this->computeValidasiStatus($validated['expired']),
            'catatan' => trim($validated['instansi'] ?? ''),
        ]);

        $actor = $this->resolveActor('kru-kapal');
        $this->logActivity(
            $actor,
            'UPDATE_DOKUMEN',
            'dokumen_kru',
            (string) $dokumen->dokumen_id,
            "Memperbarui dokumen {$dokumen->jenis_dokumen} ({$dokumen->nomor_dokumen})"
        );

        $dokumen->load('kru');
        $kruNama = $dokumen->kru?->nama_lengkap ?? ($actor?->name ?? 'Kru Kapal');
        Notifikasi::sendToRole(
            'staff-crewing',
            'Dokumen Diperbarui oleh Kru',
            "{$kruNama} memperbarui dokumen {$dokumen->jenis_dokumen} ({$dokumen->nomor_dokumen}, status: {$dokumen->status_validasi}).",
            'dokumen',
            '/staff-crewing/dokumen'
        );

        if ($dokumen->jenis_dokumen === 'MCU') {
            Notifikasi::sendToRole(
                'head-support',
                'Pembaruan Dokumen MCU Kru',
                "{$kruNama} memperbarui dokumen MCU ({$dokumen->nomor_dokumen}, status: {$dokumen->status_validasi}).",
                'dokumen',
                '/head-support/monitoring-mcu'
            );
        }

        return response()->json([
            'ok' => true,
            'message' => 'Perubahan dokumen berhasil disimpan.',
            'doc' => [
                'id' => $dokumen->dokumen_id,
                'jenis' => $dokumen->jenis_dokumen,
                'jenisGroup' => $dokumen->jenis_dokumen,
                'nama' => $dokumen->jenis_dokumen,
                'nomor' => $dokumen->nomor_dokumen,
                'instansi' => $dokumen->catatan ?: 'PT Andalan / Instansi Maritim',
                'expired' => FormatTanggal::tanggal($dokumen->tanggal_kadaluwarsa),
                'rawExpired' => $dokumen->tanggal_kadaluwarsa?->format('Y-m-d') ?? '',
                'status' => $dokumen->status_validasi === 'Valid' ? 'Valid Aktif' : $dokumen->status_validasi,
                'file' => basename($dokumen->file_path ?? 'dokumen_pelaut.pdf'),
            ],
        ]);
    }

    public function destroyDokumen(DokumenKru $dokumen): JsonResponse
    {
        $kru = $this->resolveKru();
        if ($kru && $dokumen->kru_id !== $kru->kru_id) {
            return response()->json(['ok' => false, 'message' => 'Anda tidak berhak menghapus dokumen milik pelaut lain.'], 403);
        }

        $id = (string) $dokumen->dokumen_id;
        $label = "{$dokumen->jenis_dokumen} ({$dokumen->nomor_dokumen})";
        $dokumen->delete();

        $actor = $this->resolveActor('kru-kapal');
        $this->logActivity(
            $actor,
            'DELETE_DOKUMEN',
            'dokumen_kru',
            $id,
            "Menghapus dokumen pelaut {$label}"
        );

        return response()->json([
            'ok' => true,
            'message' => 'Dokumen berhasil dihapus dari database.',
        ]);
    }

    protected function formatWaRaw(?string $phone): string
    {
        $clean = preg_replace('/[^0-9]/', '', (string) $phone);
        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }

        return $clean;
    }

    public function profil(): View
    {
        $authUser = Auth::user();
        $kru = $this->resolveKru();
        $displayName = $kru?->nama_lengkap ?? ($authUser?->name ?? 'Kru Kapal');
        $parts = preg_split('/\s+/', trim($displayName));
        $initials = strtoupper(substr($parts[0] ?? 'K', 0, 1) . substr($parts[1] ?? ($parts[0] ?? 'K'), 0, 1));
        $emailAkun = $authUser?->email ?? ($kru?->email ?? '-');

        $ttl = ($kru?->tempat_lahir || $kru?->tanggal_lahir)
            ? trim(($kru?->tempat_lahir ? $kru->tempat_lahir . ', ' : '') . ($kru?->tanggal_lahir ? FormatTanggal::tanggal($kru->tanggal_lahir) : ''))
            : '-';

        $profileData = [
            'tempat_lahir' => $kru?->tempat_lahir ?? '',
            'tanggal_lahir' => $kru?->tanggal_lahir?->format('Y-m-d') ?? '',
            'ttl_display' => $ttl,
            'no_hp' => $kru?->no_hp ?? '',
            'nik_nama' => $kru?->nik_nama ?? '',
            'nik_hubungan' => $kru?->nik_hubungan ?? '',
            'nik_telp' => $kru?->nik_telp ?? '',
            'nama_bank' => $kru?->nama_bank ?? '',
            'no_rekening' => $kru?->no_rekening ?? '',
            'domisili' => $kru?->domisili ?: ($kru?->alamat ?? ''),
            'email' => $emailAkun,
        ];

        return view('roles.kru-kapal.profil-pelaut', [
            'kru' => $kru,
            'namaKru' => $displayName,
            'posisiKru' => $kru?->posisi?->nama_posisi ?? 'Belum Ditentukan',
            'statusKru' => $kru?->status_kru ?? 'Belum Ada Penugasan',
            'emailAkun' => $emailAkun,
            'initials' => $initials,
            'ttl' => $ttl,
            'profileData' => $profileData,
        ]);
    }

    public function updateProfil(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'nik_nama' => ['nullable', 'string', 'max:150'],
            'nik_hubungan' => ['nullable', 'string', 'max:50'],
            'nik_telp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'nama_bank' => ['nullable', 'string', 'max:50'],
            'no_rekening' => ['nullable', 'string', 'max:30'],
            'domisili' => ['nullable', 'string', 'max:200'],
        ], [
            'no_hp.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'nik_telp.regex' => 'No. telepon darurat hanya boleh berisi angka.',
        ]);

        $authUser = Auth::user();
        $kru = $this->resolveKru();
        $actor = $this->resolveActor('kru-kapal');

        if (! $kru && $authUser) {
            $defaultPosisi = Posisi::where('kode_posisi', 'AB')->first() ?? Posisi::first();
            $nextNumber = 1040 + Kru::count();
            while (Kru::where('kru_id', 'BRL' . $nextNumber)->exists()) {
                $nextNumber++;
            }
            $nik = '3578' . str_pad((string) random_int(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);
            while (Kru::where('nik', $nik)->exists()) {
                $nik = '3578' . str_pad((string) random_int(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);
            }
            $kru = Kru::create([
                'kru_id' => 'BRL' . $nextNumber,
                'user_id' => $authUser->id,
                'nik' => $nik,
                'nama_lengkap' => Kru::cleanDisplayName($authUser->name),
                'posisi_id' => $defaultPosisi->posisi_id,
                'jenis_kelamin' => 'L',
                'email' => $authUser->email,
                'status_kru' => 'Offboard',
            ]);
        }

        if (! $kru) {
            return response()->json(['ok' => false, 'message' => 'Silakan masuk dengan akun Kru Kapal terlebih dahulu.'], 422);
        }

        $cleanDomisili = trim((string) ($validated['domisili'] ?? ''));
        $cleanNoHp = trim((string) ($validated['no_hp'] ?? ''));
        $cleanTempat = trim((string) ($validated['tempat_lahir'] ?? ''));
        $cleanTglLahir = ! empty($validated['tanggal_lahir']) ? $validated['tanggal_lahir'] : null;
        $cleanNikNama = trim((string) ($validated['nik_nama'] ?? ''));
        $cleanNikHub = trim((string) ($validated['nik_hubungan'] ?? ''));
        $cleanNikTelp = trim((string) ($validated['nik_telp'] ?? ''));
        $cleanBank = trim((string) ($validated['nama_bank'] ?? ''));
        $cleanRek = trim((string) ($validated['no_rekening'] ?? ''));

        $oldNoHp = $kru->no_hp;
        $oldDomisili = $kru->domisili;

        // Email akun tidak pernah diubah dari form edit profil ini
        $kru->update([
            'tempat_lahir' => $cleanTempat !== '' ? $cleanTempat : null,
            'tanggal_lahir' => $cleanTglLahir,
            'no_hp' => $cleanNoHp !== '' ? $cleanNoHp : null,
            'nik_nama' => $cleanNikNama !== '' ? $cleanNikNama : null,
            'nik_hubungan' => $cleanNikHub !== '' ? $cleanNikHub : null,
            'nik_telp' => $cleanNikTelp !== '' ? $cleanNikTelp : null,
            'nama_bank' => $cleanBank !== '' ? $cleanBank : null,
            'no_rekening' => $cleanRek !== '' ? $cleanRek : null,
            'domisili' => $cleanDomisili !== '' ? $cleanDomisili : null,
            'alamat' => $cleanDomisili !== '' ? $cleanDomisili : null,
        ]);

        // Sinkronkan nomor WA pada Calling Kru milik kru ini agar Crewing Executive langsung memakai nomor terbaru
        if ($cleanNoHp !== '') {
            $waRaw = $this->formatWaRaw($cleanNoHp);
            if ($waRaw !== '') {
                CallingKru::where('kru_id', $kru->kru_id)
                    ->where('status_calling', '!=', 'Dibatalkan')
                    ->update(['no_wa' => $waRaw]);
            }
        }

        $kru->refresh();

        $changedParts = [];
        if ($oldNoHp !== $kru->no_hp) {
            $changedParts[] = 'No. Telepon';
        }
        if ($oldDomisili !== $kru->domisili) {
            $changedParts[] = 'Domisili';
        }
        $detailInfo = ! empty($changedParts)
            ? ' (' . implode(', ', $changedParts) . ' diperbarui)'
            : ' (biodata/kontak darurat/rekening diperbarui)';

        $this->logActivity(
            $actor,
            'UPDATE_PROFIL_KRU',
            'kru',
            $kru->kru_id,
            "{$kru->nama_lengkap} memperbarui profil pelaut{$detailInfo}"
        );

        Notifikasi::sendToRole(
            'staff-crewing',
            'Profil Kru Diperbarui',
            "{$kru->nama_lengkap} memperbarui data profil pelaut{$detailInfo}. Data pada Master Kru sudah tersinkron otomatis.",
            'sistem',
            '/staff-crewing/kru'
        );

        $ttl = ($kru->tempat_lahir || $kru->tanggal_lahir)
            ? trim(($kru->tempat_lahir ? $kru->tempat_lahir . ', ' : '') . ($kru->tanggal_lahir ? FormatTanggal::tanggal($kru->tanggal_lahir) : ''))
            : '-';

        return response()->json([
            'ok' => true,
            'message' => 'Profil berhasil diperbarui dan tersinkron ke seluruh sistem.',
            'profile' => [
                'tempat_lahir' => $kru->tempat_lahir ?? '',
                'tanggal_lahir' => $kru->tanggal_lahir?->format('Y-m-d') ?? '',
                'ttl_display' => $ttl,
                'no_hp' => $kru->no_hp ?? '',
                'nik_nama' => $kru->nik_nama ?? '',
                'nik_hubungan' => $kru->nik_hubungan ?? '',
                'nik_telp' => $kru->nik_telp ?? '',
                'nama_bank' => $kru->nama_bank ?? '',
                'no_rekening' => $kru->no_rekening ?? '',
                'domisili' => $kru->domisili ?: ($kru->alamat ?? ''),
                'email' => $authUser?->email ?? ($kru->email ?? '-'),
            ],
        ]);
    }
}
