@extends('layouts.dashboard')

@section('title', 'Penyusunan & Plotting Roster - Staff Crewing | PT Andalan')
@section('page-title', 'Penyusunan & Plotting Roster')
@section('page-subtitle', 'Rencana rotasi kru kapal, jadwal pergantian kru (crew change), dan persetujuan draf plotting.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl" x-data="{
    showModal: false,
    toast: { show: false, message: '' },
    filterKapal: 'semua',
    form: {
        kapal: 'MV Samudra Raya',
        pelabuhan: 'Pelabuhan Balikpapan',
        tanggal: '2026-11-28',
        durasi: '6 Bulan',
        kruSignOff: 'Hendra Wijaya (2nd Engineer)',
        kruSignOn: 'Rizky Maulana (2nd Engineer)',
        alasan: 'Selesai Masa Kontrak Normal',
        catatan: 'Dokumen MCU Fit to Work dan sertifikat STCW kru sign-on telah terverifikasi lengkap. Tiket penerbangan dan akomodasi transit dikoordinasikan dengan Head of Support Service.'
    },
    rosters: [
        {
            id: 'ROT-2026-001',
            kapal: 'MV Samudra Raya',
            kruSignOn: '+ Rizky Maulana (2nd Eng)',
            kruSignOff: '- Hendra Wijaya (2nd Eng)',
            pelabuhan: 'Pelabuhan Balikpapan',
            tanggal: '21 Nov 2026',
            status: 'Review Manager',
            badgeClass: 'bg-sky-50 text-sky-700 border-sky-100'
        },
        {
            id: 'ROT-2026-002',
            kapal: 'MV Laut Sejahtera',
            kruSignOn: '+ Budi Santoso (Able Seaman)',
            kruSignOff: '- Joko Susilo (Able Seaman)',
            pelabuhan: 'Pelabuhan Tanjung Priok',
            tanggal: '23 Nov 2026',
            status: 'Approval Executive',
            badgeClass: 'bg-amber-50 text-amber-700 border-amber-100'
        },
        {
            id: 'ROT-2026-003',
            kapal: 'MV Baruna Jaya',
            kruSignOn: '+ Dimas Pratama (Deck Cadet)',
            kruSignOff: '- Ardiansyah (Deck Cadet)',
            pelabuhan: 'Pelabuhan Batam',
            tanggal: '15 Nov 2026',
            status: 'Perlu Revisi Dokumen',
            badgeClass: 'bg-rose-50 text-rose-700 border-rose-100'
        }
    ],
    init() {
        if (new URLSearchParams(window.location.search).get('create') === '1') {
            this.showModal = true;
        }
    },
    openModal() {
        this.showModal = true;
    },
    closeModal() {
        this.showModal = false;
    },
    submitSchedule(asDraft = false) {
        const dateObj = new Date(this.form.tanggal);
        const day = isNaN(dateObj.getDate()) ? '28' : dateObj.getDate();
        const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        const month = isNaN(dateObj.getMonth()) ? 'Nov' : months[dateObj.getMonth()];
        const year = isNaN(dateObj.getFullYear()) ? '2026' : dateObj.getFullYear();
        const formattedDate = `${day} ${month} ${year}`;

        const newStatus = asDraft ? 'Draf' : 'Review Manager';
        const newBadge = asDraft ? 'bg-slate-100 text-slate-700 border-slate-200' : 'bg-sky-50 text-sky-700 border-sky-100';

        this.rosters.unshift({
            id: 'ROT-2026-00' + (this.rosters.length + 1),
            kapal: this.form.kapal,
            kruSignOn: '+ ' + this.form.kruSignOn,
            kruSignOff: '- ' + this.form.kruSignOff,
            pelabuhan: this.form.pelabuhan,
            tanggal: formattedDate,
            status: newStatus,
            badgeClass: newBadge
        });

        this.showModal = false;
        this.toast.message = asDraft 
            ? 'Jadwal rotasi berhasil disimpan sebagai Draf!' 
            : 'Jadwal rotasi berhasil dibuat dan diajukan ke Crewing Manager!';
        this.toast.show = true;
        setTimeout(() => { this.toast.show = false; }, 4500);
    }
}">

    <!-- Toast Notification (Mengambang rapi di kanan atas, auto-hide) -->
    <div x-cloak x-show="toast.show" x-transition.opacity.duration.300ms class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3.5 rounded-xl shadow-2xl border border-sky-400 flex items-center gap-3">
        <div class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-bold text-white">Sukses</p>
            <p class="text-[11px] text-slate-300" x-text="toast.message"></p>
        </div>
        <button @click="toast.show = false" class="text-slate-400 hover:text-white ml-2 text-sm leading-none">&times;</button>
    </div>

    <!-- Quick Overview Metric Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Total Jadwal Roster</span>
            <div class="text-2xl font-bold text-slate-900 mt-0.5" x-text="rosters.length">3</div>
            <span class="text-[11px] text-slate-400">Periode November 2026</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Review Manager</span>
            <div class="text-2xl font-bold text-sky-600 mt-0.5">1</div>
            <span class="text-[11px] text-sky-600 font-medium">Menunggu persetujuan</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Approval Executive</span>
            <div class="text-2xl font-bold text-amber-600 mt-0.5">1</div>
            <span class="text-[11px] text-amber-600 font-medium">Tahap finalisasi</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Perlu Revisi</span>
            <div class="text-2xl font-bold text-rose-600 mt-0.5">1</div>
            <span class="text-[11px] text-rose-500 font-medium">Catatan dokumen kru</span>
        </div>
    </div>

    <!-- Action Row (Di Bawah Header) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-bold text-slate-900">Matriks & Timeline Penugasan</h2>
            <p class="text-xs text-slate-500">Monitoring rotasi kru aktif dan pengajuan draf perubahan jadwal kapal.</p>
        </div>
        <button @click="openModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg shadow-sm transition self-start sm:self-auto cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Buat Jadwal Rotasi</span>
        </button>
    </div>

    <!-- Roster Timeline / Matrix Card -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-slate-100 gap-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Jadwal Crew Change (Bulan November 2026)</h3>
                <p class="text-xs text-slate-500">Estimasi pergantian perwira dan anak buah kapal (ABK)</p>
            </div>
            <div class="flex items-center gap-3 text-xs">
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-[#0B1E36]"></span> Sign-On (Masuk)</div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-amber-400"></span> Sign-Off (Turun)</div>
            </div>
        </div>

        <div class="overflow-x-auto mt-4">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="text-[10px] uppercase font-bold text-slate-400 bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-4">KAPAL</th>
                        <th class="py-3 px-4">KRU SIGN-ON</th>
                        <th class="py-3 px-4">KRU SIGN-OFF (DIGANTIKAN)</th>
                        <th class="py-3 px-4">PELABUHAN PERGANTIAN</th>
                        <th class="py-3 px-4">TANGGAL EST.</th>
                        <th class="py-3 px-4">STATUS TAHAPAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <template x-for="item in rosters" :key="item.id">
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 font-bold text-slate-900" x-text="item.kapal"></td>
                            <td class="py-3.5 px-4 text-emerald-700 font-bold" x-text="item.kruSignOn"></td>
                            <td class="py-3.5 px-4 text-amber-700 font-semibold" x-text="item.kruSignOff"></td>
                            <td class="py-3.5 px-4 text-slate-600" x-text="item.pelabuhan"></td>
                            <td class="py-3.5 px-4 font-bold text-slate-900" x-text="item.tanggal"></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold border" :class="item.badgeClass" x-text="item.status"></span>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL FORM: BUAT JADWAL ROTASI KRU -->
    <div 
        x-cloak 
        x-show="showModal" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5"
        style="display: none;"
    >
        <!-- Modal Card Container -->
        <div 
            @click.away="closeModal()" 
            class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[90vh] my-auto"
        >
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-[#0B1E36] text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center p-2 border border-white/10">
                        <svg class="w-5 h-5 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-white tracking-tight">Buat Jadwal Rotasi Kru (Crew Change)</h3>
                        <p class="text-[11px] text-sky-200/80">Rencanakan pergantian kru kapal dan ajukan ke Crewing Manager</p>
                    </div>
                </div>
                <button @click="closeModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body (Scrollable Form Fields) -->
            <div class="p-6 overflow-y-auto space-y-5 text-xs text-slate-700">
                
                <!-- Section 1: Kapal & Rincian Pelabuhan Pergantian -->
                <div>
                    <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3 flex items-center gap-1.5 text-sky-800">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                        1. Informasi Armada & Lokasi Pergantian
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 bg-slate-50/80 p-4 rounded-xl border border-slate-200/80">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kapal Tujuan <span class="text-rose-500">*</span></label>
                            <select x-model="form.kapal" class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                                <option value="MV Samudra Raya">MV Samudra Raya (Container)</option>
                                <option value="MV Baruna Jaya">MV Baruna Jaya (Offshore Supply)</option>
                                <option value="MV Laut Sejahtera">MV Laut Sejahtera (Bulk Carrier)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Pelabuhan Pergantian (Port) <span class="text-rose-500">*</span></label>
                            <select x-model="form.pelabuhan" class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                                <option value="Pelabuhan Balikpapan">Pelabuhan Semayang, Balikpapan</option>
                                <option value="Pelabuhan Tanjung Perak">Pelabuhan Tanjung Perak, Surabaya</option>
                                <option value="Pelabuhan Tanjung Priok">Pelabuhan Tanjung Priok, Jakarta</option>
                                <option value="Pelabuhan Batam">Pelabuhan Batu Ampar, Batam</option>
                                <option value="Pelabuhan Belawan">Pelabuhan Belawan, Medan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Tanggal Estimasi Crew Change <span class="text-rose-500">*</span></label>
                            <input type="date" x-model="form.tanggal" class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Rencana Durasi Kontrak <span class="text-rose-500">*</span></label>
                            <select x-model="form.durasi" class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                                <option value="3 Bulan">3 Bulan (Periode Percobaan / Cadet)</option>
                                <option value="6 Bulan" selected>6 Bulan (Standar Perwira / Rating)</option>
                                <option value="9 Bulan">9 Bulan</option>
                                <option value="12 Bulan">12 Bulan (Maksimal)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pertukaran Kru (Sign-Off vs Sign-On) -->
                <div>
                    <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3 flex items-center gap-1.5 text-sky-800">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                        2. Penetapan Pertukaran Kru (Rotasi)
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        
                        <!-- Box Kru Turun (Sign-Off) -->
                        <div class="bg-amber-50/60 p-4 rounded-xl border border-amber-200/80">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-bold text-amber-900 uppercase tracking-wider">Kru Sign-Off (Turun)</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800">Digantikan</span>
                            </div>
                            <label class="block font-medium text-slate-600 mb-1">Pilih Kru Onboard Aktif:</label>
                            <select x-model="form.kruSignOff" class="w-full text-xs p-2.5 bg-white border border-amber-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 mb-2">
                                <option value="Hendra Wijaya (2nd Eng)">Hendra Wijaya &bull; 2nd Engineer (Kontrak Habis 21 Nov)</option>
                                <option value="Joko Susilo (Able Seaman)">Joko Susilo &bull; Able Seaman (Kontrak Habis 23 Nov)</option>
                                <option value="Ardiansyah (Deck Cadet)">Ardiansyah &bull; Deck Cadet (Selesai Praktik 15 Nov)</option>
                                <option value="Rudy Hartono (Chief Cook)">Rudy Hartono &bull; Chief Cook (Kontrak Habis 30 Nov)</option>
                            </select>
                            <p class="text-[10px] text-amber-700">Kru akan turun di pelabuhan pergantian setelah serah terima tugas (handover).</p>
                        </div>

                        <!-- Box Kru Naik (Sign-On) -->
                        <div class="bg-emerald-50/60 p-4 rounded-xl border border-emerald-200/80">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-bold text-emerald-900 uppercase tracking-wider">Kru Sign-On (Masuk)</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Pengganti</span>
                            </div>
                            <label class="block font-medium text-slate-600 mb-1">Pilih Kru Standby Siap:</label>
                            <select x-model="form.kruSignOn" class="w-full text-xs p-2.5 bg-white border border-emerald-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 mb-2">
                                <option value="Rizky Maulana (2nd Eng)">Rizky Maulana &bull; 2nd Engineer (Siap • Standby)</option>
                                <option value="Budi Santoso (Able Seaman)">Budi Santoso &bull; Able Seaman (Siap • Standby)</option>
                                <option value="Dimas Pratama (Deck Cadet)">Dimas Pratama &bull; Deck Cadet (Siap • Standby)</option>
                                <option value="Fajar Nugraha (Electrician)">Fajar Nugraha &bull; Electrician (Siap • Standby)</option>
                                <option value="Ahmad Fauzan (Chief Officer)">Ahmad Fauzan &bull; Chief Officer (Siap • Standby)</option>
                            </select>
                            <p class="text-[10px] text-emerald-700">Kualifikasi jabatan telah divalidasi sesuai kebutuhan minimum safe manning.</p>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="block font-semibold text-slate-700 mb-1">Alasan Pergantian Kru</label>
                        <select x-model="form.alasan" class="w-full text-xs p-2.5 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                            <option value="Selesai Masa Kontrak Normal">Selesai Masa Kontrak Normal (Standard Rotation)</option>
                            <option value="Rotasi Terjadwal Reguler">Rotasi Terjadwal Reguler</option>
                            <option value="Cuti Darurat / Alasan Medis">Cuti Darurat / Alasan Medis</option>
                            <option value="Promosi / Penyesuaian Jabatan">Promosi / Penyesuaian Jabatan</option>
                        </select>
                    </div>
                </div>

                <!-- Section 3: Verifikasi Dokumen Kru Pengganti (Live Compliance Preview) -->
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="font-bold text-slate-800 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Verifikasi Kepatuhan Dokumen (STCW & MLC 2006)
                        </span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">100% Memenuhi Syarat</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px]">
                        <div class="bg-white p-2.5 rounded-lg border border-slate-200/80 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <div>
                                <span class="font-bold text-slate-800 block">Sertifikat COC/COP</span>
                                <span class="text-slate-400">Valid s.d. 18 Ags 2028</span>
                            </div>
                        </div>
                        <div class="bg-white p-2.5 rounded-lg border border-slate-200/80 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <div>
                                <span class="font-bold text-slate-800 block">MCU Fit to Work</span>
                                <span class="text-slate-400">Valid s.d. 14 Jan 2027</span>
                            </div>
                        </div>
                        <div class="bg-white p-2.5 rounded-lg border border-slate-200/80 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <div>
                                <span class="font-bold text-slate-800 block">Buku Pelaut & Paspor</span>
                                <span class="text-slate-400">Aktif & Berlaku</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Catatan Operasional & Logistik -->
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Operasional & Instruksi Logistik:</label>
                    <textarea 
                        x-model="form.catatan" 
                        rows="3" 
                        placeholder="Contoh: Tiket penerbangan rute CGK-SUB telah dibooking. Kru wajib transit 1 malam di Balikpapan sebelum onboard."
                        class="w-full text-xs p-3 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                    ></textarea>
                </div>
            </div>

            <!-- Modal Footer Buttons -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shrink-0">
                <span class="text-[11px] text-slate-500 font-medium">
                    Tahapan setelah dikirim: <strong class="text-slate-700">Review oleh Crewing Manager</strong>
                </span>
                <div class="flex items-center gap-2 self-end sm:self-auto">
                    <button 
                        type="button" 
                        @click="closeModal()" 
                        class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200/70 rounded-lg transition"
                    >
                        Batal
                    </button>
                    <button 
                        type="button" 
                        @click="submitSchedule(true)" 
                        class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg transition shadow-2xs"
                    >
                        Simpan Draf
                    </button>
                    <button 
                        type="button" 
                        @click="submitSchedule(false)" 
                        class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-lg transition shadow-sm"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        <span>Ajukan ke Manager</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
