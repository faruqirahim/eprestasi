@php
    $purata = floatval($purata ?? 0);
    $calonApc = $calonApc ?? 'T';
    $hartaTerkini = $pegawai?->hartaTerkini;
    $isHartaSah = $hartaTerkini ? $hartaTerkini->isSahLaku() : false;
    $rekodTatatertib = $pegawai?->tatatertib ?? collect();
    $adaTatatertib = $rekodTatatertib->isNotEmpty();

    if ($purata >= 85) {
        $grade = 'Cemerlang';
        $badgeClass = 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 ring-1 ring-emerald-600/30';
        $statusMsg = 'Melepasi syarat markah minimum APC (≥ 85.00% mengikut Pekeliling Perkhidmatan Bil. 13/2012).';
        $glowColor = 'rgba(16, 185, 129, 0.25)';
        $gaugeColor = '#10b981';
    } elseif ($purata >= 75) {
        $grade = 'Baik';
        $badgeClass = 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 ring-1 ring-blue-600/30';
        $statusMsg = 'Tahap prestasi Baik. Belum mencapai kriteria minimum pencalonan APC (85.00%).';
        $glowColor = 'rgba(59, 130, 246, 0.2)';
        $gaugeColor = '#3b82f6';
    } elseif ($purata >= 65) {
        $grade = 'Memuaskan';
        $badgeClass = 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 ring-1 ring-amber-600/30';
        $statusMsg = 'Tahap prestasi Sederhana / Memuaskan.';
        $glowColor = 'rgba(245, 158, 11, 0.2)';
        $gaugeColor = '#f59e0b';
    } elseif ($purata > 0) {
        $grade = 'Kurang Memuaskan';
        $badgeClass = 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 ring-1 ring-rose-600/30';
        $statusMsg = 'Tahap prestasi Kurang Memuaskan. Memerlukan bimbingan / pelan intervensi.';
        $glowColor = 'rgba(239, 68, 68, 0.2)';
        $gaugeColor = '#ef4444';
    } else {
        $grade = 'Belum Dinilai';
        $badgeClass = 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 ring-1 ring-slate-400/20';
        $statusMsg = 'Masukkan markah Penilai 1 (PPP) dan Penilai 2 (PPK) untuk pengiraan automatik.';
        $glowColor = 'transparent';
        $gaugeColor = '#94a3b8';
    }

    $memenuhiSemuaSyarat = ($purata >= 85) && $isHartaSah && (!$adaTatatertib);

    // Calculate rotation angle for speedometer needle: -90deg (at 0%) to +90deg (at 100%)
    $needleAngle = -90 + (min(100, max(0, $purata)) * 1.8);

    // Prepare clipboard text
    $namaPegawai = $pegawai?->nama ?? 'Pegawai';
    $nokpPegawai = $pegawai?->nokp ?? '-';
    $ptjPegawai = $pegawai?->ptj?->ptj ?? '-';
    $jawatanPegawai = $pegawai?->sandanganTerkini?->jawatan?->jawatan ?? '-';
    $gredPegawai = $pegawai?->sandanganTerkini?->gred_lengkap ?? '-';
    $tarikhHarta = $hartaTerkini && $hartaTerkini->tkhiharta ? \Carbon\Carbon::parse($hartaTerkini->tkhiharta)->format('d/m/Y') : 'Tiada Rekod';
    $luputHarta = $hartaTerkini?->tarikh_luput?->format('d/m/Y') ?: '-';
    $statusHartaText = $isHartaSah ? "Sah Laku (sehingga {$luputHarta})" : ($hartaTerkini ? "Tamat Tempoh (sejak {$luputHarta})" : "Tiada Rekod");
    $statusTatatertibText = $adaTatatertib ? "Terdapat {$rekodTatatertib->count()} Rekod Tindakan Tatatertib" : "Bebas Tindakan Tatatertib";
    $kelayakanApcText = $memenuhiSemuaSyarat ? "LAYAK & MEMENUHI SEMUA KRITERIA APC" : ($purata >= 85 ? "MARKAH MELEPASI 85% TETAPI TERDAPAT HALANGAN SARINGAN" : "TIDAK LAYAK (MARKAH < 85%)");

    $clipboardText = "📋 *RINGKASAN SARINGAN LNPT & APC (e-PRESTASI)*\n"
                   . "👤 Pegawai: {$namaPegawai} ({$nokpPegawai})\n"
                   . "💼 Jawatan: {$jawatanPegawai} (Gred {$gredPegawai})\n"
                   . "🏢 PTJ: {$ptjPegawai}\n"
                   . "------------------------------------\n"
                   . "📊 Markah LNPT: " . number_format($purata, 2) . "% ({$grade})\n"
                   . "📄 Pengisytiharan Harta: {$statusHartaText}\n"
                   . "⚖️ Rekod Tatatertib: {$statusTatatertibText}\n"
                   . "🏆 Keputusan Saringan APC: {$kelayakanApcText}\n"
                   . "📅 Tarikh Semakan: " . date('d/m/Y H:i');
