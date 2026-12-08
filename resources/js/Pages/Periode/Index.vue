<template>
  <AppLayout>
    <div class="space-y-6 max-w-[1400px] mx-auto">
      <!-- Top Header & Action Banner -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md p-5 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs border-l-4 border-l-[#061844] dark:border-l-amber-400">
        <div>
          <div class="flex items-center gap-2.5 flex-wrap">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-[#061844] text-amber-300 font-bold">
              📅
            </span>
            <h1 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">Periode Akademik</h1>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700 flex items-center gap-1.5">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
              {{ stats.active_periode_name }}
            </span>
          </div>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
            Pengaturan master tahun ajaran, aktivasi semester perkuliahan, dan penguncian arsip jadwal
          </p>
        </div>

        <div class="flex items-center gap-2">
          <button
            v-if="isSuperAdmin"
            @click="openAddModal"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#061844] hover:bg-[#0a2563] text-white shadow-xs transition-colors cursor-pointer"
          >
            <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Periode Baru</span>
          </button>
        </div>
      </div>

      <!-- Read-Only Notice for Non-SuperAdmin -->
      <div v-if="!isSuperAdmin" class="p-3.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 text-amber-900 dark:text-amber-200 text-xs flex items-center justify-between shadow-xs">
        <div class="flex items-center gap-2.5">
          <svg class="w-4 h-4 text-amber-700 dark:text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
          <div>
            <span class="font-bold">Mode Tinjau (Read-Only):</span>
            <span class="ml-1 text-amber-800 dark:text-amber-300">
              Konfigurasi Periode Akademik &amp; Penguncian Jadwal dikelola secara terpusat oleh BAAK (Super Admin).
            </span>
          </div>
        </div>
        <span class="text-[10px] font-bold uppercase tracking-wider bg-amber-200/80 dark:bg-amber-900/50 text-amber-800 dark:text-amber-300 px-2.5 py-0.5 rounded-full shrink-0">
          Hanya Lihat
        </span>
      </div>

      <!-- KPI Overview Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Periode Aktif Card -->
        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center justify-between">
          <div>
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Periode Aktif Utama</div>
            <div class="text-lg font-black text-[#061844] dark:text-white mt-1 truncate max-w-[180px]" :title="stats.active_periode_name">
              {{ stats.active_periode_name }}
            </div>
            <div class="text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold mt-0.5 flex items-center gap-1">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
              Digunakan pada jadwal &amp; SK
            </div>
          </div>
          <div class="w-11 h-11 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center border border-emerald-100 dark:border-emerald-800">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>

        <!-- Total Periode Card -->
        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center justify-between">
          <div>
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Periode</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ stats.total_periode }}</div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400 font-medium mt-0.5">
              Riwayat semester tercatat
            </div>
          </div>
          <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 flex items-center justify-center border border-blue-100 dark:border-blue-800">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
              <line x1="16" y1="2" x2="16" y2="6" />
              <line x1="8" y1="2" x2="8" y2="6" />
              <line x1="3" y1="10" x2="21" y2="10" />
            </svg>
          </div>
        </div>

        <!-- Periode Terkunci (Arsip) -->
        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center justify-between">
          <div>
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Arsip Terkunci</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ stats.total_locked }}</div>
            <div class="text-[11px] text-amber-600 dark:text-amber-400 font-semibold mt-0.5">
              Jadwal terproteksi (read-only)
            </div>
          </div>
          <div class="w-11 h-11 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center border border-amber-100 dark:border-amber-800">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
              <path d="M7 11V7a5 5 0 0110 0v4" />
            </svg>
          </div>
        </div>

        <!-- Periode Terbuka -->
        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center justify-between">
          <div>
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Periode Terbuka</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ stats.total_unlocked }}</div>
            <div class="text-[11px] text-blue-600 dark:text-blue-400 font-semibold mt-0.5">
              Dapat diedit &amp; dijadwalkan
            </div>
          </div>
          <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center border border-blue-100 dark:border-blue-800">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
              <path d="M7 11V7a5 5 0 019.9-1" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Info Banner -->
      <div class="p-4 bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800/60 rounded-xl text-xs text-blue-900 dark:text-blue-200 flex items-start gap-2.5 shadow-xs">
        <svg class="w-4 h-4 text-blue-700 dark:text-blue-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="leading-relaxed">
          <strong class="font-bold text-blue-950 dark:text-white">Pedoman Periode Akademik:</strong>
          Periode yang bertanda <span class="px-1.5 py-0.5 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">🟢 Aktif</span> secara otomatis menjadi rujukan pada pembuatan jadwal perkuliahan, rincian SK Mengajar Dosen Politeknik Krakatau, dan ekspor SIAKAD. Gunakan fitur <span class="px-1.5 py-0.5 rounded-xl bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 font-bold">🔒 Kunci</span> untuk mengarsipkan semester yang telah selesai agar datanya aman dari perubahan tak disengaja.
        </div>
      </div>

      <!-- Search & Filter Bar -->
      <div class="bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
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
              placeholder="Cari tahun ajaran, semester, atau nama periode..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none transition-all"
            />
          </div>
          <button
            @click="performSearch"
            class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 transition-colors cursor-pointer"
          >
            Cari
          </button>
        </div>

        <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
          <span class="text-slate-400 font-medium">Total:</span>
          <span class="font-bold text-slate-800 dark:text-white">{{ periodes.length }} Periode</span>
        </div>
      </div>

      <!-- Main Periode Table -->
      <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300">
            <thead class="exec-thead text-[11px] uppercase tracking-wider font-bold">
              <tr>
                <th class="py-3 px-4 w-12 text-center">No</th>
                <th class="py-3 px-4 w-36">Tahun Ajaran</th>
                <th class="py-3 px-4 w-28">Semester</th>
                <th class="py-3 px-4">Nama Periode</th>
                <th class="py-3 px-4 w-52">Rentang Tanggal</th>
                <th class="py-3 px-4 text-center w-28">Status</th>
                <th class="py-3 px-4 text-center w-28">Arsip</th>
                <th class="py-3 px-4">Keterangan</th>
                <th v-if="isSuperAdmin" class="py-3 px-4 text-center w-52">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              <tr v-if="!periodes || periodes.length === 0">
                <td :colspan="isSuperAdmin ? 9 : 8" class="text-center py-12 text-slate-400">
                  <div class="flex flex-col items-center justify-center">
                    <svg class="w-10 h-10 mb-2 text-slate-300 dark:text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke-width="1.5" />
                      <line x1="16" y1="2" x2="16" y2="6" stroke-width="1.5" />
                      <line x1="8" y1="2" x2="8" y2="6" stroke-width="1.5" />
                    </svg>
                    <span class="font-medium">Belum ada data periode akademik yang sesuai pencarian.</span>
                  </div>
                </td>
              </tr>
              <tr
                v-for="(p, idx) in periodes"
                :key="p.id"
                :class="['hover:bg-slate-50/60 dark:hover:bg-slate-800/50 transition-colors', p.is_active ? 'bg-emerald-50/30 dark:bg-emerald-950/20 font-medium' : '']"
              >
                <td class="py-3 px-4 text-center text-slate-400 font-mono">{{ idx + 1 }}</td>
                <td class="py-3 px-4 font-bold text-slate-900 dark:text-white font-mono text-sm">{{ p.tahun_ajaran }}</td>
                <td class="py-3 px-4">
                  <span
                    :class="[
                      'px-2.5 py-0.5 rounded-xl text-[11px] font-bold inline-block',
                      p.semester === 'Ganjil'
                        ? 'bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300'
                        : (p.semester === 'Genap' ? 'bg-indigo-100 dark:bg-indigo-900/40 text-indigo-800 dark:text-indigo-300' : 'bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300')
                    ]"
                  >
                    {{ p.semester }}
                  </span>
                </td>
                <td class="py-3 px-4 font-bold text-slate-800 dark:text-white">
                  <span>{{ p.nama }}</span>
                  <span
                    v-if="p.is_active"
                    class="ml-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700 uppercase tracking-wider"
                  >
                    Aktif Sekarang
                  </span>
                </td>
                <td class="py-3 px-4 text-slate-600 dark:text-slate-400 font-mono text-[11px]">
                  <span v-if="p.tanggal_mulai && p.tanggal_selesai">
                    {{ p.tanggal_mulai }} s/d {{ p.tanggal_selesai }}
                  </span>
                  <span v-else class="text-slate-400 italic">Belum ditentukan</span>
                </td>
                <td class="py-3 px-4 text-center">
                  <span
                    v-if="p.is_active"
                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700"
                  >
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    Aktif
                  </span>
                  <span
                    v-else
                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400"
                  >
                    Non-Aktif
                  </span>
                </td>
                <td class="py-3 px-4 text-center">
                  <span
                    v-if="p.is_locked"
                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 border border-amber-300 dark:border-amber-700"
                  >
                    🔒 Terkunci
                  </span>
                  <span
                    v-else
                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400"
                  >
                    🔓 Terbuka
                  </span>
                </td>
                <td class="py-3 px-4 text-slate-500 dark:text-slate-400 text-[11px]">
                  {{ p.keterangan || '-' }}
                </td>
                <td v-if="isSuperAdmin" class="py-3 px-4 text-center">
                  <div class="flex items-center justify-center gap-1.5">
                    <!-- Jadikan Aktif Button -->
                    <button
                      v-if="!p.is_active && isSuperAdmin"
                      @click="setActivePeriode(p)"
                      class="px-2.5 py-1 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 hover:bg-emerald-100 text-emerald-700 dark:text-emerald-300 font-bold text-[11px] transition-colors cursor-pointer border border-emerald-200 dark:border-emerald-800"
                      title="Jadikan periode aktif utama"
                    >
                      Aktifkan
                    </button>

                    <!-- Toggle Lock Button -->
                    <button
                      v-if="isSuperAdmin"
                      @click="toggleLockPeriode(p)"
                      :class="[
                        'px-2.5 py-1 rounded-xl font-semibold text-[11px] transition-colors cursor-pointer border',
                        p.is_locked
                          ? 'bg-amber-50 dark:bg-amber-900/30 hover:bg-amber-100 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800'
                          : 'bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                      ]"
                      :title="p.is_locked ? 'Buka Kunci' : 'Kunci Periode'"
                    >
                      {{ p.is_locked ? 'Buka Kunci' : 'Kunci' }}
                    </button>

                    <!-- Edit Button -->
                    <button
                      v-if="isSuperAdmin"
                      @click="openEditModal(p)"
                      class="p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors cursor-pointer"
                      title="Ubah Periode"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                    </button>

                    <!-- Delete Button -->
                    <button
                      v-if="isSuperAdmin && !p.is_active"
                      @click="confirmDelete(p)"
                      class="p-1.5 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/30 text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition-colors cursor-pointer"
                      title="Hapus Periode"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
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
    <!-- MODAL: TAMBAH / EDIT PERIODE AKADEMIK -->
    <!-- ======================================================== -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
      <div class="bg-white dark:bg-slate-900 rounded-xl max-w-lg w-full p-6 shadow-2xl border border-slate-200/80 dark:border-slate-800">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-[#061844] text-amber-300 flex items-center justify-center font-bold text-lg">
              📅
            </div>
            <div>
              <h3 class="text-sm font-black text-slate-900 dark:text-white">
                {{ isEditing ? 'Ubah Periode Akademik' : 'Tambah Periode Akademik Baru' }}
              </h3>
              <p class="text-[11px] text-slate-400">Atur tahun ajaran dan semester perkuliahan</p>
            </div>
          </div>
          <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitForm" class="mt-4 space-y-3.5 text-xs">
          <!-- Tahun Ajaran & Semester -->
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Tahun Ajaran *</label>
              <input
                v-model="form.tahun_ajaran"
                type="text"
                required
                placeholder="Contoh: 2026/2027"
                class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold font-mono text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              />
              <p class="text-[10px] text-slate-400 mt-0.5">Format: YYYY/YYYY (contoh: 2026/2027)</p>
              <p v-if="formErrors.tahun_ajaran" class="text-[10px] text-red-500 mt-1">{{ formErrors.tahun_ajaran }}</p>
            </div>

            <div>
              <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Semester *</label>
              <select
                v-model="form.semester"
                required
                class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              >
                <option value="Ganjil">Ganjil</option>
                <option value="Genap">Genap</option>
                <option value="Antara">Antara (Pendek)</option>
              </select>
              <p v-if="formErrors.semester" class="text-[10px] text-red-500 mt-1">{{ formErrors.semester }}</p>
            </div>
          </div>

          <!-- Rentang Tanggal -->
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Tanggal Mulai Semester</label>
              <input
                v-model="form.tanggal_mulai"
                type="date"
                class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              />
              <p v-if="formErrors.tanggal_mulai" class="text-[10px] text-red-500 mt-1">{{ formErrors.tanggal_mulai }}</p>
            </div>

            <div>
              <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Tanggal Selesai Semester</label>
              <input
                v-model="form.tanggal_selesai"
                type="date"
                class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              />
              <p v-if="formErrors.tanggal_selesai" class="text-[10px] text-red-500 mt-1">{{ formErrors.tanggal_selesai }}</p>
            </div>
          </div>

          <!-- Keterangan -->
          <div>
            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Keterangan / Catatan (Opsional)</label>
            <input
              v-model="form.keterangan"
              type="text"
              placeholder="Contoh: Semester Ganjil TA 2026/2027 Perkuliahan Reguler & Sore"
              class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
            />
          </div>

          <!-- Flags: Is Active & Is Locked -->
          <div class="p-3.5 bg-slate-50 dark:bg-slate-950/50 rounded-xl border border-slate-200 dark:border-slate-800 space-y-2.5">
            <label class="flex items-start gap-2.5 cursor-pointer">
              <input
                v-model="form.is_active"
                type="checkbox"
                class="mt-0.5 rounded border-slate-300 text-[#061844] focus:ring-blue-500"
              />
              <div>
                <span class="font-bold text-slate-800 dark:text-slate-100 text-xs">Jadikan Periode Akademik Aktif Utama</span>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-normal">
                  Jika dicentang, periode lain yang saat ini aktif akan otomatis dinonaktifkan.
                </p>
              </div>
            </label>

            <label class="flex items-start gap-2.5 cursor-pointer pt-2 border-t border-slate-200 dark:border-slate-800">
              <input
                v-model="form.is_locked"
                type="checkbox"
                class="mt-0.5 rounded border-slate-300 text-amber-600 focus:ring-amber-500"
              />
              <div>
                <span class="font-bold text-slate-800 dark:text-slate-100 text-xs">Kunci / Arsipkan Jadwal Kuliah (Read-Only)</span>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-normal">
                  Melindungi seluruh jadwal pada periode ini agar tidak dapat digeser atau dihapus oleh siapapun.
                </p>
              </div>
            </label>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2">
            <button
              type="button"
              @click="showModal = false"
              class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 font-bold cursor-pointer"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="formProcessing"
              class="px-4 py-2.5 rounded-xl bg-[#061844] hover:bg-[#0a2563] text-white font-bold flex items-center gap-1.5 shadow-xs cursor-pointer disabled:opacity-50"
            >
              <span v-if="formProcessing" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
              <span>{{ isEditing ? 'Simpan Perubahan Periode' : 'Tambah Periode Akademik' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div v-if="showDeleteModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
      <div class="bg-white dark:bg-slate-900 rounded-xl max-w-md w-full p-6 shadow-2xl border border-slate-200/80 dark:border-slate-800">
        <div class="w-12 h-12 rounded-full bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 flex items-center justify-center mb-4">
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Hapus Periode Akademik?</h3>
        <p class="text-xs text-slate-600 leading-relaxed mb-4">
          Tindakan ini akan menghapus data periode akademik <strong>'{{ itemToDelete?.nama }}'</strong>. Tindakan ini tidak dapat dibatalkan.
        </p>
        <div class="flex items-center justify-end gap-2">
          <button
            @click="showDeleteModal = false"
            class="px-3.5 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold cursor-pointer"
          >
            Batal
          </button>
          <button
            @click="executeDelete"
            :disabled="deleteProcessing"
            class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm cursor-pointer disabled:opacity-50 flex items-center gap-1.5"
          >
            <span v-if="deleteProcessing" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
            <span>Hapus Sekarang</span>
          </button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  periodes: {
    type: Array,
    default: () => [],
  },
  filters: {
    type: Object,
    default: () => ({ search: '' }),
  },
  stats: {
    type: Object,
    default: () => ({
      total_periode: 0,
      active_periode_name: '',
      total_locked: 0,
      total_unlocked: 0,
    }),
  },
});

const page = usePage();
const isSuperAdmin = computed(() => {
  return page.props.auth?.user?.is_superadmin ?? false;
});

// Search
const searchQuery = ref(props.filters.search || '');
const performSearch = () => {
  router.get(route('periode.index'), {
    search: searchQuery.value,
  }, {
    preserveState: true,
    replace: true,
  });
};

// Modal Add / Edit
const showModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const formProcessing = ref(false);
const formErrors = ref({});
const form = ref({
  tahun_ajaran: '',
  semester: 'Ganjil',
  tanggal_mulai: '',
  tanggal_selesai: '',
  is_active: false,
  is_locked: false,
  keterangan: '',
});

const openAddModal = () => {
  isEditing.value = false;
  editingId.value = null;
  formErrors.value = {};
  form.value = {
    tahun_ajaran: '',
    semester: 'Ganjil',
    tanggal_mulai: '',
    tanggal_selesai: '',
    is_active: false,
    is_locked: false,
    keterangan: '',
  };
  showModal.value = true;
};

const openEditModal = (periode) => {
  isEditing.value = true;
  editingId.value = periode.id;
  formErrors.value = {};
  form.value = {
    tahun_ajaran: periode.tahun_ajaran || '',
    semester: periode.semester || 'Ganjil',
    tanggal_mulai: periode.tanggal_mulai ? String(periode.tanggal_mulai).substring(0, 10) : '',
    tanggal_selesai: periode.tanggal_selesai ? String(periode.tanggal_selesai).substring(0, 10) : '',
    is_active: Boolean(periode.is_active),
    is_locked: Boolean(periode.is_locked),
    keterangan: periode.keterangan || '',
  };
  showModal.value = true;
};

const submitForm = () => {
  formProcessing.value = true;
  formErrors.value = {};

  if (isEditing.value) {
    router.put(route('periode.update', editingId.value), form.value, {
      preserveScroll: true,
      onSuccess: () => {
        showModal.value = false;
        formProcessing.value = false;
      },
      onError: (errs) => {
        formErrors.value = errs;
        formProcessing.value = false;
      },
      onFinish: () => {
        formProcessing.value = false;
      },
    });
  } else {
    router.post(route('periode.store'), form.value, {
      preserveScroll: true,
      onSuccess: () => {
        showModal.value = false;
        formProcessing.value = false;
      },
      onError: (errs) => {
        formErrors.value = errs;
        formProcessing.value = false;
      },
      onFinish: () => {
        formProcessing.value = false;
      },
    });
  }
};

const setActivePeriode = (periode) => {
  if (confirm(`Jadikan '${periode.nama}' sebagai periode akademik aktif utama?`)) {
    router.patch(route('periode.set-active', periode.id), {}, {
      preserveScroll: true,
    });
  }
};

const toggleLockPeriode = (periode) => {
  const actionText = periode.is_locked ? 'buka kunci' : 'kunci (arsip)';
  if (confirm(`Apakah Anda yakin ingin me-${actionText} periode '${periode.nama}'?`)) {
    router.patch(route('periode.toggle-lock', periode.id), {}, {
      preserveScroll: true,
    });
  }
};

// Delete Modal
const showDeleteModal = ref(false);
const deleteProcessing = ref(false);
const itemToDelete = ref(null);

const confirmDelete = (periode) => {
  if (periode.is_active) {
    alert('Periode akademik aktif tidak dapat dihapus. Silakan aktifkan periode lain terlebih dahulu.');
    return;
  }
  itemToDelete.value = periode;
  showDeleteModal.value = true;
};

const executeDelete = () => {
  if (!itemToDelete.value) return;
  deleteProcessing.value = true;
  router.delete(route('periode.destroy', itemToDelete.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      showDeleteModal.value = false;
      deleteProcessing.value = false;
      itemToDelete.value = null;
    },
    onError: () => {
      deleteProcessing.value = false;
    },
    onFinish: () => {
      deleteProcessing.value = false;
    },
  });
};
</script>
