@extends('layouts.dashboard')

@section('title', 'Data Armada Kapal - Staff Crewing | PT Andalan')
@section('page-title', 'Data Armada Kapal')
@section('page-subtitle', 'Monitoring kapasitas, penempatan kru aktif, dan kelola master data armada PT Andalan.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl" x-data="{
    showModal: false,
    filterStatus: 'semua',
    filterSearch: '',
    toast: { show: false, message: '' },
    form: {
        nama_kapal: '',
        kategori_kapal: 'Offshore Supply Vessel',
        total_kru: 70,
        kru_onboard: 65,
        lokasi_kapal: '',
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
            lokasi_kapal: 'Pelabuhan Tanjung Priok, Jakarta',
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
            kru_onboard: 0,
            lokasi_kapal: '',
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
            kru_onboard: parseInt(this.form.kru_onboard) || 0,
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

    <!-- Action / Status Row (Di Bawah Header) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-bold text-slate-900">Daftar Armada Kapal</h2>
            <p class="text-xs text-slate-500">Kapasitas penempatan kru dan status pelayaran armada operasional PT Andalan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <!-- Badges Status: Hanya Sedang Berlayar & Tidak Berlayar (Tanpa Docking) -->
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
                class="inline-flex items-center gap-2 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg shadow-sm transition cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Kapal Baru</span>
            </button>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
        <div class="relative flex-1 max-w-md">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input 
                type="text" 
                x-model="filterSearch" 
                placeholder="Cari nama kapal, kategori, atau lokasi..." 
                class="w-full pl-9 pr-4 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
            >
        </div>

        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-slate-500">Filter Status:</span>
            <!-- Dropdown Filter: Hanya Sedang Berlayar & Tidak Berlayar -->
            <select x-model="filterStatus" class="text-xs font-semibold bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#0B1E36] cursor-pointer">
                <option value="semua">Semua Status</option>
                <option value="Sedang Berlayar">Sedang Berlayar</option>
                <option value="Tidak Berlayar">Tidak Berlayar</option>
            </select>
        </div>
    </div>

    <!-- Fleet Grid of Vessels (Dynamic via Alpine.js) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <template x-for="vessel in filteredVessels" :key="vessel.id">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs hover:shadow-lg transition-all p-6 flex flex-col justify-between">
                <div>
                    <!-- Card Top: Ship Icon & Status (Sedang Berlayar / Tidak Berlayar) -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center p-2.5 border border-sky-100">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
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
                        <span class="font-semibold text-slate-600">Kategori:</span> <span x-text="vessel.kategori_kapal"></span> &bull; <span x-text="vessel.imo ? 'IMO: ' + vessel.imo : 'Armada Andalan'"></span>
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
                    <a href="{{ route('staff-crewing.kru') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                        Lihat <span x-text="vessel.kru_onboard"></span> Kru &rarr;
                    </a>
                    <span class="text-[11px] text-slate-400" x-text="'DWT ' + vessel.dwt"></span>
                </div>
            </div>
        </template>
    </div>

    <!-- Empty state if search has no results -->
    <div x-cloak x-show="filteredVessels.length === 0" class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400">
        <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
        </svg>
        <p class="text-sm font-semibold text-slate-600">Tidak ada kapal yang sesuai dengan filter pencarian.</p>
        <button @click="filterStatus = 'semua'; filterSearch = ''" class="mt-3 text-xs font-bold text-sky-600 hover:underline">Reset Filter</button>
    </div>

    <!-- MODAL FORM: TAMBAH DATA KAPAL -->
    <div 
        x-cloak 
        x-show="showModal" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5"
        style="display: none;"
    >
        <div 
            @click.away="closeModal()" 
            class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[90vh] my-auto"
        >
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-[#0B1E36] text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center p-2 border border-white/10">
                        <svg class="w-5 h-5 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-white tracking-tight">Formulir Data Kapal Baru</h3>
                        <p class="text-[11px] text-sky-200/80">Input master data kapal armada PT Andalan</p>
                    </div>
                </div>
                <button @click="closeModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body (Form Fields: Nama Kapal, Kategori Kapal, Total Kru, Lokasi Kapal, Status) -->
            <div class="p-6 overflow-y-auto space-y-4 text-xs text-slate-700">
                
                <!-- 1. Nama Kapal -->
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Kapal <span class="text-rose-500">*</span></label>
                    <input 
                        type="text" 
                        x-model="form.nama_kapal" 
                        placeholder="Contoh: MV Andalan Perkasa"
                        class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                        required
                    >
                </div>

                <!-- 2. Kategori Kapal -->
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kategori Kapal <span class="text-rose-500">*</span></label>
                    <select 
                        x-model="form.kategori_kapal" 
                        class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                    >
                        <option value="Offshore Supply Vessel">Offshore Supply Vessel (OSV)</option>
                        <option value="Container Vessel">Container Vessel</option>
                        <option value="Bulk Carrier">Bulk Carrier</option>
                        <option value="Cargo Vessel">Cargo Vessel</option>
                        <option value="Tugboat">Tugboat / Kapal Tunda</option>
                        <option value="Oil & Chemical Tanker">Oil & Chemical Tanker</option>
                    </select>
                </div>

                <!-- 3. Total Kru & Kapasitas Safe Manning -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Total Kru (Kapasitas Safe Manning) <span class="text-rose-500">*</span></label>
                        <input 
                            type="number" 
                            x-model="form.total_kru" 
                            placeholder="Contoh: 70"
                            min="1"
                            class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                            required
                        >
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kru Onboard Saat Ini (Opsional)</label>
                        <input 
                            type="number" 
                            x-model="form.kru_onboard" 
                            placeholder="Contoh: 50"
                            min="0"
                            class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                        >
                    </div>
                </div>

                <!-- 4. Lokasi Kapal -->
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Lokasi Kapal (Posisi Terkini / Pelabuhan Pangkalan) <span class="text-rose-500">*</span></label>
                    <input 
                        type="text" 
                        x-model="form.lokasi_kapal" 
                        placeholder="Contoh: Pelabuhan Balikpapan / Perairan Selat Sunda"
                        class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                        required
                    >
                </div>

                <!-- 5. Status Kapal (Hanya Sedang Berlayar atau Tidak Berlayar, Tanpa Docking) -->
                <div>
                    <label class="block font-semibold text-slate-700 mb-2">Status Kapal <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-2 gap-3">
                        <label 
                            class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition"
                            :class="form.status === 'Sedang Berlayar' ? 'bg-emerald-50/80 border-emerald-300 ring-2 ring-emerald-500/20' : 'bg-slate-50 border-slate-200 hover:bg-slate-100/50'"
                        >
                            <input type="radio" value="Sedang Berlayar" x-model="form.status" class="text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <span class="font-bold text-xs text-slate-900 block">Sedang Berlayar</span>
                                <span class="text-[10px] text-slate-500">Aktif berlayar di laut</span>
                            </div>
                        </label>

                        <label 
                            class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition"
                            :class="form.status === 'Tidak Berlayar' ? 'bg-slate-100 border-slate-300 ring-2 ring-slate-400/20' : 'bg-slate-50 border-slate-200 hover:bg-slate-100/50'"
                        >
                            <input type="radio" value="Tidak Berlayar" x-model="form.status" class="text-slate-600 focus:ring-slate-500">
                            <div>
                                <span class="font-bold text-xs text-slate-900 block">Tidak Berlayar</span>
                                <span class="text-[10px] text-slate-500">Bersandar / Standby</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Info Tambahan -->
                <div class="p-3 bg-sky-50 rounded-xl border border-sky-100 text-[11px] text-sky-800 flex items-start gap-2">
                    <svg class="w-4 h-4 text-sky-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Status kapal hanya terdiri dari <strong>Sedang Berlayar</strong> dan <strong>Tidak Berlayar</strong> sesuai regulasi pengawasan operasional PT Andalan.</span>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200/80 flex items-center justify-end gap-2.5 shrink-0">
                <button 
                    type="button" 
                    @click="closeModal()" 
                    class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200/70 rounded-lg transition"
                >
                    Batal
                </button>
                <button 
                    type="button" 
                    @click="saveVessel()" 
                    class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-lg transition shadow-sm cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Data Kapal</span>
                </button>
            </div>
        </div>
    </div>
</main>
@endsection
