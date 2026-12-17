<div x-data="{
    openTour: false,
    step: 1,
    totalSteps: 4
}" @keydown.window.escape="openTour = false" class="relative inline-block">
    <!-- Floating or Topbar Help Button -->
    <button type="button" @click="openTour = true; step = 1" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold text-blue-700 bg-blue-50 hover:bg-blue-100 dark:bg-blue-950/60 dark:text-blue-300 dark:hover:bg-blue-900/60 border border-blue-200 dark:border-blue-800 shadow-2xs transition-all duration-150">
        <svg class="h-4 w-4 text-blue-600 dark:text-blue-400 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>✨ Panduan Sistem</span>
    </button>

    <!-- Modal Backdrop & Dialog -->
    <div x-show="openTour" style="display: none;" class="fixed inset-0 z-[99999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs transition-opacity" x-transition.opacity>
        <div @click.away="openTour = false" class="relative w-full max-w-xl rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-2xl space-y-5" x-transition.scale.95>
            <!-- Header -->
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950 dark:text-blue-400 font-bold text-sm">
                        <span x-text="step"></span>/4
                    </span>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">Panduan Pantas Pengguna e-Prestasi v2</h4>
                        <p class="text-xs text-slate-500">Ciri-ciri pintar dan aliran kerja sistem</p>
                    </div>
                </div>
                <button type="button" @click="openTour = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-lg">&times;</button>
            </div>

            <!-- Step Contents -->
            <div class="min-h-[170px] py-1">
                <!-- Step 1 -->
                <div x-show="step === 1" class="space-y-3" x-transition>
                    <div class="flex items-center gap-2 text-blue-600 dark:text-blue-400 font-bold text-base">
                        <span>⌨️</span> 1. Carian Pantas Command Palette (Ctrl + K)
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                        Anda kini boleh menekan kekunci <kbd class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 font-mono text-xs font-bold">Ctrl + K</kbd> di mana-mana skrin untuk membuka bar carian pantas. Taip nama pegawai, No. Kad Pengenalan, atau nama modul untuk terus melompat ke halaman tersebut dalam sekelip mata tanpa mencari di bar sisi.
                    </p>
                    <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-xs text-slate-500">
                        💡 <strong>Tip:</strong> Anda juga boleh menggunakan carian global ini untuk menyemak maklumat ringkas pegawai secara langsung.
                    </div>
                </div>

                <!-- Step 2 -->
                <div x-show="step === 2" class="space-y-3" x-transition>
                    <div class="flex items-center gap-2 text-emerald-600 dark:text-emerald-400 font-bold text-base">
                        <span>⚡</span> 2. Laci Sisi Pantas & Meter Prestasi Radial
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                        Semasa menyunting rekod atau melihat profil pegawai, sistem akan membuka borang dalam <strong>Laci Sisi Kanan (Slide-over Drawer)</strong> tanpa memuat semula halaman. Anda tidak akan kehilangan penapis atau kedudukan skrol jadual anda.
                    </p>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                        Tolok kelajuan radial mengira markah purata dan menyemak status **Pengisytiharan Harta 5 Tahun (SPP 3/2002)** serta rekod **Tatatertib** secara langsung.
                    </p>
                </div>

                <!-- Step 3 -->
                <div x-show="step === 3" class="space-y-3" x-transition>
                    <div class="flex items-center gap-2 text-amber-600 dark:text-amber-400 font-bold text-base">
                        <span>📊</span> 3. Pemantauan Had Kuota 8% APC Mengikut Agensi
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                        Di papan pemuka utama dan pusat laporan, widget kuota memaparkan had rasmi **8% mengikut Pekeliling Perkhidmatan Bil. 13/2012** bagi setiap Pusat Tanggungjawab (PTJ). Sistem akan memaklumkan baki kuota yang masih tinggal atau memberi amaran sekiranya pencalonan melebihi kuota yang ditetapkan.
                    </p>
                </div>

                <!-- Step 4 -->
                <div x-show="step === 4" class="space-y-3" x-transition>
                    <div class="flex items-center gap-2 text-purple-600 dark:text-purple-400 font-bold text-base">
                        <span>🖨️</span> 4. Pratonton Dokumen & Cetakan Sijil Dalam Tetingkap
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                        Tekan butang <strong>"Pratonton & Cetak"</strong> pada mana-mana rekod untuk melihat pratonton langsung Surat Keputusan LNPT, Surat Anugerah APC, Sijil Cemerlang APC (berbingkai emas rasmi), dan Perakuan Gaji (PGT) terus dalam tetingkap sistem tanpa perlu memuat turun fail terlebih dahulu.
                    </p>
                </div>
            </div>

            <!-- Footer Navigation -->
            <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-800 pt-3">
                <button type="button" @click="step--" :disabled="step === 1" class="px-3 py-1.5 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 disabled:opacity-40 disabled:cursor-not-allowed">
                    ← Kembali
                </button>

                <div class="flex items-center gap-1.5">
                    <template x-for="i in totalSteps" :key="i">
                        <span class="h-1.5 rounded-full transition-all duration-200" :class="step === i ? 'w-5 bg-blue-600' : 'w-1.5 bg-slate-300 dark:bg-slate-700'"></span>
                    </template>
                </div>

                <div>
                    <button x-show="step < totalSteps" type="button" @click="step++" class="px-4 py-1.5 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-xs transition-all">
                        Seterusnya →
                    </button>
                    <button x-show="step === totalSteps" type="button" @click="openTour = false" class="px-4 py-1.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-xs transition-all">
                        Faham & Mula Guna ✓
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
