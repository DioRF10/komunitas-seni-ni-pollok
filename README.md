# Sistem Informasi Komunitas Seni Ni Pollok

Laravel 13 · MySQL/SQLite · Blade · Tailwind CSS 4 · Alpine.js · Xendit (test mode)

## Menjalankan
```bash
composer install
npm install
cp .env.example .env          # lewati jika .env sudah ada
php artisan key:generate
php artisan migrate --seed    # akun pengurus + data contoh (lokal)
php artisan storage:link      # agar foto/video dokumentasi tampil
npm run dev                   # atau: npm run build
php artisan serve
```

### Windows (Laragon)
Pilih **Menu Laragon → PHP → Version → php-8.5.12**, lalu buka terminal baru agar perubahan PATH aktif. Di PowerShell, gunakan `npm.cmd` (misalnya `npm.cmd install` atau `npm.cmd run build`) jika perintah `npm` terhalang execution policy.

Akun contoh (lokal): `pengurus@nipollok.test` / `password` · `anggota1@nipollok.test` / `password`.
**Ganti kata sandi pengurus sebelum deployment.**

## MySQL (sesuai proposal)
Di `.env`: `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, lalu `php artisan migrate --seed`.

## Xendit (mode test)
1. Isi `XENDIT_SECRET_KEY` (kunci *development*) dan `XENDIT_CALLBACK_TOKEN` di `.env`.
2. Di Dashboard Xendit, atur webhook *Invoice paid/expired* ke `https://DOMAIN-ANDA/webhook/xendit`.
   Lokal: gunakan tunnel (mis. ngrok) karena Xendit tidak bisa memanggil `localhost`.

## Aset desain
Letakkan foto di `public/images/hero.jpg` (hero beranda) dan `public/images/tentang.jpg`. Jika belum ada, halaman memakai warna gradien pengganti.
Isi `KOMUNITAS_WHATSAPP` dan `KOMUNITAS_INSTAGRAM` di `.env` untuk halaman Kontak.

## Peran
- **Pengurus** `/pengurus` – anggota, iuran, keuangan, kegiatan & kehadiran, workshop, acara, dokumentasi.
- **Anggota** `/anggota` – iuran sendiri (unggah bukti), kegiatan, ringkasan keuangan.
- **Masyarakat** – beranda, workshop (daftar & bayar), acara & penampilan, dokumentasi.
Kegiatan/latihan internal tidak tampil di halaman publik.
