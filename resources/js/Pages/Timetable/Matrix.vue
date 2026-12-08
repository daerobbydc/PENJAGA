<template>
  <AppLayout>
    <template #header>
      <span>Rekapitulasi Penggunaan Ruangan & Jam Mengajar Dosen</span>
    </template>

    <div class="space-y-4 w-full max-w-[1780px] mx-auto pb-8">
      <!-- Top Navigation: Mode Tabs & Primary Controls -->
      <div class="bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 flex flex-col md:flex-row items-center justify-between gap-3 shadow-xs border-l-4 border-l-[#061844] dark:border-l-amber-400">
        <!-- View Mode Selector -->
        <div class="flex items-center gap-1.5 bg-slate-100 dark:bg-slate-800 p-1 rounded-xl">
          <!-- Mode 1: Rekap Ruang -->
          <button
            @click="activeView = 'ruangan'"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer',
              activeView === 'ruangan'
                ? 'bg-[#061844] text-amber-300 shadow-xs'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span>Rekap Ruangan</span>
          </button>

          <!-- Mode 2: Rekap Dosen -->
          <button
            @click="activeView = 'dosen'"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer',
              activeView === 'dosen'
                ? 'bg-[#061844] text-amber-300 shadow-xs'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Rekap Dosen</span>
          </button>

          <!-- Mode 3: Rincian Kartu (List Mode) -->
          <button
            @click="activeView = 'kartu'"
            :class="[
              'px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer',
              activeView === 'kartu'
                ? 'bg-blue-600 text-white shadow-xs'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
              <line x1="16" y1="2" x2="16" y2="6" />
              <line x1="8" y1="2" x2="8" y2="6" />
              <line x1="3" y1="10" x2="21" y2="10" />
            </svg>
            <span>Rincian Kartu</span>
          </button>
        </div>

        <!-- Middle / Right Controls: Orientation Switcher & Filters -->
        <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto justify-end">
          <!-- ORIENTATION TOGGLE: RUANGAN DI ATAS vs WAKTU DI ATAS -->
          <div v-if="activeView !== 'kartu'" class="flex items-center bg-slate-100 dark:bg-slate-800 p-1 rounded-xl border border-slate-200 dark:border-slate-700">
            <button
              @click="orientation = 'vertical'"
              :class="[
                'px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer',
                orientation === 'vertical'
                  ? 'bg-white dark:bg-slate-900 text-[#061844] dark:text-amber-300 shadow-xs'
                  : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
              ]"
              title="Ruangan / Dosen di Atas, Waktu di Samping"
            >
              <svg class="w-3.5 h-3.5 text-blue-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
              <span>{{ activeView === 'ruangan' ? 'Ruang di Atas' : 'Dosen di Atas' }}</span>
            </button>

            <button
              @click="orientation = 'horizontal'"
              :class="[
                'px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer',
                orientation === 'horizontal'
                  ? 'bg-white dark:bg-slate-900 text-[#061844] dark:text-amber-300 shadow-xs'
                  : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
              ]"
              title="Waktu di Atas, Ruangan / Dosen di Samping"
            >
              <svg class="w-3.5 h-3.5 text-blue-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
              </svg>
              <span>Waktu di Atas</span>
            </button>
          </div>

          <!-- Toggle Highlight Vacant Slots -->
          <label class="flex items-center gap-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-3 py-2 rounded-xl cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-700">
            <input
              type="checkbox"
              v-model="showVacantBadges"
              class="w-3.5 h-3.5 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"
            />
            <span>Sorot Jam Kosong</span>
          </label>

          <!-- Toggle Only Active Lecturers (in Dosen mode) -->
          <label
            v-if="activeView === 'dosen'"
            class="flex items-center gap-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-3 py-2 rounded-xl cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-700"
          >
            <input
              type="checkbox"
              v-model="showOnlyActiveDosen"
              class="w-3.5 h-3.5 text-blue-600 rounded border-slate-300 focus:ring-blue-500"
            />
            <span>Hanya Dosen Terjadwal</span>
          </label>

          <!-- Filter Prodi Dropdown -->
          <div class="flex items-center gap-1.5">
            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Prodi:</label>
            <select
              v-model="activeProdi"
              @change="filterByProdi"
              class="bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-800 dark:text-slate-100 focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
            >
              <option value="all">Semua Program Studi</option>
              <option v-for="p in prodis" :key="p.id" :value="p.kode">
                {{ p.kode }} - {{ p.nama }}
              </option>
            </select>
          </div>

          <!-- Quick Link: Cetak Jadwal Mading -->
          <Link
            :href="route('jadwal-mading.index')"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-black bg-amber-500 hover:bg-amber-400 text-[#061844] transition-colors shadow-xs"
            title="Buka tampilan siap cetak untuk ditempel di mading kampus (A4 Landscape)"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak Mading</span>
          </Link>
        </div>
      </div>

      <!-- Secondary Toolbar: Day Selector & Search -->
      <div class="bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 flex flex-col md:flex-row items-center justify-between gap-3 shadow-xs">
        <!-- Day Navigation Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto w-full md:w-auto">
          <button
            v-for="(name, dayNum) in dayNames"
            :key="dayNum"
            @click="selectedDay = parseInt(dayNum)"
            :class="[
              'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors whitespace-nowrap flex items-center gap-2 cursor-pointer',
              selectedDay === parseInt(dayNum)
                ? 'bg-[#061844] text-amber-300 shadow-xs'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800'
            ]"
          >
            <span>{{ name }}</span>
            <span
              class="text-[10px] px-1.5 py-0.2 rounded-xl font-mono font-bold"
              :class="selectedDay === parseInt(dayNum) ? 'bg-white/10 text-amber-300' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
            >
              {{ countByDay(dayNum) }} Sesi
            </span>
          </button>
        </div>

        <!-- Search Input & Legend -->
        <div class="w-full md:w-auto flex flex-wrap items-center gap-3 justify-end">
          <div class="flex items-center gap-3 text-xs font-medium mr-1">
            <span class="flex items-center gap-1 text-blue-700 dark:text-blue-400">
              <span class="w-2.5 h-2.5 rounded bg-[#0a2563]"></span> Terjadwal
            </span>
            <span class="flex items-center gap-1 text-sky-700 dark:text-sky-400">
              <span class="w-2.5 h-2.5 rounded bg-[#0284c7]"></span> Gabungan
            </span>
            <span class="flex items-center gap-1 text-emerald-700 dark:text-emerald-400">
              <span class="w-2.5 h-2.5 rounded bg-emerald-500"></span> Jam Kosong
            </span>
            <span class="flex items-center gap-1 text-red-600 dark:text-red-400">
              <span class="w-2.5 h-2.5 rounded bg-red-600"></span> Bentrok
            </span>
          </div>

          <input
            v-if="activeView === 'ruangan'"
            v-model="roomSearch"
            type="text"
            placeholder="Cari ruangan..."
            class="w-full sm:w-56 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
          />
          <input
            v-else-if="activeView === 'dosen'"
            v-model="dosenSearch"
            type="text"
            placeholder="Cari nama dosen / NIP..."
            class="w-full sm:w-56 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
          />
        </div>
      </div>

      <!-- ========================================================================= -->
      <!-- LAYOUT 1: RUANGAN / DOSEN DI ATAS, WAKTU DI SAMPING (REQUEST USER)         -->
      <!-- ========================================================================= -->
      <div
        v-if="(activeView === 'ruangan' || activeView === 'dosen') && orientation === 'vertical'"
        class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-xs"
      >
        <!-- Horizontal Scrollable Container with Sticky Top Headers & Sticky Left Time Column -->
        <div class="overflow-x-auto overflow-y-auto max-h-[800px] relative">
          <div class="inline-block min-w-full align-middle">
            <!-- HEADER ROW: RUANGAN ATAU DOSEN DI ATAS -->
            <div class="flex items-stretch exec-thead text-white select-none sticky top-0 z-40">
              <!-- Top-Left Corner Box: "Waktu / Jam" -->
              <div class="w-24 min-w-[96px] max-w-[96px] px-2 py-3 flex items-center justify-center font-bold text-[11px] uppercase tracking-wider border-r border-white/10 bg-[#061844] sticky left-0 z-50 shadow-sm text-center text-amber-300">
                <span>Waktu / Jam</span>
              </div>

              <!-- Columns: Ruangan di Atas -->
              <template v-if="activeView === 'ruangan'">
                <div
                  v-for="room in filteredRooms"
                  :key="room.id"
                  class="w-[210px] min-w-[210px] max-w-[210px] px-3 py-2.5 text-left border-r border-blue-800/60 flex flex-col justify-center"
                >
                  <div class="font-extrabold text-[12px] truncate leading-tight text-white" :title="room.nama">
                    {{ room.nama }}
                  </div>
                  <div class="text-[10px] text-blue-200 font-medium mt-0.5 flex items-center justify-between">
                    <span>Kapasitas : {{ room.kapasitas || 40 }}</span>
                    <span
                      v-if="getRoomUsage(room.id).sessions.length > 0"
                      class="text-[9px] font-mono font-bold bg-blue-900/90 text-blue-100 px-1.5 py-0.2 rounded"
                    >
                      {{ getRoomUsage(room.id).sessions.length }} sesi
                    </span>
                    <span v-else class="text-[9px] font-semibold text-emerald-300">
                      Kosong
                    </span>
                  </div>
                </div>
              </template>

              <!-- Columns: Dosen di Atas -->
              <template v-if="activeView === 'dosen'">
                <div
                  v-for="dosen in activeDosensOnDay"
                  :key="dosen.id"
                  class="w-[220px] min-w-[220px] max-w-[220px] px-3 py-2.5 text-left border-r border-blue-800/60 flex flex-col justify-center"
                >
                  <div class="font-extrabold text-[12px] truncate leading-tight text-white" :title="dosen.nama">
                    {{ dosen.nama }}
                  </div>
                  <div class="text-[10px] text-blue-200 font-medium mt-0.5 flex items-center justify-between">
                    <span class="font-mono truncate">NIP: {{ dosen.nip || '-' }}</span>
                    <span
                      v-if="getDosenUsage(dosen.id).sessions.length > 0"
                      class="text-[9px] font-mono font-bold bg-blue-900/90 text-blue-100 px-1.5 py-0.2 rounded"
                    >
                      {{ getDosenUsage(dosen.id).sessions.length }} kelas
                    </span>
                    <span v-else class="text-[9px] font-semibold text-emerald-300">
                      Bebas
                    </span>
                  </div>
                </div>
              </template>
            </div>

            <!-- TABLE BODY: VERTICAL TIME SLOTS (WAKTU DI SAMPING) -->
            <div class="flex items-stretch relative" :style="{ height: verticalDayHeight + 'px' }">
              <!-- Left Column: Sticky Time Gutter (Waktu di Samping: 08:00, 08:30, ...) -->
              <div class="w-24 min-w-[96px] max-w-[96px] bg-slate-50 border-r border-slate-200 sticky left-0 z-30 select-none relative">
                <div
                  v-for="(slot, idx) in timeSlotLabels"
                  :key="idx"
                  class="absolute left-0 right-0 border-b border-slate-200/80 px-2 flex items-start justify-center font-mono text-[11px] font-semibold text-slate-600"
                  :class="slot.isHour ? 'bg-slate-100/70 font-bold text-slate-800' : 'text-slate-400 text-[10px]'"
                  :style="{ top: slot.top + 'px', height: slotHeight + 'px' }"
                >
                  <span class="mt-0.5">{{ slot.label }}</span>
                </div>

                <!-- Current Time Marker Badge on Time Gutter -->
                <div
                  v-if="isToday && nowVerticalPercent >= 0 && nowVerticalPercent <= 100"
                  class="absolute left-0 right-0 z-40 pointer-events-none flex items-center justify-center transform -translate-y-1/2"
                  :style="{ top: nowVerticalPercent + '%' }"
                >
                  <span class="bg-rose-600 text-white font-mono font-bold text-[10px] px-1.5 py-0.5 rounded shadow-sm">
                    {{ nowTimeStr }}
                  </span>
                </div>
              </div>

              <!-- Main Columns: Content for each Ruangan -->
              <template v-if="activeView === 'ruangan'">
                <div
                  v-for="room in filteredRooms"
                  :key="'col-room-' + room.id"
                  class="w-[210px] min-w-[210px] max-w-[210px] border-r border-slate-200 relative bg-white hover:bg-slate-50/40 transition-colors"
                >
                  <!-- Horizontal Background Lines for each 30-min interval -->
                  <div
                    v-for="(slot, sIdx) in timeSlotLabels"
                    :key="'bg-slot-' + sIdx"
                    class="absolute left-0 right-0 border-b pointer-events-none"
                    :class="slot.isHour ? 'border-slate-200' : 'border-slate-100 border-dashed'"
                    :style="{ top: slot.top + 'px', height: slotHeight + 'px' }"
                  ></div>

                  <!-- Horizontal Red Line for Current Time -->
                  <div
                    v-if="isToday && nowVerticalPercent >= 0 && nowVerticalPercent <= 100"
                    class="absolute left-0 right-0 z-30 pointer-events-none border-b-2 border-dashed border-rose-500"
                    :style="{ top: nowVerticalPercent + '%' }"
                  ></div>

                  <!-- Highlighted Vacant Blocks in this Room (If enabled) -->
                  <template v-if="showVacantBadges">
                    <div
                      v-for="(v, vIdx) in getRoomUsage(room.id).vacants"
                      :key="'vacant-vert-' + vIdx"
                      class="absolute left-1 right-1 bg-emerald-50/70 border border-dashed border-emerald-300/80 rounded-md p-1 flex flex-col items-center justify-center text-center overflow-hidden hover:bg-emerald-100 transition-colors z-10"
                      :style="getVerticalBlockStyle(v.start, v.end)"
                      :title="`Slot Kosong: ${v.start} - ${v.end} (${v.durationText})`"
                    >
                      <span class="text-[10px] font-bold text-emerald-800 leading-tight">
                        Kosong
                      </span>
                      <span class="text-[9px] font-mono text-emerald-700 leading-tight">
                        {{ v.start }}-{{ v.end }}
                      </span>
                      <span class="text-[9px] font-bold text-emerald-800 font-mono bg-white/80 px-1 rounded mt-0.5">
                        {{ v.durationText }}
                      </span>
                    </div>
                  </template>

                  <!-- Class Blocks in this Room -->
                  <div
                    v-for="item in getClassesInRoom(room.id)"
                    :key="'sched-vert-' + item.id"
                    @click="selectedSession = item"
                    class="absolute left-1 right-1 rounded-md p-1.5 shadow-xs cursor-pointer transition-all hover:scale-[1.01] hover:z-30 flex flex-col justify-between overflow-hidden z-20"
                    :class="[
                      item.has_conflict
                        ? 'bg-rose-600 text-white border border-rose-700 shadow-rose-200'
                        : (item.is_joint_class
                            ? 'bg-[#0284c7] text-white border border-sky-400 shadow-sky-100'
                            : 'bg-[#1e40af] text-white border border-blue-800 shadow-blue-100')
                    ]"
                    :style="getVerticalBlockStyle(item.jam_mulai, item.jam_selesai)"
                    :title="`${item.nama_kelas} (${item.jam_mulai}-${item.jam_selesai}): ${item.mata_kuliah?.nama_mk || item.raw_mk} - ${item.dosen?.nama || item.raw_dosen}`"
                  >
                    <div>
                      <div class="flex items-center justify-between gap-1 leading-none mb-0.5">
                        <span class="font-extrabold text-[11px] truncate">{{ item.nama_kelas }}</span>
                        <span class="font-mono text-[9px] font-bold px-1 rounded bg-black/25 whitespace-nowrap">
                          {{ item.jam_mulai }}-{{ item.jam_selesai }}
                        </span>
                      </div>
                      <div class="text-[10px] font-semibold leading-tight line-clamp-2 opacity-95">
                        {{ item.mata_kuliah?.nama_mk || item.raw_mk }}
                      </div>
                    </div>
                    <div class="text-[9px] leading-tight truncate opacity-85 mt-1 font-normal flex items-center justify-between">
                      <span class="truncate">{{ item.dosen?.nama || item.raw_dosen || '-' }}</span>
                      <span class="font-mono font-bold">{{ item.kapasitas }}mhs</span>
                    </div>
                  </div>
                </div>
              </template>

              <!-- Main Columns: Content for each Dosen -->
              <template v-if="activeView === 'dosen'">
                <div
                  v-for="dosen in activeDosensOnDay"
                  :key="'col-dosen-' + dosen.id"
                  class="w-[220px] min-w-[220px] max-w-[220px] border-r border-slate-200 relative bg-white hover:bg-slate-50/40 transition-colors"
                >
                  <!-- Horizontal Background Lines -->
                  <div
                    v-for="(slot, sIdx) in timeSlotLabels"
                    :key="'bg-slot-dosen-' + sIdx"
                    class="absolute left-0 right-0 border-b pointer-events-none"
                    :class="slot.isHour ? 'border-slate-200' : 'border-slate-100 border-dashed'"
                    :style="{ top: slot.top + 'px', height: slotHeight + 'px' }"
                  ></div>

                  <!-- Horizontal Red Line for Current Time -->
                  <div
                    v-if="isToday && nowVerticalPercent >= 0 && nowVerticalPercent <= 100"
                    class="absolute left-0 right-0 z-30 pointer-events-none border-b-2 border-dashed border-rose-500"
                    :style="{ top: nowVerticalPercent + '%' }"
                  ></div>

                  <!-- Highlighted Vacant Gaps for Dosen -->
                  <template v-if="showVacantBadges">
                    <div
                      v-for="(v, vIdx) in getDosenUsage(dosen.id).vacants"
                      :key="'vacant-dosen-vert-' + vIdx"
                      class="absolute left-1 right-1 bg-emerald-50/70 border border-dashed border-emerald-300/80 rounded-md p-1 flex flex-col items-center justify-center text-center overflow-hidden hover:bg-emerald-100 transition-colors z-10"
                      :style="getVerticalBlockStyle(v.start, v.end)"
                      :title="`Jam Kosong Dosen: ${v.start} - ${v.end} (${v.durationText})`"
                    >
                      <span class="text-[10px] font-bold text-emerald-800 leading-tight">
                        Jam Kosong
                      </span>
                      <span class="text-[9px] font-mono text-emerald-700 leading-tight">
                        {{ v.start }}-{{ v.end }}
                      </span>
                      <span class="text-[9px] font-bold text-emerald-800 font-mono bg-white/80 px-1 rounded mt-0.5">
                        {{ v.durationText }}
                      </span>
                    </div>
                  </template>

                  <!-- Class Blocks for this Dosen -->
                  <div
                    v-for="item in getClassesByDosen(dosen.id)"
                    :key="'sched-dosen-vert-' + item.id"
                    @click="selectedSession = item"
                    class="absolute left-1 right-1 rounded-md p-1.5 shadow-xs cursor-pointer transition-all hover:scale-[1.01] hover:z-30 flex flex-col justify-between overflow-hidden z-20"
                    :class="[
                      item.has_conflict
                        ? 'bg-rose-600 text-white border border-rose-700 shadow-rose-200'
                        : (item.is_joint_class
                            ? 'bg-[#0284c7] text-white border border-sky-400 shadow-sky-100'
                            : 'bg-[#1e40af] text-white border border-blue-800 shadow-blue-100')
                    ]"
                    :style="getVerticalBlockStyle(item.jam_mulai, item.jam_selesai)"
                    :title="`${item.nama_kelas} (${item.jam_mulai}-${item.jam_selesai}) di ${item.ruangan?.nama || item.raw_ruang}: ${item.mata_kuliah?.nama_mk || item.raw_mk}`"
                  >
                    <div>
                      <div class="flex items-center justify-between gap-1 leading-none mb-0.5">
                        <span class="font-extrabold text-[11px] truncate">{{ item.nama_kelas }}</span>
                        <span class="font-mono text-[9px] font-bold px-1 rounded bg-black/25 whitespace-nowrap">
                          {{ item.jam_mulai }}-{{ item.jam_selesai }}
                        </span>
                      </div>
                      <div class="text-[10px] font-semibold leading-tight line-clamp-2 opacity-95">
                        {{ item.mata_kuliah?.nama_mk || item.raw_mk }}
                      </div>
                    </div>
                    <div class="text-[9px] leading-tight truncate opacity-85 mt-1 font-normal flex items-center justify-between">
                      <span class="truncate">Ruang: {{ item.ruangan?.nama || item.raw_ruang || 'Ruang Kosong' }}</span>
                      <span class="font-mono font-bold">{{ item.mata_kuliah?.sks_total || 2 }} SKS</span>
                    </div>
                  </div>
                </div>
              </template>
            </div>
          </div>
        </div>
      </div>

      <!-- ========================================================================= -->
      <!-- LAYOUT 2: WAKTU DI ATAS, RUANGAN / DOSEN DI SAMPING (GANTT HORIZONTAL)    -->
      <!-- ========================================================================= -->
      <div
        v-else-if="(activeView === 'ruangan' || activeView === 'dosen') && orientation === 'horizontal'"
        class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm"
      >
        <div class="overflow-x-auto relative">
          <div class="min-w-[1550px]">
            <!-- Table Header -->
            <div class="flex items-stretch bg-[#0c3862] text-white select-none sticky top-0 z-30 border-b border-blue-950">
              <div class="w-64 min-w-[256px] max-w-[256px] px-4 py-3 flex items-center justify-between font-bold text-sm tracking-wide border-r border-blue-800/80 bg-[#0c3862] sticky left-0 z-40">
                <span class="font-extrabold text-[13px]">
                  {{ activeView === 'ruangan' ? 'Ruang / Jam' : 'Dosen / Jam' }}
                </span>
                <span class="text-[10px] font-mono text-blue-200 font-semibold bg-blue-900/80 px-2 py-0.5 rounded">
                  {{ activeView === 'ruangan' ? filteredRooms.length + ' Ruang' : activeDosensOnDay.length + ' Dosen' }}
                </span>
              </div>

              <!-- Time Columns: 07:00 to 22:00 -->
              <div class="flex-1 relative flex">
                <div
                  v-for="h in horizontalTimelineHours"
                  :key="h"
                  class="flex-1 py-3 text-center border-r border-blue-800/60 last:border-r-0 relative"
                  :class="isCurrentHour(h) ? 'bg-blue-900/60' : ''"
                >
                  <span
                    :class="[
                      'text-xs font-bold font-mono tracking-tight',
                      isCurrentHour(h) ? 'text-amber-300 font-black' : 'text-slate-100'
                    ]"
                  >
                    {{ formatHourLabel(h) }}
                  </span>
                </div>

                <!-- Current Time Marker Badge on Header -->
                <div
                  v-if="isToday && nowHorizontalPercent >= 0 && nowHorizontalPercent <= 100"
                  class="absolute top-0 bottom-0 z-40 pointer-events-none flex flex-col items-center"
                  :style="{ left: nowHorizontalPercent + '%' }"
                >
                  <span class="bg-rose-600 text-white font-mono font-bold text-[9px] px-1.5 py-0.5 rounded shadow-sm transform -translate-x-1/2">
                    {{ nowTimeStr }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Table Body: Rows -->
            <div class="divide-y divide-slate-200 relative">
              <!-- Ruangan Rows -->
              <template v-if="activeView === 'ruangan'">
                <div
                  v-for="room in filteredRooms"
                  :key="'horiz-room-' + room.id"
                  class="flex items-stretch group hover:bg-slate-50/70 transition-colors"
                >
                  <div class="w-64 min-w-[256px] max-w-[256px] px-4 py-2.5 border-r border-slate-200 bg-white group-hover:bg-slate-50/90 sticky left-0 z-20 flex flex-col justify-center">
                    <div class="font-extrabold text-[12px] text-slate-900 leading-tight truncate">
                      {{ room.nama }}
                    </div>
                    <div class="text-[11px] text-slate-500 font-medium mt-0.5 flex items-center justify-between">
                      <span>Kapasitas : {{ room.kapasitas || 40 }}</span>
                      <span
                        v-if="getRoomUsage(room.id).sessions.length > 0"
                        class="text-[10px] font-mono font-bold text-blue-700 bg-blue-50 px-1.5 rounded"
                      >
                        {{ getRoomUsage(room.id).sessions.length }} sesi
                      </span>
                      <span v-else class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-1.5 rounded">
                        Kosong
                      </span>
                    </div>
                  </div>

                  <div class="flex-1 relative h-16 bg-white group-hover:bg-slate-50/50 flex">
                    <!-- Red Dashed Line in Track -->
                    <div
                      v-if="isToday && nowHorizontalPercent >= 0 && nowHorizontalPercent <= 100"
                      class="absolute top-0 bottom-0 z-30 pointer-events-none border-r-2 border-dashed border-rose-500"
                      :style="{ left: nowHorizontalPercent + '%' }"
                    ></div>

                    <!-- Hourly Grid Lines -->
                    <div
                      v-for="h in horizontalTimelineHours"
                      :key="h"
                      class="flex-1 h-full border-r border-slate-100 last:border-r-0 relative pointer-events-none"
                    >
                      <div class="absolute left-1/2 top-0 bottom-0 border-r border-dashed border-slate-100/70"></div>
                    </div>

                    <!-- Highlighted Vacant Blocks -->
                    <template v-if="showVacantBadges">
                      <div
                        v-for="(v, vIdx) in getRoomUsage(room.id).vacants"
                        :key="'vacant-horiz-' + vIdx"
                        class="absolute top-1.5 bottom-1.5 bg-emerald-50/70 border border-dashed border-emerald-300/80 rounded-md px-1.5 flex items-center justify-center text-center overflow-hidden pointer-events-auto hover:bg-emerald-100 transition-colors z-10"
                        :style="getHorizontalBlockStyle(v.start, v.end)"
                        :title="`Slot Kosong: ${v.start} - ${v.end} (${v.durationText})`"
                      >
                        <span class="text-[10px] font-bold text-emerald-800 truncate leading-none">
                          Kosong {{ v.start }}-{{ v.end }} ({{ v.durationText }})
                        </span>
                      </div>
                    </template>

                    <!-- Scheduled Classes -->
                    <div
                      v-for="item in getClassesInRoom(room.id)"
                      :key="'horiz-sched-' + item.id"
                      @click="selectedSession = item"
                      class="absolute top-1.5 bottom-1.5 rounded-md px-2 py-1 shadow-xs cursor-pointer transition-all hover:scale-[1.01] hover:z-30 flex flex-col justify-center overflow-hidden z-20"
                      :class="[
                        item.has_conflict
                          ? 'bg-rose-600 text-white border border-rose-700 shadow-rose-200'
                          : (item.is_joint_class
                              ? 'bg-[#0284c7] text-white border border-sky-400 shadow-sky-100'
                              : 'bg-[#1e40af] text-white border border-blue-800 shadow-blue-100')
                      ]"
                      :style="getHorizontalBlockStyle(item.jam_mulai, item.jam_selesai)"
                      :title="`${item.nama_kelas} (${item.jam_mulai}-${item.jam_selesai}): ${item.mata_kuliah?.nama_mk || item.raw_mk} - ${item.dosen?.nama || item.raw_dosen}`"
                    >
                      <div class="flex items-center justify-between gap-1 leading-none mb-0.5">
                        <span class="font-extrabold text-[11px] truncate">{{ item.nama_kelas }}</span>
                        <span class="font-mono text-[9px] font-bold px-1 rounded bg-black/20 whitespace-nowrap">
                          {{ item.jam_mulai }}-{{ item.jam_selesai }}
                        </span>
                      </div>
                      <div class="text-[10px] font-medium leading-tight truncate opacity-95">
                        {{ item.mata_kuliah?.nama_mk || item.raw_mk }}
                      </div>
                      <div class="text-[9px] leading-tight truncate opacity-80 mt-0.5 font-normal">
                        {{ item.dosen?.nama || item.raw_dosen || '-' }}
                      </div>
                    </div>
                  </div>
                </div>
              </template>

              <!-- Dosen Rows -->
              <template v-if="activeView === 'dosen'">
                <div
                  v-for="dosen in activeDosensOnDay"
                  :key="'horiz-dosen-' + dosen.id"
                  class="flex items-stretch group hover:bg-slate-50/70 transition-colors"
                >
                  <div class="w-64 min-w-[256px] max-w-[256px] px-4 py-2.5 border-r border-slate-200 bg-white group-hover:bg-slate-50/90 sticky left-0 z-20 flex flex-col justify-center">
                    <div class="font-extrabold text-[12px] text-slate-900 leading-tight truncate" :title="dosen.nama">
                      {{ dosen.nama }}
                    </div>
                    <div class="text-[11px] text-slate-500 font-medium mt-0.5 flex items-center justify-between">
                      <span class="font-mono text-[10px] truncate">NIP: {{ dosen.nip || '-' }}</span>
                      <span
                        v-if="getDosenUsage(dosen.id).sessions.length > 0"
                        class="text-[10px] font-mono font-bold text-blue-700 bg-blue-50 px-1.5 rounded"
                      >
                        {{ getDosenUsage(dosen.id).sessions.length }} kelas
                      </span>
                      <span v-else class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-1.5 rounded">
                        Bebas
                      </span>
                    </div>
                  </div>

                  <div class="flex-1 relative h-16 bg-white group-hover:bg-slate-50/50 flex">
                    <!-- Red Dashed Line in Track -->
                    <div
                      v-if="isToday && nowHorizontalPercent >= 0 && nowHorizontalPercent <= 100"
                      class="absolute top-0 bottom-0 z-30 pointer-events-none border-r-2 border-dashed border-rose-500"
                      :style="{ left: nowHorizontalPercent + '%' }"
                    ></div>

                    <!-- Hourly Grid Lines -->
                    <div
                      v-for="h in horizontalTimelineHours"
                      :key="h"
                      class="flex-1 h-full border-r border-slate-100 last:border-r-0 relative pointer-events-none"
                    >
                      <div class="absolute left-1/2 top-0 bottom-0 border-r border-dashed border-slate-100/70"></div>
                    </div>

                    <!-- Highlighted Vacant Blocks -->
                    <template v-if="showVacantBadges">
                      <div
                        v-for="(v, vIdx) in getDosenUsage(dosen.id).vacants"
                        :key="'vacant-dosen-h-' + vIdx"
                        class="absolute top-1.5 bottom-1.5 bg-emerald-50/70 border border-dashed border-emerald-300/80 rounded-md px-1.5 flex items-center justify-center text-center overflow-hidden pointer-events-auto hover:bg-emerald-100 transition-colors z-10"
                        :style="getHorizontalBlockStyle(v.start, v.end)"
                        :title="`Jam Kosong Dosen: ${v.start} - ${v.end} (${v.durationText})`"
                      >
                        <span class="text-[10px] font-bold text-emerald-800 truncate leading-none">
                          Kosong {{ v.start }}-{{ v.end }} ({{ v.durationText }})
                        </span>
                      </div>
                    </template>

                    <!-- Scheduled Classes -->
                    <div
                      v-for="item in getClassesByDosen(dosen.id)"
                      :key="'horiz-dosen-sched-' + item.id"
                      @click="selectedSession = item"
                      class="absolute top-1.5 bottom-1.5 rounded-md px-2 py-1 shadow-xs cursor-pointer transition-all hover:scale-[1.01] hover:z-30 flex flex-col justify-center overflow-hidden z-20"
                      :class="[
                        item.has_conflict
                          ? 'bg-rose-600 text-white border border-rose-700 shadow-rose-200'
                          : (item.is_joint_class
                              ? 'bg-[#0284c7] text-white border border-sky-400 shadow-sky-100'
                              : 'bg-[#1e40af] text-white border border-blue-800 shadow-blue-100')
                      ]"
                      :style="getHorizontalBlockStyle(item.jam_mulai, item.jam_selesai)"
                      :title="`${item.nama_kelas} (${item.jam_mulai}-${item.jam_selesai}) di ${item.ruangan?.nama || item.raw_ruang}: ${item.mata_kuliah?.nama_mk || item.raw_mk}`"
                    >
                      <div class="flex items-center justify-between gap-1 leading-none mb-0.5">
                        <span class="font-extrabold text-[11px] truncate">{{ item.nama_kelas }}</span>
                        <span class="font-mono text-[9px] font-bold px-1 rounded bg-black/20 whitespace-nowrap">
                          {{ item.jam_mulai }}-{{ item.jam_selesai }}
                        </span>
                      </div>
                      <div class="text-[10px] font-medium leading-tight truncate opacity-95">
                        {{ item.mata_kuliah?.nama_mk || item.raw_mk }}
                      </div>
                      <div class="text-[9px] leading-tight truncate opacity-80 mt-0.5 font-normal">
                        Ruang: {{ item.ruangan?.nama || item.raw_ruang || 'Ruang Kosong' }}
                      </div>
                    </div>
                  </div>
                </div>
              </template>
            </div>
          </div>
        </div>
      </div>

      <!-- ========================================================================= -->
      <!-- VIEW 3: RINCIAN KARTU LIST VIEW (DETAIL TEXT MODE)                        -->
      <!-- ========================================================================= -->
      <div v-else-if="activeView === 'kartu'" class="grid grid-cols-1 xl:grid-cols-2 gap-5 items-start">
        <!-- COLUMN 1: KARTU RUANGAN -->
        <div class="space-y-4">
          <div class="bg-white px-5 py-3 rounded-xl border border-slate-200 font-bold text-xs text-slate-900 shadow-xs flex items-center justify-between">
            <span>🏢 Rekap Ruangan & Slot Kosong ({{ filteredRooms.length }} Ruangan)</span>
          </div>

          <div v-for="room in filteredRooms" :key="room.id" class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="px-5 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
              <span class="font-bold text-sm text-slate-900">{{ room.nama }}</span>
              <span class="text-xs text-slate-500 font-medium">Kapasitas: {{ room.kapasitas || 40 }} Mhs</span>
            </div>
            <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
              <div class="space-y-1.5">
                <div class="font-bold text-[11px] text-slate-500 uppercase tracking-wider">Sesi Terjadwal</div>
                <div v-for="s in getRoomUsage(room.id).sessions" :key="s.id" class="p-2 rounded bg-slate-50 border border-slate-200">
                  <div class="flex justify-between font-bold text-slate-800">
                    <span>{{ s.nama_kelas }}</span>
                    <span class="font-mono text-[11px]">{{ s.jam_mulai }} - {{ s.jam_selesai }}</span>
                  </div>
                  <div class="text-[11px] text-slate-600 mt-0.5 truncate">{{ s.mata_kuliah?.nama_mk || s.raw_mk }}</div>
                </div>
                <div v-if="getRoomUsage(room.id).sessions.length === 0" class="text-slate-400 italic p-2">Tidak ada perkuliahan</div>
              </div>
              <div class="space-y-1.5">
                <div class="font-bold text-[11px] text-emerald-700 uppercase tracking-wider">Waktu Kosong</div>
                <div v-for="(v, vIdx) in getRoomUsage(room.id).vacants" :key="vIdx" class="p-2 rounded bg-emerald-50 border border-emerald-200 flex justify-between items-center">
                  <div>
                    <div class="font-bold text-emerald-950 font-mono">{{ v.start }} - {{ v.end }}</div>
                    <div class="text-[10px] text-emerald-700">{{ v.note }}</div>
                  </div>
                  <span class="font-bold font-mono text-[10px] bg-white text-emerald-800 px-1.5 py-0.5 rounded border border-emerald-300">
                    {{ v.durationText }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- COLUMN 2: KARTU DOSEN -->
        <div class="space-y-4">
          <div class="bg-white px-5 py-3 rounded-xl border border-slate-200 font-bold text-xs text-slate-900 shadow-xs flex items-center justify-between">
            <span>👨‍🏫 Rekap Dosen & Jam Kosong ({{ activeDosensOnDay.length }} Dosen)</span>
          </div>

          <div v-for="dosen in activeDosensOnDay" :key="dosen.id" class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="px-5 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
              <span class="font-bold text-sm text-slate-900">{{ dosen.nama }}</span>
              <span class="text-xs text-slate-500 font-mono font-medium">NIP: {{ dosen.nip || '-' }}</span>
            </div>
            <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
              <div class="space-y-1.5">
                <div class="font-bold text-[11px] text-slate-500 uppercase tracking-wider">Sesi Mengajar</div>
                <div v-for="s in getDosenUsage(dosen.id).sessions" :key="s.id" class="p-2 rounded bg-slate-50 border border-slate-200">
                  <div class="flex justify-between font-bold text-slate-800">
                    <span>{{ s.nama_kelas }} ({{ s.ruangan?.nama || s.raw_ruang || 'Ruang' }})</span>
                    <span class="font-mono text-[11px]">{{ s.jam_mulai }} - {{ s.jam_selesai }}</span>
                  </div>
                  <div class="text-[11px] text-slate-600 mt-0.5 truncate">{{ s.mata_kuliah?.nama_mk || s.raw_mk }}</div>
                </div>
                <div v-if="getDosenUsage(dosen.id).sessions.length === 0" class="text-slate-400 italic p-2">Tidak mengajar hari ini</div>
              </div>
              <div class="space-y-1.5">
                <div class="font-bold text-[11px] text-emerald-700 uppercase tracking-wider">Jam Luang / Kosong</div>
                <div v-for="(v, vIdx) in getDosenUsage(dosen.id).vacants" :key="vIdx" class="p-2 rounded bg-emerald-50 border border-emerald-200 flex justify-between items-center">
                  <div>
                    <div class="font-bold text-emerald-950 font-mono">{{ v.start }} - {{ v.end }}</div>
                    <div class="text-[10px] text-emerald-700">{{ v.note }}</div>
                  </div>
                  <span class="font-bold font-mono text-[10px] bg-white text-emerald-800 px-1.5 py-0.5 rounded border border-emerald-300">
                    {{ v.durationText }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL POPUP: DETAIL SESI PERKULIAHAN KETIKA DIKLIK -->
    <div
      v-if="selectedSession"
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
      @click.self="selectedSession = null"
    >
      <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div>
            <span class="text-xs font-bold text-blue-600 font-mono uppercase tracking-wider">{{ selectedSession.prodi?.kode }} • {{ selectedSession.nama_kelas }}</span>
            <h3 class="text-base font-bold text-slate-900 mt-0.5">{{ selectedSession.mata_kuliah?.nama_mk || selectedSession.raw_mk }}</h3>
          </div>
          <button @click="selectedSession = null" class="text-slate-400 hover:text-slate-700 p-1">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
          </button>
        </div>

        <div class="space-y-2.5 text-xs text-slate-700">
          <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-400">Jam Perkuliahan</span>
            <span class="font-bold font-mono text-slate-900">{{ selectedSession.jam_mulai }} - {{ selectedSession.jam_selesai }}</span>
          </div>
          <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-400">Dosen Pengampu</span>
            <span class="font-bold text-slate-900">{{ selectedSession.dosen?.nama || selectedSession.raw_dosen || '-' }}</span>
          </div>
          <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-400">Ruangan</span>
            <span class="font-bold text-slate-900">{{ selectedSession.ruangan?.nama || selectedSession.raw_ruang || 'Ruang Kosong' }}</span>
          </div>
          <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-400">Beban SKS / Kapasitas</span>
            <span class="font-bold text-slate-900">{{ selectedSession.mata_kuliah?.sks_total || 2 }} SKS • {{ selectedSession.kapasitas }} Mahasiswa</span>
          </div>
          <div class="flex justify-between py-1.5">
            <span class="text-slate-400">Status Jadwal</span>
            <div>
              <span v-if="selectedSession.has_conflict" class="bg-rose-100 text-rose-800 font-bold px-2 py-0.5 rounded text-[11px]">Bentrok</span>
              <span v-else-if="selectedSession.is_joint_class" class="bg-sky-100 text-sky-800 font-bold px-2 py-0.5 rounded text-[11px]">Kelas Gabungan</span>
              <span v-else class="bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded text-[11px]">Normal</span>
            </div>
          </div>
        </div>

        <div class="pt-2">
          <button
            @click="selectedSession = null"
            class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold rounded-lg text-xs transition-colors"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
  prodis: Array,
  activeProdiKode: String,
  jadwals: Array,
  ruangans: Array,
  dosens: Array,
  dayNames: Object,
});

