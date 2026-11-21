@extends('layouts.crewing')

@section('title', 'Dokumen Kru - Staff Crewing | PT Andalan')

@section('main-content')
<!-- Top App Bar -->
<header class="bg-white border-b border-slate-100 px-6 sm:px-8 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 sticky top-0 z-20">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
            Dokumen & Sertifikasi Kru
        </h1>
        <p class="text-xs text-slate-500 font-medium">
            Monitoring masa berlaku dokumen sertifikasi pelaut (MCU, Buku Pelaut, BST, Paspor).
        </p>
    </div>

    <div class="flex items-center gap-3">
        <button onclick="alert('Buka Form Verifikasi Dokumen')" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg shadow-sm transition">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
            </svg>
            <span>Verifikasi Dokumen Baru</span>
        </button>
    </div>
</header>

<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Document Status Banner Alerts -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-rose-50 border border-rose-100 p-4 rounded-xl flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-rose-500 text-white flex items-center justify-center font-bold">
                2
            </div>
            <div>
                <h4 class="text-xs font-bold text-rose-900">Kedaluwarsa (Expired)</h4>
                <p class="text-[11px] text-rose-700">Wajib perbarui sebelum penugasan</p>
            </div>
        </div>

        <div class="bg-amber-50 border border-amber-100 p-4 rounded-xl flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-amber-500 text-white flex items-center justify-center font-bold">
                18
            </div>
            <div>
                <h4 class="text-xs font-bold text-amber-900">Akan Berakhir &le;30 Hari</h4>
                <p class="text-[11px] text-amber-700">Perlu tindak lanjut peringatan</p>
            </div>
        </div>

        <div class="bg-emerald-50 border border-emerald-100 p-4 rounded-xl flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-emerald-500 text-white flex items-center justify-center font-bold">
                228
            </div>
            <div>
                <h4 class="text-xs font-bold text-emerald-900">Dokumen Valid & Lengkap</h4>
                <p class="text-[11px] text-emerald-700">91.9% tingkat kepatuhan regulasi</p>
            </div>
        </div>
    </div>

    <!-- Document Table Card -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
            <div class="text-sm font-bold text-slate-800">
                Daftar Dokumen Kru
            </div>
            <div class="flex items-center gap-2">
                <select class="text-xs font-semibold bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 text-slate-700">
                    <option>Semua Jenis Dokumen</option>
                    <option>Medical Check Up (MCU)</option>
                    <option>Buku Pelaut (Seaman Book)</option>
                    <option>Basic Safety Training (BST)</option>
                    <option>Paspor</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                        <th class="py-3 px-6">NAMA KRU</th>
                        <th class="py-3 px-4">JENIS DOKUMEN</th>
                        <th class="py-3 px-4">NOMOR SERTIFIKAT</th>
                        <th class="py-3 px-4">TANGGAL BERAKHIR</th>
                        <th class="py-3 px-4">STATUS KELAYAKAN</th>
                        <th class="py-3 px-6 text-right">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr class="bg-rose-50/40 hover:bg-rose-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900">Dimas Pratama (Deck Cadet)</td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">Medical Check Up (MCU)</td>
                        <td class="py-3.5 px-4 text-slate-500">MCU-2025-8812</td>
                        <td class="py-3.5 px-4 font-bold text-rose-600">1 Nov 2026 (Lewat 2 hari)</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700">
                                Kedaluwarsa
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right font-bold text-sky-600">
                            <button onclick="alert('Permintaan perpanjangan MCU dikirim!')" class="hover:underline">Minta Pembaruan</button>
                        </td>
                    </tr>

                    <tr class="bg-amber-50/30 hover:bg-amber-50/60 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900">Fajar Nugraha (Electrician)</td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">Buku Pelaut (Seaman Book)</td>
                        <td class="py-3.5 px-4 text-slate-500">SB-IDN-449102</td>
                        <td class="py-3.5 px-4 font-bold text-amber-600">15 Nov 2026 (12 hari lagi)</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">
                                Segera Berakhir
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right font-bold text-sky-600">
                            <button onclick="alert('Menghubungi Fajar Nugraha...')" class="hover:underline">Hubungi Kru</button>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900">Ahmad Fauzan (Chief Officer)</td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">Basic Safety Training (BST)</td>
                        <td class="py-3.5 px-4 text-slate-500">BST-STCW-9921</td>
                        <td class="py-3.5 px-4 text-slate-600">14 Ags 2028</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                Valid Aktif
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right font-bold text-slate-400">
                            <button onclick="alert('Dokumen tersimpan valid')" class="hover:text-slate-600">Lihat File</button>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900">Rizky Maulana (2nd Engineer)</td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">Paspor RI</td>
                        <td class="py-3.5 px-4 text-slate-500">X1289410</td>
                        <td class="py-3.5 px-4 text-slate-600">22 Mei 2029</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                Valid Aktif
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right font-bold text-slate-400">
                            <button onclick="alert('Dokumen tersimpan valid')" class="hover:text-slate-600">Lihat File</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection

