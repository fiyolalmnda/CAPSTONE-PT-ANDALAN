@extends('layouts.dashboard')

@section('title', 'Dashboard Super Admin | PT Andalan')
@section('page-title', 'Dashboard Administrator Sistem')
@section('page-subtitle', 'Manajemen akun pengguna, konfigurasi 6 role sistem, dan pengawasan log aktivitas.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Admin KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Total Akun Terdaftar</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">142 Akun</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-1">138 Aktif &bull; 4 Nonaktif</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Role Terkonfigurasi</span>
            <div class="text-3xl font-extrabold text-indigo-900 mt-1">6 Role</div>
            <p class="text-[11px] text-slate-400 mt-1">RBAC Hak Akses Penuh</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Status Server & DB</span>
            <div class="text-3xl font-extrabold text-emerald-600 mt-1">Optimal</div>
            <p class="text-[11px] text-slate-400 mt-1">Response time: 42ms</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Log Aktivitas (Hari Ini)</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">128 Event</div>
            <p class="text-[11px] text-slate-400 mt-1">0 percobaan mencurigakan</p>
        </div>
    </div>

    <!-- User & Role Quick Management Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Pengguna Sistem Berdasarkan Role</h3>
                <p class="text-xs text-slate-500">Distribusi 6 role utama pada sistem manajemen kapal PT Andalan.</p>
            </div>
            <a href="{{ route('super-admin.users') }}" class="px-3.5 py-1.5 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg shadow-sm">
                Kelola Semua User &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 font-bold uppercase text-[10px]">
                        <th class="py-3 px-6">NAMA PENGGUNA</th>
                        <th class="py-3 px-4">EMAIL</th>
                        <th class="py-3 px-4">ROLE HAK AKSES</th>
                        <th class="py-3 px-4">TERAKHIR LOGIN</th>
                        <th class="py-3 px-6 text-right">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <tr>
                        <td class="py-3.5 px-6 font-bold text-slate-900">Andi Saputra</td>
                        <td class="py-3.5 px-4 text-slate-600">andi.crewing@andalan.com</td>
                        <td class="py-3.5 px-4"><span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 font-bold text-[11px]">Staff Crewing</span></td>
                        <td class="py-3.5 px-4 text-slate-500">Hari ini, 11:15 WIB</td>
                        <td class="py-3.5 px-6 text-right"><span class="text-emerald-600 font-bold">Aktif</span></td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-6 font-bold text-slate-900">Capt. Hendra Gunawan</td>
                        <td class="py-3.5 px-4 text-slate-600">hendra.manager@andalan.com</td>
                        <td class="py-3.5 px-4"><span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-bold text-[11px]">Crewing Manager</span></td>
                        <td class="py-3.5 px-4 text-slate-500">Hari ini, 09:30 WIB</td>
                        <td class="py-3.5 px-6 text-right"><span class="text-emerald-600 font-bold">Aktif</span></td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-6 font-bold text-slate-900">Ahmad Fauzan</td>
                        <td class="py-3.5 px-4 text-slate-600">ahmad.fauzan@pelaut.andalan.com</td>
                        <td class="py-3.5 px-4"><span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 font-bold text-[11px]">Kru Kapal</span></td>
                        <td class="py-3.5 px-4 text-slate-500">Kemarin, 19:40 WIB</td>
                        <td class="py-3.5 px-6 text-right"><span class="text-emerald-600 font-bold">Aktif</span></td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-6 font-bold text-slate-900">Ir. Budi Hartono</td>
                        <td class="py-3.5 px-4 text-slate-600">budi.executive@andalan.com</td>
                        <td class="py-3.5 px-4"><span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-800 font-bold text-[11px]">Crewing Executive</span></td>
                        <td class="py-3.5 px-4 text-slate-500">Hari ini, 08:10 WIB</td>
                        <td class="py-3.5 px-6 text-right"><span class="text-emerald-600 font-bold">Aktif</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection

