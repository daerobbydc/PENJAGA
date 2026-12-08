<template>
  <div class="min-h-screen bg-slate-100 dark:bg-slate-950 text-slate-900 flex flex-col font-sans print:bg-white print:p-0">
    <!-- Dynamic Print Page Setup -->
    <component :is="'style'">
      @media print {
        @page {
          size: A4 portrait;
          margin: 8mm 10mm;
        }
      }
    </component>

    <!-- ======================================================== -->
    <!-- TOP ACTION BAR (HIDDEN ON PRINT)                         -->
    <!-- ======================================================== -->
    <header class="bg-gradient-to-r from-[#061844] via-[#0a2563] to-[#061844] text-white border-b-2 border-amber-500 sticky top-0 z-40 shadow-md print:hidden">
      <div class="max-w-7xl mx-auto px-4 py-2.5 flex flex-wrap items-center justify-between gap-3">
        <!-- Left: Back & Title -->
        <div class="flex items-center gap-3">
          <Link
            :href="route('schedules.index')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-white/10 hover:bg-white/20 text-white border border-white/15 transition-colors"
          >
            <svg class="w-4 h-4 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali</span>
          </Link>

          <div class="flex items-center gap-2 text-xs">
            <span class="font-black text-white text-sm tracking-tight">Label Amplop Ujian</span>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-500 text-[#061844]">
              {{ examType }}
            </span>
          </div>
        </div>

        <!-- Center: UTS / UAS Switcher + Print Controls -->
        <div class="flex flex-wrap items-center gap-2">
          <!-- UTS / UAS Toggle -->
          <div class="flex items-center bg-[#04102e]/80 p-1 rounded-xl border border-white/15">
            <button
              type="button"
              @click="examType = 'UTS'"
              :class="[
                'px-3 py-1 rounded-lg text-xs font-black transition-all cursor-pointer',
                examType === 'UTS' ? 'bg-amber-500 text-[#061844] shadow-xs' : 'text-slate-300 hover:text-white'
              ]"
            >
              UTS
            </button>
            <button
              type="button"
              @click="examType = 'UAS'"
              :class="[
                'px-3 py-1 rounded-lg text-xs font-black transition-all cursor-pointer',
                examType === 'UAS' ? 'bg-amber-500 text-[#061844] shadow-xs' : 'text-slate-300 hover:text-white'
              ]"
            >
              UAS
            </button>
          </div>

          <!-- Config Toggle Button -->
          <button
            type="button"
            @click="showConfig = !showConfig"
            :class="[
              'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border transition-colors cursor-pointer',
              showConfig
                ? 'bg-blue-600 border-blue-500 text-white'
                : 'bg-white/10 hover:bg-white/20 text-white border-white/15'
            ]"
          >
            <svg class="w-3.5 h-3.5 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Atur KOP &amp; Tanggal</span>
          </button>

          <!-- Print Button -->
          <button
            type="button"
            @click="triggerPrint"
            :disabled="printableLabels.length === 0"
            class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl text-xs font-black bg-amber-500 hover:bg-amber-400 text-[#061844] shadow-sm transition-colors cursor-pointer disabled:opacity-50"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak {{ selectedIds.length > 0 ? `${selectedIds.length} Terpilih` : `Semua (${printableLabels.length})` }}</span>
          </button>
        </div>
      </div>

      <!-- Filter Strip -->
      <div class="bg-[#04102e]/60 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 py-2 flex flex-wrap items-center gap-2 text-xs">
          <!-- Prodi -->
          <select
            v-model="filterProdi"
            class="bg-[#061844] text-slate-100 border border-white/20 rounded-xl px-2.5 py-1.5 text-xs focus:outline-none focus:border-amber-400 cursor-pointer"
          >
            <option value="all">Semua Prodi</option>
            <option v-for="p in prodis" :key="p.id" :value="p.id">
              {{ p.kode }} — {{ p.nama }}
            </option>
          </select>

          <!-- Semester -->
          <select
            v-model="filterSemester"
            class="bg-[#061844] text-slate-100 border border-white/20 rounded-xl px-2.5 py-1.5 text-xs focus:outline-none focus:border-amber-400 cursor-pointer"
          >
            <option value="all">Semua Semester</option>
            <option v-for="s in uniqueSemesters" :key="s" :value="s">Semester {{ s }}</option>
          </select>

          <!-- Sistem Kuliah -->
          <select
            v-model="filterSistem"
            class="bg-[#061844] text-slate-100 border border-white/20 rounded-xl px-2.5 py-1.5 text-xs focus:outline-none focus:border-amber-400 cursor-pointer"
          >
            <option value="all">Semua Sistem</option>
            <option value="1">Pagi (Reguler)</option>
            <option value="2">Sore</option>
            <option value="3">Hybrid</option>
          </select>

          <!-- Kelas -->
          <select
            v-model="filterKelas"
            class="bg-[#061844] text-slate-100 border border-white/20 rounded-xl px-2.5 py-1.5 text-xs focus:outline-none focus:border-amber-400 cursor-pointer"
          >
            <option value="all">Semua Kelas</option>
            <option v-for="k in uniqueClasses" :key="k" :value="k">{{ k }}</option>
          </select>

          <!-- Hari -->
          <select
            v-model="filterHari"
            class="bg-[#061844] text-slate-100 border border-white/20 rounded-xl px-2.5 py-1.5 text-xs focus:outline-none focus:border-amber-400 cursor-pointer"
          >
            <option value="all">Semua Hari</option>
            <option value="1">Senin</option>
            <option value="2">Selasa</option>
            <option value="3">Rabu</option>
            <option value="4">Kamis</option>
            <option value="5">Jum'at</option>
            <option value="6">Sabtu</option>
          </select>

          <!-- Search -->
          <input
            v-model="search"
            type="text"
            placeholder="Cari mata kuliah / dosen..."
            class="flex-1 min-w-[180px] bg-[#061844] text-white placeholder-slate-400 border border-white/20 rounded-xl px-3 py-1.5 text-xs focus:outline-none focus:border-amber-400"
          />

          <!-- Deduplicate toggle -->
          <label class="inline-flex items-center gap-1.5 text-[11px] text-slate-200 bg-white/5 border border-white/15 px-2.5 py-1.5 rounded-xl cursor-pointer">
            <input type="checkbox" v-model="deduplicateMk" class="rounded text-amber-500 focus:ring-0" />
            <span>Gabung MK sama/kelas</span>
          </label>

          <!-- Select All / Clear -->
          <button
            type="button"
            @click="toggleSelectAll"
            class="px-3 py-1.5 rounded-xl text-[11px] font-bold bg-white/10 hover:bg-white/20 text-amber-300 border border-white/15 transition-colors cursor-pointer"
          >
            {{ selectedIds.length === filteredLabels.length && filteredLabels.length > 0 ? 'Batal Pilih Semua' : 'Pilih Semua' }}
          </button>
        </div>
      </div>

      <!-- Collapsible KOP & Date Config Panel -->
      <div v-if="showConfig" class="bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 border-t border-slate-200 dark:border-slate-800 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs">
          <div>
            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Tanggal Mulai Pekan Ujian (Senin)</label>
            <input
              v-model="config.examStartDate"
              type="date"
              class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none"
            />
            <p class="text-[10px] text-slate-400 mt-0.5">Otomatis isi Hari &amp; Tanggal Senin–Sabtu (kosongkan untuk tulis tangan).</p>
          </div>

          <div>
            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Teks Periode Ujian</label>
            <input
              v-model="config.periodeText"
              type="text"
              placeholder="GANJIL 2026 - 2027"
              class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none"
            />
          </div>

          <div>
            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Nomor SK Institusi</label>
            <input
              v-model="config.skText"
              type="text"
              placeholder="SK Mendiknas No. 15/D/O/1999"
              class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none"
            />
          </div>

          <div>
            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Alamat Kampus di KOP</label>
            <input
              v-model="config.alamat"
              type="text"
              placeholder="Komplek Bonakarta Blok B07 Jl. S.A Tirtayasa No. 49, Kota Cilegon"
              class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none"
            />
          </div>

          <div class="space-y-2">
            <div>
              <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Label per Halaman A4</label>
              <select
                v-model="config.perPage"
                class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none"
              >
                <option :value="3">3 Label / Halaman A4</option>
                <option :value="4">4 Label / Halaman A4</option>
              </select>
            </div>
            <div class="flex flex-wrap items-center gap-3 pt-0.5">
              <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" v-model="config.showRoomTime" class="rounded text-blue-600 focus:ring-0" />
                <span class="font-semibold text-slate-700 dark:text-slate-300">Ruang &amp; Jam</span>
              </label>
              <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" v-model="config.showQrCode" class="rounded text-blue-600 focus:ring-0" />
                <span class="font-semibold text-slate-700 dark:text-slate-300">QR Absen</span>
              </label>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- ======================================================== -->
    <!-- PRINTABLE LABELS CANVAS                                  -->
    <!-- ======================================================== -->
    <main class="flex-1 py-6 px-4 print:p-0 print:m-0">
      <div v-if="filteredLabels.length === 0" class="max-w-2xl mx-auto bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-10 text-center shadow-xs print:hidden">
        <div class="text-3xl mb-2">🏷️</div>
        <h3 class="text-sm font-black text-slate-900 dark:text-white">Tidak ada jadwal yang sesuai filter</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Ubah filter prodi, semester, atau kata kunci pencarian.</p>
      </div>

      <!-- Pages Wrapper -->
      <div v-else class="max-w-[210mm] mx-auto space-y-5 print:space-y-0 print:max-w-full">
        <!-- Info Bar on Screen -->
        <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 px-1 print:hidden">
          <span>
            Menampilkan <strong class="text-slate-800 dark:text-white">{{ filteredLabels.length }}</strong> label
            <span v-if="selectedIds.length > 0" class="text-blue-600 dark:text-amber-400 font-bold">
              ({{ selectedIds.length }} dipilih untuk dicetak)
            </span>
          </span>
          <span>Siap cetak A4 Portrait ({{ config.perPage }} label/halaman) — potong sepanjang garis tepi</span>
        </div>

        <!-- Render by Page Chunks for Clean Page Breaks -->
        <div
          v-for="(chunk, pageIdx) in pagedLabels"
          :key="'page-' + pageIdx"
          :class="[
            'bg-white text-black shadow-lg border border-slate-200 p-5 sm:p-7 space-y-4 print:shadow-none print:border-none print:p-0',
            pageIdx < pagedLabels.length - 1 ? 'print:break-after-page' : ''
          ]"
        >
          <div
            v-for="item in chunk"
            :key="item.id"
            :class="[
              'relative group break-inside-avoid transition-opacity',
              selectedIds.length > 0 && !selectedIds.includes(item.id) ? 'opacity-40 print:hidden' : ''
            ]"
          >
            <!-- Selection Checkbox (Screen Only) -->
            <label
              class="absolute -left-2 -top-2 z-20 bg-white border border-slate-300 rounded-lg px-2 py-1 shadow-xs flex items-center gap-1.5 text-[10px] font-bold text-slate-700 cursor-pointer print:hidden hover:border-blue-500"
              title="Centang untuk memilih label tertentu saja saat cetak"
            >
              <input
                type="checkbox"
                :value="item.id"
                v-model="selectedIds"
                class="rounded text-[#061844] focus:ring-0"
              />
              <span class="font-mono">{{ item.nama_kelas }}</span>
            </label>

            <!-- ========================================== -->
            <!-- EXACT ENVELOPE LABEL BOX (MATCHING PHOTO)  -->
            <!-- ========================================== -->
            <div class="border border-slate-900 bg-white text-slate-950 px-5 py-3.5">
              <!-- KOP Header -->
              <div class="flex items-center gap-4 pb-2 border-b border-slate-900">
                <!-- Logo -->
                <div class="w-14 h-14 shrink-0 flex items-center justify-center">
                  <img
                    v-if="$page.props.app_setting?.logo_url"
                    :src="$page.props.app_setting.logo_url"
                    alt="Logo"
                    class="w-14 h-14 object-contain"
                  />
                  <svg v-else class="w-14 h-14" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="50" r="48" fill="#facc15" stroke="#ca8a04" stroke-width="2" />
                    <circle cx="50" cy="50" r="41" fill="#1e3a8a" stroke="#ca8a04" stroke-width="1.5" />
                    <circle cx="50" cy="50" r="29" fill="#ffffff" />
                    <polygon points="50,28 67,52 33,52" fill="#1e40af" />
                    <polygon points="50,28 59,52 41,52" fill="#3b82f6" />
                    <circle cx="50" cy="36" r="4" fill="#f59e0b" />
                    <path d="M30 52 Q40 48 50 52 Q60 56 70 52 L70 65 Q60 61 50 65 Q40 69 30 65 Z" fill="#0284c7" />
                    <path d="M30 58 Q40 54 50 58 Q60 62 70 58 L70 68 Q60 64 50 68 Q40 72 30 68 Z" fill="#0369a1" />
                    <rect x="42" y="68" width="16" height="5" rx="1" fill="#eab308" stroke="#ca8a04" stroke-width="0.5" />
                  </svg>
                </div>

                <!-- Institution Text -->
                <div class="flex-1 min-w-0 leading-tight">
                  <div class="text-xl font-black tracking-wide uppercase">
                    <span class="text-[#1d4ed8]">{{ ptFirstWord }}</span>
                    <span v-if="ptRestWords" class="text-[#ea580c] ml-1.5">{{ ptRestWords }}</span>
                  </div>
                  <div class="text-[9.5px] font-semibold text-[#1d4ed8] mt-0.5 leading-snug">
                    {{ prodiListText }}
                  </div>
                  <div class="text-[10px] font-extrabold text-[#1e3a8a] mt-0.5">
                    {{ config.skText }}
                  </div>
                  <div class="text-[9.5px] font-medium text-[#1d4ed8] mt-0.5">
                    {{ config.alamat }}
                  </div>
                </div>
              </div>

              <!-- Exam Title -->
              <div class="text-center font-bold text-[12px] tracking-wide uppercase py-2 text-slate-900">
                {{ examType === 'UTS' ? 'UJIAN TENGAH SEMESTER' : 'UJIAN AKHIR SEMESTER' }} {{ config.periodeText }}
              </div>

              <!-- 2-Column Metadata Grid + Optional QR Code -->
              <div class="flex items-end justify-between gap-3 pb-1">
                <div class="flex-1 grid grid-cols-12 gap-x-4 gap-y-1.5 text-[11px]">
                  <!-- Left Column (7 cols) -->
                  <div class="col-span-7 space-y-1.5">
                    <div class="flex items-start">
                      <span class="w-24 shrink-0 font-medium text-slate-800">Mata Kuliah</span>
                      <span class="w-3 shrink-0 font-medium">:</span>
                      <span class="font-semibold text-slate-950 leading-snug">{{ item.mata_kuliah }}</span>
                    </div>
                    <div class="flex items-start">
                      <span class="w-24 shrink-0 font-medium text-slate-800">Hari Tanggal</span>
                      <span class="w-3 shrink-0 font-medium">:</span>
                      <span class="font-medium text-slate-900">{{ formatExamDate(item.hari, item.hari_nama) }}</span>
                    </div>
                    <div class="flex items-start">
                      <span class="w-24 shrink-0 font-medium text-slate-800">Jurusan</span>
                      <span class="w-3 shrink-0 font-medium">:</span>
                      <span class="font-medium text-slate-900">{{ item.jurusan }}</span>
                    </div>
                  </div>

                  <!-- Right Column (5 cols) -->
                  <div class="col-span-5 space-y-1.5">
                    <div class="flex items-start">
                      <span class="w-20 shrink-0 font-medium text-slate-800">Dosen</span>
                      <span class="w-3 shrink-0 font-medium">:</span>
                      <span class="font-semibold text-slate-950 leading-snug">{{ item.dosen }}</span>
                    </div>
                    <div class="flex items-start">
                      <span class="w-20 shrink-0 font-medium text-slate-800">Semester</span>
                      <span class="w-3 shrink-0 font-medium">:</span>
                      <span class="font-medium text-slate-900">{{ item.semester_text }}</span>
                    </div>
                    <div v-if="config.showRoomTime" class="flex items-start">
                      <span class="w-20 shrink-0 font-medium text-slate-800">Ruang / Jam</span>
                      <span class="w-3 shrink-0 font-medium">:</span>
                      <span class="font-medium text-slate-900">{{ item.ruangan }} ({{ item.jam_mulai }}–{{ item.jam_selesai }})</span>
                    </div>
                  </div>
                </div>

                <!-- QR Code Absen Pengawas (Sesuai UTS / UAS & MK) -->
                <div v-if="config.showQrCode && qrMap[item.id]" class="shrink-0 flex flex-col items-center text-center pl-2 border-l border-slate-200">
                  <img
                    :src="qrMap[item.id]"
                    :alt="`QR ${examType} ${item.mata_kuliah}`"
                    class="w-14 h-14 block"
                  />
                  <span class="text-[7px] font-bold uppercase tracking-tight text-slate-600 leading-tight mt-0.5">
                    Absen {{ examType }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, reactive, computed, watch, onMounted } from 'vue';
