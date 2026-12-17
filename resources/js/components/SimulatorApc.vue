<template>
  <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-800 p-6 md:p-8 transition-all">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 border-b border-gray-100 dark:border-gray-800 gap-4">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400 text-xs font-semibold uppercase tracking-wider mb-2">
          <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
          Vue 3 Reactive Simulator
        </div>
        <h2 class="text-2xl font-black text-gray-900 dark:text-white tracking-tight">
          Simulator & Kalkulator Saringan APC
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
          Uji kelayakan calon Anugerah Perkhidmatan Cemerlang secara interaktif berasaskan 6 kriteria pekeliling PPSM.
        </p>
      </div>

      <!-- Quick Preset Buttons -->
      <div class="flex flex-wrap items-center gap-2">
        <button
          @click="applyPreset('cemerlang')"
          type="button"
          class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 transition"
        >
          Preset Cemerlang (Layak)
        </button>
        <button
          @click="applyPreset('tatatertib')"
          type="button"
          class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800 hover:bg-rose-100 transition"
        >
          Preset Ada Tatatertib
        </button>
        <button
          @click="applyPreset('apc_prev')"
          type="button"
          class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800 hover:bg-amber-100 transition"
        >
          Preset Penerima Baru (< 3 Thn)
        </button>
        <button
          @click="resetForm"
          type="button"
          class="px-3 py-1.5 text-xs font-medium rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition"
        >
          Set Semula
        </button>
      </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-6">
      <!-- Left Column: Inputs & Score Sliders (7 cols) -->
      <div class="lg:col-span-7 space-y-6">
        <!-- Maklumat Pegawai -->
        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-5 border border-gray-100 dark:border-gray-800 space-y-4">
          <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            1. Maklumat Simulasi Pegawai
          </h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Nama Pegawai</label>
              <input
                v-model="pegawai.nama"
                type="text"
                placeholder="Cth: Dr. Ahmad Khairi"
                class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none"
              />
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Gred / Jawatan</label>
              <input
                v-model="pegawai.gred"
                type="text"
                placeholder="Cth: Pegawai Perubatan UD52"
                class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none"
              />
            </div>
          </div>
        </div>

        <!-- Markah Penilaian (PPP & PPK) Sliders -->
        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-5 border border-gray-100 dark:border-gray-800 space-y-5">
          <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
            <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            2. Markah Penilaian Tahunan (LNPT)
          </h3>

          <!-- Markah PPP -->
          <div>
            <div class="flex justify-between items-center mb-1.5">
              <label class="text-xs font-bold text-gray-700 dark:text-gray-300">Markah PPP (Penilai 1)</label>
              <span class="text-sm font-black font-mono px-2 py-0.5 rounded bg-blue-100 dark:bg-blue-900/60 text-blue-700 dark:text-blue-300">
                {{ markahP1 }}%
              </span>
            </div>
            <input
              v-model.number="markahP1"
              type="range"
              min="0"
              max="100"
              step="0.5"
              class="w-full accent-blue-600 cursor-pointer h-2 bg-gray-200 dark:bg-gray-700 rounded-lg"
            />
          </div>

          <!-- Markah PPK -->
          <div>
            <div class="flex justify-between items-center mb-1.5">
              <label class="text-xs font-bold text-gray-700 dark:text-gray-300">Markah PPK (Penilai 2)</label>
              <span class="text-sm font-black font-mono px-2 py-0.5 rounded bg-indigo-100 dark:bg-indigo-900/60 text-indigo-700 dark:text-indigo-300">
                {{ markahP2 }}%
              </span>
            </div>
            <input
              v-model.number="markahP2"
              type="range"
              min="0"
              max="100"
              step="0.5"
              class="w-full accent-indigo-600 cursor-pointer h-2 bg-gray-200 dark:bg-gray-700 rounded-lg"
            />
          </div>

          <!-- Purata Score Display -->
          <div class="pt-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <div>
              <span class="text-xs text-gray-500 dark:text-gray-400 font-medium">Markah Purata LNPT</span>
              <div class="text-2xl font-black text-gray-900 dark:text-white font-mono">
                {{ purata.toFixed(2) }}%
              </div>
            </div>
            <div>
              <span
                class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide inline-block"
                :class="tahapPrestasiClass"
              >
                {{ tahapPrestasiLabel }}
              </span>
            </div>
          </div>
        </div>

        <!-- 6 Syarat Kelayakan Pekeliling -->
        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-5 border border-gray-100 dark:border-gray-800 space-y-4">
          <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            3. Semakan 6 Syarat Pekeliling Perkhidmatan
          </h3>

          <div class="space-y-3">
            <!-- Syarat 1: Markah >= 85 -->
            <label class="flex items-start gap-3 p-2.5 rounded-lg border transition cursor-pointer" :class="purata >= 85 ? 'bg-emerald-50/60 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900' : 'bg-rose-50/60 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900'">
              <input type="checkbox" :checked="purata >= 85" disabled class="mt-1 rounded text-emerald-600" />
              <div class="text-xs">
                <span class="font-bold text-gray-900 dark:text-white">Syarat 1: Markah LNPT Mencapai 85% dan Ke Atas</span>
                <p class="text-gray-500 dark:text-gray-400 mt-0.5">Semasa: {{ purata.toFixed(2) }}% ({{ purata >= 85 ? 'Memenuhi Syarat' : 'Tidak Mencapai 85%' }})</p>
              </div>
            </label>

            <!-- Syarat 2: Tatatertib -->
            <label class="flex items-start gap-3 p-2.5 rounded-lg border transition cursor-pointer" :class="syarat.bebasTatatertib ? 'bg-emerald-50/60 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900' : 'bg-rose-50/60 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900'">
              <input type="checkbox" v-model="syarat.bebasTatatertib" class="mt-1 rounded text-emerald-600 focus:ring-emerald-500" />
              <div class="text-xs">
                <span class="font-bold text-gray-900 dark:text-white">Syarat 2: Bebas Daripada Sebarang Tindakan Tatatertib</span>
                <p class="text-gray-500 dark:text-gray-400 mt-0.5">Tiada surat pertuduhan, amaran, atau hukuman tatatertib berkuat kuasa.</p>
              </div>
            </label>

            <!-- Syarat 3: Tapisan Keselamatan -->
            <label class="flex items-start gap-3 p-2.5 rounded-lg border transition cursor-pointer" :class="syarat.lulusTapisan ? 'bg-emerald-50/60 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900' : 'bg-rose-50/60 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900'">
              <input type="checkbox" v-model="syarat.lulusTapisan" class="mt-1 rounded text-emerald-600 focus:ring-emerald-500" />
              <div class="text-xs">
                <span class="font-bold text-gray-900 dark:text-white">Syarat 3: Lulus Tapisan Keselamatan (KPKK / CGSO)</span>
                <p class="text-gray-500 dark:text-gray-400 mt-0.5">Mempunyai rekod tapisan keselamatan yang disahkan bersih.</p>
              </div>
            </label>

            <!-- Syarat 4: Pengisytiharan Harta -->
            <label class="flex items-start gap-3 p-2.5 rounded-lg border transition cursor-pointer" :class="syarat.isytiharHarta ? 'bg-emerald-50/60 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900' : 'bg-rose-50/60 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900'">
              <input type="checkbox" v-model="syarat.isytiharHarta" class="mt-1 rounded text-emerald-600 focus:ring-emerald-500" />
              <div class="text-xs">
                <span class="font-bold text-gray-900 dark:text-white">Syarat 4: Pengisytiharan Harta Masih Sah (< 5 Tahun)</span>
                <p class="text-gray-500 dark:text-gray-400 mt-0.5">Telah mengisytiharkan harta dan diluluskan dalam tempoh 5 tahun terkini.</p>
              </div>
            </label>

            <!-- Syarat 5: Tempoh Selang APC -->
            <label class="flex items-start gap-3 p-2.5 rounded-lg border transition cursor-pointer" :class="syarat.selangApc ? 'bg-emerald-50/60 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900' : 'bg-rose-50/60 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900'">
              <input type="checkbox" v-model="syarat.selangApc" class="mt-1 rounded text-emerald-600 focus:ring-emerald-500" />
              <div class="text-xs">
                <span class="font-bold text-gray-900 dark:text-white">Syarat 5: Tidak Menerima APC Dalam 3 Tahun Lepas</span>
                <p class="text-gray-500 dark:text-gray-400 mt-0.5">Tempoh rehat minimum 3 tahun perkhidmatan sebelum layak dicalonkan semula.</p>
              </div>
            </label>

            <!-- Syarat 6: Tempoh Perkhidmatan -->
            <label class="flex items-start gap-3 p-2.5 rounded-lg border transition cursor-pointer" :class="syarat.genapSetahun ? 'bg-emerald-50/60 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900' : 'bg-rose-50/60 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900'">
              <input type="checkbox" v-model="syarat.genapSetahun" class="mt-1 rounded text-emerald-600 focus:ring-emerald-500" />
              <div class="text-xs">
                <span class="font-bold text-gray-900 dark:text-white">Syarat 6: Genap Tempoh Berkhidmat Sekurang-kurangnya 1 Tahun</span>
                <p class="text-gray-500 dark:text-gray-400 mt-0.5">Berkhidmat genap 12 bulan sepanjang tahun penilaian berkenaan.</p>
              </div>
            </label>
          </div>
        </div>
      </div>

      <!-- Right Column: Decision Card & Executive Summary (5 cols) -->
      <div class="lg:col-span-5 space-y-6">
        <!-- Keputusan Panel Saringan Box -->
        <div
          class="rounded-2xl p-6 text-white shadow-xl transition-all border"
          :class="isEligible ? 'bg-gradient-to-br from-emerald-600 to-teal-800 border-emerald-500' : 'bg-gradient-to-br from-rose-600 to-red-900 border-rose-500'"
        >
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full flex items-center justify-center bg-white/20 backdrop-blur-sm">
              <svg v-if="isEligible" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <svg v-else class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <div>
              <span class="text-xs uppercase tracking-wider text-white/80 font-bold">Keputusan Saringan Automatik</span>
              <h4 class="text-xl font-black">
                {{ isEligible ? 'LAYAK DIPERAKUKAN' : 'TIDAK MEMENUHI SYARAT' }}
              </h4>
            </div>
          </div>

          <p class="text-sm text-white/90 leading-relaxed mb-4">
            {{ isEligible
              ? 'Pegawai memenuhi kesemua 6 kriteria kelayakan mandatori dan layak dikemukakan ke persidangan Panel Pembangunan Sumber Manusia (PPSM) bagi kuota Anugerah Perkhidmatan Cemerlang.'
              : 'Pegawai tidak melepasi satu atau lebih kriteria mandatori pekeliling. Sila semak senarai ketidakpatuhan di bawah.'
            }}
          </p>

          <!-- Syarat yang gagal jika ada -->
          <div v-if="failedConditions.length > 0" class="mt-4 pt-4 border-t border-white/20">
            <span class="text-xs font-bold uppercase tracking-wide text-white/80 block mb-2">Kriteria Gagal ({{ failedConditions.length }}):</span>
            <ul class="space-y-1.5 text-xs text-white/95">
              <li v-for="(cond, idx) in failedConditions" :key="idx" class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                <span>{{ cond }}</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- Ringkasan Eksekutif -->
        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-5 border border-gray-100 dark:border-gray-800 space-y-3">
          <h4 class="text-xs font-bold text-gray-900 dark:text-white uppercase tracking-wider">
            Ringkasan Skor Saringan
          </h4>

          <div class="space-y-2 text-xs">
            <div class="flex justify-between py-1.5 border-b border-gray-200 dark:border-gray-700">
              <span class="text-gray-500 dark:text-gray-400">Pegawai:</span>
              <span class="font-bold text-gray-900 dark:text-white">{{ pegawai.nama || '-' }}</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-gray-200 dark:border-gray-700">
              <span class="text-gray-500 dark:text-gray-400">Jawatan:</span>
              <span class="font-bold text-gray-900 dark:text-white">{{ pegawai.gred || '-' }}</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-gray-200 dark:border-gray-700">
              <span class="text-gray-500 dark:text-gray-400">Markah Purata LNPT:</span>
              <span class="font-bold font-mono" :class="purata >= 85 ? 'text-emerald-600' : 'text-rose-600'">
                {{ purata.toFixed(2) }}%
              </span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-gray-200 dark:border-gray-700">
              <span class="text-gray-500 dark:text-gray-400">Skor Kepatuhan Syarat:</span>
              <span class="font-bold text-gray-900 dark:text-white">{{ passedCount }} / 6 Syarat</span>
            </div>
          </div>

          <button
            @click="copySummary"
            type="button"
            class="w-full mt-4 flex items-center justify-center gap-2 py-2 px-4 rounded-lg bg-gray-900 dark:bg-white text-white dark:text-gray-900 text-xs font-bold hover:bg-gray-800 dark:hover:bg-gray-100 transition shadow-sm"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
            </svg>
            {{ copied ? 'Disalin ke Papan Keratan!' : 'Salin Laporan Simulasi' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const pegawai = ref({
  nama: 'MOHAMED FAIZAL BIN OMAR',
  gred: 'Pegawai Teknologi Maklumat F44',
})

const markahP1 = ref(88.0)
const markahP2 = ref(91.0)
const copied = ref(false)

const syarat = ref({
  bebasTatatertib: true,
  lulusTapisan: true,
  isytiharHarta: true,
  selangApc: true,
  genapSetahun: true,
})

const purata = computed(() => {
  const p1 = Number(markahP1.value) || 0
  const p2 = Number(markahP2.value) || 0
  if (p1 > 0 && p2 > 0) return (p1 + p2) / 2
  return p1 || p2 || 0
})

const tahapPrestasiLabel = computed(() => {
  if (purata.value >= 85) return 'Cemerlang (Layak Asas APC)'
  if (purata.value >= 75) return 'Baik'
  if (purata.value >= 65) return 'Memuaskan'
  return 'Kurang Memuaskan'
})

const tahapPrestasiClass = computed(() => {
  if (purata.value >= 85) return 'bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300'
  if (purata.value >= 75) return 'bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-300'
  if (purata.value >= 65) return 'bg-amber-100 dark:bg-amber-900/60 text-amber-800 dark:text-amber-300'
  return 'bg-rose-100 dark:bg-rose-900/60 text-rose-800 dark:text-rose-300'
})

const failedConditions = computed(() => {
  const failed = []
  if (purata.value < 85) failed.push('Markah purata LNPT kurang daripada 85% (semasa: ' + purata.value.toFixed(2) + '%)')
  if (!syarat.value.bebasTatatertib) failed.push('Terdapat rekod hukuman / tindakan tatatertib')
  if (!syarat.value.lulusTapisan) failed.push('Tapisan keselamatan KPKK / CGSO belum disahkan bersih')
  if (!syarat.value.isytiharHarta) failed.push('Pengisytiharan harta telah melebihi tempoh 5 tahun')
  if (!syarat.value.selangApc) failed.push('Belum melepasi tempoh rehat minimum 3 tahun penerimaan APC terdahulu')
  if (!syarat.value.genapSetahun) failed.push('Tempoh perkhidmatan tidak genap 1 tahun dalam tahun dinilai')
  return failed
})

const passedCount = computed(() => 6 - failedConditions.value.length)
const isEligible = computed(() => failedConditions.value.length === 0)

function applyPreset(type) {
  if (type === 'cemerlang') {
    markahP1.value = 90
    markahP2.value = 92
    syarat.value.bebasTatatertib = true
    syarat.value.lulusTapisan = true
    syarat.value.isytiharHarta = true
    syarat.value.selangApc = true
    syarat.value.genapSetahun = true
  } else if (type === 'tatatertib') {
    markahP1.value = 87
    markahP2.value = 89
    syarat.value.bebasTatatertib = false
    syarat.value.lulusTapisan = true
    syarat.value.isytiharHarta = true
    syarat.value.selangApc = true
    syarat.value.genapSetahun = true
  } else if (type === 'apc_prev') {
    markahP1.value = 92
    markahP2.value = 94
    syarat.value.bebasTatatertib = true
    syarat.value.lulusTapisan = true
    syarat.value.isytiharHarta = true
    syarat.value.selangApc = false
    syarat.value.genapSetahun = true
  }
}

function resetForm() {
  markahP1.value = 80
  markahP2.value = 80
  syarat.value.bebasTatatertib = true
  syarat.value.lulusTapisan = true
  syarat.value.isytiharHarta = true
  syarat.value.selangApc = true
  syarat.value.genapSetahun = true
}

function copySummary() {
  const text = `=== HASIL SIMULASI KELAYAKAN APC (e-Prestasi) ===\n` +
    `Nama: ${pegawai.value.nama || '-'}\n` +
    `Gred: ${pegawai.value.gred || '-'}\n` +
    `Markah PPP: ${markahP1.value}%\n` +
    `Markah PPK: ${markahP2.value}%\n` +
    `Purata LNPT: ${purata.value.toFixed(2)}%\n` +
    `Status Kelayakan: ${isEligible.value ? 'LAYAK DIPERAKUKAN SEBAGAI CALON APC' : 'TIDAK LAYAK'}\n` +
    `Syarat Dipenuhi: ${passedCount.value}/6\n` +
    (failedConditions.value.length ? `Ketidakpatuhan: \n - ${failedConditions.value.join('\n - ')}\n` : '')

  navigator.clipboard.writeText(text).then(() => {
    copied.value = true
    setTimeout(() => { copied.value = false }, 2500)
  })
}
</script>
