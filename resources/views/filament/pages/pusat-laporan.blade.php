<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Control Panel / Filter Card -->
        <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm space-y-4 no-print">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800 pb-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Pilihan Penapis Laporan
                    </h3>
                    <p class="text-xs text-slate-500">Pilih parameter di bawah untuk menjana data mesyuarat panel PPSM dan statistik agensi.</p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition-all duration-150">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Laporan / PDF
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Tahun Penilaian</label>
                    <select wire:model.live="selectedTahun" class="w-full text-xs rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 focus:ring-blue-500 focus:border-blue-500">
                        @foreach($tahunList as $thn)
                            <option value="{{ $thn->id }}">Tahun Penilaian: {{ $thn->tahunnilai }} (APC: {{ $thn->tahunapc }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Pusat Tanggungjawab (PTJ)</label>
                    <select wire:model.live="selectedPtj" class="w-full text-xs rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 focus:ring-blue-500 focus:border-blue-500" {{ auth()->user()->isPentadbirPtj() ? 'disabled' : '' }}>
                        <option value="all">Semua Pusat Tanggungjawab (PTJ)</option>
                        @foreach($ptjList as $ptj)
                            <option value="{{ $ptj->kodptj }}">{{ $ptj->ptj }} ({{ $ptj->kodptj }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Kategori / Jenis Laporan</label>
                    <select wire:model.live="jenisLaporan" class="w-full text-xs rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 focus:ring-blue-500 focus:border-blue-500">
                        <option value="calon_apc">🏆 Senarai Calon / Penerima APC (calonapc = Y)</option>
                        <option value="cemerlang">⭐ Senarai Prestasi Cemerlang (Markah &ge; 85%)</option>
                        <option value="rendah">⚠️ Senarai Prestasi Perlu Bimbingan (&lt; 65%)</option>
                        <option value="ringkasan_ptj">📊 Ringkasan Eksekutif & Kuota 8% Mengikut PTJ</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Rekod Setiap Halaman</label>
                    <select wire:model.live="perPage" class="w-full text-xs rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 focus:ring-blue-500 focus:border-blue-500" {{ $jenisLaporan === 'ringkasan_ptj' ? 'disabled' : '' }}>
                        <option value="15">15 rekod / halaman</option>
                        <option value="25">25 rekod / halaman</option>
                        <option value="50">50 rekod / halaman</option>
                        <option value="100">100 rekod / halaman</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Print-only Header -->
        <div class="print-only text-center border-b-2 border-black pb-3 mb-4" style="display: none;">
            <h2 class="text-lg font-bold uppercase tracking-wider">JABATAN KESIHATAN NEGERI PERLIS</h2>
            <h3 class="text-sm font-semibold uppercase">
                LAPORAN RASMI PANEL PEMBANGUNAN SUMBER MANUSIA (PPSM)
            </h3>
            <p class="text-xs text-slate-600">
                Kategori: {{ strtoupper(str_replace('_', ' ', $jenisLaporan)) }} | Tarikh Cetakan: {{ date('d/m/Y H:i') }}
            </p>
        </div>

        <!-- Data Presentation Area -->
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
            @if($jenisLaporan === 'ringkasan_ptj')
                <!-- Table Ringkasan Eksekutif PTJ -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300 border-collapse">
                        <thead class="bg-slate-50 dark:bg-slate-800/80 text-[11px] uppercase font-bold text-slate-700 dark:text-slate-300 border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="p-3">#</th>
                                <th class="p-3">Pusat Tanggungjawab (PTJ)</th>
                                <th class="p-3 text-center">Staf Aktif</th>
                                <th class="p-3 text-center">Had Kuota 8%</th>
                                <th class="p-3 text-center">Calon APC</th>
                                <th class="p-3 text-center">Baki Kuota</th>
                                <th class="p-3 text-center">Prestasi &ge; 85%</th>
                                <th class="p-3 text-center">Purata Markah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono">
                            @foreach($laporanData as $index => $row)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50">
                                    <td class="p-3 font-sans">{{ $index + 1 }}</td>
                                    <td class="p-3 font-sans font-bold text-slate-900 dark:text-white">
                                        {{ $row['ptj'] }}
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $row['kodptj'] }}</div>
                                    </td>
                                    <td class="p-3 text-center">{{ number_format($row['total_pegawai']) }}</td>
                                    <td class="p-3 text-center font-bold text-emerald-600">{{ $row['kuota_8'] }}</td>
                                    <td class="p-3 text-center font-bold text-blue-600">{{ $row['calon_apc'] }}</td>
                                    <td class="p-3 text-center">
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $row['baki_kuota'] > 0 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' }}">
                                            {{ $row['baki_kuota'] }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-center text-amber-600 font-semibold">{{ $row['cemerlang'] }}</td>
                                    <td class="p-3 text-center font-bold text-slate-900 dark:text-white">{{ number_format($row['purata_markah'], 2) }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Table Senarai Individu (Calon APC / Cemerlang / Rendah) -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300 border-collapse">
                        <thead class="bg-slate-50 dark:bg-slate-800/80 text-[11px] uppercase font-bold text-slate-700 dark:text-slate-300 border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="p-3">#</th>
                                <th class="p-3">Nama Pegawai & No. KP</th>
                                <th class="p-3">Jawatan & Gred</th>
                                <th class="p-3">PTJ / Agensi</th>
                                <th class="p-3 text-center">PPP (P1)</th>
                                <th class="p-3 text-center">PPK (P2)</th>
                                <th class="p-3 text-center">Purata</th>
                                <th class="p-3 text-center">Status APC</th>
                                <th class="p-3 text-right no-print">Tindakan Dokumen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse($laporanData as $index => $markah)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50">
                                    <td class="p-3 font-mono text-slate-400">
                                        {{ method_exists($laporanData, 'firstItem') && $laporanData->firstItem() ? ($laporanData->firstItem() + $index) : ($index + 1) }}
                                    </td>
                                    <td class="p-3">
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $markah->pegawai?->nama ?? 'Nama Tidak Ditemui' }}</div>
                                        <div class="text-[11px] font-mono text-slate-400">{{ $markah->nokp }}</div>
                                    </td>
                                    <td class="p-3">
                                        <div>{{ $markah->pegawai?->sandanganTerkini?->jawatan?->jawatan ?? '-' }}</div>
                                        <div class="text-[10px] text-slate-400">Gred: {{ $markah->pegawai?->sandanganTerkini?->gred_lengkap ?? '-' }}</div>
                                    </td>
                                    <td class="p-3 text-slate-700 dark:text-slate-300">
                                        {{ $markah->pegawai?->ptj?->ptj ?? '-' }}
                                    </td>
                                    <td class="p-3 text-center font-mono">{{ number_format((float)$markah->markahp1, 2) }}%</td>
                                    <td class="p-3 text-center font-mono">{{ number_format((float)$markah->markahp2, 2) }}%</td>
                                    <td class="p-3 text-center font-mono font-bold text-slate-900 dark:text-white">
                                        <span class="inline-block px-2 py-0.5 rounded-full {{ $markah->purata >= 85 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : ($markah->purata >= 75 ? 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300') }}">
                                            {{ number_format((float)$markah->purata, 2) }}%
                                        </span>
                                    </td>
                                    <td class="p-3 text-center">
                                        @if($markah->calonapc === 'Y')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                                                Layak APC
                                            </span>
                                        @else
                                            <span class="text-[10px] text-slate-400">Bukan Calon</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-right no-print">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('cetak.surat-lnpt', $markah) }}" target="_blank" title="Cetak Surat Keputusan LNPT" class="p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 hover:text-blue-600 transition-colors">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                            @if($markah->calonapc === 'Y')
                                                <a href="{{ route('cetak.surat-apc', $markah) }}" target="_blank" title="Cetak Surat Anugerah APC" class="p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-emerald-600 hover:text-emerald-700 transition-colors">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                                                    </svg>
                                                </a>
                                                <a href="{{ route('cetak.sijil-apc', $markah) }}" target="_blank" title="Cetak Sijil Cemerlang APC" class="p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-amber-600 hover:text-amber-700 transition-colors">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                                    </svg>
                                                </a>
                                            @endif
                                            <a href="{{ route('cetak.surat-pgt', $markah) }}" target="_blank" title="Cetak Perakuan Pergerakan Gaji (PGT)" class="p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-purple-600 hover:text-purple-700 transition-colors">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="p-6 text-center text-slate-400">
                                        Tiada rekod penilaian ditemui bagi kriteria penapis yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                @if(method_exists($laporanData, 'hasPages') && $laporanData->hasPages())
                    <div class="p-4 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 bg-slate-50/60 dark:bg-slate-900/60 no-print">
                        <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                            Memaparkan <strong class="text-slate-800 dark:text-slate-200">{{ number_format($laporanData->firstItem()) }}</strong> hingga <strong class="text-slate-800 dark:text-slate-200">{{ number_format($laporanData->lastItem()) }}</strong> daripada <strong class="text-slate-800 dark:text-slate-200">{{ number_format($laporanData->total()) }}</strong> jumlah rekod
                        </div>
                        <div>
                            {{ $laporanData->links() }}
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block !important;
            }
            body {
                background: #fff;
                color: #000;
            }
            table {
                font-size: 10pt;
            }
        }
    </style>
</x-filament-panels::page>
