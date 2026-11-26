@extends('layouts.dashboard')

@section('title', 'Dokumen & Sertifikasi Kru - Staff Crewing | PT Andalan')
@section('page-title', 'Dokumen & Sertifikasi Kru')
@section('page-subtitle', 'Monitoring masa berlaku dokumen sertifikasi pelaut (MCU, Sertifikat, Buku Pelaut).')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        searchQuery: '',
        filterJenis: 'semua',
        filterStatus: 'semua',
        showAddModal: false,
        showDetailModal: false,
        selectedDoc: null,
        toast: { show: false, message: '' },
        form: {
            kru: '',
            jabatan: 'Deck Cadet',
            jenis: 'MCU',
            nomor: '',
            expired: '',
            status: 'Valid Aktif'
        },
        docs: [
            {
                id: 1,
                kru: 'Dimas Pratama (Deck Cadet)',
                nama_kru: 'Dimas Pratama',
                jabatan: 'Deck Cadet',
                jenis: 'MCU',
                nomor: 'MCU-2025-8812',
                expired: '01 November 2026',
                expiredDetail: '01 November 2026 (Lewat 2 hari)',
                status: 'Kedaluwarsa',
                file: 'MCU_DimasPratama_2025.pdf',
                catatan: 'Pemeriksaan kesehatan tahunan pelaut kedaluwarsa. Perlu MCU ulang.'
            },
            {
                id: 2,
                kru: 'Fajar Nugraha (Electrician)',
                nama_kru: 'Fajar Nugraha',
                jabatan: 'Electrician',
                jenis: 'Buku Pelaut',
                nomor: 'SB-IDN-449102',
                expired: '15 November 2026',
                expiredDetail: '15 November 2026 (12 hari lagi)',
                status: 'Segera Berakhir',
                file: 'SeamanBook_FajarNugraha.pdf',
                catatan: 'Masa berlaku buku pelaut tersisa kurang dari 30 hari, segera proses endorsement.'
            },
            {
                id: 3,
                kru: 'Ahmad Fauzan (Chief Officer)',
                nama_kru: 'Ahmad Fauzan',
                jabatan: 'Chief Officer',
                jenis: 'Sertifikat',
                nomor: 'BST-STCW-9921',
                expired: '14 Agustus 2028',
                expiredDetail: '14 Agustus 2028',
                status: 'Valid Aktif',
                file: 'BST_AhmadFauzan.pdf',
                catatan: 'Sertifikat standar keselamatan dasar STCW aktif dan terverifikasi.'
            },
            {
                id: 4,
                kru: 'Rizky Maulana (2nd Engineer)',
                nama_kru: 'Rizky Maulana',
                jabatan: '2nd Engineer',
                jenis: 'Sertifikat',
                nomor: 'X1289410',
                expired: '22 Mei 2029',
                expiredDetail: '22 Mei 2029',
                status: 'Valid Aktif',
                file: 'Paspor_RizkyMaulana.pdf',
                catatan: 'Paspor pelaut internasional berlaku untuk penugasan luar negeri.'
            },
            {
                id: 5,
                kru: 'Hendra Wijaya (Chief Engineer)',
                nama_kru: 'Hendra Wijaya',
                jabatan: 'Chief Engineer',
                jenis: 'Sertifikat',
                nomor: 'COC-CLASS-I-9011',
                expired: '10 Oktober 2027',
                expiredDetail: '10 Oktober 2027',
                status: 'Valid Aktif',
                file: 'CoC_Class1_HendraWijaya.pdf',
                catatan: 'Ijazah Pelaut Ahli Teknika Tingkat I (ATT-I) terverifikasi di Dirjen Perhubungan Laut.'
            },
            {
                id: 6,
                kru: 'Budi Santoso (Able Seaman)',
                nama_kru: 'Budi Santoso',
                jabatan: 'Able Seaman',
                jenis: 'Buku Pelaut',
                nomor: 'SB-IDN-331209',
                expired: '05 Desember 2026',
                expiredDetail: '05 Desember 2026 (18 hari lagi)',
                status: 'Segera Berakhir',
                file: 'SeamanBook_BudiSantoso.pdf',
                catatan: 'Harap koordinasi dengan syahbandar setempat untuk perpanjangan masa aktif.'
            },
            {
                id: 7,
                kru: 'Capt. Bambang S. (Master)',
                nama_kru: 'Capt. Bambang S.',
                jabatan: 'Master / Nakhoda',
                jenis: 'MCU',
                nomor: 'MCU-2026-1102',
                expired: '28 Oktober 2026',
                expiredDetail: '28 Oktober 2026 (Lewat 5 hari)',
                status: 'Kedaluwarsa',
                file: 'MCU_CaptBambang.pdf',
                catatan: 'Wajib menyerahkan surat keterangan Fit to Work terbaru dari klinik rujukan.'
            },
            {
                id: 8,
                kru: 'Dedi Kurniawan (Oiler)',
                nama_kru: 'Dedi Kurniawan',
                jabatan: 'Oiler',
                jenis: 'Sertifikat',
                nomor: 'BST-STCW-8820',
                expired: '19 Maret 2029',
                expiredDetail: '19 Maret 2029',
                status: 'Valid Aktif',
                file: 'BST_DediKurniawan.pdf',
                catatan: 'Pelatihan keselamatan STCW valid untuk 5 tahun ke depan.'
            }
        ],
        get filteredDocs() {
            return this.docs.filter(doc => {
                const matchesSearch = !this.searchQuery || 
                    doc.kru.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    doc.jenis.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    doc.nomor.toLowerCase().includes(this.searchQuery.toLowerCase());

                const matchesJenis = (this.filterJenis === 'semua') || (doc.jenis === this.filterJenis);
                const matchesStatus = (this.filterStatus === 'semua') || (doc.status === this.filterStatus);

                return matchesSearch && matchesJenis && matchesStatus;
            });
        },
        resetFilters() {
            this.searchQuery = '';
            this.filterJenis = 'semua';
            this.filterStatus = 'semua';
        },
        openDetail(doc) {
            this.selectedDoc = doc;
            this.showDetailModal = true;
        },
        requestRenewal(doc) {
            this.toast.message = `Permintaan perbaruan ${doc.jenis} untuk ${doc.nama_kru} berhasil dikirim!`;
            this.toast.show = true;
            setTimeout(() => this.toast.show = false, 4000);
        },
        contactCrew(doc) {
            this.toast.message = `Notifikasi pengingat dokumen dikirimkan ke kontak ${doc.nama_kru}.`;
            this.toast.show = true;
            setTimeout(() => this.toast.show = false, 4000);
        },
        saveDocument() {
            if (!this.form.kru || !this.form.nomor || !this.form.expired) {
                alert('Mohon lengkapi Nama Kru, Nomor Sertifikat, dan Tanggal Berakhir.');
                return;
            }

            const newId = this.docs.length + 1;
            this.docs.unshift({
                id: newId,
                kru: `${this.form.kru} (${this.form.jabatan})`,
                nama_kru: this.form.kru,
                jabatan: this.form.jabatan,
                jenis: this.form.jenis,
                nomor: this.form.nomor,
                expired: this.form.expired,
                expiredDetail: this.form.expired,
                status: this.form.status,
                file: `${this.form.jenis.replace(/[^a-zA-Z0-9]/g, '_')}_${this.form.kru.replace(/[^a-zA-Z0-9]/g, '_')}.pdf`,
                catatan: 'Dokumen baru diverifikasi oleh Staff Crewing.'
            });

            this.showAddModal = false;
            this.toast.message = `Dokumen ${this.form.jenis} untuk ${this.form.kru} berhasil diverifikasi!`;
            this.toast.show = true;
            setTimeout(() => this.toast.show = false, 4000);

            this.form = {
                kru: '',
                jabatan: 'Deck Cadet',
                jenis: 'MCU',
                nomor: '',
                expired: '',
                status: 'Valid Aktif'
            };
        }
    }">

        <!-- Toast Notification (Pojok kanan atas, auto-hide) -->
        <div x-cloak x-show="toast.show" x-transition.opacity.duration.300ms
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3.5 rounded-xl shadow-2xl border border-sky-400 flex items-center gap-3"
            style="display: none;">
            <div class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-white">Berhasil</p>
                <p class="text-[11px] text-slate-300" x-text="toast.message"></p>
            </div>
            <button @click="toast.show = false"
                class="text-slate-400 hover:text-white ml-2 text-sm leading-none">&times;</button>
        </div>

        <!-- Action Row (Hanya Tombol Verifikasi Dokumen Baru di Kanan) -->
        <div class="flex items-center justify-end">
            <button @click="showAddModal = true"
                class="inline-flex items-center gap-2 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg shadow-sm transition cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                <span>Verifikasi Dokumen Baru</span>
            </button>
        </div>

        <!-- Quick Overview Metric Cards (Disamakan dengan Desain Menu Lainnya Tanpa Titik) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Total Dokumen -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <span class="text-xs text-slate-700 font-semibold">Total Dokumen</span>
                <div class="text-2xl font-bold text-slate-900 mt-1">248</div>
                <span class="text-[11px] text-slate-500 block mt-0.5">Terdaftar di master dokumen</span>
            </div>

            <!-- Card 2: Dokumen Valid & Lengkap -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <span class="text-xs text-slate-700 font-semibold">Dokumen Valid & Lengkap</span>
                <div class="text-2xl font-bold text-slate-900 mt-1">228</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-0.5">91.9% tingkat kepatuhan</span>
            </div>

            <!-- Card 3: Akan Berakhir <= 30 Hari -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <span class="text-xs text-slate-700 font-semibold">Akan Berakhir (&le; 30 Hari)</span>
                <div class="text-2xl font-bold text-slate-900 mt-1">18</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-0.5">Perlu tindak lanjut peringatan</span>
            </div>

            <!-- Card 4: Kedaluwarsa (Expired) -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <span class="text-xs text-slate-700 font-semibold">Kedaluwarsa (Expired)</span>
                <div class="text-2xl font-bold text-slate-900 mt-1">2</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-0.5">Wajib perbarui sebelum penugasan</span>
            </div>
        </div>

        <!-- Document Table Card -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <!-- Search and Filters Bar (Search di Kiri, Semua Filter di Kanan Search) -->
            <div
                class="p-4 sm:p-5 border-b border-slate-100 flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between">
                <!-- Search Bar (Di Kiri) -->
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery"
                        placeholder="Cari nama kru, nomor sertifikat, atau jenis dokumen..."
                        class="w-full pl-9 pr-4 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                </div>

                <!-- Semua Filter Ada di Samping Kanan Search -->
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Filter Jenis Dokumen -->
                    <select x-model="filterJenis"
                        class="text-xs font-semibold bg-white border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#0B1E36] cursor-pointer">
                        <option value="semua">Semua Jenis Dokumen</option>
                        <option value="MCU">MCU</option>
                        <option value="Sertifikat">Sertifikat</option>
                        <option value="Buku Pelaut">Buku Pelaut</option>
                    </select>

                    <!-- Filter Status Kelayakan -->
                    <select x-model="filterStatus"
                        class="text-xs font-semibold bg-white border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#0B1E36] cursor-pointer">
                        <option value="semua">Semua Status</option>
                        <option value="Valid Aktif">Valid Aktif</option>
                        <option value="Segera Berakhir">Segera Berakhir</option>
                        <option value="Kedaluwarsa">Kedaluwarsa</option>
                    </select>

                    <!-- Tombol Reset Filter -->
                    <button type="button" x-show="searchQuery !== '' || filterJenis !== 'semua' || filterStatus !== 'semua'"
                        @click="resetFilters()"
                        class="text-xs font-semibold text-rose-600 hover:text-rose-700 px-2 py-1.5 rounded-lg hover:bg-rose-50 transition cursor-pointer">
                        &times; Reset Filter
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-900 text-[10px] font-bold uppercase tracking-wider text-white bg-[#0B1E36]">
                            <th class="py-3 px-6">NAMA KRU</th>
                            <th class="py-3 px-4">JENIS DOKUMEN</th>
                            <th class="py-3 px-4">NOMOR SERTIFIKAT</th>
                            <th class="py-3 px-4">TANGGAL BERAKHIR</th>
                            <th class="py-3 px-4">STATUS KELAYAKAN</th>
                            <th class="py-3 px-6 text-right">TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="doc in filteredDocs" :key="doc.id">
                            <tr class="transition" :class="{
                                    'bg-rose-50/40 hover:bg-rose-50/70': doc.status === 'Kedaluwarsa',
                                    'bg-amber-50/30 hover:bg-amber-50/60': doc.status === 'Segera Berakhir',
                                    'hover:bg-slate-50/70': doc.status === 'Valid Aktif'
                                }">
                                <td class="py-3.5 px-6 font-bold text-slate-900" x-text="doc.kru"></td>
                                <td class="py-3.5 px-4 font-semibold text-slate-800" x-text="doc.jenis"></td>
                                <td class="py-3.5 px-4 text-slate-500" x-text="doc.nomor"></td>
                                <td class="py-3.5 px-4 font-bold" :class="{
                                        'text-rose-600': doc.status === 'Kedaluwarsa',
                                        'text-amber-600': doc.status === 'Segera Berakhir',
                                        'text-slate-600 font-medium': doc.status === 'Valid Aktif'
                                    }" x-text="doc.expiredDetail"></td>
                                <td class="py-3.5 px-4">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold"
                                        :class="{
                                            'bg-rose-100 text-rose-700': doc.status === 'Kedaluwarsa',
                                            'bg-amber-100 text-amber-700': doc.status === 'Segera Berakhir',
                                            'bg-emerald-50 text-emerald-700 border border-emerald-100': doc.status === 'Valid Aktif'
                                        }" x-text="doc.status"></span>
                                </td>
                                <td class="py-3.5 px-6 text-right font-medium">
                                    <template x-if="doc.status === 'Kedaluwarsa'">
                                        <button @click="requestRenewal(doc)"
                                            class="px-2.5 py-1 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition shadow-sm cursor-pointer">Minta
                                            Pembaruan</button>
                                    </template>
                                    <template x-if="doc.status === 'Segera Berakhir'">
                                        <button @click="contactCrew(doc)"
                                            class="px-2.5 py-1 text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-lg transition shadow-sm cursor-pointer">Hubungi
                                            Kru</button>
                                    </template>
                                    <template x-if="doc.status === 'Valid Aktif'">
                                        <button @click="openDetail(doc)"
                                            class="px-2.5 py-1 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm cursor-pointer">Lihat
                                            File</button>
                                    </template>
                                </td>
                            </tr>
                        </template>
                        <template x-if="filteredDocs.length === 0">
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    <svg class="w-10 h-10 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p class="text-sm font-semibold text-slate-600">Tidak ada dokumen yang sesuai</p>
                                    <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian atau sesuaikan
                                        pilihan filter di atas.</p>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Verifikasi Dokumen Baru -->
        <template x-teleport="body">
            <div x-cloak x-show="showAddModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div @click.away="showAddModal = false"
                    class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 my-auto">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Verifikasi Dokumen Baru</h3>
                            <p class="text-xs text-slate-500">Unggah dan daftarkan sertifikat legal kru ke database.</p>
                        </div>
                        <button @click="showAddModal = false"
                            class="text-slate-400 hover:text-slate-700 text-xl font-bold cursor-pointer">&times;</button>
                    </div>

                    <form @submit.prevent="saveDocument()" class="space-y-5 mt-4">
                        <!-- Section 1: Data Kru & Sertifikasi -->
                        <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-xs space-y-3.5">
                            <div class="flex items-center gap-2 pb-2.5 border-b border-slate-200">
                                <span class="w-5 h-5 rounded-md bg-[#0B1E36] text-white flex items-center justify-center text-[11px] font-bold shrink-0">1</span>
                                <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Identitas Kru & Jenis Dokumen</h4>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Nama Kru <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="form.kru" required placeholder="Contoh: Dimas Pratama"
                                    class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1">Posisi / Jabatan <span class="text-rose-500">*</span></label>
                                    <select x-model="form.jabatan"
                                        class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-800">
                                        <option>Deck Cadet</option>
                                        <option>Electrician</option>
                                        <option>Chief Officer</option>
                                        <option>2nd Engineer</option>
                                        <option>Chief Engineer</option>
                                        <option>Able Seaman</option>
                                        <option>Master / Nakhoda</option>
                                        <option>Oiler</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1">Jenis Dokumen <span class="text-rose-500">*</span></label>
                                    <select x-model="form.jenis"
                                        class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-800">
                                        <option value="MCU">MCU</option>
                                        <option value="Sertifikat">Sertifikat</option>
                                        <option value="Buku Pelaut">Buku Pelaut</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1">Nomor Dokumen / Sertifikat <span class="text-rose-500">*</span></label>
                                    <input type="text" x-model="form.nomor" required placeholder="Contoh: MCU-2026-9912"
                                        class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-mono font-medium text-slate-800">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1">Tanggal Berakhir <span class="text-rose-500">*</span></label>
                                    <input type="date" x-model="form.expired" required
                                        class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Status Kelayakan Awal</label>
                                <select x-model="form.status"
                                    class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-800">
                                    <option value="Valid Aktif">Valid Aktif</option>
                                    <option value="Segera Berakhir">Segera Berakhir</option>
                                    <option value="Kedaluwarsa">Kedaluwarsa</option>
                                </select>
                            </div>
                        </div>

                        <!-- Section 2: Upload Berkas Digital -->
                        <div class="bg-slate-100 border border-slate-300 rounded-2xl p-4.5 shadow-xs space-y-3">
                            <div class="flex items-center gap-2 pb-2 border-b border-slate-300">
                                <span class="w-5 h-5 rounded-md bg-[#0B1E36] text-white flex items-center justify-center text-[11px] font-bold shrink-0">2</span>
                                <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Berkas Digital Sertifikat</h4>
                            </div>
                            <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 text-center bg-white">
                                <svg class="w-8 h-8 text-slate-400 mx-auto mb-1.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                <p class="text-xs font-bold text-slate-800">Pilih berkas PDF atau Foto Sertifikat</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Maksimal ukuran file 10MB</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button" @click="showAddModal = false"
                                class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">Batal</button>
                            <button type="submit"
                                class="px-4 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl shadow-sm transition cursor-pointer">Simpan
                                & Verifikasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        <!-- Modal Detail / Lihat File Dokumen -->
        <template x-teleport="body">
            <div x-cloak x-show="showDetailModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div @click.away="showDetailModal = false"
                    class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 my-auto">
                    <template x-if="selectedDoc">
                        <div>
                            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                                <div>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 mb-1"
                                        x-text="selectedDoc.status"></span>
                                    <h3 class="text-base font-bold text-slate-900" x-text="selectedDoc.jenis"></h3>
                                    <p class="text-xs text-slate-500" x-text="selectedDoc.kru"></p>
                                </div>
                                <button @click="showDetailModal = false"
                                    class="text-slate-400 hover:text-slate-700 text-xl font-bold cursor-pointer">&times;</button>
                            </div>

                            <div class="space-y-3 py-4 text-xs">
                                <div class="flex justify-between py-1.5 border-b border-slate-100">
                                    <span class="text-slate-500 font-medium">Nomor Sertifikat:</span>
                                    <span class="text-slate-900 font-bold" x-text="selectedDoc.nomor"></span>
                                </div>
                                <div class="flex justify-between py-1.5 border-b border-slate-100">
                                    <span class="text-slate-500 font-medium">Masa Berlaku Sampai:</span>
                                    <span class="text-slate-900 font-bold" x-text="selectedDoc.expiredDetail"></span>
                                </div>
                                <div class="flex justify-between py-1.5 border-b border-slate-100">
                                    <span class="text-slate-500 font-medium">Nama Berkas:</span>
                                    <span class="text-sky-600 font-bold" x-text="selectedDoc.file"></span>
                                </div>
                                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                                    <p class="text-[11px] text-slate-500 font-semibold mb-0.5">Catatan Verifikasi:</p>
                                    <p class="text-xs text-slate-700" x-text="selectedDoc.catatan"></p>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                                <button @click="showDetailModal = false"
                                    class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">Tutup</button>
                                <button @click="alert('Mengunduh salinan berkas ' + selectedDoc.file); showDetailModal = false"
                                    class="px-4 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl shadow-sm transition cursor-pointer">Download
                                    File</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </main>
@endsection