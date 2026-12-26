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

## 🧪 Testing

```console
php artisan test
```

Test menggunakan SQLite in-memory sehingga tidak membutuhkan koneksi database eksternal.

## 📁 Struktur Penting
- `resources/views` — halaman publik, panel admin, layout, dan komponen Blade
- `resources/css/app.css` — tema Tailwind CSS dan komponen kustom
- `resources/js/app.js` — interaksi UI (navigasi mobile, animasi, upload preview, peta Leaflet)
- `app/Http/Controllers` — controller publik dan admin
- `database/seeders` — data demo Siwida
- `compose.yaml` & `Containerfile` — setup Podman Compose untuk app, assets, dan database
