<template>
  <div class="relative" ref="containerRef">
    <!-- Trigger Button -->
    <div
      @click="toggleDropdown"
      :class="[
        'w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg border text-xs cursor-pointer transition-all bg-slate-50 hover:bg-white',
        isOpen ? 'border-violet-500 ring-2 ring-violet-100 bg-white' : 'border-slate-300 hover:border-slate-400',
        disabled ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''
      ]"
    >
      <div class="flex items-center gap-2 min-w-0 flex-1">
        <!-- Icon -->
        <div v-if="selectedMk" class="w-5 h-5 rounded-md bg-violet-100 text-violet-700 font-bold text-[10px] flex items-center justify-center shrink-0 border border-violet-200">
          S{{ selectedMk.semester || '?' }}
        </div>
        <svg v-else class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>

        <!-- Selected display -->
        <div v-if="selectedMk" class="flex items-center gap-1.5 min-w-0 flex-1 truncate">
          <span class="font-mono text-[10px] font-bold text-slate-700 bg-slate-100 border border-slate-200 px-1 py-0.2 rounded shrink-0">
            {{ selectedMk.kode_mk }}
          </span>
          <span class="font-semibold text-slate-900 truncate">{{ selectedMk.nama_mk }}</span>
          <span class="text-[10px] text-slate-500 font-medium shrink-0">
            ({{ selectedMk.sks_total || 2 }} SKS)
          </span>
          <span v-if="selectedMk.kurikulum" class="text-[9px] px-1.5 py-0.2 rounded font-bold bg-violet-50 text-violet-700 border border-violet-200 shrink-0">
            Kurikulum {{ selectedMk.kurikulum }}
          </span>
        </div>
        <span v-else class="text-slate-400 truncate">{{ placeholder || 'Pilih Mata Kuliah...' }}</span>
      </div>

      <div class="flex items-center gap-1 shrink-0">
        <!-- Clear Button -->
        <button
          v-if="selectedMk && allowClear && !disabled"
          type="button"
          @click.stop="clearSelection"
          class="p-0.5 text-slate-400 hover:text-slate-600 rounded hover:bg-slate-200/60 transition-colors"
          title="Hapus pilihan"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>

        <!-- Chevron Down / Up -->
        <svg
          :class="['w-4 h-4 text-slate-400 transition-transform duration-200', isOpen ? 'rotate-180 text-violet-600' : '']"
          fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
      </div>
    </div>

    <!-- Dropdown Menu -->
    <div
      v-if="isOpen"
      class="absolute left-0 right-0 top-full mt-1.5 z-50 bg-white rounded-xl border border-slate-200 shadow-xl overflow-hidden animate-in fade-in zoom-in-95 duration-100"
    >
      <!-- Search Input Header -->
      <div class="p-2 border-b border-slate-100 bg-slate-50/70 space-y-1.5">
        <div class="relative">
          <span class="absolute inset-y-0 left-2.5 flex items-center text-slate-400 pointer-events-none">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </span>
          <input
            ref="searchInputRef"
            v-model="searchQuery"
            type="text"
            placeholder="Cari kode MK, nama mata kuliah, atau semester..."
            class="w-full pl-8 pr-7 py-1.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-all"
            @keydown.down.prevent="navigateList(1)"
            @keydown.up.prevent="navigateList(-1)"
            @keydown.enter.prevent="selectHighlighted"
            @keydown.esc.prevent="closeDropdown"
          />
          <button
            v-if="searchQuery"
            type="button"
            @click="searchQuery = ''"
            class="absolute inset-y-0 right-2 flex items-center text-slate-400 hover:text-slate-600 text-xs"
          >
            ×
          </button>
        </div>

        <!-- Quick Semester Filter Tabs (if multiple semesters available) -->
        <div v-if="availableSemesters.length > 1" class="flex items-center gap-1 overflow-x-auto pb-0.5">
          <span class="text-[10px] font-semibold text-slate-400 mr-0.5">Sem:</span>
          <button
            type="button"
            @click="filterSemesterTab = 'all'"
            :class="[
              'px-1.5 py-0.5 rounded text-[10px] font-semibold transition-colors',
              filterSemesterTab === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
            ]"
          >
            Semua
          </button>
          <button
            v-for="s in availableSemesters"
            :key="s"
            type="button"
            @click="filterSemesterTab = s"
            :class="[
              'px-1.5 py-0.5 rounded text-[10px] font-semibold transition-colors',
              filterSemesterTab === s ? 'bg-violet-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
            ]"
          >
            S{{ s }}
          </button>
        </div>
      </div>

      <!-- Options List -->
      <div
        ref="listRef"
        class="max-h-60 overflow-y-auto divide-y divide-slate-50 p-1 text-xs"
      >
        <!-- Unselect Option -->
        <div
          v-if="allowClear"
          @click="clearSelection"
          :class="[
            'px-2.5 py-1.5 rounded-lg cursor-pointer flex items-center justify-between text-slate-500 hover:bg-slate-100 transition-colors',
            modelValue === null ? 'bg-slate-50 font-semibold text-slate-800' : ''
          ]"
        >
          <span class="italic text-[11px]">-- Belum Ditentukan / Kosongkan --</span>
          <span v-if="modelValue === null" class="text-violet-600 font-bold">✓</span>
        </div>

        <!-- Filtered Mata Kuliah Items -->
        <div
          v-for="(mk, index) in filteredMataKuliahs"
          :key="mk.id"
          @click="selectMk(mk)"
          :class="[
            'px-2.5 py-2 rounded-lg cursor-pointer flex items-center justify-between gap-2 transition-colors',
            mk.id === modelValue ? 'bg-violet-50 text-violet-900 font-semibold' : 'hover:bg-slate-100 text-slate-800',
            highlightedIndex === index ? 'bg-slate-100' : ''
          ]"
        >
          <div class="flex items-center gap-2.5 min-w-0">
            <!-- Semester Pill -->
            <div
              :class="[
                'w-6 h-6 rounded-md font-bold text-[10px] flex items-center justify-center shrink-0 border',
                mk.id === modelValue ? 'bg-violet-600 text-white border-violet-600' : 'bg-slate-100 text-slate-700 border-slate-200'
              ]"
            >
              S{{ mk.semester || '?' }}
            </div>

            <!-- MK Details -->
            <div class="min-w-0">
              <div class="flex items-center gap-1.5">
                <span class="font-mono text-[10px] font-bold text-slate-700 bg-slate-100 border border-slate-200 px-1 py-0.2 rounded shrink-0">
                  {{ mk.kode_mk }}
                </span>
                <span class="truncate font-medium text-slate-900">{{ mk.nama_mk }}</span>
              </div>
              <div class="flex items-center gap-2 mt-0.5 text-[10px] text-slate-500">
                <span>{{ mk.sks_total || 2 }} SKS</span>
                <span>•</span>
                <span>Semester {{ mk.semester || 1 }}</span>
                <span v-if="mk.kurikulum" class="text-violet-700 font-bold">
                  Kurikulum {{ mk.kurikulum }}
                </span>
              </div>
            </div>
          </div>

          <!-- Selection Indicator -->
          <div class="shrink-0 flex items-center">
            <span v-if="mk.id === modelValue" class="text-violet-600 font-bold text-sm">
              ✓
            </span>
          </div>
        </div>

        <!-- Empty Results -->
        <div v-if="filteredMataKuliahs.length === 0" class="p-4 text-center text-slate-400">
          <p class="text-xs">Mata kuliah tidak ditemukan untuk pencarian ini.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, nextTick, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
  modelValue: {
    type: [Number, String, null],
    default: null,
  },
  mataKuliahs: {
    type: Array,
    default: () => [],
  },
  placeholder: {
    type: String,
    default: 'Pilih Mata Kuliah...',
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  allowClear: {
    type: Boolean,
    default: true,
  },
});

