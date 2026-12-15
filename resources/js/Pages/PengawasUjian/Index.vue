<template>
  <AppLayout>
    <template #header>
      <div class="flex items-center gap-2">
        <span>Pencatatan &amp; Rekap Pengawas Ujian</span>
        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-500 text-[#061844]">
          {{ jenisUjian }}
        </span>
      </div>
    </template>

    <div class="space-y-5 max-w-[1400px] mx-auto">
      <!-- Top Switcher: UTS/UAS & Tab (Pencatatan vs Rekap) -->
      <div class="bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs border-l-4 border-l-[#061844] dark:border-l-amber-400 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
          <!-- Jenis Ujian Switcher -->
          <div class="flex items-center bg-slate-100 dark:bg-slate-800 p-1 rounded-xl border border-slate-200 dark:border-slate-700">
            <button
              type="button"
              @click="switchJenis('UTS')"
              :class="[
                'px-3.5 py-1.5 rounded-xl text-xs font-black transition-all cursor-pointer flex items-center gap-1.5',
                jenisUjian === 'UTS' ? 'bg-[#061844] text-amber-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
              ]"
            >
              <span>UTS</span>
              <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono bg-white/15">{{ utsCount }}</span>
            </button>
            <button
              type="button"
              @click="switchJenis('UAS')"
              :class="[
                'px-3.5 py-1.5 rounded-xl text-xs font-black transition-all cursor-pointer flex items-center gap-1.5',
                jenisUjian === 'UAS' ? 'bg-[#061844] text-amber-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
              ]"
            >
              <span>UAS</span>
              <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono bg-white/15">{{ uasCount }}</span>
            </button>
          </div>

          <!-- View Tab Switcher -->
          <div class="flex items-center bg-slate-100 dark:bg-slate-800 p-1 rounded-xl border border-slate-200 dark:border-slate-700">
            <button
              type="button"
              @click="activeTab = 'pencatatan'"
              :class="[
                'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer',
                activeTab === 'pencatatan' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
              ]"
            >
              1. Form Pencatatan per MK
            </button>
            <button
              type="button"
              @click="activeTab = 'rekap'"
              :class="[
                'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center gap-1.5',
                activeTab === 'rekap' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
              ]"
            >
              <span>2. Rekap Pengawas &amp; Honor</span>
              <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono bg-white/20">
                {{ rekap.length }}
              </span>
            </button>
          </div>
        </div>

        <div class="flex items-center gap-2 justify-end flex-wrap">
          <button
            type="button"
            @click="copyPublicLink"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-300 transition-colors cursor-pointer"
            title="Salin tautan form publik untuk dibagikan ke grup pengawas"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
            </svg>
            <span>{{ linkCopied ? '✓ Link Tersalin' : 'Salin Link Form Publik' }}</span>
          </button>

          <a
            :href="route('pengawas-ujian.public', { jenis_ujian: jenisUjian })"
            target="_blank"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors"
            title="Buka halaman form publik di tab baru"
          >
            <span>Buka Form Publik ↗</span>
          </a>

          <a
            :href="route('pengawas-ujian.export', { jenis_ujian: jenisUjian, tarif: tarifPerSesi })"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition-colors"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            <span>Ekspor Rekap (.csv)</span>
          </a>
        </div>
      </div>

      <!-- KPI Summary Row -->
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3">
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-xs">
          <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Sesi MK ({{ jenisUjian }})</div>
          <div class="text-2xl font-black text-slate-900 dark:text-white mt-1 font-mono">{{ sessions.length }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-emerald-200 dark:border-emerald-800/60 p-4 shadow-xs">
          <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Sudah Dicatat</div>
          <div class="text-2xl font-black text-emerald-700 dark:text-emerald-300 mt-1 font-mono">{{ recordedCount }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-amber-200 dark:border-amber-800/60 p-4 shadow-xs">
          <div class="text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">Ada Pengawas Pengganti</div>
          <div class="text-2xl font-black text-amber-700 dark:text-amber-300 mt-1 font-mono">{{ substituteCount }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-xs">
          <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Belum Dicatat</div>
          <div class="text-2xl font-black text-red-600 dark:text-red-400 mt-1 font-mono">{{ sessions.length - recordedCount }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-blue-200 dark:border-blue-800/60 p-4 shadow-xs col-span-2 md:col-span-1">
          <div class="text-[11px] font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Total Peserta Hadir</div>
          <div class="flex items-baseline gap-2 mt-1">
            <span class="text-2xl font-black text-blue-700 dark:text-blue-300 font-mono">{{ totalPesertaHadir }}</span>
            <span class="text-[11px] text-slate-400">mhs ({{ pesertaRecordedCount }} sesi)</span>
          </div>
        </div>
      </div>

      <!-- ======================================================== -->
      <!-- TAB 1: FORM PENCATATAN PENGAWAS PER MK                   -->
      <!-- ======================================================== -->
      <template v-if="activeTab === 'pencatatan'">
        <!-- Filters Bar -->
        <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs flex flex-wrap items-center gap-2.5">
          <div class="relative flex-1 min-w-[200px]">
            <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </span>
            <input
              v-model="search"
              type="text"
              placeholder="Cari mata kuliah, kelas, dosen, atau nama pengawas..."
              class="w-full pl-8 pr-3 py-2 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
            />
          </div>

          <select
            v-model="filterProdi"
            class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
          >
            <option value="all">Semua Prodi</option>
            <option v-for="p in prodis" :key="p.id" :value="p.id">{{ p.kode }} — {{ p.nama }}</option>
          </select>

          <select
            v-model="filterHari"
            class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
          >
            <option value="all">Semua Hari</option>
            <option value="1">Senin</option>
            <option value="2">Selasa</option>
            <option value="3">Rabu</option>
            <option value="4">Kamis</option>
            <option value="5">Jum'at</option>
            <option value="6">Sabtu</option>
          </select>

          <select
            v-model="filterRecordStatus"
            class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
          >
            <option value="all">Semua Status</option>
            <option value="unrecorded">Belum Dicatat</option>
            <option value="recorded">Sudah Dicatat</option>
            <option value="substitute">Ada Pengganti</option>
          </select>
        </div>

        <!-- Sessions Table -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300">
              <thead class="exec-thead text-[11px] font-bold uppercase tracking-wider">
                <tr>
                  <th class="py-3 px-4">Hari &amp; Ruang</th>
                  <th class="py-3 px-4">Mata Kuliah &amp; Kelas</th>
                  <th class="py-3 px-4">Dosen Pengampu (Jadwal)</th>
                  <th class="py-3 px-4">Pengawas Aktual ({{ jenisUjian }})</th>
                  <th class="py-3 px-4 text-center whitespace-nowrap">Peserta Hadir</th>
                  <th class="py-3 px-4 text-right w-56">Aksi Pencatatan</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <tr
                  v-for="s in filteredSessions"
                  :key="s.jadwal_id"
                  :class="[
                    'hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition-colors',
                    s.is_recorded && (s.record?.pengawas_1_status === 'pengganti' || s.record?.pengawas_2_status === 'pengganti')
                      ? 'bg-amber-50/30 dark:bg-amber-950/15'
                      : ''
                  ]"
                >
                  <td class="py-3 px-4 whitespace-nowrap">
                    <div class="font-bold text-slate-900 dark:text-white">{{ s.hari_nama }}</div>
                    <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400">{{ s.jam_mulai }} – {{ s.jam_selesai }}</div>
                    <div class="text-[10px] font-semibold text-blue-600 dark:text-amber-400 mt-0.5">{{ s.ruangan }}</div>
                  </td>

                  <td class="py-3 px-4">
                    <div class="flex items-center gap-1.5 flex-wrap">
                      <span class="font-mono text-[10px] font-bold px-1.5 py-0.5 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200">
                        {{ s.prodi_kode }}
                      </span>
                      <span class="font-bold text-slate-900 dark:text-white">{{ s.mata_kuliah }}</span>
                      <span
                        v-if="s.is_joint_class"
                        class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800"
                        :title="(s.joint_class_info || []).join(' | ')"
                      >
                        Gabungan
                      </span>
                    </div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                      Kelas: <strong class="text-slate-700 dark:text-slate-300">{{ s.nama_kelas }}</strong> · Sem. {{ s.semester }}
                    </div>
                  </td>

                  <td class="py-3 px-4">
                    <div class="font-medium text-slate-800 dark:text-slate-200">{{ s.dosen_pengampu }}</div>
                  </td>

                  <td class="py-3 px-4">
                    <div v-if="s.is_recorded && s.record" class="space-y-1">
                      <div class="flex items-center gap-1.5 flex-wrap">
                        <span
                          :class="[
                            'px-2 py-0.5 rounded-full text-[10px] font-bold border',
                            s.record.pengawas_1_status === 'pengganti'
                              ? 'bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 border-amber-300 dark:border-amber-700'
                              : 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 border-emerald-300 dark:border-emerald-700'
                          ]"
                        >
                          {{ s.record.pengawas_1_status === 'pengganti' ? 'Pengganti' : 'Hadir' }}
                        </span>
                        <span class="font-bold text-slate-900 dark:text-white">{{ s.record.pengawas_1_nama }}</span>
                      </div>

                      <div v-if="s.record.pengawas_2_nama" class="flex items-center gap-1.5 flex-wrap">
                        <span
                          :class="[
                            'px-2 py-0.5 rounded-full text-[10px] font-bold border',
                            s.record.pengawas_2_status === 'pengganti'
                              ? 'bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 border-amber-300 dark:border-amber-700'
                              : 'bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 border-blue-300 dark:border-blue-700'
                          ]"
                        >
                          P2: {{ s.record.pengawas_2_status === 'pengganti' ? 'Pengganti' : 'Hadir' }}
                        </span>
                        <span class="font-semibold text-slate-700 dark:text-slate-300">{{ s.record.pengawas_2_nama }}</span>
                      </div>

                      <div v-if="s.record.tanggal_ujian || s.record.catatan" class="text-[10px] text-slate-400">
                        <span v-if="s.record.tanggal_ujian" class="font-mono mr-2">📅 {{ s.record.tanggal_ujian }}</span>
                        <span v-if="s.record.catatan" class="italic">"{{ s.record.catatan }}"</span>
                      </div>
                    </div>

                    <span v-else class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                      Belum dicatat
                    </span>
                  </td>

                  <td class="py-3 px-4 text-center whitespace-nowrap">
                    <span
                      v-if="s.is_recorded && s.record && s.record.jumlah_peserta !== null && s.record.jumlah_peserta !== undefined"
                      class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-mono font-bold bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800"
                    >
                      {{ s.record.jumlah_peserta }} mhs
                    </span>
                    <span
                      v-else-if="s.is_recorded"
                      class="text-[11px] text-slate-400 italic"
                    >
                      Belum diisi
                    </span>
                    <span v-else class="text-slate-300 dark:text-slate-600">—</span>
                  </td>

                  <td class="py-3 px-4 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1.5">
                      <button
                        v-if="!s.is_recorded && s.dosen_pengampu_id"
                        type="button"
                        @click="quickMarkHadir(s)"
                        class="px-2.5 py-1.5 rounded-xl text-[11px] font-bold bg-emerald-50 dark:bg-emerald-900/30 hover:bg-emerald-100 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 transition-colors cursor-pointer"
                        title="Catat 1-klik: Dosen Pengampu hadir mengawas sesuai jadwal"
                      >
                        ✓ Sesuai Jadwal
                      </button>
                      <button
                        type="button"
                        @click="openModal(s)"
                        :class="[
                          'px-3 py-1.5 rounded-xl text-[11px] font-bold transition-colors cursor-pointer',
                          s.is_recorded
                            ? 'bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700'
                            : 'bg-[#061844] hover:bg-[#0a2563] text-white shadow-xs'
                        ]"
                      >
                        {{ s.is_recorded ? 'Ubah / Ganti' : 'Isi Pengawas' }}
                      </button>
                    </div>
                  </td>
                </tr>

                <tr v-if="filteredSessions.length === 0">
                  <td colspan="6" class="py-12 text-center text-slate-400 text-xs">
                    Tidak ada sesi mata kuliah yang sesuai filter.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </template>

      <!-- ======================================================== -->
      <!-- TAB 2: REKAP PENGAWAS & PERHITUNGAN HONOR                -->
      <!-- ======================================================== -->
      <template v-else>
        <!-- Tarif Settings Bar -->
        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex items-center gap-3 flex-wrap">
            <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Tarif Honor per Sesi (Rp):</label>
            <input
              v-model.number="tarifPerSesi"
              type="number"
              min="0"
              step="5000"
              placeholder="Contoh: 50000"
              class="w-44 px-3.5 py-2 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
            />
            <span class="text-[11px] text-slate-400">Otomatis menghitung total honor di tabel &amp; file ekspor CSV.</span>
          </div>

          <div class="text-right">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Estimasi Total Honor ({{ jenisUjian }})</div>
            <div class="text-lg font-black text-[#061844] dark:text-amber-400 font-mono">
              {{ formatRupiah(totalHonorAll) }}
            </div>
          </div>
        </div>

        <!-- Recap Table -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300">
              <thead class="exec-thead text-[11px] font-bold uppercase tracking-wider">
                <tr>
                  <th class="py-3 px-4 w-10 text-center">No</th>
                  <th class="py-3 px-4">Nama Pengawas</th>
                  <th class="py-3 px-4 text-center">Sesi Utama</th>
                  <th class="py-3 px-4 text-center">Sesi Pengganti</th>
                  <th class="py-3 px-4 text-center">Total Sesi Dibayar</th>
                  <th class="py-3 px-4 text-center">Peserta Hadir</th>
                  <th class="py-3 px-4 text-right">Total Honor</th>
                  <th class="py-3 px-4 text-center w-24">Rincian</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <template v-for="(r, idx) in rekap" :key="r.key">
                  <tr
                    @click="toggleExpand(r.key)"
                    class="cursor-pointer hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition-colors"
                  >
                    <td class="py-3 px-4 text-center font-mono text-slate-400">{{ idx + 1 }}</td>
                    <td class="py-3 px-4">
                      <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-900 dark:text-white">{{ r.nama }}</span>
                        <span
                          v-if="r.is_eksternal"
                          class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800"
                        >
                          Staf / Non-Dosen
                        </span>
                      </div>
                    </td>
                    <td class="py-3 px-4 text-center font-mono font-semibold text-emerald-600 dark:text-emerald-400">
                      {{ r.sesi_utama }}
                    </td>
                    <td class="py-3 px-4 text-center font-mono font-semibold text-amber-600 dark:text-amber-400">
                      {{ r.sesi_pengganti }}
                    </td>
                    <td class="py-3 px-4 text-center">
                      <span class="px-2.5 py-0.5 rounded-full font-mono font-black text-xs bg-[#061844] text-amber-300">
                        {{ r.total_hadir }} sesi
                      </span>
                    </td>
                    <td class="py-3 px-4 text-center whitespace-nowrap">
                      <span
                        v-if="r.peserta_tercatat > 0"
                        class="px-2.5 py-0.5 rounded-full font-mono font-bold text-[11px] bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800"
                      >
                        {{ r.total_peserta }} mhs
                      </span>
                      <span v-else class="text-slate-400">—</span>
                    </td>
                    <td class="py-3 px-4 text-right font-mono font-bold text-slate-900 dark:text-white">
                      {{ formatRupiah(r.total_hadir * (tarifPerSesi || 0)) }}
                    </td>
                    <td class="py-3 px-4 text-center">
                      <button
                        type="button"
                        @click.stop="toggleExpand(r.key)"
                        class="px-2.5 py-1 rounded-xl text-[11px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 cursor-pointer"
                      >
                        {{ expandedKeys.includes(r.key) ? '▲ Tutup' : '▼ Lihat' }}
                      </button>
                    </td>
                  </tr>

                  <!-- Expanded Details -->
                  <tr v-if="expandedKeys.includes(r.key)">
                    <td colspan="8" class="bg-slate-50/70 dark:bg-slate-950/50 px-6 py-3">
                      <div class="space-y-1.5">
                        <div
                          v-for="(item, iIdx) in r.items"
                          :key="iIdx"
                          class="flex flex-wrap items-center justify-between gap-2 p-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 text-[11px]"
                        >
                          <div class="flex items-center gap-2.5 min-w-0">
                            <span
                              :class="[
                                'px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0',
                                item.status === 'pengganti'
                                  ? 'bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300'
                                  : 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300'
                              ]"
                            >
                              {{ item.status === 'pengganti' ? 'Pengganti' : 'Utama' }} ({{ item.posisi }})
                            </span>
                            <div class="min-w-0">
                              <span class="font-bold text-slate-900 dark:text-white">{{ item.mata_kuliah }}</span>
                              <span class="text-slate-400 ml-1.5">[{{ item.nama_kelas }}]</span>
                              <span
                                v-if="item.is_joint_class"
                                class="ml-1.5 px-1.5 py-0.2 rounded-full text-[9px] font-bold bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300"
                              >
                                Gabungan (1 Sesi)
                              </span>
                              <div v-if="item.menggantikan" class="text-[10px] text-amber-700 dark:text-amber-400 font-semibold mt-0.5">
                                ↳ Menggantikan: {{ item.menggantikan }}
                                <span v-if="item.catatan" class="text-slate-400 font-normal">({{ item.catatan }})</span>
                              </div>
                            </div>
                          </div>

                          <div class="text-right font-mono text-[10px] text-slate-500 dark:text-slate-400 shrink-0 flex items-center gap-2">
                            <span
                              v-if="item.jumlah_peserta !== null && item.jumlah_peserta !== undefined"
                              class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800"
                            >
                              {{ item.jumlah_peserta }} mhs
                            </span>
                            <span>
                              <span>{{ item.tanggal_ujian || item.hari_nama }}</span> ·
                              <span>{{ item.jam_mulai }}–{{ item.jam_selesai }}</span> ·
                              <span class="font-bold text-slate-700 dark:text-slate-200">{{ item.ruangan }}</span>
                            </span>
                          </div>
                        </div>
                      </div>
                    </td>
                  </tr>
                </template>

                <tr v-if="rekap.length === 0">
                  <td colspan="8" class="py-12 text-center text-slate-400 text-xs">
                    Belum ada pengawas yang dicatat pada {{ jenisUjian }}. Silakan isi pada tab <strong>Form Pencatatan per MK</strong>.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </template>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL FORM PENCATATAN PENGAWAS PER MK                    -->
    <!-- ======================================================== -->
    <div v-if="showModal && activeSession" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
      <div class="bg-white dark:bg-slate-900 rounded-xl max-w-lg w-full p-6 shadow-2xl border border-slate-200/80 dark:border-slate-800">
        <!-- Modal Header -->
        <div class="flex items-start justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400">
              Form Pencatatan Pengawas {{ jenisUjian }}
            </p>
            <h3 class="text-base font-black text-slate-900 dark:text-white mt-0.5">
              {{ activeSession.mata_kuliah }}
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              {{ activeSession.prodi_kode }} · {{ activeSession.nama_kelas }} · {{ activeSession.hari_nama }} ({{ activeSession.jam_mulai }}–{{ activeSession.jam_selesai }}) · {{ activeSession.ruangan }}
            </p>
          </div>
          <button @click="showModal = false" class="text-slate-400 hover:text-slate-700 dark:hover:text-white text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitForm" class="mt-4 space-y-4 text-xs">
          <!-- Info Dosen Pengampu -->
          <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <div>
              <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Dosen Pengampu di Jadwal</div>
              <div class="font-bold text-slate-800 dark:text-slate-100 mt-0.5">{{ activeSession.dosen_pengampu }}</div>
            </div>
            <button
              v-if="activeSession.dosen_pengampu_id"
              type="button"
              @click="resetToScheduledDosen"
              class="px-2.5 py-1 rounded-xl text-[10px] font-bold bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 hover:bg-blue-100 cursor-pointer"
            >
              Pakai Pengampu
            </button>
          </div>

          <!-- Tanggal Ujian & Jumlah Peserta -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Tanggal Ujian (Opsional)</label>
              <input
                v-model="form.tanggal_ujian"
                type="date"
                class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              />
            </div>

            <div>
              <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Jumlah Peserta Hadir</label>
              <input
                v-model="form.jumlah_peserta"
                type="number"
                min="0"
                max="5000"
                placeholder="Contoh: 25"
                class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              />
              <p v-if="activeSession.kapasitas > 0" class="text-[10px] text-slate-400 mt-1">
                Kapasitas / terdaftar: {{ activeSession.kapasitas }} mhs
              </p>
              <div v-if="form.errors.jumlah_peserta" class="text-[11px] text-red-600 font-semibold mt-1">
                {{ form.errors.jumlah_peserta }}
              </div>
            </div>
          </div>

          <!-- PENGAWAS 1 -->
          <div class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 space-y-3">
            <div class="flex items-center justify-between">
              <span class="font-black text-slate-900 dark:text-white uppercase tracking-wider text-[11px]">Pengawas 1 (Wajib)</span>
              <button
                type="button"
                @click="p1Manual = !p1Manual; if (p1Manual) form.pengawas_1_dosen_id = null; else form.pengawas_1_nama = '';"
                class="text-[11px] font-bold text-blue-600 dark:text-amber-400 hover:underline cursor-pointer"
              >
                {{ p1Manual ? '← Pilih dari Daftar Dosen' : '+ Ketik Nama Staf/Tendik' }}
              </button>
            </div>

            <div v-if="!p1Manual">
              <DosenSelect
                v-model="form.pengawas_1_dosen_id"
                :dosens="dosens"
                placeholder="Cari & pilih dosen pengawas..."
              />
            </div>
            <div v-else>
              <input
                v-model="form.pengawas_1_nama"
                type="text"
                placeholder="Ketik nama lengkap pengawas (Staf / Tendik / Luar)..."
                class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
              />
            </div>

            <!-- Status Pengawas 1 -->
            <div class="flex items-center gap-2 pt-1">
              <button
                type="button"
                @click="form.pengawas_1_status = 'hadir'"
                :class="[
                  'flex-1 py-2 rounded-xl text-xs font-bold border transition-colors cursor-pointer',
                  form.pengawas_1_status === 'hadir'
                    ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs'
                    : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                ]"
              >
                ✓ Sesuai Jadwal (Hadir)
              </button>
              <button
                type="button"
                @click="form.pengawas_1_status = 'pengganti'"
                :class="[
                  'flex-1 py-2 rounded-xl text-xs font-bold border transition-colors cursor-pointer',
                  form.pengawas_1_status === 'pengganti'
                    ? 'bg-amber-500 text-[#061844] border-amber-500 shadow-xs'
                    : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                ]"
              >
                ⇄ Pengawas Pengganti
              </button>
            </div>
          </div>

          <!-- PENGAWAS 2 (OPSIONAL) -->
          <div class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 space-y-3">
            <div class="flex items-center justify-between">
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" v-model="enableP2" class="rounded text-[#061844] focus:ring-0" />
                <span class="font-bold text-slate-800 dark:text-slate-200 text-[11px] uppercase tracking-wider">Tambah Pengawas 2 (Opsional)</span>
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
                  placeholder="Ketik nama pengawas 2..."
                  class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                />
              </div>

              <div class="flex items-center gap-2">
                <button
                  type="button"
                  @click="form.pengawas_2_status = 'hadir'"
                  :class="[
                    'flex-1 py-1.5 rounded-xl text-[11px] font-bold border transition-colors cursor-pointer',
                    form.pengawas_2_status === 'hadir'
                      ? 'bg-emerald-600 text-white border-emerald-600'
                      : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                  ]"
                >
                  ✓ Hadir Utama
                </button>
                <button
                  type="button"
                  @click="form.pengawas_2_status = 'pengganti'"
                  :class="[
                    'flex-1 py-1.5 rounded-xl text-[11px] font-bold border transition-colors cursor-pointer',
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
            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Catatan / Alasan Penggantian (Opsional)</label>
            <input
              v-model="form.catatan"
              type="text"
              placeholder="Contoh: Menggantikan dosen pengampu karena dinas luar"
              class="w-full px-3.5 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
            />
          </div>

          <!-- Footer Actions -->
          <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
            <button
              v-if="activeSession.is_recorded && activeSession.record"
              type="button"
              @click="deleteRecord(activeSession.record.id)"
              class="px-3 py-2 rounded-xl text-xs font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors cursor-pointer"
            >
              Hapus Catatan
            </button>
            <div v-else></div>

            <div class="flex items-center gap-2">
              <button
                type="button"
                @click="showModal = false"
                class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 font-bold cursor-pointer"
              >
                Batal
              </button>
              <button
                type="submit"
                :disabled="form.processing"
                class="px-5 py-2.5 rounded-xl bg-[#061844] hover:bg-[#0a2563] text-white font-bold shadow-xs cursor-pointer disabled:opacity-50"
              >
                {{ form.processing ? 'Menyimpan...' : 'Simpan Pencatatan' }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import DosenSelect from '@/Components/DosenSelect.vue';
import { router, useForm } from '@inertiajs/vue3';
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
  sessions: { type: Array, default: () => [] },
  rekap: { type: Array, default: () => [] },
  prodis: { type: Array, default: () => [] },
  dosens: { type: Array, default: () => [] },
  jenisUjian: { type: String, default: 'UTS' },
  utsCount: { type: Number, default: 0 },
  uasCount: { type: Number, default: 0 },
  activePeriode: { type: String, default: '' },
  filters: { type: Object, default: () => ({}) },
});

