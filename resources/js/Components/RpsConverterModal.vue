<template>
  <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto">
    <!-- Backdrop -->
    <div
      class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"
      @click="!loading && close()"
    ></div>

    <!-- Modal Dialog -->
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
      <div
        :class="[
          'relative w-full bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden transition-all duration-200 flex flex-col max-h-[92vh]',
          step === 'editor' ? 'max-w-7xl' : 'max-w-2xl'
        ]"
      >
        <!-- Modal Header -->
        <div class="px-5 py-4 bg-gradient-to-r from-[#0f1d40] via-[#162758] to-[#1e3a8a] text-white flex items-center justify-between border-b border-blue-900/30 shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-indigo-400/20 text-indigo-200 flex items-center justify-center border border-indigo-400/30">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h3 class="text-sm font-bold text-white">Konversi RPS (PDF ke Template Excel SIAKAD)</h3>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                  100% Lokal &amp; Mandiri
                </span>
              </div>
              <p class="text-[11px] text-slate-300">
                Ekspor berkas resmi <code>Template RPS.xlsx</code> (Informasi Pokok) dan <code>Template Rincian RPS.xlsx</code> (16 Pertemuan)
              </p>
            </div>
          </div>
          <button
            @click="!loading && close()"
            :disabled="loading"
            class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Loading Saved RPS State -->
        <div v-if="loadingSaved" class="p-12 flex flex-col items-center justify-center gap-3 text-slate-500">
          <svg class="w-8 h-8 animate-spin text-indigo-600" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span class="text-xs font-semibold text-slate-700">Memeriksa data RPS di database...</span>
        </div>

        <!-- Step 1: Upload / Input -->
        <div v-else-if="step === 'upload'" class="p-6 overflow-y-auto space-y-5">
          <!-- Mata Kuliah Identifier -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-slate-50 p-3.5 rounded-xl border border-slate-200">
            <div>
              <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Kode MK</label>
              <input
                v-model="kodeMk"
                type="text"
                placeholder="cth: RPL101, BD201"
                class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-mono text-slate-900 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
              />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Kurikulum</label>
              <input
                v-model="kurikulum"
                type="text"
                placeholder="cth: 2024, 2022"
                class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-mono text-slate-900 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
              />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Mata Kuliah</label>
              <input
                v-model="namaMk"
                type="text"
                placeholder="cth: Rekayasa Perangkat Lunak"
                class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
              />
            </div>
          </div>

          <!-- Drag & Drop Zone -->
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Unggah Berkas Dokumen RPS (PDF)</label>
            <div
              @dragover.prevent="dragOver = true"
              @dragleave.prevent="dragOver = false"
              @drop.prevent="handleFileDrop"
              :class="[
                'border-2 border-dashed rounded-2xl p-6 text-center transition-all cursor-pointer select-none',
                dragOver
                  ? 'border-indigo-500 bg-indigo-50/50'
                  : selectedFile
                  ? 'border-emerald-400 bg-emerald-50/30'
                  : 'border-slate-300 hover:border-indigo-400 bg-slate-50/70 hover:bg-indigo-50/30'
              ]"
              @click="triggerBrowseFile"
            >
              <input
                ref="fileInputRef"
                type="file"
                accept=".pdf,application/pdf"
                class="hidden"
                @change="handleFileChange"
              />

              <div v-if="!selectedFile" class="flex flex-col items-center">
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-3">
                  <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                  </svg>
                </div>
                <div class="text-xs font-semibold text-slate-800">
                  Tarik &amp; lepas file PDF RPS ke sini, atau <span class="text-indigo-600 underline">pilih dari komputer</span>
                </div>
                <div class="text-[11px] text-slate-400 mt-1">
                  Mendukung file dokumen PDF silabus/RPS (maks. 25 MB)
                </div>
              </div>

              <!-- Selected File Display -->
              <div v-else class="flex items-center justify-between bg-white p-3.5 rounded-xl border border-emerald-200 shadow-xs">
                <div class="flex items-center gap-3 text-left">
                  <div class="w-10 h-10 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-xs shrink-0">
                    PDF
                  </div>
                  <div>
                    <div class="text-xs font-bold text-slate-900 truncate max-w-sm">{{ selectedFile.name }}</div>
                    <div class="text-[11px] text-slate-400 font-mono">{{ formatFileSize(selectedFile.size) }}</div>
                  </div>
                </div>
                <button
                  type="button"
                  @click.stop="selectedFile = null; if (fileInputRef) fileInputRef.value = ''"
                  class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors cursor-pointer"
                  title="Hapus file"
                >
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Options & Info Card -->
          <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-200 text-xs text-blue-900 flex items-start gap-2.5">
            <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-[11px] leading-relaxed text-blue-800">
              Sistem akan mengekstrak informasi umum (deskripsi, pustaka, software/hardware) untuk <strong>Template RPS.xlsx</strong> dan rincian mingguan untuk <strong>Template Rincian RPS.xlsx</strong>. Anda juga bisa langsung klik <strong>"Buat Draf Standar"</strong> tanpa harus mengunggah PDF.
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-3 border-t border-slate-100">
            <button
              type="button"
              @click="generateCleanDraft"
              :disabled="loading"
              class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
            >
              <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
              <span>Buat Draf Standar (Tanpa PDF)</span>
            </button>

            <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
              <button
                type="button"
                @click="close()"
                :disabled="loading"
                class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
              >
                Batal
              </button>
              <button
                type="button"
                @click="startExtraction"
                :disabled="loading || !selectedFile"
                class="inline-flex items-center justify-center gap-2 px-5 py-2 rounded-xl text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors disabled:opacity-50 shadow-sm cursor-pointer"
              >
                <svg v-if="loading" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg v-else class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
                <span>{{ loading ? 'Mengekstrak PDF...' : 'Ekstrak &amp; Buka Editor' }}</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Step 2: Editor with 2 Tabs -->
        <div v-else-if="step === 'editor'" class="flex flex-col flex-1 overflow-hidden">
          <!-- Database Status Banner -->
          <div
            v-if="loadedFromDb"
            class="px-5 py-2 bg-emerald-50 border-b border-emerald-200 flex items-center justify-between text-xs text-emerald-900 shrink-0"
          >
            <div class="flex items-center gap-2">
              <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 text-emerald-700">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
              </span>
              <span class="font-bold">RPS Tersimpan di Database</span>
              <span v-if="savedAt" class="text-emerald-700 text-[11px]">(Terakhir disimpan: {{ savedAt }})</span>
            </div>
            <span class="text-[11px] text-emerald-700 hidden sm:inline">Perubahan yang diedit di tabel dapat disimpan kembali kapan saja.</span>
          </div>
          <div
            v-else
            class="px-5 py-2 bg-amber-50 border-b border-amber-200 flex items-center justify-between text-xs text-amber-900 shrink-0"
          >
            <div class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
              <span class="font-bold">Draf Baru (Belum Disimpan ke Database)</span>
            </div>
            <span class="text-[11px] text-amber-800">Klik tombol <strong>"Simpan ke Database"</strong> agar data tersimpan permanen.</span>
          </div>

          <!-- Toast Alert if Just Saved -->
          <div
            v-if="saveSuccessAlert"
            class="px-5 py-2 bg-indigo-600 text-white flex items-center justify-between text-xs shadow-inner shrink-0"
          >
            <div class="flex items-center gap-2">
              <svg class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="font-semibold">Data RPS berhasil disimpan ke database!</span>
            </div>
            <button @click="saveSuccessAlert = false" class="text-white/80 hover:text-white text-xs">✕</button>
          </div>

          <!-- Tab Navigation & Quick Stats Header -->
          <div class="px-5 py-2.5 bg-slate-100 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 shrink-0">
            <!-- Tab Switcher -->
            <div class="flex items-center gap-1.5 bg-slate-200/80 p-1 rounded-xl">
              <button
                type="button"
                @click="activeTab = 'header'"
                :class="[
                  'px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-2 cursor-pointer',
                  activeTab === 'header'
                    ? 'bg-white text-indigo-900 shadow-xs'
                    : 'text-slate-600 hover:text-slate-900'
                ]"
              >
                <span class="w-2 h-2 rounded-full" :class="activeTab === 'header' ? 'bg-indigo-600' : 'bg-slate-400'"></span>
                <span>1. Informasi Pokok (Template RPS.xlsx)</span>
              </button>

              <button
                type="button"
                @click="activeTab = 'meetings'"
                :class="[
                  'px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-2 cursor-pointer',
                  activeTab === 'meetings'
                    ? 'bg-white text-indigo-900 shadow-xs'
                    : 'text-slate-600 hover:text-slate-900'
                ]"
              >
                <span class="w-2 h-2 rounded-full" :class="activeTab === 'meetings' ? 'bg-indigo-600' : 'bg-slate-400'"></span>
                <span>2. Rincian 16 Sesi (Template Rincian RPS.xlsx)</span>
              </button>
            </div>

            <!-- Right Controls: Back to PDF / Info -->
            <div class="flex items-center gap-2">
              <span class="font-mono text-xs font-bold text-slate-800 bg-white px-2.5 py-1 rounded-lg border border-slate-200">
                {{ rpsInfo.kode_mk || kodeMk || 'KODE_MK' }}
              </span>
              <button
                type="button"
                @click="step = 'upload'"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 transition-colors cursor-pointer"
                title="Ganti atau unggah berkas PDF lain"
              >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                <span>Ganti PDF</span>
              </button>
            </div>
          </div>

          <!-- TAB 1: Template RPS.xlsx (Informasi Pokok RPS) -->
          <div v-show="activeTab === 'header'" class="flex-1 overflow-y-auto p-5 bg-slate-50 space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-4">
              <div class="border-b border-slate-100 pb-2.5 flex items-center justify-between">
                <div>
                  <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Identitas &amp; Pengesahan</h4>
                  <p class="text-[11px] text-slate-500">Informasi utama mata kuliah dan tahun kurikulum</p>
                </div>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-200">
                  Sheet: Format Isian
                </span>
              </div>

              <!-- Baris 1: Kurikulum, Kode MK, Tanggal Penyusunan -->
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Kurikulum <span class="text-rose-500">*</span></label>
                  <input
                    v-model="rpsInfo.kurikulum"
                    type="text"
                    placeholder="2024"
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Kode MK <span class="text-rose-500">*</span></label>
                  <input
                    v-model="rpsInfo.kode_mk"
                    type="text"
                    placeholder="RPL101"
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Penyusunan</label>
                  <input
                    v-model="rpsInfo.tanggal_penyusunan"
                    type="date"
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
              </div>

              <!-- Baris 2: Program Studi, Fakultas, Rumpun MK -->
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Program Studi</label>
                  <input
                    v-model="rpsInfo.prodi_nama"
                    type="text"
                    placeholder="cth: D4 Bisnis Digital"
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Fakultas / Institusi</label>
                  <input
                    v-model="rpsInfo.fakultas"
                    type="text"
                    placeholder="cth: POLITEKNIK KRAKATAU"
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Rumpun Mata Kuliah</label>
                  <input
                    v-model="rpsInfo.rumpun_mk"
                    type="text"
                    placeholder="cth: Bisnis & Manajemen Digital"
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
              </div>

              <!-- Baris 3: Bobot SKS, Semester, Matakuliah Syarat -->
              <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 pt-2">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Total SKS</label>
                  <input
                    v-model.number="rpsInfo.sks_total"
                    type="number"
                    min="1"
                    max="10"
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">SKS Teori / Prak</label>
                  <div class="flex items-center gap-1.5">
                    <input
                      v-model.number="rpsInfo.sks_teori"
                      type="number"
                      placeholder="T"
                      title="SKS Teori"
                      class="w-1/2 bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-center text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                    />
                    <span class="text-xs text-slate-400">/</span>
                    <input
                      v-model.number="rpsInfo.sks_prak"
                      type="number"
                      placeholder="P"
                      title="SKS Praktik"
                      class="w-1/2 bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-center text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                    />
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Semester</label>
                  <input
                    v-model.number="rpsInfo.semester"
                    type="number"
                    min="1"
                    max="8"
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs font-mono text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Matakuliah Syarat</label>
                  <input
                    v-model="rpsInfo.matakuliah_syarat"
                    type="text"
                    placeholder="-"
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
              </div>

              <!-- Baris 4: Dosen Pengampu, RMK, Kaprodi -->
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Dosen Pengampu</label>
                  <input
                    v-model="rpsInfo.dosen_pengampu"
                    type="text"
                    placeholder="Nama dosen pengampu..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Koordinator RMK</label>
                  <input
                    v-model="rpsInfo.koordinator_rmk"
                    type="text"
                    placeholder="Koordinator RMK..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Ketua Program Studi</label>
                  <input
                    v-model="rpsInfo.kaprodi"
                    type="text"
                    placeholder="Ketua Program Studi..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500"
                  />
                </div>
              </div>

              <!-- CPL-PRODI & Bahan Kajian -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">CPL-PRODI yang Dibebankan pada MK</label>
                  <textarea
                    v-model="rpsInfo.cpl_prodi"
                    rows="3"
                    placeholder="Capaian Pembelajaran Lulusan Program Studi..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 leading-relaxed"
                  ></textarea>
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Bahan Kajian / Pokok Bahasan</label>
                  <textarea
                    v-model="rpsInfo.bahan_kajian"
                    rows="3"
                    placeholder="Daftar pokok bahasan / bahan kajian perkuliahan..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 leading-relaxed"
                  ></textarea>
                </div>
              </div>

              <!-- Deskripsi IND & ENG -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Mata Kuliah (IND)</label>
                  <textarea
                    v-model="rpsInfo.deskripsi_ind"
                    rows="3"
                    placeholder="Deskripsi singkat materi dan ruang lingkup mata kuliah dalam bahasa Indonesia..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 leading-relaxed"
                  ></textarea>
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Mata Kuliah (ENG)</label>
                  <textarea
                    v-model="rpsInfo.deskripsi_eng"
                    rows="3"
                    placeholder="Brief description and scope of the course in English..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 leading-relaxed"
                  ></textarea>
                </div>
              </div>

              <!-- Tujuan & Materi Ringkas -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Tujuan Mata Kuliah</label>
                  <textarea
                    v-model="rpsInfo.tujuan_mk"
                    rows="3"
                    placeholder="Capaian dan tujuan utama pembelajaran yang diharapkan setelah menyelesaikan mata kuliah ini..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 leading-relaxed"
                  ></textarea>
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Materi Pembelajaran (Pokok Bahasan)</label>
                  <textarea
                    v-model="rpsInfo.materi_pembelajaran"
                    rows="3"
                    placeholder="Daftar pokok bahasan / topik inti perkuliahan..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 leading-relaxed"
                  ></textarea>
                </div>
              </div>

              <!-- Pustaka Utama & Pendukung -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Pustaka Utama (Buku Teks Wajib)</label>
                  <textarea
                    v-model="rpsInfo.pustaka_utama"
                    rows="3"
                    placeholder="Daftar buku referensi utama / buku ajar..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 leading-relaxed"
                  ></textarea>
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Pustaka Pendukung</label>
                  <textarea
                    v-model="rpsInfo.pustaka_pendukung"
                    rows="3"
                    placeholder="Jurnal, artikel ilmiah, atau dokumen referensi tambahan..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 leading-relaxed"
                  ></textarea>
                </div>
              </div>

              <!-- Media Perangkat Lunak & Keras -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Media Perangkat Lunak (Software)</label>
                  <textarea
                    v-model="rpsInfo.media_software"
                    rows="2"
                    placeholder="cth: OS Windows/Linux, VS Code, Node.js, Web Browser..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 leading-relaxed"
                  ></textarea>
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Media Perangkat Keras (Hardware)</label>
                  <textarea
                    v-model="rpsInfo.media_hardware"
                    rows="2"
                    placeholder="cth: PC / Laptop, Proyektor LCD, Akses Jaringan LAN/WiFi..."
                    class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 leading-relaxed"
                  ></textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 2: Template Rincian RPS.xlsx (16 Pertemuan) -->
          <div v-show="activeTab === 'meetings'" class="flex-1 flex flex-col overflow-hidden">
            <!-- Sub Control Bar -->
            <div class="p-3 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 shrink-0">
              <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-700">Tabel 16 Sesi Perkuliahan:</span>
                <span class="text-[11px] text-slate-500">({{ meetings.length }} baris terdaftar)</span>
              </div>

              <!-- Bobot Indicator & Auto Balance -->
              <div class="flex items-center gap-2">
                <div
                  :class="[
                    'px-3 py-1 rounded-lg text-xs font-bold flex items-center gap-1.5 border',
                    totalBobot === 100
                      ? 'bg-emerald-50 text-emerald-700 border-emerald-300'
                      : 'bg-amber-50 text-amber-800 border-amber-300'
                  ]"
                >
                  <span>Total Bobot:</span>
                  <span class="font-mono text-sm">{{ totalBobot }}%</span>
                  <span v-if="totalBobot === 100" class="text-emerald-600 text-[11px]">✓ Pas 100%</span>
                  <span v-else class="text-amber-700 text-[10px]">(Harus 100%)</span>
                </div>

                <button
                  type="button"
                  @click="autoBalanceBobot"
                  class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 transition-colors shadow-2xs cursor-pointer"
                  title="Distribusi bobot otomatis seimbang 100%"
                >
                  ⚡ Seimbangkan Bobot
                </button>

                <button
                  type="button"
                  @click="addMeetingRow"
                  class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 transition-colors cursor-pointer"
                >
                  <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                  </svg>
                  <span>Tambah Baris</span>
                </button>
              </div>
            </div>

            <!-- Table Container (Scrollable) -->
            <div class="overflow-auto flex-1 p-3 bg-slate-100/60">
              <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <table class="w-full text-left text-xs border-collapse">
                  <thead class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold text-slate-600 uppercase tracking-wider sticky top-0 z-10 shadow-2xs">
                    <tr>
                      <th class="py-2.5 px-2 w-12 text-center">Ke-</th>
                      <th class="py-2.5 px-2 w-24">CPMK</th>
                      <th class="py-2.5 px-2 w-24 text-center">Jenis</th>
                      <th class="py-2.5 px-3 min-w-[220px]">Kemampuan Akhir (Sub-CPMK)</th>
                      <th class="py-2.5 px-3 min-w-[220px]">Materi Pembelajaran (IND)</th>
                      <th class="py-2.5 px-3 min-w-[180px]">Materi (EN)</th>
                      <th class="py-2.5 px-3 min-w-[170px]">Indikator Penilaian</th>
                      <th class="py-2.5 px-3 min-w-[160px]">Bentuk &amp; Kriteria</th>
                      <th class="py-2.5 px-3 min-w-[160px]">Metode Luring</th>
                      <th class="py-2.5 px-3 min-w-[150px]">Metode Daring</th>
                      <th class="py-2.5 px-2 w-20 text-center">Bobot (%)</th>
                      <th class="py-2.5 px-1 w-10 text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100">
                    <tr
                      v-for="(item, idx) in meetings"
                      :key="idx"
                      :class="[
                        'hover:bg-indigo-50/20 transition-colors',
                        item.id_jenis === 'T' ? 'bg-amber-50/50' : (item.id_jenis === 'A' ? 'bg-purple-50/50' : '')
                      ]"
                    >
                      <!-- Pertemuan Ke- -->
                      <td class="py-2 px-2 text-center font-mono font-bold text-slate-800">
                        <input
                          v-model.number="item.pertemuan_ke"
                          type="number"
                          min="1"
                          max="32"
                          class="w-10 text-center py-1 bg-slate-50 border border-slate-200 rounded font-mono text-xs focus:bg-white focus:outline-none focus:border-indigo-500"
                        />
                      </td>

                      <!-- CPMK -->
                      <td class="py-2 px-2">
                        <input
                          v-model="item.cpmk"
                          type="text"
                          placeholder="CPMK-1"
                          class="w-full py-1 px-2 bg-slate-50 border border-slate-200 rounded text-xs font-mono focus:bg-white focus:outline-none focus:border-indigo-500"
                        />
                      </td>

                      <!-- ID Jenis -->
                      <td class="py-2 px-2 text-center">
                        <select
                          v-model="item.id_jenis"
                          :class="[
                            'w-full py-1 px-1 text-[11px] font-bold rounded border focus:outline-none',
                            item.id_jenis === 'K' ? 'bg-blue-50 text-blue-700 border-blue-200' :
                            item.id_jenis === 'P' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                            item.id_jenis === 'T' ? 'bg-amber-100 text-amber-800 border-amber-300 font-extrabold' :
                            'bg-purple-100 text-purple-800 border-purple-300 font-extrabold'
                          ]"
                        >
                          <option value="K">K (Kuliah)</option>
                          <option value="P">P (Praktikum)</option>
                          <option value="T">T (UTS)</option>
                          <option value="A">A (UAS)</option>
                        </select>
                      </td>

                      <!-- Sub-CPMK -->
                      <td class="py-2 px-2">
                        <textarea
                          v-model="item.sub_cpmk"
                          rows="2"
                          placeholder="Kemampuan akhir yang diharapkan (Sub-CPMK)..."
                          class="w-full py-1 px-2 bg-slate-50 border border-slate-200 rounded text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-500 leading-snug"
                        ></textarea>
                      </td>

                      <!-- Materi IND -->
                      <td class="py-2 px-2">
                        <textarea
                          v-model="item.materi_ind"
                          rows="2"
                          placeholder="Materi pembelajaran dalam bahasa Indonesia..."
                          class="w-full py-1 px-2 bg-slate-50 border border-slate-200 rounded text-xs focus:bg-white focus:outline-none focus:border-indigo-500 leading-snug"
                        ></textarea>
                      </td>

                      <!-- Materi EN -->
                      <td class="py-2 px-2">
                        <textarea
                          v-model="item.materi_en"
                          rows="2"
                          placeholder="Course topics in English..."
                          class="w-full py-1 px-2 bg-slate-50 border border-slate-200 rounded text-xs text-slate-600 focus:bg-white focus:outline-none focus:border-indigo-500 leading-snug"
                        ></textarea>
                      </td>

                      <!-- Indikator -->
                      <td class="py-2 px-2">
                        <textarea
                          v-model="item.indikator"
                          rows="2"
                          placeholder="Indikator penilaian..."
                          class="w-full py-1 px-2 bg-slate-50 border border-slate-200 rounded text-[11px] text-slate-700 focus:bg-white focus:outline-none focus:border-indigo-500 leading-snug"
                        ></textarea>
                      </td>

                      <!-- Bentuk Kriteria -->
                      <td class="py-2 px-2">
                        <textarea
                          v-model="item.bentuk_kriteria"
                          rows="2"
                          placeholder="Bentuk dan kriteria..."
                          class="w-full py-1 px-2 bg-slate-50 border border-slate-200 rounded text-[11px] text-slate-700 focus:bg-white focus:outline-none focus:border-indigo-500 leading-snug"
                        ></textarea>
                      </td>

                      <!-- Metode Luring -->
                      <td class="py-2 px-2">
                        <textarea
                          v-model="item.metode_luring"
                          rows="2"
                          placeholder="Metode luring..."
                          class="w-full py-1 px-2 bg-slate-50 border border-slate-200 rounded text-[11px] text-slate-700 focus:bg-white focus:outline-none focus:border-indigo-500 leading-snug"
                        ></textarea>
                      </td>

                      <!-- Metode Daring -->
                      <td class="py-2 px-2">
                        <textarea
                          v-model="item.metode_daring"
                          rows="2"
                          placeholder="Metode daring..."
                          class="w-full py-1 px-2 bg-slate-50 border border-slate-200 rounded text-[11px] text-slate-700 focus:bg-white focus:outline-none focus:border-indigo-500 leading-snug"
                        ></textarea>
                      </td>

                      <!-- Bobot (%) -->
                      <td class="py-2 px-2 text-center font-mono">
                        <input
                          v-model.number="item.bobot"
                          type="number"
                          step="0.5"
                          min="0"
                          max="100"
                          class="w-16 text-right py-1 px-2 bg-slate-50 border border-slate-200 rounded font-mono text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-500"
                        />
                      </td>

                      <!-- Delete Row -->
                      <td class="py-2 px-1 text-center">
                        <button
                          type="button"
                          @click="removeMeetingRow(idx)"
                          class="p-1 text-slate-400 hover:text-rose-600 rounded hover:bg-rose-50 transition-colors cursor-pointer"
                          title="Hapus baris ini"
                        >
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Modal Footer with Both Download Options -->
          <div class="px-5 py-3.5 bg-white border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-3 shrink-0">
            <div class="text-[11px] text-slate-500 flex items-center gap-2">
              <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span>Format keluaran 100% kompatibel untuk diimpor ke modul RPS SIAKAD</span>
            </div>

            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto justify-end">
              <button
                type="button"
                @click="close()"
                :disabled="exportingHeader || exportingMeetings || exportingDocx || savingToDb"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
              >
                Tutup
              </button>

              <!-- Simpan ke Database -->
              <button
                type="button"
                @click="saveToDb"
                :disabled="savingToDb || meetings.length === 0"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-indigo-700 hover:bg-indigo-800 border border-indigo-700 transition-colors disabled:opacity-50 shadow-sm cursor-pointer"
                title="Simpan seluruh data RPS ke database agar tersimpan permanen"
              >
                <svg v-if="savingToDb" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg v-else class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                <span>{{ savingToDb ? 'Menyimpan...' : 'Simpan ke Database' }}</span>
              </button>

              <!-- Download 1: Template RPS.xlsx -->
              <button
                type="button"
                @click="downloadHeaderExcel"
                :disabled="exportingHeader"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 transition-colors disabled:opacity-50 shadow-2xs cursor-pointer"
                title="Unduh berkas informasi pokok sesuai format Template RPS.xlsx"
              >
                <svg v-if="exportingHeader" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg v-else class="w-3.5 h-3.5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>{{ exportingHeader ? 'Mengunduh...' : 'Download Template RPS (.xlsx)' }}</span>
              </button>

              <!-- Download 2: Template Rincian RPS.xlsx -->
              <button
                type="button"
                @click="downloadMeetingsExcel"
                :disabled="exportingMeetings || meetings.length === 0"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors disabled:opacity-50 shadow-sm cursor-pointer"
                title="Unduh 16 pertemuan sesuai format Template Rincian RPS.xlsx"
              >
                <svg v-if="exportingMeetings" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg v-else class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>{{ exportingMeetings ? 'Mengunduh...' : 'Download Template Rincian RPS (.xlsx)' }}</span>
              </button>

              <!-- Download 3: Format Word (.docx) -->
              <button
                type="button"
                @click="downloadDocx"
                :disabled="exportingDocx || meetings.length === 0"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 transition-colors disabled:opacity-50 shadow-sm cursor-pointer"
                title="Unduh dokumen lengkap format Microsoft Word (.docx)"
              >
                <svg v-if="exportingDocx" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg v-else class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>{{ exportingDocx ? 'Mengunduh...' : 'Download Format Word (.docx)' }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  show: {
    type: Boolean,
    default: false,
  },
  initialMataKuliah: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['update:show', 'close', 'saved']);

