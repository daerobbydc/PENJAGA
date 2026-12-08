# Design System — Royal Navy & Amber Executive UI

Dokumen `DESIGN.md` ini merangkum sistem desain modern bergaya institusional/eksekutif yang bersih, berwibawa, dan responsif (mendukung Light Mode & Dark Mode menggunakan Tailwind CSS). Cocok digunakan untuk portal kampus, profil perusahaan, dashboard admin, maupun aplikasi web modern lainnya.

---

## 1. Filosofi Visual
- **Tegas & Profesional**: Menggunakan dominasi **Royal Navy** sebagai warna otoritas, dipadukan dengan **Amber Gold** sebagai aksen fokus, dan **Royal Blue** untuk interaksi utama.
- **Ruang Napas Lega**: Padding yang konsisten, grid responsif, dan kontras teks yang jelas antara latar terang (`slate-50`) dan gelap (`slate-950`).
- **Geometri Konsisten**: Semua kontainer persegi panjang (card, tombol, input, modal, badge blok) menggunakan radius seragam `rounded-xl` (`0.75rem` / `12px`), sementara pill/chip kecil dapat memakai `rounded-full` atau `rounded-xl`.

---

## 2. Palet Warna (Color Tokens)

### Warna Utama (Brand & Authority)
| Peran | Nama | Hex / Tailwind | Penggunaan |
| :--- | :--- | :--- | :--- |
| **Primary Dark** | Royal Navy | `#061844` | Hero header, sidebar/navbar gelap, tombol primer gelap, card pimpinan |
| **Primary Mid** | Deep Navy | `#0a2563` | Gradasi header (`from-[#061844] to-[#0a2563]`), hover tombol navy |
| **Accent Gold** | Amber | `#f59e0b` (`amber-500`) | Eyebrow label, border aksen, highlight badge, indikator aktif |
| **Accent Light** | Warm Gold | `#fbbf24` / `#fcd34d` (`amber-400`/`amber-300`) | Teks aksen di atas latar `#061844` atau Dark Mode |
| **Interactive** | Royal Blue | `#2563eb` (`blue-600`) | Focus ring, tab aktif admin, link interaktif, tombol aksi sekunder |

### Warna Permukaan & Teks (Neutral Surfaces)
- **Light Mode**:
  - Page Background: `bg-slate-50` (`#f8fafc`)
  - Card / Panel: `bg-white` (`#ffffff`) dengan border `border-slate-200/80`
  - Heading Utama: `text-slate-900` atau `text-[#061844]`
  - Body Text: `text-slate-700` / `text-slate-600`
  - Muted / Meta Text: `text-slate-500` / `text-slate-400`
- **Dark Mode**:
  - Page Background: `dark:bg-slate-950` (`#020617`)
  - Card / Panel: `dark:bg-slate-900` (`#0f172a`) dengan border `dark:border-slate-800`
  - Heading Utama: `dark:text-white`
  - Body Text: `dark:text-slate-300`
  - Muted / Meta Text: `dark:text-slate-400`

### Warna Status (Semantic)
- **Success / Terakreditasi**: `emerald-600` / `bg-emerald-500/20 text-emerald-200` (di atas navy)
- **Warning / Pending**: `amber-500` / `bg-amber-50 text-amber-700`
- **Danger / Error**: `red-500` / `bg-red-50 text-red-600`

---

## 3. Tipografi & Hierarki Teks

- **Eyebrow / Category Label**:
  - `text-[11px] font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400`
- **Hero Title (H1)**:
  - `text-3xl sm:text-4xl lg:text-5xl font-black leading-[1.12] tracking-tight`
- **Section Heading (H2)**:
  - `text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight`
- **Card Title (H3)**:
  - `text-lg sm:text-xl font-black text-slate-900 dark:text-white leading-snug`
- **Body / Narrative**:
  - `text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300`
- **Table Header**:
  - `text-[11px] font-bold uppercase tracking-wider`

---

## 4. Layout, Spacing & Radius

- **Container Maksimal**: `w-full max-w-[1400px] mx-auto px-6` (untuk halaman publik lebar) atau `max-w-6xl mx-auto px-4 sm:px-6 lg:px-8` (untuk halaman detail/artikel).
- **Section Vertical Rhythm**: `py-12 md:py-16`
- **Border Radius Standar**:
  - Card, Modal, Button, Input, Tab Switcher, Avatar Box: `rounded-xl`
  - Pill / Status Chip kecil: `rounded-full` atau `rounded-xl`
- **Shadow**:
  - Card statis: `shadow-xs`
  - Card interaktif / modal / hero frame: `shadow-lg` hingga `shadow-2xl`

---

## 5. Pola Komponen Utama (Component Patterns)

