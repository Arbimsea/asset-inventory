<?php $code = '429'; $label = 'Terlalu banyak permintaan'; $message = 'Tunggu sebentar sebelum mencoba kembali.'; $is_logged_in = auth()->check(); $fallback_url = $is_logged_in ? url('/') : route('login'); $action = $is_logged_in ? 'Kembali ke Dashboard' : 'Kembali ke Login'; ?>
@include('errors.inventory-error')