import QRCode from 'qrcode';

const props = defineProps({
  labels: {
    type: Array,
    default: () => [],
  },
  prodis: {
    type: Array,
    default: () => [],
  },
  periodeInfo: {
    type: Object,
    default: () => ({}),
  },
  filters: {
    type: Object,
    default: () => ({}),
  },
});

const page = usePage();

// Screen state
const examType = ref('UTS'); // 'UTS' or 'UAS'
const showConfig = ref(false);
const deduplicateMk = ref(true);
const selectedIds = ref([]);

// Filters
const filterProdi = ref(props.filters?.prodi_id && props.filters.prodi_id !== 'all' ? Number(props.filters.prodi_id) : 'all');
const filterSemester = ref('all');
const filterSistem = ref('all');
const filterKelas = ref('all');
const filterHari = ref('all');
const search = ref('');

// Config persisted in localStorage
const config = reactive({
  examStartDate: '',
  periodeText: props.periodeInfo?.ujian_suffix || 'GANJIL 2026 - 2027',
  skText: 'SK Mendiknas No. 15/D/O/1999',
  alamat: page.props.app_setting?.alamat || 'Komplek Bonakarta Blok B07 Jl. S.A Tirtayasa No. 49, Kota Cilegon',
  perPage: 3,
  showRoomTime: false,
  showQrCode: true,
});