// View mode: 'ruangan', 'dosen', 'kartu'
const activeView = ref('ruangan');

// Orientation: 'vertical' (Ruang di Atas, Waktu di Samping) vs 'horizontal' (Waktu di Atas, Ruang di Samping)
// Default to 'vertical' as requested by user!
const orientation = ref('vertical');

const selectedDay = ref(1);
const activeProdi = ref(props.activeProdiKode || 'all');
const roomSearch = ref('');
const dosenSearch = ref('');
const showVacantBadges = ref(true);
const showOnlyActiveDosen = ref(true);
const selectedSession = ref(null);

// -------------------------------------------------------------
// TIMELINE MATH
// -------------------------------------------------------------
const startHour = 8;  // 08:00
const endHour = 22;   // 22:00
const totalDayMinutes = (endHour - startHour) * 60; // 14 hours = 840 minutes

// Height per 30-min slot in vertical mode
const slotHeight = 44; // px per 30 min => 1 hour = 88px
const totalSlots = (endHour - startHour) * 2; // 28 slots
const verticalDayHeight = totalSlots * slotHeight; // 1232 px

// Time Slot Labels for Vertical Gutter (Waktu di Samping)
const timeSlotLabels = computed(() => {
  const slots = [];
  let currentMin = startHour * 60;
  for (let i = 0; i <= totalSlots; i++) {
    const h = Math.floor(currentMin / 60);
    const m = currentMin % 60;
    const label = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
    slots.push({
      label,
      isHour: m === 0,
      top: i * slotHeight,
    });
    currentMin += 30;
  }
  return slots;
});

