# Catatan Teknis — Sistem Informasi Wisata Desa (Siwida)

Dokumen ini berisi kebutuhan teknis, cara instalasi, arsitektur, dan panduan pengembangan untuk Siwida. Untuk gambaran umum aplikasi dan tampilan website, lihat [README](../README.md).

## ✅ Requirements

**Dengan Podman Compose (direkomendasikan):**
- [Podman](https://podman.io/) + `podman-compose`

**Dengan XAMPP / lokal:**
- PHP >= 8.3 beserta ekstensi `pdo_mysql`, `mbstring`, `xml`, `fileinfo`, `openssl`
- Composer
- Node.js + npm (untuk build aset Tailwind CSS & Vite)
- MySQL / MariaDB (XAMPP)

## 🧰 Tech Stack
- Laravel 13
- Tailwind CSS v4 + Vite
- Lucide Icons (`mallardduck/blade-lucide-icons`)
- Leaflet (peta lokasi destinasi)
- MariaDB 11.4 (via Podman Compose)
- PHPUnit 12

## 🎨 Penpot Design
Desain UI/UX Siwida tersedia di Penpot dan mencakup lima board utama: Beranda, Detail Wisata, Admin Wisata, Mobile Beranda, serta Mobile Admin (termasuk navigasi bawah mobile).

🔗 **Buka desain:** [Siwida — Penpot Design](https://design.penpot.app/?screen=workspace&file-id=f58314f6-2d68-802a-8009-2617f908ea7c)

## 📦 Data Demo
Seeder Siwida menyediakan data contoh yang siap dipakai:
- 11 desa di Kecamatan Leuwiliang
- 30 destinasi wisata
- 12 pengguna (2 admin + 10 pengguna biasa)
- 20 permintaan wisata
- Ilustrasi SVG untuk setiap destinasi dan permintaan

Akun demo:

| Peran | Username | Password |
| --- | --- | --- |
| Admin | `adminsiwida` | `admin2022` |
| Admin tambahan | `operator_desa` | `admin2022` |
| Pengguna biasa | `budi_santoso`, `siti_rahmawati`, `andi_pratama`, dll. | `password` |

## 🚀 Instalasi

### Opsi A — Menjalankan dengan Podman Compose

```console
git clone https://github.com/andikapramudityaa/siwida.git
cd siwida
podman compose up -d --build
podman compose exec app php artisan migrate:fresh --seed --force
```

Buka `http://localhost:8000` di browser.

Aset frontend (Tailwind CSS + Vite) dibangun otomatis oleh service `assets`, dan database MariaDB berjalan di service `db` dengan volume persisten.

Perintah berguna:

```console
# Melihat log aplikasi
podman compose logs -f app

# Menghentikan container
podman compose down

# Menghentikan container dan menghapus volume database
podman compose down -v
```

### Opsi B — Menjalankan secara Manual (XAMPP / Lokal)

```console
git clone https://github.com/andikapramudityaa/siwida.git
cd siwida
```

1. Install dependency PHP dan frontend, lalu build aset:

```console
composer install
npm install
npm run build
```

2. Salin konfigurasi environment dan sesuaikan koneksi database pada `.env`:

```console
cp .env.example .env
php artisan key:generate
```

Pastikan database sudah dibuat, lalu jalankan migrasi dan seeder data demo:

```console
php artisan migrate:fresh --seed
```

3. Membuat akses storage menjadi publik:

```console
php artisan storage:link
```

4. Jalankan aplikasi:

```console
php artisan serve
```

Buka `http://localhost:8000`.

> Untuk mode development frontend, gunakan `npm run dev` di terminal terpisah saat menjalankan `php artisan serve`.

## 🌗 Tema Terang & Gelap

Siwida memiliki tema terang (tampilan lama, tetap menjadi default) dan tema gelap dengan palet hijau hutan/arang, teks putih gading, serta aksen hijau dan amber yang terkontrol. Semua halaman publik (beranda, detail wisata, formulir permintaan, masuk/daftar, footer, dock mobile, sheet akun) dan panel admin (sidebar, header, kartu, tabel, formulir, dropdown, bottom nav) mengikuti tema aktif.

**Pendekatan CSS**
- `resources/css/app.css` memakai `@custom-variant dark (&:where(.dark, .dark *));` dan seluruh aturan tema gelap diberi scope `html.dark`, sehingga tampilan mode terang tidak berubah.
- Token semantik gelap (`--d-bg`, `--d-surface`, `--d-surface-2/3`, `--d-border`, `--d-text`, `--d-text-muted`, `--d-accent`, `--d-amber`, `--d-clay`, `--d-brand`) didefinisikan di `html.dark`, bersama `color-scheme: dark` dan remap terbatas token `--color-cream`, `--color-muted`, `--color-forest-500`, dan `--color-forest-600`.
- Utilitas Tailwind yang ditulis langsung di Blade (misalnya `bg-white`, `bg-forest-50`, `text-forest-950`, `border-forest-900/10`, `text-[#8a5a12]`) di-override secara sistematis di bawah `html.dark`, sedangkan komponen kustom (`.btn-*`, `.field-input`, `.card`, `.tourism-card`, `.stat-card`, `.admin-table`, `.upload-zone`, `.map-shell`, `.bottom-dock*`, `.theme-toggle`) memiliki override tersendiri di `@layer components`.
- Peta Leaflet ikut digelapkan: `.leaflet-tile-pane` memakai filter CSS, kontrol zoom/popup/attribution diberi permukaan dan teks gelap, dan pin disesuaikan.

**Tombol & perilaku toggle**
- Komponen Blade `<x-theme-toggle>` (`resources/views/components/theme-toggle.blade.php`) merender tombol dengan ikon matahari/bulan Lucide, `aria-label` Bahasa Indonesia (`Ganti tema ke mode gelap` / `Ganti tema ke mode terang`), `aria-pressed`, dan `title`. Tombol dipasang di header publik (desktop dan mobile), header panel admin, serta otomatis tersedia di halaman masuk/daftar karena memakai layout utama.
- `resources/views/partials/theme-init.blade.php` di-include inline di `<head>` kedua layout sebelum aset CSS dimuat agar tidak terjadi kilatan tema. Skrip ini membaca `localStorage` dengan kunci `siwida-theme`; bila belum ada pilihan tersimpan, ia mengikuti `prefers-color-scheme: dark` lalu menambahkan kelas `dark` pada `<html>` dan memperbarui `<meta name="theme-color">` (`#0b2f24` untuk terang, `#07140f` untuk gelap).
- `resources/js/app.js` menangani klik tombol: mengganti kelas `html.dark` tanpa reload, menyimpan pilihan ke `localStorage` (`siwida-theme`), menyinkronkan semua tombol toggle, mengikuti perubahan preferensi sistem selama pengguna belum memilih secara manual, dan menyinkronkan tema antar-tab lewat event `storage`.
- Berkas terkait: `resources/views/components/theme-toggle.blade.php`, `resources/views/partials/theme-init.blade.php`, `resources/views/layouts/main.blade.php`, `resources/views/layouts/admin.blade.php`, `resources/css/app.css`, `resources/js/app.js`.

## 🧪 Testing

```console
php artisan test
```

Test menggunakan SQLite in-memory sehingga tidak membutuhkan koneksi database eksternal. Di lingkungan tanpa PHP di host, test dapat dijalankan lewat container, misalnya:

```console
podman run --rm --userns=keep-id -v "$PWD":/app -w /app localhost/siwida_app php artisan test
```

## 📸 Otomatisasi Screenshot Showcase

Skrip `scripts/capture-showcase.mjs` (dijalankan lewat `npm run screenshots:showcase`) mengambil beranda Siwida pada viewport 1440×960 dengan data demo, lalu menyusun gambar komposit diagonal terang/gelap untuk README.

**Prasyarat**
- Aplikasi berjalan dengan data demo di `http://localhost:8000` (misalnya `podman compose up -d`), dan aset sudah dibangun (`npm run build`).
- Dependensi Node sudah terpasang (`npm install`, termasuk devDependency `playwright`) dan browser Chromium tersedia (`npx playwright install chromium`).
- ImageMagick 7 (`magick`) tersedia di PATH untuk encoding dan verifikasi WebP.

**Perintah**

```console
npm run screenshots:showcase
# atau arahkan ke basis URL lain
BASE_URL=http://localhost:8000 npm run screenshots:showcase
```

**Cara kerja & keluaran**
- Membuka `BASE_URL/` dalam kondisi default (tanpa filter pencarian/dropdown), menunggu font dan jaringan selesai, menonaktifkan animasi/transisi, memunculkan elemen `[data-reveal]`, menghapus fokus, dan menjauhkan kursor.
- Menyimpan tangkapan mentah `docs/screenshots/beranda-light.png` dan `docs/screenshots/beranda-dark.png` (keduanya 1440×960). Mode gelap dicapai dengan mengklik tombol tema asli di header tanpa reload; skrip juga memverifikasi kunjungan pertama untuk `prefers-color-scheme` terang dan gelap, penyimpanan `localStorage`, `aria-pressed`, `meta theme-color`, serta tidak adanya error konsol.
- Menyusun `docs/screenshots/beranda-light-dark.webp` (1440×960): area gelap berbentuk poligon `(0,0)–(72% lebar,0)–(48% lebar,100%)–(0,100%)`, area terang mengisi sisanya, dengan garis aksen 2px berwarna forest-500 (`#22996f`) dari x=1036,8 di tepi atas ke x=691,2 di tepi bawah. WebP dioptimalkan hingga di bawah 250 KB dan dimensinya diverifikasi ulang.

## 📁 Struktur Penting
- `resources/views` — halaman publik, panel admin, layout, komponen Blade (termasuk `components/theme-toggle.blade.php` dan `partials/theme-init.blade.php`)
- `resources/css/app.css` — tema Tailwind CSS, komponen kustom, dan seluruh aturan tema gelap (`html.dark`)
- `resources/js/app.js` — interaksi UI (toggle tema, navigasi mobile, animasi, upload preview, peta Leaflet)
- `scripts/capture-showcase.mjs` — otomatisasi tangkapan beranda terang/gelap dan komposit WebP
- `docs/screenshots` — screenshot README, termasuk `beranda-light.png`, `beranda-dark.png`, dan `beranda-light-dark.webp`
- `app/Http/Controllers` — controller publik dan admin
- `database/seeders` — data demo Siwida
- `compose.yaml` & `Containerfile` — setup Podman Compose untuk app, assets, dan database
