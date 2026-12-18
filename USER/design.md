# Aerondangan — Pemahaman Desain Web

Dokumen ini adalah pemahaman saya atas arah desain, aturan, dan tahapan kerja web
Aerondangan: aplikasi undangan pernikahan digital berbasis Laravel + Blade.
Dokumen ini menggantikan catatan singkat sebelumnya dan menjadi acuan kerja.

## 1. Identitas Visual & Prinsip

Arah: **Old Web + Y2K + Frutiger Aero + Windows 98/XP + Early Internet**, dengan
selera yang jelas dan anti AI slop.

- **Frame OS retro (Win98/XP)**: window chrome, titlebar gradient biru, taskbar,
  Start menu, ikon pixel.
- **Material Frutiger Aero**: kaca/glass, glossy gel, langit–awan–rumput,
  gelembung, kilau air, tombol pill.
- **Energi poster Y2K**: kuning mentah, merah sticker, biru langit, headline hitam
  tebal, starburst bergerigi, halftone.
- **Anti-slop**:
  - Tidak ada gradient ungu/violet, sparkle, blob blur, kartu SaaS putih ber-shadow
    lembut, atau angka/testimoni karangan.
  - Tidak ada emoji sebagai ikon dan tidak ada icon library generik — ikon adalah
    pixel SVG buatan sendiri lewat `<x-icon name="..." />`.
  - Border hitam tegas / bevel 1–2px, hard pixel shadow, tekstur halftone/dither.
  - Copy jujur dan spesifik; tidak menyalin template.

Referensi:
- `USER/reference/799ef3c720bae2c65d3fd23e2b28f006.jpg` — poster Y2K kuning,
  headline hitam, starburst merah, kolase langit/rumput, pill chrome.
- `USER/reference/digitalcore.jpg` — desktop XP di wallpaper awan/rumput, frame
  gel glossy, panel "you're the visitor number", tombol pill glossy.
- `USER/reference/download (4).jpg` — lembar ikon pixel Win98.
- `USER/reference/Screenshot (1301).png` & `Screenshot (1302).png` — desktop
  Windows XP (WinXP.si): wallpaper Bliss, ikon desktop, banyak jendela mengambang,
  tombol titlebar berfungsi, taskbar dengan tombol per jendela.

## 2. Tiga Kepribadian Halaman

### A. Undangan Publik (`u/{slug}`, preview bertanda tangan, halaman kedaluwarsa)

Produk utama; paling Frutiger Aero. **Tidak memakai shell OS.**

- Full-bleed, mobile-first, dibangun dari `$config` undangan: `palette` (`sky`,
  `surface`, `accent`, `ink`), `font`, `glass` (0–1), `sections[].visible`.
- Latar gradient langit, awan SVG berlapis, strip rumput, gelembung halus.
- Panel kaca mengambang dengan `backdrop-filter` dari `--tpl-glass`.
- Tombol pill glossy dengan aksen `--tpl-accent`.
- **5 skin katalog** lewat `data-catalog` pada `<html>`: `aqua-glass`, `sky`,
  `dandelion`, `coral`, `chrome`.
- Urutan bagian: cover (tombol "Buka Undangan" memicu musik & scroll) → mempelai →
  countdown live → acara (akad & resepsi, link peta) → cerita cinta → galeri
  (lightbox, maks 10) → dompet digital (salin nomor) → RSVP (pill kehadiran;
  `guest_count` dinonaktifkan/dipaksa 1 saat tidak hadir) → ucapan (daftar + form,
  honeypot + captcha server) → badge pengunjung (`Anda pengunjung ke-N`,
  `Total kunjungan:`) → tombol musik mengambang.
- String yang diuji Pest wajib ada apa adanya: `Kepada Yth.`,
  `Anda pengunjung ke-N`, `Total kunjungan:`, `Belum ada ucapan.`,
  `Undangan Telah Berakhir`.
- Preview: banner "Mode Pratinjau" di atas undangan; tidak mencatat kunjungan.
- Expired: halaman bergaya dialog offline dengan teks `Undangan Telah Berakhir`.
- Eager-load `template.catalog` agar `data-catalog` tersedia dari cache.
- Halaman ini tidak boleh ikut terbebani window manager; target buka <3 detik di 4G.

### B. Landing & Auth

- **Landing (`welcome`)**: poster Y2K kuning terang, headline hitam raksasa,
  starburst merah, kolase langit/rumput, pill CTA chrome; 3 jendela mini fitur;
  strip 5 katalog; alur "cara kerja"; footer.
