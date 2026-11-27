<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRoleActor;
use App\Models\CallingKru;
use App\Models\CrewChange;
use App\Models\CrewChangeDetail;
use App\Models\DokumenKru;
use App\Models\Kapal;
use App\Models\Kru;
use App\Models\Notifikasi;
use App\Models\Penempatan;
use App\Models\Posisi;
use App\Models\Role;
use App\Models\User;
use App\Support\FormatTanggal;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffCrewingController extends Controller
{
    use ResolvesRoleActor;

    protected function resolvePosisi(?string $label): Posisi
    {
        if ($label) {
            $needle = strtolower(trim($label));
            $match = Posisi::all()->first(function (Posisi $p) use ($needle) {
                $nama = strtolower($p->nama_posisi);
                $kode = strtolower($p->kode_posisi);

                return $nama === $needle
                    || $kode === $needle
                    || str_contains($nama, $needle)
                    || str_contains($needle, $nama)
                    || ($needle === 'deck cadet' && $kode === 'cdt')
                    || ($needle === '2nd engineer' && $kode === '2e')
                    || ($needle === '3rd engineer' && $kode === '3e')
                    || ($needle === '2nd officer' && $kode === '2o')
                    || ($needle === 'master / nakhoda' && $kode === 'mas');
            });
            if ($match) {
                return $match;
            }
        }

        return Posisi::where('kode_posisi', 'AB')->first() ?? Posisi::firstOrFail();
    }

    protected function normalizeAlasan(?string $alasan): ?string
    {
        if (! $alasan) {
            return null;
        }
        $clean = trim($alasan);
        if (in_array($clean, ['Cuti', 'Selesai Kontrak', 'Sakit'], true)) {
            return $clean;
        }
        $lower = strtolower($clean);
        if (str_contains($lower, 'cuti')) {
            return 'Cuti';
        }
        if (str_contains($lower, 'sakit') || str_contains($lower, 'medis')) {
            return 'Sakit';
        }

        return 'Selesai Kontrak';
    }

    protected function normalizeJenisDokumen(string $jenis): string
    {
        return match ($jenis) {
            'MCU' => 'MCU',
            'Buku Pelaut' => 'Buku Pelaut',
            default => 'Sertifikat',
        };
    }

    protected function computeDocValidasi(?string $expiredDate): string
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

    protected function formatCrewRow(Kru $k): array
    {
        $parts = preg_split('/\s+/', trim($k->nama_lengkap));
        $initials = strtoupper(substr($parts[0] ?? 'K', 0, 1) . substr($parts[1] ?? ($parts[0] ?? 'R'), 0, 1));
        $colors = ['bg-sky-100 text-sky-700', 'bg-cyan-100 text-cyan-700', 'bg-blue-100 text-blue-700', 'bg-indigo-100 text-indigo-700'];
        $color = $colors[crc32($k->kru_id) % count($colors)];

        $sertif = $k->dokumen->firstWhere('jenis_dokumen', 'Sertifikat');
        $mcu = $k->dokumen->firstWhere('jenis_dokumen', 'MCU');
        $sb = $k->dokumen->firstWhere('jenis_dokumen', 'Buku Pelaut');

        $allDocs = collect([$sertif, $mcu, $sb])->filter();
        $expiredDoc = $allDocs->first(fn ($d) => $d->status_validasi === 'Kedaluwarsa' || ($d->tanggal_kadaluwarsa && FormatTanggal::sisaHari($d->tanggal_kadaluwarsa) < 0));
        $warningDoc = $allDocs->first(fn ($d) => $d->status_validasi === 'Mendekati Expire' || ($d->tanggal_kadaluwarsa && FormatTanggal::sisaHari($d->tanggal_kadaluwarsa) <= 60));

        if ($allDocs->isEmpty()) {
            $statusDok = 'Belum Lengkap';
            $alertType = 'warning';
            $alertTitle = 'Dokumen Belum Lengkap';
            $alertDesc = 'Sertifikat, MCU, atau Buku Pelaut belum diunggah';
        } elseif ($expiredDoc) {
            $statusDok = 'Kedaluwarsa';
            $alertType = 'expired';
            $alertTitle = $expiredDoc->jenis_dokumen . ' Kedaluwarsa!';
            $days = abs((int) FormatTanggal::sisaHari($expiredDoc->tanggal_kadaluwarsa));
            $alertDesc = 'Masa berlaku habis sejak ' . FormatTanggal::tanggal($expiredDoc->tanggal_kadaluwarsa) . " (Lewat {$days} hari)";
        } elseif ($warningDoc) {
            $statusDok = 'Segera Berakhir';
            $alertType = 'warning';
            $alertTitle = $warningDoc->jenis_dokumen . ' Segera Berakhir';
            $days = max(0, (int) FormatTanggal::sisaHari($warningDoc->tanggal_kadaluwarsa));
            $alertDesc = 'Berlaku hingga ' . FormatTanggal::tanggal($warningDoc->tanggal_kadaluwarsa) . " ({$days} hari lagi)";
        } else {
            $statusDok = 'Lengkap & Valid';
            $alertType = 'valid';
            $alertTitle = 'Seluruh Dokumen Memenuhi Syarat';
            $alertDesc = 'Sertifikat, MCU, dan Buku Pelaut aktif terverifikasi';
        }

        return [
            'id' => $k->kru_id,
            'nama' => $k->nama_lengkap,
            'email' => $k->email ?: '',
            'initials' => $initials,
            'color' => $color,
            'posisi' => $k->posisi?->nama_posisi ?? '-',
            'kontak' => $k->no_hp ?: '-',
            'domisili' => $k->domisili ?: ($k->alamat ?: '-'),
            'status_kru' => $k->status_kru,
            'sertif_nomor' => $sertif?->nomor_dokumen ?? '-',
            'sertif_exp' => $sertif?->tanggal_kadaluwarsa ? FormatTanggal::tanggal($sertif->tanggal_kadaluwarsa) : '-',
            'sertif_exp_raw' => $sertif?->tanggal_kadaluwarsa?->format('Y-m-d') ?? '',
            'sertif_file' => $sertif?->file_path ? basename($sertif->file_path) : '-',
            'mcu_nomor' => $mcu?->nomor_dokumen ?? '-',
            'mcu_exp' => $mcu?->tanggal_kadaluwarsa ? FormatTanggal::tanggal($mcu->tanggal_kadaluwarsa) : '-',
            'mcu_exp_raw' => $mcu?->tanggal_kadaluwarsa?->format('Y-m-d') ?? '',
            'mcu_file' => $mcu?->file_path ? basename($mcu->file_path) : '-',
            'seaman_book_nomor' => $sb?->nomor_dokumen ?? '-',
            'seaman_book_exp' => $sb?->tanggal_kadaluwarsa ? FormatTanggal::tanggal($sb->tanggal_kadaluwarsa) : '-',
            'seaman_book_exp_raw' => $sb?->tanggal_kadaluwarsa?->format('Y-m-d') ?? '',
            'seaman_book_file' => $sb?->file_path ? basename($sb->file_path) : '-',
            'statusDokumen' => $statusDok,
            'alertType' => $alertType,
            'alertTitle' => $alertTitle,
            'alertDesc' => $alertDesc,
        ];
    }

    protected function mapRosterStatusToUi(string $dbStatus): array
    {
        return match ($dbStatus) {
            'Draft' => ['Draf', 'bg-slate-100 text-slate-700 border-slate-200'],
            'Menunggu Review' => ['Review Manager', 'bg-sky-50 text-sky-700 border-sky-100'],
            'Perlu Revisi' => ['Perlu Revisi', 'bg-rose-50 text-rose-700 border-rose-100'],
            'Disetujui Manager' => ['Approval Executive', 'bg-amber-50 text-amber-700 border-amber-100'],
            'Diterbitkan SPM' => ['Disetujui', 'bg-emerald-50 text-emerald-700 border-emerald-100'],
            default => [$dbStatus, 'bg-slate-100 text-slate-700 border-slate-200'],
        };
    }

    protected function formatCrewChangeForRoster(CrewChange $cc): array
    {
        [$uiStatus, $badgeClass] = $this->mapRosterStatusToUi($cc->status_crew_change);
        $rawDate = $cc->tanggal_rencana?->format('Y-m-d') ?? now()->format('Y-m-d');
        $bulanKey = $cc->tanggal_rencana?->format('Y-m') ?? now()->format('Y-m');
        $months = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
        $mIdx = (int) ($cc->tanggal_rencana?->format('n') ?? now()->format('n'));
        $bulanLabel = $months[$mIdx] . ' ' . ($cc->tanggal_rencana?->format('Y') ?? now()->format('Y'));

        $crews = $cc->details->map(function (CrewChangeDetail $d) {
            $isReplace = $d->tipe_perubahan === 'Pergantian' && $d->kru_turun_id && $d->kru_naik_id;
            $activeKru = $d->kruNaik ?? $d->kruTurun;
            $sb = $activeKru?->dokumen?->firstWhere('jenis_dokumen', 'Buku Pelaut');
            $mcu = $activeKru?->dokumen?->firstWhere('jenis_dokumen', 'MCU');

            return [
                'posisi' => $d->posisi?->nama_posisi ?? '-',
                'dept' => strtolower($d->posisi?->departemen ?? 'deck'),
                'nama' => $d->kruTurun?->nama_lengkap ?? ($d->kruNaik?->nama_lengkap ?? ($d->catatan ?: '-')),
                'diganti' => $isReplace,
                'kruPengganti' => $d->kruNaik?->nama_lengkap ?? '',
                'posisiPengganti' => $d->posisi?->nama_posisi ?? '-',
                'kruOffboard' => $d->kruTurun?->nama_lengkap ?? '-',
                'kruOnboard' => $d->kruNaik?->nama_lengkap ?? ($d->catatan ?: '-'),
                'alasan' => $d->alasan ?? '',
                'seamanBook' => $sb?->nomor_dokumen ?? '-',
                'mcu' => $mcu ? ($mcu->status_validasi === 'Valid' ? 'Fit to Sea Duty' : $mcu->status_validasi) : 'Belum Ada',
            ];
        })->values()->all();

        $nahkodaDetail = $cc->details->first(
            fn (CrewChangeDetail $d) => ($d->posisi?->kode_posisi === 'MAS') || strtolower($d->posisi?->nama_posisi ?? '') === 'nahkoda'
        );
        $nahkodaName = $nahkodaDetail
            ? ($nahkodaDetail->kruNaik?->nama_lengkap ?? ($nahkodaDetail->catatan ?: null))
            : null;

        return [
            'id' => $cc->cc_id,
            'kapal' => $cc->kapal?->nama_kapal ?? '-',
            'kapal_id' => $cc->kapal_id,
            'kapasitasKapal' => (int) ($cc->kapal?->kapasitas_kru ?? 0),
            'nahkoda' => $nahkodaName,
            'master' => $nahkodaName,
            'pelabuhan' => $cc->pelabuhan,
            'tanggal' => FormatTanggal::tanggal($cc->tanggal_rencana),
            'rawDate' => $rawDate,
            'bulan' => $bulanKey,
            'bulanLabel' => $bulanLabel,
            'durasi' => '6 Bulan',
            'alasan' => $cc->details->first()?->alasan ?? $cc->jenis_cc,
            'catatan' => $cc->catatan_manager ?: ($cc->catatan_staff ?: ''),
            'catatanStaff' => $cc->catatan_staff ?: '',
            'catatanManager' => $cc->catatan_manager ?: '',
            'status' => $uiStatus,
            'dbStatus' => $cc->status_crew_change,
            'badgeClass' => $badgeClass,
            'crews' => $crews,
        ];
    }

    public function dashboard(): View
    {
        $totalKru = Kru::count();
        $kruOnboard = Kru::whereIn('status_kru', ['Onboard', 'Overstay'])->count();
        $kruOffboard = Kru::whereIn('status_kru', ['Offboard', 'Cuti', 'Wishlist Rejoin'])->count();

        $activePlacements = Penempatan::with(['kru.posisi', 'kapal', 'posisi'])
            ->whereIn('status_penempatan', ['Onboard', 'Overstay'])
            ->orderBy('rencana_offboard')
            ->get();

        $mendekatiOffboard = $activePlacements->filter(function (Penempatan $p) {
            $days = FormatTanggal::sisaHari($p->rencana_offboard);

            return $days !== null && $days <= 30;
        })->count();

        $plottingPendingCount = CrewChange::where('status_crew_change', 'Menunggu Review')->count();

        $dokumenPerluTindak = DokumenKru::with(['kru.posisi', 'kru.penempatanAktif.kapal', 'kru.kapalTerakhir'])
            ->whereIn('status_validasi', ['Kedaluwarsa', 'Mendekati Expire', 'Belum Divalidasi'])
            ->orderBy('tanggal_kadaluwarsa')
            ->get();

        $dokumenList = $dokumenPerluTindak->values()->map(function (DokumenKru $d, int $idx) {
            $statusUi = match ($d->status_validasi) {
                'Kedaluwarsa' => 'Kedaluwarsa',
                'Mendekati Expire' => 'Segera Berakhir',
                default => 'Perlu Review',
            };
            $badge = match ($d->status_validasi) {
                'Kedaluwarsa' => 'bg-rose-50 text-rose-700 border-rose-200',
                'Mendekati Expire' => 'bg-amber-50 text-amber-700 border-amber-200',
                default => 'bg-sky-50 text-sky-700 border-sky-200',
            };

            return [
                'no' => $idx + 1,
                'nama' => $d->kru?->nama_lengkap ?? '-',
                'kapal' => $d->kru?->penempatanAktif?->kapal?->nama_kapal ?? ($d->kru?->kapalTerakhir?->nama_kapal ?? '-'),
                'posisi' => $d->kru?->posisi?->nama_posisi ?? '-',
                'jenis' => $d->jenis_dokumen,
                'tgl' => FormatTanggal::tanggal($d->tanggal_kadaluwarsa),
                'sisa' => FormatTanggal::labelSisaHari($d->tanggal_kadaluwarsa),
                'status' => $statusUi,
                'badge' => $badge,
            ];
        });

        $offboardList = $activePlacements->values()->map(fn (Penempatan $p, int $idx) => [
            'no' => $idx + 1,
            'nama' => $p->kru?->nama_lengkap ?? '-',
            'kapal' => $p->kapal?->nama_kapal ?? '-',
            'posisi' => $p->posisi?->nama_posisi ?? '-',
            'tgl' => FormatTanggal::tanggal($p->rencana_offboard),
            'sisa' => FormatTanggal::labelSisaHari($p->rencana_offboard),
        ]);

        $plottingList = CrewChangeDetail::with(['crewChange.kapal', 'kruNaik', 'kruTurun', 'posisi'])
            ->latest('detail_id')
            ->take(10)
            ->get()
            ->values()
            ->map(function (CrewChangeDetail $d, int $idx) {
                $st = $d->crewChange?->status_crew_change ?? 'Draft';
                $label = match ($st) {
                    'Menunggu Review' => 'Menunggu Persetujuan',
                    'Disetujui Manager', 'Diterbitkan SPM' => 'Disetujui',
                    'Perlu Revisi' => 'Perlu Revisi',
                    default => 'Draf Plotting',
                };
                $badge = match ($st) {
                    'Menunggu Review' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'Disetujui Manager', 'Diterbitkan SPM' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'Perlu Revisi' => 'bg-purple-50 text-purple-700 border-purple-200',
                    default => 'bg-sky-50 text-sky-700 border-sky-200',
                };

                return [
                    'no' => $idx + 1,
                    'nama' => $d->kruNaik?->nama_lengkap ?? ($d->kruTurun?->nama_lengkap ?? ($d->catatan ?: '-')),
                    'posisi' => $d->posisi?->nama_posisi ?? '-',
                    'kapal' => $d->crewChange?->kapal?->nama_kapal ?? '-',
                    'tgl' => FormatTanggal::tanggal($d->crewChange?->tanggal_rencana),
                    'status' => $label,
                    'badge' => $badge,
                ];
            });

        $onboardPct = $totalKru > 0 ? round(($kruOnboard / $totalKru) * 100, 1) : 0;
        $offboardPct = $totalKru > 0 ? round(($kruOffboard / $totalKru) * 100, 1) : 0;

        $mcuExpiring = $dokumenPerluTindak->where('jenis_dokumen', 'MCU')->count();
        $sbExpiring = $dokumenPerluTindak->where('jenis_dokumen', 'Buku Pelaut')->count();
        $sertifExpiring = $dokumenPerluTindak->where('jenis_dokumen', 'Sertifikat')->count();

        return view('roles.staff-crewing.dashboard', [
            'totalKru' => $totalKru,
            'kruOnboard' => $kruOnboard,
            'kruOffboard' => $kruOffboard,
            'onboardPct' => number_format($onboardPct, 1, ',', '.'),
            'offboardPct' => number_format($offboardPct, 1, ',', '.'),
            'mendekatiOffboard' => $mendekatiOffboard,
            'plottingPendingCount' => $plottingPendingCount,
            'dokumenList' => $dokumenList,
            'offboardList' => $offboardList,
            'plottingList' => $plottingList,
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
            'posisiNames' => Posisi::orderBy('posisi_id')->pluck('nama_posisi'),
            'docChartCounts' => [$mcuExpiring, $sbExpiring, $sertifExpiring],
        ]);
    }

    public function kru(): View
    {
        $crews = Kru::with(['posisi', 'dokumen'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Kru $k) => $this->formatCrewRow($k))
            ->values();

        return view('roles.staff-crewing.kru', [
            'initialCrews' => $crews,
            'posisiList' => Posisi::orderBy('posisi_id')->get(),
        ]);
    }

    public function storeKru(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'posisi' => ['nullable', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'domisili' => ['required', 'string', 'max:200'],
            'email' => ['nullable', 'email', 'max:150'],
            'sertif_nomor' => ['required', 'string', 'max:100'],
            'sertif_exp' => ['required', 'date'],
            'sertif_file' => ['nullable', 'string', 'max:255'],
            'mcu_nomor' => ['required', 'string', 'max:100'],
            'mcu_exp' => ['required', 'date'],
            'mcu_file' => ['nullable', 'string', 'max:255'],
            'seaman_book_nomor' => ['required', 'string', 'max:100'],
            'seaman_book_exp' => ['required', 'date'],
            'seaman_book_file' => ['nullable', 'string', 'max:255'],
        ], [
            'kontak.regex' => 'Nomor telepon hanya boleh berisi angka.',
        ]);

        $posisiLabel = $validated['posisi'] ?? $validated['jabatan'] ?? null;
        if (! $posisiLabel) {
            return response()->json(['ok' => false, 'message' => 'Posisi wajib dipilih.'], 422);
        }
        $posisi = $this->resolvePosisi($posisiLabel);

        $kru = DB::transaction(function () use ($validated, $posisi) {
            $nextNumber = 1040 + Kru::count();
            while (Kru::where('kru_id', 'BRL' . $nextNumber)->exists()) {
                $nextNumber++;
            }
            $kruId = 'BRL' . $nextNumber;
            $nik = '3578' . str_pad((string) random_int(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);
            while (Kru::where('nik', $nik)->exists()) {
                $nik = '3578' . str_pad((string) random_int(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);
            }

            // Otomatis tautkan ke akun Kru Kapal yang sudah dibuat Super Admin jika email/nama cocok (tahan spasi ganda)
            $cleanNama = Kru::cleanDisplayName($validated['nama_lengkap']);
            $matchedUser = Kru::findMatchingKruUser($cleanNama, $validated['email'] ?? null);

            $kru = Kru::create([
                'kru_id' => $kruId,
                'user_id' => $matchedUser?->id,
                'nik' => $nik,
                'nama_lengkap' => $cleanNama,
                'posisi_id' => $posisi->posisi_id,
                'jenis_kelamin' => 'L',
                'domisili' => trim($validated['domisili']),
                'alamat' => trim($validated['domisili']),
                'no_hp' => trim($validated['kontak']),
                'email' => ! empty($validated['email']) ? strtolower(trim($validated['email'])) : ($matchedUser?->email ?? null),
                'status_kru' => 'Offboard',
            ]);

            DokumenKru::create([
                'kru_id' => $kru->kru_id,
                'jenis_dokumen' => 'Sertifikat',
                'nomor_dokumen' => trim($validated['sertif_nomor']),
                'tanggal_terbit' => now()->toDateString(),
                'tanggal_kadaluwarsa' => $validated['sertif_exp'],
                'file_path' => 'dokumen/' . basename(($validated['sertif_file'] ?? '') ?: 'sertifikat.pdf'),
                'status_validasi' => $this->computeDocValidasi($validated['sertif_exp']),
            ]);

            DokumenKru::create([
                'kru_id' => $kru->kru_id,
                'jenis_dokumen' => 'MCU',
                'nomor_dokumen' => trim($validated['mcu_nomor']),
                'tanggal_terbit' => now()->toDateString(),
                'tanggal_kadaluwarsa' => $validated['mcu_exp'],
                'file_path' => 'dokumen/' . basename(($validated['mcu_file'] ?? '') ?: 'mcu.pdf'),
                'status_validasi' => $this->computeDocValidasi($validated['mcu_exp']),
            ]);

            DokumenKru::create([
                'kru_id' => $kru->kru_id,
                'jenis_dokumen' => 'Buku Pelaut',
                'nomor_dokumen' => trim($validated['seaman_book_nomor']),
                'tanggal_terbit' => now()->toDateString(),
                'tanggal_kadaluwarsa' => $validated['seaman_book_exp'],
                'file_path' => 'dokumen/' . basename(($validated['seaman_book_file'] ?? '') ?: 'buku_pelaut.pdf'),
                'status_validasi' => $this->computeDocValidasi($validated['seaman_book_exp']),
            ]);

            return $kru->load(['posisi', 'dokumen']);
        });

        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'CREATE_KRU', 'kru', $kru->kru_id, "Menambahkan data kru baru {$kru->nama_lengkap} ({$posisi->nama_posisi})");

        if ($kru->user_id) {
            Notifikasi::sendToKru(
                $kru,
                'Profil Pelaut Terdaftar',
                "Data pelaut Anda ({$posisi->nama_posisi}) telah didaftarkan oleh Staff Crewing ke sistem PT Andalan.",
                'sistem',
                '/kru-kapal/profil-pelaut'
            );
        }

        foreach ($kru->dokumen as $dok) {
            if (in_array($dok->status_validasi, ['Kedaluwarsa', 'Mendekati Expire'], true)) {
                Notifikasi::sendToKru(
                    $kru,
                    "Peringatan Dokumen {$dok->jenis_dokumen}",
                    "Dokumen {$dok->jenis_dokumen} ({$dok->nomor_dokumen}) berstatus {$dok->status_validasi} (" . FormatTanggal::tanggal($dok->tanggal_kadaluwarsa) . '). Mohon segera lakukan pembaruan.',
                    'dokumen',
                    '/kru-kapal/dokumen-saya'
                );
                if ($dok->jenis_dokumen === 'MCU') {
                    Notifikasi::sendToRole(
                        'head-support',
                        'Peringatan MCU Kru',
                        "Dokumen MCU milik {$kru->nama_lengkap} ({$posisi->nama_posisi}) berstatus {$dok->status_validasi}.",
                        'dokumen',
                        '/head-support/monitoring-mcu'
                    );
                }
            }
        }

        return response()->json([
            'ok' => true,
            'message' => "Data kru {$kru->nama_lengkap} berhasil disimpan ke database!",
            'crew' => $this->formatCrewRow($kru),
        ], 201);
    }

    public function updateKru(Request $request, Kru $kru): JsonResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'posisi' => ['nullable', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'domisili' => ['required', 'string', 'max:200'],
            'sertif_nomor' => ['nullable', 'string', 'max:100'],
            'sertif_exp' => ['nullable', 'date'],
            'sertif_file' => ['nullable', 'string', 'max:255'],
            'mcu_nomor' => ['nullable', 'string', 'max:100'],
            'mcu_exp' => ['nullable', 'date'],
            'mcu_file' => ['nullable', 'string', 'max:255'],
            'seaman_book_nomor' => ['nullable', 'string', 'max:100'],
            'seaman_book_exp' => ['nullable', 'date'],
            'seaman_book_file' => ['nullable', 'string', 'max:255'],
        ], [
            'kontak.regex' => 'Nomor telepon hanya boleh berisi angka.',
        ]);

        $posisi = $this->resolvePosisi($validated['posisi'] ?? $validated['jabatan'] ?? null);

        DB::transaction(function () use ($kru, $validated, $posisi) {
            $cleanNama = Kru::cleanDisplayName($validated['nama_lengkap']);
            $updateData = [
                'nama_lengkap' => $cleanNama,
                'posisi_id' => $posisi->posisi_id,
                'no_hp' => trim($validated['kontak']),
                'domisili' => trim($validated['domisili']),
                'alamat' => trim($validated['domisili']),
            ];

            if (! $kru->user_id) {
                $matchedUser = Kru::findMatchingKruUser($cleanNama, $kru->email);
                if ($matchedUser) {
                    $updateData['user_id'] = $matchedUser->id;
                    $updateData['email'] = $kru->email ?: $matchedUser->email;
                }
            }

            $kru->update($updateData);

            $cleanWa = preg_replace('/[^0-9]/', '', trim($validated['kontak']));
            if (str_starts_with($cleanWa, '0')) {
                $cleanWa = '62' . substr($cleanWa, 1);
            }
            if ($cleanWa !== '') {
                CallingKru::where('kru_id', $kru->kru_id)
                    ->where('status_calling', '!=', 'Dibatalkan')
                    ->update(['no_wa' => $cleanWa]);
            }

            $syncDoc = function (string $jenis, ?string $nomor, ?string $exp, ?string $file) use ($kru) {
                if (! $nomor || $nomor === '-') {
                    return;
                }
                $existing = $kru->dokumen()->where('jenis_dokumen', $jenis)->first();
                $payload = [
                    'nomor_dokumen' => trim($nomor),
                    'tanggal_kadaluwarsa' => $exp ?: $existing?->tanggal_kadaluwarsa,
                    'file_path' => $file && $file !== '-' ? 'dokumen/' . basename($file) : ($existing?->file_path ?? 'dokumen/dokumen.pdf'),
                    'status_validasi' => $this->computeDocValidasi($exp ?: $existing?->tanggal_kadaluwarsa?->format('Y-m-d')),
                ];
                if ($existing) {
                    $existing->update($payload);
                } else {
                    $kru->dokumen()->create(array_merge($payload, ['jenis_dokumen' => $jenis, 'tanggal_terbit' => now()->toDateString()]));
                }
            };

            $syncDoc('Sertifikat', $validated['sertif_nomor'] ?? null, $validated['sertif_exp'] ?? null, $validated['sertif_file'] ?? null);
            $syncDoc('MCU', $validated['mcu_nomor'] ?? null, $validated['mcu_exp'] ?? null, $validated['mcu_file'] ?? null);
            $syncDoc('Buku Pelaut', $validated['seaman_book_nomor'] ?? null, $validated['seaman_book_exp'] ?? null, $validated['seaman_book_file'] ?? null);
        });

        $kru->load(['posisi', 'dokumen']);
        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'UPDATE_KRU', 'kru', $kru->kru_id, "Memperbarui data kru {$kru->nama_lengkap}");

        return response()->json([
            'ok' => true,
            'message' => "Data kru {$kru->nama_lengkap} berhasil diperbarui!",
            'crew' => $this->formatCrewRow($kru),
        ]);
    }

    public function destroyKru(Kru $kru): JsonResponse
    {
        $id = $kru->kru_id;
        $nama = $kru->nama_lengkap;
        if ($kru->penempatan()->exists() || $kru->riwayatMutasi()->exists()) {
            $kru->update(['status_kru' => 'Non-Aktif']);
            $actor = $this->resolveActor('staff-crewing');
            $this->logActivity($actor, 'DEACTIVATE_KRU', 'kru', $id, "Menonaktifkan data kru {$nama} (memiliki riwayat penempatan/mutasi)");

            return response()->json([
                'ok' => true,
                'message' => "Kru {$nama} dinonaktifkan karena memiliki riwayat penempatan/mutasi di arsip.",
            ]);
        }

        $kru->delete();
        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'DELETE_KRU', 'kru', $id, "Menghapus data kru {$nama}");

        return response()->json([
            'ok' => true,
            'message' => "Data kru {$nama} berhasil dihapus dari database!",
        ]);
    }

    public function kapal(): View
    {
        $vessels = Kapal::with(['penempatanAktif.kru.dokumen', 'penempatanAktif.posisi'])
            ->orderBy('kapal_id')
            ->get()
            ->map(function (Kapal $v) {
                $onboardRows = $v->penempatanAktif->values()->map(function (Penempatan $p, int $idx) {
                    $sb = $p->kru?->dokumen?->firstWhere('jenis_dokumen', 'Buku Pelaut');
                    $mcu = $p->kru?->dokumen?->firstWhere('jenis_dokumen', 'MCU');

                    return [
                        'no' => $idx + 1,
                        'dept' => strtolower($p->posisi?->departemen ?? 'deck'),
                        'posisi' => $p->posisi?->nama_posisi ?? '-',
                        'nama' => $p->kru?->nama_lengkap ?? '-',
                        'tglOffboard' => FormatTanggal::tanggal($p->rencana_offboard),
                        'seamanBook' => $sb?->nomor_dokumen ?? '-',
                        'mcu' => $mcu ? ($mcu->status_validasi === 'Valid' ? 'Fit to Sea Duty' : $mcu->status_validasi) : 'Belum Ada',
                        'status' => $p->status_penempatan,
                    ];
                })->all();

                $master = $v->penempatanAktif->first(fn ($p) => $p->posisi?->kode_posisi === 'MAS');
                $officer = $v->penempatanAktif->first(fn ($p) => $p->posisi?->kode_posisi === 'CO');

                $masterName = $master?->kru?->nama_lengkap;
                if (! $masterName) {
                    $plottedMaster = CrewChangeDetail::with(['kruNaik', 'posisi'])
                        ->whereHas('posisi', fn ($q) => $q->where('kode_posisi', 'MAS'))
                        ->whereHas('crewChange', fn ($q) => $q->where('kapal_id', $v->kapal_id)->whereIn('status_crew_change', ['Menunggu Review', 'Disetujui Manager', 'Diterbitkan SPM']))
                        ->latest('detail_id')
                        ->first();
                    $masterName = $plottedMaster?->kruNaik?->nama_lengkap ?? ($plottedMaster?->catatan ?: null);
                }

                return [
                    'id' => $v->kapal_id,
                    'nama_kapal' => $v->nama_kapal,
                    'kategori_kapal' => $v->jenis_kapal,
                    'total_kru' => (int) ($v->kapasitas_kru ?? 24),
                    'kru_onboard' => count($onboardRows),
                    'lokasi_kapal' => $v->lokasi_kapal ?? '-',
                    'status' => $v->status_kapal === 'Aktif Beroperasi' ? 'Sedang Berlayar' : 'Tidak Berlayar',
                    'dbStatus' => $v->status_kapal,
                    'dwt' => '-',
                    'imo' => $v->kapal_id,
                    'master' => $masterName ?: 'Belum Ditentukan di Plotting',
                    'officer' => $officer?->kru?->nama_lengkap ?? 'Belum Ditugaskan',
                    'color' => 'sky',
                    'crewManifest' => $onboardRows,
                ];
            })->values();

        return view('roles.staff-crewing.kapal', [
            'initialVessels' => $vessels,
            'posisiList' => Posisi::orderBy('posisi_id')->get(),
        ]);
    }

    public function storeKapal(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_kapal' => ['required', 'string', 'max:100'],
            'kategori_kapal' => ['required', 'string', 'max:50'],
            'total_kru' => ['required', 'integer', 'min:1', 'max:250'],
            'lokasi_kapal' => ['required', 'string', 'max:150'],
            'status' => ['required', 'string'],
        ]);

        $jenisMap = [
            'Offshore Supply Vessel' => 'Supply Vessel',
            'Supply Vessel' => 'Supply Vessel',
            'Container Vessel' => 'MV',
            'Bulk Carrier' => 'MV',
            'Cargo Vessel' => 'MV',
            'MV' => 'MV',
            'Tugboat' => 'Tug',
            'Tug' => 'Tug',
            'Oil & Chemical Tanker' => 'Tanker',
            'Tanker' => 'Tanker',
            'AHTS' => 'AHTS',
        ];
        $jenisEnum = $jenisMap[$validated['kategori_kapal']] ?? 'Other';
        $statusEnum = $validated['status'] === 'Sedang Berlayar' ? 'Aktif Beroperasi' : 'Sandar';

        $seq = Kapal::count() + 1;
        while (Kapal::where('kapal_id', 'AML-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT))->exists()) {
            $seq++;
        }
        $kapalId = 'AML-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);

        $vessel = Kapal::create([
            'kapal_id' => $kapalId,
            'nama_kapal' => trim($validated['nama_kapal']),
            'jenis_kapal' => $jenisEnum,
            'lokasi_kapal' => trim($validated['lokasi_kapal']),
            'kapasitas_kru' => (int) $validated['total_kru'],
            'status_kapal' => $statusEnum,
        ]);

        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'CREATE_KAPAL', 'kapal', $vessel->kapal_id, "Menambahkan data kapal baru {$vessel->nama_kapal} ({$vessel->kapal_id})");

        return response()->json([
            'ok' => true,
            'message' => "Kapal {$vessel->nama_kapal} berhasil ditambahkan ke database!",
            'vessel' => [
                'id' => $vessel->kapal_id,
                'nama_kapal' => $vessel->nama_kapal,
                'kategori_kapal' => $vessel->jenis_kapal,
                'total_kru' => (int) $vessel->kapasitas_kru,
                'kru_onboard' => 0,
                'lokasi_kapal' => $vessel->lokasi_kapal,
                'status' => $vessel->status_kapal === 'Aktif Beroperasi' ? 'Sedang Berlayar' : 'Tidak Berlayar',
                'dbStatus' => $vessel->status_kapal,
                'dwt' => '-',
                'imo' => $vessel->kapal_id,
                'master' => 'Belum Ditugaskan',
                'officer' => 'Belum Ditugaskan',
                'color' => 'sky',
                'crewManifest' => [],
            ],
        ], 201);
    }

    public function toggleKapalStatus(Kapal $kapal): JsonResponse
    {
        $nextDb = $kapal->status_kapal === 'Aktif Beroperasi' ? 'Sandar' : 'Aktif Beroperasi';
        $kapal->update(['status_kapal' => $nextDb]);

        $uiStatus = $nextDb === 'Aktif Beroperasi' ? 'Sedang Berlayar' : 'Tidak Berlayar';
        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'UPDATE_KAPAL', 'kapal', $kapal->kapal_id, "Mengubah status kapal {$kapal->nama_kapal} menjadi {$nextDb}");

        return response()->json([
            'ok' => true,
            'status' => $uiStatus,
            'dbStatus' => $nextDb,
            'message' => "Status {$kapal->nama_kapal} diubah menjadi {$uiStatus}!",
        ]);
    }

    public function dokumen(): View
    {
        $docs = DokumenKru::with(['kru.posisi'])
            ->latest('created_at')
            ->get()
            ->map(function (DokumenKru $d) {
                $statusUi = match ($d->status_validasi) {
                    'Valid' => 'Valid Aktif',
                    'Mendekati Expire' => 'Segera Berakhir',
                    'Kedaluwarsa' => 'Kedaluwarsa',
                    default => 'Belum Divalidasi',
                };
                $days = FormatTanggal::sisaHari($d->tanggal_kadaluwarsa);
                $expStr = FormatTanggal::tanggal($d->tanggal_kadaluwarsa);
                $expDetail = $expStr;
                if ($days !== null && $days < 0) {
                    $expDetail .= ' (Lewat ' . abs($days) . ' hari)';
                } elseif ($days !== null && $days <= 60) {
                    $expDetail .= " ({$days} hari lagi)";
                }

                return [
                    'id' => $d->dokumen_id,
                    'kru_id' => $d->kru_id,
                    'kru' => ($d->kru?->nama_lengkap ?? '-') . ' (' . ($d->kru?->posisi?->nama_posisi ?? '-') . ')',
                    'nama_kru' => $d->kru?->nama_lengkap ?? '-',
                    'posisi' => $d->kru?->posisi?->nama_posisi ?? '-',
                    'jenis' => $d->jenis_dokumen,
                    'jenisExact' => $d->jenis_dokumen,
                    'nomor' => $d->nomor_dokumen,
                    'expired' => $expStr,
                    'expiredDetail' => $expDetail,
                    'status' => $statusUi,
                    'file' => $d->file_path ? basename($d->file_path) : 'dokumen.pdf',
                    'catatan' => $d->catatan ?: 'Dokumen legal kepelautan terdata di sistem PT Andalan.',
                ];
            })->values();

        return view('roles.staff-crewing.dokumen', [
            'initialDocs' => $docs,
            'posisiList' => Posisi::orderBy('posisi_id')->get(),
            'kruOptions' => Kru::with('posisi')->orderBy('nama_lengkap')->get()->map(fn (Kru $k) => [
                'kru_id' => $k->kru_id,
                'nama' => $k->nama_lengkap,
                'posisi' => $k->posisi?->nama_posisi ?? '-',
            ]),
        ]);
    }

    public function storeDokumen(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kru' => ['required', 'string', 'max:150'],
            'posisi' => ['nullable', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'jenis' => ['required', 'string'],
            'nomor' => ['required', 'string', 'max:100'],
            'expired' => ['required', 'date'],
            'status' => ['required', 'string'],
        ]);

        $posisiLabel = $validated['posisi'] ?? $validated['jabatan'] ?? null;
        $kru = Kru::whereRaw('LOWER(nama_lengkap) = ?', [strtolower(trim($validated['kru']))])->first();
        if (! $kru) {
            $posisi = $this->resolvePosisi($posisiLabel);
            $nextNumber = 1040 + Kru::count();
            while (Kru::where('kru_id', 'BRL' . $nextNumber)->exists()) {
                $nextNumber++;
            }
            $nik = '3578' . str_pad((string) random_int(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);
            $kru = Kru::create([
                'kru_id' => 'BRL' . $nextNumber,
                'nik' => $nik,
                'nama_lengkap' => trim($validated['kru']),
                'posisi_id' => $posisi->posisi_id,
                'jenis_kelamin' => 'L',
                'status_kru' => 'Offboard',
            ]);
        }

        $jenisEnum = $this->normalizeJenisDokumen($validated['jenis']);
        $statusEnum = match ($validated['status']) {
            'Valid Aktif', 'Valid' => 'Valid',
            'Segera Berakhir', 'Mendekati Expire' => 'Mendekati Expire',
            'Kedaluwarsa' => 'Kedaluwarsa',
            default => $this->computeDocValidasi($validated['expired']),
        };

        $doc = DokumenKru::create([
            'kru_id' => $kru->kru_id,
            'jenis_dokumen' => $jenisEnum,
            'nomor_dokumen' => trim($validated['nomor']),
            'tanggal_terbit' => now()->toDateString(),
            'tanggal_kadaluwarsa' => $validated['expired'],
            'file_path' => 'dokumen/' . strtolower(str_replace(' ', '_', $jenisEnum)) . '_' . $kru->kru_id . '.pdf',
            'status_validasi' => $statusEnum,
            'catatan' => 'Diverifikasi oleh Staff Crewing PT Andalan.',
        ]);

        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'CREATE_DOKUMEN', 'dokumen_kru', (string) $doc->dokumen_id, "Menambahkan dokumen {$doc->jenis_dokumen} ({$doc->nomor_dokumen}) untuk {$kru->nama_lengkap}");

        $kru->load('posisi');
        $expStr = FormatTanggal::tanggal($doc->tanggal_kadaluwarsa);

        Notifikasi::sendToKru(
            $kru,
            "Dokumen {$doc->jenis_dokumen} Diverifikasi",
            "Staff Crewing mencatat dokumen {$doc->jenis_dokumen} ({$doc->nomor_dokumen}) berlaku hingga {$expStr} dengan status {$doc->status_validasi}.",
            'dokumen',
            '/kru-kapal/dokumen-saya'
        );

        if ($doc->jenis_dokumen === 'MCU' && in_array($doc->status_validasi, ['Kedaluwarsa', 'Mendekati Expire'], true)) {
            Notifikasi::sendToRole(
                'head-support',
                'Peringatan MCU Kru',
                "Dokumen MCU milik {$kru->nama_lengkap} berstatus {$doc->status_validasi} (berakhir {$expStr}).",
                'dokumen',
                '/head-support/monitoring-mcu'
            );
        }

        return response()->json([
            'ok' => true,
            'message' => "Dokumen {$jenisEnum} untuk {$kru->nama_lengkap} berhasil disimpan!",
            'doc' => [
                'id' => $doc->dokumen_id,
                'kru_id' => $kru->kru_id,
                'kru' => "{$kru->nama_lengkap} (" . ($kru->posisi?->nama_posisi ?? '-') . ')',
                'nama_kru' => $kru->nama_lengkap,
                'posisi' => $kru->posisi?->nama_posisi ?? '-',
                'jenis' => $doc->jenis_dokumen,
                'nomor' => $doc->nomor_dokumen,
                'expired' => $expStr,
                'expiredDetail' => $expStr,
                'status' => $validated['status'],
                'file' => basename($doc->file_path),
                'catatan' => $doc->catatan,
            ],
        ], 201);
    }

    public function roster(): View
    {
        $rosters = CrewChange::with(['kapal', 'pembuat', 'reviewer', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun.dokumen'])
            ->latest('created_at')
            ->get()
            ->map(fn (CrewChange $cc) => $this->formatCrewChangeForRoster($cc))
            ->values();

        $crewMasterList = Kru::with('posisi')
            ->orderBy('nama_lengkap')
            ->get()
            ->map(fn (Kru $k) => [
                'id' => $k->kru_id,
                'nama' => $k->nama_lengkap,
                'posisi' => $k->posisi?->nama_posisi ?? 'Able Seaman',
                'status' => in_array($k->status_kru, ['Onboard', 'Overstay'], true) ? 'Onboard' : 'Tersedia',
            ])->values();

        $kapalList = Kapal::orderBy('nama_kapal')->get();
        $kapalMaster = $kapalList->map(fn (Kapal $k) => [
            'id' => $k->kapal_id,
            'nama_kapal' => $k->nama_kapal,
            'jenis_kapal' => $k->jenis_kapal,
            'lokasi_kapal' => $k->lokasi_kapal,
            'kapasitas_kru' => (int) ($k->kapasitas_kru ?? 0),
        ])->values();

        return view('roles.staff-crewing.roster', [
            'initialRosters' => $rosters,
            'crewMasterList' => $crewMasterList,
            'kapalList' => $kapalList,
            'kapalMaster' => $kapalMaster,
            'posisiList' => Posisi::orderBy('posisi_id')->get(),
        ]);
    }

    public function storeRoster(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kapal' => ['required', 'string'],
            'pelabuhan' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
            'as_draft' => ['boolean'],
            'crews' => ['required', 'array', 'min:1'],
            'crews.*.nama' => ['required', 'string'],
            'crews.*.posisi' => ['required', 'string'],
        ]);

        $kapal = Kapal::where('nama_kapal', $validated['kapal'])
            ->orWhere('kapal_id', $validated['kapal'])
            ->firstOrFail();

        $validCrews = array_values(array_filter(
            $validated['crews'],
            fn ($c) => trim((string) ($c['nama'] ?? '')) !== ''
        ));

        if (count($validCrews) === 0) {
            return response()->json([
                'ok' => false,
                'message' => 'Minimal harus ada 1 kru yang dimasukkan pada plotting ini.',
            ], 422);
        }

        if ($kapal->kapasitas_kru && count($validCrews) > (int) $kapal->kapasitas_kru) {
            return response()->json([
                'ok' => false,
                'message' => "Jumlah kru yang diinput (" . count($validCrews) . " kru) melebihi kapasitas maksimal kapal {$kapal->nama_kapal} ({$kapal->kapasitas_kru} kru).",
            ], 422);
        }

        $actor = $this->resolveActor('staff-crewing');
        $asDraft = (bool) ($validated['as_draft'] ?? false);
        $status = $asDraft ? 'Draft' : 'Menunggu Review';

        $cc = DB::transaction(function () use ($validated, $validCrews, $kapal, $actor, $status) {
            $year = Carbon::parse($validated['tanggal'])->format('Y');
            $seq = CrewChange::count() + 1;
            while (CrewChange::where('cc_id', "DRF-{$year}-" . str_pad((string) $seq, 3, '0', STR_PAD_LEFT))->exists()) {
                $seq++;
            }
            $ccId = "DRF-{$year}-" . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);

            $cc = CrewChange::create([
                'cc_id' => $ccId,
                'kapal_id' => $kapal->kapal_id,
                'pelabuhan' => trim($validated['pelabuhan']),
                'tanggal_rencana' => $validated['tanggal'],
                'jenis_cc' => 'Formasi Penuh (Onboard)',
                'dibuat_oleh' => $actor->id,
                'catatan_staff' => trim($validated['catatan'] ?? ''),
                'status_crew_change' => $status,
            ]);

            foreach ($validCrews as $c) {
                $posisi = $this->resolvePosisi($c['posisi']);
                $kruNaik = Kru::findByNormalizedName($c['nama']);
                CrewChangeDetail::create([
                    'cc_id' => $cc->cc_id,
                    'posisi_id' => $posisi->posisi_id,
                    'tipe_perubahan' => 'Onboard Baru',
                    'kru_naik_id' => $kruNaik?->kru_id,
                    'kru_turun_id' => null,
                    'alasan' => null,
                    'catatan' => $kruNaik ? null : Kru::cleanDisplayName($c['nama']),
                ]);
            }

            return $cc->load(['kapal', 'pembuat', 'reviewer', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun.dokumen']);
        });

        $this->logActivity(
            $actor,
            'CREATE_CC',
            'crew_change',
            $cc->cc_id,
            ($asDraft ? 'Menyimpan draf plotting ' : 'Mengajukan plotting kru ') . "{$cc->cc_id} untuk {$kapal->nama_kapal}"
        );

        if (! $asDraft) {
            $tglStr = FormatTanggal::tanggal($cc->tanggal_rencana);
            Notifikasi::sendToRole(
                'crewing-manager',
                'Plotting Baru Perlu Review',
                "Staff Crewing mengajukan plotting {$cc->cc_id} untuk kapal {$kapal->nama_kapal} (" . $cc->details->count() . " kru, jadwal {$tglStr}) yang menunggu persetujuan Anda.",
                'plotting',
                '/crewing-manager/review-plotting'
            );

            foreach ($cc->details as $detail) {
                if ($detail->kruNaik) {
                    Notifikasi::sendToKru(
                        $detail->kruNaik,
                        'Anda Masuk Rencana Plotting',
                        "Anda masuk rencana penugasan plotting {$cc->cc_id} di kapal {$kapal->nama_kapal} sebagai " . ($detail->posisi?->nama_posisi ?? '-') . " pada {$tglStr} di {$cc->pelabuhan}.",
                        'plotting',
                        '/kru-kapal/jadwal-penugasan'
                    );
                }
            }
        }

        return response()->json([
            'ok' => true,
            'message' => $asDraft
                ? "Plotting {$cc->cc_id} berhasil disimpan sebagai Draf!"
                : "Plotting {$cc->cc_id} berhasil diajukan ke Crewing Manager!",
            'roster' => $this->formatCrewChangeForRoster($cc),
        ], 201);
    }

    public function updateRoster(Request $request, CrewChange $crewChange): JsonResponse
    {
        $validated = $request->validate([
            'kapal' => ['required', 'string'],
            'pelabuhan' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
            'edit_mode' => ['required', 'in:tambah,ganti'],
            'crews' => ['nullable', 'array'],
            'replace_crews' => ['nullable', 'array'],
        ]);

        $kapal = Kapal::where('nama_kapal', $validated['kapal'])
            ->orWhere('kapal_id', $validated['kapal'])
            ->firstOrFail();

        $incomingCrews = array_values(array_filter(
            $validated['crews'] ?? [],
            fn ($c) => trim((string) ($c['nama'] ?? '')) !== ''
        ));
        $incomingReplace = array_values(array_filter(
            $validated['replace_crews'] ?? [],
            fn ($r) => trim((string) ($r['nama'] ?? '')) !== '' || trim((string) ($r['kruPengganti'] ?? '')) !== ''
        ));

        if ($kapal->kapasitas_kru) {
            if ($validated['edit_mode'] === 'tambah') {
                $totalAfterAdd = $crewChange->details()->count() + count($incomingCrews);
                if ($totalAfterAdd > (int) $kapal->kapasitas_kru) {
                    return response()->json([
                        'ok' => false,
                        'message' => "Total kru ({$totalAfterAdd} kru) melebihi kapasitas maksimal kapal {$kapal->nama_kapal} ({$kapal->kapasitas_kru} kru).",
                    ], 422);
                }
            } elseif (count($incomingReplace) > (int) $kapal->kapasitas_kru) {
                return response()->json([
                    'ok' => false,
                    'message' => "Jumlah kru pergantian (" . count($incomingReplace) . " kru) melebihi kapasitas maksimal kapal {$kapal->nama_kapal} ({$kapal->kapasitas_kru} kru).",
                ], 422);
            }
        }

        $actor = $this->resolveActor('staff-crewing');

        $addedDetails = [];

        DB::transaction(function () use ($crewChange, $validated, $incomingCrews, $incomingReplace, $kapal, &$addedDetails) {
            $nextStatus = $crewChange->status_crew_change === 'Perlu Revisi'
                ? 'Menunggu Review'
                : $crewChange->status_crew_change;

            $crewChange->update([
                'kapal_id' => $kapal->kapal_id,
                'pelabuhan' => trim($validated['pelabuhan']),
                'tanggal_rencana' => $validated['tanggal'],
                'jenis_cc' => $validated['edit_mode'] === 'ganti' ? 'Pergantian Kru' : 'Tambahan Kru',
                'catatan_staff' => trim($validated['catatan'] ?? '') ?: $crewChange->catatan_staff,
                'status_crew_change' => $nextStatus,
            ]);

            if ($validated['edit_mode'] === 'ganti' && ! empty($incomingReplace)) {
                $crewChange->details()->delete();
                foreach ($incomingReplace as $r) {
                    $posisi = $this->resolvePosisi($r['posisiPengganti'] ?? $r['posisi'] ?? null);
                    $kruTurun = Kru::findByNormalizedName($r['nama'] ?? '');
                    $kruNaik = Kru::findByNormalizedName($r['kruPengganti'] ?? '');
                    CrewChangeDetail::create([
                        'cc_id' => $crewChange->cc_id,
                        'posisi_id' => $posisi->posisi_id,
                        'tipe_perubahan' => 'Pergantian',
                        'kru_naik_id' => $kruNaik?->kru_id,
                        'kru_turun_id' => $kruTurun?->kru_id,
                        'alasan' => $this->normalizeAlasan($r['alasan'] ?? 'Selesai Kontrak'),
                    ]);
                }
            } elseif (! empty($incomingCrews)) {
                foreach ($incomingCrews as $c) {
                    $posisi = $this->resolvePosisi($c['posisi'] ?? null);
                    $kruNaik = Kru::findByNormalizedName($c['nama']);
                    CrewChangeDetail::create([
                        'cc_id' => $crewChange->cc_id,
                        'posisi_id' => $posisi->posisi_id,
                        'tipe_perubahan' => 'Onboard Baru',
                        'kru_naik_id' => $kruNaik?->kru_id,
                        'kru_turun_id' => null,
                        'alasan' => null,
                        'catatan' => $kruNaik ? null : Kru::cleanDisplayName($c['nama']),
                    ]);
                    if ($kruNaik) {
                        $addedDetails[] = [$kruNaik, $posisi->nama_posisi];
                    }
                }
            }
        });

        $crewChange->load(['kapal', 'pembuat', 'reviewer', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun.dokumen']);
        $this->logActivity($actor, 'UPDATE_CC', 'crew_change', $crewChange->cc_id, "Memperbarui plotting kru {$crewChange->cc_id} ({$kapal->nama_kapal})");

        if ($crewChange->status_crew_change === 'Menunggu Review') {
            Notifikasi::sendToRole(
                'crewing-manager',
                'Pembaruan Plotting Perlu Review',
                "Staff Crewing memperbarui plotting {$crewChange->cc_id} untuk kapal {$kapal->nama_kapal}. Silakan lakukan review.",
                'plotting',
                '/crewing-manager/review-plotting'
            );
        }

        if ($validated['edit_mode'] === 'tambah' && ! empty($addedDetails) && $crewChange->status_crew_change !== 'Draft') {
            $tglStr = FormatTanggal::tanggal($crewChange->tanggal_rencana);
            foreach ($addedDetails as [$kruNaik, $posisiNama]) {
                Notifikasi::sendToKru(
                    $kruNaik,
                    'Anda Masuk Rencana Plotting',
                    "Anda ditambahkan ke rencana penugasan plotting {$crewChange->cc_id} di kapal {$kapal->nama_kapal} sebagai {$posisiNama} pada {$tglStr}.",
                    'plotting',
                    '/kru-kapal/jadwal-penugasan'
                );
            }
        }

        if ($validated['edit_mode'] === 'ganti') {
            $tglStr = FormatTanggal::tanggal($crewChange->tanggal_rencana);
            foreach ($crewChange->details as $detail) {
                if ($detail->kruNaik) {
                    Notifikasi::sendToKru(
                        $detail->kruNaik,
                        'Rencana Penggantian Onboard',
                        "Anda diajukan sebagai kru pengganti di kapal {$kapal->nama_kapal} (" . ($detail->posisi?->nama_posisi ?? '-') . ") pada {$tglStr}.",
                        'plotting',
                        '/kru-kapal/jadwal-penugasan'
                    );
                }
                if ($detail->kruTurun) {
                    Notifikasi::sendToKru(
                        $detail->kruTurun,
                        'Rencana Jadwal Offboard',
                        "Anda dijadwalkan dalam rencana pergantian/offboard dari kapal {$kapal->nama_kapal} pada {$tglStr}" . ($detail->alasan ? " (Alasan: {$detail->alasan})." : '.'),
                        'plotting',
                        '/kru-kapal/jadwal-penugasan'
                    );
                }
            }
        }

        return response()->json([
            'ok' => true,
            'message' => "Perubahan plotting {$crewChange->cc_id} berhasil disimpan ke database!",
            'roster' => $this->formatCrewChangeForRoster($crewChange),
        ]);
    }

    public function publishRoster(CrewChange $crewChange): JsonResponse
    {
        $crewChange->update(['status_crew_change' => 'Menunggu Review']);
        $crewChange->load(['kapal', 'pembuat', 'reviewer', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun.dokumen']);

        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'PUBLISH_CC', 'crew_change', $crewChange->cc_id, "Mengajukan draf plotting {$crewChange->cc_id} ke Crewing Manager");

        $kapalNama = $crewChange->kapal?->nama_kapal ?? '-';
        $tglStr = FormatTanggal::tanggal($crewChange->tanggal_rencana);
        Notifikasi::sendToRole(
            'crewing-manager',
            'Plotting Baru Perlu Review',
            "Staff Crewing mengajukan draf plotting {$crewChange->cc_id} untuk kapal {$kapalNama} (" . $crewChange->details->count() . " kru, jadwal {$tglStr}) untuk direview.",
            'plotting',
            '/crewing-manager/review-plotting'
        );

        foreach ($crewChange->details as $detail) {
            if ($detail->kruNaik) {
                Notifikasi::sendToKru(
                    $detail->kruNaik,
                    'Anda Masuk Rencana Plotting',
                    "Anda masuk pengajuan plotting {$crewChange->cc_id} di kapal {$kapalNama} sebagai " . ($detail->posisi?->nama_posisi ?? '-') . " pada {$tglStr}.",
                    'plotting',
                    '/kru-kapal/jadwal-penugasan'
                );
            }
        }

        return response()->json([
            'ok' => true,
            'message' => "Plotting {$crewChange->cc_id} berhasil diajukan ke Crewing Manager!",
            'roster' => $this->formatCrewChangeForRoster($crewChange),
        ]);
    }

    public function destroyRoster(CrewChange $crewChange): JsonResponse
    {
        $id = $crewChange->cc_id;
        if ($crewChange->mutasi()->exists()) {
            return response()->json(['ok' => false, 'message' => 'Plotting yang sudah terbit SPM tidak dapat dihapus.'], 422);
        }

        $crewChange->delete();
        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'DELETE_CC', 'crew_change', $id, "Menghapus draf plotting {$id}");

        return response()->json([
            'ok' => true,
            'message' => "Jadwal plotting {$id} berhasil dihapus dari database.",
        ]);
    }
}