const activeTab = ref('pencatatan'); // 'pencatatan' | 'rekap'
const search = ref('');
const filterProdi = ref(props.filters?.prodi_id && props.filters.prodi_id !== 'all' ? Number(props.filters.prodi_id) : 'all');
const filterHari = ref('all');
const filterRecordStatus = ref('all');
const expandedKeys = ref([]);

const tarifPerSesi = ref(50000);

onMounted(() => {
  try {
    const saved = localStorage.getItem('pengawas_tarif_sesi');
    if (saved !== null) tarifPerSesi.value = Number(saved);
  } catch (e) {}
});

watch(tarifPerSesi, (val) => {
  try {
    localStorage.setItem('pengawas_tarif_sesi', String(val || 0));
  } catch (e) {}
});

const recordedCount = computed(() => props.sessions.filter(s => s.is_recorded).length);
const substituteCount = computed(() => props.sessions.filter(s => s.is_recorded && (s.record?.pengawas_1_status === 'pengganti' || s.record?.pengawas_2_status === 'pengganti')).length);
const pesertaRecordedCount = computed(() => props.sessions.filter(s => s.is_recorded && s.record?.jumlah_peserta !== null && s.record?.jumlah_peserta !== undefined).length);
const totalPesertaHadir = computed(() => props.sessions.reduce((acc, s) => {
  const val = s.record?.jumlah_peserta;
  return acc + (val !== null && val !== undefined ? Number(val) : 0);
}, 0));
const totalHonorAll = computed(() => props.rekap.reduce((acc, r) => acc + (r.total_hadir * (tarifPerSesi.value || 0)), 0));