// State
const step = ref('upload'); // 'upload' | 'editor'
const activeTab = ref('header'); // 'header' | 'meetings'
const fileInputRef = ref(null);
const selectedFile = ref(null);
const dragOver = ref(false);
const loading = ref(false);
const loadingSaved = ref(false);
const savingToDb = ref(false);
const loadedFromDb = ref(false);
const savedAt = ref(null);
const saveSuccessAlert = ref(false);
const exportingHeader = ref(false);
const exportingMeetings = ref(false);
const exportingDocx = ref(false);

const kodeMk = ref('');
const namaMk = ref('');
const kurikulum = ref('');

const rpsInfo = ref({
  kurikulum: '',
  kode_mk: '',
  nama_mk: '',
  prodi_nama: 'D4 Bisnis Digital',
  fakultas: 'POLITEKNIK KRAKATAU',
  sks_total: 3,
  sks_teori: 2,
  sks_prak: 1,
  semester: 1,
  rumpun_mk: 'Bisnis & Manajemen Digital',
  dosen_pengampu: '',
  koordinator_rmk: '',
  kaprodi: '',
  matakuliah_syarat: '-',
  cpl_prodi: '',
  bahan_kajian: '',
  tanggal_penyusunan: '',
  deskripsi_ind: '',
  deskripsi_eng: '',
  tujuan_mk: '',
  materi_pembelajaran: '',
  pustaka_utama: '',
  pustaka_pendukung: '',
  media_software: '',
  media_hardware: '',
  rencana_evaluasi: '',
});

