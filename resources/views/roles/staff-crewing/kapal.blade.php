@extends('layouts.dashboard')

@section('title', 'Data Armada Kapal - Staff Crewing | PT Andalan')
@section('page-title', 'Data Armada Kapal')
@section('page-subtitle', 'Monitoring kapasitas, penempatan kru aktif, dan kelola master data armada PT Andalan.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
    showModal: false,
    showCrewModal: false,
    selectedVesselForCrew: null,
    crewSearchQuery: '',
    crewJabatanFilter: 'semua',
    openCrewModal(vessel) {
        this.selectedVesselForCrew = vessel;
        this.crewSearchQuery = '';
        this.crewJabatanFilter = 'semua';
        this.showCrewModal = true;
    },
    get filteredVesselCrewList() {
        if (!this.selectedVesselForCrew) return [];
        const vessel = this.selectedVesselForCrew;
        const total = vessel.kru_onboard || 20;

        const masterName = vessel.master || 'Capt. Bambang S.';
        let officerName = vessel.officer ? vessel.officer.split('(')[0].trim() : 'Ahmad Fauzan';

        const offboardDates = [
            '08 Desember 2026', '12 Desember 2026', '18 Desember 2026', '24 Desember 2026', '29 Desember 2026',
            '04 Januari 2027', '10 Januari 2027', '15 Januari 2027', '21 Januari 2027', '27 Januari 2027',
            '03 Februari 2027', '09 Februari 2027', '14 Februari 2027', '20 Februari 2027', '26 Februari 2027'
        ];

        const crewManifest = [
            // Deck Dept
            { no: 1, dept: 'deck', posisi: 'Nahkoda (Master)', nama: masterName, tglOffboard: offboardDates[0], seamanBook: 'SP-109281-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 2, dept: 'deck', posisi: 'Chief Officer', nama: officerName.includes('Chief Officer') ? officerName : 'Ahmad Fauzan', tglOffboard: offboardDates[1], seamanBook: 'SP-102932-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 3, dept: 'deck', posisi: 'Second Officer', nama: 'Agus Wijaya', tglOffboard: offboardDates[2], seamanBook: 'SP-102933-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 4, dept: 'deck', posisi: 'Third Officer', nama: 'Surya Saputra', tglOffboard: offboardDates[3], seamanBook: 'SP-102934-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 5, dept: 'deck', posisi: 'Deck Cadet', nama: 'Ardiansyah Pratama', tglOffboard: offboardDates[4], seamanBook: 'SP-102935-C', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 6, dept: 'deck', posisi: 'Bosun (Kepala Kelasi)', nama: 'Eko Prasetyo', tglOffboard: offboardDates[5], seamanBook: 'SP-304101-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 7, dept: 'deck', posisi: 'Able Seaman 1 (Juru Mudi)', nama: officerName.includes('Able Seaman') ? officerName : 'Budi Santoso', tglOffboard: offboardDates[6], seamanBook: 'SP-304102-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 8, dept: 'deck', posisi: 'Able Seaman 2', nama: 'Joko Susilo', tglOffboard: offboardDates[7], seamanBook: 'SP-304103-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 9, dept: 'deck', posisi: 'Able Seaman 3', nama: 'Rudi Hartono', tglOffboard: offboardDates[8], seamanBook: 'SP-304104-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 10, dept: 'deck', posisi: 'Able Seaman 4', nama: 'Wahyu Setiawan', tglOffboard: offboardDates[9], seamanBook: 'SP-304105-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 11, dept: 'deck', posisi: 'Ordinary Seaman 1', nama: 'Dedi Kurniawan', tglOffboard: offboardDates[10], seamanBook: 'SP-304106-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 12, dept: 'deck', posisi: 'Ordinary Seaman 2', nama: 'Ilham Fauzi', tglOffboard: offboardDates[11], seamanBook: 'SP-304107-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 13, dept: 'deck', posisi: 'Ordinary Seaman 3', nama: 'Asep Sunarya', tglOffboard: offboardDates[12], seamanBook: 'SP-304108-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },

            // Engine Dept
            { no: 14, dept: 'engine', posisi: 'Chief Engineer (KKM)', nama: 'Bambang Sudibyo', tglOffboard: offboardDates[1], seamanBook: 'SP-203841-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 15, dept: 'engine', posisi: 'Second Engineer (Masinis 2)', nama: officerName.includes('2nd Engineer') ? officerName : 'Rizky Maulana', tglOffboard: offboardDates[2], seamanBook: 'SP-203842-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 16, dept: 'engine', posisi: 'Third Engineer (Masinis 3)', nama: 'Hendra Wijaya', tglOffboard: offboardDates[3], seamanBook: 'SP-203843-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 17, dept: 'engine', posisi: 'Fourth Engineer (Masinis 4)', nama: 'Yanto Suroso', tglOffboard: offboardDates[4], seamanBook: 'SP-203844-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 18, dept: 'engine', posisi: 'Electrician', nama: 'Fajar Nugraha', tglOffboard: offboardDates[5], seamanBook: 'SP-203845-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 19, dept: 'engine', posisi: 'Oiler 1 (Juru Minyak)', nama: 'Wahyu Hidayat', tglOffboard: offboardDates[6], seamanBook: 'SP-405101-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 20, dept: 'engine', posisi: 'Oiler 2', nama: 'Rian Hidayat', tglOffboard: offboardDates[7], seamanBook: 'SP-405102-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 21, dept: 'engine', posisi: 'Oiler 3', nama: 'Teguh Wibowo', tglOffboard: offboardDates[8], seamanBook: 'SP-405103-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 22, dept: 'engine', posisi: 'Wiper 1', nama: 'Heri Susanto', tglOffboard: offboardDates[9], seamanBook: 'SP-405104-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 23, dept: 'engine', posisi: 'Wiper 2', nama: 'Bambang Irawan', tglOffboard: offboardDates[10], seamanBook: 'SP-405105-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 24, dept: 'engine', posisi: 'Engine Cadet', nama: 'Dimas Pratama', tglOffboard: offboardDates[11], seamanBook: 'SP-405106-C', mcu: 'Fit to Sea Duty', status: 'Onboard' },

            // Catering Dept
            { no: 25, dept: 'catering', posisi: 'Chief Cook (Koki)', nama: 'Slamet Riyadi', tglOffboard: offboardDates[12], seamanBook: 'SP-506101-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 26, dept: 'catering', posisi: 'Second Cook', nama: 'Agus Salim', tglOffboard: offboardDates[13], seamanBook: 'SP-506102-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 27, dept: 'catering', posisi: 'Messman (Pelayan)', nama: 'Rahmat Hidayat', tglOffboard: offboardDates[14], seamanBook: 'SP-506103-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
            { no: 28, dept: 'catering', posisi: 'Steward', nama: 'M. Yusuf', tglOffboard: offboardDates[0], seamanBook: 'SP-506104-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
        ];

        const namesPool = ['Aditya Nugroho', 'Bagus Ramadhan', 'Candra Wijaya', 'Dian Permana', 'Erik Setiawan', 'Fandi Ahmad', 'Galih Pratama', 'Hadi Suwito', 'Indra Gunawan', 'Junaedi', 'Kurniawan', 'Lukman Hakim', 'Mahendra', 'Nanang Kosim', 'Oki Prasetya', 'Panji Asmoro', 'Qodir', 'Reza Pahlevi', 'Sigit Purnomo', 'Tri Wahyudi', 'Ujang Suparman', 'Vicky Firmansyah', 'Wawan Darmawan', 'Yoga Pratama', 'Zainal Abidin', 'Arif Munandar', 'Baharudin', 'Chairul Saleh', 'Dedi Supardi', 'Effendi', 'Farhan Maulana', 'Guntur Wibisono', 'Hasan Basri', 'Iwan Falsi', 'Jamaludin', 'Khaerul Anam', 'Luthfi Hakim', 'Marwan Santoso', 'Nugroho Tri', 'Oktavianus', 'Purnomo Sidi', 'Raden Mas', 'Saepudin', 'Taufik Hidayat', 'Usman Harun', 'Vivian Tri', 'Widi Prasetyo', 'Yahya Iskandar'];

        for (let i = 29; i <= total; i++) {
            const isDeck = (i % 3 === 0);
            const isEng = (i % 3 === 1);
            const dept = isDeck ? 'deck' : (isEng ? 'engine' : 'catering');
            const pos = isDeck ? 'Able Seaman ' + (i - 15) : (isEng ? 'Oiler ' + (i - 18) : 'Steward ' + (i - 20));
            const nameIdx = (i - 29) % namesPool.length;
            crewManifest.push({
                no: i,
                dept: dept,
                posisi: pos,
                nama: namesPool[nameIdx],
                tglOffboard: offboardDates[i % offboardDates.length],
                seamanBook: 'SP-' + (300000 + i) + '-B',
                mcu: 'Fit to Sea Duty',
                status: 'Onboard'
            });
        }

        return crewManifest.filter(c => {
            const matchJabatan = (this.crewJabatanFilter === 'semua') || c.posisi.toLowerCase().includes(this.crewJabatanFilter.toLowerCase());
            const matchQuery = !this.crewSearchQuery || 
                c.nama.toLowerCase().includes(this.crewSearchQuery.toLowerCase()) ||
                c.posisi.toLowerCase().includes(this.crewSearchQuery.toLowerCase()) ||
                c.tglOffboard.toLowerCase().includes(this.crewSearchQuery.toLowerCase()) ||
                c.seamanBook.toLowerCase().includes(this.crewSearchQuery.toLowerCase());
            return matchJabatan && matchQuery;
        });
    },
    filterStatus: 'semua',
    filterSearch: '',
    toast: { show: false, message: '' },
    form: {
        nama_kapal: '',
        kategori_kapal: 'Offshore Supply Vessel',
        total_kru: 70,
        lokasi_kapal: 'Pelabuhan Tanjung Priok',
        status: 'Sedang Berlayar',
        dwt: '4,000 T',
        master: 'Capt. Hendro W.'
    },
    vessels: [
        {
            id: 1,
            nama_kapal: 'MV Baruna Jaya',
            kategori_kapal: 'Offshore Supply Vessel',
            total_kru: 80,
            kru_onboard: 66,
            lokasi_kapal: 'Perairan Natuna',
            status: 'Sedang Berlayar',
            dwt: '4,500 T',
            imo: '9821345',
            master: 'Capt. Bambang S.',
            officer: 'Ahmad Fauzan (Chief Officer)',
            color: 'sky'
        },
        {
            id: 2,
            nama_kapal: 'MV Samudra Raya',
            kategori_kapal: 'Container Vessel',
            total_kru: 70,
            kru_onboard: 62,
            lokasi_kapal: 'Selat Makassar',
            status: 'Sedang Berlayar',
            dwt: '3,800 T',
            imo: '9754120',
            master: 'Capt. Haryanto',
            officer: 'Rizky Maulana (2nd Engineer)',
            color: 'cyan'
        },
        {
            id: 3,
            nama_kapal: 'MV Laut Sejahtera',
            kategori_kapal: 'Bulk Carrier',
            total_kru: 70,
            kru_onboard: 70,
            lokasi_kapal: 'Pelabuhan Tanjung Priok',
            status: 'Tidak Berlayar',
            dwt: '5,200 T',
            imo: '9642398',
            master: 'Capt. Surya D.',
            officer: 'Budi Santoso (Able Seaman)',
            color: 'blue'
        }
    ],
    get sailingCount() {
        return this.vessels.filter(v => v.status === 'Sedang Berlayar').length;
    },
    get notSailingCount() {
        return this.vessels.filter(v => v.status === 'Tidak Berlayar').length;
    },
    get filteredVessels() {
        return this.vessels.filter(v => {
            const matchesStatus = (this.filterStatus === 'semua') || (v.status === this.filterStatus);
            const matchesSearch = v.nama_kapal.toLowerCase().includes(this.filterSearch.toLowerCase()) ||
                                  v.lokasi_kapal.toLowerCase().includes(this.filterSearch.toLowerCase()) ||
                                  v.kategori_kapal.toLowerCase().includes(this.filterSearch.toLowerCase());
            return matchesStatus && matchesSearch;
        });
    },
    openCreateModal() {
        this.form = {
            nama_kapal: '',
            kategori_kapal: 'Offshore Supply Vessel',
            total_kru: 70,
            lokasi_kapal: 'Pelabuhan Tanjung Priok',
            status: 'Sedang Berlayar',
            dwt: '4,000 T',
            master: 'Capt. Hendro W.'
        };
        this.showModal = true;
    },
    closeModal() {
        this.showModal = false;
    },
    toggleShipStatus(vessel) {
        vessel.status = (vessel.status === 'Sedang Berlayar') ? 'Tidak Berlayar' : 'Sedang Berlayar';
        this.toast.message = 'Status ' + vessel.nama_kapal + ' diubah menjadi ' + vessel.status + '!';
        this.toast.show = true;
        setTimeout(() => this.toast.show = false, 4000);
    },
    saveVessel() {
        if (!this.form.nama_kapal || !this.form.lokasi_kapal) {
            alert('Mohon lengkapi Nama Kapal dan Lokasi Kapal.');
            return;
        }

        const newId = this.vessels.length + 1;
        this.vessels.unshift({
            id: newId,
            nama_kapal: this.form.nama_kapal,
            kategori_kapal: this.form.kategori_kapal,
            total_kru: parseInt(this.form.total_kru) || 70,
            kru_onboard: 0,
            lokasi_kapal: this.form.lokasi_kapal,
            status: this.form.status,
            dwt: this.form.dwt || '4,000 T',
            imo: '98' + Math.floor(10000 + Math.random() * 90000),
            master: this.form.master || 'Capt. Ditugaskan',
            officer: 'Perwira Ditugaskan',
            color: 'sky'
        });

        this.showModal = false;
        this.toast.message = 'Kapal ' + this.form.nama_kapal + ' berhasil ditambahkan!';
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

    <!-- STANDALONE DATA ARMADA KAPAL CARD (KONSISTEN DENGAN DATA KRU) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <!-- Card Header: Title & Action (Konsisten dengan Data Kru) -->
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Daftar Armada Kapal</h2>
                <p class="text-xs text-slate-500 mt-0.5">Monitoring kapasitas, penempatan kru aktif, dan status operasional armada PT Andalan.</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <!-- Badges Status: Sedang Berlayar & Tidak Berlayar -->
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-100">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span x-text="sailingCount"></span> Kapal Sedang Berlayar
                </span>

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold border border-slate-200">
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    <span x-text="notSailingCount"></span> Tidak Berlayar
                </span>

                <!-- Tombol Tambah Kapal Baru -->
                <button 
                    @click="openCreateModal()" 
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-bold rounded-xl shadow-sm transition self-start sm:self-auto cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Kapal Baru</span>
                </button>
            </div>
        </div>

        <!-- Search and Filter Bar (Struktur & Desain 100% Identik dengan Data Kru) -->
        <div class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input 
                    type="text" 
                    x-model="filterSearch" 
                    placeholder="Cari nama kapal, kategori, atau lokasi..." 
                    class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400"
                >
            </div>

            <div class="flex items-center gap-2.5">
                <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Filter Status:</span>
                    <select x-model="filterStatus" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                        <option value="semua">Semua Status</option>
                        <option value="Sedang Berlayar">Sedang Berlayar</option>
                        <option value="Tidak Berlayar">Tidak Berlayar</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Fleet Grid Container (Inside Card Container, with subtle shaded background) -->
        <div class="p-5 sm:p-6 bg-slate-50/40">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="vessel in filteredVessels" :key="vessel.id">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all p-6 flex flex-col justify-between">
                        <div>
                            <!-- Card Top: Ship Icon & Status (Sedang Berlayar / Tidak Berlayar) -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center p-2.5 border border-sky-100 shrink-0">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4M3 19c2 0 3-1 4.5-1s2.5 1 4.5 1 3-1 4.5-1 2.5 1 4.5 1" />
                                    </svg>
                                </div>

                                <!-- Status Badge: Sedang Berlayar vs Tidak Berlayar -->
                                <div class="flex flex-col items-end gap-1.5">
                                    <template x-if="vessel.status === 'Sedang Berlayar'">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Sedang Berlayar
                                        </span>
                                    </template>
                                    <template x-if="vessel.status === 'Tidak Berlayar'">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Tidak Berlayar
                                        </span>
                                    </template>
                                    <button 
                                        @click="toggleShipStatus(vessel)" 
                                        class="text-[10px] text-slate-400 hover:text-sky-600 hover:underline cursor-pointer"
                                        title="Klik untuk mengubah status pelayaran"
                                    >
                                        Ganti Status &rlarr;
                                    </button>
                                </div>
                            </div>

                            <!-- Vessel Name & Category -->
                            <h3 class="text-lg font-bold text-slate-900" x-text="vessel.nama_kapal"></h3>
                            <p class="text-xs text-slate-500 mb-4">
                                <span class="font-semibold text-slate-600">Kategori:</span> <span x-text="vessel.kategori_kapal"></span>
                            </p>

                            <!-- Capacity / Total Kru Gauge -->
                            <div class="space-y-1.5 bg-slate-50 p-3.5 rounded-xl border border-slate-100 mb-4">
                                <div class="flex items-center justify-between text-xs font-bold">
                                    <span class="text-slate-600">Kru Onboard:</span>
                                    <span class="text-slate-900" x-text="vessel.kru_onboard + ' / ' + vessel.total_kru + ' Kru'"></span>
                                </div>
                                <div class="w-full bg-slate-200 h-2.5 rounded-full overflow-hidden">
                                    <div 
                                        class="h-full rounded-full transition-all duration-500" 
                                        :class="vessel.kru_onboard >= vessel.total_kru ? 'bg-amber-500' : 'bg-[#0B1E36]'"
                                        :style="'width: ' + Math.min(100, Math.round((vessel.kru_onboard / (vessel.total_kru || 1)) * 100)) + '%'"
                                    ></div>
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-slate-400">
                                    <span>Total Kuota Kru: <strong class="text-slate-700 font-semibold" x-text="vessel.total_kru"></strong></span>
                                    <span x-text="vessel.kru_onboard >= vessel.total_kru ? 'Kapasitas Penuh' : 'Sisa ' + (vessel.total_kru - vessel.kru_onboard) + ' kru'"></span>
                                </div>
                            </div>

                            <!-- Vessel Details: Lokasi Kapal & Officers -->
                            <div class="space-y-1.5 text-xs text-slate-600">
                                <div class="flex justify-between items-start gap-2">
                                    <span class="text-slate-400 shrink-0">Lokasi Kapal:</span>
                                    <strong class="text-slate-900 text-right font-bold text-sky-800" x-text="vessel.lokasi_kapal"></strong>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Master / Captain:</span>
                                    <strong class="text-slate-800" x-text="vessel.master"></strong>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Perwira Jaga:</span>
                                    <strong class="text-slate-800" x-text="vessel.officer"></strong>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer Link -->
                        <div class="pt-4 mt-6 border-t border-slate-100 flex items-center justify-between">
                            <button 
                                type="button" 
                                @click="openCrewModal(vessel)" 
                                class="px-2.5 py-1 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm cursor-pointer flex items-center gap-1.5"
                            >
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span>Lihat Semua</span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Empty state if search has no results -->
            <div x-cloak x-show="filteredVessels.length === 0" class="py-12 text-center text-slate-400">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
                <p class="text-sm font-semibold text-slate-600">Tidak ada kapal yang sesuai dengan filter pencarian.</p>
                <button @click="filterStatus = 'semua'; filterSearch = ''" class="mt-3 text-xs font-bold text-sky-600 hover:underline">Reset Filter</button>
            </div>
        </div>
    </div>

    <!-- MODAL FORM: TAMBAH DATA KAPAL -->
    <template x-teleport="body">
        <div 
            x-cloak 
            x-show="showModal" 
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
            style="display: none;"
        >
            <div 
                @click.away="closeModal()" 
                class="bg-white rounded-2xl max-w-3xl sm:max-w-[800px] w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[92vh] my-auto transition-all"
            >
            <!-- Modal Header -->
            <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Formulir Data Kapal Baru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Input master data kapal armada PT Andalan.</p>
                </div>
                <button @click="closeModal()" class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
            </div>

            <!-- Modal Body (Form Fields with High-Contrast Sections) -->
            <div class="p-6 sm:p-8 overflow-y-auto space-y-6 text-xs sm:text-sm text-slate-700">
                
                <!-- Section 1: Identitas & Spesifikasi Kapal -->
                <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200">
                        <div class="w-8 h-8 rounded-xl bg-slate-200/80 text-[#0B1E36] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Identitas & Spesifikasi Kapal</h4>
                            <p class="text-[11px] text-slate-500">Nama armada, kategori tipe kapal, dan kapasitas awak kapal.</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">Nama Kapal <span class="text-rose-500">*</span></label>
                            <input 
                                type="text" 
                                x-model="form.nama_kapal" 
                                placeholder="Contoh: MV Andalan Perkasa"
                                class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm font-semibold text-slate-800"
                                required
                            >
                        </div>
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">Kategori Kapal <span class="text-rose-500">*</span></label>
                            <select 
                                x-model="form.kategori_kapal" 
                                class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm font-medium text-slate-800"
                            >
                                <option value="Offshore Supply Vessel">Offshore Supply Vessel (OSV)</option>
                                <option value="Container Vessel">Container Vessel</option>
                                <option value="Bulk Carrier">Bulk Carrier</option>
                                <option value="Cargo Vessel">Cargo Vessel</option>
                                <option value="Tugboat">Tugboat / Kapal Tunda</option>
                                <option value="Oil & Chemical Tanker">Oil & Chemical Tanker</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1.5">Total Kru (Kapasitas Safe Manning) <span class="text-rose-500">*</span></label>
                        <input 
                            type="number" 
                            x-model="form.total_kru" 
                            placeholder="Contoh: 70"
                            min="1"
                            class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm font-semibold text-slate-800"
                            required
                        >
                    </div>
                </div>

                <!-- Section 2: Posisi & Status Operasional -->
                <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200">
                        <div class="w-8 h-8 rounded-xl bg-slate-200/80 text-[#0B1E36] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Lokasi & Status Operasional</h4>
                            <p class="text-[11px] text-slate-500">Pelabuhan pangkalan serta kondisi operasional pelayaran.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1.5">Pelabuhan <span class="text-rose-500">*</span></label>
                        <select 
                            x-model="form.lokasi_kapal" 
                            class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm font-medium text-slate-800"
                            required
                        >
                            <option value="Pelabuhan Tanjung Priok">Pelabuhan Tanjung Priok</option>
                            <option value="Pelabuhan Kalimantan">Pelabuhan Kalimantan</option>
                            <option value="Pelabuhan Banyuwangi">Pelabuhan Banyuwangi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-2">Status Kapal <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <label 
                                class="flex items-center gap-2.5 p-3.5 rounded-xl border-2 cursor-pointer transition"
                                :class="form.status === 'Sedang Berlayar' ? 'bg-emerald-50 border-emerald-400 ring-2 ring-emerald-500/20' : 'bg-white border-slate-300 hover:bg-slate-50'"
                            >
                                <input type="radio" value="Sedang Berlayar" x-model="form.status" class="text-emerald-600 focus:ring-emerald-500">
                                <div>
                                    <span class="font-extrabold text-xs text-slate-900 block">Sedang Berlayar</span>
                                    <span class="text-[10px] text-slate-500">Aktif berlayar di laut</span>
                                </div>
                            </label>

                            <label 
                                class="flex items-center gap-2.5 p-3.5 rounded-xl border-2 cursor-pointer transition"
                                :class="form.status === 'Tidak Berlayar' ? 'bg-slate-200 border-slate-400 ring-2 ring-slate-400/20' : 'bg-white border-slate-300 hover:bg-slate-50'"
                            >
                                <input type="radio" value="Tidak Berlayar" x-model="form.status" class="text-slate-600 focus:ring-slate-500">
                                <div>
                                    <span class="font-extrabold text-xs text-slate-900 block">Tidak Berlayar</span>
                                    <span class="text-[10px] text-slate-500">Bersandar / Standby di pelabuhan</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Modal Footer -->
            <div class="px-6 sm:px-8 py-4 bg-white border-t border-slate-100 flex items-center justify-end gap-2.5 shrink-0">
                <button 
                    type="button" 
                    @click="closeModal()" 
                    class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer"
                >
                    Batal
                </button>
                <button 
                    type="button" 
                    @click="saveVessel()" 
                    class="px-5 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl shadow-sm transition cursor-pointer"
                >
                    Simpan Data Kapal
                </button>
            </div>
            </div>
        </div>
    </template>

    <!-- MODAL POPUP: DAFTAR SELURUH KRU ONBOARD DI KAPAL TERSEBUT -->
    <template x-teleport="body">
        <div 
            x-cloak 
            x-show="showCrewModal" 
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
            style="display: none;"
        >
            <div 
                @click.outside="showCrewModal = false"
                class="bg-white rounded-3xl max-w-4xl w-full shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[90vh] my-auto"
            >
                <!-- Modal Header (Minimalis Elegan, Tanpa Balok Biru) -->
                <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight" x-text="'Daftar Kru Onboard — ' + (selectedVesselForCrew ? selectedVesselForCrew.nama_kapal : '')"></h3>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200" x-text="(selectedVesselForCrew ? selectedVesselForCrew.kru_onboard : '0') + ' Kru Aktif Onboard'">
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5" x-text="'Daftar lengkap seluruh manifest pelaut yang bertugas di kapal ' + (selectedVesselForCrew ? selectedVesselForCrew.nama_kapal : '') + ' (' + (selectedVesselForCrew ? selectedVesselForCrew.lokasi_kapal : '') + ').'">
                        </p>
                    </div>
                    <button @click="showCrewModal = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                </div>

                <!-- Sub-bar: Search & Filter Jabatan -->
                <div class="p-4 sm:p-5 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shrink-0">
                    <!-- Search Input -->
                    <div class="relative flex-1 max-w-md">
                        <input 
                            type="text" 
                            x-model="crewSearchQuery" 
                            placeholder="Cari nama kru, jabatan, buku pelaut, atau tanggal offboard..." 
                            class="w-full text-xs pl-9 pr-4 py-2 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800 shadow-sm"
                        >
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <!-- Filter Jabatan Dropdown -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm shrink-0">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Jabatan:</span>
                        <select x-model="crewJabatanFilter"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Jabatan</option>
                            <option value="Nahkoda">Nahkoda (Master)</option>
                            <option value="Chief Officer">Chief Officer</option>
                            <option value="Second Officer">Second Officer</option>
                            <option value="Third Officer">Third Officer</option>
                            <option value="Bosun">Bosun</option>
                            <option value="Able Seaman">Able Seaman</option>
                            <option value="Ordinary Seaman">Ordinary Seaman</option>
                            <option value="Chief Engineer">Chief Engineer (KKM)</option>
                            <option value="Second Engineer">Second Engineer</option>
                            <option value="Third Engineer">Third Engineer</option>
                            <option value="Fourth Engineer">Fourth Engineer</option>
                            <option value="Electrician">Electrician</option>
                            <option value="Oiler">Oiler</option>
                            <option value="Wiper">Wiper</option>
                            <option value="Chief Cook">Chief Cook</option>
                            <option value="Second Cook">Second Cook</option>
                            <option value="Messman">Messman</option>
                            <option value="Steward">Steward</option>
                            <option value="Cadet">Cadet (Deck &amp; Engine)</option>
                        </select>
                    </div>
                </div>

                <!-- Table Content: Kru Lengkap di Kapal Itu -->
                <div class="p-6 overflow-y-auto flex-1 text-xs">
                    <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[10px] uppercase font-bold text-white bg-[#0B1E36] border-b border-slate-900">
                                    <th class="py-3 px-3 text-center w-12">NOMOR</th>
                                    <th class="py-3 px-4">NAMA &amp; JABATAN</th>
                                    <th class="py-3 px-4">BUKU PELAUT (SEAMAN BOOK)</th>
                                    <th class="py-3 px-4">STATUS KESEHATAN (MCU)</th>
                                    <th class="py-3 px-4 text-center">TANGGAL OFFBOARD</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                <template x-for="c in filteredVesselCrewList" :key="c.no">
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-2.5 px-3 text-center text-slate-500 font-bold" x-text="c.no"></td>
                                        <td class="py-2.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="c.nama"></div>
                                            <div class="text-[11px] text-slate-500 font-medium" x-text="c.posisi"></div>
                                        </td>
                                        <td class="py-2.5 px-4 font-mono text-slate-600" x-text="c.seamanBook"></td>
                                        <td class="py-2.5 px-4">
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                <span x-text="c.mcu"></span>
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap" x-text="c.tglOffboard"></td>
                                    </tr>
                                </template>
                                <template x-if="filteredVesselCrewList.length === 0">
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-400">
                                            Tidak ada data kru yang cocok dengan kata kunci pencarian.
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 sm:px-8 py-4 bg-white border-t border-slate-100 flex items-center justify-between shrink-0">
                    <span class="text-xs text-slate-500 font-medium">
                        Menampilkan <strong class="text-slate-900" x-text="filteredVesselCrewList.length"></strong> dari <span x-text="selectedVesselForCrew ? selectedVesselForCrew.kru_onboard : '0'"></span> kru onboard
                    </span>
                    <div class="flex items-center gap-2">
                        <button 
                            type="button" 
                            @click="showCrewModal = false" 
                            class="px-5 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl transition cursor-pointer"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</main>
@endsection
