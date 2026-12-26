<?php $code = '419'; $label = 'Sesi berakhir'; $message = 'Muat ulang halaman sebelum mengirim formulir kembali.'; $is_logged_in = auth()->check(); $fallback_url = $is_logged_in ? url('/') : route('login'); $action = 'reload'; ?>
@include('errors.inventory-error')
