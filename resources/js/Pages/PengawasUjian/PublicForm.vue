<template>
  <div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 font-sans flex flex-col">
    <!-- Hero Header (Royal Navy Gradient) -->
    <header class="bg-gradient-to-br from-[#061844] via-[#0a2563] to-[#061844] text-white border-b-2 border-amber-500 py-8 sm:py-10 px-4">
      <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between gap-3 mb-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/10 border border-amber-400/30 flex items-center justify-center text-amber-300 font-black text-sm shrink-0 overflow-hidden p-1">
              <img
                v-if="$page.props.app_setting?.logo_url"
                :src="$page.props.app_setting.logo_url"
                :alt="$page.props.app_setting?.singkatan_pt || 'Logo'"
                class="w-full h-full object-contain"
              />
              <span v-else>PK</span>
            </div>
            <div>
              <div class="text-xs font-black uppercase tracking-wider text-white">
                {{ $page.props.app_setting?.nama_pt || 'Politeknik Krakatau' }}
              </div>
              <div class="text-[11px] text-amber-300 font-semibold">
                {{ activePeriode }}
              </div>
            </div>
          </div>

          <span class="px-3 py-1 rounded-full bg-amber-500 text-[#061844] text-[10px] font-black uppercase tracking-wider shrink-0">
            Form Publik
          </span>
        </div>

        <p class="text-[11px] font-bold uppercase tracking-widest text-amber-400 mb-1">
          PENJAGA • Penjadwalan &amp; Rekap Jaga Ujian
        </p>
        <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
          Form Pencatatan Pengawas Ujian
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 mt-1.5 leading-relaxed">
          Silakan pilih mata kuliah yang Anda awasi dan isi nama pengawas aktual (termasuk jika bertugas sebagai pengawas pengganti).
        </p>
      </div>
    </header>

    <!-- Main Form Container -->
    <main class="flex-1 px-4 -mt-4 pb-12">
      <div class="max-w-2xl mx-auto space-y-4">
        <!-- Success Flash Card -->
        <div
          v-if="$page.props.flash?.success"
          class="bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-300 dark:border-emerald-800 rounded-xl p-4 shadow-md flex items-start gap-3 text-xs text-emerald-900 dark:text-emerald-200"
        >
          <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
          </div>
          <div>
            <div class="font-black text-sm">Berhasil Dicatat!</div>
            <div class="mt-0.5">{{ $page.props.flash.success }}</div>
          </div>
        </div>

        <!-- Form Card -->
        <form
          @submit.prevent="submitForm"
          class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-lg p-5 sm:p-7 space-y-5 text-xs"
        >
          <!-- Step 1: Jenis Ujian & Filter MK -->
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="text-[11px] font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                1. Pilih Jenis Ujian &amp; Mata Kuliah
              </span>
              <!-- Locked UTS / UAS Badge (when opened via QR / parameterized link) -->
              <span
                v-if="isLockedJenis"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-black bg-[#061844] text-amber-300 border border-amber-400/30 shadow-xs"
                title="Jenis ujian dikunci otomatis sesuai QR Code / tautan"
              >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span>UJIAN {{ jenisUjian }}</span>
              </span>
              <!-- UTS / UAS Toggle (only when opened without jenis_ujian param) -->
              <div v-else class="flex items-center bg-slate-100 dark:bg-slate-800 p-1 rounded-xl border border-slate-200 dark:border-slate-700">
                <button
                  type="button"
                  @click="switchJenis('UTS')"
                  :class="[
                    'px-3 py-1 rounded-lg text-xs font-black transition-all cursor-pointer',
                    jenisUjian === 'UTS' ? 'bg-[#061844] text-amber-300 shadow-xs' : 'text-slate-600 dark:text-slate-300'
                  ]"
                >
                  UTS
                </button>
                <button
                  type="button"
                  @click="switchJenis('UAS')"
                  :class="[
                    'px-3 py-1 rounded-lg text-xs font-black transition-all cursor-pointer',
                    jenisUjian === 'UAS' ? 'bg-[#061844] text-amber-300 shadow-xs' : 'text-slate-600 dark:text-slate-300'
                  ]"
                >
                  UAS
                </button>
              </div>
            </div>

            <!-- Quick Filter Prodi & Hari -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
              <div>
                <label class="block font-bold text-slate-600 dark:text-slate-300 mb-1">Filter Program Studi</label>
                <select
                  v-model="filterProdi"
                  class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                >
                  <option value="all">Semua Program Studi</option>
                  <option v-for="p in prodis" :key="p.id" :value="p.id">{{ p.kode }} — {{ p.nama }}</option>
                </select>
              </div>

              <div>
                <label class="block font-bold text-slate-600 dark:text-slate-300 mb-1">Filter Hari Jadwal</label>
                <select
                  v-model="filterHari"
                  class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                >
                  <option value="all">Semua Hari</option>
                  <option value="1">Senin</option>
                  <option value="2">Selasa</option>
                  <option value="3">Rabu</option>
                  <option value="4">Kamis</option>
                  <option value="5">Jum'at</option>
                  <option value="6">Sabtu</option>
                </select>
              </div>
            </div>

            <!-- Live Autosearch Combobox MK -->
            <div class="relative" ref="mkDropdownRef">
              <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">
                Cari &amp; Pilih Mata Kuliah / Kelas <span class="text-red-500">*</span>
              </label>

              <div class="relative">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400 pointer-events-none">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                </span>
                <input
                  v-model="mkSearch"
                  type="text"
                  @focus="mkDropdownOpen = true"
                  @input="mkDropdownOpen = true; mkHighlighted = 0"
                  @keydown.down.prevent="navigateMk(1)"
                  @keydown.up.prevent="navigateMk(-1)"
                  @keydown.enter.prevent="selectHighlightedMk"
                  @keydown.esc.prevent="mkDropdownOpen = false"
                  :placeholder="selectedSession ? `${selectedSession.mata_kuliah} (${selectedSession.nama_kelas})` : 'Ketik nama mata kuliah, kelas, ruang, atau dosen...'"
                  class="w-full pl-10 pr-16 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                />
                <div class="absolute inset-y-0 right-2.5 flex items-center gap-1">
                  <button
                    v-if="mkSearch || form.jadwal_id"
                    type="button"
                    @click="clearMkSelection"
                    class="p-1 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg cursor-pointer"
                    title="Hapus pilihan"
                  >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                  <button
                    type="button"
                    @click="mkDropdownOpen = !mkDropdownOpen"
                    class="p-1 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                  >
                    <svg :class="['w-4 h-4 transition-transform', mkDropdownOpen ? 'rotate-180' : '']" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Live Autosearch Dropdown -->
              <div
                v-if="mkDropdownOpen"
                class="absolute left-0 right-0 top-full mt-1.5 z-40 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700 shadow-2xl max-h-64 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800"
              >
                <div
                  v-for="(s, idx) in filteredSessions"
                  :key="s.jadwal_id"
                  @click="selectMk(s)"
                  :class="[
                    'px-3.5 py-2.5 cursor-pointer transition-colors flex items-start justify-between gap-2',
                    Number(form.jadwal_id) === Number(s.jadwal_id) ? 'bg-blue-50 dark:bg-blue-950/40' : 'hover:bg-slate-50 dark:hover:bg-slate-800',
                    mkHighlighted === idx ? 'bg-slate-100 dark:bg-slate-800/80' : ''
                  ]"
                >
                  <div class="min-w-0">
                    <div class="flex items-center gap-1.5 flex-wrap">
                      <span class="px-1.5 py-0.5 rounded-lg text-[10px] font-bold bg-[#061844] text-amber-300">
                        {{ s.prodi_kode }} · {{ s.nama_kelas }}
                      </span>
                      <span class="font-bold text-slate-900 dark:text-white truncate">{{ s.mata_kuliah }}</span>
                      <span
                        v-if="s.is_joint_class"
                        class="px-1.5 py-0.2 rounded-full text-[9px] font-bold bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300"
                      >
                        Gabungan
                      </span>
                    </div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">
                      {{ s.hari_nama }} {{ s.jam_mulai }}–{{ s.jam_selesai }} · Ruang {{ s.ruangan }} · {{ s.dosen_pengampu }}
                    </div>
                  </div>

                  <span
                    v-if="s.is_recorded"
                    class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 shrink-0"
                  >
                    ✓ {{ s.recorded_p1 }}
                  </span>
                </div>

                <div v-if="filteredSessions.length === 0" class="py-6 text-center text-slate-400 text-xs">
                  Mata kuliah tidak ditemukan untuk kata kunci "{{ mkSearch }}".
                </div>
              </div>
            </div>

            <!-- Selected Session Info Preview -->
            <div v-if="selectedSession" class="p-3.5 rounded-xl bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800/60 space-y-1">
              <div class="flex items-center justify-between gap-2">
                <span class="font-black text-slate-900 dark:text-white">{{ selectedSession.mata_kuliah }}</span>
                <div class="flex items-center gap-1.5 shrink-0">
                  <span
                    v-if="selectedSession.is_joint_class"
                    class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800"
                  >
                    Kelas Gabungan
                  </span>
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#061844] text-amber-300">
                    {{ selectedSession.prodi_kode }} · {{ selectedSession.nama_kelas }}
                  </span>
                </div>
              </div>
              <div class="text-[11px] text-slate-600 dark:text-slate-300">
                Dosen Pengampu: <strong>{{ selectedSession.dosen_pengampu }}</strong>
              </div>
              <div class="text-[11px] text-slate-500 dark:text-slate-400">
                Jadwal: {{ selectedSession.hari_nama }}, {{ selectedSession.jam_mulai }}–{{ selectedSession.jam_selesai }} · Ruang {{ selectedSession.ruangan }}
              </div>
              <div v-if="selectedSession.is_recorded" class="text-[11px] text-amber-700 dark:text-amber-300 font-semibold pt-1">
                ⚠ Sesi ini sebelumnya sudah dicatat oleh: {{ selectedSession.recorded_p1 }}<template v-if="selectedSession.recorded_jumlah_peserta !== null && selectedSession.recorded_jumlah_peserta !== undefined"> ({{ selectedSession.recorded_jumlah_peserta }} peserta hadir)</template> (mengirim ulang akan memperbarui data).
              </div>
            </div>
          </div>

          <hr class="border-slate-100 dark:border-slate-800" />

          <!-- Step 2: Tanggal, Jumlah Peserta & Identitas Pengawas -->
          <div class="space-y-4">
            <span class="block text-[11px] font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400">
              2. Data Pelaksanaan &amp; Pengawas
            </span>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Tanggal Ujian</label>
                <input
                  v-model="form.tanggal_ujian"
                  type="date"
                  class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                />
              </div>

              <div>
                <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">
                  Jumlah Peserta / Mahasiswa Hadir <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.jumlah_peserta"
                  type="number"
                  min="0"
                  max="5000"
                  required
                  placeholder="Contoh: 25"
                  class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                />
                <p v-if="selectedSession && selectedSession.kapasitas > 0" class="text-[10px] text-slate-400 mt-1">
                  Kapasitas / terdaftar kelas: {{ selectedSession.kapasitas }} mahasiswa
                </p>
                <div v-if="form.errors.jumlah_peserta" class="text-[11px] text-red-600 font-semibold mt-1">
                  {{ form.errors.jumlah_peserta }}
                </div>
              </div>
            </div>

            <!-- Pengawas 1 -->
            <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 space-y-3">
              <div class="flex items-center justify-between">
                <span class="font-black text-slate-900 dark:text-white">Pengawas 1 <span class="text-red-500">*</span></span>
                <button
                  v-if="form.pengawas_1_status === 'pengganti'"
                  type="button"
                  @click="p1Manual = !p1Manual; if (p1Manual) form.pengawas_1_dosen_id = null; else form.pengawas_1_nama = '';"
                  class="text-[11px] font-bold text-blue-600 dark:text-amber-400 hover:underline cursor-pointer"
                >
                  {{ p1Manual ? '← Pilih dari Daftar Dosen' : '+ Ketik Nama Staf / Tendik' }}
                </button>
              </div>

              <!-- Status Pengawas 1 -->
              <div class="grid grid-cols-2 gap-2">
                <button
                  type="button"
                  @click="setPengawas1SesuaiJadwal"
                  :class="[
                    'py-2 rounded-xl text-xs font-bold border transition-colors cursor-pointer',
                    form.pengawas_1_status === 'hadir'
                      ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs'
                      : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                  ]"
                >
                  ✓ Sesuai Jadwal
                </button>
                <button
                  type="button"
                  @click="setPengawas1Pengganti"
                  :class="[
                    'py-2 rounded-xl text-xs font-bold border transition-colors cursor-pointer',
                    form.pengawas_1_status === 'pengganti'
                      ? 'bg-amber-500 text-[#061844] border-amber-500 shadow-xs'
                      : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                  ]"
                >
                  ⇄ Pengawas Pengganti
                </button>
              </div>

              <!-- Jika Sesuai Jadwal: Otomatis pakai Dosen Pengampu -->
              <div
                v-if="form.pengawas_1_status === 'hadir'"
                class="p-3 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/60 flex items-center justify-between gap-2"
              >
                <div v-if="selectedSession">
                  <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
                    Otomatis Sesuai Dosen Pengampu
                  </div>
                  <div class="font-bold text-slate-900 dark:text-white mt-0.5">
                    {{ selectedSession.dosen_pengampu }}
                  </div>
                </div>
                <div v-else class="text-[11px] text-slate-500 dark:text-slate-400 italic">
                  Pilih Mata Kuliah di atas terlebih dahulu untuk mengisi nama dosen secara otomatis.
                </div>
              </div>

              <!-- Jika Pengawas Pengganti: Pilih Pengganti -->
              <template v-else>
                <div v-if="!p1Manual">
                  <DosenSelect
                    v-model="form.pengawas_1_dosen_id"
                    :dosens="dosens"
                    placeholder="Cari & pilih nama pengawas pengganti..."
                  />
                </div>
                <div v-else>
                  <input
                    v-model="form.pengawas_1_nama"
                    type="text"
                    placeholder="Ketik nama lengkap pengawas pengganti (Staf / Tendik)..."
                    class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                  />
                </div>
              </template>

              <div v-if="form.errors.pengawas_1_nama" class="text-[11px] text-red-600 font-semibold">
                {{ form.errors.pengawas_1_nama }}
              </div>
            </div>

            <!-- Pengawas 2 (Opsional) -->
            <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 space-y-3">
              <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="checkbox" v-model="enableP2" class="rounded text-[#061844] focus:ring-0" />
                  <span class="font-bold text-slate-800 dark:text-slate-200">Ada Pengawas 2 (Opsional)</span>
                </label>
                <button
                  v-if="enableP2"
                  type="button"
                  @click="p2Manual = !p2Manual; if (p2Manual) form.pengawas_2_dosen_id = null; else form.pengawas_2_nama = '';"
                  class="text-[11px] font-bold text-blue-600 dark:text-amber-400 hover:underline cursor-pointer"
                >
                  {{ p2Manual ? '← Pilih Dosen' : '+ Ketik Nama Staf' }}
                </button>
              </div>

              <template v-if="enableP2">
                <div v-if="!p2Manual">
                  <DosenSelect
                    v-model="form.pengawas_2_dosen_id"
                    :dosens="dosens"
                    placeholder="Cari & pilih pengawas 2..."
                  />
                </div>
                <div v-else>
                  <input
                    v-model="form.pengawas_2_nama"
                    type="text"
                    placeholder="Ketik nama lengkap pengawas 2..."
                    class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                  />
                </div>

                <div class="grid grid-cols-2 gap-2">
                  <button
                    type="button"
                    @click="form.pengawas_2_status = 'hadir'"
                    :class="[
                      'py-1.5 rounded-xl text-[11px] font-bold border transition-colors cursor-pointer',
                      form.pengawas_2_status === 'hadir'
                        ? 'bg-emerald-600 text-white border-emerald-600'
                        : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                    ]"
                  >
                    ✓ Pengawas Utama
                  </button>
                  <button
                    type="button"
                    @click="form.pengawas_2_status = 'pengganti'"
                    :class="[
                      'py-1.5 rounded-xl text-[11px] font-bold border transition-colors cursor-pointer',
                      form.pengawas_2_status === 'pengganti'
                        ? 'bg-amber-500 text-[#061844] border-amber-500'
                        : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                    ]"
                  >
                    ⇄ Pengganti
                  </button>
                </div>
              </template>
            </div>

            <!-- Catatan -->
            <div>
              <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Catatan / Keterangan (Opsional)</label>
              <input
                v-model="form.catatan"
                type="text"
                placeholder="Contoh: Menggantikan Bapak/Ibu X karena dinas luar"
                class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              />
            </div>
          </div>

          <button
            type="submit"
            :disabled="form.processing || !form.jadwal_id"
            class="w-full py-3 px-4 rounded-xl bg-[#061844] hover:bg-[#0a2563] text-white text-xs font-black shadow-md transition-colors disabled:opacity-50 cursor-pointer flex items-center justify-center gap-2"
          >
            <span>{{ form.processing ? 'Menyimpan...' : 'Kirim Pencatatan Pengawas →' }}</span>
          </button>
        </form>
      </div>
    </main>
  </div>
