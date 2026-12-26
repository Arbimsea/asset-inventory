<?php $code = '404'; $label = 'Halaman tidak ditemukan'; $message = 'Halaman atau data yang Anda cari tidak tersedia.'; $is_logged_in = auth()->check(); $fallback_url = $is_logged_in ? url('/') : route('login'); $action = $is_logged_in ? 'Kembali ke Dashboard' : 'Kembali ke Login'; ?>
@include('errors.inventory-error')