- **Auth (login, register, lupa password, reset)**: dialog/jendela bergaya XP di
  atas wallpaper langit–rumput; formulir berfungsi penuh, bukan hiasan.

### C. App Shell — Desktop Windows XP

Shell aplikasi untuk customer, admin, profil, kelola tamu, dan halaman app lain.

**Desktop ≥1024px**
- Wallpaper Bliss: langit biru, awan, bukit rumput hijau (CSS/SVG, tanpa aset berat).
- Ikon desktop di kiri atas: ikon menu sesuai role + shortcut halaman bila ada.
  - Mouse: buka dengan **double-click**.
  - Layar sentuh: buka dengan **single tap**.
- Jendela aktif dan banyak jendela mengambang di area kerja di atas taskbar.
- Taskbar bawah tetap: Start hijau, tombol untuk **setiap jendela terbuka**, jam
  live, user + keluar, quick action.
- Start menu ke atas, dikelompokkan per role:
  - Customer: Dasbor, Undangan, Kuota, Profil.
  - Admin: Dasbor, Pengguna, Undangan, Kuota, Permintaan Kuota, Katalog, Template,
    Pengaturan, Log Aktivitas, Profil.
- Tidak ada tombol palsu: semua tombol titlebar, taskbar, ikon desktop, dan Start
  menu harus berfungsi.

**Window manager**
- Banyak jendela bisa terbuka bersamaan (bukan tab browser).
- Judul "tab" yang dimaksud = jendela/window seperti di Windows.
- Jendela bisa digeser lewat title bar.
- Jendela bisa diubah ukurannya dari tepi/sudut, dengan ukuran minimum dan tidak
  bisa hilang ke luar layar/area kerja.
- Tombol **minimize** menyembunyikan jendela ke taskbar (isi jendela tetap hidup).
- Tombol **maximize/restore** (juga double-click title bar) mengubah ukuran penuh
  area kerja dan kembali ke ukuran/posisi sebelumnya.
- Tombol **close** menutup jendela dan menghapus tombolnya dari taskbar.
- Jendela yang diklik pindah ke paling depan (z-order), dengan tampilan aktif vs
  tidak aktif yang jelas.
- Taskbar menampilkan semua jendela terbuka; klik tombol untuk menampilkan atau
  menyembunyikan jendela. Taskbar tidak overflow saat jendela banyak.
- Start menu dan jam berfungsi.
- Opsional: tombol Show Desktop (minimize semua / tampilkan lagi) dan restore
  daftar jendela/posisi setelah reload per user.

**Tablet 768–1023px (desktop ringkas)**
- Wallpaper tetap, taskbar tetap.
- Multi-window tetap aktif dengan tombol taskbar; jendela default terbuka
  maximized/terbatas agar nyaman, tetap bisa minimize, restore, close, dan pindah
  jendela. Target sentuh memadai.

**Ponsel <768px ("PDA")**
- Multi-window dimatikan; tetap satu jendela penuh + dock bawah ~56px.
- Start → bottom sheet "Start — Aerondangan", target sentuh ≥48px, scroll, tutup
  via backdrop/X.
- Tabel menjadi kartu/scroll horizontal, tab editor scroll horizontal, input
  `font-size: 16px`, tombol aksi full-width.

**Arsitektur shell (teknis)**
- Halaman tetap dirender server (Blade/Laravel). Halaman yang sedang dibuka menjadi
  jendela pertama; jendela tambahan adalah iframe ke halaman yang sama dengan mode
  internal `_win=1`.
- Layout `app` punya dua mode: shell penuh (default, untuk test dan fallback tanpa
  JS) dan mode isi jendela (`_win=1`: hanya body konten + CSS/JS + flash/error,
  tanpa taskbar/wallpaper/Start menu).
- Middleware kecil menjaga `_win=1` tetap terbawa saat redirect setelah POST;
  link dan form di dalam jendela mempertahankan parameter yang sama.
- `window-manager.js` (diimpor dari `app.js`, vanilla JS) mengatur state jendela,
  drag, resize, minimize/maximize/close, fokus/z-index, tombol taskbar, dan ikon
  desktop.
- Tanpa JavaScript: halaman tetap berjalan normal sebagai halaman penuh biasa.

## 3. Login, Peran & Hak Akses (Tahap 3)