</template>

<script setup>
import DosenSelect from '@/Components/DosenSelect.vue';
import { router, useForm } from '@inertiajs/vue3';
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
  sessions: { type: Array, default: () => [] },
  prodis: { type: Array, default: () => [] },
  dosens: { type: Array, default: () => [] },
  jenisUjian: { type: String, default: 'UTS' },
  isLockedJenis: { type: Boolean, default: false },
  initialJadwalId: { type: [Number, String, null], default: null },
  activePeriode: { type: String, default: '' },
});

const filterProdi = ref('all');
const filterHari = ref('all');
const mkSearch = ref('');
const mkDropdownOpen = ref(false);
const mkHighlighted = ref(-1);
const mkDropdownRef = ref(null);
const p1Manual = ref(false);
const p2Manual = ref(false);
const enableP2 = ref(false);

const todayStr = new Date().toISOString().slice(0, 10);

const form = useForm({
  jadwal_id: null,
  jenis_ujian: props.jenisUjian,
  tanggal_ujian: todayStr,
  jumlah_peserta: '',
  pengawas_1_dosen_id: null,
  pengawas_1_nama: '',
  pengawas_1_status: 'hadir',
  pengawas_2_dosen_id: null,
  pengawas_2_nama: '',
  pengawas_2_status: 'hadir',
  catatan: '',
});