// Hours for Horizontal Gantt Mode
const horizontalStartHour = 7;
const horizontalEndHour = 22;
const horizontalTotalMinutes = (horizontalEndHour - horizontalStartHour) * 60; // 900 minutes

const horizontalTimelineHours = computed(() => {
  const hours = [];
  for (let h = horizontalStartHour; h <= horizontalEndHour; h++) {
    hours.push(h);
  }
  return hours;
});

const formatHourLabel = (h) => `${String(h).padStart(2, '0')}:00`;

const toMinutes = (timeStr) => {
  if (!timeStr) return 0;
  const parts = timeStr.split(':');
  return parseInt(parts[0], 10) * 60 + parseInt(parts[1] || '0', 10);
};

const formatDuration = (minDiff) => {
  if (minDiff <= 0) return '0m';
  const hours = Math.floor(minDiff / 60);
  const minutes = minDiff % 60;
  if (hours > 0 && minutes > 0) {
    return `${hours}j ${minutes}m`;
  } else if (hours > 0) {
    return `${hours} Jam`;
  } else {
    return `${minutes} Menit`;
  }
};

// Position for Vertical Mode (Ruangan di Atas, Waktu di Samping)
const getVerticalBlockStyle = (startTime, endTime) => {
  const startMin = toMinutes(startTime);
  const endMin = toMinutes(endTime);
  const baseMin = startHour * 60; // 480

  const top = Math.max(0, Math.min(100, ((startMin - baseMin) / totalDayMinutes) * 100));
  const bottom = Math.max(0, Math.min(100, ((endMin - baseMin) / totalDayMinutes) * 100));
  const height = Math.max(bottom - top, 2.5); // min 2.5%

  return {
    top: `${top}%`,
    height: `${height}%`,
  };
};

