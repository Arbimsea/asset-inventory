/* Tema Profesional: setiap kartu dirender sebagai balok 3D asli (WebGL) yang bergerak
   seirama dengan kartunya. Teks tetap HTML di atas balok supaya form, tabel, dan
   halaman cetak tidak rusak. Kalau WebGL/Three.js tidak tersedia, halaman tetap normal. */
(function () {
    /* Hanya panel tingkat atas yang jadi balok; anak di dalamnya (tile, toolbar,
       guide-strip di dalam kartu) ikut bergerak bersama induknya. */
    var SEL = '.rp, .tile, .card, .set-panel, .profile-id, .guide-strip, .setup-guide, .kpi-card';
    var DEPTH = 30, RADIUS = 14, PAD = 5, SETBACK = 26, DROP = 12;
    var BASE_X = 0.022, BASE_Y = -0.024;
    var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var fine = matchMedia('(hover:hover) and (pointer:fine)').matches;
    /* HP: tidak ada pointer, jadi goyang datang dari animasi halus + sentuhan.
       Balok diperkecil supaya tidak menimpa teks yang rapat di layar sempit. */
    var K = fine ? 1 : 0.5;
    var LIFT = fine ? 42 : 24;

    function proOn() { return document.body.classList.contains('mc-pro'); }
    function allowed() {
        return proOn() && !reduce && !matchMedia('print').matches;
    }
    function hasWebGL() {
        try {
            var c = document.createElement('canvas');
            return !!(window.WebGLRenderingContext && (c.getContext('webgl') || c.getContext('experimental-webgl')));
        } catch (e) { return false; }
    }
    if (!allowed() || !hasWebGL()) return;

    var stage = document.createElement('canvas');
    stage.id = 'gl-stage';
    document.body.appendChild(stage);

    var three = document.createElement('script');
    three.src = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';
    three.onload = start;
    three.onerror = function () { stage.remove(); };
    document.head.appendChild(three);

    function start() {
        if (!window.THREE) { stage.remove(); return; }
        document.documentElement.classList.add('gl-on');

        var renderer = new THREE.WebGLRenderer({ canvas: stage, alpha: true, antialias: true });
        renderer.setClearAlpha(0);
        var scene = new THREE.Scene();
        var camera = new THREE.PerspectiveCamera(32, 1, 0.1, 8000);
        var camZ = 900;
        scene.add(new THREE.AmbientLight(0xffffff, 0.72));
        var key = new THREE.DirectionalLight(0xffffff, 0.62);
        key.position.set(-0.45, 0.85, 1);
        scene.add(key);
        var rim = new THREE.DirectionalLight(0x9fc4ee, 0.28);
        rim.position.set(0.8, -0.5, 0.6);
        scene.add(rim);

        var geoCache = {};
        function flushCache() {
            for (var k in geoCache) { if (geoCache[k].dispose) geoCache[k].dispose(); delete geoCache[k]; }
        }
        function geo(w, h) {
            var key = w + 'x' + h;
            if (geoCache[key]) return geoCache[key];
            var pad = PAD * K, dep = DEPTH * K, bev = 2 * K;
            var x = -(w + pad * 2) / 2, y = -(h + pad * 2) / 2, r = Math.min(RADIUS, w / 2, h / 2);
            var W = w + pad * 2, H = h + pad * 2;
            var s = new THREE.Shape();
            s.moveTo(x + r, y);
            s.lineTo(x + W - r, y);
            s.quadraticCurveTo(x + W, y, x + W, y + r);
            s.lineTo(x + W, y + H - r);
            s.quadraticCurveTo(x + W, y + H, x + W - r, y + H);
            s.lineTo(x + r, y + H);
            s.quadraticCurveTo(x, y + H, x, y + H - r);
            s.lineTo(x, y + r);
            s.quadraticCurveTo(x, y, x + r, y);
            var g = new THREE.ExtrudeGeometry(s, {
                depth: dep, bevelEnabled: true, bevelThickness: bev, bevelSize: bev, bevelSegments: 1, curveSegments: 4
            });
            g.translate(0, 0, -dep / 2);
            geoCache[key] = g;
            return g;
        }

        var matLight = new THREE.MeshPhongMaterial({ color: 0x2A5D96, shininess: 26, specular: 0x224466 });
        var matDark = new THREE.MeshPhongMaterial({ color: 0x2E6096, shininess: 26, specular: 0x112233 });
        var items = [];
        var mx = 0, my = 0, tx = 0, ty = 0;
        var t0 = performance.now(), holdUntil = 0, pressed = null;

        function dark() { return document.documentElement.getAttribute('data-theme') === 'dark'; }

        function rebuild() {
            dirty = false;
            items.forEach(function (it) { scene.remove(it.mesh); });
            items = [];
            document.querySelectorAll(SEL).forEach(function (el) {
                if (el.closest('.document-sheet, .sticker-sheet, .sticker, .no-tilt, .modal-overlay')) return;
                var p = el.parentElement;
                if (p && p.closest(SEL)) return;                    // cukup induknya yang dibalok
                var mesh = new THREE.Mesh(geo(10, 10), dark() ? matDark : matLight);
                scene.add(mesh);
                items.push({ el: el, mesh: mesh, lift: 0, w: 0, h: 0 });
            });
        }

        function frame() {
            requestAnimationFrame(frame);
            if (!proOn()) { stage.style.display = 'none'; return; }
            if (stage.style.display === 'none') stage.style.display = '';

            var W = innerWidth, H = innerHeight;
            if (stage.width !== W || stage.height !== H) {
                renderer.setSize(W, H, false);
                renderer.setPixelRatio(Math.min(devicePixelRatio || 1, fine ? 2 : 1.5));
                camera.aspect = W / H;
                camZ = (H / 2) / Math.tan(camera.fov * Math.PI / 360);
                camera.updateProjectionMatrix();
                flushCache();
                rebuild();
            }
            camera.position.set(W / 2, H / 2, camZ);
            camera.lookAt(W / 2, H / 2, 0);
            if (dirty) rebuild();

            /* HP: jari tidak melayang di layar, jadi balok bergoyang sendiri.
               Saat layar disentuh, goyang otomatis berhenti dan sentuhan yang mengendalikan. */
            if (!fine && performance.now() > holdUntil) {
                var sec = (performance.now() - t0) / 1000;
                mx = Math.sin(sec * 0.5) * 0.62;
                my = Math.cos(sec * 0.37) * 0.42;
            }
            tx += (mx - tx) * 0.08;
            ty += (my - ty) * 0.08;
            var ax = fine ? 0.10 : 0.085, ay = fine ? 0.14 : 0.115;
            var ry = BASE_Y + tx * ay, rx = BASE_X - ty * ax;
            var locked = document.documentElement.classList.contains('tilt-off');

            items.forEach(function (it) {
                var el = it.el, box = el.getBoundingClientRect();
                var w = Math.round(el.offsetWidth), h = Math.round(el.offsetHeight);
                if (!box.width || !w || !h || box.bottom < -80 || box.top > H + 80 ||
                    box.right < -80 || box.left > W + 80 || locked) {
                    it.mesh.visible = false;
                    el.style.transform = '';
                    return;
                }
                if (it.w !== w || it.h !== h) { it.mesh.geometry = geo(w, h); it.w = w; it.h = h; }
                var up = fine ? el.matches(':hover') : el === pressed;
                it.lift += ((up ? LIFT : 0) - it.lift) * 0.16;
                var cx = box.left + box.width / 2, cy = box.top + box.height / 2;
                it.mesh.visible = true;
                /* dunia three.js: y ke atas, CSS: y ke bawah -> pakai H - cy.
                   Sumbu x dibalik karena arah rotateX CSS berlawanan tangan kanan. */
                it.mesh.position.set(cx, H - cy - DROP * K, it.lift - SETBACK * K);
                it.mesh.rotation.set(-rx, ry, 0);
                it.mesh.material = dark() ? matDark : matLight;
                /* Titik hilang CSS harus sama dengan titik kamera three.js, kalau tidak
                   kartu yang jauh dari tengah layar bergeser terhadap baloknya sendiri. */
                el.style.perspectiveOrigin = (W / 2 - box.left).toFixed(1) + 'px ' + (H / 2 - box.top).toFixed(1) + 'px';
                el.style.transform = 'perspective(' + camZ.toFixed(0) + 'px) rotateX(' + rx.toFixed(4) +
                    'rad) rotateY(' + ry.toFixed(4) + 'rad) translateZ(' + it.lift.toFixed(1) + 'px)';
            });
            renderer.render(scene, camera);
        }

        addEventListener('pointermove', function (e) {
            mx = (e.clientX / innerWidth) * 2 - 1;
            my = (e.clientY / innerHeight) * 2 - 1;
            // Goyang otomatis ditunda selama layar masih disentuh.
            if (!fine) holdUntil = performance.now() + 1200;
        }, { passive: true });
        addEventListener('pointerdown', function (e) {
            if (fine) return;
            pressed = e.target && e.target.closest ? e.target.closest(SEL) : null;
            holdUntil = performance.now() + 1200;
        }, { passive: true });
        addEventListener('pointerup', function () { pressed = null; }, { passive: true });
        addEventListener('pointercancel', function () { pressed = null; }, { passive: true });

        // Ganti tema / mode gelap tanpa reload: matikan layer kalau bukan pro lagi.
        new MutationObserver(function () {
            if (!proOn()) { items.forEach(function (it) { it.el.style.transform = ''; }); }
            else rebuild();
        }).observe(document.body, { attributes: true, attributeFilter: ['class'] });

        // Tab, filter, dan modal halaman menambah/membuang kartu saat halaman sudah hidup.
        var dirty = false;
        new MutationObserver(function () { dirty = true; }).observe(
            document.querySelector('.content-body') || document.body,
            { childList: true, subtree: true });

        rebuild();
        requestAnimationFrame(frame);
    }
})();
