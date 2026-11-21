@extends('layouts.dashboard')

@section('title', 'Dashboard Crewing Manager | PT Andalan')
@section('page-title', 'Dashboard Crewing Manager')
@section('page-subtitle', 'Kesiapan kru, validitas dokumen dan antrean review â€¢ 3 Nov 2026, 11:15 WIB')


@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Action Row (Di Bawah Header) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-bold text-slate-900">Ringkasan Operasional & Validasi</h2>
            <p class="text-xs text-slate-500">Monitoring status kesiapan pelaut dan antrean verifikasi draf plotting.</p>
        </div>
        <a href="{{ route('crewing-manager.review-plotting') }}" class="inline-flex items-center px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg shadow-sm transition self-start sm:self-auto">
            Buka antrean review
        </a>
    </div>

    <!-- 4 Top KPI Cards (Exact Mockup Match) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <!-- KPI 1: Kru siap penugasan -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md transition">
            <div class="flex items-center gap-3.5 mb-3">
                <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-4-4m4 4l4-4m-4-12a3 3 0 100-6 3 3 0 000 6zM4 14h16" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-slate-500">Kru siap penugasan</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-slate-900 tracking-tight">232 / 248</span>
            </div>
            <p class="text-[11px] font-medium text-slate-400 mt-2">
                198 onboard &bull; 34 standby siap
            </p>
        </div>

        <!-- KPI 2: Menunggu review -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md transition">
            <div class="flex items-center gap-3.5 mb-3">
                <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-4-4m4 4l4-4m-4-12a3 3 0 100-6 3 3 0 000 6zM4 14h16" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-slate-500">Menunggu review</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-slate-900 tracking-tight">3</span>
            </div>
            <p class="text-[11px] font-medium text-slate-400 mt-2">
                3 draf dari Staff Crewing
            </p>
        </div>

        <!-- KPI 3: Dokumen valid > 30 hari -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md transition">
            <div class="flex items-center gap-3.5 mb-3">
                <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-4-4m4 4l4-4m-4-12a3 3 0 100-6 3 3 0 000 6zM4 14h16" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-slate-500">Dokumen valid &gt; 30 hari</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-slate-900 tracking-tight">1.212</span>
            </div>
            <p class="text-[11px] font-medium text-slate-400 mt-2">
                Dari 1.240 dokumen &bull; 97,7%
            </p>
        </div>

        <!-- KPI 4: Perlu revisi -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md transition">
            <div class="flex items-center gap-3.5 mb-3">
                <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-slate-500">Perlu revisi</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-slate-900 tracking-tight">3</span>
            </div>
            <p class="text-[11px] font-medium text-slate-400 mt-2">
                Menunggu perbaikan Staff
            </p>
        </div>
    </div>

    <!-- Row 2: Tren Crew Change & Pemeriksaan Prioritas (2 Columns) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left: Tren Crew Change -->
        <div class="bg-white rounded-xl p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-0.5">
                    Tren Crew Change
                </h2>
                <p class="text-xs text-slate-500 mb-6">
                    Agustus&mdash;Oktober aktual &bull; November terjadwal
                </p>

                <!-- Horizontal Bars -->
                <div class="space-y-4">
                    <!-- Agustus -->
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-medium text-slate-700">Agustus</span>
                            <span class="font-bold text-slate-900">12 rotasi</span>
                        </div>
                        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden flex">
                            <!-- Dark navy bar from mockup -->
                            <div class="bg-[#0B1E36] h-full rounded-lg transition-all duration-500" style="width: 60%"></div>
                        </div>
                    </div>

                    <!-- September -->
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-medium text-slate-700">September</span>
                            <span class="font-bold text-slate-900">15 rotasi</span>
                        </div>
                        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden flex">
                            <!-- Soft blue bar from mockup -->
                            <div class="bg-[#D9EAF8] h-full rounded-lg transition-all duration-500" style="width: 75%"></div>
                        </div>
                    </div>

                    <!-- Oktober -->
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-medium text-slate-700">Oktober</span>
                            <span class="font-bold text-slate-900">16 rotasi</span>
                        </div>
                        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden flex">
                            <div class="bg-[#D9EAF8] h-full rounded-lg transition-all duration-500" style="width: 80%"></div>
                        </div>
                    </div>

                    <!-- November -->
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-medium text-slate-700">November</span>
                            <span class="font-bold text-slate-900">18 rotasi</span>
                        </div>
                        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden flex">
                            <div class="bg-[#D9EAF8] h-full rounded-lg transition-all duration-500" style="width: 90%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-[11px] text-slate-400 mt-6 pt-3 border-t border-slate-100">
                Skala 0 - 20 rotasi &bull; Sumber: penugasan resmi
            </p>
        </div>

        <!-- Right: Pemeriksaan Prioritas -->
        <div class="bg-white rounded-xl p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-4">
                    Pemeriksaan prioritas
                </h2>

                <!-- Alert Box -->
                <div class="bg-[#EFF7FC] border border-[#D3E8F6] rounded-xl p-3.5 mb-5 flex items-start gap-3">
                    <svg class="w-5 h-5 text-sky-600 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">
                            10 dokumen telah kedaluwarsa
                        </h4>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Blokir pengajuan jika dokumen tidak mencakup seluruh periode penugasan.
                        </p>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-slate-400 font-semibold border-b border-slate-100 pb-2">
                                <th class="pb-2.5 font-bold uppercase tracking-wider text-[10px]">Kru</th>
                                <th class="pb-2.5 font-bold uppercase tracking-wider text-[10px]">Temuan</th>
                                <th class="pb-2.5 font-bold uppercase tracking-wider text-[10px] text-right">Tindakan lanjut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3 font-bold text-slate-900 whitespace-nowrap">
                                    Dimas Pratama
                                </td>
                                <td class="py-3 text-slate-600">
                                    MCU berakhir 1 Nov 2026
                                </td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    <button onclick="alert('Permintaan pengganti dikirim ke Staff Crewing')" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                        Minta pengganti
                                    </button>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3 font-bold text-slate-900 whitespace-nowrap">
                                    Fajar Nugraha
                                </td>
                                <td class="py-3 text-slate-600">
                                    Buku pelaut s.d. 15 Nov
                                </td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('crewing-manager.validasi-dokumen') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                        Verifikasi pembaruan
                                    </a>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3 font-bold text-slate-900 whitespace-nowrap">
                                    Ahmad Fauzan
                                </td>
                                <td class="py-3 text-slate-600">
                                    MCU baru s.d. 3 Nov 2027
                                </td>
                                <td class="py-3 text-right whitespace-nowrap text-slate-400 text-[11px]">
                                    Selesai &bull; 10.00 WIB
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Antrean review Manager Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="p-6 pb-4">
            <h2 class="text-base font-bold text-slate-900 tracking-tight">
                Antrean review Manager
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Tiga pengajuan aktif, urut waktu masuk
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-y border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                        <th class="py-3 px-6">ID DRAF</th>
                        <th class="py-3 px-4">KAPAL / KRU</th>
                        <th class="py-3 px-4">SIGN-ON</th>
                        <th class="py-3 px-4">DIAJUKAN OLEH</th>
                        <th class="py-3 px-4">WAKTU MASUK</th>
                        <th class="py-3 px-6 text-right">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <!-- Row 1: Highlighted Light Cyan Background as in Mockup -->
                    <tr class="bg-[#F0F8FD] hover:bg-[#E6F3FB] transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900 whitespace-nowrap">
                            DRF-2026-091
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Samudra Raya</span>
                            <span class="block text-slate-500">Rizky Maulana</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap font-medium">
                            21 Nov 2026
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            Andi Saputra
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                            3 Nov &bull; 10.10 WIB
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap font-bold text-sky-600 hover:text-sky-700">
                            <a href="{{ route('crewing-manager.review-plotting') }}">Review draf</a>
                        </td>
                    </tr>

                    <!-- Row 2 -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900 whitespace-nowrap">
                            DRF-2026-085
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Baruna Jaya</span>
                            <span class="block text-slate-500">Agus Setiawan</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap font-medium">
                            25 Nov 2026
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            Andi Saputra
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                            3 Nov &bull; 10.25 WIB
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap font-bold text-sky-600 hover:text-sky-700">
                            <a href="{{ route('crewing-manager.review-plotting') }}">Review draf</a>
                        </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900 whitespace-nowrap">
                            DRF-2026-083
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Laut Sejahtera</span>
                            <span class="block text-slate-500">Hasan Basri</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap font-medium">
                            26 Nov 2026
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            Andi Saputra
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                            3 Nov &bull; 10.40 WIB
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap font-bold text-sky-600 hover:text-sky-700">
                            <a href="{{ route('crewing-manager.review-plotting') }}">Review draf</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bottom Footer Status -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-xs text-slate-400 gap-2 pt-2">
        <span>PT Andalan &bull; Data operasional per 3 Nov 2026</span>
        <span>Akses sesuai peran &bull; Jejak aktivitas tersimpan</span>
    </div>
</main>
@endsection