const meetings = ref([]);

// Fetch saved RPS from database for the given course
const checkAndLoadSavedRps = async (mk) => {
  if (!mk || !mk.id) return;
  loadingSaved.value = true;
  try {
    const res = await fetch(`/kurikulum/${mk.id}/rps`, {
      headers: {
        'Accept': 'application/json',
      },
    });
    const result = await res.json();
    if (result.success && result.has_rps) {
      meetings.value = result.data || [];
      if (result.rps_info) {
        rpsInfo.value = { ...rpsInfo.value, ...result.rps_info };
      }
      loadedFromDb.value = true;
      savedAt.value = result.updated_at || null;
      step.value = 'editor';
    } else {
      loadedFromDb.value = false;
      savedAt.value = null;
      step.value = 'upload';
    }
  } catch (err) {
    console.error('Failed to check saved RPS:', err);
    loadedFromDb.value = false;
    savedAt.value = null;
    step.value = 'upload';
  } finally {
    loadingSaved.value = false;
  }
};

// Watch for initialMataKuliah changes
watch(
  () => props.initialMataKuliah,
  (val) => {
    if (val) {
      kodeMk.value = val.kode_mk || '';
      namaMk.value = val.nama_mk || '';
      kurikulum.value = val.kurikulum || '';
      rpsInfo.value.kode_mk = val.kode_mk || '';
      rpsInfo.value.kurikulum = val.kurikulum || '';
    }
  },
  { immediate: true }
);

