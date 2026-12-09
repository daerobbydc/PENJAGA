<template>
  <div class="print-sheet-wrapper min-h-screen bg-slate-100 dark:bg-slate-950 text-slate-900 flex flex-col font-sans print:bg-white print:min-h-0 print:p-0">
    <!-- Top Action Bar (Hidden on Print) -->
    <header class="bg-gradient-to-r from-[#061844] via-[#0a2563] to-[#061844] text-white border-b-2 border-amber-500 sticky top-0 z-30 shadow-md print:hidden">
      <div class="max-w-5xl mx-auto px-4 py-2.5 flex flex-wrap items-center justify-between gap-3">
        <!-- Left: Back & Breadcrumbs -->
        <div class="flex items-center gap-3">
          <Link
            :href="route('rekap-dosen.index')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-white/10 hover:bg-white/20 text-white border border-white/15 transition-colors"
          >
            <svg class="w-4 h-4 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali</span>
          </Link>

          <div class="hidden sm:flex items-center gap-2 text-xs">
            <span class="text-slate-300">Rekap Dosen</span>
            <span class="text-slate-500">/</span>
            <span class="font-bold text-white">Surat Penunjukan Tugas Mengajar</span>
          </div>
        </div>

        <!-- Middle: Quick Lecturer Switcher -->
        <div class="flex items-center gap-2">
          <span class="text-xs text-slate-300 hidden md:inline">Pilih Dosen:</span>
          <select
            v-model="selectedDosenId"
            @change="switchDosen"
            class="bg-[#061844] text-slate-100 border border-white/20 rounded-xl text-xs px-3 py-1.5 focus:outline-none focus:border-amber-400 max-w-[220px] sm:max-w-xs truncate cursor-pointer"
          >
            <option v-for="d in allActiveDosens" :key="d.id" :value="d.id">
              {{ d.nama }}
            </option>
          </select>
        </div>

        <!-- Right: Settings & Print Buttons -->
        <div class="flex items-center gap-2">
          <button
            @click="showSettingsModal = true"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-white/10 hover:bg-white/20 text-white border border-white/15 transition-colors cursor-pointer"
            title="Ubah nomor surat, tanggal, periode berlaku, dan pejabat penandatangan"
          >
            <svg class="w-3.5 h-3.5 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Atur Surat</span>
          </button>

          <button
            @click="triggerPrint"
            class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl text-xs font-black bg-amber-500 hover:bg-amber-400 text-[#061844] shadow-sm transition-colors cursor-pointer"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak / Simpan PDF</span>
          </button>
        </div>
      </div>
    </header>

    <!-- Document Preview Canvas -->
    <main class="flex-1 py-8 px-4 flex justify-center print:p-0 print:m-0">
      <!-- Official Paper Container (Matching Exact POLKA Template) -->
      <article
        class="bg-white text-black shadow-2xl border border-slate-300 w-full max-w-[210mm] min-h-[297mm] px-12 py-10 mx-auto flex flex-col justify-between font-serif text-[11px] leading-relaxed print:shadow-none print:border-none print:p-0 print:max-w-full print:min-h-0"
        style="box-sizing: border-box;"
      >
        <div>
          <!-- ======================================================== -->
          <!-- 1. KOP SURAT                                             -->
          <!-- ======================================================== -->
          <div class="flex items-center gap-4 pb-2 mb-3">
            <!-- Official Round Seal Logo / Custom Uploaded Logo -->
            <div class="w-20 h-20 shrink-0 flex items-center justify-center">
              <img
                v-if="appSetting.logo_url"
                :src="appSetting.logo_url"
                alt="Logo Institusi"
                class="w-20 h-20 object-contain"
              />
              <svg v-else class="w-20 h-20" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Outer Golden/Yellow Ring -->
                <circle cx="50" cy="50" r="48" fill="#facc15" stroke="#ca8a04" stroke-width="2" />
                <circle cx="50" cy="50" r="41" fill="#1e3a8a" stroke="#ca8a04" stroke-width="1.5" />
                <!-- Text on ring: POLITEKNIK KRAKATAU CILEGON -->
                <path id="textCircleTop" d="M 18,50 A 32,32 0 1,1 82,50" fill="none" />
                <path id="textCircleBottom" d="M 82,50 A 32,32 0 0,1 18,50" fill="none" />
                <!-- Center Emblem Base -->
                <circle cx="50" cy="50" r="29" fill="#ffffff" />
                <!-- Mountain Krakatau in green/blue -->
                <polygon points="50,28 67,52 33,52" fill="#1e40af" />
                <polygon points="50,28 59,52 41,52" fill="#3b82f6" />
                <!-- Sun rays -->
                <circle cx="50" cy="36" r="4" fill="#f59e0b" />
                <!-- Sea waves -->
                <path d="M30 52 Q40 48 50 52 Q60 56 70 52 L70 65 Q60 61 50 65 Q40 69 30 65 Z" fill="#0284c7" />
                <path d="M30 58 Q40 54 50 58 Q60 62 70 58 L70 68 Q60 64 50 68 Q40 72 30 68 Z" fill="#0369a1" />
                <!-- Golden gear/cog base -->
                <rect x="42" y="68" width="16" height="5" rx="1" fill="#eab308" stroke="#ca8a04" stroke-width="0.5" />
                <!-- Ring text simulation -->
                <text font-family="Arial, sans-serif" font-weight="900" font-size="6.5" fill="#1e3a8a" text-anchor="middle">
                  <textPath href="#textCircleTop" startOffset="50%">{{ appSetting.nama_pt || 'POLITEKNIK KRAKATAU' }}</textPath>
                </text>
                <text font-family="Arial, sans-serif" font-weight="900" font-size="6.5" fill="#1e3a8a" text-anchor="middle">
                  <textPath href="#textCircleBottom" startOffset="50%">{{ (appSetting.kota || 'CILEGON').toUpperCase() }}</textPath>
                </text>
              </svg>
            </div>

            <!-- Kop Text Details -->
            <div class="flex-1 font-sans">
              <div class="text-[24px] font-black tracking-tight leading-none uppercase">
                <span class="text-[#16468a]">{{ kopNamaPtParts.first }}</span>
                <span v-if="kopNamaPtParts.rest" class="text-[#e85d04]"> {{ kopNamaPtParts.rest }}</span>
              </div>
              <div class="text-[7.5px] font-semibold text-[#16468a] leading-tight mt-1 tracking-tight">
                <template v-for="(prodiName, idx) in kopProdiList" :key="prodiName">
                  <span>{{ prodiName }}</span>
                  <span v-if="idx < kopProdiList.length - 1" class="text-[#e85d04] font-bold mx-1">|</span>
                </template>
              </div>
              <div class="text-[10.5px] font-bold text-[#16468a] mt-0.5 leading-tight">
                SK Mendiknas No. 15/D/O/1999
              </div>
              <div class="text-[9.5px] text-slate-600 leading-tight mt-0.5">
                {{ appSetting.alamat || 'Komplek Bonakarta Blok B07 Jl. S.A Tirtayasa No. 49, Kota Cilegon' }}
              </div>
            </div>
          </div>

          <!-- ======================================================== -->
          <!-- 2. JUDUL & NOMOR SURAT                                   -->
          <!-- ======================================================== -->
          <div class="text-center mb-4 print:mb-3 font-sans">
            <div class="font-bold text-[13px] tracking-wide text-black uppercase">
              SURAT PENUNJUKAN TUGAS MENGAJAR
            </div>
            <div class="font-bold text-[13px] tracking-wide text-black uppercase">
              {{ appSetting.nama_pt || 'POLITEKNIK KRAKATAU' }}
            </div>
            <div class="font-bold text-[11px] mt-0.5 tracking-normal">
              NOMOR : <span class="font-mono font-bold">{{ letterData.nomor_surat }}</span>
            </div>
          </div>

          <!-- ======================================================== -->
          <!-- 3. KONSIDERANS: MENIMBANG & MENGINGAT                    -->
          <!-- ======================================================== -->
          <div class="space-y-1.5 mb-4 text-[10.5px]">
            <!-- Menimbang -->
            <div class="flex items-start">
              <div class="w-24 shrink-0 font-normal">Menimbang</div>
              <div class="w-3 shrink-0 text-center">:</div>
              <div class="flex-1 space-y-0.5">
                <div class="flex items-start gap-1.5">
                  <span class="w-3 shrink-0">1.</span>
                  <span>Bahwa dalam rangka proses belajar mengajar Program Diploma dan Sarjana di {{ appSetting.nama_pt || 'Politeknik Krakatau' }}</span>
                </div>
                <div class="flex items-start gap-1.5">
                  <span class="w-3 shrink-0">2.</span>
                  <span>Perlu adanya tertib administrasi di Lingkungan {{ appSetting.nama_pt || 'Politeknik Krakatau' }}</span>
                </div>
                <div class="flex items-start gap-1.5">
                  <span class="w-3 shrink-0">3.</span>
                  <span>Perlu adanya Ketepatan untuk menugaskan Dosen {{ appSetting.nama_pt || 'Politeknik Krakatau' }}</span>
                </div>
              </div>
            </div>

            <!-- Mengingat -->
            <div class="flex items-start">
              <div class="w-24 shrink-0 font-normal">Mengingat</div>
              <div class="w-3 shrink-0 text-center">:</div>
              <div class="flex-1 space-y-0.5">
                <div class="flex items-start gap-1.5">
                  <span class="w-3 shrink-0">1.</span>
                  <span>Undang-Undang RI No.20 Tahun 2003 Tentang Sistem Pendidikan Tinggi</span>
                </div>
                <div class="flex items-start gap-1.5">
                  <span class="w-3 shrink-0">2.</span>
                  <span>Undang-Undang RI No.12 Tahun 2012 Tentang Pendidikan Tinggi</span>
                </div>
                <div class="flex items-start gap-1.5">
                  <span class="w-3 shrink-0">3.</span>
                  <span>Undang-Undang RI No.14 Tahun 2005 Tentang Guru dan Dosen</span>
                </div>
                <div class="flex items-start gap-1.5">
                  <span class="w-3 shrink-0">4.</span>
                  <span>Peraturan Pemerintah Republik Indonesia No,37 Tahun 2009 Tentang Dosen</span>
                </div>
                <div class="flex items-start gap-1.5">
                  <span class="w-3 shrink-0">5.</span>
                  <span>Statuta {{ appSetting.nama_pt || 'Politeknik Krakatau' }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- ======================================================== -->
          <!-- 4. DIKTUM MEMUTUSKAN & PERTAMA                           -->
          <!-- ======================================================== -->
          <div class="text-center font-bold text-xs tracking-wider mb-2">
            MEMUTUSKAN
          </div>

          <div class="space-y-1.5 mb-2.5 text-[10.5px]">
            <div class="flex items-start">
              <div class="w-24 shrink-0 font-normal">Menetapkan</div>
              <div class="w-3 shrink-0 text-center">:</div>
              <div class="flex-1"></div>
            </div>

            <div class="flex items-start">
              <div class="w-24 shrink-0 font-normal">Pertama</div>
              <div class="w-3 shrink-0 text-center">:</div>
              <div class="flex-1 space-y-1">
                <div>Menunjuk Saudara/i yang namanya tercantum dibawah ini:</div>
                <div class="pl-0">
                  <span class="inline-block w-14 font-normal">Nama</span>
                  <span class="inline-block w-3 text-center">:</span>
                  <span class="font-normal">{{ dosen.nama }}</span>
                </div>
                <div>
                  Untuk Mengajar Pada Semester {{ letterData.semester }} Tahun Akademik {{ letterData.tahun_akademik }} , adapun mata kuliah yang diajar adalah sebagai berikut :
                </div>
              </div>
            </div>
          </div>

          <!-- ======================================================== -->
          <!-- 5. TABEL MATA KULIAH & JADWAL (EXACT STRUCTURE)          -->
          <!-- ======================================================== -->
          <div class="mb-3.5">
            <table class="w-full text-left border-collapse border border-black text-[10px]">
              <thead class="text-center font-bold text-black">
                <tr>
                  <th class="border border-black py-1 px-1 w-8">No</th>
                  <th class="border border-black py-1 px-2">Mata Kuliah</th>
                  <th class="border border-black py-1 px-1.5 w-10 text-center">SKS</th>
                  <th class="border border-black py-1 px-2 w-16 text-center">Hari</th>
                  <th class="border border-black py-1 px-2 w-28 text-center">Waktu</th>
                  <th class="border border-black py-1 px-2 w-28 text-center">Program Studi</th>
                  <th class="border border-black py-1 px-1.5 w-10 text-center">SMT</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="assignments.length === 0">
                  <td colspan="7" class="border border-black py-4 text-center italic text-slate-500">
                    Belum ada jadwal perkuliahan terdaftar untuk dosen ini.
                  </td>
                </tr>

                <tr v-for="a in assignments" :key="a.no" class="leading-tight">
                  <td class="border border-black py-1 px-1 text-center font-mono">{{ a.no }}</td>
                  <td class="border border-black py-1 px-2">{{ a.nama_mk }}</td>
                  <td class="border border-black py-1 px-1.5 text-center font-mono">{{ a.sks_total }}</td>
                  <td class="border border-black py-1 px-2 text-center">{{ a.hari_nama }}</td>
                  <td class="border border-black py-1 px-2 text-center font-mono">{{ a.waktu }}</td>
                  <td class="border border-black py-1 px-2 text-center font-sans font-medium">{{ a.prodi_kode }}</td>
                  <td class="border border-black py-1 px-1.5 text-center font-mono">{{ a.semester }}</td>
                </tr>

                <!-- Additional 2 Blank Rows Matching Official Image Format -->
                <tr v-for="n in blankRowCount" :key="'blank-' + n" class="h-4.5">
                  <td class="border border-black py-1">&nbsp;</td>
                  <td class="border border-black py-1">&nbsp;</td>
                  <td class="border border-black py-1">&nbsp;</td>
                  <td class="border border-black py-1">&nbsp;</td>
                  <td class="border border-black py-1">&nbsp;</td>
                  <td class="border border-black py-1">&nbsp;</td>
                  <td class="border border-black py-1">&nbsp;</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- ======================================================== -->
          <!-- 6. DIKTUM KEDUA S/D KEENAM                               -->
          <!-- ======================================================== -->
          <div class="space-y-1 mb-2.5 text-[10.5px]">
            <div class="flex items-start">
              <div class="w-24 shrink-0 font-normal">Kedua</div>
              <div class="w-3 shrink-0 text-center">:</div>
              <div class="flex-1">
                Terhitung Mulai {{ letterData.periode_mulai }} Sampai Dengan {{ letterData.periode_selesai }}
              </div>
            </div>

            <div class="flex items-start">
              <div class="w-24 shrink-0 font-normal">Ketiga</div>
              <div class="w-3 shrink-0 text-center">:</div>
              <div class="flex-1">
                Dalam melaksanakan tugasnya, yang bersangkutan bertanggung jawab dan taat pada aturan yang berlaku di {{ appSetting.nama_pt || 'Politeknik Krakatau' }}
              </div>
            </div>

            <div class="flex items-start">
              <div class="w-24 shrink-0 font-normal">Keempat</div>
              <div class="w-3 shrink-0 text-center">:</div>
              <div class="flex-1">
                Surat Keputusan ini hanya berlaku untuk 1 semester
              </div>
            </div>

            <div class="flex items-start">
              <div class="w-24 shrink-0 font-normal">Kelima</div>
              <div class="w-3 shrink-0 text-center">:</div>
              <div class="flex-1">
                Tidak ada jaminan atau santunan apapun jika yang bersangkutan berhenti/diberhentikan
              </div>
            </div>

            <div class="flex items-start">
              <div class="w-24 shrink-0 font-normal">Keenam</div>
              <div class="w-3 shrink-0 text-center">:</div>
              <div class="flex-1">
                Apabila dikemudian hari terdapat kekeliruan dalam surat keputusan ini, maka akan ditinjau kembali sebagaimana mestinya
              </div>
            </div>
          </div>

          <!-- Penutup Singkat -->
          <div class="text-[10.5px] mb-4 leading-normal">
            Demikian tugas ini kami sampaikan, untuk dilaksanakan sebagaimana mestinya
          </div>
        </div>

        <!-- ======================================================== -->
        <!-- 7. TANDA TANGAN & STEMPEL (MATCHING EXACT POSITION)       -->
        <!-- ======================================================== -->
        <div class="break-inside-avoid">
          <div class="flex justify-end mb-4 print:mb-3 font-sans">
            <div class="w-68 text-left text-[11px] leading-tight">
              <div>{{ letterData.tempat_surat }}, {{ letterData.tanggal_surat }}</div>
              <div class="mt-0.5">{{ letterData.pejabat_jabatan }}</div>

              <!-- Ruang kosong untuk tanda tangan & stempel basah -->
              <div class="h-20 my-1"></div>

              <!-- Pejabat Name with Underline -->
              <div class="font-bold underline text-[12px] text-black">
                {{ letterData.pejabat_nama }}
              </div>
              <div class="text-[11px] text-black mt-0.5 font-sans">
                NIP: {{ letterData.pejabat_nip }}
              </div>
            </div>
          </div>

          <!-- ======================================================== -->
          <!-- 8. FOOTER KOP BAWAH (ORANGE & BLUE BAR WITH CONTACTS)    -->
          <!-- ======================================================== -->
          <div class="pt-2 font-sans">
            <!-- Colored accent bar: 38% Orange (thicker), 62% Dark Blue -->
            <div class="flex items-end w-full mb-2.5">
              <div class="w-[38%] h-[4px] bg-[#e85d04]"></div>
              <div class="w-[62%] h-[2px] bg-[#16468a]"></div>
            </div>

            <div class="flex items-center justify-between text-[9.5px] text-slate-600 font-medium">
              <!-- Left Contacts -->
              <div class="space-y-1">
                <div class="flex items-center gap-2">
                  <!-- Phone Icon -->
                  <svg class="w-3.5 h-3.5 text-[#16468a] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.24 1.01l-2.21 2.2z" />
                  </svg>
                  <span>{{ appSetting.telepon || '(0254) 388-630' }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <!-- Mail Icon -->
                  <svg class="w-3.5 h-3.5 text-[#16468a] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                  </svg>
                  <span>{{ appSetting.email || 'politeknikkrakatau@gmail.com' }}</span>
                </div>
              </div>

              <!-- Right Contacts -->
              <div class="space-y-1 text-right">
                <div class="flex items-center justify-end gap-2">
                  <span>{{ appSetting.website || 'www.polka.ac.id' }}</span>
                  <!-- Globe Icon -->
                  <svg class="w-3.5 h-3.5 text-[#16468a] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="2" y1="12" x2="22" y2="12" />
                    <path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z" />
                  </svg>
                </div>
                <div class="flex items-center justify-end gap-2">
                  <span>{{ appSetting.instagram || '@politeknik.krakatau' }}</span>
                  <!-- Instagram Icon -->
                  <svg class="w-3.5 h-3.5 text-[#16468a] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                    <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" />
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke-linecap="round" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      </article>
    </main>

    <!-- ======================================================== -->
    <!-- MODAL: PENGATURAN SURAT (NOMOR, TANGGAL, PEJABAT)        -->
    <!-- ======================================================== -->
    <div
      v-if="showSettingsModal"
      class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs print:hidden"
    >
      <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-800 flex items-center justify-center font-bold">
              ⚙️
            </div>
            <div>
              <h3 class="font-bold text-slate-900 text-sm">Pengaturan Surat Penunjukan</h3>
              <p class="text-[11px] text-slate-400">Sesuaikan penomoran dan data pejabat penandatangan</p>
            </div>
          </div>
          <button @click="showSettingsModal = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="showSettingsModal = false" class="mt-4 space-y-3.5 text-xs font-sans">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Nomor Surat Penunjukan *</label>
            <input
              v-model="letterData.nomor_surat"
              type="text"
              required
              placeholder="Contoh: 177 /POLKA/E-001/IX/2024"
              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
            />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">Semester</label>
              <select
                v-model="letterData.semester"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-blue-500"
              >
                <option value="Ganjil">Ganjil</option>
                <option value="Genap">Genap</option>
                <option value="Antara / Pendek">Antara / Pendek</option>
              </select>
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Tahun Akademik</label>
              <input
                v-model="letterData.tahun_akademik"
                type="text"
                placeholder="2024/2025"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
              />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">Periode Berlaku Mulai (Kedua)</label>
              <input
                v-model="letterData.periode_mulai"
                type="text"
                placeholder="07 Oktober 2024"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
              />
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Sampai Dengan (Kedua)</label>
              <input
                v-model="letterData.periode_selesai"
                type="text"
                placeholder="15 Februari 2025"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
              />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">Tempat Penetapan</label>
              <input
                v-model="letterData.tempat_surat"
                type="text"
                placeholder="Cilegon"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
              />
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Tanggal Surat</label>
              <input
                v-model="letterData.tanggal_surat"
                type="text"
                placeholder="26 September 2024"
                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
              />
            </div>
          </div>

          <div class="pt-2 border-t border-slate-100">
            <div class="text-[11px] font-bold uppercase text-slate-400 mb-2">Pejabat Penandatangan</div>

            <div class="space-y-2.5">
              <div>
                <label class="block font-semibold text-slate-700 mb-1">Jabatan Resmi</label>
                <input
                  v-model="letterData.pejabat_jabatan"
                  type="text"
                  placeholder="Wakil Direktur I Bidang Akademik"
                  class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
                />
              </div>

              <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Pejabat Lengkap &amp; Gelar</label>
                <input
                  v-model="letterData.pejabat_nama"
                  type="text"
                  placeholder="Fadlinatin Naumi, M.Si"
                  class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
                />
              </div>

              <div>
                <label class="block font-semibold text-slate-700 mb-1">NIP Pejabat</label>
                <input
                  v-model="letterData.pejabat_nip"
                  type="text"
                  placeholder="21941026004"
                  class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white"
                />
              </div>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
            <button
              type="submit"
              class="px-4 py-2 rounded-lg font-semibold bg-blue-700 hover:bg-blue-800 text-white shadow-sm transition-colors cursor-pointer"
            >
              Simpan &amp; Terapkan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const appSetting = computed(() => page.props.app_setting || {});

const kopNamaPtParts = computed(() => {
  const full = (appSetting.value.nama_pt || 'POLITEKNIK KRAKATAU').trim();
  const [first, ...rest] = full.split(/\s+/);
  return {
    first: first || 'POLITEKNIK',
    rest: rest.join(' '),
  };
});

const kopProdiList = [
  'Teknik Listrik',
  'Teknik Mesin',
  'Bisnis Digital',
  'Relasi Industri',
  'Rekayasa Elektrikal Mekanik',
  'Rekayasa Perangkat Lunak',
];

const props = defineProps({
  dosen: {
    type: Object,
    required: true,
  },
  assignments: {
    type: Array,
    default: () => [],
  },
  summary: {
    type: Object,
    default: () => ({ total_jadwal: 0, total_sks: 0, total_teori: 0, total_prak: 0 }),
  },
  letterDefaults: {
    type: Object,
    default: () => ({}),
  },
  allActiveDosens: {
    type: Array,
    default: () => [],
  },
});

const selectedDosenId = ref(props.dosen.id);
const showSettingsModal = ref(false);

const letterData = reactive({
  nomor_surat: props.letterDefaults.nomor_surat || '177 /POLKA/E-001/IX/2024',
  tahun_akademik: props.letterDefaults.tahun_akademik || '2024/2025',
  semester: props.letterDefaults.semester || 'Ganjil',
  periode_mulai: props.letterDefaults.periode_mulai || '07 Oktober 2024',
  periode_selesai: props.letterDefaults.periode_selesai || '15 Februari 2025',
  tempat_surat: props.letterDefaults.tempat_surat || appSetting.value.kota || 'Cilegon',
  tanggal_surat: props.letterDefaults.tanggal_surat || '26 September 2024',
  pejabat_jabatan: props.letterDefaults.pejabat_jabatan || 'Wakil Direktur I Bidang Akademik',
  pejabat_nama: props.letterDefaults.pejabat_nama || 'Fadlinatin Naumi, M.Si',
  pejabat_nip: props.letterDefaults.pejabat_nip || '21941026004',
});

// Dynamic empty row padding: if table has fewer than 4 items, add blank rows to match original document proportion
const blankRowCount = computed(() => {
  const count = props.assignments.length;
  if (count <= 2) return 2;
  if (count <= 4) return 1;
  return 0;
});

const switchDosen = () => {
  if (selectedDosenId.value) {
    router.get(route('surat-tugas.show', selectedDosenId.value), {}, {
      preserveState: false,
    });
  }
};

const triggerPrint = () => {
  window.print();
};
</script>

<style>
@media print {
  @page {
    size: A4 portrait;
    margin: 10mm 14mm 10mm 14mm;
  }
  html,
  body {
    background: #ffffff !important;
    background-color: #ffffff !important;
    color: #000000 !important;
    margin: 0 !important;
    padding: 0 !important;
    print-color-adjust: exact;
    -webkit-print-color-adjust: exact;
  }
  .print-sheet-wrapper {
    background: #ffffff !important;
    background-color: #ffffff !important;
    min-height: 0 !important;
  }
}
</style>