const qrMap = reactive({});

watch(config, (val) => {
  try {
    localStorage.setItem('label_ujian_config', JSON.stringify(val));
  } catch (e) {}
}, { deep: true });

// Dynamic Institution Header Split (e.g. "POLITEKNIK" + "KRAKATAU")
const ptFullName = computed(() => (page.props.app_setting?.nama_pt || 'POLITEKNIK KRAKATAU').trim());
const ptFirstWord = computed(() => ptFullName.value.split(' ')[0] || 'POLITEKNIK');
const ptRestWords = computed(() => ptFullName.value.split(' ').slice(1).join(' '));

const prodiListText = computed(() => {
  if (!props.prodis || props.prodis.length === 0) {
    return 'Bisnis Digital | Manajemen Relasi Industri | Teknologi Rekayasa Elektrikal Mekanik | Teknologi Rekayasa Perangkat Lunak';
  }
  return props.prodis.map(p => p.nama).join(' | ');
});

const uniqueSemesters = computed(() => {
  const set = new Set(props.labels.map(l => l.semester));
  return Array.from(set).sort((a, b) => a - b);
});

const uniqueClasses = computed(() => {
  const set = new Set(props.labels.map(l => l.nama_kelas));
  return Array.from(set).sort();
});

const filteredLabels = computed(() => {
  let list = props.labels.filter((item) => {
    if (filterProdi.value !== 'all' && Number(item.prodi_id) !== Number(filterProdi.value)) return false;
    if (filterSemester.value !== 'all' && Number(item.semester) !== Number(filterSemester.value)) return false;
    if (filterSistem.value !== 'all' && Number(item.sistem_kuliah_id) !== Number(filterSistem.value)) return false;
    if (filterKelas.value !== 'all' && item.nama_kelas !== filterKelas.value) return false;
    if (filterHari.value !== 'all' && Number(item.hari) !== Number(filterHari.value)) return false;

    if (search.value.trim()) {
      const q = search.value.trim().toLowerCase();
      const hay = `${item.mata_kuliah} ${item.dosen} ${item.nama_kelas} ${item.jurusan}`.toLowerCase();
      if (!hay.includes(q)) return false;
    }
    return true;
  });

  if (deduplicateMk.value) {
    const seen = new Set();
    list = list.filter((item) => {
      const key = `${item.prodi_id}_${item.nama_kelas}_${item.mata_kuliah}_${item.dosen}`;
      if (seen.has(key)) return false;
      seen.add(key);
      return true;
    });
  }

  return list;
});