// Reset / Check when modal opens
watch(
  () => props.show,
  async (isOpen) => {
    if (isOpen) {
      saveSuccessAlert.value = false;
      selectedFile.value = null;
      activeTab.value = 'header';
      if (props.initialMataKuliah) {
        kodeMk.value = props.initialMataKuliah.kode_mk || '';
        namaMk.value = props.initialMataKuliah.nama_mk || '';
        kurikulum.value = props.initialMataKuliah.kurikulum || '';
        rpsInfo.value.kode_mk = props.initialMataKuliah.kode_mk || '';
        rpsInfo.value.kurikulum = props.initialMataKuliah.kurikulum || '';
        await checkAndLoadSavedRps(props.initialMataKuliah);
      } else {
        loadedFromDb.value = false;
        savedAt.value = null;
        step.value = 'upload';
      }
    }
  }
);

// Computed total bobot
const totalBobot = computed(() => {
  const sum = meetings.value.reduce((acc, curr) => acc + (parseFloat(curr.bobot) || 0), 0);
  return Math.round(sum * 10) / 10;
});

const close = () => {
  emit('update:show', false);
  emit('close');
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

// Start extraction from PDF
const startExtraction = async () => {
  if (!selectedFile.value) return;
  loading.value = true;

  try {
    const formData = new FormData();
    formData.append('pdf_file', selectedFile.value);
    if (kodeMk.value) formData.append('kode_mk', kodeMk.value);
    if (namaMk.value) formData.append('nama_mk', namaMk.value);
    if (kurikulum.value) formData.append('kurikulum', kurikulum.value);

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const res = await fetch('/kurikulum/rps/extract', {
      method: 'POST',
      body: formData,
      headers: {
        'Accept': 'application/json',
        ...(token ? { 'X-CSRF-TOKEN': token } : {}),
      },
    });

    const result = await res.json();
    if (result.success) {
      meetings.value = result.data || [];
      if (result.rps_info) {
        rpsInfo.value = result.rps_info;
      }
      step.value = 'editor';
    } else {
      alert(result.message || 'Gagal mengekstrak berkas PDF.');
    }
  } catch (err) {
    console.error('Extraction error:', err);
    alert('Terjadi kesalahan saat memproses file PDF.');
  } finally {
    loading.value = false;
  }
};

// Generate clean default drafts without PDF
const generateCleanDraft = async () => {
  loading.value = true;
  try {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const res = await fetch('/kurikulum/rps/extract', {
      method: 'POST',
      body: JSON.stringify({
        kode_mk: kodeMk.value,
        nama_mk: namaMk.value,
        kurikulum: kurikulum.value,
      }),
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(token ? { 'X-CSRF-TOKEN': token } : {}),
      },
    });

    const result = await res.json();
    if (result.success) {
      meetings.value = result.data || [];
      if (result.rps_info) {
        rpsInfo.value = result.rps_info;
      }
      step.value = 'editor';
    }
  } catch (err) {
    console.error('Draft generation error:', err);
  } finally {
    loading.value = false;
  }
};

