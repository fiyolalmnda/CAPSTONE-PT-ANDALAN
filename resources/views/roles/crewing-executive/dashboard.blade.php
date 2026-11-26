@extends('layouts.dashboard')

@section('title', 'Dashboard Crewing Executive | PT Andalan')
@section('page-title', 'Dashboard Crewing Executive')
@section('page-subtitle', 'Ringkasan proses pemanggilan, penempatan, rotasi kru, crew change, dan administrasi mutasi.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        periode: 'November 2026',
        filterKapal: 'semua',
        filterPosisi: 'semua',
        filterStatus: 'semua',
        toastMessage: '',
        showToast: false,

        notify(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => this.showToast = false, 3500);
        },

        resetFilter() {
            this.periode = 'November 2026';
            this.filterKapal = 'semua';
            this.filterPosisi = 'semua';
            this.filterStatus = 'semua';
            this.notify('Filter dashboard berhasil direset.');
        }
    }">

        <!-- Notification Toast -->
        <div x-cloak x-show="showToast" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>

        <!-- Top Filter Bar (Periode, Kapal, Posisi, Status Proses) -->
        <div
            class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#0B1E36]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter Analitik:
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Filter Periode -->
                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    <span class="text-slate-500 font-medium">Periode:</span>
                    <select x-model="periode"
                        class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="November 2026">November 2026</option>
                        <option value="Oktober 2026">Oktober 2026</option>
                        <option value="September 2026">September 2026</option>
                    </select>
                </div>

                <!-- Filter Kapal -->
                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Kapal:</span>
                    <select x-model="filterKapal"
                        class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua">Semua Kapal</option>
                        <option value="MV Baruna Jaya">MV Baruna Jaya (Kapal A)</option>
                        <option value="MV Samudra Raya">MV Samudra Raya (Kapal B)</option>
                        <option value="MV Laut Sejahtera">MV Laut Sejahtera (Kapal C)</option>
                    </select>
                </div>

                <!-- Filter Posisi -->
                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Posisi:</span>
                    <select x-model="filterPosisi"
                        class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua">Semua Posisi</option>
                        <option value="Mualim II">Mualim II (2nd Officer)</option>
                        <option value="Oiler">Oiler</option>
                        <option value="Masinis III">Masinis III (3rd Engineer)</option>
                        <option value="Cadet Deck">Cadet Deck</option>
                        <option value="Able Seaman">Able Seaman</option>
                    </select>
                </div>

                <!-- Filter Status Proses -->
                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Status Proses:</span>
                    <select x-model="filterStatus"
                        class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua">Semua Status</option>
                        <option value="Terjadwal">Terjadwal</option>
                        <option value="Dalam Proses">Dalam Proses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>

                <!-- Reset Filter -->
                <button @click="resetFilter()"
                    class="px-3 py-1.5 text-xs text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl font-semibold transition"
                    title="Reset filter">
                    Reset
                </button>
            </div>
        </div>

        <!-- 5 KPI Summary Cards (Clean White Cards, No Dots) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Card 1: Kru Belum Dihubungi -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <span
                        class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                        &uarr; +2
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Kru Belum Dihubungi</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        8 <span class="text-xs font-normal text-slate-900">orang</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Penempatan Terjadwal -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div
                        class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4M3 19c2 0 3-1 4.5-1s2.5 1 4.5 1 3-1 4.5-1 2.5 1 4.5 1" />
                        </svg>
                    </div>
                    <span
                        class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                        &uarr; +25%
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Penempatan Terjadwal</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        12 <span class="text-xs font-normal text-slate-900">penempatan</span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Rotasi Kru Terencana -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div
                        class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 border border-purple-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <span
                        class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                        &uarr; +20%
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Rotasi Kru Terencana</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        6 <span class="text-xs font-normal text-slate-900">kru</span>
                    </div>
                </div>
            </div>

            <!-- Card 4: Crew Change Dalam Proses -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div
                        class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <span
                        class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                        &minus; 0%
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Crew Change Dalam Proses</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        5 <span class="text-xs font-normal text-slate-900">kegiatan</span>
                    </div>
                </div>
            </div>

            <!-- Card 5: Surat Mutasi Diproses -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div
                        class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center shrink-0 border border-cyan-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span
                        class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                        &darr; -20%
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Surat Mutasi Diproses</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        4 <span class="text-xs font-normal text-slate-900">dokumen</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row: Status Pemanggilan Kru (Left) & Rencana vs Realisasi (Right) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Chart 1: Status Pemanggilan Kru (Donut Chart) -->
            <div
                class="lg:col-span-5 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Status Pemanggilan Kru
                    </h3>
                    <span class="text-[10px] text-slate-400 font-semibold">Total Target: 30 Kru</span>
                </div>

                <!-- Donut + Legend Flex -->
                <div class="flex flex-col sm:flex-row items-center justify-around gap-6 py-4">
                    <!-- SVG Interactive Donut -->
                    <div class="relative w-44 h-44 shrink-0 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <!-- Background Circle -->
                            <path class="text-slate-100" stroke-width="4.2" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <!-- Segment 1: Belum Dihubungi (26.7%) - Blue -->
                            <path class="text-blue-600 transition-all duration-500 hover:opacity-80" stroke-width="4.2"
                                stroke-dasharray="26.7, 100" stroke-dashoffset="0" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <!-- Segment 2: Menunggu Konfirmasi (16.7%) - Sky -->
                            <path class="text-sky-400 transition-all duration-500 hover:opacity-80" stroke-width="4.2"
                                stroke-dasharray="16.7, 100" stroke-dashoffset="-26.7" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <!-- Segment 3: Bersedia (40.0%) - Emerald -->
                            <path class="text-emerald-500 transition-all duration-500 hover:opacity-80" stroke-width="4.2"
                                stroke-dasharray="40.0, 100" stroke-dashoffset="-43.4" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <!-- Segment 4: Tidak Bersedia (10.0%) - Amber -->
                            <path class="text-amber-500 transition-all duration-500 hover:opacity-80" stroke-width="4.2"
                                stroke-dasharray="10.0, 100" stroke-dashoffset="-83.4" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <!-- Segment 5: Tidak Dapat Dihubungi (6.6%) - Slate -->
                            <path class="text-slate-400 transition-all duration-500 hover:opacity-80" stroke-width="4.2"
                                stroke-dasharray="6.6, 100" stroke-dashoffset="-93.4" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <!-- Center Metric Text -->
                        <div
                            class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total</span>
                            <span class="text-2xl font-black text-slate-900 leading-none my-0.5">30</span>
                            <span class="text-[10px] text-slate-500 font-medium">orang</span>
                        </div>
                    </div>

                    <!-- Legend Breakdown -->
                    <div class="space-y-2 text-xs flex-1">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                <span class="text-slate-600 font-medium">Belum Dihubungi</span>
                            </div>
                            <span class="font-bold text-slate-800">8 orang (26,7%)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span>
                                <span class="text-slate-600 font-medium">Menunggu Konfirmasi</span>
                            </div>
                            <span class="font-bold text-slate-800">5 orang (16,7%)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                <span class="text-slate-600 font-medium">Bersedia</span>
                            </div>
                            <span class="font-bold text-slate-800">12 orang (40,0%)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                <span class="text-slate-600 font-medium">Tidak Bersedia</span>
                            </div>
                            <span class="font-bold text-slate-800">3 orang (10,0%)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                                <span class="text-slate-600 font-medium">Tidak Dapat Dihubungi</span>
                            </div>
                            <span class="font-bold text-slate-800">2 orang (6,6%)</span>
                        </div>
                    </div>
                </div>

                <!-- Bottom CTA Link -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">Data realtime sinkron dengan modul WhatsApp</span>
                    <a href="{{ route('crewing-executive.calling-kru') }}"
                        class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                        Buka Pemanggilan Kru
                    </a>
                </div>
            </div>

            <!-- Chart 2: Rencana vs Realisasi Penempatan per Kapal (Bar Chart) -->
            <div
                class="lg:col-span-7 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Rencana vs Realisasi Penempatan per Kapal
                    </h3>
                    <div class="flex items-center gap-4 text-[11px] font-semibold">
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-xs bg-[#0E2744]"></span>
                            <span class="text-slate-700">Rencana Penempatan</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-xs bg-sky-400"></span>
                            <span class="text-slate-700">Realisasi Penempatan</span>
                        </div>
                    </div>
                </div>

                <!-- Bar Chart Display -->
                <div class="py-4">
                    <div class="flex items-end justify-between gap-6 h-48 px-4 border-b border-slate-200 relative">
                        <!-- Y-Axis Guideline Numbers -->
                        <div
                            class="absolute -left-1 top-0 bottom-0 flex flex-col justify-between text-[10px] text-slate-400 select-none">
                            <span>8</span>
                            <span>6</span>
                            <span>4</span>
                            <span>2</span>
                            <span>0</span>
                        </div>

                        <!-- Ship A: MV Baruna Jaya (Rencana 6, Realisasi 5) -->
                        <div class="flex-1 flex flex-col items-center h-full justify-end group">
                            <div class="flex items-end gap-2.5 h-full">
                                <!-- Bar Rencana: 6/8 = 75% -->
                                <div class="w-9 sm:w-11 bg-[#0E2744] hover:bg-[#0B1E36] rounded-t-lg transition-all duration-300 flex items-start justify-center pt-1.5 shadow-sm cursor-pointer relative"
                                    style="height: 75%;">
                                    <span class="text-[10px] font-bold text-white">6</span>
                                </div>
                                <!-- Bar Realisasi: 5/8 = 62.5% -->
                                <div class="w-9 sm:w-11 bg-sky-400 hover:bg-sky-500 rounded-t-lg transition-all duration-300 flex items-start justify-center pt-1.5 shadow-sm cursor-pointer relative"
                                    style="height: 62.5%;">
                                    <span class="text-[10px] font-bold text-slate-900">5</span>
                                </div>
                            </div>
                        </div>

                        <!-- Ship B: MV Samudra Raya (Rencana 4, Realisasi 4) -->
                        <div class="flex-1 flex flex-col items-center h-full justify-end group">
                            <div class="flex items-end gap-2.5 h-full">
                                <!-- Bar Rencana: 4/8 = 50% -->
                                <div class="w-9 sm:w-11 bg-[#0E2744] hover:bg-[#0B1E36] rounded-t-lg transition-all duration-300 flex items-start justify-center pt-1.5 shadow-sm cursor-pointer relative"
                                    style="height: 50%;">
                                    <span class="text-[10px] font-bold text-white">4</span>
                                </div>
                                <!-- Bar Realisasi: 4/8 = 50% -->
                                <div class="w-9 sm:w-11 bg-sky-400 hover:bg-sky-500 rounded-t-lg transition-all duration-300 flex items-start justify-center pt-1.5 shadow-sm cursor-pointer relative"
                                    style="height: 50%;">
                                    <span class="text-[10px] font-bold text-slate-900">4</span>
                                </div>
                            </div>
                        </div>

                        <!-- Ship C: MV Laut Sejahtera (Rencana 5, Realisasi 3) -->
                        <div class="flex-1 flex flex-col items-center h-full justify-end group">
                            <div class="flex items-end gap-2.5 h-full">
                                <!-- Bar Rencana: 5/8 = 62.5% -->
                                <div class="w-9 sm:w-11 bg-[#0E2744] hover:bg-[#0B1E36] rounded-t-lg transition-all duration-300 flex items-start justify-center pt-1.5 shadow-sm cursor-pointer relative"
                                    style="height: 62.5%;">
                                    <span class="text-[10px] font-bold text-white">5</span>
                                </div>
                                <!-- Bar Realisasi: 3/8 = 37.5% -->
                                <div class="w-9 sm:w-11 bg-sky-400 hover:bg-sky-500 rounded-t-lg transition-all duration-300 flex items-start justify-center pt-1.5 shadow-sm cursor-pointer relative"
                                    style="height: 37.5%;">
                                    <span class="text-[10px] font-bold text-slate-900">3</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ship X-Axis Labels -->
                    <div class="flex items-center justify-between text-center pt-2 px-4 text-xs font-bold text-slate-800">
                        <div class="flex-1">
                            <div>Kapal A</div>
                            <div class="text-[10px] text-slate-400 font-normal">MV Baruna Jaya</div>
                        </div>
                        <div class="flex-1">
                            <div>Kapal B</div>
                            <div class="text-[10px] text-slate-400 font-normal">MV Samudra Raya</div>
                        </div>
                        <div class="flex-1">
                            <div>Kapal C</div>
                            <div class="text-[10px] text-slate-400 font-normal">MV Laut Sejahtera</div>
                        </div>
                    </div>
                </div>

                <!-- Bottom KPI Insight -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500 text-[11px]">Realisasi keseluruhan: <strong>12 / 15 Kru
                            (80.0%)</strong></span>
                    <a href="{{ route('crewing-executive.plotting-kru') }}"
                        class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                        Lihat Plotting Armada
                    </a>
                </div>
            </div>
        </div>

        <!-- Tables Section: 4 Tables in a 2x2 Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Table 1: Daftar Pemanggilan Kru -->
            <div
                class="bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            Daftar Pemanggilan Kru
                        </h3>
                        <a href="{{ route('crewing-executive.calling-kru') }}"
                            class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr
                                        class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                        <th class="py-2.5 px-4 w-10">NO</th>
                                        <th class="py-2.5 px-3">NAMA KRU</th>
                                        <th class="py-2.5 px-3">POSISI</th>
                                        <th class="py-2.5 px-3">KAPAL TUJUAN</th>
                                        <th class="py-2.5 px-4 text-right">STATUS PEMANGGILAN</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-4 text-slate-400">1</td>
                                        <td class="py-2.5 px-3 font-bold text-slate-900">Andi Pratama</td>
                                        <td class="py-2.5 px-3 text-slate-600">Mualim II</td>
                                        <td class="py-2.5 px-3 text-slate-700">MV Baruna Jaya (Kapal A)</td>
                                        <td class="py-2.5 px-4 text-right font-semibold text-slate-700">Belum Dihubungi</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-4 text-slate-400">2</td>
                                        <td class="py-2.5 px-3 font-bold text-slate-900">Budi Santoso</td>
                                        <td class="py-2.5 px-3 text-slate-600">Oiler</td>
                                        <td class="py-2.5 px-3 text-slate-700">MV Samudra Raya (Kapal B)</td>
                                        <td class="py-2.5 px-4 text-right font-semibold text-slate-700">Menunggu Konfirmasi</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-4 text-slate-400">3</td>
                                        <td class="py-2.5 px-3 font-bold text-slate-900">Rizky Hidayat</td>
                                        <td class="py-2.5 px-3 text-slate-600">Masinis III</td>
                                        <td class="py-2.5 px-3 text-slate-700">MV Laut Sejahtera (Kapal C)</td>
                                        <td class="py-2.5 px-4 text-right font-semibold text-slate-700">Bersedia</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table 2: Rencana Rotasi Kru -->
            <div
                class="bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Rencana Rotasi Kru
                        </h3>
                        <a href="{{ route('crewing-executive.plotting-kru') }}"
                            class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr
                                        class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                        <th class="py-2.5 px-3 w-8">NO</th>
                                        <th class="py-2.5 px-3">NAMA KRU</th>
                                        <th class="py-2.5 px-3">KAPAL SAAT INI</th>
                                        <th class="py-2.5 px-3">RENCANA KAPAL TUJUAN</th>
                                        <th class="py-2.5 px-2.5">TANGGAL OFFBOARD</th>
                                        <th class="py-2.5 px-2.5">TANGGAL RENCANA ONBOARD</th>
                                        <th class="py-2.5 px-3 text-right">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-3 text-slate-400">1</td>
                                        <td class="py-2.5 px-3 font-bold text-slate-900">Agus Wijaya</td>
                                        <td class="py-2.5 px-3 text-slate-700">MV Baruna Jaya</td>
                                        <td class="py-2.5 px-3 text-slate-800 font-semibold">MV Samudra Raya</td>
                                        <td class="py-2.5 px-2.5 text-slate-500">10 November 2026</td>
                                        <td class="py-2.5 px-2.5 font-bold text-slate-800">25 November 2026</td>
                                        <td class="py-2.5 px-3 text-right font-semibold text-slate-700">Terjadwal</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-3 text-slate-400">2</td>
                                        <td class="py-2.5 px-3 font-bold text-slate-900">Dedi Kurniawan</td>
                                        <td class="py-2.5 px-3 text-slate-700">MV Samudra Raya</td>
                                        <td class="py-2.5 px-3 text-slate-800 font-semibold">MV Laut Sejahtera</td>
                                        <td class="py-2.5 px-2.5 text-slate-500">15 November 2026</td>
                                        <td class="py-2.5 px-2.5 font-bold text-slate-800">01 Desember 2026</td>
                                        <td class="py-2.5 px-3 text-right font-semibold text-slate-700">Menunggu Konfirmasi</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-3 text-slate-400">3</td>
                                        <td class="py-2.5 px-3 font-bold text-slate-900">Yanto Suroso</td>
                                        <td class="py-2.5 px-3 text-slate-700">MV Laut Sejahtera</td>
                                        <td class="py-2.5 px-3 text-slate-800 font-semibold">MV Baruna Jaya</td>
                                        <td class="py-2.5 px-2.5 text-slate-500">20 November 2026</td>
                                        <td class="py-2.5 px-2.5 font-bold text-slate-800">10 Desember 2026</td>
                                        <td class="py-2.5 px-3 text-right font-semibold text-slate-700">Dalam Perencanaan</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table 3: Jadwal Crew Change & Penempatan -->
            <div
                class="bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            Jadwal Crew Change & Penempatan
                        </h3>
                        <a href="{{ route('crewing-executive.plotting-kru') }}"
                            class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr
                                        class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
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
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-3 text-slate-400">1</td>
                                        <td class="py-2.5 px-3 font-semibold text-slate-800">20 November 2026</td>
                                        <td class="py-2.5 px-3 text-slate-900 font-medium">MV Baruna Jaya</td>
                                        <td class="py-2.5 px-3 text-slate-600">Mualim II</td>
                                        <td class="py-2.5 px-3 text-slate-700 font-medium">Agus Wijaya</td>
                                        <td class="py-2.5 px-3 text-slate-900 font-bold">Budi Santoso</td>
                                        <td class="py-2.5 px-3 text-right font-semibold text-slate-700">Terjadwal</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-3 text-slate-400">2</td>
                                        <td class="py-2.5 px-3 font-semibold text-slate-800">25 November 2026</td>
                                        <td class="py-2.5 px-3 text-slate-900 font-medium">MV Samudra Raya</td>
                                        <td class="py-2.5 px-3 text-slate-600">Oiler</td>
                                        <td class="py-2.5 px-3 text-slate-700 font-medium">Dedi Kurniawan</td>
                                        <td class="py-2.5 px-3 text-slate-400">-</td>
                                        <td class="py-2.5 px-3 text-right font-semibold text-slate-700">Menunggu Konfirmasi</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-3 text-slate-400">3</td>
                                        <td class="py-2.5 px-3 font-semibold text-slate-800">30 November 2026</td>
                                        <td class="py-2.5 px-3 text-slate-900 font-medium">MV Laut Sejahtera</td>
                                        <td class="py-2.5 px-3 text-slate-600">Masinis III</td>
                                        <td class="py-2.5 px-3 text-slate-700 font-medium">Rudi Hartono</td>
                                        <td class="py-2.5 px-3 text-slate-900 font-bold">Eko Prasetyo</td>
                                        <td class="py-2.5 px-3 text-right font-semibold text-slate-700">Dalam Proses</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table 4: Monitoring Surat Mutasi -->
            <div
                class="bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Monitoring Surat Mutasi
                        </h3>
                        <a href="{{ route('crewing-executive.riwayat-mutasi') }}"
                            class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr
                                        class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                        <th class="py-2.5 px-4">NOMOR SURAT</th>
                                        <th class="py-2.5 px-3">NAMA KRU</th>
                                        <th class="py-2.5 px-3">JENIS MUTASI</th>
                                        <th class="py-2.5 px-3">TANGGAL MUTASI</th>
                                        <th class="py-2.5 px-4 text-right">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-4 font-mono font-bold text-[#0B1E36]">042/SPM (SM-001)</td>
                                        <td class="py-2.5 px-3 font-bold text-slate-900">Andi Pratama</td>
                                        <td class="py-2.5 px-3 text-slate-700">Onboard</td>
                                        <td class="py-2.5 px-3 text-slate-500">20 November 2026</td>
                                        <td class="py-2.5 px-4 text-right font-semibold text-slate-700">Dalam Proses</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-4 font-mono font-bold text-[#0B1E36]">041/SPM (SM-002)</td>
                                        <td class="py-2.5 px-3 font-bold text-slate-900">Budi Santoso</td>
                                        <td class="py-2.5 px-3 text-slate-700">Mutasi Kapal (Rotasi)</td>
                                        <td class="py-2.5 px-3 text-slate-500">25 November 2026</td>
                                        <td class="py-2.5 px-4 text-right font-semibold text-slate-700">Selesai</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-4 font-mono font-bold text-[#0B1E36]">040/SPM (SM-003)</td>
                                        <td class="py-2.5 px-3 font-bold text-slate-900">Rizky Hidayat</td>
                                        <td class="py-2.5 px-3 text-slate-700">Offboard</td>
                                        <td class="py-2.5 px-3 text-slate-500">30 November 2026</td>
                                        <td class="py-2.5 px-4 text-right font-semibold text-slate-700">Belum Dibuat</td>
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