// Position for Horizontal Mode (Waktu di Atas, Ruangan di Samping)
const getHorizontalBlockStyle = (startTime, endTime) => {
  const startMin = toMinutes(startTime);
  const endMin = toMinutes(endTime);
  const baseMin = horizontalStartHour * 60;

  const left = Math.max(0, Math.min(100, ((startMin - baseMin) / horizontalTotalMinutes) * 100));
  const right = Math.max(0, Math.min(100, ((endMin - baseMin) / horizontalTotalMinutes) * 100));
  const width = Math.max(right - left, 1.8);

  return {
    left: `${left}%`,
    width: `${width}%`,
  };
};

// -------------------------------------------------------------
// CURRENT TIME INDICATOR
// -------------------------------------------------------------
const currentTime = ref(new Date());
let timeInterval = null;

onMounted(() => {
  timeInterval = setInterval(() => {
    currentTime.value = new Date();
  }, 30000);
});

onUnmounted(() => {
  if (timeInterval) clearInterval(timeInterval);
});

const isToday = computed(() => {
  const day = currentTime.value.getDay();
  const mappedDay = day === 0 ? 7 : day;
  return selectedDay.value === mappedDay;
});

const nowMinutes = computed(() => {
  return currentTime.value.getHours() * 60 + currentTime.value.getMinutes();
});

