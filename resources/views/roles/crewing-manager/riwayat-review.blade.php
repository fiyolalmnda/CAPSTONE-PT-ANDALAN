@extends('layouts.dashboard')

@section('title', 'Riwayat Review Manager | PT Andalan')
@section('page-title', 'Riwayat Review Manager')
@section('page-subtitle', 'Log historis rekam jejak keputusan review, otorisasi, dan catatan revisi plotting kru')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl" x-data="{
    filterDecision: 'semua',
    filterMonth: 'nov',
    searchQuery: '',
    showModal: false,
    selectedLog: null,
    openLog(log) {
        this.selectedLog = log;
        this.showModal = true;
    }
}">

    <!-- 4 Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Total Draf Direview</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-[#0B1E36]">38</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">Periode Berjalan</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Seluruh armada PT Andalan</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Disetujui & Diteruskan</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-emerald-600">32</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">84.2% Tingkat Lolos</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Diteruskan ke Crewing Executive</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Dikembalikan untuk Revisi</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-amber-600">5</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">13.2% Perlu Perbaikan</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Dokumen tidak lengkap / masa berlaku habis</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Ditolak Permanen</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-rose-600">1</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200">2.6% Diskualifikasi</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Tidak memenuhi sertifikasi rig offshore</p>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-xl p-4 border border-slate-200/80 shadow-2xs flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <!-- Search Input -->
        <div class="relative flex-1 max-w-md">
            <input type="text" x-model="searchQuery" placeholder="Cari ID Draf, nama kru, atau kapal..." class="w-full pl-9 pr-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        <!-- Filter Dropdowns & Export -->
        <div class="flex flex-wrap items-center gap-2">
            <select x-model="filterDecision" class="px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                <option value="semua">Semua Keputusan</option>
                <option value="disetujui">Disetujui</option>
                <option value="revisi">Perlu Revisi</option>
                <option value="ditolak">Ditolak</option>
            </select>

            <select x-model="filterMonth" class="px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                <option value="nov">November 2026</option>
                <option value="okt">Oktober 2026</option>
                <option value="sep">September 2026</option>
            </select>

            <button onclick="alert('Laporan riwayat review berhasil diunduh dalam format Excel!')" class="px-3.5 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Ekspor Log
            </button>
        </div>
    </div>

    <!-- History Audit Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-5">ID DRAF</th>
                        <th class="py-3 px-4">WAKTU KEPUTUSAN</th>
                        <th class="py-3 px-4">KAPAL & KRU</th>
                        <th class="py-3 px-4">POSISI</th>
                        <th class="py-3 px-4">KEPUTUSAN MANAGER</th>
                        <th class="py-3 px-4">CATATAN & INSTRUKSI</th>
                        <th class="py-3 px-5 text-right">DETAIL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <!-- Row 1: DRF-2026-080 (Approved) -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-5 font-bold text-[#0B1E36] whitespace-nowrap">
                            DRF-2026-080
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                            2 Nov &bull; 16.45 WIB
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Baruna Jaya</span>
                            <span class="block text-slate-500">Hendra Saputra</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap font-medium">
                            3rd Officer
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                Disetujui
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate">
                            Sertifikasi STCW dan MCU telah lengkap. Diteruskan ke Crewing Executive.
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button @click="openLog({id: 'DRF-2026-080', time: '2 Nov 2026, 16.45 WIB', kapal: 'MV Baruna Jaya', kru: 'Hendra Saputra', posisi: '3rd Officer', status: 'Disetujui', notes: 'Sertifikasi STCW dan MCU telah lengkap dan valid. Diteruskan ke Crewing Executive untuk penandatanganan final.', reviewer: 'Capt. Hendra Gunawan'})" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                Lihat Catatan
                            </button>
                        </td>
                    </tr>

                    <!-- Row 2: DRF-2026-078 (Revision) -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-5 font-bold text-[#0B1E36] whitespace-nowrap">
                            DRF-2026-078
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                            2 Nov &bull; 11.20 WIB
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Samudra Raya</span>
                            <span class="block text-slate-500">Doni Prasetyo</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap font-medium">
                            Oiler
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                Perlu Revisi
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate">
                            Masa berlaku paspor sisa kurang dari 6 bulan untuk rute internasional. Mohon diperbarui.
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button @click="openLog({id: 'DRF-2026-078', time: '2 Nov 2026, 11.20 WIB', kapal: 'MV Samudra Raya', kru: 'Doni Prasetyo', posisi: 'Oiler', status: 'Perlu Revisi', notes: 'Masa berlaku paspor sisa kurang dari 6 bulan untuk rute pelayaran internasional. Mohon diperbarui atau ajukan kru pengganti yang memiliki paspor aktif.', reviewer: 'Capt. Hendra Gunawan'})" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                Lihat Catatan
                            </button>
                        </td>
                    </tr>

                    <!-- Row 3: DRF-2026-075 (Approved) -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-5 font-bold text-[#0B1E36] whitespace-nowrap">
                            DRF-2026-075
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                            1 Nov &bull; 14.10 WIB
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Laut Sejahtera</span>
                            <span class="block text-slate-500">Supriyadi</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap font-medium">
                            Ship Cook
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                Disetujui
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate">
                            Sertifikasi Food Handling dan MCU fit on board. Lolos verifikasi.
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button @click="openLog({id: 'DRF-2026-075', time: '1 Nov 2026, 14.10 WIB', kapal: 'MV Laut Sejahtera', kru: 'Supriyadi', posisi: 'Ship Cook', status: 'Disetujui', notes: 'Sertifikasi Food Handling dan MCU fit onboard. Seluruh kelengkapan higienitas pelaut terverifikasi lengkap.', reviewer: 'Capt. Hendra Gunawan'})" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                Lihat Catatan
                            </button>
                        </td>
                    </tr>

                    <!-- Row 4: DRF-2026-071 (Rejected) -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-5 font-bold text-[#0B1E36] whitespace-nowrap">
                            DRF-2026-071
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                            29 Okt &bull; 09.30 WIB
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Baruna Jaya</span>
                            <span class="block text-slate-500">Wahyu Pratama</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap font-medium">
                            Deck Cadet
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                Ditolak
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate">
                            Kandidat belum menyelesaikan pelatihan BST lanjutan sesuai standar operasional klien offshore.
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button @click="openLog({id: 'DRF-2026-071', time: '29 Okt 2026, 09.30 WIB', kapal: 'MV Baruna Jaya', kru: 'Wahyu Pratama', posisi: 'Deck Cadet', status: 'Ditolak', notes: 'Kandidat belum menyelesaikan pelatihan BST lanjutan sesuai standar operasional klien offshore rig. Plotting ditolak permanen untuk voyage ini.', reviewer: 'Capt. Hendra Gunawan'})" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                Lihat Catatan
                            </button>
                        </td>
                    </tr>

                    <!-- Row 5: DRF-2026-068 (Approved) -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-5 font-bold text-[#0B1E36] whitespace-nowrap">
                            DRF-2026-068
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                            28 Okt &bull; 15.00 WIB
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Samudra Raya</span>
                            <span class="block text-slate-500">Rudi Hermawan</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap font-medium">
                            Chief Engineer
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                Disetujui
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate">
                            Penggantian rotasi reguler disetujui tanpa catatan khusus.
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button @click="openLog({id: 'DRF-2026-068', time: '28 Okt 2026, 15.00 WIB', kapal: 'MV Samudra Raya', kru: 'Rudi Hermawan', posisi: 'Chief Engineer', status: 'Disetujui', notes: 'Penggantian rotasi reguler disetujui tanpa catatan khusus. Telah diverifikasi seluruh izin kerja mesin kapal.', reviewer: 'Capt. Hendra Gunawan'})" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                Lihat Catatan
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal: Detail Log Review -->
    <div x-cloak x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto bg-black/60 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Catatan & Riwayat Review Plotting</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <template x-if="selectedLog">
                <div class="space-y-3">
                    <div class="bg-slate-50 p-4 rounded-xl text-xs space-y-2 border border-slate-200">
                        <div class="flex justify-between"><span class="text-slate-500">ID Draf:</span><span class="font-bold text-[#0B1E36]" x-text="selectedLog.id"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Waktu Ditinjau:</span><span class="font-medium text-slate-800" x-text="selectedLog.time"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Kapal:</span><span class="font-bold text-slate-900" x-text="selectedLog.kapal"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Kru Terplot:</span><span class="font-bold text-slate-900" x-text="selectedLog.kru + ' (' + selectedLog.posisi + ')'"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Pemeriksa:</span><span class="font-bold text-slate-800" x-text="selectedLog.reviewer"></span></div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">Hasil Keputusan:</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold" :class="{
                                'bg-emerald-100 text-emerald-800': selectedLog.status === 'Disetujui',
                                'bg-amber-100 text-amber-800': selectedLog.status === 'Perlu Revisi',
                                'bg-rose-100 text-rose-800': selectedLog.status === 'Ditolak'
                            }" x-text="selectedLog.status"></span>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-4 rounded-xl text-xs border border-slate-200">
                        <span class="font-bold text-slate-900 block mb-1">Catatan Resmi Manager:</span>
                        <p class="text-slate-700 leading-relaxed italic" x-text="'&ldquo;' + selectedLog.notes + '&rdquo;'"></p>
                    </div>
                </div>
            </template>

            <div class="flex items-center justify-end pt-3 border-t border-slate-100">
                <button @click="showModal = false" class="px-4 py-2 text-xs font-semibold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-lg transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</main>
@endsection

