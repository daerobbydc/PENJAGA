<template>
  <AppLayout>
    <template #header>
      <div class="flex items-center gap-2">
        <span>Pencari Ruangan Kosong (Room Availability Finder)</span>
        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700">
          Real-Time
        </span>
      </div>
    </template>

    <div class="space-y-5 max-w-[1400px] mx-auto">
      <!-- Search & Filter Card -->
      <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs space-y-4">
        <!-- Day Selector Tabs -->
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400 mb-2">Pilih Hari Perkuliahan</label>
          <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <button
              v-for="d in daysList"
              :key="d.id"
              type="button"
              @click="setDay(d.id)"
              :class="[
                'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer shadow-xs',
                localFilters.hari === d.id
                  ? 'bg-[#061844] text-amber-300 shadow-sm border border-amber-400/30'
                  : 'bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200'
              ]"
            >
              <span>{{ d.nama }}</span>
              <span
                :class="[
                  'text-[10px] font-mono px-1.5 py-0.2 rounded-xl',
                  localFilters.hari === d.id ? 'bg-white/10 text-amber-300' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700'
                ]"
              >
                H{{ d.id }}
              </span>
            </button>
          </div>
        </div>

        <!-- Time Range & Presets -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end pt-3 border-t border-slate-100 dark:border-slate-800">
          <!-- Jam Mulai & Selesai Inputs -->
          <div class="md:col-span-4 grid grid-cols-2 gap-2">
            <div>
              <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Jam Mulai</label>
              <input
                v-model="localFilters.jam_mulai"
                type="text"
                placeholder="08:00"
                class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none transition-all"
              />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Jam Selesai</label>
              <input
                v-model="localFilters.jam_selesai"
                type="text"
                placeholder="09:40"
                class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none transition-all"
              />
            </div>
          </div>

          <!-- Quick Time Presets -->
          <div class="md:col-span-8">
            <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1.5">Pilihan Cepat Sesi Perkuliahan:</div>
            <div class="flex flex-wrap gap-1.5">
              <button
                v-for="slot in presetTimeSlots"
                :key="slot.label"
                type="button"
                @click="setTimeSlot(slot)"
                :class="[
                  'text-[11px] px-2.5 py-1.5 rounded-xl border font-mono transition-all cursor-pointer shadow-xs',
                  localFilters.jam_mulai === slot.mulai && localFilters.jam_selesai === slot.selesai
                    ? 'bg-blue-600 text-white border-blue-600 font-bold'
                    : 'bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700'
                ]"
              >
                {{ slot.label }}
              </button>
            </div>
          </div>
        </div>

        <!-- Secondary Filters (Capacity & Search) -->
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-3 border-t border-slate-100 dark:border-slate-800 items-center">
          <div class="sm:col-span-4 relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-slate-400 pointer-events-none">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </span>
            <input
              v-model="localFilters.search"
              @input="applyFiltersDebounced"
              type="text"
              placeholder="Cari nama ruangan atau kode..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none transition-all"
            />
          </div>

          <div class="sm:col-span-3">
            <div class="flex items-center gap-2">
              <span class="text-xs text-slate-500 dark:text-slate-400 font-semibold whitespace-nowrap">Min. Kapasitas:</span>
              <select
                v-model="localFilters.min_kapasitas"
                @change="applyFilters"
                class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-2.5 py-2 text-xs font-semibold text-slate-800 dark:text-slate-100 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              >
                <option :value="0">Semua Kapasitas</option>
                <option :value="20">Min. 20 Kursi</option>
                <option :value="30">Min. 30 Kursi</option>
                <option :value="40">Min. 40 Kursi</option>
                <option :value="50">Min. 50 Kursi</option>
              </select>
            </div>
          </div>

          <!-- Status Toggle Tabs -->
          <div class="sm:col-span-5 flex items-center justify-start sm:justify-end gap-1.5">
            <button
              type="button"
              @click="setStatusFilter('all')"
              :class="[
                'px-3 py-1.5 rounded-xl text-xs font-bold transition-colors cursor-pointer',
                localFilters.status === 'all'
                  ? 'bg-[#061844] text-amber-300 shadow-xs'
                  : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'
              ]"
            >
              Semua ({{ summary.total }})
            </button>
            <button
              type="button"
              @click="setStatusFilter('available')"
              :class="[
                'px-3 py-1.5 rounded-xl text-xs font-bold transition-colors flex items-center gap-1.5 cursor-pointer',
                localFilters.status === 'available'
                  ? 'bg-emerald-600 text-white shadow-xs'
                  : 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 border border-emerald-200 dark:border-emerald-800'
              ]"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
              <span>Kosong ({{ summary.available }})</span>
            </button>
            <button
              type="button"
              @click="setStatusFilter('occupied')"
              :class="[
                'px-3 py-1.5 rounded-xl text-xs font-bold transition-colors flex items-center gap-1.5 cursor-pointer',
                localFilters.status === 'occupied'
                  ? 'bg-red-600 text-white shadow-xs'
                  : 'bg-red-50 dark:bg-red-950/50 text-red-600 dark:text-red-300 hover:bg-red-100 border border-red-200 dark:border-red-800'
              ]"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
              <span>Terpakai ({{ summary.occupied }})</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Live Summary Banner -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center justify-between">
          <div>
            <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Ruangan Fisik</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-0.5">{{ summary.total }} <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Ruangan</span></div>
          </div>
          <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center font-bold">
            🏫
          </div>
        </div>

        <div class="p-4 rounded-xl bg-emerald-50/80 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/60 shadow-xs flex items-center justify-between">
          <div>
            <div class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">Ruangan Kosong (Tersedia)</div>
            <div class="text-2xl font-black text-emerald-900 dark:text-emerald-200 mt-0.5">{{ summary.available }} <span class="text-xs font-medium text-emerald-700 dark:text-emerald-400">Ruangan Bebas</span></div>
          </div>
          <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 flex items-center justify-center font-bold">
            ✓
          </div>
        </div>

        <div class="p-4 rounded-xl bg-red-50/80 dark:bg-red-950/30 border border-red-200 dark:border-red-800/60 shadow-xs flex items-center justify-between">
          <div>
            <div class="text-[11px] font-bold text-red-600 dark:text-red-400 uppercase tracking-wider">Ruangan Sedang Terpakai</div>
            <div class="text-2xl font-black text-red-700 dark:text-red-200 mt-0.5">{{ summary.occupied }} <span class="text-xs font-medium text-red-600 dark:text-red-400">Ruangan Terisi</span></div>
          </div>
          <div class="w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/50 text-red-600 dark:text-red-300 flex items-center justify-center font-bold">
            🔒
          </div>
        </div>
      </div>

      <!-- Rooms Grid Results -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div
          v-for="r in ruangans"
          :key="r.id"
          :class="[
            'bg-white dark:bg-slate-900 rounded-xl border transition-all p-5 flex flex-col justify-between shadow-xs hover:shadow-md',
            r.is_available
              ? 'border-emerald-200 dark:border-emerald-800/60'
              : 'border-slate-200/80 dark:border-slate-800 opacity-95'
          ]"
        >
          <div class="space-y-3">
            <!-- Card Header -->
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <h3 class="text-sm font-black text-slate-900 dark:text-white truncate flex items-center gap-1.5">
                  <span>{{ r.nama }}</span>
                </h3>
                <div class="flex items-center gap-2 mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                  <span class="font-mono font-bold text-slate-700 dark:text-slate-300">ID: {{ r.kode_siakad }}</span>
                  <span>•</span>
                  <span>Kapasitas: <strong>{{ r.kapasitas }}</strong> Mahasiswa</span>
                </div>
              </div>

              <!-- Status Badge -->
              <span
                :class="[
                  'px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shrink-0 flex items-center gap-1 shadow-2xs',
                  r.is_available
                    ? 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700'
                    : 'bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800'
                ]"
              >
                <span :class="['w-1.5 h-1.5 rounded-full', r.is_available ? 'bg-emerald-500' : 'bg-red-500']"></span>
                <span>{{ r.is_available ? 'Tersedia' : 'Terpakai' }}</span>
              </span>
            </div>

            <!-- Availability Details Box -->
            <div v-if="r.is_available" class="p-3 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/80 dark:border-emerald-800/60 text-emerald-900 dark:text-emerald-200 text-xs flex items-center justify-between">
              <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span class="font-bold">Bebas pada {{ localFilters.jam_mulai }} - {{ localFilters.jam_selesai }}</span>
              </div>
              <span class="text-[10px] font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-900/50 px-2 py-0.5 rounded-full">
                Siap Dipakai
              </span>
            </div>

            <!-- Occupied Clash Details Box -->
            <div v-else class="p-3 rounded-xl bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800/60 text-red-950 dark:text-red-100 text-xs space-y-1 shadow-2xs">
              <div class="flex items-center justify-between font-bold text-red-700 dark:text-red-300 text-[11px]">
                <span class="flex items-center gap-1">
                  <span>🔒 Sedang Berlangsung Kuliah</span>
                </span>
                <span class="font-mono text-[10px] bg-red-200/60 dark:bg-red-900/50 px-1.5 py-0.5 rounded-xl">
                  {{ r.active_clash?.jam_mulai }} - {{ r.active_clash?.jam_selesai }}
                </span>
              </div>
              <div class="font-bold text-slate-900 dark:text-white text-xs leading-tight">
                {{ r.active_clash?.nama_kelas }} — {{ r.active_clash?.mata_kuliah }}
              </div>
              <div class="text-[11px] text-slate-600 dark:text-slate-300 flex items-center justify-between pt-0.5">
                <span class="truncate">Dosen: <strong>{{ r.active_clash?.dosen }}</strong></span>
                <span class="font-bold text-[10px] px-1.5 py-0.5 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-200 shrink-0">
                  {{ r.active_clash?.prodi }}
                </span>
              </div>
            </div>

            <!-- Mini Day Timeline (07:00 - 21:00) -->
            <div class="pt-2">
              <div class="flex items-center justify-between text-[10px] text-slate-400 font-semibold mb-1">
                <span>Jadwal Ruangan Hari Ini (07:00 - 21:00)</span>
                <span>{{ r.today_total_sessions }} Sesi</span>
              </div>

              <!-- Bar visual -->
              <div class="h-4 bg-slate-100 dark:bg-slate-800 rounded-xl overflow-hidden flex relative border border-slate-200 dark:border-slate-700">
                <!-- Target selected range indicator -->
                <div
                  class="absolute inset-y-0 border-x-2 border-dashed border-blue-600 dark:border-amber-400 pointer-events-none z-10 opacity-70 bg-blue-500/15"
                  :style="getRangeStyle(localFilters.jam_mulai, localFilters.jam_selesai)"
                  title="Rentang Jam yang Dicari"
                ></div>

                <!-- Occupied blocks -->
                <div
                  v-for="(s, sIdx) in r.today_schedules"
                  :key="sIdx"
                  class="absolute inset-y-0 rounded-sm bg-red-500 hover:bg-red-600 transition-colors cursor-pointer group"
                  :style="getRangeStyle(s.jam_mulai, s.jam_selesai)"
                  :title="`${s.nama_kelas} (${s.mata_kuliah}) [${s.jam_mulai}-${s.jam_selesai}]`"
                ></div>
              </div>

              <!-- Hours markers -->
              <div class="flex justify-between text-[9px] font-mono text-slate-400 mt-1">
                <span>07:00</span>
                <span>12:00</span>
                <span>17:00</span>
                <span>21:00</span>
              </div>
            </div>
          </div>

          <!-- Card Action Button -->
          <div class="pt-4 mt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <span class="text-[11px] text-slate-400">
              {{ r.is_available ? 'Dapat dijadwalkan' : 'Slot terisi' }}
            </span>

            <button
              v-if="r.is_available"
              type="button"
              @click="bookRoom(r)"
              class="inline-flex items-center gap-1 px-4 py-2 bg-[#061844] hover:bg-[#0a2563] text-white rounded-xl text-xs font-bold shadow-xs transition-colors cursor-pointer"
            >
              <span>Jadwalkan di Sini</span>
              <span>→</span>
            </button>

            <span v-else class="text-[11px] font-semibold text-red-600 dark:text-red-400">
              Pilih jam lain
            </span>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="ruangans.length === 0" class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-12 text-center shadow-xs">
        <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
          🔍
        </div>
        <h4 class="text-sm font-black text-slate-800 dark:text-white">Tidak ada ruangan yang memenuhi kriteria</h4>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Coba sesuaikan filter kapasitas, waktu, atau kata kunci pencarian.</p>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { ref, reactive } from 'vue';