const nowVerticalPercent = computed(() => {
  const baseMin = startHour * 60;
  const pct = ((nowMinutes.value - baseMin) / totalDayMinutes) * 100;
  return Math.max(0, Math.min(100, pct));
});

const nowHorizontalPercent = computed(() => {
  const baseMin = horizontalStartHour * 60;
  const pct = ((nowMinutes.value - baseMin) / horizontalTotalMinutes) * 100;
  return Math.max(0, Math.min(100, pct));
});

const nowTimeStr = computed(() => {
  const h = String(currentTime.value.getHours()).padStart(2, '0');
  const m = String(currentTime.value.getMinutes()).padStart(2, '0');
  return `${h}:${m}`;
});

const isCurrentHour = (hour) => {
  if (!isToday.value) return false;
  return currentTime.value.getHours() === hour;
};

// -------------------------------------------------------------
// FILTERED SCHEDULES & PRODI
// -------------------------------------------------------------
const countByDay = (dayNum) => {
  return props.jadwals.filter(j => j.hari === parseInt(dayNum)).length;
};

const filterByProdi = () => {
  router.get(route('timetable.index'), { prodi: activeProdi.value }, { preserveState: true });
};

const filteredJadwals = computed(() => {
  return props.jadwals.filter(j => j.hari === selectedDay.value);
});

