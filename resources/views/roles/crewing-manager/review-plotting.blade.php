@extends('layouts.dashboard')

@section('title', 'Review Plotting Roster | PT Andalan')
@section('page-title', 'Review Plotting Roster')
@section('page-subtitle', 'Persetujuan usulan penugasan kru kapal dari Staff Crewing sebelum otorisasi final')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl" x-data="{
    activeTab: 'semua',
    showApproveModal: false,
    showRejectModal: false,
    selectedDraft: null,
    successAlert: false,
    alertMessage: '',
    openApprove(draft) {
        this.selectedDraft = draft;
        this.showApproveModal = true;
    },
    openReject(draft) {
        this.selectedDraft = draft;
        this.showRejectModal = true;
    },
    confirmApprove() {
        this.showApproveModal = false;
        this.alertMessage = 'Plotting ' + this.selectedDraft.id + ' berhasil disetujui & diteruskan ke Crewing Executive!';
        this.successAlert = true;
        setTimeout(() => this.successAlert = false, 5000);
    },
    confirmReject() {
        this.showRejectModal = false;
        this.alertMessage = 'Plotting ' + this.selectedDraft.id + ' telah dikembalikan ke Staff Crewing untuk revisi.';
        this.successAlert = true;
        setTimeout(() => this.successAlert = false, 5000);
    }
}">

    <!-- Success Floating Alert (Hanya muncul saat tombol aksi diklik) -->
    <div x-cloak x-show="successAlert" x-transition class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-4 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3" style="display: none;">
        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-xs font-semibold" x-text="alertMessage"></p>
        <button @click="successAlert = false" class="text-slate-400 hover:text-white ml-2 text-sm">&times;</button>
    </div>

    <!-- Quick Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Menunggu Review Manager</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-[#0B1E36]">3 Draf</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">Perlu Aksi Segera</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Diajukan oleh Staff Crewing hari ini</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Draf Butuh Revisi</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-rose-600">1 Draf</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200">Dokumen Expired</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Sedang ditindaklanjuti Staff</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Disetujui Bulan Ini</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-emerald-600">32 Draf</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">94.1% Lolos</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Telah diteruskan ke Crewing Executive</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Rata-rata Respon Review</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-slate-800">2.4 Jam</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200">SLA Optimal</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Batas SLA maksimal: 24 jam</p>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-xl p-4 border border-slate-200/80 shadow-2xs flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <!-- Filter Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0">
            <button @click="activeTab = 'semua'" :class="activeTab === 'semua' ? 'bg-[#0B1E36] text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3.5 py-1.5 text-xs rounded-lg transition whitespace-nowrap">
                Semua Antrean (4)
            </button>
            <button @click="activeTab = 'menunggu'" :class="activeTab === 'menunggu' ? 'bg-[#0B1E36] text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3.5 py-1.5 text-xs rounded-lg transition whitespace-nowrap">
                Menunggu Review (3)
            </button>
            <button @click="activeTab = 'revisi'" :class="activeTab === 'revisi' ? 'bg-[#0B1E36] text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3.5 py-1.5 text-xs rounded-lg transition whitespace-nowrap">
                Perlu Perbaikan (1)
            </button>
        </div>

        <!-- Search and Ship Filter -->
        <div class="flex items-center gap-2.5">
            <div class="relative w-full sm:w-64">
                <input type="text" placeholder="Cari nama kru atau ID Draf..." class="w-full pl-9 pr-3 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <select class="px-3 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                <option>Semua Kapal</option>
                <option>MV Samudra Raya</option>
                <option>MV Baruna Jaya</option>
                <option>MV Laut Sejahtera</option>
            </select>
        </div>
    </div>

    <!-- Review Queue Cards -->
    <div class="space-y-4">
        <!-- Card 1: DRF-2026-091 (MV Samudra Raya) -->
        <div x-show="activeTab === 'semua' || activeTab === 'menunggu'" class="bg-white rounded-xl border border-sky-200 shadow-2xs overflow-hidden transition hover:shadow-md">
            <div class="bg-[#F0F8FD] px-5 py-3 border-b border-sky-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="font-extrabold text-[#0B1E36] text-sm tracking-wide">DRF-2026-091</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800 border border-amber-200">Menunggu Review Manager</span>
                    <span class="text-[11px] text-slate-400">Diajukan 3 Nov &bull; 10.10 WIB oleh <strong>Andi Saputra</strong> (Staff Crewing)</span>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="openReject({id: 'DRF-2026-091', kru: 'Rizky Maulana', kapal: 'MV Samudra Raya'})" class="px-3 py-1.5 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition">
                        Minta Revisi
                    </button>
                    <button @click="openApprove({id: 'DRF-2026-091', kru: 'Rizky Maulana', kapal: 'MV Samudra Raya', posisi: '2nd Engineer', tgl: '21 Nov 2026'})" class="px-4 py-1.5 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-lg transition shadow-2xs flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        Setujui & Teruskan
                    </button>
                </div>
            </div>

            <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Info Kapal & Rencana Operasional -->
                <div class="space-y-3 lg:border-r lg:border-slate-100 lg:pr-6">
                    <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Rencana Penugasan Kapal</h4>
                    <div>
                        <span class="text-base font-extrabold text-slate-900 block">MV Samudra Raya</span>
                        <span class="text-xs text-slate-500">Container Vessel &bull; 3.200 DWT &bull; Call Sign: YB2901</span>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-3 space-y-1.5 text-xs border border-slate-100">
                        <div class="flex justify-between"><span class="text-slate-500">Pelabuhan Sign-on:</span><span class="font-bold text-slate-800">Tanjung Perak, Surabaya</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Tanggal Sign-on:</span><span class="font-bold text-sky-700">21 Nov 2026 (16 hari lagi)</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Rencana Periode:</span><span class="font-bold text-slate-800">6 Bulan Kontrak</span></div>
                    </div>
                </div>

                <!-- Detail Pertukaran Kru (Crew Change) -->
                <div class="space-y-3 lg:border-r lg:border-slate-100 lg:pr-6">
                    <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Pertukaran Kru (Rotasi)</h4>
                    
                    <div class="flex items-center gap-3 bg-rose-50/60 p-2.5 rounded-lg border border-rose-100">
                        <div class="w-7 h-7 rounded-md bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-xs shrink-0">OFF</div>
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Hendri Wijaya (2nd Engineer)</span>
                            <span class="text-[11px] text-rose-600 font-medium">Selesai Kontrak Penuh &bull; Sign-off 21 Nov</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 bg-emerald-50/60 p-2.5 rounded-lg border border-emerald-100">
                        <div class="w-7 h-7 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">ON</div>
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Rizky Maulana (2nd Engineer)</span>
                            <span class="text-[11px] text-emerald-700 font-medium">Standby Siap &bull; ID: BRL-1048</span>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-500 bg-slate-50 p-2 rounded border border-slate-100">
                        <strong>Catatan Staff:</strong> Kru pengganti memiliki pengalaman 4 tahun di mesin kargo sejenis. Evaluasi periode lalu: 4.8/5.0.
                    </p>
                </div>

                <!-- Matriks Validasi Dokumen -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Kepatuhan Dokumen (STCW)</h4>
                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">100% Memenuhi Syarat</span>
                    </div>

                    <ul class="space-y-2 text-xs">
                        <li class="flex items-center justify-between p-2 rounded bg-slate-50 border border-slate-100">
                            <span class="text-slate-700">CoC Class II Motor</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Berlaku s.d. 18 Ags 2028
                            </span>
                        </li>
                        <li class="flex items-center justify-between p-2 rounded bg-slate-50 border border-slate-100">
                            <span class="text-slate-700">MCU Fit to Work</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Berlaku s.d. 14 Jan 2027
                            </span>
                        </li>
                        <li class="flex items-center justify-between p-2 rounded bg-slate-50 border border-slate-100">
                            <span class="text-slate-700">Buku Pelaut RI</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Berlaku s.d. 12 Mei 2028
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Card 2: DRF-2026-085 (MV Baruna Jaya) -->
        <div x-show="activeTab === 'semua' || activeTab === 'menunggu'" class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden transition hover:shadow-md">
            <div class="bg-slate-50/80 px-5 py-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="font-extrabold text-[#0B1E36] text-sm tracking-wide">DRF-2026-085</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800 border border-amber-200">Menunggu Review Manager</span>
                    <span class="text-[11px] text-slate-400">Diajukan 3 Nov &bull; 10.25 WIB oleh <strong>Andi Saputra</strong> (Staff Crewing)</span>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="openReject({id: 'DRF-2026-085', kru: 'Agus Setiawan', kapal: 'MV Baruna Jaya'})" class="px-3 py-1.5 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition">
                        Minta Revisi
                    </button>
                    <button @click="openApprove({id: 'DRF-2026-085', kru: 'Agus Setiawan', kapal: 'MV Baruna Jaya', posisi: 'Chief Officer', tgl: '25 Nov 2026'})" class="px-4 py-1.5 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-lg transition shadow-2xs flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        Setujui & Teruskan
                    </button>
                </div>
            </div>

            <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Info Kapal -->
                <div class="space-y-3 lg:border-r lg:border-slate-100 lg:pr-6">
                    <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Rencana Penugasan Kapal</h4>
                    <div>
                        <span class="text-base font-extrabold text-slate-900 block">MV Baruna Jaya</span>
                        <span class="text-xs text-slate-500">Offshore Supply Vessel &bull; 1.800 BHP &bull; Call Sign: PK7721</span>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-3 space-y-1.5 text-xs border border-slate-100">
                        <div class="flex justify-between"><span class="text-slate-500">Pelabuhan Sign-on:</span><span class="font-bold text-slate-800">Batu Ampar, Batam</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Tanggal Sign-on:</span><span class="font-bold text-sky-700">25 Nov 2026 (20 hari lagi)</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Misi Operasional:</span><span class="font-bold text-slate-800">Support Rig Offshore</span></div>
                    </div>
                </div>

                <!-- Detail Pertukaran Kru -->
                <div class="space-y-3 lg:border-r lg:border-slate-100 lg:pr-6">
                    <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Pertukaran Kru (Rotasi)</h4>
                    
                    <div class="flex items-center gap-3 bg-rose-50/60 p-2.5 rounded-lg border border-rose-100">
                        <div class="w-7 h-7 rounded-md bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-xs shrink-0">OFF</div>
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Bambang Sutrisno (Chief Officer)</span>
                            <span class="text-[11px] text-rose-600 font-medium">Pengajuan Cuti Tahunan &bull; Sign-off 25 Nov</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 bg-emerald-50/60 p-2.5 rounded-lg border border-emerald-100">
                        <div class="w-7 h-7 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">ON</div>
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Agus Setiawan (Chief Officer)</span>
                            <span class="text-[11px] text-emerald-700 font-medium">Standby Siap &bull; ID: BRL-1033</span>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-500 bg-slate-50 p-2 rounded border border-slate-100">
                        <strong>Catatan Staff:</strong> Bersertifikat DP Maintenance & OPITO BOSIET aktif untuk kualifikasi oil rig.
                    </p>
                </div>

                <!-- Matriks Validasi Dokumen -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Kepatuhan Dokumen (STCW)</h4>
                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">100% Memenuhi Syarat</span>
                    </div>

                    <ul class="space-y-2 text-xs">
                        <li class="flex items-center justify-between p-2 rounded bg-slate-50 border border-slate-100">
                            <span class="text-slate-700">CoC ANT-II (Chief Mate)</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Berlaku s.d. 04 Okt 2027
                            </span>
                        </li>
                        <li class="flex items-center justify-between p-2 rounded bg-slate-50 border border-slate-100">
                            <span class="text-slate-700">MCU Offshore Fit</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Berlaku s.d. 19 Sep 2027
                            </span>
                        </li>
                        <li class="flex items-center justify-between p-2 rounded bg-slate-50 border border-slate-100">
                            <span class="text-slate-700">OPITO BOSIET</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Berlaku s.d. 30 Jun 2027
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Card 3: DRF-2026-083 (MV Laut Sejahtera) -->
        <div x-show="activeTab === 'semua' || activeTab === 'menunggu'" class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden transition hover:shadow-md">
            <div class="bg-slate-50/80 px-5 py-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="font-extrabold text-[#0B1E36] text-sm tracking-wide">DRF-2026-083</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800 border border-amber-200">Menunggu Review Manager</span>
                    <span class="text-[11px] text-slate-400">Diajukan 3 Nov &bull; 10.40 WIB oleh <strong>Andi Saputra</strong> (Staff Crewing)</span>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="openReject({id: 'DRF-2026-083', kru: 'Hasan Basri', kapal: 'MV Laut Sejahtera'})" class="px-3 py-1.5 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition">
                        Minta Revisi
                    </button>
                    <button @click="openApprove({id: 'DRF-2026-083', kru: 'Hasan Basri', kapal: 'MV Laut Sejahtera', posisi: 'Bosun', tgl: '26 Nov 2026'})" class="px-4 py-1.5 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-lg transition shadow-2xs flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        Setujui & Teruskan
                    </button>
                </div>
            </div>

            <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Info Kapal -->
                <div class="space-y-3 lg:border-r lg:border-slate-100 lg:pr-6">
                    <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Rencana Penugasan Kapal</h4>
                    <div>
                        <span class="text-base font-extrabold text-slate-900 block">MV Laut Sejahtera</span>
                        <span class="text-xs text-slate-500">Tugboat &bull; 3.200 HP &bull; Call Sign: JZ1042</span>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-3 space-y-1.5 text-xs border border-slate-100">
                        <div class="flex justify-between"><span class="text-slate-500">Pelabuhan Sign-on:</span><span class="font-bold text-slate-800">Tanjung Priok, Jakarta</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Tanggal Sign-on:</span><span class="font-bold text-sky-700">26 Nov 2026 (21 hari lagi)</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Area Operasi:</span><span class="font-bold text-slate-800">Towing & Escort Selat Sunda</span></div>
                    </div>
                </div>

                <!-- Pertukaran Kru -->
                <div class="space-y-3 lg:border-r lg:border-slate-100 lg:pr-6">
                    <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Pertukaran Kru (Rotasi)</h4>
                    
                    <div class="flex items-center gap-3 bg-rose-50/60 p-2.5 rounded-lg border border-rose-100">
                        <div class="w-7 h-7 rounded-md bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-xs shrink-0">OFF</div>
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Joko Susilo (Bosun)</span>
                            <span class="text-[11px] text-rose-600 font-medium">Rotasi Reguler 6 Bulan &bull; Sign-off 26 Nov</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 bg-emerald-50/60 p-2.5 rounded-lg border border-emerald-100">
                        <div class="w-7 h-7 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">ON</div>
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Hasan Basri (Bosun)</span>
                            <span class="text-[11px] text-emerald-700 font-medium">Standby Siap &bull; ID: BRL-1062</span>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-500 bg-slate-50 p-2 rounded border border-slate-100">
                        <strong>Catatan Staff:</strong> Pelaut senior dengan jam kerja tinggi di towing line operations.
                    </p>
                </div>

                <!-- Matriks Validasi Dokumen -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Kepatuhan Dokumen (STCW)</h4>
                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">100% Memenuhi Syarat</span>
                    </div>

                    <ul class="space-y-2 text-xs">
                        <li class="flex items-center justify-between p-2 rounded bg-slate-50 border border-slate-100">
                            <span class="text-slate-700">Rating Forming Nav Watch</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Berlaku s.d. 10 Nov 2028
                            </span>
                        </li>
                        <li class="flex items-center justify-between p-2 rounded bg-slate-50 border border-slate-100">
                            <span class="text-slate-700">MCU Fit to Work</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Berlaku s.d. 22 Feb 2027
                            </span>
                        </li>
                        <li class="flex items-center justify-between p-2 rounded bg-slate-50 border border-slate-100">
                            <span class="text-slate-700">Buku Pelaut RI</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Berlaku s.d. 14 Apr 2028
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Card 4: DRF-2026-087 (Perlu Revisi - Dimas Pratama) -->
        <div x-show="activeTab === 'semua' || activeTab === 'revisi'" class="bg-white rounded-xl border border-rose-200 shadow-2xs overflow-hidden transition hover:shadow-md">
            <div class="bg-rose-50/70 px-5 py-3 border-b border-rose-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="font-extrabold text-[#0B1E36] text-sm tracking-wide">DRF-2026-087</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-bold bg-rose-100 text-rose-800 border border-rose-200">Perlu Perbaikan Staff</span>
                    <span class="text-[11px] text-slate-500">Dikembalikan pada 2 Nov &bull; 14.15 WIB oleh Manager</span>
                </div>
                <div class="text-xs text-rose-700 font-semibold flex items-center gap-1">
                    <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Menunggu pengajuan kandidat pengganti dari Staff Crewing
                </div>
            </div>

            <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div>
                    <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-2">Penugasan Terkendala</h4>
                    <p class="font-bold text-slate-900 text-sm">MV Baruna Jaya &bull; Deck Cadet</p>
                    <p class="text-xs text-slate-500 mt-1">Kru Terplot: <strong>Dimas Pratama</strong></p>
                </div>
                <div class="lg:col-span-2 bg-rose-50/50 p-3.5 rounded-xl border border-rose-100 text-xs">
                    <span class="font-bold text-rose-900 block mb-1">Catatan Manager:</span>
                    <p class="text-rose-800 leading-relaxed">
                        &ldquo;MCU Dimas Pratama telah kedaluwarsa sejak 1 Nov 2026. Sesuai regulasi keselamatan pelayaran, kru tidak diperkenankan sign-on tanpa hasil MCU yang masih berlaku hingga periode penugasan selesai. Mohon Staff Crewing segera lakukan perpanjangan MCU atau usulkan Cadet pengganti.&rdquo;
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Setujui & Teruskan Plotting -->
    <div x-cloak x-show="showApproveModal" class="fixed inset-0 z-50 overflow-y-auto bg-black/60 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Setujui Plotting & Teruskan ke Executive</h3>
                    <p class="text-xs text-slate-500">Otorisasi tahap managerial sebelum penandatanganan penugasan resmi</p>
                </div>
            </div>

            <template x-if="selectedDraft">
                <div class="bg-slate-50 p-4 rounded-xl text-xs space-y-2 border border-slate-200">
                    <div class="flex justify-between"><span class="text-slate-500">ID Draf:</span><span class="font-bold text-slate-900" x-text="selectedDraft.id"></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Kapal Tujuan:</span><span class="font-bold text-slate-900" x-text="selectedDraft.kapal"></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Kru Sign-on:</span><span class="font-bold text-slate-900" x-text="selectedDraft.kru"></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Reviewer:</span><span class="font-bold text-[#0B1E36]">Capt. Hendra Gunawan (Crewing Manager)</span></div>
                </div>
            </template>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Manager (Opsional):</label>
                <textarea rows="2" placeholder="Contoh: Dokumen lengkap dan memenuhi persyaratan offshore. Disetujui untuk pengesahan." class="w-full text-xs p-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                <button @click="showApproveModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-lg transition">
                    Batal
                </button>
                <button @click="confirmApprove()" class="px-5 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-lg transition shadow-sm">
                    Kirim Persetujuan
                </button>
            </div>
        </div>
    </div>

    <!-- Modal: Minta Revisi ke Staff -->
    <div x-cloak x-show="showRejectModal" class="fixed inset-0 z-50 overflow-y-auto bg-black/60 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Kembalikan Draf untuk Revisi</h3>
                    <p class="text-xs text-slate-500">Berikan instruksi perbaikan kepada Staff Crewing</p>
                </div>
            </div>

            <template x-if="selectedDraft">
                <div class="bg-rose-50/60 p-3.5 rounded-xl text-xs space-y-1.5 border border-rose-100">
                    <div class="flex justify-between"><span class="text-slate-600">ID Draf:</span><span class="font-bold text-slate-900" x-text="selectedDraft.id"></span></div>
                    <div class="flex justify-between"><span class="text-slate-600">Kru:</span><span class="font-bold text-slate-900" x-text="selectedDraft.kru"></span></div>
                </div>
            </template>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan Pengembalian / Catatan Revisi:</label>
                <textarea rows="3" placeholder="Tuliskan alasan pengembalian secara spesifik (misal: dokumen hampir kedaluwarsa, belum ada sertifikat khusus kapal, dsb)..." class="w-full text-xs p-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                <button @click="showRejectModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-lg transition">
                    Batal
                </button>
                <button @click="confirmReject()" class="px-5 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-lg transition shadow-sm">
                    Kirim Instruksi Revisi
                </button>
            </div>
        </div>
    </div>

</main>
@endsection

