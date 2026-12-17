<div x-data="{
    activeDoc: 'lnpt',
    urls: {
        lnpt: '{{ route('cetak.surat-lnpt', $markah) }}',
        apc: '{{ route('cetak.surat-apc', $markah) }}',
        sijil: '{{ route('cetak.sijil-apc', $markah) }}',
        pgt: '{{ route('cetak.surat-pgt', $markah) }}'
    },
    printActive() {
        const frame = document.getElementById('preview-doc-frame');
        if (frame && frame.contentWindow) {
            frame.contentWindow.print();
        }
    }
}" class="space-y-4">
    <!-- Top Selector Bar -->
    <div class="flex flex-wrap items-center justify-between gap-2 p-2 bg-slate-100 dark:bg-slate-800 rounded-xl">
        <div class="flex flex-wrap items-center gap-1.5">
            <button type="button" @click="activeDoc = 'lnpt'" :class="activeDoc === 'lnpt' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-white shadow-xs font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg text-xs transition-all">
                📄 Surat LNPT
            </button>
            @if($markah->calonapc === 'Y')
                <button type="button" @click="activeDoc = 'apc'" :class="activeDoc === 'apc' ? 'bg-white dark:bg-slate-700 text-emerald-600 dark:text-white shadow-xs font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg text-xs transition-all">
                    🏆 Surat APC
                </button>
                <button type="button" @click="activeDoc = 'sijil'" :class="activeDoc === 'sijil' ? 'bg-white dark:bg-slate-700 text-amber-600 dark:text-white shadow-xs font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg text-xs transition-all">
                    🎖️ Sijil Cemerlang
                </button>
            @endif
            <button type="button" @click="activeDoc = 'pgt'" :class="activeDoc === 'pgt' ? 'bg-white dark:bg-slate-700 text-purple-600 dark:text-white shadow-xs font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg text-xs transition-all">
                💼 Perakuan PGT
            </button>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" @click="printActive()" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-xs transition-all">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Sekarang
            </button>
            <a :href="urls[activeDoc]" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700 transition-all">
                Tab Baharu ↗
            </a>
        </div>
    </div>

    <!-- Live Preview Frame Container -->
    <div class="border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-950 p-2 shadow-inner">
        <iframe id="preview-doc-frame" :src="urls[activeDoc]" class="w-full h-[650px] rounded-lg bg-white shadow-md border-0"></iframe>
    </div>
</div>
