@extends('layouts.crewing')

@section('title', 'Data Kru - Staff Crewing | PT Andalan')

@section('main-content')
<!-- Top App Bar -->
<header class="bg-white border-b border-slate-100 px-6 sm:px-8 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 sticky top-0 z-20">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
            Data Kru Kapal
        </h1>
        <p class="text-xs text-slate-500 font-medium">
            Kelola master data pelaut, kualifikasi jabatan, dan status penugasan aktif.
        </p>
    </div>

    <div class="flex items-center gap-3">
        <button onclick="openAddCrewModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg shadow-sm hover:shadow transition-all duration-200 cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Kru Baru</span>
        </button>
    </div>
</header>

<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Quick Overview Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Total Kru</span>
            <div class="text-2xl font-bold text-slate-900 mt-0.5">248</div>
            <span class="text-[11px] text-slate-400">Terdaftar di sistem</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Onboard Aktif</span>
            <div class="text-2xl font-bold text-emerald-600 mt-0.5">198</div>
            <span class="text-[11px] text-emerald-600 font-medium">79.8% utilisasi</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Standby</span>
            <div class="text-2xl font-bold text-blue-600 mt-0.5">50</div>
            <span class="text-[11px] text-blue-600 font-medium">34 siap rotasi</span>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs text-slate-500 font-medium">Perlu Tindakan</span>
            <div class="text-2xl font-bold text-rose-600 mt-0.5">14</div>
            <span class="text-[11px] text-rose-500 font-medium">Dokumen kedaluwarsa</span>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <!-- Search and Filters Bar -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input 
                    type="text" 
                    id="searchCrewInput" 
                    onkeyup="filterCrewList()" 
                    placeholder="Cari nama, ID kru, atau posisi..." 
                    class="w-full pl-9 pr-4 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                >
            </div>

            <div class="flex items-center gap-2">
                <select id="filterStatus" onchange="filterCrewList()" class="text-xs font-semibold bg-white border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
                    <option value="">Semua Status</option>
                    <option value="Onboard">Onboard</option>
                    <option value="Offboard">Offboard</option>
                </select>

                <select id="filterVessel" onchange="filterCrewList()" class="text-xs font-semibold bg-white border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]">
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
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900">BRL-1024</td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-sky-100 text-sky-700 font-bold text-[11px] flex items-center justify-center">AF</div>
                                <span class="font-bold text-slate-900">Ahmad Fauzan</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">Chief Officer</td>
                        <td class="py-3.5 px-4 text-slate-700 font-semibold vessel-col">MV Baruna Jaya</td>
                        <td class="py-3.5 px-4 status-col">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Onboard
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">
                                Valid
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right font-bold text-sky-600">
                            <button onclick="alert('Membuka profil Ahmad Fauzan...')" class="hover:underline">Detail</button>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900">BRL-1048</td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-cyan-100 text-cyan-700 font-bold text-[11px] flex items-center justify-center">RM</div>
                                <span class="font-bold text-slate-900">Rizky Maulana</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">2nd Engineer</td>
                        <td class="py-3.5 px-4 text-slate-700 font-semibold vessel-col">MV Samudra Raya</td>
                        <td class="py-3.5 px-4 status-col">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Onboard
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">
                                Valid
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right font-bold text-sky-600">
                            <button onclick="alert('Membuka profil Rizky Maulana...')" class="hover:underline">Detail</button>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900">BRL-1092</td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center">DP</div>
                                <span class="font-bold text-slate-900">Dimas Pratama</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">Deck Cadet</td>
                        <td class="py-3.5 px-4 text-slate-400 vessel-col">—</td>
                        <td class="py-3.5 px-4 status-col">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Offboard
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-600 border border-rose-100">
                                MCU Expired
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right font-bold text-sky-600">
                            <button onclick="alert('Membuka profil Dimas Pratama...')" class="hover:underline">Detail</button>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900">BRL-1113</td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-teal-100 text-teal-700 font-bold text-[11px] flex items-center justify-center">BS</div>
                                <span class="font-bold text-slate-900">Budi Santoso</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">Able Seaman</td>
                        <td class="py-3.5 px-4 text-slate-700 font-semibold vessel-col">MV Laut Sejahtera</td>
                        <td class="py-3.5 px-4 status-col">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Onboard
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">
                                Valid
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right font-bold text-sky-600">
                            <button onclick="alert('Membuka profil Budi Santoso...')" class="hover:underline">Detail</button>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900">BRL-1167</td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 font-bold text-[11px] flex items-center justify-center">FN</div>
                                <span class="font-bold text-slate-900">Fajar Nugraha</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">Electrician</td>
                        <td class="py-3.5 px-4 text-slate-400 vessel-col">—</td>
                        <td class="py-3.5 px-4 status-col">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Offboard
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-100">
                                Perlu Review
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right font-bold text-sky-600">
                            <button onclick="alert('Membuka profil Fajar Nugraha...')" class="hover:underline">Detail</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Menampilkan 5 dari 248 kru terdaftar</span>
            <div class="flex items-center gap-1">
                <button class="px-2.5 py-1 border rounded bg-white text-slate-600">1</button>
                <button class="px-2.5 py-1 border rounded hover:bg-slate-50">2</button>
                <button class="px-2.5 py-1 border rounded hover:bg-slate-50">3</button>
            </div>
        </div>
    </div>
</main>

<script>
function filterCrewList() {
    const search = document.getElementById('searchCrewInput').value.toLowerCase();
    const status = document.getElementById('filterStatus').value;
    const vessel = document.getElementById('filterVessel').value;
    const table = document.getElementById('crewMasterTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    for (let r of rows) {
        const text = r.innerText.toLowerCase();
        const statCol = r.querySelector('.status-col') ? r.querySelector('.status-col').innerText : '';
        const vesCol = r.querySelector('.vessel-col') ? r.querySelector('.vessel-col').innerText : '';

        const mSearch = text.includes(search);
        const mStat = !status || statCol.includes(status);
        const mVes = !vessel || vesCol.includes(vessel);

        r.style.display = (mSearch && mStat && mVes) ? '' : 'none';
    }
}
function openAddCrewModal() {
    alert('Form Tambah Kru Siap Digunakan');
}
</script>
@endsection