### A. Hero Header Gelap (Royal Navy Gradient)
Digunakan di bagian atas halaman profil, detail program, atau halaman informasi utama.
```html
<header class="bg-gradient-to-br from-[#061844] via-[#0a2563] to-[#061844] text-white py-12 md:py-16">
  <div class="w-full max-w-[1400px] mx-auto px-6">
    <!-- Breadcrumb -->
    <nav class="text-xs text-slate-300 mb-4 flex items-center gap-2">
      <a href="/" class="hover:text-white">Beranda</a>
      <span>›</span>
      <span class="text-amber-400 font-semibold">Halaman Aktif</span>
    </nav>

    <!-- Badge + Title -->
    <div class="flex flex-wrap items-center gap-2 mb-4">
      <span class="px-3 py-1 rounded-full bg-amber-500 text-slate-950 text-[10px] font-black uppercase tracking-wider">
        Kategori
      </span>
    </div>
    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-[1.12] tracking-tight">
      Judul Halaman Utama
    </h1>
  </div>
</header>
```

### B. Card Konten & Profil (Premium Card)
```html
<div class="bg-white dark:bg-slate-900 rounded-xl p-6 sm:p-7 shadow-xs border border-slate-200/80 dark:border-slate-800 transition-shadow duration-300 hover:shadow-md">
  <p class="text-[11px] font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400 mb-2">
    Label Bagian
  </p>
  <h3 class="text-xl font-black text-slate-900 dark:text-white mb-2">
    Judul Kartu
  </h3>
  <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
    Deskripsi ringkas yang informatif dan mudah dipindai.
  </p>
</div>
```

### C. Kartu Portrait / Pimpinan (Royal Navy Frame)
Cocok untuk profil direktur, dosen, atau anggota tim dengan overlay nama di bagian bawah foto.
```html
<div class="relative rounded-xl overflow-hidden bg-gradient-to-br from-[#061844] via-[#0a2563] to-[#061844] border border-slate-200/80 dark:border-slate-800 shadow-lg">
  <div class="aspect-[3/4] w-full overflow-hidden">
    <img src="/path/to/photo.jpg" alt="Nama" class="w-full h-full object-cover object-top" />
  </div>
  <div class="absolute inset-0 bg-gradient-to-t from-[#061844] via-[#061844]/25 to-transparent pointer-events-none"></div>
  <div class="absolute bottom-0 inset-x-0 p-5">
    <span class="inline-block px-2.5 py-1 rounded-xl bg-amber-500 text-[#061844] text-[10px] font-black uppercase tracking-wider mb-2">
      Jabatan
    </span>
    <h3 class="text-lg font-black text-white leading-snug">Nama Lengkap</h3>
    <p class="text-xs font-medium text-amber-300 mt-0.5">Keterangan Tambahan</p>
  </div>
</div>
```

### D. Tombol & Aksi (Buttons)
- **Primary Navy**:
  `px-4 py-2.5 rounded-xl bg-[#061844] hover:bg-[#0a2563] text-white text-xs font-bold transition-colors`
- **Accent Amber**:
  `px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-[#061844] text-xs font-black transition-colors`
- **Secondary Outline**:
  `px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors`
- **Soft Blue**:
  `px-3.5 py-2.5 rounded-xl bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs font-bold transition-colors`

### E. Form Input & Admin Table
- **Input Field**:
  `w-full px-4 py-3 bg-slate-50/70 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-500/15 focus:border-blue-600 transition-all duration-200 outline-none`
- **Admin Table Header**:
  - Background: `linear-gradient(90deg, #061844 0%, #0a2563 100%)`
  - Bottom accent border: `2px solid #f59e0b`
  - Header text: `#f1f5f9`, `text-[11px] font-bold uppercase tracking-wider`
- **Sticky Admin Header**:
  - `bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border border-slate-200/80 dark:border-slate-800 rounded-xl px-5 sm:px-6 py-4 shadow-xs border-l-4 border-l-[#061844] dark:border-l-amber-400`

### F. Tab Switcher & Quote Highlight
- **Tab Switcher**:
  - Container: `flex flex-wrap gap-2 bg-white dark:bg-slate-900 p-2 rounded-xl border border-slate-200/80 dark:border-slate-800`
  - Tab Aktif (Publik): `bg-[#061844] text-amber-300 shadow-sm`
  - Tab Aktif (Admin): `bg-blue-600 text-white shadow-sm`
- **Blockquote Highlight**:
  - `p-5 rounded-xl bg-slate-50 dark:bg-slate-950/70 border-l-4 border-amber-500 text-slate-800 dark:text-slate-200 text-base sm:text-lg font-semibold italic leading-relaxed`

---

## 6. Checklist Konsistensi untuk Project Baru
1. Gunakan `#061844` → `#0a2563` untuk seluruh header hero dan table header admin.
2. Gunakan `amber-500` / `amber-400` sebagai aksen fokus (jangan campur terlalu banyak warna aksen lain).
3. Pertahankan `rounded-xl` pada semua card, input, modal, dan tombol agar bahasa visual tetap menyatu.
4. Selalu sertakan pasangan kelas `dark:` (`dark:bg-slate-950`, `dark:bg-slate-900`, `dark:border-slate-800`, `dark:text-white`) pada setiap komponen baru.
