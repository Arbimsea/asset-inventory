{{-- Setiap kali Admin/Super Admin mengganti mode, nomor versinya berubah dan semua perangkat ikut.
     Di antara itu, pengguna bebas memilih mode untuk perangkatnya sendiri. --}}
@php($atur = \Illuminate\Support\Facades\DB::table('system_settings')->whereIn('key', ['mode_web', 'mode_ver'])->pluck('value', 'key'))
@if(in_array($atur['mode_web'] ?? '', ['terang', 'gelap']))
<script>
try {
    var versi = @json((string) ($atur['mode_ver'] ?? '1'));
    if (localStorage.getItem('ai-mode-ver') !== versi) {
        localStorage.setItem('ai-theme', '{{ $atur['mode_web'] === 'gelap' ? 'dark' : 'light' }}');
        localStorage.setItem('ai-mode-ver', versi);
    }
} catch (e) {}
</script>
@endif
