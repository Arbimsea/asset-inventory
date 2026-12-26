/* Penjaga kontras: di mode gelap kotak terang digelapkan, dan tulisan yang
   menyatu dengan latarnya diganti warnanya. Berlaku di semua halaman dan tema. */
(function () {
    var timer, obs;
    function parse(c) { var m = c && c.match(/rgba?\(([^)]+)\)/); if (!m) return null; var p = m[1].split(/[, \/]+/).map(Number); return [p[0], p[1], p[2], p[3] === undefined ? 1 : p[3]]; }
    function lum(c) { var v = [0, 1, 2].map(function (i) { var x = c[i] / 255; return x <= 0.03928 ? x / 12.92 : Math.pow((x + 0.055) / 1.055, 2.4); }); return 0.2126 * v[0] + 0.7152 * v[1] + 0.0722 * v[2]; }
    function ratio(a, b) { var x = lum(a), y = lum(b); return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05); }
    function own(s) {   /* warna latar milik elemen, termasuk warna pertama gradasi */
        if (s.backgroundImage.indexOf('gradient') > -1) { var g = parse(s.backgroundImage); if (g && g[3] > 0.5) return g; }
        return parse(s.backgroundColor);
    }
    function behind(el, dark) {
        var layers = [], out = dark ? [11, 18, 32] : [255, 255, 255];
        for (; el && el !== document.documentElement; el = el.parentElement) {
            var c = own(getComputedStyle(el));
            if (c && c[3] > 0) { layers.push(c); if (c[3] >= 0.98) break; }
        }
        layers.reverse().forEach(function (c) { out = out.map(function (v, i) { return v * (1 - c[3]) + c[i] * c[3]; }); });
        return out;
    }
    var diubah = new Map();
    function set(el, prop, val) {
        if (!diubah.has(el)) diubah.set(el, {});
        var asal = diubah.get(el);
        if (!(prop in asal)) asal[prop] = [el.style.getPropertyValue(prop), el.style.getPropertyPriority(prop)];
        el.style.setProperty(prop, val, 'important');
    }
    function reset() {
        diubah.forEach(function (asal, el) {
            for (var p in asal) { if (asal[p][0]) el.style.setProperty(p, asal[p][0], asal[p][1]); else el.style.removeProperty(p); }
        });
        diubah.clear();
    }
    function run() {
        if (obs) obs.disconnect();
        document.documentElement.classList.add('tanpa-transisi');
        reset();
        var dark = document.documentElement.getAttribute('data-latar') === 'gelap';
        var all = [].filter.call(document.body.querySelectorAll('*'), function (el) {
            /* stiker QR/barcode harus tetap putih agar bisa dipindai dan dicetak */
            return !el.closest('svg,canvas,script,style,#splash,#tunnel3d,[class*=sticker],[class*=stiker],[class*=label-card],[class*=label-sheet],[class*=qr]') && !el.querySelector(':scope > canvas, :scope > svg');
        });
        if (dark) all.forEach(function (el) {
            var c = own(getComputedStyle(el));
            if (!c || c[3] < 0.5 || lum(c) < 0.6 || el.offsetWidth < 30 || el.querySelector('canvas')) return;
            set(el, 'background', '#18243a'); set(el, 'border-color', '#2c3b55');
        });
        all.forEach(function (el) {
            var field = /^(INPUT|SELECT|TEXTAREA)$/.test(el.tagName);
            var text = field || (el.tagName === 'I' && /\bfa-/.test(el.className)) || [].some.call(el.childNodes, function (n) { return n.nodeType === 3 && n.textContent.trim(); });
            if (!text) return;
            var s = getComputedStyle(el), fg = parse(s.webkitTextFillColor) || parse(s.color), bg = behind(el, dark);
            if (!fg || ratio(fg, bg) >= 3.5) return;
            var light = lum(bg) > 0.35, col = light ? '#0f172a' : '#f1f5f9';
            set(el, 'color', col); set(el, '-webkit-text-fill-color', col); set(el, 'text-shadow', 'none'); set(el, 'opacity', '1');
        });
        void document.body.offsetHeight;
        document.documentElement.classList.remove('tanpa-transisi');
        watch();
    }
    function later() { clearTimeout(timer); timer = setTimeout(run, 350); }
    function watch() {
        obs = obs || new MutationObserver(function (daftar) {
            if (daftar.some(function (m) { return m.type === 'attributes' || [].some.call(m.addedNodes, function (n) { return n.nodeType === 1; }); })) later();
        });
        obs.observe(document.body, { subtree: true, childList: true, attributes: true, attributeFilter: ['class', 'open', 'hidden'] });
        obs.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme', 'data-latar'] });
    }
    addEventListener('load', later);
    addEventListener('click', later);
    addEventListener('beforeprint', function () { if (obs) obs.disconnect(); clearTimeout(timer); reset(); });
    addEventListener('afterprint', later);
    later();
})();