// Add meeting row
const addMeetingRow = () => {
  const nextNum = meetings.value.length + 1;
  const isUts = nextNum === 8;
  const isUas = nextNum === 16;
  meetings.value.push({
    pertemuan_ke: nextNum,
    cpmk: 'CPMK-' + Math.ceil(nextNum / 4),
    sub_cpmk: isUts ? 'Ujian Tengah Semester (UTS): Evaluasi capaian sesi 1 s.d. 7' : (isUas ? 'Ujian Akhir Semester (UAS): Evaluasi komprehensif' : `Mahasiswa mampu memahami konsep materi sesi ke-${nextNum}`),
    id_jenis: isUts ? 'T' : (isUas ? 'A' : 'K'),
    materi_ind: isUts ? 'Ujian Tengah Semester (UTS)' : (isUas ? 'Ujian Akhir Semester (UAS)' : `Materi perkuliahan sesi ke-${nextNum}`),
    materi_en: isUts ? 'Midterm Exam (UTS)' : (isUas ? 'Final Exam (UAS)' : `Course topics for session ${nextNum}`),
    indikator: 'Ketepatan pemahaman konsep materi',
    bentuk_kriteria: 'Kuis, tugas mandiri, keaktifan diskusi',
    metode_luring: '1. Kuliah Tatap Muka\n2. Diskusi Kelompok & Tanya Jawab',
    metode_daring: '1. LMS Pembahasan materi\n2. Pengumpulan tugas online',
    bobot: isUts ? 20 : (isUas ? 25 : 5),
  });
};

