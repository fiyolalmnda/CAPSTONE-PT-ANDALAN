<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRoleActor;
use App\Models\CrewChange;
use App\Models\CrewChangeDetail;
use App\Models\Kapal;
use App\Models\Kru;
use App\Models\Notifikasi;
use App\Models\Penempatan;
use App\Models\Posisi;
use App\Support\FormatTanggal;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CrewingManagerController extends Controller
{
    use ResolvesRoleActor;

    protected function formatPlotForManager(CrewChange $cc): array
    {
        $uiStatus = match ($cc->status_crew_change) {
            'Menunggu Review' => 'Menunggu Review',
            'Perlu Revisi' => 'Perlu Revisi',
            'Disetujui Manager', 'Diterbitkan SPM' => 'Disetujui',
            default => $cc->status_crew_change,
        };

        $crews = $cc->details->map(fn (CrewChangeDetail $d) => [
            'tipe' => $d->tipe_perubahan === 'Pergantian' ? 'Pergantian' : 'Onboard',
            'posisi' => $d->posisi?->nama_posisi ?? '-',
            'kruNaik' => $d->kruNaik?->nama_lengkap ?? ($d->catatan ?: '-'),
            'kruTurun' => $d->kruTurun?->nama_lengkap ?? '-',
            'alasan' => $d->alasan ?: '-',
            'dokumen' => $d->dokumen_check ?: 'Dokumen terverifikasi Staff Crewing',
        ])->values()->all();

        return [
            'id' => $cc->cc_id,
            'kapal' => $cc->kapal?->nama_kapal ?? '-',
            'pelabuhan' => $cc->pelabuhan,
            'tanggal' => FormatTanggal::tanggal($cc->tanggal_rencana),
            'pengusul' => ($cc->pembuat?->name ?? 'Staff Crewing') . ' (Staff Crewing)',
            'jenis' => $cc->jenis_cc,
            'status' => $uiStatus,
            'dbStatus' => $cc->status_crew_change,
            'catatanStaff' => $cc->catatan_staff ?: '-',
            'catatanManager' => $cc->catatan_manager ?: '',
            'decidedAt' => $cc->tgl_review ? FormatTanggal::tanggalWaktu($cc->tgl_review) : '-',
            'bulan' => ($cc->tgl_review ?? $cc->tanggal_rencana)?->format('Y-m') ?? now()->format('Y-m'),
            'notes' => $cc->catatan_manager ?: '',
            'crews' => $crews,
        ];
    }

    public function dashboard(Request $request): View
    {
        $rawPeriode = trim((string) $request->query('periode', 'semua'));
        $selectedPeriode = preg_match('/^\d{4}-\d{2}$/', $rawPeriode) ? $rawPeriode : 'semua';
        $selectedKapal = trim((string) $request->query('kapal', 'semua')) ?: 'semua';
        $selectedPosisi = trim((string) $request->query('posisi', 'semua')) ?: 'semua';

        $monthStart = null;
        $monthEnd = null;
        if ($selectedPeriode !== 'semua') {
            $monthStart = Carbon::createFromFormat('Y-m', $selectedPeriode)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();
        }
        $todayStr = now()->toDateString();

        $allDetails = CrewChangeDetail::with(['crewChange.kapal', 'kruNaik', 'kruTurun', 'posisi'])
            ->latest('detail_id')
            ->get();

        $periodeOptions = FormatTanggal::periodeBulanOptions(CrewChange::pluck('tanggal_rencana'), false);

        $matchesDetail = function (CrewChangeDetail $d) use ($selectedPeriode, $selectedKapal, $selectedPosisi): bool {
            if ($selectedPeriode !== 'semua' && $d->crewChange?->tanggal_rencana?->format('Y-m') !== $selectedPeriode) {
                return false;
            }
            if ($selectedKapal !== 'semua' && ($d->crewChange?->kapal?->nama_kapal ?? '-') !== $selectedKapal) {
                return false;
            }
            if ($selectedPosisi !== 'semua' && ($d->posisi?->nama_posisi ?? '-') !== $selectedPosisi) {
                return false;
            }

            return true;
        };

        $filteredDetails = $allDetails->filter($matchesDetail)->values();
        $activeStatuses = ['Draft', 'Menunggu Review', 'Perlu Revisi', 'Disetujui Manager'];
        $activeDetails = $filteredDetails
            ->filter(fn (CrewChangeDetail $d) => in_array($d->crewChange?->status_crew_change, $activeStatuses, true))
            ->values();

        $kebutuhanKru = $activeDetails->count();
        $kebutuhanToday = $activeDetails->filter(fn (CrewChangeDetail $d) => $d->crewChange?->created_at?->toDateString() === $todayStr)->count();

        $availableCrews = Kru::with(['posisi', 'kapalTerakhir'])
            ->whereIn('status_kru', ['Offboard', 'Cuti', 'Wishlist Rejoin'])
            ->get()
            ->filter(function (Kru $k) use ($selectedKapal, $selectedPosisi, $monthEnd) {
                if ($selectedKapal !== 'semua' && ($k->kapalTerakhir?->nama_kapal ?? '-') !== $selectedKapal) {
                    return false;
                }
                if ($selectedPosisi !== 'semua' && ($k->posisi?->nama_posisi ?? '-') !== $selectedPosisi) {
                    return false;
                }
                if ($monthEnd !== null && $k->created_at && $k->created_at->gt($monthEnd)) {
                    return false;
                }

                return true;
            })
            ->values();
        $kruTersedia = $availableCrews->count();
        $kruTersediaToday = $availableCrews->filter(fn (Kru $k) => $k->created_at?->toDateString() === $todayStr)->count();

        $missingReplacement = $filteredDetails->filter(fn (CrewChangeDetail $d) => $d->kru_naik_id === null)->values();
        $belumDitentukan = $missingReplacement->count();
        $belumDitentukanToday = $missingReplacement->filter(fn (CrewChangeDetail $d) => $d->crewChange?->created_at?->toDateString() === $todayStr)->count();

        $upcomingCrewChanges = CrewChange::with(['kapal', 'details.posisi'])
            ->whereIn('status_crew_change', ['Menunggu Review', 'Disetujui Manager', 'Diterbitkan SPM'])
            ->get()
            ->filter(function (CrewChange $cc) use ($selectedPeriode, $selectedKapal, $selectedPosisi) {
                if ($selectedPeriode !== 'semua' && $cc->tanggal_rencana?->format('Y-m') !== $selectedPeriode) {
                    return false;
                }
                if ($selectedKapal !== 'semua' && ($cc->kapal?->nama_kapal ?? '-') !== $selectedKapal) {
                    return false;
                }
                if ($selectedPosisi !== 'semua' && ! $cc->details->contains(fn (CrewChangeDetail $d) => ($d->posisi?->nama_posisi ?? '-') === $selectedPosisi)) {
                    return false;
                }

                return true;
            })
            ->values();
        $crewChangeMendatang = $upcomingCrewChanges->count();
        $crewChangeToday = $upcomingCrewChanges->filter(fn (CrewChange $cc) => $cc->created_at?->toDateString() === $todayStr)->count();

        $plottingList = $filteredDetails
            ->map(function (CrewChangeDetail $d, int $idx) {
                $st = $d->crewChange?->status_crew_change ?? 'Draft';
                $label = match ($st) {
                    'Menunggu Review' => 'Menunggu Persetujuan',
                    'Disetujui Manager', 'Diterbitkan SPM' => 'Disetujui',
                    'Perlu Revisi' => 'Perlu Revisi',
                    default => 'Draf',
                };

                return [
                    'no' => $idx + 1,
                    'nama' => $d->kruNaik?->nama_lengkap ?? ($d->kruTurun?->nama_lengkap ?? ($d->catatan ?: '-')),
                    'posisi' => $d->posisi?->nama_posisi ?? '-',
                    'kapal' => $d->crewChange?->kapal?->nama_kapal ?? '-',
                    'kapalLabel' => $d->crewChange?->kapal?->nama_kapal ?? '-',
                    'tanggal' => FormatTanggal::tanggal($d->crewChange?->tanggal_rencana),
                    'bulan' => $d->crewChange?->tanggal_rencana?->format('Y-m') ?? '',
                    'status' => $label,
                ];
            });

        $crewChangeList = $filteredDetails
            ->filter(fn (CrewChangeDetail $d) => in_array($d->crewChange?->status_crew_change, ['Menunggu Review', 'Disetujui Manager', 'Diterbitkan SPM'], true))
            ->values()
            ->map(fn (CrewChangeDetail $d, int $idx) => [
                'no' => $idx + 1,
                'tanggal' => FormatTanggal::tanggal($d->crewChange?->tanggal_rencana),
                'bulan' => $d->crewChange?->tanggal_rencana?->format('Y-m') ?? '',
                'kapal' => $d->crewChange?->kapal?->nama_kapal ?? '-',
                'kapalLabel' => $d->crewChange?->kapal?->nama_kapal ?? '-',
                'posisi' => $d->posisi?->nama_posisi ?? '-',
                'kruKeluar' => $d->kruTurun?->nama_lengkap ?? '-',
                'kruPengganti' => $d->kruNaik?->nama_lengkap ?? ($d->catatan ?: '-'),
                'status' => $d->kruNaik ? 'Terjadwal' : 'Belum Ditentukan',
            ]);

        // Bar chart: kebutuhan kru berdasarkan posisi (live DB, mengikuti filter)
        $posisiNeeds = $activeDetails
            ->groupBy(fn ($d) => $d->posisi?->nama_posisi ?? 'Lainnya')
            ->map(fn ($group) => $group->count())
            ->sortDesc()
            ->take(5);

        $posisiChartItems = $posisiNeeds->map(fn ($count, $label) => [
            'label' => $label,
            'count' => $count,
        ])->values();
        $maxPosisiNeed = max(1, (int) ($posisiChartItems->max('count') ?? 1));

        // Matrix Ketersediaan & Kebutuhan Kru per Kapal (live DB, mengikuti filter)
        if ($selectedPosisi !== 'semua') {
            $matrixPosisiList = Posisi::where('nama_posisi', $selectedPosisi)->get();
        } else {
            $matrixPosisiList = Posisi::whereIn('kode_posisi', ['MAS', 'CO', '2O', '3E', 'OLR'])
                ->orderBy('posisi_id')
                ->get();
        }
        if ($matrixPosisiList->isEmpty()) {
            $matrixPosisiList = Posisi::orderBy('posisi_id')->take(5)->get();
        }

        $vesselsQuery = Kapal::with(['penempatanAktif.posisi'])->orderBy('nama_kapal');
        if ($selectedKapal !== 'semua') {
            $vesselsQuery->where('nama_kapal', $selectedKapal);
        }
        $vessels = $vesselsQuery->get();

        $monthPlacements = null;
        if ($monthStart !== null && $monthEnd !== null) {
            $monthPlacements = Penempatan::where('status_penempatan', '!=', 'Dibatalkan')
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
                $need = $activeDetails->filter(fn ($d) => $d->crewChange?->kapal_id === $v->kapal_id && $d->posisi_id === $pos->posisi_id)->count();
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

        return view('roles.crewing-manager.dashboard', [
            'kebutuhanKru' => $kebutuhanKru,
            'kebutuhanToday' => $kebutuhanToday,
            'kruTersedia' => $kruTersedia,
            'kruTersediaToday' => $kruTersediaToday,
            'belumDitentukan' => $belumDitentukan,
            'belumDitentukanToday' => $belumDitentukanToday,
            'crewChangeMendatang' => $crewChangeMendatang,
            'crewChangeToday' => $crewChangeToday,
            'plottingList' => $plottingList,
            'crewChangeList' => $crewChangeList,
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
            'posisiNames' => Posisi::orderBy('posisi_id')->pluck('nama_posisi'),
            'posisiChartItems' => $posisiChartItems,
            'maxPosisiNeed' => $maxPosisiNeed,
            'matrixPosisiList' => $matrixPosisiList,
            'kapalMatrix' => $kapalMatrix,
            'periodeOptions' => $periodeOptions,
            'selectedPeriode' => $selectedPeriode,
            'selectedKapal' => $selectedKapal,
            'selectedPosisi' => $selectedPosisi,
            'onboardManifest' => Penempatan::buildOnboardManifest($selectedKapal, $selectedPosisi, $monthStart, $monthEnd),
        ]);
    }

    public function reviewPlotting(): View
    {
        $plottings = CrewChange::with(['kapal', 'pembuat', 'details.posisi', 'details.kruNaik', 'details.kruTurun'])
            ->whereIn('status_crew_change', ['Menunggu Review', 'Perlu Revisi', 'Disetujui Manager', 'Diterbitkan SPM'])
            ->latest('updated_at')
            ->get()
            ->map(fn (CrewChange $cc) => $this->formatPlotForManager($cc))
            ->values();

        return view('roles.crewing-manager.review-plotting', [
            'initialPlottings' => $plottings,
            'kapalNames' => Kapal::orderBy('nama_kapal')->pluck('nama_kapal'),
        ]);
    }

    public function approvePlotting(Request $request, CrewChange $crewChange): JsonResponse
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $actor = $this->resolveActor('crewing-manager');
        $crewChange->update([
            'status_crew_change' => 'Disetujui Manager',
            'direview_oleh' => $actor?->id,
            'tgl_review' => now(),
            'catatan_manager' => trim($validated['catatan'] ?? '') ?: 'Disetujui oleh Crewing Manager dan diteruskan ke Crewing Executive.',
        ]);

        $this->logActivity(
            $actor,
            'APPROVE_CC',
            'crew_change',
            $crewChange->cc_id,
            "Menyetujui pengajuan plotting {$crewChange->cc_id} (" . ($crewChange->kapal?->nama_kapal ?? '-') . ')'
        );

        $crewChange->load(['kapal', 'pembuat', 'details.posisi', 'details.kruNaik', 'details.kruTurun']);

        $kapalNama = $crewChange->kapal?->nama_kapal ?? '-';
        $tglStr = FormatTanggal::tanggal($crewChange->tanggal_rencana);

        Notifikasi::sendToRole(
            'crewing-executive',
            'Plotting Disetujui, Siap Terbit SPM',
            "Plotting {$crewChange->cc_id} untuk kapal {$kapalNama} (jadwal {$tglStr}) telah disetujui Crewing Manager dan siap dibuatkan Surat Perintah Mutasi.",
            'plotting',
            '/crewing-executive/surat-mutasi?ref=' . urlencode($crewChange->cc_id)
        );

        Notifikasi::sendToRole(
            'staff-crewing',
            'Pengajuan Plotting Disetujui',
            "Plotting {$crewChange->cc_id} untuk kapal {$kapalNama} telah disetujui Crewing Manager dan diteruskan ke Crewing Executive.",
            'plotting',
            '/staff-crewing/roster'
        );

        foreach ($crewChange->details as $detail) {
            if ($detail->kruNaik) {
                Notifikasi::sendToKru(
                    $detail->kruNaik,
                    'Penugasan Plotting Disetujui',
                    "Rencana penugasan Anda di kapal {$kapalNama} (" . ($detail->posisi?->nama_posisi ?? '-') . ", jadwal {$tglStr}) telah disetujui Crewing Manager. Menunggu penerbitan Surat Perintah Mutasi.",
                    'plotting',
                    '/kru-kapal/jadwal-penugasan'
                );
            }
        }

        return response()->json([
            'ok' => true,
            'message' => "Draf {$crewChange->cc_id} disetujui dan diteruskan ke Crewing Executive.",
            'plot' => $this->formatPlotForManager($crewChange),
        ]);
    }

    public function revisePlotting(Request $request, CrewChange $crewChange): JsonResponse
    {
        $validated = $request->validate([
            'catatan' => ['required', 'string', 'max:1000'],
        ]);

        $actor = $this->resolveActor('crewing-manager');
        $crewChange->update([
            'status_crew_change' => 'Perlu Revisi',
            'direview_oleh' => $actor?->id,
            'tgl_review' => now(),
            'catatan_manager' => trim($validated['catatan']),
        ]);

        $this->logActivity(
            $actor,
            'REVISE_CC',
            'crew_change',
            $crewChange->cc_id,
            "Meminta revisi draf plotting {$crewChange->cc_id}: " . trim($validated['catatan'])
        );

        $crewChange->load(['kapal', 'pembuat', 'details.posisi', 'details.kruNaik', 'details.kruTurun']);

        $kapalNama = $crewChange->kapal?->nama_kapal ?? '-';

        Notifikasi::sendToRole(
            'staff-crewing',
            'Plotting Perlu Revisi',
            "Crewing Manager meminta revisi untuk plotting {$crewChange->cc_id} kapal {$kapalNama}. Catatan: " . trim($validated['catatan']),
            'plotting',
            '/staff-crewing/roster'
        );

        return response()->json([
            'ok' => true,
            'message' => "Permintaan revisi untuk {$crewChange->cc_id} telah dikirim ke Staff Crewing.",
            'plot' => $this->formatPlotForManager($crewChange),
        ]);
    }

    public function riwayatReview(): View
    {
        $reviewedModels = CrewChange::with(['kapal', 'pembuat', 'reviewer', 'details.posisi', 'details.kruNaik', 'details.kruTurun'])
            ->whereIn('status_crew_change', ['Disetujui Manager', 'Diterbitkan SPM', 'Perlu Revisi'])
            ->orderByDesc('tgl_review')
            ->orderByDesc('updated_at')
            ->get();

        $reviewed = $reviewedModels
            ->map(fn (CrewChange $cc) => $this->formatPlotForManager($cc))
            ->values();

        $periodeOptions = FormatTanggal::periodeBulanOptions(
            $reviewedModels->map(fn (CrewChange $cc) => $cc->tgl_review ?? $cc->tanggal_rencana),
            false
        );

        $approvedCount = $reviewed->where('status', 'Disetujui')->count();
        $revisionCount = $reviewed->where('status', 'Perlu Revisi')->count();

        return view('roles.crewing-manager.riwayat-review', [
            'initialLogs' => $reviewed,
            'totalReviewed' => $reviewed->count(),
            'approvedCount' => $approvedCount,
            'revisionCount' => $revisionCount,
            'periodeOptions' => $periodeOptions,
        ]);
    }
}
