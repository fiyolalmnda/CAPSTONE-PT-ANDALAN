@extends('layouts.dashboard')

@section('title', 'Pembuatan Surat Mutasi - Crewing Executive | PT Andalan')
@section('page-title', 'Pembuatan Surat Mutasi Kru')
@section('page-subtitle', 'Penerbitan Surat Perintah Mutasi (SPM) resmi untuk penugasan, rotasi, dan pergantian kru armada.')

@section('main-content')
    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }

            #surat-mutasi-print-area,
            #surat-mutasi-print-area * {
                visibility: visible !important;
            }

            #surat-mutasi-print-area {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                border: none !important;
                box-shadow: none !important;
                padding: 16px !important;
                margin: 0 !important;
            }
        }
    </style>
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data='{
            plottingTemplates: @json($plottingTemplates, JSON_HEX_APOS),
            masterCrew: @json($masterCrew, JSON_HEX_APOS),
            csrfToken: document.querySelector("meta[name=csrf-token]")?.content || "",
            refPlotting: @json($selectedRef, JSON_HEX_APOS),
            noSurat: @json($suggestedNoSurat, JSON_HEX_APOS | JSON_UNESCAPED_SLASHES),
            tglSurat: "",
            jenisMutasi: "",
            namaKapal: "",
            pelabuhanHandover: "",
            tglEfektif: "",
            penandatangan: "",
            posisiPenandatangan: "",
            catatanKhusus: "",
            kruList: [],
            issuedNoSurat: "",
            issuedPdfUrl: "",
            showSuccessModal: false,
            toastMessage: "",
            showToast: false,

            init() {
                if (this.refPlotting) {
                    this.loadPlottingTemplate(this.refPlotting, true);
                }
            },

            onSelectCrewOn(idx, nama) {
                const found = this.masterCrew.find(c => c.nama === nama);
                if (found) {
                    this.kruList[idx].namaOn = found.nama;
                    this.kruList[idx].posisiOn = found.posisi;
                    this.kruList[idx].noBukuPelautOn = found.noBukuPelaut;
                } else {
                    this.kruList[idx].namaOn = "";
                    this.kruList[idx].posisiOn = "";
                    this.kruList[idx].noBukuPelautOn = "";
                }
            },

            onSelectCrewOff(idx, nama) {
                const found = this.masterCrew.find(c => c.nama === nama);
                if (found) {
                    this.kruList[idx].namaOff = found.nama;
                    this.kruList[idx].posisiOff = found.posisi;
                    this.kruList[idx].noBukuPelautOff = found.noBukuPelaut;
                } else {
                    this.kruList[idx].namaOff = "";
                    this.kruList[idx].posisiOff = "";
                    this.kruList[idx].noBukuPelautOff = "";
                }
            },

            notify(msg) {
                this.toastMessage = msg;
                this.showToast = true;
                setTimeout(() => this.showToast = false, 4000);
            },

            loadPlottingTemplate(val, silent = false) {
                if (!val) return;
                const tpl = this.plottingTemplates.find(t => t.cc_id === val);
                if (!tpl) return;
                this.namaKapal = tpl.kapal;
                this.pelabuhanHandover = tpl.pelabuhan;
                this.tglEfektif = tpl.tglEfektif;
                if (tpl.jenisMutasi) {
                    this.jenisMutasi = tpl.jenisMutasi;
                }
                this.kruList = JSON.parse(JSON.stringify(tpl.kruList || []));
                if (!silent) {
                    this.notify(`Usulan plotting ${tpl.cc_id} (${tpl.kapal}, ${this.kruList.length} kru) dimuat ke dalam 1 surat mutasi.`);
                }
            },

            addKruRow() {
                this.kruList.push({
                    namaOn: "",
                    posisiOn: "",
                    noBukuPelautOn: "",
                    mcuStatus: "",
                    namaOff: "",
                    posisiOff: "",
                    noBukuPelautOff: "",
                    alasanOff: ""
                });
                this.notify("Baris kru ditambahkan.");
            },

            removeKruRow(index) {
                this.kruList.splice(index, 1);
                this.notify("Baris kru dihapus.");
            },

            async terbitkanSurat() {
                const formEl = this.$refs.spmForm;
                if (formEl && !formEl.reportValidity()) {
                    return;
                }
                if (this.kruList.length === 0 || this.kruList.some(k => !k.namaOn)) {
                    alert("Tambahkan minimal 1 Kru Naik (Onboard) sebelum menerbitkan surat mutasi.");
                    return;
                }
                try {
                    const res = await fetch("{{ route("crewing-executive.surat-mutasi.store") }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": this.csrfToken
                        },
                        body: JSON.stringify({
                            ref_plotting: this.refPlotting || null,
                            nama_kapal: this.namaKapal,
                            pelabuhan: this.pelabuhanHandover,
                            no_surat: this.noSurat,
                            tgl_surat: this.tglSurat || null,
                            tgl_efektif: this.tglEfektif,
                            jenis_mutasi: this.jenisMutasi || null,
                            penandatangan: this.penandatangan || null,
                            posisi_penandatangan: this.posisiPenandatangan,
                            catatan: this.catatanKhusus,
                            kru_list: this.kruList
                        })
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const err = data.errors ? Object.values(data.errors)[0][0] : (data.message || "Gagal menerbitkan SPM.");
                        alert(err);
                        return;
                    }
                    this.issuedNoSurat = data.no_surat || this.noSurat;
                    this.issuedPdfUrl = data.pdf_url || "";
                    this.showSuccessModal = true;
                    this.notify(data.message);
                } catch (e) {
                    alert("Gagal menerbitkan Surat Mutasi ke database.");
                }
            },

            printSurat() {
                window.print();
            }
        }'>

        <!-- Notification Toast -->
        <div x-cloak x-show="showToast" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>

        <!-- Main Grid: Generator Form (Left) & Real-time Letterhead Preview (Right) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Generator (Left: 5 cols) -->
            <div class="lg:col-span-5 space-y-5">
                <form x-ref="spmForm" @submit.prevent="terbitkanSurat()"
                    class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md space-y-4">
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

                    <!-- Rujukan Plotting (Opsional / Kosong di awal) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rujukan Usulan Plotting
                            (Opsional):</label>
                        <select x-model="refPlotting" @change="loadPlottingTemplate($event.target.value)"
                            class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2.5 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-[#0B1E36]">
                            <option value="">-- Pilih Rujukan Plotting (Opsional) --</option>
                            <template x-for="tpl in plottingTemplates" :key="tpl.cc_id">
                                <option :value="tpl.cc_id"
                                    x-text="tpl.cc_id + ' - ' + tpl.kapal + ' (' + tpl.pelabuhan + ')'"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Nomor Surat (Otomatis) & Tanggal Terbit -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nomor Surat (SPM): <span
                                    class="text-rose-500">*</span></label>
                            <input type="text" dusk="spm-no-surat" x-model="noSurat" required
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-mono font-bold text-[#0B1E36]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Terbit: <span
                                    class="text-rose-500">*</span></label>
                            <input type="date" dusk="spm-tgl-surat" x-model="tglSurat" required
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-medium text-slate-800">
                        </div>
                    </div>

                    <!-- Kapal & Jenis Mutasi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Kapal Penugasan: <span
                                    class="text-rose-500">*</span></label>
                            <select dusk="spm-kapal" x-model="namaKapal" required
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-bold text-slate-800">
                                <option value="" disabled>-- Pilih Kapal --</option>
                                @foreach ($kapalList as $kapal)
                                    <option value="{{ $kapal->nama_kapal }}">{{ $kapal->nama_kapal }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Jenis Mutasi: <span
                                    class="text-rose-500">*</span></label>
                            <select dusk="spm-jenis" x-model="jenisMutasi" required
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-medium text-slate-800">
                                <option value="" disabled>-- Pilih Jenis Mutasi --</option>
                                <option value="Rotasi Antar Kru (Crew Change)">Rotasi Antar Kru (Crew Change)</option>
                                <option value="Penugasan Baru (Onboard)">Penugasan Baru (Onboard)</option>
                                <option value="Penurunan Kru (Offboard)">Penurunan Kru (Offboard)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Pelabuhan & Tanggal Efektif -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pelabuhan Handover: <span
                                    class="text-rose-500">*</span></label>
                            <select dusk="spm-pelabuhan" x-model="pelabuhanHandover" required
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-medium text-slate-800">
                                <option value="" disabled>-- Pilih Pelabuhan --</option>
                                <option value="Pelabuhan Tanjung Priok">Pelabuhan Tanjung Priok</option>
                                <option value="Pelabuhan Kalimantan">Pelabuhan Kalimantan</option>
                                <option value="Pelabuhan Banyuwangi">Pelabuhan Banyuwangi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Efektif Onboard:
                                <span class="text-rose-500">*</span></label>
                            <input type="date" dusk="spm-tgl-efektif" x-model="tglEfektif" required
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-bold text-emerald-700">
                        </div>
                    </div>

                    <!-- Daftar Kru yang Dimutasi -->
                    <div class="pt-2">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar Kru Yang
                                Dimutasi</label>
                            <button dusk="btn-spm-tambah-kru" @click="addKruRow()" type="button"
                                class="text-[11px] text-cyan-700 hover:text-cyan-900 font-bold flex items-center gap-1 cursor-pointer">
                                + Tambah Kru
                            </button>
                        </div>

                        <div x-show="kruList.length === 0"
                            class="p-4 text-center text-xs text-slate-400 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                            Belum ada kru dipilih. Pilih Rujukan Plotting atau klik <strong>+ Tambah Kru</strong>.
                        </div>

                        <div class="space-y-3">
                            <template x-for="(kru, idx) in kruList" :key="idx">
                                <div
                                    class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 relative space-y-3 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-[#0B1E36]" x-text="'Kru #' + (idx + 1)"></span>
                                        <button type="button" @click="removeKruRow(idx)"
                                            class="text-rose-500 hover:text-rose-700 font-bold text-sm cursor-pointer"
                                            title="Hapus Kru">&times;</button>
                                    </div>

                                    <!-- Kru Naik (Onboard) -->
                                    <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-2">
                                        <span class="text-[10px] text-emerald-700 font-bold block uppercase">Kru Naik
                                            (Onboard)</span>
                                        <div>
                                            <select :dusk="'spm-kru-on-' + idx" :value="kru.namaOn"
                                                @change="onSelectCrewOn(idx, $event.target.value)" required
                                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-1.5 font-semibold text-slate-800">
                                                <option value="">-- Pilih Kru Naik --</option>
                                                <template x-for="c in masterCrew" :key="'on-' + c.kru_id">
                                                    <option :value="c.nama" :selected="c.nama === kru.namaOn"
                                                        x-text="c.nama + ' — ' + c.posisi + ' (' + c.noBukuPelaut + ')'">
                                                    </option>
                                                </template>
                                            </select>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <span class="text-[10px] text-slate-500 font-semibold block">Posisi:</span>
                                                <input type="text" x-model="kru.posisiOn" readonly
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
                                        <span class="text-[10px] text-amber-700 font-bold block uppercase">Kru Turun /
                                            Offboard (Opsional)</span>
                                        <div>
                                            <select :value="kru.namaOff" @change="onSelectCrewOff(idx, $event.target.value)"
                                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-1.5 font-semibold text-slate-800">
                                                <option value="">-- Tidak Ada / Pilih Kru Turun --</option>
                                                <template x-for="c in masterCrew" :key="'off-' + c.kru_id">
                                                    <option :value="c.nama" :selected="c.nama === kru.namaOff"
                                                        x-text="c.nama + ' — ' + c.posisi + ' (' + c.noBukuPelaut + ')'">
                                                    </option>
                                                </template>
                                            </select>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <span class="text-[10px] text-slate-500 font-semibold block">Posisi:</span>
                                                <input type="text" x-model="kru.posisiOff" readonly
                                                    class="w-full text-xs bg-slate-100 border border-slate-200 rounded-lg p-1.5 font-medium text-slate-700 cursor-not-allowed">
                                            </div>
                                            <div>
                                                <span class="text-[10px] text-slate-500 font-semibold block">Alasan
                                                    Offboard:</span>
                                                <select x-model="kru.alasanOff"
                                                    class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-1.5 font-medium text-slate-700">
                                                    <option value="">-- Pilih Alasan --</option>
                                                    <option value="Cuti">Cuti</option>
                                                    <option value="Selesai Kontrak">Selesai Kontrak</option>
                                                    <option value="Sakit">Sakit</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Catatan Khusus -->
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Ketentuan &amp; Instruksi
                            Tambahan:</label>
                        <textarea x-model="catatanKhusus" rows="3" placeholder="Tuliskan instruksi tambahan (opsional)..."
                            class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2.5 font-normal text-slate-700 focus:bg-white focus:outline-none focus:border-[#0B1E36]"></textarea>
                    </div>

                    <!-- Pejabat Penandatangan -->
                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Penandatangan: <span
                                    class="text-rose-500">*</span></label>
                            <input type="text" dusk="spm-penandatangan" x-model="penandatangan" required
                                placeholder="Nama penandatangan..."
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-bold text-slate-800">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Posisi: <span
                                    class="text-rose-500">*</span></label>
                            <input type="text" dusk="spm-posisi-ttd" x-model="posisiPenandatangan" required
                                placeholder="Contoh: Crewing Executive"
                                class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-2 font-medium text-slate-800">
                        </div>
                    </div>

                    <!-- Action Button Toolbar -->
                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2">
                        <button type="submit" dusk="btn-terbitkan-spm"
                            class="w-full sm:flex-1 py-2.5 px-4 bg-[#0B1E36] hover:bg-[#081728] text-white rounded-xl font-bold text-xs shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span>Sahkan &amp; Terbitkan SPM</span>
                        </button>
                        <button @click="printSurat()" type="button"
                            class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-xl text-slate-700 font-semibold text-xs transition flex items-center gap-1.5 cursor-pointer">
                            <span>Cetak</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Real-time Live Letterhead Preview (Right: 7 cols) -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 shadow-lg min-h-[700px] flex flex-col justify-between"
                    id="surat-mutasi-print-area">
                    <div>
                        <div class="border-b-2 border-slate-900 pb-3 mb-1">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-14 h-14 rounded-xl bg-[#0B1E36] flex items-center justify-center text-white shrink-0 shadow-sm">
                                    <svg class="w-8 h-8 text-cyan-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h1 class="text-base sm:text-lg font-black text-slate-900 uppercase tracking-wider">PT
                                        ANDALAN MARITIM LOGISTIK</h1>
                                    <p class="text-[11px] font-semibold text-slate-600">DIVISI CREW MANAGEMENT &amp; MARINE
                                        HUMAN RESOURCES</p>
                                    <p class="text-[10px] text-slate-500 mt-0.5 leading-tight">
                                        Gedung Graha Maritim Lt. 8, Jl. Pelabuhan Utama No. 45, Tanjung Priok, Jakarta Utara
                                        14310
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-slate-900 mb-5"></div>

                        <div class="text-center my-4 space-y-1">
                            <h2
                                class="text-sm sm:text-base font-extrabold text-slate-900 tracking-wide underline uppercase">
                                SURAT PERINTAH MUTASI PELAUT (SPM)
                            </h2>
                            <div class="text-xs font-mono font-bold text-slate-700" x-text="'Nomor: ' + (noSurat || '-')">
                            </div>
                        </div>

                        <div class="text-xs text-slate-800 space-y-3 leading-relaxed mt-4">
                            <p>
                                Menindaklanjuti rencana penugasan dan rotasi kru kapal <strong
                                    x-text="refPlotting || '-'"></strong> demi kelancaran operasional pelayaran armada PT
                                Andalan Maritim Logistik, dengan ini diterbitkan Surat Perintah Mutasi kepada:
                            </p>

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
                                                        x-text="kru.posisiOn || '-'"></div>
                                                    <div class="text-[10px] font-mono text-slate-500"
                                                        x-text="'Buku Pelaut: ' + (kru.noBukuPelautOn || '-')"></div>
                                                </td>
                                                <td class="py-2 px-3 align-top">
                                                    <div class="font-bold text-slate-900" x-text="kru.namaOff || '-'"></div>
                                                    <div class="text-[10px] font-semibold text-slate-600"
                                                        x-text="kru.posisiOff || '-'"></div>
                                                    <div class="text-[10px] text-slate-500"
                                                        x-text="'Alasan: ' + (kru.alasanOff || '-')"></div>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="kruList.length === 0">
                                            <td colspan="3" class="py-5 text-center text-slate-400">Belum ada kru dimasukkan
                                                pada surat mutasi ini.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-1.5 text-xs">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <div>
                                        <span class="text-slate-500 text-[10px] block">Kapal Tujuan Penugasan:</span>
                                        <strong class="text-slate-900 text-sm" x-text="namaKapal || '-'"></strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 text-[10px] block">Pelabuhan Serah Terima
                                            (Handover):</span>
                                        <strong class="text-slate-900" x-text="pelabuhanHandover || '-'"></strong>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 border-t border-slate-200/60">
                                    <div>
                                        <span class="text-slate-500 text-[10px] block">Tanggal Efektif Onboard:</span>
                                        <strong class="text-emerald-700" x-text="tglEfektif || '-'"></strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 text-[10px] block">Jenis Mutasi:</span>
                                        <strong class="text-slate-800" x-text="jenisMutasi || '-'"></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-1 pt-1">
                                <div class="font-bold text-slate-900 text-[11px]">KETENTUAN DAN INSTRUKSI OPERASIONAL:</div>
                                <ol class="list-decimal list-inside space-y-1 text-[11px] text-slate-700 pl-1">
                                    <li>Kru yang bersangkutan wajib melaksanakan serah terima posisi (handover) secara
                                        tertib dengan menandatangani dokumen Master Turn-Over Record.</li>
                                    <li>Seluruh kru wajib mematuhi Sistem Manajemen Keselamatan (ISM Code) dan Kebijakan
                                        Mutu PT Andalan Maritim Logistik.</li>
                                    <li x-show="catatanKhusus"><span x-text="catatanKhusus"></span></li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-slate-200 flex items-end justify-between">
                        <div class="text-[10px] text-slate-400 space-y-0.5">
                            <div>Tembusan:</div>
                            <div>1. Nahkoda <span x-text="namaKapal || '-'"></span></div>
                            <div>2. Head of Support Service</div>
                            <div>3. Arsip Divisi Crewing</div>
                        </div>

                        <div class="text-center relative pr-4">
                            <div class="text-[11px] text-slate-600 mb-1" x-text="'Jakarta, ' + (tglSurat || '-')"></div>
                            <div class="text-[11px] font-bold text-slate-800">PT ANDALAN MARITIM LOGISTIK</div>
                            <div class="h-16 flex items-center justify-center relative my-1">
                                <div class="text-indigo-900 font-serif italic text-lg font-bold tracking-wider select-none"
                                    x-text="penandatangan || ''"></div>
                            </div>
                            <div class="text-xs font-bold text-slate-900 underline"
                                x-text="penandatangan || '.........................'"></div>
                            <div class="text-[10px] text-slate-500 font-semibold"
                                x-text="posisiPenandatangan || '.........................'"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Success SPM -->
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
                            x-text="'SPM Nomor ' + (issuedNoSurat || noSurat) + ' untuk ' + namaKapal + ' (' + kruList.length + ' kru dalam 1 file PDF) telah resmi disimpan di database.'">
                        </p>
                    </div>
                    <div class="pt-2 flex flex-col gap-2">
                        <a x-show="issuedPdfUrl" :href="issuedPdfUrl"
                            class="w-full py-2.5 px-4 bg-[#0B1E36] hover:bg-[#162f52] text-white rounded-xl font-bold text-xs shadow-md transition inline-flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Unduh Surat Mutasi (1 File PDF)</span>
                        </a>
                        <a href="{{ route('crewing-executive.calling-kru') }}"
                            class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs shadow-md transition">
                            Lanjut Pemanggilan Kru via WhatsApp (Satu per Satu)
                        </a>
                        <a href="{{ route('crewing-executive.riwayat-mutasi') }}"
                            class="w-full py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs transition">
                            Lihat Riwayat &amp; Arsip Mutasi
                        </a>
                    </div>
                </div>
            </div>
        </template>
    </main>
@endsection