// Remove meeting row
const removeMeetingRow = (index) => {
  meetings.value.splice(index, 1);
  meetings.value.forEach((m, idx) => {
    m.pertemuan_ke = idx + 1;
  });
};

// Auto-balance weights
const autoBalanceBobot = () => {
  if (meetings.value.length === 0) return;

  const count = meetings.value.length;
  if (count === 16) {
    meetings.value.forEach((m) => {
      if (m.pertemuan_ke === 8) m.bobot = 20;
      else if (m.pertemuan_ke === 16) m.bobot = 25;
      else if (m.pertemuan_ke === 4 || m.pertemuan_ke === 12) m.bobot = 10;
      else m.bobot = 3;
    });
    meetings.value[0].bobot = 5;
    meetings.value[1].bobot = 4;
  } else {
    const perRow = Math.floor((100 / count) * 10) / 10;
    meetings.value.forEach((m) => {
      m.bobot = perRow;
    });
    const currentSum = meetings.value.reduce((acc, c) => acc + c.bobot, 0);
    const diff = Math.round((100 - currentSum) * 10) / 10;
    if (diff !== 0 && meetings.value.length > 0) {
      meetings.value[meetings.value.length - 1].bobot = Math.round((meetings.value[meetings.value.length - 1].bobot + diff) * 10) / 10;
    }
  }
};