const props = defineProps({
  ruangans: Array,
  summary: Object,
  filters: Object,
  presetTimeSlots: Array,
  defaultProdi: Object,
  prodis: Array,
});

const daysList = [
  { id: 1, nama: 'Senin' },
  { id: 2, nama: 'Selasa' },
  { id: 3, nama: 'Rabu' },
  { id: 4, nama: 'Kamis' },
  { id: 5, nama: "Jum'at" },
  { id: 6, nama: 'Sabtu' },
];

const localFilters = reactive({
  hari: props.filters?.hari || 1,
  jam_mulai: props.filters?.jam_mulai || '08:00',
  jam_selesai: props.filters?.jam_selesai || '09:40',
  min_kapasitas: props.filters?.min_kapasitas || 0,
  search: props.filters?.search || '',
  status: props.filters?.status || 'all',
});

let debounceTimer = null;

const applyFilters = () => {
  router.get(route('room-finder.index'), {
    hari: localFilters.hari,
    jam_mulai: localFilters.jam_mulai,
    jam_selesai: localFilters.jam_selesai,
    min_kapasitas: localFilters.min_kapasitas > 0 ? localFilters.min_kapasitas : undefined,
    search: localFilters.search || undefined,
    status: localFilters.status !== 'all' ? localFilters.status : undefined,
  }, {
    preserveState: true,
    preserveScroll: true,
    replace: true,
  });
};