const filteredSessions = computed(() => {
  return props.sessions.filter((s) => {
    if (filterProdi.value !== 'all' && Number(s.prodi_id) !== Number(filterProdi.value)) return false;
    if (filterHari.value !== 'all' && Number(s.hari) !== Number(filterHari.value)) return false;
    if (mkSearch.value.trim()) {
      const q = mkSearch.value.trim().toLowerCase();
      const hay = `${s.mata_kuliah} ${s.nama_kelas} ${s.ruangan} ${s.dosen_pengampu}`.toLowerCase();
      if (!hay.includes(q)) return false;
    }
    return true;
  });
});

const selectedSession = computed(() => {
  if (!form.jadwal_id) return null;
  return props.sessions.find(s => Number(s.jadwal_id) === Number(form.jadwal_id)) || null;
});

watch(() => form.pengawas_1_dosen_id, (newVal) => {
  if (!selectedSession.value || !newVal) return;
  if (selectedSession.value.dosen_pengampu_id && Number(newVal) !== Number(selectedSession.value.dosen_pengampu_id)) {
    form.pengawas_1_status = 'pengganti';
  } else if (selectedSession.value.dosen_pengampu_id && Number(newVal) === Number(selectedSession.value.dosen_pengampu_id)) {
    form.pengawas_1_status = 'hadir';
  }
});