@endphp

<div x-data="{ 
    copied: false,
    copySummary() {
        const text = {{ json_encode($clipboardText) }};
        navigator.clipboard.writeText(text).then(() => {
            this.copied = true;
            setTimeout(() => this.copied = false, 2500);
        });
    },
    celebrate() {
        if (typeof confetti === 'function') {
            confetti({
                particleCount: 80,
                spread: 70,
                origin: { y: 0.6 }
            });
        }
    }
}" 
x-init="if ({{ $memenuhiSemuaSyarat ? 'true' : 'false' }}) { setTimeout(() => celebrate(), 400); }"
class="relative overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-br from-white via-slate-50/50 to-blue-50/20 p-5 shadow-sm dark:border-slate-800 dark:from-slate-900 dark:via-slate-900/80 dark:to-blue-950/20 space-y-4">

    <!-- Subtle Ambient Top Light -->
    <div class="absolute -top-12 -right-12 h-36 w-36 rounded-full blur-3xl pointer-events-none transition-all duration-700" style="background: {{ $glowColor }}"></div>

    <div class="relative z-10">
        <!-- Top Score Header & Badge -->
        <div class="flex items-center justify-between gap-3 mb-2">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Pencapaian Semasa LNPT</span>
                <div class="flex items-baseline gap-2 mt-0.5">
                    <span class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white font-mono">
                        {{ number_format($purata, 2) }}<span class="text-xl font-bold text-slate-500 dark:text-slate-400">%</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-bold {{ $badgeClass }}">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{ $grade }}
                    </span>
                </div>
            </div>
            
            <div class="text-right">
                @if($calonApc === 'Y')
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/20 dark:bg-emerald-950/50 dark:text-emerald-300 shadow-sm animate-pulse">
                        <svg class="h-4 w-4 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                        </svg>
                        Layak Calon APC
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-300 dark:bg-slate-800 dark:text-slate-400 dark:ring-slate-700">
                        Bukan Calon APC
                    </span>
                @endif
            </div>
        </div>

        <!-- High-Tech Speedometer Radial Arc Gauge -->
        <div class="flex flex-col items-center justify-center py-2">
            <div class="relative w-48 h-28 flex items-end justify-center overflow-hidden">
                <svg viewBox="0 0 200 110" class="w-full h-full">
                    <!-- Gauge Zones Arc Backgrounds -->
                    <!-- Zone 1: Rendah (0 - 65%) -->
                    <path d="M 20 100 A 80 80 0 0 1 73 34" fill="none" stroke="#fca5a5" stroke-width="14" stroke-linecap="round" />
                    <!-- Zone 2: Memuaskan (65 - 75%) -->
                    <path d="M 75 33 A 80 80 0 0 1 100 20" fill="none" stroke="#fde047" stroke-width="14" />
                    <!-- Zone 3: Baik (75 - 85%) -->
                    <path d="M 102 20 A 80 80 0 0 1 138 31" fill="none" stroke="#93c5fd" stroke-width="14" />
                    <!-- Zone 4: Cemerlang (85 - 100%) -->
                    <path d="M 140 33 A 80 80 0 0 1 180 100" fill="none" stroke="#86efac" stroke-width="14" stroke-linecap="round" />

                    <!-- Needle Pivot Pin -->
                    <circle cx="100" cy="100" r="10" fill="#1e293b" class="dark:fill-slate-100 shadow" />
                    <circle cx="100" cy="100" r="4" fill="#38bdf8" />

                    <!-- Needle -->
                    <g style="transform: rotate({{ $needleAngle }}deg); transform-origin: 100px 100px; transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);">
                        <polygon points="98,100 102,100 100,28" fill="#0f172a" class="dark:fill-slate-100" filter="drop-shadow(0 2px 3px rgba(0,0,0,0.3))" />
                        <circle cx="100" cy="28" r="3" fill="{{ $gaugeColor }}" />
                    </g>
                </svg>

                <div class="absolute bottom-0 text-center">
                    <span class="text-xs font-bold text-slate-500 font-mono tracking-tight">0%</span>
                    <span class="text-[10px] text-amber-500 font-bold px-4">65%</span>
                    <span class="text-[10px] text-blue-500 font-bold px-4">75%</span>
                    <span class="text-[10px] text-emerald-600 font-extrabold px-3">85%</span>
                    <span class="text-xs font-bold text-slate-500 font-mono tracking-tight">100%</span>
                </div>
            </div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400 font-medium text-center mt-1">
                Ambang Kelayakan APC: <strong class="text-emerald-600 dark:text-emerald-400 font-bold">85.00%</strong>
            </div>
        </div>

        <!-- Description Note -->
        <div class="flex items-start gap-2 text-xs text-slate-600 dark:text-slate-400 bg-slate-50/80 rounded-xl p-2.5 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/50 mb-3">
            <svg class="h-4 w-4 flex-shrink-0 text-blue-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
            </svg>
            <span class="leading-relaxed">{{ $statusMsg }}</span>
        </div>

        <!-- Saringan HRMIS: Pengisytiharan Harta & Tatatertib -->
        <div class="border-t border-slate-200/80 dark:border-slate-800 pt-3 space-y-2">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center justify-between">
                <span class="flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Semakan Saringan Integriti & HRMIS
                </span>

                <!-- 1-Click Copy Summary Button -->
                <button type="button" @click="copySummary()" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold text-slate-600 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-2xs transition-all">
                    <span x-show="!copied">📋 Salin Ringkasan</span>
                    <span x-show="copied" class="text-emerald-600 font-bold">✓ Disalin!</span>
                </button>
            </div>

            <!-- Status Pengisytiharan Harta -->
            <div class="flex items-center justify-between rounded-xl p-2.5 text-xs {{ $isHartaSah ? 'bg-emerald-50/70 border border-emerald-200 dark:bg-emerald-950/30 dark:border-emerald-800/50' : 'bg-rose-50/70 border border-rose-200 dark:bg-rose-950/30 dark:border-rose-800/50' }}">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-2 w-2 rounded-full {{ $isHartaSah ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    <div>
                        <span class="font-semibold text-slate-800 dark:text-slate-200">Pengisytiharan Harta (SPP 3/2002)</span>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">
                            @if($hartaTerkini && $hartaTerkini->tkhiharta)
                                Tarikh: {{ \Carbon\Carbon::parse($hartaTerkini->tkhiharta)->format('d/m/Y') }} (Luput: {{ $hartaTerkini->tarikh_luput?->format('d/m/Y') }})
                            @else
                                Tiada rekod pengisytiharan harta direkodkan
                            @endif
                        </div>
                    </div>
                </div>
                <div>
                    @if($isHartaSah)
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200">
                            Sah Laku
                        </span>
                    @else
                        <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-[10px] font-bold text-rose-800 dark:bg-rose-900 dark:text-rose-200">
                            {{ $hartaTerkini ? 'Tamat Tempoh' : 'Tiada Rekod' }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Status Rekod Tatatertib -->
            <div class="flex items-center justify-between rounded-xl p-2.5 text-xs {{ !$adaTatatertib ? 'bg-emerald-50/70 border border-emerald-200 dark:bg-emerald-950/30 dark:border-emerald-800/50' : 'bg-rose-50/70 border border-rose-200 dark:bg-rose-950/30 dark:border-rose-800/50' }}">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-2 w-2 rounded-full {{ !$adaTatatertib ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    <div>
                        <span class="font-semibold text-slate-800 dark:text-slate-200">Rekod Integriti & Tatatertib</span>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">
                            @if(!$adaTatatertib)
                                Bebas daripada sebarang tindakan tatatertib
                            @else
                                <span class="font-bold text-rose-600 dark:text-rose-400">Terdapat {{ $rekodTatatertib->count() }} rekod tindakan tatatertib berdaftar</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div>
                    @if(!$adaTatatertib)
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200">
                            Bebas Tatatertib
                        </span>
                    @else
                        <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-[10px] font-bold text-rose-800 dark:bg-rose-900 dark:text-rose-200">
                            Tindakan Aktif
                        </span>
                    @endif
                </div>
            </div>

            <!-- Penilaian Kriteria Keseluruhan APC -->
            @if($memenuhiSemuaSyarat)
                <div class="rounded-xl bg-gradient-to-r from-emerald-50 via-teal-50 to-amber-50 dark:from-emerald-950/50 dark:via-teal-950/40 dark:to-amber-950/30 border border-emerald-300 dark:border-emerald-700/60 p-3 text-xs text-emerald-900 dark:text-emerald-200 flex items-center justify-between gap-2 shadow-xs">
                    <div class="flex items-center gap-2">
                        <span class="text-xl">🏆</span>
                        <div>
                            <strong>Tahniah: Memenuhi Semua Kriteria APC!</strong>
                            <div class="text-[11px] text-emerald-700 dark:text-emerald-300">Markah LNPT &ge; 85%, Pengisytiharan Harta Sah Laku, dan Bebas Tindakan Tatatertib.</div>
                        </div>
                    </div>
                    <button type="button" @click="celebrate()" class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-amber-500 text-white hover:bg-amber-600 shadow-2xs transition-all flex items-center gap-1 flex-shrink-0">
                        🎉 Raikan
                    </button>
                </div>
            @elseif($purata >= 85)
                <div class="rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-700/60 p-2.5 text-xs text-amber-800 dark:text-amber-200 flex items-start gap-2">
                    <svg class="h-4 w-4 text-amber-600 dark:text-amber-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span><strong>Perhatian PPSM:</strong> Markah LNPT mencapai 85% namun terdapat syarat saringan yang belum dipenuhi ({{ !$isHartaSah ? 'Harta Belum Sah Laku' : '' }}{{ !$isHartaSah && $adaTatatertib ? ', ' : '' }}{{ $adaTatatertib ? 'Rekod Tatatertib Wujud' : '' }}).</span>
                </div>
            @endif
        </div>
    </div>
</div>
