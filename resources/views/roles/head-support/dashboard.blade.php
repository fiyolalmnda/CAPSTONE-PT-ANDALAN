@extends('layouts.dashboard')

@section('title', 'Dashboard Head of Support Service | PT Andalan')
@section('page-title', 'Dashboard Head of Support Service')
@section('page-subtitle', 'Ringkasan kinerja operasional tim Crewing dalam pemenuhan kebutuhan dan pengelolaan kru.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        periode: 'Januari - November 2026',
        filterKapal: 'semua',
        filterPosisi: 'semua',
        toastMessage: '',
        showToast: false,

        notify(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => this.showToast = false, 3000);
        },

        resetFilter() {
            this.periode = 'Januari - November 2026';
            this.filterKapal = 'semua';
            this.filterPosisi = 'semua';
            this.notify('Filter dashboard berhasil direset.');
        },

        overstayList: [
            { no: 1, kapal: 'MV Baruna Jaya', kapalLabel: 'Kapal A', nama: 'Andi Pratama', posisi: 'Mualim II', lama: '5 hari' },
            { no: 2, kapal: 'MV Baruna Jaya', kapalLabel: 'Kapal A', nama: 'Budi Santoso', posisi: 'Oiler', lama: '4 hari' },
            { no: 3, kapal: 'MV Samudra Raya', kapalLabel: 'Kapal B', nama: 'Rizky Hidayat', posisi: 'Masinis III', lama: '3 hari' }
        ],

        get filteredOverstay() {
            return this.overstayList.filter(item => {
                const matchKapal = this.filterKapal === 'semua' || item.kapal === this.filterKapal;
                const matchPosisi = this.filterPosisi === 'semua' || item.posisi === this.filterPosisi;
                return matchKapal && matchPosisi;
            });
        }
    }">

        <!-- Toast Notification -->
        <div x-cloak x-show="showToast" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>

        <!-- Top Filter Bar -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-wrap items-center justify-between gap-3">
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
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    <span class="text-slate-500 font-medium">Periode:</span>
                    <select x-model="periode" class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="Januari - November 2026">Januari - November 2026</option>
                        <option value="Juli - November 2026">Juli - November 2026</option>
                        <option value="November 2026">November 2026</option>
                    </select>
                </div>

                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Kapal:</span>
                    <select x-model="filterKapal" class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua">Semua Kapal</option>
                        <option value="MV Baruna Jaya">MV Baruna Jaya (Kapal A)</option>
                        <option value="MV Samudra Raya">MV Samudra Raya (Kapal B)</option>
                        <option value="MV Laut Sejahtera">MV Laut Sejahtera (Kapal C)</option>
                    </select>
                </div>

                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Posisi:</span>
                    <select x-model="filterPosisi" class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua">Semua Posisi</option>
                        <option value="Mualim II">Mualim II</option>
                        <option value="Oiler">Oiler</option>
                        <option value="Masinis III">Masinis III</option>
                    </select>
                </div>

                <button @click="resetFilter()"
                    class="px-3 py-1.5 text-xs text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl font-semibold transition cursor-pointer">
                    Reset
                </button>
            </div>
        </div>

        <!-- 5 KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- KPI 1: Total Kru Aktif -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        &uarr; +4%
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Total Kru Aktif</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        128 <span class="text-xs font-normal text-slate-700">orang</span>
                    </div>
                    <span class="text-[10px] text-slate-400 block mt-0.5">dari bulan lalu</span>
                </div>
            </div>

            <!-- KPI 2: Tingkat Pemenuhan Kebutuhan -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        &uarr; +1,6 pp
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Tingkat Pemenuhan Kebutuhan</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">93,3%</div>
                    <span class="text-[10px] text-slate-400 block mt-0.5">dari bulan lalu</span>
                </div>
            </div>

            <!-- KPI 3: Ketepatan Waktu Penempatan -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 border border-purple-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        &uarr; +4,2 pp
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Ketepatan Waktu Penempatan</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">91,7%</div>
                    <span class="text-[10px] text-slate-400 block mt-0.5">dari bulan lalu</span>
                </div>
            </div>

            <!-- KPI 4: Rata-rata Waktu Pemanggilan -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                    </div>
                    <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        &darr; -0,6 hari
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Rata-rata Waktu Pemanggilan</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        2,8 <span class="text-xs font-normal text-slate-700">hari</span>
                    </div>
                    <span class="text-[10px] text-slate-400 block mt-0.5">dari bulan lalu</span>
                </div>
            </div>

            <!-- KPI 5: Kru Overstay -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 border border-rose-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        &darr; -25%
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Kru Overstay</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        3 <span class="text-xs font-normal text-slate-700">orang</span>
                    </div>
                    <span class="text-[10px] text-slate-400 block mt-0.5">dari bulan lalu</span>
                </div>
            </div>
        </div>

        <!-- Row 2: Tren Kebutuhan vs Pemenuhan Kru & Tren Rata-rata Waktu Pemanggilan Kru -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left (6 cols): Grouped Bar Chart -->
            <div class="lg:col-span-6 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Tren Kebutuhan vs Pemenuhan Kru
                    </h3>
                    <div class="flex items-center gap-3 text-[11px] font-semibold">
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-blue-600"></span> Kebutuhan</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-sky-300"></span> Terpenuhi</span>
                    </div>
                </div>

                <div class="pt-5 pb-2">
                    <div class="flex items-end justify-between gap-2 sm:gap-4 h-40 px-5 border-b border-slate-200 relative">
                        <div class="absolute left-0 top-0 bottom-0 flex flex-col justify-between text-[10px] text-slate-400 select-none">
                            <span>35</span><span>25</span><span>15</span><span>5</span><span>0</span>
                        </div>

                        <!-- Juni: 18 / 16 -->
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-4 sm:w-5 bg-blue-600 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-white" style="height: 51%;">18</div>
                            <div class="w-4 sm:w-5 bg-sky-300 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-slate-800" style="height: 46%;">16</div>
                        </div>
                        <!-- Juli: 22 / 20 -->
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-4 sm:w-5 bg-blue-600 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-white" style="height: 63%;">22</div>
                            <div class="w-4 sm:w-5 bg-sky-300 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-slate-800" style="height: 57%;">20</div>
                        </div>
                        <!-- Agustus: 20 / 17 -->
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-4 sm:w-5 bg-blue-600 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-white" style="height: 57%;">20</div>
                            <div class="w-4 sm:w-5 bg-sky-300 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-slate-800" style="height: 49%;">17</div>
                        </div>
                        <!-- September: 26 / 22 -->
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-4 sm:w-5 bg-blue-600 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-white" style="height: 74%;">26</div>
                            <div class="w-4 sm:w-5 bg-sky-300 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-slate-800" style="height: 63%;">22</div>
                        </div>
                        <!-- Oktober: 24 / 22 -->
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-4 sm:w-5 bg-blue-600 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-white" style="height: 69%;">24</div>
                            <div class="w-4 sm:w-5 bg-sky-300 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-slate-800" style="height: 63%;">22</div>
                        </div>
                        <!-- November: 30 / 28 -->
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-4 sm:w-5 bg-blue-600 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-white" style="height: 86%;">30</div>
                            <div class="w-4 sm:w-5 bg-sky-300 rounded-t-md flex justify-center pt-1 text-[9px] font-bold text-slate-800" style="height: 80%;">28</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-center pt-2 px-5 text-[10px] font-semibold text-slate-600">
                        <div class="flex-1">Juni 2026</div>
                        <div class="flex-1">Juli 2026</div>
                        <div class="flex-1">Agustus 2026</div>
                        <div class="flex-1">September 2026</div>
                        <div class="flex-1">Oktober 2026</div>
                        <div class="flex-1">November 2026</div>
                    </div>
                </div>
            </div>

            <!-- Right (6 cols): Line/Area Chart Tren Rata-rata Waktu Pemanggilan -->
            <div class="lg:col-span-6 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Tren Rata-rata Waktu Pemanggilan Kru
                    </h3>
                    <span class="text-[10px] text-emerald-600 font-bold">Membaik (-2,4 hari)</span>
                </div>

                <div class="pt-4 pb-2">
                    <svg viewBox="0 0 420 140" class="w-full h-40 overflow-visible">
                        <defs>
                            <linearGradient id="callGrad" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.22" />
                                <stop offset="100%" stop-color="#3b82f6" stop-opacity="0.02" />
                            </linearGradient>
                        </defs>
                        <!-- Grid lines -->
                        <line x1="25" y1="20" x2="405" y2="20" stroke="#f1f5f9" stroke-width="1" />
                        <line x1="25" y1="55" x2="405" y2="55" stroke="#f1f5f9" stroke-width="1" />
                        <line x1="25" y1="90" x2="405" y2="90" stroke="#f1f5f9" stroke-width="1" />
                        <line x1="25" y1="120" x2="405" y2="120" stroke="#e2e8f0" stroke-width="1" />

                        <!-- Area & Line -->
                        <polygon points="40,26 110,34 180,41 250,49 320,62 390,74 390,120 40,120" fill="url(#callGrad)" />
                        <polyline points="40,26 110,34 180,41 250,49 320,62 390,74" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />

                        <!-- Points & Labels -->
                        <circle cx="40" cy="26" r="4" fill="#ffffff" stroke="#2563eb" stroke-width="2.5" />
                        <text x="40" y="16" text-anchor="middle" font-size="10" font-weight="700" fill="#1e293b">5,2 hari</text>

                        <circle cx="110" cy="34" r="4" fill="#ffffff" stroke="#2563eb" stroke-width="2.5" />
                        <text x="110" y="24" text-anchor="middle" font-size="10" font-weight="700" fill="#1e293b">4,8 hari</text>

                        <circle cx="180" cy="41" r="4" fill="#ffffff" stroke="#2563eb" stroke-width="2.5" />
                        <text x="180" y="31" text-anchor="middle" font-size="10" font-weight="700" fill="#1e293b">4,5 hari</text>

                        <circle cx="250" cy="49" r="4" fill="#ffffff" stroke="#2563eb" stroke-width="2.5" />
                        <text x="250" y="39" text-anchor="middle" font-size="10" font-weight="700" fill="#1e293b">4,1 hari</text>

                        <circle cx="320" cy="62" r="4" fill="#ffffff" stroke="#2563eb" stroke-width="2.5" />
                        <text x="320" y="52" text-anchor="middle" font-size="10" font-weight="700" fill="#1e293b">3,4 hari</text>

                        <circle cx="390" cy="74" r="4" fill="#ffffff" stroke="#2563eb" stroke-width="2.5" />
                        <text x="390" y="64" text-anchor="middle" font-size="10" font-weight="700" fill="#1e293b">2,8 hari</text>
                    </svg>
                    <div class="flex items-center justify-between text-center px-3 text-[10px] font-semibold text-slate-600">
                        <div>Juni 2026</div>
                        <div>Juli 2026</div>
                        <div>Agustus 2026</div>
                        <div>September 2026</div>
                        <div>Oktober 2026</div>
                        <div>November 2026</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3: Onboard vs Offboard, Tren Kru Overstay, Peringkat Kapal -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left (5 cols): Tren Kru Onboard dan Offboard -->
            <div class="lg:col-span-5 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900">Tren Kru Onboard dan Offboard</h3>
                    <div class="flex items-center gap-3 text-[11px] font-semibold">
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-blue-600"></span> Onboard</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-sky-300"></span> Offboard</span>
                    </div>
                </div>

                <div class="pt-5 pb-2">
                    <div class="flex items-end justify-between gap-2 h-36 px-3 border-b border-slate-200">
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-3.5 bg-blue-600 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-white" style="height: 40%;">12</div>
                            <div class="w-3.5 bg-sky-300 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-slate-800" style="height: 33%;">10</div>
                        </div>
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-3.5 bg-blue-600 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-white" style="height: 53%;">16</div>
                            <div class="w-3.5 bg-sky-300 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-slate-800" style="height: 43%;">13</div>
                        </div>
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-3.5 bg-blue-600 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-white" style="height: 47%;">14</div>
                            <div class="w-3.5 bg-sky-300 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-slate-800" style="height: 50%;">15</div>
                        </div>
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-3.5 bg-blue-600 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-white" style="height: 67%;">20</div>
                            <div class="w-3.5 bg-sky-300 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-slate-800" style="height: 60%;">18</div>
                        </div>
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-3.5 bg-blue-600 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-white" style="height: 73%;">22</div>
                            <div class="w-3.5 bg-sky-300 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-slate-800" style="height: 63%;">19</div>
                        </div>
                        <div class="flex-1 flex items-end justify-center gap-1 h-full">
                            <div class="w-3.5 bg-blue-600 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-white" style="height: 83%;">25</div>
                            <div class="w-3.5 bg-sky-300 rounded-t-sm flex justify-center pt-0.5 text-[8px] font-bold text-slate-800" style="height: 70%;">21</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-center pt-2 px-2 text-[9px] font-semibold text-slate-600">
                        <div class="flex-1">Juni</div>
                        <div class="flex-1">Juli</div>
                        <div class="flex-1">Agustus</div>
                        <div class="flex-1">September</div>
                        <div class="flex-1">Oktober</div>
                        <div class="flex-1">November</div>
                    </div>
                </div>
            </div>

            <!-- Middle (3 cols): Tren Kru Overstay -->
            <div class="lg:col-span-3 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 flex flex-col justify-between">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900">Tren Kru Overstay</h3>
                </div>
                <div class="pt-4 pb-2">
                    <svg viewBox="0 0 240 120" class="w-full h-32 overflow-visible">
                        <defs>
                            <linearGradient id="overstayGrad" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="#9333ea" stop-opacity="0.22" />
                                <stop offset="100%" stop-color="#9333ea" stop-opacity="0.02" />
                            </linearGradient>
                        </defs>
                        <line x1="10" y1="105" x2="230" y2="105" stroke="#e2e8f0" stroke-width="1" />
                        <polygon points="20,25 60,40 100,25 140,55 180,55 220,70 220,105 20,105" fill="url(#overstayGrad)" />
                        <polyline points="20,25 60,40 100,25 140,55 180,55 220,70" fill="none" stroke="#9333ea" stroke-width="2" />
                        <circle cx="20" cy="25" r="3" fill="#fff" stroke="#9333ea" stroke-width="2" />
                        <circle cx="60" cy="40" r="3" fill="#fff" stroke="#9333ea" stroke-width="2" />
                        <text x="60" y="32" text-anchor="middle" font-size="9" font-weight="700" fill="#1e293b">5</text>
                        <circle cx="100" cy="25" r="3" fill="#fff" stroke="#9333ea" stroke-width="2" />
                        <circle cx="140" cy="55" r="3" fill="#fff" stroke="#9333ea" stroke-width="2" />
                        <text x="140" y="47" text-anchor="middle" font-size="9" font-weight="700" fill="#1e293b">4</text>
                        <circle cx="180" cy="55" r="3" fill="#fff" stroke="#9333ea" stroke-width="2" />
                        <text x="180" y="47" text-anchor="middle" font-size="9" font-weight="700" fill="#1e293b">4</text>
                        <circle cx="220" cy="70" r="3" fill="#fff" stroke="#9333ea" stroke-width="2" />
                        <text x="220" y="62" text-anchor="middle" font-size="9" font-weight="700" fill="#1e293b">3</text>
                    </svg>
                    <div class="flex items-center justify-between text-center text-[9px] font-semibold text-slate-600 px-1">
                        <div>Juni</div><div>Juli</div><div>Agustus</div><div>September</div><div>Oktober</div><div>November</div>
                    </div>
                </div>
            </div>

            <!-- Right (4 cols): Peringkat Kapal Berdasarkan Tingkat Pemenuhan Kru -->
            <div class="lg:col-span-4 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 flex flex-col justify-between">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900">Peringkat Kapal Berdasarkan Pemenuhan Kru</h3>
                    <span class="text-[10px] text-slate-400">Periode Januari - November 2026</span>
                </div>
                <div class="space-y-3 py-3 text-xs">
                    <div>
                        <div class="flex justify-between font-semibold text-slate-800 mb-1">
                            <span>Kapal C (MV Laut Sejahtera)</span>
                            <span>100,0%</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-600 rounded-full" style="width: 100%;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between font-semibold text-slate-800 mb-1">
                            <span>Kapal A (MV Baruna Jaya)</span>
                            <span>96,7%</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-sky-400 rounded-full" style="width: 96.7%;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between font-semibold text-slate-800 mb-1">
                            <span>Kapal B (MV Samudra Raya)</span>
                            <span>93,3%</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-sky-300 rounded-full" style="width: 93.3%;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between font-semibold text-slate-800 mb-1">
                            <span>Kapal D (MV Trans Borneo)</span>
                            <span>90,0%</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-sky-200 rounded-full" style="width: 90%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 4: Status Penempatan Kru (Donut), Detail Kru Overstay (Table), Jumlah Kru Overstay per Kapal -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left (4 cols): Status Penempatan Kru Donut -->
            <div class="lg:col-span-4 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 flex flex-col justify-between">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900">Status Penempatan Kru</h3>
                    <span class="text-[10px] text-slate-400">Januari - November 2026</span>
                </div>
                <div class="flex items-center justify-around gap-4 py-4">
                    <div class="relative w-32 h-32 shrink-0 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-slate-100" stroke-width="4.5" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="text-blue-600" stroke-width="4.5" stroke-dasharray="91.4, 100" stroke-dashoffset="0" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="text-sky-300" stroke-width="4.5" stroke-dasharray="6.6, 100" stroke-dashoffset="-91.4" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="text-purple-500" stroke-width="4.5" stroke-dasharray="2.0, 100" stroke-dashoffset="-98.0" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-[9px] text-slate-400 font-bold uppercase">Total</span>
                            <span class="text-xl font-black text-slate-900 leading-none">152</span>
                            <span class="text-[9px] text-slate-500">penempatan</span>
                        </div>
                    </div>
                    <div class="space-y-2 text-[11px]">
                        <div>
                            <div class="flex items-center gap-1.5 font-bold text-slate-800"><span class="w-2.5 h-2.5 rounded-xs bg-blue-600"></span> Tepat Waktu</div>
                            <div class="text-slate-500 pl-4">139 penempatan (91,7%)</div>
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5 font-bold text-slate-800"><span class="w-2.5 h-2.5 rounded-xs bg-sky-300"></span> Terlambat</div>
                            <div class="text-slate-500 pl-4">10 penempatan (6,6%)</div>
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5 font-bold text-slate-800"><span class="w-2.5 h-2.5 rounded-xs bg-purple-500"></span> Overstay</div>
                            <div class="text-slate-500 pl-4">3 penempatan (2,0%)</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle (4 cols): Detail Kru Overstay per Kapal -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900">Detail Kru Overstay per Kapal</h3>
                        <a href="{{ route('head-support.medis') }}" class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                        <th class="py-2.5 px-3 text-center">NO</th>
                                        <th class="py-2.5 px-2">KAPAL</th>
                                        <th class="py-2.5 px-2">NAMA KRU</th>
                                        <th class="py-2.5 px-2">POSISI</th>
                                        <th class="py-2.5 px-3 text-right">LAMA OVERSTAY</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    <template x-for="item in filteredOverstay" :key="item.no">
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-2.5 px-3 text-center text-slate-400" x-text="item.no"></td>
                                            <td class="py-2.5 px-2 text-slate-700" x-text="item.kapalLabel"></td>
                                            <td class="py-2.5 px-2 font-bold text-slate-900" x-text="item.nama"></td>
                                            <td class="py-2.5 px-2 text-slate-600" x-text="item.posisi"></td>
                                            <td class="py-2.5 px-3 text-right font-bold text-rose-600" x-text="item.lama"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredOverstay.length === 0">
                                        <td colspan="5" class="py-6 text-center text-slate-400">Tidak ada data overstay</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right (4 cols): Jumlah Kru Overstay per Kapal -->
            <div class="lg:col-span-4 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 flex flex-col justify-between">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900">Jumlah Kru Overstay per Kapal</h3>
                    <span class="text-[10px] text-slate-400">Periode November 2026</span>
                </div>
                <div class="space-y-3 py-3 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="w-16 font-semibold text-slate-700">Kapal A</span>
                        <div class="flex-1 h-4 bg-slate-100 rounded-md overflow-hidden flex items-center">
                            <div class="h-full bg-blue-600 rounded-md" style="width: 66%;"></div>
                        </div>
                        <span class="font-bold text-slate-900 w-4 text-right">2</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-16 font-semibold text-slate-700">Kapal B</span>
                        <div class="flex-1 h-4 bg-slate-100 rounded-md overflow-hidden flex items-center">
                            <div class="h-full bg-sky-300 rounded-md" style="width: 33%;"></div>
                        </div>
                        <span class="font-bold text-slate-900 w-4 text-right">1</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-16 font-semibold text-slate-700">Kapal C</span>
                        <div class="flex-1 h-4 bg-slate-100 rounded-md overflow-hidden flex items-center"></div>
                        <span class="font-bold text-slate-400 w-4 text-right">0</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-16 font-semibold text-slate-700">Kapal D</span>
                        <div class="flex-1 h-4 bg-slate-100 rounded-md overflow-hidden flex items-center"></div>
                        <span class="font-bold text-slate-400 w-4 text-right">0</span>
                    </div>
                </div>
                <div class="text-center text-[10px] text-slate-400 pt-2 border-t border-slate-100">Jumlah Kru Overstay</div>
            </div>
        </div>
    </main>
@endsection
