<template>
  <div class="flex h-screen bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 font-sans overflow-hidden">
    <!-- Mobile Backdrop Overlay -->
    <div
      v-if="mobileMenuOpen"
      @click="mobileMenuOpen = false"
      class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-40 lg:hidden transition-opacity"
    ></div>

    <!-- Sidebar (Royal Navy Executive - Desktop Collapsible & Mobile Drawer) -->
    <aside
      :class="[
        'bg-gradient-to-b from-[#061844] via-[#0a2563] to-[#061844] text-slate-200 border-r border-slate-800/80 flex flex-col shrink-0 z-50 shadow-xl transition-all duration-300 ease-in-out',
        // Desktop Collapse Width
        isCollapsed ? 'lg:w-[72px]' : 'lg:w-64',
        // Mobile Drawer Positioning
        'fixed inset-y-0 left-0 w-72 lg:static lg:translate-x-0',
        mobileMenuOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full'
      ]"
    >
      <!-- Organization Header -->
      <div
        :class="[
          'h-16 flex items-center border-b border-white/10 bg-[#061844]/90 transition-all',
          isCollapsed ? 'justify-center px-2' : 'justify-between px-5'
        ]"
      >
        <div class="flex items-center gap-3 min-w-0">
          <div
            class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-amber-300 font-black text-sm tracking-wider shadow-sm border border-amber-400/30 shrink-0 overflow-hidden p-0.5"
            :title="$page.props.app_setting?.nama_pt || 'Politeknik Krakatau'"
          >
            <img
              v-if="$page.props.app_setting?.logo_url"
              :src="$page.props.app_setting.logo_url"
              :alt="$page.props.app_setting?.singkatan_pt || 'Logo'"
              class="w-full h-full object-contain"
            />
            <span v-else>{{ $page.props.app_setting?.singkatan_pt?.substring(0, 3) || 'PK' }}</span>
          </div>
          <div v-if="!isCollapsed" class="min-w-0">
            <div class="font-black text-xs tracking-tight text-white truncate" :title="$page.props.app_setting?.nama_pt || 'Politeknik Krakatau'">
              {{ $page.props.app_setting?.nama_pt || 'Politeknik Krakatau' }}
            </div>
            <div class="text-[10px] text-amber-400 font-bold uppercase tracking-wider truncate">
              PENJAGA • Jadwal &amp; Ujian
            </div>
          </div>
        </div>

        <!-- Mobile Close Button (Hidden on Desktop) -->
        <button
          @click="mobileMenuOpen = false"
          class="lg:hidden p-1.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 cursor-pointer"
          title="Tutup Menu"
        >
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Navigation Menu -->
      <nav class="flex-1 px-3 py-4 space-y-4 overflow-y-auto overflow-x-hidden scrollbar-thin">
        <!-- ============================================== -->
        <!-- GROUP 1: MONITORING & DASHBOARD -->
        <!-- ============================================== -->
        <div>
          <div
            v-if="!isCollapsed"
            class="text-[10px] uppercase font-bold tracking-widest text-amber-400/90 px-3 mb-1.5"
          >
            Monitoring
          </div>
          <div v-else class="w-8 mx-auto border-t border-white/10 mb-2"></div>

          <div class="space-y-1">
            <!-- Dashboard -->
            <Link
              :href="route('dashboard')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component === 'Dashboard'
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Ringkasan Eksekutif (Dashboard)' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="14" width="7" height="7" rx="1" />
                <rect x="3" y="14" width="7" height="7" rx="1" />
              </svg>
              <span v-if="!isCollapsed" class="truncate">Ringkasan Eksekutif</span>
            </Link>

            <!-- Cari Ruangan Kosong -->
            <Link
              :href="route('room-finder.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('RoomFinder')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Cari Ruangan Kosong (Live Availability)' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
              </svg>
              <div v-if="!isCollapsed" class="flex items-center justify-between flex-1 min-w-0">
                <span class="truncate">Cari Ruang Kosong</span>
                <span class="text-[9px] font-bold px-1.5 py-0.2 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 shrink-0">
                  Live
                </span>
              </div>
            </Link>
          </div>
        </div>

        <!-- ============================================== -->
        <!-- GROUP 2: OPERASIONAL JADWAL -->
        <!-- ============================================== -->
        <div>
          <div
            v-if="!isCollapsed"
            class="text-[10px] uppercase font-bold tracking-widest text-amber-400/90 px-3 mb-1.5"
          >
            Operasional
          </div>
          <div v-else class="w-8 mx-auto border-t border-white/10 mb-2"></div>

          <div class="space-y-1">
            <!-- Schedules -->
            <Link
              :href="route('schedules.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('Schedule')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Daftar & Editor Jadwal Kuliah' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M9 4v16m6-16v16M4 4h16a1 1 0 011 1v14a1 1 0 01-1 1H4a1 1 0 01-1-1V5a1 1 0 011-1z" />
              </svg>
              <span v-if="!isCollapsed" class="truncate">Daftar &amp; Editor Jadwal</span>
            </Link>

            <!-- Timetable / Matrix Ruangan -->
            <Link
              :href="route('timetable.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('Timetable')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Rekap Ruang & Dosen (Matriks Timetable)' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
              </svg>
              <span v-if="!isCollapsed" class="truncate">Rekap Ruang &amp; Dosen</span>
            </Link>

            <!-- Rekap Beban Mengajar Dosen & Surat Tugas -->
            <Link
              :href="route('rekap-dosen.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('RekapDosen') || $page.component.startsWith('SuratTugas')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Rekap Beban Mengajar & Surat Tugas Dosen' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
              </svg>
              <span v-if="!isCollapsed" class="truncate">Beban Dosen &amp; SK</span>
            </Link>

            <!-- Cetak Jadwal Mading (A4 Landscape) -->
            <Link
              :href="route('jadwal-mading.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('JadwalMading')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Cetak Jadwal Mading (Siap Cetak A4 Landscape)' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
              </svg>
              <div v-if="!isCollapsed" class="flex items-center justify-between flex-1 min-w-0">
                <span class="truncate">Cetak Jadwal Mading</span>
                <span class="text-[9px] font-bold px-1.5 py-0.2 rounded-full bg-amber-500/20 text-amber-300 border border-amber-400/30 shrink-0">
                  Cetak
                </span>
              </div>
            </Link>

            <!-- Cetak Label Amplop Ujian (UTS & UAS) -->
            <Link
              :href="route('label-ujian.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('LabelUjian')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Cetak Label Amplop Ujian (UTS & UAS)' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
              </svg>
              <div v-if="!isCollapsed" class="flex items-center justify-between flex-1 min-w-0">
                <span class="truncate">Label Amplop Ujian</span>
                <span class="text-[9px] font-bold px-1.5 py-0.2 rounded-full bg-amber-500/20 text-amber-300 border border-amber-400/30 shrink-0">
                  UTS/UAS
                </span>
              </div>
            </Link>

            <!-- Pencatatan & Rekap Pengawas Ujian -->
            <Link
              :href="route('pengawas-ujian.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('PengawasUjian')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Pencatatan & Rekap Pengawas Ujian (UTS/UAS)' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
              </svg>
              <div v-if="!isCollapsed" class="flex items-center justify-between flex-1 min-w-0">
                <span class="truncate">Pengawas Ujian</span>
                <span class="text-[9px] font-bold px-1.5 py-0.2 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 shrink-0">
                  Honor
                </span>
              </div>
            </Link>
          </div>
        </div>

        <!-- ============================================== -->
        <!-- GROUP 3: DATA AKADEMIK & KURIKULUM -->
        <!-- ============================================== -->
        <div>
          <div
            v-if="!isCollapsed"
            class="text-[10px] uppercase font-bold tracking-widest text-amber-400/90 px-3 mb-1.5"
          >
            Akademik
          </div>
          <div v-else class="w-8 mx-auto border-t border-white/10 mb-2"></div>

          <div class="space-y-1">
            <!-- Kurikulum -->
            <Link
              :href="route('kurikulum.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('Kurikulum')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Kurikulum & Mata Kuliah' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
              </svg>
              <span v-if="!isCollapsed" class="truncate">Kurikulum &amp; Matkul</span>
            </Link>

            <!-- Mapping MK (Super Admin Only) -->
            <Link
              v-if="$page.props.auth?.user?.is_superadmin"
              :href="route('mapping.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('Mapping')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Kamus Pemetaan MK (Synonyms)' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
              <span v-if="!isCollapsed" class="truncate">Kamus Pemetaan MK</span>
            </Link>
          </div>
        </div>

        <!-- ============================================== -->
        <!-- GROUP 4: PUSAT KONFIGURASI MASTER -->
        <!-- ============================================== -->
        <div>
          <div
            v-if="!isCollapsed"
            class="text-[10px] uppercase font-bold tracking-widest text-amber-400/90 px-3 mb-1.5"
          >
            {{ $page.props.auth?.user?.is_superadmin ? 'Pengaturan' : 'Master Data' }}
          </div>
          <div v-else class="w-8 mx-auto border-t border-white/10 mb-2"></div>

          <div class="space-y-1">
            <!-- Periode Akademik (Super Admin Only) -->
            <Link
              v-if="$page.props.auth?.user?.is_superadmin"
              :href="route('periode.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('Periode')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Periode Akademik & Tahun Ajaran' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
              </svg>
              <div v-if="!isCollapsed" class="flex items-center justify-between flex-1 min-w-0">
                <span class="truncate">Periode Akademik</span>
                <span class="text-[9px] font-bold px-1.5 py-0.2 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                  {{ $page.props.active_periode?.semester || 'Aktif' }}
                </span>
              </div>
            </Link>

            <!-- Data Master Hub -->
            <Link
              :href="$page.props.auth?.user?.is_superadmin ? route('master.index') : route('master.index', { tab: 'kelas' })"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('Master')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? ($page.props.auth?.user?.is_superadmin ? 'Data Master Hub' : 'Master Kelas & Referensi') : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
              </svg>
              <div v-if="!isCollapsed" class="flex items-center justify-between flex-1 min-w-0">
                <span class="truncate">{{ $page.props.auth?.user?.is_superadmin ? 'Data Master Hub' : 'Master Kelas & Referensi' }}</span>
                <span class="text-[9px] font-mono px-1.5 py-0.2 rounded-xl bg-white/10 text-slate-200 border border-white/15">
                  {{ $page.props.auth?.user?.is_superadmin ? '5 Tab' : 'Rombel' }}
                </span>
              </div>
            </Link>
          </div>
        </div>

        <!-- ============================================== -->
        <!-- GROUP 5: EKSPOR & BERKAS -->
        <!-- ============================================== -->
        <div>
          <div
            v-if="!isCollapsed"
            class="text-[10px] uppercase font-bold tracking-widest text-amber-400/90 px-3 mb-1.5"
          >
            Integrasi
          </div>
          <div v-else class="w-8 mx-auto border-t border-white/10 mb-2"></div>

          <div class="space-y-1">
            <a
              v-if="$page.props.auth?.user?.is_superadmin"
              :href="route('export.download-all')"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-white/8 transition-all group',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Unduh Semua Template SIAKAD (.zip)' : undefined"
            >
              <svg class="w-4 h-4 text-emerald-400 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
              </svg>
              <span v-if="!isCollapsed" class="truncate">Unduh Semua (.zip)</span>
            </a>
            <a
              v-else-if="$page.props.auth?.user?.prodi_id"
              :href="route('export.download', $page.props.auth.user.prodi_id)"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-white/8 transition-all group',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Ekspor SIAKAD Prodi Anda (.xlsx)' : undefined"
            >
              <svg class="w-4 h-4 text-emerald-400 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
              </svg>
              <span v-if="!isCollapsed" class="truncate">Ekspor SIAKAD ({{ $page.props.auth.user.prodi?.kode || 'Prodi' }})</span>
            </a>
          </div>
        </div>

        <!-- ============================================== -->
        <!-- GROUP 6: PENGATURAN SISTEM -->
        <!-- ============================================== -->
        <div>
          <div
            v-if="!isCollapsed"
            class="text-[10px] uppercase font-bold tracking-widest text-amber-400/90 px-3 mb-1.5"
          >
            Pengaturan
          </div>
          <div v-else class="w-8 mx-auto border-t border-white/10 mb-2"></div>

          <div class="space-y-1">
            <Link
              :href="route('pengaturan.index')"
              @click="mobileMenuOpen = false"
              :class="[
                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all group',
                $page.component.startsWith('Setting')
                  ? 'bg-white/12 text-amber-300 border border-amber-400/30 shadow-xs'
                  : 'text-slate-300 hover:text-white hover:bg-white/8',
                isCollapsed ? 'justify-center px-0' : ''
              ]"
              :title="isCollapsed ? 'Pengaturan Identitas & Logo PT' : undefined"
            >
              <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <div v-if="!isCollapsed" class="flex items-center justify-between flex-1 min-w-0">
                <span class="truncate">Identitas &amp; Logo PT</span>
                <span class="text-[9px] font-bold px-1.5 py-0.2 rounded-full bg-amber-500/20 text-amber-300 border border-amber-400/30 shrink-0">
                  PT
                </span>
              </div>
            </Link>
          </div>
        </div>
      </nav>

      <!-- Sidebar Footer (System Status & Desktop Collapse Toggle) -->
      <div class="p-3 border-t border-white/10 bg-[#04102e]/70 text-xs shrink-0">
        <div v-if="!isCollapsed" class="mb-2.5 px-1 space-y-1">
          <div class="flex items-center justify-between text-[11px] text-slate-400 font-medium">
            <span>Versi Sistem</span>
            <span class="font-mono text-slate-200">v2.7 SIAKAD</span>
          </div>
          <div class="flex items-center justify-between text-[11px] text-slate-400 font-medium">
            <span>Status DB</span>
            <span class="text-emerald-300 font-semibold flex items-center gap-1">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Terhubung
            </span>
          </div>
        </div>

        <!-- Desktop Collapse Toggle Button (Hidden on Mobile) -->
        <button
          type="button"
          @click="toggleSidebar"
          :class="[
            'hidden lg:flex items-center rounded-xl p-2 text-slate-300 hover:text-white hover:bg-white/10 transition-all w-full cursor-pointer',
            isCollapsed ? 'justify-center' : 'justify-between px-3'
          ]"
          :title="isCollapsed ? 'Perluas Menu Sidebar' : 'Ciutkan Menu Sidebar (Mode Ringkas)'"
        >
          <div v-if="!isCollapsed" class="flex items-center gap-2 text-xs font-semibold text-slate-200">
            <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
            <span>Ciutkan Menu</span>
          </div>
          <div v-else>
            <svg class="w-5 h-5 text-amber-400 transition-transform hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
            </svg>
          </div>
          <span v-if="!isCollapsed" class="text-[10px] font-mono text-amber-300 bg-white/10 px-1.5 py-0.5 rounded-xl">
            Mini
          </span>
        </button>
      </div>
    </aside>

    <!-- Main Viewport -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-50 dark:bg-slate-950">
      <!-- Top Navbar -->
      <header class="h-16 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 px-4 sm:px-6 flex items-center justify-between shrink-0 z-20">
        <div class="flex items-center gap-2 sm:gap-3 min-w-0">
          <!-- Mobile Hamburger Toggle Button -->
          <button
            type="button"
            @click="mobileMenuOpen = true"
            class="lg:hidden p-2 rounded-xl text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer shrink-0"
            title="Buka Menu Navigasi"
          >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>

          <h1 class="font-black text-[#061844] dark:text-white text-xs sm:text-sm md:text-base tracking-tight truncate">
            <slot name="header">PENJAGA • Penjadwalan &amp; Rekap Jaga Ujian</slot>
          </h1>
          <Link
            v-if="$page.props.auth?.user?.is_superadmin"
            :href="route('periode.index')"
            class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 text-[#061844] dark:text-blue-200 border border-blue-200/80 dark:border-blue-800/60 shrink-0 transition-colors"
            title="Kelola &amp; Ganti Periode Akademik Aktif"
          >
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>T.A. {{ $page.props.active_periode?.nama || '2026/2027 Ganjil' }}</span>
          </Link>
          <div
            v-else
            class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 shrink-0"
            title="Periode Akademik Aktif"
          >
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            <span>T.A. {{ $page.props.active_periode?.nama || '2026/2027 Ganjil' }}</span>
          </div>
        </div>

        <!-- Header Actions -->
        <div class="flex items-center gap-2 shrink-0">
          <!-- Dark Mode Toggle -->
          <button
            type="button"
            @click="toggleDarkMode"
            class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-amber-400 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
            :title="isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'"
          >
            <svg v-if="isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
          </button>

          <!-- Hidden File Input for Excel Upload (Super Admin Only) -->
          <input
            v-if="$page.props.auth?.user?.is_superadmin"
            ref="fileInputRef"
            type="file"
            accept=".xlsx,.xls"
            @change="handleFileUpload"
            class="hidden"
          />

          <!-- Single Compact Dropdown: Aksi Cepat SIAKAD -->
          <div class="relative">
            <button
              type="button"
              @click="showActionMenu = !showActionMenu"
              class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 shadow-xs transition-colors cursor-pointer"
              title="Aksi Unggah Jadwal, Sinkronisasi, dan Ekspor SIAKAD"
            >
              <svg class="w-3.5 h-3.5 text-[#061844] dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
              <span>Aksi SIAKAD</span>
              <svg class="w-3 h-3 text-slate-400 transition-transform" :class="{ 'rotate-180': showActionMenu }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <!-- Backdrop to close dropdown -->
            <div
              v-if="showActionMenu"
              @click="showActionMenu = false"
              class="fixed inset-0 z-30"
            ></div>

            <!-- Dropdown Popover Menu -->
            <div
              v-if="showActionMenu"
              class="absolute right-0 mt-2 w-60 bg-white dark:bg-slate-900 rounded-xl shadow-xl border border-slate-200/80 dark:border-slate-800 py-1.5 z-40 text-xs"
            >
              <div class="px-3 py-1.5 text-[10px] uppercase font-bold text-amber-600 dark:text-amber-400 tracking-widest border-b border-slate-100 dark:border-slate-800 mb-1">
                Aksi Cepat Jadwal
              </div>

              <!-- Upload Excel (Super Admin) -->
              <button
                v-if="$page.props.auth?.user?.is_superadmin"
                type="button"
                @click="showActionMenu = false; fileInputRef.click()"
                :disabled="syncing"
                class="w-full text-left px-3 py-2 flex items-center gap-2.5 text-slate-700 dark:text-slate-200 hover:bg-blue-50/70 dark:hover:bg-slate-800 hover:text-[#061844] dark:hover:text-white transition-colors cursor-pointer"
              >
                <div class="w-7 h-7 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                  </svg>
                </div>
                <div>
                  <div class="font-semibold text-slate-800 dark:text-slate-100">Upload File Jadwal (.xlsx)</div>
                  <div class="text-[10px] text-slate-400">Unggah berkas jadwal kampus baru</div>
                </div>
              </button>

              <!-- Re-sync (Super Admin) -->
              <button
                v-if="$page.props.auth?.user?.is_superadmin"
                type="button"
                @click="showActionMenu = false; triggerSync()"
                :disabled="syncing"
                class="w-full text-left px-3 py-2 flex items-center gap-2.5 text-slate-700 dark:text-slate-200 hover:bg-amber-50/70 dark:hover:bg-slate-800 hover:text-amber-800 dark:hover:text-amber-300 transition-colors cursor-pointer"
              >
                <div class="w-7 h-7 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                  <svg :class="['w-4 h-4', { 'animate-spin': syncing }]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                  </svg>
                </div>
                <div>
                  <div class="font-semibold text-slate-800 dark:text-slate-100">{{ syncing ? 'Memproses Sinkron...' : 'Sinkronkan Ulang' }}</div>
                  <div class="text-[10px] text-slate-400">Pindai ulang berkas jadwal project</div>
                </div>
              </button>

              <div v-if="$page.props.auth?.user?.is_superadmin" class="border-t border-slate-100 dark:border-slate-800 my-1"></div>

              <!-- Download ZIP SIAKAD (Super Admin) -->
              <a
                v-if="$page.props.auth?.user?.is_superadmin"
                :href="route('export.download-all')"
                @click="showActionMenu = false"
                class="w-full text-left px-3 py-2 flex items-center gap-2.5 text-slate-700 dark:text-slate-200 hover:bg-emerald-50/70 dark:hover:bg-slate-800 hover:text-emerald-800 dark:hover:text-emerald-300 transition-colors"
              >
                <div class="w-7 h-7 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                  </svg>
                </div>
                <div>
                  <div class="font-semibold text-slate-800 dark:text-slate-100">Ekspor SIAKAD (.zip)</div>
                  <div class="text-[10px] text-slate-400">Unduh seluruh berkas prodi</div>
                </div>
              </a>

              <!-- Download Single Prodi SIAKAD (Admin Prodi) -->
              <a
                v-else-if="$page.props.auth?.user?.prodi_id"
                :href="route('export.download', $page.props.auth.user.prodi_id)"
                @click="showActionMenu = false"
                class="w-full text-left px-3 py-2 flex items-center gap-2.5 text-slate-700 dark:text-slate-200 hover:bg-emerald-50/70 dark:hover:bg-slate-800 hover:text-emerald-800 dark:hover:text-emerald-300 transition-colors"
              >
                <div class="w-7 h-7 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                  </svg>
                </div>
                <div>
                  <div class="font-semibold text-slate-800 dark:text-slate-100">Ekspor SIAKAD ({{ $page.props.auth.user.prodi?.kode || 'Prodi' }})</div>
                  <div class="text-[10px] text-slate-400">Unduh berkas jadwal Excel siap impor</div>
                </div>
              </a>
            </div>
          </div>

          <!-- User Profile & Logout -->
          <div v-if="$page.props.auth?.user" class="flex items-center gap-2 pl-2 border-l border-slate-200 dark:border-slate-700">
            <div class="flex items-center gap-2">
              <div
                :class="[
                  'w-8 h-8 rounded-xl font-bold text-xs flex items-center justify-center shrink-0 shadow-xs',
                  $page.props.auth.user.is_superadmin ? 'bg-[#061844] text-amber-300 border border-amber-400/40' : 'bg-blue-600 text-white'
                ]"
                :title="$page.props.auth.user.name"
              >
                {{ $page.props.auth.user.name.charAt(0) }}
              </div>
              <div class="hidden xl:block text-left min-w-0">
                <div class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate max-w-[120px] leading-tight">
                  {{ $page.props.auth.user.name }}
                </div>
                <div class="mt-0.5">
                  <span
                    :class="[
                      'text-[9px] font-bold px-1.5 py-0.2 rounded-full',
                      $page.props.auth.user.is_superadmin
                        ? 'bg-amber-50 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30'
                        : 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800'
                    ]"
                  >
                    {{ $page.props.auth.user.is_superadmin ? 'Super Admin' : `Admin ${$page.props.auth.user.prodi?.kode || 'Prodi'}` }}
                  </span>
                </div>
              </div>
            </div>

            <button
              type="button"
              @click="logout"
              class="p-1.5 text-slate-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-colors cursor-pointer"
              title="Keluar dari sistem"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
            </button>
          </div>
        </div>
      </header>

      <!-- Alert Flash Messages -->
      <div v-if="$page.props.flash?.success" class="bg-emerald-50 dark:bg-emerald-950/60 border-b border-emerald-200 dark:border-emerald-800/60 px-6 py-2.5 text-xs text-emerald-800 dark:text-emerald-200 font-medium flex items-center justify-between">
        <div class="flex items-center gap-2">
          <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span>{{ $page.props.flash.success }}</span>
        </div>
      </div>
      <div v-if="$page.props.flash?.error" class="bg-red-50 dark:bg-red-950/60 border-b border-red-200 dark:border-red-800/60 px-6 py-2.5 text-xs text-red-700 dark:text-red-200 font-medium flex items-center justify-between">
        <div class="flex items-center gap-2">
          <svg class="w-4 h-4 text-red-600 dark:text-red-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span>{{ $page.props.flash.error }}</span>
        </div>
      </div>

      <!-- Page Content View -->
      <main class="flex-1 overflow-y-auto p-4 sm:p-6">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