const filteredSessions = computed(() => {
  return props.sessions.filter((s) => {
    if (filterProdi.value !== 'all' && Number(s.prodi_id) !== Number(filterProdi.value)) return false;
    if (filterHari.value !== 'all' && Number(s.hari) !== Number(filterHari.value)) return false;
    if (filterRecordStatus.value === 'recorded' && !s.is_recorded) return false;
    if (filterRecordStatus.value === 'unrecorded' && s.is_recorded) return false;
    if (filterRecordStatus.value === 'substitute' && !(s.is_recorded && (s.record?.pengawas_1_status === 'pengganti' || s.record?.pengawas_2_status === 'pengganti'))) return false;

    if (search.value.trim()) {
      const q = search.value.trim().toLowerCase();
      const hay = `${s.mata_kuliah} ${s.nama_kelas} ${s.dosen_pengampu} ${s.record?.pengawas_1_nama || ''} ${s.record?.pengawas_2_nama || ''} ${s.ruangan}`.toLowerCase();
      if (!hay.includes(q)) return false;
    }
    return true;
  });
});

const switchJenis = (jenis) => {
  router.get(route('pengawas-ujian.index'), { jenis_ujian: jenis }, { preserveState: false });
};

const toggleExpand = (key) => {
  const idx = expandedKeys.value.indexOf(key);
  if (idx > -1) expandedKeys.value.splice(idx, 1);
  else expandedKeys.value.push(key);
};

