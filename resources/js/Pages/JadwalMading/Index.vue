<template>
  <div class="min-h-screen bg-slate-100 dark:bg-slate-950 text-slate-900 flex flex-col font-sans print:bg-white print:p-0">
    <!-- Dynamic Print Orientation Style -->
    <component :is="'style'">
      @media print {
        @page {
          size: A4 {{ paperOrientation }};
          margin: 6mm 8mm;
        }
      }
    </component>

    <!-- Top Action Bar (Hidden on Print) -->
    <header class="bg-gradient-to-r from-[#061844] via-[#0a2563] to-[#061844] text-white border-b-2 border-amber-500 sticky top-0 z-40 shadow-md print:hidden">
      <div class="max-w-7xl mx-auto px-4 py-2.5 flex flex-wrap items-center justify-between gap-3">
        <!-- Left: Back & Title -->
        <div class="flex items-center gap-3">
          <Link
            :href="route('timetable.index')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-white/10 hover:bg-white/20 text-white border border-white/15 transition-colors"
          >
            <svg class="w-4 h-4 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Timetable</span>
          </Link>

          <div class="hidden md:flex items-center gap-2 text-xs">
            <span class="text-slate-300">Jadwal Kuliah</span>
            <span class="text-slate-500">/</span>
            <span class="font-bold text-white flex items-center gap-1.5">
              <span>Daftar Mata Kuliah Siap Cetak (Mading)</span>
              <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-500 text-[#061844]">
                Siap Tempel
              </span>
            </span>
          </div>
        </div>

        <!-- Center: Filters (Prodi, Semester, Kelas) -->
        <div class="flex flex-wrap items-center gap-2">
          <!-- Filter Prodi -->
          <div class="flex items-center gap-1.5">
            <span class="text-xs text-slate-300 hidden lg:inline">Prodi:</span>
            <select
              v-model="filterProdi"
              @change="applyFilter"
              class="bg-slate-800 text-slate-100 border border-slate-700 rounded-lg text-xs px-2.5 py-1.5 focus:outline-none focus:border-blue-400 max-w-[200px] truncate cursor-pointer"
            >
              <option value="all">Semua Program Studi</option>
              <option v-for="p in prodis" :key="p.id" :value="p.id">
                {{ p.jenjang ? p.jenjang + ' ' : '' }}{{ p.nama }}
              </option>
            </select>
          </div>

          <!-- Filter Sistem Kuliah -->
          <div class="flex items-center gap-1.5">
            <span class="text-xs text-slate-300 hidden sm:inline">Sistem:</span>
            <select
              v-model="filterSistem"
              @change="applyFilter"
              class="bg-slate-800 text-slate-100 border border-slate-700 rounded-lg text-xs px-2.5 py-1.5 focus:outline-none focus:border-blue-400 cursor-pointer"
            >
              <option value="all">Semua Sistem</option>
              <option value="1">Reguler (Pagi)</option>
              <option value="2">Reguler Sore</option>
              <option value="3">Hybrid</option>
            </select>
          </div>

          <!-- Filter Semester -->
          <div class="flex items-center gap-1.5">
            <span class="text-xs text-slate-300 hidden lg:inline">Semester:</span>
            <select
              v-model="filterSemester"
              @change="applyFilter"
              class="bg-slate-800 text-slate-100 border border-slate-700 rounded-lg text-xs px-2.5 py-1.5 focus:outline-none focus:border-blue-400 cursor-pointer"
            >
              <option value="all">Semua Smt</option>
              <option v-for="smt in uniqueSemesters" :key="smt" :value="smt">
                Semester {{ smt }}
              </option>
            </select>
          </div>

          <!-- Filter Kelas -->
          <div class="flex items-center gap-1.5">
            <span class="text-xs text-slate-300 hidden lg:inline">Kelas:</span>
            <select
              v-model="filterKelas"
              @change="applyFilter"
              class="bg-slate-800 text-slate-100 border border-slate-700 rounded-lg text-xs px-2.5 py-1.5 focus:outline-none focus:border-blue-400 max-w-[130px] truncate cursor-pointer"
            >
              <option value="all">Semua Kelas</option>
              <option v-for="kls in uniqueClasses" :key="kls" :value="kls">
                Kelas {{ kls }}
              </option>
            </select>
          </div>

          <!-- Toggle Paper Orientation: Portrait vs Landscape -->
          <div class="flex items-center bg-slate-800 p-0.5 rounded-lg border border-slate-700">
            <button
              type="button"
              @click="paperOrientation = 'portrait'"
              :class="[
                'px-2.5 py-1 text-xs rounded-md font-semibold transition-colors cursor-pointer',
                paperOrientation === 'portrait' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white'
              ]"
              title="Kertas A4 Portrait (Tegak)"
            >
              A4 Tegak
            </button>
            <button
              type="button"
              @click="paperOrientation = 'landscape'"
              :class="[
                'px-2.5 py-1 text-xs rounded-md font-semibold transition-colors cursor-pointer',
                paperOrientation === 'landscape' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white'
              ]"
              title="Kertas A4 Landscape (Mendatar)"
            >
              A4 Lebar
            </button>
          </div>
        </div>

        <!-- Right: Actions (Print) -->
        <div class="flex items-center gap-2">
          <!-- Button Print -->
          <button
            type="button"
            @click="triggerPrint"
            class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg text-xs font-bold bg-amber-500 hover:bg-amber-600 text-slate-950 shadow-sm transition-colors cursor-pointer"
            title="Cetak daftar jadwal mata kuliah langsung ke printer atau simpan sebagai PDF"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak Mading (Ctrl+P)</span>
          </button>
        </div>
      </div>

      <!-- Quick Summary Sub-bar -->
      <div class="bg-[#0b1633] px-4 py-1.5 border-t border-blue-900/30 text-[11px] text-slate-300 flex items-center justify-between max-w-7xl mx-auto">
        <div class="flex items-center gap-3">
          <span>Total Lembar Jadwal: <strong class="text-amber-400">{{ classSheets.length }} Rombongan Belajar</strong></span>
          <span>•</span>
          <span>Format: <strong class="text-white">Daftar Mata Kuliah Lengkap (A4 {{ paperOrientation === 'portrait' ? 'Tegak' : 'Mendatar' }})</strong></span>
        </div>
        <div class="text-[10px] text-slate-400 hidden sm:block">
          Otomatis 1 lembar per kelas siap tempel mading.
        </div>
      </div>
    </header>

    <!-- Document Preview Canvas -->
    <main class="flex-1 py-8 px-4 flex flex-col items-center print:p-0 print:m-0 print:block">
      <!-- Empty State when no classes found -->
      <div
        v-if="classSheets.length === 0"
        class="bg-white rounded-2xl p-10 max-w-lg mx-auto text-center border border-slate-300 shadow-lg my-12"
      >
        <div class="w-16 h-16 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </div>
        <h3 class="text-base font-bold text-slate-800 mb-1">Tidak Ada Jadwal Ditemukan</h3>
        <p class="text-xs text-slate-500 mb-4">
          Tidak ada data jadwal kuliah untuk kriteria filter yang dipilih. Silakan sesuaikan pilihan Program Studi, Semester, atau Kelas.
        </p>
        <button
          type="button"
          @click="resetFilter"
          class="px-4 py-2 bg-blue-900 text-white rounded-xl text-xs font-semibold hover:bg-blue-800 transition-colors"
        >
          Reset Filter
        </button>
      </div>

      <!-- Iterate Over Each Class Sheet (1 Sheet = 1 A4 Page) -->
      <article
        v-for="sheet in classSheets"
        :key="sheet.key"
        :class="[
          'mading-page bg-white text-black shadow-2xl border border-slate-300 p-8 mx-auto mb-10 font-sans text-xs flex flex-col justify-between print:shadow-none print:border-none print:p-0 print:m-0 print:mb-0 print:break-after-page',
          paperOrientation === 'portrait'
            ? 'w-full max-w-[210mm] min-h-[297mm] print:max-w-full'
            : 'w-full max-w-[297mm] min-h-[210mm] print:max-w-full'
        ]"
        style="box-sizing: border-box;"
      >
        <div>
          <!-- ======================================================== -->
          <!-- 1. KOP RESMI POLITEKNIK KRAKATAU                         -->
          <!-- ======================================================== -->
          <div class="flex items-center gap-4 pb-3 mb-3 border-b-2 border-black">
            <!-- Official Logo (Dynamic or SVG default) -->
            <div class="w-18 h-18 shrink-0 flex items-center justify-center overflow-hidden p-1">
              <img
                v-if="$page.props.app_setting?.logo_url"
                :src="$page.props.app_setting.logo_url"
                alt="Logo"
                class="max-w-full max-h-full object-contain"
              />
              <svg v-else class="w-16 h-16" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Outer Golden/Yellow Ring -->
                <circle cx="50" cy="50" r="48" fill="#facc15" stroke="#ca8a04" stroke-width="2" />
                <circle cx="50" cy="50" r="41" fill="#1e3a8a" stroke="#ca8a04" stroke-width="1.5" />
                <!-- Center Emblem Base -->
                <circle cx="50" cy="50" r="29" fill="#ffffff" />
                <!-- Mountain Krakatau in blue -->
                <polygon points="50,28 67,52 33,52" fill="#1e40af" />
                <polygon points="50,28 59,52 41,52" fill="#3b82f6" />
                <!-- Sun rays -->
                <circle cx="50" cy="36" r="4" fill="#f59e0b" />
                <!-- Sea waves -->
                <path d="M30 52 Q40 48 50 52 Q60 56 70 52 L70 65 Q60 61 50 65 Q40 69 30 65 Z" fill="#0284c7" />
                <path d="M30 58 Q40 54 50 58 Q60 62 70 58 L70 68 Q60 64 50 68 Q40 72 30 68 Z" fill="#0369a1" />
                <!-- Golden gear/cog base -->
                <rect x="42" y="68" width="16" height="5" rx="1" fill="#eab308" stroke="#ca8a04" stroke-width="0.5" />
                <text x="50" y="20" font-family="Arial, sans-serif" font-weight="bold" font-size="7" fill="#ffffff" text-anchor="middle">POLITEKNIK KRAKATAU</text>
                <text x="50" y="88" font-family="Arial, sans-serif" font-weight="bold" font-size="6" fill="#ffffff" text-anchor="middle">CILEGON - BANTEN</text>
              </svg>
            </div>

            <!-- KOP Text Headers -->
            <div class="flex-1 text-center">
              <h1 class="text-sm font-black tracking-wider uppercase leading-tight font-serif">
                {{ $page.props.app_setting?.nama_yayasan || 'YAYASAN KRAKATAU KITA MANDIRI' }}
              </h1>
              <h2 class="text-lg font-extrabold tracking-wide uppercase text-blue-950 font-serif">
                {{ $page.props.app_setting?.nama_pt || 'POLITEKNIK KRAKATAU' }}
              </h2>
              <p class="text-[9.5px] text-slate-700 leading-snug mt-0.5">
                {{ $page.props.app_setting?.alamat || 'Jl. KH. Yasin Beji No. 7 Kebondalem, Kec. Purwakarta, Kota Cilegon, Banten 42431' }} | Telp: {{ $page.props.app_setting?.telepon || '(0254) 378888' }}
              </p>
              <p class="text-[10px] font-bold text-slate-900 mt-0.5">
                Program Studi: {{ sheet.prodi_nama_full || sheet.prodi_nama }}
              </p>
            </div>

            <!-- Box Identitas Rombel Kanan -->
            <div class="w-26 h-18 shrink-0 border border-black p-1.5 flex flex-col items-center justify-center text-center bg-slate-50">
              <span class="text-[8px] font-bold text-slate-600 uppercase leading-tight text-center">{{ sheet.sistem_kuliah }}</span>
              <span class="text-base font-black text-blue-900 font-mono">{{ sheet.nama_kelas }}</span>
              <span class="text-[8.5px] font-bold text-slate-700">Smt {{ sheet.semester }}</span>
            </div>
          </div>

          <!-- ======================================================== -->
          <!-- 2. JUDUL LEMBAR JADWAL & METADATA ROMBEL                 -->
          <!-- ======================================================== -->
          <div class="text-center mb-4">
            <h3 class="text-sm font-black uppercase tracking-wider underline">
              JADWAL PERKULIAHAN SEMESTER {{ periodeInfo.semester.toUpperCase() }}
            </h3>
            <h4 class="text-xs font-extrabold uppercase text-slate-800">
              TAHUN AKADEMIK {{ periodeInfo.tahun_ajaran }}
            </h4>
            <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-1 mt-1.5 text-[10.5px] font-bold text-slate-800 bg-slate-50 py-1 px-3 border border-slate-300 rounded">
              <span>PROGRAM STUDI: <strong class="text-blue-900">{{ (sheet.prodi_nama_full || sheet.prodi_nama).toUpperCase() }}</strong></span>
              <span>•</span>
              <span>KELAS: <strong class="text-blue-900">{{ sheet.nama_kelas }}</strong></span>
              <span>•</span>
              <span>SEMESTER: <strong>{{ sheet.semester }}</strong></span>
              <span>•</span>
              <span>SISTEM KULIAH: <strong class="text-blue-900">{{ sheet.sistem_kuliah.toUpperCase() }}</strong></span>
              <span>•</span>
              <span>TOTAL BEBAN: <strong class="text-blue-900">{{ sheet.total_sks }} SKS</strong></span>
            </div>
          </div>

          <!-- ======================================================== -->
          <!-- 3. TABEL UTAMA: DAFTAR JADWAL MATA KULIAH                -->
          <!-- ======================================================== -->
          <div class="mb-5">
            <table class="w-full border-2 border-black border-collapse text-[10px]">
              <!-- Table Header -->
              <thead>
                <tr class="bg-slate-100 text-center font-black border-b-2 border-black">
                  <th class="border-r border-black py-2 px-1 w-8">NO</th>
                  <th class="border-r border-black py-2 px-2 w-20">HARI</th>
                  <th class="border-r border-black py-2 px-2 w-28">WAKTU (WIB)</th>
                  <th class="border-r border-black py-2 px-2 w-20">KODE MK</th>
                  <th class="border-r border-black py-2 px-3 text-left">NAMA MATA KULIAH</th>
                  <th class="border-r border-black py-2 px-1.5 w-16">BOBOT (SKS)</th>
                  <th class="border-r border-black py-2 px-3 text-left">DOSEN PENGAMPU</th>
                  <th class="border-r border-black py-2 px-2 w-24">RUANGAN</th>
                  <th class="py-2 px-1.5 w-20">KET.</th>
                </tr>
              </thead>

              <!-- Table Body: Ordered Schedule Rows -->
              <tbody>
                <tr
                  v-for="(j, idx) in sheet.jadwals"
                  :key="j.id"
                  :class="[
                    'border-b border-black',
                    idx % 2 === 1 ? 'bg-slate-50/70' : 'bg-white'
                  ]"
                >
                  <!-- No -->
                  <td class="border-r border-black py-2 px-1 text-center font-mono font-bold">
                    {{ idx + 1 }}
                  </td>

                  <!-- Hari -->
                  <td class="border-r border-black py-2 px-2 text-center font-bold">
                    <span class="px-1.5 py-0.5 rounded text-[9.5px] bg-slate-100 border border-slate-300">
                      {{ days[j.hari] || ('Hari ' + j.hari) }}
                    </span>
                  </td>

                  <!-- Jam / Waktu -->
                  <td class="border-r border-black py-2 px-2 text-center font-mono font-bold text-[9.5px] whitespace-nowrap">
                    {{ j.waktu_display }}
                  </td>

                  <!-- Kode MK -->
                  <td class="border-r border-black py-2 px-2 font-mono font-bold text-center">
                    {{ j.kode_mk }}
                  </td>

                  <!-- Nama Mata Kuliah -->
                  <td class="border-r border-black py-2 px-3">
                    <div class="font-extrabold text-[10.5px] text-blue-950 uppercase leading-snug">
                      {{ j.nama_mk }}
                    </div>
                  </td>

                  <!-- SKS -->
                  <td class="border-r border-black py-2 px-1 text-center font-mono font-bold">
                    <span>{{ j.sks_display }}</span>
                  </td>

                  <!-- Dosen Pengampu -->
                  <td class="border-r border-black py-2 px-3 font-semibold text-slate-900 leading-snug">
                    {{ j.dosen_nama }}
                  </td>

                  <!-- Ruangan -->
                  <td class="border-r border-black py-2 px-2 text-center font-mono font-bold">
                    <span class="px-1.5 py-0.5 rounded bg-amber-50 text-amber-950 border border-amber-300 text-[9.5px]">
                      {{ j.ruangan_nama }}
                    </span>
                  </td>

                  <!-- Keterangan -->
                  <td class="py-2 px-1.5 text-center text-[9px] font-semibold text-slate-700">
                    <span v-if="j.is_joint_class" class="px-1 py-0.5 bg-purple-100 text-purple-900 rounded font-bold">
                      Gabung
                    </span>
                    <span v-else class="text-slate-500">-</span>
                  </td>
                </tr>

                <!-- Summary Total Row -->
                <tr class="bg-slate-100 font-bold border-t-2 border-black">
                  <td colspan="5" class="border-r border-black py-2 px-3 text-right uppercase tracking-wider font-extrabold text-[10px]">
                    TOTAL BEBAN STUDI KELAS {{ sheet.nama_kelas }}:
                  </td>
                  <td class="border-r border-black py-2 px-1 text-center font-mono font-extrabold text-[11px] text-blue-950">
                    {{ sheet.total_sks }} SKS
                  </td>
                  <td colspan="3" class="py-2 px-3 text-left italic text-slate-700 text-[9.5px]">
                    ({{ sheet.jadwals.length }} Mata Kuliah / Sesi Perkuliahan Terjadwal)
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- ======================================================== -->
        <!-- 4. CATATAN PENTING MAHASISWA & FOOTER MADING             -->
        <!-- ======================================================== -->
        <div class="pt-3 border-t-2 border-black flex items-start justify-between text-[10px] leading-snug">
          <!-- Catatan Penting Mahasiswa -->
          <div class="max-w-xl text-slate-700 text-[9px]">
            <p class="font-bold text-slate-900 uppercase">Catatan Penting Mahasiswa:</p>
            <ol class="list-decimal list-inside space-y-0.5 mt-1">
              <li>Mahasiswa wajib hadir 10 menit sebelum jam perkuliahan dimulai.</li>
              <li>Perpindahan jadwal atau ruang kuliah hanya sah bila disetujui resmi oleh BAAK / Program Studi.</li>
              <li>Batas toleransi keterlambatan dan ketentuan presensi mengacu pada peraturan akademik yang berlaku.</li>
              <li>Jadwal ini dipublikasikan resmi untuk papan pengumuman (Mading) dan berlaku selama semester aktif.</li>
            </ol>
          </div>

          <!-- Keterangan Cetak Mading -->
          <div class="text-right text-[9px] text-slate-600 self-end">
            <p class="font-semibold text-slate-800">{{ $page.props.app_setting?.nama_pt || 'POLITEKNIK KRAKATAU' }}</p>
            <p class="italic text-slate-500">Papan Pengumuman Resmi (Mading Kampus)</p>
          </div>
        </div>
      </article>
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
  prodis: {
    type: Array,
    default: () => [],
  },
  activeProdiId: {
    type: String,
    default: 'all',
  },
  activeSistem: {
    type: String,
    default: 'all',
  },
  activeSemester: {
    type: String,
    default: 'all',
  },
  activeKelas: {
    type: String,
    default: 'all',
  },
  periodeInfo: {
    type: Object,
    default: () => ({
      nama: 'Tahun Akademik 2025/2026',
      tahun_ajaran: '2025/2026',
      semester: 'Genap',
    }),
  },
  days: {
    type: Object,
    default: () => ({}),
  },
  timeSlots: {
    type: Array,
    default: () => [],
  },
  classSheets: {
    type: Array,
    default: () => [],
  },
  uniqueSemesters: {
    type: Array,
    default: () => [],
  },
  uniqueClasses: {
    type: Array,
    default: () => [],
  },
});

