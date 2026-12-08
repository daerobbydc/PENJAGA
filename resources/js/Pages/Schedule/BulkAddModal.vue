<template>
  <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto">
    <!-- Backdrop -->
    <div
      class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
      @click="handleClose"
    ></div>

    <div class="flex min-h-full items-center justify-center p-3 sm:p-5">
      <div
        class="relative w-full max-w-6xl bg-white rounded-2xl border border-slate-200 shadow-2xl flex flex-col max-h-[92vh] overflow-hidden text-left"
      >
        <!-- Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-[#0f1d40] to-[#1e3a75] text-white flex items-center justify-between shrink-0 shadow-sm">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-amber-400">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
              </svg>
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h2 class="text-base font-bold tracking-tight">Tambah Jadwal Kolektif (Paket Semester)</h2>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-white/20 text-white">
                  Prodi {{ activeProdi.kode }}
                </span>
              </div>
              <p class="text-xs text-blue-200 mt-0.5">
                Pilih Kelas &amp; Semester untuk memuat seluruh mata kuliah, lalu lengkapi slot jadwalnya sekaligus.
              </p>
            </div>
          </div>

          <button
            type="button"
            @click="handleClose"
            class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white/80 hover:text-white flex items-center justify-center transition-colors cursor-pointer"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Configuration Bar (Class & Semester Selection) -->
        <div class="p-5 bg-slate-50 border-b border-slate-200 shrink-0">
          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-3.5 items-end">
            <!-- Rombel / Kelas Template Picker -->
            <div class="md:col-span-4">
              <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                <span>Pilih Kelas / Rombel</span>
                <span class="text-[10px] font-normal text-slate-500">Master Rombel</span>
              </label>
              <div class="flex gap-1.5">
                <select
                  v-model="selectedClassId"
                  @change="onClassSelected"
                  class="flex-1 px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0f1d40]/20 focus:border-[#0f1d40]"
                >
                  <option :value="null">-- Pilih dari Master Kelas --</option>
                  <option v-for="k in prodiClasses" :key="k.id" :value="k.id">
                    {{ k.nama_kelas }} (Sem {{ k.semester }} - {{ k.jumlah_mahasiswa || 25 }} Mhs)
                  </option>
                </select>
                <input
                  v-model="form.nama_kelas"
                  type="text"
                  placeholder="Ketik Kelas..."
                  class="w-28 px-2.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-800 uppercase focus:outline-none focus:ring-2 focus:ring-[#0f1d40]/20 focus:border-[#0f1d40]"
                  title="Nama Kelas (Contoh: TREM 1A)"
                />
              </div>
            </div>

            <!-- Semester -->
            <div class="md:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Semester</label>
              <select
                v-model.number="form.semester"
                @change="loadSubjects"
                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0f1d40]/20 focus:border-[#0f1d40]"
              >
                <option v-for="s in 8" :key="s" :value="s">Semester {{ s }}</option>
              </select>
            </div>

            <!-- Sistem Kuliah -->
            <div class="md:col-span-3">
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Sistem Kuliah</label>
              <select
                v-model.number="form.sistem_kuliah"
                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0f1d40]/20 focus:border-[#0f1d40]"
              >
                <option :value="1">Reguler Pagi</option>
                <option :value="2">Reguler Sore</option>
                <option :value="3">Hybrid / Daring</option>
              </select>
            </div>

            <!-- Kapasitas Default -->
            <div class="md:col-span-1">
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Kapasitas</label>
              <input
                v-model.number="form.kapasitas_default"
                @input="syncDefaultCapacity"
                type="number"
                min="1"
                class="w-full px-2.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0f1d40]/20 focus:border-[#0f1d40]"
              />
            </div>

            <!-- Muat Ulang MK Button -->
            <div class="md:col-span-2 flex items-center">
              <button
                type="button"
                @click="loadSubjects"
                class="w-full px-3 py-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors cursor-pointer shadow-2xs"
                title="Tarik kembali mata kuliah sesuai semester terpilih"
              >
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span>Muat MK Sem {{ form.semester }}</span>
              </button>
            </div>
          </div>

          <!-- Quick Fill Toolbar -->
          <div v-if="items.length > 0" class="mt-4 pt-3.5 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 flex-wrap">
              <span class="font-bold text-slate-600 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span>Aksi Cepat:</span>
              </span>

              <!-- Auto spread days -->
              <button
                type="button"
                @click="distributeDays"
                class="px-2.5 py-1 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-medium transition-colors cursor-pointer"
                title="Bagi rata mata kuliah ke hari Senin s/d Jum'at secara berurutan"
              >
                📅 Bagi Rata Hari (Sen-Jum)
              </button>

              <!-- Apply Room to all enabled -->
              <div class="flex items-center gap-1">
                <select
                  v-model="quickRoomId"
                  @change="applyQuickRoom"
                  class="px-2 py-1 bg-white border border-slate-300 rounded text-xs text-slate-700 focus:outline-none"
                >
                  <option :value="null">-- Set Ruang Seragam --</option>
                  <option v-for="r in masterRefs.ruangans" :key="r.id" :value="r.id">
                    {{ r.nama }} (Kapasitas: {{ r.kapasitas }})
                  </option>
                </select>
              </div>

              <!-- Quick Time Preset -->
              <div class="flex items-center gap-1">
                <select
                  v-model="quickTimePreset"
                  @change="applyQuickTime"
                  class="px-2 py-1 bg-white border border-slate-300 rounded text-xs text-slate-700 focus:outline-none"
                >
                  <option value="">-- Set Jam Mulai Seragam --</option>
                  <option value="08:00">Pagi (08:00)</option>
                  <option value="09:40">Pagi (09:40)</option>
                  <option value="10:00">Siang (10:00)</option>
                  <option value="13:00">Siang (13:00)</option>
                  <option value="15:30">Sore (15:30)</option>
                  <option value="17:00">Malam (17:00)</option>
                </select>
              </div>
            </div>

            <!-- Add custom MK trigger -->
            <button
              type="button"
              @click="showAddCustomMk = !showAddCustomMk"
              class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold flex items-center gap-1 cursor-pointer transition-colors"
            >
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
              </svg>
              <span>Tambah MK Lintas Semester / Pilihan</span>
            </button>
          </div>

          <!-- Add custom MK drawer row -->
          <div v-if="showAddCustomMk" class="mt-3 p-3 bg-white border border-indigo-200 rounded-xl flex items-center gap-3">
            <span class="text-xs font-bold text-indigo-900 shrink-0">Pilih MK Lain:</span>
            <select
              v-model="customMkId"
              class="flex-1 px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-lg text-xs text-slate-800 focus:outline-none focus:bg-white"
            >
              <option :value="null">-- Cari Mata Kuliah --</option>
              <option v-for="mk in allProdiMks" :key="mk.id" :value="mk.id">
                [{{ mk.kode_mk }}] {{ mk.nama_mk }} (Sem {{ mk.semester }} - {{ mk.sks_total }} SKS)
              </option>
            </select>
            <button
              type="button"
              @click="addCustomSubject"
              :disabled="!customMkId"
              class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white rounded-lg text-xs font-semibold cursor-pointer transition-colors"
            >
              + Masukkan ke Tabel
            </button>
          </div>
        </div>

        <!-- Subjects Table (Main Grid) -->
        <div class="flex-1 overflow-y-auto p-5">
          <!-- Empty state -->
          <div v-if="items.length === 0" class="text-center py-12 px-4">
            <div class="w-14 h-14 rounded-2xl bg-slate-100 border border-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-3">
              <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
            </div>
            <h4 class="text-sm font-bold text-slate-700">Belum ada mata kuliah yang dimuat</h4>
            <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">
              Pilih kelas dan semester di bagian atas, lalu klik tombol <strong>"Muat MK"</strong> untuk memunculkan paket kurikulum.
            </p>
          </div>

          <!-- Table with data -->
          <div v-else class="border border-slate-200 rounded-xl overflow-hidden shadow-2xs">
            <table class="w-full text-left text-xs border-collapse">
              <thead>
                <tr class="bg-slate-100/90 text-slate-700 border-b border-slate-200 font-bold">
                  <th class="py-2.5 px-3 w-10 text-center">
                    <input
                      type="checkbox"
                      :checked="isAllChecked"
                      @change="toggleCheckAll"
                      class="rounded border-slate-300 text-[#0f1d40] focus:ring-0 cursor-pointer"
                      title="Pilih / Batalkan semua"
                    />
                  </th>
                  <th class="py-2.5 px-3 min-w-[220px]">Mata Kuliah</th>
                  <th class="py-2.5 px-3 min-w-[200px]">Dosen Pengampu</th>
                  <th class="py-2.5 px-3 w-28">Hari</th>
                  <th class="py-2.5 px-3 w-44">Jam Mulai - Selesai</th>
                  <th class="py-2.5 px-3 min-w-[170px]">Ruangan Kuliah</th>
                  <th class="py-2.5 px-3 w-20">Kapasitas</th>
                  <th class="py-2.5 px-2 w-10 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200 bg-white">
                <tr
                  v-for="(row, idx) in items"
                  :key="row.id_temp"
                  :class="[
                    'transition-colors',
                    row.is_enabled ? 'hover:bg-slate-50/70' : 'bg-slate-50/50 opacity-60'
                  ]"
                >
                  <!-- Checkbox -->
                  <td class="py-2 px-3 text-center">
                    <input
                      type="checkbox"
                      v-model="row.is_enabled"
                      class="rounded border-slate-300 text-[#0f1d40] focus:ring-0 cursor-pointer"
                    />
                  </td>

                  <!-- Subject Details -->
                  <td class="py-2 px-3">
                    <div class="font-bold text-slate-900 leading-snug">
                      {{ row.nama_mk }}
                    </div>
                    <div class="flex items-center gap-1.5 mt-0.5 font-mono text-[10px] text-slate-500">
                      <span class="bg-slate-100 px-1 py-0.2 rounded border border-slate-200 font-semibold text-slate-700">
                        {{ row.kode_mk }}
                      </span>
                      <span class="bg-blue-50 text-blue-700 px-1.5 py-0.2 rounded font-bold">
                        {{ row.sks_total }} SKS
                      </span>
                      <span v-if="row.kurikulum" class="text-slate-400">
                        Kur {{ row.kurikulum }}
                      </span>
                    </div>
                  </td>

                  <!-- Dosen -->
                  <td class="py-2 px-3">
                    <select
                      v-model="row.dosen_id"
                      :disabled="!row.is_enabled"
                      class="w-full px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-slate-400 disabled:bg-slate-100"
                    >
                      <option :value="null">-- Pilih Dosen --</option>
                      <option v-for="d in masterRefs.dosens" :key="d.id" :value="d.id">
                        {{ d.nama }}
                      </option>
                    </select>
                  </td>

                  <!-- Hari -->
                  <td class="py-2 px-3">
                    <select
                      v-model.number="row.hari"
                      :disabled="!row.is_enabled"
                      class="w-full px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-slate-400 disabled:bg-slate-100"
                    >
                      <option :value="1">Senin</option>
                      <option :value="2">Selasa</option>
                      <option :value="3">Rabu</option>
                      <option :value="4">Kamis</option>
                      <option :value="5">Jum'at</option>
                      <option :value="6">Sabtu</option>
                    </select>
                  </td>

                  <!-- Jam Mulai - Selesai -->
                  <td class="py-2 px-3">
                    <div class="flex items-center gap-1">
                      <input
                        v-model="row.jam_mulai"
                        @change="recalculateEndTime(row)"
                        type="time"
                        :disabled="!row.is_enabled"
                        class="w-20 px-1.5 py-1 bg-slate-50 border border-slate-200 rounded text-xs font-mono text-slate-800 text-center focus:bg-white focus:outline-none disabled:bg-slate-100"
                        title="Jam Mulai"
                      />
                      <span class="text-slate-400 font-bold">-</span>
                      <input
                        v-model="row.jam_selesai"
                        type="time"
                        :disabled="!row.is_enabled"
                        class="w-20 px-1.5 py-1 bg-slate-50 border border-slate-200 rounded text-xs font-mono text-slate-800 text-center focus:bg-white focus:outline-none disabled:bg-slate-100"
                        title="Jam Selesai"
                      />
                    </div>
                  </td>

                  <!-- Ruangan -->
                  <td class="py-2 px-3">
                    <select
                      v-model="row.ruangan_id"
                      :disabled="!row.is_enabled"
                      class="w-full px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-slate-400 disabled:bg-slate-100"
                    >
                      <option :value="null">-- Pilih Ruang --</option>
                      <option v-for="r in masterRefs.ruangans" :key="r.id" :value="r.id">
                        {{ r.nama }} (Kapasitas: {{ r.kapasitas }})
                      </option>
                    </select>
                  </td>

                  <!-- Kapasitas -->
                  <td class="py-2 px-3">
                    <input
                      v-model.number="row.kapasitas"
                      type="number"
                      min="1"
                      :disabled="!row.is_enabled"
                      class="w-full px-2 py-1 bg-slate-50 border border-slate-200 rounded text-xs font-medium text-slate-800 text-center focus:bg-white focus:outline-none disabled:bg-slate-100"
                    />
                  </td>

                  <!-- Remove Row -->
                  <td class="py-2 px-2 text-center">
                    <button
                      type="button"
                      @click="removeRow(idx)"
                      class="p-1 text-slate-400 hover:text-rose-600 rounded transition-colors cursor-pointer"
                      title="Hapus baris ini dari daftar"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Alert / Error message -->
          <div v-if="errorMessage" class="mt-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>{{ errorMessage }}</span>
          </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0">
          <div class="flex items-center gap-3 text-xs text-slate-600">
            <span class="flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
              <span><strong>{{ enabledCount }}</strong> dari {{ items.length }} mata kuliah siap ditambahkan</span>
            </span>
            <span class="text-slate-300">|</span>
            <span>Total <strong>{{ totalSksCount }}</strong> SKS</span>
          </div>

          <div class="flex items-center gap-2.5 w-full sm:w-auto justify-end">
            <button
              type="button"
              @click="handleClose"
              class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 transition-colors cursor-pointer"
            >
              Batal
            </button>
            <button
              type="button"
              @click="submitBulk"
              :disabled="saving || enabledCount === 0"
              class="px-5 py-2 rounded-xl text-xs font-bold bg-[#0f1d40] hover:bg-[#162a5c] disabled:opacity-50 text-white shadow-md shadow-[#0f1d40]/25 transition-all flex items-center gap-2 cursor-pointer"
            >
              <svg v-if="saving" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span>{{ saving ? 'Menyimpan Semua...' : `Simpan ${enabledCount} Jadwal` }}</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
  show: {
    type: Boolean,
    default: false,
  },
  activeProdi: {
    type: Object,
    required: true,
  },
  masterRefs: {
    type: Object,
    required: true,
  },
  initialPreset: {
    type: Object,
    default: () => ({}),
  },
});