// Desktop Sidebar Collapse state (persisted to localStorage)
const isCollapsed = ref(false);
// Mobile Drawer state
const mobileMenuOpen = ref(false);
// Dark Mode state
const isDark = ref(false);

onMounted(() => {
  const saved = localStorage.getItem('sidebar_collapsed');
  if (saved !== null) {
    isCollapsed.value = saved === 'true';
  }
  isDark.value = document.documentElement.classList.contains('dark');
});

const toggleDarkMode = () => {
  isDark.value = !isDark.value;
  document.documentElement.classList.toggle('dark', isDark.value);
  localStorage.setItem('theme', isDark.value ? 'dark' : 'light');
};

const toggleSidebar = () => {
  isCollapsed.value = !isCollapsed.value;
  localStorage.setItem('sidebar_collapsed', String(isCollapsed.value));
};

const syncing = ref(false);
const fileInputRef = ref(null);
const showActionMenu = ref(false);

const triggerSync = () => {
  syncing.value = true;
  router.post(route('schedules.sync'), {}, {
    onFinish: () => {
      syncing.value = false;
    }
  });
};

const handleFileUpload = (e) => {
  const file = e.target.files[0];
  if (!file) return;

  syncing.value = true;
  const formData = new FormData();
  formData.append('file', file);

  router.post(route('schedules.sync'), formData, {
    forceFormData: true,
    onFinish: () => {
      syncing.value = false;
      if (fileInputRef.value) fileInputRef.value.value = '';
    }
  });
};

const logout = () => {
  if (confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
    router.post(route('logout'));
  }
};
</script>