// Download Template RPS.xlsx (Header info)
const downloadHeaderExcel = async () => {
  if (!rpsInfo.value.kode_mk && !kodeMk.value) {
    alert('Kode MK wajib diisi.');
    return;
  }
  exportingHeader.value = true;

  try {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const res = await fetch('/kurikulum/rps/export-header-excel', {
      method: 'POST',
      body: JSON.stringify({
        ...rpsInfo.value,
        kode_mk: rpsInfo.value.kode_mk || kodeMk.value,
        kurikulum: rpsInfo.value.kurikulum || kurikulum.value,
      }),
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ...(token ? { 'X-CSRF-TOKEN': token } : {}),
      },
    });

    if (!res.ok) {
      const errJson = await res.json().catch(() => ({}));
      alert(errJson.message || 'Gagal mengekspor berkas Template RPS.xlsx.');
      return;
    }

    const blob = await res.blob();
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    const safeKode = (rpsInfo.value.kode_mk || kodeMk.value || 'MataKuliah').replace(/[^A-Za-z0-9_-]/g, '_');
    a.download = `Template_RPS_${safeKode}.xlsx`;
    document.body.appendChild(a);
    a.click();
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
  } catch (err) {
    console.error('Export Header error:', err);
    alert('Terjadi kesalahan saat mengunduh berkas Template RPS.xlsx.');
  } finally {
    exportingHeader.value = false;
  }
};

