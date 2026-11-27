@extends('layouts.dashboard')

@section('title', 'Dashboard Crewing Executive | PT Andalan')
@section('page-title', 'Dashboard Crewing Executive')
@section('page-subtitle', 'Ringkasan proses pemanggilan, penempatan, rotasi kru, crew change, dan administrasi mutasi.')

@section('main-content')
    @php
        $cBelum = $callingStats['belum'];
        $cMenunggu = $callingStats['menunggu'];
        $cBersedia = $callingStats['bersedia'];
        $cTidakBersedia = $callingStats['tidakBersedia'];
        $cTidakDapat = $callingStats['tidakDapat'];
        $off2 = -$cBelum['pct'];
        $off3 = $off2 - $cMenunggu['pct'];
        $off4 = $off3 - $cBersedia['pct'];
        $off5 = $off4 - $cTidakBersedia['pct'];
    @endphp
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        filterKapal: 'semua',
        filterPosisi: 'semua',
        filterStatus: 'semua',
        toastMessage: '',
        showToast: false,
        callingRows: {{ \Illuminate\Support\Js::from($callingTable) }},
        rotasiRows: {{ \Illuminate\Support\Js::from($rotasiTable) }},
        crewChangeRows: {{ \Illuminate\Support\Js::from($crewChangeTable) }},
        mutasiRows: {{ \Illuminate\Support\Js::from($mutasiTable) }},

        get filteredCalling() {
            return this.callingRows.filter(r =>
                (this.filterKapal === 'semua' || r.kapal === this.filterKapal) &&
                (this.filterPosisi === 'semua' || r.posisi === this.filterPosisi)
            );
        },
        get filteredRotasi() {
            return this.rotasiRows.filter(r =>
                (this.filterKapal === 'semua' || r.kapalTujuan === this.filterKapal || r.kapalAsal === this.filterKapal) &&
                (this.filterPosisi === 'semua' || r.posisi === this.filterPosisi)
            );
        },
        get filteredCrewChange() {
            return this.crewChangeRows.filter(r =>
                (this.filterKapal === 'semua' || r.kapal === this.filterKapal) &&
                (this.filterPosisi === 'semua' || r.posisi === this.filterPosisi)
            );
        },
        get filteredMutasi() {
            return this.mutasiRows.filter(r =>
                (this.filterKapal === 'semua' || r.kapal === this.filterKapal) &&
                (this.filterPosisi === 'semua' || r.posisi === this.filterPosisi)
            );
        },

        notify(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => this.showToast = false, 3500);
        },

        resetFilter() {
            this.filterKapal = 'semua';
            this.filterPosisi = 'semua';
            this.filterStatus = 'semua';
            this.notify('Filter dashboard berhasil direset.');
        }
    }">

        <!-- Notification Toast -->
        <div x-cloak x-show="showToast" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>

        <!-- Top Filter Bar -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#0B1E36]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter Analitik:
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Kapal:</span>
                    <select x-model="filterKapal" class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua">Semua Kapal</option>
                        @foreach ($kapalNames as $kn)
                            <option value="{{ $kn }}">{{ $kn }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Posisi:</span>
                    <select x-model="filterPosisi" class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua">Semua Posisi</option>
                        @foreach ($posisiNames as $pn)
                            <option value="{{ $pn }}">{{ $pn }}</option>
                        @endforeach
                    </select>
                </div>

                <button @click="resetFilter()"
                    class="px-3 py-1.5 text-xs text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl font-semibold transition cursor-pointer">
                    Reset
                </button>
            </div>
        </div>

        <!-- 5 KPI Summary Cards (100% Live DB) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Kru Belum Dihubungi</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">{{ $belumDihubungi }} <span class="text-xs font-normal text-slate-900">orang</span></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Penempatan Terjadwal</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">{{ $penempatanTerjadwal }} <span class="text-xs font-normal text-slate-900">penempatan</span></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 border border-purple-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Total Antrean Calling</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">{{ $totalCalling }} <span class="text-xs font-normal text-slate-900">kru</span></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Siap Terbit SPM</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">{{ $menungguSpm }} <span class="text-xs font-normal text-slate-900">kegiatan</span></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center shrink-0 border border-cyan-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Total Surat Mutasi</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">{{ $totalSpm }} <span class="text-xs font-normal text-slate-900">dokumen</span></div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Chart 1: Status Pemanggilan Kru -->
            <div class="lg:col-span-5 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900">Status Pemanggilan Kru</h3>
                    <span class="text-[10px] text-slate-400 font-semibold">Total: {{ $callingStats['total'] }} Kru</span>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-around gap-6 py-4">
                    <div class="relative w-44 h-44 shrink-0 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-slate-100" stroke-width="4.2" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            @if ($callingStats['total'] > 0)
                                <path class="text-blue-600" stroke-width="4.2" stroke-dasharray="{{ $cBelum['pct'] }}, 100" stroke-dashoffset="0" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path class="text-sky-400" stroke-width="4.2" stroke-dasharray="{{ $cMenunggu['pct'] }}, 100" stroke-dashoffset="{{ $off2 }}" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path class="text-emerald-500" stroke-width="4.2" stroke-dasharray="{{ $cBersedia['pct'] }}, 100" stroke-dashoffset="{{ $off3 }}" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path class="text-amber-500" stroke-width="4.2" stroke-dasharray="{{ $cTidakBersedia['pct'] }}, 100" stroke-dashoffset="{{ $off4 }}" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path class="text-slate-400" stroke-width="4.2" stroke-dasharray="{{ $cTidakDapat['pct'] }}, 100" stroke-dashoffset="{{ $off5 }}" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            @endif
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total</span>
                            <span class="text-2xl font-black text-slate-900 leading-none my-0.5">{{ $callingStats['total'] }}</span>
                            <span class="text-[10px] text-slate-500 font-medium">orang</span>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs flex-1">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span><span class="text-slate-600 font-medium">Belum Dihubungi</span></div>
                            <span class="font-bold text-slate-800">{{ $cBelum['count'] }} ({{ number_format($cBelum['pct'], 1, ',', '.') }}%)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span><span class="text-slate-600 font-medium">Menunggu Respon</span></div>
                            <span class="font-bold text-slate-800">{{ $cMenunggu['count'] }} ({{ number_format($cMenunggu['pct'], 1, ',', '.') }}%)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span><span class="text-slate-600 font-medium">Dikonfirmasi Siap</span></div>
                            <span class="font-bold text-slate-800">{{ $cBersedia['count'] }} ({{ number_format($cBersedia['pct'], 1, ',', '.') }}%)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span><span class="text-slate-600 font-medium">Dibatalkan</span></div>
                            <span class="font-bold text-slate-800">{{ $cTidakBersedia['count'] }} ({{ number_format($cTidakBersedia['pct'], 1, ',', '.') }}%)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span><span class="text-slate-600 font-medium">Tidak Dapat Dihubungi</span></div>
                            <span class="font-bold text-slate-800">{{ $cTidakDapat['count'] }} ({{ number_format($cTidakDapat['pct'], 1, ',', '.') }}%)</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">Data langsung dari tabel pemanggilan kru</span>
                    <a href="{{ route('crewing-executive.calling-kru') }}"
                        class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                        Buka Pemanggilan Kru
                    </a>
                </div>
            </div>

            <!-- Chart 2: Rencana vs Realisasi Penempatan per Kapal -->
            <div class="lg:col-span-7 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900">Rencana vs Realisasi Penempatan per Kapal</h3>
                    <div class="flex items-center gap-4 text-[11px] font-semibold">
                        <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-xs bg-[#0E2744]"></span><span class="text-slate-700">Rencana</span></div>
                        <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-xs bg-sky-400"></span><span class="text-slate-700">Realisasi SPM</span></div>
                    </div>
                </div>

                <div class="py-4">
                    @if ($kapalRealisasi->isEmpty())
                        <div class="h-48 flex items-center justify-center text-xs text-slate-400 font-medium">
                            Belum ada data kapal terdaftar di database.
                        </div>
                    @else
                        <div class="flex items-end justify-between gap-4 h-48 px-4 border-b border-slate-200">
                            @foreach ($kapalRealisasi as $kr)
                                @php
                                    $hRencana = $kr['rencana'] > 0 ? max(14, (int) round(($kr['rencana'] / $maxBar) * 100)) : 4;
                                    $hReal = $kr['realisasi'] > 0 ? max(14, (int) round(($kr['realisasi'] / $maxBar) * 100)) : 4;
                                @endphp
                                <div class="flex-1 flex flex-col items-center h-full justify-end">
                                    <div class="flex items-end gap-2 h-full">
                                        <div class="w-8 sm:w-10 bg-[#0E2744] rounded-t-lg flex items-start justify-center pt-1 shadow-sm" style="height: {{ $hRencana }}%;">
                                            <span class="text-[10px] font-bold text-white">{{ $kr['rencana'] }}</span>
                                        </div>
                                        <div class="w-8 sm:w-10 bg-sky-400 rounded-t-lg flex items-start justify-center pt-1 shadow-sm" style="height: {{ $hReal }}%;">
                                            <span class="text-[10px] font-bold text-slate-900">{{ $kr['realisasi'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between text-center pt-2 px-4 text-xs font-bold text-slate-800">
                            @foreach ($kapalRealisasi as $kr)
                                <div class="flex-1 truncate px-1" title="{{ $kr['kapal'] }}">
                                    <div class="text-[11px] font-bold text-slate-800 truncate">{{ $kr['kapal'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500 text-[11px]">Realisasi keseluruhan: <strong>{{ $totalRealisasi }} / {{ $totalRencana }} Kru ({{ $persenRealisasi }}%)</strong></span>
                    <a href="{{ route('crewing-executive.plotting-kru') }}"
                        class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                        Lihat Plotting Armada
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 Live DB Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Table 1: Daftar Pemanggilan Kru -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900">Daftar Pemanggilan Kru</h3>
                        <a href="{{ route('crewing-executive.calling-kru') }}" class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition">Lihat Semua</a>
                    </div>
                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                        <th class="py-2.5 px-4 w-10">NO</th>
                                        <th class="py-2.5 px-3">NAMA KRU</th>
                                        <th class="py-2.5 px-3">POSISI</th>
                                        <th class="py-2.5 px-3">KAPAL TUJUAN</th>
                                        <th class="py-2.5 px-4 text-right">STATUS PEMANGGILAN</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    <template x-for="row in filteredCalling" :key="row.no">
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-2.5 px-4 text-slate-400" x-text="row.no"></td>
                                            <td class="py-2.5 px-3 font-bold text-slate-900" x-text="row.nama"></td>
                                            <td class="py-2.5 px-3 text-slate-600" x-text="row.posisi"></td>
                                            <td class="py-2.5 px-3 text-slate-700" x-text="row.kapal"></td>
                                            <td class="py-2.5 px-4 text-right font-semibold text-slate-700" x-text="row.status"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredCalling.length === 0">
                                        <td colspan="5" class="py-6 text-center text-slate-400">Belum ada data pemanggilan kru.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table 2: Rencana Rotasi Kru -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900">Rencana Rotasi Kru</h3>
                        <a href="{{ route('crewing-executive.plotting-kru') }}" class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition">Lihat Semua</a>
                    </div>
                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                        <th class="py-2.5 px-3 w-8">NO</th>
                                        <th class="py-2.5 px-3">NAMA KRU</th>
                                        <th class="py-2.5 px-3">KAPAL SAAT INI</th>
                                        <th class="py-2.5 px-3">KAPAL TUJUAN</th>
                                        <th class="py-2.5 px-2.5">TANGGAL ONBOARD</th>
                                        <th class="py-2.5 px-3 text-right">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    <template x-for="row in filteredRotasi" :key="row.no">
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-2.5 px-3 text-slate-400" x-text="row.no"></td>
                                            <td class="py-2.5 px-3 font-bold text-slate-900" x-text="row.nama"></td>
                                            <td class="py-2.5 px-3 text-slate-700" x-text="row.kapalAsal"></td>
                                            <td class="py-2.5 px-3 text-slate-800 font-semibold" x-text="row.kapalTujuan"></td>
                                            <td class="py-2.5 px-2.5 font-bold text-slate-800" x-text="row.tglOnboard"></td>
                                            <td class="py-2.5 px-3 text-right font-semibold text-slate-700" x-text="row.status"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredRotasi.length === 0">
                                        <td colspan="6" class="py-6 text-center text-slate-400">Belum ada rencana rotasi kru.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table 3: Jadwal Crew Change & Penempatan -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900">Jadwal Crew Change &amp; Penempatan</h3>
                        <a href="{{ route('crewing-executive.plotting-kru') }}" class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition">Lihat Semua</a>
                    </div>
                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                        <th class="py-2.5 px-3 w-8">NO</th>
                                        <th class="py-2.5 px-3">TANGGAL</th>
                                        <th class="py-2.5 px-3">KAPAL</th>
                                        <th class="py-2.5 px-3">POSISI</th>
                                        <th class="py-2.5 px-3">KRU KELUAR</th>
                                        <th class="py-2.5 px-3">KRU PENGGANTI</th>
                                        <th class="py-2.5 px-3 text-right">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    <template x-for="row in filteredCrewChange" :key="row.no">
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-2.5 px-3 text-slate-400" x-text="row.no"></td>
                                            <td class="py-2.5 px-3 font-semibold text-slate-800" x-text="row.tanggal"></td>
                                            <td class="py-2.5 px-3 text-slate-900 font-medium" x-text="row.kapal"></td>
                                            <td class="py-2.5 px-3 text-slate-600" x-text="row.posisi"></td>
                                            <td class="py-2.5 px-3 text-slate-700 font-medium" x-text="row.kruKeluar"></td>
                                            <td class="py-2.5 px-3 text-slate-900 font-bold" x-text="row.kruPengganti"></td>
                                            <td class="py-2.5 px-3 text-right font-semibold text-slate-700" x-text="row.status"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredCrewChange.length === 0">
                                        <td colspan="7" class="py-6 text-center text-slate-400">Belum ada jadwal crew change.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table 4: Monitoring Surat Mutasi -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900">Monitoring Surat Mutasi</h3>
                        <a href="{{ route('crewing-executive.riwayat-mutasi') }}" class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition">Lihat Semua</a>
                    </div>
                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                        <th class="py-2.5 px-4">NOMOR SURAT</th>
                                        <th class="py-2.5 px-3">NAMA KRU</th>
                                        <th class="py-2.5 px-3">JENIS MUTASI</th>
                                        <th class="py-2.5 px-3">TANGGAL MUTASI</th>
                                        <th class="py-2.5 px-4 text-right">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    <template x-for="row in filteredMutasi" :key="row.noSurat">
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-2.5 px-4 font-mono font-bold text-[#0B1E36]" x-text="row.noSurat"></td>
                                            <td class="py-2.5 px-3 font-bold text-slate-900" x-text="row.nama"></td>
                                            <td class="py-2.5 px-3 text-slate-700" x-text="row.jenis"></td>
                                            <td class="py-2.5 px-3 text-slate-500" x-text="row.tanggal"></td>
                                            <td class="py-2.5 px-4 text-right font-semibold text-slate-700" x-text="row.status"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredMutasi.length === 0">
                                        <td colspan="5" class="py-6 text-center text-slate-400">Belum ada surat mutasi diterbitkan.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
