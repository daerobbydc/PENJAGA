<template>
  <AppLayout>
    <template #header>
      <span>Data Master Hub</span>
    </template>

    <div class="space-y-4 max-w-[1400px] mx-auto">
      <!-- Flash Alert Feedback -->
      <div v-if="$page.props.flash?.success" class="p-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 text-xs flex items-center justify-between shadow-xs">
        <div class="flex items-center gap-2.5">
          <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span class="font-medium">{{ $page.props.flash.success }}</span>
        </div>
      </div>

      <div v-if="$page.props.flash?.error" class="p-3.5 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-xs flex items-center justify-between shadow-xs">
        <div class="flex items-center gap-2.5">
          <svg class="w-4 h-4 text-red-600 dark:text-red-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span class="font-medium">{{ $page.props.flash.error }}</span>
        </div>
      </div>

      <!-- Tab Selection Bar & Primary Actions -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs border-l-4 border-l-[#061844] dark:border-l-amber-400">
        <div class="flex items-center gap-1.5 overflow-x-auto">
          <button
            @click="switchTab('dosen')"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap',
              activeTab === 'dosen'
                ? 'bg-[#061844] text-amber-300 shadow-xs'
                : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'
            ]"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Dosen &amp; Pengajar</span>
            <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeTab === 'dosen' ? 'bg-white/10 text-amber-300' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'">
              {{ stats.total_dosen }}
            </span>
          </button>

          <button
            @click="switchTab('ruangan')"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap',
              activeTab === 'ruangan'
                ? 'bg-[#061844] text-amber-300 shadow-xs'
                : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'
            ]"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span>Ruang Kuliah &amp; Lab</span>
            <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeTab === 'ruangan' ? 'bg-white/10 text-amber-300' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'">
              {{ stats.total_ruangan }}
            </span>
          </button>

          <button
            @click="switchTab('slot-waktu')"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap',
              activeTab === 'slot-waktu'
                ? 'bg-[#061844] text-amber-300 shadow-xs'
                : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'
            ]"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="9" />
              <polyline points="12 7 12 12 15 15" />
            </svg>
            <span>Slot Waktu (Sesi)</span>
            <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeTab === 'slot-waktu' ? 'bg-white/10 text-amber-300' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'">
              {{ stats.total_slot }}
            </span>
          </button>

          <button
            v-if="isSuperAdmin"
            @click="switchTab('prodi')"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap',
              activeTab === 'prodi'
                ? 'bg-[#061844] text-amber-300 shadow-xs'
                : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'
            ]"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
            </svg>
            <span>Program Studi (Prodi)</span>
            <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeTab === 'prodi' ? 'bg-white/10 text-amber-300' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'">
              {{ stats.total_prodi || (prodis ? prodis.length : 0) }}
            </span>
          </button>

          <button
            @click="switchTab('kelas')"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap',
              activeTab === 'kelas'
                ? 'bg-[#061844] text-amber-300 shadow-xs'
                : 'text-slate-600 dark:text-slate-300 hover:text-[#061844] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'
            ]"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            <span>Kelas Kuliah (Rombel)</span>
            <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeTab === 'kelas' ? 'bg-white/10 text-amber-300' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'">
              {{ stats.total_kelas || (kelases ? kelases.total : 0) }}
            </span>
          </button>
        </div>

        <!-- Add Button Corresponding to Tab -->
        <div class="flex items-center gap-2 shrink-0">
          <button
            v-if="activeTab === 'dosen' && isSuperAdmin"
            @click="openAddDosenModal()"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-[#061844] hover:bg-[#0a2563] text-white shadow-xs transition-colors cursor-pointer"
          >
            <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Dosen Baru</span>
          </button>

          <button
            v-if="activeTab === 'ruangan' && isSuperAdmin"
            @click="openAddRuanganModal()"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-[#061844] hover:bg-[#0a2563] text-white shadow-xs transition-colors cursor-pointer"
          >
            <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Ruangan Baru</span>
          </button>

          <button
            v-if="activeTab === 'slot-waktu' && isSuperAdmin"
            @click="openAddSlotModal()"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-black bg-amber-500 hover:bg-amber-400 text-[#061844] shadow-xs transition-colors cursor-pointer"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Sesi Kuliah</span>
          </button>

          <button
            v-if="activeTab === 'prodi' && isSuperAdmin"
            @click="openAddProdiModal()"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-[#061844] hover:bg-[#0a2563] text-white shadow-xs transition-colors cursor-pointer"
          >
            <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Prodi Baru</span>
          </button>

          <button
            v-if="activeTab === 'kelas' && canManageKelas"
            @click="openAddKelasModal()"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-[#061844] hover:bg-[#0a2563] text-white shadow-xs transition-colors cursor-pointer"
          >
            <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Kelas Baru</span>
          </button>
        </div>
      </div>

      <!-- ======================================================== -->
      <!-- TAB 1: DOSEN & PENGAJAR -->
      <!-- ======================================================== -->
      <div v-if="activeTab === 'dosen'" class="space-y-3">
        <!-- Read-Only Notice for Admin Prodi -->
        <div v-if="!isSuperAdmin" class="p-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-xs flex items-center justify-between shadow-xs">
          <div class="flex items-center gap-2.5">
            <svg class="w-4 h-4 text-blue-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Master Data Dosen &amp; Alias dikelola terpusat oleh BAAK (Super Admin). Anda dapat melihat beban mengajar dan mencetak Surat Tugas resmi.</span>
          </div>
          <span class="text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-blue-800 px-2.5 py-0.5 rounded-full shrink-0">
            Mode Tinjau
          </span>
        </div>
        <!-- Search & Filter Bar -->
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
          <div class="flex items-center gap-2 flex-1 max-w-md">
            <div class="relative w-full">
              <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </span>
              <input
                v-model="searchQuery"
                @keyup.enter="performSearch"
                type="text"
                placeholder="Cari nama, NIP, atau alias dosen..."
                class="w-full pl-9 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-violet-500 focus:bg-white transition-all"
              />
            </div>
            <button
              @click="performSearch"
              class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors cursor-pointer"
            >
              Cari
            </button>
          </div>

          <div class="flex items-center gap-2">
            <select
              v-model="dosenStatusFilter"
              @change="performSearch"
              class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:outline-none focus:border-violet-500"
            >
              <option value="all">Semua Status Dosen</option>
              <option value="scheduled">Memiliki Jadwal Aktif</option>
              <option value="unscheduled">Belum Ada Jadwal</option>
            </select>
          </div>
        </div>

        <!-- Dosen Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
              <thead class="exec-thead text-[11px] uppercase tracking-wider font-bold">
                <tr>
                  <th class="py-3 px-4 w-12 text-center">No</th>
                  <th class="py-3 px-4 w-40">NIP / Kode</th>
                  <th class="py-3 px-4">Nama Lengkap &amp; Gelar</th>
                  <th class="py-3 px-4">Alias / Nama Singkat (Smart Mapping)</th>
                  <th class="py-3 px-4 text-center w-36">Beban Jadwal</th>
                  <th class="py-3 px-4 text-center w-32">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-if="dosens.data.length === 0">
                  <td colspan="6" class="text-center py-10 text-slate-400">
                    <div class="flex flex-col items-center justify-center">
                      <svg class="w-8 h-8 mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                      </svg>
                      <span>Tidak ditemukan data dosen yang sesuai pencarian.</span>
                    </div>
                  </td>
                </tr>

                <tr v-for="(d, idx) in dosens.data" :key="d.id" class="hover:bg-slate-50/60 transition-colors">
                  <td class="py-3 px-4 text-center text-slate-400 font-mono text-[11px]">
                    {{ (dosens.current_page - 1) * dosens.per_page + idx + 1 }}
                  </td>
                  <td class="py-3 px-4">
                    <span class="font-mono text-[11px] font-bold bg-slate-100 text-slate-800 px-2 py-0.5 rounded border border-slate-200">
                      {{ d.nip }}
                    </span>
                  </td>
                  <td class="py-3 px-4">
                    <div class="font-bold text-slate-900 flex items-center gap-1.5">
                      <div class="w-6 h-6 rounded-full bg-violet-100 text-violet-700 flex items-center justify-center text-[10px] font-black shrink-0">
                        {{ d.nama.charAt(0).toUpperCase() }}
                      </div>
                      <span>{{ d.nama }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="flex flex-wrap items-center gap-1.5">
                      <span
                        v-for="alias in d.aliases"
                        :key="alias.id"
                        class="inline-flex items-center gap-1 text-[10px] font-medium bg-slate-100 text-slate-700 px-2 py-0.5 rounded-md border border-slate-200 group"
                      >
                        <span>{{ alias.alias_name }}</span>
                        <button
                          v-if="isSuperAdmin"
                          @click="deleteAlias(alias)"
                          class="text-slate-400 hover:text-rose-600 transition-colors cursor-pointer"
                          title="Hapus alias ini"
                        >
                          &times;
                        </button>
                      </span>
                      <button
                        v-if="isSuperAdmin"
                        @click="openAddAliasModal(d)"
                        class="inline-flex items-center gap-0.5 text-[10px] font-semibold text-violet-700 hover:text-violet-900 bg-violet-50 hover:bg-violet-100 border border-violet-200 px-1.5 py-0.5 rounded cursor-pointer transition-colors"
                        title="Tambah alias baru untuk dosen ini"
                      >
                        <span>+ Alias</span>
                      </button>
                    </div>
                  </td>
                  <td class="py-3 px-4 text-center">
                    <Link
                      v-if="d.jadwals_count > 0"
                      :href="route('rekap-dosen.index')"
                      class="inline-flex items-center gap-1 text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 hover:bg-emerald-200 transition-colors"
                      title="Lihat rincian beban mengajar"
                    >
                      <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                      </svg>
                      <span>{{ d.jadwals_count }} Jadwal</span>
                    </Link>
                    <span v-else class="text-[11px] font-medium text-slate-400">
                      0 Jadwal
                    </span>
                  </td>
                  <td class="py-3 px-4 text-center">
                    <div class="inline-flex items-center gap-1">
                      <Link
                        v-if="d.jadwals_count > 0"
                        :href="route('surat-tugas.show', d.id)"
                        class="p-1 rounded-md text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 transition-colors cursor-pointer"
                        title="Cetak Surat Tugas Mengajar Resmi"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                      </Link>

                      <template v-if="isSuperAdmin">
                        <button
                          @click="openEditDosenModal(d)"
                          class="p-1 rounded-md text-slate-500 hover:text-violet-700 hover:bg-violet-50 transition-colors cursor-pointer"
                          title="Edit Dosen"
                        >
                          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                          </svg>
                        </button>
                        <button
                          @click="confirmDeleteDosen(d)"
                          class="p-1 rounded-md text-slate-500 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer"
                          title="Hapus Dosen"
                        >
                          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
                        </button>
                      </template>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination Bar -->
          <div v-if="dosens.links && dosens.links.length > 3" class="p-3 bg-slate-50/70 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
            <div>
              Menampilkan {{ dosens.from || 0 }} - {{ dosens.to || 0 }} dari {{ dosens.total }} Dosen
            </div>
            <div class="flex items-center gap-1">
              <template v-for="(link, lIdx) in dosens.links" :key="lIdx">
                <Link
                  v-if="link.url"
                  :href="link.url"
                  :class="[
                    'px-2.5 py-1 rounded text-xs font-semibold transition-colors',
                    link.active
                      ? 'bg-[#0f1d40] text-white shadow-xs'
                      : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100'
                  ]"
                  v-html="link.label"
                />
                <span
                  v-else
                  class="px-2 py-1 text-slate-400 text-xs"
                  v-html="link.label"
                />
              </template>
            </div>
          </div>
        </div>
      </div>

      <!-- ======================================================== -->
      <!-- TAB 2: RUANG KULIAH & LAB -->
      <!-- ======================================================== -->
      <div v-if="activeTab === 'ruangan'" class="space-y-3">
        <!-- Read-Only Notice for Admin Prodi -->
        <div v-if="!isSuperAdmin" class="p-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-xs flex items-center justify-between shadow-xs">
          <div class="flex items-center gap-2.5">
            <svg class="w-4 h-4 text-blue-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Ruang Kuliah merupakan fasilitas bersama lintas prodi Politeknik Krakatau. Pengelolaan ruangan dikontrol oleh Super Admin / Bagian Akademik.</span>
          </div>
        </div>

        <!-- Search Bar -->
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between gap-3">
          <div class="flex items-center gap-2 flex-1 max-w-md">
            <div class="relative w-full">
              <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </span>
              <input
                v-model="searchQuery"
                @keyup.enter="performSearch"
                type="text"
                placeholder="Cari nama atau kode SIAKAD ruangan..."
                class="w-full pl-9 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white transition-all"
              />
            </div>
            <button
              @click="performSearch"
              class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors cursor-pointer"
            >
              Cari
            </button>
          </div>

          <Link
            :href="route('room-finder.index')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-violet-50 hover:bg-violet-100 text-violet-700 border border-violet-200 transition-colors"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span>Buka Pencari Ruang Kosong &rarr;</span>
          </Link>
        </div>

        <!-- Ruangan Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
              <thead class="exec-thead text-[11px] uppercase tracking-wider font-bold">
                <tr>
                  <th class="py-3 px-4 w-12 text-center">No</th>
                  <th class="py-3 px-4 w-36">Kode SIAKAD</th>
                  <th class="py-3 px-4">Nama Ruangan Kuliah / Lab</th>
                  <th class="py-3 px-4 text-center w-36">Kapasitas Kursi</th>
                  <th class="py-3 px-4 text-center w-40">Jadwal Perkuliahan</th>
                  <th class="py-3 px-4 text-center w-36">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-if="ruangans.data.length === 0">
                  <td colspan="6" class="text-center py-10 text-slate-400">
                    <div class="flex flex-col items-center justify-center">
                      <svg class="w-8 h-8 mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                      </svg>
                      <span>Tidak ada data ruangan yang ditemukan.</span>
                    </div>
                  </td>
                </tr>

                <tr v-for="(r, idx) in ruangans.data" :key="r.id" class="hover:bg-slate-50/60 transition-colors">
                  <td class="py-3 px-4 text-center text-slate-400 font-mono text-[11px]">
                    {{ (ruangans.current_page - 1) * ruangans.per_page + idx + 1 }}
                  </td>
                  <td class="py-3 px-4">
                    <span class="font-mono text-[11px] font-bold bg-blue-50 text-blue-800 px-2 py-0.5 rounded border border-blue-200">
                      {{ r.kode_siakad }}
                    </span>
                  </td>
                  <td class="py-3 px-4">
                    <div class="font-bold text-slate-900 flex items-center gap-1.5">
                      <div class="w-6 h-6 rounded bg-slate-100 text-slate-600 flex items-center justify-center text-[10px] font-bold shrink-0">
                        🏛️
                      </div>
                      <span>{{ r.nama }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-4 text-center">
                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold bg-slate-100 text-slate-700 px-2 py-0.5 rounded border border-slate-200">
                      <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                      </svg>
                      <span>{{ r.kapasitas }} Kursi</span>
                    </span>
                  </td>
                  <td class="py-3 px-4 text-center">
                    <span
                      v-if="r.jadwals_count > 0"
                      class="inline-flex items-center gap-1 text-[11px] font-semibold px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 border border-blue-200"
                    >
                      <span>{{ r.jadwals_count }} Sesi Terjadwal</span>
                    </span>
                    <span v-else class="text-[11px] text-slate-400 font-medium">
                      0 Sesi
                    </span>
                  </td>
                  <td class="py-3 px-4 text-center">
                    <div class="inline-flex items-center gap-1">
                      <Link
                        :href="route('room-finder.index', { search: r.nama })"
                        class="p-1 rounded-md text-slate-500 hover:text-violet-700 hover:bg-violet-50 transition-colors cursor-pointer"
                        title="Cek Ketersediaan Jam Ruangan Ini"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                      </Link>

                      <template v-if="isSuperAdmin">
                        <button
                          @click="openEditRuanganModal(r)"
                          class="p-1 rounded-md text-slate-500 hover:text-blue-700 hover:bg-blue-50 transition-colors cursor-pointer"
                          title="Edit Ruangan"
                        >
                          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                          </svg>
                        </button>
                        <button
                          @click="confirmDeleteRuangan(r)"
                          class="p-1 rounded-md text-slate-500 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer"
                          title="Hapus Ruangan"
                        >
                          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
                        </button>
                      </template>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination Bar -->
          <div v-if="ruangans.links && ruangans.links.length > 3" class="p-3 bg-slate-50/70 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
            <div>
              Menampilkan {{ ruangans.from || 0 }} - {{ ruangans.to || 0 }} dari {{ ruangans.total }} Ruangan
            </div>
            <div class="flex items-center gap-1">
              <template v-for="(link, lIdx) in ruangans.links" :key="lIdx">
                <Link
                  v-if="link.url"
                  :href="link.url"
                  :class="[
                    'px-2.5 py-1 rounded text-xs font-semibold transition-colors',
                    link.active
                      ? 'bg-[#0f1d40] text-white shadow-xs'
                      : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100'
                  ]"
                  v-html="link.label"
                />
                <span
                  v-else
                  class="px-2 py-1 text-slate-400 text-xs"
                  v-html="link.label"
                />
              </template>
            </div>
          </div>
        </div>
      </div>

      <!-- ======================================================== -->
      <!-- TAB 3: SLOT WAKTU (SESI PERKULIAHAN) -->
      <!-- ======================================================== -->
      <div v-if="activeTab === 'slot-waktu'" class="space-y-3">
        <!-- Read-Only Notice for Admin Prodi -->
        <div v-if="!isSuperAdmin" class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center justify-between shadow-xs">
          <div class="flex items-center gap-2.5">
            <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="9" />
              <polyline points="12 7 12 12 15 15" />
            </svg>
            <span>Slot Waktu merupakan standar sesi jam kuliah operasional seluruh kampus Politeknik Krakatau. Pengaturan sesi dikontrol oleh Super Admin.</span>
          </div>
        </div>

        <!-- Template Excel SIAKAD Integration Info Banner -->
        <div class="p-3.5 rounded-xl bg-amber-50/80 border border-amber-200/90 text-amber-950 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold shrink-0">
              📊
            </div>
            <div>
              <div class="font-bold text-amber-900">Sesuai Standar Template Excel SIAKAD:</div>
              <div class="text-[11px] text-amber-800 leading-relaxed">
                Sesi perkuliahan di bawah ini dikonfigurasi berdasarkan jadwal riil dan mengacu pada <strong>69 Slot Waktu resmi</strong> (05:00 - 22:00) yang tercantum pada lembar <em>'Daftar Slot Waktu'</em> template Excel SIAKAD.
              </div>
            </div>
          </div>
          <button
            @click="showSiakadSlotGrid = !showSiakadSlotGrid"
            class="px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-amber-200/70 hover:bg-amber-200 text-amber-900 border border-amber-300/80 transition-colors shrink-0 cursor-pointer flex items-center gap-1.5"
          >
            <span>{{ showSiakadSlotGrid ? 'Tutup 69 Slot Waktu' : 'Lihat 69 Slot Waktu Template' }}</span>
            <svg class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-180': showSiakadSlotGrid }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
        </div>

        <!-- 69 SIAKAD Slots Drawer / Grid -->
        <div v-if="showSiakadSlotGrid" class="p-4 bg-white rounded-xl border border-slate-200 shadow-sm space-y-2">
          <div class="flex items-center justify-between">
            <h4 class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
              <span>📋 69 Slot Waktu Resmi pada Sheet 'Daftar Slot Waktu' (template_import_kelas.xlsx)</span>
            </h4>
            <span class="text-[10px] text-slate-400">Digunakan sebagai validasi waktu SIAKAD</span>
          </div>
          <div class="flex flex-wrap gap-1.5 pt-1">
            <span
              v-for="ts in siakadSlots"
              :key="ts"
              class="px-2 py-0.5 rounded bg-slate-100 hover:bg-amber-100 border border-slate-200 hover:border-amber-300 font-mono text-[11px] text-slate-700 transition-colors"
            >
              {{ ts }}
            </span>
          </div>
        </div>

        <!-- Time Slots Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
              <thead class="exec-thead text-[11px] uppercase tracking-wider font-bold">
                <tr>
                  <th class="py-3 px-4 w-16 text-center">Urutan</th>
                  <th class="py-3 px-4 w-40">Nama Sesi</th>
                  <th class="py-3 px-4 w-48">Jam Perkuliahan</th>
                  <th class="py-3 px-4 w-32 text-center">Durasi</th>
                  <th class="py-3 px-4">Keterangan Waktu</th>
                  <th class="py-3 px-4 text-center w-28">Status</th>
                  <th v-if="isSuperAdmin" class="py-3 px-4 text-center w-28">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-if="timeSlots.length === 0">
                  <td colspan="7" class="text-center py-10 text-slate-400">
                    <div class="flex flex-col items-center justify-center">
                      <svg class="w-8 h-8 mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" />
                        <polyline points="12 7 12 12 15 15" />
                      </svg>
                      <span>Belum ada slot waktu perkuliahan yang dibuat.</span>
                    </div>
                  </td>
                </tr>

                <tr v-for="slot in timeSlots" :key="slot.id" class="hover:bg-slate-50/60 transition-colors">
                  <td class="py-3 px-4 text-center">
                    <span class="font-mono text-[11px] font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded border border-slate-200">
                      #{{ slot.urutan }}
                    </span>
                  </td>
                  <td class="py-3 px-4">
                    <div class="font-bold text-slate-900 flex items-center gap-1.5">
                      <div class="w-6 h-6 rounded bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center text-[10px] font-bold shrink-0">
                        ⏰
                      </div>
                      <span>{{ slot.nama }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="inline-flex items-center gap-1.5 font-mono text-[12px] font-bold bg-[#0f1d40] text-white px-2.5 py-0.5 rounded-md shadow-xs">
                      <span>{{ slot.jam_mulai }}</span>
                      <span class="text-blue-300 font-normal">-</span>
                      <span>{{ slot.jam_selesai }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-4 text-center">
                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold bg-slate-100 text-slate-700 px-2 py-0.5 rounded">
                      {{ slot.durasi_menit }} Menit
                    </span>
                  </td>
                  <td class="py-3 px-4">
                    <span class="text-slate-600 text-xs">{{ slot.keterangan || '-' }}</span>
                  </td>
                  <td class="py-3 px-4 text-center">
                    <button
                      v-if="isSuperAdmin"
                      @click="toggleSlotStatus(slot)"
                      :class="[
                        'inline-flex items-center gap-1 text-[10px] font-semibold px-2.5 py-0.5 rounded-full transition-colors cursor-pointer',
                        slot.is_active
                          ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200 border border-emerald-200'
                          : 'bg-slate-100 text-slate-500 hover:bg-slate-200 border border-slate-200'
                      ]"
                      title="Klik untuk mengubah status aktif/nonaktif"
                    >
                      <span class="w-1.5 h-1.5 rounded-full" :class="slot.is_active ? 'bg-emerald-500' : 'bg-slate-400'"></span>
                      <span>{{ slot.is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </button>
                    <span
                      v-else
                      :class="[
                        'inline-flex items-center gap-1 text-[10px] font-semibold px-2.5 py-0.5 rounded-full',
                        slot.is_active
                          ? 'bg-emerald-100 text-emerald-800 border border-emerald-200'
                          : 'bg-slate-100 text-slate-500 border border-slate-200'
                      ]"
                    >
                      <span class="w-1.5 h-1.5 rounded-full" :class="slot.is_active ? 'bg-emerald-500' : 'bg-slate-400'"></span>
                      <span>{{ slot.is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </span>
                  </td>
                  <td v-if="isSuperAdmin" class="py-3 px-4 text-center">
                    <div class="inline-flex items-center gap-1">
                      <button
                        @click="openEditSlotModal(slot)"
                        class="p-1 rounded-md text-slate-500 hover:text-amber-700 hover:bg-amber-50 transition-colors cursor-pointer"
                        title="Edit Sesi Kuliah"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                      </button>
                      <button
                        @click="confirmDeleteSlot(slot)"
                        class="p-1 rounded-md text-slate-500 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer"
                        title="Hapus Sesi Kuliah"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ======================================================== -->
      <!-- TAB 4: PROGRAM STUDI (PRODI) -->
      <!-- ======================================================== -->
      <div v-if="activeTab === 'prodi'" class="space-y-3">
        <!-- Search & Filter Bar -->
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
          <div class="flex items-center gap-2 flex-1 max-w-md">
            <div class="relative w-full">
              <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </span>
              <input
                v-model="searchQuery"
                @keydown.enter="performSearch"
                type="text"
                placeholder="Cari program studi (kode / nama prodi)..."
                class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-slate-400 focus:bg-white transition-all"
              />
            </div>
            <button
              @click="performSearch"
              class="px-3 py-2 bg-[#0f1d40] hover:bg-[#162a5c] text-white rounded-lg text-xs font-semibold shadow-xs shrink-0 cursor-pointer transition-colors"
            >
              Cari
            </button>
          </div>

          <div class="flex items-center gap-2 text-xs text-slate-500">
            <span>Total: <strong>{{ prodis ? prodis.length : 0 }}</strong> Program Studi</span>
          </div>
        </div>

        <!-- Read-Only Notice for Admin Prodi -->
        <div v-if="!isSuperAdmin" class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center justify-between shadow-xs">
          <div class="flex items-center gap-2.5">
            <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>Manajemen Program Studi dikelola terpusat oleh Super Admin. Penambahan prodi baru akan otomatis terintegrasi ke seluruh jadwal, kurikulum, dan rekap dosen.</span>
          </div>
        </div>

        <!-- Information Info Box for Scalability -->
        <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80 text-emerald-950 text-xs flex items-center gap-3">
          <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold shrink-0">
            🎓
          </div>
          <div class="leading-relaxed">
            <span class="font-bold text-emerald-900">Skalabilitas Jangka Panjang:</span>
            Setiap penambahan Program Studi baru akan otomatis muncul di <strong>Penyusunan Jadwal</strong>, <strong>Manajemen Kurikulum</strong>, <strong>Timetable</strong>, <strong>Rekap Beban Dosen</strong>, dan <strong>Ekspor SIAKAD</strong> tanpa perlu ubah kode program.
          </div>
        </div>

        <!-- Program Studi Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
              <thead class="exec-thead text-[11px] uppercase tracking-wider font-bold">
                <tr>
                  <th class="py-3 px-4 w-16 text-center">No</th>
                  <th class="py-3 px-4 w-28">Kode Prodi</th>
                  <th class="py-3 px-4">Nama Program Studi</th>
                  <th class="py-3 px-4 w-24 text-center">Jenjang</th>
                  <th class="py-3 px-4 w-44">Template Excel</th>
                  <th class="py-3 px-4 w-48 text-center">Keterhubungan Data</th>
                  <th v-if="isSuperAdmin" class="py-3 px-4 text-center w-28">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-if="!prodis || prodis.length === 0">
                  <td colspan="7" class="py-12 text-center text-slate-400">
                    <div class="flex flex-col items-center justify-center gap-2">
                      <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z" />
                      </svg>
                      <span>Tidak ada data program studi yang sesuai</span>
                    </div>
                  </td>
                </tr>

                <tr
                  v-for="(prodi, idx) in prodis"
                  :key="prodi.id"
                  class="hover:bg-slate-50/60 transition-colors"
                >
                  <td class="py-3.5 px-4 text-center text-slate-400 font-mono text-[11px]">
                    {{ idx + 1 }}
                  </td>
                  <td class="py-3.5 px-4 font-mono font-bold text-slate-900">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/70">
                      {{ prodi.kode }}
                    </span>
                  </td>
                  <td class="py-3.5 px-4 font-semibold text-slate-900">
                    {{ prodi.nama }}
                  </td>
                  <td class="py-3.5 px-4 text-center">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-700">
                      {{ prodi.jenjang || 'D4' }}
                    </span>
                  </td>
                  <td class="py-3.5 px-4">
                    <span v-if="prodi.template_filename" class="inline-flex items-center gap-1.5 text-xs text-slate-600 font-mono">
                      <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                      <span class="truncate max-w-[140px]" :title="prodi.template_filename">{{ prodi.template_filename }}</span>
                    </span>
                    <span v-else class="text-slate-400 text-[11px] italic">
                      Template Standar
                    </span>
                  </td>
                  <td class="py-3.5 px-4 text-center">
                    <div class="flex items-center justify-center gap-2">
                      <Link
                        :href="route('kurikulum.index', { prodi_id: prodi.id })"
                        class="inline-flex items-center gap-1 text-[11px] font-medium px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200/60 transition-colors"
                        title="Buka Manajemen Kurikulum Prodi"
                      >
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>{{ prodi.mata_kuliahs_count || 0 }} Matkul</span>
                      </Link>

                      <Link
                        :href="route('schedules.index', { prodi_id: prodi.id })"
                        class="inline-flex items-center gap-1 text-[11px] font-medium px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200/60 transition-colors"
                        title="Buka Jadwal Kuliah Prodi"
                      >
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ prodi.jadwals_count || 0 }} Jadwal</span>
                      </Link>
                    </div>
                  </td>
                  <td v-if="isSuperAdmin" class="py-3.5 px-4 text-center">
                    <div class="inline-flex items-center gap-1">
                      <button
                        @click="openEditProdiModal(prodi)"
                        class="p-1 rounded-md text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 transition-colors cursor-pointer"
                        title="Edit Program Studi"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                      </button>
                      <button
                        @click="confirmDeleteProdi(prodi)"
                        class="p-1 rounded-md text-slate-500 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer"
                        title="Hapus Program Studi"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ======================================================== -->
      <!-- TAB 5: KELAS KULIAH (ROMBONGAN BELAJAR) -->
      <!-- ======================================================== -->
      <div v-if="activeTab === 'kelas'" class="space-y-3">
        <!-- Search & Filter Bar -->
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
          <div class="flex items-center gap-2 flex-1 max-w-xl flex-wrap sm:flex-nowrap">
            <div class="relative flex-1 min-w-[200px]">
              <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </span>
              <input
                v-model="searchQuery"
                @keydown.enter="performSearch"
                type="text"
                placeholder="Cari kelas (contoh: R1-1A, R1-1B, R2-1A)..."
                class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-slate-400 focus:bg-white transition-all"
              />
            </div>

            <!-- Prodi Filter (Super Admin Only) -->
            <select
              v-if="isSuperAdmin"
              v-model="prodiFilter"
              @change="performSearch"
              class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 font-semibold focus:outline-none focus:border-slate-400 cursor-pointer"
            >
              <option value="all">Semua Program Studi</option>
              <option v-for="p in allProdis" :key="p.id" :value="p.id">
                Prodi {{ p.kode }} ({{ p.nama }})
              </option>
            </select>

            <!-- Semester Filter -->
            <select
              v-model="semesterFilter"
              @change="performSearch"
              class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 font-semibold focus:outline-none focus:border-slate-400 cursor-pointer"
            >
              <option value="all">Semua Semester</option>
              <option v-for="s in [1, 2, 3, 4, 5, 6, 7, 8]" :key="s" :value="s">
                Semester {{ s }}
              </option>
            </select>

            <button
              @click="performSearch"
              class="px-3.5 py-2 bg-[#0f1d40] hover:bg-[#162a5c] text-white rounded-lg text-xs font-semibold shadow-xs shrink-0 cursor-pointer transition-colors"
            >
              Cari
            </button>
          </div>

          <div class="flex items-center gap-2 text-xs text-slate-500">
            <span>Total: <strong>{{ kelases ? kelases.total : 0 }}</strong> Rombel Kelas</span>
          </div>
        </div>

        <!-- Information Info Box for Capacity Validation & Sync -->
        <div class="p-3.5 rounded-xl bg-indigo-50/80 border border-indigo-200/90 text-indigo-950 text-xs flex items-center gap-3">
          <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-base shrink-0">
            👥
          </div>
          <div class="leading-relaxed">
            <span class="font-bold text-indigo-900">Manajemen Kapasitas Terpusat & Sinkronisasi Otomatis:</span>
            Jumlah mahasiswa pada rombel kelas ini adalah acuan kapasitas resmi. Setiap perubahan jumlah mahasiswa akan <strong>otomatis menyinkronkan kapasitas isian di semua jadwal kuliah kelas terkait</strong> serta memvalidasi kesesuaian kursi ruangan saat penjadwalan.
          </div>
        </div>

        <!-- Kelas Kuliah Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
              <thead class="exec-thead text-[11px] uppercase tracking-wider font-bold">
                <tr>
                  <th class="py-3 px-4 w-12 text-center">No</th>
                  <th class="py-3 px-4 w-32">Program Studi</th>
                  <th class="py-3 px-4 w-36">Nama Kelas</th>
                  <th class="py-3 px-4 w-28 text-center">Semester</th>
                  <th class="py-3 px-4 w-28 text-center">ID SIAKAD</th>
                  <th class="py-3 px-4 w-32">Sistem Kuliah</th>
                  <th class="py-3 px-4 w-36 text-center">Jumlah Mahasiswa</th>
                  <th class="py-3 px-4 text-center w-36">Sesi Jadwal</th>
                  <th class="py-3 px-4">Keterangan</th>
                  <th v-if="canManageKelas" class="py-3 px-4 text-center w-24">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-if="!kelases || !kelases.data || kelases.data.length === 0">
                  <td colspan="10" class="py-12 text-center text-slate-400">
                    <div class="flex flex-col items-center justify-center gap-2">
                      <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                      </svg>
                      <span>Tidak ada data kelas kuliah yang sesuai dengan filter</span>
                    </div>
                  </td>
                </tr>

                <tr
                  v-for="(kelas, idx) in kelases.data"
                  :key="kelas.id"
                  class="hover:bg-slate-50/70 transition-colors"
                >
                  <td class="py-3.5 px-4 text-center text-slate-400 font-mono text-[11px]">
                    {{ (kelases.from || 1) + idx }}
                  </td>
                  <td class="py-3.5 px-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-slate-100 text-slate-800 border border-slate-200">
                      <span>{{ kelas.prodi?.kode || 'PRODI' }}</span>
                    </span>
                  </td>
                  <td class="py-3.5 px-4">
                    <div class="font-bold text-slate-900 text-xs flex items-center gap-1.5">
                      <span>{{ kelas.nama_kelas }}</span>
                    </div>
                  </td>
                  <td class="py-3.5 px-4 text-center">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-violet-50 text-violet-700 border border-violet-200">
                      Semester {{ kelas.semester }}
                    </span>
                  </td>
                  <td class="py-3.5 px-4 text-center">
                    <span class="inline-flex items-center px-2 py-0.5 rounded font-mono text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                      {{ kelas.id_kelas_mhs || '-' }}
                    </span>
                  </td>
                  <td class="py-3.5 px-4">
                    <span
                      class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium border"
                      :class="[
                        Number(kelas.sistem_kuliah) === 1 ? 'bg-sky-50 text-sky-800 border-sky-200' :
                        Number(kelas.sistem_kuliah) === 2 ? 'bg-amber-50 text-amber-800 border-amber-200' :
                        'bg-purple-50 text-purple-800 border-purple-200'
                      ]"
                    >
                      <span>{{ Number(kelas.sistem_kuliah) === 2 ? '🌙' : (Number(kelas.sistem_kuliah) === 3 ? '💻' : '☀️') }}</span>
                      <span>{{ Number(kelas.sistem_kuliah) === 1 ? 'Reguler' : (Number(kelas.sistem_kuliah) === 2 ? 'Reguler Sore' : (Number(kelas.sistem_kuliah) === 3 ? 'Hybrid' : kelas.sistem_kuliah)) }}</span>
                    </span>
                  </td>
                  <td class="py-3.5 px-4 text-center">
                    <div class="inline-flex items-center gap-1.5 font-bold font-mono text-slate-800 text-xs bg-emerald-50 text-emerald-800 border border-emerald-200 px-2.5 py-1 rounded-lg">
                      <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                      </svg>
                      <span>{{ kelas.jumlah_mahasiswa }} Mhs</span>
                    </div>
                  </td>
                  <td class="py-3.5 px-4 text-center">
                    <Link
                      :href="route('schedules.index', { prodi: kelas.prodi?.kode, search: kelas.nama_kelas })"
                      class="inline-flex items-center gap-1 text-[11px] font-medium px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 transition-colors"
                      title="Lihat jadwal kelas ini di halaman Jadwal"
                    >
                      <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                      </svg>
                      <span>{{ kelas.jadwals_count || 0 }} Sesi</span>
                    </Link>
                  </td>
                  <td class="py-3.5 px-4 text-slate-500 text-xs">
                    {{ kelas.keterangan || '-' }}
                  </td>
                  <td v-if="canManageKelas" class="py-3.5 px-4 text-center">
                    <div class="inline-flex items-center gap-1">
                      <button
                        @click="openEditKelasModal(kelas)"
                        class="p-1 rounded-md text-slate-500 hover:text-indigo-700 hover:bg-indigo-50 transition-colors cursor-pointer"
                        title="Edit Data Rombel Kelas"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                      </button>
                      <button
                        @click="confirmDeleteKelas(kelas)"
                        class="p-1 rounded-md text-slate-500 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer"
                        title="Hapus Kelas"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination Bar for Kelases -->
          <div v-if="kelases && kelases.links && kelases.links.length > 3" class="p-3 bg-slate-50/70 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
            <div>
              Menampilkan {{ kelases.from || 0 }} - {{ kelases.to || 0 }} dari {{ kelases.total }} Rombel Kelas
            </div>
            <div class="flex items-center gap-1">
              <template v-for="(link, lIdx) in kelases.links" :key="lIdx">
                <Link
                  v-if="link.url"
                  :href="link.url"
                  :class="[
                    'px-2.5 py-1 rounded text-xs font-semibold transition-colors',
                    link.active
                      ? 'bg-[#0f1d40] text-white shadow-xs'
                      : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100'
                  ]"
                  v-html="link.label"
                />
                <span
                  v-else
                  class="px-2 py-1 text-slate-400 text-xs"
                  v-html="link.label"
                />
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 1: TAMBAH / EDIT DOSEN -->
    <!-- ======================================================== -->
    <div v-if="showDosenModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
      <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-violet-100 text-violet-700 flex items-center justify-center font-bold">
              👨‍🏫
            </div>
            <div>
              <h3 class="font-bold text-slate-900 text-sm">
                {{ isEditingDosen ? 'Ubah Data Dosen' : 'Tambah Dosen Baru' }}
              </h3>
              <p class="text-[11px] text-slate-400">Data dosen pengajar Politeknik Krakatau</p>
            </div>
          </div>
          <button @click="showDosenModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitDosenForm" class="mt-4 space-y-3.5 text-xs">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap &amp; Gelar *</label>
            <input
              v-model="dosenForm.nama"
              type="text"
              required
              placeholder="Contoh: Dr. Ir. H. Ahmad Fauzi, M.T."
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-violet-500 focus:bg-white"
            />
          </div>

          <div>
            <label class="block font-semibold text-slate-700 mb-1">
              NIP / Kode Identitas Dosen
              <span v-if="!isEditingDosen" class="text-slate-400 font-normal">(opsional, auto-generate jika kosong)</span>
            </label>
            <input
              v-model="dosenForm.nip"
              type="text"
              :required="isEditingDosen"
              placeholder="Contoh: 198005122005011002 atau DSN-0105"
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono text-slate-900 focus:outline-none focus:border-violet-500 focus:bg-white"
            />
          </div>

          <div v-if="!isEditingDosen">
            <label class="block font-semibold text-slate-700 mb-1">
              Alias Awal / Nama Singkat
              <span class="text-slate-400 font-normal">(opsional, misal nama di Excel jadwal)</span>
            </label>
            <input
              v-model="dosenForm.alias"
              type="text"
              placeholder="Contoh: Pak Fauzi, AFZ, dsb."
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-violet-500 focus:bg-white"
            />
          </div>

          <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
            <button
              type="button"
              @click="showDosenModal = false"
              class="px-4 py-2 rounded-lg font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors cursor-pointer"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="dosenFormProcessing"
              class="px-4 py-2 rounded-lg font-semibold bg-violet-700 hover:bg-violet-800 text-white shadow-sm transition-colors cursor-pointer flex items-center gap-1.5"
            >
              <span v-if="dosenFormProcessing" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
              <span>{{ isEditingDosen ? 'Simpan Perubahan' : 'Tambah Dosen' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 2: TAMBAH ALIAS DOSEN -->
    <!-- ======================================================== -->
    <div v-if="showAliasModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
      <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div>
            <h3 class="font-bold text-slate-900 text-sm">Tambah Alias Dosen</h3>
            <p class="text-[11px] text-violet-700 font-semibold mt-0.5">{{ selectedDosen?.nama }}</p>
          </div>
          <button @click="showAliasModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitAliasForm" class="mt-4 space-y-3.5 text-xs">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Nama Alias / Singkatan *</label>
            <input
              v-model="aliasForm.alias_name"
              type="text"
              required
              placeholder="Contoh: Pak Budi, Ir. Budi, BD, dsb."
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-violet-500 focus:bg-white"
            />
            <p class="text-[10px] text-slate-400 mt-1">Alias ini akan otomatis dicocokkan saat import jadwal dan pencarian.</p>
          </div>

          <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
            <button
              type="button"
              @click="showAliasModal = false"
              class="px-3.5 py-1.5 rounded-lg font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors cursor-pointer"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="aliasFormProcessing"
              class="px-3.5 py-1.5 rounded-lg font-semibold bg-violet-700 hover:bg-violet-800 text-white shadow-sm transition-colors cursor-pointer flex items-center gap-1.5"
            >
              <span v-if="aliasFormProcessing" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
              <span>Simpan Alias</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 3: TAMBAH / EDIT RUANGAN -->
    <!-- ======================================================== -->
    <div v-if="showRuanganModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
      <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
              🏛️
            </div>
            <div>
              <h3 class="font-bold text-slate-900 text-sm">
                {{ isEditingRuangan ? 'Ubah Data Ruangan' : 'Tambah Ruang Kuliah Baru' }}
              </h3>
              <p class="text-[11px] text-slate-400">Ruangan kelas atau laboratorium perkuliahan</p>
            </div>
          </div>
          <button @click="showRuanganModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitRuanganForm" class="mt-4 space-y-3.5 text-xs">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Nama Ruangan Kuliah / Lab *</label>
            <input
              v-model="ruanganForm.nama"
              type="text"
              required
              placeholder="Contoh: Lab Komputer 3, Ruang Teori 204"
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
            />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">Kode SIAKAD *</label>
              <input
                v-model="ruanganForm.kode_siakad"
                type="text"
                required
                placeholder="Contoh: LABKOM3, RK204"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono uppercase text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
              />
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Kapasitas Kursi *</label>
              <input
                v-model.number="ruanganForm.kapasitas"
                type="number"
                min="1"
                max="500"
                required
                placeholder="30"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
              />
            </div>
          </div>

          <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
            <button
              type="button"
              @click="showRuanganModal = false"
              class="px-4 py-2 rounded-lg font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors cursor-pointer"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="ruanganFormProcessing"
              class="px-4 py-2 rounded-lg font-semibold bg-blue-700 hover:bg-blue-800 text-white shadow-sm transition-colors cursor-pointer flex items-center gap-1.5"
            >
              <span v-if="ruanganFormProcessing" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
              <span>{{ isEditingRuangan ? 'Simpan Perubahan' : 'Tambah Ruangan' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 4: TAMBAH / EDIT SLOT WAKTU -->
    <!-- ======================================================== -->
    <div v-if="showSlotModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
      <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold">
              ⏰
            </div>
            <div>
              <h3 class="font-bold text-slate-900 text-sm">
                {{ isEditingSlot ? 'Ubah Sesi Kuliah' : 'Tambah Sesi Kuliah Baru' }}
              </h3>
              <p class="text-[11px] text-slate-400">Jadwal slot waktu perkuliahan resmi</p>
            </div>
          </div>
          <button @click="showSlotModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitSlotForm" class="mt-4 space-y-3.5 text-xs">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Nama Sesi *</label>
            <input
              v-model="slotForm.nama"
              type="text"
              required
              placeholder="Contoh: Sesi 1, Sesi Malam 1"
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-500 focus:bg-white"
            />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">Jam Mulai (HH:mm) *</label>
              <input
                v-model="slotForm.jam_mulai"
                type="text"
                list="master-siakad-slots"
                required
                placeholder="08:00"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono text-slate-900 focus:outline-none focus:border-amber-500 focus:bg-white"
              />
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Jam Selesai (HH:mm) *</label>
              <input
                v-model="slotForm.jam_selesai"
                type="text"
                list="master-siakad-slots"
                required
                placeholder="09:30"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono text-slate-900 focus:outline-none focus:border-amber-500 focus:bg-white"
              />
            </div>
          </div>

          <datalist id="master-siakad-slots">
            <option v-for="t in siakadSlots" :key="t" :value="t">{{ t }} (Slot Waktu Template)</option>
          </datalist>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">Urutan Tampilan *</label>
              <input
                v-model.number="slotForm.urutan"
                type="number"
                min="1"
                required
                placeholder="1"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-500 focus:bg-white"
              />
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Status Sesi</label>
              <label class="inline-flex items-center gap-2 mt-2 cursor-pointer">
                <input
                  v-model="slotForm.is_active"
                  type="checkbox"
                  class="rounded text-amber-600 focus:ring-amber-500"
                />
                <span class="font-medium text-slate-700">Aktifkan Sesi Ini</span>
              </label>
            </div>
          </div>

          <div>
            <label class="block font-semibold text-slate-700 mb-1">Keterangan / Catatan (opsional)</label>
            <input
              v-model="slotForm.keterangan"
              type="text"
              placeholder="Contoh: Pagi (Kuliah 1)"
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-500 focus:bg-white"
            />
          </div>

          <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
            <button
              type="button"
              @click="showSlotModal = false"
              class="px-4 py-2 rounded-lg font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors cursor-pointer"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="slotFormProcessing"
              class="px-4 py-2 rounded-lg font-semibold bg-amber-600 hover:bg-amber-700 text-white shadow-sm transition-colors cursor-pointer flex items-center gap-1.5"
            >
              <span v-if="slotFormProcessing" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
              <span>{{ isEditingSlot ? 'Simpan Perubahan' : 'Tambah Sesi' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 5: KONFIRMASI HAPUS (SAFE DELETE GUARD) -->
    <!-- ======================================================== -->
    <div v-if="showDeleteModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
      <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-200">
        <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-3">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </div>

        <h3 class="font-bold text-slate-900 text-center text-sm mb-1">
          {{ deleteModalTitle }}
        </h3>
        <p class="text-xs text-slate-500 text-center mb-4">
          {{ deleteModalMessage }}
        </p>

        <!-- Warning if item has active schedules or relations -->
        <div v-if="deleteItemHasSchedules" class="p-3 bg-amber-50 border border-amber-200 rounded-lg text-amber-900 text-[11px] mb-4">
          ⚠️ <strong>Peringatan Integritas:</strong> {{ deleteWarningDetail || `Item ini masih terhubung dengan ${deleteItemScheduleCount} jadwal perkuliahan aktif. Penghapusan akan otomatis diblokir sistem demi keamanan data.` }}
        </div>

        <div class="flex items-center justify-center gap-2">
          <button
            @click="showDeleteModal = false"
            class="px-4 py-2 rounded-lg font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs transition-colors cursor-pointer"
          >
            Batal
          </button>
          <button
            @click="executeDelete"
            :disabled="deleteItemHasSchedules || deleteProcessing"
            :class="[
              'px-4 py-2 rounded-lg font-semibold text-white text-xs shadow-sm transition-colors cursor-pointer flex items-center gap-1.5',
              deleteItemHasSchedules
                ? 'bg-slate-300 cursor-not-allowed opacity-60'
                : 'bg-rose-600 hover:bg-rose-700'
            ]"
          >
            <span v-if="deleteProcessing" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
            <span>Ya, Hapus Sekarang</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 6: TAMBAH / EDIT PROGRAM STUDI -->
    <!-- ======================================================== -->
    <div v-if="showProdiModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
      <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
              🎓
            </div>
            <div>
              <h3 class="font-bold text-slate-900 text-sm">
                {{ isEditingProdi ? 'Ubah Data Program Studi' : 'Tambah Program Studi Baru' }}
              </h3>
              <p class="text-[11px] text-slate-400">Data Master Program Studi Politeknik Krakatau</p>
            </div>
          </div>
          <button @click="showProdiModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitProdiForm" class="mt-4 space-y-3.5 text-xs">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Kode Prodi (Singkatan Unik) *</label>
            <input
              v-model="prodiForm.kode"
              type="text"
              required
              maxlength="20"
              placeholder="Contoh: BD, RPL, TREM, TRK, AK"
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono uppercase text-slate-900 focus:outline-none focus:border-emerald-500 focus:bg-white"
            />
            <p class="text-[10px] text-slate-400 mt-1">Kode digunakan sebagai identifier unik pada kurikulum, jadwal, dan akun admin.</p>
          </div>

          <div>
            <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap Program Studi *</label>
            <input
              v-model="prodiForm.nama"
              type="text"
              required
              placeholder="Contoh: D4 Bisnis Digital"
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-500 focus:bg-white"
            />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">Jenjang Pendidikan *</label>
              <select
                v-model="prodiForm.jenjang"
                required
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-500 focus:bg-white"
              >
                <option value="D4">D4 (Sarjana Terapan)</option>
                <option value="D3">D3 (Diploma Tiga)</option>
                <option value="S1">S1 (Sarjana)</option>
                <option value="S2">S2 (Magister Terapan)</option>
              </select>
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Template Excel (Opsional)</label>
              <input
                v-model="prodiForm.template_filename"
                type="text"
                placeholder="Template_BD.xlsx"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono text-slate-900 focus:outline-none focus:border-emerald-500 focus:bg-white"
              />
            </div>
          </div>

          <div class="p-3 bg-emerald-50 rounded-lg border border-emerald-100 text-[11px] text-emerald-800 leading-relaxed">
            💡 <strong>Otomatis Terintegrasi:</strong> Program studi baru yang dibuat akan langsung tersedia pada filter jadwal prodi, kurikulum prodi, dan pembagian kelas.
          </div>

          <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
            <button
              type="button"
              @click="showProdiModal = false"
              class="px-3.5 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold cursor-pointer"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="prodiFormProcessing"
              class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold flex items-center gap-1.5 shadow-sm cursor-pointer disabled:opacity-50"
            >
              <span v-if="prodiFormProcessing" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
              <span>{{ isEditingProdi ? 'Simpan Perubahan' : 'Tambah Prodi' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 7: TAMBAH / EDIT KELAS KULIAH (ROMBEL) -->
    <!-- ======================================================== -->
    <div v-if="showKelasModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
      <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
              👥
            </div>
            <div>
              <h3 class="text-sm font-bold text-slate-800">
                {{ isEditingKelas ? 'Ubah Rombel Kelas Kuliah' : 'Tambah Rombel Kelas Baru' }}
              </h3>
              <p class="text-[11px] text-slate-400">Atur rombongan belajar dan kapasitas mahasiswa</p>
            </div>
          </div>
          <button @click="showKelasModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitKelasForm" class="mt-4 space-y-3.5 text-xs">
          <!-- Program Studi -->
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Program Studi *</label>
            <select
              v-model="kelasForm.prodi_id"
              :disabled="!isSuperAdmin"
              required
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-indigo-500 focus:bg-white disabled:opacity-75 disabled:bg-slate-100"
            >
              <option value="" disabled>-- Pilih Program Studi --</option>
              <option v-for="p in allProdis" :key="p.id" :value="p.id">
                {{ p.kode }} - {{ p.nama }} ({{ p.jenjang }})
              </option>
            </select>
            <p v-if="kelasFormErrors.prodi_id" class="text-[10px] text-rose-500 mt-1">{{ kelasFormErrors.prodi_id }}</p>
          </div>

          <!-- Nama Kelas & Semester -->
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">Nama Kelas * <span class="text-[10px] font-normal text-slate-400">(maks. 5 karakter, cth: R1-1A)</span></label>
              <input
                v-model="kelasForm.nama_kelas"
                type="text"
                required
                maxlength="5"
                placeholder="Contoh: R1-1A"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-900 focus:outline-none focus:border-indigo-500 focus:bg-white"
              />
              <p v-if="kelasFormErrors.nama_kelas" class="text-[10px] text-rose-500 mt-1">{{ kelasFormErrors.nama_kelas }}</p>
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Semester *</label>
              <select
                v-model.number="kelasForm.semester"
                required
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-indigo-500 focus:bg-white"
              >
                <option v-for="s in [1, 2, 3, 4, 5, 6, 7, 8]" :key="s" :value="s">
                  Semester {{ s }}
                </option>
              </select>
              <p v-if="kelasFormErrors.semester" class="text-[10px] text-rose-500 mt-1">{{ kelasFormErrors.semester }}</p>
            </div>
          </div>

          <!-- ID Kelas Mahasiswa & Sistem Kuliah -->
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">ID Kelas Mahasiswa (SIAKAD)</label>
              <input
                v-model="kelasForm.id_kelas_mhs"
                type="text"
                placeholder="Contoh: AP, BP, AS, BS"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono text-slate-900 focus:outline-none focus:border-indigo-500 focus:bg-white"
              />
              <p class="text-[10px] text-slate-400 mt-0.5">Sesuai kolom ID Kelas Mhs template SIAKAD.</p>
              <p v-if="kelasFormErrors.id_kelas_mhs" class="text-[10px] text-rose-500 mt-1">{{ kelasFormErrors.id_kelas_mhs }}</p>
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Sistem Kuliah *</label>
              <select
                v-model.number="kelasForm.sistem_kuliah"
                required
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-indigo-500 focus:bg-white"
              >
                <option :value="1">1 - Reguler (Pagi)</option>
                <option :value="2">2 - Reguler Sore</option>
                <option :value="3">3 - Hybrid</option>
              </select>
              <p v-if="kelasFormErrors.sistem_kuliah" class="text-[10px] text-rose-500 mt-1">{{ kelasFormErrors.sistem_kuliah }}</p>
            </div>
          </div>

          <!-- Jumlah Mahasiswa (Kapasitas Resmi) -->
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Jumlah Mahasiswa Aktif (Kapasitas Isian) *</label>
            <div class="relative">
              <input
                v-model.number="kelasForm.jumlah_mahasiswa"
                type="number"
                min="1"
                max="500"
                required
                class="w-full pl-3 pr-20 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-bold font-mono text-slate-900 focus:outline-none focus:border-indigo-500 focus:bg-white"
              />
              <span class="absolute inset-y-0 right-3 flex items-center text-xs font-semibold text-slate-400 pointer-events-none">
                Mahasiswa
              </span>
            </div>
            <p class="text-[10px] text-slate-500 mt-1">
              Angka ini diekspor sebagai kapasitas di SIAKAD dan menjadi acuan validasi ketersediaan kursi ruangan.
            </p>
            <p v-if="kelasFormErrors.jumlah_mahasiswa" class="text-[10px] text-rose-500 mt-1">{{ kelasFormErrors.jumlah_mahasiswa }}</p>
          </div>

          <!-- Keterangan -->
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Keterangan / Catatan (Opsional)</label>
            <input
              v-model="kelasForm.keterangan"
              type="text"
              placeholder="Contoh: Rombel gabungan praktikum lab"
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-indigo-500 focus:bg-white"
            />
          </div>

          <!-- Live Sync Notice -->
          <div class="p-3 bg-indigo-50 rounded-lg border border-indigo-100 text-[11px] text-indigo-900 leading-relaxed flex items-start gap-2">
            <span class="text-indigo-600 text-sm mt-0.5">⚡</span>
            <div>
              <strong>Sinkronisasi Instan:</strong> Menyimpan rombel ini akan secara otomatis memperbarui kapasitas seluruh jadwal sesi kelas <strong>{{ kelasForm.nama_kelas || 'terkait' }}</strong> tanpa perlu diedit satu per satu.
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
            <button
              type="button"
              @click="showKelasModal = false"
              class="px-3.5 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold cursor-pointer"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="kelasFormProcessing"
              class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold flex items-center gap-1.5 shadow-sm cursor-pointer disabled:opacity-50"
            >
              <span v-if="kelasFormProcessing" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
              <span>{{ isEditingKelas ? 'Simpan Perubahan & Sinkronkan' : 'Tambah Rombel Kelas' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  activeTab: {
    type: String,
    default: 'dosen',
  },
  filters: {
    type: Object,
    default: () => ({ search: '', dosen_filter: 'all', prodi_filter: 'all', semester_filter: 'all' }),
  },
  dosens: {
    type: Object,
    default: () => ({ data: [], links: [] }),
  },
  ruangans: {
    type: Object,
    default: () => ({ data: [], links: [] }),
  },
  timeSlots: {
    type: Array,
    default: () => [],
  },
  prodis: {
    type: Array,
    default: () => [],
  },
  allProdis: {
    type: Array,
    default: () => [],
  },
  kelases: {
    type: Object,
    default: () => ({ data: [], links: [] }),
  },
  stats: {
    type: Object,
    default: () => ({
      total_dosen: 0,
      dosen_with_jadwal: 0,
      total_ruangan: 0,
      total_kapasitas: 0,
      total_slot: 0,
      active_slot: 0,
      total_prodi: 0,
      total_kelas: 0,
    }),
  },
});

const page = usePage();
const isSuperAdmin = computed(() => {
  return page.props.auth?.user?.is_superadmin ?? false;
});

const userProdiId = computed(() => page.props.auth?.user?.prodi_id ?? null);
const canManageKelas = computed(() => {
  return isSuperAdmin.value || !!userProdiId.value;
});

// Search and filter state
const searchQuery = ref(props.filters.search || '');
const dosenStatusFilter = ref(props.filters.dosen_filter || 'all');
const prodiFilter = ref(props.filters.prodi_filter || 'all');
const semesterFilter = ref(props.filters.semester_filter || 'all');
const showSiakadSlotGrid = ref(false);
const siakadSlots = computed(() => {
  return page.props?.siakad_slot_waktu || [];
});

const switchTab = (tab) => {
  router.get(route('master.index'), {
    tab: tab,
    search: '',
  }, {
    preserveState: false,
  });
};

const performSearch = () => {
  router.get(route('master.index'), {
    tab: props.activeTab,
    search: searchQuery.value,
    dosen_filter: dosenStatusFilter.value,
    prodi_filter: prodiFilter.value,
    semester_filter: semesterFilter.value,
  }, {
    preserveState: true,
    replace: true,
  });
};

// ==========================================
// MODAL STATE & HANDLERS: DOSEN
// ==========================================
const showDosenModal = ref(false);
const isEditingDosen = ref(false);
const editingDosenId = ref(null);
const dosenFormProcessing = ref(false);
const dosenForm = ref({
  nama: '',
  nip: '',
  alias: '',
});

const openAddDosenModal = () => {
  isEditingDosen.value = false;
  editingDosenId.value = null;
  dosenForm.value = { nama: '', nip: '', alias: '' };
  showDosenModal.value = true;
};

const openEditDosenModal = (dosen) => {
  isEditingDosen.value = true;
  editingDosenId.value = dosen.id;
  dosenForm.value = {
    nama: dosen.nama,
    nip: dosen.nip,
    alias: '',
  };
  showDosenModal.value = true;
};

const submitDosenForm = () => {
  dosenFormProcessing.value = true;
  if (isEditingDosen.value) {
    router.put(route('master.dosen.update', editingDosenId.value), {
      nama: dosenForm.value.nama,
      nip: dosenForm.value.nip,
    }, {
      onSuccess: () => {
        showDosenModal.value = false;
        dosenFormProcessing.value = false;
      },
      onError: () => {
        dosenFormProcessing.value = false;
      },
    });
  } else {
    router.post(route('master.dosen.store'), dosenForm.value, {
      onSuccess: () => {
        showDosenModal.value = false;
        dosenFormProcessing.value = false;
      },
      onError: () => {
        dosenFormProcessing.value = false;
      },
    });
  }
};

// Alias Modal State
const showAliasModal = ref(false);
const selectedDosen = ref(null);
const aliasFormProcessing = ref(false);
const aliasForm = ref({ alias_name: '' });

const openAddAliasModal = (dosen) => {
  selectedDosen.value = dosen;
  aliasForm.value = { alias_name: '' };
  showAliasModal.value = true;
};

const submitAliasForm = () => {
  if (!selectedDosen.value) return;
  aliasFormProcessing.value = true;
  router.post(route('master.dosen.alias.store', selectedDosen.value.id), aliasForm.value, {
    onSuccess: () => {
      showAliasModal.value = false;
      aliasFormProcessing.value = false;
    },
    onError: () => {
      aliasFormProcessing.value = false;
    },
  });
};

const deleteAlias = (alias) => {
  if (!confirm(`Hapus alias '${alias.alias_name}'?`)) return;
  router.delete(route('master.dosen.alias.destroy', alias.id), {
    preserveScroll: true,
  });
};

// ==========================================
// MODAL STATE & HANDLERS: RUANGAN
// ==========================================
const showRuanganModal = ref(false);
const isEditingRuangan = ref(false);
const editingRuanganId = ref(null);
const ruanganFormProcessing = ref(false);
const ruanganForm = ref({
  nama: '',
  kode_siakad: '',
  kapasitas: 30,
});

const openAddRuanganModal = () => {
  isEditingRuangan.value = false;
  editingRuanganId.value = null;
  ruanganForm.value = { nama: '', kode_siakad: '', kapasitas: 30 };
  showRuanganModal.value = true;
};

const openEditRuanganModal = (ruangan) => {
  isEditingRuangan.value = true;
  editingRuanganId.value = ruangan.id;
  ruanganForm.value = {
    nama: ruangan.nama,
    kode_siakad: ruangan.kode_siakad,
    kapasitas: ruangan.kapasitas,
  };
  showRuanganModal.value = true;
};

const submitRuanganForm = () => {
  ruanganFormProcessing.value = true;
  if (isEditingRuangan.value) {
    router.put(route('master.ruangan.update', editingRuanganId.value), ruanganForm.value, {
      onSuccess: () => {
        showRuanganModal.value = false;
        ruanganFormProcessing.value = false;
      },
      onError: () => {
        ruanganFormProcessing.value = false;
      },
    });
  } else {
    router.post(route('master.ruangan.store'), ruanganForm.value, {
      onSuccess: () => {
        showRuanganModal.value = false;
        ruanganFormProcessing.value = false;
      },
      onError: () => {
        ruanganFormProcessing.value = false;
      },
    });
  }
};

// ==========================================
// MODAL STATE & HANDLERS: TIME SLOT
// ==========================================
const showSlotModal = ref(false);
const isEditingSlot = ref(false);
const editingSlotId = ref(null);
const slotFormProcessing = ref(false);
const slotForm = ref({
  nama: '',
  jam_mulai: '',
  jam_selesai: '',
  urutan: 1,
  keterangan: '',
  is_active: true,
});

const openAddSlotModal = () => {
  isEditingSlot.value = false;
  editingSlotId.value = null;
  const nextOrder = (props.timeSlots && props.timeSlots.length > 0)
    ? Math.max(...props.timeSlots.map(s => s.urutan)) + 1
    : 1;

  slotForm.value = {
    nama: `Sesi ${nextOrder}`,
    jam_mulai: '08:00',
    jam_selesai: '09:40',
    urutan: nextOrder,
    keterangan: '',
    is_active: true,
  };
  showSlotModal.value = true;
};

const openEditSlotModal = (slot) => {
  isEditingSlot.value = true;
  editingSlotId.value = slot.id;
  slotForm.value = {
    nama: slot.nama,
    jam_mulai: slot.jam_mulai,
    jam_selesai: slot.jam_selesai,
    urutan: slot.urutan,
    keterangan: slot.keterangan || '',
    is_active: !!slot.is_active,
  };
  showSlotModal.value = true;
};

const submitSlotForm = () => {
  slotFormProcessing.value = true;
  if (isEditingSlot.value) {
    router.put(route('master.slot.update', editingSlotId.value), slotForm.value, {
      onSuccess: () => {
        showSlotModal.value = false;
        slotFormProcessing.value = false;
      },
      onError: () => {
        slotFormProcessing.value = false;
      },
    });
  } else {
    router.post(route('master.slot.store'), slotForm.value, {
      onSuccess: () => {
        showSlotModal.value = false;
        slotFormProcessing.value = false;
      },
      onError: () => {
        slotFormProcessing.value = false;
      },
    });
  }
};

const toggleSlotStatus = (slot) => {
  router.patch(route('master.slot.toggle', slot.id), {}, {
    preserveScroll: true,
  });
};

// ==========================================
// MODAL STATE & HANDLERS: PROGRAM STUDI (PRODI)
// ==========================================
const showProdiModal = ref(false);
const isEditingProdi = ref(false);
const editingProdiId = ref(null);
const prodiFormProcessing = ref(false);
const prodiForm = ref({
  kode: '',
  nama: '',
  jenjang: 'D4',
  template_filename: '',
});

const openAddProdiModal = () => {
  isEditingProdi.value = false;
  editingProdiId.value = null;
  prodiForm.value = {
    kode: '',
    nama: '',
    jenjang: 'D4',
    template_filename: '',
  };
  showProdiModal.value = true;
};

const openEditProdiModal = (prodi) => {
  isEditingProdi.value = true;
  editingProdiId.value = prodi.id;
  prodiForm.value = {
    kode: prodi.kode || '',
    nama: prodi.nama || '',
    jenjang: prodi.jenjang || 'D4',
    template_filename: prodi.template_filename || '',
  };
  showProdiModal.value = true;
};

const submitProdiForm = () => {
  prodiFormProcessing.value = true;

  if (isEditingProdi.value && editingProdiId.value) {
    router.put(route('master.prodi.update', editingProdiId.value), prodiForm.value, {
      onSuccess: () => {
        showProdiModal.value = false;
        prodiFormProcessing.value = false;
      },
      onError: () => {
        prodiFormProcessing.value = false;
      },
    });
  } else {
    router.post(route('master.prodi.store'), prodiForm.value, {
      onSuccess: () => {
        showProdiModal.value = false;
        prodiFormProcessing.value = false;
      },
      onError: () => {
        prodiFormProcessing.value = false;
      },
    });
  }
};

// ==========================================
// GENERIC SAFE DELETE CONFIRMATION MODAL
// ==========================================
const showDeleteModal = ref(false);
const deleteModalTitle = ref('');
const deleteModalMessage = ref('');
const deleteWarningDetail = ref('');
const deleteItemHasSchedules = ref(false);
const deleteItemScheduleCount = ref(0);
const deleteProcessing = ref(false);
const deleteAction = ref(null);

const confirmDeleteDosen = (dosen) => {
  deleteWarningDetail.value = '';
  deleteModalTitle.value = `Hapus Dosen '${dosen.nama}'?`;
  deleteModalMessage.value = `Tindakan ini akan menghapus data master dosen '${dosen.nama}' beserta seluruh aliasnya.`;
  deleteItemScheduleCount.value = dosen.jadwals_count || 0;
  deleteItemHasSchedules.value = (dosen.jadwals_count || 0) > 0;
  deleteAction.value = () => {
    router.delete(route('master.dosen.destroy', dosen.id), {
      onSuccess: () => {
        showDeleteModal.value = false;
        deleteProcessing.value = false;
      },
      onError: () => {
        deleteProcessing.value = false;
      },
    });
  };
  showDeleteModal.value = true;
};

const confirmDeleteRuangan = (ruangan) => {
  deleteWarningDetail.value = '';
  deleteModalTitle.value = `Hapus Ruangan '${ruangan.nama}'?`;
  deleteModalMessage.value = `Tindakan ini akan menghapus data ruang kuliah '${ruangan.nama}' (${ruangan.kode_siakad}).`;
  deleteItemScheduleCount.value = ruangan.jadwals_count || 0;
  deleteItemHasSchedules.value = (ruangan.jadwals_count || 0) > 0;
  deleteAction.value = () => {
    router.delete(route('master.ruangan.destroy', ruangan.id), {
      onSuccess: () => {
        showDeleteModal.value = false;
        deleteProcessing.value = false;
      },
      onError: () => {
        deleteProcessing.value = false;
      },
    });
  };
  showDeleteModal.value = true;
};

const confirmDeleteSlot = (slot) => {
  deleteWarningDetail.value = '';
  deleteModalTitle.value = `Hapus Sesi '${slot.nama}'?`;
  deleteModalMessage.value = `Tindakan ini akan menghapus slot waktu perkuliahan ${slot.nama} (${slot.jam_mulai} - ${slot.jam_selesai}).`;
  deleteItemScheduleCount.value = 0;
  deleteItemHasSchedules.value = false;
  deleteAction.value = () => {
    router.delete(route('master.slot.destroy', slot.id), {
      onSuccess: () => {
        showDeleteModal.value = false;
        deleteProcessing.value = false;
      },
      onError: () => {
        deleteProcessing.value = false;
      },
    });
  };
  showDeleteModal.value = true;
};

const confirmDeleteProdi = (prodi) => {
  deleteModalTitle.value = `Hapus Program Studi '${prodi.nama}'?`;
  deleteModalMessage.value = `Tindakan ini akan menghapus Program Studi '${prodi.nama}' (${prodi.kode}) dari sistem.`;
  
  const hasJadwal = (prodi.jadwals_count || 0) > 0;
  const hasMatkul = (prodi.mata_kuliahs_count || 0) > 0;
  deleteItemHasSchedules.value = hasJadwal || hasMatkul;
  deleteItemScheduleCount.value = (prodi.jadwals_count || 0) + (prodi.mata_kuliahs_count || 0);

  if (hasJadwal && hasMatkul) {
    deleteWarningDetail.value = `Prodi ini masih memiliki ${prodi.jadwals_count} jadwal kuliah aktif dan ${prodi.mata_kuliahs_count} mata kuliah kurikulum. Hapus atau pindahkan jadwal & kurikulum terlebih dahulu.`;
  } else if (hasJadwal) {
    deleteWarningDetail.value = `Prodi ini masih memiliki ${prodi.jadwals_count} jadwal kuliah aktif. Hapus atau pindahkan jadwal terlebih dahulu.`;
  } else if (hasMatkul) {
    deleteWarningDetail.value = `Prodi ini masih memiliki ${prodi.mata_kuliahs_count} mata kuliah kurikulum. Hapus atau pindahkan kurikulum terlebih dahulu.`;
  } else {
    deleteWarningDetail.value = '';
  }

  deleteAction.value = () => {
    router.delete(route('master.prodi.destroy', prodi.id), {
      onSuccess: () => {
        showDeleteModal.value = false;
        deleteProcessing.value = false;
      },
      onError: () => {
        deleteProcessing.value = false;
      },
    });
  };
  showDeleteModal.value = true;
};

// ==========================================
// MODAL STATE & HANDLERS: KELAS KULIAH (ROMBEL)
// ==========================================
const showKelasModal = ref(false);
const isEditingKelas = ref(false);
const editingKelasId = ref(null);
const kelasFormProcessing = ref(false);
const kelasFormErrors = ref({});

const kelasForm = ref({
  prodi_id: '',
  nama_kelas: '',
  semester: 1,
  id_kelas_mhs: 'AP',
  sistem_kuliah: 1,
  jumlah_mahasiswa: 30,
  keterangan: '',
});

const openAddKelasModal = () => {
  isEditingKelas.value = false;
  editingKelasId.value = null;
  kelasFormErrors.value = {};
  kelasForm.value = {
    prodi_id: isSuperAdmin.value ? (props.allProdis[0]?.id || '') : (userProdiId.value || props.allProdis[0]?.id || ''),
    nama_kelas: '',
    semester: 1,
    id_kelas_mhs: 'AP',
    sistem_kuliah: 1,
    jumlah_mahasiswa: 30,
    keterangan: '',
  };
  showKelasModal.value = true;
};

const openEditKelasModal = (kelas) => {
  isEditingKelas.value = true;
  editingKelasId.value = kelas.id;
  kelasFormErrors.value = {};
  kelasForm.value = {
    prodi_id: kelas.prodi_id,
    nama_kelas: kelas.nama_kelas,
    semester: kelas.semester,
    id_kelas_mhs: kelas.id_kelas_mhs || 'AP',
    sistem_kuliah: Number(kelas.sistem_kuliah) || 1,
    jumlah_mahasiswa: kelas.jumlah_mahasiswa || 30,
    keterangan: kelas.keterangan || '',
  };
  showKelasModal.value = true;
};

const submitKelasForm = () => {
  kelasFormProcessing.value = true;
  kelasFormErrors.value = {};

  if (isEditingKelas.value) {
    router.put(route('master.kelas.update', editingKelasId.value), kelasForm.value, {
      preserveScroll: true,
      onSuccess: () => {
        showKelasModal.value = false;
        kelasFormProcessing.value = false;
      },
      onError: (errs) => {
        kelasFormErrors.value = errs;
        kelasFormProcessing.value = false;
      },
      onFinish: () => {
        kelasFormProcessing.value = false;
      },
    });
  } else {
    router.post(route('master.kelas.store'), kelasForm.value, {
      preserveScroll: true,
      onSuccess: () => {
        showKelasModal.value = false;
        kelasFormProcessing.value = false;
      },
      onError: (errs) => {
        kelasFormErrors.value = errs;
        kelasFormProcessing.value = false;
      },
      onFinish: () => {
        kelasFormProcessing.value = false;
      },
    });
  }
};

const confirmDeleteKelas = (kelas) => {
  deleteModalTitle.value = `Hapus Kelas '${kelas.nama_kelas}'?`;
  deleteModalMessage.value = `Tindakan ini akan menghapus data rombel kelas '${kelas.nama_kelas}' (${kelas.prodi?.kode || 'Prodi'}).`;

  const hasJadwal = (kelas.jadwals_count || 0) > 0;
  deleteItemHasSchedules.value = hasJadwal;
  deleteItemScheduleCount.value = kelas.jadwals_count || 0;

  if (hasJadwal) {
    deleteWarningDetail.value = `Kelas ini masih digunakan pada ${kelas.jadwals_count} sesi jadwal perkuliahan aktif. Hapus atau pindahkan jadwal tersebut terlebih dahulu sebelum menghapus kelas ini.`;
  } else {
    deleteWarningDetail.value = '';
  }

  deleteAction.value = () => {
    router.delete(route('master.kelas.destroy', kelas.id), {
      onSuccess: () => {
        showDeleteModal.value = false;
        deleteProcessing.value = false;
      },
      onError: () => {
        deleteProcessing.value = false;
      },
    });
  };
  showDeleteModal.value = true;
};

const executeDelete = () => {
  if (deleteAction.value) {
    deleteProcessing.value = true;
    deleteAction.value();
  }
};
</script>
