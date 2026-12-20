<?php

namespace App\Models;

use App\Support\FormatTanggal;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penempatan extends Model
{
    protected $table = 'penempatan';

    protected $primaryKey = 'penempatan_id';

    protected $fillable = [
        'kru_id',
        'kapal_id',
        'posisi_id',
        'tanggal_onboard',
        'rencana_offboard',
        'tanggal_offboard',
        'durasi_kontrak_bulan',
        'status_penempatan',
        'pelabuhan_sandar',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_onboard' => 'date',
            'rencana_offboard' => 'date',
            'tanggal_offboard' => 'date',
        ];
    }

    public function kru(): BelongsTo
    {
        return $this->belongsTo(Kru::class, 'kru_id', 'kru_id');
    }

    public function kapal(): BelongsTo
    {
        return $this->belongsTo(Kapal::class, 'kapal_id', 'kapal_id');
    }

    public function posisi(): BelongsTo
    {
        return $this->belongsTo(Posisi::class, 'posisi_id', 'posisi_id');
    }

    public function isOverstay(): bool
    {
        if ($this->status_penempatan === 'Overstay') {
            return true;
        }

        if ($this->status_penempatan !== 'Onboard' || ! $this->rencana_offboard) {
            return false;
        }

        $days = FormatTanggal::sisaHari($this->rencana_offboard);

        return $days !== null && $days < 0;
    }

    /**
     * Sinkronkan otomatis penempatan aktif yang telah melewati rencana_offboard menjadi Overstay.
     */
    public static function syncOverstayStatuses(): int
    {
        $today = now()->toDateString();

        $overdueKruIds = static::where('status_penempatan', 'Onboard')
            ->whereNotNull('rencana_offboard')
            ->whereDate('rencana_offboard', '<', $today)
            ->pluck('kru_id')
            ->unique()
            ->values();

        if ($overdueKruIds->isEmpty()) {
            return 0;
        }

        $updated = static::where('status_penempatan', 'Onboard')
            ->whereNotNull('rencana_offboard')
            ->whereDate('rencana_offboard', '<', $today)
            ->update(['status_penempatan' => 'Overstay']);

        Kru::whereIn('kru_id', $overdueKruIds)
            ->where('status_kru', 'Onboard')
            ->update(['status_kru' => 'Overstay']);

        return $updated;
    }

    /**
     * Bangun ringkasan manifest kru onboard per kapal (beserta Nahkoda, tanggal onboard & rencana offboard)
     * untuk ditampilkan seragam pada dashboard lintas role operasional.
     */
    public static function buildOnboardManifest(
        ?string $kapalFilter = null,
        ?string $posisiFilter = null,
        ?Carbon $monthStart = null,
        ?Carbon $monthEnd = null,
    ): array {
        static::syncOverstayStatuses();

        $kapalFilter = ($kapalFilter && $kapalFilter !== 'semua') ? $kapalFilter : null;
        $posisiFilter = ($posisiFilter && $posisiFilter !== 'semua') ? $posisiFilter : null;
        $isHistorical = $monthStart !== null && $monthEnd !== null;

        $vesselsQuery = Kapal::orderBy('nama_kapal');
        if ($kapalFilter !== null) {
            $vesselsQuery->where('nama_kapal', $kapalFilter);
        }
        $vessels = $vesselsQuery->get();
        $vesselIds = $vessels->pluck('kapal_id')->all();

        $placementsQuery = static::with(['kru.dokumen', 'kapal', 'posisi'])
            ->whereIn('kapal_id', $vesselIds ?: ['__none__']);

        if ($isHistorical) {
            $placementsQuery
                ->where('status_penempatan', '!=', 'Dibatalkan')
                ->whereDate('tanggal_onboard', '<=', $monthEnd->toDateString())
                ->where(function ($q) use ($monthStart) {
                    $q->whereNull('tanggal_offboard')
                        ->orWhereDate('tanggal_offboard', '>=', $monthStart->toDateString());
                });
        } else {
            $placementsQuery->whereIn('status_penempatan', ['Onboard', 'Overstay']);
        }

        $allPlacements = $placementsQuery
            ->orderByRaw('CASE WHEN rencana_offboard IS NULL THEN 1 ELSE 0 END')
            ->orderBy('rencana_offboard')
            ->orderBy('tanggal_onboard')
            ->get();

        $nahkodaByKapal = [];
        $totalOnboardByKapal = [];
        foreach ($allPlacements->groupBy('kapal_id') as $kapalId => $group) {
            $totalOnboardByKapal[$kapalId] = $group->count();
            $master = $group->first(
                fn (self $p) => ($p->posisi?->kode_posisi === 'MAS') || strtolower($p->posisi?->nama_posisi ?? '') === 'nahkoda'
            );
            $nahkodaByKapal[$kapalId] = $master?->kru?->nama_lengkap ?: 'Belum Ada Nahkoda';
        }

        $filteredPlacements = $posisiFilter === null
            ? $allPlacements
            : $allPlacements->filter(fn (self $p) => ($p->posisi?->nama_posisi ?? '-') === $posisiFilter)->values();

        $rows = $filteredPlacements->values()->map(function (self $p, int $idx) use ($nahkodaByKapal, $isHistorical) {
            $docs = $p->kru?->dokumen?->sortByDesc('dokumen_id') ?? collect();
            $sb = $docs->firstWhere('jenis_dokumen', 'Buku Pelaut');
            $days = FormatTanggal::sisaHari($p->rencana_offboard);

            if ($isHistorical && $p->status_penempatan === 'Selesai') {
                $statusKey = 'done';
                $statusLabel = 'Selesai Kontrak';
            } elseif ($p->isOverstay()) {
                $statusKey = 'overstay';
                $statusLabel = 'Overstay (' . max(1, abs((int) $days)) . ' Hari)';
            } elseif ($days !== null && $days <= 30) {
                $statusKey = 'soon';
                $statusLabel = 'Mendekati Offboard';
            } else {
                $statusKey = 'active';
                $statusLabel = 'Onboard Aktif';
            }

            return [
                'no' => $idx + 1,
                'kapal' => $p->kapal?->nama_kapal ?? '-',
                'nahkoda' => $nahkodaByKapal[$p->kapal_id] ?? 'Belum Ada Nahkoda',
                'pelabuhan' => $p->pelabuhan_sandar ?? ($p->kapal?->lokasi_kapal ?? '-'),
                'nama' => $p->kru?->nama_lengkap ?? '-',
                'posisi' => $p->posisi?->nama_posisi ?? '-',
                'noBukuPelaut' => $sb?->nomor_dokumen ?? '-',
                'tglOnboard' => FormatTanggal::tanggal($p->tanggal_onboard),
                'tglOffboard' => FormatTanggal::tanggal($p->rencana_offboard),
                'durasiKontrak' => ($p->durasi_kontrak_bulan ?? 3) . ' Bulan',
                'sisaHari' => FormatTanggal::labelSisaHari($p->rencana_offboard),
                'status' => $statusLabel,
                'statusKey' => $statusKey,
            ];
        })->all();

        $vesselRows = $vessels->map(function (Kapal $v) use ($nahkodaByKapal, $totalOnboardByKapal, $filteredPlacements) {
            return [
                'id' => $v->kapal_id,
                'nama' => $v->nama_kapal,
                'jenis' => $v->jenis_kapal ?? '-',
                'pelabuhan' => $v->lokasi_kapal ?? '-',
                'status' => $v->status_kapal ?? '-',
                'kapasitas' => (int) ($v->kapasitas_kru ?? 0),
                'onboardCount' => $filteredPlacements->where('kapal_id', $v->kapal_id)->count(),
                'totalOnboard' => $totalOnboardByKapal[$v->kapal_id] ?? 0,
                'nahkoda' => $nahkodaByKapal[$v->kapal_id] ?? 'Belum Ada Nahkoda',
            ];
        })->values()->all();

        $rowsColl = collect($rows);

        return [
            'isHistorical' => $isHistorical,
            'periodLabel' => $isHistorical ? FormatTanggal::bulanTahun($monthStart) : null,
            'vessels' => $vesselRows,
            'rows' => $rows,
            'summary' => [
                'totalOnboard' => $rowsColl->count(),
                'activeCount' => $rowsColl->where('statusKey', 'active')->count(),
                'soonCount' => $rowsColl->where('statusKey', 'soon')->count(),
                'overstayCount' => $rowsColl->where('statusKey', 'overstay')->count(),
                'vesselCount' => count($vesselRows),
            ],
        ];
    }

    /**
     * Bangun ringkasan Ketersediaan & Kebutuhan Kru per Posisi dan Matriks per Kapal
     * untuk ditampilkan seragam pada dashboard Crewing Manager, Staff Crewing, dan Crewing Executive.
     */
    public static function buildCrewAvailabilitySummary(
        ?string $kapalFilter = null,
        ?string $posisiFilter = null,
        ?Carbon $monthStart = null,
        ?Carbon $monthEnd = null,
    ): array {
        $kapalFilter = ($kapalFilter && $kapalFilter !== 'semua') ? $kapalFilter : null;
        $posisiFilter = ($posisiFilter && $posisiFilter !== 'semua') ? $posisiFilter : null;
        $selectedPeriode = ($monthStart !== null) ? $monthStart->format('Y-m') : null;

        $activeStatuses = ['Draft', 'Menunggu Review', 'Perlu Revisi', 'Disetujui Manager'];

        $activeDetails = CrewChangeDetail::with(['crewChange.kapal', 'posisi'])
            ->whereHas('crewChange', fn ($q) => $q->whereIn('status_crew_change', $activeStatuses))
            ->get()
            ->filter(function (CrewChangeDetail $d) use ($selectedPeriode, $kapalFilter, $posisiFilter) {
                if ($selectedPeriode !== null && $d->crewChange?->tanggal_rencana?->format('Y-m') !== $selectedPeriode) {
                    return false;
                }
                if ($kapalFilter !== null && ($d->crewChange?->kapal?->nama_kapal ?? '-') !== $kapalFilter) {
                    return false;
                }
                if ($posisiFilter !== null && ($d->posisi?->nama_posisi ?? '-') !== $posisiFilter) {
                    return false;
                }

                return true;
            })
            ->values();

        if ($posisiFilter !== null) {
            $matrixPosisiList = Posisi::where('nama_posisi', $posisiFilter)->get();
            $allPosisiList = $matrixPosisiList;
        } else {
            $matrixPosisiList = Posisi::whereIn('kode_posisi', ['MAS', 'CO', '2O', '3E', 'OLR'])
                ->orderBy('posisi_id')
                ->get();
            $allPosisiList = Posisi::orderBy('posisi_id')->get();
        }

        if ($matrixPosisiList->isEmpty()) {
            $matrixPosisiList = Posisi::orderBy('posisi_id')->take(5)->get();
        }

        $vesselsQuery = Kapal::with(['penempatanAktif.posisi'])->orderBy('nama_kapal');
        if ($kapalFilter !== null) {
            $vesselsQuery->where('nama_kapal', $kapalFilter);
        }
        $vessels = $vesselsQuery->get();

        $monthPlacements = null;
        if ($monthStart !== null && $monthEnd !== null) {
            $monthPlacements = static::where('status_penempatan', '!=', 'Dibatalkan')
                ->whereDate('tanggal_onboard', '<=', $monthEnd->toDateString())
                ->where(function ($q) use ($monthStart) {
                    $q->whereNull('tanggal_offboard')
                        ->orWhereDate('tanggal_offboard', '>=', $monthStart->toDateString());
                })
                ->get();
        }

        $kapalMatrix = $vessels->map(function (Kapal $v) use ($matrixPosisiList, $activeDetails, $monthPlacements) {
            $cells = [];
            $totalOnboard = 0;
            $totalKebutuhan = 0;
            $vesselPlacements = $monthPlacements !== null
                ? $monthPlacements->where('kapal_id', $v->kapal_id)
                : $v->penempatanAktif;

            foreach ($matrixPosisiList as $pos) {
                $onboard = $vesselPlacements->where('posisi_id', $pos->posisi_id)->count();
                $need = $activeDetails->filter(
                    fn (CrewChangeDetail $d) => $d->crewChange?->kapal_id === $v->kapal_id && $d->posisi_id === $pos->posisi_id
                )->count();
                $cells[] = ['onboard' => $onboard, 'need' => $need];
                $totalOnboard += $onboard;
                $totalKebutuhan += $need;
            }

            return [
                'kapal' => $v->nama_kapal,
                'cells' => $cells,
                'totalTersedia' => $totalOnboard,
                'totalKebutuhan' => $totalKebutuhan,
                'selisih' => $totalOnboard - $totalKebutuhan,
            ];
        })->values();

        // Ringkasan Ketersediaan Talent Pool per Posisi (untuk membantu Staff Crewing & Executive saat plotting)
        $allCrews = Kru::with(['posisi', 'kapalTerakhir'])
            ->where('status_kru', '!=', 'Non-Aktif')
            ->get()
            ->filter(function (Kru $k) use ($kapalFilter, $posisiFilter, $monthEnd) {
                if ($posisiFilter !== null && ($k->posisi?->nama_posisi ?? '-') !== $posisiFilter) {
                    return false;
                }
                if ($kapalFilter !== null && ($k->kapalTerakhir?->nama_kapal ?? '-') !== $kapalFilter) {
                    return false;
                }
                if ($monthEnd !== null && $k->created_at && $k->created_at->gt($monthEnd)) {
                    return false;
                }

                return true;
            });

        $posisiPoolSummary = $allPosisiList->map(function (Posisi $pos) use ($allCrews, $activeDetails) {
            $byPos = $allCrews->where('posisi_id', $pos->posisi_id);
            $onboard = $byPos->whereIn('status_kru', ['Onboard', 'Overstay'])->count();
            $standby = $byPos->whereIn('status_kru', ['Offboard', 'Cuti', 'Wishlist Rejoin'])->count();
            $need = $activeDetails->where('posisi_id', $pos->posisi_id)->count();
            $selisih = $standby - $need;

            return [
                'posisi' => $pos->nama_posisi,
                'kode' => $pos->kode_posisi,
                'onboard' => $onboard,
                'tersedia' => $standby,
                'kebutuhan' => $need,
                'selisih' => $selisih,
            ];
        })->values();

        return [
            'matrixPosisiList' => $matrixPosisiList,
            'kapalMatrix' => $kapalMatrix,
            'posisiPoolSummary' => $posisiPoolSummary,
        ];
    }
}