const switchJenis = (jenis) => {
  router.get(route('pengawas-ujian.public'), { jenis_ujian: jenis }, { preserveState: false });
};

const applyScheduledPengawas = (s) => {
  if (!s) return;
  form.pengawas_1_status = 'hadir';
  if (s.dosen_pengampu_id) {
    p1Manual.value = false;
    form.pengawas_1_dosen_id = s.dosen_pengampu_id;
    form.pengawas_1_nama = '';
  } else {
    p1Manual.value = true;
    form.pengawas_1_dosen_id = null;
    form.pengawas_1_nama = s.dosen_pengampu !== '-' ? s.dosen_pengampu : '';
  }
};

const setPengawas1SesuaiJadwal = () => {
  form.pengawas_1_status = 'hadir';
  if (selectedSession.value) {
    applyScheduledPengawas(selectedSession.value);
  }
};

const setPengawas1Pengganti = () => {
  form.pengawas_1_status = 'pengganti';
  if (selectedSession.value && Number(form.pengawas_1_dosen_id) === Number(selectedSession.value.dosen_pengampu_id)) {
    form.pengawas_1_dosen_id = null;
    form.pengawas_1_nama = '';
  }
};

const selectMk = (s) => {
  form.jadwal_id = s.jadwal_id;
  mkSearch.value = `${s.mata_kuliah} (${s.prodi_kode} · ${s.nama_kelas})`;
  mkDropdownOpen.value = false;
  mkHighlighted.value = -1;
  form.jumlah_peserta = s.recorded_jumlah_peserta ?? '';
  form.tanggal_ujian = s.recorded_tanggal_ujian || todayStr;
  form.catatan = s.recorded_catatan || '';
  applyScheduledPengawas(s);
};

