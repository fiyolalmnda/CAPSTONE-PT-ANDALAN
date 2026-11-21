@extends('layouts.dashboard')

@section('title', 'Portal Kru Kapal - PT Andalan')
@section('page-title', 'Portal Pelaut / Kru Kapal')
@section('page-subtitle', 'Informasi penugasan aktif, status kapal, dan pemantauan masa berlaku dokumen Anda.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Active Assignment Banner -->
    <div class="bg-gradient-to-r from-[#0B1E36] to-[#0A2540] text-white rounded-2xl p-6 sm:p-8 shadow-md">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Status: Aktif Onboard
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">MV Baruna Jaya</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1">Jabatan: <strong class="text-white">Chief Officer</strong> &bull; Nomor Buku Pelaut: <strong class="text-white">SB-IDN-991204</strong></p>
                <div class="flex items-center gap-6 mt-4 text-xs text-slate-300">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Sign-On:</span>
                        <strong class="text-white">12 Juli 2026</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Estimasi Sign-Off:</span>
                        <strong class="text-white">28 Desember 2026</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Pelabuhan Akhir:</span>
                        <strong class="text-white">Tanjung Priok, JKT</strong>
                    </div>
                </div>
            </div>

            <div class="bg-white/10 p-4 rounded-xl border border-white/10 text-center self-start md:self-center shrink-0">
                <span class="block text-[11px] text-slate-300">Sisa Kontrak:</span>
                <span class="block text-3xl font-black text-cyan-300">55 Hari</span>
                <span class="block text-[10px] text-slate-300 mt-0.5">Rotasi berikutnya terjadwal</span>
            </div>
        </div>
    </div>

    <!-- Quick Status Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1: Kesiapan Dokumen Pribadi -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-2xs">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Status Dokumen Saya</h3>
            <p class="text-xs text-slate-500 mb-4">Pastikan tidak ada dokumen kadaluwarsa saat pelayaran.</p>
            <div class="space-y-2.5 text-xs">
                <div class="flex items-center justify-between p-2 rounded-lg bg-emerald-50 text-emerald-800">
                    <span>Medical Check Up (MCU)</span>
                    <strong class="font-bold">Valid s/d Jan 2027</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-lg bg-emerald-50 text-emerald-800">
                    <span>Basic Safety Training (BST)</span>
                    <strong class="font-bold">Valid s/d Ags 2028</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-lg bg-emerald-50 text-emerald-800">
                    <span>Paspor Republik Indonesia</span>
                    <strong class="font-bold">Valid s/d Mei 2029</strong>
                </div>
            </div>
            <a href="{{ route('kru-kapal.dokumen') }}" class="block text-center mt-4 text-xs font-bold text-sky-600 hover:underline">
                Lihat Semua Sertifikat &rarr;
            </a>
        </div>

        <!-- Card 2: Kontak Support Crewing -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-2xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">Kontak Darurat & Crewing Staff</h3>
                <p class="text-xs text-slate-500 mb-4">Butuh bantuan penugasan atau kebutuhan darurat di kapal?</p>
                <div class="p-3 bg-slate-50 rounded-xl space-y-1 text-xs text-slate-600">
                    <p>Staff Crewing PIC: <strong class="text-slate-900">Andi Saputra</strong></p>
                    <p>Telepon / WhatsApp: <strong class="text-slate-900">+62 812-3456-7890</strong></p>
                    <p>Email: <strong class="text-slate-900">crewing.support@andalan.com</strong></p>
                </div>
            </div>
            <button onclick="alert('Menghubungkan ke WhatsApp Crewing Center...')" class="w-full mt-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition">
                Hubungi Staff Crewing
            </button>
        </div>

        <!-- Card 3: Jadwal Rotasi Rencana -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-2xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 mb-1">Rencana Rotasi (Crew Change)</h3>
                <p class="text-xs text-slate-500 mb-4">Pengganti Anda telah disiapkan oleh kantor.</p>
                <div class="p-3 bg-sky-50 rounded-xl text-xs text-slate-700 space-y-1">
                    <p>Pengganti (Sign-On): <strong class="text-slate-900">Dimas Pratama</strong></p>
                    <p>Status Plotting: <strong class="text-emerald-700">Draf Terverifikasi</strong></p>
                    <p>Pelabuhan Serah Terima: <strong class="text-slate-900">Tanjung Priok, JKT</strong></p>
                </div>
            </div>
            <a href="{{ route('kru-kapal.jadwal') }}" class="block text-center mt-4 text-xs font-bold text-sky-600 hover:underline">
                Lihat Jadwal Lengkap &rarr;
            </a>
        </div>
    </div>
</main>
@endsection

