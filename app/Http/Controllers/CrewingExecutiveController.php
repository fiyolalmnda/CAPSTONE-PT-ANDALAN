<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRoleActor;
use App\Models\CallingKru;
use App\Models\CrewChange;
use App\Models\CrewChangeDetail;
use App\Models\Kapal;
use App\Models\Kru;
use App\Models\Notifikasi;
use App\Models\Penempatan;
use App\Models\Posisi;
use App\Models\RiwayatMutasi;
use App\Support\FormatTanggal;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

    public function dashboard(): View
    {
        $allCallings = CallingKru::with(['kru.posisi', 'mutasi.kapal', 'mutasi.posisi'])->latest('created_at')->get();
        $belumDihubungi = $allCallings->where('status_calling', 'Belum Dihubungi')->count();
        $menungguRespon = $allCallings->where('status_calling', 'Menunggu Respon')->count();
        $dikonfirmasi = $allCallings->where('status_calling', 'Dikonfirmasi')->count();
        $dibatalkan = $allCallings->where('status_calling', 'Dibatalkan')->count();
        $tidakDapatDihubungi = $allCallings->where('status_calling', 'Tidak Dapat Dihubungi')->count();
        $totalCalling = $allCallings->count();

        $pct = fn (int $n) => $totalCalling > 0 ? round(($n / $totalCalling) * 100, 1) : 0.0;

        $callingStats = [
            'total' => $totalCalling,
            'belum' => ['count' => $belumDihubungi, 'pct' => $pct($belumDihubungi)],
            'menunggu' => ['count' => $menungguRespon, 'pct' => $pct($menungguRespon)],
            'bersedia' => ['count' => $dikonfirmasi, 'pct' => $pct($dikonfirmasi)],
            'tidakBersedia' => ['count' => $dibatalkan, 'pct' => $pct($dibatalkan)],
            'tidakDapat' => ['count' => $tidakDapatDihubungi, 'pct' => $pct($tidakDapatDihubungi)],
        ];

        $penempatanTerjadwal = RiwayatMutasi::where('status_onoff_mutasi', 'On Signing')->count();
        $menungguSpm = CrewChange::where('status_crew_change', 'Disetujui Manager')->count();
        $totalSpm = RiwayatMutasi::count();

        // Rencana vs Realisasi per Kapal (100% live DB)
        $vessels = Kapal::orderBy('nama_kapal')->get();
        $kapalRealisasi = $vessels->map(function (Kapal $v) {
            $rencana = CrewChangeDetail::whereHas('crewChange', fn ($q) => $q->where('kapal_id', $v->kapal_id))->count();
            $realisasi = RiwayatMutasi::where('kapal_id', $v->kapal_id)->count();

            return [
                'kapal' => $v->nama_kapal,
                'rencana' => $rencana,
                'realisasi' => $realisasi,
            ];
        })->values();

        $totalRencana = $kapalRealisasi->sum('rencana');
        $totalRealisasi = $kapalRealisasi->sum('realisasi');
        $maxBar = max(1, (int) $kapalRealisasi->max(fn ($r) => max($r['rencana'], $r['realisasi'])));
        $persenRealisasi = $totalRencana > 0 ? round(($totalRealisasi / $totalRencana) * 100, 1) : 0;

        // 4 Live Tables
        $callingTable = $allCallings->take(6)->values()->map(fn (CallingKru $c, int $idx) => [
            'no' => $idx + 1,
            'nama' => $c->kru?->nama_lengkap ?? '-',
            'posisi' => $c->mutasi?->posisi?->nama_posisi ?? ($c->kru?->posisi?->nama_posisi ?? '-'),
            'kapal' => $c->mutasi?->kapal?->nama_kapal ?? '-',
            'status' => $c->status_calling,
        ]);

        $ccDetails = CrewChangeDetail::with(['crewChange.kapal', 'kruNaik.kapalTerakhir', 'kruTurun.kapalTerakhir', 'posisi'])
            ->latest('detail_id')
            ->take(6)
            ->get()
            ->values();

        $rotasiTable = $ccDetails->map(fn (CrewChangeDetail $d, int $idx) => [
            'no' => $idx + 1,
            'nama' => $d->kruNaik?->nama_lengkap ?? ($d->kruTurun?->nama_lengkap ?? ($d->catatan ?: '-')),
            'posisi' => $d->posisi?->nama_posisi ?? '-',
            'kapalAsal' => $d->kruNaik?->kapalTerakhir?->nama_kapal ?? '-',
            'kapalTujuan' => $d->crewChange?->kapal?->nama_kapal ?? '-',
            'tglOffboard' => $d->kruTurun?->tgl_kontrak_selesai ? FormatTanggal::tanggal($d->kruTurun->tgl_kontrak_selesai) : '-',
            'tglOnboard' => FormatTanggal::tanggal($d->crewChange?->tanggal_rencana),
            'status' => $d->crewChange?->status_crew_change ?? '-',
        ]);

        $crewChangeTable = $ccDetails->map(fn (CrewChangeDetail $d, int $idx) => [
            'no' => $idx + 1,
            'tanggal' => FormatTanggal::tanggal($d->crewChange?->tanggal_rencana),
            'kapal' => $d->crewChange?->kapal?->nama_kapal ?? '-',
            'posisi' => $d->posisi?->nama_posisi ?? '-',
            'kruKeluar' => $d->kruTurun?->nama_lengkap ?? '-',
            'kruPengganti' => $d->kruNaik?->nama_lengkap ?? ($d->catatan ?: '-'),
            'status' => $d->crewChange?->status_crew_change ?? '-',
        ]);

        $mutasiTable = RiwayatMutasi::with(['kru', 'kapal', 'posisi'])
            ->latest('tanggal_input')
            ->take(6)
            ->get()
            ->map(fn (RiwayatMutasi $m) => [
                'noSurat' => $m->no_spm,
                'nama' => $m->kru?->nama_lengkap ?? '-',
                'posisi' => $m->posisi?->nama_posisi ?? '-',
                'kapal' => $m->kapal?->nama_kapal ?? '-',
                'jenis' => $m->status_onoff_mutasi === 'Off Signing' ? 'Offboard' : 'Onboard / Rotasi',
                'tanggal' => FormatTanggal::tanggal($m->tanggal_mutasi),
                'status' => $m->status_onoff_mutasi,
            ]);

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
        ]);
    }

    public function plottingKru(): View
    {
        $plottings = CrewChange::with(['kapal', 'pembuat', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun'])
            ->whereIn('status_crew_change', ['Disetujui Manager', 'Diterbitkan SPM', 'Menunggu Review'])
            ->latest('created_at')
            ->get()
            ->map(function (CrewChange $cc) {
                $statusReview = $cc->status_crew_change === 'Menunggu Review' ? 'Review Manager' : 'Disetujui Manager';
                $statusOtorisasi = match ($cc->status_crew_change) {
                    'Disetujui Manager' => 'Siap Terbit SPM',
                    'Diterbitkan SPM' => 'Surat Mutasi Terbit',
                    default => 'Menunggu Review Manager',
                };
                $days = FormatTanggal::sisaHari($cc->tanggal_rencana);
                $urgensi = $cc->status_crew_change === 'Diterbitkan SPM'
                    ? 'Selesai'
                    : ($days !== null && $days <= 3 ? "Tinggi (H-{$days})" : ($days !== null && $days <= 7 ? "Sedang (H-{$days})" : 'Normal'));

                $kruExchange = $cc->details->map(function (CrewChangeDetail $d) {
                    $mcu = $d->kruNaik?->dokumen?->firstWhere('jenis_dokumen', 'MCU');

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
                    'bulan' => $cc->tanggal_rencana?->format('m') ?? now()->format('m'),
                    'diajukanOleh' => ($cc->pembuat?->name ?? 'Staff Crewing') . ' (Staff Crewing)',
                    'tanggalPengajuan' => FormatTanggal::tanggal($cc->created_at),
                    'statusReviewManager' => $statusReview,
                    'statusOtorisasi' => $statusOtorisasi,
                    'statusBadge' => $cc->status_crew_change === 'Disetujui Manager' ? 'emerald' : ($cc->status_crew_change === 'Diterbitkan SPM' ? 'sky' : 'blue'),
                    'urgensi' => $urgensi,
                    'kruExchange' => $kruExchange,
                    'catatanStaff' => $cc->catatan_staff ?: '-',
                    'catatanManager' => $cc->catatan_manager ?: '-',
                ];
            })->values();

        return view('roles.crewing-executive.plotting-kru', [
            'initialPlottings' => $plottings,
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
        ]);
    }

    public function suratMutasi(Request $request): View
    {
        $approvedPlots = CrewChange::with(['kapal', 'details.posisi', 'details.kruNaik.dokumen', 'details.kruTurun.dokumen'])
            ->whereIn('status_crew_change', ['Disetujui Manager', 'Diterbitkan SPM'])
            ->latest('created_at')
            ->get();

        $nextSeq = RiwayatMutasi::count() + 1;
        $romanMonths = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
        $romanMonth = $romanMonths[(int) now()->format('n')];
        $suggestedNoSurat = str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT) . "/SPM-AML/CREW/{$romanMonth}/" . now()->format('Y');

        $plottingTemplates = $approvedPlots->map(function (CrewChange $cc) use ($suggestedNoSurat) {
            return [
                'cc_id' => $cc->cc_id,
                'kapal' => $cc->kapal?->nama_kapal ?? '-',
                'kapal_id' => $cc->kapal_id,
                'pelabuhan' => $cc->pelabuhan,
                'tglEfektif' => $cc->tanggal_rencana?->format('Y-m-d') ?? '',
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

        // Kosongan kecuali ?ref=... dikirim eksplisit dari tombol Buat SPM di halaman Plotting Kru
        $selectedRef = (string) $request->query('ref', '');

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
            'tgl_efektif' => ['required', 'date'],
            'posisi_penandatangan' => ['nullable', 'string', 'max:100'],
            'jabatan_penandatangan' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string'],
            'kru_list' => ['required', 'array', 'min:1'],
            'kru_list.*.namaOn' => ['required', 'string'],
        ]);

        $cc = ! empty($validated['ref_plotting'])
            ? CrewChange::with(['kapal', 'details'])->find($validated['ref_plotting'])
            : null;

        $kapal = $cc?->kapal
            ?? (! empty($validated['nama_kapal']) ? Kapal::where('nama_kapal', trim($validated['nama_kapal']))->first() : null);

        if (! $kapal) {
            return response()->json(['ok' => false, 'message' => 'Kapal penugasan tidak ditemukan di database.'], 422);
        }

        $actor = $this->resolveActor('crewing-executive');
        $posisiTtd = trim($validated['posisi_penandatangan'] ?? $validated['jabatan_penandatangan'] ?? 'Crewing Executive');
        $pelabuhan = trim($validated['pelabuhan'] ?? ($cc?->pelabuhan ?? ($kapal->lokasi_kapal ?? '-')));

        $createdSpm = DB::transaction(function () use ($validated, $cc, $kapal, $actor, $posisiTtd, $pelabuhan) {
            $results = [];
            $baseNo = trim($validated['no_surat']);
            $tglEfektif = Carbon::parse($validated['tgl_efektif']);

            foreach ($validated['kru_list'] as $idx => $row) {
                $kruOff = null;
                $kruOn = Kru::findByNormalizedName($row['namaOn'] ?? '');
                if (! $kruOn) {
                    continue;
                }

                $noSpm = count($validated['kru_list']) > 1
                    ? ($idx === 0 ? $baseNo : $baseNo . '-' . ($idx + 1))
                    : $baseNo;

                while (RiwayatMutasi::where('no_spm', $noSpm)->exists()) {
                    $noSpm .= '-' . random_int(10, 99);
                }

                $posisiName = $row['posisiOn'] ?? $row['jabatanOn'] ?? '';
                $posisi = Posisi::where('nama_posisi', $posisiName)->first()
                    ?? $kruOn->posisi
                    ?? Posisi::first();

                $mutasi = RiwayatMutasi::create([
                    'no_spm' => $noSpm,
                    'cc_id' => $cc?->cc_id,
                    'kru_id' => $kruOn->kru_id,
                    'kapal_id' => $kapal->kapal_id,
                    'posisi_id' => $posisi->posisi_id,
                    'tanggal_input' => now(),
                    'tanggal_mutasi' => $tglEfektif->toDateString(),
                    'diterbitkan_oleh' => $actor->id,
                    'posisi_penandatangan' => $posisiTtd,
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

                Penempatan::create([
                    'kru_id' => $kruOn->kru_id,
                    'kapal_id' => $kapal->kapal_id,
                    'posisi_id' => $posisi->posisi_id,
                    'tanggal_onboard' => $tglEfektif->toDateString(),
                    'rencana_offboard' => $tglEfektif->copy()->addMonths(6)->toDateString(),
                    'durasi_kontrak_bulan' => 6,
                    'status_penempatan' => 'Onboard',
                    'pelabuhan_sandar' => $pelabuhan,
                    'catatan' => "Penempatan otomatis dari SPM {$noSpm}",
                ]);

                $kruOn->update([
                    'status_kru' => 'Onboard',
                    'kapal_terakhir_id' => $kapal->kapal_id,
                    'tgl_kontrak_mulai' => $tglEfektif->toDateString(),
                    'tgl_kontrak_selesai' => $tglEfektif->copy()->addMonths(6)->toDateString(),
                ]);

                if (! empty($row['namaOff']) && $row['namaOff'] !== '-') {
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

                CallingKru::create([
                    'mutasi_id' => $mutasi->mutasi_id,
                    'kru_id' => $kruOn->kru_id,
                    'status_calling' => 'Belum Dihubungi',
                    'urgensi' => $urgensi,
                    'pesan_template' => 'konfirmasi',
                    'no_wa' => $this->formatWaRaw($kruOn->no_hp),
                    'dipanggil_oleh' => $actor->id,
                    'catatan' => "Terbit otomatis dari SPM {$noSpm} untuk penugasan di {$kapal->nama_kapal}",
                ]);

                // Kirim notifikasi web langsung ke akun Kru yang naik (Onboard)
                Notifikasi::sendToKru(
                    $kruOn,
                    'Anda Dijadwalkan Onboard!',
                    "Surat Perintah Mutasi ({$noSpm}) telah diterbitkan. Anda ditugaskan Onboard di kapal {$kapal->nama_kapal} sebagai {$posisi->nama_posisi} efektif " . FormatTanggal::tanggal($tglEfektif) . " di {$pelabuhan}.",
                    'onboard',
                    '/kru-kapal/jadwal-penugasan'
                );

                // Jika ada kru turun (Offboard), kirim notifikasi web juga ke akunnya
                if (isset($kruOff) && $kruOff && $kruOff->kru_id !== $kruOn->kru_id) {
                    $alasanOffText = ! empty($row['alasanOff']) ? " (Alasan: {$row['alasanOff']})." : '.';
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
            $validated['no_surat'],
            "Menerbitkan Surat Perintah Mutasi {$validated['no_surat']} untuk {$kapal->nama_kapal} (" . count($createdSpm) . ' kru)'
        );

        $tglEfektifStr = FormatTanggal::tanggal($validated['tgl_efektif']);
        $jumlahKru = count($createdSpm);

        Notifikasi::sendToRole(
            'head-support',
            'Penugasan Kru Baru (SPM Terbit)',
            "SPM {$validated['no_surat']} diterbitkan untuk kapal {$kapal->nama_kapal} ({$jumlahKru} kru onboard efektif {$tglEfektifStr}). Silakan pantau kesiapan operasional dan MCU.",
            'mutasi',
            '/head-support/monitoring-mcu'
        );

        Notifikasi::sendToRole(
            'staff-crewing',
            'Surat Perintah Mutasi Diterbitkan',
            "Crewing Executive menerbitkan SPM {$validated['no_surat']} untuk kapal {$kapal->nama_kapal} ({$jumlahKru} kru).",
            'mutasi',
            '/staff-crewing/roster'
        );

        Notifikasi::sendToRole(
            'crewing-manager',
            'SPM Diterbitkan oleh Executive',
            "SPM {$validated['no_surat']} untuk kapal {$kapal->nama_kapal} telah resmi disahkan dan diterbitkan.",
            'mutasi',
            '/crewing-manager/riwayat-review'
        );

        Notifikasi::sendToRole(
            'super-admin',
            'Penerbitan Surat Mutasi Baru',
            "Crewing Executive menerbitkan SPM {$validated['no_surat']} untuk kapal {$kapal->nama_kapal}.",
            'mutasi',
            '/super-admin/log-aktivitas'
        );

        return response()->json([
            'ok' => true,
            'message' => 'Surat Perintah Mutasi berhasil diterbitkan ke database dan tersinkron ke seluruh role!',
            'count' => count($createdSpm),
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

    public function riwayatMutasi(): View
    {
        $spmList = RiwayatMutasi::with(['crewChange.details.kruTurun.dokumen', 'kru.dokumen', 'kapal', 'posisi', 'penerbit'])
            ->latest('tanggal_input')
            ->get()
            ->map(function (RiwayatMutasi $m) {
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
                    'id' => $m->mutasi_id,
                    'noSurat' => $m->no_spm,
                    'refPlotting' => $m->cc_id ?? '-',
                    'tglSurat' => FormatTanggal::tanggal($m->tanggal_input),
                    'bulan' => $m->tanggal_mutasi?->format('m') ?? now()->format('m'),
                    'kapal' => $m->kapal?->nama_kapal ?? '-',
                    'pelabuhan' => $m->crewChange?->pelabuhan ?? ($m->kapal?->lokasi_kapal ?? '-'),
                    'tglEfektif' => FormatTanggal::tanggal($m->tanggal_mutasi),
                    'jenisMutasi' => $kruOff ? 'Rotasi Antar Kru' : 'Onboard',
                    'kruOn' => $m->kru?->nama_lengkap ?? '-',
                    'posisiOn' => $m->posisi?->nama_posisi ?? '-',
                    'noBukuPelautOn' => $sbOn?->nomor_dokumen ?? '-',
                    'kruOff' => $kruOff?->nama_lengkap ?? '-',
                    'posisiOff' => $kruOff ? ($detail?->posisi?->nama_posisi ?? '-') : '-',
                    'noBukuPelautOff' => $sbOff?->nomor_dokumen ?? '-',
                    'alasanOff' => $detail?->alasan ?? '-',
                    'waRaw' => $this->formatWaRaw($m->kru?->no_hp),
                    'statusPelaksanaan' => $statusUi,
                    'dbStatus' => $m->status_onoff_mutasi,
                    'statusBadge' => $m->status_onoff_mutasi === 'Selesai' ? 'emerald' : 'amber',
                    'penandatangan' => $m->penerbit?->name ?? 'Crewing Executive',
                    'posisiTtd' => $m->posisi_penandatangan ?: 'Crewing Executive',
                ];
            })->values();

        return view('roles.crewing-executive.riwayat-mutasi', [
            'initialSpm' => $spmList,
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
        ]);
    }
}
