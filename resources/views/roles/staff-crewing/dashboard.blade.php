@extends('layouts.dashboard')

@section('title', 'Dashboard Staff Crewing | PT Andalan')
@section('page-title', 'Dashboard Staff Crewing')
@section('page-subtitle', 'Ringkasan data kru, kelengkapan dokumen, dan pengajuan plotting kru.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        perPage: 15,
        dokPage: 1,
        offPage: 1,
        plotPage: 1,

        // Live DB Table 1: Dokumen Kru Perlu Tindak Lanjut (diambil langsung dari Data Kru, mengikuti filter)
        dokumenList: {{ \Illuminate\Support\Js::from($dokumenList) }},

        // Live DB Table 2: Kru Mendekati Jadwal Offboard (mengikuti filter)
        offboardList: {{ \Illuminate\Support\Js::from($offboardList) }},

        // Live DB Table 3: Pengajuan Plotting Kru (mengikuti filter)
        plottingList: {{ \Illuminate\Support\Js::from($plottingList) }},

        get filteredDokumen() {
            return this.dokumenList;
        },
        get dokTotalPages() {
            return Math.max(1, Math.ceil(this.filteredDokumen.length / this.perPage));
        },
        get paginatedDokumen() {
            const start = (this.dokPage - 1) * this.perPage;
            return this.filteredDokumen.slice(start, start + this.perPage);
        },

        get filteredOffboard() {
            return this.offboardList;
        },
        get offTotalPages() {
            return Math.max(1, Math.ceil(this.filteredOffboard.length / this.perPage));
        },
        get paginatedOffboard() {
            const start = (this.offPage - 1) * this.perPage;
            return this.filteredOffboard.slice(start, start + this.perPage);
        },

        get filteredPlotting() {
            return this.plottingList;
        },
        get plotTotalPages() {
            return Math.max(1, Math.ceil(this.filteredPlotting.length / this.perPage));
        },
        get paginatedPlotting() {
            const start = (this.plotPage - 1) * this.perPage;
            return this.filteredPlotting.slice(start, start + this.perPage);
        },

        pageNumbers(total) {
            return Array.from({ length: total }, (_, i) => i + 1);
        }
    }">

        <!-- Filter Bar (Di Bawah Header — Memengaruhi Seluruh Card, Grafik & Tabel) -->
        <form method="GET" action="{{ route('staff-crewing.dashboard') }}"
            class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
            <div class="flex items-center gap-2 text-slate-700">
                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                <span class="text-xs font-bold text-slate-900">Filter Analitik Dashboard:</span>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Filter Periode -->
                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 shadow-sm">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-[11px] font-semibold text-slate-500">Periode:</span>
                    <select name="periode" onchange="this.form.submit()"
                        class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer">
                        <option value="semua" @selected($selectedPeriode === 'semua')>Semua Periode</option>
                        @foreach ($periodeOptions as $opt)
                            <option value="{{ $opt['value'] }}" @selected($selectedPeriode === $opt['value'])>{{ $opt['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Kapal -->
                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 shadow-sm">
                    <span class="text-[11px] font-semibold text-slate-500">Kapal:</span>
                    <select name="kapal" onchange="this.form.submit()"
                        class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer">
                        <option value="semua" @selected($selectedKapal === 'semua')>Semua Kapal</option>
                        @foreach ($kapalNames as $kn)
                            <option value="{{ $kn }}" @selected($selectedKapal === $kn)>{{ $kn }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Posisi -->
                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 shadow-sm">
                    <span class="text-[11px] font-semibold text-slate-500">Posisi:</span>
                    <select name="posisi" onchange="this.form.submit()"
                        class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer">
                        <option value="semua" @selected($selectedPosisi === 'semua')>Semua Posisi</option>
                        @foreach ($posisiNames as $pn)
                            <option value="{{ $pn }}" @selected($selectedPosisi === $pn)>{{ $pn }}</option>
                        @endforeach
                    </select>
                </div>

                @if ($selectedPeriode !== 'semua' || $selectedKapal !== 'semua' || $selectedPosisi !== 'semua')
                    <a href="{{ route('staff-crewing.dashboard') }}"
                        class="px-3 py-1.5 text-xs text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg font-semibold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- 5 Top KPI Metric Cards (Sesuai Desain Mockup) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Card 1: Total Kru (Cyan / Sky Accent) -->
            <div
                class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center p-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span
                        title="Jumlah kru baru yang ditambahkan hari ini"
                        class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $kruAddedToday > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                        +{{ $kruAddedToday }} hari ini
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">{{ $periodeLabel ? 'Kru Ditambahkan' : 'Total Kru' }}</span>
                    <div class="flex items-baseline gap-1 mt-0.5">
                        <span class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $totalKru }}</span>
                        <span class="text-xs text-slate-900 font-normal">orang</span>
                    </div>
                    @if ($periodeLabel)
                        <span class="text-[10px] text-slate-500 block mt-0.5">Periode {{ $periodeLabel }}</span>
                    @endif
                </div>
            </div>

            <!-- Card 2: Kru Onboard (Green / Emerald Accent) -->
            <div
                class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center p-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Kru Onboard</span>
                    <div class="flex items-baseline gap-1 mt-0.5">
                        <span class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $kruOnboard }}</span>
                        <span class="text-xs text-slate-900 font-normal">orang</span>
                    </div>
                    @if ($periodeLabel)
                        <span class="text-[10px] text-slate-500 block mt-0.5">Aktif di {{ $periodeLabel }}</span>
                    @endif
                </div>
            </div>

            <!-- Card 3: Kru Offboard / Cuti (Purple Accent) -->
            <div
                class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center p-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                        </svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Kru Offboard</span>
                    <div class="flex items-baseline gap-1 mt-0.5">
                        <span class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $kruOffboard }}</span>
                        <span class="text-xs text-slate-900 font-normal">orang</span>
                    </div>
                    @if ($periodeLabel)
                        <span class="text-[10px] text-slate-500 block mt-0.5">Offboard di {{ $periodeLabel }}</span>
                    @endif
                </div>
            </div>

            <!-- Card 4: Kru Mendekati Offboard <= 30 Hari (Yellow / Amber Accent) -->
            <div
                class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center p-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block truncate"
                        title="{{ $periodeLabel ? 'Jadwal Offboard (' . $periodeLabel . ')' : 'Kru Mendekati Offboard (<= 30 Hari)' }}">
                        {{ $periodeLabel ? 'Jadwal Offboard' : 'Kru Mendekati Offboard (≤ 30 Hari)' }}
                    </span>
                    <div class="flex items-baseline gap-1 mt-0.5">
                        <span class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $mendekatiOffboard }}</span>
                        <span class="text-xs text-slate-900 font-normal">orang</span>
                    </div>
                    @if ($periodeLabel)
                        <span class="text-[10px] text-slate-500 block mt-0.5">Rencana {{ $periodeLabel }}</span>
                    @endif
                </div>
            </div>

            <!-- Card 5: Pengajuan Plotting Menunggu Persetujuan (Orange Accent) -->
            <div
                class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center p-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block truncate"
                        title="Pengajuan Plotting Menunggu Persetujuan">Plotting Tunggu Approval</span>
                    <div class="flex items-baseline gap-1 mt-0.5">
                        <span class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $plottingPendingCount }}</span>
                        <span class="text-xs text-slate-900 font-normal">pengajuan</span>
                    </div>
                    @if ($periodeLabel)
                        <span class="text-[10px] text-slate-500 block mt-0.5">Rencana {{ $periodeLabel }}</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Row 2: Charts Section (2 Columns) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Chart 1: Komposisi Kru Berdasarkan Status (Donut Chart) -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Komposisi Kru Berdasarkan Status</h3>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-8 py-2">
                        <!-- Donut Container with Center Text Overlay -->
                        <div class="relative w-48 h-48 flex items-center justify-center">
                            <canvas id="crewCompositionChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider">Total</span>
                                <span class="text-3xl font-extrabold text-slate-900 leading-none my-0.5">{{ $donutTotal }}</span>
                                <span class="text-xs text-slate-500 font-medium">orang</span>
                            </div>
                        </div>

                        <!-- Custom Donut Legends -->
                        <div class="space-y-3.5 text-xs">
                            <div class="flex items-center gap-3">
                                <span class="w-3.5 h-3.5 rounded-sm bg-[#0284c7] shrink-0"></span>
                                <div>
                                    <span class="font-bold text-slate-900 block">Onboard</span>
                                    <span class="text-slate-500 text-[11px]">{{ $kruOnboard }} orang ({{ $onboardPct }}%)</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-3.5 h-3.5 rounded-sm bg-[#93c5fd] shrink-0"></span>
                                <div>
                                    <span class="font-bold text-slate-900 block">Offboard</span>
                                    <span class="text-slate-500 text-[11px]">{{ $kruOffboard }} orang ({{ $offboardPct }}%)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-[11px] text-slate-400 mt-4 pt-3 border-t border-slate-100">
                    Pembaruan otomatis dari modul data kru dan jadwal pergantian kapal
                </p>
            </div>

            <!-- Chart 2: Dokumen Mendekati Kedaluwarsa (<= 30 Hari) (Horizontal Bar Chart) -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Dokumen Perlu Tindak Lanjut</h3>
                    </div>

                    <div class="h-48 relative">
                        <canvas id="documentExpiryChart"></canvas>
                    </div>
                </div>
                <p class="text-[11px] text-slate-400 mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <span>MCU &bull; Buku Pelaut &bull; Sertifikat</span>
                    <span class="text-rose-500 font-semibold">Total {{ array_sum($docChartCounts) }} dokumen perlu tindak lanjut</span>
                </p>
            </div>
        </div>

        <!-- Ketersediaan & Kebutuhan Kru per Posisi dan Kapal -->
        <x-crew-availability-panel :availability="$crewAvailability" />

        <!-- Monitoring Kru Onboard per Kapal (Manifest Lintas Role) -->
        <x-onboard-manifest-panel :manifest="$onboardManifest" :selected-kapal="$selectedKapal" />

        <!-- Row 3: 3 Bottom Tables (3 Columns) -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <!-- Table 1: Daftar Dokumen Kru Perlu Tindak Lanjut -->
            <div
                class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 overflow-hidden">
                            <div
                                class="w-6 h-6 rounded-md bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h4 class="text-xs font-bold text-slate-900 truncate"
                                title="Daftar Dokumen Kru Perlu Tindak Lanjut">Daftar Dokumen Kru Perlu Tindak Lanjut</h4>
                        </div>
                        <a href="{{ route('staff-crewing.kru', ['dokumen' => 'perlu-tindak']) }}"
                            class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-left text-[11px] border-collapse">
                                <thead>
                                    <tr
                                        class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px]">
                                        <th class="py-2.5 px-3 text-center">Nomor</th>
                                        <th class="py-2.5 px-2">Nama Kru</th>
                                        <th class="py-2.5 px-2">Jenis</th>
                                        <th class="py-2.5 px-2">Tanggal Kedaluwarsa</th>
                                        <th class="py-2.5 px-2">Sisa</th>
                                        <th class="py-2.5 px-3 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium">
                                    <template x-for="(item, idx) in paginatedDokumen" :key="item.no + '-' + item.jenis">
                                        <tr class="hover:bg-slate-50/70 transition">
                                            <td class="py-2.5 px-3 text-center text-slate-400" x-text="(dokPage - 1) * perPage + idx + 1"></td>
                                            <td class="py-2.5 px-2 font-bold text-slate-900 whitespace-nowrap"
                                                x-text="item.nama"></td>
                                            <td class="py-2.5 px-2 text-slate-600 whitespace-nowrap" x-text="item.jenis">
                                            </td>
                                            <td class="py-2.5 px-2 text-slate-500 whitespace-nowrap" x-text="item.tgl"></td>
                                            <td class="py-2.5 px-2 font-bold whitespace-nowrap"
                                                :class="item.sisa.includes('-') ? 'text-rose-600' : 'text-slate-700'"
                                                x-text="item.sisa"></td>
                                            <td class="py-2.5 px-3 text-right whitespace-nowrap">
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border"
                                                    :class="item.badge" x-text="item.status"></span>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredDokumen.length === 0">
                                        <td colspan="6" class="py-6 text-center text-slate-400 font-medium">Tidak ada data
                                            dokumen</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Pagination Table 1 -->
                <div x-show="filteredDokumen.length > 0"
                    class="px-4 sm:px-5 py-3 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px]">
                    <span class="text-slate-500 font-medium"
                        x-text="((dokPage - 1) * perPage + 1) + '–' + Math.min(dokPage * perPage, filteredDokumen.length) + ' dari ' + filteredDokumen.length"></span>
                    <div class="inline-flex items-center gap-1" x-show="dokTotalPages > 1">
                        <button type="button" @click="if (dokPage > 1) dokPage--" :disabled="dokPage === 1"
                            class="w-7 h-7 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center font-bold cursor-pointer">&lsaquo;</button>
                        <template x-for="p in pageNumbers(dokTotalPages)" :key="'dok-p-' + p">
                            <button type="button" @click="dokPage = p"
                                class="min-w-7 h-7 px-2 rounded-lg border text-[11px] font-bold transition cursor-pointer"
                                :class="dokPage === p ? 'bg-[#0B1E36] text-white border-[#0B1E36]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                                x-text="p"></button>
                        </template>
                        <button type="button" @click="if (dokPage < dokTotalPages) dokPage++" :disabled="dokPage === dokTotalPages"
                            class="w-7 h-7 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center font-bold cursor-pointer">&rsaquo;</button>
                    </div>
                </div>
            </div>

            <!-- Table 2: Kru Mendekati Jadwal Offboard (<= 30 Hari) -->
            <div
                class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 overflow-hidden">
                            <div
                                class="w-6 h-6 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                </svg>
                            </div>
                            <h4 class="text-xs font-bold text-slate-900 truncate"
                                title="Kru Mendekati Jadwal Offboard (<= 30 Hari)">Kru Mendekati Jadwal Offboard (&le; 30
                                Hari)</h4>
                        </div>
                        <a href="{{ route('staff-crewing.roster') }}"
                            class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-left text-[11px] border-collapse">
                                <thead>
                                    <tr
                                        class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px]">
                                        <th class="py-2.5 px-3 text-center">Nomor</th>
                                        <th class="py-2.5 px-2">Nama Kru</th>
                                        <th class="py-2.5 px-2">Kapal</th>
                                        <th class="py-2.5 px-2">Posisi</th>
                                        <th class="py-2.5 px-2">Tanggal Rencana Offboard</th>
                                        <th class="py-2.5 px-3 text-right">Sisa</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium">
                                    <template x-for="(item, idx) in paginatedOffboard" :key="item.no + '-' + item.nama">
                                        <tr class="hover:bg-slate-50/70 transition">
                                            <td class="py-2.5 px-3 text-center text-slate-400" x-text="(offPage - 1) * perPage + idx + 1"></td>
                                            <td class="py-2.5 px-2 font-bold text-slate-900 whitespace-nowrap"
                                                x-text="item.nama"></td>
                                            <td class="py-2.5 px-2 text-slate-600 whitespace-nowrap" x-text="item.kapal">
                                            </td>
                                            <td class="py-2.5 px-2 text-slate-600 whitespace-nowrap" x-text="item.posisi">
                                            </td>
                                            <td class="py-2.5 px-2 text-slate-500 whitespace-nowrap" x-text="item.tgl"></td>
                                            <td class="py-2.5 px-3 text-right font-bold whitespace-nowrap"
                                                :class="item.sisa.includes('-') ? 'text-rose-600' : 'text-slate-700'"
                                                x-text="item.sisa"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredOffboard.length === 0">
                                        <td colspan="6" class="py-6 text-center text-slate-400 font-medium">Tidak ada data
                                            jadwal offboard</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Pagination Table 2 -->
                <div x-show="filteredOffboard.length > 0"
                    class="px-4 sm:px-5 py-3 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px]">
                    <span class="text-slate-500 font-medium"
                        x-text="((offPage - 1) * perPage + 1) + '–' + Math.min(offPage * perPage, filteredOffboard.length) + ' dari ' + filteredOffboard.length"></span>
                    <div class="inline-flex items-center gap-1" x-show="offTotalPages > 1">
                        <button type="button" @click="if (offPage > 1) offPage--" :disabled="offPage === 1"
                            class="w-7 h-7 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center font-bold cursor-pointer">&lsaquo;</button>
                        <template x-for="p in pageNumbers(offTotalPages)" :key="'off-p-' + p">
                            <button type="button" @click="offPage = p"
                                class="min-w-7 h-7 px-2 rounded-lg border text-[11px] font-bold transition cursor-pointer"
                                :class="offPage === p ? 'bg-[#0B1E36] text-white border-[#0B1E36]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                                x-text="p"></button>
                        </template>
                        <button type="button" @click="if (offPage < offTotalPages) offPage++" :disabled="offPage === offTotalPages"
                            class="w-7 h-7 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center font-bold cursor-pointer">&rsaquo;</button>
                    </div>
                </div>
            </div>

            <!-- Table 3: Pengajuan Plotting Kru -->
            <div
                class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 overflow-hidden">
                            <div
                                class="w-6 h-6 rounded-md bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h4 class="text-xs font-bold text-slate-900 truncate" title="Pengajuan Plotting Kru">Pengajuan
                                Plotting Kru</h4>
                        </div>
                        <a href="{{ route('staff-crewing.roster') }}"
                            class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-left text-[11px] border-collapse">
                                <thead>
                                    <tr
                                        class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px]">
                                        <th class="py-2.5 px-3 text-center">Nomor</th>
                                        <th class="py-2.5 px-2">Kru (Pengganti)</th>
                                        <th class="py-2.5 px-2">Posisi</th>
                                        <th class="py-2.5 px-2">Kapal Tujuan</th>
                                        <th class="py-2.5 px-2">Tanggal Onboard</th>
                                        <th class="py-2.5 px-3 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium">
                                    <template x-for="(item, idx) in paginatedPlotting" :key="item.no + '-' + item.nama">
                                        <tr class="hover:bg-slate-50/70 transition">
                                            <td class="py-2.5 px-3 text-center text-slate-400" x-text="(plotPage - 1) * perPage + idx + 1"></td>
                                            <td class="py-2.5 px-2 font-bold text-slate-900 whitespace-nowrap"
                                                x-text="item.nama"></td>
                                            <td class="py-2.5 px-2 text-slate-600 whitespace-nowrap" x-text="item.posisi">
                                            </td>
                                            <td class="py-2.5 px-2 text-slate-600 whitespace-nowrap" x-text="item.kapal">
                                            </td>
                                            <td class="py-2.5 px-2 text-slate-500 whitespace-nowrap" x-text="item.tgl"></td>
                                            <td class="py-2.5 px-3 text-right whitespace-nowrap">
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border"
                                                    :class="item.badge" x-text="item.status"></span>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredPlotting.length === 0">
                                        <td colspan="6" class="py-6 text-center text-slate-400 font-medium">Tidak ada data
                                            pengajuan plotting</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Pagination Table 3 -->
                <div x-show="filteredPlotting.length > 0"
                    class="px-4 sm:px-5 py-3 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px]">
                    <span class="text-slate-500 font-medium"
                        x-text="((plotPage - 1) * perPage + 1) + '–' + Math.min(plotPage * perPage, filteredPlotting.length) + ' dari ' + filteredPlotting.length"></span>
                    <div class="inline-flex items-center gap-1" x-show="plotTotalPages > 1">
                        <button type="button" @click="if (plotPage > 1) plotPage--" :disabled="plotPage === 1"
                            class="w-7 h-7 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center font-bold cursor-pointer">&lsaquo;</button>
                        <template x-for="p in pageNumbers(plotTotalPages)" :key="'plot-p-' + p">
                            <button type="button" @click="plotPage = p"
                                class="min-w-7 h-7 px-2 rounded-lg border text-[11px] font-bold transition cursor-pointer"
                                :class="plotPage === p ? 'bg-[#0B1E36] text-white border-[#0B1E36]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                                x-text="p"></button>
                        </template>
                        <button type="button" @click="if (plotPage < plotTotalPages) plotPage++" :disabled="plotPage === plotTotalPages"
                            class="w-7 h-7 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center font-bold cursor-pointer">&rsaquo;</button>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Chart.js Initialization Scripts (100% Live DB) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const donutTotal = {{ (int) $donutTotal }};
            const onboardCount = {{ (int) $kruOnboard }};
            const offboardCount = {{ (int) $kruOffboard }};
            const docCounts = @json($docChartCounts);

            // 1. Donut Chart: Komposisi Kru Berdasarkan Status
            const crewCtx = document.getElementById('crewCompositionChart');
            if (crewCtx) {
                new Chart(crewCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Onboard', 'Offboard'],
                        datasets: [{
                            data: donutTotal > 0 ? [onboardCount, offboardCount] : [0, 0],
                            backgroundColor: ['#0284c7', '#93c5fd'],
                            borderWidth: 3,
                            borderColor: '#ffffff',
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const val = context.parsed;
                                        const pct = donutTotal > 0 ? ((val / donutTotal) * 100).toFixed(1) : '0.0';
                                        return ' ' + context.label + ': ' + val + ' orang (' + pct + '%)';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 2. Horizontal Bar Chart: Dokumen Perlu Tindak Lanjut (3 Jenis: MCU, Buku Pelaut, Sertifikat)
            const docCtx = document.getElementById('documentExpiryChart');
            if (docCtx) {
                const maxDoc = Math.max(5, ...docCounts);
                new Chart(docCtx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: ['MCU', 'Buku Pelaut', 'Sertifikat'],
                        datasets: [{
                            axis: 'y',
                            label: 'Jumlah Dokumen',
                            data: docCounts,
                            fill: false,
                            backgroundColor: ['#0284c7', '#38bdf8', '#93c5fd'],
                            borderRadius: 6,
                            barThickness: 24
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                suggestedMax: maxDoc,
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    stepSize: 1,
                                    font: { size: 11, weight: 'bold' }
                                }
                            },
                            y: {
                                grid: { display: false },
                                ticks: {
                                    font: { size: 11, weight: 'bold' },
                                    color: '#1e293b'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection