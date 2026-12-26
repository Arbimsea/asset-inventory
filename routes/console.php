<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

Artisan::command('user:password {email}', function (string $email) {
    $p = $this->secret('Password baru (min. 8)');
    if (strlen((string) $p) < 8) return $this->error('Terlalu pendek.');
    $n = DB::table('users')->where('email', $email)->update(['password_hash' => Hash::make($p)]);
    $n ? $this->info('Password diperbarui.') : $this->error('Email tidak ditemukan.');
});

// Membuat database baru yang kosong beserta akun Super Admin pertama
\Illuminate\Support\Facades\Artisan::command('app:pasang {email}', function (string $email) {
    $db = \Illuminate\Support\Facades\DB::connection();
    if (\Illuminate\Support\Facades\Schema::hasTable('users')) return $this->error('Database sudah berisi tabel, tidak diubah.');
    $sandi = (string) $this->secret('Password Super Admin (min. 8 karakter)');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($sandi) < 8) return $this->error('Email atau password tidak valid.');
    $db->getPdo()->exec(file_get_contents(database_path('schema.sql')));
    $db->table('users')->insert(['name' => 'Super Administrator', 'email' => $email, 'password_hash' => \Illuminate\Support\Facades\Hash::make($sandi), 'role' => 'Super Admin']);
    foreach (['Laptop' => 'LP', 'PC Desktop' => 'PC', 'Printer' => 'PR', 'Router' => 'RT', 'Switch' => 'SW', 'Access Point' => 'AP'] as $nama => $kode) {
        $kolom = array_column($db->select('PRAGMA table_info(categories)'), 'name');
        $db->table('categories')->insert(array_intersect_key(['name' => $nama, 'code' => $kode, 'prefix' => $kode], array_flip($kolom)));
    }
    $this->info('Selesai. Jalankan: php artisan serve');
});