const emit = defineEmits(['close', 'saved']);

// Selected Master Class
const selectedClassId = ref(null);

// Form State
const form = ref({
  nama_kelas: '',
  semester: 1,
  sistem_kuliah: 1,
  id_kelas_mhs: 'AP',
  kapasitas_default: 25,
});

// Items in the table
const items = ref([]);

// Quick fill states
const quickRoomId = ref(null);
const quickTimePreset = ref('');
const showAddCustomMk = ref(false);
const customMkId = ref(null);

const saving = ref(false);
const errorMessage = ref(null);

// Classes available for current prodi
const prodiClasses = computed(() => {
  return (props.masterRefs?.kelases || []).filter(
    k => !props.activeProdi?.id || k.prodi_id === props.activeProdi.id
  );
});

// All subjects for current prodi
const allProdiMks = computed(() => {
  return props.masterRefs?.mataKuliahs || [];
});

// Enabled count
const enabledCount = computed(() => {
  return items.value.filter(i => i.is_enabled).length;
});

// Total SKS
const totalSksCount = computed(() => {
  return items.value
    .filter(i => i.is_enabled)
    .reduce((sum, item) => sum + (Number(item.sks_total) || 0), 0);
});

// Check all state
const isAllChecked = computed(() => {
  return items.value.length > 0 && items.value.every(i => i.is_enabled);
});

