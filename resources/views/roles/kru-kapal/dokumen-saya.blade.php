@extends('layouts.dashboard')

@section('title', 'Dokumen & Sertifikat Saya - Kru Kapal | PT Andalan')
@section('page-title', 'Dokumen & Sertifikat Pelaut')
@section('page-subtitle', 'Kelola sertifikat keahlian, dokumen kesehatan (MCU), dan buku pelaut Anda.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        searchQuery: '',
        filterJenis: 'semua',
        showFormModal: false,
        showDetailModal: false,
        isEdit: false,
        editIndex: null,
        selectedDoc: null,
        toast: { show: false, message: '' },

        form: {
            jenis: 'Sertifikat',
            nama: '',
            nomor: '',
            instansi: '',
            expired: '',
            file: ''
        },

        docs: [
            {
                id: 1,
                jenis: 'Sertifikat',
                nama: 'Certificate of Competency (CoC) Class II Deck',
                nomor: 'COC-DK2-2024-912',
                instansi: 'Ditjen Perhubungan Laut RI',
                expired: '18 Oktober 2029',
                rawExpired: '2029-10-18',
                status: 'Valid',
                file: 'Sertifikat_CoC_AhmadFauzan.pdf'
            },
            {
                id: 2,
                jenis: 'MCU',
                nama: 'Medical Check Up (MCU) Fit for Duty',
                nomor: 'MCU-2026-7712',
                instansi: 'Balai Kesehatan Kerja Pelayaran',
                expired: '14 Januari 2027',
                rawExpired: '2027-01-14',
                status: 'Valid',
                file: 'MCU_AhmadFauzan.pdf'
            },
            {
                id: 3,
                jenis: 'Buku Pelaut',
                nama: 'Buku Pelaut (Seaman Book)',
                nomor: 'SB-IDN-991204',
                instansi: 'Syahbandar Tanjung Priok',
                expired: '20 Agustus 2028',
                rawExpired: '2028-08-20',
                status: 'Valid',
                file: 'Buku_Pelaut_AhmadFauzan.pdf'
            }
        ],

        notify(msg) {
            this.toast.message = msg;
            this.toast.show = true;
            setTimeout(() => this.toast.show = false, 3500);
        },

        get filteredDocs() {
            return this.docs.filter(d => {
                const q = this.searchQuery.toLowerCase();
                const matchSearch = q === '' ||
                    d.nama.toLowerCase().includes(q) ||
                    d.nomor.toLowerCase().includes(q) ||
                    d.jenis.toLowerCase().includes(q);
                const matchJenis = this.filterJenis === 'semua' || d.jenis === this.filterJenis;
                return matchSearch && matchJenis;
            });
        },

        resetFilter() {
            this.searchQuery = '';
            this.filterJenis = 'semua';
        },

        openAddModal() {
            this.isEdit = false;
            this.editIndex = null;
            this.form = { jenis: 'Sertifikat', nama: '', nomor: '', instansi: '', expired: '', file: '' };
            this.showFormModal = true;
        },

        openEditModal(doc) {
            this.isEdit = true;
            this.editIndex = this.docs.findIndex(d => d.id === doc.id);
            this.form = {
                jenis: doc.jenis,
                nama: doc.nama,
                nomor: doc.nomor,
                instansi: doc.instansi,
                expired: doc.rawExpired || '',
                file: doc.file
            };
            this.showFormModal = true;
        },

        openDetailModal(doc) {
            this.selectedDoc = doc;
            this.showDetailModal = true;
        },

        formatDateLong(dateStr) {
            if (!dateStr) return '-';
            const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            const parts = dateStr.split('-');
            if (parts.length !== 3) return dateStr;
            const mIdx = Math.max(0, Math.min(11, parseInt(parts[1], 10) - 1));
            return `${parts[2]} ${months[mIdx]} ${parts[0]}`;
        },

        saveDocument() {
            if (!this.form.nama.trim() || !this.form.nomor.trim() || !this.form.expired) {
                alert('Mohon lengkapi Nama Dokumen, Nomor Dokumen, dan Tanggal Berakhir.');
                return;
            }
            const formattedDate = this.formatDateLong(this.form.expired);
            const fileName = this.form.file || (this.form.jenis.replace(/\s+/g, '_') + '_AhmadFauzan.pdf');

            if (this.isEdit && this.editIndex !== null && this.editIndex !== -1) {
                this.docs[this.editIndex] = {
                    ...this.docs[this.editIndex],
                    jenis: this.form.jenis,
                    nama: this.form.nama,
                    nomor: this.form.nomor,
                    instansi: this.form.instansi || '-',
                    expired: formattedDate,
                    rawExpired: this.form.expired,
                    file: fileName
                };
                this.notify('Dokumen berhasil diperbarui.');
            } else {
                this.docs.unshift({
                    id: Date.now(),
                    jenis: this.form.jenis,
                    nama: this.form.nama,
                    nomor: this.form.nomor,
                    instansi: this.form.instansi || '-',
                    expired: formattedDate,
                    rawExpired: this.form.expired,
                    status: 'Valid',
                    file: fileName
                });
                this.notify('Dokumen baru berhasil ditambahkan.');
            }
            this.showFormModal = false;
        },

        deleteDocument(doc) {
            if (confirm('Apakah Anda yakin ingin menghapus dokumen ' + doc.nama + '?')) {
                this.docs = this.docs.filter(d => d.id !== doc.id);
                this.notify('Dokumen berhasil dihapus.');
            }
        }
    }">

        <!-- Toast Notification -->
        <div x-cloak x-show="toast.show" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toast.message"></span>
        </div>

        <!-- 3 KPI Cards (Konsisten dengan Roster) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Total Dokumen</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5" x-text="docs.length">3</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">MCU, Sertifikat &amp; Buku Pelaut</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Dokumen Valid</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5" x-text="docs.filter(d => d.status === 'Valid').length">3</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Siap untuk penugasan berlayar</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">Perlu Pembaruan</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5">0</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1">Tidak ada dokumen kedaluwarsa</span>
            </div>
        </div>

        <!-- Standalone Table Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Dokumen &amp; Sertifikat Terdaftar</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Lihat pratinjau PDF, ubah data, atau tambahkan dokumen baru.</p>
                </div>
                <button @click="openAddModal()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white rounded-xl text-xs font-bold shadow-sm transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Dokumen</span>
                </button>
            </div>

            <!-- Toolbar Pencarian & Filter -->
            <div class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama dokumen atau nomor..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Jenis:</span>
                        <select x-model="filterJenis" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Jenis</option>
                            <option value="MCU">MCU</option>
                            <option value="Sertifikat">Sertifikat</option>
                            <option value="Buku Pelaut">Buku Pelaut</option>
                        </select>
                    </div>

                    <button @click="resetFilter()"
                        class="px-3.5 py-2 text-xs text-rose-600 hover:text-rose-700 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 rounded-xl font-bold shadow-sm transition cursor-pointer">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Curved Table Container -->
            <div class="p-4 sm:p-6 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-[11px] text-left border-collapse">
                            <thead>
                                <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                    <th class="py-3 px-4 w-10 text-center">NO</th>
                                    <th class="py-3 px-4">JENIS</th>
                                    <th class="py-3 px-4">NAMA DOKUMEN &amp; NOMOR</th>
                                    <th class="py-3 px-4">BERLAKU HINGGA</th>
                                    <th class="py-3 px-4">STATUS</th>
                                    <th class="py-3 px-5 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                <template x-for="(doc, idx) in filteredDocs" :key="doc.id">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-3.5 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                        <td class="py-3.5 px-4 font-bold text-slate-800 whitespace-nowrap" x-text="doc.jenis"></td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="doc.nama"></div>
                                            <div class="text-[10px] text-slate-500 font-mono mt-0.5" x-text="'No: ' + doc.nomor + ' • ' + doc.instansi"></div>
                                        </td>
                                        <td class="py-3.5 px-4 font-semibold text-slate-800 whitespace-nowrap" x-text="doc.expired"></td>
                                        <td class="py-3.5 px-4 font-semibold text-emerald-700 whitespace-nowrap" x-text="doc.status"></td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button @click="openDetailModal(doc)"
                                                    class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold text-[11px] transition cursor-pointer">
                                                    Detail
                                                </button>
                                                <button @click="openEditModal(doc)"
                                                    class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold text-[11px] transition cursor-pointer">
                                                    Edit
                                                </button>
                                                <button @click="deleteDocument(doc)"
                                                    class="px-2.5 py-1 rounded-lg border border-rose-200 text-rose-700 bg-rose-50 hover:bg-rose-100 font-semibold text-[11px] transition cursor-pointer">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredDocs.length === 0">
                                    <td colspan="6" class="py-8 text-center text-slate-400 font-medium">Tidak ada dokumen ditemukan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tambah / Edit Dokumen -->
        <template x-teleport="body">
            <div x-cloak x-show="showFormModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto"
                    @click.outside="showFormModal = false">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h4 class="text-base font-bold text-slate-900" x-text="isEdit ? 'Edit Dokumen Pelaut' : 'Tambah Dokumen Baru'"></h4>
                        <button @click="showFormModal = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <div class="p-6 space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Jenis Dokumen <span class="text-rose-500">*</span></label>
                            <select x-model="form.jenis" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-800">
                                <option value="MCU">MCU</option>
                                <option value="Sertifikat">Sertifikat</option>
                                <option value="Buku Pelaut">Buku Pelaut</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Nama Dokumen <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="form.nama" placeholder="Contoh: Certificate of Competency (CoC) Class II"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Nomor Dokumen <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="form.nomor" placeholder="Contoh: COC-DK2-2024-912"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-mono text-slate-800">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Tanggal Berakhir <span class="text-rose-500">*</span></label>
                                <input type="date" x-model="form.expired"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800">
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Instansi Penerbit</label>
                            <input type="text" x-model="form.instansi" placeholder="Contoh: Ditjen Perhubungan Laut RI"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Upload Berkas (PDF / Foto)</label>
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                @change="form.file = $event.target.files[0] ? $event.target.files[0].name : form.file"
                                class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                            <p x-show="form.file" class="text-[11px] text-slate-500 mt-1" x-text="'Berkas terpilih: ' + form.file"></p>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-white border-t border-slate-100 flex justify-end gap-2">
                        <button @click="showFormModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">Batal</button>
                        <button @click="saveDocument()" class="px-4 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl shadow-sm transition cursor-pointer">Simpan Dokumen</button>
                    </div>
                </div>
            </div>
        </template>

        <!-- Modal Detail & Pratinjau PDF Dokumen -->
        <template x-teleport="body">
            <div x-cloak x-show="showDetailModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto"
                    @click.outside="showDetailModal = false">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-slate-900" x-text="selectedDoc ? selectedDoc.nama : ''"></h4>
                            <p class="text-xs text-slate-500 mt-0.5" x-text="selectedDoc ? (selectedDoc.jenis + ' • Nomor: ' + selectedDoc.nomor) : ''"></p>
                        </div>
                        <button @click="showDetailModal = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-700 max-h-[75vh] overflow-y-auto" x-if="selectedDoc">
                        <div class="grid grid-cols-2 gap-3 p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Jenis Dokumen:</span>
                                <strong class="text-slate-900" x-text="selectedDoc.jenis"></strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Nomor Dokumen:</span>
                                <strong class="font-mono text-slate-900" x-text="selectedDoc.nomor"></strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Instansi Penerbit:</span>
                                <strong class="text-slate-900" x-text="selectedDoc.instansi"></strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Berlaku Hingga:</span>
                                <strong class="text-emerald-700" x-text="selectedDoc.expired"></strong>
                            </div>
                        </div>

                        <!-- Pratinjau Isi Dokumen PDF -->
                        <div class="rounded-xl border border-slate-300 bg-slate-100 p-5 space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                                <span class="font-bold text-slate-800 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    <span x-text="selectedDoc.file"></span>
                                </span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-white text-slate-600 border border-slate-200">Pratinjau Dokumen PDF</span>
                            </div>

                            <div class="bg-white rounded-lg border border-slate-200 p-6 shadow-xs space-y-3 text-slate-800">
                                <div class="text-center border-b border-slate-200 pb-3">
                                    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500" x-text="selectedDoc.instansi"></div>
                                    <div class="text-sm font-extrabold text-slate-900 uppercase mt-1" x-text="selectedDoc.nama"></div>
                                    <div class="text-[11px] font-mono text-slate-600 mt-0.5" x-text="'Nomor Registrasi: ' + selectedDoc.nomor"></div>
                                </div>
                                <div class="space-y-1.5 text-[11px] leading-relaxed">
                                    <p>Dengan ini menerangkan bahwa pelaut berikut:</p>
                                    <div class="pl-3 space-y-0.5">
                                        <div><strong>Nama Lengkap:</strong> Ahmad Fauzan</div>
                                        <div><strong>Jabatan:</strong> Chief Officer</div>
                                        <div><strong>Kategori Dokumen:</strong> <span x-text="selectedDoc.jenis"></span></div>
                                        <div><strong>Masa Berlaku:</strong> <span x-text="selectedDoc.expired"></span></div>
                                    </div>
                                    <p class="pt-2 text-slate-600">Dokumen ini sah dan tercatat aktif sebagai kelengkapan administrasi pelayaran pada sistem PT Andalan Maritim Logistik.</p>
                                </div>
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