const generateQrCodes = async () => {
  if (!config.showQrCode) return;
  const list = filteredLabels.value;
  for (const item of list) {
    const url = route('pengawas-ujian.public', {
      jenis_ujian: examType.value,
      jadwal_id: item.id,
    });
    try {
      qrMap[item.id] = await QRCode.toDataURL(url, {
        width: 140,
        margin: 1,
        color: {
          dark: '#061844',
          light: '#ffffff',
        },
      });
    } catch (e) {}
  }
};

onMounted(() => {
  try {
    const saved = localStorage.getItem('label_ujian_config');
    if (saved) {
      const parsed = JSON.parse(saved);
      if (parsed.skText) config.skText = parsed.skText;
      if (parsed.alamat) config.alamat = parsed.alamat;
      if (parsed.perPage) config.perPage = parsed.perPage;
      if (typeof parsed.showRoomTime === 'boolean') config.showRoomTime = parsed.showRoomTime;
      if (typeof parsed.showQrCode === 'boolean') config.showQrCode = parsed.showQrCode;
      if (parsed.examStartDate) config.examStartDate = parsed.examStartDate;
    }
  } catch (e) {}
  generateQrCodes();
});

watch([examType, () => config.showQrCode, filteredLabels], () => {
  generateQrCodes();
});

