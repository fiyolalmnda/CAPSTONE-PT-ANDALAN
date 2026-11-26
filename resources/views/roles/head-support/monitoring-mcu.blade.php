@extends('layouts.dashboard')

@section('title', 'Monitoring Kru - Head of Support Service | PT Andalan')
@section('page-title', 'Monitoring Penugasan Kru')
@section('page-subtitle', 'Pantau lokasi kapal penugasan kru saat ini, jadwal tanggal offboard, serta kelengkapan operasional pelaut.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        searchQuery: '',
        filterKapal: 'semua',
        filterPelabuhan: 'semua',
        filterStatus: 'semua',
        showDetailModal: false,
        selectedCrew: null,

        crews: [
            {
                no: 1,
                nama: 'Andi Pratama',
                jabatan: 'Mualim II (Second Officer)',
                noBukuPelaut: 'SB-IDN-102933',
                kapal: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Kalimantan',
                tglOnboard: '15 Mei 2026',
                tglOffboard: '20 November 2026',
                durasiKontrak: '6 Bulan',
                status: 'Overstay (5 Hari)',
                mcuStatus: 'Fit to Sea Duty (Berlaku s/d 14 Januari 2027)',
                catatan: 'Menunggu kedatangan kru pengganti di Pelabuhan Kalimantan.'
            },
            {
                no: 2,
                nama: 'Budi Santoso',
                jabatan: 'Oiler',
                noBukuPelaut: 'SB-IDN-449102',
                kapal: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Kalimantan',
                tglOnboard: '16 Mei 2026',
                tglOffboard: '21 November 2026',
                durasiKontrak: '6 Bulan',
                status: 'Overstay (4 Hari)',
                mcuStatus: 'Fit to Sea Duty (Berlaku s/d 12 September 2027)',
                catatan: 'Sudah dijadwalkan rotasi bersama tim engine.'
            },
            {
                no: 3,
                nama: 'Rizky Hidayat',
                jabatan: 'Masinis III (Third Engineer)',
                noBukuPelaut: 'SB-IDN-203843',
                kapal: 'MV Samudra Raya',
                pelabuhan: 'Pelabuhan Banyuwangi',
                tglOnboard: '22 Mei 2026',
                tglOffboard: '22 November 2026',
                durasiKontrak: '6 Bulan',
                status: 'Overstay (3 Hari)',
                mcuStatus: 'Fit to Sea Duty (Berlaku s/d 02 Desember 2026)',
                catatan: 'Menunggu sandar kapal di Pelabuhan Banyuwangi.'
            },
            {
                no: 4,
                nama: 'Ahmad Fauzan',
                jabatan: 'Chief Officer',
                noBukuPelaut: 'SB-IDN-774129',
                kapal: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Tanjung Priok',
                tglOnboard: '10 Juni 2026',
                tglOffboard: '10 Desember 2026',
                durasiKontrak: '6 Bulan',
                status: 'Mendekati Offboard',
                mcuStatus: 'Fit to Sea Duty (Berlaku s/d 03 November 2027)',
                catatan: 'Jadwal crew change sudah masuk plotting Staff Crewing.'
            },
            {
                no: 5,
                nama: 'Capt. Surya Darmawan',
                jabatan: 'Nahkoda (Master)',
                noBukuPelaut: 'SB-IDN-109281',
                kapal: 'MV Laut Sejahtera',
                pelabuhan: 'Pelabuhan Tanjung Priok',
                tglOnboard: '01 Juli 2026',
                tglOffboard: '01 Januari 2027',
                durasiKontrak: '6 Bulan',
                status: 'Onboard Aktif',
                mcuStatus: 'Fit to Sea Duty (Berlaku s/d 20 Mei 2028)',
                catatan: 'Bertugas penuh rute Tanjung Priok - Kalimantan.'
            },
            {
                no: 6,
                nama: 'Dedi Kurniawan',
                jabatan: 'Oiler',
                noBukuPelaut: 'SB-IDN-304106',
                kapal: 'MV Samudra Raya',
                pelabuhan: 'Pelabuhan Banyuwangi',
                tglOnboard: '15 Juli 2026',
                tglOffboard: '15 Januari 2027',
                durasiKontrak: '6 Bulan',
                status: 'Onboard Aktif',
                mcuStatus: 'Fit to Sea Duty (Berlaku s/d 19 Maret 2029)',
                catatan: 'Seluruh sertifikat dan dokumen dalam kondisi aktif.'
            }
        ],

        get filteredCrews() {
            return this.crews.filter(c => {
                const q = this.searchQuery.toLowerCase();
                const matchSearch = q === '' ||
                    c.nama.toLowerCase().includes(q) ||
                    c.jabatan.toLowerCase().includes(q) ||
                    c.kapal.toLowerCase().includes(q) ||
                    c.pelabuhan.toLowerCase().includes(q);
                const matchKapal = this.filterKapal === 'semua' || c.kapal === this.filterKapal;
                const matchPelabuhan = this.filterPelabuhan === 'semua' || c.pelabuhan === this.filterPelabuhan;
                const matchStatus = this.filterStatus === 'semua' ||
                    (this.filterStatus === 'overstay' && c.status.includes('Overstay')) ||
                    (this.filterStatus === 'mendekati' && c.status === 'Mendekati Offboard') ||
                    (this.filterStatus === 'aktif' && c.status === 'Onboard Aktif');
                return matchSearch && matchKapal && matchPelabuhan && matchStatus;
            });
        },

        resetFilter() {
            this.searchQuery = '';
            this.filterKapal = 'semua';
            this.filterPelabuhan = 'semua';
            this.filterStatus = 'semua';
        },

        openDetail(crew) {
            this.selectedCrew = crew;
            this.showDetailModal = true;
        }
    }">

        <!-- 4 KPI Summary Cards (Konsisten dengan Roster) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Total Kru Onboard</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">128</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Tersebar di seluruh armada aktif</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Onboard Normal</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5">117</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Masa kontrak berjalan normal</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">Mendekati Offboard</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5">8</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1">Jadwal turun dalam &le; 30 hari</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-rose-700 font-bold uppercase tracking-wider block">Kru Overstay</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-rose-600 mt-1.5">3</div>
                <span class="text-[11px] text-rose-500 font-medium block mt-1">Melewati batas tanggal offboard</span>
            </div>
        </div>

        <!-- Standalone Table Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <!-- Toolbar Pencarian & Filter -->
            <div class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama kru, jabatan, kapal, atau pelabuhan..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Kapal:</span>
                        <select x-model="filterKapal" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Kapal</option>
                            <option value="MV Baruna Jaya">MV Baruna Jaya</option>
                            <option value="MV Samudra Raya">MV Samudra Raya</option>
                            <option value="MV Laut Sejahtera">MV Laut Sejahtera</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Pelabuhan:</span>
                        <select x-model="filterPelabuhan" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Pelabuhan</option>
                            <option value="Pelabuhan Tanjung Priok">Pelabuhan Tanjung Priok</option>
                            <option value="Pelabuhan Kalimantan">Pelabuhan Kalimantan</option>
                            <option value="Pelabuhan Banyuwangi">Pelabuhan Banyuwangi</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Status:</span>
                        <select x-model="filterStatus" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Status</option>
                            <option value="overstay">Overstay</option>
                            <option value="mendekati">Mendekati Offboard</option>
                            <option value="aktif">Onboard Aktif</option>
                        </select>
                    </div>

                    <button @click="resetFilter()"
                        class="px-3.5 py-2 text-xs text-rose-600 hover:text-rose-700 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 rounded-xl font-bold shadow-sm transition cursor-pointer">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Table Container -->
            <div class="p-4 sm:p-6 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-[11px] text-left border-collapse">
                            <thead>
                                <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                    <th class="py-3 px-4 w-10 text-center">NO</th>
                                    <th class="py-3 px-4">NAMA KRU &amp; JABATAN</th>
                                    <th class="py-3 px-4">KAPAL SAAT INI</th>
                                    <th class="py-3 px-4">PELABUHAN</th>
                                    <th class="py-3 px-4">TANGGAL ONBOARD</th>
                                    <th class="py-3 px-4">TANGGAL OFFBOARD</th>
                                    <th class="py-3 px-4">STATUS</th>
                                    <th class="py-3 px-5 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                <template x-for="(crew, idx) in filteredCrews" :key="crew.no">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-3.5 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="crew.nama"></div>
                                            <div class="text-[11px] text-slate-600 mt-0.5" x-text="crew.jabatan"></div>
                                            <div class="text-[10px] text-slate-400 font-mono" x-text="crew.noBukuPelaut"></div>
                                        </td>
                                        <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap" x-text="crew.kapal"></td>
                                        <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap" x-text="crew.pelabuhan"></td>
                                        <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap" x-text="crew.tglOnboard"></td>
                                        <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap" x-text="crew.tglOffboard"></td>
                                        <td class="py-3.5 px-4 whitespace-nowrap font-semibold"
                                            :class="crew.status.includes('Overstay') ? 'text-rose-600' : 'text-slate-700'"
                                            x-text="crew.status"></td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            <button @click="openDetail(crew)"
                                                class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold text-[11px] transition cursor-pointer">
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredCrews.length === 0">
                                    <td colspan="8" class="py-8 text-center text-slate-400 font-medium">Tidak ada data penugasan kru yang sesuai filter.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail Informasi Kru & Penugasan -->
        <template x-teleport="body">
            <div x-cloak x-show="showDetailModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto"
                    @click.outside="showDetailModal = false">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-slate-900" x-text="selectedCrew ? selectedCrew.nama : ''"></h4>
                            <p class="text-xs text-slate-500 mt-0.5" x-text="selectedCrew ? (selectedCrew.jabatan + ' • ' + selectedCrew.noBukuPelaut) : ''"></p>
                        </div>
                        <button @click="showDetailModal = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-700" x-if="selectedCrew">
                        <div class="grid grid-cols-2 gap-3 p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Kapal Saat Ini:</span>
                                <strong class="text-slate-900" x-text="selectedCrew.kapal"></strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Pelabuhan:</span>
                                <strong class="text-slate-900" x-text="selectedCrew.pelabuhan"></strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Tanggal Onboard:</span>
                                <strong class="text-slate-900" x-text="selectedCrew.tglOnboard"></strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Tanggal Offboard:</span>
                                <strong class="text-slate-900" x-text="selectedCrew.tglOffboard"></strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Durasi Kontrak:</span>
                                <strong class="text-slate-900" x-text="selectedCrew.durasiKontrak"></strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Status Penugasan:</span>
                                <strong :class="selectedCrew.status.includes('Overstay') ? 'text-rose-600' : 'text-slate-900'" x-text="selectedCrew.status"></strong>
                            </div>
                        </div>

                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Status Kesehatan (MCU):</span>
                                <strong class="text-slate-800" x-text="selectedCrew.mcuStatus"></strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Catatan Operasional:</span>
                                <p class="text-slate-700 mt-0.5" x-text="selectedCrew.catatan"></p>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-white border-t border-slate-100 flex justify-end">
                        <button @click="showDetailModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </main>
@endsection
