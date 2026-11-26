@extends('layouts.dashboard')

@section('title', 'Pemanggilan Kru - Crewing Executive | PT Andalan')
@section('page-title', 'Pemanggilan Kru')
@section('page-subtitle', 'Hubungi dan konfirmasi kesiapan kru pelaut yang dijadwalkan onboard langsung melalui WhatsApp.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        searchQuery: '',
        selectedKapal: 'semua',
        selectedStatus: 'semua',
        selectedUrgensi: 'semua',
        showCallerModal: false,
        selectedCrew: null,
        selectedTemplate: 'konfirmasi',
        customMessage: '',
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
            this.selectedStatus = 'semua';
            this.selectedUrgensi = 'semua';
            this.notify('Filter berhasil direset.');
        },

        crews: [
            {
                id: 'CRW-01',
                nama: 'Dimas Pratama',
                jabatan: 'Cadet Deck',
                noBukuPelaut: 'SB-IDN-994102',
                kapalTujuan: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Kalimantan',
                tglOnboard: '25 November 2026',
                hariH: 'H-2 (Mendesak)',
                urgensi: 'h2',
                noHpRaw: '6281234567801',
                noHpFormatted: '+62 812-3456-7801',
                noSpm: '042/SPM-AML/CREW/XI/2026',
                statusCalling: 'Belum Dihubungi',
                statusBadge: 'slate',
                terakhirDihubungi: '-',
                catatan: 'Dokumen MCU Fit for Sea Duty valid. Tiket pesawat telah disiapkan Head of Support.'
            },
            {
                id: 'CRW-02',
                nama: 'Fajar Nugraha',
                jabatan: 'Able Seaman',
                noBukuPelaut: 'SB-IDN-449102',
                kapalTujuan: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Kalimantan',
                tglOnboard: '25 November 2026',
                hariH: 'H-2 (Mendesak)',
                urgensi: 'h2',
                noHpRaw: '6281234567802',
                noHpFormatted: '+62 812-3456-7802',
                noSpm: '042/SPM-AML/CREW/XI/2026',
                statusCalling: 'Menunggu Respon',
                statusBadge: 'amber',
                terakhirDihubungi: '22 November 2026, 14:20 WIB',
                catatan: 'Pesan WA konfirmasi telah dikirim, menunggu balasan dari kru.'
            },
            {
                id: 'CRW-03',
                nama: 'Rizky Maulana',
                jabatan: 'Second Engineer',
                noBukuPelaut: 'SB-IDN-772183',
                kapalTujuan: 'MV Samudra Raya',
                pelabuhan: 'Pelabuhan Banyuwangi',
                tglOnboard: '28 November 2026',
                hariH: 'H-5',
                urgensi: 'minggu_ini',
                noHpRaw: '6281234567803',
                noHpFormatted: '+62 812-3456-7803',
                noSpm: '043/SPM-AML/CREW/XI/2026',
                statusCalling: 'Terkonfirmasi Siap',
                statusBadge: 'emerald',
                terakhirDihubungi: '23 November 2026, 09:15 WIB',
                catatan: 'Pelaut menyatakan siap berangkat dan telah menerima e-tiket penerbangan.'
            },
            {
                id: 'CRW-04',
                nama: 'Wahyu Hidayat',
                jabatan: 'Oiler',
                noBukuPelaut: 'SB-IDN-331049',
                kapalTujuan: 'MV Samudra Raya',
                pelabuhan: 'Pelabuhan Banyuwangi',
                tglOnboard: '28 November 2026',
                hariH: 'H-5',
                urgensi: 'minggu_ini',
                noHpRaw: '6281234567804',
                noHpFormatted: '+62 812-3456-7804',
                noSpm: '043/SPM-AML/CREW/XI/2026',
                statusCalling: 'Terkonfirmasi Siap',
                statusBadge: 'emerald',
                terakhirDihubungi: '23 November 2026, 10:00 WIB',
                catatan: 'Kru siap lapor ke agen kapal di Pelabuhan Banyuwangi H-1.'
            },
            {
                id: 'CRW-05',
                nama: 'Irfan Setiawan',
                jabatan: 'Chief Officer',
                noBukuPelaut: 'SB-IDN-661920',
                kapalTujuan: 'MV Laut Sejahtera',
                pelabuhan: 'Pelabuhan Tanjung Priok',
                tglOnboard: '02 Desember 2026',
                hariH: 'H-9',
                urgensi: 'bulan_ini',
                noHpRaw: '6281234567805',
                noHpFormatted: '+62 812-3456-7805',
                noSpm: '044/SPM-AML/CREW/XII/2026',
                statusCalling: 'Perlu Koordinasi',
                statusBadge: 'rose',
                terakhirDihubungi: '22 November 2026, 17:30 WIB',
                catatan: 'Kru meminta jadwal penerbangan dimajukan 1 hari untuk transit di mess Tanjung Priok.'
            },
            {
                id: 'CRW-06',
                nama: 'Budi Santoso',
                jabatan: 'Bosun',
                noBukuPelaut: 'SB-IDN-552910',
                kapalTujuan: 'MV Laut Sejahtera',
                pelabuhan: 'Pelabuhan Tanjung Priok',
                tglOnboard: '02 Desember 2026',
                hariH: 'H-9',
                urgensi: 'bulan_ini',
                noHpRaw: '6281234567806',
                noHpFormatted: '+62 812-3456-7806',
                noSpm: '044/SPM-AML/CREW/XII/2026',
                statusCalling: 'Belum Dihubungi',
                statusBadge: 'slate',
                terakhirDihubungi: '-',
                catatan: 'Surat Perintah Mutasi siap dikirimkan melalui WhatsApp.'
            }
        ],

        get filteredCrews() {
            return this.crews.filter(c => {
                const matchSearch = this.searchQuery === '' ||
                    c.nama.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    c.jabatan.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    c.kapalTujuan.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    c.noHpFormatted.includes(this.searchQuery);

                const matchKapal = this.selectedKapal === 'semua' || c.kapalTujuan === this.selectedKapal;
                const matchStatus = this.selectedStatus === 'semua' || c.statusCalling === this.selectedStatus;
                const matchUrgensi = this.selectedUrgensi === 'semua' || c.urgensi === this.selectedUrgensi;

                return matchSearch && matchKapal && matchStatus && matchUrgensi;
            });
        },

        openCaller(crew) {
            this.selectedCrew = crew;
            this.updateTemplateMessage();
            this.showCallerModal = true;
        },

        updateTemplateMessage() {
            if (!this.selectedCrew) return;

            if (this.selectedTemplate === 'konfirmasi') {
                this.customMessage = `Halo Yth. Sdr. ${this.selectedCrew.nama} (${this.selectedCrew.jabatan}),\n\nKami dari Manajemen Crewing PT Andalan Maritim Logistik menginformasikan bahwa Anda dijadwalkan untuk Onboard di kapal *${this.selectedCrew.kapalTujuan}* pada tanggal *${this.selectedCrew.tglOnboard}* di *${this.selectedCrew.pelabuhan}*.\n\nSurat Perintah Mutasi No: *${this.selectedCrew.noSpm}*.\n\nMohon konfirmasi kesiapan Anda dengan membalas pesan ini:\n1. Siap Onboard sesuai jadwal\n2. Ada kendala (jelaskan)\n\nTerima kasih.\nCrewing Executive PT Andalan`;
            } else if (this.selectedTemplate === 'h2') {
                this.customMessage = `PENTING & MENDESAK (H-2 ONBOARD)\n\nYth. Sdr. ${this.selectedCrew.nama},\n\nJadwal Onboard Anda di kapal *${this.selectedCrew.kapalTujuan}* bertempat di *${this.selectedCrew.pelabuhan}* adalah pada *${this.selectedCrew.tglOnboard}*.\n\nHarap pastikan membawa dokumen fisik asli:\n- Buku Pelaut (Seaman Book)\n- Sertifikat MCU Fit & STCW Asli\n- KTP & Paspor\n\nHarap lapor ke agen pelabuhan selambatnya 6 jam sebelum kapal sandar. Mohon konfirmasi kesiapan Anda sekarang.`;
            } else if (this.selectedTemplate === 'spm') {
                this.customMessage = `PEMBERITAHUAN PENERBITAN SURAT MUTASI RESMI\n\nYth. Sdr. ${this.selectedCrew.nama} (${this.selectedCrew.jabatan}),\n\nSurat Perintah Mutasi Pelaut (SPM) No: *${this.selectedCrew.noSpm}* untuk penugasan di *${this.selectedCrew.kapalTujuan}* telah resmi diterbitkan oleh Direksi PT Andalan Maritim Logistik.\n\nSalinan digital SPM telah kami lampirkan. Mohon dipelajari dan disiapkan segala perlengkapan keselamatan kerja sebelum keberangkatan.`;
            }
        },

        sendWhatsAppDirect(crew) {
            const msg = encodeURIComponent(`Halo Yth. Sdr. ${crew.nama} (${crew.jabatan}), kami dari Crewing PT Andalan mengonfirmasi kesiapan onboard di ${crew.kapalTujuan} tanggal ${crew.tglOnboard} di ${crew.pelabuhan}. Mohon konfirmasi kesiapan Anda.`);
            const url = `https://wa.me/${crew.noHpRaw}?text=${msg}`;
            window.open(url, '_blank');
            crew.statusCalling = 'Menunggu Respon';
            crew.statusBadge = 'amber';
            crew.terakhirDihubungi = 'Baru saja';
            this.notify(`Membuka WhatsApp untuk ${crew.nama}... Status diperbarui ke Menunggu Respon.`);
        },

        executeSendFromModal() {
            if (!this.selectedCrew) return;
            const encoded = encodeURIComponent(this.customMessage);
            const url = `https://wa.me/${this.selectedCrew.noHpRaw}?text=${encoded}`;
            window.open(url, '_blank');

            this.selectedCrew.statusCalling = 'Menunggu Respon';
            this.selectedCrew.statusBadge = 'amber';
            this.selectedCrew.terakhirDihubungi = 'Baru saja';
            this.showCallerModal = false;
            this.notify(`Pesan WhatsApp telah dikirimkan ke ${this.selectedCrew.nama}.`);
        },

        setStatus(newStatus) {
            if (!this.selectedCrew) return;
            this.selectedCrew.statusCalling = newStatus;
            if (newStatus === 'Terkonfirmasi Siap') {
                this.selectedCrew.statusBadge = 'emerald';
            } else if (newStatus === 'Menunggu Respon') {
                this.selectedCrew.statusBadge = 'amber';
            } else if (newStatus === 'Perlu Koordinasi') {
                this.selectedCrew.statusBadge = 'rose';
            }
            this.notify(`Status ${this.selectedCrew.nama} diubah menjadi: ${newStatus}`);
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
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Total Kru Bakal Onboard</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">6</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Kru dijadwalkan naik kapal</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Sudah Konfirmasi Siap</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5">2</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Telah konfirmasi via WhatsApp</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">Menunggu Respon WA</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5">1</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1">Pesan konfirmasi terkirim</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-rose-700 font-bold uppercase tracking-wider block">Belum Dihubungi</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-rose-600 mt-1.5">3</div>
                <span class="text-[11px] text-rose-500 font-medium block mt-1">Segera hubungi via WhatsApp</span>
            </div>
        </div>

        <!-- Table of Crew Members Scheduled for Onboarding (STANDALONE CARD KONSISTEN) -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Daftar Kru Dijadwalkan Onboard</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Kirim instruksi penugasan, koordinasi tiket/akomodasi, dan konfirmasi
                        kehadiran pelaut ke WhatsApp.</p>
                </div>
            </div>

            <!-- Toolbar Pencarian & Filter Terpadu (Konsisten dengan Roster & Data Kru) -->
            <div class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
                <!-- Search Input on Left -->
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama kru, jabatan, kapal, atau no. telepon..."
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

                    <!-- Filter Status Calling -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Status WA:</span>
                        <select x-model="selectedStatus"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Status</option>
                            <option value="Terkonfirmasi Siap">Terkonfirmasi Siap</option>
                            <option value="Menunggu Respon">Menunggu Respon</option>
                            <option value="Belum Dihubungi">Belum Dihubungi</option>
                            <option value="Perlu Koordinasi">Perlu Koordinasi</option>
                        </select>
                    </div>

                    <!-- Filter Urgensi Jadwal -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Jadwal:</span>
                        <select x-model="selectedUrgensi"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Jadwal</option>
                            <option value="h2">Mendesak (&le; H-2)</option>
                            <option value="minggu_ini">Minggu Ini (H-5)</option>
                            <option value="bulan_ini">Bulan Depan</option>
                        </select>
                    </div>

                    <!-- Reset Filter -->
                    <button @click="resetFilter()"
                        class="px-3.5 py-2 text-xs text-rose-600 hover:text-rose-700 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 rounded-xl font-bold shadow-sm transition cursor-pointer"
                        title="Reset semua filter pencarian">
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
                            <th class="py-3 px-5">NAMA KRU & JABATAN</th>
                            <th class="py-3 px-4">KAPAL & LOKASI ONBOARD</th>
                            <th class="py-3 px-4">JADWAL ONBOARD & SPM</th>
                            <th class="py-3 px-4">NOMOR WHATSAPP</th>
                            <th class="py-3 px-4">STATUS RESPON</th>
                            <th class="py-3 px-4">TERAKHIR DIHUBUNGI</th>
                            <th class="py-3 px-5 text-right">TINDAKAN WHATSAPP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        <template x-for="crew in filteredCrews" :key="crew.id">
                            <tr class="hover:bg-slate-50/80 transition">
                                <!-- Nama Kru & Jabatan -->
                                <td class="py-3.5 px-5">
                                    <div class="font-bold text-slate-900" x-text="crew.nama"></div>
                                    <div class="text-[11px] font-semibold text-slate-600" x-text="crew.jabatan"></div>
                                    <div class="text-[10px] text-slate-400 font-mono mt-0.5"
                                        x-text="'Buku Pelaut: ' + crew.noBukuPelaut"></div>
                                </td>

                                <!-- Kapal & Lokasi -->
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900" x-text="crew.kapalTujuan"></div>
                                    <div class="text-[11px] text-slate-500 mt-0.5" x-text="crew.pelabuhan"></div>
                                </td>

                                <!-- Jadwal Onboard & SPM -->
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-emerald-700" x-text="crew.tglOnboard"></div>
                                    <span class="inline-block mt-0.5 px-1.5 py-0.5 text-[10px] rounded font-bold"
                                        :class="crew.urgensi === 'h2' ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-600'"
                                        x-text="crew.hariH">
                                    </span>
                                    <div class="text-[10px] text-slate-400 font-mono mt-1" x-text="'SPM: ' + crew.noSpm">
                                    </div>
                                </td>

                                <!-- Nomor WhatsApp -->
                                <td class="py-3.5 px-4">
                                    <span class="text-slate-800 font-mono font-bold text-[11px]" x-text="crew.noHpFormatted"></span>
                                </td>

                                <!-- Status Respon -->
                                <td class="py-3.5 px-4">
                                    <span class="font-semibold text-slate-700" x-text="crew.statusCalling"></span>
                                </td>

                                <!-- Terakhir Dihubungi -->
                                <td class="py-3.5 px-4 text-slate-500 text-[11px]" x-text="crew.terakhirDihubungi"></td>

                                <!-- Tindakan WhatsApp -->
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <button @click="openCaller(crew)"
                                            class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold text-[11px] transition"
                                            title="Pilih Template & Kustomisasi Pesan">
                                            Pesan & Status
                                        </button>

                                        <!-- Direct Green WhatsApp Button -->
                                        <button @click="sendWhatsAppDirect(crew)"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] shadow-sm transition"
                                            title="Buka WhatsApp Langsung">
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

        <!-- Modal WhatsApp Caller with Template Selection & Status Toggling -->
        <template x-teleport="body">
            <div x-cloak x-show="showCallerModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5 w-screen h-screen min-h-screen"
                style="display: none;">
                <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto"
                    @click.outside="showCallerModal = false">

                <!-- Modal Header -->
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                    <div>
                        <h4 class="text-base font-bold text-slate-900"
                            x-text="'Pemanggilan Kru: ' + (selectedCrew ? selectedCrew.nama : '')"></h4>
                        <p class="text-xs text-slate-500 mt-0.5"
                            x-text="selectedCrew ? (selectedCrew.jabatan + ' &bull; ' + selectedCrew.noHpFormatted) : ''"></p>
                    </div>
                    <button @click="showCallerModal = false"
                        class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                </div>

                <!-- Modal Content -->
                <div class="p-6 space-y-4 text-xs text-slate-700" x-if="selectedCrew">
                    <!-- Kru Brief Cards -->
                    <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <span class="text-slate-400 block text-[10px]">Kapal & Pelabuhan:</span>
                            <strong class="text-slate-900" x-text="selectedCrew.kapalTujuan"></strong>
                            <div class="text-[11px] text-slate-500" x-text="selectedCrew.pelabuhan"></div>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">Jadwal Onboard:</span>
                            <strong class="text-emerald-700" x-text="selectedCrew.tglOnboard"></strong>
                            <div class="text-[10px] text-rose-600 font-bold" x-text="selectedCrew.hariH"></div>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">Status Saat Ini:</span>
                            <strong class="text-slate-800" x-text="selectedCrew.statusCalling"></strong>
                            <div class="text-[10px] text-slate-400" x-text="'Terakhir: ' + selectedCrew.terakhirDihubungi">
                            </div>
                        </div>
                    </div>

                    <!-- Template Message Selection -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Pilih Template Pesan WhatsApp
                            Resmi:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <button type="button" @click="selectedTemplate = 'konfirmasi'; updateTemplateMessage();"
                                :class="selectedTemplate === 'konfirmasi' ? 'bg-[#0B1E36] text-white font-bold border-[#0B1E36]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                                class="p-2.5 rounded-xl border text-left text-xs transition">
                                <div class="font-bold text-[11px]">1. Konfirmasi Onboard</div>
                                <div class="text-[10px] opacity-80 mt-0.5">Jadwal & kesiapan onboard</div>
                            </button>

                            <button type="button" @click="selectedTemplate = 'h2'; updateTemplateMessage();"
                                :class="selectedTemplate === 'h2' ? 'bg-[#0B1E36] text-white font-bold border-[#0B1E36]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                                class="p-2.5 rounded-xl border text-left text-xs transition">
                                <div class="font-bold text-[11px]">2. Peringatan H-2</div>
                                <div class="text-[10px] opacity-80 mt-0.5">Briefing kelengkapan fisik</div>
                            </button>

                            <button type="button" @click="selectedTemplate = 'spm'; updateTemplateMessage();"
                                :class="selectedTemplate === 'spm' ? 'bg-[#0B1E36] text-white font-bold border-[#0B1E36]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                                class="p-2.5 rounded-xl border text-left text-xs transition">
                                <div class="font-bold text-[11px]">3. Pemberitahuan SPM</div>
                                <div class="text-[10px] opacity-80 mt-0.5">Kirim nomor surat mutasi</div>
                            </button>
                        </div>
                    </div>

                    <!-- Custom / Preview Textarea -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Isi Pesan WhatsApp (Dapat
                            Diedit):</label>
                        <textarea x-model="customMessage" rows="7"
                            class="w-full text-xs font-mono bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-600 leading-relaxed"></textarea>
                    </div>

                    <!-- Fast Status Updater Buttons -->
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-[11px] font-bold text-slate-700 block mb-2">Update Cepat Status Kru:</span>
                        <div class="flex flex-wrap items-center gap-2">
                            <button @click="setStatus('Terkonfirmasi Siap')" type="button"
                                class="px-2.5 py-1.5 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-[11px] font-bold border border-emerald-300 transition">
                                &check; Terkonfirmasi Siap
                            </button>
                            <button @click="setStatus('Menunggu Respon')" type="button"
                                class="px-2.5 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-800 text-[11px] font-bold border border-amber-300 transition">
                                &bull; Menunggu Respon
                            </button>
                            <button @click="setStatus('Perlu Koordinasi')" type="button"
                                class="px-2.5 py-1.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 text-[11px] font-bold border border-rose-300 transition">
                                &excl; Perlu Koordinasi Ulang
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-white border-t border-slate-100 flex items-center justify-between shrink-0">
                    <button @click="showCallerModal = false"
                        class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">
                        Tutup
                    </button>
                    <div class="flex items-center gap-2">
                        <button @click="executeSendFromModal()" type="button"
                            class="px-5 py-2.5 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition flex items-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766 0-3.18-2.586-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.144.39-.086s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z" />
                            </svg>
                            <span>Kirim Pesan WhatsApp Sekarang</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</main>
@endsection