// Download Template Rincian RPS.xlsx (Meetings)
const downloadMeetingsExcel = async () => {
  if (meetings.value.length === 0) return;
  exportingMeetings.value = true;

  try {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const res = await fetch('/kurikulum/rps/export-excel', {
      method: 'POST',
      body: JSON.stringify({
        kode_mk: rpsInfo.value.kode_mk || kodeMk.value,
        nama_mk: namaMk.value,
        meetings: meetings.value,
      }),
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ...(token ? { 'X-CSRF-TOKEN': token } : {}),
      },
    });

    if (!res.ok) {
      const errJson = await res.json().catch(() => ({}));
      alert(errJson.message || 'Gagal mengekspor berkas Template Rincian RPS.xlsx.');
      return;
    }

    const blob = await res.blob();
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    const safeKode = (rpsInfo.value.kode_mk || kodeMk.value || 'MataKuliah').replace(/[^A-Za-z0-9_-]/g, '_');
    a.download = `Template_Rincian_RPS_${safeKode}.xlsx`;
    document.body.appendChild(a);
    a.click();
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
  } catch (err) {
    console.error('Export Meetings error:', err);
    alert('Terjadi kesalahan saat mengunduh berkas Template Rincian RPS.xlsx.');
  } finally {
    exportingMeetings.value = false;
  }
};

// Download Complete RPS in Word (.docx) Format
const downloadDocx = async () => {
  if (meetings.value.length === 0) return;
  exportingDocx.value = true;

  try {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const res = await fetch('/kurikulum/rps/export-docx', {
      method: 'POST',
      body: JSON.stringify({
        kode_mk: rpsInfo.value.kode_mk || kodeMk.value,
        nama_mk: namaMk.value,
        rps_info: rpsInfo.value,
        meetings: meetings.value,
      }),
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ...(token ? { 'X-CSRF-TOKEN': token } : {}),
      },
    });

    if (!res.ok) {
      const errJson = await res.json().catch(() => ({}));
      alert(errJson.message || 'Gagal mengekspor berkas Word (.docx).');
      return;
    }

    const blob = await res.blob();
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    const safeKode = (rpsInfo.value.kode_mk || kodeMk.value || 'MataKuliah').replace(/[^A-Za-z0-9_-]/g, '_');
    a.download = `RPS_${safeKode}.docx`;
    document.body.appendChild(a);
    a.click();
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
  } catch (err) {
    console.error('Export DOCX error:', err);
    alert('Terjadi kesalahan saat mengunduh berkas Word (.docx).');
  } finally {
    exportingDocx.value = false;
  }
};

// Save RPS to Database
const saveToDb = async () => {
  if (meetings.value.length === 0) {
    alert('Rincian pertemuan RPS masih kosong.');
    return;
  }

  savingToDb.value = true;
  saveSuccessAlert.value = false;

  try {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const payload = {
      mata_kuliah_id: props.initialMataKuliah?.id || null,
      kode_mk: rpsInfo.value.kode_mk || kodeMk.value,
      nama_mk: namaMk.value,
      kurikulum: rpsInfo.value.kurikulum || kurikulum.value,
      rps_info: {
        ...rpsInfo.value,
        kode_mk: rpsInfo.value.kode_mk || kodeMk.value,
        kurikulum: rpsInfo.value.kurikulum || kurikulum.value,
      },
      meetings: meetings.value,
    };

    const res = await fetch('/kurikulum/rps/save', {
      method: 'POST',
      body: JSON.stringify(payload),
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(token ? { 'X-CSRF-TOKEN': token } : {}),
      },
    });

    const result = await res.json();
    if (result.success) {
      loadedFromDb.value = true;
      savedAt.value = result.updated_at || 'Baru saja';
      saveSuccessAlert.value = true;
      emit('saved', {
        mata_kuliah_id: props.initialMataKuliah?.id,
        kode_mk: payload.kode_mk,
      });
      setTimeout(() => {
        saveSuccessAlert.value = false;
      }, 4000);
    } else {
      alert(result.message || 'Gagal menyimpan RPS ke database.');
    }
  } catch (err) {
    console.error('Save RPS error:', err);
    alert('Terjadi kesalahan saat menyimpan data RPS ke database.');
  } finally {
    savingToDb.value = false;
  }
};
</script>
