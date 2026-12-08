<template>
  <AppLayout>
    <template #header>
      <span>Pusat Pemetaan Ejaan & Master Referensi</span>
    </template>

    <div class="space-y-4 max-w-[1400px] mx-auto">
      <!-- Top Level Section Switcher -->
      <div class="bg-white dark:bg-slate-900 p-2 rounded-xl border border-slate-200/80 dark:border-slate-800 flex items-center justify-between shadow-xs">
        <div class="flex items-center gap-2">
          <button
            @click="activeTab = 'mk'"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-bold transition-colors flex items-center gap-2 cursor-pointer',
              activeTab === 'mk'
                ? 'bg-blue-600 text-white shadow-sm'
                : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'
            ]"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span>Kamus Ejaan Mata Kuliah</span>
          </button>
          <button
            @click="activeTab = 'dosen'"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-bold transition-colors flex items-center gap-2 cursor-pointer',
              activeTab === 'dosen'
                ? 'bg-blue-600 text-white shadow-sm'
                : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'
            ]"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Master Dosen Pengajar ({{ dosens?.length || 0 }})</span>
          </button>
        </div>

        <div class="text-xs font-medium text-slate-500 dark:text-slate-400 pr-2">
          <span v-if="activeTab === 'mk'" class="text-emerald-600 dark:text-emerald-400 font-bold">100% MK Terpetakan</span>
          <span v-else class="text-blue-600 dark:text-blue-400 font-bold">{{ dosens?.length || 0 }} Dosen Terdaftar</span>
        </div>
      </div>

      <!-- ================= TAB 1: PEMETAAN MATA KULIAH ================= -->
      <div v-if="activeTab === 'mk'" class="space-y-4">
        <!-- Prodi Segmented Nav -->
        <div class="bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 flex items-center justify-between shadow-xs">
          <div class="flex items-center gap-1.5 overflow-x-auto">
            <button
              v-for="prodi in prodis"
              :key="prodi.id"
              @click="switchProdi(prodi.kode)"
              :class="[
                'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors whitespace-nowrap flex items-center gap-2 cursor-pointer',
                activeProdi.kode === prodi.kode
                  ? 'bg-[#061844] text-amber-300 shadow-xs'
                  : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'
              ]"
            >
              <span>{{ prodi.kode }}</span>
              <span
                class="text-[10px] px-1.5 py-0.2 rounded-xl font-mono font-bold"
                :class="activeProdi.kode === prodi.kode ? 'bg-white/10 text-amber-300' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
              >
                {{ prodi.kode === activeProdi.kode ? synonyms.length + ' Sinonim' : '' }}
              </span>
            </button>
          </div>

          <div class="text-xs font-medium text-slate-500 dark:text-slate-400">
            Prodi Aktif: <span class="font-bold text-slate-800 dark:text-white">{{ activeProdi.nama }}</span>
          </div>
        </div>

        <!-- Two Columns: Add Form & Current Synonyms Table -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
          <!-- Add / Edit Form -->
          <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs h-fit">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800 mb-4">
              <h3 class="font-black text-xs uppercase tracking-wider text-slate-900 dark:text-white">
                Tambah Pemetaan Baru
              </h3>
              <span class="text-[10px] font-mono text-amber-600 dark:text-amber-400 font-bold">Prodi {{ activeProdi.kode }}</span>
            </div>

            <form @submit.prevent="submitSynonym" class="space-y-4">
              <!-- Raw Name -->
              <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                  Teks Mata Kuliah di Excel
                </label>
                <input
                  v-model="form.raw_name"
                  type="text"
                  placeholder="Contoh: Pemrograman Dasar (Algo 1)"
                  required
                  class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none transition-all"
                />
                <div v-if="rawNames.length > 0" class="mt-2">
                  <span class="text-[11px] text-slate-500 dark:text-slate-400">Atau pilih dari nama di jadwal:</span>
                  <select
                    @change="form.raw_name = $event.target.value"
                    class="w-full mt-1 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl p-2 text-[11px] text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                  >
                    <option value="">-- Pilih nama dari file jadwal --</option>
                    <option v-for="name in rawNames" :key="name" :value="name">
                      {{ name }}
                    </option>
                  </select>
                </div>
              </div>

              <!-- Target MK -->
              <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                  Mata Kuliah Resmi SIAKAD
                </label>
                <select
                  v-model="form.target_mk_id"
                  required
                  class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none transition-all"
                >
                  <option :value="null">-- Pilih Mata Kuliah Kurikulum --</option>
                  <option v-for="mk in mataKuliahs" :key="mk.id" :value="mk.id">
                    [{{ mk.kode_mk }}] {{ mk.nama_mk }} (Sem. {{ mk.semester }})
                  </option>
                </select>
              </div>

              <button
                type="submit"
                :disabled="submitting || !form.raw_name || !form.target_mk_id"
                class="w-full py-2.5 rounded-xl text-xs font-bold bg-[#061844] hover:bg-[#0a2563] text-white shadow-xs transition-colors disabled:opacity-50 cursor-pointer"
              >
                {{ submitting ? 'Menyimpan...' : 'Simpan Pemetaan' }}
              </button>
            </form>
          </div>

          <!-- Synonyms List -->
          <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50/60 dark:bg-slate-900/50">
              <div>
                <h3 class="font-black text-xs uppercase tracking-wider text-slate-900 dark:text-white">
                  Daftar Ejaan &amp; Sinonim Terdaftar ({{ synonyms.length }})
                </h3>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                  Setiap variasi penulisan di jadwal Excel akan otomatis dipetakan ke kode SIAKAD resmi
                </p>
              </div>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300">
                <thead class="exec-thead text-[11px] font-bold uppercase tracking-wider">
                  <tr>
                    <th class="py-2.5 px-4 w-12 text-center font-mono">No</th>
                    <th class="py-2.5 px-4">Teks Asli di Excel</th>
                    <th class="py-2.5 px-4">Dipetakan ke Mata Kuliah Resmi</th>
                    <th class="py-2.5 px-4 text-right w-16">Aksi</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                  <tr v-for="(syn, idx) in synonyms" :key="syn.id" class="hover:bg-slate-50/70 dark:hover:bg-slate-800/50">
                    <td class="py-3 px-4 text-center font-mono text-slate-400 text-[11px]">
                      {{ idx + 1 }}
                    </td>
                    <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">
                      "{{ syn.raw_name }}"
                    </td>
                    <td class="py-3 px-4">
                      <div class="flex items-center gap-1.5">
                        <span class="font-mono text-[10px] font-bold bg-slate-100 dark:bg-slate-800 px-1.5 py-0.5 rounded-xl text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700">
                          {{ syn.target_mk?.kode_mk }}
                        </span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ syn.target_mk?.nama_mk }}</span>
                      </div>
                    </td>
                    <td class="py-3 px-4 text-right">
                      <button
                        @click="deleteSynonym(syn)"
                        class="text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition-colors p-1 cursor-pointer"
                        title="Hapus sinonim"
                      >
                        <svg class="w-4 h-4 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                      </button>
                    </td>
                  </tr>

                  <tr v-if="synonyms.length === 0">
                    <td colspan="4" class="p-6 text-center text-slate-400 text-xs italic">
                      Belum ada kamus sinonim kustom untuk prodi ini.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- ================= TAB 2: MASTER DOSEN & TAMBAH DOSEN BARU ================= -->
      <div v-if="activeTab === 'dosen'" class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Form Tambah Dosen Baru -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs h-fit">
          <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800 mb-4">
            <h3 class="font-black text-xs uppercase tracking-wider text-slate-900 dark:text-white">
              Tambah Dosen Baru
            </h3>
            <span class="text-[10px] font-mono text-amber-600 dark:text-amber-400 font-bold">+ Master</span>
          </div>

          <form @submit.prevent="submitNewDosen" class="space-y-3.5">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Nama Lengkap Dosen <span class="text-red-500">*</span>
              </label>
              <input
                v-model="dosenForm.nama"
                type="text"
                placeholder="Contoh: Dr. Ir. Budi Santoso, M.T."
                required
                class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                NIP / NIDN <span class="text-slate-400 font-normal">(opsional)</span>
              </label>
              <input
                v-model="dosenForm.nip"
                type="text"
                placeholder="Kosongkan jika otomatis dibuatkan sistem"
                class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none font-mono"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Nama di Excel / Alias Lain <span class="text-slate-400 font-normal">(opsional)</span>
              </label>
              <input
                v-model="dosenForm.alias"
                type="text"
                placeholder="Contoh: Budi Santoso"
                class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              />
            </div>

            <button
              type="submit"
              :disabled="submittingDosen || !dosenForm.nama"
              class="w-full py-2.5 rounded-xl text-xs font-bold bg-[#061844] hover:bg-[#0a2563] text-white shadow-xs transition-colors disabled:opacity-50 cursor-pointer"
            >
              {{ submittingDosen ? 'Menyimpan...' : 'Simpan Dosen Baru' }}
            </button>
          </form>

          <!-- Form Tambah Alias untuk Dosen yang Sudah Ada -->
          <div class="mt-6 pt-5 border-t border-slate-200 dark:border-slate-800">
            <h4 class="font-black text-xs uppercase tracking-wider text-slate-900 dark:text-white mb-2">
              Tambah Alias Dosen Terdaftar
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-3">
              Gunakan ini jika nama dosen di file Excel disingkat atau berbeda dengan nama resmi SIAKAD.
            </p>
            <form @submit.prevent="submitAlias" class="space-y-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Pilih Dosen Resmi</label>
                <DosenSelect
                  v-model="aliasForm.target_dosen_id"
                  :dosens="dosens"
                  placeholder="Cari & pilih dosen resmi..."
                />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Nama / Ejaan di Excel</label>
                <input
                  v-model="aliasForm.alias_name"
                  type="text"
                  placeholder="Contoh: Pak Budi"
                  required
                  class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                />
              </div>
              <button
                type="submit"
                :disabled="submittingAlias || !aliasForm.target_dosen_id || !aliasForm.alias_name"
                class="w-full py-2.5 rounded-xl text-xs font-bold bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-xs disabled:opacity-50 cursor-pointer"
              >
                {{ submittingAlias ? 'Menyimpan...' : 'Tambahkan Alias' }}
              </button>
            </form>
          </div>
        </div>

        <!-- Tabel Daftar Seluruh Dosen -->
        <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden flex flex-col justify-between">
          <div>
            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/60 dark:bg-slate-900/50">
              <div>
                <h3 class="font-black text-xs uppercase tracking-wider text-slate-900 dark:text-white">
                  Daftar Master Dosen Pengajar ({{ filteredDosens.length }})
                </h3>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                  Daftar seluruh dosen terdaftar di sistem beserta NIP dan jumlah jadwal perkuliahan aktif
                </p>
              </div>
              <div>
                <input
                  v-model="dosenSearch"
                  type="text"
                  placeholder="Cari nama dosen / NIP..."
                  class="bg-white dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none w-56 shadow-xs"
                />
              </div>
            </div>

            <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
              <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300">
                <thead class="exec-thead text-[11px] font-bold uppercase tracking-wider sticky top-0">
                  <tr>
                    <th class="py-2.5 px-4 w-10 text-center font-mono">No</th>
                    <th class="py-2.5 px-4">Nama Lengkap Dosen</th>
                    <th class="py-2.5 px-4 font-mono">NIP / NIDN</th>
                    <th class="py-2.5 px-4 text-center">Jadwal Aktif</th>
                    <th class="py-2.5 px-4">Alias Terdaftar</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                  <tr v-for="(dosen, idx) in filteredDosens" :key="dosen.id" class="hover:bg-slate-50/70 dark:hover:bg-slate-800/50">
                    <td class="py-2.5 px-4 text-center font-mono text-slate-400 text-[11px]">
                      {{ idx + 1 }}
                    </td>
                    <td class="py-2.5 px-4 font-semibold text-slate-900 dark:text-white">
                      {{ dosen.nama }}
                    </td>
                    <td class="py-2.5 px-4 font-mono text-slate-600 dark:text-slate-400 text-[11px]">
                      {{ dosen.nip }}
                    </td>
                    <td class="py-2.5 px-4 text-center">
                      <span
                        class="font-mono text-[11px] font-semibold px-2.5 py-0.5 rounded-full"
                        :class="dosen.jadwals_count > 0 ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800' : 'text-slate-400'"
                      >
                        {{ dosen.jadwals_count }} sesi
                      </span>
                    </td>
                    <td class="py-2.5 px-4">
                      <div v-if="dosen.aliases && dosen.aliases.length > 0" class="flex flex-wrap gap-1">
                        <span
                          v-for="a in dosen.aliases"
                          :key="a.id"
                          class="bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 px-2 py-0.5 rounded-xl text-[10px]"
                        >
                          {{ a.alias_name }}
                        </span>
                      </div>
                      <span v-else class="text-slate-400 text-[11px] italic">-</span>
                    </td>
                  </tr>

                  <tr v-if="filteredDosens.length === 0">
                    <td colspan="5" class="p-8 text-center text-slate-400 text-xs italic">
                      Tidak ada dosen yang cocok dengan pencarian "{{ dosenSearch }}".
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import DosenSelect from '@/Components/DosenSelect.vue';
import { router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
  prodis: Array,
  activeProdi: Object,
  synonyms: Array,
  mataKuliahs: Array,
  rawNames: Array,
  unmappedCount: Number,
  dosens: Array,
  aliases: Array,
});