// Modal & Form State
const showModal = ref(false);
const activeSession = ref(null);
const p1Manual = ref(false);
const p2Manual = ref(false);
const enableP2 = ref(false);

const form = useForm({
  jadwal_id: null,
  jenis_ujian: props.jenisUjian,
  tanggal_ujian: '',
  jumlah_peserta: '',
  pengawas_1_dosen_id: null,
  pengawas_1_nama: '',
  pengawas_1_status: 'hadir',
  pengawas_2_dosen_id: null,
  pengawas_2_nama: '',
  pengawas_2_status: 'hadir',
  catatan: '',
});

// Auto-detect status if Pengawas 1 changes away from scheduled lecturer
watch(() => form.pengawas_1_dosen_id, (newVal) => {
  if (!activeSession.value || !newVal) return;
  if (activeSession.value.dosen_pengampu_id && Number(newVal) !== Number(activeSession.value.dosen_pengampu_id)) {
    form.pengawas_1_status = 'pengganti';
  }
});

const openModal = (s) => {
  activeSession.value = s;
  form.jadwal_id = s.jadwal_id;
  form.jenis_ujian = props.jenisUjian;

  if (s.is_recorded && s.record) {
    form.tanggal_ujian = s.record.tanggal_ujian || '';
    form.jumlah_peserta = s.record.jumlah_peserta ?? '';
    form.pengawas_1_dosen_id = s.record.pengawas_1_dosen_id;
    form.pengawas_1_nama = s.record.pengawas_1_dosen_id ? '' : (s.record.pengawas_1_nama || '');
    form.pengawas_1_status = s.record.pengawas_1_status || 'hadir';
    p1Manual.value = !s.record.pengawas_1_dosen_id && Boolean(s.record.pengawas_1_nama);

    const hasP2 = Boolean(s.record.pengawas_2_nama || s.record.pengawas_2_dosen_id);
    enableP2.value = hasP2;
    form.pengawas_2_dosen_id = s.record.pengawas_2_dosen_id;
    form.pengawas_2_nama = s.record.pengawas_2_dosen_id ? '' : (s.record.pengawas_2_nama || '');
    form.pengawas_2_status = s.record.pengawas_2_status || 'hadir';
    p2Manual.value = !s.record.pengawas_2_dosen_id && Boolean(s.record.pengawas_2_nama);

    form.catatan = s.record.catatan || '';
  } else {
    form.tanggal_ujian = '';
    form.jumlah_peserta = '';
    form.pengawas_1_dosen_id = s.dosen_pengampu_id || null;
    form.pengawas_1_nama = s.dosen_pengampu_id ? '' : (s.dosen_pengampu !== '-' ? s.dosen_pengampu : '');
    form.pengawas_1_status = 'hadir';
    p1Manual.value = !s.dosen_pengampu_id && s.dosen_pengampu !== '-';

    enableP2.value = false;
    form.pengawas_2_dosen_id = null;
    form.pengawas_2_nama = '';
    form.pengawas_2_status = 'hadir';
    p2Manual.value = false;
    form.catatan = '';
  }

  showModal.value = true;
};

