<?php

namespace App\Http\Controllers;

use App\Models\CallingKru;
use App\Models\CrewChangeDetail;
use App\Models\DokumenKru;
use App\Models\Kapal;
use App\Models\Kru;
use App\Models\Penempatan;
use App\Models\Posisi;
use App\Support\FormatTanggal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeadSupportController extends Controller
{
    public function dashboard(Request $request): View
    {
        Penempatan::syncOverstayStatuses();

        $selectedKapal = trim((string) $request->query('kapal', 'semua')) ?: 'semua';
        $selectedPosisi = trim((string) $request->query('posisi', 'semua')) ?: 'semua';

        $totalKruAktif = Kru::with(['penempatanAktif.kapal', 'kapalTerakhir', 'posisi'])
            ->whereIn('status_kru', ['Onboard', 'Overstay'])
            ->get()
            ->filter(function (Kru $k) use ($selectedKapal, $selectedPosisi) {
                $kapal = $k->penempatanAktif?->kapal?->nama_kapal ?? ($k->kapalTerakhir?->nama_kapal ?? '-');
                $posisi = $k->posisi?->nama_posisi ?? '-';

                return ($selectedKapal === 'semua' || $kapal === $selectedKapal)
                    && ($selectedPosisi === 'semua' || $posisi === $selectedPosisi);
            })
            ->count();

        $allDetails = CrewChangeDetail::with(['crewChange.kapal', 'posisi'])
            ->get()
            ->filter(function (CrewChangeDetail $d) use ($selectedKapal, $selectedPosisi) {
                $kapal = $d->crewChange?->kapal?->nama_kapal ?? '-';
                $posisi = $d->posisi?->nama_posisi ?? '-';

                return ($selectedKapal === 'semua' || $kapal === $selectedKapal)
                    && ($selectedPosisi === 'semua' || $posisi === $selectedPosisi);
            })
            ->values();

        $totalKebutuhan = $allDetails->count();
        $terpenuhi = $allDetails->whereNotNull('kru_naik_id')->count();
        $tingkatPemenuhan = $totalKebutuhan > 0 ? round(($terpenuhi / $totalKebutuhan) * 100, 1) : 0.0;

        $allPenempatan = Penempatan::with(['kru', 'kapal', 'posisi'])
            ->get()
            ->filter(function (Penempatan $p) use ($selectedKapal, $selectedPosisi) {
                $kapal = $p->kapal?->nama_kapal ?? '-';
                $posisi = $p->posisi?->nama_posisi ?? '-';

                return ($selectedKapal === 'semua' || $kapal === $selectedKapal)
                    && ($selectedPosisi === 'semua' || $posisi === $selectedPosisi);
            })
            ->values();

        $totalPenempatan = $allPenempatan->count();
        $overstayPenempatan = $allPenempatan
            ->filter(fn(Penempatan $p) => $p->isOverstay())
            ->sortBy('rencana_offboard')
            ->values();
        $tepatWaktuCount = $allPenempatan
            ->filter(fn(Penempatan $p) => in_array($p->status_penempatan, ['Onboard', 'Selesai'], true) && !$p->isOverstay())
            ->count();
        $dibatalkanCount = $allPenempatan->where('status_penempatan', 'Dibatalkan')->count();
        $overstayCount = $overstayPenempatan->count();

        $ketepatanWaktu = $totalPenempatan > 0 ? round(($tepatWaktuCount / $totalPenempatan) * 100, 1) : 0.0;

        // Rata-rata waktu pemanggilan (hari) dari calling_kru yang sudah dihubungi (mengikuti filter)
        $allCallings = CallingKru::with(['mutasi.kapal', 'mutasi.posisi', 'kru.posisi'])
            ->get()
            ->filter(function (CallingKru $c) use ($selectedKapal, $selectedPosisi) {
                $kapal = $c->mutasi?->kapal?->nama_kapal ?? '-';
                $posisi = $c->mutasi?->posisi?->nama_posisi ?? ($c->kru?->posisi?->nama_posisi ?? '-');

                return ($selectedKapal === 'semua' || $kapal === $selectedKapal)
                    && ($selectedPosisi === 'semua' || $posisi === $selectedPosisi);
            })
            ->values();

        $contactedCallings = $allCallings->whereNotNull('tgl_terakhir_dihubungi');
        $avgCallDays = $contactedCallings->isNotEmpty()
            ? round($contactedCallings->avg(fn($c) => max(0.1, $c->created_at->diffInHours($c->tgl_terakhir_dihubungi) / 24)), 1)
            : 0.0;

        $overstayList = $overstayPenempatan->map(function (Penempatan $p, int $idx) {
            $days = abs((int) (FormatTanggal::sisaHari($p->rencana_offboard) ?? 0));

            return [
                'no' => $idx + 1,
                'kapal' => $p->kapal?->nama_kapal ?? '-',
                'kapalLabel' => $p->kapal?->nama_kapal ?? '-',
                'nama' => $p->kru?->nama_lengkap ?? '-',
                'posisi' => $p->posisi?->nama_posisi ?? '-',
                'lama' => ($days ?: 1) . ' hari',
            ];
        })->values();

        $vesselsQuery = Kapal::with(['penempatanAktif.posisi'])->orderBy('nama_kapal');
        if ($selectedKapal !== 'semua') {
            $vesselsQuery->where('nama_kapal', $selectedKapal);
        }
        $vessels = $vesselsQuery->get();

        // Peringkat kapal berdasarkan tingkat pemenuhan kru (live DB, mengikuti filter)
        $peringkatKapal = $vessels->map(function (Kapal $k) use ($selectedPosisi) {
            $onboard = $selectedPosisi === 'semua'
                ? $k->penempatanAktif->count()
                : $k->penempatanAktif->filter(fn(Penempatan $p) => ($p->posisi?->nama_posisi ?? '-') === $selectedPosisi)->count();
            $kapasitas = max(1, (int) ($k->kapasitas_kru ?? 1));
            $pct = min(100.0, round(($onboard / $kapasitas) * 100, 1));

            return [
                'kapal' => $k->nama_kapal,
                'onboard' => $onboard,
                'kapasitas' => (int) ($k->kapasitas_kru ?? 0),
                'pct' => $pct,
            ];
        })->sortByDesc('pct')->values();

        // Jumlah kru overstay per kapal (live DB, mengikuti filter)
        $overstayPerKapal = $vessels->map(fn(Kapal $k) => [
            'kapal' => $k->nama_kapal,
            'count' => $overstayPenempatan->where('kapal_id', $k->kapal_id)->count(),
        ])->values();
        $maxOverstayKapal = max(1, (int) ($overstayPerKapal->max('count') ?? 1));

        // 6 Bulan Terakhir (live DB, mengikuti filter)
        $monthNames = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
        $monthsWindow = collect(range(5, 0))->map(fn(int $offset) => now()->startOfMonth()->subMonths($offset));

        $trendBulanan = $monthsWindow->map(function (Carbon $m) use ($monthNames, $allDetails, $allPenempatan, $allCallings) {
            $ym = $m->format('Y-m');
            $detailsInMonth = $allDetails->filter(fn($d) => $d->crewChange?->tanggal_rencana?->format('Y-m') === $ym);
            $onboardInMonth = $allPenempatan->filter(fn($p) => $p->tanggal_onboard?->format('Y-m') === $ym)->count();
            $offboardInMonth = $allPenempatan->filter(fn($p) => ($p->tanggal_offboard ?? $p->rencana_offboard)?->format('Y-m') === $ym && $p->status_penempatan === 'Selesai')->count();
            $overstayInMonth = $allPenempatan->filter(fn(Penempatan $p) => $p->isOverstay() && $p->rencana_offboard?->format('Y-m') === $ym)->count();

            $callsInMonth = $allCallings->filter(fn($c) => $c->created_at?->format('Y-m') === $ym && $c->tgl_terakhir_dihubungi !== null);
            $avgDays = $callsInMonth->isNotEmpty()
                ? round($callsInMonth->avg(fn($c) => max(0.1, $c->created_at->diffInHours($c->tgl_terakhir_dihubungi) / 24)), 1)
                : 0.0;

            return [
                'label' => $monthNames[(int) $m->format('n')] . ' ' . $m->format('Y'),
                'shortLabel' => $monthNames[(int) $m->format('n')],
                'kebutuhan' => $detailsInMonth->count(),
                'terpenuhi' => $detailsInMonth->whereNotNull('kru_naik_id')->count(),
                'onboard' => $onboardInMonth,
                'offboard' => $offboardInMonth,
                'overstay' => $overstayInMonth,
                'avgCallDays' => $avgDays,
            ];
        })->values();

        $maxTrendKebutuhan = max(1, (int) $trendBulanan->max(fn($r) => max($r['kebutuhan'], $r['terpenuhi'])));
        $maxTrendOnOff = max(1, (int) $trendBulanan->max(fn($r) => max($r['onboard'], $r['offboard'])));

        $pctPen = fn(int $n) => $totalPenempatan > 0 ? round(($n / $totalPenempatan) * 100, 1) : 0.0;

        return view('roles.head-support.dashboard', [
            'totalKruAktif' => $totalKruAktif,
            'tingkatPemenuhan' => number_format($tingkatPemenuhan, 1, ',', '.'),
            'ketepatanWaktu' => number_format($ketepatanWaktu, 1, ',', '.'),
            'rataWaktuPemanggilan' => number_format($avgCallDays, 1, ',', '.'),
            'kruOverstayCount' => $overstayCount,
            'overstayList' => $overstayList,
            'overstayPerKapal' => $overstayPerKapal,
            'maxOverstayKapal' => $maxOverstayKapal,
            'peringkatKapal' => $peringkatKapal,
            'trendBulanan' => $trendBulanan,
            'maxTrendKebutuhan' => $maxTrendKebutuhan,
            'maxTrendOnOff' => $maxTrendOnOff,
            'statusPenempatan' => [
                'total' => $totalPenempatan,
                'tepatWaktu' => ['count' => $tepatWaktuCount, 'pct' => $pctPen($tepatWaktuCount)],
                'dibatalkan' => ['count' => $dibatalkanCount, 'pct' => $pctPen($dibatalkanCount)],
                'overstay' => ['count' => $overstayCount, 'pct' => $pctPen($overstayCount)],
            ],
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
            'posisiNames' => Posisi::orderBy('posisi_id')->pluck('nama_posisi'),
            'selectedKapal' => $selectedKapal,
            'selectedPosisi' => $selectedPosisi,
            'onboardManifest' => Penempatan::buildOnboardManifest($selectedKapal, $selectedPosisi),
        ]);
    }

    public function monitoringMcu(): View
    {
        Penempatan::syncOverstayStatuses();
        DokumenKru::syncStatuses();

        $placements = Penempatan::with(['kru.dokumen', 'kapal', 'posisi'])
            ->whereIn('status_penempatan', ['Onboard', 'Overstay'])
            ->orderBy('rencana_offboard')
            ->get();

        $crews = $placements->values()->map(function (Penempatan $p, int $idx) {
            $docs = $p->kru?->dokumen?->sortByDesc('dokumen_id') ?? collect();
            $sb = $docs->firstWhere('jenis_dokumen', 'Buku Pelaut');
            $mcu = $docs->firstWhere('jenis_dokumen', 'MCU');
            $days = FormatTanggal::sisaHari($p->rencana_offboard);

            if ($p->status_penempatan === 'Overstay' || ($days !== null && $days < 0)) {
                $statusLabel = 'Overstay (' . max(1, abs((int) $days)) . ' Hari)';
            } elseif ($days !== null && $days <= 30) {
                $statusLabel = 'Mendekati Offboard';
            } else {
                $statusLabel = 'Onboard Aktif';
            }

            $mcuStatus = $mcu
                ? ($mcu->status_validasi === 'Valid'
                    ? 'Fit to Sea Duty (Berlaku s/d ' . FormatTanggal::tanggal($mcu->tanggal_kadaluwarsa) . ')'
                    : $mcu->status_validasi . ' (' . FormatTanggal::tanggal($mcu->tanggal_kadaluwarsa) . ')')
                : 'Belum Ada Data MCU';

            return [
                'no' => $idx + 1,
                'nama' => $p->kru?->nama_lengkap ?? '-',
                'posisi' => $p->posisi?->nama_posisi ?? '-',
                'noBukuPelaut' => $sb?->nomor_dokumen ?? '-',
                'kapal' => $p->kapal?->nama_kapal ?? '-',
                'pelabuhan' => $p->pelabuhan_sandar ?? ($p->kapal?->lokasi_kapal ?? '-'),
                'tglOnboard' => FormatTanggal::tanggal($p->tanggal_onboard),
                'tglOffboard' => FormatTanggal::tanggal($p->rencana_offboard),
                'durasiKontrak' => ($p->durasi_kontrak_bulan ?? 3) . ' Bulan',
                'status' => $statusLabel,
                'mcuStatus' => $mcuStatus,
                'catatan' => $p->catatan ?: 'Penugasan aktif terpantau oleh tim Head of Support Service.',
            ];
        })->values();

        return view('roles.head-support.monitoring-mcu', [
            'initialCrews' => $crews,
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
        ]);
    }
}
