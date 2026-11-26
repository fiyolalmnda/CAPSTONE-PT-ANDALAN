@extends('layouts.dashboard')

@section('title', 'Riwayat Review Manager | PT Andalan')
@section('page-title', 'Riwayat Review Manager')
@section('page-subtitle', 'Rekam jejak keputusan persetujuan dan permintaan revisi plotting kru beserta catatan')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        filterDecision: 'semua',
        filterMonth: 'semua',
        searchQuery: '',
        showModal: false,
        selectedLog: null,

        logs: [
            {
                kapal: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Kalimantan',
                jenis: 'Pergantian Kru',
                status: 'Disetujui',
                decidedAt: '02 November 2026, 16:45 WIB',
                bulan: '11',
                notes: 'Sertifikasi STCW dan MCU telah lengkap dan valid. Diteruskan ke Crewing Executive.',
                crews: [
                    { tipe: 'Pergantian', posisi: '3rd Officer', kruNaik: 'Hendra Saputra', kruTurun: 'Agus Wijaya', alasan: 'Selesai Kontrak', dokumen: 'CoC, MCU, Buku Pelaut Valid' }
                ]
            },
            {
                kapal: 'MV Samudra Raya',
                pelabuhan: 'Pelabuhan Banyuwangi',
                jenis: 'Pergantian Kru',
                status: 'Perlu Revisi',
                decidedAt: '02 November 2026, 11:20 WIB',
                bulan: '11',
                notes: 'Masa berlaku paspor sisa kurang dari 6 bulan untuk rute pelayaran internasional. Mohon diperbarui atau ajukan kru pengganti yang memiliki paspor aktif.',
                crews: [
                    { tipe: 'Pergantian', posisi: 'Oiler', kruNaik: 'Doni Prasetyo', kruTurun: 'Dedi Kurniawan', alasan: 'Rotasi Reguler', dokumen: 'Paspor < 6 Bulan' }
                ]
            },
            {
                kapal: 'MV Laut Sejahtera',
                pelabuhan: 'Pelabuhan Tanjung Priok',
                jenis: 'Formasi Penuh (Onboard)',
                status: 'Disetujui',
                decidedAt: '01 November 2026, 14:10 WIB',
                bulan: '11',
                notes: '',
                crews: [
                    { tipe: 'Onboard', posisi: 'Ship Cook', kruNaik: 'Supriyadi', kruTurun: '-', alasan: 'Penugasan Onboard', dokumen: 'Food Handling & MCU Fit Valid' },
                    { tipe: 'Onboard', posisi: 'Able Seaman', kruNaik: 'Budi Santoso', kruTurun: '-', alasan: 'Penugasan Onboard', dokumen: 'COP AB & MCU Fit Valid' }
                ]
            },
            {
                kapal: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Kalimantan',
                jenis: 'Penambahan Kru (Onboard)',
                status: 'Perlu Revisi',
                decidedAt: '29 Oktober 2026, 09:30 WIB',
                bulan: '10',
                notes: 'Kandidat belum menyelesaikan pelatihan BST lanjutan sesuai standar operasional klien offshore rig. Mohon ajukan kandidat yang sudah memiliki sertifikat lengkap.',
                crews: [
                    { tipe: 'Onboard', posisi: 'Deck Cadet', kruNaik: 'Wahyu Pratama', kruTurun: '-', alasan: 'Penugasan Cadet', dokumen: 'BST Lanjutan Belum Ada' }
                ]
            },
            {
                kapal: 'MV Samudra Raya',
                pelabuhan: 'Pelabuhan Banyuwangi',
                jenis: 'Pergantian Kru',
                status: 'Disetujui',
                decidedAt: '28 Oktober 2026, 15:00 WIB',
                bulan: '10',
                notes: 'Penggantian rotasi reguler disetujui, izin kerja mesin kapal sudah terverifikasi.',
                crews: [
                    { tipe: 'Pergantian', posisi: 'Chief Engineer', kruNaik: 'Rudi Hermawan', kruTurun: 'Bambang Sudibyo', alasan: 'Rotasi Reguler', dokumen: 'CoC ATT-I & MCU Valid' }
                ]
            }
        ],

        get filteredLogs() {
            return this.logs.filter(l => {
                const q = this.searchQuery.toLowerCase();
                const matchSearch = q === '' ||
                    l.kapal.toLowerCase().includes(q) ||
                    l.pelabuhan.toLowerCase().includes(q) ||
                    (l.notes && l.notes.toLowerCase().includes(q)) ||
                    l.crews.some(c => c.kruNaik.toLowerCase().includes(q) || c.kruTurun.toLowerCase().includes(q) || c.posisi.toLowerCase().includes(q));
                const matchDecision = this.filterDecision === 'semua' || l.status === this.filterDecision;
                const matchMonth = this.filterMonth === 'semua' || l.bulan === this.filterMonth;
                return matchSearch && matchDecision && matchMonth;
            });
        },

        resetFilter() {
            this.filterDecision = 'semua';
            this.filterMonth = 'semua';
            this.searchQuery = '';
        },

        openLog(log) {
            this.selectedLog = log;
            this.showModal = true;
        }
    }">

        <!-- 3 Metric Cards (Konsisten dengan Roster; tanpa Ditolak) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Total Draf Direview</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">38</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Seluruh armada PT Andalan</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Disetujui &amp; Diteruskan</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5">32</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Diteruskan ke Crewing Executive</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">Perlu Revisi</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5">6</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1">Dikembalikan ke Staff Crewing</span>
            </div>
        </div>

        <!-- STANDALONE RIWAYAT REVIEW CARD (Konsisten dengan Review Plotting & Roster) -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <!-- Toolbar Pencarian & Filter Terpadu -->
            <div class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
                <!-- Search Input -->
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari kapal, nama kru, atau catatan..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <!-- Filter Dropdowns -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Keputusan:</span>
                        <select x-model="filterDecision" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Keputusan</option>
                            <option value="Disetujui">Disetujui</option>
                            <option value="Perlu Revisi">Perlu Revisi</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Bulan:</span>
                        <select x-model="filterMonth" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Bulan</option>
                            <option value="11">November 2026</option>
                            <option value="10">Oktober 2026</option>
                        </select>
                    </div>

                    <button @click="resetFilter()"
                        class="px-3.5 py-2 text-xs text-rose-600 hover:text-rose-700 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 rounded-xl font-bold shadow-sm transition cursor-pointer">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Standalone Table Container -->
            <div class="p-4 sm:p-6 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-[11px] border-collapse">
                            <thead>
                                <tr class="bg-[#0B1E36] border-b border-slate-900 text-[9px] font-bold uppercase tracking-wider text-white">
                                    <th class="py-3 px-4 w-10 text-center">NO</th>
                                    <th class="py-3 px-4">KAPAL &amp; PELABUHAN</th>
                                    <th class="py-3 px-4">PENGAJUAN KRU</th>
                                    <th class="py-3 px-4">KEPUTUSAN &amp; WAKTU</th>
                                    <th class="py-3 px-4">CATATAN</th>
                                    <th class="py-3 px-5 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                <template x-for="(log, idx) in filteredLogs" :key="idx">
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3.5 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="log.kapal"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5" x-text="log.pelabuhan"></div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="log.jenis"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5" x-text="log.crews.length + ' Kru Diajukan'"></div>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <div class="font-semibold text-slate-800" x-text="log.status"></div>
                                            <div class="text-[10px] text-slate-500 mt-0.5" x-text="log.decidedAt"></div>
                                        </td>
                                        <td class="py-3.5 px-4 text-slate-600 max-w-xs">
                                            <span x-text="log.notes || '-'"></span>
                                        </td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            <button @click="openLog(log)"
                                                class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm cursor-pointer">
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredLogs.length === 0">
                                    <td colspan="6" class="py-8 text-center text-slate-400 font-medium">Tidak ada riwayat review yang sesuai filter.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail Riwayat Review -->
        <template x-teleport="body">
            <div x-cloak x-show="showModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl border border-slate-200 overflow-hidden my-auto"
                    @click.outside="showModal = false">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-slate-900" x-text="'Detail Riwayat Review: ' + (selectedLog ? selectedLog.kapal : '')"></h3>
                            <p class="text-xs text-slate-500 mt-0.5" x-text="selectedLog ? (selectedLog.pelabuhan + ' • Diputuskan: ' + selectedLog.decidedAt) : ''"></p>
                        </div>
                        <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-700 max-h-[70vh] overflow-y-auto" x-if="selectedLog">
                        <div class="grid grid-cols-2 gap-3 p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Status Keputusan:</span>
                                <strong class="text-slate-900" x-text="selectedLog.status"></strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Waktu Keputusan:</span>
                                <strong class="text-slate-900" x-text="selectedLog.decidedAt"></strong>
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <h5 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Daftar Nama Kru Diajukan</h5>
                            <template x-for="(c, idx) in selectedLog.crews" :key="idx">
                                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-[#0B1E36]" x-text="'No. ' + (idx + 1) + ' — ' + c.posisi"></span>
                                        <span class="text-[11px] font-semibold text-slate-600" x-text="c.tipe"></span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                                        <div>
                                            <span class="text-slate-400 block text-[10px]">Nama Kru Naik (Onboard):</span>
                                            <strong class="text-slate-900" x-text="c.kruNaik"></strong>
                                        </div>
                                        <div x-show="c.kruTurun && c.kruTurun !== '-'">
                                            <span class="text-slate-400 block text-[10px]">Kru Digantikan (Offboard):</span>
                                            <strong class="text-slate-800" x-text="c.kruTurun"></strong>
                                        </div>
                                    </div>
                                    <div class="text-[11px] text-slate-600 pt-1 border-t border-slate-200/70">
                                        <span class="font-semibold text-slate-700">Keterangan:</span> <span x-text="c.alasan"></span>
                                        &bull; <span class="font-semibold text-slate-700">Dokumen:</span> <span x-text="c.dokumen"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                            <span class="font-bold text-slate-800 block text-[11px]">Catatan Keputusan Manager:</span>
                            <p class="text-[11px] text-slate-600 mt-0.5" x-text="selectedLog.notes || 'Tidak ada catatan tambahan.'"></p>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-white border-t border-slate-100 flex justify-end">
                        <button @click="showModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </main>
@endsection
