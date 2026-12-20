@extends('layouts.dashboard')

@section('title', 'Data Kru Kapal - Staff Crewing | PT Andalan')
@section('page-title', 'Data Kru Kapal')
@section('page-subtitle', 'Master biodata pelaut dan monitoring status kelayakan dokumen legal (Sertifikat, MCU, Buku Pelaut).')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data='{
                    showAddModal: false,
                    isEdit: false,
                    showDetailModal: false,
                    showDeleteModal: false,
                    showWaModal: false,
                    isSaving: false,
                    selectedCrew: null,
                    crewToDelete: null,
                    csrfToken: document.querySelector("meta[name=csrf-token]")?.content || "",
                    maxTotalUploadBytes: {{ (int) config("filesystems.vercel_max_upload_kb", 10240) <= 4096 ? 4 * 1024 * 1024 : 30 * 1024 * 1024 }},
                    waData: {
                        crew: null,
                        phone: "",
                        message: ""
                    },
                    toast: { show: false, message: "" },
                    filterSearch: "",
                    filterDocStatus: "",
                    init() {
                        const params = new URLSearchParams(window.location.search);
                        const docParam = params.get("dokumen");
                        if (docParam && ["valid", "warning", "expired", "perlu-tindak", "incomplete"].includes(docParam)) {
                            this.filterDocStatus = docParam;
                        }
                    },
                    form: {
                        id_kru: "",
                        nama_lengkap: "",
                        posisi: "",
                        kontak: "",
                        domisili: "",
                        sertif_nomor: "",
                        sertif_exp: "",
                        sertif_file: "",
                        mcu_nomor: "",
                        mcu_exp: "",
                        mcu_file: "",
                        seaman_book_nomor: "",
                        seaman_book_exp: "",
                        seaman_book_file: ""
                    },
                    files: {
                        sertif: null,
                        mcu: null,
                        seaman_book: null
                    },
                    docBadgeClass(key) {
                        if (key === "expired") return "bg-rose-50 text-rose-700 border border-rose-200";
                        if (key === "warning") return "bg-amber-50 text-amber-800 border border-amber-200";
                        if (key === "missing") return "bg-slate-100 text-slate-600 border border-slate-200";
                        return "bg-emerald-50 text-emerald-700 border border-emerald-200";
                    },
                    docDotClass(key) {
                        if (key === "expired") return "bg-rose-500";
                        if (key === "warning") return "bg-amber-500";
                        if (key === "missing") return "bg-slate-400";
                        return "bg-emerald-500";
                    },
                    docDateClass(key) {
                        if (key === "expired") return "text-rose-600 font-bold";
                        if (key === "warning") return "text-amber-700 font-bold";
                        return "text-slate-700 font-medium";
                    },
                    crews: @json($initialCrews, JSON_HEX_APOS),
                    get totalCount() {
                        return this.crews.length;
                    },
                    get validCount() {
                        return this.crews.filter(c => c.statusDokumen === "Lengkap & Valid").length;
                    },
                    get warningCount() {
                        return this.crews.filter(c => c.statusDokumen === "Segera Berakhir").length;
                    },
                    get expiredCount() {
                        return this.crews.filter(c => c.statusDokumen === "Kedaluwarsa").length;
                    },
                    get filteredCrews() {
                        return this.crews.filter(c => {
                            const query = this.filterSearch.toLowerCase();
                            const matchesSearch = c.nama.toLowerCase().includes(query) ||
                                                  c.id.toLowerCase().includes(query) ||
                                                  c.posisi.toLowerCase().includes(query) ||
                                                  c.domisili.toLowerCase().includes(query);

                            let matchesDoc = true;
                            if (this.filterDocStatus === "valid") {
                                matchesDoc = c.statusDokumen === "Lengkap & Valid";
                            } else if (this.filterDocStatus === "warning") {
                                matchesDoc = c.statusDokumen === "Segera Berakhir";
                            } else if (this.filterDocStatus === "expired") {
                                matchesDoc = c.statusDokumen === "Kedaluwarsa";
                            } else if (this.filterDocStatus === "incomplete") {
                                matchesDoc = c.statusDokumen === "Belum Lengkap";
                            } else if (this.filterDocStatus === "perlu-tindak") {
                                matchesDoc = c.statusDokumen === "Kedaluwarsa" || c.statusDokumen === "Segera Berakhir" || c.statusDokumen === "Belum Lengkap";
                            }

                            return matchesSearch && matchesDoc;
                        });
                    },
                    openAddCrewModal() {
                        this.isEdit = false;
                        this.form = {
                            id_kru: "",
                            nama_lengkap: "",
                            posisi: "",
                            kontak: "",
                            domisili: "",
                            sertif_nomor: "",
                            sertif_exp: "",
                            sertif_file: "",
                            mcu_nomor: "",
                            mcu_exp: "",
                            mcu_file: "",
                            seaman_book_nomor: "",
                            seaman_book_exp: "",
                            seaman_book_file: ""
                        };
                        this.files = { sertif: null, mcu: null, seaman_book: null };
                        this.showAddModal = true;
                    },
                    openEditModal(crew) {
                        this.isEdit = true;
                        this.form = {
                            id_kru: crew.id,
                            nama_lengkap: crew.nama,
                            posisi: crew.posisi,
                            kontak: (crew.kontak || "").replace(/[^0-9]/g, ""),
                            domisili: crew.domisili || "",
                            sertif_nomor: crew.sertif_nomor === "-" ? "" : (crew.sertif_nomor || ""),
                            sertif_exp: crew.sertif_exp_raw || "",
                            sertif_file: crew.sertif_file === "-" ? "" : (crew.sertif_file || ""),
                            mcu_nomor: crew.mcu_nomor === "-" ? "" : (crew.mcu_nomor || ""),
                            mcu_exp: crew.mcu_exp_raw || "",
                            mcu_file: crew.mcu_file === "-" ? "" : (crew.mcu_file || ""),
                            seaman_book_nomor: crew.seaman_book_nomor === "-" ? "" : (crew.seaman_book_nomor || ""),
                            seaman_book_exp: crew.seaman_book_exp_raw || "",
                            seaman_book_file: crew.seaman_book_file === "-" ? "" : (crew.seaman_book_file || "")
                        };
                        this.files = { sertif: null, mcu: null, seaman_book: null };
                        this.showAddModal = true;
                    },
                    confirmDelete(crew) {
                        this.crewToDelete = crew;
                        this.showDeleteModal = true;
                    },
                    async deleteCrew() {
                        if (!this.crewToDelete) return;
                        const target = this.crewToDelete;
                        try {
                            const res = await fetch(`/staff-crewing/kru/${target.id}`, {
                                method: "DELETE",
                                headers: { "Accept": "application/json", "X-CSRF-TOKEN": this.csrfToken }
                            });
                            const data = await res.json();
                            if (!res.ok) {
                                alert(data.message || "Gagal menghapus kru.");
                                return;
                            }
                            this.crews = this.crews.filter(c => c.id !== target.id);
                            this.showDeleteModal = false;
                            this.crewToDelete = null;
                            this.toast.message = data.message;
                            this.toast.show = true;
                            setTimeout(() => this.toast.show = false, 4500);
                        } catch (e) {
                            alert("Gagal menghapus data kru.");
                        }
                    },
                    detectPosisi() {
                        const n = (this.form.nama_lengkap || "").toLowerCase();
                        if (n.includes("capt") || n.includes("kapten") || n.includes("nakhoda") || n.includes("nahkoda")) this.form.posisi = "Nahkoda";
                        else if (n.includes("chief off") || n.includes("ch off") || n.includes("mualim 1")) this.form.posisi = "Chief Officer";
                        else if (n.includes("2nd off") || n.includes("mualim 2")) this.form.posisi = "Second Officer";
                        else if (n.includes("chief eng") || n.includes("kkm")) this.form.posisi = "Chief Engineer";
                        else if (n.includes("2nd eng") || n.includes("masinis 2")) this.form.posisi = "Second Engineer";
                        else if (n.includes("3rd eng") || n.includes("masinis 3")) this.form.posisi = "Third Engineer";
                        else if (n.includes("bosun") || n.includes("serang")) this.form.posisi = "Bosun";
                        else if (n.includes("ab ") || n.includes("able")) this.form.posisi = "Able Seaman";
                        else if (n.includes("oiler") || n.includes("juru minyak")) this.form.posisi = "Oiler";
                        else if (n.includes("chef") || n.includes("cook") || n.includes("koki")) this.form.posisi = "Chef";
                        else if (n.includes("mess") || n.includes("steward")) this.form.posisi = "Mess Man";
                        else if (n.includes("cadet deck")) this.form.posisi = "Cadet Deck";
                        else if (n.includes("cadet eng")) this.form.posisi = "Cadet Engine";
                    },
                    closeAddCrewModal() {
                        this.showAddModal = false;
                        this.isEdit = false;
                    },
                    openDetail(crew) {
                        this.selectedCrew = crew;
                        this.showDetailModal = true;
                    },
                    closeDetail() {
                        this.showDetailModal = false;
                    },
                    openWaModal(crew) {
                        this.waData.crew = crew;
                        let cleanPhone = (crew.kontak || "").replace(/[^0-9]/g, "");
                        if (cleanPhone.startsWith("0")) {
                            cleanPhone = "62" + cleanPhone.substring(1);
                        }
                        this.waData.phone = cleanPhone;

                        let docStatusMsg = "";
                        if (crew.alertType === "expired") {
                            docStatusMsg = "PEMBERITAHUAN PENTING: Dokumen Anda (" + crew.alertTitle + ") telah KEDALUWARSA.\nRincian: " + crew.alertDesc + ".\n\nMohon segera melakukan perpanjangan dokumen atau MCU ulang ke kantor Crewing PT Andalan.";
                        } else if (crew.alertType === "warning") {
                            docStatusMsg = "PERINGATAN MASA BERLAKU: Dokumen Anda (" + crew.alertTitle + ") akan SEGERA BERAKHIR.\nRincian: " + crew.alertDesc + ".\n\nHarap segera memproses perpanjangan berkas agar jadwal penugasan berlayar Anda tetap lancar.";
                        } else {
                            docStatusMsg = "INFORMASI: Seluruh dokumen kepelautan Anda saat ini masih aktif dan memenuhi syarat (STCW, MCU, dan Buku Pelaut Valid).";
                        }

                        this.waData.message = "Halo " + crew.nama + " (" + crew.posisi + "),\n\nKami dari Tim Crewing PT Andalan menginformasikan perihal status dokumen kepelautan Anda:\n\n" + docStatusMsg + "\n\nTerima kasih atas kerja samanya.\nSalam,\nTim Operasional & Crewing PT Andalan";
                        this.showWaModal = true;
                    },
                    sendWaMessage() {
                        if (!this.waData.phone) {
                            alert("Nomor WhatsApp pelaut tidak terdaftar!");
                            return;
                        }
                        const url = "https://api.whatsapp.com/send?phone=" + encodeURIComponent(this.waData.phone) + "&text=" + encodeURIComponent(this.waData.message);
                        window.open(url, "_blank");
                        this.showWaModal = false;
                        this.toast.message = "Pesan pengingat WhatsApp untuk " + this.waData.crew.nama + " berhasil disiapkan!";
                        this.toast.show = true;
                        setTimeout(() => this.toast.show = false, 4500);
                    },
                    async saveCrew() {
                        if (this.isSaving) return;
                        this.isSaving = true;
                        try {
                            const totalBytes = (this.files.sertif?.size || 0)
                                + (this.files.mcu?.size || 0)
                                + (this.files.seaman_book?.size || 0);
                            if (totalBytes > this.maxTotalUploadBytes) {
                                const totalMb = (totalBytes / (1024 * 1024)).toFixed(2);
                                const maxMb = Math.round(this.maxTotalUploadBytes / (1024 * 1024));
                                alert("Total ukuran seluruh berkas yang dipilih (" + totalMb + " MB) melebihi batas pengiriman server (" + maxMb + " MB dalam 1 kali kirim). Silakan perkecil ukuran PDF/foto agar totalnya maksimal " + maxMb + " MB.");
                                return;
                            }

                            const url = this.isEdit
                                ? `/staff-crewing/kru/${this.form.id_kru}`
                                : "{{ route("staff-crewing.kru.store") }}";
                            const fd = new FormData();
                            if (this.isEdit) {
                                fd.append("_method", "PUT");
                            }
                            const textFields = [
                                "nama_lengkap", "posisi", "kontak", "domisili",
                                "sertif_nomor", "sertif_exp",
                                "mcu_nomor", "mcu_exp",
                                "seaman_book_nomor", "seaman_book_exp"
                            ];
                            textFields.forEach(k => {
                                const val = this.form[k];
                                if (val !== null && val !== undefined && val !== "") {
                                    fd.append(k, val);
                                }
                            });
                            if (this.files.sertif) fd.append("sertif_file", this.files.sertif);
                            if (this.files.mcu) fd.append("mcu_file", this.files.mcu);
                            if (this.files.seaman_book) fd.append("seaman_book_file", this.files.seaman_book);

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
                                        ? "Total ukuran berkas yang diunggah terlalu besar (maksimal " + Math.round(this.maxTotalUploadBytes / (1024 * 1024)) + " MB dalam 1 kali kirim)."
                                        : ("Gagal menyimpan data kru (HTTP " + res.status + ").")));
                                alert(err);
                                return;
                            }
                            const existingIdx = this.crews.findIndex(c => c.id === data.crew.id);
                            if (existingIdx !== -1) {
                                this.crews[existingIdx] = data.crew;
                            } else {
                                this.crews.unshift(data.crew);
                            }
                            this.files = { sertif: null, mcu: null, seaman_book: null };
                            this.showAddModal = false;
                            this.isEdit = false;
                            this.toast.message = data.message;
                            this.toast.show = true;
                            setTimeout(() => this.toast.show = false, 4500);
                        } catch (e) {
                            alert("Terjadi kesalahan jaringan saat menyimpan kru.");
                        } finally {
                            this.isSaving = false;
                        }
                    }
                }'>

        <!-- Toast Notification (Auto-hide) -->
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

        <!-- Quick Overview Stats (Fokus Dokumen & Master Pelaut - Pop Up Card Style Tanpa Titik) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-slate-600 font-bold uppercase tracking-wider block">Total Pelaut</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5" x-text="totalCount">248</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Kru terdaftar di master database</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Dokumen Lengkap</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5" x-text="validCount">234</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Sertifikat, MCU & Buku Pelaut Valid</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">Segera Berakhir</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5" x-text="warningCount">8</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1">&le; 30 hari masa aktif dokumen</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-rose-700 font-bold uppercase tracking-wider block">Kedaluwarsa</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-rose-600 mt-1.5" x-text="expiredCount">6</div>
                <span class="text-[11px] text-rose-500 font-medium block mt-1">Perlu pembaruan segera</span>
            </div>
        </div>

        <!-- STANDALONE DATA TABLE CARD (TIDAK MENYATU DENGAN BACKGROUND / KONTENER LAIN) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <!-- Card Header: Title & Action -->
            <div
                class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Daftar Data Kru & Status Dokumen</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau identitas seluruh pelaut dan status kelayakan dokumen
                        hukum maritim.</p>
                </div>
                <button type="button" dusk="btn-tambah-kru" @click="openAddCrewModal()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-bold rounded-xl shadow-sm transition self-start sm:self-auto cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Kru Baru</span>
                </button>
            </div>

            <!-- Search and Document Filters Bar -->
            <div
                class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="filterSearch" placeholder="Cari nama pelaut, posisi, atau domisili..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <div class="flex items-center gap-2.5">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Filter Dokumen:</span>
                        <select x-model="filterDocStatus"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="">Semua Status Dokumen</option>
                            <option value="perlu-tindak">Perlu Tindak Lanjut</option>
                            <option value="valid">Lengkap & Valid</option>
                            <option value="warning">Segera Berakhir (&le; 30 Hari)</option>
                            <option value="expired">Kedaluwarsa (Expired)</option>
                            <option value="incomplete">Belum Lengkap</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- TABEL DEDIKASI SENDIRI: Terpisah dengan bingkai kontras & shadow khusus agar tidak menyatu -->
            <div class="p-4 sm:p-6 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead class="bg-[#0B1E36] text-white">
                                <tr
                                    class="border-b border-slate-900 text-[10px] font-extrabold uppercase tracking-wider text-white">
                                    <th class="py-3.5 px-5 w-28 text-slate-100">ID PELAUT</th>
                                    <th class="py-3.5 px-4 min-w-[200px] text-slate-100">IDENTITAS & POSISI</th>
                                    <th class="py-3.5 px-4 w-40 text-slate-100">STATUS KELAYAKAN</th>
                                    <th class="py-3.5 px-4 min-w-[320px] text-slate-100">DETAIL DOKUMEN & PERINGATAN
                                        KEDALUWARSA</th>
                                    <th class="py-3.5 px-5 text-center w-52 text-slate-100">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium" data-paginate="15">
                                <template x-for="crew in filteredCrews" :key="crew.id">
                                    <tr class="hover:bg-slate-50/80 transition group">

                                        <!-- Kolom 1: ID Pelaut (Tulisan Biasa Tanpa Kotak) -->
                                        <td class="py-4 px-5 whitespace-nowrap">
                                            <span class="font-mono font-semibold text-slate-700 text-xs"
                                                x-text="crew.id"></span>
                                        </td>

                                        <!-- Kolom 2: Identitas & Posisi -->
                                        <td class="py-4 px-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full font-bold text-xs flex items-center justify-center shrink-0 border border-slate-200"
                                                    :class="crew.color" x-text="crew.initials"></div>
                                                <div>
                                                    <span
                                                        class="font-bold text-slate-900 block leading-tight text-xs sm:text-sm"
                                                        x-text="crew.nama"></span>
                                                    <div
                                                        class="flex items-center gap-1.5 mt-0.5 text-[11px] text-slate-500">
                                                        <span class="font-semibold text-slate-700"
                                                            x-text="crew.posisi"></span>
                                                        <span>&bull;</span>
                                                        <span x-text="crew.domisili"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Kolom 3: Status Kelayakan Dokumen (Tulisan Biasa Tanpa Badge Warna-Warni) -->
                                        <td class="py-4 px-4 whitespace-nowrap text-xs font-semibold text-slate-700"
                                            x-text="crew.statusDokumen"></td>

                                        <!-- Kolom 4: Detail Dokumen Apa yang Expired / Mau Expired -->
                                        <td class="py-4 px-4">
                                            <!-- Kasus 1: Ada Dokumen Kedaluwarsa (Merah) -->
                                            <template x-if="crew.alertType === 'expired'">
                                                <div
                                                    class="inline-flex items-start gap-2.5 px-3 py-2 rounded-xl bg-rose-50/90 border border-rose-200 text-rose-800 text-xs w-full max-w-md">
                                                    <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                    </svg>
                                                    <div>
                                                        <span class="font-extrabold text-rose-700 block leading-tight"
                                                            x-text="crew.alertTitle"></span>
                                                        <span class="text-[11px] text-rose-600 block mt-0.5"
                                                            x-text="crew.alertDesc"></span>
                                                    </div>
                                                </div>
                                            </template>

                                            <!-- Kasus 2: Ada Dokumen Segera Berakhir (Kuning/Amber) -->
                                            <template x-if="crew.alertType === 'warning'">
                                                <div
                                                    class="inline-flex items-start gap-2.5 px-3 py-2 rounded-xl bg-amber-50/90 border border-amber-200 text-amber-800 text-xs w-full max-w-md">
                                                    <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <div>
                                                        <span class="font-extrabold text-amber-900 block leading-tight"
                                                            x-text="crew.alertTitle"></span>
                                                        <span class="text-[11px] text-amber-700 block mt-0.5"
                                                            x-text="crew.alertDesc"></span>
                                                    </div>
                                                </div>
                                            </template>

                                            <!-- Kasus 3: Semua Dokumen Valid (Hijau) -->
                                            <template x-if="crew.alertType === 'valid'">
                                                <div class="space-y-1.5">
                                                    <div
                                                        class="inline-flex items-center gap-1.5 text-emerald-700 font-bold text-xs">
                                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        <span>Semua Dokumen Memenuhi Syarat</span>
                                                    </div>
                                                    <div
                                                        class="flex flex-col gap-1 text-[11px] text-slate-600 font-medium pl-0.5">
                                                        <div class="flex items-center gap-1.5">
                                                            <span
                                                                class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                                            <span>Sertifikat (s/d <span class="font-semibold text-slate-800"
                                                                    x-text="crew.sertif_exp"></span>)</span>
                                                        </div>
                                                        <div class="flex items-center gap-1.5">
                                                            <span
                                                                class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                                            <span>MCU (s/d <span class="font-semibold text-slate-800"
                                                                    x-text="crew.mcu_exp"></span>)</span>
                                                        </div>
                                                        <div class="flex items-center gap-1.5">
                                                            <span
                                                                class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                                            <span>Buku Pelaut (s/d <span
                                                                    class="font-semibold text-slate-800"
                                                                    x-text="crew.seaman_book_exp"></span>)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </td>

                                        <!-- Kolom 5: Aksi -->
                                        <td class="py-4 px-5 text-center font-medium whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5 justify-center whitespace-nowrap">
                                                <!-- Tombol Hubungi WA Pengingat Dokumen -->
                                                <button @click="openWaModal(crew)"
                                                    title="Kirim Pesan Pengingat WhatsApp Dokumen"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-[11px] font-bold rounded-lg transition shadow-sm cursor-pointer text-white bg-emerald-600 hover:bg-emerald-700 whitespace-nowrap shrink-0">
                                                    <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
                                                        <path
                                                            d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                                    </svg>
                                                    <span>Hubungi WA</span>
                                                </button>

                                                <!-- Tombol Detail (Bisa Sekalian Edit & Hapus Kru di Dalamnya) -->
                                                <button @click="openDetail(crew)"
                                                    title="Lihat Detail Profil, Dokumen, Edit & Hapus Kru"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm cursor-pointer">
                                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    <span>Detail</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <!-- Kosong / Filter Tidak Menemukan Data -->
                                <template x-if="filteredCrews.length === 0">
                                    <tr>
                                        <td colspan="5" class="py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto mb-2 text-slate-300" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <p class="text-sm font-bold text-slate-700">Tidak ada data kru yang sesuai</p>
                                            <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau
                                                filter status dokumen di atas.</p>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL FORM: TAMBAH / EDIT DATA KRU (INTEGRASI 3 DOKUMEN WAJIB & TANPA INPUT ID) -->
        <template x-teleport="body">
            <div x-cloak x-show="showAddModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div @click.away="closeAddCrewModal()"
                    class="bg-white rounded-2xl max-w-3xl sm:max-w-[780px] w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[92vh] my-auto transition-all">

                    <!-- Modal Header -->
                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight"
                                x-text="isEdit ? 'Formulir Update Data Kru' : 'Formulir Tambah Data Kru Baru'"></h3>
                            <p class="text-xs text-slate-500 mt-0.5"
                                x-text="isEdit ? 'Perbarui identitas pelaut beserta kelengkapan dokumen resmi.' : 'Input identitas pelaut dan seluruh dokumen wajib (Sertifikat, MCU, Buku Pelaut).'">
                            </p>
                        </div>
                        <button @click="closeAddCrewModal()"
                            class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <!-- Modal Body Form -->
                    <form @submit.prevent="saveCrew()" class="flex flex-col flex-1 overflow-hidden">
                        <div class="p-6 sm:p-8 overflow-y-auto space-y-5 text-sm text-slate-700 flex-1">

                            <!-- Section 1: Identitas Personal Pelaut -->
                            <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
                                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-[#0B1E36] text-white flex items-center justify-center text-xs font-bold shrink-0">1</span>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Identitas
                                            Pelaut</h4>
                                        <p class="text-[11px] text-slate-500">Informasi nama lengkap, posisi maritim,
                                            kontak, dan domisili (wajib diisi).</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block font-bold text-slate-800 mb-1.5 text-xs">Nama Lengkap Pelaut
                                            <span class="text-rose-500">*</span></label>
                                        <input type="text" dusk="kru-nama" x-model="form.nama_lengkap"
                                            @input="detectPosisi()" placeholder="Ketik nama lengkap pelaut..."
                                            class="w-full text-xs sm:text-sm py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800 transition shadow-sm"
                                            required>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-800 mb-1.5 text-xs">Posisi
                                            <span class="text-rose-500">*</span></label>
                                        <select dusk="kru-posisi" x-model="form.posisi" required
                                            class="w-full text-xs sm:text-sm py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-800 transition shadow-sm cursor-pointer">
                                            <option value="" disabled>-- Pilih Posisi --</option>
                                            @foreach ($posisiList as $pos)
                                                <option value="{{ $pos->nama_posisi }}">{{ $pos->nama_posisi }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block font-bold text-slate-800 mb-1.5 text-xs">Nomor Telepon /
                                            WhatsApp <span class="text-rose-500">*</span></label>
                                        <input type="tel" dusk="kru-kontak" inputmode="numeric" pattern="[0-9]+"
                                            x-model="form.kontak"
                                            @input="form.kontak = $event.target.value.replace(/[^0-9]/g, '')"
                                            placeholder="Contoh: 081234567890"
                                            title="Nomor telepon hanya boleh berisi angka"
                                            class="w-full text-xs sm:text-sm py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800 transition shadow-sm"
                                            required>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-800 mb-1.5 text-xs">Kota Domisili (Home
                                            Base) <span class="text-rose-500">*</span></label>
                                        <input type="text" dusk="kru-domisili" x-model="form.domisili"
                                            placeholder="Contoh: Surabaya / Jakarta / Balikpapan"
                                            class="w-full text-xs sm:text-sm py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800 transition shadow-sm"
                                            required>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2: Sertifikat Kepelautan -->
                            <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
                                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-[#0B1E36] text-white flex items-center justify-center text-xs font-bold shrink-0">2</span>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">
                                            Sertifikat Kepelautan</h4>
                                        <p class="text-[11px] text-slate-500">Sertifikat keahlian kepelautan pelaut (wajib
                                            diisi).</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block font-bold text-slate-800 mb-1.5 text-xs">Nomor Dokumen
                                            Sertifikat <span class="text-rose-500">*</span></label>
                                        <input type="text" dusk="kru-sertif-nomor" x-model="form.sertif_nomor"
                                            placeholder="Contoh: SRT-IDN-882910"
                                            class="w-full text-xs sm:text-sm py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-mono font-medium text-slate-800 transition shadow-sm"
                                            required>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-800 mb-1.5 text-xs">Tanggal Berakhir
                                            Sertifikat <span class="text-rose-500">*</span></label>
                                        <input type="date" dusk="kru-sertif-exp" x-model="form.sertif_exp"
                                            class="w-full text-xs sm:text-sm py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800 transition shadow-sm cursor-pointer"
                                            required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-bold text-slate-800 mb-1.5 text-xs">Upload Berkas Sertifikat
                                        (PDF / Foto) <span class="text-rose-500">*</span></label>
                                    <div
                                        class="relative flex items-center justify-center p-4 border-2 border-dashed border-slate-300 hover:border-slate-400 rounded-xl bg-slate-200/75 hover:bg-slate-200 transition cursor-pointer text-center group">
                                        <input type="file" dusk="kru-sertif-file"
                                            @change="files.sertif = $event.target.files[0] || null; form.sertif_file = files.sertif ? files.sertif.name : (isEdit ? form.sertif_file : '')"
                                            class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                            :required="!isEdit && !files.sertif" accept=".pdf,.jpg,.jpeg,.png">
                                        <div class="flex items-center gap-2.5 text-xs">
                                            <svg class="w-5 h-5 text-slate-400 group-hover:text-slate-600 transition shrink-0"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            <span class="text-slate-600 font-medium truncate max-w-sm"
                                                x-text="form.sertif_file ? form.sertif_file : 'Klik untuk memilih berkas Sertifikat (PDF/Foto, Maks. {{ \App\Models\DokumenKru::maxUploadLabel() }}{{ (int) config('filesystems.vercel_max_upload_kb', 10240) <= 4096 ? ', total gabungan maks. 4 MB' : '' }})'"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 3: MCU Fit to Work -->
                            <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
                                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-[#0B1E36] text-white flex items-center justify-center text-xs font-bold shrink-0">3</span>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Surat
                                            Keterangan Sehat (MCU Fit to Work)</h4>
                                        <p class="text-[11px] text-slate-500">Hasil pemeriksaan medis berkala dokter rujukan
                                            maritim (wajib diisi).</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block font-bold text-slate-800 mb-1.5 text-xs">Nomor Sertifikat MCU
                                            <span class="text-rose-500">*</span></label>
                                        <input type="text" dusk="kru-mcu-nomor" x-model="form.mcu_nomor"
                                            placeholder="Contoh: MCU-2026-7712"
                                            class="w-full text-xs sm:text-sm py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-mono font-medium text-slate-800 transition shadow-sm"
                                            required>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-800 mb-1.5 text-xs">Tanggal Berakhir MCU
                                            <span class="text-rose-500">*</span></label>
                                        <input type="date" dusk="kru-mcu-exp" x-model="form.mcu_exp"
                                            class="w-full text-xs sm:text-sm py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800 transition shadow-sm cursor-pointer"
                                            required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-bold text-slate-800 mb-1.5 text-xs">Upload Berkas MCU (PDF /
                                        Foto) <span class="text-rose-500">*</span></label>
                                    <div
                                        class="relative flex items-center justify-center p-4 border-2 border-dashed border-slate-300 hover:border-slate-400 rounded-xl bg-slate-200/75 hover:bg-slate-200 transition cursor-pointer text-center group">
                                        <input type="file" dusk="kru-mcu-file"
                                            @change="files.mcu = $event.target.files[0] || null; form.mcu_file = files.mcu ? files.mcu.name : (isEdit ? form.mcu_file : '')"
                                            class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                            :required="!isEdit && !files.mcu" accept=".pdf,.jpg,.jpeg,.png">
                                        <div class="flex items-center gap-2.5 text-xs">
                                            <svg class="w-5 h-5 text-slate-400 group-hover:text-slate-600 transition shrink-0"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            <span class="text-slate-600 font-medium truncate max-w-sm"
                                                x-text="form.mcu_file ? form.mcu_file : 'Klik untuk memilih berkas MCU (PDF/Foto, Maks. {{ \App\Models\DokumenKru::maxUploadLabel() }}{{ (int) config('filesystems.vercel_max_upload_kb', 10240) <= 4096 ? ', total gabungan maks. 4 MB' : '' }})'"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 4: Buku Pelaut (Seaman Book) -->
                            <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
                                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200">
                                    <span
                                        class="w-6 h-6 rounded-lg bg-[#0B1E36] text-white flex items-center justify-center text-xs font-bold shrink-0">4</span>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Buku
                                            Pelaut (Seaman Book)</h4>
                                        <p class="text-[11px] text-slate-500">Buku identitas resmi kepelautan dari instansi
                                            syahbandar/perhubungan (wajib diisi).</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block font-bold text-slate-800 mb-1.5 text-xs">Nomor Buku Pelaut <span
                                                class="text-rose-500">*</span></label>
                                        <input type="text" dusk="kru-sb-nomor" x-model="form.seaman_book_nomor"
                                            placeholder="Contoh: SP-774129-A"
                                            class="w-full text-xs sm:text-sm py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-mono font-medium text-slate-800 transition shadow-sm"
                                            required>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-800 mb-1.5 text-xs">Tanggal Berakhir Masa
                                            Berlaku <span class="text-rose-500">*</span></label>
                                        <input type="date" dusk="kru-sb-exp" x-model="form.seaman_book_exp"
                                            class="w-full text-xs sm:text-sm py-2.5 px-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800 transition shadow-sm cursor-pointer"
                                            required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-bold text-slate-800 mb-1.5 text-xs">Upload Berkas Buku Pelaut
                                        (PDF / Foto) <span class="text-rose-500">*</span></label>
                                    <div
                                        class="relative flex items-center justify-center p-4 border-2 border-dashed border-slate-300 hover:border-slate-400 rounded-xl bg-slate-200/75 hover:bg-slate-200 transition cursor-pointer text-center group">
                                        <input type="file" dusk="kru-sb-file"
                                            @change="files.seaman_book = $event.target.files[0] || null; form.seaman_book_file = files.seaman_book ? files.seaman_book.name : (isEdit ? form.seaman_book_file : '')"
                                            class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                            :required="!isEdit && !files.seaman_book" accept=".pdf,.jpg,.jpeg,.png">
                                        <div class="flex items-center gap-2.5 text-xs">
                                            <svg class="w-5 h-5 text-slate-400 group-hover:text-slate-600 transition shrink-0"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            <span class="text-slate-600 font-medium truncate max-w-sm"
                                                x-text="form.seaman_book_file ? form.seaman_book_file : 'Klik untuk memilih berkas Buku Pelaut (PDF/Foto, Maks. {{ \App\Models\DokumenKru::maxUploadLabel() }}{{ (int) config('filesystems.vercel_max_upload_kb', 10240) <= 4096 ? ', total gabungan maks. 4 MB' : '' }})'"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Modal Footer -->
                        <div
                            class="px-6 sm:px-8 py-4 bg-white border-t border-slate-100 flex items-center justify-end gap-2.5 shrink-0">
                            <button type="button" @click="closeAddCrewModal()"
                                class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" dusk="btn-simpan-kru" :disabled="isSaving"
                                class="px-5 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl shadow-sm transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-text="isSaving ? 'Menyimpan...' : (isEdit ? 'Simpan Perubahan' : 'Simpan Data Kru')"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        <!-- MODAL DETAIL PROFIL & 3 DOKUMEN LENGKAP -->
        <template x-teleport="body">
            <div x-cloak x-show="showDetailModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <template x-if="selectedCrew">
                    <div @click.away="closeDetail()"
                        class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[90vh] my-auto transition-all">

                        <!-- Header Detail -->
                        <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full font-bold text-xs flex items-center justify-center shrink-0 border border-slate-200 shadow-sm"
                                    :class="selectedCrew.color" x-text="selectedCrew.initials"></div>
                                <div>
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight"
                                        x-text="selectedCrew.nama"></h3>
                                    <p class="text-xs text-slate-500 mt-0.5"
                                        x-text="selectedCrew.posisi + ' • ID Pelaut: ' + selectedCrew.id"></p>
                                </div>
                            </div>
                            <button @click="closeDetail()"
                                class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                        </div>

                        <!-- Body Detail: Scrollable with Clean Unified Documents -->
                        <div class="p-6 sm:p-8 space-y-5 overflow-y-auto text-xs sm:text-sm text-slate-700">

                            <!-- Card 1: Identitas Personal Pelaut -->
                            <div class="bg-slate-50/80 rounded-2xl p-5 border border-slate-200 space-y-2.5">
                                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Identitas &
                                    Kontak Kru</h4>
                                <div class="grid grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <span class="text-slate-500 block">Nomor ID Pelaut:</span>
                                        <strong class="font-bold text-slate-900 font-mono"
                                            x-text="selectedCrew.id"></strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 block">Posisi:</span>
                                        <strong class="font-bold text-slate-900" x-text="selectedCrew.posisi"></strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 block">Nomor Kontak / WhatsApp:</span>
                                        <strong class="font-bold text-slate-900" x-text="selectedCrew.kontak"></strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 block">Kota Domisili (Home Base):</span>
                                        <strong class="font-bold text-slate-900" x-text="selectedCrew.domisili"></strong>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 2: Dokumen 1 - Sertifikat Kepelautan -->
                            <div class="bg-white rounded-2xl p-5 border border-slate-200 space-y-2.5 shadow-xs">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full"
                                            :class="docDotClass(selectedCrew.sertif_status_key)"></span>
                                        <span class="font-bold text-slate-900 text-xs">Sertifikat</span>
                                    </div>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                        :class="docBadgeClass(selectedCrew.sertif_status_key)"
                                        x-text="selectedCrew.sertif_status || 'Belum Diunggah'"></span>
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                                    <div>
                                        <span class="text-slate-500 block">Nomor Dokumen:</span>
                                        <span class="font-mono font-bold text-slate-800"
                                            x-text="selectedCrew.sertif_nomor"></span>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 block">Masa Berlaku:</span>
                                        <span :class="docDateClass(selectedCrew.sertif_status_key)"
                                            x-text="selectedCrew.sertif_exp"></span>
                                    </div>
                                </div>
                                <div
                                    class="pt-1 flex items-center justify-between gap-3 text-xs text-slate-500 border-t border-slate-100">
                                    <span class="truncate max-w-[260px]" x-text="selectedCrew.sertif_file"></span>
                                    <template x-if="selectedCrew.sertif_has_file && selectedCrew.sertif_file_url">
                                        <div class="flex items-center gap-3 shrink-0">
                                            <a :href="selectedCrew.sertif_file_url" target="_blank" rel="noopener"
                                                class="text-slate-700 font-bold hover:underline">Lihat</a>
                                            <a :href="selectedCrew.sertif_file_url + '?download=1'"
                                                class="text-sky-700 font-bold hover:underline">Unduh Berkas</a>
                                        </div>
                                    </template>
                                    <template x-if="!selectedCrew.sertif_has_file">
                                        <span class="text-[11px] text-slate-400 italic shrink-0">Berkas fisik belum
                                            diunggah</span>
                                    </template>
                                </div>
                            </div>

                            <!-- Card 3: Dokumen 2 - MCU Fit to Work -->
                            <div class="bg-white rounded-2xl p-5 border border-slate-200 space-y-2.5 shadow-xs">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full"
                                            :class="docDotClass(selectedCrew.mcu_status_key)"></span>
                                        <span class="font-bold text-slate-900 text-xs">Surat Keterangan MCU (Fit to
                                            Work)</span>
                                    </div>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                        :class="docBadgeClass(selectedCrew.mcu_status_key)"
                                        x-text="selectedCrew.mcu_status || 'Belum Diunggah'"></span>
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                                    <div>
                                        <span class="text-slate-500 block">Nomor MCU:</span>
                                        <span class="font-mono font-bold text-slate-800"
                                            x-text="selectedCrew.mcu_nomor"></span>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 block">Masa Berlaku:</span>
                                        <span :class="docDateClass(selectedCrew.mcu_status_key)"
                                            x-text="selectedCrew.mcu_exp"></span>
                                    </div>
                                </div>
                                <div
                                    class="pt-1 flex items-center justify-between gap-3 text-xs text-slate-500 border-t border-slate-100">
                                    <span class="truncate max-w-[260px]" x-text="selectedCrew.mcu_file"></span>
                                    <template x-if="selectedCrew.mcu_has_file && selectedCrew.mcu_file_url">
                                        <div class="flex items-center gap-3 shrink-0">
                                            <a :href="selectedCrew.mcu_file_url" target="_blank" rel="noopener"
                                                class="text-slate-700 font-bold hover:underline">Lihat</a>
                                            <a :href="selectedCrew.mcu_file_url + '?download=1'"
                                                class="text-sky-700 font-bold hover:underline">Unduh Berkas</a>
                                        </div>
                                    </template>
                                    <template x-if="!selectedCrew.mcu_has_file">
                                        <span class="text-[11px] text-slate-400 italic shrink-0">Berkas fisik belum
                                            diunggah</span>
                                    </template>
                                </div>
                            </div>

                            <!-- Card 4: Dokumen 3 - Buku Pelaut -->
                            <div class="bg-white rounded-2xl p-5 border border-slate-200 space-y-2.5 shadow-xs">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full"
                                            :class="docDotClass(selectedCrew.seaman_book_status_key)"></span>
                                        <span class="font-bold text-slate-900 text-xs">Buku Pelaut (Seaman Book)</span>
                                    </div>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                        :class="docBadgeClass(selectedCrew.seaman_book_status_key)"
                                        x-text="selectedCrew.seaman_book_status || 'Belum Diunggah'"></span>
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                                    <div>
                                        <span class="text-slate-500 block">Nomor Buku Pelaut:</span>
                                        <span class="font-mono font-bold text-slate-800"
                                            x-text="selectedCrew.seaman_book_nomor"></span>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 block">Masa Berlaku:</span>
                                        <span :class="docDateClass(selectedCrew.seaman_book_status_key)"
                                            x-text="selectedCrew.seaman_book_exp"></span>
                                    </div>
                                </div>
                                <div
                                    class="pt-1 flex items-center justify-between gap-3 text-xs text-slate-500 border-t border-slate-100">
                                    <span class="truncate max-w-[260px]" x-text="selectedCrew.seaman_book_file"></span>
                                    <template x-if="selectedCrew.seaman_book_has_file && selectedCrew.seaman_book_file_url">
                                        <div class="flex items-center gap-3 shrink-0">
                                            <a :href="selectedCrew.seaman_book_file_url" target="_blank" rel="noopener"
                                                class="text-slate-700 font-bold hover:underline">Lihat</a>
                                            <a :href="selectedCrew.seaman_book_file_url + '?download=1'"
                                                class="text-sky-700 font-bold hover:underline">Unduh Berkas</a>
                                        </div>
                                    </template>
                                    <template x-if="!selectedCrew.seaman_book_has_file">
                                        <span class="text-[11px] text-slate-400 italic shrink-0">Berkas fisik belum
                                            diunggah</span>
                                    </template>
                                </div>
                            </div>

                        </div>

                        <!-- Footer Detail: Aksi Hapus & Edit Bersampingan -->
                        <div
                            class="px-6 sm:px-8 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5 shrink-0">
                            <!-- Tombol Hapus & Edit Kru Bersampingan -->
                            <button type="button" @click="const c = selectedCrew; closeDetail(); confirmDelete(c)"
                                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 text-xs font-bold text-rose-700 bg-white hover:bg-rose-50 border border-rose-200 rounded-xl transition cursor-pointer shadow-xs"
                                title="Hapus Data Pelaut">
                                <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span>Hapus Kru Ini</span>
                            </button>
                            <button type="button" @click="const c = selectedCrew; closeDetail(); openEditModal(c)"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl transition cursor-pointer shadow-sm"
                                title="Edit Data Pelaut">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <span>Edit Data Kru</span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <!-- MODAL KONFIRMASI HAPUS DATA KRU -->
        <template x-teleport="body">
            <div x-cloak x-show="showDeleteModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-4"
                style="display: none;">
                <div @click.away="showDeleteModal = false"
                    class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col my-auto transition-all">
                    <div class="p-6 text-center">
                        <div
                            class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">Hapus Data Kru?</h3>
                        <p class="text-xs text-slate-500 mt-1.5">
                            Apakah Anda yakin ingin menghapus data pelaut <strong class="text-slate-800"
                                x-text="crewToDelete ? crewToDelete.nama : ''"></strong> (<span
                                x-text="crewToDelete ? crewToDelete.id : ''"></span>)? Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                        <button type="button" @click="showDeleteModal = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200/70 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="button" @click="deleteCrew()"
                            class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl transition shadow-sm cursor-pointer">
                            Ya, Hapus Data
                        </button>
                    </div>
                </div>
            </div>
        </template>
        <!-- MODAL PREVIEW & KIRIM PENGINGAT WHATSAPP DOKUMEN -->
        <template x-teleport="body">
            <div x-cloak x-show="showWaModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div @click.away="showWaModal = false"
                    class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col my-auto transition-all">

                    <!-- Modal Header -->
                    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shadow-sm shrink-0">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 tracking-tight">Kirim Pengingat Dokumen via
                                    WhatsApp</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Notifikasi otomatis mengenai status masa berlaku
                                    dokumen resmi pelaut.</p>
                            </div>
                        </div>
                        <button @click="showWaModal = false"
                            class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <!-- Modal Body -->
                    <div class="p-6 space-y-4 text-xs sm:text-sm text-slate-700">
                        <!-- Penerima Card -->
                        <div
                            class="bg-slate-50 p-4 rounded-xl border border-slate-200/90 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Penerima
                                    Pesan</span>
                                <span class="font-extrabold text-slate-900 text-sm block mt-0.5"
                                    x-text="waData.crew ? waData.crew.nama : ''"></span>
                                <span class="text-xs text-slate-600 font-medium"
                                    x-text="waData.crew ? waData.crew.posisi : ''"></span>
                            </div>
                            <div class="text-right">
                                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">No.
                                    WhatsApp</span>
                                <span class="font-mono font-bold text-emerald-700 text-xs block mt-0.5"
                                    x-text="waData.crew ? waData.crew.kontak : ''"></span>
                            </div>
                        </div>

                        <!-- Alert Banner Status Dokumen -->
                        <template x-if="waData.crew && waData.crew.alertType === 'expired'">
                            <div
                                class="p-3 bg-rose-50 rounded-xl border border-rose-200 flex items-start gap-2.5 text-xs text-rose-800">
                                <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <div>
                                    <strong class="font-extrabold text-rose-700" x-text="waData.crew.alertTitle"></strong>
                                    <p class="text-[11px] text-rose-600 mt-0.5" x-text="waData.crew.alertDesc"></p>
                                </div>
                            </div>
                        </template>

                        <template x-if="waData.crew && waData.crew.alertType === 'warning'">
                            <div
                                class="p-3 bg-amber-50 rounded-xl border border-amber-200 flex items-start gap-2.5 text-xs text-amber-800">
                                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <strong class="font-extrabold text-amber-900" x-text="waData.crew.alertTitle"></strong>
                                    <p class="text-[11px] text-amber-700 mt-0.5" x-text="waData.crew.alertDesc"></p>
                                </div>
                            </div>
                        </template>

                        <template x-if="waData.crew && waData.crew.alertType === 'valid'">
                            <div
                                class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 flex items-start gap-2.5 text-xs text-emerald-800">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <div>
                                    <strong class="font-extrabold text-emerald-800"
                                        x-text="waData.crew.alertTitle"></strong>
                                    <p class="text-[11px] text-emerald-700 mt-0.5" x-text="waData.crew.alertDesc"></p>
                                </div>
                            </div>
                        </template>

                        <!-- Textarea Preview Pesan WhatsApp -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5 text-xs">Isi Template Pesan WhatsApp <span
                                    class="text-slate-400 font-normal">(Dapat diedit sebelum dikirim)</span></label>
                            <textarea x-model="waData.message" rows="7"
                                class="w-full text-xs p-3.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 font-medium text-slate-800 transition shadow-sm leading-relaxed"
                                placeholder="Tulis pesan pengingat..."></textarea>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div
                        class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5 shrink-0">
                        <button type="button" @click="showWaModal = false"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-200/70 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="button" @click="sendWaMessage()"
                            class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition cursor-pointer">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                            </svg>
                            <span>Buka WhatsApp & Kirim</span>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </main>
@endsection