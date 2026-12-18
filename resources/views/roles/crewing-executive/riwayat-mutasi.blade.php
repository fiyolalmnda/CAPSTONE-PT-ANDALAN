@extends('layouts.dashboard')

@section('title', 'Riwayat Mutasi - Crewing Executive | PT Andalan')
@section('page-title', 'Riwayat & Arsip Surat Mutasi')
@section('page-subtitle', 'Daftar arsip Surat Perintah Mutasi (SPM) resmi (1 file PDF per surat berisi seluruh daftar kru). Pengiriman WhatsApp dilakukan satu per satu ke tiap kru.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
            searchQuery: '',
            selectedKapal: 'semua',
            selectedJenis: 'semua',
            selectedBulan: 'semua',
            showViewModal: false,
            showWaModal: false,
            selectedSpm: null,
            selectedWaSpm: null,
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
                if (!spm || !spm.pdfUrl) return;
                window.location.href = spm.pdfUrl;
                this.notify(`Mengunduh 1 file PDF SPM ${spm.noSurat} (${spm.crewCount} kru)...`);
            },

            openWaList(spm) {
                if (!spm || !spm.crews || spm.crews.length === 0) return;
                if (spm.crews.length === 1) {
                    this.shareWaCrew(spm, spm.crews[0]);
                    return;
                }
                this.selectedWaSpm = spm;
                this.showWaModal = true;
            },

            shareWaCrew(spm, crew) {
                const msg = encodeURIComponent(`Halo Yth. Sdr. ${crew.kruOn} (${crew.posisiOn}), ini adalah pemberitahuan resmi Surat Perintah Mutasi (SPM) No: ${spm.noSurat} untuk penugasan di kapal ${spm.kapal} (${spm.pelabuhan}) terhitung efektif tanggal ${spm.tglEfektif}. File PDF SPM resmi dapat dilampirkan sebagai dokumen dinas penugasan.`);
                const url = `https://wa.me/${crew.waRaw}?text=${msg}`;
                window.open(url, '_blank');
                this.notify(`Membuka WhatsApp untuk mengirim info SPM ke ${crew.kruOn}...`);
            },

            spmList: {{ \Illuminate\Support\Js::from($initialSpm) }},

            get totalKruSelesai() {
                return this.spmList.reduce((acc, s) => acc + Number(s.doneCount || 0), 0);
            },

            get filteredSpm() {
                return this.spmList.filter(s => {
                    const q = this.searchQuery.trim().toLowerCase();
                    const matchSearch = q === '' ||
                        (s.noSurat || '').toLowerCase().includes(q) ||
                        (s.refPlotting || '').toLowerCase().includes(q) ||
                        (s.kapal || '').toLowerCase().includes(q) ||
                        (s.crews || []).some(c =>
                            (c.kruOn || '').toLowerCase().includes(q) ||
                            (c.kruOff || '').toLowerCase().includes(q) ||
                            (c.posisiOn || '').toLowerCase().includes(q) ||
                            (c.posisiOff || '').toLowerCase().includes(q)
                        );

                    const matchKapal = this.selectedKapal === 'semua' || s.kapal === this.selectedKapal;
                    const matchJenis = this.selectedJenis === 'semua' || s.jenisFilter === this.selectedJenis || s.jenisMutasi === this.selectedJenis;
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

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Total Dokumen SPM</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5" x-text="spmList.length">
                    {{ count($initialSpm) }}</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Arsip surat resmi
                    ({{ $totalKruDimutasi ?? 0 }} personil pelaut)</span>
            </div>

            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">SPM Dalam Proses
                    Onboard</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5"
                    x-text="spmList.filter(s => s.dbStatus !== 'Selesai' && s.dbStatus !== 'Dibatalkan').length">
                    {{ collect($initialSpm)->whereNotIn('dbStatus', ['Selesai', 'Dibatalkan'])->count() }}</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1">Menunggu pelaksanaan onboard kru</span>
            </div>

            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Pelaut Berhasil
                    Dimutasi</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5" x-text="totalKruSelesai">
                    {{ $totalKruSelesai ?? 0 }}</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Handover kapal berlangsung tertib</span>
            </div>
        </div>

        <!-- Table of Mutation History -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div
                class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Arsip Surat Perintah Mutasi Pelaut (SPM)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Setiap nomor SPM memuat seluruh daftar kru dalam 1 file PDF
                        resmi. Untuk kirim ke WhatsApp, pilih tiap kru satu per satu.</p>
                </div>
            </div>

            <!-- Toolbar Pencarian & Filter Terpadu -->
            <div
                class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari nomor SPM, kapal, atau nama pelaut..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Kapal:</span>
                        <select x-model="selectedKapal"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Kapal</option>
                            @foreach ($kapalNames as $kn)
                                <option value="{{ $kn }}">{{ $kn }}</option>
                            @endforeach
                        </select>
                    </div>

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

                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Bulan:</span>
                        <select x-model="selectedBulan"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Periode</option>
                            @foreach ($periodeOptions as $opt)
                                <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button @click="resetFilter()"
                        class="px-3.5 py-2 text-xs text-rose-600 hover:text-rose-700 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 rounded-xl font-bold shadow-sm transition cursor-pointer"
                        title="Reset filter pencarian">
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
                                <tr
                                    class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                    <th class="py-3 px-5">NOMOR SPM &amp; TANGGAL</th>
                                    <th class="py-3 px-4">KAPAL &amp; PELABUHAN</th>
                                    <th class="py-3 px-4">DAFTAR KRU DALAM SURAT (1 PDF)</th>
                                    <th class="py-3 px-4">JENIS MUTASI</th>
                                    <th class="py-3 px-4">STATUS PELAKSANAAN</th>
                                    <th class="py-3 px-5 text-center">AKSI DOKUMEN</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                                <template x-for="spm in filteredSpm" :key="spm.noSurat">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <!-- Nomor SPM & Tanggal -->
                                        <td class="py-3.5 px-5 align-top">
                                            <div class="font-bold text-[#0B1E36] font-mono" x-text="spm.noSurat"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5"
                                                x-text="'Terbit: ' + spm.tglSurat"></div>
                                            <div class="text-[10px] text-slate-400 font-mono"
                                                x-text="'Ref: ' + spm.refPlotting"></div>
                                        </td>

                                        <!-- Kapal & Pelabuhan -->
                                        <td class="py-3.5 px-4 align-top">
                                            <div class="font-bold text-slate-900" x-text="spm.kapal"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5" x-text="spm.pelabuhan"></div>
                                            <div class="text-[10px] text-emerald-700 font-semibold mt-0.5"
                                                x-text="'Efektif: ' + spm.tglEfektif"></div>
                                        </td>

                                        <!-- Daftar Semua Kru dalam 1 Surat -->
                                        <td class="py-3.5 px-4 align-top min-w-[260px]">
                                            <div class="mb-1.5">
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-50 text-sky-800 border border-sky-200"
                                                    x-text="spm.crewCount + ' Kru dalam 1 Dokumen SPM'"></span>
                                            </div>
                                            <div class="space-y-1">
                                                <template x-for="(c, cIdx) in spm.crews" :key="c.mutasiId || cIdx">
                                                    <div class="text-[11px] leading-snug">
                                                        <span class="text-slate-400 font-bold"
                                                            x-text="(cIdx + 1) + '.'"></span>
                                                        <span class="font-bold text-slate-900" x-text="c.kruOn"></span>
                                                        <span class="text-slate-500" x-text="'(' + c.posisiOn + ')'"></span>
                                                        <template x-if="c.kruOff && c.kruOff !== '-'">
                                                            <span class="text-[10px] text-amber-700 font-semibold"
                                                                x-text="' ← ganti ' + c.kruOff"></span>
                                                        </template>
                                                    </div>
                                                </template>
                                            </div>
                                        </td>

                                        <!-- Jenis Mutasi -->
                                        <td class="py-3.5 px-4 align-top">
                                            <span class="text-slate-700 font-medium" x-text="spm.jenisMutasi"></span>
                                        </td>

                                        <!-- Status Pelaksanaan -->
                                        <td class="py-3.5 px-4 align-top">
                                            <span class="font-semibold text-slate-700"
                                                x-text="spm.statusPelaksanaan"></span>
                                        </td>

                                        <!-- Aksi Dokumen -->
                                        <td class="py-3.5 px-5 align-top text-center whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button type="button" @click="viewSurat(spm)"
                                                    class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold text-[11px] transition cursor-pointer"
                                                    title="Lihat Pratinjau Lengkap Seluruh Kru">
                                                    Lihat
                                                </button>

                                                <button type="button" @click="downloadPdf(spm)"
                                                    class="px-2.5 py-1 rounded-lg bg-[#0B1E36] hover:bg-[#162f52] text-white font-semibold text-[11px] transition cursor-pointer shadow-xs"
                                                    title="Unduh 1 File PDF Berisi Semua Kru">
                                                    PDF
                                                </button>

                                                <button type="button" @click="openWaList(spm)"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] shadow-sm transition cursor-pointer"
                                                    title="Kirim Informasi SPM via WhatsApp Satu per Satu ke Tiap Kru">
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
                                <tr x-show="filteredSpm.length === 0">
                                    <td colspan="6" class="py-10 text-center text-slate-400 text-xs font-medium">
                                        Belum ada arsip Surat Perintah Mutasi yang sesuai filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal View Surat Mutasi Resmi (1 Dokumen Memuat Seluruh Daftar Kru) -->
        <template x-teleport="body">
            <div x-cloak x-show="showViewModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5 w-screen h-screen min-h-screen"
                style="display: none;">
                <template x-if="selectedSpm">
                    <div class="bg-white w-full max-w-3xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto"
                        @click.outside="showViewModal = false">

                        <!-- Modal Header Toolbar -->
                        <div
                            class="px-6 py-4.5 bg-white border-b border-slate-100 flex items-center justify-between shrink-0">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="font-bold text-sm text-slate-900">Pratinjau Dokumen Resmi Arsip SPM</span>
                                <span
                                    class="text-xs font-mono font-bold text-slate-700 bg-slate-100 px-2.5 py-0.5 rounded-lg border border-slate-200"
                                    x-text="selectedSpm.noSurat"></span>
                                <span
                                    class="text-[11px] font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-lg border border-sky-200"
                                    x-text="selectedSpm.crewCount + ' Kru'"></span>
                            </div>
                            <button @click="showViewModal = false"
                                class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                        </div>

                        <!-- Letter Body with Kop Surat -->
                        <div class="p-6 sm:p-8 space-y-4 max-h-[75vh] overflow-y-auto">
                            <!-- Kop Surat Resmi -->
                            <div class="border-b-2 border-slate-900 pb-3 mb-1">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-14 h-14 rounded-xl bg-[#0B1E36] flex items-center justify-center text-white shrink-0 shadow-sm">
                                        <svg class="w-8 h-8 text-cyan-400" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4M3 19c2 0 3-1 4.5-1s2.5 1 4.5 1 3-1 4.5-1 2.5 1 4.5 1" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h1 class="text-base sm:text-lg font-black text-slate-900 uppercase tracking-wider">
                                            PT
                                            ANDALAN MARITIM LOGISTIK</h1>
                                        <p class="text-[11px] font-semibold text-slate-600">DIVISI CREW MANAGEMENT &amp;
                                            MARINE
                                            HUMAN RESOURCES</p>
                                        <p class="text-[10px] text-slate-500 mt-0.5 leading-tight">
                                            Gedung Graha Maritim Lt. 8, Jl. Pelabuhan Utama No. 45, Tanjung Priok, Jakarta
                                            Utara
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
                                    Berdasarkan persetujuan Crewing Manager atas usulan plotting
                                    <strong x-text="selectedSpm.refPlotting"></strong> demi kelancaran operasional pelayaran
                                    armada PT Andalan Maritim Logistik, Manajemen Crewing dengan ini menetapkan mutasi dinas
                                    bagi <strong x-text="selectedSpm.crewCount + ' orang personil pelaut'"></strong>:
                                </p>

                                <!-- Tabel Lengkap Seluruh Kru dalam 1 Surat -->
                                <div class="overflow-hidden rounded-xl border border-slate-300">
                                    <table class="w-full text-[11px] text-left border-collapse">
                                        <thead class="bg-[#0B1E36] text-white font-bold uppercase text-[9px]">
                                            <tr>
                                                <th class="py-2 px-3 text-center w-10">NO</th>
                                                <th class="py-2 px-3">KRU NAIK (ONBOARD)</th>
                                                <th class="py-2 px-3">POSISI &amp; BUKU PELAUT</th>
                                                <th class="py-2 px-3">KRU TURUN (OFFBOARD)</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-200 bg-white">
                                            <template x-for="(crew, idx) in selectedSpm.crews" :key="crew.mutasiId || idx">
                                                <tr>
                                                    <td class="py-2 px-3 text-center font-bold text-slate-700 align-top"
                                                        x-text="idx + 1"></td>
                                                    <td class="py-2 px-3 align-top">
                                                        <div class="font-bold text-slate-900" x-text="crew.kruOn"></div>
                                                        <div class="text-[10px] text-slate-500"
                                                            x-text="crew.statusPelaksanaan"></div>
                                                    </td>
                                                    <td class="py-2 px-3 align-top">
                                                        <div class="font-semibold text-slate-800" x-text="crew.posisiOn">
                                                        </div>
                                                        <div class="text-[10px] font-mono text-slate-500"
                                                            x-text="'BP: ' + crew.noBukuPelautOn"></div>
                                                    </td>
                                                    <td class="py-2 px-3 align-top">
                                                        <template x-if="crew.kruOff && crew.kruOff !== '-'">
                                                            <div>
                                                                <div class="font-bold text-slate-900" x-text="crew.kruOff">
                                                                </div>
                                                                <div class="text-[10px] text-slate-500"
                                                                    x-text="crew.posisiOff + ' • ' + crew.alasanOff"></div>
                                                            </div>
                                                        </template>
                                                        <template x-if="!crew.kruOff || crew.kruOff === '-'">
                                                            <span class="text-[10px] text-slate-400">- (Onboard Baru)</span>
                                                        </template>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>

                                <div
                                    class="p-3 bg-slate-50 rounded-xl border border-slate-200 grid grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <span class="text-slate-400 block text-[10px]">Kapal Penugasan:</span>
                                        <strong class="text-slate-900" x-text="selectedSpm.kapal"></strong>
                                        <div class="text-slate-500 text-[11px]" x-text="selectedSpm.pelabuhan"></div>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block text-[10px]">Tanggal Efektif Onboard:</span>
                                        <strong class="text-emerald-700" x-text="selectedSpm.tglEfektif"></strong>
                                        <div class="text-slate-500 text-[11px]"
                                            x-text="'Jenis: ' + selectedSpm.jenisMutasi">
                                        </div>
                                    </div>
                                </div>

                                <p class="text-[11px] text-slate-600">
                                    Surat mutasi ini diterbitkan dalam 1 dokumen resmi untuk seluruh kru tercantum agar
                                    dilaksanakan dengan penuh tanggung jawab sesuai etika kemaritiman dan ISM Code
                                    keselamatan pelayaran.
                                </p>
                            </div>

                            <!-- Tanda Tangan Digital & Stempel -->
                            <div class="pt-6 border-t border-slate-200 flex items-end justify-between">
                                <div class="text-[10px] text-slate-400">
                                    Arsip Dokumen Legal Divisi Crewing PT Andalan Maritim Logistik.
                                </div>
                                <div class="text-center relative pr-4">
                                    <div class="text-[11px] text-slate-600 mb-1"
                                        x-text="'Jakarta, ' + selectedSpm.tglSurat">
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
                                            x-text="selectedSpm.penandatangan">
                                        </div>
                                    </div>

                                    <div class="text-xs font-bold text-slate-900 underline"
                                        x-text="selectedSpm.penandatangan">
                                    </div>
                                    <div class="text-[10px] text-slate-500 font-semibold" x-text="selectedSpm.posisiTtd">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div
                            class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2 shrink-0">
                            <button type="button" @click="downloadPdf(selectedSpm)"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl transition cursor-pointer shadow-sm">
                                <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Unduh PDF (1 File Semua Kru)</span>
                            </button>
                            <button type="button" @click="showViewModal = false"
                                class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-200/70 rounded-xl transition cursor-pointer">
                                Tutup
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <!-- Modal Kirim WhatsApp Satu per Satu per Kru -->
        <template x-teleport="body">
            <div x-cloak x-show="showWaModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5 w-screen h-screen min-h-screen"
                style="display: none;">
                <template x-if="selectedWaSpm">
                    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto"
                        @click.outside="showWaModal = false">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Kirim WhatsApp Satu per Satu</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5"
                                    x-text="'SPM ' + selectedWaSpm.noSurat + ' • ' + selectedWaSpm.kapal + ' (' + selectedWaSpm.crewCount + ' Kru)'">
                                </p>
                            </div>
                            <button type="button" @click="showWaModal = false"
                                class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                        </div>
                        <div class="p-5 space-y-2.5 max-h-[65vh] overflow-y-auto">
                            <p class="text-[11px] text-slate-600 bg-slate-50 border border-slate-200 rounded-xl p-3">
                                File PDF SPM berisi seluruh nama kru dalam 1 dokumen, sedangkan pengiriman ke WhatsApp
                                dilakukan satu per satu ke nomor masing-masing pelaut di bawah ini.
                            </p>
                            <template x-for="(crew, idx) in selectedWaSpm.crews" :key="crew.mutasiId || idx">
                                <div
                                    class="p-3 rounded-xl border border-slate-200 bg-white flex items-center justify-between gap-3">
                                    <div>
                                        <div class="text-xs font-bold text-slate-900"
                                            x-text="(idx + 1) + '. ' + crew.kruOn"></div>
                                        <div class="text-[11px] text-slate-600"
                                            x-text="crew.posisiOn + ' • ' + crew.waDisplay"></div>
                                    </div>
                                    <button type="button" @click="shareWaCrew(selectedWaSpm, crew)"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] shadow-xs transition cursor-pointer shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766 0-3.18-2.586-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.144.39-.086s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z" />
                                        </svg>
                                        <span>Kirim WA</span>
                                    </button>
                                </div>
                            </template>
                        </div>
                        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-end">
                            <button type="button" @click="showWaModal = false"
                                class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-200/70 rounded-xl transition cursor-pointer">
                                Tutup
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </template>
    </main>
@endsection