<template>
  <div class="min-h-screen flex flex-col lg:flex-row font-sans bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100">
    <!-- ======================================================== -->
    <!-- LEFT PANEL: ROYAL NAVY EXECUTIVE BRANDING & FEATURES     -->
    <!-- ======================================================== -->
    <div
      class="relative hidden lg:flex lg:w-[56%] xl:w-[58%] bg-gradient-to-br from-[#061844] via-[#0a2563] to-[#061844] text-white flex-col justify-between p-10 xl:p-14 overflow-hidden select-none"
    >
      <!-- Subtle Architectural Grid Overlay -->
      <div
        class="absolute inset-0 pointer-events-none opacity-10"
        style="background-image: linear-gradient(to right, rgba(255,255,255,0.22) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.22) 1px, transparent 1px); background-size: 48px 48px;"
      ></div>
      <!-- Soft Ambient Glow -->
      <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-500/15 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

      <!-- Top Header Bar -->
      <div class="relative z-10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
          <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shadow-lg shrink-0 overflow-hidden p-1">
            <img
              v-if="$page.props.app_setting?.logo_url"
              :src="$page.props.app_setting.logo_url"
              :alt="$page.props.app_setting?.singkatan_pt || 'Logo'"
              class="w-full h-full object-contain"
            />
            <span v-else class="font-black text-base text-amber-300 tracking-wider">PK</span>
          </div>
          <div>
            <div class="text-sm font-black tracking-wide uppercase text-white leading-tight">
              {{ $page.props.app_setting?.nama_pt || 'POLITEKNIK KRAKATAU' }}
            </div>
            <div class="text-xs text-slate-300 font-medium mt-0.5">
              PENJAGA • Penjadwalan &amp; Rekap Jaga Ujian
            </div>
          </div>
        </div>

        <div class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-white/8 border border-white/12 backdrop-blur-sm">
          <div class="w-8 h-8 rounded-lg bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-blue-300">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="14" width="7" height="7" rx="1" />
              <rect x="3" y="14" width="7" height="7" rx="1" />
            </svg>
          </div>
          <div>
            <div class="text-sm font-black text-white leading-none">4+</div>
            <div class="text-[10px] text-slate-300 font-medium mt-0.5">Prodi Terintegrasi</div>
          </div>
        </div>
      </div>

      <!-- Center Hero & Feature Cards -->
      <div class="relative z-10 my-auto py-8 max-w-xl space-y-7">
        <div class="space-y-3.5">
          <h1 class="text-3xl xl:text-[40px] font-black leading-[1.15] tracking-tight text-white">
            PENJAGA <span class="text-amber-400">POLKA</span><br />
            Penjadwalan &amp; Rekap Jaga Ujian
          </h1>
          <p class="text-sm text-slate-300 leading-relaxed max-w-lg">
            Pusat kendali terpadu untuk penyusunan jadwal perkuliahan, deteksi bentrok ruangan &amp; dosen, rekap beban SKS, serta ekspor langsung ke SIAKAD.
          </p>
        </div>

        <!-- 3 Glassmorphic Feature Cards -->
        <div class="space-y-3">
          <div class="flex items-center gap-4 p-4 rounded-xl bg-white/6 border border-white/10 backdrop-blur-xs">
            <div class="w-10 h-10 rounded-xl bg-blue-500/20 border border-blue-400/30 text-blue-300 flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <div>
              <div class="text-xs font-bold text-white">Penjadwalan &amp; Deteksi Bentrok</div>
              <div class="text-[11px] text-slate-300 mt-0.5">
                Validasi bentrok ruangan fisik, jam dosen, dan kelas gabungan secara real-time.
              </div>
            </div>
          </div>

          <div class="flex items-center gap-4 p-4 rounded-xl bg-white/6 border border-white/10 backdrop-blur-xs">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg>
            </div>
            <div>
              <div class="text-xs font-bold text-white">Hak Akses Berbasis Peran</div>
              <div class="text-[11px] text-slate-300 mt-0.5">
                Otorisasi modul otomatis untuk BAAK (Super Admin) &amp; Admin Program Studi.
              </div>
            </div>
          </div>

          <div class="flex items-center gap-4 p-4 rounded-xl bg-white/6 border border-white/10 backdrop-blur-xs">
            <div class="w-10 h-10 rounded-xl bg-amber-500/20 border border-amber-400/30 text-amber-300 flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <div>
              <div class="text-xs font-bold text-white">Ekspor SIAKAD &amp; Dokumen Resmi</div>
              <div class="text-[11px] text-slate-300 mt-0.5">
                Cetak jadwal mading A4, Surat Tugas Mengajar Dosen, dan template impor SIAKAD.
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Status Footer -->
      <div class="relative z-10 flex items-end justify-between gap-4">
        <div class="space-y-1.5">
          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/8 border border-white/12 text-[11px] font-semibold text-slate-200">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            <span>Sistem Aktif • Terintegrasi SIAKAD</span>
          </div>
          <div class="text-[11px] text-slate-400">
            Berbasis Kurikulum &amp; Standar Akademik Perguruan Tinggi
          </div>
        </div>

        <div class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-white/8 border border-white/12 backdrop-blur-sm">
          <div class="w-8 h-8 rounded-lg bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-300">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
          </div>
          <div>
            <div class="text-xs font-bold text-white leading-tight">SIAKAD &amp; SK</div>
            <div class="text-[10px] text-slate-300 mt-0.5">Siap Ekspor &amp; Cetak</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- RIGHT PANEL: CLEAN LOGIN CARD                            -->
    <!-- ======================================================== -->
    <div class="flex-1 flex flex-col justify-between p-6 sm:p-10 bg-slate-50 dark:bg-slate-950">
      <!-- Top Brand Bar -->
      <div class="flex items-center justify-between max-w-md w-full mx-auto">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-[#061844] border border-amber-400/30 flex items-center justify-center text-amber-300 font-black text-xs shadow-xs overflow-hidden p-0.5">
            <img
              v-if="$page.props.app_setting?.logo_url"
              :src="$page.props.app_setting.logo_url"
              :alt="$page.props.app_setting?.singkatan_pt || 'Logo'"
              class="w-full h-full object-contain"
            />
            <span v-else>PK</span>
          </div>
          <div class="text-base font-black tracking-tight text-[#061844] dark:text-white">
            PEN<span class="text-amber-500">JAGA</span>
          </div>
        </div>

        <span class="px-3 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-[11px] font-bold text-slate-600 dark:text-slate-300 shadow-2xs">
          Portal Akademik
        </span>
      </div>

      <!-- Main Login Form Card -->
      <div class="my-auto py-8 w-full max-w-md mx-auto">
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xl p-6 sm:p-8 space-y-5">
          <!-- Badge & Heading -->
          <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200/70 dark:border-blue-800 text-[11px] font-bold mb-3">
              <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
              <span>Akses Terbatas</span>
            </span>
            <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">
              Masuk ke Sistem
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
              Gunakan email institusi dan kata sandi akun Anda.
            </p>
          </div>

          <!-- Flash Info / Error Messages -->
          <div v-if="$page.props.flash?.info" class="p-3 rounded-xl bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 text-blue-800 dark:text-blue-200 text-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ $page.props.flash.info }}</span>
          </div>

          <div v-if="form.errors.email" class="p-3 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-200 text-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>{{ form.errors.email }}</span>
          </div>

          <!-- Login Form -->
          <form @submit.prevent="submit" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">Email Institusi</label>
              <div class="relative">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400 pointer-events-none">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </span>
                <input
                  v-model="form.email"
                  type="email"
                  required
                  autocomplete="email"
                  placeholder="nama@politeknik.ac.id"
                  class="w-full pl-10 pr-4 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-500/15 transition-all"
                />
              </div>
              <p class="text-[10px] text-slate-400 mt-1">Masukkan alamat email terdaftar akun BAAK atau Kaprodi.</p>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">Kata Sandi</label>
              <div class="relative">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400 pointer-events-none">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                </span>
                <input
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  required
                  autocomplete="current-password"
                  placeholder="Masukkan kata sandi"
                  class="w-full pl-10 pr-10 py-2.5 bg-slate-50/70 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-500/15 transition-all font-mono"
                />
                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="absolute inset-y-0 right-3.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                >
                  <svg v-if="!showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                  <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                  </svg>
                </button>
              </div>
            </div>

            <div class="flex items-center justify-between pt-0.5">
              <label class="flex items-center gap-2 cursor-pointer">
                <input
                  v-model="form.remember"
                  type="checkbox"
                  class="rounded border-slate-300 dark:border-slate-700 text-[#061844] focus:ring-blue-500 text-xs"
                />
                <span class="text-xs text-slate-600 dark:text-slate-300">Ingat sesi saya</span>
              </label>
              <span class="text-[11px] text-slate-400">Default: <span class="font-mono text-slate-600 dark:text-slate-300 font-semibold">password</span></span>
            </div>

            <button
              type="submit"
              :disabled="form.processing"
              class="w-full py-3 px-4 bg-[#0a369d] hover:bg-[#061844] text-white rounded-xl text-xs font-bold shadow-md transition-colors disabled:opacity-50 flex items-center justify-center gap-2 cursor-pointer"
            >
              <svg v-if="form.processing" class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
              </svg>
              <span>{{ form.processing ? 'Memverifikasi...' : 'Masuk ke Portal Layanan →' }}</span>
            </button>
          </form>

          <!-- Divider -->
          <div v-if="demoAccounts.length > 0" class="relative flex items-center py-1">
            <div class="flex-grow border-t border-slate-200 dark:border-slate-800"></div>
            <span class="flex-shrink mx-3 text-[10px] font-bold uppercase tracking-widest text-slate-400">Atau Akses Cepat Demo</span>
            <div class="flex-grow border-t border-slate-200 dark:border-slate-800"></div>
          </div>

          <!-- Quick Fill Demo Accounts -->
          <div v-if="demoAccounts.length > 0" class="grid grid-cols-1 gap-1.5">
            <button
              v-for="acc in demoAccounts"
              :key="acc.email"
              type="button"
              @click="quickLogin(acc)"
              class="w-full text-left p-2.5 rounded-xl bg-slate-50/80 dark:bg-slate-800/50 hover:bg-blue-50/70 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 hover:border-blue-300 dark:hover:border-amber-400/40 transition-all flex items-center justify-between group cursor-pointer"
            >
              <div class="flex items-center gap-2.5 min-w-0">
                <div
                  :class="[
                    'w-7 h-7 rounded-xl font-bold text-[10px] flex items-center justify-center shrink-0 shadow-2xs',
                    acc.badge_color === 'purple' ? 'bg-[#061844] text-amber-300' :
                    acc.badge_color === 'blue' ? 'bg-blue-600 text-white' :
                    acc.badge_color === 'emerald' ? 'bg-emerald-600 text-white' :
                    acc.badge_color === 'amber' ? 'bg-amber-500 text-[#061844]' : 'bg-red-600 text-white'
                  ]"
                >
                  {{ acc.role_label.includes('Super') ? 'SA' : acc.role_label.split(' ').pop() }}
                </div>
                <div class="min-w-0">
                  <div class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-[#061844] dark:group-hover:text-white truncate">
                    {{ acc.role_label }}
                  </div>
                  <div class="text-[10px] text-slate-500 dark:text-slate-400 truncate">
                    {{ acc.desc }}
                  </div>
                </div>
              </div>

              <span class="text-[10px] font-mono font-bold text-blue-600 dark:text-amber-300 bg-blue-50 dark:bg-amber-500/10 px-2 py-0.5 rounded-xl border border-blue-200 dark:border-amber-400/30 shrink-0 group-hover:bg-[#061844] group-hover:text-amber-300 group-hover:border-[#061844] transition-colors">
                Pilih →
              </span>
            </button>
          </div>

          <div class="pt-1 text-center text-[10px] text-slate-400 flex items-center justify-center gap-1">
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <span>Terenkripsi aman. Kendala akses hubungi BAAK / UPT TI.</span>
          </div>
        </div>
      </div>

      <!-- Bottom Copyright -->
      <div class="text-center text-[11px] text-slate-400 max-w-md w-full mx-auto">
        &copy; {{ new Date().getFullYear() }} {{ ($page.props.app_setting?.nama_pt || 'POLITEKNIK KRAKATAU').toUpperCase() }} — Hak cipta dilindungi.
      </div>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
  demoAccounts: {
    type: Array,
    default: () => [],
  },
});

const showPassword = ref(false);

const form = useForm({
  email: '',
  password: '',
  remember: true,
});

const submit = () => {
  form.post(route('login.attempt'), {
    onFinish: () => form.reset('password'),
  });
};

const quickLogin = (acc) => {
  form.email = acc.email;
  form.password = acc.password;
  submit();
};
</script>
