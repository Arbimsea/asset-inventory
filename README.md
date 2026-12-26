# Asset Inventory System

Aplikasi web pencatatan inventaris perangkat IT, dibuat dengan Laravel dan SQLite.

## Fitur
- Data aset, label QR dan barcode, halaman info aset
- Lokasi dan penanggung jawab (PIC)
- Mutasi aset (BAST) dan riwayat servis
- Dashboard dan laporan (Excel/PDF)
- Peran pengguna: Super Admin, Admin, Teknisi, Auditor
- Login dengan email atau username
- Pilihan tema, mode terang/gelap, tampilan ramah HP

## Kebutuhan
PHP 8.3+ (ekstensi `pdo_sqlite`, `mbstring`) dan Composer.

## Pemasangan
```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```
Di `.env`, pastikan:
```
DB_CONNECTION=sqlite
SESSION_DRIVER=file
CACHE_STORE=file
```
Buat file kosong `database/database.sqlite`, lalu buat tabel dan akun pertama:
```bash
php artisan app:pasang admin@contoh.com
php artisan serve
```
Buka http://localhost:8000. Username bisa memakai bagian email sebelum `@` (contoh: `admin`).

Jangan jalankan `php artisan migrate`; tabel aplikasi dibuat oleh `app:pasang`.

## Keamanan
- Jangan unggah `.env` atau file database.
- Di server produksi, set `APP_DEBUG=false` dan pakai HTTPS.
