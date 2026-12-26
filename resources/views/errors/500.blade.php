<?php $code = '500'; $label = 'Kesalahan server'; $message = 'Terjadi kendala pada aplikasi. Silakan coba lagi nanti.'; $is_logged_in = auth()->check(); $fallback_url = $is_logged_in ? url('/') : route('login'); $action = $is_logged_in ? 'Kembali ke Dashboard' : 'Kembali ke Login'; ?>
@include('errors.inventory-error')