const toggleCheckAll = (e) => {
  const val = e.target.checked;
  items.value.forEach(i => {
    i.is_enabled = val;
  });
};

// Calculate end time based on start time and SKS (50 min per SKS)
const calculateEndTimeFromSks = (startTimeStr, sks) => {
  try {
    const [hStr, mStr] = startTimeStr.split(':');
    let h = parseInt(hStr, 10);
    let m = parseInt(mStr, 10);
    const durationMinutes = (sks || 2) * 50;
    const totalMinutes = h * 60 + m + durationMinutes;
    const endH = Math.floor(totalMinutes / 60) % 24;
    const endM = totalMinutes % 60;
    return `${String(endH).padStart(2, '0')}:${String(endM).padStart(2, '0')}`;
  } catch (err) {
    return '09:40';
  }
};

const recalculateEndTime = (row) => {
  if (row.jam_mulai) {
    row.jam_selesai = calculateEndTimeFromSks(row.jam_mulai, row.sks_total);
  }
};

// Sync default capacity across rows
const syncDefaultCapacity = () => {
  if (form.value.kapasitas_default && form.value.kapasitas_default > 0) {
    items.value.forEach(row => {
      row.kapasitas = form.value.kapasitas_default;
    });
  }
};

// Load subjects matching the selected semester
const loadSubjects = () => {
  errorMessage.value = null;
  const sem = Number(form.value.semester);
  const matched = (props.masterRefs?.mataKuliahs || []).filter(
    mk => Number(mk.semester) === sem
  );

  let startSlot = '08:00';
  items.value = matched.map((mk, idx) => {
    const sks = mk.sks_total || 2;
    const endTime = calculateEndTimeFromSks(startSlot, sks);
    return {
      id_temp: `mk_${mk.id}_${Date.now()}_${idx}`,
      mata_kuliah_id: mk.id,
      kode_mk: mk.kode_mk,
      nama_mk: mk.nama_mk,
      sks_total: sks,
      kurikulum: mk.kurikulum || '',
      dosen_id: null,
      hari: ((idx % 5) + 1), // Auto-stagger Monday through Friday
      jam_mulai: startSlot,
      jam_selesai: endTime,
      ruangan_id: null,
      kapasitas: form.value.kapasitas_default || 25,
      is_enabled: true,
    };
  });
};

