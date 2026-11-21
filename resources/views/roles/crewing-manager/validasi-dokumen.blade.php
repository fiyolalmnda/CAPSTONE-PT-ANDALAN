@extends('layouts.dashboard')

@section('title', 'Validasi Dokumen Kru | PT Andalan')
@section('page-title', 'Validasi Dokumen Kru')
@section('page-subtitle', 'Pemeriksaan validitas sertifikasi STCW, Medical Check Up (MCU), dan Buku Pelaut')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl" x-data="{
    filterCategory: 'semua',
    filterStatus: 'semua',
    searchQuery: '',
    showModal: false,
    selectedDoc: null,
    alertBox: false,
    alertText: '',
    openDetail(doc) {
        this.selectedDoc = doc;
        this.showModal = true;
    },
    validateDoc(name) {
        this.showModal = false;
        this.alertText = 'Dokumen milik ' + name + ' berhasil divalidasi dan ditandatangani digital!';
        this.alertBox = true;
        setTimeout(() => this.alertBox = false, 5000);
    }
}">

    <!-- Alert Notification (Hanya muncul saat aksi validasi diklik) -->
    <div x-cloak x-show="alertBox" x-transition class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3.5 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3" style="display: none;">
        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span class="text-xs font-semibold" x-text="alertText"></span>
        <button @click="alertBox = false" class="text-slate-400 hover:text-white">&times;</button>
    </div>

    <!-- 4 Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Total Dokumen Kru Terdaftar</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-[#0B1E36]">1.240</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">248 Pelaut</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Mencakup STCW, MCU, Paspor & Buku Pelaut</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Dokumen Valid &gt; 30 Hari</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-emerald-600">1.212</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">97.7% Aman</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Memenuhi syarat rotasi berlayar</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Menjelang Kedaluwarsa (&lt;30 Hari)</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-amber-600">18</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">Perhatian</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Perlu koordinasi perpanjangan</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500 block mb-1">Kedaluwarsa (Kritis)</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-extrabold text-rose-600">10</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200">Blokir Tugas</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Dilarang penugasan onboard</p>
        </div>
    </div>

    <!-- Mandatory Alert Banner (from Manager Dashboard Mockup) -->
    <div class="bg-[#EFF7FC] border border-[#D3E8F6] rounded-xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-2xs">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div>
                <h4 class="text-xs sm:text-sm font-bold text-slate-900">
                    Kebijakan Manajerial: 10 Dokumen Telah Kedaluwarsa
                </h4>
                <p class="text-xs text-slate-600 mt-0.5">
                    Sistem secara otomatis membatasi persetujuan plotting kru bila masa berlaku dokumen mandatori berakhir di tengah jadwal dinas kapal.
                </p>
            </div>
        </div>
        <button onclick="alert('Notifikasi peringatan massal telah diteruskan ke Staff Crewing dan Support Service!')" class="px-3.5 py-1.5 text-xs font-bold text-sky-800 bg-sky-100 hover:bg-sky-200 rounded-lg transition whitespace-nowrap">
            Kirim Peringatan ke Staff
        </button>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-xl p-4 border border-slate-200/80 shadow-2xs space-y-3">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <!-- Search Input -->
            <div class="relative flex-1 max-w-md">
                <input type="text" x-model="searchQuery" placeholder="Cari nama kru, nomor sertifikat, atau jenis dokumen..." class="w-full pl-9 pr-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <!-- Filter Dropdowns -->
            <div class="flex flex-wrap items-center gap-2">
                <select x-model="filterCategory" class="px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="semua">Semua Kategori</option>
                    <option value="mcu">Medical Check Up (MCU)</option>
                    <option value="stcw">Sertifikasi STCW (CoC / CoP)</option>
                    <option value="buku">Buku Pelaut</option>
                    <option value="paspor">Paspor & Visa</option>
                </select>

                <select x-model="filterStatus" class="px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="semua">Semua Status</option>
                    <option value="valid">Valid (&gt;30 Hari)</option>
                    <option value="warning">Segera Habis (&lt;30 Hari)</option>
                    <option value="expired">Kedaluwarsa</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Documents Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-5">NAMA KRU & POSISI</th>
                        <th class="py-3 px-4">JENIS DOKUMEN</th>
                        <th class="py-3 px-4">NOMOR SERTIFIKAT</th>
                        <th class="py-3 px-4">INSTANSI PENERBIT</th>
                        <th class="py-3 px-4">MASA BERLAKU</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 px-5 text-right">AKSI MANAGER</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <!-- Row 1: Dimas Pratama (Expired MCU) -->
                    <tr class="bg-rose-50/30 hover:bg-rose-50/60 transition">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">Dimas Pratama</span>
                            <span class="block text-[11px] text-slate-500">Deck Cadet &bull; Standby</span>
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">
                            Medical Check Up (MCU)
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-mono text-[11px]">
                            MCU-JKT-2025-0812
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            BKKP Kemenhub Jakarta
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap font-bold text-rose-600">
                            1 Nov 2026 (Lewat 4 Hari)
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                Kedaluwarsa (Kritis)
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button @click="openDetail({nama: 'Dimas Pratama', doc: 'Medical Check Up (MCU)', no: 'MCU-JKT-2025-0812', instansi: 'BKKP Kemenhub', exp: '1 Nov 2026', status: 'Kedaluwarsa'})" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                Minta Pengganti
                            </button>
                        </td>
                    </tr>

                    <!-- Row 2: Fajar Nugraha (Buku Pelaut <15 Hari) -->
                    <tr class="bg-amber-50/30 hover:bg-amber-50/60 transition">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">Fajar Nugraha</span>
                            <span class="block text-[11px] text-slate-500">Electrician &bull; Standby</span>
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">
                            Buku Pelaut RI (Seaman's Book)
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-mono text-[11px]">
                            D.098231.B
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            Syahbandar Tanjung Priok
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap font-bold text-amber-700">
                            15 Nov 2026 (Sisa 10 Hari)
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                Segera Habis
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button @click="openDetail({nama: 'Fajar Nugraha', doc: 'Buku Pelaut RI', no: 'D.098231.B', instansi: 'Syahbandar Tanjung Priok', exp: '15 Nov 2026', status: 'Segera Habis'})" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                Verifikasi Pembaruan
                            </button>
                        </td>
                    </tr>

                    <!-- Row 3: Ahmad Fauzan (MCU Baru Valid 1 Tahun) -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">Ahmad Fauzan</span>
                            <span class="block text-[11px] text-slate-500">Chief Officer &bull; MV Baruna Jaya</span>
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">
                            MCU Fit to Sea Duty (Baru)
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-mono text-[11px]">
                            MCU-BTM-2026-9901
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            RS Budi Kemuliaan Batam
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap font-bold text-emerald-700">
                            3 Nov 2027 (Valid 1 Tahun)
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                Tervalidasi Manager
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap text-slate-400 text-[11px]">
                            Selesai &bull; 10.00 WIB
                        </td>
                    </tr>

                    <!-- Row 4: Rizky Maulana (CoC Class II) -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">Rizky Maulana</span>
                            <span class="block text-[11px] text-slate-500">2nd Engineer &bull; MV Samudra Raya</span>
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">
                            Certificate of Competency (CoC Class II)
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-mono text-[11px]">
                            STCW-ATT-II-88192
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            Ditjen Perhubungan Laut RI
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap font-bold text-emerald-700">
                            18 Ags 2028 (Valid)
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                Valid
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button @click="openDetail({nama: 'Rizky Maulana', doc: 'CoC Class II Motor', no: 'STCW-ATT-II-88192', instansi: 'Ditjen Hubla', exp: '18 Ags 2028', status: 'Valid'})" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                Periksa Berkas
                            </button>
                        </td>
                    </tr>

                    <!-- Row 5: Agus Setiawan (OPITO BOSIET) -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">Agus Setiawan</span>
                            <span class="block text-[11px] text-slate-500">Chief Officer &bull; MV Baruna Jaya</span>
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">
                            OPITO BOSIET with EBS
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-mono text-[11px]">
                            OPITO-BTM-7712-A
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            Petrotekno Offshore Training
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap font-bold text-emerald-700">
                            30 Jun 2027 (Valid)
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                Valid
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button @click="openDetail({nama: 'Agus Setiawan', doc: 'OPITO BOSIET', no: 'OPITO-BTM-7712-A', instansi: 'Petrotekno', exp: '30 Jun 2027', status: 'Valid'})" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                Periksa Berkas
                            </button>
                        </td>
                    </tr>

                    <!-- Row 6: Budi Santoso (BST) -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">Budi Santoso</span>
                            <span class="block text-[11px] text-slate-500">Able Seaman &bull; MV Laut Sejahtera</span>
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">
                            Basic Safety Training (BST)
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-mono text-[11px]">
                            BST-TRG-2023-4122
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            BP3IP Jakarta
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap font-medium text-slate-700">
                            14 Des 2026 (Sisa 39 Hari)
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                Terpantau
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button @click="openDetail({nama: 'Budi Santoso', doc: 'Basic Safety Training', no: 'BST-TRG-2023-4122', instansi: 'BP3IP Jakarta', exp: '14 Des 2026', status: 'Terpantau'})" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                Periksa Berkas
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal: Detail & Validasi Dokumen -->
    <div x-cloak x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto bg-black/60 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Validasi Sertifikat & Dokumen Pelaut</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <template x-if="selectedDoc">
                <div class="space-y-3">
                    <div class="bg-slate-50 p-4 rounded-xl text-xs space-y-2 border border-slate-200">
                        <div class="flex justify-between"><span class="text-slate-500">Nama Pelaut:</span><span class="font-bold text-slate-900" x-text="selectedDoc.nama"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Jenis Dokumen:</span><span class="font-bold text-slate-900" x-text="selectedDoc.doc"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Nomor Registrasi:</span><span class="font-mono font-bold text-sky-700" x-text="selectedDoc.no"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Instansi Penerbit:</span><span class="text-slate-800" x-text="selectedDoc.instansi"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Masa Berlaku:</span><span class="font-bold" :class="selectedDoc.status === 'Kedaluwarsa' ? 'text-rose-600' : 'text-emerald-700'" x-text="selectedDoc.exp"></span></div>
                    </div>

                    <!-- Dokumen Scan Preview Mockup -->
                    <div class="bg-slate-100 border border-slate-200 rounded-xl p-4 text-center">
                        <svg class="w-10 h-10 text-slate-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="text-xs font-semibold text-slate-700 block">Salinan Resmi Terlampir (PDF)</span>
                        <span class="text-[11px] text-slate-400 block">Scan Dokumen Resmi Pelaut PT Andalan</span>
                        <a href="#" onclick="alert('Membuka dokumen asli pelaut...'); return false;" class="inline-block mt-2 text-xs font-bold text-sky-600 hover:underline">Unduh Berkas Lengkap &rarr;</a>
                    </div>
                </div>
            </template>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button @click="showModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-lg transition">
                    Tutup
                </button>
                <button @click="validateDoc(selectedDoc.nama)" class="px-5 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-lg transition shadow-sm">
                    Tandai Tervalidasi
                </button>
            </div>
        </div>
    </div>

</main>
@endsection

