@extends('layouts.dashboard')

@section('title', 'Pembuatan Surat Mutasi - Crewing Executive | PT Andalan')
@section('page-title', 'Pembuatan Surat Mutasi Kru')
@section('page-subtitle', 'Penerbitan Surat Perintah Mutasi (SPM) resmi direksi untuk penugasan, rotasi, dan pergantian kru armada.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        // Form model
        refPlotting: 'ROT-2026-001',
        noSurat: '042/SPM-AML/CREW/XI/2026',
        tglSurat: '2026-11-23',
        jenisMutasi: 'Rotasi Antar Kru (Crew Change)',
        namaKapal: 'MV Baruna Jaya',
        pelabuhanHandover: 'Pelabuhan Kalimantan',
        tglEfektif: '2026-11-25',
        penandatangan: 'Ir. Budi Hartono',
        jabatanPenandatangan: 'Crewing Executive',
        catatanKhusus: 'Kru yang ditugaskan wajib melapor kepada Master/Captain kapal paling lambat 6 jam sebelum jadwal keberangkatan kapal dan membawa dokumen pelaut asli (Buku Pelaut, MCU Fit, BST, Paspor).',

        masterCrew: [
            { nama: 'Dimas Pratama', jabatan: 'Cadet Deck', noBukuPelaut: 'SB-IDN-994102' },
            { nama: 'Ardiansyah Pratama', jabatan: 'Cadet Deck', noBukuPelaut: 'SB-IDN-102935' },
            { nama: 'Fajar Nugraha', jabatan: 'Able Seaman', noBukuPelaut: 'SB-IDN-449102' },
            { nama: 'Rudi Hartono', jabatan: 'Able Seaman', noBukuPelaut: 'SB-IDN-304104' },
            { nama: 'Rizky Maulana', jabatan: 'Second Engineer', noBukuPelaut: 'SB-IDN-772183' },
            { nama: 'Hendra Wijaya', jabatan: 'Second Engineer', noBukuPelaut: 'SB-IDN-203843' },
            { nama: 'Wahyu Hidayat', jabatan: 'Oiler', noBukuPelaut: 'SB-IDN-331049' },
            { nama: 'Dedi Kurniawan', jabatan: 'Oiler', noBukuPelaut: 'SB-IDN-304106' },
            { nama: 'Irfan Setiawan', jabatan: 'Chief Officer', noBukuPelaut: 'SB-IDN-661920' },
            { nama: 'Ahmad Fauzan', jabatan: 'Chief Officer', noBukuPelaut: 'SB-IDN-102932' },
            { nama: 'Budi Santoso', jabatan: 'Bosun', noBukuPelaut: 'SB-IDN-552910' },
            { nama: 'Joko Susilo', jabatan: 'Bosun', noBukuPelaut: 'SB-IDN-304103' },
            { nama: 'Andi Pratama', jabatan: 'Second Officer', noBukuPelaut: 'SB-IDN-102933' },
            { nama: 'Capt. Surya Darmawan', jabatan: 'Nahkoda (Master)', noBukuPelaut: 'SB-IDN-109281' },
            { nama: 'Eko Prasetyo', jabatan: 'Third Engineer', noBukuPelaut: 'SB-IDN-203844' }
        ],

        // Kru List for SPM
        kruList: [
            {
                namaOn: 'Dimas Pratama',
                jabatanOn: 'Cadet Deck',
                noBukuPelautOn: 'SB-IDN-994102',
                mcuStatus: 'Fit for Sea Duty (Exp. 14 Agustus 2027)',
                namaOff: 'Ardiansyah Pratama',
                jabatanOff: 'Cadet Deck',
                noBukuPelautOff: 'SB-IDN-102935',
                alasanOff: 'Selesai Masa Kontrak (Offboard)'
            },
            {
                namaOn: 'Fajar Nugraha',
                jabatanOn: 'Able Seaman',
                noBukuPelautOn: 'SB-IDN-449102',
                mcuStatus: 'Fit for Sea Duty (Exp. 22 Mei 2027)',
                namaOff: 'Rudi Hartono',
                jabatanOff: 'Able Seaman',
                noBukuPelautOff: 'SB-IDN-304104',
                alasanOff: 'Cuti Tahunan (Offboard)'
            }
        ],

        onSelectCrewOn(idx, nama) {
            const found = this.masterCrew.find(c => c.nama === nama);
            if (found) {
                this.kruList[idx].namaOn = found.nama;
                this.kruList[idx].jabatanOn = found.jabatan;
                this.kruList[idx].noBukuPelautOn = found.noBukuPelaut;
            }
        },

        onSelectCrewOff(idx, nama) {
            const found = this.masterCrew.find(c => c.nama === nama);
            if (found) {
                this.kruList[idx].namaOff = found.nama;
                this.kruList[idx].jabatanOff = found.jabatan;
                this.kruList[idx].noBukuPelautOff = found.noBukuPelaut;
            }
        },

        // UI state
        showSuccessModal: false,
        showPrintModal: false,
        toastMessage: '',
        showToast: false,

        notify(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => this.showToast = false, 4000);
        },

        loadPlottingTemplate(val) {
            if (val === 'ROT-2026-001') {
                this.namaKapal = 'MV Baruna Jaya';
                this.pelabuhanHandover = 'Pelabuhan Kalimantan';
                this.tglEfektif = '2026-11-25';
                this.noSurat = '042/SPM-AML/CREW/XI/2026';
                this.kruList = [
                    { namaOn: 'Dimas Pratama', jabatanOn: 'Cadet Deck', noBukuPelautOn: 'SB-IDN-994102', mcuStatus: 'Fit for Sea Duty', namaOff: 'Ardiansyah Pratama', jabatanOff: 'Cadet Deck', noBukuPelautOff: 'SB-IDN-102935', alasanOff: 'Selesai Kontrak' },
                    { namaOn: 'Fajar Nugraha', jabatanOn: 'Able Seaman', noBukuPelautOn: 'SB-IDN-449102', mcuStatus: 'Fit for Sea Duty', namaOff: 'Rudi Hartono', jabatanOff: 'Able Seaman', noBukuPelautOff: 'SB-IDN-304104', alasanOff: 'Cuti Tahunan' }
                ];
                this.notify('Template usulan ROT-2026-001 MV Baruna Jaya dimuat.');
            } else if (val === 'ROT-2026-002') {
                this.namaKapal = 'MV Samudra Raya';
                this.pelabuhanHandover = 'Pelabuhan Banyuwangi';
                this.tglEfektif = '2026-11-28';
                this.noSurat = '043/SPM-AML/CREW/XI/2026';
                this.kruList = [
                    { namaOn: 'Rizky Maulana', jabatanOn: 'Second Engineer', noBukuPelautOn: 'SB-IDN-772183', mcuStatus: 'Fit for Sea Duty', namaOff: 'Hendra Wijaya', jabatanOff: 'Second Engineer', noBukuPelautOff: 'SB-IDN-203843', alasanOff: 'Rotasi Rutin' },
                    { namaOn: 'Wahyu Hidayat', jabatanOn: 'Oiler', noBukuPelautOn: 'SB-IDN-331049', mcuStatus: 'Fit for Sea Duty', namaOff: 'Dedi Kurniawan', jabatanOff: 'Oiler', noBukuPelautOff: 'SB-IDN-304106', alasanOff: 'Masa Kontrak Berakhir' }
                ];
                this.notify('Template usulan ROT-2026-002 MV Samudra Raya dimuat.');
            } else if (val === 'ROT-2026-003') {
                this.namaKapal = 'MV Laut Sejahtera';
                this.pelabuhanHandover = 'Pelabuhan Tanjung Priok';
                this.tglEfektif = '2026-12-02';
                this.noSurat = '044/SPM-AML/CREW/XII/2026';
                this.kruList = [
                    { namaOn: 'Irfan Setiawan', jabatanOn: 'Chief Officer', noBukuPelautOn: 'SB-IDN-661920', mcuStatus: 'Fit for Sea Duty', namaOff: 'Ahmad Fauzan', jabatanOff: 'Chief Officer', noBukuPelautOff: 'SB-IDN-102932', alasanOff: 'Promosi / Mutasi' },
                    { namaOn: 'Budi Santoso', jabatanOn: 'Bosun', noBukuPelautOn: 'SB-IDN-552910', mcuStatus: 'Fit for Sea Duty', namaOff: 'Joko Susilo', jabatanOff: 'Bosun', noBukuPelautOff: 'SB-IDN-304103', alasanOff: 'Cuti Sakit' }
                ];
                this.notify('Template usulan ROT-2026-003 MV Laut Sejahtera dimuat.');
            }
        },

        addKruRow() {
            const first = this.masterCrew[0];
            const second = this.masterCrew[1];
            this.kruList.push({
                namaOn: first.nama,
                jabatanOn: first.jabatan,
                noBukuPelautOn: first.noBukuPelaut,
                mcuStatus: 'Fit for Sea Duty',
                namaOff: second.nama,
                jabatanOff: second.jabatan,
                noBukuPelautOff: second.noBukuPelaut,
                alasanOff: 'Rotasi Penugasan'
            });
            this.notify('Baris pergantian kru ditambahkan.');
        },

        removeKruRow(index) {
            if (this.kruList.length > 1) {
                this.kruList.splice(index, 1);
                this.notify('Baris kru dihapus.');
            } else {
                this.notify('Minimal harus ada 1 kru yang dimutasi.');
            }
        },

        terbitkanSurat() {
            this.showSuccessModal = true;
        },

        printSurat() {
            window.print();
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

        <!-- Main Grid: Generator Form (Left) & Real-time Live Letterhead Preview (Right) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Form Generator (Left: 5 cols) -->
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Parameter Surat Mutasi
                        </h3>
                    </div>

                    <!-- Usulan Plotting Sumber -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rujukan Usulan Plotting (Staff):</label>
                        <select x-model="refPlotting" @change="loadPlottingTemplate($event.target.value)"
                            class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2.5 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-[#0B1E36]">
                            <option value="ROT-2026-001">ROT-2026-001 - MV Baruna Jaya (Pelabuhan Kalimantan)</option>
                            <option value="ROT-2026-002">ROT-2026-002 - MV Samudra Raya (Pelabuhan Banyuwangi)</option>
                            <option value="ROT-2026-003">ROT-2026-003 - MV Laut Sejahtera (Pelabuhan Tanjung Priok)</option>
                        </select>
                    </div>

                    <!-- Grid Data Pokok Surat -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nomor Surat (SPM):</label>
                            <input type="text" x-model="noSurat"
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-mono font-bold text-[#0B1E36]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Terbit:</label>
                            <input type="date" x-model="tglSurat"
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-medium text-slate-800">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Kapal Penugasan:</label>
                            <input type="text" x-model="namaKapal"
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-bold text-slate-800">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Jenis Mutasi:</label>
                            <select x-model="jenisMutasi"
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-medium text-slate-800">
                                <option value="Rotasi Antar Kru (Crew Change)">Rotasi Antar Kru (Crew Change)</option>
                                <option value="Penugasan Baru (Onboard)">Penugasan Baru (Onboard)</option>
                                <option value="Penurunan Kru / Cuti (Offboard)">Penurunan Kru / Cuti (Offboard)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pelabuhan Handover:</label>
                            <select x-model="pelabuhanHandover"
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-medium text-slate-800">
                                <option value="Pelabuhan Tanjung Priok">Pelabuhan Tanjung Priok</option>
                                <option value="Pelabuhan Kalimantan">Pelabuhan Kalimantan</option>
                                <option value="Pelabuhan Banyuwangi">Pelabuhan Banyuwangi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Efektif
                                Onboard:</label>
                            <input type="date" x-model="tglEfektif"
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-bold text-emerald-700">
                        </div>
                    </div>

                    <!-- Daftar Kru yang Dimutasi -->
                    <div class="pt-2">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar Kru Yang
                                Dimutasi</label>
                            <button @click="addKruRow()" type="button"
                                class="text-[11px] text-cyan-700 hover:text-cyan-900 font-bold flex items-center gap-1">
                                + Tambah Kru
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(kru, idx) in kruList" :key="idx">
                                <div
                                    class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 relative space-y-3 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-[#0B1E36]" x-text="'Kru #' + (idx + 1)"></span>
                                        <button @click="removeKruRow(idx)"
                                            class="text-rose-500 hover:text-rose-700 font-bold text-sm"
                                            title="Hapus Kru">&times;</button>
                                    </div>

                                    <!-- Kru Naik (Onboard) -->
                                    <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-2">
                                        <span class="text-[10px] text-emerald-700 font-bold block uppercase">Kru Naik
                                            (Onboard)</span>
                                        <div>
                                            <select :value="kru.namaOn" @change="onSelectCrewOn(idx, $event.target.value)"
                                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-1.5 font-semibold text-slate-800">
                                                <template x-for="c in masterCrew" :key="'on-' + c.noBukuPelaut">
                                                    <option :value="c.nama" :selected="c.nama === kru.namaOn"
                                                        x-text="c.nama + ' — ' + c.jabatan + ' (' + c.noBukuPelaut + ')'">
                                                    </option>
                                                </template>
                                            </select>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <span class="text-[10px] text-slate-500 font-semibold block">Jabatan:</span>
                                                <input type="text" x-model="kru.jabatanOn" readonly
                                                    class="w-full text-xs bg-slate-100 border border-slate-200 rounded-lg p-1.5 font-medium text-slate-700 cursor-not-allowed">
                                            </div>
                                            <div>
                                                <span class="text-[10px] text-slate-500 font-semibold block">Nomor Buku
                                                    Pelaut:</span>
                                                <input type="text" x-model="kru.noBukuPelautOn" readonly
                                                    class="w-full text-xs bg-slate-100 border border-slate-200 rounded-lg p-1.5 font-mono text-slate-700 cursor-not-allowed">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Kru Turun (Offboard) -->
                                    <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-2">
                                        <span class="text-[10px] text-amber-700 font-bold block uppercase">Kru Turun
                                            (Offboard)</span>
                                        <div>
                                            <select :value="kru.namaOff" @change="onSelectCrewOff(idx, $event.target.value)"
                                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-1.5 font-semibold text-slate-800">
                                                <template x-for="c in masterCrew" :key="'off-' + c.noBukuPelaut">
                                                    <option :value="c.nama" :selected="c.nama === kru.namaOff"
                                                        x-text="c.nama + ' — ' + c.jabatan + ' (' + c.noBukuPelaut + ')'">
                                                    </option>
                                                </template>
                                            </select>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <span class="text-[10px] text-slate-500 font-semibold block">Jabatan:</span>
                                                <input type="text" x-model="kru.jabatanOff" readonly
                                                    class="w-full text-xs bg-slate-100 border border-slate-200 rounded-lg p-1.5 font-medium text-slate-700 cursor-not-allowed">
                                            </div>
                                            <div>
                                                <span class="text-[10px] text-slate-500 font-semibold block">Nomor Buku
                                                    Pelaut:</span>
                                                <input type="text" x-model="kru.noBukuPelautOff" readonly
                                                    class="w-full text-xs bg-slate-100 border border-slate-200 rounded-lg p-1.5 font-mono text-slate-700 cursor-not-allowed">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Catatan Khusus & Ketentuan Operasional -->
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Ketentuan & Instruksi Tambahan
                            Direksi:</label>
                        <textarea x-model="catatanKhusus" rows="3"
                            class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2.5 font-normal text-slate-700 focus:bg-white focus:outline-none focus:border-[#0B1E36]"></textarea>
                    </div>

                    <!-- Pejabat Penandatangan (Otomatis sesuai akun login) -->
                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Penandatangan:</label>
                            <input type="text" x-model="penandatangan" readonly disabled
                                class="w-full text-xs bg-slate-100 border border-slate-200 rounded-xl p-2 font-bold text-slate-600 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Jabatan:</label>
                            <input type="text" x-model="jabatanPenandatangan" readonly disabled
                                class="w-full text-xs bg-slate-100 border border-slate-200 rounded-xl p-2 font-medium text-slate-600 cursor-not-allowed">
                        </div>
                    </div>

                    <!-- Action Button Toolbar -->
                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2">
                        <button @click="terbitkanSurat()" type="button"
                            class="w-full sm:flex-1 py-2.5 px-4 bg-[#0B1E36] hover:bg-[#081728] text-white rounded-xl font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span>Sahkan & Terbitkan SPM</span>
                        </button>
                        <button @click="printSurat()" type="button"
                            class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-xl text-slate-700 font-semibold text-xs transition flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>Cetak</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Real-time Live Letterhead Preview (Right: 7 cols) -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 shadow-lg min-h-[700px] flex flex-col justify-between"
                    id="surat-mutasi-print-area">

                    <div>
                        <!-- Authentic Kop Surat Resmi PT Andalan -->
                        <div class="border-b-2 border-slate-900 pb-3 mb-1">
                            <div class="flex items-center gap-4">
                                <!-- Company Logo / Badge -->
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
                                        Telp: (021) 4390-8821 | Email: crewing.executive@andalanmaritim.co.id |
                                        www.andalanmaritim.co.id
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!-- Double Line Border -->
                        <div class="border-t border-slate-900 mb-5"></div>

                        <!-- Judul Dokumen & Nomor -->
                        <div class="text-center my-4 space-y-1">
                            <h2
                                class="text-sm sm:text-base font-extrabold text-slate-900 tracking-wide underline uppercase">
                                SURAT PERINTAH MUTASI PELAUT (SPM)
                            </h2>
                            <div class="text-xs font-mono font-bold text-slate-700" x-text="'Nomor: ' + noSurat"></div>
                        </div>

                        <!-- Dasar Surat & Pembuka -->
                        <div class="text-xs text-slate-800 space-y-3 leading-relaxed mt-4">
                            <p>
                                Menindaklanjuti usulan jadwal rotasi kru kapal <strong x-text="refPlotting"></strong> dan
                                demi kelancaran operasional pelayaran armada PT Andalan Maritim Logistik yang memenuhi
                                standar kelaiklautan serta kepatuhan STCW 1978 amandemen 2010, Direksi dan Crewing
                                Management dengan ini mengeluarkan Surat Perintah Mutasi kepada:
                            </p>

                            <!-- Tabel Kru Yang Ditugaskan -->
                            <div class="overflow-hidden rounded-xl border border-slate-300 my-3">
                                <table class="w-full text-[11px] text-left">
                                    <thead
                                        class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px]">
                                        <tr>
                                            <th class="py-2 px-3">NO</th>
                                            <th class="py-2 px-3">KRU NAIK (ONBOARD)</th>
                                            <th class="py-2 px-3">KRU TURUN (OFFBOARD)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200">
                                        <template x-for="(kru, idx) in kruList" :key="idx">
                                            <tr>
                                                <td class="py-2 px-3 font-bold text-slate-900 align-top" x-text="idx + 1">
                                                </td>
                                                <td class="py-2 px-3 align-top">
                                                    <div class="font-bold text-slate-900" x-text="kru.namaOn || '-'"></div>
                                                    <div class="text-[10px] font-semibold text-slate-600"
                                                        x-text="kru.jabatanOn || '-'"></div>
                                                    <div class="text-[10px] font-mono text-slate-500"
                                                        x-text="'Buku Pelaut: ' + (kru.noBukuPelautOn || '-')"></div>
                                                </td>
                                                <td class="py-2 px-3 align-top">
                                                    <div class="font-bold text-slate-900" x-text="kru.namaOff || '-'"></div>
                                                    <div class="text-[10px] font-semibold text-slate-600"
                                                        x-text="kru.jabatanOff || '-'"></div>
                                                    <div class="text-[10px] font-mono text-slate-500"
                                                        x-text="'Buku Pelaut: ' + (kru.noBukuPelautOff || '-')"></div>
                                                    <div class="text-[10px] text-slate-500"
                                                        x-text="'Alasan: ' + (kru.alasanOff || '-')"></div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Rincian Penugasan Armada -->
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5 text-xs">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <div>
                                        <span class="text-slate-500 text-[10px] block">Kapal Tujuan Penugasan:</span>
                                        <strong class="text-slate-900 text-sm" x-text="namaKapal"></strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 text-[10px] block">Pelabuhan Serah Terima
                                            (Handover):</span>
                                        <strong class="text-slate-900" x-text="pelabuhanHandover"></strong>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 border-t border-slate-200/60">
                                    <div>
                                        <span class="text-slate-500 text-[10px] block">Tanggal Efektif Onboard:</span>
                                        <strong class="text-emerald-700" x-text="tglEfektif"></strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 text-[10px] block">Jenis Mutasi:</span>
                                        <strong class="text-slate-800" x-text="jenisMutasi"></strong>
                                    </div>
                                </div>
                            </div>

                            <!-- Ketentuan & Instruksi -->
                            <div class="space-y-1 pt-1">
                                <div class="font-bold text-slate-900 text-[11px]">KETENTUAN DAN INSTRUKSI OPERASIONAL:</div>
                                <ol class="list-decimal list-inside space-y-1 text-[11px] text-slate-700 pl-1">
                                    <li>Kru yang bersangkutan wajib melaksanakan serah terima jabatan (handover) secara
                                        tertib dengan menandatangani dokumen Master Turn-Over Record.</li>
                                    <li>Seluruh kru wajib mematuhi Sistem Manajemen Keselamatan (ISM Code) dan Kebijakan
                                        Mutu PT Andalan Maritim Logistik.</li>
                                    <li><span x-text="catatanKhusus"></span></li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Pengesahan & Tanda Tangan Digital -->
                    <div class="mt-8 pt-4 border-t border-slate-200 flex items-end justify-between">
                        <div class="text-[10px] text-slate-400 space-y-0.5">
                            <div>Tembusan:</div>
                            <div>1. Master / Captain <span x-text="namaKapal"></span></div>
                            <div>2. Head of Support Service (Logistik & Tiket)</div>
                            <div>3. Arsip Divisi Crewing</div>
                        </div>

                        <!-- Digital Signature Box with Stempel PT Andalan -->
                        <div class="text-center relative pr-4">
                            <div class="text-[11px] text-slate-600 mb-1" x-text="'Jakarta, ' + tglSurat"></div>
                            <div class="text-[11px] font-bold text-slate-800">PT ANDALAN MARITIM LOGISTIK</div>

                            <!-- Container Tanda Tangan & Cap Stempel -->
                            <div class="h-20 flex items-center justify-center relative my-1">
                                <!-- Stempel Resmi Stamping -->
                                <div
                                    class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-20 h-20 rounded-full border-2 border-cyan-600/70 text-cyan-700/80 flex flex-col items-center justify-center font-bold text-[8px] rotate-[-12deg] pointer-events-none uppercase tracking-tighter shadow-xs">
                                    <span>PT ANDALAN</span>
                                    <span class="text-[6px]">MARITIM LOGISTIK</span>
                                    <span class="text-[7px] text-cyan-800">★ DISAHKAN ★</span>
                                    <span class="text-[6px]">CREW DEPT.</span>
                                </div>

                                <!-- Digital Signature Script -->
                                <div class="text-indigo-900 font-serif italic text-lg font-bold tracking-wider select-none relative z-10"
                                    style="font-family: 'Brush Script MT', cursive, sans-serif;" x-text="penandatangan">
                                </div>
                            </div>

                            <div class="text-xs font-bold text-slate-900 underline" x-text="penandatangan"></div>
                            <div class="text-[10px] text-slate-500 font-semibold" x-text="jabatanPenandatangan"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Success SPM Telah Diterbitkan -->
        <template x-teleport="body">
            <div x-cloak x-show="showSuccessModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5 w-screen h-screen min-h-screen"
                style="display: none;">
                <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl border border-slate-200 overflow-hidden text-center p-6 space-y-4 my-auto"
                    @click.outside="showSuccessModal = false">
                    <div
                        class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto shadow-sm">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-slate-900">Surat Mutasi Berhasil Diterbitkan!</h3>
                        <p class="text-xs text-slate-500 mt-1"
                            x-text="'SPM Nomor ' + noSurat + ' untuk ' + namaKapal + ' telah resmi disahkan & diarsipkan.'">
                        </p>
                    </div>

                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-left text-xs space-y-1">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Nomor SPM:</span>
                            <strong class="font-mono text-slate-900" x-text="noSurat"></strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Kapal:</span>
                            <strong class="text-slate-900" x-text="namaKapal"></strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Tanggal Efektif:</span>
                            <strong class="text-emerald-700" x-text="tglEfektif"></strong>
                        </div>
                    </div>

                    <div class="pt-2 flex flex-col gap-2">
                        <a href="{{ route('crewing-executive.calling-kru') }}"
                            class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>Lanjut Calling Kru via WhatsApp</span>
                        </a>

                        <a href="{{ route('crewing-executive.riwayat-mutasi') }}"
                            class="w-full py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs transition">
                            Lihat Riwayat & Arsip Mutasi
                        </a>
                    </div>
                </div>
            </div>
        </template>
    </main>
@endsection