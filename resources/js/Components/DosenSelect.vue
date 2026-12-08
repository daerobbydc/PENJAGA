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
        <div v-if="selectedDosen" class="w-5 h-5 rounded-full bg-violet-100 text-violet-700 font-bold text-[10px] flex items-center justify-center shrink-0">
          {{ getInitials(selectedDosen.nama) }}
        </div>
        <svg v-else class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
        </svg>

        <div v-if="selectedDosen" class="flex items-center gap-1.5 min-w-0 flex-1 truncate">
          <span class="font-semibold text-slate-900 truncate">{{ selectedDosen.nama }}</span>
          <span class="text-[10px] text-slate-400 font-mono shrink-0">({{ selectedDosen.nip }})</span>
        </div>
        <span v-else class="text-slate-400 truncate">{{ placeholder || 'Pilih Dosen...' }}</span>
      </div>

      <div class="flex items-center gap-1 shrink-0">
        <!-- Clear Button -->
        <button
          v-if="selectedDosen && allowClear && !disabled"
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
      <div class="p-2 border-b border-slate-100 bg-slate-50/70">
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
            placeholder="Cari nama atau NIP dosen..."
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
      </div>

      <!-- Options List -->
      <div
        ref="listRef"
        class="max-h-56 overflow-y-auto divide-y divide-slate-50 p-1 text-xs"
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

        <!-- Filtered Dosen Items -->
        <div
          v-for="(dosen, index) in filteredDosens"
          :key="dosen.id"
          @click="selectDosen(dosen)"
          :class="[
            'px-2.5 py-2 rounded-lg cursor-pointer flex items-center justify-between gap-2 transition-colors',
            dosen.id === modelValue ? 'bg-violet-50 text-violet-900 font-semibold' : 'hover:bg-slate-100 text-slate-800',
            highlightedIndex === index ? 'bg-slate-100' : ''
          ]"
        >
          <div class="flex items-center gap-2.5 min-w-0">
            <div
              :class="[
                'w-6 h-6 rounded-full font-bold text-[10px] flex items-center justify-center shrink-0',
                dosen.id === modelValue ? 'bg-violet-600 text-white' : 'bg-slate-200 text-slate-700'
              ]"
            >
              {{ getInitials(dosen.nama) }}
            </div>
            <div class="min-w-0">
              <div class="truncate text-xs leading-tight" :title="dosen.nama">
                {{ dosen.nama }}
              </div>
              <div class="text-[10px] text-slate-400 font-mono mt-0.5">
                NIP: {{ dosen.nip }}
              </div>
            </div>
          </div>

          <div v-if="dosen.id === modelValue" class="shrink-0 text-violet-600">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
          </div>
        </div>

        <!-- Empty Results -->
        <div v-if="filteredDosens.length === 0" class="py-6 text-center text-slate-400">
          <svg class="w-6 h-6 mx-auto mb-1 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <div class="text-[11px] font-medium text-slate-600">Dosen tidak ditemukan</div>
          <div class="text-[10px] text-slate-400 mt-0.5">Coba cari dengan nama atau NIP lain</div>
        </div>
      </div>

      <!-- Footer Stats / Action -->
      <div class="px-3 py-1.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-400 font-medium">
        <span>Menampilkan {{ filteredDosens.length }} dari {{ dosens.length }} dosen</span>
        <button
          v-if="$attrs.onAddNew"
          type="button"
          @click.stop="$emit('addNew'); closeDropdown()"
          class="text-blue-600 hover:text-blue-800 font-bold"
        >
          + Tambah Baru
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, nextTick, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
  modelValue:  { type: [Number, String, null], default: null },
  dosens:      { type: Array, default: () => [] },
  placeholder: { type: String, default: 'Pilih Dosen...' },
  allowClear:  { type: Boolean, default: true },
  disabled:    { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue', 'change', 'addNew']);

const isOpen           = ref(false);
const searchQuery      = ref('');
const highlightedIndex = ref(-1);
const containerRef     = ref(null);
const searchInputRef   = ref(null);
const listRef          = ref(null);

const selectedDosen = computed(() => {
  if (!props.modelValue) return null;
  return props.dosens.find(d => Number(d.id) === Number(props.modelValue)) || null;
});

const filteredDosens = computed(() => {
  const q = searchQuery.value.trim().toLowerCase();
  if (!q) return props.dosens;
  return props.dosens.filter(d =>
    d.nama.toLowerCase().includes(q) ||
    String(d.nip || '').toLowerCase().includes(q)
  );
});

const toggleDropdown = () => {
  if (props.disabled) return;
  if (isOpen.value) {
    closeDropdown();
  } else {
    openDropdown();
  }
};

const openDropdown = () => {
  isOpen.value = true;
  searchQuery.value = '';
  highlightedIndex.value = -1;
  nextTick(() => {
    searchInputRef.value?.focus();
  });
};

const closeDropdown = () => {
  isOpen.value = false;
  searchQuery.value = '';
  highlightedIndex.value = -1;
};

const selectDosen = (dosen) => {
  emit('update:modelValue', dosen.id);
  emit('change', dosen);
  closeDropdown();
};

const clearSelection = () => {
  emit('update:modelValue', null);
  emit('change', null);
  closeDropdown();
};

const navigateList = (direction) => {
  const max = filteredDosens.value.length - 1;
  if (max < 0) return;
  highlightedIndex.value += direction;
  if (highlightedIndex.value < 0) highlightedIndex.value = 0;
  if (highlightedIndex.value > max) highlightedIndex.value = max;
};

const selectHighlighted = () => {
  if (highlightedIndex.value >= 0 && highlightedIndex.value < filteredDosens.value.length) {
    selectDosen(filteredDosens.value[highlightedIndex.value]);
  }
};

const getInitials = (name) => {
  if (!name) return '?';
  const parts = name.trim().split(/\s+/).filter(Boolean);
  if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
  return (parts[0][0] + parts[1][0]).toUpperCase();
};

const handleOutsideClick = (e) => {
  if (containerRef.value && !containerRef.value.contains(e.target)) {
    closeDropdown();
  }
};

onMounted(() => {
  document.addEventListener('click', handleOutsideClick);
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleOutsideClick);
});
</script>
