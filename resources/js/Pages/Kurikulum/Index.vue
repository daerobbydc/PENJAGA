<template>
  <AppLayout>
    <template #header>
      <span>Manajemen Kurikulum &amp; Mata Kuliah</span>
    </template>

    <div class="space-y-4 max-w-[1400px] mx-auto">

      <!-- Prodi Tab Navigation -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs border-l-4 border-l-[#061844] dark:border-l-amber-400">
        <div class="flex items-center gap-1.5 overflow-x-auto">
          <button
            v-for="prodi in prodis"
            :key="prodi.id"
            @click="switchProdi(prodi.kode)"
            :class="[
              'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors whitespace-nowrap cursor-pointer flex items-center gap-1.5',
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
          </button>
        </div>
        <div class="flex items-center gap-2 shrink-0 flex-wrap">
          <a
            :href="route('kurikulum.template', { prodi: activeProdi.kode })"
            download
            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 transition-colors"
            title="Unduh format template Excel untuk impor MK (.xlsx)"
          >
            <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            <span>Download Template (.xlsx)</span>
          </a>

          <button
            @click="openRpsModal()"
            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-300 transition-colors cursor-pointer"
            title="Konversi Berkas RPS (PDF) ke format Template Rincian RPS SIAKAD (.xlsx)"
          >
            <svg class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Konversi RPS (PDF ke Excel)</span>
          </button>

          <button
            v-if="canManage"
            @click="openImportModal()"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition-colors cursor-pointer"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
            </svg>
            <span>Import MK</span>
          </button>

          <button
            v-if="canManage"
            @click="openAddModal()"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#061844] hover:bg-[#0a2563] text-white shadow-xs transition-colors cursor-pointer"
          >
            <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Mata Kuliah</span>
          </button>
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
              Anda sedang melihat kurikulum <strong>Prodi {{ activeProdi.nama }} ({{ activeProdi.kode }})</strong>. Hanya Admin Prodi {{ activeProdi.kode }} atau Super Admin yang dapat menambah, mengubah, atau menghapus mata kuliah ini.
            </span>
          </div>
        </div>
        <span class="text-[10px] font-bold uppercase tracking-wider bg-amber-200/80 dark:bg-amber-900/50 text-amber-800 dark:text-amber-300 px-2.5 py-0.5 rounded-full shrink-0">
          Hanya Lihat
        </span>
      </div>

      <!-- Filters Row -->
      <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-3.5 flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between shadow-xs">
        <div class="flex flex-wrap items-center gap-2 flex-1">
          <!-- Search -->
          <div class="relative flex-1 min-w-[200px] max-w-sm">
            <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </span>
            <input
              v-model="search"
              @input="applyFilters"
              type="text"
              placeholder="Cari kode atau nama MK..."
              class="w-full pl-8 pr-3 py-2 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none transition-all"
            />
          </div>

          <!-- Semester Dropdown Filter -->
          <select
            v-model="activeSemester"
            @change="applyFilters"
            class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none font-semibold"
          >
            <option value="all">Semua Semester</option>
            <option v-for="sem in availableSemesters" :key="sem" :value="sem">
              Semester {{ sem }}
            </option>
          </select>

          <!-- Kurikulum Filter Chips -->
          <div class="flex items-center gap-1 overflow-x-auto">
            <span class="text-[11px] font-bold text-slate-400 mr-0.5">Kurikulum:</span>
            <button
              @click="activeKurikulum = 'all'; applyFilters()"
              :class="['px-2.5 py-1.5 rounded-xl text-[11px] font-bold border transition-colors cursor-pointer',
                activeKurikulum === 'all' ? 'bg-[#061844] text-amber-300 border-[#061844] shadow-xs' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-slate-400']"
            >Semua</button>
            <button
              @click="activeKurikulum = ''; applyFilters()"
              :class="['px-2.5 py-1.5 rounded-xl text-[11px] font-bold border transition-colors cursor-pointer',
                activeKurikulum === '' ? 'bg-[#061844] text-amber-300 border-[#061844] shadow-xs' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-slate-400']"
            >Non-Tag</button>
            <button
              v-for="k in (kurikulumList.filter(x => x))"
              :key="k"
              @click="activeKurikulum = k; applyFilters()"
              :class="['px-2.5 py-1.5 rounded-xl text-[11px] font-bold border transition-colors cursor-pointer',
                activeKurikulum === k
                  ? 'bg-blue-600 text-white border-blue-600'
                  : 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800 hover:border-blue-400']"
            >K.{{ k }}</button>
          </div>
        </div>

        <!-- Controls: Expand / Collapse All & Bulk Actions -->
        <div class="flex items-center gap-2 shrink-0">
          <div v-if="selectedIds.length > 0 && canManage" class="flex items-center gap-1.5 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 px-2.5 py-1 rounded-xl">
            <span class="text-[11px] text-blue-700 dark:text-blue-300 font-bold">{{ selectedIds.length }} dipilih</span>
            <button
              @click="openBulkKurikulumModal"
              class="px-2 py-0.5 rounded-xl text-[11px] font-bold bg-blue-600 text-white hover:bg-blue-700 transition-colors cursor-pointer"
            >Set Kurikulum</button>
            <button
              @click="selectedIds = []"
              class="px-1.5 py-0.5 rounded-xl text-[11px] text-slate-500 hover:text-slate-800 dark:hover:text-white cursor-pointer"
            >✕</button>
          </div>

          <button
            type="button"
            @click="expandAll"
            class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-200 hover:text-slate-900 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer"
          >
            Buka Semua
          </button>
          <button
            type="button"
            @click="collapseAll"
            class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-200 hover:text-slate-900 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer"
          >
            Tutup Semua
          </button>
        </div>
      </div>

      <!-- Summary Cards -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-xl p-4 shadow-xs">
          <div class="text-[11px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Total Mata Kuliah</div>
          <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ mataKuliahs.length }} <span class="text-xs font-normal text-slate-400">MK</span></div>
        </div>
        <div class="bg-white dark:bg-slate-900 border border-emerald-200 dark:border-emerald-800/60 rounded-xl p-4 shadow-xs">
          <div class="text-[11px] text-emerald-700 dark:text-emerald-400 font-bold uppercase tracking-wider">Total SKS Kurikulum</div>
          <div class="text-2xl font-black text-emerald-800 dark:text-emerald-300 mt-1">{{ totalSksAll }} <span class="text-xs font-normal text-emerald-600 dark:text-emerald-400">SKS</span></div>
        </div>
        <div class="bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800/60 rounded-xl p-4 shadow-xs">
          <div class="text-[11px] text-blue-700 dark:text-blue-400 font-bold uppercase tracking-wider">Sebaran Semester</div>
          <div class="text-2xl font-black text-blue-800 dark:text-blue-300 mt-1">{{ groupedBySemester.length }} <span class="text-xs font-normal text-blue-600 dark:text-blue-400">Semester</span></div>
        </div>
        <div class="bg-white dark:bg-slate-900 border border-amber-200 dark:border-amber-800/60 rounded-xl p-4 shadow-xs">
          <div class="text-[11px] text-amber-600 dark:text-amber-400 font-bold uppercase tracking-wider">Versi Kurikulum</div>
          <div class="text-2xl font-black text-amber-700 dark:text-amber-300 mt-1">{{ kurikulumList.filter(x => x).length }} <span class="text-xs font-normal text-amber-600 dark:text-amber-400">Tag</span></div>
        </div>
      </div>

      <!-- Grouped by Semester Section -->
      <div class="space-y-4">
        <div
          v-for="semGroup in groupedBySemester"
          :key="'sem-' + semGroup.semester"
          class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden transition-shadow hover:shadow-md"
        >
          <!-- Semester Header Accordion Bar -->
          <div
            class="px-5 py-3.5 bg-gradient-to-r from-[#061844] via-[#0a2563] to-[#061844] text-white flex flex-wrap items-center justify-between gap-3 select-none border-b-2 border-amber-500"
          >
            <div class="flex items-center gap-3">
              <!-- Semester Select Checkbox -->
              <label v-if="canManage" class="flex items-center gap-1.5 cursor-pointer" title="Pilih semua MK di semester ini">
                <input
                  type="checkbox"
                  :checked="isSemesterAllSelected(semGroup.items)"
                  @change="toggleSelectSemester(semGroup.items, $event)"
                  class="rounded border-slate-600 bg-slate-800 text-amber-500 focus:ring-0"
                />
              </label>

              <!-- S Badge -->
              <div class="w-8 h-8 rounded-xl bg-white/10 text-amber-300 flex items-center justify-center font-black text-xs border border-amber-400/30 shrink-0">
                S{{ semGroup.semester }}
              </div>

              <!-- Title & Badges -->
              <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-sm font-black text-white tracking-wide">
                  Semester {{ semGroup.semester }}
                </h2>
                <span class="text-[11px] bg-white/15 text-slate-200 px-2.5 py-0.5 rounded-full font-medium">
                  {{ semGroup.items.length }} Mata Kuliah
                </span>
                <span class="text-[11px] bg-emerald-500/20 text-emerald-200 border border-emerald-400/30 px-2.5 py-0.5 rounded-full font-semibold">
                  {{ semGroup.totalSks }} SKS ({{ semGroup.totalTeori }}T + {{ semGroup.totalPrak }}P)
                </span>
                <span
                  v-for="tag in semGroup.kurikulumTags"
                  :key="tag"
                  class="text-[10px] bg-amber-500/20 text-amber-300 border border-amber-400/30 px-2 py-0.5 rounded-full font-bold"
                >
                  K.{{ tag }}
                </span>
              </div>
            </div>

            <!-- Header Actions -->
            <div class="flex items-center gap-2">
              <button
                v-if="canManage"
                type="button"
                @click="openAddModalForSemester(semGroup.semester)"
                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-amber-500 hover:bg-amber-400 text-[#061844] transition-colors cursor-pointer"
                title="Tambah Mata Kuliah baru di Semester ini"
              >
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah MK</span>
              </button>

              <button
                type="button"
                @click="toggleSemester(semGroup.semester)"
                class="p-1.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-1 cursor-pointer"
                :title="collapsedSemesters.includes(semGroup.semester) ? 'Buka semester' : 'Tutup semester'"
              >
                <span class="text-[11px] text-slate-300 hidden sm:inline">
                  {{ collapsedSemesters.includes(semGroup.semester) ? 'Buka' : 'Tutup' }}
                </span>
                <svg
                  :class="['w-4 h-4 text-amber-300 transition-transform duration-200', collapsedSemesters.includes(semGroup.semester) ? '-rotate-90' : 'rotate-0']"
                  fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Semester Table Body -->
          <div v-if="!collapsedSemesters.includes(semGroup.semester)" class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300">
              <thead class="bg-slate-50 dark:bg-slate-800/80 border-b border-slate-200 dark:border-slate-700 text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider">
                <tr>
                  <th v-if="canManage" class="py-2.5 px-3 w-8 text-center"></th>
                  <th class="py-2.5 px-3 w-10 text-center font-mono">No</th>
                  <th class="py-2.5 px-3">Kode MK</th>
                  <th class="py-2.5 px-3">Nama Mata Kuliah</th>
                  <th class="py-2.5 px-3 text-center">Teori</th>
                  <th class="py-2.5 px-3 text-center">Praktik</th>
                  <th class="py-2.5 px-3 text-center">Total SKS</th>
                  <th class="py-2.5 px-3">Kurikulum</th>
                  <th class="py-2.5 px-3 text-center w-24">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr
                  v-for="(mk, idx) in semGroup.items"
                  :key="mk.id"
                  :class="['hover:bg-slate-50/70 transition-colors', selectedIds.includes(mk.id) ? 'bg-violet-50/40' : '']"
                >
                  <td v-if="canManage" class="py-2.5 px-3 text-center">
                    <input type="checkbox" :value="mk.id" v-model="selectedIds" class="rounded border-slate-300 text-violet-600 focus:ring-0" />
                  </td>
                  <td class="py-2.5 px-3 text-center text-slate-400 font-mono text-[11px]">{{ idx + 1 }}</td>
                  <td class="py-2.5 px-3">
                    <div class="flex items-center gap-1.5 flex-wrap">
                      <span class="font-mono text-[11px] font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded-md border border-slate-200">
                        {{ mk.kode_mk }}
                      </span>
                      <span
                        v-if="mk.has_rps"
                        class="inline-flex items-center gap-0.5 text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200"
                        title="RPS lengkap tersimpan di database"
                      >
                        <svg class="w-2.5 h-2.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        RPS
                      </span>
                    </div>
                  </td>
                  <td class="py-2.5 px-3 font-semibold text-slate-900">{{ mk.nama_mk }}</td>
                  <td class="py-2.5 px-3 text-center font-mono text-slate-600">{{ mk.sks_teori }}</td>
                  <td class="py-2.5 px-3 text-center font-mono text-slate-600">{{ mk.sks_prak }}</td>
                  <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-900 bg-slate-50/50">
                    {{ mk.sks_total }}
                  </td>
                  <td class="py-2.5 px-3">
                    <span v-if="mk.kurikulum"
                      class="text-[10px] font-bold px-2 py-0.5 rounded border bg-violet-50 text-violet-700 border-violet-200">
                      K.{{ mk.kurikulum }}
                    </span>
                    <span v-else class="text-[11px] text-slate-400 italic">—</span>
                  </td>
                  <td class="py-2.5 px-3 text-center whitespace-nowrap space-x-1">
                    <button
                      @click="openRpsModal(mk)"
                      :class="[
                        'px-2.5 py-1 rounded text-[11px] font-semibold transition-colors cursor-pointer inline-flex items-center gap-1',
                        mk.has_rps
                          ? 'text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200'
                          : 'text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200'
                      ]"
                      :title="mk.has_rps ? 'Lihat / Edit RPS yang tersimpan di database' : 'Konversi / Buat Rincian RPS ke format SIAKAD untuk MK ini'"
                    >
                      <svg v-if="mk.has_rps" class="w-3 h-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                      </svg>
                      <span>RPS</span>
                    </button>
                    <button
                      v-if="canManage"
                      @click="openEditModal(mk)"
                      class="px-2.5 py-1 rounded text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors cursor-pointer"
                    >Edit</button>
                    <button
                      v-if="canManage"
                      @click="confirmDelete(mk)"
                      class="px-2 py-1 rounded text-[11px] font-semibold text-rose-600 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 transition-colors cursor-pointer"
                    >Hapus</button>
                    <span v-else class="text-[11px] text-slate-400 italic">Lihat Saja</span>
                  </td>
                </tr>
              </tbody>
              <!-- Semester Subtotal Footer -->
              <tfoot class="bg-slate-50/80 border-t border-slate-200 text-xs text-slate-600 font-semibold">
                <tr>
                  <td colspan="4" class="py-2.5 px-4">
                    Subtotal Semester {{ semGroup.semester }} ({{ semGroup.items.length }} Mata Kuliah)
                  </td>
                  <td class="py-2.5 px-3 text-center font-mono text-slate-700">{{ semGroup.totalTeori }} T</td>
                  <td class="py-2.5 px-3 text-center font-mono text-slate-700">{{ semGroup.totalPrak }} P</td>
                  <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-900 bg-slate-100/70">{{ semGroup.totalSks }} SKS</td>
                  <td colspan="2"></td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>

        <!-- Empty state -->
        <div v-if="groupedBySemester.length === 0" class="bg-white rounded-2xl border border-slate-200 p-16 text-center shadow-sm">
          <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
          </div>
          <div class="text-sm font-bold text-slate-800">Tidak ada mata kuliah ditemukan</div>
          <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
            Tidak ada mata kuliah yang cocok dengan filter yang dipilih, atau prodi ini belum memiliki data kurikulum.
          </p>
          <div v-if="canManage" class="mt-4 flex items-center justify-center gap-2">
            <button
              @click="openImportModal()"
              class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition-colors cursor-pointer"
            >
              Import dari Excel
            </button>
            <button
              @click="openAddModal()"
              class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#0f1d40] text-white hover:bg-[#162a5c] shadow-sm shadow-[#0f1d40]/25 transition-colors cursor-pointer"
            >
              Tambah Manual
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================== MODALS ===================== -->

    <!-- Add / Edit MK Modal -->
    <div v-if="formModalOpen" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="formModalOpen = false"></div>
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-lg bg-white rounded-xl border border-slate-200 shadow-xl p-6">
          <div class="flex items-center justify-between pb-3 border-b border-slate-200 mb-5">
            <h3 class="text-sm font-bold text-slate-900">
              {{ editingMk ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah Baru' }}
            </h3>
            <button @click="formModalOpen = false" class="p-1 rounded text-slate-400 hover:text-slate-700">✕</button>
          </div>

          <form @submit.prevent="submitForm" class="space-y-4">
            <!-- Kode MK -->
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kode MK <span class="text-rose-500">*</span></label>
                <input
                  v-model="form.kode_mk"
                  type="text"
                  placeholder="cth: MKKA-I1"
                  required
                  class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500"
                />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kurikulum</label>
                <div class="flex gap-1">
                  <input
                    v-model="form.kurikulum"
                    type="text"
                    placeholder="cth: 2022"
                    maxlength="20"
                    class="flex-1 bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500"
                  />
                  <!-- Quick-fill existing kurikulum -->
                  <button
                    v-for="k in kurikulumList.filter(x => x)"
                    :key="k"
                    type="button"
                    @click="form.kurikulum = k"
                    :class="['px-2 rounded-lg text-[10px] font-bold border transition-colors',
                      form.kurikulum === k ? 'bg-violet-700 text-white border-violet-700' : 'bg-violet-50 text-violet-700 border-violet-200 hover:bg-violet-100']"
                  >{{ k }}</button>
                </div>
              </div>
            </div>

            <!-- Nama MK -->
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Mata Kuliah <span class="text-rose-500">*</span></label>
              <input
                v-model="form.nama_mk"
                type="text"
                placeholder="cth: Rekayasa Perangkat Lunak"
                required
                class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500"
              />
            </div>

            <!-- SKS & Semester -->
            <div class="grid grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">SKS Teori</label>
                <input v-model="form.sks_teori" type="number" min="0" max="6"
                  class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">SKS Praktikum</label>
                <input v-model="form.sks_prak" type="number" min="0" max="6"
                  class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Semester</label>
                <input v-model="form.semester" type="number" min="1" max="14"
                  class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500" />
              </div>
            </div>

            <!-- SKS Total preview -->
            <div class="text-[11px] text-slate-500 -mt-1">
              Total SKS: <span class="font-bold text-slate-800">{{ parseInt(form.sks_teori||0) + parseInt(form.sks_prak||0) }}</span>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
              <button type="button" @click="formModalOpen = false"
                class="px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                Batal
              </button>
              <button type="submit" :disabled="saving"
                class="px-5 py-1.5 rounded-lg text-xs font-semibold text-white bg-violet-700 hover:bg-violet-800 transition-colors disabled:opacity-50">
                {{ saving ? 'Menyimpan...' : (editingMk ? 'Simpan Perubahan' : 'Tambah MK') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Bulk Set Kurikulum Modal -->
    <div v-if="bulkKurikulumModalOpen" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="bulkKurikulumModalOpen = false"></div>
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-sm bg-white rounded-xl border border-slate-200 shadow-xl p-5">
          <h3 class="text-sm font-bold text-slate-900 mb-1">Set Kurikulum Massal</h3>
          <p class="text-xs text-slate-500 mb-4">
            Menerapkan ke <span class="font-bold text-slate-800">{{ selectedIds.length }}</span> MK terpilih.
          </p>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Kurikulum</label>
            <div class="flex gap-1.5 mb-2 flex-wrap">
              <button
                v-for="k in kurikulumList.filter(x => x)"
                :key="k"
                type="button"
                @click="bulkKurikulumValue = k"
                :class="['px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-colors',
                  bulkKurikulumValue === k ? 'bg-violet-700 text-white border-violet-700' : 'bg-violet-50 text-violet-700 border-violet-200 hover:bg-violet-100']"
              >K.{{ k }}</button>
              <button
                type="button"
                @click="bulkKurikulumValue = ''"
                :class="['px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-colors',
                  bulkKurikulumValue === '' ? 'bg-slate-700 text-white border-slate-700' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-slate-200']"
              >Hapus Tag</button>
            </div>
            <input
              v-model="bulkKurikulumValue"
              type="text"
              placeholder="atau ketik kurikulum baru (cth: 2024)"
              maxlength="20"
              class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500"
            />
          </div>
          <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
            <button @click="bulkKurikulumModalOpen = false"
              class="px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
              Batal
            </button>
            <button @click="submitBulkKurikulum" :disabled="saving"
              class="px-4 py-1.5 rounded-lg text-xs font-semibold text-white bg-violet-700 hover:bg-violet-800 transition-colors disabled:opacity-50">
              {{ saving ? 'Menyimpan...' : 'Terapkan' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirm Modal -->
    <div v-if="deleteModalOpen" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="deleteModalOpen = false"></div>
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-sm bg-white rounded-xl border border-slate-200 shadow-xl p-5">
          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
              <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </div>
            <div>
              <h3 class="text-sm font-bold text-slate-900">Hapus Mata Kuliah</h3>
              <p class="text-xs text-slate-500 mt-1">
                Hapus <span class="font-bold text-slate-800">{{ itemToDelete?.nama_mk }}</span>?
                Semua jadwal yang merujuk MK ini akan kehilangan referensinya.
              </p>
            </div>
          </div>
          <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
            <button @click="deleteModalOpen = false"
              class="px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
              Batal
            </button>
            <button @click="executeDelete" :disabled="deleting"
              class="px-4 py-1.5 rounded-lg text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition-colors disabled:opacity-50">
              {{ deleting ? 'Menghapus...' : 'Ya, Hapus' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Import Mata Kuliah Modal -->
    <div v-if="importModalOpen" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="!importing && (importModalOpen = false)"></div>
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-lg bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 duration-150">
          
          <!-- Modal Header -->
          <div class="px-6 py-4 bg-[#0f1d40] text-white flex items-center justify-between border-b border-blue-900/30">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center border border-emerald-500/30">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
              </div>
              <div>
                <h3 class="text-sm font-bold text-white">Import Mata Kuliah Kurikulum</h3>
                <p class="text-[11px] text-slate-300">Unggah file Excel (.xlsx, .xls) atau CSV</p>
              </div>
            </div>
            <button
              @click="importModalOpen = false"
              :disabled="importing"
              class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-800 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form @submit.prevent="submitImport" class="p-6 space-y-4">
            <!-- Target Prodi -->
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Program Studi Tujuan</label>
              <select
                v-model="importForm.prodi_id"
                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-slate-500 transition-all"
              >
                <option v-for="p in prodis" :key="p.id" :value="p.id">
                  {{ p.kode }} — {{ p.nama }}
                </option>
              </select>
            </div>

            <!-- File Upload Dropzone -->
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih File Spreadsheet</label>
              <input
                ref="fileInputRef"
                type="file"
                accept=".xlsx,.xls,.csv"
                class="hidden"
                @change="handleFileChange"
              />

              <div
                @click="triggerBrowseFile"
                @dragover.prevent="dragOver = true"
                @dragleave.prevent="dragOver = false"
                @drop.prevent="handleFileDrop"
                :class="[
                  'border-2 border-dashed rounded-xl p-5 text-center cursor-pointer transition-all',
                  dragOver
                    ? 'border-emerald-500 bg-emerald-50/50'
                    : selectedFile
                      ? 'border-emerald-400 bg-emerald-50/20'
                      : 'border-slate-300 hover:border-slate-400 bg-slate-50/50 hover:bg-slate-50'
                ]"
              >
                <div v-if="!selectedFile" class="flex flex-col items-center">
                  <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mb-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                  </div>
                  <span class="text-xs font-semibold text-slate-700">Tarik &amp; lepas file ke sini atau <span class="text-emerald-700 underline">pilih file</span></span>
                  <span class="text-[11px] text-slate-400 mt-0.5">Mendukung .xlsx, .xls, .csv (Maksimal 10MB)</span>
                </div>

                <div v-else class="flex items-center justify-between text-left p-1">
                  <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0 font-bold text-xs">
                      XLS
                    </div>
                    <div class="min-w-0">
                      <div class="text-xs font-bold text-slate-900 truncate">{{ selectedFile.name }}</div>
                      <div class="text-[11px] text-slate-400 font-mono">{{ formatFileSize(selectedFile.size) }}</div>
                    </div>
                  </div>
                  <button
                    type="button"
                    @click.stop="selectedFile = null; if (fileInputRef) fileInputRef.value = ''"
                    class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors"
                    title="Hapus file"
                  >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Kurikulum Tag Input -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                  Tag Kurikulum Default
                  <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <input
                  v-model="importForm.kurikulum"
                  type="text"
                  placeholder="Contoh: 2024, 2022"
                  class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-slate-500 font-mono"
                />
                <div class="text-[10px] text-slate-400 mt-1">
                  Digunakan jika kolom kurikulum pada file kosong.
                </div>
              </div>

              <!-- Duplicate Mode -->
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jika Kode MK Sudah Ada</label>
                <div class="space-y-1.5 pt-0.5">
                  <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                    <input
                      type="radio"
                      v-model="importForm.duplicate_mode"
                      value="update"
                      class="text-emerald-600 focus:ring-emerald-500"
                    />
                    <span class="font-medium">Perbarui data (Update)</span>
                  </label>
                  <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                    <input
                      type="radio"
                      v-model="importForm.duplicate_mode"
                      value="skip"
                      class="text-emerald-600 focus:ring-emerald-500"
                    />
                    <span class="font-medium">Lewati data (Skip)</span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Template Download Helper Banner -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 flex items-center justify-between text-xs text-slate-600">
              <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Belum punya format Excel?</span>
              </div>
              <a
                :href="route('kurikulum.template', { prodi: activeProdi.kode })"
                download
                class="font-semibold text-emerald-700 hover:text-emerald-800 underline inline-flex items-center gap-1"
              >
                Unduh Template Resmi (.xlsx)
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
              </a>
            </div>

            <!-- Footer Action Buttons -->
            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
              <button
                type="button"
                @click="importModalOpen = false"
                :disabled="importing"
                class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors"
              >
                Batal
              </button>
              <button
                type="submit"
                :disabled="importing || !selectedFile"
                class="inline-flex items-center gap-2 px-5 py-2 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors disabled:opacity-50 shadow-sm"
              >
                <svg v-if="importing" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>{{ importing ? 'Mengimpor Data...' : 'Mulai Impor' }}</span>
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>

    <!-- RPS Converter Modal -->
    <RpsConverterModal
      v-model:show="rpsModalOpen"
      :initial-mata-kuliah="rpsSelectedMk"
      @saved="onRpsSaved"
    />
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import RpsConverterModal from '@/Components/RpsConverterModal.vue';
import { router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
  prodis:        Array,
  activeProdi:   Object,
  canManage:     { type: Boolean, default: true },
  mataKuliahs:   Array,
  kurikulumList: Array,
  filters:       Object,
});

const search           = ref(props.filters?.search || '');
const activeKurikulum  = ref(props.filters?.kurikulum ?? 'all');
const activeSemester   = ref(props.filters?.semester ?? 'all');
const selectedIds      = ref([]);
const collapsedSemesters = ref([]);

// Modal state
const formModalOpen           = ref(false);
const editingMk               = ref(null);
const saving                  = ref(false);
const bulkKurikulumModalOpen  = ref(false);
const bulkKurikulumValue      = ref('');
const deleteModalOpen         = ref(false);
const itemToDelete            = ref(null);
const deleting                = ref(false);

// RPS Converter Modal State
const rpsModalOpen            = ref(false);
const rpsSelectedMk           = ref(null);

const openRpsModal = (mk = null) => {
  rpsSelectedMk.value = mk;
  rpsModalOpen.value = true;
};

const onRpsSaved = (payload) => {
  if (payload?.mata_kuliah_id) {
    const target = props.mataKuliahs.find((m) => m.id === payload.mata_kuliah_id);
    if (target) {
      target.has_rps = true;
    }
  } else if (payload?.kode_mk) {
    const target = props.mataKuliahs.find((m) => m.kode_mk === payload.kode_mk);
    if (target) {
      target.has_rps = true;
    }
  }
};

// Import Modal State
const importModalOpen         = ref(false);
const fileInputRef            = ref(null);
const selectedFile            = ref(null);
const dragOver                = ref(false);
const importing               = ref(false);
const importForm              = ref({
  prodi_id:       props.activeProdi.id,
  kurikulum:      '',
  duplicate_mode: 'update',
});

const form = ref({
  prodi_id:  props.activeProdi.id,
  kode_mk:   '',
  nama_mk:   '',
  sks_teori: 2,
  sks_prak:  0,
  semester:  1,
  kurikulum: '',
});

// Group MK by Semester
const groupedBySemester = computed(() => {
  const groups = {};
  for (const mk of props.mataKuliahs) {
    const sem = Number(mk.semester) || 1;
    if (!groups[sem]) {
      groups[sem] = {
        semester: sem,
        items: [],
        totalSks: 0,
        totalTeori: 0,
        totalPrak: 0,
        kurikulumTags: new Set(),
      };
    }
    groups[sem].items.push(mk);
    groups[sem].totalSks += Number(mk.sks_total || 0);
    groups[sem].totalTeori += Number(mk.sks_teori || 0);
    groups[sem].totalPrak += Number(mk.sks_prak || 0);
    if (mk.kurikulum) {
      groups[sem].kurikulumTags.add(mk.kurikulum);
    }
  }

  return Object.values(groups)
    .map(g => ({
      ...g,
      kurikulumTags: Array.from(g.kurikulumTags).sort(),
    }))
    .sort((a, b) => a.semester - b.semester);
});

// All available unique semesters for filter
const availableSemesters = computed(() => {
  const sems = new Set();
  (props.mataKuliahs || []).forEach(m => sems.add(Number(m.semester) || 1));
  return Array.from(sems).sort((a, b) => a - b);
});

// Total SKS across all courses
const totalSksAll = computed(() => {
  return (props.mataKuliahs || []).reduce((acc, m) => acc + Number(m.sks_total || 0), 0);
});

// Accordion collapse / expand functions
const toggleSemester = (sem) => {
  const idx = collapsedSemesters.value.indexOf(sem);
  if (idx === -1) collapsedSemesters.value.push(sem);
  else collapsedSemesters.value.splice(idx, 1);
};

const expandAll = () => {
  collapsedSemesters.value = [];
};

const collapseAll = () => {
  collapsedSemesters.value = groupedBySemester.value.map(s => s.semester);
};

// Semester select all
const isSemesterAllSelected = (items) => {
  return items.length > 0 && items.every(m => selectedIds.value.includes(m.id));
};

const toggleSelectSemester = (items, e) => {
  const ids = items.map(m => m.id);
  if (e.target.checked) {
    selectedIds.value = Array.from(new Set([...selectedIds.value, ...ids]));
  } else {
    selectedIds.value = selectedIds.value.filter(id => !ids.includes(id));
  }
};

const openAddModalForSemester = (sem) => {
  editingMk.value = null;
  form.value = {
    prodi_id: props.activeProdi.id,
    kode_mk: '',
    nama_mk: '',
    sks_teori: 2,
    sks_prak: 0,
    semester: sem,
    kurikulum: activeKurikulum.value !== 'all' ? activeKurikulum.value : '',
  };
  formModalOpen.value = true;
};

const isAllSelected = computed(() =>
  props.mataKuliahs.length > 0 && selectedIds.value.length === props.mataKuliahs.length
);

const toggleSelectAll = (e) => {
  selectedIds.value = e.target.checked ? props.mataKuliahs.map(m => m.id) : [];
};

const switchProdi = (kode) => {
  router.get(route('kurikulum.index'), { prodi: kode }, { preserveState: false });
};

const applyFilters = () => {
  router.get(route('kurikulum.index'), {
    prodi:     props.activeProdi.kode,
    search:    search.value,
    kurikulum: activeKurikulum.value,
    semester:  activeSemester.value,
  }, { preserveState: true, replace: true });
};

const openAddModal = () => {
  editingMk.value = null;
  form.value = { prodi_id: props.activeProdi.id, kode_mk: '', nama_mk: '', sks_teori: 2, sks_prak: 0, semester: 1, kurikulum: '' };
  formModalOpen.value = true;
};

const openEditModal = (mk) => {
  editingMk.value = mk;
  form.value = {
    prodi_id:  mk.prodi_id,
    kode_mk:   mk.kode_mk,
    nama_mk:   mk.nama_mk,
    sks_teori: mk.sks_teori,
    sks_prak:  mk.sks_prak,
    semester:  mk.semester,
    kurikulum: mk.kurikulum || '',
  };
  formModalOpen.value = true;
};

const submitForm = () => {
  saving.value = true;
  if (editingMk.value) {
    router.put(route('kurikulum.update', { mataKuliah: editingMk.value.id }), form.value, {
      onFinish: () => { saving.value = false; formModalOpen.value = false; }
    });
  } else {
    router.post(route('kurikulum.store'), form.value, {
      onFinish: () => { saving.value = false; formModalOpen.value = false; }
    });
  }
};

const openBulkKurikulumModal = () => {
  bulkKurikulumValue.value = '';
  bulkKurikulumModalOpen.value = true;
};

const submitBulkKurikulum = () => {
  saving.value = true;
  router.post(route('kurikulum.bulk-set'), {
    ids:       selectedIds.value,
    kurikulum: bulkKurikulumValue.value,
  }, {
    onSuccess: () => { selectedIds.value = []; bulkKurikulumModalOpen.value = false; },
    onFinish:  () => { saving.value = false; }
  });
};

const confirmDelete = (mk) => {
  itemToDelete.value = mk;
  deleteModalOpen.value = true;
};

const executeDelete = () => {
  deleting.value = true;
  router.delete(route('kurikulum.destroy', { mataKuliah: itemToDelete.value.id }), {
    onSuccess: () => { deleteModalOpen.value = false; itemToDelete.value = null; },
    onFinish:  () => { deleting.value = false; }
  });
};

const openImportModal = () => {
  importForm.value.prodi_id = props.activeProdi.id;
  importForm.value.kurikulum = activeKurikulum.value !== 'all' ? activeKurikulum.value : '';
  importForm.value.duplicate_mode = 'update';
  selectedFile.value = null;
  if (fileInputRef.value) fileInputRef.value.value = '';
  importModalOpen.value = true;
};

const triggerBrowseFile = () => {
  fileInputRef.value?.click();
};

const handleFileChange = (e) => {
  const files = e.target.files;
  if (files && files.length > 0) {
    selectedFile.value = files[0];
  }
};

const handleFileDrop = (e) => {
  dragOver.value = false;
  const files = e.dataTransfer.files;
  if (files && files.length > 0) {
    selectedFile.value = files[0];
  }
};

const formatFileSize = (bytes) => {
  if (!bytes) return '0 B';
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
};

const submitImport = () => {
  if (!selectedFile.value) return;
  importing.value = true;

  const data = new FormData();
  data.append('file', selectedFile.value);
  data.append('prodi_id', importForm.value.prodi_id);
  if (importForm.value.kurikulum) {
    data.append('kurikulum', importForm.value.kurikulum);
  }
  data.append('duplicate_mode', importForm.value.duplicate_mode);

  router.post(route('kurikulum.import'), data, {
    forceFormData: true,
    onSuccess: () => {
      importModalOpen.value = false;
      selectedFile.value = null;
    },
    onFinish: () => {
      importing.value = false;
    }
  });
};
</script>
