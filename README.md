# Sistem Informasi Wisata Desa

Sistem Informasi Wisata Desa (Siwida) adalah situs informasi wisata desa di Kecamatan Leuwiliang, Kabupaten Bogor.

Siwida membantu wisatawan menemukan destinasi menarik di setiap desa, sekaligus memberi ruang bagi warga untuk mengusulkan informasi wisata baru. Pengelola juga dapat memperbarui data wisata, memeriksa usulan warga, dan mengelola akun melalui panel admin.

## 📸 Tampilan Website

Screenshot berikut diambil menggunakan data demo Siwida. Siwida tersedia dalam **mode terang dan gelap** — gambar utama di bawah memperlihatkan keduanya pada halaman beranda yang sama (kiri mode gelap, kanan mode terang).

### Halaman Publik
![Beranda Siwida dalam mode terang dan gelap](docs/screenshots/beranda-light-dark.webp)

<sub>Tangkapan mentah 1440×960: [mode terang](docs/screenshots/beranda-light.png) · [mode gelap](docs/screenshots/beranda-dark.png) · [halaman penuh mode terang](docs/screenshots/beranda.png)</sub>

![Detail Wisata Siwida](docs/screenshots/detail-wisata.png)

### Panel Admin
![Kelola Wisata Admin Siwida](docs/screenshots/admin-wisata.png)

### Tampilan Mobile
| Beranda Mobile | Panel Admin Mobile |
| --- | --- |
| <img src="docs/screenshots/mobile-beranda.png" width="320" alt="Beranda Siwida di mobile" /> | <img src="docs/screenshots/mobile-admin.png" width="320" alt="Panel admin Siwida di mobile" /> |

## ✨ Yang Bisa Dilakukan

**Untuk pengunjung:**
- Mencari destinasi wisata dan memfilter berdasarkan desa
- Melihat detail wisata, jam operasional, tiket masuk, fasilitas, dan peta lokasi
- Mengajukan usulan wisata baru atau perubahan data wisata
- Mendaftar dan masuk ke akun

**Untuk admin:**
- Menambah, mengubah, dan menghapus data destinasi wisata
- Meninjau dan memproses permintaan wisata dari warga
- Mengelola akun pengguna dan memberikan akses admin

Tampilan Siwida juga dirancang responsif agar nyaman digunakan di ponsel, termasuk navigasi khusus mobile.

Tema terang dan gelap dapat diganti kapan saja lewat tombol tema di header halaman publik maupun panel admin. Pilihan tema tersimpan di perangkat, dan kunjungan pertama otomatis mengikuti preferensi warna sistem.

## 👤 Akun Demo

| Peran | Username | Password |
| --- | --- | --- |
| Admin | `adminsiwida` | `admin2022` |
| Admin tambahan | `operator_desa` | `admin2022` |
| Pengguna biasa | `budi_santoso`, `siti_rahmawati`, `andi_pratama`, dll. | `password` |

## 🛠️ Untuk Pengembang

Kebutuhan sistem, teknologi yang digunakan, cara instalasi, testing, struktur proyek, tema gelap, dan otomatisasi screenshot sudah dipisahkan ke dokumen khusus agar README ini tetap mudah dipahami:

➡️ **[Baca Catatan Teknis](docs/TECHNICAL.md)**

Untuk membuat ulang screenshot showcase terang/gelap (aplikasi harus berjalan dengan data demo, plus Playwright Chromium dan ImageMagick):

```console
npm run screenshots:showcase
```
