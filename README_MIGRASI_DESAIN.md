# Migrasi desain Asset Inventory Python ke Laravel

Proyek ini adalah salinan baru dari `asset-app(1).zip`. HTML, susunan komponen, class CSS, ikon, animasi, dan tema pada halaman selain login dipindahkan dari `asset-inventory-3d (2).zip` (Flask/Jinja2) ke template Laravel Blade. File statis asli dipertahankan byte-per-byte; tidak diperlukan server Python.

## Cara menjalankan di Windows

1. Ekstrak ZIP ke folder baru (jangan menimpa proyek lama sebelum mencoba).
2. Buka terminal pada folder `asset-app`.
3. Gunakan PHP yang sesuai dengan `composer.json` / `composer.lock` (minimal sesuai platform check Composer), dengan SQLite dan PDO SQLite aktif.
4. Jalankan:

```powershell
php -v
php artisan optimize:clear
php artisan serve
```

Buka URL yang dicetak oleh Artisan, biasanya http://127.0.0.1:8000. Gunakan akun yang sudah ada di database Laravel milik Anda. Jika vendor tidak dapat dipakai, jalankan `composer install` terlebih dahulu. Tidak perlu `npm run build` untuk tampilan ini karena CSS/JS lama diakses langsung dari `public/static`. Jika menggunakan database SQLite asli, jangan menjalankan `migrate:fresh` atau menyalin database Python di atasnya.

## Halaman yang dipindahkan

- Layout bersama: sidebar, top navbar, pencarian global, profil, notifikasi, bantuan, mode gelap/terang.
- Dashboard dengan grafik, kartu statistik, gauge, dan aktivitas.
- Katalog, form tambah/edit, detail, cetak label aset, halaman tag QR.
- Master lokasi dan PIC.
- Mutasi aset, form mutasi, dan dokumen BAST.
- Riwayat servis, form tiket, dan penyelesaian servis.
- Cek inventori dengan scan QR/barcode dan input manual.
- Laporan & audit, ekspor Excel, tampilan cetak PDF melalui print browser.
- Profil dan pengaturan sistem (Cyber, Pixel, Professional).
- Tampilan error sesuai desain lama (403, 404, 419, 429, 500).

## Keputusan implementasi

- `resources/views/login.blade.php`, gambar login, logo login dan database Laravel **tidak diubah**. Middleware kompatibilitas meneruskan nama field token lama ke validator CSRF Laravel; redirect setelah login mendukung halaman yang diminta. Pengaturan slider login ditampilkan sebagai preview saja agar tampilan login tidak diubah.
- Super Admin memiliki akses seluruh modul; Admin, Teknisi, dan Auditor memiliki pembatasan di sisi server. Auditor dapat menjalankan stok opname seperti di aplikasi Python asli, tetapi tidak dapat mengubah aset atau pengaturan.
- QR diproduksi lokal pada browser dengan pustaka MIT yang disertakan dan mengarah ke halaman tag autentikasi Laravel. Riwayat aset tidak dibuka ke publik tanpa login. Gunakan alamat server yang dapat diakses HP saat mencetak label untuk perangkat lain.
- Ekspor XLSX menggunakan ekstensi PHP `zip` bawaan. Jika ekstensi tidak tersedia, aplikasi mengunduh CSV yang kompatibel dengan Excel. Cetak PDF menggunakan dialog Print → Save as PDF.
- Live search, penyimpanan data, validasi serta pembatasan role diimplementasikan pada backend Laravel dan memakai tabel SQLite yang sudah ada. Data historis servis/mutasi tidak dihapus saat mengarsipkan aset.
- Folder `asset-baru` adalah salinan tambahan bawaan arsip awal, bukan direktori runtime aktif.
- Google Fonts, Font Awesome dan Chart.js tetap menggunakan CDN seperti pada aplikasi Python. Koneksi internet diperlukan untuk ketiganya. Kamera browser memerlukan HTTPS atau localhost; scanner USB dan input manual tetap bisa digunakan.
- Halaman login dan fitur lupa password/daftar tidak dimigrasikan dari Python.

## Validasi

Pemeriksaan statis: semua referensi named route dan metode controller baru cocok; seluruh template utama Python ditemukan dalam format Blade; CSS/JS asli, database, dan login dicocokkan byte-per-byte; integritas SQLite lulus (`PRAGMA integrity_check`); JavaScript QR lolos `node --check` dan pemrosesan matriks QR diuji dengan stub canvas.

Lingkungan pengembangan ini tidak memiliki PHP/Composer dan binary Chromium lengkap; koneksi untuk pemasangan PHP tidak tersedia. Oleh karena itu pengujian HTTP Laravel, render visual aktual, dan scan kamera belum dijalankan. Jalankan pengujian berikut pada komputer yang sudah mempunyai runtime PHP:

```powershell
php artisan route:list
php artisan view:clear
php artisan test --filter=InventoryMigrationTest
php artisan serve
```

Smoke test menggunakan salinan sementara database agar data sumber tidak berubah. Lakukan pemeriksaan visual manual tiap halaman serta coba mode tema, pencarian, QR, mutasi, servis, dan ekspor.
