@extends('layouts.dashboard')

@section('title', 'Dashboard Kru Kapal | PT Andalan')
@section('page-title', 'Dashboard Kru Kapal')
@section('page-subtitle', 'Ringkasan informasi penugasan, kelengkapan dokumen, dan status pelayaran Anda.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full">
        <!-- Greeting Header -->
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Halo, Ahmad Fauzan 👋</h2>
            <p class="text-xs text-slate-500 mt-0.5">Berikut informasi penugasan, dokumen, dan status Anda.</p>
        </div>

        <!-- Top Status Banner Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 p-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                <!-- Left: Ship Icon & Status -->
                <div class="md:col-span-5 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-[#0B1E36] text-cyan-400 flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4M3 19c2 0 3-1 4.5-1s2.5 1 4.5 1 3-1 4.5-1 2.5 1 4.5 1" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-slate-500 block">Status Saat Ini</span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 mt-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Onboard
                        </span>
                        <p class="text-xs text-slate-600 mt-1.5">Anda sedang bertugas di kapal.</p>
                    </div>
                </div>

                <!-- Right: Kapal, Posisi, Periode Penugasan -->
                <div class="md:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 md:pt-0 border-t md:border-t-0 md:border-l border-slate-200 md:pl-6">
                    <div>
                        <span class="text-[11px] text-slate-500 font-medium block">Kapal</span>
                        <strong class="text-sm font-bold text-slate-900 mt-0.5 block">MV Baruna Jaya</strong>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-500 font-medium block">Posisi</span>
                        <strong class="text-sm font-bold text-slate-900 mt-0.5 block">Chief Officer</strong>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-500 font-medium block">Periode Penugasan</span>
                        <strong class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5 block">20 Agustus 2026 &ndash; 19 November 2026</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Middle Row: Jadwal & Penugasan + Dokumen Saya -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Card 1: Jadwal & Penugasan -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col">
                <div class="bg-[#0B1E36] px-5 sm:px-6 py-4 flex items-center justify-between border-b border-slate-900">
                    <h3 class="text-xs sm:text-sm font-bold text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        Jadwal &amp; Penugasan
                    </h3>
                    <a href="{{ route('kru-kapal.jadwal') }}"
                        class="px-3 py-1.5 text-[11px] font-semibold bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg transition shrink-0">
                        Lihat Riwayat
                    </a>
                </div>

                <div class="p-5 sm:p-6 space-y-3">
                    <div class="flex items-center justify-between p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200/70">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <div>
                                <div class="text-xs font-bold text-slate-900">Onboard</div>
                                <div class="text-[11px] text-slate-500">Naik kapal</div>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-slate-800">20 Agustus 2026</span>
                    </div>

                    <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full border-2 border-blue-500 bg-white shrink-0"></span>
                            <div>
                                <div class="text-xs font-bold text-slate-900">Rencana Offboard</div>
                                <div class="text-[11px] text-slate-500">Rencana turun kapal</div>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-slate-800">19 November 2026</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Dokumen Saya -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col">
                <div class="bg-[#0B1E36] px-5 sm:px-6 py-4 flex items-center justify-between border-b border-slate-900 gap-3">
                    <div>
                        <h3 class="text-xs sm:text-sm font-bold text-white flex items-center gap-2">
                            <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Dokumen Saya
                        </h3>
                        <p class="text-[11px] text-slate-300 mt-0.5">Pastikan dokumen Anda lengkap dan masih berlaku.</p>
                    </div>
                    <a href="{{ route('kru-kapal.dokumen') }}"
                        class="px-3 py-1.5 text-[11px] font-semibold bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg transition shrink-0">
                        Kelola
                    </a>
                </div>

                <div class="p-5 sm:p-6 divide-y divide-slate-100 text-xs">
                    <a href="{{ route('kru-kapal.dokumen') }}" class="flex items-center justify-between py-3 hover:bg-slate-50 px-2 rounded-lg transition">
                        <span class="font-bold text-slate-800">Sertifikat</span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                    </a>
                    <a href="{{ route('kru-kapal.dokumen') }}" class="flex items-center justify-between py-3 hover:bg-slate-50 px-2 rounded-lg transition">
                        <span class="font-bold text-slate-800">MCU (Kesehatan)</span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                    </a>
                    <a href="{{ route('kru-kapal.dokumen') }}" class="flex items-center justify-between py-3 hover:bg-slate-50 px-2 rounded-lg transition">
                        <span class="font-bold text-slate-800">Buku Pelaut</span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Lengkap</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Row: Informasi Penting -->
        <div class="bg-amber-50/70 rounded-2xl border border-amber-200 shadow-md p-5 sm:p-6 flex items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-amber-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Informasi Penting
                </h3>
                <p class="text-xs text-slate-800 mt-2">
                    Rencana offboard Anda pada <strong>19 November 2026</strong>.
                </p>
                <p class="text-[11px] text-slate-600 mt-0.5">
                    Pastikan diikuti sesuai jadwal yang ditetapkan oleh tim Crewing.
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
            </div>
        </div>
    </main>
@endsection
