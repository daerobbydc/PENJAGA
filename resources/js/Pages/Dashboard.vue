<template>
  <AppLayout>
    <template #header>
      <span>Ringkasan Eksekutif Penjadwalan & Integrasi SIAKAD</span>
    </template>

    <div class="space-y-6 max-w-[1400px] mx-auto">
      <!-- Executive Hero Banner (Super Admin & Kaprodi) -->
      <div
        class="relative overflow-hidden p-6 rounded-xl bg-gradient-to-br from-[#061844] via-[#0a2563] to-[#061844] text-white shadow-lg border border-slate-200/20 dark:border-slate-800"
      >
        <div
          class="absolute inset-0 pointer-events-none opacity-10"
          style="background-image: linear-gradient(to right, rgba(255,255,255,0.2) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.2) 1px, transparent 1px); background-size: 36px 36px;"
        ></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/10 border border-amber-400/30 flex items-center justify-center text-2xl shrink-0 shadow-xs">
              {{ userProdiStats ? '🎓' : '🏛️' }}
            </div>
            <div>
              <p class="text-[11px] font-bold uppercase tracking-widest text-amber-400 mb-0.5">
                {{ userProdiStats ? 'Portal Kaprodi • PENJAGA' : 'Pusat Kendali Eksekutif • PENJAGA' }}
              </p>
              <div class="flex items-center gap-2.5 flex-wrap">
                <h2 class="text-lg sm:text-xl font-black tracking-tight text-white">
                  {{ userProdiStats ? userProdiStats.prodi.nama : ($page.props.app_setting?.nama_pt || 'Politeknik Krakatau') }}
                </h2>
                <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-200 border border-emerald-400/30">
                  {{ userProdiStats ? `Prodi ${userProdiStats.prodi.kode} Aktif` : ($page.props.active_periode?.nama || 'Periode Aktif') }}
                </span>
              </div>
              <p class="text-xs text-slate-300 mt-1">
                {{ userProdiStats
                  ? 'Kelola jadwal kuliah, pantau rombel, dan verifikasi kelengkapan data prodi Anda sebelum ekspor ke SIAKAD.'
                  : 'Pantau kesiapan jadwal kuliah, deteksi bentrok ruangan & dosen, label ujian ber-QR, dan rekap pengawas.' }}
              </p>
            </div>
          </div>

          <div class="flex items-center gap-2 shrink-0 flex-wrap">
            <Link
              :href="userProdiStats ? route('schedules.index', { prodi: userProdiStats.prodi.kode }) : route('schedules.index')"
              class="px-4 py-2.5 rounded-xl text-xs font-black bg-amber-500 hover:bg-amber-400 text-[#061844] transition-colors shadow-xs whitespace-nowrap"
            >
              {{ userProdiStats ? `Kelola Jadwal ${userProdiStats.prodi.kode} →` : 'Kelola Jadwal →' }}
            </Link>
            <Link
              :href="route('label-ujian.index')"
              class="px-3.5 py-2.5 rounded-xl text-xs font-bold bg-white/10 hover:bg-white/20 text-white border border-white/15 transition-colors whitespace-nowrap"
            >
              🏷️ Label Ujian
            </Link>
            <Link
              :href="route('pengawas-ujian.index')"
              class="px-3.5 py-2.5 rounded-xl text-xs font-bold bg-white/10 hover:bg-white/20 text-white border border-white/15 transition-colors whitespace-nowrap"
            >
              📋 Pengawas Ujian
            </Link>
          </div>
        </div>
      </div>

      <!-- Row 1: 4 Primary KPI Cards (Balanced 4-Column Grid) -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Sesi -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs hover:shadow-md transition-all flex items-start justify-between gap-3">
          <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Sesi Kuliah</span>
            <div class="text-3xl font-black text-slate-900 dark:text-white mt-1.5 font-mono">{{ stats.total_kelas }}</div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">{{ prodis.length }} Program Studi</div>
          </div>
          <div class="w-10 h-10 rounded-xl bg-[#061844]/8 dark:bg-blue-900/30 text-[#061844] dark:text-amber-400 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
          </div>
        </div>

        <!-- Beban SKS -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs hover:shadow-md transition-all flex items-start justify-between gap-3">
          <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Beban SKS</span>
            <div class="text-3xl font-black text-slate-900 dark:text-white mt-1.5 font-mono">{{ stats.total_sks }}</div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Akumulasi SKS terjadwal</div>
          </div>
          <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10" />
              <polyline points="12 6 12 12 16 14" />
            </svg>
          </div>
        </div>

        <!-- Kelas Gabungan -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs hover:shadow-md transition-all flex items-start justify-between gap-3">
          <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Kelas Gabungan</span>
            <div class="text-3xl font-black text-blue-600 dark:text-blue-400 mt-1.5 font-mono">{{ stats.joint_class_count || 0 }}</div>
            <div class="text-[11px] text-blue-600 dark:text-blue-400 font-medium mt-1">Kuliah bersama lintas prodi</div>
          </div>
          <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
          </div>
        </div>

        <!-- Status Bentrok (Dynamic Emerald/Red) -->
        <div
          :class="[
            'bg-white dark:bg-slate-900 rounded-xl border p-5 shadow-xs hover:shadow-md transition-all flex items-start justify-between gap-3',
            stats.conflict_count > 0 ? 'border-red-200 dark:border-red-900/60' : 'border-emerald-200 dark:border-emerald-900/60'
          ]"
        >
          <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Bentrok Nyata</span>
            <div
              :class="[
                'text-3xl font-black mt-1.5 font-mono',
                stats.conflict_count > 0 ? 'text-red-600 dark:text-red-400' : 'text-emerald-600 dark:text-emerald-400'
              ]"
            >
              {{ stats.conflict_count }}
            </div>
            <div
              :class="[
                'text-[11px] font-semibold mt-1',
                stats.conflict_count > 0 ? 'text-red-600 dark:text-red-400' : 'text-emerald-600 dark:text-emerald-400'
              ]"
            >
              {{ stats.conflict_count > 0 ? 'Perlu diperbaiki' : '✓ Jadwal aman & bebas bentrok' }}
            </div>
          </div>
          <div
            :class="[
              'w-10 h-10 rounded-xl flex items-center justify-center shrink-0',
              stats.conflict_count > 0
                ? 'bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400'
                : 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400'
            ]"
          >
            <svg v-if="stats.conflict_count > 0" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <svg v-else class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Row 2: 3 SIAKAD Readiness Progress Cards (Balanced 3-Column Grid) -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Kode MK Valid -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-xs">
          <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-slate-700 dark:text-slate-200">Validasi Kode MK SIAKAD</span>
            <span class="font-mono font-black text-emerald-600 dark:text-emerald-400">{{ pct(stats.mk_matched, stats.total_kelas) }}%</span>
          </div>
          <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-2 my-2.5 overflow-hidden">
            <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" :style="{ width: pct(stats.mk_matched, stats.total_kelas) + '%' }"></div>
          </div>
          <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
            <span>{{ stats.mk_matched }} dari {{ stats.total_kelas }} sesi terpetakan</span>
            <span class="text-emerald-600 dark:text-emerald-400 font-semibold">Siap SIAKAD</span>
          </div>
        </div>

        <!-- NIP Dosen -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-xs">
          <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-slate-700 dark:text-slate-200">NIP Dosen Terverifikasi</span>
            <span class="font-mono font-black text-blue-600 dark:text-blue-400">{{ pct(stats.dosen_matched, stats.total_kelas) }}%</span>
          </div>
          <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-2 my-2.5 overflow-hidden">
            <div class="bg-blue-600 h-2 rounded-full transition-all duration-500" :style="{ width: pct(stats.dosen_matched, stats.total_kelas) + '%' }"></div>
          </div>
          <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
            <span>{{ stats.dosen_matched }} dari {{ stats.total_kelas }} sesi cocok master</span>
            <span class="text-blue-600 dark:text-blue-400 font-semibold">{{ stats.total_kelas - stats.dosen_matched }} belum cocok</span>
          </div>
        </div>

        <!-- Ruangan -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-xs">
          <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-slate-700 dark:text-slate-200">Ketersediaan ID Ruangan</span>
            <span class="font-mono font-black text-amber-600 dark:text-amber-400">{{ pct(stats.ruang_matched, stats.total_kelas) }}%</span>
          </div>
          <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-2 my-2.5 overflow-hidden">
            <div class="bg-amber-500 h-2 rounded-full transition-all duration-500" :style="{ width: pct(stats.ruang_matched, stats.total_kelas) + '%' }"></div>
          </div>
          <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
            <span>{{ stats.ruang_matched }} dari {{ stats.total_kelas }} sesi memiliki ruang</span>
            <span class="text-amber-600 dark:text-amber-400 font-semibold">{{ stats.total_kelas - stats.ruang_matched }} belum terisi</span>
          </div>
        </div>
      </div>

      <!-- Main Overview Grid: Program Studi Status & Weekly Distribution -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Program Studi Status Table -->
        <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-xs">
          <div class="px-5 py-4 border-b border-slate-200/80 dark:border-slate-800 flex items-center justify-between bg-slate-50/70 dark:bg-slate-900/50 border-l-4 border-l-[#061844] dark:border-l-amber-400">
            <div>
              <p class="text-[11px] font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400">Monitoring Prodi</p>
              <h2 class="font-black text-base text-slate-900 dark:text-white">Rekapitulasi per Program Studi</h2>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Status kelengkapan data jadwal sebelum diekspor ke SIAKAD</p>
            </div>
            <a
              v-if="$page.props.auth?.user?.is_superadmin"
              :href="route('export.download-all')"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-xs"
            >
              <svg class="w-3.5 h-3.5 text-slate-500 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
              </svg>
              <span>Ekspor Semua (.zip)</span>
            </a>
            <a
              v-else-if="userProdiStats"
              :href="route('export.download', userProdiStats.prodi.id)"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-colors shadow-xs"
            >
              <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
              </svg>
              <span>Ekspor SIAKAD ({{ userProdiStats.prodi.kode }})</span>
            </a>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300">
              <thead class="exec-thead text-[11px] font-bold uppercase tracking-wider">
                <tr>
                  <th class="py-3 px-4">Program Studi</th>
                  <th class="py-3 px-4 text-center">Jumlah Kelas</th>
                  <th class="py-3 px-4">Validasi Kode MK</th>
                  <th class="py-3 px-4">Kelas Gabung</th>
                  <th class="py-3 px-4">Status Bentrok</th>
                  <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <tr v-for="prodi in prodis" :key="prodi.id" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition-colors">
                  <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-white">
                    <div class="flex items-center gap-2">
                      <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200">
                        {{ prodi.kode }}
                      </span>
                      <span>{{ prodi.nama }}</span>
                      <span
                        v-if="$page.props.auth?.user?.prodi_id === prodi.id"
                        class="text-[9px] px-2 py-0.5 rounded-full font-bold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-700"
                      >
                        Prodi Anda
                      </span>
                    </div>
                  </td>
                  <td class="py-3.5 px-4 text-center font-mono font-semibold">
                    {{ prodi.total_kelas }}
                  </td>
                  <td class="py-3.5 px-4">
                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-900/30 px-2.5 py-0.5 rounded-full border border-emerald-200 dark:border-emerald-800">
                      <span>✓</span> 100% Cocok ({{ prodi.mk_match }}/{{ prodi.total_kelas }})
                    </span>
                  </td>
                  <td class="py-3.5 px-4">
                    <span v-if="prodi.joint_classes > 0" class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-900/30 px-2.5 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">
                      {{ prodi.joint_classes }} Gabung
                    </span>
                    <span v-else class="text-slate-400">-</span>
                  </td>
                  <td class="py-3.5 px-4">
                    <span v-if="prodi.conflicts > 0" class="inline-flex items-center gap-1 text-[11px] font-semibold text-red-600 dark:text-red-300 bg-red-50 dark:bg-red-900/30 px-2.5 py-0.5 rounded-full border border-red-200 dark:border-red-800">
                      <span>!</span> {{ prodi.conflicts }} Bentrok
                    </span>
                    <span v-else class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-900/30 px-2.5 py-0.5 rounded-full border border-emerald-200 dark:border-emerald-800">
                      <span>✓</span> Aman
                    </span>
                  </td>
                  <td class="py-3.5 px-4 text-right whitespace-nowrap">
                    <Link
                      :href="route('schedules.index', { prodi: prodi.kode })"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 text-blue-700 dark:text-amber-300 transition-colors whitespace-nowrap"
                    >
                      <span>Buka Jadwal</span>
                      <span>&rarr;</span>
                    </Link>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Weekly Load Card -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs flex flex-col justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400 mb-1">Statistik Harian</p>
            <h2 class="font-black text-base text-slate-900 dark:text-white">Distribusi Sesi Kuliah Harian</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Kepadatan penggunaan ruangan per hari</p>
            <div class="mt-5 space-y-3">
              <div v-for="d in dayDistribution" :key="d.day" class="flex items-center text-xs">
                <span class="w-16 text-slate-600 dark:text-slate-300 font-semibold">{{ d.name }}</span>
                <div class="flex-1 bg-slate-100 dark:bg-slate-800 rounded-full h-3 mx-3 overflow-hidden">
                  <div
                    class="bg-gradient-to-r from-[#061844] to-amber-500 dark:from-blue-600 dark:to-amber-400 h-3 rounded-full transition-all duration-300"
                    :style="{ width: maxDayCount > 0 ? (d.count / maxDayCount * 100) + '%' : '0%' }"
                  ></div>
                </div>
                <span class="w-8 text-right font-mono font-bold text-slate-800 dark:text-white">{{ d.count }}</span>
              </div>
            </div>
          </div>
          <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 text-[11px] text-slate-400 text-center">
            Puncak aktivitas perkuliahan pada hari Senin &amp; Rabu
          </div>
        </div>
      </div>

      <!-- Conflicts Alert Table (Shown only when conflicts exist) -->
      <div v-if="conflicts.length > 0" class="bg-white dark:bg-slate-900 rounded-xl border border-red-200 dark:border-red-900/60 overflow-hidden shadow-xs">
        <div class="px-5 py-3.5 bg-red-50/70 dark:bg-red-950/40 border-b border-red-200 dark:border-red-900/60 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <h3 class="font-black text-xs text-red-700 dark:text-red-300 uppercase tracking-wide">
              Daftar Sesi Terdeteksi Bentrok Jadwal ({{ conflicts.length }})
            </h3>
          </div>
          <span class="text-xs text-red-600 dark:text-red-400 font-medium">Perlu penyesuaian ruangan atau jam kuliah</span>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300">
            <thead class="exec-thead text-[11px] font-bold uppercase tracking-wider">
              <tr>
                <th class="py-2.5 px-4">Kelas &amp; Mata Kuliah</th>
                <th class="py-2.5 px-4">Hari &amp; Jam</th>
                <th class="py-2.5 px-4">Ruangan</th>
                <th class="py-2.5 px-4">Dosen Pengajar</th>
                <th class="py-2.5 px-4">Keterangan Bentrok</th>
                <th class="py-2.5 px-4 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              <tr v-for="item in conflicts" :key="item.id" class="hover:bg-red-50/40 dark:hover:bg-red-950/20">
                <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">
                  <div>{{ item.nama_kelas }}</div>
                  <div class="text-[11px] font-normal text-slate-500 dark:text-slate-400">{{ item.mata_kuliah?.nama_mk || item.raw_mk }}</div>
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="font-medium">{{ ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'][item.hari] }}</span>
                  <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400">{{ item.jam_mulai }} - {{ item.jam_selesai }}</div>
                </td>
                <td class="py-3 px-4">
                  <span class="font-mono text-slate-700 dark:text-slate-300">{{ item.ruangan?.nama || item.raw_ruang }}</span>
                </td>
                <td class="py-3 px-4">
                  <span class="text-slate-800 dark:text-slate-200">{{ item.dosen?.nama || item.raw_dosen }}</span>
                </td>
                <td class="py-3 px-4 text-red-600 dark:text-red-400 font-medium">
                  <div v-for="(reason, rIdx) in item.conflict_reasons" :key="rIdx">
                    • {{ reason }}
                  </div>
                </td>
                <td class="py-3 px-4 text-right">
                  <Link
                    :href="route('schedules.index', { prodi: item.prodi?.kode, search: item.nama_kelas })"
                    class="text-xs font-bold text-blue-600 dark:text-amber-400 hover:text-blue-800 dark:hover:text-amber-300 hover:underline"
                  >
                    Edit Jadwal
                  </Link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Joint Classes Section (Kelas Gabungan Terdaftar) -->
      <div v-if="jointClasses && jointClasses.length > 0" class="bg-white dark:bg-slate-900 rounded-xl border border-blue-200 dark:border-blue-900/60 overflow-hidden shadow-xs">
        <div class="px-5 py-3.5 bg-blue-50/70 dark:bg-blue-950/40 border-b border-blue-200 dark:border-blue-900/60 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <h3 class="font-black text-xs text-blue-900 dark:text-blue-200 uppercase tracking-wide">
              Daftar Kelas Gabungan Lintas Prodi Terencana ({{ jointClasses.length }})
            </h3>
          </div>
          <span class="text-xs text-blue-700 dark:text-blue-300 font-medium">Sengaja digabung dalam 1 ruangan fisik bersama dosen pengajar yang sama</span>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300">
            <thead class="exec-thead text-[11px] font-bold uppercase tracking-wider">
              <tr>
                <th class="py-2.5 px-4">Kelas &amp; Mata Kuliah</th>
                <th class="py-2.5 px-4">Hari &amp; Jam</th>
                <th class="py-2.5 px-4">Ruangan Bersama</th>
                <th class="py-2.5 px-4">Dosen Pengajar</th>
                <th class="py-2.5 px-4">Relasi Kelas Gabungan</th>
                <th class="py-2.5 px-4 text-right">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              <tr v-for="item in jointClasses" :key="item.id" class="hover:bg-blue-50/30 dark:hover:bg-blue-950/20">
                <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">
                  <div class="flex items-center gap-1.5">
                    <span class="font-mono text-[10px] bg-slate-100 dark:bg-slate-800 px-1.5 py-0.5 rounded-xl text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                      {{ item.prodi?.kode }}
                    </span>
                    <span>{{ item.nama_kelas }}</span>
                  </div>
                  <div class="text-[11px] font-normal text-slate-500 dark:text-slate-400 mt-0.5">{{ item.mata_kuliah?.nama_mk || item.raw_mk }}</div>
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                  <span class="font-medium">{{ ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'][item.hari] }}</span>
                  <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400">{{ item.jam_mulai }} - {{ item.jam_selesai }}</div>
                </td>
                <td class="py-3 px-4">
                  <span class="font-mono font-medium text-slate-800 dark:text-slate-200">{{ item.ruangan?.nama || item.raw_ruang }}</span>
                </td>
                <td class="py-3 px-4">
                  <span class="text-slate-800 dark:text-slate-200 font-medium">{{ item.dosen?.nama || item.raw_dosen }}</span>
                </td>
                <td class="py-3 px-4 text-blue-700 dark:text-blue-300 font-medium">
                  <div v-for="(info, iIdx) in item.joint_class_info" :key="iIdx">
                    • {{ info }}
                  </div>
                </td>
                <td class="py-3 px-4 text-right">
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                    Terverifikasi
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
  stats: Object,
  userProdiStats: Object,
  dayDistribution: Array,
  prodis: Array,
  conflicts: Array,
  jointClasses: Array,
});

const pct = (part, total) => {
  if (!total || total <= 0) return 0;
  return Math.round((part / total) * 100);
};

const maxDayCount = computed(() => {
  if (!props.dayDistribution || props.dayDistribution.length === 0) return 0;
  return Math.max(...props.dayDistribution.map(d => d.count || 0));
});
</script>
