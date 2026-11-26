@extends('layouts.dashboard')

@section('title', 'Riwayat Mutasi - Crewing Executive | PT Andalan')
@section('page-title', 'Riwayat & Arsip Surat Mutasi')
@section('page-subtitle', 'Daftar arsip seluruh Surat Perintah Mutasi (SPM) kru kapal yang telah disahkan dan diterbitkan.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        searchQuery: '',
        selectedKapal: 'semua',
        selectedJenis: 'semua',
        selectedBulan: 'semua',
        showViewModal: false,
        selectedSpm: null,
        toastMessage: '',
        showToast: false,

        notify(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => this.showToast = false, 4000);
        },

        resetFilter() {
            this.searchQuery = '';
            this.selectedKapal = 'semua';
            this.selectedJenis = 'semua';
            this.selectedBulan = 'semua';
            this.notify('Filter riwayat mutasi berhasil direset.');
        },

        viewSurat(spm) {
            this.selectedSpm = spm;
            this.showViewModal = true;
        },

        downloadPdf(spm) {
            this.notify(`Mengunduh PDF arsip resmi: ${spm.noSurat}...`);
        },

        shareWa(spm) {
            const msg = encodeURIComponent(`Halo Yth. Sdr. ${spm.kruOn}, ini adalah salinan resmi Surat Perintah Mutasi (SPM) No: ${spm.noSurat} untuk penugasan di kapal ${spm.kapal} terhitung efektif tanggal ${spm.tglEfektif}. Harap disimpan sebagai dokumen dinas penugasan resmi.`);
            const url = `https://wa.me/${spm.waRaw}?text=${msg}`;
            window.open(url, '_blank');
            this.notify(`Membuka WhatsApp untuk mengirim salinan SPM ke ${spm.kruOn}...`);
        },

        spmList: [
            {
                noSurat: '042/SPM-AML/CREW/XI/2026',
                refPlotting: 'ROT-2026-001',
                tglSurat: '23 November 2026',
                bulan: '11',
                kapal: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Kalimantan',
                tglEfektif: '25 November 2026',
                jenisMutasi: 'Rotasi Antar Kru',
                kruOn: 'Dimas Pratama',
                jabatanOn: 'Cadet Deck',
                noBukuPelautOn: 'SB-IDN-994102',
                kruOff: 'Ardiansyah Pratama',
                jabatanOff: 'Cadet Deck',
                noBukuPelautOff: 'SB-IDN-102935',
                alasanOff: 'Selesai Masa Kontrak',
                waRaw: '6281234567801',
                statusPelaksanaan: 'Menunggu Onboard',
                statusBadge: 'amber',
                penandatangan: 'Ir. Budi Hartono',
                jabatanTtd: 'Crewing Executive & VP Marine HR'
            },
            {
                noSurat: '041/SPM-AML/CREW/XI/2026',
                refPlotting: 'ROT-2026-001',
                tglSurat: '22 November 2026',
                bulan: '11',
                kapal: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Kalimantan',
                tglEfektif: '25 November 2026',
                jenisMutasi: 'Rotasi Antar Kru',
                kruOn: 'Fajar Nugraha',
                jabatanOn: 'Able Seaman',
                noBukuPelautOn: 'SB-IDN-449102',
                kruOff: 'Rudi Hartono',
                jabatanOff: 'Able Seaman',
                noBukuPelautOff: 'SB-IDN-304104',
                alasanOff: 'Cuti Tahunan',
                waRaw: '6281234567802',
                statusPelaksanaan: 'Menunggu Onboard',
                statusBadge: 'amber',
                penandatangan: 'Ir. Budi Hartono',
                jabatanTtd: 'Crewing Executive & VP Marine HR'
            },
            {
                noSurat: '040/SPM-AML/CREW/XI/2026',
                refPlotting: 'ROT-2026-000',
                tglSurat: '15 November 2026',
                bulan: '11',
                kapal: 'MV Samudra Raya',
                pelabuhan: 'Pelabuhan Banyuwangi',
                tglEfektif: '18 November 2026',
                jenisMutasi: 'Onboard',
                kruOn: 'Capt. Haryanto',
                jabatanOn: 'Master / Captain',
                noBukuPelautOn: 'SB-IDN-110294',
                kruOff: 'Capt. Bambang S.',
                jabatanOff: 'Master / Captain',
                noBukuPelautOff: 'SB-IDN-109281',
                alasanOff: 'Rotasi Antar Armada',
                waRaw: '6281234567810',
                statusPelaksanaan: 'Selesai (Sudah Onboard)',
                statusBadge: 'emerald',
                penandatangan: 'Ir. Budi Hartono',
                jabatanTtd: 'Crewing Executive & VP Marine HR'
            },
            {
                noSurat: '039/SPM-AML/CREW/XI/2026',
                refPlotting: 'ROT-2026-005',
                tglSurat: '10 November 2026',
                bulan: '11',
                kapal: 'MV Laut Sejahtera',
                pelabuhan: 'Pelabuhan Tanjung Priok',
                tglEfektif: '14 November 2026',
                jenisMutasi: 'Rotasi Antar Kru',
                kruOn: 'Indra Permana',
                jabatanOn: 'Second Officer',
                noBukuPelautOn: 'SB-IDN-881920',
                kruOff: 'Agus Wijaya',
                jabatanOff: 'Second Officer',
                noBukuPelautOff: 'SB-IDN-102933',
                alasanOff: 'Cuti Menikah',
                waRaw: '6281234567811',
                statusPelaksanaan: 'Selesai (Sudah Onboard)',
                statusBadge: 'emerald',
                penandatangan: 'Ir. Budi Hartono',
                jabatanTtd: 'Crewing Executive & VP Marine HR'
            },
            {
                noSurat: '038/SPM-AML/CREW/X/2026',
                refPlotting: 'ROT-2026-OCT-04',
                tglSurat: '28 Oktober 2026',
                bulan: '10',
                kapal: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Kalimantan',
                tglEfektif: '01 November 2026',
                jenisMutasi: 'Offboard',
                kruOn: '-',
                jabatanOn: '-',
                noBukuPelautOn: '-',
                kruOff: 'Rian Setyawan',
                jabatanOff: 'Oiler',
                noBukuPelautOff: 'SB-IDN-304109',
                alasanOff: 'Pengunduran Diri (Resign)',
                waRaw: '6281234567812',
                statusPelaksanaan: 'Selesai (Offboard)',
                statusBadge: 'slate',
                penandatangan: 'Ir. Budi Hartono',
                jabatanTtd: 'Crewing Executive & VP Marine HR'
            },
            {
                noSurat: '037/SPM-AML/CREW/X/2026',
                refPlotting: 'ROT-2026-OCT-02',
                tglSurat: '15 Oktober 2026',
                bulan: '10',
                kapal: 'MV Samudra Raya',
                pelabuhan: 'Pelabuhan Banyuwangi',
                tglEfektif: '20 Oktober 2026',
                jenisMutasi: 'Rotasi Antar Kru',
                kruOn: 'Syamsul Bahri',
                jabatanOn: 'Chief Engineer',
                noBukuPelautOn: 'SB-IDN-330192',
                kruOff: 'Irwan Setiadi',
                jabatanOff: 'Chief Engineer',
                noBukuPelautOff: 'SB-IDN-203841',
                alasanOff: 'Pensiun Normal',
                waRaw: '6281234567813',
                statusPelaksanaan: 'Selesai (Sudah Onboard)',
                statusBadge: 'emerald',
                penandatangan: 'Ir. Budi Hartono',
                jabatanTtd: 'Crewing Executive & VP Marine HR'
            }
        ],

        get filteredSpm() {
            return this.spmList.filter(s => {
                const matchSearch = this.searchQuery === '' ||
                    s.noSurat.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    s.kapal.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    s.kruOn.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    s.kruOff.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    s.jabatanOn.toLowerCase().includes(this.searchQuery.toLowerCase());

                const matchKapal = this.selectedKapal === 'semua' || s.kapal === this.selectedKapal;
                const matchJenis = this.selectedJenis === 'semua' || s.jenisMutasi === this.selectedJenis;
                const matchBulan = this.selectedBulan === 'semua' || s.bulan === this.selectedBulan;

                return matchSearch && matchKapal && matchJenis && matchBulan;
            });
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

        <!-- KPI Summary Cards (Konsisten dengan Roster) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Total SPM Diterbitkan</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">42</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Arsip legal penugasan pelaut</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">SPM Bulan Ini</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5">4</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1">2 SPM dalam proses onboard</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Pelaut Berhasil Dimutasi</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5">38</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Handover kapal berlangsung tertib</span>
            </div>
        </div>

        <!-- Table of Mutation History (STANDALONE CARD KONSISTEN) -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div
                class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Arsip Surat Perintah Mutasi Pelaut (SPM)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar arsip dokumen SPM yang telah diterbitkan dan
                        ditandatangani secara resmi.</p>
                </div>
            </div>

            <!-- Toolbar Pencarian & Filter Terpadu (Konsisten dengan Roster & Data Kru) -->
            <div
                class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
                <!-- Search Input on Left -->
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari nomor SPM, kapal, atau nama pelaut..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <!-- All Filters strictly on the right of search -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Filter Kapal -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Kapal:</span>
                        <select x-model="selectedKapal"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Kapal</option>
                            <option value="MV Baruna Jaya">MV Baruna Jaya</option>
                            <option value="MV Samudra Raya">MV Samudra Raya</option>
                            <option value="MV Laut Sejahtera">MV Laut Sejahtera</option>
                        </select>
                    </div>

                    <!-- Filter Jenis Mutasi -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Jenis:</span>
                        <select x-model="selectedJenis"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Jenis</option>
                            <option value="Rotasi Antar Kru">Rotasi Antar Kru</option>
                            <option value="Onboard">Onboard (Naik)</option>
                            <option value="Offboard">Offboard (Turun)</option>
                        </select>
                    </div>

                    <!-- Filter Periode Bulan -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Bulan:</span>
                        <select x-model="selectedBulan"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Periode</option>
                            <option value="11">November 2026</option>
                            <option value="10">Oktober 2026</option>
                        </select>
                    </div>

                    <!-- Reset Filter -->
                    <button @click="resetFilter()"
                        class="px-3.5 py-2 text-xs text-rose-600 hover:text-rose-700 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 rounded-xl font-bold shadow-sm transition cursor-pointer"
                        title="Reset filter pencarian">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Standalone Table Container (Curved rounded-2xl dengan subtle backdrop frame) -->
            <div class="p-4 sm:p-6 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-[11px] text-left border-collapse">
                            <thead>
                                <!-- Darkened Table Header -->
                                <tr
                                    class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                    <th class="py-3 px-5">NOMOR SPM & TANGGAL</th>
                                    <th class="py-3 px-4">KAPAL & PELABUHAN</th>
                                    <th class="py-3 px-4">KRU NAIK (ONBOARD)</th>
                                    <th class="py-3 px-4">KRU TURUN (OFFBOARD)</th>
                                    <th class="py-3 px-4">JENIS MUTASI</th>
                                    <th class="py-3 px-4">STATUS PELAKSANAAN</th>
                                    <th class="py-3 px-5 text-center">AKSI DOKUMEN</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                <template x-for="spm in filteredSpm" :key="spm.noSurat">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <!-- Nomor SPM & Tanggal -->
                                        <td class="py-3.5 px-5">
                                            <div class="font-bold text-[#0B1E36] font-mono" x-text="spm.noSurat"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5"
                                                x-text="'Terbit: ' + spm.tglSurat"></div>
                                            <div class="text-[10px] text-slate-400 font-mono"
                                                x-text="'Ref: ' + spm.refPlotting"></div>
                                        </td>

                                        <!-- Kapal & Pelabuhan -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="spm.kapal"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5" x-text="spm.pelabuhan"></div>
                                            <div class="text-[10px] text-emerald-700 font-semibold mt-0.5"
                                                x-text="'Efektif: ' + spm.tglEfektif"></div>
                                        </td>

                                        <!-- Kru Naik (Onboard) -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="spm.kruOn"></div>
                                            <div class="text-[11px] text-slate-600 font-medium" x-text="spm.jabatanOn">
                                            </div>
                                            <div class="text-[10px] text-slate-400 font-mono" x-text="spm.noBukuPelautOn">
                                            </div>
                                        </td>

                                        <!-- Kru Turun (Offboard) -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="spm.kruOff"></div>
                                            <div class="text-[11px] text-slate-600 font-medium" x-text="spm.jabatanOff">
                                            </div>
                                            <div class="text-[10px] text-slate-400 font-mono" x-text="spm.noBukuPelautOff">
                                            </div>
                                        </td>

                                        <!-- Jenis Mutasi -->
                                        <td class="py-3.5 px-4">
                                            <span class="text-slate-700 font-medium" x-text="spm.jenisMutasi"></span>
                                        </td>

                                        <!-- Status Pelaksanaan -->
                                        <td class="py-3.5 px-4">
                                            <span class="font-semibold text-slate-700"
                                                x-text="spm.statusPelaksanaan"></span>
                                        </td>

                                        <!-- Aksi Dokumen -->
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button @click="viewSurat(spm)"
                                                    class="px-2 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold text-[11px] transition"
                                                    title="Lihat Surat Mutasi (Kop Resmi)">
                                                    Lihat
                                                </button>

                                                <button @click="downloadPdf(spm)"
                                                    class="px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] transition"
                                                    title="Unduh Salinan PDF">
                                                    PDF
                                                </button>

                                                <button @click="shareWa(spm)"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] shadow-sm transition"
                                                    title="Kirim Salinan via WhatsApp">
                                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766 0-3.18-2.586-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.144.39-.086s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z" />
                                                    </svg>
                                                    <span>Hubungi WA</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal View Surat Mutasi Resmi dengan Kop Surat & Stempel Digital -->
        <template x-teleport="body">
            <div x-cloak x-show="showViewModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5 w-screen h-screen min-h-screen"
                style="display: none;">
                <div class="bg-white w-full max-w-3xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto"
                    @click.outside="showViewModal = false">

                    <!-- Modal Header Toolbar -->
                    <div class="px-6 py-4.5 bg-white border-b border-slate-100 flex items-center justify-between shrink-0">
                        <div class="flex items-center gap-2.5">
                            <span class="font-bold text-sm text-slate-900">Pratinjau Dokumen Resmi Arsip SPM</span>
                            <span
                                class="text-xs font-mono font-bold text-slate-700 bg-slate-100 px-2.5 py-0.5 rounded-lg border border-slate-200"
                                x-text="selectedSpm ? selectedSpm.noSurat : ''"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="showViewModal = false"
                                class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                        </div>
                    </div>

                    <!-- Letter Body with Kop Surat -->
                    <div class="p-6 sm:p-8 space-y-4 max-h-[80vh] overflow-y-auto" x-if="selectedSpm">
                        <!-- Kop Surat Resmi -->
                        <div class="border-b-2 border-slate-900 pb-3 mb-1">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-14 h-14 rounded-xl bg-[#0B1E36] flex items-center justify-center text-white shrink-0 shadow-sm">
                                    <svg class="w-8 h-8 text-cyan-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4M3 19c2 0 3-1 4.5-1s2.5 1 4.5 1 3-1 4.5-1 2.5 1 4.5 1" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h1 class="text-base sm:text-lg font-black text-slate-900 uppercase tracking-wider">PT
                                        ANDALAN MARITIM LOGISTIK</h1>
                                    <p class="text-[11px] font-semibold text-slate-600">DIVISI CREW MANAGEMENT & MARINE
                                        HUMAN RESOURCES</p>
                                    <p class="text-[10px] text-slate-500 mt-0.5 leading-tight">
                                        Gedung Graha Maritim Lt. 8, Jl. Pelabuhan Utama No. 45, Tanjung Priok, Jakarta Utara
                                        14310<br>
                                        Telp: (021) 4390-8821 | Email: crewing.executive@andalanmaritim.co.id
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-slate-900 mb-4"></div>

                        <!-- Judul Dokumen -->
                        <div class="text-center my-3 space-y-1">
                            <h2
                                class="text-sm sm:text-base font-extrabold text-slate-900 tracking-wide underline uppercase">
                                SURAT PERINTAH MUTASI PELAUT (SPM)
                            </h2>
                            <div class="text-xs font-mono font-bold text-slate-700"
                                x-text="'Nomor: ' + selectedSpm.noSurat"></div>
                        </div>

                        <!-- Text Narasi Surat -->
                        <div class="text-xs text-slate-800 space-y-3 leading-relaxed">
                            <p>
                                Berdasarkan kebutuhan operasional pelayaran armada PT Andalan Maritim Logistik dan usulan
                                plotting <strong x-text="selectedSpm.refPlotting"></strong>, Manajemen Crewing dan Direksi
                                dengan ini menetapkan mutasi dinas bagi personil pelaut:
                            </p>

                            <div
                                class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Nama Kru Naik (Onboard):</span>
                                    <strong class="text-slate-900 text-sm" x-text="selectedSpm.kruOn"></strong>
                                    <div class="text-slate-600 font-semibold" x-text="selectedSpm.jabatanOn"></div>
                                    <div class="text-[10px] text-slate-400 font-mono"
                                        x-text="'Buku Pelaut: ' + selectedSpm.noBukuPelautOn"></div>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Kru Turun (Offboard):</span>
                                    <strong class="text-slate-900 text-sm" x-text="selectedSpm.kruOff"></strong>
                                    <div class="text-slate-600 font-semibold" x-text="selectedSpm.jabatanOff"></div>
                                    <div class="text-[10px] text-slate-400 font-mono"
                                        x-text="'Buku Pelaut: ' + selectedSpm.noBukuPelautOff"></div>
                                </div>
                            </div>

                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Kapal Penugasan:</span>
                                    <strong class="text-slate-900" x-text="selectedSpm.kapal"></strong>
                                    <div class="text-slate-500 text-[11px]" x-text="selectedSpm.pelabuhan"></div>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Tanggal Efektif Onboard:</span>
                                    <strong class="text-emerald-700" x-text="selectedSpm.tglEfektif"></strong>
                                    <div class="text-slate-500 text-[11px]" x-text="'Jenis: ' + selectedSpm.jenisMutasi">
                                    </div>
                                </div>
                            </div>

                            <p class="text-[11px] text-slate-600">
                                Surat mutasi ini diterbitkan untuk dilaksanakan dengan penuh rasa tanggung jawab sesuai
                                etika kemaritiman dan ISM Code keselamatan pelayaran.
                            </p>
                        </div>

                        <!-- Tanda Tangan Digital & Stempel -->
                        <div class="pt-6 border-t border-slate-200 flex items-end justify-between">
                            <div class="text-[10px] text-slate-400">
                                Arsip Dokumen Legal Divisi Crewing PT Andalan Maritim Logistik.
                            </div>
                            <div class="text-center relative pr-4">
                                <div class="text-[11px] text-slate-600 mb-1" x-text="'Jakarta, ' + selectedSpm.tglSurat">
                                </div>
                                <div class="text-[11px] font-bold text-slate-800">PT ANDALAN MARITIM LOGISTIK</div>

                                <!-- Stempel & Signature -->
                                <div class="h-20 flex items-center justify-center relative my-1">
                                    <div
                                        class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-20 h-20 rounded-full border-2 border-cyan-600/70 text-cyan-700/80 flex flex-col items-center justify-center font-bold text-[8px] rotate-[-12deg] pointer-events-none uppercase tracking-tighter shadow-xs">
                                        <span>PT ANDALAN</span>
                                        <span class="text-[6px]">MARITIM LOGISTIK</span>
                                        <span class="text-[7px] text-cyan-800">★ DISAHKAN ★</span>
                                        <span class="text-[6px]">CREW DEPT.</span>
                                    </div>
                                    <div class="text-indigo-900 font-serif italic text-lg font-bold tracking-wider select-none relative z-10"
                                        style="font-family: 'Brush Script MT', cursive, sans-serif;">
                                        Budi Hartono
                                    </div>
                                </div>

                                <div class="text-xs font-bold text-slate-900 underline" x-text="selectedSpm.penandatangan">
                                </div>
                                <div class="text-[10px] text-slate-500 font-semibold" x-text="selectedSpm.jabatanTtd"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="px-6 py-4 bg-white border-t border-slate-100 flex items-center justify-end shrink-0">
                        <button @click="showViewModal = false"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </main>
@endsection