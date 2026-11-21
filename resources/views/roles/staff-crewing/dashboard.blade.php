@extends('layouts.dashboard')

@section('title', 'Dashboard Staff Crewing | PT Andalan')
@section('page-title', 'Dashboard Staff Crewing')
@section('page-subtitle', 'Ringkasan data kru, kelengkapan dokumen, dan pengajuan plotting kru.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl" x-data="{
    periode: 'Nov 2026',
    filterKapal: 'semua',
    filterPosisi: 'semua',
    filterStatusKru: 'semua',

    // Table 1: Dokumen Kru Perlu Tindak Lanjut
    dokumenList: [
        { no: 1, nama: 'Andi Pratama', jenis: 'MCU', tgl: '20 Nov 2026', sisa: '8 hari', status: 'Segera Berakhir', badge: 'bg-amber-50 text-amber-700 border-amber-200' },
        { no: 2, nama: 'Budi Santoso', jenis: 'Buku Pelaut', tgl: '25 Nov 2026', sisa: '13 hari', status: 'Segera Berakhir', badge: 'bg-amber-50 text-amber-700 border-amber-200' },
        { no: 3, nama: 'Rizky Hidayat', jenis: 'COC', tgl: '28 Nov 2026', sisa: '16 hari', status: 'Segera Berakhir', badge: 'bg-amber-50 text-amber-700 border-amber-200' },
        { no: 4, nama: 'Dedi Kurniawan', jenis: 'MCU', tgl: '15 Nov 2026', sisa: '3 hari', status: 'Hampir Kedaluwarsa', badge: 'bg-orange-50 text-orange-700 border-orange-200' },
        { no: 5, nama: 'Eko Prasetyo', jenis: 'Buku Pelaut', tgl: '10 Nov 2026', sisa: '-2 hari', status: 'Kedaluwarsa', badge: 'bg-rose-50 text-rose-700 border-rose-200' }
    ],

    // Table 2: Kru Mendekati Jadwal Offboard
    offboardList: [
        { no: 1, nama: 'Agus Wijaya', kapal: 'MV Baruna Jaya', posisi: 'Mualim II', tgl: '20 Nov 2026', sisa: '8 hari' },
        { no: 2, nama: 'Dedi Kurniawan', kapal: 'MV Samudra Raya', posisi: 'Oiler', tgl: '25 Nov 2026', sisa: '13 hari' },
        { no: 3, nama: 'Yanto Suroso', kapal: 'MV Laut Sejahtera', posisi: 'Masinis III', tgl: '30 Nov 2026', sisa: '18 hari' },
        { no: 4, Rudi Hartono: 'MV Baruna Jaya', nama: 'Rudi Hartono', kapal: 'MV Baruna Jaya', posisi: 'Juru Mudi', tgl: '02 Des 2026', sisa: '20 hari' },
        { no: 5, nama: 'Fajar Maulana', kapal: 'MV Samudra Raya', posisi: 'Oiler', tgl: '05 Des 2026', sisa: '23 hari' }
    ],

    // Table 3: Pengajuan Plotting Kru
    plottingList: [
        { no: 1, nama: 'Agus Wijaya', posisi: 'Mualim II', kapal: 'MV Baruna Jaya', tgl: '20 Nov 2026', status: 'Menunggu Persetujuan', badge: 'bg-amber-50 text-amber-700 border-amber-200' },
        { no: 2, nama: 'Dedi Kurniawan', posisi: 'Oiler', kapal: 'MV Samudra Raya', tgl: '25 Nov 2026', status: 'Menunggu Persetujuan', badge: 'bg-amber-50 text-amber-700 border-amber-200' },
        { no: 3, nama: 'Yanto Suroso', posisi: 'Masinis III', kapal: 'MV Laut Sejahtera', tgl: '30 Nov 2026', status: 'Disetujui', badge: 'bg-emerald-50 text-emerald-700 border-emerald-200' },
        { no: 4, nama: 'Rudi Hartono', posisi: 'Juru Mudi', kapal: 'MV Baruna Jaya', tgl: '02 Des 2026', status: 'Perlu Revisi', badge: 'bg-purple-50 text-purple-700 border-purple-200' }
    ],

    get filteredOffboard() {
        return this.offboardList.filter(item => {
            const matchKapal = (this.filterKapal === 'semua') || (item.kapal === this.filterKapal);
            const matchPosisi = (this.filterPosisi === 'semua') || (item.posisi === this.filterPosisi);
            return matchKapal && matchPosisi;
        });
    },

    get filteredPlotting() {
        return this.plottingList.filter(item => {
            const matchKapal = (this.filterKapal === 'semua') || (item.kapal === this.filterKapal);
            const matchPosisi = (this.filterPosisi === 'semua') || (item.posisi === this.filterPosisi);
            return matchKapal && matchPosisi;
        });
    }
}">

    <!-- Filter Bar (Di Bawah Header) -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-4 sm:p-5 rounded-xl border border-slate-200/80 shadow-2xs">
        <div class="flex items-center gap-2 text-slate-700">
            <span class="w-2 h-2 rounded-full bg-sky-500"></span>
            <span class="text-xs font-bold text-slate-900">Filter Analitik Dashboard:</span>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Filter Periode -->
            <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 shadow-2xs">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-[11px] font-semibold text-slate-500">Periode:</span>
                <select x-model="periode" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer">
                    <option value="Nov 2026" selected>Nov 2026</option>
                    <option value="Okt 2026">Okt 2026</option>
                    <option value="Sep 2026">Sep 2026</option>
                </select>
            </div>

            <!-- Filter Kapal -->
            <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 shadow-2xs">
                <span class="text-[11px] font-semibold text-slate-500">Kapal:</span>
                <select x-model="filterKapal" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer">
                    <option value="semua" selected>Semua Kapal</option>
                    <option value="MV Baruna Jaya">MV Baruna Jaya</option>
                    <option value="MV Samudra Raya">MV Samudra Raya</option>
                    <option value="MV Laut Sejahtera">MV Laut Sejahtera</option>
                </select>
            </div>

            <!-- Filter Posisi -->
            <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 shadow-2xs">
                <span class="text-[11px] font-semibold text-slate-500">Posisi:</span>
                <select x-model="filterPosisi" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer">
                    <option value="semua" selected>Semua Posisi</option>
                    <option value="Mualim II">Mualim II</option>
                    <option value="Masinis III">Masinis III</option>
                    <option value="Oiler">Oiler</option>
                    <option value="Juru Mudi">Juru Mudi</option>
                </select>
            </div>

            <!-- Filter Status Kru -->
            <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 shadow-2xs">
                <span class="text-[11px] font-semibold text-slate-500">Status Kru:</span>
                <select x-model="filterStatusKru" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer">
                    <option value="semua" selected>Semua Status</option>
                    <option value="Onboard">Onboard</option>
                    <option value="Offboard">Offboard / Cuti</option>
                </select>
            </div>
        </div>
    </div>

    <!-- 5 Top KPI Metric Cards (Sesuai Desain Mockup) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Card 1: Total Kru (Cyan / Sky Accent) -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 border-l-4 border-l-sky-500 shadow-2xs hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">
                    &uarr; +4%
                </span>
            </div>
            <div class="mt-3">
                <span class="text-xs font-semibold text-slate-500 block">Total Kru</span>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-3xl font-extrabold text-slate-900 tracking-tight">128</span>
                    <span class="text-xs text-slate-400 font-medium">orang</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Kru Onboard (Green / Emerald Accent) -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 border-l-4 border-l-emerald-500 shadow-2xs hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </div>
                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">
                    &uarr; +3%
                </span>
            </div>
            <div class="mt-3">
                <span class="text-xs font-semibold text-slate-500 block">Kru Onboard</span>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-3xl font-extrabold text-slate-900 tracking-tight">92</span>
                    <span class="text-xs text-slate-400 font-medium">orang</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Kru Offboard / Cuti (Purple Accent) -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 border-l-4 border-l-purple-500 shadow-2xs hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-4-4m4 4l4-4m-4-12a3 3 0 100-6 3 3 0 000 6zM4 14h16" />
                    </svg>
                </div>
                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600">
                    &uarr; +9%
                </span>
            </div>
            <div class="mt-3">
                <span class="text-xs font-semibold text-slate-500 block">Kru Offboard / Cuti</span>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-3xl font-extrabold text-slate-900 tracking-tight">36</span>
                    <span class="text-xs text-slate-400 font-medium">orang</span>
                </div>
            </div>
        </div>

        <!-- Card 4: Kru Mendekati Offboard <= 30 Hari (Yellow / Amber Accent) -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 border-l-4 border-l-amber-400 shadow-2xs hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xs font-semibold text-slate-500 block truncate" title="Kru Mendekati Offboard (≤ 30 Hari)">Kru Mendekati Offboard (&le; 30 Hari)</span>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-3xl font-extrabold text-slate-900 tracking-tight">5</span>
                    <span class="text-xs text-slate-400 font-medium">orang</span>
                </div>
            </div>
        </div>

        <!-- Card 5: Pengajuan Plotting Menunggu Persetujuan (Orange Accent) -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 border-l-4 border-l-orange-500 shadow-2xs hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xs font-semibold text-slate-500 block truncate" title="Pengajuan Plotting Menunggu Persetujuan">Plotting Tunggu Approval</span>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-3xl font-extrabold text-slate-900 tracking-tight">6</span>
                    <span class="text-xs text-slate-400 font-medium">pengajuan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Charts Section (2 Columns) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Chart 1: Komposisi Kru Berdasarkan Status (Donut Chart) -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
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
                            <span class="text-3xl font-extrabold text-slate-900 leading-none my-0.5">128</span>
                            <span class="text-xs text-slate-500 font-medium">orang</span>
                        </div>
                    </div>

                    <!-- Custom Donut Legends (Matching Mockup) -->
                    <div class="space-y-3.5 text-xs">
                        <div class="flex items-center gap-3">
                            <span class="w-3.5 h-3.5 rounded-sm bg-[#0284c7] shrink-0"></span>
                            <div>
                                <span class="font-bold text-slate-900 block">Onboard</span>
                                <span class="text-slate-500 text-[11px]">92 orang (71,9%)</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-3.5 h-3.5 rounded-sm bg-[#93c5fd] shrink-0"></span>
                            <div>
                                <span class="font-bold text-slate-900 block">Offboard / Cuti</span>
                                <span class="text-slate-500 text-[11px]">36 orang (28,1%)</span>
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
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Dokumen Mendekati Kedaluwarsa (&le; 30 Hari)</h3>
                </div>

                <div class="h-48 relative">
                    <canvas id="documentExpiryChart"></canvas>
                </div>
            </div>
            <p class="text-[11px] text-slate-400 mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                <span>Skala 0 - 5 &bull; Jumlah Dokumen</span>
                <span class="text-rose-500 font-semibold">Total 10 dokumen kritis</span>
            </p>
        </div>
    </div>

    <!-- Row 3: 3 Bottom Tables (3 Columns) -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
        <!-- Table 1: Daftar Dokumen Kru Perlu Tindak Lanjut -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 overflow-hidden">
                        <div class="w-6 h-6 rounded-md bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h4 class="text-xs font-bold text-slate-900 truncate" title="Daftar Dokumen Kru Perlu Tindak Lanjut">Daftar Dokumen Kru Perlu Tindak Lanjut</h4>
                    </div>
                    <a href="{{ route('staff-crewing.dokumen') }}" class="text-[11px] font-bold text-sky-600 hover:text-sky-800 hover:underline shrink-0">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[11px] border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 font-bold uppercase text-[9px]">
                                <th class="py-2.5 px-3 text-center">No.</th>
                                <th class="py-2.5 px-2">Nama Kru</th>
                                <th class="py-2.5 px-2">Jenis</th>
                                <th class="py-2.5 px-2">Tgl Kedaluwarsa</th>
                                <th class="py-2.5 px-2">Sisa</th>
                                <th class="py-2.5 px-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <template x-for="item in dokumenList" :key="item.no">
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-2.5 px-3 text-center text-slate-400" x-text="item.no"></td>
                                    <td class="py-2.5 px-2 font-bold text-slate-900 whitespace-nowrap" x-text="item.nama"></td>
                                    <td class="py-2.5 px-2 text-slate-600 whitespace-nowrap" x-text="item.jenis"></td>
                                    <td class="py-2.5 px-2 text-slate-500 whitespace-nowrap" x-text="item.tgl"></td>
                                    <td class="py-2.5 px-2 font-bold" :class="item.sisa.includes('-') ? 'text-rose-600' : 'text-slate-700'" x-text="item.sisa"></td>
                                    <td class="py-2.5 px-3 text-right whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border" :class="item.badge" x-text="item.status"></span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Table 2: Kru Mendekati Jadwal Offboard (<= 30 Hari) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 overflow-hidden">
                        <div class="w-6 h-6 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                        </div>
                        <h4 class="text-xs font-bold text-slate-900 truncate" title="Kru Mendekati Jadwal Offboard (≤ 30 Hari)">Kru Mendekati Jadwal Offboard (&le; 30 Hari)</h4>
                    </div>
                    <a href="{{ route('staff-crewing.roster') }}" class="text-[11px] font-bold text-sky-600 hover:text-sky-800 hover:underline shrink-0">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[11px] border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 font-bold uppercase text-[9px]">
                                <th class="py-2.5 px-3 text-center">No.</th>
                                <th class="py-2.5 px-2">Nama Kru</th>
                                <th class="py-2.5 px-2">Kapal</th>
                                <th class="py-2.5 px-2">Posisi</th>
                                <th class="py-2.5 px-2">Rencana Offboard</th>
                                <th class="py-2.5 px-3 text-right">Sisa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <template x-for="item in filteredOffboard" :key="item.no">
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-2.5 px-3 text-center text-slate-400" x-text="item.no"></td>
                                    <td class="py-2.5 px-2 font-bold text-slate-900 whitespace-nowrap" x-text="item.nama"></td>
                                    <td class="py-2.5 px-2 text-slate-600 whitespace-nowrap" x-text="item.kapal"></td>
                                    <td class="py-2.5 px-2 text-slate-600 whitespace-nowrap" x-text="item.posisi"></td>
                                    <td class="py-2.5 px-2 text-slate-500 whitespace-nowrap" x-text="item.tgl"></td>
                                    <td class="py-2.5 px-3 text-right font-bold text-slate-700 whitespace-nowrap" x-text="item.sisa"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Table 3: Pengajuan Plotting Kru -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 overflow-hidden">
                        <div class="w-6 h-6 rounded-md bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h4 class="text-xs font-bold text-slate-900 truncate" title="Pengajuan Plotting Kru">Pengajuan Plotting Kru</h4>
                    </div>
                    <a href="{{ route('staff-crewing.roster') }}" class="text-[11px] font-bold text-sky-600 hover:text-sky-800 hover:underline shrink-0">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[11px] border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 font-bold uppercase text-[9px]">
                                <th class="py-2.5 px-3 text-center">No.</th>
                                <th class="py-2.5 px-2">Kru (Pengganti)</th>
                                <th class="py-2.5 px-2">Posisi</th>
                                <th class="py-2.5 px-2">Kapal Tujuan</th>
                                <th class="py-2.5 px-2">Tgl Onboard</th>
                                <th class="py-2.5 px-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <template x-for="item in filteredPlotting" :key="item.no">
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-2.5 px-3 text-center text-slate-400" x-text="item.no"></td>
                                    <td class="py-2.5 px-2 font-bold text-slate-900 whitespace-nowrap" x-text="item.nama"></td>
                                    <td class="py-2.5 px-2 text-slate-600 whitespace-nowrap" x-text="item.posisi"></td>
                                    <td class="py-2.5 px-2 text-slate-600 whitespace-nowrap" x-text="item.kapal"></td>
                                    <td class="py-2.5 px-2 text-slate-500 whitespace-nowrap" x-text="item.tgl"></td>
                                    <td class="py-2.5 px-3 text-right whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border" :class="item.badge" x-text="item.status"></span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</main>

<!-- Chart.js Initialization Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Donut Chart: Komposisi Kru Berdasarkan Status
    const crewCtx = document.getElementById('crewCompositionChart');
    if (crewCtx) {
        new Chart(crewCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Onboard', 'Offboard / Cuti'],
                datasets: [{
                    data: [92, 36],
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
                            label: function(context) {
                                const total = 128;
                                const val = context.parsed;
                                const pct = ((val / total) * 100).toFixed(1);
                                return ' ' + context.label + ': ' + val + ' orang (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Horizontal Bar Chart: Dokumen Mendekati Kedaluwarsa
    const docCtx = document.getElementById('documentExpiryChart');
    if (docCtx) {
        new Chart(docCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['MCU', 'Buku Pelaut', 'COC'],
                datasets: [{
                    axis: 'y',
                    label: 'Jumlah Dokumen',
                    data: [5, 3, 2],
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
                        max: 5,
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
