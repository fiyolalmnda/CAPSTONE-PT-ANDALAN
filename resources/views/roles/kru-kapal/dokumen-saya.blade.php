@extends('layouts.dashboard')

@section('title', 'Dokumen & Sertifikat Saya - Kru Kapal | PT Andalan')
@section('page-title', 'Dokumen & Sertifikat Pelaut')
@section('page-subtitle', 'Kelola sertifikat keahlian, dokumen kesehatan (MCU), dan buku pelaut Anda.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data='{
                searchQuery: "",
                filterJenis: "semua",
                showFormModal: false,
                showDetailModal: false,
                isEdit: false,
                editId: null,
                selectedDoc: null,
                selectedFile: null,
                saving: false,
                toast: { show: false, message: "" },
                csrfToken: document.querySelector("meta[name=csrf-token]")?.content || "",

                form: {
                    jenis: "",
                    nama: "",
                    nomor: "",
                    instansi: "",
                    expired: "",
                    file: ""
                },

                docs: @json($initialDocs, JSON_HEX_APOS),

                notify(msg) {
                    this.toast.message = msg;
                    this.toast.show = true;
                    setTimeout(() => this.toast.show = false, 3500);
                },

                get filteredDocs() {
                    return this.docs.filter(d => {
                        const q = this.searchQuery.toLowerCase();
                        const matchSearch = q === "" ||
                            d.nama.toLowerCase().includes(q) ||
                            d.nomor.toLowerCase().includes(q) ||
                            d.jenis.toLowerCase().includes(q);
                        const matchJenis = this.filterJenis === "semua" || d.jenisGroup === this.filterJenis || d.jenis === this.filterJenis;
                        return matchSearch && matchJenis;
                    });
                },

                resetFilter() {
                    this.searchQuery = "";
                    this.filterJenis = "semua";
                },

                openAddModal() {
                    this.isEdit = false;
                    this.editId = null;
                    this.form = { jenis: "", nama: "", nomor: "", instansi: "", expired: "", file: "" };
                    this.selectedFile = null;
                    this.showFormModal = true;
                },

                openEditModal(doc) {
                    this.isEdit = true;
                    this.editId = doc.id;
                    this.form = {
                        jenis: doc.jenis,
                        nama: doc.nama,
                        nomor: doc.nomor,
                        instansi: doc.instansi,
                        expired: doc.rawExpired || "",
                        file: doc.file
                    };
                    this.selectedFile = null;
                    this.showFormModal = true;
                },

                openDetailModal(doc) {
                    this.selectedDoc = doc;
                    this.showDetailModal = true;
                },

                async saveDocument() {
                    this.saving = true;
                    try {
                        const url = this.isEdit
                            ? `/kru-kapal/dokumen-saya/${this.editId}`
                            : "{{ route("kru-kapal.dokumen.store") }}";
                        const fd = new FormData();
                        if (this.isEdit) {
                            fd.append("_method", "PUT");
                        }
                        ["jenis", "nama", "nomor", "instansi", "expired"].forEach(k => {
                            if (this.form[k] !== null && this.form[k] !== undefined) {
                                fd.append(k, this.form[k]);
                            }
                        });
                        if (this.selectedFile) {
                            fd.append("file", this.selectedFile);
                        }

                        const res = await fetch(url, {
                            method: "POST",
                            headers: {
                                "Accept": "application/json",
                                "X-CSRF-TOKEN": this.csrfToken
                            },
                            body: fd
                        });
                        const rawText = await res.text();
                        let data = {};
                        try {
                            data = rawText ? JSON.parse(rawText) : {};
                        } catch (parseErr) {
                            data = {};
                        }
                        if (!res.ok) {
                            const err = data.errors
                                ? Object.values(data.errors)[0][0]
                                : (data.message || data.error?.message || (res.status === 413
                                    ? "Ukuran berkas terlalu besar untuk batas pengiriman server."
                                    : ("Gagal menyimpan dokumen (HTTP " + res.status + ").")));
                            this.notify(err);
                            return;
                        }
                        if (this.isEdit) {
                            const idx = this.docs.findIndex(d => d.id === this.editId);
                            if (idx !== -1) this.docs[idx] = data.doc;
                        } else {
                            this.docs.unshift(data.doc);
                        }
                        this.selectedFile = null;
                        this.showFormModal = false;
                        this.notify(data.message);
                    } catch (e) {
                        this.notify("Terjadi kesalahan saat menyimpan dokumen.");
                    } finally {
                        this.saving = false;
                    }
                },

                async deleteDocument(doc) {
                    if (!confirm("Apakah Anda yakin ingin menghapus dokumen " + doc.nama + "?")) return;
                    try {
                        const res = await fetch(`/kru-kapal/dokumen-saya/${doc.id}`, {
                            method: "DELETE",
                            headers: {
                                "Accept": "application/json",
                                "X-CSRF-TOKEN": this.csrfToken
                            }
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.notify(data.message || "Gagal menghapus dokumen.");
                            return;
                        }
                        this.docs = this.docs.filter(d => d.id !== doc.id);
                        this.notify(data.message);
                    } catch (e) {
                        this.notify("Gagal menghapus dokumen.");
                    }
                }
            }'>

        <!-- Toast Notification -->
        <div x-cloak x-show="toast.show" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toast.message"></span>
        </div>

        <!-- 3 KPI Cards (Konsisten dengan Roster) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Total Dokumen</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5" x-text="docs.length">3</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">MCU, Sertifikat &amp; Buku Pelaut</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Dokumen Valid</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5"
                    x-text="docs.filter(d => d.status === 'Valid Aktif' || d.status === 'Valid').length">0</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Siap untuk penugasan berlayar</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">Perlu Pembaruan</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5"
                    x-text="docs.filter(d => d.status !== 'Valid Aktif' && d.status !== 'Valid').length">0</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1"
                    x-text="docs.filter(d => d.status !== 'Valid Aktif' && d.status !== 'Valid').length > 0 ? 'Mendekati expire (&le; 30 hari) / kedaluwarsa' : 'Tidak ada dokumen perlu diperbarui'">Tidak
                    ada dokumen kedaluwarsa</span>
            </div>
        </div>

        <!-- Standalone Table Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div
                class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Dokumen &amp; Sertifikat Terdaftar</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Lihat pratinjau PDF, ubah data, atau tambahkan dokumen baru.
                    </p>
                </div>
                <button type="button" dusk="btn-tambah-dokumen" @click="openAddModal()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white rounded-xl text-xs font-bold shadow-sm transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Dokumen</span>
                </button>
            </div>

            <!-- Toolbar Pencarian & Filter -->
            <div
                class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama dokumen atau nomor..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Jenis:</span>
                        <select x-model="filterJenis"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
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
                                <tr
                                    class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                    <th class="py-3 px-4 w-10 text-center">NO</th>
                                    <th class="py-3 px-4">JENIS</th>
                                    <th class="py-3 px-4">NAMA DOKUMEN &amp; NOMOR</th>
                                    <th class="py-3 px-4">BERLAKU HINGGA</th>
                                    <th class="py-3 px-4">STATUS</th>
                                    <th class="py-3 px-5 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                                <template x-for="(doc, idx) in filteredDocs" :key="doc.id">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-3.5 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                        <td class="py-3.5 px-4 font-bold text-slate-800 whitespace-nowrap"
                                            x-text="doc.jenis"></td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="doc.nama"></div>
                                            <div class="text-[10px] text-slate-500 font-mono mt-0.5"
                                                x-text="'No: ' + doc.nomor + ' • ' + doc.instansi"></div>
                                        </td>
                                        <td class="py-3.5 px-4 font-semibold text-slate-800 whitespace-nowrap"
                                            x-text="doc.expired"></td>
                                        <td class="py-3.5 px-4 font-semibold whitespace-nowrap"
                                            :class="doc.status === 'Kedaluwarsa' ? 'text-rose-600' : (doc.status === 'Mendekati Expire' ? 'text-amber-700' : 'text-emerald-700')"
                                            x-text="doc.status"></td>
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
                                    <td colspan="6" class="py-8 text-center text-slate-400 font-medium">Tidak ada dokumen
                                        ditemukan.</td>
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
                        <h4 class="text-base font-bold text-slate-900"
                            x-text="isEdit ? 'Edit Dokumen Pelaut' : 'Tambah Dokumen Baru'"></h4>
                        <button @click="showFormModal = false"
                            class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <form @submit.prevent="saveDocument()">
                        <div class="p-6 space-y-4 text-xs">
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Jenis Dokumen <span
                                        class="text-rose-500">*</span></label>
                                <select dusk="doc-jenis" x-model="form.jenis" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-800">
                                    <option value="" disabled>-- Pilih Jenis Dokumen --</option>
                                    <option value="MCU">MCU</option>
                                    <option value="Sertifikat">Sertifikat</option>
                                    <option value="Buku Pelaut">Buku Pelaut</option>
                                </select>
                            </div>

                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Nama Dokumen <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" dusk="doc-nama" x-model="form.nama" required
                                    placeholder="Contoh: Sertifikat Pelaut / MCU / Buku Pelaut"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-bold text-slate-800 mb-1">Nomor Dokumen <span
                                            class="text-rose-500">*</span></label>
                                    <input type="text" dusk="doc-nomor" x-model="form.nomor" required
                                        placeholder="Contoh: SRT-2026-001"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-mono text-slate-800">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-800 mb-1">Tanggal Berakhir <span
                                            class="text-rose-500">*</span></label>
                                    <input type="date" dusk="doc-expired" x-model="form.expired" required
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800">
                                </div>
                            </div>

                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Instansi Penerbit <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" dusk="doc-instansi" x-model="form.instansi" required
                                    placeholder="Contoh: Ditjen Perhubungan Laut RI"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800">
                            </div>

                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Upload Berkas (PDF / Foto, Maks.
                                    {{ \App\Models\DokumenKru::maxUploadLabel() }})</label>
                                <div
                                    class="border-2 border-dashed border-slate-300 rounded-xl p-3 bg-slate-200/75 hover:bg-slate-200 transition">
                                    <input type="file" dusk="doc-file" accept=".pdf,.jpg,.jpeg,.png"
                                        @change="selectedFile = $event.target.files[0] || null; form.file = selectedFile ? selectedFile.name : form.file"
                                        class="w-full text-xs text-slate-700 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-white file:text-slate-700 hover:file:bg-slate-50 cursor-pointer">
                                    <p x-show="form.file" class="text-[11px] text-slate-600 mt-1.5 font-medium"
                                        x-text="'Berkas terpilih: ' + form.file"></p>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-white border-t border-slate-100 flex justify-end gap-2">
                            <button type="button" @click="showFormModal = false"
                                class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">Batal</button>
                            <button type="submit" dusk="btn-simpan-dokumen"
                                class="px-4 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl shadow-sm transition cursor-pointer">Simpan
                                Dokumen</button>
                        </div>
                    </form>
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
                            <h4 class="text-base font-bold text-slate-900" x-text="selectedDoc ? selectedDoc.nama : ''">
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5"
                                x-text="selectedDoc ? (selectedDoc.jenis + ' • Nomor: ' + selectedDoc.nomor) : ''"></p>
                        </div>
                        <button @click="showDetailModal = false"
                            class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <template x-if="selectedDoc">
                        <div class="p-6 space-y-4 text-xs text-slate-700 max-h-[75vh] overflow-y-auto">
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
                                    <strong
                                        :class="selectedDoc.status === 'Kedaluwarsa' ? 'text-rose-600' : (selectedDoc.status === 'Mendekati Expire' ? 'text-amber-700' : 'text-emerald-700')"
                                        x-text="selectedDoc.expired"></strong>
                                </div>
                            </div>

                            <!-- Pratinjau Isi Dokumen -->
                            <div class="rounded-xl border border-slate-300 bg-slate-100 p-5 space-y-4">
                                <div
                                    class="flex items-center justify-between gap-2 border-b border-slate-200 pb-2 flex-wrap">
                                    <span class="font-bold text-slate-800 flex items-center gap-1.5 min-w-0">
                                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <span class="truncate" x-text="selectedDoc.file"></span>
                                    </span>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <template x-if="selectedDoc.hasFile && selectedDoc.fileUrl">
                                            <div class="flex items-center gap-2">
                                                <a :href="selectedDoc.fileUrl" target="_blank" rel="noopener"
                                                    class="text-[10px] font-bold px-2.5 py-1 rounded-lg bg-white text-slate-700 border border-slate-200 hover:bg-slate-50">Buka
                                                    di Tab Baru</a>
                                                <a :href="selectedDoc.fileUrl + '?download=1'"
                                                    class="text-[10px] font-bold px-2.5 py-1 rounded-lg bg-[#0B1E36] text-white hover:bg-[#162f52]">Unduh
                                                    Berkas</a>
                                            </div>
                                        </template>
                                        <template x-if="!selectedDoc.hasFile">
                                            <span
                                                class="text-[10px] font-bold px-2 py-0.5 rounded bg-white text-slate-600 border border-slate-200">Ringkasan
                                                Data</span>
                                        </template>
                                    </div>
                                </div>

                                <template x-if="selectedDoc.hasFile && selectedDoc.fileUrl && selectedDoc.isImage">
                                    <div
                                        class="bg-white rounded-lg border border-slate-200 p-3 flex items-center justify-center">
                                        <img :src="selectedDoc.fileUrl" :alt="selectedDoc.nama"
                                            class="max-h-[420px] w-auto rounded object-contain">
                                    </div>
                                </template>

                                <template x-if="selectedDoc.hasFile && selectedDoc.fileUrl && !selectedDoc.isImage">
                                    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
                                        <iframe :src="selectedDoc.fileUrl" class="w-full h-[420px] border-0"
                                            title="Pratinjau Dokumen PDF"></iframe>
                                    </div>
                                </template>

                                <template x-if="!selectedDoc.hasFile">
                                    <div
                                        class="bg-white rounded-lg border border-slate-200 p-6 shadow-xs space-y-3 text-slate-800">
                                        <div class="text-center border-b border-slate-200 pb-3">
                                            <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500"
                                                x-text="selectedDoc.instansi"></div>
                                            <div class="text-sm font-extrabold text-slate-900 uppercase mt-1"
                                                x-text="selectedDoc.nama"></div>
                                            <div class="text-[11px] font-mono text-slate-600 mt-0.5"
                                                x-text="'Nomor Registrasi: ' + selectedDoc.nomor"></div>
                                        </div>
                                        <div class="space-y-1.5 text-[11px] leading-relaxed">
                                            <p>Dengan ini menerangkan bahwa pelaut berikut:</p>
                                            <div class="pl-3 space-y-0.5">
                                                <div><strong>Nama Lengkap:</strong> {{ $namaKru }}</div>
                                                <div><strong>Posisi:</strong> {{ $posisiKru }}</div>
                                                <div><strong>Kategori Dokumen:</strong> <span
                                                        x-text="selectedDoc.jenis"></span></div>
                                                <div><strong>Masa Berlaku:</strong> <span
                                                        x-text="selectedDoc.expired"></span></div>
                                            </div>
                                            <p class="pt-2 text-slate-500 italic">Berkas fisik PDF/foto belum diunggah —
                                                menampilkan ringkasan data terdaftar. Klik Edit untuk mengunggah berkas
                                                asli.</p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <div class="px-6 py-4 bg-white border-t border-slate-100 flex justify-end">
                        <button @click="showDetailModal = false"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </main>
@endsection