// Filters & Paper Orientation (Default to Portrait for clean Table View)
const filterProdi = ref(props.activeProdiId);
const filterSistem = ref(props.activeSistem || 'all');
const filterSemester = ref(props.activeSemester);
const filterKelas = ref(props.activeKelas);
const paperOrientation = ref('portrait'); // 'portrait' | 'landscape'

// Apply filters
const applyFilter = () => {
  router.get(
    route('jadwal-mading.index'),
    {
      prodi_id: filterProdi.value,
      sistem_kuliah: filterSistem.value,
      semester: filterSemester.value,
      kelas: filterKelas.value,
    },
    {
      preserveState: true,
      replace: true,
    }
  );
};

const resetFilter = () => {
  filterProdi.value = 'all';
  filterSistem.value = 'all';
  filterSemester.value = 'all';
  filterKelas.value = 'all';
  applyFilter();
};

// Print Trigger
const triggerPrint = () => {
  window.print();
};
</script>

<style>
/* Dedicated Print Media Stylesheet */
@media print {
  html, body {
    background-color: #ffffff !important;
    color: #000000 !important;
    font-size: 10pt;
    margin: 0 !important;
    padding: 0 !important;
    width: 100% !important;
  }

  .print\:hidden {
    display: none !important;
  }

  .print\:break-after-page {
    break-after: page !important;
    page-break-after: always !important;
  }

  .mading-page {
    width: 100% !important;
    max-width: 100% !important;
    min-height: auto !important;
    margin: 0 !important;
    padding: 0 !important;
    box-shadow: none !important;
    border: none !important;
  }

  /* Force borders to stay solid black and sharp */
  table, th, td {
    border-color: #000000 !important;
  }

  /* Prevent awkward page break inside tables or signatures */
  table, tr, td, .mading-page {
    page-break-inside: avoid !important;
  }
}
</style>