const clearMkSelection = () => {
  form.jadwal_id = null;
  mkSearch.value = '';
  form.jumlah_peserta = '';
  form.catatan = '';
  form.pengawas_1_dosen_id = null;
  form.pengawas_1_nama = '';
  form.pengawas_1_status = 'hadir';
  mkDropdownOpen.value = true;
};

const navigateMk = (dir) => {
  if (!mkDropdownOpen.value) mkDropdownOpen.value = true;
  const max = filteredSessions.value.length - 1;
  if (max < 0) return;
  mkHighlighted.value += dir;
  if (mkHighlighted.value < 0) mkHighlighted.value = 0;
  if (mkHighlighted.value > max) mkHighlighted.value = max;
};

const selectHighlightedMk = () => {
  if (mkHighlighted.value >= 0 && mkHighlighted.value < filteredSessions.value.length) {
    selectMk(filteredSessions.value[mkHighlighted.value]);
  }
};

const handleOutsideMkClick = (e) => {
  if (mkDropdownRef.value && !mkDropdownRef.value.contains(e.target)) {
    mkDropdownOpen.value = false;
  }
};

onMounted(() => {
  document.addEventListener('click', handleOutsideMkClick);
  if (props.initialJadwalId) {
    const found = props.sessions.find(s => Number(s.jadwal_id) === Number(props.initialJadwalId));
    if (found) {
      selectMk(found);
    }
  }
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleOutsideMkClick);
});

const submitForm = () => {
  if (!enableP2.value) {
    form.pengawas_2_dosen_id = null;
    form.pengawas_2_nama = '';
  }
  form.post(route('pengawas-ujian.public.store'), {
    preserveScroll: true,
    onSuccess: () => {
      form.jadwal_id = null;
      mkSearch.value = '';
      form.jumlah_peserta = '';
      form.catatan = '';
    },
  });
};
</script>