// On Master Class selected
const onClassSelected = () => {
  if (!selectedClassId.value) return;
  const found = prodiClasses.value.find(k => k.id === selectedClassId.value);
  if (found) {
    form.value.nama_kelas = found.nama_kelas;
    form.value.semester = found.semester || 1;
    form.value.sistem_kuliah = found.sistem_kuliah || 1;
    form.value.id_kelas_mhs = found.id_kelas_mhs || 'AP';
    form.value.kapasitas_default = found.jumlah_mahasiswa || 25;
    loadSubjects();
  }
};

// Distribute days evenly across 5 weekdays
const distributeDays = () => {
  let day = 1;
  items.value.forEach(item => {
    if (item.is_enabled) {
      item.hari = day;
      day = (day % 5) + 1; // 1 to 5 (Senin - Jumat)
    }
  });
};

// Set room for all enabled rows
const applyQuickRoom = () => {
  if (quickRoomId.value) {
    items.value.forEach(item => {
      if (item.is_enabled) {
        item.ruangan_id = quickRoomId.value;
      }
    });
    quickRoomId.value = null;
  }
};

// Set start time for all enabled rows
const applyQuickTime = () => {
  if (quickTimePreset.value) {
    items.value.forEach(item => {
      if (item.is_enabled) {
        item.jam_mulai = quickTimePreset.value;
        item.jam_selesai = calculateEndTimeFromSks(item.jam_mulai, item.sks_total);
      }
    });
    quickTimePreset.value = '';
  }
};

