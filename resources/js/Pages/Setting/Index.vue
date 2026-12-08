<template>
  <AppLayout>
    <template #header>
      <div class="flex items-center justify-between gap-4 w-full">
        <div>
          <h1 class="text-sm sm:text-base font-black tracking-tight text-[#061844] dark:text-white">
            Pengaturan Aplikasi &amp; Identitas Kampus
          </h1>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 hidden sm:block">
            Kelola nama perguruan tinggi, logo resmi, yayasan, dan informasi kontak.
          </p>
        </div>

        <div class="flex items-center gap-2">
          <Link
            :href="route('jadwal-mading.index')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 rounded-xl transition-colors shadow-xs"
          >
            <svg class="w-3.5 h-3.5 text-slate-500 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            <span>Lihat Jadwal Mading</span>
          </Link>
        </div>
      </div>
    </template>

    <div class="max-w-6xl mx-auto space-y-6 pb-12">
      <!-- Flash Alert Success -->
      <transition
        enter-active-class="transition ease-out duration-200"
        enter-from-class="opacity-0 -translate-y-2"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition ease-in duration-150"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 -translate-y-2"
      >
        <div
          v-if="$page.props.flash?.success"
          class="bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-300 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 px-4 py-3 rounded-xl flex items-center justify-between shadow-xs"
        >
          <div class="flex items-center gap-2.5 text-xs font-semibold">
            <div class="w-7 h-7 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
              </svg>
            </div>
            <span>{{ $page.props.flash.success }}</span>
          </div>
        </div>
      </transition>

      <form @submit.prevent="submitSettings" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <!-- Left Column: Form Settings (7 cols) -->
          <div class="lg:col-span-7 space-y-6">
            <!-- Card 1: Identitas Utama Perguruan Tinggi -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
              <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-[#061844] text-amber-300 flex items-center justify-center">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                </div>
                <div>
                  <h3 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                    Identitas Institusi
                  </h3>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400">Nama resmi perguruan tinggi dan yayasan penaung.</p>
                </div>
              </div>

              <div class="p-5 space-y-4 text-xs">
                <!-- Nama Perguruan Tinggi -->
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                    Nama Perguruan Tinggi <span class="text-red-500">*</span>
                  </label>
                  <input
                    v-model="form.nama_pt"
                    type="text"
                    required
                    placeholder="cth: POLITEKNIK KRAKATAU"
                    class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none transition-all"
                  />
                  <div v-if="form.errors.nama_pt" class="text-[11px] text-red-600 mt-1">
                    {{ form.errors.nama_pt }}
                  </div>
                </div>

                <!-- Singkatan / Nama Brand & Nama Yayasan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Singkatan / Brand</label>
                    <input
                      v-model="form.singkatan_pt"
                      type="text"
                      placeholder="cth: POLKA"
                      class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none font-mono"
                    />
                  </div>

                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Kota Penetapan</label>
                    <input
                      v-model="form.kota"
                      type="text"
                      placeholder="cth: Cilegon"
                      class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                    />
                  </div>
                </div>

                <!-- Nama Yayasan -->
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Nama Yayasan / Badan Penyelenggara</label>
                  <input
                    v-model="form.nama_yayasan"
                    type="text"
                    placeholder="cth: YAYASAN KRAKATAU KITA MANDIRI"
                    class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                  />
                </div>
              </div>
            </div>

            <!-- Card 2: Kontak & Alamat Kampus -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
              <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 flex items-center justify-center">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </div>
                <div>
                  <h3 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                    Alamat &amp; Kontak Kampus
                  </h3>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400">Informasi yang dicantumkan pada KOP surat resmi &amp; mading.</p>
                </div>
              </div>

              <div class="p-5 space-y-4 text-xs">
                <!-- Alamat Kampus -->
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Alamat Lengkap Kampus</label>
                  <textarea
                    v-model="form.alamat"
                    rows="2"
                    placeholder="cth: Jl. KH. Yasin Beji No. 7 Kebondalem, Kec. Purwakarta, Kota Cilegon, Banten 42431"
                    class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none leading-relaxed"
                  ></textarea>
                </div>

                <!-- Telepon & Email -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Nomor Telepon</label>
                    <input
                      v-model="form.telepon"
                      type="text"
                      placeholder="cth: (0254) 378888"
                      class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none font-mono"
                    />
                  </div>

                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Email Resmi</label>
                    <input
                      v-model="form.email"
                      type="email"
                      placeholder="cth: info@politeknikkrakatau.ac.id"
                      class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none"
                    />
                  </div>
                </div>

                <!-- Website -->
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Website Kampus</label>
                  <input
                    v-model="form.website"
                    type="text"
                    placeholder="cth: https://politeknikkrakatau.ac.id"
                    class="w-full bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 outline-none font-mono"
                  />
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column: Logo & Live KOP Preview (5 cols) -->
          <div class="lg:col-span-5 space-y-6">
            <!-- Card 3: Pengaturan Logo Kampus -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
              <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                  <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                  </div>
                  <div>
                    <h3 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                      Logo Perguruan Tinggi
                    </h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Logo resmi institusi.</p>
                  </div>
                </div>

                <!-- Reset Logo Button -->
                <button
                  v-if="setting.logo_path || previewUrl"
                  type="button"
                  @click="resetLogo"
                  class="text-[11px] text-red-600 dark:text-red-400 hover:text-red-800 font-bold underline cursor-pointer"
                  title="Kembalikan ke lambang default"
                >
                  Reset Default
                </button>
              </div>

              <div class="p-5 space-y-4">
                <!-- Current Active Logo Box -->
                <div class="flex items-center gap-4 bg-slate-50 dark:bg-slate-950/50 p-4 rounded-xl border border-slate-200 dark:border-slate-800">
                  <div class="w-20 h-20 rounded-xl bg-white border border-slate-200 shadow-2xs flex items-center justify-center p-2 shrink-0 overflow-hidden">
                    <img
                      v-if="previewUrl"
                      :src="previewUrl"
                      alt="Logo Preview"
                      class="max-w-full max-h-full object-contain"
                    />
                    <img
                      v-else-if="setting.logo_url"
                      :src="setting.logo_url"
                      alt="Current Logo"
                      class="max-w-full max-h-full object-contain"
                    />
                    <!-- Default POLKA Official SVG Emblem -->
                    <div v-else class="w-full h-full flex items-center justify-center">
                      <svg class="w-16 h-16" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="48" fill="#facc15" stroke="#ca8a04" stroke-width="2" />
                        <circle cx="50" cy="50" r="41" fill="#1e3a8a" stroke="#ca8a04" stroke-width="1.5" />
                        <circle cx="50" cy="50" r="29" fill="#ffffff" />
                        <polygon points="50,28 67,52 33,52" fill="#1e40af" />
                        <polygon points="50,28 59,52 41,52" fill="#3b82f6" />
                        <circle cx="50" cy="36" r="4" fill="#f59e0b" />
                        <path d="M30 52 Q40 48 50 52 Q60 56 70 52 L70 65 Q60 61 50 65 Q40 69 30 65 Z" fill="#0284c7" />
                        <path d="M30 58 Q40 54 50 58 Q60 62 70 58 L70 68 Q60 64 50 68 Q40 72 30 68 Z" fill="#0369a1" />
                        <rect x="42" y="68" width="16" height="5" rx="1" fill="#eab308" stroke="#ca8a04" stroke-width="0.5" />
                      </svg>
                    </div>
                  </div>

                  <div class="text-xs">
                    <div class="font-bold text-slate-800 dark:text-slate-100">
                      {{ (previewUrl || setting.logo_path) ? 'Logo Kustom Aktif' : 'Lambang Resmi Standar' }}
                    </div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">
                      Format didukung: PNG, JPG, JPEG, SVG, WebP (Maks. 2 MB).
                    </div>
                  </div>
                </div>

                <!-- File Input Picker -->
                <div>
                  <input
                    ref="fileInputRef"
                    type="file"
                    accept="image/*"
                    class="hidden"
                    @change="handleFileChange"
                  />
                  <button
                    type="button"
                    @click="$refs.fileInputRef?.click()"
                    class="w-full py-2.5 px-4 rounded-xl border-2 border-dashed border-slate-300 dark:border-slate-700 hover:border-blue-600 hover:bg-blue-50/50 dark:hover:bg-blue-950/30 text-slate-700 dark:text-slate-200 text-xs font-bold flex items-center justify-center gap-2 transition-all cursor-pointer"
                  >
                    <svg class="w-4 h-4 text-blue-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span>Unggah Berkas Logo Baru</span>
                  </button>
                  <div v-if="form.errors.logo" class="text-[11px] text-red-600 mt-1 font-semibold">
                    {{ form.errors.logo }}
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 4: Live Preview KOP Dokumen Resmi -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
              <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 flex items-center justify-between">
                <span class="text-xs font-black text-slate-700 dark:text-white uppercase tracking-wider">
                  Pratinjau KOP Resmi (Live Preview)
                </span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300">
                  Realtime
                </span>
              </div>

              <!-- Live Preview Canvas (Always white paper preview) -->
              <div class="p-4 bg-slate-100/70 dark:bg-slate-950/70">
                <div class="bg-white p-4 rounded-xl border border-slate-300 shadow-2xs font-serif text-[10px] text-slate-900">
                  <div class="flex items-center gap-3 pb-2.5 border-b-2 border-black">
                    <!-- Logo in Preview -->
                    <div class="w-14 h-14 shrink-0 flex items-center justify-center">
                      <img
                        v-if="previewUrl"
                        :src="previewUrl"
                        alt="Logo"
                        class="max-w-full max-h-full object-contain"
                      />
                      <img
                        v-else-if="setting.logo_url"
                        :src="setting.logo_url"
                        alt="Logo"
                        class="max-w-full max-h-full object-contain"
                      />
                      <svg v-else class="w-12 h-12" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="48" fill="#facc15" stroke="#ca8a04" stroke-width="2" />
                        <circle cx="50" cy="50" r="41" fill="#1e3a8a" stroke="#ca8a04" stroke-width="1.5" />
                        <circle cx="50" cy="50" r="29" fill="#ffffff" />
                        <polygon points="50,28 67,52 33,52" fill="#1e40af" />
                        <polygon points="50,28 59,52 41,52" fill="#3b82f6" />
                        <circle cx="50" cy="36" r="4" fill="#f59e0b" />
                        <path d="M30 52 Q40 48 50 52 Q60 56 70 52 L70 65 Q60 61 50 65 Q40 69 30 65 Z" fill="#0284c7" />
                        <path d="M30 58 Q40 54 50 58 Q60 62 70 58 L70 68 Q60 64 50 68 Q40 72 30 68 Z" fill="#0369a1" />
                        <rect x="42" y="68" width="16" height="5" rx="1" fill="#eab308" stroke="#ca8a04" stroke-width="0.5" />
                      </svg>
                    </div>

                    <!-- Header Text in Preview -->
                    <div class="flex-1 text-center">
                      <div class="text-[9px] font-bold uppercase leading-tight tracking-wider text-slate-800">
                        {{ form.nama_yayasan || 'YAYASAN KRAKATAU KITA MANDIRI' }}
                      </div>
                      <div class="text-xs font-black uppercase text-blue-950 tracking-wide mt-0.5">
                        {{ form.nama_pt || 'POLITEKNIK KRAKATAU' }}
                      </div>
                      <div class="text-[7.5px] text-slate-600 font-sans leading-tight mt-0.5">
                        {{ form.alamat || 'Jl. KH. Yasin Beji No. 7 Kebondalem, Kec. Purwakarta, Kota Cilegon, Banten 42431' }}
                      </div>
                      <div class="text-[7.5px] text-slate-600 font-sans font-medium">
                        Telp: {{ form.telepon || '(0254) 378888' }} | Email: {{ form.email || 'info@politeknikkrakatau.ac.id' }}
                      </div>
                    </div>
                  </div>

                  <div class="text-center pt-2 font-sans">
                    <span class="text-[8.5px] font-bold text-slate-500 uppercase tracking-wider">
                      Pratinjau KOP Surat Tugas &amp; Jadwal Mading
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Sticky Bottom Bar: Save Button -->
        <div class="sticky bottom-4 z-30 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-xl flex items-center justify-between border-l-4 border-l-[#061844] dark:border-l-amber-400">
          <div class="text-xs text-slate-600 dark:text-slate-300 hidden sm:block">
            Pastikan nama perguruan tinggi dan logo resmi telah sesuai sebelum menyimpan.
          </div>

          <div class="flex items-center gap-3 ml-auto">
            <button
              type="submit"
              :disabled="form.processing"
              class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-[#061844] hover:bg-[#0a2563] transition-colors shadow-md disabled:opacity-50 cursor-pointer"
            >
              <svg v-if="form.processing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
              </svg>
              <span>{{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan' }}</span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { useForm, router, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  setting: {
    type: Object,
    default: () => ({}),
  },
});

const fileInputRef = ref(null);
const previewUrl = ref(null);

const form = useForm({
  nama_pt: props.setting?.nama_pt || 'POLITEKNIK KRAKATAU',
  singkatan_pt: props.setting?.singkatan_pt || 'POLKA',
  nama_yayasan: props.setting?.nama_yayasan || 'YAYASAN KRAKATAU KITA MANDIRI',
  alamat: props.setting?.alamat || 'Jl. KH. Yasin Beji No. 7 Kebondalem, Kec. Purwakarta, Kota Cilegon, Banten 42431',
  telepon: props.setting?.telepon || '(0254) 378888',
  email: props.setting?.email || 'info@politeknikkrakatau.ac.id',
  website: props.setting?.website || 'https://politeknikkrakatau.ac.id',
  kota: props.setting?.kota || 'Cilegon',
  logo: null,
});

const handleFileChange = (e) => {
  const file = e.target.files?.[0];
  if (file) {
    form.logo = file;
    previewUrl.value = URL.createObjectURL(file);
  }
};

const submitSettings = () => {
  form.post(route('pengaturan.update'), {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      previewUrl.value = null;
    },
  });
};

const resetLogo = () => {
  if (confirm('Apakah Anda yakin ingin mengembalikan logo ke logo default?')) {
    router.post(route('pengaturan.reset-logo'), {}, {
      preserveScroll: true,
      onSuccess: () => {
        previewUrl.value = null;
        form.logo = null;
      },
    });
  }
};
</script>
