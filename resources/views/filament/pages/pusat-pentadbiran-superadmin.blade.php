<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Top Executive Banner with explicit dark gradient -->
        <div class="relative overflow-hidden rounded-2xl p-6 shadow-xl" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%) !important; color: #ffffff !important; border: 1px solid rgba(99, 102, 241, 0.3) !important;">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider mb-2" style="background: rgba(244, 63, 94, 0.2) !important; color: #fda4af !important; border: 1px solid rgba(244, 63, 94, 0.4) !important;">
                        <svg class="h-3.5 w-3.5 text-rose-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944zM11 14a1 1 0 11-2 0 1 1 0 012 0zm0-7a1 1 0 10-2 0v3a1 1 0 102 0V7z" clip-rule="evenodd" />
                        </svg>
                        Mod Kawalan Super Admin Eksklusif
                    </div>
                    <h2 class="text-2xl font-black tracking-tight flex items-center gap-2" style="color: #ffffff !important;">
                        Pusat Pentadbiran & Kawalan Sistem
                    </h2>
                    <p class="text-xs mt-1 max-w-2xl leading-relaxed" style="color: #e0e7ff !important;">
                        Urus hak capaian pengguna (RBAC), tetapkan kata laluan, dan kawal selia semua parameter rujukan sistem e-Prestasi dalam satu panel kawalan bersepadu.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ $urls['user_create'] }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold shadow-md transition-all hover:scale-[1.02]" style="background-color: #2563eb !important; color: #ffffff !important;">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        + Tambah Pengguna Baharu
                    </a>
                </div>
            </div>

            <!-- Quick Metrics Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6 pt-6" style="border-top: 1px solid rgba(255, 255, 255, 0.15) !important;">
                <div class="p-3.5 rounded-xl" style="background: rgba(255, 255, 255, 0.08) !important; border: 1px solid rgba(255, 255, 255, 0.18) !important;">
                    <div class="text-[11px] font-semibold" style="color: #cbd5e1 !important;">Jumlah Pengguna</div>
                    <div class="text-2xl font-black mt-0.5" style="color: #ffffff !important;">{{ number_format($totalUsers) }}</div>
                    <div class="text-[10px] mt-1 flex items-center gap-1" style="color: #34d399 !important;">
                        <span class="h-1.5 w-1.5 rounded-full" style="background-color: #34d399 !important;"></span> Aktif dalam sistem
                    </div>
                </div>

                <div class="p-3.5 rounded-xl" style="background: rgba(255, 255, 255, 0.08) !important; border: 1px solid rgba(255, 255, 255, 0.18) !important;">
                    <div class="text-[11px] font-semibold" style="color: #cbd5e1 !important;">Pusat Tanggungjawab</div>
                    <div class="text-2xl font-black mt-0.5" style="color: #ffffff !important;">{{ $paramCounts['ptj'] }}</div>
                    <div class="text-[10px] mt-1" style="color: #a5b4fc !important;">Agensi / Hospital / PKD</div>
                </div>

                <div class="p-3.5 rounded-xl" style="background: rgba(255, 255, 255, 0.08) !important; border: 1px solid rgba(255, 255, 255, 0.18) !important;">
                    <div class="text-[11px] font-semibold" style="color: #cbd5e1 !important;">Skim / Jawatan</div>
                    <div class="text-2xl font-black mt-0.5" style="color: #ffffff !important;">{{ $paramCounts['jawatan'] }}</div>
                    <div class="text-[10px] mt-1" style="color: #fcd34d !important;">Kod jawatan berdaftar</div>
                </div>

                <div class="p-3.5 rounded-xl" style="background: rgba(255, 255, 255, 0.08) !important; border: 1px solid rgba(255, 255, 255, 0.18) !important;">
                    <div class="text-[11px] font-semibold" style="color: #cbd5e1 !important;">Bahagian & Unit</div>
                    <div class="text-2xl font-black mt-0.5" style="color: #ffffff !important;">{{ $paramCounts['bahagian'] + $paramCounts['unit'] }}</div>
                    <div class="text-[10px] mt-1" style="color: #7dd3fc !important;">{{ $paramCounts['bahagian'] }} Bhg / {{ $paramCounts['unit'] }} Unit</div>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex items-center gap-2 border-b border-slate-200 dark:border-slate-800 pb-2">
            <button wire:click="$set('activeTab', 'pengguna')" type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all" style="{{ $activeTab === 'pengguna' ? 'background-color: #2563eb !important; color: #ffffff !important;' : 'background-color: #f1f5f9; color: #334155;' }}">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Pengurusan Akses Pengguna ({{ $totalUsers }})
            </button>

            <button wire:click="$set('activeTab', 'parameter')" type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all" style="{{ $activeTab === 'parameter' ? 'background-color: #2563eb !important; color: #ffffff !important;' : 'background-color: #f1f5f9; color: #334155;' }}">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Hab Parameter & Master Data
            </button>

            <button wire:click="$set('activeTab', 'audit')" type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all" style="{{ $activeTab === 'audit' ? 'background-color: #2563eb !important; color: #ffffff !important;' : 'background-color: #f1f5f9; color: #334155;' }}">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Log Audit & Maklumat Pelayan
            </button>
        </div>

        <!-- TAB 1: PENGURUSAN PENGGUNA -->
        @if($activeTab === 'pengguna')
            <div class="space-y-4">
                <!-- Filters Bar -->
                <div class="p-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="w-full sm:w-72">
                        <div class="relative">
                            <input wire:model.live.debounce.300ms="searchUser" type="text" placeholder="Cari nama, katanama atau emel..." class="w-full pl-9 pr-4 py-2 rounded-xl text-xs border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 focus:ring-blue-500 focus:border-blue-500">
                            <svg class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <select wire:model.live="filterRole" class="text-xs rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 focus:ring-blue-500 focus:border-blue-500">
                            <option value="all">Semua Peranan (Role)</option>
                            @foreach($rolesList as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>

                        <select wire:model.live="filterPtj" class="text-xs rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 focus:ring-blue-500 focus:border-blue-500">
                            <option value="all">Semua PTJ</option>
                            @foreach($ptjList as $p)
                                <option value="{{ $p->kodptj }}">{{ $p->ptj }}</option>
                            @endforeach
                        </select>

                        <a href="{{ $urls['user_create'] }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 transition-colors whitespace-nowrap">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Daftar Pengguna
                        </a>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300 border-collapse">
                            <thead class="bg-slate-50 dark:bg-slate-800/80 text-[11px] uppercase font-bold text-slate-700 dark:text-slate-300 border-b border-slate-200 dark:border-slate-700">
                                <tr>
                                    <th class="p-3">#</th>
                                    <th class="p-3">Kakitangan / Pengguna</th>
                                    <th class="p-3">Katanama (Username)</th>
                                    <th class="p-3">PTJ / Agensi</th>
                                    <th class="p-3">Peranan (RBAC)</th>
                                    <th class="p-3 text-right">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                @forelse($users as $index => $u)
                                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/50 transition-colors">
                                        <td class="p-3 font-mono text-slate-400">
                                            {{ $users->firstItem() + $index }}
                                        </td>
                                        <td class="p-3">
                                            <div class="flex items-center gap-3">
                                                <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shadow-sm">
                                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-900 dark:text-white">{{ $u->name }}</div>
                                                    <div class="text-[11px] text-slate-400">{{ $u->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-3">
                                            <span class="inline-block px-2 py-0.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-mono text-[11px] font-bold">
                                                {{ $u->username }}
                                            </span>
                                        </td>
                                        <td class="p-3 text-slate-700 dark:text-slate-300">
                                            @if($u->ptj)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300">
                                                    {{ $u->ptj->ptj }}
                                                </span>
                                            @else
                                                <span class="text-slate-400 text-[11px] italic">Ibu Pejabat (HQ)</span>
                                            @endif
                                        </td>
                                        <td class="p-3">
                                            <div class="flex flex-wrap gap-1">
                                                @forelse($u->roles as $r)
                                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $r->name === 'Super Admin' ? 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300' : ($r->name === 'Urus Setia PPSM' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' : ($r->name === 'Pentadbir PTJ' ? 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300')) }}">
                                                        {{ $r->name }}
                                                    </span>
                                                @empty
                                                    <span class="text-slate-400 text-[10px]">Tiada peranan</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="p-3 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <!-- Edit User -->
                                                <a href="{{ \App\Filament\Resources\UserResource::getUrl('edit', ['record' => $u->id]) }}" title="Kemaskini Profil & Peranan" class="p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 hover:text-blue-600 transition-colors">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>

                                                <!-- Reset Password -->
                                                <button wire:click="openResetPasswordModal({{ $u->id }})" type="button" title="Tukar / Reset Kata Laluan" class="p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-amber-500 hover:text-amber-600 transition-colors">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                                    </svg>
                                                </button>

                                                <!-- Delete User -->
                                                @if($u->id !== auth()->id() && $u->username !== 'admin')
                                                    <button wire:click="deleteUser({{ $u->id }})" wire:confirm="Adakah anda pasti untuk menghapuskan akaun {{ $u->name }}?" type="button" title="Hapus Pengguna" class="p-1.5 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-950/40 text-slate-400 hover:text-rose-600 transition-colors">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-8 text-center text-slate-400">
                                            Tiada rekod pengguna ditemui.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($users->hasPages())
                        <div class="p-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <div class="text-xs text-slate-500">
                                Memaparkan {{ $users->firstItem() }} hingga {{ $users->lastItem() }} daripada {{ $users->total() }} pengguna
                            </div>
                            <div>
                                {{ $users->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- TAB 2: HAB PARAMETER & MASTER DATA -->
        @if($activeTab === 'parameter')
            <div class="space-y-6">
                <div class="p-4 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-900/50 flex items-start gap-3">
                    <svg class="h-5 w-5 text-blue-600 dark:text-blue-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-xs text-blue-900 dark:text-blue-200 leading-relaxed">
                        <strong>Kawalan Parameter Utama Sistem:</strong> Semua kod rujukan dan data kawalan di bawah menyokong integriti operasi penempatan, penggredan, dan pengiraan penilaian prestasi LNPT. Super Admin boleh menambah, mengemaskini, atau memadam rekod parameter pada bila-bila masa.
                    </div>
                </div>

                <!-- Parameters Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- 1. Pusat Tanggungjawab -->
                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="h-10 w-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300">
                                    {{ $paramCounts['ptj'] }} Agensi
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mt-3">Pusat Tanggungjawab (PTJ)</h3>
                            <p class="text-xs text-slate-500 mt-1">Kod PTJ, nama hospital, pejabat kesihatan daerah dan alamat rasmi.</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                            <a href="{{ $urls['ptj_index'] }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">Urus Senarai &rarr;</a>
                            <a href="{{ $urls['ptj_create'] }}" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:bg-blue-50 text-slate-700 dark:text-slate-300 hover:text-blue-600 transition-colors">+ Tambah</a>
                        </div>
                    </div>

                    <!-- 2. Tahun Penilaian & APC -->
                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="h-10 w-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                                    {{ $paramCounts['tahun_apc'] }} Tahun
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mt-3">Tahun Penilaian LNPT</h3>
                            <p class="text-xs text-slate-500 mt-1">Ketetapan tahun penilaian prestasi dan padanan tahun penganugerahan APC.</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                            <a href="{{ $urls['tahun_index'] }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">Urus Senarai &rarr;</a>
                            <a href="{{ $urls['tahun_create'] }}" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:bg-emerald-50 text-slate-700 dark:text-slate-300 hover:text-emerald-600 transition-colors">+ Tambah</a>
                        </div>
                    </div>

                    <!-- 3. Jadual Majlis & Sesi PPSM -->
                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="h-10 w-10 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center font-bold">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                                    {{ $paramCounts['majlis_apc'] }} Sesi
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mt-3">Majlis & Sesi PPSM</h3>
                            <p class="text-xs text-slate-500 mt-1">Tarikh mesyuarat panel PPSM, rujukan surat rasmi, raptai, dan hari majlis.</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                            <a href="{{ $urls['majlis_index'] }}" class="text-xs font-bold text-amber-600 hover:text-amber-700">Urus Jadual &rarr;</a>
                            <a href="{{ $urls['majlis_create'] }}" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:bg-amber-50 text-slate-700 dark:text-slate-300 hover:text-amber-600 transition-colors">+ Tambah</a>
                        </div>
                    </div>

                    <!-- 4. Jawatan Perkhidmatan -->
                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="h-10 w-10 rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 flex items-center justify-center font-bold">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 dark:bg-purple-950 dark:text-purple-300">
                                    {{ $paramCounts['jawatan'] }} Jawatan
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mt-3">Parameter Jawatan</h3>
                            <p class="text-xs text-slate-500 mt-1">Kod jawatan dan nama skim perkhidmatan kakitangan awam.</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                            <a href="{{ $urls['jawatan_index'] }}" class="text-xs font-bold text-purple-600 hover:text-purple-700">Urus & Tambah &rarr;</a>
                        </div>
                    </div>

                    <!-- 5. Bahagian / Jabatan -->
                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="h-10 w-10 rounded-xl bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 flex items-center justify-center font-bold">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                    </svg>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300">
                                    {{ $paramCounts['bahagian'] }} Bahagian
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mt-3">Bahagian / Jabatan</h3>
                            <p class="text-xs text-slate-500 mt-1">Hierarki bahagian induk yang dipadankan dengan Pusat Tanggungjawab.</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                            <a href="{{ $urls['bahagian_index'] }}" class="text-xs font-bold text-sky-600 hover:text-sky-700">Urus & Tambah &rarr;</a>
                        </div>
                    </div>

                    <!-- 6. Unit Penempatan -->
                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="h-10 w-10 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300">
                                    {{ $paramCounts['unit'] }} Unit
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mt-3">Unit Penempatan</h3>
                            <p class="text-xs text-slate-500 mt-1">Stesen dan unit perkhidmatan yang diletakkan di bawah setiap bahagian.</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                            <a href="{{ $urls['unit_index'] }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700">Urus & Tambah &rarr;</a>
                        </div>
                    </div>

                    <!-- 7. Jenis Cuti -->
                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="h-10 w-10 rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300">
                                    {{ $paramCounts['cuti'] }} Jenis
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mt-3">Kategori Jenis Cuti</h3>
                            <p class="text-xs text-slate-500 mt-1">Kod singkatan dan takrif cuti (Cuti Rehat, Cuti Sakit, Cuti Bersalin).</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                            <a href="{{ $urls['cuti_index'] }}" class="text-xs font-bold text-rose-600 hover:text-rose-700">Urus & Tambah &rarr;</a>
                        </div>
                    </div>

                    <!-- 8. Tatatertib & Integriti -->
                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="h-10 w-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 flex items-center justify-center font-bold">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300">
                                    {{ $paramCounts['tatatertib'] }} Kod
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mt-3">Parameter Tatatertib</h3>
                            <p class="text-xs text-slate-500 mt-1">Kod Akta, Jenis Hukuman, Kod Kesalahan dan Status Siasatan Tatatertib.</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                            <a href="{{ $urls['tatatertib_index'] }}" class="text-xs font-bold text-slate-700 dark:text-slate-300 hover:text-blue-600">Semak Rekod &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- TAB 3: AUDIT LOG & STATUS SISTEM -->
        @if($activeTab === 'audit')
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- System Info Card -->
                <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm space-y-4">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Status Persekitaran Sistem
                    </h3>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between py-1.5 border-b border-slate-100 dark:border-slate-800">
                            <span class="text-slate-400">Versi PHP:</span>
                            <span class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ phpversion() }}</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100 dark:border-slate-800">
                            <span class="text-slate-400">Rangka Kerja:</span>
                            <span class="font-mono font-bold text-slate-800 dark:text-slate-200">Laravel {{ app()->version() }}</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100 dark:border-slate-800">
                            <span class="text-slate-400">Panel Pentadbiran:</span>
                            <span class="font-mono font-bold text-slate-800 dark:text-slate-200">Filament v3.3.43</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100 dark:border-slate-800">
                            <span class="text-slate-400">Pangkalan Data:</span>
                            <span class="font-mono font-bold text-slate-800 dark:text-slate-200">MySQL (lnpt_training)</span>
                        </div>
                        <div class="flex justify-between py-1.5">
                            <span class="text-slate-400">Zon Masa:</span>
                            <span class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ config('app.timezone') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Recent Audit Log Table -->
                <div class="lg:col-span-2 p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <svg class="h-4 w-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            10 Aktiviti & Audit Keselamatan Terkini
                        </h3>
                        <a href="{{ route('filament.admin.resources.audit-markahs.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">Lihat Semua Log &rarr;</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300">
                            <thead class="text-[10px] uppercase text-slate-400 border-b border-slate-100 dark:border-slate-800">
                                <tr>
                                    <th class="py-2">Tarikh & Masa</th>
                                    <th class="py-2">Pengguna</th>
                                    <th class="py-2">Aksi / Tindakan</th>
                                    <th class="py-2">Jadual / Modul</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono text-[11px]">
                                @forelse($recentAudits as $log)
                                    <tr>
                                        <td class="py-2 text-slate-400">{{ $log->stamp ? date('d/m/Y H:i:s', strtotime($log->stamp)) : '-' }}</td>
                                        <td class="py-2 font-bold text-slate-800 dark:text-slate-200">{{ $log->user_id ?: 'Sistem' }}</td>
                                        <td class="py-2">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $log->event === 'insert' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : ($log->event === 'update' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300') }}">
                                                {{ strtoupper($log->event) }}
                                            </span>
                                        </td>
                                        <td class="py-2 text-slate-500">{{ $log->node }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 text-center text-slate-400">Tiada rekod log terkini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- MODAL SET SEMULA KATA LALUAN -->
    @if($showResetPasswordModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-full bg-amber-100 text-amber-600 dark:bg-amber-950 dark:text-amber-400 flex items-center justify-center font-bold">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Tukar Kata Laluan Pengguna</h3>
                            <p class="text-[11px] text-slate-400">{{ $selectedUserName }}</p>
                        </div>
                    </div>
                    <button wire:click="closeResetPasswordModal" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kata Laluan Baharu</label>
                        <input wire:model="newPassword" type="password" placeholder="Masukkan minimum 6 aksara..." class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5">
                        @error('newPassword') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <p class="text-[11px] text-slate-400">
                        Kata laluan akan dienkripsi dengan selamat (`bcrypt`). Pengguna boleh log masuk dengan segera menggunakan kata laluan baharu ini.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
                    <button wire:click="closeResetPasswordModal" type="button" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                        Batal
                    </button>
                    <button wire:click="saveNewPassword" type="button" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-sm">
                        Simpan Kata Laluan
                    </button>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
