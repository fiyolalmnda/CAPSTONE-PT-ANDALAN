@extends('layouts.dashboard')

@section('title', 'Laporan & Analitik Kru - Staff Crewing | PT Andalan')
@section('page-title', 'Laporan & Analitik Kru')
@section('page-subtitle', 'Laporan utilisasi kru, tingkat retensi pelaut, dan audit kepatuhan regulasi maritim.')


@section('main-content')

<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Action Row (Di Bawah Header) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Rekapitulasi & Ekspor Laporan</h2>
            <p class="text-xs text-slate-500">Unduh data analitik performa kru kapal dalam format dokumen resmi.</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="alert('Mengunduh Laporan Format PDF...')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-2xs transition">
                <svg class="w-3.5 h-3.5 text-rose-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z" clip-rule="evenodd" /></svg>
                <span>Export PDF</span>
            </button>
            <button onclick="alert('Mengunduh Laporan Format Excel...')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-2xs transition">
                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                <span>Export Excel</span>
            </button>
        </div>
    </div>
    <!-- Key Analytical Performance Indicators -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Tingkat Kepatuhan Sertifikat</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">98.4%</div>
            <span class="text-[11px] font-semibold text-emerald-600">+1.2% dari kuartal lalu</span>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Rata-rata Durasi Kontrak</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">6.2 <span class="text-lg font-medium text-slate-500">Bulan</span></div>
            <span class="text-[11px] text-slate-400">Standar ISM Code</span>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Retensi Pelaut (Crew Retention)</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">92.1%</div>
            <span class="text-[11px] font-semibold text-emerald-600">Sangat Baik (Industri Avg: 84%)</span>
        </div>
    </div>

    <!-- Monthly Mobilization Chart Card -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Tren Mobilisasi & Rotasi Kru (Tahun 2026)</h3>
                <p class="text-xs text-slate-500">Jumlah kru Sign-On vs Sign-Off per bulan</p>
            </div>
            <div class="flex items-center gap-3 text-xs">
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#0B1E36]"></span> Sign-On</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#38BDF8]"></span> Sign-Off</span>
            </div>
        </div>

        <div class="h-64 w-full">
            <canvas id="mobilizationChart"></canvas>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('mobilizationChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov (Est)'],
                datasets: [
                    {
                        label: 'Sign-On',
                        data: [28, 34, 30, 42, 38, 45],
                        backgroundColor: '#0B1E36',
                        borderRadius: 6
                    },
                    {
                        label: 'Sign-Off',
                        data: [24, 30, 29, 39, 35, 40],
                        backgroundColor: '#38BDF8',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
</script>
@endsection

