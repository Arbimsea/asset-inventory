<?php $code = '403'; $label = 'Akses ditolak'; $message = 'Anda tidak memiliki izin untuk membuka halaman ini.'; $is_logged_in = auth()->check(); $fallback_url = $is_logged_in ? url('/') : route('login'); $action = $is_logged_in ? 'Kembali ke Dashboard' : 'Kembali ke Login'; ?>
@include('errors.inventory-error')
