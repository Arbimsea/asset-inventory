/* Interaksi 3D: kemiringan kartu mengikuti pointer, parallax latar, masuk halaman bertahap.
   Berlaku di tiga tema; sudut kemiringan dibedakan supaya tema Profesional tetap kalem. */
(function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var hoverFine = window.matchMedia('(hover:hover) and (pointer:fine)').matches;
    if (reduce) return;

    document.body.classList.add('page-enter');

    var TILT = '.kpi-card, .card, .rp, .profile-id, .guide-strip, .set-panel, .tile';
    var MAX = { pro: { x: 2.5, y: 3 }, cyber: { x: 5, y: 6 }, pixel: { x: 4, y: 5 } };

    function angleMax() {
        var b = document.body.classList;
        if (b.contains('mc-pro')) return MAX.pro;
        if (b.contains('mc-pixel')) return MAX.pixel;
        return MAX.cyber;
    }

    function bind(el) {
        if (el.__it3d) return;
        el.__it3d = true;
        el.classList.add('it3d');
        el.addEventListener('pointermove', function (e) {
            if (document.documentElement.classList.contains('tilt-off')) return;
            var m = angleMax();
            var r = el.getBoundingClientRect();
            var px = (e.clientX - r.left) / r.width - 0.5;
            var py = (e.clientY - r.top) / r.height - 0.5;
            el.style.setProperty('--ity', (px * m.y * 2).toFixed(2) + 'deg');
            el.style.setProperty('--itx', (-py * m.x * 2).toFixed(2) + 'deg');
        }, { passive: true });
        el.addEventListener('pointerleave', function () {
            el.style.setProperty('--ity', '0deg');
            el.style.setProperty('--itx', '0deg');
        }, { passive: true });
    }

    function eligible(el) { return !el.closest('.document-sheet, .sticker-sheet, .sticker, .no-tilt'); }
    function refresh() {
        var list = document.querySelectorAll(TILT);
        if (hoverFine) {
            Array.prototype.forEach.call(list, function (el) {
                if (eligible(el)) bind(el);
            });
            return;
        }
        /* HP: pointer tidak pernah melayang, jadi kartu digoyang lewat animasi CSS.
           Kelas hanya menandai; kapan goyangnya jalan diputus CSS
           (tema Profesional memakai WebGL sendiri, lihat html.gl-on). */
        Array.prototype.forEach.call(list, function (el) {
            if (eligible(el)) el.classList.add('it3d', 'it3d-touch');
        });
    }
    if (!hoverFine) {
        // iOS hanya mau memberi gaya :active kalau ada listener sentuhan di dokumen.
        document.addEventListener('touchstart', function () { }, { passive: true });
    }

    // Kemiringan dilepas selama modal terbuka: transform pada induk membuat
    // elemen fixed di dalamnya ikut bergeser.
    var html = document.documentElement;
    function syncTiltLock() {
        var open = document.querySelector('.modal-overlay:not(.hidden)');
        html.classList.toggle('tilt-off', !!open);
        if (open) {
            Array.prototype.forEach.call(document.querySelectorAll('.it3d'), function (el) {
                el.style.setProperty('--ity', '0deg');
                el.style.setProperty('--itx', '0deg');
            });
        }
    }

    refresh();
    syncTiltLock();
    var root = document.querySelector('.content-body') || document.body;
    new MutationObserver(refresh).observe(root, { childList: true, subtree: true });
    // Modal halaman berada di dalam .content-body, jadi subtree diperlukan:
    // tanpa itu kelas tilt-off tidak pernah terpasang saat modal terbuka.
    new MutationObserver(syncTiltLock).observe(document.body, {
        childList: true, subtree: true, attributes: true, attributeFilter: ['class']
    });

    // Parallax latar: geser grid halus mengikuti pointer
    var raf = null;
    document.body.classList.add('has-parallax');
    if (hoverFine) {
        window.addEventListener('pointermove', function (e) {
            if (raf) return;
            raf = requestAnimationFrame(function () {
                raf = null;
                var x = (e.clientX / window.innerWidth - 0.5) * 24;
                var y = (e.clientY / window.innerHeight - 0.5) * 24;
                document.body.style.setProperty('--pbx', x.toFixed(1) + 'px');
                document.body.style.setProperty('--pby', y.toFixed(1) + 'px');
            });
        }, { passive: true });
    }
})();