// -------------------------------------------------------------
// ROOMS COMPUTED & VACANT LOGIC
// -------------------------------------------------------------
const filteredRooms = computed(() => {
  let list = [...props.ruangans];
  if (roomSearch.value.trim()) {
    const q = roomSearch.value.toLowerCase();
    list = list.filter(r => r.nama.toLowerCase().includes(q) || (r.kode_siakad && r.kode_siakad.includes(q)));
  }
  return list;
});

const getClassesInRoom = (roomId) => {
  return filteredJadwals.value
    .filter(j => j.ruangan_id === roomId)
    .sort((a, b) => a.jam_mulai.localeCompare(b.jam_mulai));
};

const getRoomUsage = (roomId) => {
  const sessions = getClassesInRoom(roomId);
  const vacants = [];
  const dayStartMin = startHour * 60; // 08:00
  const dayEndMin = 21 * 60 + 45; // 21:45

  if (sessions.length === 0) {
    vacants.push({
      start: '08:00',
      end: '21:45',
      durationText: formatDuration(dayEndMin - dayStartMin),
      note: 'Kosong Seharian',
    });
    return { sessions, vacants };
  }

  // Before first class
  const firstSessionStart = toMinutes(sessions[0].jam_mulai);
  if (firstSessionStart > dayStartMin && (firstSessionStart - dayStartMin) >= 30) {
    vacants.push({
      start: '08:00',
      end: sessions[0].jam_mulai,
      durationText: formatDuration(firstSessionStart - dayStartMin),
      note: 'Sebelum Kuliah Pagi',
    });
  }

  // Gaps between classes
  for (let i = 0; i < sessions.length - 1; i++) {
    const endCurrent = toMinutes(sessions[i].jam_selesai);
    const startNext = toMinutes(sessions[i + 1].jam_mulai);
    if (startNext > endCurrent && (startNext - endCurrent) >= 20) {
      vacants.push({
        start: sessions[i].jam_selesai,
        end: sessions[i + 1].jam_mulai,
        durationText: formatDuration(startNext - endCurrent),
        note: 'Jeda Kosong',
      });
    }
  }

  // After last class
  const lastSessionEnd = toMinutes(sessions[sessions.length - 1].jam_selesai);
  if (dayEndMin > lastSessionEnd && (dayEndMin - lastSessionEnd) >= 30) {
    vacants.push({
      start: sessions[sessions.length - 1].jam_selesai,
      end: '21:45',
      durationText: formatDuration(dayEndMin - lastSessionEnd),
      note: 'Sisa Sore/Malam',
    });
  }

  return { sessions, vacants };
};

