@props([
    'availability',
    'title' => 'Ketersediaan dan Kebutuhan Kru',
])

@php
    $matrixPosisiList = $availability['matrixPosisiList'] ?? collect();
    $kapalMatrix = $availability['kapalMatrix'] ?? collect();
    $posisiPoolSummary = $availability['posisiPoolSummary'] ?? collect();
@endphp

<div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
    <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h3 class="text-xs sm:text-sm font-bold text-slate-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>{{ $title }}</span>
            </h3>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Pantau ketersediaan kru standby per posisi dan perbandingan onboard vs kebutuhan pada tiap kapal.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3 text-[11px] font-semibold text-slate-600">
            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-emerald-500"></span> Tersedia (Standby)</span>
            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-blue-500"></span> Onboard</span>
            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-purple-400"></span> Kebutuhan</span>
        </div>
    </div>

    <div class="p-4 sm:p-5 space-y-5">
        <!-- Ringkasan Ketersediaan Talent Pool per Posisi -->
        @if ($posisiPoolSummary->isNotEmpty())
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2.5">
                    Ketersediaan Kru di Talent Pool per Posisi
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-2.5">
                    @foreach ($posisiPoolSummary as $posRow)
                        <div class="rounded-xl border p-3 {{ $posRow['tersedia'] > 0 ? 'bg-slate-50/70 border-slate-200' : 'bg-rose-50/50 border-rose-200' }}">
                            <div class="flex items-center justify-between gap-1.5">
                                <span class="text-[11px] font-bold text-slate-900 truncate" title="{{ $posRow['posisi'] }}">{{ $posRow['posisi'] }}</span>
                                <span class="text-[9px] font-mono font-bold px-1.5 py-0.5 rounded bg-white border border-slate-200 text-slate-600 shrink-0">{{ $posRow['kode'] }}</span>
                            </div>
                            <div class="mt-2 flex items-center justify-between text-[10px] font-semibold">
                                <span class="{{ $posRow['tersedia'] > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                    Tersedia: <strong>{{ $posRow['tersedia'] }}</strong>
                                </span>
                                <span class="text-blue-700">Onboard: <strong>{{ $posRow['onboard'] }}</strong></span>
                            </div>
                            <div class="mt-1 flex items-center justify-between text-[10px] text-slate-500 border-t border-slate-200/70 pt-1">
                                <span>Kebutuhan: <strong class="text-purple-700">{{ $posRow['kebutuhan'] }}</strong></span>
                                <span class="font-bold {{ $posRow['selisih'] >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                    {{ $posRow['selisih'] > 0 ? '+' . $posRow['selisih'] : $posRow['selisih'] }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Matriks Onboard vs Kebutuhan per Kapal -->
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2.5">
                Matriks Ketersediaan &amp; Kebutuhan Kru per Kapal
            </div>
            <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                <table class="w-full text-[11px] text-center border-collapse">
                    <thead>
                        <tr class="bg-[#0B1E36] text-white font-bold uppercase text-[9px] tracking-wider border-b border-slate-800">
                            <th rowspan="2" class="py-2.5 px-3 text-left border-r border-slate-800">KAPAL</th>
                            <th colspan="{{ $matrixPosisiList->count() }}" class="py-2 px-2 border-r border-slate-800">POSISI (ONBOARD / KEBUTUHAN)</th>
                            <th colspan="3" class="py-2 px-2">TOTAL</th>
                        </tr>
                        <tr class="bg-[#0B1E36] text-slate-200 font-semibold text-[9px] border-b border-slate-900">
                            @foreach ($matrixPosisiList as $pos)
                                <th class="py-2 px-2 {{ $loop->last ? 'border-r border-slate-800' : '' }}">{{ $pos->nama_posisi }}</th>
                            @endforeach
                            <th class="py-2 px-2">Onboard</th>
                            <th class="py-2 px-2">Kebutuhan</th>
                            <th class="py-2 px-2">Selisih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                        @forelse ($kapalMatrix as $row)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-2.5 px-3 text-left font-bold text-slate-900 whitespace-nowrap border-r border-slate-100">{{ $row['kapal'] }}</td>
                                @foreach ($row['cells'] as $cell)
                                    <td class="py-2.5 px-2 {{ $loop->last ? 'border-r border-slate-100' : '' }}">{{ $cell['onboard'] }} / {{ $cell['need'] }}</td>
                                @endforeach
                                <td class="py-2.5 px-2 font-bold text-blue-700 bg-blue-50/40">{{ $row['totalTersedia'] }}</td>
                                <td class="py-2.5 px-2 font-bold text-purple-700 bg-purple-50/40">{{ $row['totalKebutuhan'] }}</td>
                                <td class="py-2.5 px-2 font-bold {{ $row['selisih'] >= 0 ? 'text-emerald-700 bg-emerald-50/40' : 'text-rose-700 bg-rose-50/40' }}">
                                    {{ $row['selisih'] > 0 ? '+' . $row['selisih'] : $row['selisih'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $matrixPosisiList->count() + 4 }}" class="py-6 text-center text-slate-400 font-medium">
                                    Belum ada data kapal terdaftar di database.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
