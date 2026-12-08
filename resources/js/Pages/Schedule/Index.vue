<template>
  <AppLayout>
    <template #header>
      <span>Daftar & Editor Jadwal Perkuliahan</span>
    </template>

    <div class="space-y-4 max-w-[1400px] mx-auto">
      <!-- Prodi Segmented Navigation & Top Actions -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs border-l-4 border-l-[#061844] dark:border-l-amber-400">
        <!-- Prodi Nav Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto">
          <button
            v-for="prodi in prodis"
            :key="prodi.id"
            @click="switchProdi(prodi.kode)"
            :class="[
              'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap flex items-center gap-2',
              activeProdi.kode === prodi.kode
                ? 'bg-[#061844] text-amber-300 shadow-xs'
                : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'
            ]"
          >
            <span>{{ prodi.kode }}</span>
            <span
              v-if="$page.props.auth?.user?.prodi_id === prodi.id"
              class="text-[9px] px-1.5 py-0.2 rounded-full font-bold"
              :class="activeProdi.kode === prodi.kode ? 'bg-emerald-500/20 text-emerald-200 border border-emerald-400/30' : 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800'"
            >
              Prodi Anda
            </span>
            <span
              v-else-if="!$page.props.auth?.user?.is_superadmin"
              class="text-[9px] px-1 py-0.2 rounded text-slate-400 font-normal"
            >
              Tinjau
            </span>
            <span
              class="text-[10px] px-1.5 py-0.2 rounded-xl font-mono font-bold"
              :class="activeProdi.kode === prodi.kode ? 'bg-white/10 text-amber-300' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
            >
              {{ prodi.kode === activeProdi.kode ? jadwals.length : '' }}
            </span>
          </button>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2 shrink-0 flex-wrap">
          <button
            v-if="canManage"
            @click="openBulkModal()"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-300 transition-colors cursor-pointer"
            title="Tambah paket jadwal seluruh mata kuliah untuk satu rombel/semester sekaligus"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            <span>Tambah Kolektif</span>
          </button>

          <button
            v-if="canManage"
            @click="openAddDrawer()"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#061844] hover:bg-[#0a2563] text-white shadow-xs transition-colors cursor-pointer"
          >
            <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Jadwal</span>
          </button>

          <a
            :href="route('export.download', { prodi: activeProdi.id })"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition-colors"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            <span>Ekspor {{ activeProdi.kode }} (.xlsx)</span>
          </a>
        </div>
      </div>

      <!-- Read-Only Banner for other Prodi -->
      <div v-if="!canManage" class="p-3.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 text-amber-900 dark:text-amber-200 text-xs flex items-center justify-between shadow-xs">
        <div class="flex items-center gap-2.5">
          <div class="w-7 h-7 rounded-xl bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400 flex items-center justify-center shrink-0 border border-amber-200 dark:border-amber-800">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
          </div>
          <div>
            <span class="font-bold">Mode Tinjau (Read-Only):</span>
            <span class="text-amber-800 dark:text-amber-300 ml-1">
              Anda sedang melihat jadwal <strong>Prodi {{ activeProdi.nama }} ({{ activeProdi.kode }})</strong>. Hanya Admin Prodi {{ activeProdi.kode }} atau Super Admin yang dapat menambah, mengubah, atau menghapus jadwal ini.
            </span>
          </div>
        </div>
        <span class="text-[10px] font-bold uppercase tracking-wider bg-amber-200/80 dark:bg-amber-900/50 text-amber-800 dark:text-amber-300 px-2.5 py-0.5 rounded-full shrink-0">
          Hanya Lihat
        </span>
      </div>

      <!-- Filters Toolbar -->
      <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between shadow-xs">
        <!-- Search Field -->
        <div class="relative flex-1 max-w-md">
          <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </span>
          <input
            v-model="search"
            @input="applyFilters"
            type="text"
            placeholder="Cari berdasarkan MK, nama dosen, ruang, atau kelas..."
            class="w-full pl-8 pr-3 py-2 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none transition-all"
          />
        </div>

        <!-- Filter Dropdowns & View Switcher -->
        <div class="flex items-center gap-2 overflow-x-auto flex-wrap sm:flex-nowrap">
          <!-- Semester Filter -->
          <select
            v-model="filterSemester"
            class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-2.5 py-2 text-xs text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none font-medium"
          >
            <option value="all">Semua Semester</option>
            <option v-for="sem in availableSemesters" :key="sem" :value="sem">
              Semester {{ sem }}
            </option>
          </select>

          <!-- Kelas Filter -->
          <select
            v-model="filterKelas"
            class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-2.5 py-2 text-xs text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none font-medium"
          >
            <option value="all">Semua Kelas</option>
            <option v-for="c in availableClasses" :key="c" :value="c">
              {{ c }}
            </option>
          </select>

          <!-- Kurikulum Filter -->
          <select
            v-if="availableKurikulums.length > 0"
            v-model="filterKurikulum"
            class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-2.5 py-2 text-xs text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none font-medium"
          >
            <option value="all">Semua Kurikulum</option>
            <option v-for="k in availableKurikulums" :key="k" :value="k">
              Kurikulum {{ k }}
            </option>
          </select>

          <!-- Sistem Kuliah Filter -->
          <select
            v-model="filterSistem"
            @change="applyFilters"
            class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-2.5 py-2 text-xs text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none font-medium"
          >
            <option value="all">Semua Sistem</option>
            <option value="1">Reguler Pagi</option>
            <option value="2">Reguler Sore</option>
            <option value="3">Hybrid / Daring</option>
          </select>

          <!-- Status Filter -->
          <select
            v-model="status"
            @change="applyFilters"
            class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-2.5 py-2 text-xs text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
          >
            <option value="all">Semua Status</option>
            <option value="valid">Siap Ekspor (Lengkap)</option>
            <option value="review">Perlu Review</option>
            <option value="conflict">Terdeteksi Bentrok</option>
            <option value="joint">Kelas Gabungan</option>
          </select>

          <!-- Hari Filter -->
          <select
            v-model="hari"
            @change="applyFilters"
            class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-2.5 py-2 text-xs text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
          >
            <option value="all">Semua Hari</option>
            <option value="1">Senin</option>
            <option value="2">Selasa</option>
            <option value="3">Rabu</option>
            <option value="4">Kamis</option>
            <option value="5">Jum'at</option>
            <option value="6">Sabtu</option>
          </select>

          <!-- View Mode Toggle -->
          <div class="flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200 shrink-0 ml-auto sm:ml-1">
            <button
              type="button"
              @click="viewMode = 'grouped'"
              :class="[
                'flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold transition-all',
                viewMode === 'grouped'
                  ? 'bg-white text-slate-900 shadow-sm'
                  : 'text-slate-500 hover:text-slate-800'
              ]"
              title="Kelompokkan jadwal per semester dan kelas"
            >
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
              </svg>
              <span>Per Semester &amp; Kelas</span>
            </button>
            <button
              type="button"
              @click="viewMode = 'flat'"
              :class="[
                'flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold transition-all',
                viewMode === 'flat'
                  ? 'bg-white text-slate-900 shadow-sm'
                  : 'text-slate-500 hover:text-slate-800'
              ]"
              title="Tampilkan satu tabel flat"
            >
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
              </svg>
              <span>Tabel Semua</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Conflict Report Panel -->
      <div v-if="conflictItems.length > 0" class="bg-white rounded-xl border border-rose-200 shadow-sm overflow-hidden">
        <!-- Header -->
        <button
          @click="conflictPanelOpen = !conflictPanelOpen"
          class="w-full flex items-center justify-between px-4 py-3 bg-rose-50 hover:bg-rose-100 transition-colors text-left"
        >
          <div class="flex items-center gap-2.5">
            <div class="w-6 h-6 rounded-full bg-rose-500 flex items-center justify-center shrink-0">
              <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <div>
              <span class="font-bold text-sm text-rose-900">Laporan Bentrok Jadwal</span>
              <span class="ml-2 text-xs font-semibold text-rose-600 bg-rose-100 border border-rose-200 px-2 py-0.5 rounded-full">
                {{ conflictItems.length }} sesi bermasalah
              </span>
            </div>
          </div>
          <svg
            :class="['w-4 h-4 text-rose-500 transition-transform duration-200', conflictPanelOpen ? 'rotate-180' : '']"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <!-- Collapsible Body -->
        <div v-if="conflictPanelOpen" class="divide-y divide-rose-100">
          <div
            v-for="item in conflictItems"
            :key="item.id"
            class="px-4 py-3 hover:bg-rose-50/50 transition-colors"
          >
            <div class="flex items-start gap-3">
              <!-- Color block -->
              <div class="w-1 self-stretch bg-rose-400 rounded-full shrink-0 min-h-[2rem]"></div>
              <div class="flex-1 min-w-0">
                <!-- Class & Subject -->
                <div class="flex flex-wrap items-center gap-2 mb-1">
                  <span class="font-bold text-xs text-slate-900">{{ item.nama_kelas }}</span>
                  <span class="font-mono text-[11px] bg-slate-100 border border-slate-200 text-slate-700 px-1.5 py-0.5 rounded">{{ item.mata_kuliah?.kode_mk || '–' }}</span>
                  <span class="text-xs text-slate-600 font-medium">{{ item.mata_kuliah?.nama_mk || item.raw_mk }}</span>
                </div>
                <!-- Time & Room -->
                <div class="flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] text-slate-500 mb-2">
                  <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'][item.hari] }}
                    {{ item.jam_mulai }}–{{ item.jam_selesai }}
                  </span>
                  <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    {{ item.ruangan?.nama || item.raw_ruang || 'Ruang ?' }}
                  </span>
                  <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    {{ item.dosen?.nama || item.raw_dosen || 'Dosen ?' }}
                  </span>
                </div>
                <!-- Conflict Reasons -->
                <div class="space-y-1">
                  <div
                    v-for="(reason, rIdx) in (item.conflict_reasons || ['Terdeteksi bentrok jadwal'])"
                    :key="rIdx"
                    class="flex items-start gap-1.5 text-[11px]"
                  >
                    <svg class="w-3 h-3 text-rose-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-rose-800 font-medium leading-relaxed">{{ reason }}</span>
                  </div>
                </div>
              </div>
              <!-- Quick Edit Button -->
              <button
                @click="openDrawer(item)"
                class="shrink-0 px-2.5 py-1 rounded text-[11px] font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-colors"
              >
                {{ canManage ? 'Edit' : 'Lihat' }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Bulk Selection Banner -->
      <div v-if="selectedIds.length > 0 && canManage" class="bg-blue-50 border border-blue-200 p-3 rounded-xl flex items-center justify-between shadow-sm">
        <div class="text-xs font-semibold text-blue-900">
          {{ selectedIds.length }} baris dipilih untuk aksi massal
        </div>
        <div class="flex items-center gap-2">
          <button
            @click="bulkAssignRoom"
            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-blue-300 text-blue-900 hover:bg-blue-100 transition-colors shadow-sm"
          >
            Tetapkan Ruang Massal
          </button>
          <button
            @click="bulkAssignCapacity"
            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-blue-300 text-blue-900 hover:bg-blue-100 transition-colors shadow-sm"
          >
            Ubah Kapasitas
          </button>
          <button
            @click="bulkDelete"
            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-rose-300 text-rose-700 hover:bg-rose-50 transition-colors shadow-sm flex items-center gap-1.5"
          >
            <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            <span>Hapus Terpilih</span>
          </button>
        </div>
      </div>

      <!-- ================= GROUPED VIEW (SEMESTER & KELAS) ================= -->
      <div v-if="viewMode === 'grouped'" class="space-y-6">
        <!-- Grouped View Toolbar Controls -->
        <div class="flex items-center justify-between text-xs text-slate-500 px-1">
          <div class="flex items-center gap-2">
            <span class="font-bold text-slate-800">Dikelompokkan Berdasarkan Semester &amp; Kelas</span>
            <span>•</span>
            <span class="font-medium text-slate-600">{{ filteredJadwals.length }} sesi terfilter</span>
            <span>•</span>
            <span class="font-medium text-slate-600">{{ groupedData.length }} Semester</span>
          </div>
          <div class="flex items-center gap-2">
            <button
              type="button"
              @click="expandAll"
              class="text-[11px] font-semibold text-slate-600 hover:text-slate-900 px-2 py-0.5 rounded hover:bg-slate-200/60 transition-colors"
            >
              Buka Semua
            </button>
            <span class="text-slate-300">|</span>
            <button
              type="button"
              @click="collapseAll"
              class="text-[11px] font-semibold text-slate-600 hover:text-slate-900 px-2 py-0.5 rounded hover:bg-slate-200/60 transition-colors"
            >
              Tutup Semua
            </button>
          </div>
        </div>

        <!-- Semester Accordion Sections -->
        <div
          v-for="semGroup in groupedData"
          :key="'sem-' + semGroup.semester"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden"
        >
          <!-- Semester Header Accordion Bar -->
          <div
            @click="toggleSemester(semGroup.semester)"
            class="px-5 py-3.5 bg-gradient-to-r from-[#0a142e] via-[#0f1d40] to-[#162a5c] text-white flex items-center justify-between cursor-pointer select-none transition-colors border-b border-blue-900/30"
          >
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-xl bg-white/10 text-white flex items-center justify-center font-bold text-xs border border-white/10 shrink-0">
                S{{ semGroup.semester }}
              </div>
              <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                  <h2 class="text-sm font-bold text-white tracking-wide">
                    Semester {{ semGroup.semester }}
                  </h2>
                  <span class="text-[11px] bg-white/15 text-slate-200 px-2 py-0.5 rounded-full font-medium">
                    {{ (semGroup.classList || []).length }} Kelas
                  </span>
                  <span
                    v-if="semGroup.hybridClassesCount > 0"
                    class="text-[10px] bg-purple-500/85 text-white px-2 py-0.5 rounded-full font-bold flex items-center gap-1 shadow-2xs"
                  >
                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                    {{ semGroup.hybridClassesCount }} Hybrid
                  </span>
                  <span class="text-[11px] bg-white/15 text-slate-200 px-2 py-0.5 rounded-full font-medium">
                    {{ semGroup.totalSesi }} Sesi ({{ semGroup.totalSks }} SKS)
                  </span>
                  <span
                    v-if="semGroup.hasConflict"
                    class="text-[10px] bg-rose-500/90 text-white px-2 py-0.5 rounded-full font-bold flex items-center gap-1"
                  >
                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                    Ada Bentrok
                  </span>
                </div>
              </div>
            </div>

            <div class="flex items-center gap-2 text-slate-400 shrink-0">
              <span class="text-[11px] text-slate-300 hidden sm:inline">
                {{ collapsedSemesters.includes(semGroup.semester) ? 'Buka' : 'Tutup' }}
              </span>
              <svg
                :class="['w-5 h-5 text-slate-300 transition-transform duration-200', collapsedSemesters.includes(semGroup.semester) ? '-rotate-90' : 'rotate-0']"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </div>
          </div>

          <!-- Semester Body (Classes Container) -->
          <div v-if="!collapsedSemesters.includes(semGroup.semester)" class="p-4 space-y-4 bg-slate-50/50">
            <!-- Class Section Loop -->
            <div
              v-for="cls in (semGroup.classList || [])"
              :key="'cls-' + cls.key"
              class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden"
            >
              <!-- Class Sub-Header Bar -->
              <div
                class="px-4 py-2.5 bg-slate-100/70 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2"
              >
                <div class="flex items-center gap-3">
                  <!-- Select All Class Checkbox -->
                  <label v-if="canManage" class="flex items-center gap-1.5 cursor-pointer" title="Pilih semua sesi kelas ini">
                    <input
                      type="checkbox"
                      :checked="isClassAllSelected(cls.items)"
                      @change="toggleSelectClass(cls.items, $event)"
                      class="rounded border-slate-300 text-slate-900 focus:ring-0"
                    />
                    <span class="text-[11px] text-slate-600 font-medium hidden sm:inline">Pilih Kelas</span>
                  </label>

                  <div class="flex items-center gap-2">
                    <span class="font-bold text-sm text-slate-900 tracking-tight">
                      {{ cls.nama_kelas }}
                    </span>
                    <span
                      v-if="cls.sistem_kuliah === 3"
                      class="text-[10px] px-2.5 py-0.5 rounded-md font-bold border bg-purple-100 text-purple-800 border-purple-200 flex items-center gap-1 shadow-2xs"
                    >
                      <span class="w-1.5 h-1.5 rounded-full bg-purple-600 animate-pulse"></span>
                      Hybrid / Daring
                    </span>
                    <span
                      v-else-if="cls.sistem_kuliah === 2"
                      class="text-[10px] px-2 py-0.5 rounded-md font-semibold border bg-amber-50 text-amber-800 border-amber-200 flex items-center gap-1"
                    >
                      <span>🌙</span>
                      Reguler Sore
                    </span>
                    <span
                      v-else
                      class="text-[10px] px-2 py-0.5 rounded-md font-semibold border bg-sky-50 text-sky-800 border-sky-200 flex items-center gap-1"
                    >
                      <span>☀️</span>
                      Reguler Pagi
                    </span>
                    <template v-if="cls.kurikulums && cls.kurikulums.length > 0">
                      <span
                        v-for="k in cls.kurikulums"
                        :key="k"
                        class="text-[10px] px-2 py-0.5 rounded-md font-bold bg-violet-50 text-violet-700 border border-violet-200 inline-flex items-center gap-1"
                        :title="'Kurikulum Tahun ' + k"
                      >
                        <span class="w-1.5 h-1.5 rounded-full bg-violet-500"></span>
                        Kurikulum {{ k }}
                      </span>
                    </template>
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <div class="flex items-center gap-1.5 text-xs text-slate-500">
                    <span class="font-bold text-slate-700">{{ cls.totalSesi }}</span> sesi
                    <span>•</span>
                    <span class="font-bold text-slate-700">{{ cls.totalSks }}</span> SKS
                  </div>

                  <span
                    v-if="cls.hasConflict"
                    class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200 flex items-center gap-1"
                  >
                    <svg class="w-3 h-3 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                    </svg>
                    Bentrok
                  </span>
                  <span
                    v-else
                    class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"
                  >
                    Lengkap
                  </span>

                  <!-- Quick Add Session Button for this class -->
                  <button
                    v-if="canManage"
                    type="button"
                    @click="openBulkModal({ nama_kelas: cls.nama_kelas, semester: semGroup.semester, sistem_kuliah: cls.sistem_kuliah })"
                    class="px-2 py-0.5 rounded text-[11px] font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 transition-colors flex items-center gap-1 shadow-2xs cursor-pointer"
                    title="Isi paket jadwal kolektif untuk kelas ini"
                  >
                    <svg class="w-3 h-3 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Paket Kolektif</span>
                  </button>

                  <button
                    v-if="canManage"
                    type="button"
                    @click="openAddDrawer({ nama_kelas: cls.nama_kelas, sistem_kuliah: cls.sistem_kuliah, kurikulum: cls.kurikulums?.[0] || '' })"
                    class="px-2 py-0.5 rounded text-[11px] font-semibold text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 transition-colors flex items-center gap-1 shadow-2xs"
                    title="Tambah sesi mata kuliah baru untuk kelas ini"
                  >
                    <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Sesi</span>
                  </button>

                  <!-- Collapse Class Button -->
                  <button
                    type="button"
                    @click="toggleClass(cls.key)"
                    class="p-1 rounded text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition-colors"
                    :title="collapsedClasses.includes(cls.key) ? 'Buka sesi kelas' : 'Tutup sesi kelas'"
                  >
                    <svg
                      :class="['w-4 h-4 transition-transform duration-200', collapsedClasses.includes(cls.key) ? '-rotate-90' : 'rotate-0']"
                      fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Class Table of Sessions -->
              <div v-if="!collapsedClasses.includes(cls.key)" class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-700">
                  <thead class="bg-slate-50/80 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                    <tr>
                      <th class="py-2.5 px-3 w-8 text-center"></th>
                      <th class="py-2.5 px-3 w-10 text-center font-mono">No</th>
                      <th class="py-2.5 px-3">Status</th>
                      <th class="py-2.5 px-3">Mata Kuliah &amp; Kode SIAKAD</th>
                      <th class="py-2.5 px-3">Hari &amp; Jam</th>
                      <th class="py-2.5 px-3">Ruangan</th>
                      <th class="py-2.5 px-3 text-center">Kapasitas</th>
                      <th class="py-2.5 px-3">Dosen Pengajar</th>
                      <th class="py-2.5 px-3 text-center w-20">Aksi</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100">
                    <tr
                      v-for="(item, sIdx) in cls.items"
                      :key="item.id"
                      :class="[
                        'hover:bg-slate-50/70 transition-colors',
                        selectedIds.includes(item.id) ? 'bg-blue-50/40' : '',
                        item.has_conflict ? 'bg-rose-50/35' : (item.is_joint_class ? 'bg-blue-50/25' : '')
                      ]"
                    >
                      <!-- Checkbox -->
                      <td class="py-2.5 px-3 text-center">
                        <input
                          type="checkbox"
                          :value="item.id"
                          v-model="selectedIds"
                          class="rounded border-slate-300 text-slate-900 focus:ring-0"
                        />
                      </td>

                      <!-- No -->
                      <td class="py-2.5 px-3 text-center text-slate-400 font-mono text-[11px]">
                        {{ sIdx + 1 }}
                      </td>

                      <!-- Status -->
                      <td class="py-2.5 px-3">
                        <div v-if="item.has_conflict">
                          <button
                            @click="expandedConflictId = (expandedConflictId === item.id ? null : item.id)"
                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition-colors"
                          >
                            <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                            </svg>
                            Bentrok
                            <svg :class="['w-2.5 h-2.5 transition-transform', expandedConflictId === item.id ? 'rotate-180' : '']" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                          </button>
                          <!-- Inline conflict reason expansion -->
                          <div v-if="expandedConflictId === item.id" class="mt-1.5 space-y-1">
                            <div
                              v-for="(reason, rIdx) in (item.conflict_reasons || ['Terdeteksi bentrok jadwal'])"
                              :key="rIdx"
                              class="flex items-start gap-1 text-[10px] text-rose-700 bg-rose-50 border border-rose-100 rounded p-1.5 leading-snug"
                            >
                              <svg class="w-2.5 h-2.5 text-rose-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                              </svg>
                              <span>{{ reason }}</span>
                            </div>
                          </div>
                        </div>
                        <div v-else-if="item.is_joint_class" class="flex flex-col items-start gap-1">
                          <span
                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200"
                            :title="(item.joint_class_info || []).join('; ')"
                          >
                            <svg class="w-2.5 h-2.5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                              <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                            </svg>
                            Gabung
                          </span>
                          <div v-if="getJointProdis(item).length > 0" class="flex flex-col gap-0.5">
                            <span
                              v-for="(target, tIdx) in getJointProdis(item)"
                              :key="tIdx"
                              class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-blue-100/90 text-blue-800 border border-blue-200/90 inline-flex items-center gap-1 whitespace-nowrap"
                              :title="target.full"
                            >
                              <span class="text-blue-500 font-normal">dg</span>
                              <span>Prodi {{ target.prodi }}</span>
                              <span v-if="target.kelas" class="text-blue-600 font-mono">({{ target.kelas }})</span>
                            </span>
                          </div>
                        </div>
                        <span
                          v-else-if="item.is_complete"
                          class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200"
                        >
                          Lengkap
                        </span>
                        <span
                          v-else
                          class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200"
                        >
                          Review
                        </span>
                      </td>

                      <!-- Mata Kuliah -->
                      <td class="py-2.5 px-3">
                        <div class="flex items-center gap-1.5 flex-wrap">
                          <span class="font-mono text-[10px] font-bold text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200">
                            {{ item.mata_kuliah?.kode_mk || 'BELUM ADA' }}
                          </span>
                          <span class="text-[11px] text-slate-400 font-medium">
                            {{ item.mata_kuliah?.sks_total || 2 }} SKS
                          </span>
                          <span
                            v-if="item.kurikulum || item.mata_kuliah?.kurikulum"
                            class="text-[10px] font-bold px-1.5 py-0.5 rounded border bg-violet-50 text-violet-700 border-violet-200 inline-flex items-center gap-1"
                            :title="'Kurikulum Tahun ' + (item.kurikulum || item.mata_kuliah?.kurikulum)"
                          >
                            Kurikulum {{ item.kurikulum || item.mata_kuliah?.kurikulum }}
                          </span>
                        </div>
                        <div class="font-semibold text-slate-900 mt-0.5">
                          {{ item.mata_kuliah?.nama_mk || item.raw_mk }}
                        </div>
                        <div
                          v-if="item.is_joint_class && getJointProdis(item).length > 0"
                          class="mt-1 inline-flex items-center gap-1 text-[10px] text-blue-700 bg-blue-50 border border-blue-200 rounded px-1.5 py-0.5 font-medium"
                          :title="(item.joint_class_info || []).join('; ')"
                        >
                          <svg class="w-3 h-3 text-blue-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                          </svg>
                          <span>Kelas Gabungan dg <strong class="font-bold text-blue-800">{{ getJointProdis(item).map(t => 'Prodi ' + t.prodi + (t.kelas ? ' (' + t.kelas + ')' : '')).join(', ') }}</strong></span>
                        </div>
                        <div v-if="item.mata_kuliah?.nama_mk && item.mata_kuliah.nama_mk !== item.raw_mk" class="text-[10px] text-slate-400 font-normal">
                          Asal Excel: "{{ item.raw_mk }}"
                        </div>
                      </td>

                      <!-- Hari & Jam -->
                      <td class="py-2.5 px-3 whitespace-nowrap">
                        <div class="font-semibold text-slate-800">
                          {{ ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu', 'Minggu'][item.hari] }}
                        </div>
                        <div class="text-[11px] font-mono text-slate-500">
                          {{ item.jam_mulai }} - {{ item.jam_selesai }}
                        </div>
                      </td>

                      <!-- Ruangan -->
                      <td class="py-2.5 px-3">
                        <span v-if="item.ruangan" class="font-medium text-slate-800">
                          {{ item.ruangan.nama }}
                        </span>
                        <span v-else class="text-amber-700 font-medium italic">
                          Belum Terpetakan
                        </span>
                      </td>

                      <!-- Kapasitas -->
                      <td class="py-2.5 px-3 text-center">
                        <div v-if="item.ruangan && item.ruangan.kapasitas && item.kapasitas > item.ruangan.kapasitas" class="flex flex-col items-center">
                          <span class="font-bold text-rose-700 font-mono text-xs">
                            {{ item.kapasitas }} <span class="text-[10px] text-slate-400 font-normal">/ {{ item.ruangan.kapasitas }}</span>
                          </span>
                          <span class="text-[9px] font-bold text-rose-700 bg-rose-100 border border-rose-200 px-1 py-0.2 rounded-full whitespace-nowrap" :title="'Melebihi kapasitas ruang ' + item.ruangan.nama + ' (' + item.ruangan.kapasitas + ' kursi). Kurang ' + (item.kapasitas - item.ruangan.kapasitas) + ' kursi.'">
                            ⚠️ Over Kapasitas
                          </span>
                        </div>
                        <span v-else class="font-mono font-medium text-slate-700" :title="item.ruangan?.kapasitas ? ('Kapasitas ruang ' + item.ruangan.nama + ': ' + item.ruangan.kapasitas + ' kursi') : ''">
                          {{ item.kapasitas }}
                        </span>
                      </td>

                      <!-- Dosen Pengajar -->
                      <td class="py-2.5 px-3">
                        <div v-if="item.dosen" class="font-medium text-slate-900">
                          {{ item.dosen.nama }}
                          <div class="text-[10px] font-mono text-slate-500">NIP: {{ item.dosen.nip }}</div>
                        </div>
                        <div v-else class="text-amber-700 font-medium italic">
                          {{ item.raw_dosen || 'Dosen Kosong' }}
                        </div>
                      </td>

                      <!-- Aksi -->
                      <td class="py-2.5 px-3 text-center whitespace-nowrap space-x-1">
                        <button
                          @click="openDrawer(item)"
                          class="px-2.5 py-1 rounded text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors cursor-pointer"
                        >
                          {{ canManage ? 'Edit' : 'Lihat' }}
                        </button>
                        <button
                          v-if="canManage"
                          @click="deleteItem(item)"
                          class="px-2 py-1 rounded text-xs font-semibold text-rose-600 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 transition-colors"
                          title="Hapus Sesi Perkuliahan"
                        >
                          Hapus
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div v-if="groupedData.length === 0" class="bg-white rounded-xl border border-slate-200 p-12 text-center text-slate-400 text-xs">
          Tidak ada jadwal yang sesuai dengan filter.
        </div>
      </div>

      <!-- ================= FLAT TABLE VIEW (SEMUA DATA) ================= -->
      <div v-else class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs text-slate-700">
            <thead class="exec-thead text-[11px] font-bold uppercase tracking-wider">
              <tr>
                <th v-if="canManage" class="py-3 px-3 w-8 text-center">
                  <input
                    type="checkbox"
                    :checked="isAllSelected"
                    @change="toggleSelectAll"
                    class="rounded border-slate-300 text-slate-900 focus:ring-0"
                  />
                </th>
                <th class="py-3 px-3 w-10 text-center font-mono">No</th>
                <th class="py-3 px-3">Status</th>
                <th class="py-3 px-3">Mata Kuliah &amp; Kode SIAKAD</th>
                <th class="py-3 px-3">Kelas &amp; Sistem</th>
                <th class="py-3 px-3">Hari &amp; Jam</th>
                <th class="py-3 px-3">Ruangan</th>
                <th class="py-3 px-3 text-center">Kapasitas</th>
                <th class="py-3 px-3">Dosen Pengajar</th>
                <th class="py-3 px-3 text-center w-16">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr
                v-for="(item, idx) in filteredJadwals"
                :key="item.id"
                :class="[
                  'hover:bg-slate-50/70 transition-colors',
                  selectedIds.includes(item.id) ? 'bg-blue-50/40' : '',
                  item.has_conflict ? 'bg-rose-50/35' : (item.is_joint_class ? 'bg-blue-50/25' : '')
                ]"
              >
                <!-- Checkbox -->
                <td v-if="canManage" class="py-3 px-3 text-center">
                  <input
                    type="checkbox"
                    :value="item.id"
                    v-model="selectedIds"
                    class="rounded border-slate-300 text-slate-900 focus:ring-0"
                  />
                </td>

                <!-- No -->
                <td class="py-3 px-3 text-center text-slate-400 font-mono text-[11px]">
                  {{ idx + 1 }}
                </td>

                <!-- Status Badge -->
                <td class="py-3 px-3">
                  <div v-if="item.has_conflict">
                    <button
                      @click="expandedConflictId = (expandedConflictId === item.id ? null : item.id)"
                      class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition-colors"
                    >
                      <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                      </svg>
                      Bentrok
                      <svg :class="['w-2.5 h-2.5 transition-transform', expandedConflictId === item.id ? 'rotate-180' : '']" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                      </svg>
                    </button>
                    <!-- Inline conflict reason expansion -->
                    <div v-if="expandedConflictId === item.id" class="mt-1.5 space-y-1">
                      <div
                        v-for="(reason, rIdx) in (item.conflict_reasons || ['Terdeteksi bentrok jadwal'])"
                        :key="rIdx"
                        class="flex items-start gap-1 text-[10px] text-rose-700 bg-rose-50 border border-rose-100 rounded p-1.5 leading-snug"
                      >
                        <svg class="w-2.5 h-2.5 text-rose-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ reason }}</span>
                      </div>
                    </div>
                  </div>
                  <div v-else-if="item.is_joint_class" class="flex flex-col items-start gap-1">
                    <span
                      class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200"
                      :title="(item.joint_class_info || []).join('; ')"
                    >
                      <svg class="w-2.5 h-2.5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                      </svg>
                      Gabung
                    </span>
                    <div v-if="getJointProdis(item).length > 0" class="flex flex-col gap-0.5">
                      <span
                        v-for="(target, tIdx) in getJointProdis(item)"
                        :key="tIdx"
                        class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-blue-100/90 text-blue-800 border border-blue-200/90 inline-flex items-center gap-1 whitespace-nowrap"
                        :title="target.full"
                      >
                        <span class="text-blue-500 font-normal">dg</span>
                        <span>Prodi {{ target.prodi }}</span>
                        <span v-if="target.kelas" class="text-blue-600 font-mono">({{ target.kelas }})</span>
                      </span>
                    </div>
                  </div>
                  <span
                    v-else-if="item.is_complete"
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200"
                  >
                    Lengkap
                  </span>
                  <span
                    v-else
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200"
                  >
                    Review
                  </span>
                </td>

                <!-- Mata Kuliah -->
                <td class="py-3 px-3">
                  <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="font-mono text-[11px] font-bold text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200">
                      {{ item.mata_kuliah?.kode_mk || 'BELUM ADA' }}
                    </span>
                    <span class="text-[11px] text-slate-400 font-medium">
                      {{ item.mata_kuliah?.sks_total || 2 }} SKS
                    </span>
                    <span
                      v-if="item.kurikulum || item.mata_kuliah?.kurikulum"
                      class="text-[10px] font-bold px-1.5 py-0.5 rounded border bg-violet-50 text-violet-700 border-violet-200 inline-flex items-center gap-1"
                      :title="'Kurikulum Tahun ' + (item.kurikulum || item.mata_kuliah?.kurikulum)"
                    >
                      Kurikulum {{ item.kurikulum || item.mata_kuliah?.kurikulum }}
                    </span>
                  </div>
                  <div class="font-semibold text-slate-900 mt-0.5">
                    {{ item.mata_kuliah?.nama_mk || item.raw_mk }}
                  </div>
                  <div
                    v-if="item.is_joint_class && getJointProdis(item).length > 0"
                    class="mt-1 inline-flex items-center gap-1 text-[10px] text-blue-700 bg-blue-50 border border-blue-200 rounded px-1.5 py-0.5 font-medium"
                    :title="(item.joint_class_info || []).join('; ')"
                  >
                    <svg class="w-3 h-3 text-blue-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                    <span>Kelas Gabungan dg <strong class="font-bold text-blue-800">{{ getJointProdis(item).map(t => 'Prodi ' + t.prodi + (t.kelas ? ' (' + t.kelas + ')' : '')).join(', ') }}</strong></span>
                  </div>
                  <div v-if="item.mata_kuliah?.nama_mk && item.mata_kuliah.nama_mk !== item.raw_mk" class="text-[11px] text-slate-400 font-normal">
                    Asal Excel: "{{ item.raw_mk }}"
                  </div>
                </td>

                <!-- Kelas & Sistem -->
                <td class="py-3 px-3">
                  <div class="flex items-center gap-1.5">
                    <span class="font-bold text-slate-900">{{ item.nama_kelas }}</span>
                    <span
                      v-if="item.kurikulum || item.mata_kuliah?.kurikulum"
                      class="text-[10px] font-bold px-1.5 py-0.5 rounded border bg-violet-50 text-violet-700 border-violet-200"
                      :title="'Kurikulum Tahun ' + (item.kurikulum || item.mata_kuliah?.kurikulum)"
                    >Kurikulum {{ item.kurikulum || item.mata_kuliah?.kurikulum }}</span>
                  </div>
                  <div class="text-[11px] text-slate-500 font-medium">
                    {{ item.id_kelas_mhs }} • {{ item.sistem_kuliah === 1 ? 'Reguler Pagi' : item.sistem_kuliah === 2 ? 'Reguler Sore' : 'Hybrid' }}
                  </div>
                </td>

                <!-- Hari & Jam -->
                <td class="py-3 px-3 whitespace-nowrap">
                  <div class="font-medium text-slate-800">
                    {{ ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu', 'Minggu'][item.hari] }}
                  </div>
                  <div class="text-[11px] font-mono text-slate-500">
                    {{ item.jam_mulai }} - {{ item.jam_selesai }}
                  </div>
                </td>

                <!-- Ruangan -->
                <td class="py-3 px-3">
                  <span v-if="item.ruangan" class="font-medium text-slate-800">
                    {{ item.ruangan.nama }}
                  </span>
                  <span v-else class="text-amber-700 font-medium italic">
                    Belum Terpetakan
                  </span>
                </td>

                <!-- Kapasitas -->
                <td class="py-3 px-3 text-center">
                  <div v-if="item.ruangan && item.ruangan.kapasitas && item.kapasitas > item.ruangan.kapasitas" class="flex flex-col items-center">
                    <span class="font-bold text-rose-700 font-mono text-xs">
                      {{ item.kapasitas }} <span class="text-[10px] text-slate-400 font-normal">/ {{ item.ruangan.kapasitas }}</span>
                    </span>
                    <span class="text-[9px] font-bold text-rose-700 bg-rose-100 border border-rose-200 px-1 py-0.2 rounded-full whitespace-nowrap" :title="'Melebihi kapasitas ruang ' + item.ruangan.nama + ' (' + item.ruangan.kapasitas + ' kursi). Kurang ' + (item.kapasitas - item.ruangan.kapasitas) + ' kursi.'">
                      ⚠️ Over Kapasitas
                    </span>
                  </div>
                  <span v-else class="font-mono font-medium text-slate-700" :title="item.ruangan?.kapasitas ? ('Kapasitas ruang ' + item.ruangan.nama + ': ' + item.ruangan.kapasitas + ' kursi') : ''">
                    {{ item.kapasitas }}
                  </span>
                </td>

                <!-- Dosen Pengajar -->
                <td class="py-3 px-3">
                  <div v-if="item.dosen" class="font-medium text-slate-900">
                    {{ item.dosen.nama }}
                    <div class="text-[11px] font-mono text-slate-500">NIP: {{ item.dosen.nip }}</div>
                  </div>
                  <div v-else class="text-amber-700 font-medium italic">
                    {{ item.raw_dosen || 'Dosen Kosong' }}
                  </div>
                </td>

                <!-- Aksi -->
                <td class="py-3 px-3 text-center whitespace-nowrap space-x-1">
                  <button
                    @click="openDrawer(item)"
                    class="px-2.5 py-1 rounded text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors cursor-pointer"
                  >
                    {{ canManage ? 'Edit' : 'Lihat' }}
                  </button>
                  <button
                    v-if="canManage"
                    @click="deleteItem(item)"
                    class="px-2 py-1 rounded text-xs font-semibold text-rose-600 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 transition-colors cursor-pointer"
                    title="Hapus Sesi Perkuliahan"
                  >
                    Hapus
                  </button>
                </td>
              </tr>

              <tr v-if="filteredJadwals.length === 0">
                <td colspan="10" class="py-12 text-center text-slate-400 text-xs">
                  Tidak ada jadwal yang sesuai dengan filter.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Slide-Over Drawer for Quick Editing -->
      <div v-if="drawerOpen" class="fixed inset-0 z-50 overflow-hidden">
        <!-- Backdrop -->
        <div @click="drawerOpen = false" class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity"></div>

        <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
          <div class="w-screen max-w-md bg-white border-l border-slate-200 p-6 flex flex-col justify-between shadow-xl overflow-y-auto">
            <div>
              <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <div>
                  <h3 class="font-bold text-sm text-slate-900">
                    {{ isEditing ? 'Ubah Rincian Sesi Perkuliahan' : 'Tambah Jadwal Kuliah Baru' }}
                  </h3>
                  <p class="text-[11px] text-slate-500 mt-0.5">
                    {{ isEditing ? ('Memperbarui sesi kelas ' + (editForm.nama_kelas || '')) : ('Tambahkan jadwal sesi ke ' + activeProdi.nama) }}
                  </p>
                </div>
                <button @click="drawerOpen = false" class="p-1 rounded text-slate-400 hover:text-slate-700">
                  ✕
                </button>
              </div>

              <!-- Conflict / Joint Class Alert Banner (Only in Edit Mode) -->
              <div v-if="isEditing && activeItem?.has_conflict" class="mt-4 p-3 bg-rose-50 border border-rose-200 rounded-lg text-xs text-rose-900">
                <div class="font-bold flex items-center gap-1.5 mb-1 text-rose-800">
                  <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                  </svg>
                  <span>Peringatan Bentrok Jadwal</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-[11px] text-rose-700">
                  <li v-for="(reason, rIdx) in (activeItem.conflict_reasons || [])" :key="rIdx">
                    {{ reason }}
                  </li>
                </ul>
              </div>

              <div v-else-if="isEditing && activeItem?.is_joint_class" class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg text-xs text-blue-900">
                <div class="font-bold flex items-center gap-1.5 mb-1 text-blue-800">
                  <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                  <span>Informasi Kelas Gabungan (Lintas Prodi)</span>
                </div>
                <div v-if="getJointProdis(activeItem).length > 0" class="flex flex-wrap gap-1.5 my-2">
                  <span
                    v-for="(target, tIdx) in getJointProdis(activeItem)"
                    :key="tIdx"
                    class="text-xs font-bold px-2 py-0.5 rounded-md bg-blue-600 text-white shadow-xs"
                  >
                    🤝 Digabung dengan Prodi {{ target.prodi }} {{ target.kelas ? '(' + target.kelas + ')' : '' }}
                  </span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-[11px] text-blue-700">
                  <li v-for="(info, iIdx) in (activeItem.joint_class_info || [])" :key="iIdx">
                    {{ info }}
                  </li>
                </ul>
                <div class="mt-1.5 text-[11px] text-blue-600">
                  *Sistem memvalidasi bahwa kelas ini digabung di ruangan bersama secara sengaja.
                </div>
              </div>

              <!-- Form Inputs -->
              <form @submit.prevent="saveDrawer" class="space-y-4 mt-5">
                <fieldset :disabled="!canManage" class="space-y-4">
                <!-- Kelas & Kurikulum -->
                <div class="grid grid-cols-2 gap-2">
                  <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                      Nama Kelas <span class="text-rose-500">*</span>
                    </label>
                    <input
                      v-model="editForm.nama_kelas"
                      list="classSuggestionsList"
                      type="text"
                      placeholder="Contoh: R1-1A"
                      maxlength="5"
                      required
                      class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-bold text-slate-900 focus:outline-none focus:border-slate-500 focus:bg-white"
                    />
                    <datalist id="classSuggestionsList">
                      <option v-for="k in (masterRefs.kelases || [])" :key="k.id" :value="k.nama_kelas">
                        {{ k.nama_kelas }} ({{ k.jumlah_mahasiswa }} Mhs, Sem {{ k.semester }})
                      </option>
                      <option v-for="c in availableClasses" :key="c" :value="c" />
                    </datalist>
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                      Tag Kurikulum <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <input
                      v-model="editForm.kurikulum"
                      type="text"
                      placeholder="Contoh: 2024"
                      class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-slate-900 focus:outline-none focus:border-slate-500 focus:bg-white"
                    />
                  </div>
                </div>

                <!-- Mata Kuliah Selector with Autocomplete Search -->
                <div>
                  <label class="block text-xs font-semibold text-slate-700 mb-1">Mata Kuliah SIAKAD</label>
                  <MataKuliahSelect
                    v-model="editForm.mata_kuliah_id"
                    :mata-kuliahs="masterRefs.mataKuliahs"
                    placeholder="Cari kode MK, nama mata kuliah, atau semester..."
                    @select="onSelectMataKuliah"
                  />
                </div>

                <!-- Dosen Selector -->
                <div>
                  <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-1.5">
                      <label class="block text-xs font-semibold text-slate-700">Dosen Pengajar</label>
                      <span v-if="hasDosenConflict" class="text-[10px] font-bold text-rose-600 bg-rose-50 px-1.5 py-0.2 rounded border border-rose-200 animate-pulse">
                        ⚠️ Sedang Mengajar
                      </span>
                    </div>
                    <button
                      type="button"
                      @click="openAddDosenModal"
                      class="text-[11px] font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1"
                    >
                      <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                      </svg>
                      <span>Tambah Dosen Baru</span>
                    </button>
                  </div>
                  <DosenSelect
                    v-model="editForm.dosen_id"
                    :dosens="masterRefs.dosens"
                    placeholder="Cari nama atau NIP dosen..."
                    @addNew="openAddDosenModal"
                  />
                </div>

                <!-- Ruangan Selector -->
                <div>
                  <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-1.5">
                      <label class="block text-xs font-semibold text-slate-700">Ruangan Kuliah</label>
                      <span v-if="hasRuanganConflict" class="text-[10px] font-bold text-rose-600 bg-rose-50 px-1.5 py-0.2 rounded border border-rose-200 animate-pulse">
                        ⚠️ Ruangan Terpakai
                      </span>
                    </div>
                    <a
                      :href="route('room-finder.index', { hari: editForm.hari, jam_mulai: editForm.jam_mulai, jam_selesai: editForm.jam_selesai, status: 'available' })"
                      target="_blank"
                      class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 cursor-pointer"
                      title="Buka pencari ruangan kosong di tab baru sesuai hari dan jam yang dipilih"
                    >
                      <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                      </svg>
                      <span>Cari Ruang Kosong ↗</span>
                    </a>
                  </div>
                  <select
                    v-model="editForm.ruangan_id"
                    :class="[
                      'w-full rounded-lg p-2 text-xs focus:outline-none transition-colors',
                      hasRuanganConflict
                        ? 'bg-rose-50/60 border-2 border-rose-400 text-rose-950 font-medium focus:border-rose-500'
                        : 'bg-slate-50 border border-slate-300 text-slate-900 focus:border-slate-500'
                    ]"
                  >
                    <option :value="null">-- Pilih Ruangan --</option>
                    <option v-for="r in masterRefs.ruangans" :key="r.id" :value="r.id">
                      {{ r.nama }} (Kapasitas: {{ r.kapasitas || 30 }} Kursi)
                    </option>
                  </select>

                  <!-- Live Room Capacity Match Feedback -->
                  <div
                    v-if="selectedRoom && editForm.kapasitas"
                    class="mt-1.5 flex items-center justify-between text-[11px] px-2.5 py-1.5 rounded-lg border transition-all"
                    :class="[
                      Number(editForm.kapasitas) > Number(selectedRoom.kapasitas)
                        ? 'bg-rose-50 border-rose-300 text-rose-900'
                        : (Number(editForm.kapasitas) >= Number(selectedRoom.kapasitas) * 0.9
                            ? 'bg-amber-50 border-amber-300 text-amber-900'
                            : 'bg-emerald-50 border-emerald-300 text-emerald-900')
                    ]"
                  >
                    <div class="flex items-center gap-1.5">
                      <span>{{ Number(editForm.kapasitas) > Number(selectedRoom.kapasitas) ? '⚠️' : '🪑' }}</span>
                      <span class="font-semibold">Kapasitas Ruang: {{ selectedRoom.kapasitas }} Kursi</span>
                    </div>
                    <div class="font-mono font-bold text-[11px]">
                      <span v-if="Number(editForm.kapasitas) > Number(selectedRoom.kapasitas)" class="text-rose-700">
                        Over Kapasitas (Kurang {{ editForm.kapasitas - selectedRoom.kapasitas }} Kursi)
                      </span>
                      <span v-else-if="Number(editForm.kapasitas) >= Number(selectedRoom.kapasitas) * 0.9" class="text-amber-700">
                        Hampir Penuh (Sisa {{ selectedRoom.kapasitas - editForm.kapasitas }} Kursi)
                      </span>
                      <span v-else class="text-emerald-700">
                        Mencukupi (Sisa {{ selectedRoom.kapasitas - editForm.kapasitas }} Kursi)
                      </span>
                    </div>
                  </div>
                </div>

                <!-- Hari & Jam -->
                <div>
                  <div class="grid grid-cols-3 gap-2">
                    <div>
                      <label class="block text-xs font-semibold text-slate-700 mb-1">Hari</label>
                      <select
                        v-model="editForm.hari"
                        class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:outline-none focus:border-slate-500"
                      >
                        <option :value="1">Senin</option>
                        <option :value="2">Selasa</option>
                        <option :value="3">Rabu</option>
                        <option :value="4">Kamis</option>
                        <option :value="5">Jum'at</option>
                        <option :value="6">Sabtu</option>
                      </select>
                    </div>

                    <div>
                      <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai</label>
                      <input
                        v-model="editForm.jam_mulai"
                        type="text"
                        list="siakad-slot-options"
                        placeholder="08:00"
                        class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 font-mono focus:outline-none focus:border-slate-500"
                      />
                    </div>

                    <div>
                      <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai</label>
                      <input
                        v-model="editForm.jam_selesai"
                        type="text"
                        list="siakad-slot-options"
                        placeholder="09:30"
                        class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 font-mono focus:outline-none focus:border-slate-500"
                      />
                    </div>
                  </div>

                  <!-- Datalist of 69 SIAKAD Slots from Template Excel -->
                  <datalist id="siakad-slot-options">
                    <option v-for="t in siakadSlots" :key="t" :value="t">{{ t }} (Slot Waktu)</option>
                  </datalist>

                  <!-- Preset Jam Perkuliahan Sesuai Template -->
                  <div class="mt-2">
                    <div class="flex items-center justify-between mb-1">
                      <span class="text-[10px] font-semibold text-slate-500">Preset Sesi Perkuliahan (Sesuai Template):</span>
                      <span class="text-[9px] text-slate-400">Klik otomatis isi</span>
                    </div>
                    <div class="flex flex-wrap gap-1 max-h-24 overflow-y-auto pr-1">
                      <button
                        v-for="slot in presetTimeSlots"
                        :key="slot.label"
                        type="button"
                        @click="setTimeSlot(slot)"
                        class="text-[10px] px-2 py-0.5 rounded border border-slate-200 bg-slate-50 hover:bg-slate-200 text-slate-700 font-mono transition-colors cursor-pointer"
                        :title="slot.nama || slot.label"
                      >
                        {{ slot.label }}
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Kapasitas & Sistem -->
                <div class="grid grid-cols-2 gap-2">
                  <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kapasitas</label>
                    <input
                      v-model="editForm.kapasitas"
                      type="number"
                      min="1"
                      class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 font-mono focus:outline-none focus:border-slate-500"
                    />
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Sistem Kuliah</label>
                    <select
                      v-model="editForm.sistem_kuliah"
                      class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:outline-none focus:border-slate-500"
                    >
                      <option :value="1">Reguler Pagi</option>
                      <option :value="2">Reguler Sore</option>
                      <option :value="3">Hybrid / Daring</option>
                    </select>
                  </div>
                </div>

                <!-- Live Real-Time Conflict Pre-check Card -->
                <div class="pt-1">
                  <!-- Checking Spinner -->
                  <div v-if="precheck.loading" class="flex items-center gap-2 px-3 py-2.5 rounded-xl bg-slate-100/80 border border-slate-200 text-xs text-slate-600">
                    <svg class="w-3.5 h-3.5 animate-spin text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span class="text-[11px] font-medium">Memeriksa ketersediaan ruangan & dosen secara real-time...</span>
                  </div>

                  <!-- Has Conflict Alert Box -->
                  <div
                    v-else-if="precheck.checked && precheck.has_conflict"
                    class="p-3 rounded-xl bg-rose-50 border border-rose-200 shadow-xs space-y-2.5"
                  >
                    <div class="flex items-start gap-2.5">
                      <div class="w-6 h-6 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5 border border-rose-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                      </div>
                      <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between">
                          <h4 class="text-xs font-bold text-rose-900">
                            Peringatan Bentrok Terdeteksi!
                          </h4>
                          <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-200/80 text-rose-800">
                            {{ precheck.conflicts.length }} Konflik
                          </span>
                        </div>
                        <p class="text-[11px] text-rose-700 mt-0.5">
                          Jadwal bertabrakan dengan jadwal kuliah lain pada waktu yang sama:
                        </p>
                      </div>
                    </div>

                    <!-- Conflict Items List -->
                    <div class="space-y-1.5 pl-1">
                      <div
                        v-for="(c, idx) in precheck.conflicts"
                        :key="idx"
                        class="p-2.5 rounded-lg bg-white border border-rose-200 text-xs shadow-2xs space-y-1"
                      >
                        <div class="flex items-center justify-between font-bold text-rose-700 text-[11px]">
                          <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0"></span>
                            {{ c.title }}
                          </span>
                          <span class="font-mono text-[10px] font-semibold text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded">
                            {{ c.waktu }}
                          </span>
                        </div>
                        <div class="text-slate-600 text-[11px] leading-relaxed pl-3.5">
                          {{ c.message }}
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- All Clear (No Conflict) Banner -->
                  <div
                    v-else-if="precheck.checked && !precheck.has_conflict && (editForm.ruangan_id || editForm.dosen_id)"
                    class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-center gap-2.5 shadow-xs"
                  >
                    <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                      </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                      <div class="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                        <span>Jadwal Bebas Bentrok</span>
                        <span class="text-[10px] font-semibold text-emerald-700 px-1 py-0.2 bg-emerald-100 rounded">Aman</span>
                      </div>
                      <p class="text-[10.5px] text-emerald-700 mt-0.5">
                        Ruangan dan dosen tersedia pada hari dan jam perkuliahan yang dipilih.
                      </p>
                    </div>
                  </div>

                  <!-- Capacity Warning Box -->
                  <div
                    v-if="precheck.checked && precheck.has_capacity_warning"
                    class="mt-2 p-2.5 rounded-xl bg-amber-50 border border-amber-300 text-amber-950 space-y-1 shadow-xs"
                  >
                    <div class="flex items-center justify-between font-bold text-xs text-amber-900">
                      <span class="flex items-center gap-1.5">
                        <span>🪑</span>
                        <span>Peringatan Kapasitas Ruang</span>
                      </span>
                      <span class="text-[10px] font-bold bg-amber-200 text-amber-900 px-1.5 py-0.2 rounded">
                        Kurang {{ precheck.capacity_warning?.kurang_kursi }} Kursi
                      </span>
                    </div>
                    <p class="text-[10.5px] text-amber-800 leading-relaxed">
                      {{ precheck.capacity_warning?.message }}
                    </p>
                  </div>

                  <!-- Joint Class Notice -->
                  <div
                    v-if="precheck.checked && precheck.is_joint_class"
                    class="mt-2 p-2.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 space-y-1"
                  >
                    <div class="flex items-center gap-1.5 font-bold text-xs text-blue-800">
                      <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                      <span>Terdeteksi Kelas Gabungan (Joint Class)</span>
                    </div>
                    <ul class="text-[10.5px] text-blue-700 list-disc list-inside space-y-0.5 pl-1">
                      <li v-for="(info, i) in precheck.joint_info" :key="i">{{ info }}</li>
                    </ul>
                  </div>
                </div>
              </fieldset>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                  <div v-if="!canManage" class="text-xs text-amber-700 font-medium italic">
                    Mode Tinjau: Anda tidak dapat mengubah jadwal prodi ini.
                  </div>
                  <template v-else>
                    <button
                      v-if="isEditing"
                      type="button"
                      @click="deleteFromDrawer"
                      class="px-3 py-2 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors flex items-center gap-1.5 cursor-pointer"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                      <span>Hapus Jadwal</span>
                    </button>
                    <div v-else></div>
                  </template>

                  <div class="flex items-center gap-2">
                    <button
                      type="button"
                      @click="drawerOpen = false"
                      class="px-3.5 py-2 rounded-lg text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
                    >
                      {{ canManage ? 'Batal' : 'Tutup' }}
                    </button>
                    <button
                      v-if="canManage"
                      type="submit"
                      :disabled="saving"
                      :class="[
                        'px-4 py-2 rounded-lg text-xs font-semibold shadow-sm transition-colors disabled:opacity-50 cursor-pointer',
                        precheck.has_conflict
                          ? 'bg-amber-600 hover:bg-amber-700 text-white'
                          : 'bg-[#0f1d40] hover:bg-[#162a5c] text-white shadow-sm shadow-[#0f1d40]/25'
                      ]"
                    >
                      <span v-if="saving">Menyimpan...</span>
                      <span v-else-if="precheck.has_conflict">
                        {{ isEditing ? 'Tetap Simpan (Ada Bentrok)' : 'Tetap Simpan (Ada Bentrok)' }}
                      </span>
                      <span v-else>
                        {{ isEditing ? 'Simpan Perubahan' : 'Simpan Jadwal Baru' }}
                      </span>
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Konfirmasi Hapus Jadwal (Single Delete) -->
      <div v-if="confirmDeleteModalOpen" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs" @click="confirmDeleteModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
          <div class="relative w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-xl p-5 text-left">
            <div class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </div>
              <div class="flex-1">
                <h3 class="text-sm font-bold text-slate-900">Hapus Sesi Perkuliahan</h3>
                <p class="text-xs text-slate-500 mt-1">
                  Apakah Anda yakin ingin menghapus jadwal berikut? Sesi ini akan dihapus dari daftar dan ekspor SIAKAD.
                </p>
                <div v-if="itemToDelete" class="mt-3 p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs space-y-1">
                  <div><span class="text-slate-500">Kelas:</span> <span class="font-bold text-slate-900">{{ itemToDelete.nama_kelas }}</span></div>
                  <div><span class="text-slate-500">Mata Kuliah:</span> <span class="font-medium text-slate-800">{{ itemToDelete.mata_kuliah?.nama_mk || itemToDelete.raw_mk }}</span></div>
                  <div><span class="text-slate-500">Waktu:</span> <span class="font-mono text-slate-700">{{ ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'][itemToDelete.hari] }} {{ itemToDelete.jam_mulai }} - {{ itemToDelete.jam_selesai }}</span></div>
                  <div><span class="text-slate-500">Dosen:</span> <span class="text-slate-800">{{ itemToDelete.dosen?.nama || itemToDelete.raw_dosen || '-' }}</span></div>
                  <div><span class="text-slate-500">Ruangan:</span> <span class="text-slate-800">{{ itemToDelete.ruangan?.nama || itemToDelete.raw_ruang || '-' }}</span></div>
                </div>
              </div>
            </div>
            <div class="mt-5 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
              <button
                type="button"
                @click="confirmDeleteModalOpen = false"
                class="px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors"
              >
                Batal
              </button>
              <button
                type="button"
                :disabled="deleting"
                @click="executeDelete"
                class="px-4 py-1.5 rounded-lg text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition-colors disabled:opacity-50"
              >
                {{ deleting ? 'Menghapus...' : 'Ya, Hapus Jadwal' }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Konfirmasi Hapus Massal (Bulk Delete) -->
      <div v-if="confirmBulkDeleteModalOpen" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs" @click="confirmBulkDeleteModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
          <div class="relative w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-xl p-5 text-left">
            <div class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </div>
              <div class="flex-1">
                <h3 class="text-sm font-bold text-slate-900">Hapus Massal Jadwal</h3>
                <p class="text-xs text-slate-500 mt-1">
                  Anda akan menghapus <span class="font-bold text-slate-900">{{ selectedIds.length }}</span> sesi perkuliahan terpilih secara bersamaan. Tindakan ini tidak dapat dibatalkan.
                </p>
              </div>
            </div>
            <div class="mt-5 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
              <button
                type="button"
                @click="confirmBulkDeleteModalOpen = false"
                class="px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors"
              >
                Batal
              </button>
              <button
                type="button"
                :disabled="deleting"
                @click="executeBulkDelete"
                class="px-4 py-1.5 rounded-lg text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition-colors disabled:opacity-50"
              >
                {{ deleting ? 'Menghapus...' : `Hapus ${selectedIds.length} Jadwal` }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Tambah Dosen Baru -->
      <div v-if="addDosenModalOpen" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs" @click="addDosenModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
          <div class="relative w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-xl p-5 text-left">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 mb-4">
              <h3 class="text-sm font-bold text-slate-900">Tambah Dosen Pengajar Baru</h3>
              <button @click="addDosenModalOpen = false" class="p-1 rounded text-slate-400 hover:text-slate-700">✕</button>
            </div>
            <form @submit.prevent="submitNewDosen" class="space-y-3">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                  Nama Lengkap Dosen <span class="text-rose-500">*</span>
                </label>
                <input
                  v-model="newDosenForm.nama"
                  type="text"
                  placeholder="Contoh: Dr. Ir. Budi Santoso, M.T."
                  required
                  class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500"
                />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                  NIP / NIDN <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <input
                  v-model="newDosenForm.nip"
                  type="text"
                  placeholder="Kosongkan jika belum ada (dibuatkan otomatis)"
                  class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500"
                />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                  Nama di Excel / Gelar Lain <span class="text-slate-400 font-normal">(opsional alias)</span>
                </label>
                <input
                  v-model="newDosenForm.alias"
                  type="text"
                  placeholder="Contoh: Budi Santoso"
                  class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500"
                />
              </div>
              <div class="pt-3 flex items-center justify-end gap-2 border-t border-slate-100">
                <button
                  type="button"
                  @click="addDosenModalOpen = false"
                  class="px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  :disabled="savingDosen || !newDosenForm.nama"
                  class="px-4 py-1.5 rounded-lg text-xs font-semibold text-white bg-[#0f1d40] hover:bg-[#162a5c] shadow-sm shadow-[#0f1d40]/25 transition-colors disabled:opacity-50"
                >
                  {{ savingDosen ? 'Menyimpan...' : 'Simpan & Pilih' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- Modal Tambah Jadwal Kolektif (Paket Semester / Rombel) -->
      <BulkAddModal
        :show="bulkModalOpen"
        :active-prodi="activeProdi"
        :master-refs="masterRefs"
        :initial-preset="bulkModalPreset"
        @close="bulkModalOpen = false"
      />
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import BulkAddModal from './BulkAddModal.vue';
import DosenSelect from '@/Components/DosenSelect.vue';
import MataKuliahSelect from '@/Components/MataKuliahSelect.vue';
import { router, usePage } from '@inertiajs/vue3';
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
  prodis: Array,
  activeProdi: Object,
  canManage: {
    type: Boolean,
    default: true,
  },
  jadwals: Array,
  filters: Object,
  masterRefs: Object,
});

const search = ref(props.filters?.search || '');
const status = ref(props.filters?.status || 'all');
const hari = ref(props.filters?.hari || 'all');
const selectedIds = ref([]);
const drawerOpen = ref(false);
const bulkModalOpen = ref(false);
const bulkModalPreset = ref({});
const activeItem = ref(null);
const saving = ref(false);

const openBulkModal = (preset = {}) => {
  bulkModalPreset.value = preset;
  bulkModalOpen.value = true;
};

// Grouping & View Mode state
const viewMode           = ref('grouped'); // 'grouped' (Semester & Kelas) or 'flat'
const filterSemester     = ref('all');
const filterKelas        = ref('all');
const filterKurikulum    = ref('all');
const filterSistem       = ref(props.filters?.sistem_kuliah || 'all');
const collapsedSemesters = ref([]);
const collapsedClasses   = ref([]);

const getItemSemester = (item) => {
  if (item.mata_kuliah?.semester && item.mata_kuliah.semester > 0) {
    return Number(item.mata_kuliah.semester);
  }
  if (item.nama_kelas) {
    const match = item.nama_kelas.match(/\b([1-8])\b/);
    if (match) return parseInt(match[1]);
    const match2 = item.nama_kelas.match(/([1-8])[A-Za-z]/);
    if (match2) return parseInt(match2[1]);
  }
  return 1;
};

const getItemClass = (item) => {
  return item.nama_kelas?.trim() || 'Tanpa Kelas';
};

const getJointProdis = (item) => {
  if (!item?.joint_class_info || !Array.isArray(item.joint_class_info)) return [];
  const results = [];
  const seen = new Set();

  item.joint_class_info.forEach(info => {
    // Format: "Kelas Gabungan bersama R1-1A [BD] di 3 - BAJA 3"
    const match = info.match(/bersama\s+([^\s\[]+)\s+\[([^\]]+)\]/i);
    let kelas = '';
    let prodi = '';
    if (match) {
      kelas = match[1];
      prodi = match[2];
    } else {
      const prodiMatch = info.match(/\[([^\]]+)\]/);
      prodi = prodiMatch ? prodiMatch[1] : '';
    }

    if (prodi) {
      const key = `${prodi}__${kelas}`;
      if (!seen.has(key)) {
        seen.add(key);
        results.push({ prodi, kelas, full: info });
      }
    }
  });

  return results;
};

// All available unique semesters in current jadwals
const availableSemesters = computed(() => {
  const sems = new Set();
  (props.jadwals || []).forEach(j => {
    sems.add(getItemSemester(j));
  });
  return Array.from(sems).sort((a, b) => a - b);
});

// All available unique kurikulums in current jadwals
const availableKurikulums = computed(() => {
  const kSet = new Set();
  (props.jadwals || []).forEach(j => {
    const k = j.kurikulum || j.mata_kuliah?.kurikulum;
    if (k) kSet.add(k);
  });
  return Array.from(kSet).sort();
});

// All available unique classes in current jadwals (filtered by selected semester & sistem if any)
const availableClasses = computed(() => {
  let list = props.jadwals || [];
  if (filterSemester.value !== 'all') {
    list = list.filter(j => getItemSemester(j) === Number(filterSemester.value));
  }
  if (filterSistem.value !== 'all') {
    list = list.filter(j => Number(j.sistem_kuliah) === Number(filterSistem.value));
  }
  if (filterKurikulum.value !== 'all') {
    list = list.filter(j => (j.kurikulum || j.mata_kuliah?.kurikulum) === filterKurikulum.value);
  }
  const cls = new Set();
  list.forEach(j => {
    cls.add(getItemClass(j));
  });
  return Array.from(cls).sort();
});

// Filtered list based on local semester, class, kurikulum & sistem filters
const filteredJadwals = computed(() => {
  let list = props.jadwals || [];
  if (filterSemester.value !== 'all') {
    list = list.filter(j => getItemSemester(j) === Number(filterSemester.value));
  }
  if (filterKelas.value !== 'all') {
    list = list.filter(j => getItemClass(j) === filterKelas.value);
  }
  if (filterSistem.value !== 'all') {
    list = list.filter(j => Number(j.sistem_kuliah) === Number(filterSistem.value));
  }
  if (filterKurikulum.value !== 'all') {
    list = list.filter(j => (j.kurikulum || j.mata_kuliah?.kurikulum) === filterKurikulum.value);
  }
  return list;
});

// Grouped by Semester -> then by Kelas & Sistem Kuliah (Pagi, Sore, Hybrid)
const groupedData = computed(() => {
  const list = filteredJadwals.value;
  const groups = {};

  list.forEach(j => {
    const sem = getItemSemester(j);
    const cls = getItemClass(j);
    const sistem = Number(j.sistem_kuliah) || 1;
    const classKey = `${cls}__${sistem}`;
    const sks = j.mata_kuliah?.sks_total || 2;

    if (!groups[sem]) {
      groups[sem] = {
        semester: sem,
        totalSesi: 0,
        totalSks: 0,
        hasConflict: false,
        classes: {},
        hybridClassesCount: 0,
        classList: [],
      };
    }

    groups[sem].totalSesi++;
    groups[sem].totalSks += sks;
    if (j.has_conflict) groups[sem].hasConflict = true;

    if (!groups[sem].classes[classKey]) {
      groups[sem].classes[classKey] = {
        key: classKey,
        nama_kelas: cls,
        items: [],
        totalSesi: 0,
        totalSks: 0,
        hasConflict: false,
        sistem_kuliah: sistem,
        kurikulums: [],
      };
    }

    groups[sem].classes[classKey].items.push(j);
    groups[sem].classes[classKey].totalSesi++;
    groups[sem].classes[classKey].totalSks += sks;
    if (j.has_conflict) groups[sem].classes[classKey].hasConflict = true;
  });

  // Sort sessions within each class by hari then jam_mulai
  Object.values(groups).forEach(semObj => {
    Object.values(semObj.classes).forEach(clsObj => {
      clsObj.items.sort((a, b) => {
        if (a.hari !== b.hari) return a.hari - b.hari;
        return (a.jam_mulai || '').localeCompare(b.jam_mulai || '');
      });

      const kSet = new Set();
      clsObj.items.forEach(it => {
        const k = it.kurikulum || it.mata_kuliah?.kurikulum;
        if (k) kSet.add(k);
      });
      clsObj.kurikulums = Array.from(kSet).sort();
    });

    semObj.hybridClassesCount = Object.values(semObj.classes).filter(c => c.sistem_kuliah === 3).length;

    semObj.classList = Object.values(semObj.classes).sort((a, b) => {
      if (a.sistem_kuliah !== b.sistem_kuliah) return a.sistem_kuliah - b.sistem_kuliah;
      return a.nama_kelas.localeCompare(b.nama_kelas);
    });
  });

  // Return sorted semesters array
  return Object.values(groups).sort((a, b) => a.semester - b.semester);
});

// Toggle semester accordion
const toggleSemester = (sem) => {
  const idx = collapsedSemesters.value.indexOf(sem);
  if (idx === -1) collapsedSemesters.value.push(sem);
  else collapsedSemesters.value.splice(idx, 1);
};

// Toggle class accordion
const toggleClass = (classKey) => {
  const idx = collapsedClasses.value.indexOf(classKey);
  if (idx === -1) collapsedClasses.value.push(classKey);
  else collapsedClasses.value.splice(idx, 1);
};

const expandAll = () => {
  collapsedSemesters.value = [];
  collapsedClasses.value = [];
};

const collapseAll = () => {
  collapsedSemesters.value = groupedData.value.map(s => s.semester);
  const allClasses = [];
  groupedData.value.forEach(s => {
    (s.classList || Object.values(s.classes)).forEach(c => allClasses.push(c.key));
  });
  collapsedClasses.value = allClasses;
};

// Class-level checkbox select/deselect
const isClassAllSelected = (classItems) => {
  return classItems.length > 0 && classItems.every(i => selectedIds.value.includes(i.id));
};

const toggleSelectClass = (classItems, e) => {
  const ids = classItems.map(i => i.id);
  if (e.target.checked) {
    selectedIds.value = Array.from(new Set([...selectedIds.value, ...ids]));
  } else {
    selectedIds.value = selectedIds.value.filter(id => !ids.includes(id));
  }
};

// Conflict report state
const conflictPanelOpen = ref(true);
const expandedConflictId = ref(null);

// All conflict items across current jadwals list
const conflictItems = computed(() => {
  return (props.jadwals || []).filter(j => j.has_conflict);
});

const isEditing = ref(true);

const page = usePage();

const siakadSlots = computed(() => {
  return page.props?.siakad_slot_waktu || [];
});

const presetTimeSlots = computed(() => {
  const shared = page.props?.time_slots || [];
  if (shared && shared.length > 0) {
    return shared.map(s => ({
      label: `${s.jam_mulai} - ${s.jam_selesai}`,
      mulai: s.jam_mulai,
      selesai: s.jam_selesai,
      nama: s.nama,
    }));
  }
  return [
    { label: '08:00 - 09:30', mulai: '08:00', selesai: '09:30', nama: 'Sesi 1 Pagi (2 SKS)' },
    { label: '08:00 - 10:15', mulai: '08:00', selesai: '10:15', nama: 'Sesi 1 Pagi (3 SKS)' },
    { label: '10:00 - 11:30', mulai: '10:00', selesai: '11:30', nama: 'Sesi 2 Pagi A (2 SKS)' },
    { label: '10:00 - 12:15', mulai: '10:00', selesai: '12:15', nama: 'Sesi 2 Pagi A (3 SKS)' },
    { label: '10:30 - 12:00', mulai: '10:30', selesai: '12:00', nama: 'Sesi 2 Pagi B (2 SKS)' },
    { label: '10:30 - 12:45', mulai: '10:30', selesai: '12:45', nama: 'Sesi 2 Pagi B (3 SKS)' },
    { label: '13:00 - 14:30', mulai: '13:00', selesai: '14:30', nama: 'Sesi 3 Siang (2 SKS)' },
    { label: '13:00 - 15:15', mulai: '13:00', selesai: '15:15', nama: 'Sesi 3 Siang (3 SKS)' },
    { label: '15:30 - 17:00', mulai: '15:30', selesai: '17:00', nama: 'Sesi 4 Sore (2 SKS)' },
    { label: '15:30 - 17:30', mulai: '15:30', selesai: '17:30', nama: 'Sesi 4 Sore (Praktikum)' },
    { label: '18:30 - 19:45', mulai: '18:30', selesai: '19:45', nama: 'Sesi 1 Malam (2 SKS)' },
    { label: '18:30 - 20:15', mulai: '18:30', selesai: '20:15', nama: 'Sesi 1 Malam (3 SKS)' },
    { label: '20:15 - 21:30', mulai: '20:15', selesai: '21:30', nama: 'Sesi 2 Malam (2 SKS)' },
    { label: '20:15 - 22:00', mulai: '20:15', selesai: '22:00', nama: 'Sesi 2 Malam (3 SKS)' },
  ];
});

const setTimeSlot = (slot) => {
  editForm.value.jam_mulai = slot.mulai;
  editForm.value.jam_selesai = slot.selesai;
};

const editForm = ref({
  id: null,
  mata_kuliah_id: null,
  dosen_id: null,
  ruangan_id: null,
  hari: 1,
  jam_mulai: '',
  jam_selesai: '',
  kapasitas: 25,
  sistem_kuliah: 1,
  nama_kelas: '',
  id_kelas_mhs: 'AP',
  kurikulum: '',
});

const onSelectMataKuliah = (mk) => {
  if (mk && mk.kurikulum) {
    editForm.value.kurikulum = mk.kurikulum;
  }
};

// Real-Time Conflict Pre-Check State
const precheck = ref({
  loading: false,
  checked: false,
  has_conflict: false,
  has_capacity_warning: false,
  capacity_warning: null,
  conflicts: [],
  is_joint_class: false,
  joint_info: [],
});

const hasDosenConflict = computed(() => {
  return precheck.value.conflicts.some(c => c.type === 'dosen');
});

const hasRuanganConflict = computed(() => {
  return precheck.value.conflicts.some(c => c.type === 'ruangan');
});

const selectedRoom = computed(() => {
  if (!editForm.value.ruangan_id) return null;
  return props.masterRefs?.ruangans?.find(r => r.id === editForm.value.ruangan_id) || null;
});

let precheckTimeout = null;

const runConflictPrecheck = () => {
  if (precheckTimeout) clearTimeout(precheckTimeout);

  if (!drawerOpen.value) {
    precheck.value.checked = false;
    return;
  }

  const f = editForm.value;
  if (!f.hari || !f.jam_mulai || !f.jam_selesai || (!f.dosen_id && !f.ruangan_id && !f.nama_kelas)) {
    precheck.value.checked = false;
    precheck.value.has_conflict = false;
    precheck.value.has_capacity_warning = false;
    precheck.value.capacity_warning = null;
    precheck.value.conflicts = [];
    return;
  }

  precheck.value.loading = true;
  precheckTimeout = setTimeout(async () => {
    try {
      const params = new URLSearchParams({
        hari: f.hari,
        jam_mulai: f.jam_mulai,
        jam_selesai: f.jam_selesai,
        prodi_id: props.activeProdi?.id || '',
      });
      if (f.id) params.set('id', f.id);
      if (f.dosen_id) params.set('dosen_id', f.dosen_id);
      if (f.ruangan_id) params.set('ruangan_id', f.ruangan_id);
      if (f.nama_kelas) params.set('nama_kelas', f.nama_kelas);
      if (f.kapasitas) params.set('kapasitas', f.kapasitas);

      const res = await fetch(`/schedules/check-conflict?${params.toString()}`, {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
      });

      if (res.ok) {
        const data = await res.json();
        precheck.value = {
          loading: false,
          checked: Boolean(data.checked),
          has_conflict: Boolean(data.has_conflict),
          has_capacity_warning: Boolean(data.has_capacity_warning),
          capacity_warning: data.capacity_warning || null,
          conflicts: data.conflicts || [],
          is_joint_class: Boolean(data.is_joint_class),
          joint_info: data.joint_info || [],
        };
      } else {
        precheck.value.loading = false;
      }
    } catch (e) {
      precheck.value.loading = false;
    }
  }, 250);
};

// Watch drawer fields to trigger pre-check automatically
watch(
  () => [
    drawerOpen.value,
    editForm.value.hari,
    editForm.value.jam_mulai,
    editForm.value.jam_selesai,
    editForm.value.dosen_id,
    editForm.value.ruangan_id,
    editForm.value.nama_kelas,
    editForm.value.kapasitas,
  ],
  () => {
    if (drawerOpen.value) {
      runConflictPrecheck();
    } else {
      precheck.value = {
        loading: false,
        checked: false,
        has_conflict: false,
        has_capacity_warning: false,
        capacity_warning: null,
        conflicts: [],
        is_joint_class: false,
        joint_info: [],
      };
    }
  },
  { deep: true }
);

// Auto-fill student count, id_kelas_mhs, and sistem_kuliah when selecting a registered class
watch(
  () => editForm.value.nama_kelas,
  (newVal) => {
    if (!newVal || isEditing.value) return;
    const cleanName = newVal.trim().toLowerCase();
    const matched = props.masterRefs?.kelases?.find(
      k => k.nama_kelas.trim().toLowerCase() === cleanName
    );
    if (matched) {
      if (matched.jumlah_mahasiswa) editForm.value.kapasitas = matched.jumlah_mahasiswa;
      if (matched.id_kelas_mhs) editForm.value.id_kelas_mhs = matched.id_kelas_mhs;
      if (matched.sistem_kuliah !== undefined && matched.sistem_kuliah !== null) {
        if (matched.sistem_kuliah === 'Malam' || matched.sistem_kuliah === 2) editForm.value.sistem_kuliah = 2;
        else if (matched.sistem_kuliah === 'Hybrid' || matched.sistem_kuliah === 3) editForm.value.sistem_kuliah = 3;
        else editForm.value.sistem_kuliah = Number(matched.sistem_kuliah) || 1;
      }
    }
  }
);

// Auto open add drawer if query param open_add=1 is present (e.g. from Room Finder)
onMounted(() => {
  if (typeof window !== 'undefined') {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('open_add') === '1') {
      openAddDrawer({
        ruangan_id: urlParams.get('ruangan_id') ? Number(urlParams.get('ruangan_id')) : null,
        hari: urlParams.get('hari') ? Number(urlParams.get('hari')) : 1,
        jam_mulai: urlParams.get('jam_mulai') || '08:00',
        jam_selesai: urlParams.get('jam_selesai') || '09:40',
      });
    }
  }
});

const isAllSelected = computed(() => {
  return filteredJadwals.value.length > 0 && selectedIds.value.length === filteredJadwals.value.length;
});

const toggleSelectAll = (e) => {
  if (e.target.checked) {
    selectedIds.value = filteredJadwals.value.map(j => j.id);
  } else {
    selectedIds.value = [];
  }
};

const switchProdi = (kode) => {
  router.get(route('schedules.index'), {
    prodi: kode,
    search: search.value,
    status: status.value,
    hari: hari.value,
    sistem_kuliah: filterSistem.value !== 'all' ? filterSistem.value : undefined,
  }, { preserveState: true });
};

const applyFilters = () => {
  router.get(route('schedules.index'), {
    prodi: props.activeProdi.kode,
    search: search.value,
    status: status.value,
    hari: hari.value,
    sistem_kuliah: filterSistem.value !== 'all' ? filterSistem.value : undefined,
  }, { preserveState: true, replace: true });
};

const openAddDrawer = (preset = {}) => {
  isEditing.value = false;
  activeItem.value = null;
  editForm.value = {
    id: null,
    mata_kuliah_id: preset.mata_kuliah_id || null,
    dosen_id: preset.dosen_id || null,
    ruangan_id: preset.ruangan_id || null,
    hari: preset.hari || 1,
    jam_mulai: preset.jam_mulai || '08:00',
    jam_selesai: preset.jam_selesai || '09:40',
    kapasitas: preset.kapasitas || 25,
    sistem_kuliah: preset.sistem_kuliah || 1,
    nama_kelas: preset.nama_kelas || '',
    id_kelas_mhs: preset.id_kelas_mhs || 'AP',
    kurikulum: preset.kurikulum || '',
  };
  drawerOpen.value = true;
};

const openDrawer = (item) => {
  isEditing.value = true;
  activeItem.value = item;
  editForm.value = {
    id: item.id,
    mata_kuliah_id: item.mata_kuliah_id,
    dosen_id: item.dosen_id,
    ruangan_id: item.ruangan_id,
    hari: item.hari,
    jam_mulai: item.jam_mulai,
    jam_selesai: item.jam_selesai,
    kapasitas: item.kapasitas,
    sistem_kuliah: item.sistem_kuliah,
    nama_kelas: item.nama_kelas,
    id_kelas_mhs: item.id_kelas_mhs,
    kurikulum: item.kurikulum || item.mata_kuliah?.kurikulum || '',
  };
  drawerOpen.value = true;
};

const saveDrawer = () => {
  saving.value = true;
  if (isEditing.value) {
    router.put(route('schedules.update', { jadwal: editForm.value.id }), editForm.value, {
      onFinish: () => {
        saving.value = false;
        drawerOpen.value = false;
      }
    });
  } else {
    const payload = {
      ...editForm.value,
      prodi_id: props.activeProdi.id,
    };
    router.post(route('schedules.store'), payload, {
      onFinish: () => {
        saving.value = false;
        drawerOpen.value = false;
      }
    });
  }
};

const bulkAssignRoom = () => {
  const roomIdStr = prompt('Masukkan ID Ruang untuk baris terpilih (Contoh: 1 untuk Baja 1, 2 untuk Baja 2, 11 untuk Lab):');
  if (!roomIdStr) return;

  const found = props.masterRefs.ruangans.find(r => r.kode_siakad === roomIdStr || r.id === parseInt(roomIdStr, 10));
  if (found) {
    router.post(route('schedules.bulk-update'), {
      ids: selectedIds.value,
      ruangan_id: found.id,
    }, {
      onSuccess: () => {
        selectedIds.value = [];
      }
    });
  } else {
    alert('Ruangan dengan ID tersebut tidak ditemukan!');
  }
};

const bulkAssignCapacity = () => {
  const capStr = prompt('Masukkan kapasitas baru untuk baris terpilih:');
  const cap = parseInt(capStr, 10);
  if (cap && cap > 0) {
    router.post(route('schedules.bulk-update'), {
      ids: selectedIds.value,
      kapasitas: cap,
    }, {
      onSuccess: () => {
        selectedIds.value = [];
      }
    });
  }
};

// Modal States for Deletion & Adding Dosen
const confirmDeleteModalOpen = ref(false);
const confirmBulkDeleteModalOpen = ref(false);
const itemToDelete = ref(null);
const deleting = ref(false);

const addDosenModalOpen = ref(false);
const savingDosen = ref(false);
const newDosenForm = ref({
  nama: '',
  nip: '',
  alias: '',
});

const deleteItem = (item) => {
  itemToDelete.value = item;
  confirmDeleteModalOpen.value = true;
};

const deleteFromDrawer = () => {
  if (!activeItem.value) return;
  drawerOpen.value = false;
  deleteItem(activeItem.value);
};

const executeDelete = () => {
  if (!itemToDelete.value) return;
  deleting.value = true;
  router.delete('/schedules/' + itemToDelete.value.id, {
    preserveScroll: true,
    onSuccess: () => {
      deleting.value = false;
      confirmDeleteModalOpen.value = false;
      selectedIds.value = selectedIds.value.filter(id => id !== itemToDelete.value?.id);
      itemToDelete.value = null;
    },
    onError: () => {
      deleting.value = false;
    }
  });
};

const bulkDelete = () => {
  if (selectedIds.value.length === 0) return;
  confirmBulkDeleteModalOpen.value = true;
};

const executeBulkDelete = () => {
  if (selectedIds.value.length === 0) return;
  deleting.value = true;
  router.post('/schedules/bulk-delete', { ids: selectedIds.value }, {
    preserveScroll: true,
    onSuccess: () => {
      deleting.value = false;
      confirmBulkDeleteModalOpen.value = false;
      selectedIds.value = [];
    },
    onError: () => {
      deleting.value = false;
    }
  });
};

const openAddDosenModal = () => {
  newDosenForm.value = { nama: '', nip: '', alias: '' };
  addDosenModalOpen.value = true;
};

const submitNewDosen = () => {
  savingDosen.value = true;
  router.post('/dosens', newDosenForm.value, {
    preserveScroll: true,
    onSuccess: (page) => {
      savingDosen.value = false;
      addDosenModalOpen.value = false;
      const createdId = page.props.flash?.created_dosen_id;
      if (createdId) {
        editForm.value.dosen_id = createdId;
      }
      newDosenForm.value = { nama: '', nip: '', alias: '' };
    },
    onError: () => {
      savingDosen.value = false;
    }
  });
};
</script>
