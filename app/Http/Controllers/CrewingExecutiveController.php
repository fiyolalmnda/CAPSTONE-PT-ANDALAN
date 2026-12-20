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
use App\Models\RiwayatMutasi;
use App\Support\FormatTanggal;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CrewingExecutiveController extends Controller
{
    use ResolvesRoleActor;

    protected function formatWaRaw(?string $phone): string
    {
        $clean = preg_replace('/[^0-9]/', '', (string) $phone);
        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }

        return $clean ?: '6281200000000';
    }

    protected function formatWaDisplay(?string $phone): string
    {
        $raw = $this->formatWaRaw($phone);
        if (str_starts_with($raw, '62') && strlen($raw) >= 10) {
            return '+62 ' . substr($raw, 2, 3) . '-' . substr($raw, 5, 4) . '-' . substr($raw, 9);
        }

        return $phone ?: '-';
    }

    public function dashboard(Request $request): View
    {
        $selectedKapal = trim((string) $request->query('kapal', 'semua')) ?: 'semua';
        $selectedPosisi = trim((string) $request->query('posisi', 'semua')) ?: 'semua';

        $allCallings = CallingKru::with(['kru.posisi', 'mutasi.kapal', 'mutasi.posisi'])
            ->latest('created_at')
            ->get()
            ->filter(function (CallingKru $c) use ($selectedKapal, $selectedPosisi) {
                $kapal = $c->mutasi?->kapal?->nama_kapal ?? '-';
                $posisi = $c->mutasi?->posisi?->nama_posisi ?? ($c->kru?->posisi?->nama_posisi ?? '-');

                return ($selectedKapal === 'semua' || $kapal === $selectedKapal)
                    && ($selectedPosisi === 'semua' || $posisi === $selectedPosisi);
            })
            ->values();

        $belumDihubungi = $allCallings->where('status_calling', 'Belum Dihubungi')->count();
        $menungguRespon = $allCallings->where('status_calling', 'Menunggu Respon')->count();
        $dikonfirmasi = $allCallings->where('status_calling', 'Dikonfirmasi')->count();
        $dibatalkan = $allCallings->where('status_calling', 'Dibatalkan')->count();
        $tidakDapatDihubungi = $allCallings->where('status_calling', 'Tidak Dapat Dihubungi')->count();
        $totalCalling = $allCallings->count();

        $pct = fn(int $n) => $totalCalling > 0 ? round(($n / $totalCalling) * 100, 1) : 0.0;

        $callingStats = [
            'total' => $totalCalling,
            'belum' => ['count' => $belumDihubungi, 'pct' => $pct($belumDihubungi)],
            'menunggu' => ['count' => $menungguRespon, 'pct' => $pct($menungguRespon)],
            'bersedia' => ['count' => $dikonfirmasi, 'pct' => $pct($dikonfirmasi)],
            'tidakBersedia' => ['count' => $dibatalkan, 'pct' => $pct($dibatalkan)],
            'tidakDapat' => ['count' => $tidakDapatDihubungi, 'pct' => $pct($tidakDapatDihubungi)],
        ];

        $approvedStatuses = ['Disetujui Manager', 'Diterbitkan SPM'];

        $ccDetails = CrewChangeDetail::with(['crewChange.kapal', 'kruNaik.kapalTerakhir', 'kruTurun.kapalTerakhir', 'posisi'])
            ->whereHas('crewChange', fn($q) => $q->whereIn('status_crew_change', $approvedStatuses))
            ->latest('detail_id')
            ->get()
            ->filter(function (CrewChangeDetail $d) use ($selectedKapal, $selectedPosisi) {
                $kapalTujuan = $d->crewChange?->kapal?->nama_kapal ?? '-';
                $posisi = $d->posisi?->nama_posisi ?? '-';

                return ($selectedKapal === 'semua' || $kapalTujuan === $selectedKapal)
                    && ($selectedPosisi === 'semua' || $posisi === $selectedPosisi);
            })
            ->values();

        $mutasiRows = RiwayatMutasi::with(['kru', 'kapal', 'posisi'])
            ->latest('tanggal_input')
            ->get()
            ->filter(function (RiwayatMutasi $m) use ($selectedKapal, $selectedPosisi) {
                $kapal = $m->kapal?->nama_kapal ?? '-';
                $posisi = $m->posisi?->nama_posisi ?? '-';

                return ($selectedKapal === 'semua' || $kapal === $selectedKapal)
                    && ($selectedPosisi === 'semua' || $posisi === $selectedPosisi);
            })
            ->values();

        $penempatanTerjadwal = $mutasiRows->where('status_onoff_mutasi', 'On Signing')->count();
        $menungguSpm = CrewChange::with(['kapal', 'details.posisi'])
            ->where('status_crew_change', 'Disetujui Manager')
            ->get()
            ->filter(function (CrewChange $cc) use ($selectedKapal, $selectedPosisi) {
                if ($selectedKapal !== 'semua' && ($cc->kapal?->nama_kapal ?? '-') !== $selectedKapal) {
                    return false;
                }
                if ($selectedPosisi !== 'semua' && !$cc->details->contains(fn(CrewChangeDetail $d) => ($d->posisi?->nama_posisi ?? '-') === $selectedPosisi)) {
                    return false;
                }

                return true;
            })
            ->count();
        $totalSpm = $mutasiRows->pluck('no_spm')->unique()->count();

        // Rencana vs Realisasi per Kapal (hanya plotting yang sudah disetujui Manager, mengikuti filter)
        $vesselsQuery = Kapal::orderBy('nama_kapal');
        if ($selectedKapal !== 'semua') {
            $vesselsQuery->where('nama_kapal', $selectedKapal);
        }
        $vessels = $vesselsQuery->get();
        $kapalRealisasi = $vessels->map(function (Kapal $v) use ($ccDetails, $mutasiRows) {
            $rencana = $ccDetails->filter(fn(CrewChangeDetail $d) => $d->crewChange?->kapal_id === $v->kapal_id)->count();
            $realisasi = $mutasiRows->where('kapal_id', $v->kapal_id)->count();

            return [
                'kapal' => $v->nama_kapal,
                'rencana' => $rencana,
                'realisasi' => $realisasi,
            ];
        })->values();

        $totalRencana = $kapalRealisasi->sum('rencana');
        $totalRealisasi = $kapalRealisasi->sum('realisasi');
        $maxBar = max(1, (int) $kapalRealisasi->max(fn($r) => max($r['rencana'], $r['realisasi'])));
        $persenRealisasi = $totalRencana > 0 ? round(($totalRealisasi / $totalRencana) * 100, 1) : 0;

        // 4 Live Tables (Crewing Executive hanya menerima plotting yang sudah disetujui Manager)
        $callingTable = $allCallings->map(fn(CallingKru $c, int $idx) => [
            'no' => $idx + 1,
            'nama' => $c->kru?->nama_lengkap ?? '-',
            'posisi' => $c->mutasi?->posisi?->nama_posisi ?? ($c->kru?->posisi?->nama_posisi ?? '-'),
            'kapal' => $c->mutasi?->kapal?->nama_kapal ?? '-',
            'status' => $c->status_calling,
        ]);

        $rotasiTable = $ccDetails->map(fn(CrewChangeDetail $d, int $idx) => [
            'no' => $idx + 1,
            'nama' => $d->kruNaik?->nama_lengkap ?? ($d->kruTurun?->nama_lengkap ?? ($d->catatan ?: '-')),
            'posisi' => $d->posisi?->nama_posisi ?? '-',
            'kapalAsal' => $d->kruNaik?->kapalTerakhir?->nama_kapal ?? '-',
            'kapalTujuan' => $d->crewChange?->kapal?->nama_kapal ?? '-',
            'tglOffboard' => $d->kruTurun?->tgl_kontrak_selesai ? FormatTanggal::tanggal($d->kruTurun->tgl_kontrak_selesai) : '-',
            'tglOnboard' => FormatTanggal::tanggal($d->crewChange?->tanggal_rencana),
            'status' => $d->crewChange?->status_crew_change ?? '-',
        ]);

        $crewChangeTable = $ccDetails->map(fn(CrewChangeDetail $d, int $idx) => [
            'no' => $idx + 1,
            'tanggal' => FormatTanggal::tanggal($d->crewChange?->tanggal_rencana),
            'kapal' => $d->crewChange?->kapal?->nama_kapal ?? '-',
            'posisi' => $d->posisi?->nama_posisi ?? '-',
            'kruKeluar' => $d->kruTurun?->nama_lengkap ?? '-',
            'kruPengganti' => $d->kruNaik?->nama_lengkap ?? ($d->catatan ?: '-'),
            'status' => $d->crewChange?->status_crew_change ?? '-',
        ]);

        $mutasiTable = $mutasiRows
            ->groupBy('no_spm')
            ->values()
            ->map(function (Collection $group) {
                $first = $group->first();
                $crewNames = $group->map(fn(RiwayatMutasi $m) => $m->kru?->nama_lengkap)->filter()->values();
                $namaLabel = $crewNames->count() > 1
                    ? $crewNames->first() . ' (+' . ($crewNames->count() - 1) . ' kru lainnya)'
                    : ($crewNames->first() ?? '-');
                $posisiLabel = $group->count() > 1
                    ? $group->count() . ' Personil'
                    : ($first->posisi?->nama_posisi ?? '-');

                return [
                    'noSurat' => $first->no_spm,
                    'nama' => $namaLabel,
                    'posisi' => $posisiLabel,
                    'kapal' => $first->kapal?->nama_kapal ?? '-',
                    'jenis' => $first->jenis_mutasi ?: ($first->status_onoff_mutasi === 'Off Signing' ? 'Offboard' : 'Onboard / Rotasi'),
                    'tanggal' => FormatTanggal::tanggal($first->tanggal_mutasi),
                    'status' => $group->every(fn(RiwayatMutasi $m) => $m->status_onoff_mutasi === 'Selesai')
                        ? 'Selesai'
                        : $first->status_onoff_mutasi,
                ];
            });

        return view('roles.crewing-executive.dashboard', [
            'belumDihubungi' => $belumDihubungi,
            'penempatanTerjadwal' => $penempatanTerjadwal,
            'menungguSpm' => $menungguSpm,
            'totalSpm' => $totalSpm,
            'totalCalling' => $totalCalling,
            'callingStats' => $callingStats,
            'kapalRealisasi' => $kapalRealisasi,
            'totalRencana' => $totalRencana,
            'totalRealisasi' => $totalRealisasi,
            'maxBar' => $maxBar,
            'persenRealisasi' => number_format($persenRealisasi, 1, ',', '.'),
            'callingTable' => $callingTable,
            'rotasiTable' => $rotasiTable,
            'crewChangeTable' => $crewChangeTable,
            'mutasiTable' => $mutasiTable,
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
            'posisiNames' => Posisi::orderBy('posisi_id')->pluck('nama_posisi'),
            'selectedKapal' => $selectedKapal,
            'selectedPosisi' => $selectedPosisi,
            'onboardManifest' => Penempatan::buildOnboardManifest($selectedKapal, $selectedPosisi),
            'crewAvailability' => Penempatan::buildCrewAvailabilitySummary($selectedKapal, $selectedPosisi),
        ]);
    }

    public function plottingKru(): View
    {
        DokumenKru::syncStatuses();

        // Crewing Executive HANYA menerima plotting yang sudah disetujui oleh Crewing Manager
        $plottingModels = CrewChange::with(['kapal', 'pembuat', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun'])
            ->whereIn('status_crew_change', ['Disetujui Manager', 'Diterbitkan SPM'])
            ->orderByDesc('tgl_review')
            ->latest('updated_at')
            ->get();

        $plottings = $plottingModels
            ->map(function (CrewChange $cc) {
                $statusReview = 'Disetujui Manager';
                $statusOtorisasi = $cc->status_crew_change === 'Diterbitkan SPM'
                    ? 'Surat Mutasi Terbit'
                    : 'Siap Terbit SPM';
                $days = FormatTanggal::sisaHari($cc->tanggal_rencana);
                $urgensi = $cc->status_crew_change === 'Diterbitkan SPM'
                    ? 'Selesai'
                    : ($days !== null && $days <= 3 ? "Tinggi (H-{$days})" : ($days !== null && $days <= 7 ? "Sedang (H-{$days})" : 'Normal'));

                $kruExchange = $cc->details->map(function (CrewChangeDetail $d) {
                    $mcu = $d->kruNaik?->dokumen?->sortByDesc('dokumen_id')->firstWhere('jenis_dokumen', 'MCU');

                    return [
                        'posisi' => $d->posisi?->nama_posisi ?? '-',
                        'offName' => $d->kruTurun?->nama_lengkap ?? '-',
                        'onName' => $d->kruNaik?->nama_lengkap ?? ($d->catatan ?: '-'),
                        'offStatus' => $d->alasan ?: 'Penugasan Onboard',
                        'onDocStatus' => $d->dokumen_check ?: 'Lengkap & Valid',
                        'onMcu' => $mcu ? ($mcu->status_validasi === 'Valid' ? 'Fit for Sea Duty' : $mcu->status_validasi) : 'Belum Ada MCU',
                    ];
                })->values()->all();

                return [
                    'id' => $cc->cc_id,
                    'kapal' => $cc->kapal?->nama_kapal ?? '-',
                    'tipeKapal' => $cc->kapal?->jenis_kapal ?? 'MV',
                    'pelabuhan' => $cc->pelabuhan,
                    'tanggalEst' => FormatTanggal::tanggal($cc->tanggal_rencana),
                    'bulan' => $cc->tanggal_rencana?->format('Y-m') ?? now()->format('Y-m'),
                    'diajukanOleh' => ($cc->pembuat?->name ?? 'Staff Crewing') . ' (Staff Crewing)',
                    'tanggalPengajuan' => FormatTanggal::tanggal($cc->created_at),
                    'statusReviewManager' => $statusReview,
                    'statusOtorisasi' => $statusOtorisasi,
                    'statusBadge' => $cc->status_crew_change === 'Disetujui Manager' ? 'emerald' : 'sky',
                    'urgensi' => $urgensi,
                    'kruExchange' => $kruExchange,
                    'catatanStaff' => $cc->catatan_staff ?: '-',
                    'catatanManager' => $cc->catatan_manager ?: '-',
                ];
            })->values();

        return view('roles.crewing-executive.plotting-kru', [
            'initialPlottings' => $plottings,
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
            'periodeOptions' => FormatTanggal::periodeBulanOptions($plottingModels->pluck('tanggal_rencana'), true),
        ]);
    }

    public function suratMutasi(Request $request): View
    {
        $approvedPlots = CrewChange::with(['kapal', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun.dokumen'])
            ->whereIn('status_crew_change', ['Disetujui Manager', 'Diterbitkan SPM'])
            ->orderByRaw("CASE WHEN status_crew_change = 'Disetujui Manager' THEN 0 ELSE 1 END")
            ->latest('updated_at')
            ->get();

        $nextSeq = RiwayatMutasi::distinct('no_spm')->count('no_spm') + 1;
        $romanMonths = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
        $romanMonth = $romanMonths[(int) now()->format('n')];
        $year = now()->format('Y');
        do {
            $suggestedNoSurat = str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT) . "/SPM-AML/CREW/{$romanMonth}/{$year}";
            $exists = RiwayatMutasi::where('no_spm', $suggestedNoSurat)->exists();
            if ($exists) {
                $nextSeq++;
            }
        } while ($exists);

        $plottingTemplates = $approvedPlots->map(function (CrewChange $cc) use ($suggestedNoSurat) {
            $hasReplacement = $cc->details->contains(fn(CrewChangeDetail $d) => $d->tipe_perubahan === 'Pergantian' && $d->kru_turun_id);

            return [
                'cc_id' => $cc->cc_id,
                'kapal' => $cc->kapal?->nama_kapal ?? '-',
                'kapal_id' => $cc->kapal_id,
                'pelabuhan' => $cc->pelabuhan,
                'tglEfektif' => $cc->tanggal_rencana?->format('Y-m-d') ?? '',
                'jenisMutasi' => $hasReplacement ? 'Rotasi Antar Kru (Crew Change)' : 'Penugasan Baru (Onboard)',
                'status' => $cc->status_crew_change,
                'noSurat' => $suggestedNoSurat,
                'kruList' => $cc->details->map(function (CrewChangeDetail $d) {
                    $sbOn = $d->kruNaik?->dokumen?->firstWhere('jenis_dokumen', 'Buku Pelaut');
                    $sbOff = $d->kruTurun?->dokumen?->firstWhere('jenis_dokumen', 'Buku Pelaut');
                    $mcuOn = $d->kruNaik?->dokumen?->firstWhere('jenis_dokumen', 'MCU');

                    return [
                        'kruOnId' => $d->kru_naik_id,
                        'namaOn' => $d->kruNaik?->nama_lengkap ?? '',
                        'posisiOn' => $d->posisi?->nama_posisi ?? '',
                        'noBukuPelautOn' => $sbOn?->nomor_dokumen ?? '-',
                        'mcuStatus' => $mcuOn ? ('Fit for Sea Duty (' . FormatTanggal::tanggal($mcuOn->tanggal_kadaluwarsa) . ')') : 'Fit for Sea Duty',
                        'kruOffId' => $d->kru_turun_id,
                        'namaOff' => $d->kruTurun?->nama_lengkap ?? '',
                        'posisiOff' => $d->kruTurun ? ($d->posisi?->nama_posisi ?? '') : '',
                        'noBukuPelautOff' => $sbOff?->nomor_dokumen ?? '-',
                        'alasanOff' => $d->alasan ?: '',
                    ];
                })->values()->all(),
            ];
        })->values();

        $masterCrew = Kru::with(['posisi', 'dokumen'])->orderBy('nama_lengkap')->get()->map(function (Kru $k) {
            $sb = $k->dokumen->firstWhere('jenis_dokumen', 'Buku Pelaut');

            return [
                'kru_id' => $k->kru_id,
                'nama' => $k->nama_lengkap,
                'posisi' => $k->posisi?->nama_posisi ?? '-',
                'noBukuPelaut' => $sb?->nomor_dokumen ?? '-',
            ];
        })->values();

        // Hanya izinkan pre-select ref jika plotting tersebut benar-benar sudah disetujui Manager
        $requestedRef = (string) $request->query('ref', '');
        $selectedRef = $plottingTemplates->contains('cc_id', $requestedRef) ? $requestedRef : '';

        return view('roles.crewing-executive.surat-mutasi', [
            'plottingTemplates' => $plottingTemplates,
            'masterCrew' => $masterCrew,
            'suggestedNoSurat' => $suggestedNoSurat,
            'selectedRef' => $selectedRef,
            'kapalList' => Kapal::orderBy('nama_kapal')->get(),
        ]);
    }

    public function storeSuratMutasi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ref_plotting' => ['nullable', 'string', 'exists:crew_change,cc_id'],
            'nama_kapal' => ['nullable', 'string', 'max:100'],
            'pelabuhan' => ['nullable', 'string', 'max:150'],
            'no_surat' => ['required', 'string', 'max:50'],
            'tgl_surat' => ['nullable', 'date'],
            'tgl_efektif' => ['required', 'date'],
            'jenis_mutasi' => ['nullable', 'string', 'max:100'],
            'penandatangan' => ['nullable', 'string', 'max:120'],
            'posisi_penandatangan' => ['nullable', 'string', 'max:100'],
            'jabatan_penandatangan' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string'],
            'kru_list' => ['required', 'array', 'min:1'],
            'kru_list.*.namaOn' => ['required', 'string'],
        ]);

        $cc = !empty($validated['ref_plotting'])
            ? CrewChange::with(['kapal', 'details'])->find($validated['ref_plotting'])
            : null;

        if ($cc && !in_array($cc->status_crew_change, ['Disetujui Manager', 'Diterbitkan SPM'], true)) {
            return response()->json([
                'ok' => false,
                'message' => "Plotting {$cc->cc_id} belum disetujui oleh Crewing Manager. Surat Perintah Mutasi hanya dapat diterbitkan setelah mendapatkan persetujuan Crewing Manager.",
            ], 422);
        }

        $kapal = $cc?->kapal
            ?? (!empty($validated['nama_kapal']) ? Kapal::where('nama_kapal', trim($validated['nama_kapal']))->first() : null);

        if (!$kapal) {
            return response()->json(['ok' => false, 'message' => 'Kapal penugasan tidak ditemukan di database.'], 422);
        }

        $actor = $this->resolveActor('crewing-executive');
        $penandatangan = trim($validated['penandatangan'] ?? '') ?: ($actor?->name ?? 'Crewing Executive');
        $posisiTtd = trim($validated['posisi_penandatangan'] ?? $validated['jabatan_penandatangan'] ?? 'Crewing Executive');
        $pelabuhan = trim($validated['pelabuhan'] ?? ($cc?->pelabuhan ?? ($kapal->lokasi_kapal ?? '-')));
        $tglSurat = !empty($validated['tgl_surat']) ? Carbon::parse($validated['tgl_surat'])->toDateString() : now()->toDateString();
        $jenisMutasi = trim($validated['jenis_mutasi'] ?? '') ?: null;

        // Pastikan seluruh kru dalam 1 kali penerbitan SPM menggunakan 1 nomor SPM yang sama (1 dokumen PDF)
        $docNoSpm = trim($validated['no_surat']);
        if (RiwayatMutasi::where('no_spm', $docNoSpm)->exists()) {
            $suffix = 2;
            while (RiwayatMutasi::where('no_spm', "{$docNoSpm}-R{$suffix}")->exists()) {
                $suffix++;
            }
            $docNoSpm = "{$docNoSpm}-R{$suffix}";
        }

        $createdSpm = DB::transaction(function () use ($validated, $cc, $kapal, $actor, $penandatangan, $posisiTtd, $pelabuhan, $tglSurat, $jenisMutasi, $docNoSpm) {
            $results = [];
            $tglEfektif = Carbon::parse($validated['tgl_efektif']);
            $hasAnyOff = collect($validated['kru_list'])->contains(fn($r) => !empty($r['namaOff']) && $r['namaOff'] !== '-');
            $resolvedJenis = $jenisMutasi ?: ($hasAnyOff ? 'Rotasi Antar Kru (Crew Change)' : 'Penugasan Baru (Onboard)');

            foreach ($validated['kru_list'] as $row) {
                $kruOff = null;
                $kruOn = Kru::findByNormalizedName($row['namaOn'] ?? '');
                if (!$kruOn) {
                    continue;
                }

                $posisiName = $row['posisiOn'] ?? $row['jabatanOn'] ?? '';
                $posisi = Posisi::where('nama_posisi', $posisiName)->first()
                    ?? $kruOn->posisi
                    ?? Posisi::first();

                $mutasi = RiwayatMutasi::create([
                    'no_spm' => $docNoSpm,
                    'cc_id' => $cc?->cc_id,
                    'kru_id' => $kruOn->kru_id,
                    'kapal_id' => $kapal->kapal_id,
                    'pelabuhan' => $pelabuhan,
                    'posisi_id' => $posisi->posisi_id,
                    'tanggal_input' => now(),
                    'tanggal_surat' => $tglSurat,
                    'tanggal_mutasi' => $tglEfektif->toDateString(),
                    'diterbitkan_oleh' => $actor->id,
                    'penandatangan' => $penandatangan,
                    'posisi_penandatangan' => $posisiTtd,
                    'jenis_mutasi' => $resolvedJenis,
                    'status_onoff_mutasi' => 'On Signing',
                    'catatan' => trim($validated['catatan'] ?? ('Mutasi onboard ke ' . $kapal->nama_kapal)),
                ]);

                // Sinkronkan penempatan aktif & status kru agar langsung terbaca di Staff Crewing, Head of Support, dan Kru Kapal
                Penempatan::where('kru_id', $kruOn->kru_id)
                    ->whereIn('status_penempatan', ['Onboard', 'Overstay'])
                    ->update([
                        'status_penempatan' => 'Selesai',
                        'tanggal_offboard' => $tglEfektif->toDateString(),
                    ]);

                $rencanaOffboard = $tglEfektif->copy()->addMonths(3);
                $initialStatus = $rencanaOffboard->copy()->startOfDay()->lt(now()->startOfDay()) ? 'Overstay' : 'Onboard';

                Penempatan::create([
                    'kru_id' => $kruOn->kru_id,
                    'kapal_id' => $kapal->kapal_id,
                    'posisi_id' => $posisi->posisi_id,
                    'tanggal_onboard' => $tglEfektif->toDateString(),
                    'rencana_offboard' => $rencanaOffboard->toDateString(),
                    'durasi_kontrak_bulan' => 3,
                    'status_penempatan' => $initialStatus,
                    'pelabuhan_sandar' => $pelabuhan,
                    'catatan' => "Penempatan otomatis dari SPM {$docNoSpm}",
                ]);

                $kruOn->update([
                    'status_kru' => $initialStatus,
                    'kapal_terakhir_id' => $kapal->kapal_id,
                    'tgl_kontrak_mulai' => $tglEfektif->toDateString(),
                    'tgl_kontrak_selesai' => $rencanaOffboard->toDateString(),
                ]);

                if (!empty($row['namaOff']) && $row['namaOff'] !== '-') {
                    $kruOff = Kru::findByNormalizedName($row['namaOff']);
                    if ($kruOff && $kruOff->kru_id !== $kruOn->kru_id) {
                        Penempatan::where('kru_id', $kruOff->kru_id)
                            ->whereIn('status_penempatan', ['Onboard', 'Overstay'])
                            ->update([
                                'status_penempatan' => 'Selesai',
                                'tanggal_offboard' => $tglEfektif->toDateString(),
                            ]);
                        $alasanOff = $row['alasanOff'] ?? '';
                        $kruOff->update([
                            'status_kru' => $alasanOff === 'Cuti' ? 'Cuti' : 'Offboard',
                        ]);
                    }
                }

                $days = FormatTanggal::sisaHari($validated['tgl_efektif']);
                $urgensi = ($days !== null && $days <= 1) ? 'h1'
                    : (($days !== null && $days <= 2) ? 'h2'
                        : (($days !== null && $days <= 3) ? 'h3'
                            : (($days !== null && $days <= 7) ? 'minggu_ini' : 'normal')));

                // Pemanggilan WhatsApp tetap dibuat per kru (satu per satu)
                CallingKru::create([
                    'mutasi_id' => $mutasi->mutasi_id,
                    'kru_id' => $kruOn->kru_id,
                    'status_calling' => 'Belum Dihubungi',
                    'urgensi' => $urgensi,
                    'pesan_template' => 'konfirmasi',
                    'no_wa' => $this->formatWaRaw($kruOn->no_hp),
                    'dipanggil_oleh' => $actor->id,
                    'catatan' => "Terbit otomatis dari SPM {$docNoSpm} untuk penugasan di {$kapal->nama_kapal}",
                ]);

                // Kirim notifikasi web langsung ke akun Kru yang naik (Onboard)
                Notifikasi::sendToKru(
                    $kruOn,
                    'Anda Dijadwalkan Onboard!',
                    "Surat Perintah Mutasi ({$docNoSpm}) telah diterbitkan. Anda ditugaskan Onboard di kapal {$kapal->nama_kapal} sebagai {$posisi->nama_posisi} efektif " . FormatTanggal::tanggal($tglEfektif) . " di {$pelabuhan}.",
                    'onboard',
                    '/kru-kapal/jadwal-penugasan'
                );

                // Jika ada kru turun (Offboard), kirim notifikasi web juga ke akunnya
                if (isset($kruOff) && $kruOff && $kruOff->kru_id !== $kruOn->kru_id) {
                    $alasanOffText = !empty($row['alasanOff']) ? " (Alasan: {$row['alasanOff']})." : '.';
                    Notifikasi::sendToKru(
                        $kruOff,
                        'Jadwal Offboard Diterbitkan',
                        "Anda dijadwalkan Offboard dari kapal {$kapal->nama_kapal} efektif " . FormatTanggal::tanggal($tglEfektif) . $alasanOffText,
                        'mutasi',
                        '/kru-kapal/jadwal-penugasan'
                    );
                }

                $results[] = $mutasi;
            }

            if ($cc) {
                $cc->update([
                    'status_crew_change' => 'Diterbitkan SPM',
                    'tanggal_pelaksanaan' => $tglEfektif->toDateString(),
                ]);
            }

            return $results;
        });

        $this->logActivity(
            $actor,
            'PUBLISH_SPM',
            'mutasi',
            $docNoSpm,
            "Menerbitkan Surat Perintah Mutasi {$docNoSpm} untuk {$kapal->nama_kapal} (" . count($createdSpm) . ' kru dalam 1 dokumen SPM)'
        );

        $tglEfektifStr = FormatTanggal::tanggal($validated['tgl_efektif']);
        $jumlahKru = count($createdSpm);

        Notifikasi::sendToRole(
            'head-support',
            'Penugasan Kru Baru (SPM Terbit)',
            "SPM {$docNoSpm} diterbitkan untuk kapal {$kapal->nama_kapal} ({$jumlahKru} kru onboard efektif {$tglEfektifStr}). Silakan pantau kesiapan operasional dan MCU.",
            'mutasi',
            '/head-support/monitoring-mcu'
        );

        Notifikasi::sendToRole(
            'staff-crewing',
            'Surat Perintah Mutasi Diterbitkan',
            "Crewing Executive menerbitkan SPM {$docNoSpm} untuk kapal {$kapal->nama_kapal} ({$jumlahKru} kru).",
            'mutasi',
            '/staff-crewing/roster'
        );

        Notifikasi::sendToRole(
            'crewing-manager',
            'SPM Diterbitkan oleh Executive',
            "SPM {$docNoSpm} untuk kapal {$kapal->nama_kapal} telah resmi disahkan dan diterbitkan.",
            'mutasi',
            '/crewing-manager/riwayat-review'
        );

        Notifikasi::sendToRole(
            'super-admin',
            'Penerbitan Surat Mutasi Baru',
            "Crewing Executive menerbitkan SPM {$docNoSpm} untuk kapal {$kapal->nama_kapal}.",
            'mutasi',
            '/super-admin/log-aktivitas'
        );

        return response()->json([
            'ok' => true,
            'message' => "Surat Perintah Mutasi {$docNoSpm} ({$jumlahKru} kru dalam 1 dokumen) berhasil diterbitkan dan tersinkron ke seluruh role!",
            'no_surat' => $docNoSpm,
            'pdf_url' => route('crewing-executive.riwayat-mutasi.pdf', ['no_spm' => $docNoSpm]),
            'count' => $jumlahKru,
        ], 201);
    }

    public function callingKru(): View
    {
        $crews = CallingKru::with(['mutasi.kapal', 'mutasi.posisi', 'mutasi.crewChange', 'kru.dokumen', 'kru.posisi'])
            ->latest('created_at')
            ->get()
            ->map(function (CallingKru $c) {
                $sb = $c->kru?->dokumen?->firstWhere('jenis_dokumen', 'Buku Pelaut');
                $tglMutasi = $c->mutasi?->tanggal_mutasi;
                $days = FormatTanggal::sisaHari($tglMutasi);
                $hariH = $days === null ? '-' : ($days <= 0 ? 'Hari H' : ($days <= 2 ? "H-{$days} (Mendesak)" : "H-{$days}"));
                $statusUi = match ($c->status_calling) {
                    'Dikonfirmasi' => 'Terkonfirmasi Siap',
                    'Tidak Dapat Dihubungi' => 'Perlu Koordinasi',
                    default => $c->status_calling,
                };

                return [
                    'id' => $c->calling_id,
                    'nama' => $c->kru?->nama_lengkap ?? '-',
                    'posisi' => $c->mutasi?->posisi?->nama_posisi ?? ($c->kru?->posisi?->nama_posisi ?? '-'),
                    'noBukuPelaut' => $sb?->nomor_dokumen ?? '-',
                    'kapalTujuan' => $c->mutasi?->kapal?->nama_kapal ?? '-',
                    'pelabuhan' => $c->mutasi?->crewChange?->pelabuhan ?? ($c->mutasi?->kapal?->lokasi_kapal ?? '-'),
                    'tglOnboard' => FormatTanggal::tanggal($tglMutasi),
                    'hariH' => $hariH,
                    'urgensi' => $c->urgensi,
                    'noHpRaw' => $this->formatWaRaw($c->kru?->no_hp ?: $c->no_wa),
                    'noHpFormatted' => $this->formatWaDisplay($c->kru?->no_hp ?: $c->no_wa),
                    'noSpm' => $c->mutasi?->no_spm ?? '-',
                    'statusCalling' => $statusUi,
                    'dbStatus' => $c->status_calling,
                    'terakhirDihubungi' => $c->tgl_terakhir_dihubungi ? FormatTanggal::tanggalWaktu($c->tgl_terakhir_dihubungi) : '-',
                    'catatan' => $c->catatan ?: '-',
                ];
            })->values();

        return view('roles.crewing-executive.calling-kru', [
            'initialCrews' => $crews,
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
        ]);
    }

    public function updateCallingKru(Request $request, CallingKru $calling): JsonResponse
    {
        $validated = $request->validate([
            'status_calling' => ['required', 'string'],
            'pesan_template' => ['nullable', 'string', 'max:50'],
            'pesan_custom' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
        ]);

        $statusDb = match ($validated['status_calling']) {
            'Terkonfirmasi Siap', 'Dikonfirmasi' => 'Dikonfirmasi',
            'Perlu Koordinasi', 'Tidak Dapat Dihubungi' => 'Tidak Dapat Dihubungi',
            'Menunggu Respon' => 'Menunggu Respon',
            'Dibatalkan' => 'Dibatalkan',
            default => 'Menunggu Respon',
        };

        $actor = $this->resolveActor('crewing-executive');
        $calling->update([
            'status_calling' => $statusDb,
            'tgl_terakhir_dihubungi' => now(),
            'pesan_template' => $validated['pesan_template'] ?? $calling->pesan_template,
            'pesan_custom' => $validated['pesan_custom'] ?? $calling->pesan_custom,
            'dipanggil_oleh' => $actor?->id ?? $calling->dipanggil_oleh,
            'catatan' => $validated['catatan'] ?? $calling->catatan,
        ]);

        if ($statusDb === 'Dikonfirmasi' && $calling->mutasi) {
            $calling->mutasi->update(['status_onoff_mutasi' => 'Selesai']);
        }

        $calling->load(['kru', 'mutasi.kapal']);
        $this->logActivity(
            $actor,
            'CALL_KRU',
            'calling_kru',
            (string) $calling->calling_id,
            "Memperbarui status pemanggilan WA {$calling->kru?->nama_lengkap} menjadi {$statusDb}"
        );

        $kapalNama = $calling->mutasi?->kapal?->nama_kapal ?? '-';
        $tglOnboardStr = FormatTanggal::tanggal($calling->mutasi?->tanggal_mutasi);

        if ($statusDb === 'Dikonfirmasi') {
            Notifikasi::sendToKru(
                $calling->kru,
                'Konfirmasi Onboard Tercatat',
                "Kesiapan Onboard Anda di kapal {$kapalNama} ({$tglOnboardStr}) telah dikonfirmasi oleh Crewing Executive.",
                'onboard',
                '/kru-kapal/jadwal-penugasan'
            );
            Notifikasi::sendToRole(
                'head-support',
                'Kru Terkonfirmasi Siap Onboard',
                ($calling->kru?->nama_lengkap ?? 'Kru') . " telah mengonfirmasi siap Onboard di kapal {$kapalNama} pada {$tglOnboardStr}.",
                'calling',
                '/head-support/monitoring-mcu'
            );
        } elseif ($statusDb === 'Menunggu Respon') {
            Notifikasi::sendToKru(
                $calling->kru,
                'Pemanggilan Onboard dari Crewing',
                "Crewing Executive telah menghubungi Anda terkait jadwal Onboard di kapal {$kapalNama} ({$tglOnboardStr}). Mohon segera konfirmasi kesiapan Anda.",
                'calling',
                '/kru-kapal/jadwal-penugasan'
            );
        } else {
            Notifikasi::sendToKru(
                $calling->kru,
                'Status Pemanggilan Diperbarui',
                "Status pemanggilan penugasan Anda di kapal {$kapalNama} diperbarui menjadi: {$statusDb}.",
                'calling',
                '/kru-kapal/jadwal-penugasan'
            );
        }

        return response()->json([
            'ok' => true,
            'statusCalling' => $statusDb === 'Dikonfirmasi' ? 'Terkonfirmasi Siap' : ($statusDb === 'Tidak Dapat Dihubungi' ? 'Perlu Koordinasi' : $statusDb),
            'terakhirDihubungi' => FormatTanggal::tanggalWaktu($calling->tgl_terakhir_dihubungi),
            'message' => "Status pemanggilan {$calling->kru?->nama_lengkap} diperbarui menjadi {$statusDb}.",
        ]);
    }

    protected function formatSpmGroup(Collection $group): array
    {
        /** @var RiwayatMutasi $first */
        $first = $group->first();

        $crews = $group->values()->map(function (RiwayatMutasi $m) {
            $detail = $m->crewChange?->details?->firstWhere('kru_naik_id', $m->kru_id);
            $kruOff = $detail?->kruTurun;
            $sbOn = $m->kru?->dokumen?->firstWhere('jenis_dokumen', 'Buku Pelaut');
            $sbOff = $kruOff?->dokumen?->firstWhere('jenis_dokumen', 'Buku Pelaut');

            $statusUi = match ($m->status_onoff_mutasi) {
                'Selesai' => 'Selesai (Sudah Onboard)',
                'Off Signing' => 'Proses Off Signing',
                'Dibatalkan' => 'Dibatalkan',
                default => 'Menunggu Onboard',
            };

            return [
                'mutasiId' => $m->mutasi_id,
                'kruOn' => $m->kru?->nama_lengkap ?? '-',
                'posisiOn' => $m->posisi?->nama_posisi ?? '-',
                'noBukuPelautOn' => $sbOn?->nomor_dokumen ?? '-',
                'kruOff' => $kruOff?->nama_lengkap ?? '-',
                'posisiOff' => $kruOff ? ($detail?->posisi?->nama_posisi ?? '-') : '-',
                'noBukuPelautOff' => $sbOff?->nomor_dokumen ?? '-',
                'alasanOff' => $detail?->alasan ?? '-',
                'waRaw' => $this->formatWaRaw($m->kru?->no_hp),
                'waDisplay' => $this->formatWaDisplay($m->kru?->no_hp),
                'statusPelaksanaan' => $statusUi,
                'dbStatus' => $m->status_onoff_mutasi,
            ];
        })->all();

        $totalCrews = count($crews);
        $doneCount = collect($crews)->where('dbStatus', 'Selesai')->count();
        $cancelCount = collect($crews)->where('dbStatus', 'Dibatalkan')->count();
        $hasOff = collect($crews)->contains(fn($c) => $c['kruOff'] !== '-');

        if ($totalCrews > 0 && $doneCount === $totalCrews) {
            $aggStatus = 'Selesai (Sudah Onboard)';
            $aggDbStatus = 'Selesai';
        } elseif ($totalCrews > 0 && $cancelCount === $totalCrews) {
            $aggStatus = 'Dibatalkan';
            $aggDbStatus = 'Dibatalkan';
        } elseif ($doneCount > 0) {
            $aggStatus = "Sebagian Onboard ({$doneCount}/{$totalCrews} Kru)";
            $aggDbStatus = 'On Signing';
        } else {
            $aggStatus = 'Menunggu Onboard';
            $aggDbStatus = 'On Signing';
        }

        $jenisMutasi = $first->jenis_mutasi ?: ($hasOff ? 'Rotasi Antar Kru' : 'Onboard');
        if (str_contains(strtolower($jenisMutasi), 'rotasi')) {
            $jenisFilter = 'Rotasi Antar Kru';
        } elseif (str_contains(strtolower($jenisMutasi), 'offboard') || str_contains(strtolower($jenisMutasi), 'penurunan')) {
            $jenisFilter = 'Offboard';
        } else {
            $jenisFilter = 'Onboard';
        }

        return [
            'id' => $first->mutasi_id,
            'noSurat' => $first->no_spm,
            'refPlotting' => $first->cc_id ?? '-',
            'tglSurat' => FormatTanggal::tanggal($first->tanggal_surat ?? $first->tanggal_input),
            'bulan' => $first->tanggal_mutasi?->format('Y-m') ?? now()->format('Y-m'),
            'kapal' => $first->kapal?->nama_kapal ?? '-',
            'pelabuhan' => $first->pelabuhan ?: ($first->crewChange?->pelabuhan ?? ($first->kapal?->lokasi_kapal ?? '-')),
            'tglEfektif' => FormatTanggal::tanggal($first->tanggal_mutasi),
            'jenisMutasi' => $jenisMutasi,
            'jenisFilter' => $jenisFilter,
            'catatan' => $first->catatan ?: '',
            'crewCount' => $totalCrews,
            'doneCount' => $doneCount,
            'crews' => $crews,
            'kruOn' => $crews[0]['kruOn'] ?? '-',
            'posisiOn' => $crews[0]['posisiOn'] ?? '-',
            'noBukuPelautOn' => $crews[0]['noBukuPelautOn'] ?? '-',
            'kruOff' => $crews[0]['kruOff'] ?? '-',
            'posisiOff' => $crews[0]['posisiOff'] ?? '-',
            'noBukuPelautOff' => $crews[0]['noBukuPelautOff'] ?? '-',
            'waRaw' => $crews[0]['waRaw'] ?? '6281200000000',
            'statusPelaksanaan' => $aggStatus,
            'dbStatus' => $aggDbStatus,
            'statusBadge' => $aggDbStatus === 'Selesai' ? 'emerald' : 'amber',
            'penandatangan' => $first->penandatangan ?: ($first->penerbit?->name ?? 'Crewing Executive'),
            'posisiTtd' => $first->posisi_penandatangan ?: 'Crewing Executive',
            'pdfUrl' => route('crewing-executive.riwayat-mutasi.pdf', ['no_spm' => $first->no_spm]),
            'previewPdfUrl' => route('crewing-executive.riwayat-mutasi.pdf', ['no_spm' => $first->no_spm, 'preview' => 1]),
        ];
    }

    public function riwayatMutasi(): View
    {
        $rows = RiwayatMutasi::with(['crewChange.details.kruTurun.dokumen', 'crewChange.details.posisi', 'kru.dokumen', 'kapal', 'posisi', 'penerbit'])
            ->latest('tanggal_input')
            ->orderBy('mutasi_id')
            ->get();

        $spmList = $rows
            ->groupBy('no_spm')
            ->map(fn(Collection $group) => $this->formatSpmGroup($group))
            ->values();

        return view('roles.crewing-executive.riwayat-mutasi', [
            'initialSpm' => $spmList,
            'totalKruDimutasi' => $rows->count(),
            'totalKruSelesai' => $rows->where('status_onoff_mutasi', 'Selesai')->count(),
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
            'periodeOptions' => FormatTanggal::periodeBulanOptions($rows->pluck('tanggal_mutasi'), true),
        ]);
    }

    public function downloadSuratMutasiPdf(Request $request): Response
    {
        $noSpm = trim((string) $request->query('no_spm', ''));
        if ($noSpm === '') {
            abort(404, 'Nomor Surat Perintah Mutasi tidak ditemukan.');
        }

        $rows = RiwayatMutasi::with(['crewChange.details.kruTurun.dokumen', 'crewChange.details.posisi', 'kru.dokumen', 'kapal', 'posisi', 'penerbit'])
            ->where('no_spm', $noSpm)
            ->orderBy('mutasi_id')
            ->get();

        if ($rows->isEmpty()) {
            abort(404, 'Dokumen Surat Perintah Mutasi tidak ditemukan.');
        }

        $spmData = $this->formatSpmGroup($rows);
        $html = view('roles.crewing-executive.surat-mutasi-pdf', $spmData)->render();

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || ! is_writable(base_path('vendor'))) {
            $dompdfTempDir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'dompdf';
            if (! is_dir($dompdfTempDir)) {
                @mkdir($dompdfTempDir, 0755, true);
            }
            $options->set('tempDir', $dompdfTempDir);
            $options->set('fontCache', $dompdfTempDir);
        }

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $safeFilename = 'SPM-' . preg_replace('/[^A-Za-z0-9\-_]+/', '-', $spmData['noSurat']) . '.pdf';
        $disposition = $request->boolean('preview') ? 'inline' : 'attachment';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "{$disposition}; filename=\"{$safeFilename}\"",
        ]);
    }
}