const resetToScheduledDosen = () => {
  if (!activeSession.value) return;
  p1Manual.value = false;
  form.pengawas_1_dosen_id = activeSession.value.dosen_pengampu_id;
  form.pengawas_1_nama = '';
  form.pengawas_1_status = 'hadir';
};

const quickMarkHadir = (s) => {
  router.post(route('pengawas-ujian.store'), {
    jadwal_id: s.jadwal_id,
    jenis_ujian: props.jenisUjian,
    pengawas_1_dosen_id: s.dosen_pengampu_id,
    pengawas_1_status: 'hadir',
  }, { preserveScroll: true });
};

const submitForm = () => {
  if (!enableP2.value) {
    form.pengawas_2_dosen_id = null;
    form.pengawas_2_nama = '';
  }
  form.post(route('pengawas-ujian.store'), {
    preserveScroll: true,
    onSuccess: () => {
      showModal.value = false;
    },
  });
};

const deleteRecord = (id) => {
  if (!confirm('Hapus catatan pengawas untuk sesi ini?')) return;
  router.delete(route('pengawas-ujian.destroy', id), {
    preserveScroll: true,
    onSuccess: () => {
      showModal.value = false;
    },
  });
};

const formatRupiah = (val) => {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0);
};

const linkCopied = ref(false);
const copyPublicLink = async () => {
  const url = route('pengawas-ujian.public', { jenis_ujian: props.jenisUjian });
  try {
    await navigator.clipboard.writeText(url);
    linkCopied.value = true;
    setTimeout(() => { linkCopied.value = false; }, 2500);
  } catch (e) {
    window.prompt('Salin tautan form publik berikut:', url);
  }
};
</script>
