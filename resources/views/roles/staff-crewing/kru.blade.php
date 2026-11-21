@extends('layouts.dashboard')

@section('title', 'Data Kru Kapal - Staff Crewing | PT Andalan')
@section('page-title', 'Data Kru Kapal')
@section('page-subtitle', 'Kelola master data pelaut, kualifikasi jabatan, dan status penugasan aktif.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl" x-data="{
    showAddModal: false,
    showDetailModal: false,
    selectedCrew: null,
    toast: { show: false, message: '' },
    filterSearch: '',
    filterStatus: '',
    filterVessel: '',
    form: {
        id_kru: 'BRL-1175',
        nama_lengkap: '',
        jabatan: 'Able Seaman',
        kapal: '',
        status: 'Offboard',
        dokumen: 'Valid',
        seaman_book: 'SP-849201-B',
        mcu_date: '2027-08-20',
        kontak: '+62 812-9876-5432',
        domisili: 'Surabaya'
    },
    crews: [
        {
            id: 'BRL-1024',
            nama: 'Ahmad Fauzan',
            initials: 'AF',
            color: 'bg-sky-100 text-sky-700',
            posisi: 'Chief Officer',
            kapal: 'MV Baruna Jaya',
            status: 'Onboard',
            dokumen: 'Valid',
            dokumenBadge: 'bg-emerald-50 text-emerald-700',
            seaman_book: 'SP-774129-A',
            mcu_exp: '14 Jan 2027',
            kontak: '+62 811-2345-6789',
            domisili: 'Jakarta Utara'
        },
        {
            id: 'BRL-1048',
            nama: 'Rizky Maulana',
            initials: 'RM',
            color: 'bg-cyan-100 text-cyan-700',
            posisi: '2nd Engineer',
            kapal: 'MV Samudra Raya',
            status: 'Onboard',
            dokumen: 'Valid',
            dokumenBadge: 'bg-emerald-50 text-emerald-700',
            seaman_book: 'SP-654812-B',
            mcu_exp: '28 Mei 2027',
            kontak: '+62 813-8822-1100',
            domisili: 'Surabaya'
        },
        {
            id: 'BRL-1092',
            nama: 'Dimas Pratama',
            initials: 'DP',
            color: 'bg-blue-100 text-blue-700',
            posisi: 'Deck Cadet',
            kapal: '—',
            status: 'Offboard',
            dokumen: 'MCU Expired',
            dokumenBadge: 'bg-rose-50 text-rose-600 border-rose-100',
            seaman_book: 'SP-991244-C',
            mcu_exp: '1 Nov 2026 (Expired)',
            kontak: '+62 856-4433-2211',
            domisili: 'Semarang'
        },
        {
            id: 'BRL-1113',
            nama: 'Budi Santoso',
            initials: 'BS',
            color: 'bg-teal-100 text-teal-700',
            posisi: 'Able Seaman',
            kapal: 'MV Laut Sejahtera',
            status: 'Onboard',
            dokumen: 'Valid',
            dokumenBadge: 'bg-emerald-50 text-emerald-700',
            seaman_book: 'SP-348910-A',
            mcu_exp: '12 Sep 2027',
            kontak: '+62 812-7788-9900',
            domisili: 'Cirebon'
        },
        {
            id: 'BRL-1167',
            nama: 'Fajar Nugraha',
            initials: 'FN',
            color: 'bg-indigo-100 text-indigo-700',
            posisi: 'Electrician',
            kapal: '—',
            status: 'Offboard',
            dokumen: 'Perlu Review',
            dokumenBadge: 'bg-amber-50 text-amber-700 border-amber-100',
            seaman_book: 'SP-451299-B',
            mcu_exp: '15 Des 2026',
            kontak: '+62 878-1122-3344',
            domisili: 'Balikpapan'
        }
    ],
    get totalCount() {
        return 248 + (this.crews.length - 5);
    },
    get onboardCount() {
        const addedOnboard = this.crews.slice(0, this.crews.length - 5).filter(c => c.status === 'Onboard').length;
        return 198 + addedOnboard;
    },
    get standbyCount() {
        const addedStandby = this.crews.slice(0, this.crews.length - 5).filter(c => c.status === 'Offboard').length;
        return 50 + addedStandby;
    },
    get filteredCrews() {
        return this.crews.filter(c => {
            const matchesSearch = c.nama.toLowerCase().includes(this.filterSearch.toLowerCase()) ||
                                  c.id.toLowerCase().includes(this.filterSearch.toLowerCase()) ||
                                  c.posisi.toLowerCase().includes(this.filterSearch.toLowerCase());
            const matchesStatus = !this.filterStatus || c.status === this.filterStatus;
            const matchesVessel = !this.filterVessel || c.kapal.includes(this.filterVessel);
            return matchesSearch && matchesStatus && matchesVessel;
        });
    },
    openAddCrewModal() {
        const nextNum = 1170 + this.crews.length;
        this.form = {
            id_kru: 'BRL-' + nextNum,
            nama_lengkap: '',
            jabatan: 'Able Seaman',
            kapal: '',
            status: 'Offboard',
            dokumen: 'Valid',
            seaman_book: 'SP-' + Math.floor(100000 + Math.random() * 900000) + '-A',
            mcu_date: '2027-08-20',
            kontak: '+62 812-' + Math.floor(1000 + Math.random() * 9000) + '-' + Math.floor(1000 + Math.random() * 9000),
            domisili: 'Surabaya'
        };
        this.showAddModal = true;
    },
    closeAddCrewModal() {
        this.showAddModal = false;
    },
    openDetail(crew) {
        this.selectedCrew = crew;
        this.showDetailModal = true;
    },
    closeDetail() {
        this.showDetailModal = false;
    },
    saveCrew() {
        if (!this.form.nama_lengkap) {
            alert('Mohon masukkan Nama Lengkap Pelaut.');
            return;
        }

        const nameParts = this.form.nama_lengkap.trim().split(' ');
        const initials = nameParts.length > 1 
            ? (nameParts[0][0] + nameParts[1][0]).toUpperCase() 
            : nameParts[0].substring(0, 2).toUpperCase();

        const badge = this.form.dokumen === 'Valid' 
            ? 'bg-emerald-50 text-emerald-700' 
            : (this.form.dokumen === 'MCU Expired' ? 'bg-rose-50 text-rose-600 border-rose-100' : 'bg-amber-50 text-amber-700 border-amber-100');

        const newCrew = {
            id: this.form.id_kru,
            nama: this.form.nama_lengkap,
            initials: initials,
            color: 'bg-emerald-100 text-emerald-800',
            posisi: this.form.jabatan,
            kapal: this.form.kapal ? this.form.kapal : '—',
            status: this.form.status,
            dokumen: this.form.dokumen,
            dokumenBadge: badge,
            seaman_book: this.form.seaman_book,
            mcu_exp: this.form.mcu_date,
            kontak: this.form.kontak,
            domisili: this.form.domisili
        };

        this.crews.unshift(newCrew);
        this.showAddModal = false;
        this.toast.message = 'Data kru ' + this.form.nama_lengkap + ' berhasil ditambahkan!';
        this.toast.show = true;
        setTimeout(() => this.toast.show = false, 4500);
    }
}">

    <!-- Toast Notification (Pojok kanan atas, auto-hide) -->
    <div x-cloak x-show="toast.show" x-transition.opacity.duration.300ms class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3.5 rounded-xl shadow-2xl border border-sky-400 flex items-center gap-3" style="display: none;">
        <div class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-bold text-white">Berhasil</p>
            <p class="text-[11px] text-slate-300" x-text="toast.message"></p>
        </div>
        <button @click="toast.show = false" class="text-slate-400 hover:text-white ml-2 text-sm leading-none">&times;</button>
    </div>

    <!-- Quick Overview Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Total Kru</span>
            <div class="text-2xl font-bold text-slate-900 mt-0.5" x-text="totalCount">248</div>
            <span class="text-[11px] text-slate-400">Terdaftar di sistem</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Onboard Aktif</span>
            <div class="text-2xl font-bold text-emerald-600 mt-0.5" x-text="onboardCount">198</div>
            <span class="text-[11px] text-emerald-600 font-medium">79.8% utilisasi</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Standby</span>
            <div class="text-2xl font-bold text-blue-600 mt-0.5" x-text="standbyCount">50</div>
            <span class="text-[11px] text-blue-600 font-medium">Siap ditugaskan</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Perlu Tindakan</span>
            <div class="text-2xl font-bold text-rose-600 mt-0.5">14</div>
            <span class="text-[11px] text-rose-500 font-medium">Dokumen kedaluwarsa</span>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <!-- Card Top: Title & Add Crew Button (Di Bawah Header) -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Data Kru</h2>
                <p class="text-xs text-slate-500">Daftar seluruh kru dan status penempatan saat ini.</p>
            </div>
            <button @click="openAddCrewModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg shadow-sm transition self-start sm:self-auto cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                <span>Tambah Kru Baru</span>
            </button>
        </div>

        <!-- Search and Filters Bar -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input 
                    type="text" 
                    x-model="filterSearch" 
                    placeholder="Cari nama, ID kru, atau posisi..." 
                    class="w-full pl-9 pr-4 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                >
            </div>

            <div class="flex items-center gap-2">
                <select x-model="filterStatus" class="text-xs font-semibold bg-white border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#0B1E36] cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="Onboard">Onboard</option>
                    <option value="Offboard">Offboard</option>
                </select>

                <select x-model="filterVessel" class="text-xs font-semibold bg-white border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#0B1E36] cursor-pointer">
                    <option value="">Semua Kapal</option>
                    <option value="MV Baruna Jaya">MV Baruna Jaya</option>
                    <option value="MV Samudra Raya">MV Samudra Raya</option>
                    <option value="MV Laut Sejahtera">MV Laut Sejahtera</option>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse" id="crewMasterTable">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                        <th class="py-3 px-6">ID KRU</th>
                        <th class="py-3 px-4">NAMA LENGKAP</th>
                        <th class="py-3 px-4">JABATAN / POSISI</th>
                        <th class="py-3 px-4">KAPAL PENUGASAN</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 px-4">DOKUMEN</th>
                        <th class="py-3 px-6 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <template x-for="crew in filteredCrews" :key="crew.id">
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-6 font-bold text-slate-900" x-text="crew.id"></td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full font-bold text-[11px] flex items-center justify-center shrink-0" :class="crew.color" x-text="crew.initials"></div>
                                    <span class="font-bold text-slate-900" x-text="crew.nama"></span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600" x-text="crew.posisi"></td>
                            <td class="py-3.5 px-4 text-slate-700 font-semibold" x-text="crew.kapal"></td>
                            <td class="py-3.5 px-4">
                                <template x-if="crew.status === 'Onboard'">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Onboard
                                    </span>
                                </template>
                                <template x-if="crew.status === 'Offboard'">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Offboard
                                    </span>
                                </template>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold border" :class="crew.dokumenBadge" x-text="crew.dokumen"></span>
                            </td>
                            <td class="py-3.5 px-6 text-right font-bold text-sky-600">
                                <button @click="openDetail(crew)" class="hover:underline cursor-pointer">Detail</button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Menampilkan <strong class="text-slate-700" x-text="filteredCrews.length"></strong> kru terdaftar</span>
            <div class="flex items-center gap-1">
                <button class="px-2.5 py-1 border rounded bg-white text-slate-600 font-semibold">1</button>
                <button class="px-2.5 py-1 border rounded hover:bg-slate-50">2</button>
                <button class="px-2.5 py-1 border rounded hover:bg-slate-50">3</button>
            </div>
        </div>
    </div>

    <!-- MODAL FORM: TAMBAH DATA KRU BARU -->
    <div 
        x-cloak 
        x-show="showAddModal" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5"
        style="display: none;"
    >
        <div 
            @click.away="closeAddCrewModal()" 
            class="bg-white rounded-2xl max-w-xl w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[92vh] my-auto"
        >
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-[#0B1E36] text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center p-2 border border-white/10">
                        <svg class="w-5 h-5 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-white tracking-tight">Formulir Tambah Data Kru Baru</h3>
                        <p class="text-[11px] text-sky-200/80">Input master biodata pelaut, kualifikasi jabatan, dan penugasan</p>
                    </div>
                </div>
                <button @click="closeAddCrewModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body (Scrollable Form Fields) -->
            <div class="p-6 overflow-y-auto space-y-4 text-xs text-slate-700">
                
                <!-- ID Kru & Nama Lengkap -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">ID Pelaut (Auto)</label>
                        <input 
                            type="text" 
                            x-model="form.id_kru" 
                            class="w-full text-xs p-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-600 font-bold focus:outline-none"
                            readonly
                        >
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap Pelaut <span class="text-rose-500">*</span></label>
                        <input 
                            type="text" 
                            x-model="form.nama_lengkap" 
                            placeholder="Contoh: Muhammad Ridwan"
                            class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                            required
                        >
                    </div>
                </div>

                <!-- Jabatan / Posisi & Status Penugasan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Jabatan / Posisi Maritim <span class="text-rose-500">*</span></label>
                        <select x-model="form.jabatan" class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                            <option value="Master / Captain">Master / Captain</option>
                            <option value="Chief Officer">Chief Officer</option>
                            <option value="2nd Officer">2nd Officer</option>
                            <option value="Chief Engineer">Chief Engineer</option>
                            <option value="2nd Engineer">2nd Engineer</option>
                            <option value="3rd Engineer">3rd Engineer</option>
                            <option value="Electrician">Electrician</option>
                            <option value="Bosun">Bosun</option>
                            <option value="Able Seaman" selected>Able Seaman</option>
                            <option value="Ordinary Seaman">Ordinary Seaman</option>
                            <option value="Oiler">Oiler</option>
                            <option value="Chief Cook">Chief Cook</option>
                            <option value="Deck Cadet">Deck Cadet</option>
                            <option value="Engine Cadet">Engine Cadet</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Status Penugasan Awal <span class="text-rose-500">*</span></label>
                        <select x-model="form.status" class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                            <option value="Offboard" selected>Offboard (Standby Siap Tugas)</option>
                            <option value="Onboard">Onboard (Sedang Aktif Berlayar)</option>
                        </select>
                    </div>
                </div>

                <!-- Kapal Penugasan & Status Dokumen -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kapal Penugasan</label>
                        <select x-model="form.kapal" class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                            <option value="">— Belum Ada (Standby di Darat) —</option>
                            <option value="MV Baruna Jaya">MV Baruna Jaya</option>
                            <option value="MV Samudra Raya">MV Samudra Raya</option>
                            <option value="MV Laut Sejahtera">MV Laut Sejahtera</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Status Kelayakan Dokumen</label>
                        <select x-model="form.dokumen" class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                            <option value="Valid" selected>Valid & Lengkap (STCW / MCU)</option>
                            <option value="Perlu Review">Perlu Review Staff</option>
                            <option value="MCU Expired">MCU Expired / Perlu Pembaruan</option>
                        </select>
                    </div>
                </div>

                <!-- Buku Pelaut & Masa Berlaku MCU -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nomor Buku Pelaut (Seaman Book)</label>
                        <input 
                            type="text" 
                            x-model="form.seaman_book" 
                            placeholder="Contoh: SP-849201-B"
                            class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                        >
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Masa Berlaku MCU Fit to Work</label>
                        <input 
                            type="date" 
                            x-model="form.mcu_date" 
                            class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                        >
                    </div>
                </div>

                <!-- Kontak & Domisili -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nomor Telepon / WhatsApp</label>
                        <input 
                            type="text" 
                            x-model="form.kontak" 
                            placeholder="Contoh: +62 812-3456-7890"
                            class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                        >
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kota Domisili (Home Base)</label>
                        <input 
                            type="text" 
                            x-model="form.domisili" 
                            placeholder="Contoh: Surabaya / Jakarta / Balikpapan"
                            class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                        >
                    </div>
                </div>

                <!-- Info Verifikasi -->
                <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-100 text-[11px] text-emerald-800 flex items-start gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Data kru baru akan tersimpan di database master pelaut PT Andalan dan siap dimasukkan ke rencana rotasi (*plotting roster*).</span>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200/80 flex items-center justify-end gap-2.5 shrink-0">
                <button 
                    type="button" 
                    @click="closeAddCrewModal()" 
                    class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200/70 rounded-lg transition cursor-pointer"
                >
                    Batal
                </button>
                <button 
                    type="button" 
                    @click="saveCrew()" 
                    class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-lg transition shadow-sm cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Data Kru</span>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL PROFIL KRU -->
    <div 
        x-cloak 
        x-show="showDetailModal" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5"
        style="display: none;"
    >
        <template x-if="selectedCrew">
            <div 
                @click.away="closeDetail()" 
                class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col my-auto"
            >
                <div class="p-6 bg-[#0B1E36] text-white flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full font-bold text-sm flex items-center justify-center shrink-0 border-2 border-white/20" :class="selectedCrew.color" x-text="selectedCrew.initials"></div>
                        <div>
                            <h3 class="text-base font-bold text-white" x-text="selectedCrew.nama"></h3>
                            <p class="text-xs text-sky-300" x-text="selectedCrew.posisi + ' &bull; ' + selectedCrew.id"></p>
                        </div>
                    </div>
                    <button @click="closeDetail()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition cursor-pointer">&times;</button>
                </div>

                <div class="p-6 space-y-3.5 text-xs text-slate-700">
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-500">Status Penugasan:</span>
                        <strong class="font-bold text-slate-900" x-text="selectedCrew.status"></strong>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-500">Kapal Saat Ini:</span>
                        <strong class="font-bold text-slate-900" x-text="selectedCrew.kapal"></strong>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-500">Nomor Buku Pelaut:</span>
                        <strong class="font-bold text-slate-900" x-text="selectedCrew.seaman_book"></strong>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-500">Status Dokumen:</span>
                        <span class="font-bold px-2 py-0.5 rounded text-[11px]" :class="selectedCrew.dokumenBadge" x-text="selectedCrew.dokumen"></span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-500">Masa Berlaku MCU:</span>
                        <strong class="font-bold text-slate-900" x-text="selectedCrew.mcu_exp"></strong>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-500">Nomor Telepon:</span>
                        <strong class="font-bold text-slate-900" x-text="selectedCrew.kontak"></strong>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-500">Kota Domisili:</span>
                        <strong class="font-bold text-slate-900" x-text="selectedCrew.domisili"></strong>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200/80 flex justify-end">
                    <button @click="closeDetail()" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </template>
    </div>
</main>
@endsection