- Daftar, login, logout (email + password) ditampilkan dalam **jendela bergaya XP**
  yang berfungsi penuh, termasuk pesan validasi/error.
- Peran dan izin:
  - **Guest (belum login)**: boleh membuka halaman umum yang tidak menyangkut data
    admin/customer — landing, undangan publik `u/{slug}`, preview bertanda tangan,
    halaman kedaluwarsa, halaman auth, dan halaman publik lain yang memang general.
  - **Guest dilarang**: membuka halaman/aksi customer atau admin (dasbor, editor
    undangan, tamu, ucapan, rekap, kuota, pengguna, template, katalog, pengaturan,
    log, dll.).
  - **Customer**: hanya data miliknya sendiri; tidak bisa menghapus undangan.
  - **Customer tanpa login** lewat link kelola tamu: hanya menambah tamu pada
    undangan tersebut.
  - **Admin**: mengelola user, kuota, template, katalog, undangan, pengaturan, log
    sesuai wewenang.
- **Aksi terlarang oleh guest**:
  - Saat guest mencoba aksi yang butuh akun, muncul dialog:
    **"Fitur ini butuh akun"** dengan tombol **Login**, **Daftar**, dan **Batal**.
  - `Batal` menutup dialog dan tetap di posisi semula.
  - `Login` / `Daftar` membuka proses auth tanpa menghapus/menutup jendela dan isi
    form yang sedang dikerjakan.
  - Setelah login berhasil, aksi yang tadi tertunda dilanjutkan otomatis: halaman
    tujuan dibuka kembali atau form disimpan/dilanjutkan — isi jendela tidak hilang.
- **Hak akses wajib diperiksa di backend**, bukan hanya menyembunyikan UI:
  - Gunakan auth/middleware role, Policy/Gate, dan scope kepemilikan di setiap
    query/route binding (padanan Row Level Security di Laravel).
  - Setiap user hanya bisa membaca/mengubah datanya sendiri.
  - Aksi guest yang butuh akun tetap ditolak di backend; dialog "Fitur ini butuh
    akun" adalah lapisan UX, bukan pengganti pengecekan server.

## 4. Fondasi Teknis

- **Stack**: Laravel 13 + Blade + Tailwind CSS v4 + Vite 8 + vanilla JS.
  Tidak menambah dependensi tanpa persetujuan.
- **Font** (plugin `bunny()`): UI `Segoe UI`/system; display `Archivo Black`;
  pixel `Pixelify Sans`; font template `helvetica`, `segoe`, `grotesk`, `pixel`,
  `serif`.
- **Token `@theme` di `resources/css/app.css`**: warna aero (sky, aqua, gel-lime,
  sun-yellow, sticker-red, ink, chrome), `--font-display`, `--font-pixel`,
  `--font-sans`, variabel `--tpl-*` untuk undangan.
- **Komponen Blade**: `<x-icon>` (pixel SVG), window wrapper, flash alert, field,
  tombol, badge, tabel list-view, pagination, empty state, modal/sheet.
- **Layout**: `layouts/app` (shell OS + window manager), `layouts/guest` (dialog
  auth di atas wallpaper), `layouts/public` (undangan publik; mendukung
  `@section('catalog')`, `body_class`, stack meta/styles/scripts).
- **JS (`resources/js/app.js` + `window-manager.js`)**: window manager, Start menu
  / bottom sheet, jam, copy-to-clipboard, countdown, lightbox, musik YouTube lazy,
  `guest_count` RSVP, tab editor, live preview template, reveal halus yang
  menghormati `prefers-reduced-motion`. Semua JS hanya progressive enhancement.
- **Media**: `Media::url` + `srcset` 400/800/1600 + `loading="lazy"`.

## 5. Peta Halaman

- **Landing** (`/`) dan **Auth** (login, register, lupa, reset).
- **Customer**: dasbor, daftar undangan, buat undangan, detail undangan, editor
  bertab (Umum, Mempelai, Acara, Cerita, Galeri, Dompet, Musik), kuota.
- **Tamu**: index (import + contoh CSV, filter, status RSVP/ucapan/WA, tombol WA)
  dan halaman kelola tamu tanpa login.
- **Ucapan & rekap**: moderasi (pending/visible/hidden), rekap (statistik, tabel,
  ekspor XLSX/PDF).
- **Admin**: dasbor, pengguna, kuota, permintaan kuota, katalog, template (editor
  config + live preview), undangan (perpanjang), pengaturan, log aktivitas.