const applyFiltersDebounced = () => {
  if (debounceTimer) clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    applyFilters();
  }, 300);
};

const setDay = (dayId) => {
  localFilters.hari = dayId;
  applyFilters();
};

const setTimeSlot = (slot) => {
  localFilters.jam_mulai = slot.mulai;
  localFilters.jam_selesai = slot.selesai;
  applyFilters();
};

const setStatusFilter = (status) => {
  localFilters.status = status;
  applyFilters();
};

// Calculate CSS position and width percentage for day timeline (07:00 to 21:00 = 14 hours = 840 minutes)
const getRangeStyle = (start, end) => {
  if (!start || !end) return { left: '0%', width: '0%' };

  const toMinutes = (t) => {
    const parts = (t || '').replace('.', ':').split(':');
    return (parseInt(parts[0], 10) || 0) * 60 + (parseInt(parts[1], 10) || 0);
  };

  const dayStart = 7 * 60;   // 07:00
  const dayEnd = 21 * 60;    // 21:00
  const totalMinutes = dayEnd - dayStart; // 840 mins

  const sMin = Math.max(dayStart, toMinutes(start));
  const eMin = Math.min(dayEnd, toMinutes(end));

  if (sMin >= eMin) return { left: '0%', width: '0%' };

  const leftPercent = ((sMin - dayStart) / totalMinutes) * 100;
  const widthPercent = ((eMin - sMin) / totalMinutes) * 100;

  return {
    left: `${Math.max(0, Math.min(100, leftPercent))}%`,
    width: `${Math.max(0.5, Math.min(100 - leftPercent, widthPercent))}%`,
  };
};

const bookRoom = (room) => {
  const prodiKode = props.defaultProdi?.kode || 'TREM';
  router.get(route('schedules.index'), {
    prodi: prodiKode,
    open_add: 1,
    ruangan_id: room.id,
    hari: localFilters.hari,
    jam_mulai: localFilters.jam_mulai,
    jam_selesai: localFilters.jam_selesai,
  });
};
</script>
