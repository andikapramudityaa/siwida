# Sistem Informasi Wisata Desa

## Latar Belakang
Sistem Informasi Wisata Desa (Siwida) adalah sistem yang dibuat dengan tujuan memberi informasi wisata desa yang ada di Kecamatan Leuwiliang, Kabupaten Bogor.

Aplikasi ini mencakup situs publik untuk menjelajahi destinasi wisata desa serta panel admin untuk mengelola data wisata, permintaan wisata dari warga, dan akun pengguna.

## 📸 Tampilan Website

Screenshot berikut diambil menggunakan data demo Siwida.

### Halaman Publik
![Beranda Siwida](docs/screenshots/beranda.png)

![Detail Wisata Siwida](docs/screenshots/detail-wisata.png)

### Panel Admin
![Kelola Wisata Admin Siwida](docs/screenshots/admin-wisata.png)

### Tampilan Mobile
| Beranda Mobile | Panel Admin Mobile |
| --- | --- |
| <img src="docs/screenshots/mobile-beranda.png" width="320" alt="Beranda Siwida di mobile" /> | <img src="docs/screenshots/mobile-admin.png" width="320" alt="Panel admin Siwida di mobile" /> |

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

## ✨ Fitur Utama
- Jelajahi destinasi wisata dengan pencarian dan filter per desa
- Detail destinasi dengan informasi operasional, tiket, fasilitas, dan peta interaktif
- Ajukan permintaan wisata baru atau perubahan data wisata
- Registrasi, login, dan logout akun
- Panel admin untuk mengelola wisata, memproses permintaan wisata, dan mengelola akun pengguna
- Tampilan responsif dengan navigasi bawah khusus mobile
- Data demo lengkap (11 desa, 30 destinasi, 12 pengguna, 20 permintaan wisata)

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

## 👤 Akun Demo

**Admin:**
- Username: `adminsiwida`
- Password: `admin2022`

**Admin tambahan:**
- Username: `operator_desa`
- Password: `admin2022`

**Pengguna biasa (contoh: `budi_santoso`, `siti_rahmawati`, `andi_pratama`):**
- Password: `password`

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