const emit = defineEmits(['update:modelValue', 'change', 'select', 'clear']);

const isOpen = ref(false);
const searchQuery = ref('');
const filterSemesterTab = ref('all');
const highlightedIndex = ref(-1);

const containerRef = ref(null);
const searchInputRef = ref(null);
const listRef = ref(null);

const selectedMk = computed(() => {
  if (!props.modelValue) return null;
  return props.mataKuliahs.find(m => m.id === Number(props.modelValue) || m.id === props.modelValue) || null;
});

// All available unique semesters for quick tab
const availableSemesters = computed(() => {
  const sems = new Set();
  (props.mataKuliahs || []).forEach(m => {
    if (m.semester) sems.add(Number(m.semester));
  });
  return Array.from(sems).sort((a, b) => a - b);
});

// Filtered list based on search query and semester tab
const filteredMataKuliahs = computed(() => {
  let list = props.mataKuliahs || [];

  if (filterSemesterTab.value !== 'all') {
    list = list.filter(m => Number(m.semester) === Number(filterSemesterTab.value));
  }

  const query = searchQuery.value.trim().toLowerCase();
  if (!query) return list;

  return list.filter(mk => {
    const namaMatch = (mk.nama_mk || '').toLowerCase().includes(query);
    const kodeMatch = (mk.kode_mk || '').toLowerCase().includes(query);
    const kurMatch  = (mk.kurikulum || '').toLowerCase().includes(query);
    const semMatch  = String(mk.semester || '').includes(query);
    return namaMatch || kodeMatch || kurMatch || semMatch;
  });
});

const toggleDropdown = () => {
  if (props.disabled) return;
  isOpen.value = !isOpen.value;
  if (isOpen.value) {
    searchQuery.value = '';
    highlightedIndex.value = -1;
    nextTick(() => {
      searchInputRef.value?.focus();
    });
  }
};

const closeDropdown = () => {
  isOpen.value = false;
  searchQuery.value = '';
  highlightedIndex.value = -1;
};

const selectMk = (mk) => {
  emit('update:modelValue', mk.id);
  emit('change', mk.id);
  emit('select', mk);
  closeDropdown();
};

const clearSelection = () => {
  emit('update:modelValue', null);
  emit('change', null);
  emit('clear');
  closeDropdown();
};

const navigateList = (direction) => {
  const max = filteredMataKuliahs.value.length - 1;
  if (max < 0) return;

  let newIdx = highlightedIndex.value + direction;
  if (newIdx < 0) newIdx = max;
  if (newIdx > max) newIdx = 0;

  highlightedIndex.value = newIdx;

  nextTick(() => {
    const listEl = listRef.value;
    if (!listEl) return;
    const items = listEl.querySelectorAll('.cursor-pointer');
    const targetItem = items[newIdx + (props.allowClear ? 1 : 0)];
    if (targetItem) {
      targetItem.scrollIntoView({ block: 'nearest' });
    }
  });
};

const selectHighlighted = () => {
  if (highlightedIndex.value >= 0 && highlightedIndex.value < filteredMataKuliahs.value.length) {
    selectMk(filteredMataKuliahs.value[highlightedIndex.value]);
  }
};

// Handle outside click
const handleClickOutside = (event) => {
  if (containerRef.value && !containerRef.value.contains(event.target)) {
    closeDropdown();
  }
};

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>