// Add custom subject from outside semester
const addCustomSubject = () => {
  if (!customMkId.value) return;
  const found = allProdiMks.value.find(m => m.id === customMkId.value);
  if (!found) return;

  const sks = found.sks_total || 2;
  const startSlot = '08:00';
  const endTime = calculateEndTimeFromSks(startSlot, sks);

  items.value.push({
    id_temp: `custom_${found.id}_${Date.now()}`,
    mata_kuliah_id: found.id,
    kode_mk: found.kode_mk,
    nama_mk: found.nama_mk,
    sks_total: sks,
    kurikulum: found.kurikulum || '',
    dosen_id: null,
    hari: 1,
    jam_mulai: startSlot,
    jam_selesai: endTime,
    ruangan_id: null,
    kapasitas: form.value.kapasitas_default || 25,
    is_enabled: true,
  });

  customMkId.value = null;
  showAddCustomMk.value = false;
};

// Remove row
const removeRow = (index) => {
  items.value.splice(index, 1);
};

// Handle close
const handleClose = () => {
  if (saving.value) return;
  errorMessage.value = null;
  emit('close');
};

// Submit bulk
const submitBulk = () => {
  errorMessage.value = null;

  if (!form.value.nama_kelas || !form.value.nama_kelas.trim()) {
    errorMessage.value = 'Nama kelas / rombel wajib diisi.';
    return;
  }

  const enabledItems = items.value.filter(i => i.is_enabled);
  if (enabledItems.length === 0) {
    errorMessage.value = 'Pilih minimal 1 mata kuliah untuk dijadwalkan.';
    return;
  }

  // Validate start & end time
  for (const item of enabledItems) {
    if (!item.jam_mulai || !item.jam_selesai) {
      errorMessage.value = `Jam mulai dan selesai wajib diisi untuk mata kuliah ${item.nama_mk}.`;
      return;
    }
  }

  saving.value = true;

  const payload = {
    prodi_id: props.activeProdi.id,
    nama_kelas: form.value.nama_kelas.trim().toUpperCase(),
    id_kelas_mhs: form.value.id_kelas_mhs || 'AP',
    sistem_kuliah: form.value.sistem_kuliah,
    schedules: enabledItems.map(item => ({
      mata_kuliah_id: item.mata_kuliah_id,
      dosen_id: item.dosen_id || null,
      ruangan_id: item.ruangan_id || null,
      hari: item.hari,
      jam_mulai: item.jam_mulai,
      jam_selesai: item.jam_selesai,
      kapasitas: item.kapasitas || form.value.kapasitas_default || 25,
      kurikulum: item.kurikulum || null,
    })),
  };

  router.post(route('schedules.bulk-store'), payload, {
    preserveScroll: true,
    onSuccess: () => {
      saving.value = false;
      emit('saved');
      emit('close');
    },
    onError: (errors) => {
      saving.value = false;
      errorMessage.value = Object.values(errors)[0] || 'Terjadi kesalahan saat menyimpan jadwal kolektif.';
    },
  });
};

// Watch initial preset when modal opens
watch(
  () => props.show,
  (newVal) => {
    if (newVal) {
      errorMessage.value = null;
      if (props.initialPreset?.nama_kelas) {
        form.value.nama_kelas = props.initialPreset.nama_kelas;
        form.value.semester = props.initialPreset.semester || 1;
        form.value.sistem_kuliah = props.initialPreset.sistem_kuliah || 1;
        form.value.id_kelas_mhs = props.initialPreset.id_kelas_mhs || 'AP';
        form.value.kapasitas_default = props.initialPreset.kapasitas || 25;
        // Check if exists in master classes
        const match = prodiClasses.value.find(c => c.nama_kelas === form.value.nama_kelas);
        selectedClassId.value = match ? match.id : null;
        loadSubjects();
      } else {
        // Reset to default
        selectedClassId.value = null;
        form.value = {
          nama_kelas: '',
          semester: 1,
          sistem_kuliah: 1,
          id_kelas_mhs: 'AP',
          kapasitas_default: 25,
        };
        items.value = [];
        loadSubjects();
      }
    }
  },
  { immediate: true }
);
</script>
