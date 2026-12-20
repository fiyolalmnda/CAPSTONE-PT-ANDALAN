@extends('layouts.dashboard')

@section('title', 'Review Plotting Roster | PT Andalan')
@section('page-title', 'Review Plotting Roster')
@section('page-subtitle', 'Verifikasi draf pengajuan penugasan dan pergantian kru dari Staff Crewing')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
            searchQuery: '',
            filterKapal: 'semua',
            filterStatus: 'semua',
            showDetailModal: false,
            showApproveModal: false,
            showRejectModal: false,
            selectedPlot: null,
            approveNotes: '',
            rejectNotes: '',
            toast: { show: false, message: '' },

            notify(msg) {
                this.toast.message = msg;
                this.toast.show = true;
                setTimeout(() => this.toast.show = false, 3500);
            },

            plottings: {{ \Illuminate\Support\Js::from($initialPlottings) }},

            get totalCount() { return this.plottings.length; },
            get waitingCount() { return this.plottings.filter(p => p.status === 'Menunggu Review').length; },
            get revisionCount() { return this.plottings.filter(p => p.status === 'Perlu Revisi').length; },
            get approvedCount() { return this.plottings.filter(p => p.status === 'Disetujui').length; },

            get filteredPlottings() {
                return this.plottings.filter(p => {
                    const q = this.searchQuery.toLowerCase();
                    const matchSearch = q === '' ||
                        p.kapal.toLowerCase().includes(q) ||
                        p.pelabuhan.toLowerCase().includes(q) ||
                        p.pengusul.toLowerCase().includes(q) ||
                        p.crews.some(c => c.kruNaik.toLowerCase().includes(q) || c.kruTurun.toLowerCase().includes(q) || c.posisi.toLowerCase().includes(q));
                    const matchKapal = this.filterKapal === 'semua' || p.kapal === this.filterKapal;
                    const matchStatus = this.filterStatus === 'semua' || p.status === this.filterStatus;
                    return matchSearch && matchKapal && matchStatus;
                });
            },

            resetFilter() {
                this.searchQuery = '';
                this.filterKapal = 'semua';
                this.filterStatus = 'semua';
                this.notify('Filter pencarian berhasil direset.');
            },

            openDetail(plot) {
                this.selectedPlot = plot;
                this.showDetailModal = true;
            },

            openApprove(plot) {
                this.selectedPlot = plot;
                this.approveNotes = '';
                this.showApproveModal = true;
            },

            openReject(plot) {
                this.selectedPlot = plot;
                this.rejectNotes = '';
                this.showRejectModal = true;
            },

            async confirmApprove() {
                if (!this.selectedPlot) return;
                const csrf = document.querySelector('meta[name=csrf-token]')?.content || '';
                try {
                    const res = await fetch('/crewing-manager/review-plotting/' + encodeURIComponent(this.selectedPlot.id) + '/approve', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({ catatan: this.approveNotes.trim() })
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        alert(data.message || 'Gagal menyetujui pengajuan plotting.');
                        return;
                    }
                    const idx = this.plottings.findIndex(p => p.id === this.selectedPlot.id);
                    if (idx !== -1 && data.plot) {
                        this.plottings[idx] = data.plot;
                        this.selectedPlot = data.plot;
                    } else {
                        this.selectedPlot.status = 'Disetujui';
                        this.selectedPlot.catatanManager = this.approveNotes.trim() || '-';
                    }
                    this.showApproveModal = false;
                    this.notify(data.message || ('Draf ' + this.selectedPlot.id + ' disetujui dan diteruskan ke Crewing Executive.'));
                } catch (e) {
                    alert('Terjadi kesalahan koneksi saat menyimpan persetujuan.');
                }
            },

            async confirmReject() {
                if (!this.rejectNotes.trim()) {
                    alert('Catatan revisi wajib diisi agar Staff Crewing mengetahui bagian yang harus diperbaiki.');
                    return;
                }
                if (!this.selectedPlot) return;
                const csrf = document.querySelector('meta[name=csrf-token]')?.content || '';
                try {
                    const res = await fetch('/crewing-manager/review-plotting/' + encodeURIComponent(this.selectedPlot.id) + '/revise', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({ catatan: this.rejectNotes.trim() })
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        alert(data.message || 'Gagal mengirim permintaan revisi.');
                        return;
                    }
                    const idx = this.plottings.findIndex(p => p.id === this.selectedPlot.id);
                    if (idx !== -1 && data.plot) {
                        this.plottings[idx] = data.plot;
                        this.selectedPlot = data.plot;
                    } else {
                        this.selectedPlot.status = 'Perlu Revisi';
                        this.selectedPlot.catatanManager = this.rejectNotes.trim();
                    }
                    this.showRejectModal = false;
                    this.notify(data.message || ('Permintaan revisi untuk ' + this.selectedPlot.id + ' dikirim ke Staff Crewing.'));
                } catch (e) {
                    alert('Terjadi kesalahan koneksi saat mengirim permintaan revisi.');
                }
            }
        }">

        <!-- Toast Notification -->
        <div x-cloak x-show="toast.show" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toast.message"></span>
        </div>

        <!-- 4 Summary KPI Cards (Konsisten dengan Roster; Total Seluruh Review di kiri Menunggu Review) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Total Seluruh Review</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5" x-text="totalCount">4</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Seluruh antrean &amp; draf aktif</span>
            </div>

            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">Menunggu Review Manager</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5" x-text="waitingCount">3</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1">Diajukan oleh Staff Crewing</span>
            </div>

            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-rose-700 font-bold uppercase tracking-wider block">Draf Butuh Revisi</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-rose-600 mt-1.5" x-text="revisionCount">1</div>
                <span class="text-[11px] text-rose-500 font-medium block mt-1">Sedang ditindaklanjuti Staff</span>
            </div>

            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Disetujui Bulan Ini</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5" x-text="approvedCount">32</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Diteruskan ke Crewing Executive</span>
            </div>
        </div>

        <!-- Standalone Card: Daftar Review Plotting -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div
                class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Daftar Antrean Review Plotting</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tinjau daftar kru yang diajukan (onboard maupun pergantian)
                        sebelum diteruskan ke Crewing Executive.</p>
                </div>
            </div>

            <!-- Toolbar Pencarian & Filter Terpadu (Konsisten dengan Roster & Plotting Executive) -->
            <div
                class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" dusk="review-search" x-model="searchQuery" placeholder="Cari kapal, pelabuhan, atau nama kru..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Kapal:</span>
                        <select x-model="filterKapal"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Kapal</option>
                            @foreach ($kapalNames as $kn)
                                <option value="{{ $kn }}">{{ $kn }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Status:</span>
                        <select x-model="filterStatus"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Status</option>
                            <option value="Menunggu Review">Menunggu Review</option>
                            <option value="Perlu Revisi">Perlu Revisi</option>
                            <option value="Disetujui">Disetujui</option>
                        </select>
                    </div>

                    <button @click="resetFilter()"
                        class="px-3.5 py-2 text-xs text-rose-600 hover:text-rose-700 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 rounded-xl font-bold shadow-sm transition cursor-pointer">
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
                                    <th class="py-3 px-4 w-10 text-center">NO</th>
                                    <th class="py-3 px-4">KAPAL &amp; PELABUHAN</th>
                                    <th class="py-3 px-4 min-w-[260px]">NAMA KRU &amp; JABATAN</th>
                                    <th class="py-3 px-4">STATUS</th>
                                    <th class="py-3 px-5 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                                <template x-for="(plot, idx) in filteredPlottings" :key="plot.id">
                                    <tr class="hover:bg-slate-50/80 transition align-top">
                                        <td class="py-3.5 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="plot.kapal"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5" x-text="plot.pelabuhan"></div>
                                            <div class="text-[10px] text-slate-400 mt-0.5 font-mono" x-text="plot.id + ' • ' + plot.jenis"></div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="space-y-1.5">
                                                <template x-for="(c, cIdx) in (plot.crews || []).slice(0, 4)" :key="cIdx">
                                                    <div class="flex flex-wrap items-center gap-1.5 text-[11px] leading-snug">
                                                        <span class="font-bold text-slate-900"
                                                            x-text="c.kruTurun && c.kruTurun !== '-' ? (c.kruTurun + ' → ' + c.kruNaik) : c.kruNaik"></span>
                                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200 text-[10px] font-semibold"
                                                            x-text="c.posisi"></span>
                                                    </div>
                                                </template>
                                                <div x-show="(plot.crews || []).length > 4"
                                                    class="text-[10px] font-bold text-sky-700 pt-0.5"
                                                    x-text="'+ ' + ((plot.crews || []).length - 4) + ' kru lainnya (lihat Detail)'"></div>
                                                <div x-show="(plot.crews || []).length === 0"
                                                    class="text-[11px] text-slate-400 italic">Belum ada kru</div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="font-semibold text-slate-700" x-text="plot.status"></span>
                                        </td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button @click="openDetail(plot)"
                                                    class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold text-[11px] transition cursor-pointer">
                                                    Detail
                                                </button>
                                                <button x-show="plot.status === 'Menunggu Review'" @click="openReject(plot)"
                                                    class="px-2.5 py-1 rounded-lg border border-rose-200 text-rose-700 bg-rose-50 hover:bg-rose-100 font-semibold text-[11px] transition cursor-pointer">
                                                    Minta Revisi
                                                </button>
                                                <button dusk="btn-setujui-plotting" x-show="plot.status === 'Menunggu Review'"
                                                    @click="openApprove(plot)"
                                                    class="px-2.5 py-1 rounded-lg bg-[#0B1E36] hover:bg-[#162f52] text-white font-semibold text-[11px] shadow-sm transition cursor-pointer">
                                                    Setujui
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredPlottings.length === 0">
                                    <td colspan="5" class="py-8 text-center text-slate-400 font-medium">Tidak ada pengajuan
                                        plotting yang sesuai filter.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail Daftar Semua Kru Yang Diajukan -->
        <template x-teleport="body">
            <div x-cloak x-show="showDetailModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto"
                    @click.outside="showDetailModal = false">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-slate-900"
                                x-text="'Detail Pengajuan Kru: ' + (selectedPlot ? selectedPlot.kapal : '')"></h4>
                            <p class="text-xs text-slate-500 mt-0.5"
                                x-text="selectedPlot ? (selectedPlot.pelabuhan + ' • ' + selectedPlot.tanggal + ' • ' + selectedPlot.jenis) : ''">
                            </p>
                        </div>
                        <button @click="showDetailModal = false"
                            class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <div class="p-6 space-y-4 text-xs text-slate-700 max-h-[70vh] overflow-y-auto" x-if="selectedPlot">
                        <!-- Informasi Pengusul & Jadwal Pengajuan (Dipindah ke Detail) -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                            <div>
                                <span class="text-[10px] text-slate-400 font-semibold block">Tanggal Rencana:</span>
                                <strong class="text-slate-900" x-text="selectedPlot.tanggal"></strong>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-semibold block">Tanggal Pengajuan:</span>
                                <strong class="text-slate-900" x-text="selectedPlot.tanggalPengajuan || '-'"></strong>
                            </div>
                            <div class="col-span-2">
                                <span class="text-[10px] text-slate-400 font-semibold block">Pengusul:</span>
                                <strong class="text-slate-900" x-text="selectedPlot.pengusul"></strong>
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <h5 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Daftar Nama Kru Diajukan
                            </h5>
                            <template x-for="(c, idx) in selectedPlot.crews" :key="idx">
                                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-[#0B1E36]"
                                            x-text="'No. ' + (idx + 1) + ' — ' + c.posisi"></span>
                                        <span class="text-[11px] font-semibold text-slate-600" x-text="c.tipe"></span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                                        <div>
                                            <span class="text-slate-400 block text-[10px]">Nama Kru Naik (Onboard):</span>
                                            <strong class="text-slate-900" x-text="c.kruNaik"></strong>
                                        </div>
                                        <div x-show="c.kruTurun && c.kruTurun !== '-'">
                                            <span class="text-slate-400 block text-[10px]">Kru Digantikan (Offboard):</span>
                                            <strong class="text-slate-800" x-text="c.kruTurun"></strong>
                                        </div>
                                    </div>
                                    <div class="text-[11px] text-slate-600 pt-1 border-t border-slate-200/70">
                                        <span class="font-semibold text-slate-700">Keterangan:</span> <span
                                            x-text="c.alasan"></span>
                                        &bull; <span class="font-semibold text-slate-700">Dokumen:</span> <span
                                            x-text="c.dokumen"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                            <span class="font-bold text-slate-800 block text-[11px]">Catatan Staff Crewing:</span>
                            <p class="text-[11px] text-slate-600 mt-0.5" x-text="selectedPlot.catatanStaff"></p>
                        </div>

                        <div x-show="selectedPlot.catatanManager"
                            class="p-3.5 bg-rose-50/70 rounded-xl border border-rose-200">
                            <span class="font-bold text-rose-900 block text-[11px]">Catatan Manager:</span>
                            <p class="text-[11px] text-rose-800 mt-0.5" x-text="selectedPlot.catatanManager"></p>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-white border-t border-slate-100 flex items-center justify-end gap-2">
                        <button @click="showDetailModal = false"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </template>

        <!-- Modal Setujui (Catatan Opsional) -->
        <template x-teleport="body">
            <div x-cloak x-show="showApproveModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4"
                    @click.outside="showApproveModal = false">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 class="text-base font-bold text-slate-900">Konfirmasi Persetujuan Plotting</h3>
                        <button @click="showApproveModal = false"
                            class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                    </div>
                    <div class="text-xs text-slate-600 space-y-2">
                        <p>Draf <strong class="text-slate-900" x-text="selectedPlot ? selectedPlot.kapal : ''"></strong>
                            akan disetujui dan diteruskan ke <strong>Crewing Executive</strong>.</p>
                        <div class="pt-1">
                            <label class="block font-bold text-slate-700 mb-1">Catatan Persetujuan (Opsional):</label>
                            <textarea dusk="approve-notes" x-model="approveNotes" rows="3"
                                placeholder="Tambahkan catatan jika diperlukan (boleh dikosongkan)..."
                                class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button @click="showApproveModal = false"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                        <button dusk="btn-confirm-approve" @click="confirmApprove()"
                            class="px-4 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl shadow-sm">Setujui
                            &amp; Teruskan</button>
                    </div>
                </div>
            </div>
        </template>

        <!-- Modal Minta Revisi (Catatan Wajib) -->
        <template x-teleport="body">
            <div x-cloak x-show="showRejectModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4"
                    @click.outside="showRejectModal = false">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 class="text-base font-bold text-rose-700">Minta Revisi Plotting</h3>
                        <button @click="showRejectModal = false"
                            class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                    </div>
                    <div class="text-xs text-slate-600 space-y-2">
                        <p>Kembalikan draf <strong class="text-slate-900"
                                x-text="selectedPlot ? selectedPlot.kapal : ''"></strong> ke Staff Crewing untuk perbaikan.
                        </p>
                        <div class="pt-1">
                            <label class="block font-bold text-slate-700 mb-1">Catatan Revisi <span
                                    class="text-rose-500">*</span> (Wajib diisi):</label>
                            <textarea x-model="rejectNotes" rows="3"
                                placeholder="Tuliskan alasan dan instruksi revisi secara jelas..."
                                class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button @click="showRejectModal = false"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                        <button @click="confirmReject()"
                            class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-sm">Kirim
                            Permintaan Revisi</button>
                    </div>
                </div>
            </div>
        </template>
    </main>
@endsection