const activeTab = ref('mk'); // 'mk' or 'dosen'

// MK Synonyms Form
const submitting = ref(false);
const form = ref({
  prodi_id: props.activeProdi.id,
  raw_name: '',
  target_mk_id: null,
});

const switchProdi = (kode) => {
  router.get(route('mapping.index'), { prodi: kode }, { preserveState: true });
};

const submitSynonym = () => {
  form.value.prodi_id = props.activeProdi.id;
  submitting.value = true;

  router.post(route('mapping.synonyms.store'), form.value, {
    onSuccess: () => {
      form.value.raw_name = '';
      form.value.target_mk_id = null;
    },
    onFinish: () => {
      submitting.value = false;
    }
  });
};

const deleteSynonym = (syn) => {
  if (confirm(`Hapus pemetaan untuk "${syn.raw_name}"?`)) {
    router.delete(route('mapping.synonyms.destroy', { synonym: syn.id }));
  }
};

// Dosen Form & Search
const dosenSearch = ref('');
const submittingDosen = ref(false);
const dosenForm = ref({
  nama: '',
  nip: '',
  alias: '',
});

const filteredDosens = computed(() => {
  if (!props.dosens) return [];
  const q = dosenSearch.value.trim().toLowerCase();
  if (!q) return props.dosens;
  return props.dosens.filter(d => 
    d.nama.toLowerCase().includes(q) || 
    (d.nip && d.nip.toLowerCase().includes(q))
  );
});

const submitNewDosen = () => {
  submittingDosen.value = true;
  router.post(route('dosens.store'), dosenForm.value, {
    preserveScroll: true,
    onSuccess: () => {
      dosenForm.value = { nama: '', nip: '', alias: '' };
    },
    onFinish: () => {
      submittingDosen.value = false;
    }
  });
};

// Alias Form
const submittingAlias = ref(false);
const aliasForm = ref({
  target_dosen_id: null,
  alias_name: '',
});

const submitAlias = () => {
  submittingAlias.value = true;
  router.post(route('dosens.alias.store'), aliasForm.value, {
    preserveScroll: true,
    onSuccess: () => {
      aliasForm.value = { target_dosen_id: null, alias_name: '' };
    },
    onFinish: () => {
      submittingAlias.value = false;
    }
  });
};
</script>