- **Profil**.
- **Publik**: undangan, preview, kedaluwarsa.

## 6. Kontrak Wajib

1. String yang diuji Pest tidak boleh berubah: `Kepada Yth.`,
   `Anda pengunjung ke-N`, `Total kunjungan:`, `Undangan Telah Berakhir`,
   `Tamu Umum`, `Belum ada ucapan.`, `Kelola tamu`, `Moderasi ucapan`,
   `Rekap & ekspor`, flash message, dan pesan validasi.
2. Field form tidak berubah: `name`, `action`, `method`, opsi select, hidden input
   (CSRF, `_method`, `guest_token`, honeypot `website`, `captcha_answer`).
3. JS hanya progressive enhancement; halaman tetap berguna tanpa JS.
4. Seluruh Pest suite (112 test, 618 assertion) harus tetap hijau di akhir tiap
   tahap.
5. Setelah perubahan PHP: `vendor/bin/pint --format agent`. Setelah perubahan
   frontend: `npm run build`.
6. Tidak menambah dependensi tanpa persetujuan; tidak membuat file dokumentasi
   lain selain `USER/design.md`.
7. **Jangan membuat tombol palsu.** Fitur yang belum jadi harus ditandai jelas.

## 7. Tahapan, Kriteria Selesai & Aturan Kerja

Status saat ini: backend 12 tahap selesai; frontend F0–F6 selesai. **Tahap 1 —
Desktop & Window Manager selesai**: desktop/tablet memakai ikon desktop, jendela
mengambang berbasis iframe `_win=1`, drag/resize dengan batas area kerja,
minimize/maximize/restore/close, z-order, taskbar per jendela, Start menu dan jam;
mobile <768px tetap memakai shell satu jendela. Berikutnya: Tahap 3 — Login &
Hak Akses (belum dikerjakan).

### TAHAP 1 — Desktop & Window Manager
- Ikon desktop dibuka dengan double-click (single tap di layar sentuh).
- Banyak jendela bisa terbuka bersamaan.
- Jendela bisa digeser lewat title bar dan diubah ukurannya dari tepi/sudut,
  dengan ukuran minimum dan tidak bisa hilang ke luar layar.
- Tombol minimize (sembunyikan ke taskbar), maximize/restore, dan close.
- Jendela yang diklik pindah ke paling depan.
- Taskbar menampilkan semua jendela terbuka; klik untuk tampilkan/sembunyikan.
- Start menu dan jam berfungsi.
- Status Tahap 1: [x] selesai — Pest 118 test / 651 assertion hijau, `npm run
  build` dan Pint bersih, 35 cek browser (desktop + mobile) lulus.

### TAHAP 3 — Login & Hak Akses
(Penomoran mengikuti catatan asli; Tahap 2 belum didefinisikan.)
- Daftar, login, logout (email + password) dalam bentuk jendela bergaya XP.
- Guest BOLEH membuka halaman yang memang general, tidak menyangkut admin/customer.
- Guest TIDAK BOLEH mengakses halaman customer ataupun admin.
- Saat guest melakukan aksi terlarang, muncul dialog "Fitur ini butuh akun" dengan
  tombol Login, Daftar, dan Batal.
- Setelah login berhasil, lanjutkan aksi yang tadi tertunda tanpa menghilangkan isi
  jendela.
- Hak akses wajib diperiksa di backend (Row Level Security), bukan hanya di UI.
  Setiap user hanya bisa mengakses datanya sendiri.

### Kriteria Selesai (uji dan laporkan lulus/gagal)
1. Buka 5 jendela, geser, resize, minimize, restore, close.
2. Guest klik Save (aksi terlarang, mis. menyimpan undangan/membuka editor) →
   dialog "Fitur ini butuh akun" muncul → Login/Daftar → aksi dilanjutkan dan data
   tersimpan tanpa menghilangkan isi jendela.
3. Refresh halaman → sesi login dan data yang tersimpan tetap ada.
4. User A tidak bisa membaca/mengubah data User B (undangan, tamu, ucapan, rekap,
   kuota); pengecekan dilakukan di backend dan dibuktikan dengan test.

### Aturan Kerja
- Jangan membuat tombol palsu. Fitur yang belum jadi harus ditandai jelas.
- Berhenti setelah tiap tahap dan tunggu konfirmasi user.
- Jaga seluruh Pest suite hijau, jalankan Pint dan `npm run build` setelah
  perubahan terkait.