const printableLabels = computed(() => {
  if (selectedIds.value.length > 0) {
    return filteredLabels.value.filter(l => selectedIds.value.includes(l.id));
  }
  return filteredLabels.value;
});

const pagedLabels = computed(() => {
  const size = Number(config.perPage) || 3;
  // On screen, show all filtered labels (with selected/unselected opacity); on print, chunk printableLabels
  const source = filteredLabels.value;
  const chunks = [];
  for (let i = 0; i < source.length; i += size) {
    chunks.push(source.slice(i, i + size));
  }
  return chunks;
});

const toggleSelectAll = () => {
  if (selectedIds.value.length === filteredLabels.value.length && filteredLabels.value.length > 0) {
    selectedIds.value = [];
  } else {
    selectedIds.value = filteredLabels.value.map(l => l.id);
  }
};

const monthNames = [
  'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];

const formatExamDate = (hariNum, hariNama) => {
  if (!config.examStartDate || !hariNum || hariNum < 1) {
    return '';
  }
  const parts = config.examStartDate.split('-').map(Number);
  if (parts.length !== 3) return '';
  const date = new Date(parts[0], parts[1] - 1, parts[2]);
  date.setDate(date.getDate() + (hariNum - 1));
  return `${hariNama}, ${date.getDate()} ${monthNames[date.getMonth()]} ${date.getFullYear()}`;
};

const triggerPrint = () => {
  window.print();
};
</script>
