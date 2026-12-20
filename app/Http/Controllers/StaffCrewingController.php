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
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
        if (!$alasan) {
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
        if (!$expiredDate) {
            return 'Belum Divalidasi';
        }
        $days = (int) now()->startOfDay()->diffInDays(Carbon::parse($expiredDate)->startOfDay(), false);
        if ($days < 0) {
            return 'Kedaluwarsa';
        }
        if ($days <= 30) {
            return 'Mendekati Expire';
        }

        return 'Valid';
    }

    /**
     * Sinkronkan otomatis status_validasi dokumen berdasarkan tanggal_kadaluwarsa hari ini.
     */
    protected function syncDocumentStatuses(): void
    {
        DokumenKru::syncStatuses();
    }

    protected function formatCrewRow(Kru $k): array
    {
        $parts = preg_split('/\s+/', trim($k->nama_lengkap));
        $initials = strtoupper(substr($parts[0] ?? 'K', 0, 1) . substr($parts[1] ?? ($parts[0] ?? 'R'), 0, 1));
        $colors = ['bg-sky-100 text-sky-700', 'bg-cyan-100 text-cyan-700', 'bg-blue-100 text-blue-700', 'bg-indigo-100 text-indigo-700'];
        $color = $colors[crc32($k->kru_id) % count($colors)];

        $sortedDocs = $k->dokumen->sortByDesc('dokumen_id');
        $sertif = $sortedDocs->firstWhere('jenis_dokumen', 'Sertifikat');
        $mcu = $sortedDocs->firstWhere('jenis_dokumen', 'MCU');
        $sb = $sortedDocs->firstWhere('jenis_dokumen', 'Buku Pelaut');

        $allDocs = collect([$sertif, $mcu, $sb])->filter();
        $expiredDoc = $allDocs->first(fn($d) => $d->status_validasi === 'Kedaluwarsa' || ($d->tanggal_kadaluwarsa && FormatTanggal::sisaHari($d->tanggal_kadaluwarsa) < 0));
        $warningDoc = $allDocs->first(fn($d) => $d->status_validasi === 'Mendekati Expire' || ($d->tanggal_kadaluwarsa && FormatTanggal::sisaHari($d->tanggal_kadaluwarsa) <= 30));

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
        } elseif ($allDocs->count() < 3) {
            $missing = collect(['Sertifikat' => $sertif, 'MCU' => $mcu, 'Buku Pelaut' => $sb])
                ->filter(fn($d) => $d === null)
                ->keys()
                ->implode(', ');
            $statusDok = 'Belum Lengkap';
            $alertType = 'warning';
            $alertTitle = 'Dokumen Belum Lengkap';
            $alertDesc = "Dokumen belum diunggah: {$missing}";
        } else {
            $statusDok = 'Lengkap & Valid';
            $alertType = 'valid';
            $alertTitle = 'Seluruh Dokumen Memenuhi Syarat';
            $alertDesc = 'Sertifikat, MCU, dan Buku Pelaut aktif terverifikasi';
        }

        $docMeta = function (?DokumenKru $d, string $validLabel): array {
            if (!$d) {
                return [
                    'status' => 'Belum Diunggah',
                    'statusKey' => 'missing',
                    'fileUrl' => null,
                    'hasFile' => false,
                ];
            }

            $days = $d->tanggal_kadaluwarsa ? FormatTanggal::sisaHari($d->tanggal_kadaluwarsa) : null;
            if ($d->status_validasi === 'Kedaluwarsa' || ($days !== null && $days < 0)) {
                $status = 'Kedaluwarsa';
                $statusKey = 'expired';
            } elseif ($d->status_validasi === 'Mendekati Expire' || ($days !== null && $days <= 30)) {
                $status = 'Segera Berakhir';
                $statusKey = 'warning';
            } else {
                $status = $validLabel;
                $statusKey = 'valid';
            }

            $hasFile = $d->hasPhysicalFile();

            return [
                'status' => $status,
                'statusKey' => $statusKey,
                'fileUrl' => $hasFile ? route('dokumen.file', $d->dokumen_id) : null,
                'hasFile' => $hasFile,
            ];
        };

        $sertifMeta = $docMeta($sertif, 'Valid Aktif');
        $mcuMeta = $docMeta($mcu, 'Fit to Sea Duty');
        $sbMeta = $docMeta($sb, 'Terdaftar Aktif');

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
            'sertif_status' => $sertifMeta['status'],
            'sertif_status_key' => $sertifMeta['statusKey'],
            'sertif_file_url' => $sertifMeta['fileUrl'],
            'sertif_has_file' => $sertifMeta['hasFile'],
            'mcu_nomor' => $mcu?->nomor_dokumen ?? '-',
            'mcu_exp' => $mcu?->tanggal_kadaluwarsa ? FormatTanggal::tanggal($mcu->tanggal_kadaluwarsa) : '-',
            'mcu_exp_raw' => $mcu?->tanggal_kadaluwarsa?->format('Y-m-d') ?? '',
            'mcu_file' => $mcu?->file_path ? basename($mcu->file_path) : '-',
            'mcu_status' => $mcuMeta['status'],
            'mcu_status_key' => $mcuMeta['statusKey'],
            'mcu_file_url' => $mcuMeta['fileUrl'],
            'mcu_has_file' => $mcuMeta['hasFile'],
            'seaman_book_nomor' => $sb?->nomor_dokumen ?? '-',
            'seaman_book_exp' => $sb?->tanggal_kadaluwarsa ? FormatTanggal::tanggal($sb->tanggal_kadaluwarsa) : '-',
            'seaman_book_exp_raw' => $sb?->tanggal_kadaluwarsa?->format('Y-m-d') ?? '',
            'seaman_book_file' => $sb?->file_path ? basename($sb->file_path) : '-',
            'seaman_book_status' => $sbMeta['status'],
            'seaman_book_status_key' => $sbMeta['statusKey'],
            'seaman_book_file_url' => $sbMeta['fileUrl'],
            'seaman_book_has_file' => $sbMeta['hasFile'],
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
        $bulanLabel = FormatTanggal::bulanTahun($cc->tanggal_rencana ?? now());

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
            fn(CrewChangeDetail $d) => ($d->posisi?->kode_posisi === 'MAS') || strtolower($d->posisi?->nama_posisi ?? '') === 'nahkoda'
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
            'durasi' => '3 Bulan',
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

    public function dashboard(Request $request): View
    {
        Penempatan::syncOverstayStatuses();
        $this->syncDocumentStatuses();

        $rawPeriode = trim((string) $request->query('periode', 'semua'));
        $selectedPeriode = preg_match('/^\d{4}-\d{2}$/', $rawPeriode) ? $rawPeriode : 'semua';
        $selectedKapal = trim((string) $request->query('kapal', 'semua')) ?: 'semua';
        $selectedPosisi = trim((string) $request->query('posisi', 'semua')) ?: 'semua';

        $monthStart = null;
        $monthEnd = null;
        $periodeLabel = null;
        if ($selectedPeriode !== 'semua') {
            $monthStart = Carbon::createFromFormat('Y-m', $selectedPeriode)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();
            $periodeLabel = FormatTanggal::bulanTahun($monthStart);
        }

        $allCrews = Kru::with(['posisi', 'dokumen', 'penempatanAktif.kapal', 'kapalTerakhir'])
            ->orderBy('nama_lengkap')
            ->get();

        $allPlacements = Penempatan::with(['kru.posisi', 'kapal', 'posisi'])
            ->orderBy('rencana_offboard')
            ->get();

        $allCrewChanges = CrewChange::with(['kapal', 'details.posisi', 'details.kruNaik', 'details.kruTurun'])
            ->get();

        // Hitung dokumen perlu tindak lanjut per kru (sebelum filter periode agar opsi periode selalu lengkap)
        $allDokumenPerluTindak = collect();
        foreach ($allCrews as $k) {
            $sortedDocs = $k->dokumen->sortByDesc('dokumen_id');
            foreach (['Sertifikat', 'MCU', 'Buku Pelaut'] as $jenis) {
                /** @var DokumenKru|null $doc */
                $doc = $sortedDocs->firstWhere('jenis_dokumen', $jenis);
                if (!$doc) {
                    continue;
                }
                $liveStatus = $this->computeDocValidasi($doc->tanggal_kadaluwarsa?->format('Y-m-d'));
                if (!in_array($liveStatus, ['Kedaluwarsa', 'Mendekati Expire', 'Belum Divalidasi'], true)) {
                    continue;
                }
                $doc->setRelation('kru', $k);
                $doc->status_validasi = $liveStatus;
                $allDokumenPerluTindak->push($doc);
            }
        }

        $periodeDates = $allDokumenPerluTindak->pluck('tanggal_kadaluwarsa')
            ->merge($allPlacements->whereIn('status_penempatan', ['Onboard', 'Overstay'])->pluck('rencana_offboard'))
            ->merge($allCrewChanges->pluck('tanggal_rencana'))
            ->merge($allCrews->pluck('created_at'));
        $periodeOptions = FormatTanggal::periodeBulanOptions($periodeDates, false);

        $matchesCrewKapalPosisi = function (Kru $k) use ($selectedKapal, $selectedPosisi): bool {
            $kapalNama = $k->penempatanAktif?->kapal?->nama_kapal ?? ($k->kapalTerakhir?->nama_kapal ?? '-');
            $posisiNama = $k->posisi?->nama_posisi ?? '-';

            return ($selectedKapal === 'semua' || $kapalNama === $selectedKapal)
                && ($selectedPosisi === 'semua' || $posisiNama === $selectedPosisi);
        };

        $matchesPlacementKapalPosisi = function (Penempatan $p) use ($selectedKapal, $selectedPosisi): bool {
            $kapalNama = $p->kapal?->nama_kapal ?? '-';
            $posisiNama = $p->posisi?->nama_posisi ?? ($p->kru?->posisi?->nama_posisi ?? '-');

            return ($selectedKapal === 'semua' || $kapalNama === $selectedKapal)
                && ($selectedPosisi === 'semua' || $posisiNama === $selectedPosisi);
        };

        $crewsByKapalPosisi = $allCrews->filter($matchesCrewKapalPosisi)->values();
        $placementsByKapalPosisi = $allPlacements->filter($matchesPlacementKapalPosisi)->values();
        $todayStr = now()->toDateString();

        if ($selectedPeriode === 'semua') {
            $totalKru = $crewsByKapalPosisi->count();
            $kruAddedToday = $crewsByKapalPosisi->filter(fn(Kru $k) => $k->created_at?->toDateString() === $todayStr)->count();
            $kruOnboard = $crewsByKapalPosisi->whereIn('status_kru', ['Onboard', 'Overstay'])->count();
            $kruOffboard = $crewsByKapalPosisi->whereIn('status_kru', ['Offboard', 'Cuti', 'Wishlist Rejoin'])->count();

            $offboardSource = $placementsByKapalPosisi
                ->whereIn('status_penempatan', ['Onboard', 'Overstay'])
                ->values();

            $mendekatiOffboard = $offboardSource->filter(function (Penempatan $p) {
                $days = FormatTanggal::sisaHari($p->rencana_offboard);

                return $days !== null && $days <= 30;
            })->count();
        } else {
            $crewsAddedInMonth = $crewsByKapalPosisi
                ->filter(fn(Kru $k) => $k->created_at?->format('Y-m') === $selectedPeriode)
                ->values();
            $totalKru = $crewsAddedInMonth->count();
            $kruAddedToday = $crewsAddedInMonth->filter(fn(Kru $k) => $k->created_at?->toDateString() === $todayStr)->count();

            $nonCancelled = $placementsByKapalPosisi->where('status_penempatan', '!=', 'Dibatalkan');

            $onboardInMonthIds = $nonCancelled
                ->filter(function (Penempatan $p) use ($monthStart, $monthEnd) {
                    if (!$p->tanggal_onboard || $p->tanggal_onboard->gt($monthEnd)) {
                        return false;
                    }
                    $actualEnd = $p->tanggal_offboard;

                    return $actualEnd === null || $actualEnd->gte($monthStart);
                })
                ->pluck('kru_id')
                ->unique();

            $offboardInMonthIds = $placementsByKapalPosisi
                ->filter(function (Penempatan $p) use ($selectedPeriode) {
                    if ($p->status_penempatan !== 'Selesai') {
                        return false;
                    }
                    $end = $p->tanggal_offboard ?? $p->rencana_offboard;

                    return $end?->format('Y-m') === $selectedPeriode;
                })
                ->pluck('kru_id')
                ->unique();

            $addedOffboardIds = $crewsAddedInMonth
                ->whereIn('status_kru', ['Offboard', 'Cuti', 'Wishlist Rejoin'])
                ->pluck('kru_id')
                ->diff($onboardInMonthIds);

            $kruOnboard = $onboardInMonthIds->count();
            $kruOffboard = $offboardInMonthIds->merge($addedOffboardIds)->unique()->count();

            $offboardSource = $nonCancelled
                ->filter(fn(Penempatan $p) => $p->rencana_offboard?->format('Y-m') === $selectedPeriode)
                ->values();

            $mendekatiOffboard = $offboardSource->count();
        }

        $filteredCrewChanges = $allCrewChanges->filter(function (CrewChange $cc) use ($selectedPeriode, $selectedKapal, $selectedPosisi) {
            if ($selectedPeriode !== 'semua' && $cc->tanggal_rencana?->format('Y-m') !== $selectedPeriode) {
                return false;
            }
            if ($selectedKapal !== 'semua' && ($cc->kapal?->nama_kapal ?? '-') !== $selectedKapal) {
                return false;
            }
            if ($selectedPosisi !== 'semua' && !$cc->details->contains(fn(CrewChangeDetail $d) => ($d->posisi?->nama_posisi ?? '-') === $selectedPosisi)) {
                return false;
            }

            return true;
        });

        $plottingPendingCount = $filteredCrewChanges->where('status_crew_change', 'Menunggu Review')->count();

        $dokumenPerluTindak = $allDokumenPerluTindak
            ->filter(function (DokumenKru $d) use ($selectedPeriode, $matchesCrewKapalPosisi) {
                if (!$d->kru || !$matchesCrewKapalPosisi($d->kru)) {
                    return false;
                }
                if ($selectedPeriode !== 'semua' && $d->tanggal_kadaluwarsa?->format('Y-m') !== $selectedPeriode) {
                    return false;
                }

                return true;
            })
            ->sortBy(fn(DokumenKru $d) => $d->tanggal_kadaluwarsa?->timestamp ?? PHP_INT_MAX)
            ->values();

        $dokumenList = $dokumenPerluTindak->map(function (DokumenKru $d, int $idx) {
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
                'kruId' => $d->kru?->kru_id ?? '',
                'nama' => $d->kru?->nama_lengkap ?? '-',
                'kapal' => $d->kru?->penempatanAktif?->kapal?->nama_kapal ?? ($d->kru?->kapalTerakhir?->nama_kapal ?? '-'),
                'posisi' => $d->kru?->posisi?->nama_posisi ?? '-',
                'jenis' => $d->jenis_dokumen,
                'tgl' => FormatTanggal::tanggal($d->tanggal_kadaluwarsa),
                'bulan' => $d->tanggal_kadaluwarsa?->format('Y-m') ?? '',
                'sisa' => FormatTanggal::labelSisaHari($d->tanggal_kadaluwarsa),
                'status' => $statusUi,
                'badge' => $badge,
            ];
        });

        $offboardList = $offboardSource->map(fn(Penempatan $p, int $idx) => [
            'no' => $idx + 1,
            'nama' => $p->kru?->nama_lengkap ?? '-',
            'kapal' => $p->kapal?->nama_kapal ?? '-',
            'posisi' => $p->posisi?->nama_posisi ?? '-',
            'tgl' => FormatTanggal::tanggal($p->rencana_offboard),
            'bulan' => $p->rencana_offboard?->format('Y-m') ?? '',
            'sisa' => FormatTanggal::labelSisaHari($p->rencana_offboard),
        ]);

        $plottingList = $filteredCrewChanges
            ->flatMap(fn(CrewChange $cc) => $cc->details->map(function (CrewChangeDetail $d) use ($cc) {
                $d->setRelation('crewChange', $cc);

                return $d;
            }))
            ->filter(fn(CrewChangeDetail $d) => $selectedPosisi === 'semua' || ($d->posisi?->nama_posisi ?? '-') === $selectedPosisi)
            ->sortByDesc('detail_id')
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
                    'bulan' => $d->crewChange?->tanggal_rencana?->format('Y-m') ?? '',
                    'status' => $label,
                    'badge' => $badge,
                ];
            });

        $donutTotal = $kruOnboard + $kruOffboard;
        $onboardPct = $donutTotal > 0 ? round(($kruOnboard / $donutTotal) * 100, 1) : 0;
        $offboardPct = $donutTotal > 0 ? round(($kruOffboard / $donutTotal) * 100, 1) : 0;

        $mcuExpiring = $dokumenPerluTindak->where('jenis_dokumen', 'MCU')->count();
        $sbExpiring = $dokumenPerluTindak->where('jenis_dokumen', 'Buku Pelaut')->count();
        $sertifExpiring = $dokumenPerluTindak->where('jenis_dokumen', 'Sertifikat')->count();

        return view('roles.staff-crewing.dashboard', [
            'totalKru' => $totalKru,
            'kruAddedToday' => $kruAddedToday,
            'kruOnboard' => $kruOnboard,
            'kruOffboard' => $kruOffboard,
            'donutTotal' => $donutTotal,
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
            'periodeOptions' => $periodeOptions,
            'selectedPeriode' => $selectedPeriode,
            'selectedKapal' => $selectedKapal,
            'selectedPosisi' => $selectedPosisi,
            'periodeLabel' => $periodeLabel,
            'onboardManifest' => Penempatan::buildOnboardManifest($selectedKapal, $selectedPosisi, $monthStart, $monthEnd),
            'crewAvailability' => Penempatan::buildCrewAvailabilitySummary($selectedKapal, $selectedPosisi, $monthStart, $monthEnd),
        ]);
    }

    public function kru(): View
    {
        Penempatan::syncOverstayStatuses();
        $this->syncDocumentStatuses();

        $crews = Kru::with(['posisi', 'dokumen'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn(Kru $k) => $this->formatCrewRow($k))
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
            'sertif_file' => DokumenKru::fileValidationRule($request, 'sertif_file'),
            'mcu_nomor' => ['required', 'string', 'max:100'],
            'mcu_exp' => ['required', 'date'],
            'mcu_file' => DokumenKru::fileValidationRule($request, 'mcu_file'),
            'seaman_book_nomor' => ['required', 'string', 'max:100'],
            'seaman_book_exp' => ['required', 'date'],
            'seaman_book_file' => DokumenKru::fileValidationRule($request, 'seaman_book_file'),
        ], [
            'kontak.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'sertif_file.mimes' => 'Berkas Sertifikat harus berformat PDF, JPG, JPEG, atau PNG.',
            'sertif_file.max' => 'Ukuran berkas Sertifikat maksimal ' . DokumenKru::maxUploadLabel() . '.',
            'mcu_file.mimes' => 'Berkas MCU harus berformat PDF, JPG, JPEG, atau PNG.',
            'mcu_file.max' => 'Ukuran berkas MCU maksimal ' . DokumenKru::maxUploadLabel() . '.',
            'seaman_book_file.mimes' => 'Berkas Buku Pelaut harus berformat PDF, JPG, JPEG, atau PNG.',
            'seaman_book_file.max' => 'Ukuran berkas Buku Pelaut maksimal ' . DokumenKru::maxUploadLabel() . '.',
        ]);

        $posisiLabel = $validated['posisi'] ?? $validated['jabatan'] ?? null;
        if (!$posisiLabel) {
            return response()->json(['ok' => false, 'message' => 'Posisi wajib dipilih.'], 422);
        }
        $posisi = $this->resolvePosisi($posisiLabel);

        $cleanNama = Kru::cleanDisplayName($validated['nama_lengkap']);
        $cleanKontak = trim($validated['kontak']);
        $cleanEmail = !empty($validated['email']) ? strtolower(trim($validated['email'])) : null;

        // Cegah duplikasi ID kru akibat double-submit atau retry setelah galat
        $duplicate = Kru::findExistingDuplicate(
            $cleanNama,
            $cleanKontak,
            $cleanEmail,
            [
                $validated['sertif_nomor'] ?? '',
                $validated['mcu_nomor'] ?? '',
                $validated['seaman_book_nomor'] ?? '',
            ]
        );
        if ($duplicate) {
            return response()->json([
                'ok' => false,
                'message' => "Data kru atas nama {$cleanNama} sudah terdaftar di sistem (ID: {$duplicate->kru_id}). Gunakan tombol Detail lalu Edit Data Kru jika ingin memperbarui data.",
            ], 422);
        }

        $kru = DB::transaction(function () use ($request, $validated, $posisi, $cleanNama, $cleanKontak, $cleanEmail) {
            // Jika Super Admin sudah membuat akun Kru Kapal (yang otomatis membuat baseline Kru kosong),
            // lengkapi record tersebut secara in-place agar tidak menghasilkan 2 ID ganda.
            $baselineKru = Kru::findBaselineForCompletion($cleanNama, $cleanEmail);

            if ($baselineKru) {
                $baselineKru->update([
                    'nama_lengkap' => $cleanNama,
                    'posisi_id' => $posisi->posisi_id,
                    'domisili' => trim($validated['domisili']),
                    'alamat' => trim($validated['domisili']),
                    'no_hp' => $cleanKontak,
                    'email' => $cleanEmail ?: $baselineKru->email,
                ]);
                $kru = $baselineKru;
            } else {
                // Otomatis tautkan ke akun Kru Kapal yang sudah dibuat Super Admin jika email/nama cocok (tahan spasi ganda)
                $matchedUser = Kru::findMatchingKruUser($cleanNama, $cleanEmail);

                $kru = Kru::create([
                    'kru_id' => Kru::generateNextKruId(),
                    'user_id' => $matchedUser?->id,
                    'nik' => Kru::generateUniqueNik(),
                    'nama_lengkap' => $cleanNama,
                    'posisi_id' => $posisi->posisi_id,
                    'jenis_kelamin' => 'L',
                    'domisili' => trim($validated['domisili']),
                    'alamat' => trim($validated['domisili']),
                    'no_hp' => $cleanKontak,
                    'email' => $cleanEmail ?: ($matchedUser?->email ?? null),
                    'status_kru' => 'Offboard',
                ]);
            }

            DokumenKru::create([
                'kru_id' => $kru->kru_id,
                'jenis_dokumen' => 'Sertifikat',
                'nomor_dokumen' => trim($validated['sertif_nomor']),
                'tanggal_terbit' => now()->toDateString(),
                'tanggal_kadaluwarsa' => $validated['sertif_exp'],
                'file_path' => DokumenKru::storeUploadedOrKeep($request, 'sertif_file', null, 'sertifikat.pdf'),
                'status_validasi' => $this->computeDocValidasi($validated['sertif_exp']),
            ]);

            DokumenKru::create([
                'kru_id' => $kru->kru_id,
                'jenis_dokumen' => 'MCU',
                'nomor_dokumen' => trim($validated['mcu_nomor']),
                'tanggal_terbit' => now()->toDateString(),
                'tanggal_kadaluwarsa' => $validated['mcu_exp'],
                'file_path' => DokumenKru::storeUploadedOrKeep($request, 'mcu_file', null, 'mcu.pdf'),
                'status_validasi' => $this->computeDocValidasi($validated['mcu_exp']),
            ]);

            DokumenKru::create([
                'kru_id' => $kru->kru_id,
                'jenis_dokumen' => 'Buku Pelaut',
                'nomor_dokumen' => trim($validated['seaman_book_nomor']),
                'tanggal_terbit' => now()->toDateString(),
                'tanggal_kadaluwarsa' => $validated['seaman_book_exp'],
                'file_path' => DokumenKru::storeUploadedOrKeep($request, 'seaman_book_file', null, 'buku_pelaut.pdf'),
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
            'sertif_file' => DokumenKru::fileValidationRule($request, 'sertif_file'),
            'mcu_nomor' => ['nullable', 'string', 'max:100'],
            'mcu_exp' => ['nullable', 'date'],
            'mcu_file' => DokumenKru::fileValidationRule($request, 'mcu_file'),
            'seaman_book_nomor' => ['nullable', 'string', 'max:100'],
            'seaman_book_exp' => ['nullable', 'date'],
            'seaman_book_file' => DokumenKru::fileValidationRule($request, 'seaman_book_file'),
        ], [
            'kontak.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'sertif_file.mimes' => 'Berkas Sertifikat harus berformat PDF, JPG, JPEG, atau PNG.',
            'sertif_file.max' => 'Ukuran berkas Sertifikat maksimal ' . DokumenKru::maxUploadLabel() . '.',
            'mcu_file.mimes' => 'Berkas MCU harus berformat PDF, JPG, JPEG, atau PNG.',
            'mcu_file.max' => 'Ukuran berkas MCU maksimal ' . DokumenKru::maxUploadLabel() . '.',
            'seaman_book_file.mimes' => 'Berkas Buku Pelaut harus berformat PDF, JPG, JPEG, atau PNG.',
            'seaman_book_file.max' => 'Ukuran berkas Buku Pelaut maksimal ' . DokumenKru::maxUploadLabel() . '.',
        ]);

        $posisi = $this->resolvePosisi($validated['posisi'] ?? $validated['jabatan'] ?? null);

        DB::transaction(function () use ($request, $kru, $validated, $posisi) {
            $cleanNama = Kru::cleanDisplayName($validated['nama_lengkap']);
            $updateData = [
                'nama_lengkap' => $cleanNama,
                'posisi_id' => $posisi->posisi_id,
                'no_hp' => trim($validated['kontak']),
                'domisili' => trim($validated['domisili']),
                'alamat' => trim($validated['domisili']),
            ];

            if (!$kru->user_id) {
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

            $syncDoc = function (string $jenis, string $fileField, ?string $nomor, ?string $exp, string $defaultName) use ($request, $kru) {
                $cleanNomor = is_string($nomor) ? trim($nomor) : '';
                if ($cleanNomor === '' || $cleanNomor === '-') {
                    return;
                }
                $existing = $kru->dokumen()->where('jenis_dokumen', $jenis)->first();
                $payload = [
                    'nomor_dokumen' => $cleanNomor,
                    'tanggal_kadaluwarsa' => $exp ?: $existing?->tanggal_kadaluwarsa,
                    'file_path' => DokumenKru::storeUploadedOrKeep($request, $fileField, $existing?->file_path, $defaultName),
                    'status_validasi' => $this->computeDocValidasi($exp ?: $existing?->tanggal_kadaluwarsa?->format('Y-m-d')),
                ];
                if ($existing) {
                    $existing->update($payload);
                } else {
                    $kru->dokumen()->create(array_merge($payload, ['jenis_dokumen' => $jenis, 'tanggal_terbit' => now()->toDateString()]));
                }
            };

            $syncDoc('Sertifikat', 'sertif_file', $validated['sertif_nomor'] ?? null, $validated['sertif_exp'] ?? null, 'sertifikat.pdf');
            $syncDoc('MCU', 'mcu_file', $validated['mcu_nomor'] ?? null, $validated['mcu_exp'] ?? null, 'mcu.pdf');
            $syncDoc('Buku Pelaut', 'seaman_book_file', $validated['seaman_book_nomor'] ?? null, $validated['seaman_book_exp'] ?? null, 'buku_pelaut.pdf');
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

        foreach ($kru->dokumen as $dok) {
            $dok->deletePhysicalFile();
        }
        $kru->delete();
        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'DELETE_KRU', 'kru', $id, "Menghapus data kru {$nama}");

        return response()->json([
            'ok' => true,
            'message' => "Data kru {$nama} berhasil dihapus dari database!",
        ]);
    }

    protected function mapJenisKapal(string $label): string
    {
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
            'Other' => 'Other',
        ];

        return $jenisMap[$label] ?? 'Other';
    }

    protected function formatVesselRow(Kapal $v): array
    {
        $onboardRows = $v->penempatanAktif->values()->map(function (Penempatan $p, int $idx) {
            $docs = $p->kru?->dokumen?->sortByDesc('dokumen_id') ?? collect();
            $sb = $docs->firstWhere('jenis_dokumen', 'Buku Pelaut');
            $mcu = $docs->firstWhere('jenis_dokumen', 'MCU');

            $days = FormatTanggal::sisaHari($p->rencana_offboard);
            if ($p->isOverstay()) {
                $statusUi = 'Overstay (' . max(1, abs((int) $days)) . ' Hari)';
                $statusKey = 'overstay';
            } elseif ($days !== null && $days <= 30) {
                $statusUi = 'Mendekati Offboard';
                $statusKey = 'soon';
            } else {
                $statusUi = 'Onboard Aktif';
                $statusKey = 'active';
            }

            return [
                'no' => $idx + 1,
                'dept' => strtolower($p->posisi?->departemen ?? 'deck'),
                'posisi' => $p->posisi?->nama_posisi ?? '-',
                'nama' => $p->kru?->nama_lengkap ?? '-',
                'tglOnboard' => FormatTanggal::tanggal($p->tanggal_onboard),
                'tglOffboard' => FormatTanggal::tanggal($p->rencana_offboard),
                'durasiKontrak' => ($p->durasi_kontrak_bulan ?? 3) . ' Bulan',
                'seamanBook' => $sb?->nomor_dokumen ?? '-',
                'mcu' => $mcu ? ($mcu->status_validasi === 'Valid' ? 'Fit to Sea Duty' : $mcu->status_validasi) : 'Belum Ada',
                'status' => $statusUi,
                'statusKey' => $statusKey,
            ];
        })->all();

        $master = $v->penempatanAktif->first(fn($p) => $p->posisi?->kode_posisi === 'MAS');
        $officer = $v->penempatanAktif->first(fn($p) => $p->posisi?->kode_posisi === 'CO');

        $masterName = $master?->kru?->nama_lengkap;
        if (!$masterName) {
            $plottedMaster = CrewChangeDetail::with(['kruNaik', 'posisi'])
                ->whereHas('posisi', fn($q) => $q->where('kode_posisi', 'MAS'))
                ->whereHas('crewChange', fn($q) => $q->where('kapal_id', $v->kapal_id)->whereIn('status_crew_change', ['Menunggu Review', 'Disetujui Manager', 'Diterbitkan SPM']))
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
    }

    public function kapal(): View
    {
        Penempatan::syncOverstayStatuses();
        $this->syncDocumentStatuses();

        $vessels = Kapal::with(['penempatanAktif.kru.dokumen', 'penempatanAktif.posisi'])
            ->orderBy('kapal_id')
            ->get()
            ->map(fn(Kapal $v) => $this->formatVesselRow($v))
            ->values();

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

        $jenisEnum = $this->mapJenisKapal($validated['kategori_kapal']);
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

        $vessel->load(['penempatanAktif.kru.dokumen', 'penempatanAktif.posisi']);

        return response()->json([
            'ok' => true,
            'message' => "Kapal {$vessel->nama_kapal} berhasil ditambahkan ke database!",
            'vessel' => $this->formatVesselRow($vessel),
        ], 201);
    }

    public function updateKapal(Request $request, Kapal $kapal): JsonResponse
    {
        $validated = $request->validate([
            'nama_kapal' => ['required', 'string', 'max:100'],
            'kategori_kapal' => ['required', 'string', 'max:50'],
            'total_kru' => ['required', 'integer', 'min:1', 'max:250'],
            'lokasi_kapal' => ['required', 'string', 'max:150'],
            'status' => ['required', 'string'],
        ]);

        Penempatan::syncOverstayStatuses();
        $activeCount = $kapal->penempatanAktif()->count();
        if ((int) $validated['total_kru'] < $activeCount) {
            return response()->json([
                'ok' => false,
                'message' => "Kapasitas kru tidak boleh kurang dari jumlah kru yang sedang onboard saat ini ({$activeCount} kru).",
            ], 422);
        }

        $jenisEnum = $this->mapJenisKapal($validated['kategori_kapal']);
        $statusEnum = $validated['status'] === 'Sedang Berlayar' ? 'Aktif Beroperasi' : 'Sandar';

        $kapal->update([
            'nama_kapal' => trim($validated['nama_kapal']),
            'jenis_kapal' => $jenisEnum,
            'lokasi_kapal' => trim($validated['lokasi_kapal']),
            'kapasitas_kru' => (int) $validated['total_kru'],
            'status_kapal' => $statusEnum,
        ]);

        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'UPDATE_KAPAL', 'kapal', $kapal->kapal_id, "Memperbarui data kapal {$kapal->nama_kapal} ({$kapal->kapal_id})");

        $kapal->load(['penempatanAktif.kru.dokumen', 'penempatanAktif.posisi']);

        return response()->json([
            'ok' => true,
            'message' => "Data kapal {$kapal->nama_kapal} berhasil diperbarui!",
            'vessel' => $this->formatVesselRow($kapal),
        ]);
    }

    public function destroyKapal(Kapal $kapal): JsonResponse
    {
        $reasons = [];
        if ($kapal->penempatan()->exists()) {
            $reasons[] = 'riwayat penempatan kru';
        }
        if ($kapal->crewChanges()->exists()) {
            $reasons[] = 'data plotting crew change';
        }
        if ($kapal->riwayatMutasi()->exists()) {
            $reasons[] = 'riwayat surat mutasi';
        }

        if ($reasons !== []) {
            return response()->json([
                'ok' => false,
                'message' => "Kapal {$kapal->nama_kapal} tidak dapat dihapus karena masih terkait dengan " . implode(', ', $reasons) . '.',
            ], 422);
        }

        $id = $kapal->kapal_id;
        $nama = $kapal->nama_kapal;
        $kapal->delete();

        $actor = $this->resolveActor('staff-crewing');
        $this->logActivity($actor, 'DELETE_KAPAL', 'kapal', $id, "Menghapus data kapal {$nama} ({$id})");

        return response()->json([
            'ok' => true,
            'message' => "Data kapal {$nama} berhasil dihapus dari database!",
        ]);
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
        $this->syncDocumentStatuses();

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
                } elseif ($days !== null && $days <= 30) {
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
                    'hasFile' => $d->hasPhysicalFile(),
                    'fileUrl' => $d->hasPhysicalFile() ? route('dokumen.file', $d->dokumen_id) : null,
                    'catatan' => $d->catatan ?: 'Dokumen legal kepelautan terdata di sistem PT Andalan.',
                ];
            })->values();

        return view('roles.staff-crewing.dokumen', [
            'initialDocs' => $docs,
            'posisiList' => Posisi::orderBy('posisi_id')->get(),
            'kruOptions' => Kru::with('posisi')->orderBy('nama_lengkap')->get()->map(fn(Kru $k) => [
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
            'file' => DokumenKru::fileValidationRule($request, 'file'),
        ], [
            'file.mimes' => 'Berkas dokumen harus berformat PDF, JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran berkas dokumen maksimal ' . DokumenKru::maxUploadLabel() . '.',
        ]);

        $posisiLabel = $validated['posisi'] ?? $validated['jabatan'] ?? null;
        $kru = Kru::whereRaw('LOWER(nama_lengkap) = ?', [strtolower(trim($validated['kru']))])->first();
        if (!$kru) {
            $posisi = $this->resolvePosisi($posisiLabel);
            $kru = Kru::create([
                'kru_id' => Kru::generateNextKruId(),
                'nik' => Kru::generateUniqueNik(),
                'nama_lengkap' => Kru::cleanDisplayName($validated['kru']),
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
            'file_path' => DokumenKru::storeUploadedOrKeep(
                $request,
                'file',
                null,
                strtolower(str_replace(' ', '_', $jenisEnum)) . '_' . $kru->kru_id . '.pdf'
            ),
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
        $rosterModels = CrewChange::with(['kapal', 'pembuat', 'reviewer', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun.dokumen'])
            ->latest('created_at')
            ->get();

        $rosters = $rosterModels
            ->map(fn(CrewChange $cc) => $this->formatCrewChangeForRoster($cc))
            ->values();

        $periodeOptions = FormatTanggal::periodeBulanOptions($rosterModels->pluck('tanggal_rencana'), true);

        $crewMasterList = Kru::with('posisi')
            ->orderBy('nama_lengkap')
            ->get()
            ->map(fn(Kru $k) => [
                'id' => $k->kru_id,
                'nama' => $k->nama_lengkap,
                'posisi' => $k->posisi?->nama_posisi ?? 'Able Seaman',
                'status' => in_array($k->status_kru, ['Onboard', 'Overstay'], true) ? 'Onboard' : 'Tersedia',
            ])->values();

        $kapalList = Kapal::orderBy('nama_kapal')->get();
        $kapalMaster = $kapalList->map(fn(Kapal $k) => [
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
            'periodeOptions' => $periodeOptions,
        ]);
    }

    /**
     * Resolve kru secara ketat terhadap master Data Kru (talent pool).
     */
    protected function resolvePoolKru(?string $kruId, ?string $nama): ?Kru
    {
        if ($kruId && trim($kruId) !== '') {
            $byId = Kru::with('posisi')->find(trim($kruId));
            if ($byId) {
                return $byId;
            }
        }

        return Kru::findByNormalizedName($nama);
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
            'crews.*.kru_id' => ['nullable', 'string', 'max:20'],
            'crews.*.nama' => ['required', 'string'],
            'crews.*.posisi' => ['required', 'string'],
        ], [
            'crews.required' => 'Minimal harus ada 1 kru dari Data Kru (talent pool) yang dipilih pada plotting ini.',
            'crews.min' => 'Minimal harus ada 1 kru dari Data Kru (talent pool) yang dipilih pada plotting ini.',
            'crews.*.nama.required' => 'Nama kru wajib dipilih dari Data Kru (talent pool) dan tidak boleh kosong.',
            'crews.*.posisi.required' => 'Posisi setiap kru wajib dipilih.',
        ]);

        $kapal = Kapal::where('nama_kapal', $validated['kapal'])
            ->orWhere('kapal_id', $validated['kapal'])
            ->firstOrFail();

        $resolvedCrews = [];
        $seenKruIds = [];
        foreach ($validated['crews'] as $c) {
            $rawName = trim((string) ($c['nama'] ?? ''));
            $rawPosisi = trim((string) ($c['posisi'] ?? ''));
            if ($rawName === '') {
                return response()->json([
                    'ok' => false,
                    'message' => 'Baris kru tidak boleh kosong. Mohon pilih kru dari Data Kru (talent pool).',
                ], 422);
            }
            if ($rawPosisi === '') {
                return response()->json([
                    'ok' => false,
                    'message' => "Posisi untuk kru {$rawName} wajib dipilih.",
                ], 422);
            }

            $kruNaik = $this->resolvePoolKru($c['kru_id'] ?? null, $rawName);
            if (!$kruNaik) {
                return response()->json([
                    'ok' => false,
                    'message' => "Kru '{$rawName}' tidak terdaftar di Data Kru (talent pool). Silakan pilih kru dari daftar data kru yang tersedia atau daftarkan terlebih dahulu di menu Data Kru.",
                ], 422);
            }

            if (in_array($kruNaik->kru_id, $seenKruIds, true)) {
                return response()->json([
                    'ok' => false,
                    'message' => "Kru '{$kruNaik->nama_lengkap}' tidak boleh dimasukkan lebih dari satu kali dalam satu plotting.",
                ], 422);
            }
            $seenKruIds[] = $kruNaik->kru_id;

            $resolvedCrews[] = [
                'kru' => $kruNaik,
                'posisi' => $this->resolvePosisi($rawPosisi),
            ];
        }

        if (count($resolvedCrews) === 0) {
            return response()->json([
                'ok' => false,
                'message' => 'Minimal harus ada 1 kru dari Data Kru (talent pool) yang dimasukkan pada plotting ini.',
            ], 422);
        }

        if ($kapal->kapasitas_kru && count($resolvedCrews) > (int) $kapal->kapasitas_kru) {
            return response()->json([
                'ok' => false,
                'message' => "Jumlah kru yang diinput (" . count($resolvedCrews) . " kru) melebihi kapasitas maksimal kapal {$kapal->nama_kapal} ({$kapal->kapasitas_kru} kru).",
            ], 422);
        }

        $actor = $this->resolveActor('staff-crewing', ['crewing-manager']);
        $isManagerActor = $actor?->role?->slug === 'crewing-manager';
        $asDraft = (bool) ($validated['as_draft'] ?? false);
        $status = $asDraft ? 'Draft' : ($isManagerActor ? 'Disetujui Manager' : 'Menunggu Review');

        $cc = DB::transaction(function () use ($validated, $resolvedCrews, $kapal, $actor, $status, $isManagerActor, $asDraft) {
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
                'direview_oleh' => (!$asDraft && $isManagerActor) ? $actor->id : null,
                'tgl_review' => (!$asDraft && $isManagerActor) ? now() : null,
                'catatan_staff' => trim($validated['catatan'] ?? ''),
                'catatan_manager' => (!$asDraft && $isManagerActor)
                    ? 'Disusun dan disetujui langsung oleh Crewing Manager.'
                    : null,
                'status_crew_change' => $status,
            ]);

            foreach ($resolvedCrews as $entry) {
                CrewChangeDetail::create([
                    'cc_id' => $cc->cc_id,
                    'posisi_id' => $entry['posisi']->posisi_id,
                    'tipe_perubahan' => 'Onboard Baru',
                    'kru_naik_id' => $entry['kru']->kru_id,
                    'kru_turun_id' => null,
                    'alasan' => null,
                    'catatan' => null,
                ]);
            }

            return $cc->load(['kapal', 'pembuat', 'reviewer', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun.dokumen']);
        });

        $this->logActivity(
            $actor,
            'CREATE_CC',
            'crew_change',
            $cc->cc_id,
            $asDraft
                ? "Menyimpan draf plotting {$cc->cc_id} untuk {$kapal->nama_kapal}"
                : ($isManagerActor
                    ? "Menyusun & menyetujui langsung plotting kru {$cc->cc_id} untuk {$kapal->nama_kapal} (diteruskan ke Crewing Executive)"
                    : "Mengajukan plotting kru {$cc->cc_id} untuk {$kapal->nama_kapal}")
        );

        if (!$asDraft) {
            $tglStr = FormatTanggal::tanggal($cc->tanggal_rencana);
            if ($isManagerActor) {
                Notifikasi::sendToRole(
                    'crewing-executive',
                    'Plotting Disetujui, Siap Terbit SPM',
                    "Crewing Manager menyusun dan menyetujui langsung plotting {$cc->cc_id} untuk kapal {$kapal->nama_kapal} (" . $cc->details->count() . " kru, jadwal {$tglStr}). Siap dibuatkan Surat Perintah Mutasi.",
                    'plotting',
                    '/crewing-executive/surat-mutasi?ref=' . urlencode($cc->cc_id)
                );
                Notifikasi::sendToRole(
                    'staff-crewing',
                    'Plotting Disusun Langsung oleh Manager',
                    "Crewing Manager menyusun dan menyetujui plotting {$cc->cc_id} untuk kapal {$kapal->nama_kapal} (" . $cc->details->count() . " kru, jadwal {$tglStr}).",
                    'plotting',
                    '/staff-crewing/roster'
                );
            } else {
                $senderRole = $actor?->role?->role_name ?: 'Staff Crewing';
                Notifikasi::sendToRole(
                    'crewing-manager',
                    'Plotting Baru Perlu Review',
                    "{$senderRole} mengajukan plotting {$cc->cc_id} untuk kapal {$kapal->nama_kapal} (" . $cc->details->count() . " kru, jadwal {$tglStr}) yang menunggu persetujuan Anda.",
                    'plotting',
                    '/crewing-manager/review-plotting'
                );
            }

            foreach ($cc->details as $detail) {
                if ($detail->kruNaik) {
                    Notifikasi::sendToKru(
                        $detail->kruNaik,
                        $isManagerActor ? 'Penugasan Plotting Disetujui' : 'Anda Masuk Rencana Plotting',
                        $isManagerActor
                            ? "Rencana penugasan Anda di kapal {$kapal->nama_kapal} (" . ($detail->posisi?->nama_posisi ?? '-') . ", jadwal {$tglStr}) telah disetujui Crewing Manager. Menunggu penerbitan Surat Perintah Mutasi."
                            : "Anda masuk rencana penugasan plotting {$cc->cc_id} di kapal {$kapal->nama_kapal} sebagai " . ($detail->posisi?->nama_posisi ?? '-') . " pada {$tglStr} di {$cc->pelabuhan}.",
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
                : ($isManagerActor
                    ? "Plotting {$cc->cc_id} berhasil disusun & disetujui langsung oleh Crewing Manager, lalu diteruskan ke Crewing Executive!"
                    : "Plotting {$cc->cc_id} berhasil diajukan ke Crewing Manager!"),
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
            'as_draft' => ['nullable', 'boolean'],
            'edit_mode' => ['required', 'in:tambah,ganti'],
            'crews' => ['nullable', 'array'],
            'replace_crews' => ['nullable', 'array'],
        ]);

        $kapal = Kapal::where('nama_kapal', $validated['kapal'])
            ->orWhere('kapal_id', $validated['kapal'])
            ->firstOrFail();

        $incomingCrews = array_values(array_filter(
            $validated['crews'] ?? [],
            fn($c) => trim((string) ($c['nama'] ?? '')) !== ''
        ));
        $incomingReplace = array_values(array_filter(
            $validated['replace_crews'] ?? [],
            fn($r) => trim((string) ($r['nama'] ?? '')) !== '' || trim((string) ($r['kruPengganti'] ?? '')) !== ''
        ));

        $resolvedAdded = [];
        $resolvedReplace = [];

        if ($validated['edit_mode'] === 'tambah') {
            $existingIds = $crewChange->details()->pluck('kru_naik_id')->filter()->all();
            $seenIds = $existingIds;
            foreach ($incomingCrews as $c) {
                $rawName = trim((string) ($c['nama'] ?? ''));
                $kruNaik = $this->resolvePoolKru($c['kru_id'] ?? null, $rawName);
                if (!$kruNaik) {
                    return response()->json([
                        'ok' => false,
                        'message' => "Kru '{$rawName}' tidak terdaftar di Data Kru (talent pool). Mohon pilih kru dari daftar data kru yang tersedia.",
                    ], 422);
                }
                if (in_array($kruNaik->kru_id, $seenIds, true)) {
                    return response()->json([
                        'ok' => false,
                        'message' => "Kru '{$kruNaik->nama_lengkap}' sudah ada dalam daftar plotting ini.",
                    ], 422);
                }
                $seenIds[] = $kruNaik->kru_id;
                $resolvedAdded[] = [
                    'kru' => $kruNaik,
                    'posisi' => $this->resolvePosisi($c['posisi'] ?? $kruNaik->posisi?->nama_posisi),
                ];
            }
            if ($crewChange->details()->count() === 0 && count($resolvedAdded) === 0) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Minimal harus ada 1 kru dari Data Kru (talent pool) pada plotting ini.',
                ], 422);
            }
        } else {
            if (count($incomingReplace) === 0) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Minimal harus ada 1 pasangan pergantian kru yang valid pada mode Ganti Kru.',
                ], 422);
            }
            foreach ($incomingReplace as $r) {
                $turunNama = trim((string) ($r['nama'] ?? ''));
                $naikNama = trim((string) ($r['kruPengganti'] ?? ''));
                if ($turunNama === '' || $naikNama === '') {
                    return response()->json([
                        'ok' => false,
                        'message' => 'Nama kru sebelumnya dan nama kru pengganti wajib diisi dari Data Kru (talent pool).',
                    ], 422);
                }
                $kruTurun = $this->resolvePoolKru($r['kru_turun_id'] ?? null, $turunNama);
                $kruNaik = $this->resolvePoolKru($r['kru_naik_id'] ?? null, $naikNama);
                if (!$kruTurun) {
                    return response()->json([
                        'ok' => false,
                        'message' => "Kru sebelumnya '{$turunNama}' tidak terdaftar di Data Kru (talent pool).",
                    ], 422);
                }
                if (!$kruNaik) {
                    return response()->json([
                        'ok' => false,
                        'message' => "Kru pengganti '{$naikNama}' tidak terdaftar di Data Kru (talent pool).",
                    ], 422);
                }
                if ($kruTurun->kru_id === $kruNaik->kru_id) {
                    return response()->json([
                        'ok' => false,
                        'message' => "Kru pengganti tidak boleh sama dengan kru yang digantikan ({$kruTurun->nama_lengkap}).",
                    ], 422);
                }
                $resolvedReplace[] = [
                    'kruTurun' => $kruTurun,
                    'kruNaik' => $kruNaik,
                    'posisi' => $this->resolvePosisi($r['posisiPengganti'] ?? $r['posisi'] ?? $kruNaik->posisi?->nama_posisi),
                    'alasan' => $this->normalizeAlasan($r['alasan'] ?? 'Selesai Kontrak'),
                ];
            }
        }

        if ($kapal->kapasitas_kru) {
            if ($validated['edit_mode'] === 'tambah') {
                $totalAfterAdd = $crewChange->details()->count() + count($resolvedAdded);
                if ($totalAfterAdd > (int) $kapal->kapasitas_kru) {
                    return response()->json([
                        'ok' => false,
                        'message' => "Total kru ({$totalAfterAdd} kru) melebihi kapasitas maksimal kapal {$kapal->nama_kapal} ({$kapal->kapasitas_kru} kru).",
                    ], 422);
                }
            } elseif (count($resolvedReplace) > (int) $kapal->kapasitas_kru) {
                return response()->json([
                    'ok' => false,
                    'message' => "Jumlah kru pergantian (" . count($resolvedReplace) . " kru) melebihi kapasitas maksimal kapal {$kapal->nama_kapal} ({$kapal->kapasitas_kru} kru).",
                ], 422);
            }
        }

        $actor = $this->resolveActor('staff-crewing', ['crewing-manager']);
        $isManagerActor = $actor?->role?->slug === 'crewing-manager';
        $previousStatus = $crewChange->status_crew_change;
        $keepUnpublished = $request->boolean('as_draft', false);

        if ($previousStatus === 'Perlu Revisi') {
            $nextStatus = $keepUnpublished ? 'Perlu Revisi' : ($isManagerActor ? 'Disetujui Manager' : 'Menunggu Review');
        } elseif ($previousStatus === 'Draft') {
            $nextStatus = ($request->has('as_draft') && !$keepUnpublished)
                ? ($isManagerActor ? 'Disetujui Manager' : 'Menunggu Review')
                : 'Draft';
        } else {
            $nextStatus = $previousStatus;
        }

        $resubmitted = $previousStatus === 'Perlu Revisi' && in_array($nextStatus, ['Menunggu Review', 'Disetujui Manager'], true);
        $submittedFromDraft = $previousStatus === 'Draft' && in_array($nextStatus, ['Menunggu Review', 'Disetujui Manager'], true);
        $autoApprovedByManager = $isManagerActor && $nextStatus === 'Disetujui Manager' && $previousStatus !== 'Disetujui Manager';
        $addedDetails = [];

        DB::transaction(function () use ($crewChange, $validated, $resolvedAdded, $resolvedReplace, $kapal, $nextStatus, $autoApprovedByManager, $actor, &$addedDetails) {
            $nextJenis = $crewChange->jenis_cc;
            if ($validated['edit_mode'] === 'ganti' && !empty($resolvedReplace)) {
                $nextJenis = 'Pergantian Kru';
            } elseif (!empty($resolvedAdded)) {
                $nextJenis = 'Tambahan Kru';
            }

            $updatePayload = [
                'kapal_id' => $kapal->kapal_id,
                'pelabuhan' => trim($validated['pelabuhan']),
                'tanggal_rencana' => $validated['tanggal'],
                'jenis_cc' => $nextJenis,
                'catatan_staff' => trim($validated['catatan'] ?? '') ?: $crewChange->catatan_staff,
                'status_crew_change' => $nextStatus,
            ];

            if ($autoApprovedByManager) {
                $updatePayload['direview_oleh'] = $actor?->id;
                $updatePayload['tgl_review'] = now();
                $updatePayload['catatan_manager'] = 'Disusun dan disetujui langsung oleh Crewing Manager.';
            }

            $crewChange->update($updatePayload);

            if ($validated['edit_mode'] === 'ganti' && !empty($resolvedReplace)) {
                $crewChange->details()->delete();
                foreach ($resolvedReplace as $entry) {
                    CrewChangeDetail::create([
                        'cc_id' => $crewChange->cc_id,
                        'posisi_id' => $entry['posisi']->posisi_id,
                        'tipe_perubahan' => 'Pergantian',
                        'kru_naik_id' => $entry['kruNaik']->kru_id,
                        'kru_turun_id' => $entry['kruTurun']->kru_id,
                        'alasan' => $entry['alasan'],
                    ]);
                }
            } elseif (!empty($resolvedAdded)) {
                foreach ($resolvedAdded as $entry) {
                    CrewChangeDetail::create([
                        'cc_id' => $crewChange->cc_id,
                        'posisi_id' => $entry['posisi']->posisi_id,
                        'tipe_perubahan' => 'Onboard Baru',
                        'kru_naik_id' => $entry['kru']->kru_id,
                        'kru_turun_id' => null,
                        'alasan' => null,
                        'catatan' => null,
                    ]);
                    $addedDetails[] = [$entry['kru'], $entry['posisi']->nama_posisi];
                }
            }
        });

        $crewChange->load(['kapal', 'pembuat', 'reviewer', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun.dokumen']);
        $this->logActivity(
            $actor,
            'UPDATE_CC',
            'crew_change',
            $crewChange->cc_id,
            $autoApprovedByManager
            ? "Memperbarui & menyetujui langsung plotting kru {$crewChange->cc_id} ({$kapal->nama_kapal})"
            : ($resubmitted
                ? "Memperbarui revisi dan mengajukan kembali plotting kru {$crewChange->cc_id} ({$kapal->nama_kapal})"
                : "Memperbarui plotting kru {$crewChange->cc_id} ({$kapal->nama_kapal})")
        );

        if ($autoApprovedByManager) {
            $tglStr = FormatTanggal::tanggal($crewChange->tanggal_rencana);
            Notifikasi::sendToRole(
                'crewing-executive',
                'Plotting Disetujui, Siap Terbit SPM',
                "Crewing Manager menyusun dan menyetujui langsung plotting {$crewChange->cc_id} untuk kapal {$kapal->nama_kapal} (jadwal {$tglStr}). Siap dibuatkan Surat Perintah Mutasi.",
                'plotting',
                '/crewing-executive/surat-mutasi?ref=' . urlencode($crewChange->cc_id)
            );
        } elseif ($crewChange->status_crew_change === 'Menunggu Review') {
            $senderRole = $actor?->role?->role_name ?: 'Staff Crewing';
            Notifikasi::sendToRole(
                'crewing-manager',
                'Pembaruan Plotting Perlu Review',
                $resubmitted
                ? "{$senderRole} menyelesaikan revisi dan mengajukan kembali plotting {$crewChange->cc_id} untuk kapal {$kapal->nama_kapal}. Silakan review kembali."
                : "{$senderRole} memperbarui plotting {$crewChange->cc_id} untuk kapal {$kapal->nama_kapal}. Silakan lakukan review.",
                'plotting',
                '/crewing-manager/review-plotting'
            );
        }

        $isSubmittedStatus = !in_array($crewChange->status_crew_change, ['Draft', 'Perlu Revisi'], true);

        if ($validated['edit_mode'] === 'tambah' && !empty($addedDetails) && $isSubmittedStatus) {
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

        if ($validated['edit_mode'] === 'ganti' && $isSubmittedStatus) {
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

        $responseMessage = match (true) {
            $autoApprovedByManager => "Perubahan plotting {$crewChange->cc_id} berhasil disimpan & disetujui langsung ke Crewing Executive!",
            $resubmitted => "Perubahan plotting {$crewChange->cc_id} berhasil disimpan dan diajukan kembali ke Crewing Manager!",
            $submittedFromDraft => "Perubahan draf plotting {$crewChange->cc_id} berhasil disimpan dan diajukan ke Crewing Manager!",
            $crewChange->status_crew_change === 'Perlu Revisi' => "Perubahan revisi plotting {$crewChange->cc_id} berhasil disimpan! Klik 'Ajukan Lagi' jika siap dikirim kembali ke Crewing Manager.",
            default => "Perubahan plotting {$crewChange->cc_id} berhasil disimpan ke database!",
        };

        return response()->json([
            'ok' => true,
            'message' => $responseMessage,
            'roster' => $this->formatCrewChangeForRoster($crewChange),
        ]);
    }

    public function publishRoster(CrewChange $crewChange): JsonResponse
    {
        if (!in_array($crewChange->status_crew_change, ['Draft', 'Perlu Revisi'], true)) {
            return response()->json([
                'ok' => false,
                'message' => "Plotting {$crewChange->cc_id} saat ini berstatus {$crewChange->status_crew_change} dan tidak dapat diajukan ulang.",
            ], 422);
        }

        $crewChange->load(['details']);
        if ($crewChange->details->isEmpty() || $crewChange->details->contains(fn(CrewChangeDetail $d) => $d->kru_naik_id === null)) {
            return response()->json([
                'ok' => false,
                'message' => "Plotting {$crewChange->cc_id} belum memiliki daftar kru valid dari Data Kru (talent pool). Mohon edit plotting terlebih dahulu.",
            ], 422);
        }

        $actor = $this->resolveActor('staff-crewing', ['crewing-manager']);
        $isManagerActor = $actor?->role?->slug === 'crewing-manager';
        $wasRevision = $crewChange->status_crew_change === 'Perlu Revisi';

        if ($isManagerActor) {
            $crewChange->update([
                'status_crew_change' => 'Disetujui Manager',
                'direview_oleh' => $actor?->id,
                'tgl_review' => now(),
                'catatan_manager' => 'Disusun dan disetujui langsung oleh Crewing Manager.',
            ]);
        } else {
            $crewChange->update(['status_crew_change' => 'Menunggu Review']);
        }
        $crewChange->load(['kapal', 'pembuat', 'reviewer', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun.dokumen']);

        $this->logActivity(
            $actor,
            $isManagerActor ? 'APPROVE_CC' : ($wasRevision ? 'RESUBMIT_CC' : 'PUBLISH_CC'),
            'crew_change',
            $crewChange->cc_id,
            $isManagerActor
            ? "Menyetujui langsung plotting {$crewChange->cc_id} dan meneruskannya ke Crewing Executive"
            : ($wasRevision
                ? "Mengajukan kembali hasil revisi plotting {$crewChange->cc_id} ke Crewing Manager"
                : "Mengajukan draf plotting {$crewChange->cc_id} ke Crewing Manager")
        );

        $kapalNama = $crewChange->kapal?->nama_kapal ?? '-';
        $tglStr = FormatTanggal::tanggal($crewChange->tanggal_rencana);

        if ($isManagerActor) {
            Notifikasi::sendToRole(
                'crewing-executive',
                'Plotting Disetujui, Siap Terbit SPM',
                "Crewing Manager menyetujui langsung plotting {$crewChange->cc_id} untuk kapal {$kapalNama} (" . $crewChange->details->count() . " kru, jadwal {$tglStr}). Siap dibuatkan Surat Perintah Mutasi.",
                'plotting',
                '/crewing-executive/surat-mutasi?ref=' . urlencode($crewChange->cc_id)
            );
        } else {
            $senderRole = $actor?->role?->role_name ?: 'Staff Crewing';
            Notifikasi::sendToRole(
                'crewing-manager',
                $wasRevision ? 'Pengajuan Ulang Plotting Hasil Revisi' : 'Plotting Baru Perlu Review',
                $wasRevision
                ? "{$senderRole} mengajukan kembali plotting {$crewChange->cc_id} untuk kapal {$kapalNama} (" . $crewChange->details->count() . " kru, jadwal {$tglStr}) setelah direvisi. Silakan review kembali."
                : "{$senderRole} mengajukan draf plotting {$crewChange->cc_id} untuk kapal {$kapalNama} (" . $crewChange->details->count() . " kru, jadwal {$tglStr}) untuk direview.",
                'plotting',
                '/crewing-manager/review-plotting'
            );
        }

        foreach ($crewChange->details as $detail) {
            if ($detail->kruNaik) {
                Notifikasi::sendToKru(
                    $detail->kruNaik,
                    $isManagerActor ? 'Penugasan Plotting Disetujui' : 'Anda Masuk Rencana Plotting',
                    $isManagerActor
                        ? "Rencana penugasan Anda di kapal {$kapalNama} (" . ($detail->posisi?->nama_posisi ?? '-') . ", jadwal {$tglStr}) telah disetujui Crewing Manager."
                        : "Anda masuk pengajuan plotting {$crewChange->cc_id} di kapal {$kapalNama} sebagai " . ($detail->posisi?->nama_posisi ?? '-') . " pada {$tglStr}.",
                    'plotting',
                    '/kru-kapal/jadwal-penugasan'
                );
            }
        }

        return response()->json([
            'ok' => true,
            'message' => $isManagerActor
                ? "Plotting {$crewChange->cc_id} berhasil disetujui langsung oleh Crewing Manager dan diteruskan ke Crewing Executive!"
                : ($wasRevision
                    ? "Plotting {$crewChange->cc_id} hasil revisi berhasil diajukan kembali ke Crewing Manager!"
                    : "Plotting {$crewChange->cc_id} berhasil diajukan ke Crewing Manager!"),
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
        $actor = $this->resolveActor('staff-crewing', ['crewing-manager']);
        $this->logActivity($actor, 'DELETE_CC', 'crew_change', $id, "Menghapus draf plotting {$id}");

        return response()->json([
            'ok' => true,
            'message' => "Jadwal plotting {$id} berhasil dihapus dari database.",
        ]);
    }

    /**
     * Sajikan berkas fisik dokumen pelaut secara terproteksi (inline preview atau ?download=1).
     * Kru Kapal hanya boleh mengakses dokumen miliknya sendiri.
     */
    public function serveDokumenFile(Request $request, DokumenKru $dokumen): StreamedResponse|JsonResponse
    {
        $user = $request->user();
        $user?->loadMissing('role');
        $slug = $user?->role?->slug;

        $dokumen->loadMissing('kru');

        if ($slug === 'kru-kapal') {
            if (!$dokumen->kru || (int) $dokumen->kru->user_id !== (int) $user->id) {
                if ($request->expectsJson()) {
                    return response()->json(['ok' => false, 'message' => 'Anda tidak berhak mengakses berkas milik pelaut lain.'], 403);
                }
                abort(403, 'Anda tidak berhak mengakses berkas milik pelaut lain.');
            }
        } elseif (!in_array($slug, ['staff-crewing', 'crewing-manager', 'crewing-executive', 'head-support', 'super-admin'], true)) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Anda tidak memiliki hak akses ke berkas ini.'], 403);
            }
            abort(403, 'Anda tidak memiliki hak akses ke berkas ini.');
        }

        if (!$dokumen->fileExistsInStorage()) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Berkas fisik belum diunggah ke server.'], 404);
            }
            abort(404, 'Berkas fisik belum diunggah ke server.');
        }

        $ext = strtolower(pathinfo((string) $dokumen->file_path, PATHINFO_EXTENSION) ?: 'pdf');
        $safeBase = preg_replace('/[^A-Za-z0-9._-]+/', '_', ($dokumen->jenis_dokumen ?? 'dokumen') . '_' . ($dokumen->nomor_dokumen ?? $dokumen->dokumen_id));
        $downloadName = trim((string) $safeBase, '_') . '.' . $ext;
        $disk = DokumenKru::storageDisk();

        if ($request->boolean('download')) {
            return $disk->download($dokumen->file_path, $downloadName);
        }

        return $disk->response($dokumen->file_path, $downloadName);
    }
}
