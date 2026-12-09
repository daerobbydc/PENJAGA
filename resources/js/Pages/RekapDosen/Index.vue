<template>
  <AppLayout>
    <template #header>
      <span>Rekap Beban Mengajar Dosen</span>
    </template>

    <div class="space-y-4 max-w-[1400px] mx-auto">

      <!-- Top Controls -->
      <div class="bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 flex flex-col md:flex-row items-center gap-3 shadow-xs border-l-4 border-l-[#061844] dark:border-l-amber-400">
        <!-- Prodi Filter -->
        <div class="flex items-center gap-1.5 overflow-x-auto">
          <button
            @click="switchProdi('all')"
            :class="['px-3 py-1.5 rounded-xl text-xs font-bold transition-colors whitespace-nowrap cursor-pointer',
              activeProdi === 'all' ? 'bg-[#061844] text-amber-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800']"
          >Semua Prodi</button>
          <button
            v-for="p in prodis" :key="p.id"
            @click="switchProdi(p.kode)"
            :class="['px-3 py-1.5 rounded-xl text-xs font-bold transition-colors whitespace-nowrap cursor-pointer',
              activeProdi === p.kode ? 'bg-[#061844] text-amber-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800']"
          >{{ p.kode }}</button>
        </div>

        <!-- Search -->
        <div class="relative flex-1 min-w-[200px] ml-auto">
          <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </span>
          <input
            v-model="search" @input="applyFilters"
            type="text" placeholder="Cari nama atau NIP dosen..."
            class="w-full pl-8 pr-3 py-2 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none transition-all"
          />
        </div>

        <!-- View Toggle -->
        <div class="flex items-center bg-slate-100 dark:bg-slate-800 p-1 rounded-xl border border-slate-200 dark:border-slate-700 shrink-0">
          <button @click="viewMode = 'table'"
            :class="['px-3 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer',
              viewMode === 'table' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-500 dark:text-slate-300 hover:text-slate-800 dark:hover:text-white']">
            Tabel
          </button>
          <button @click="viewMode = 'kartu'"
            :class="['px-3 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer',
              viewMode === 'kartu' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-500 dark:text-slate-300 hover:text-slate-800 dark:hover:text-white']">
            Kartu
          </button>
        </div>
      </div>

      <!-- Stats Row -->
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-xs">
          <div class="text-[11px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Total Dosen Aktif</div>
          <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ stats.total_dosen }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-emerald-200 dark:border-emerald-800/60 p-4 shadow-xs">
          <div class="text-[11px] text-emerald-600 dark:text-emerald-400 font-bold uppercase tracking-wider">Total Sesi Mengajar</div>
          <div class="text-2xl font-black text-emerald-700 dark:text-emerald-300 mt-1">{{ stats.total_sesi }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-blue-200 dark:border-blue-800/60 p-4 shadow-xs">
          <div class="text-[11px] text-blue-600 dark:text-blue-400 font-bold uppercase tracking-wider">Total SKS Mengajar</div>
          <div class="text-2xl font-black text-blue-700 dark:text-blue-300 mt-1">{{ stats.total_sks }} <span class="text-sm font-semibold">SKS</span></div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-xs">
          <div class="text-[11px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Rata-rata per Dosen</div>
          <div class="text-2xl font-black text-[#061844] dark:text-white mt-1">{{ stats.avg_sesi }} <span class="text-sm font-semibold">sesi</span> ({{ stats.avg_sks }} SKS)</div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-amber-200 dark:border-amber-800/60 p-4 shadow-xs col-span-2 sm:col-span-1">
          <div class="text-[11px] text-amber-600 dark:text-amber-400 font-bold uppercase tracking-wider">Beban Terbanyak</div>
          <div class="text-sm font-black text-amber-800 dark:text-amber-300 mt-1 truncate" :title="stats.max_sesi_dosen?.nama">
            {{ stats.max_sesi_dosen?.nama?.split(' ').slice(0,2).join(' ') || '-' }}
          </div>
          <div class="text-[11px] text-amber-600 dark:text-amber-400 font-semibold">{{ stats.max_sesi_dosen?.total_sesi }} sesi ({{ stats.max_sesi_dosen?.total_sks }} SKS)</div>
        </div>
      </div>

      <!-- ============ TABLE VIEW ============ -->
      <template v-if="viewMode === 'table'">
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-xs">
          <div class="overflow-x-auto">
            <table class="w-full text-xs text-slate-700 dark:text-slate-300">
              <thead class="exec-thead text-[11px] font-bold uppercase tracking-wider">
                <tr>
                  <th class="py-3 px-3 w-8 text-center">No</th>
                  <th class="py-3 px-3 text-left">Dosen</th>
                  <th class="py-3 px-3 text-center">Total Sesi</th>
                  <th class="py-3 px-3 text-center">Total SKS</th>
                  <th class="py-3 px-3 text-center">Total Jam</th>
                  <th class="py-3 px-3 text-center">Hari Aktif</th>
                  <th class="py-3 px-3 text-left">Hari Mengajar</th>
                  <th class="py-3 px-3 text-center w-24">Detail</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <template v-for="(dosen, idx) in rekapDosens" :key="dosen.id">
                  <!-- Dosen row -->
                  <tr
                    @click="toggleExpand(dosen.id)"
                    :class="['cursor-pointer hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition-colors',
                      expandedIds.includes(dosen.id) ? 'bg-slate-50 dark:bg-slate-800/60' : '',
                      dosen.sesi.some(s => s.has_conflict) ? 'border-l-4 border-l-red-500' : '']"
                  >
                    <td class="py-3 px-3 text-center text-slate-400 font-mono text-[11px]">{{ idx + 1 }}</td>
                    <td class="py-3 px-3">
                      <div class="font-bold text-slate-900 dark:text-white">{{ dosen.nama }}</div>
                      <div class="text-[11px] text-slate-400 font-mono">NIP: {{ dosen.nip }}</div>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <span class="font-bold text-slate-800 dark:text-slate-100 text-sm">{{ dosen.total_sesi }}</span>
                      <span class="text-[11px] text-slate-400 ml-0.5">sesi</span>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <span class="font-bold text-blue-600 dark:text-amber-400 text-sm">{{ dosen.total_sks }}</span>
                      <span class="text-[11px] text-slate-400 ml-0.5">SKS</span>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ formatTotalJam(dosen.total_menit) }}</span>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <span class="font-bold text-blue-600 dark:text-blue-400">{{ dosen.hari_list.length }}</span>
                      <span class="text-[11px] text-slate-400 ml-0.5">hari</span>
                    </td>
                    <td class="py-3 px-3">
                      <div class="flex flex-wrap gap-1">
                        <span
                          v-for="h in [1,2,3,4,5,6]" :key="h"
                          :class="['text-[10px] font-bold px-1.5 py-0.5 rounded-xl border',
                            dosen.hari_list.includes(h)
                              ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800'
                              : 'bg-slate-50 dark:bg-slate-800 text-slate-300 dark:text-slate-600 border-slate-100 dark:border-slate-700']"
                        >{{ shortDay(h) }}</span>
                      </div>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <button
                        @click.stop="toggleExpand(dosen.id)"
                        class="px-2.5 py-1 rounded-xl text-[11px] font-bold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer"
                      >
                        <span v-if="expandedIds.includes(dosen.id)">▲ Tutup</span>
                        <span v-else>▼ Lihat</span>
                      </button>
                    </td>
                  </tr>

                  <!-- Expanded detail rows -->
                  <tr v-if="expandedIds.includes(dosen.id)" :key="'detail-' + dosen.id">
                    <td colspan="8" class="py-0 px-0 bg-slate-50/60 dark:bg-slate-950/50">
                      <div class="px-6 py-3">
                        <!-- Group sessions by day -->
                        <div v-for="h in [1,2,3,4,5,6]" :key="h">
                          <div v-if="dosen.sesi.filter(s => s.hari === h).length > 0" class="mb-3">
                            <div class="flex items-center gap-2 mb-1.5">
                              <span class="text-[11px] font-bold text-amber-600 dark:text-amber-400 uppercase tracking-widest">{{ dayNames[h] }}</span>
                              <span class="text-[10px] bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-300 px-2 py-0.5 rounded-full font-semibold">
                                {{ dosen.sesi.filter(s => s.hari === h).length }} sesi
                              </span>
                            </div>
                            <div class="grid gap-1.5">
                              <div
                                v-for="s in dosen.sesi.filter(s2 => s2.hari === h).sort((a,b) => a.jam_mulai.localeCompare(b.jam_mulai))"
                                :key="s.jadwal_id"
                                :class="['flex items-center gap-3 p-2.5 rounded-xl border text-[11px]',
                                  s.has_conflict ? 'bg-red-50 dark:bg-red-950/30 border-red-200 dark:border-red-800' : 'bg-white dark:bg-slate-900 border-slate-200/80 dark:border-slate-800']"
                              >
                                <!-- Time badge -->
                                <div class="font-mono font-bold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded-xl whitespace-nowrap shrink-0">
                                  {{ s.jam_mulai }}–{{ s.jam_selesai }}
                                </div>
                                <!-- MK info -->
                                <div class="flex-1 min-w-0">
                                  <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="font-bold text-slate-900 dark:text-white truncate">{{ s.mk_nama }}</span>
                                    <span class="font-mono text-[10px] bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 px-1.5 py-0.5 rounded-xl">{{ s.mk_kode }}</span>
                                    <span class="text-[10px] text-slate-400">{{ s.mk_sks }} SKS</span>
                                    <span
                                      v-if="s.is_joint_class"
                                      class="text-[9px] font-bold px-1.5 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800"
                                    >
                                      Gabungan
                                    </span>
                                  </div>
                                  <div class="text-slate-500 dark:text-slate-400 mt-0.5">
                                    {{ s.nama_kelas }}
                                    <span class="text-slate-400 ml-1">[{{ s.prodi_kode }}]</span>
                                    · {{ s.ruangan }}
                                  </div>
                                </div>
                                <!-- Duration -->
                                <div class="text-slate-500 dark:text-slate-400 shrink-0 text-right">
                                  <div class="font-semibold text-slate-700 dark:text-slate-200">{{ formatTotalJam(s.durasi_menit) }}</div>
                                </div>
                                <!-- Conflict badge -->
                                <span v-if="s.has_conflict"
                                  class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800">
                                  Bentrok
                                </span>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Weekly total bar -->
                        <div class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                          <div class="flex items-center gap-1.5">
                            <span class="text-slate-500 dark:text-slate-400">Total beban mengajar minggu ini:</span>
                            <span class="font-bold text-slate-800 dark:text-slate-100">
                              {{ dosen.total_sesi }} sesi · {{ dosen.total_sks }} SKS · {{ formatTotalJam(dosen.total_menit) }} · {{ dosen.hari_list.length }} hari aktif
                            </span>
                          </div>

                          <Link
                            :href="route('surat-tugas.show', dosen.id)"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-300 transition-colors"
                            title="Buka Lembar Surat Tugas Mengajar Resmi untuk dosen ini"
                          >
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Cetak Surat Tugas</span>
                          </Link>
                        </div>
                      </div>
                    </td>
                  </tr>
                </template>

                <tr v-if="rekapDosens.length === 0">
                  <td colspan="8" class="py-16 text-center text-slate-400 text-xs">Tidak ada dosen ditemukan.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </template>

      <!-- ============ KARTU VIEW ============ -->
      <template v-else>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
          <div
            v-for="dosen in rekapDosens" :key="dosen.id"
            class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden hover:shadow-md transition-shadow"
            :class="dosen.sesi.some(s => s.has_conflict) ? 'border-l-4 border-l-red-500' : ''"
          >
            <!-- Card Header -->
            <div class="p-4 pb-3 border-b border-slate-100 dark:border-slate-800">
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                  <div class="font-black text-sm text-slate-900 dark:text-white leading-snug">{{ dosen.nama }}</div>
                  <div class="text-[11px] text-slate-400 font-mono mt-0.5">{{ dosen.nip }}</div>
                </div>
                <div class="shrink-0 text-right">
                  <div class="text-lg font-black text-slate-900 dark:text-white">{{ dosen.total_sesi }}</div>
                  <div class="text-[10px] text-slate-400 font-medium -mt-0.5">sesi</div>
                </div>
              </div>

              <!-- Stats row -->
              <div class="flex items-center gap-2 mt-3">
                <div class="flex-1 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200/60 dark:border-emerald-800/50 rounded-xl p-2 text-center">
                  <div class="text-xs font-bold text-emerald-800 dark:text-emerald-300">{{ formatTotalJam(dosen.total_menit) }}</div>
                  <div class="text-[10px] text-emerald-600 dark:text-emerald-400">Total Jam</div>
                </div>
                <div class="flex-1 bg-amber-50 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-800/50 rounded-xl p-2 text-center">
                  <div class="text-xs font-bold text-amber-800 dark:text-amber-300">{{ dosen.total_sks }} SKS</div>
                  <div class="text-[10px] text-amber-600 dark:text-amber-400">Total SKS</div>
                </div>
                <div class="flex-1 bg-blue-50 dark:bg-blue-950/30 border border-blue-200/60 dark:border-blue-800/50 rounded-xl p-2 text-center">
                  <div class="text-xs font-bold text-blue-800 dark:text-blue-300">{{ dosen.hari_list.length }} hari</div>
                  <div class="text-[10px] text-blue-600 dark:text-blue-400">Hari Aktif</div>
                </div>
              </div>

              <!-- Day dots -->
              <div class="flex gap-1 mt-2.5">
                <div
                  v-for="h in [1,2,3,4,5,6]" :key="h"
                  :class="['flex-1 py-1 rounded-xl text-center text-[9px] font-bold',
                    dosen.hari_list.includes(h)
                      ? 'bg-[#061844] text-amber-300 shadow-xs'
                      : 'bg-slate-100 dark:bg-slate-800 text-slate-300 dark:text-slate-600']"
                >{{ shortDay(h) }}</div>
              </div>
            </div>

            <!-- Session list (up to 8, then truncated) -->
            <div class="p-3 space-y-1.5 max-h-48 overflow-y-auto">
              <div
                v-for="s in dosen.sesi.slice(0, 8)" :key="s.jadwal_id"
                :class="['flex items-start gap-2 text-[11px] p-2 rounded-xl',
                  s.has_conflict ? 'bg-red-50 dark:bg-red-950/30' : 'bg-slate-50 dark:bg-slate-800/60']"
              >
                <div class="font-mono font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap shrink-0 text-[10px] pt-0.5">
                  {{ shortDay(s.hari) }} {{ s.jam_mulai }}
                </div>
                <div class="flex-1 min-w-0">
                  <div class="flex items-center gap-1">
                    <span class="font-semibold text-slate-800 dark:text-slate-100 truncate">{{ s.mk_nama }}</span>
                    <span
                      v-if="s.is_joint_class"
                      class="px-1 py-0.2 rounded text-[8px] font-bold bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 shrink-0"
                    >
                      Gabung
                    </span>
                  </div>
                  <div class="text-slate-400">{{ s.nama_kelas }} · {{ s.ruangan }}</div>
                </div>
              </div>
              <div v-if="dosen.sesi.length > 8" class="text-center text-[11px] text-slate-400 py-1">
                +{{ dosen.sesi.length - 8 }} sesi lainnya
              </div>
            </div>

            <!-- Card Footer: Quick Surat Tugas button -->
            <div class="p-2.5 bg-slate-50 dark:bg-slate-950/50 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end">
              <Link
                :href="route('surat-tugas.show', dosen.id)"
                class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 transition-colors shadow-2xs"
                title="Cetak Surat Tugas Mengajar Dosen"
              >
                <svg class="w-3.5 h-3.5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Cetak Surat Tugas</span>
              </Link>
            </div>
          </div>

          <div v-if="rekapDosens.length === 0" class="col-span-full py-16 text-center text-slate-400 text-xs">
            Tidak ada dosen ditemukan.
          </div>
        </div>
      </template>

    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { router, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
  prodis:          Array,
  activeProdiKode: String,
  rekapDosens:     Array,
  dayNames:        Object,
  filters:         Object,
  stats:           Object,
});

const search      = ref(props.filters?.search || '');
const activeProdi = ref(props.activeProdiKode || 'all');
const viewMode    = ref('table');
const expandedIds = ref([]);

const switchProdi = (kode) => {
  activeProdi.value = kode;
  router.get(route('rekap-dosen.index'), { prodi: kode, search: search.value }, { preserveState: false });
};

const applyFilters = () => {
  router.get(route('rekap-dosen.index'), {
    prodi:  activeProdi.value,
    search: search.value,
  }, { preserveState: true, replace: true });
};

const toggleExpand = (id) => {
  const idx = expandedIds.value.indexOf(id);
  if (idx === -1) expandedIds.value.push(id);
  else expandedIds.value.splice(idx, 1);
};

const shortDay = (h) => (['', 'Sen', 'Sel', 'Rab', 'Kam', "Jum", 'Sab'])[h] || '?';

const formatTotalJam = (menit) => {
  if (!menit || menit <= 0) return '0m';
  const j = Math.floor(menit / 60);
  const m = menit % 60;
  if (j > 0 && m > 0) return `${j}j ${m}m`;
  if (j > 0) return `${j} Jam`;
  return `${m} menit`;
};
</script>