// -------------------------------------------------------------
// DOSEN COMPUTED & VACANT LOGIC
// -------------------------------------------------------------
const activeDosensOnDay = computed(() => {
  if (!props.dosens) return [];
  const activeIds = new Set(
    filteredJadwals.value.map(j => j.dosen_id).filter(Boolean)
  );

  let list = [...props.dosens];
  if (!dosenSearch.value.trim() && showOnlyActiveDosen.value) {
    list = list.filter(d => activeIds.has(d.id));
  } else if (dosenSearch.value.trim()) {
    const q = dosenSearch.value.toLowerCase();
    list = list.filter(d => d.nama.toLowerCase().includes(q) || (d.nip && d.nip.toLowerCase().includes(q)));
  }

  return list.sort((a, b) => a.nama.localeCompare(b.nama));
});

const getClassesByDosen = (dosenId) => {
  return filteredJadwals.value
    .filter(j => j.dosen_id === dosenId)
    .sort((a, b) => a.jam_mulai.localeCompare(b.jam_mulai));
};

const getDosenUsage = (dosenId) => {
  const sessions = getClassesByDosen(dosenId);
  const vacants = [];
  const dayStartMin = startHour * 60;
  const dayEndMin = 21 * 60 + 45;

  if (sessions.length === 0) {
    vacants.push({
      start: '08:00',
      end: '21:45',
      durationText: '13 Jam 45m',
      note: 'Kosong Bebas Seharian',
    });
    return { sessions, vacants };
  }

  // Before first class
  const firstSessionStart = toMinutes(sessions[0].jam_mulai);
  if (firstSessionStart > dayStartMin && (firstSessionStart - dayStartMin) >= 30) {
    vacants.push({
      start: '08:00',
      end: sessions[0].jam_mulai,
      durationText: formatDuration(firstSessionStart - dayStartMin),
      note: 'Sebelum Mengajar',
    });
  }

  // Gaps between classes
  for (let i = 0; i < sessions.length - 1; i++) {
    const endCurrent = toMinutes(sessions[i].jam_selesai);
    const startNext = toMinutes(sessions[i + 1].jam_mulai);
    if (startNext > endCurrent && (startNext - endCurrent) >= 15) {
      vacants.push({
        start: sessions[i].jam_selesai,
        end: sessions[i + 1].jam_mulai,
        durationText: formatDuration(startNext - endCurrent),
        note: 'Jeda Mengajar',
      });
    }
  }

  // After last class
  const lastSessionEnd = toMinutes(sessions[sessions.length - 1].jam_selesai);
  if (dayEndMin > lastSessionEnd && (dayEndMin - lastSessionEnd) >= 30) {
    vacants.push({
      start: sessions[sessions.length - 1].jam_selesai,
      end: '21:45',
      durationText: formatDuration(dayEndMin - lastSessionEnd),
      note: 'Selesai Mengajar',
    });
  }

  return { sessions, vacants };
};
</script>
