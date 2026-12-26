/* Latar 3D "lorong gudang": kamera terus maju melewati deretan rak server, arus data, dan gelombang pindai.
   Canvas 2D murni, tanpa library, jadi tetap jalan tanpa internet. */
(function () {
    var cv = document.createElement('canvas'), g = cv.getContext('2d');
    if (!g) return;
    cv.id = 'tunnel3d';
    cv.setAttribute('aria-hidden', 'true');
    var st = document.createElement('style');
    st.textContent =
        'html{-webkit-text-size-adjust:100%;text-size-adjust:100%}' +
        'body:has(.app-layout) #tunnel3d{opacity:.6}' +
        'html[data-latar=terang] body .page-title-box,html[data-latar=terang] body .guide-strip,html[data-latar=terang] body .setup-guide,html[data-latar=terang] body .empty-state{background:#ffffff!important;border:1px solid #94a3b8!important;border-radius:8px;padding:12px 16px!important;opacity:1!important}' +
        'html[data-latar=terang] body .page-title-box,html[data-latar=terang] body .guide-strip,html[data-latar=terang] body .setup-guide,html[data-latar=terang] body .empty-state,html[data-latar=terang] body .page-title-box *,html[data-latar=terang] body .guide-strip *,html[data-latar=terang] body .setup-guide *,html[data-latar=terang] body .empty-state *{color:#0f172a!important;-webkit-text-fill-color:#0f172a!important;text-shadow:none!important;opacity:1!important}' +
        'html[data-latar=terang] body .content-body p,html[data-latar=terang] body .content-body small{color:#334155!important;text-shadow:none!important;opacity:1!important}' +
        'html[data-latar=terang] body .content-body .page-title-box p,html[data-latar=terang] body .content-body .page-title-box small,html[data-latar=terang] body .content-body .guide-strip p,html[data-latar=terang] body .content-body .guide-strip small,html[data-latar=terang] body .content-body .empty-state p,html[data-latar=terang] body .content-body .empty-state small{color:#0f172a!important}' +
        'html[data-latar=gelap] body .page-title-box,html[data-latar=gelap] body .guide-strip,html[data-latar=gelap] body .setup-guide,html[data-latar=gelap] body .empty-state{background:#0b1426!important;border:1px solid #475569!important;border-radius:8px;padding:12px 16px!important;opacity:1!important}' +
        'html[data-latar=gelap] body .page-title-box,html[data-latar=gelap] body .guide-strip,html[data-latar=gelap] body .setup-guide,html[data-latar=gelap] body .empty-state,html[data-latar=gelap] body .page-title-box *,html[data-latar=gelap] body .guide-strip *,html[data-latar=gelap] body .setup-guide *,html[data-latar=gelap] body .empty-state *{color:#f8fafc!important;-webkit-text-fill-color:#f8fafc!important;text-shadow:none!important;opacity:1!important}' +
        'html[data-latar=gelap] body .content-body p,html[data-latar=gelap] body .content-body small{color:#cbd5e1!important;text-shadow:none!important;opacity:1!important}' +
        'html[data-latar=gelap] body .content-body .page-title-box p,html[data-latar=gelap] body .content-body .page-title-box small,html[data-latar=gelap] body .content-body .guide-strip p,html[data-latar=gelap] body .content-body .guide-strip small,html[data-latar=gelap] body .content-body .empty-state p,html[data-latar=gelap] body .content-body .empty-state small{color:#f8fafc!important}' +
        '#tunnel3d{position:fixed;inset:0;width:100%;height:100%;z-index:-1;pointer-events:none}' +
        'html body,html body .app-layout,html body .main-content,html body .main-wrapper{background:transparent!important}' +
        '*,*::before,*::after{backdrop-filter:none!important;-webkit-backdrop-filter:none!important}' +
        '@media print{#tunnel3d{display:none}}';
    document.head.appendChild(st);
    document.body.prepend(cv);

    var W, H, F, FAR = 2400, NEAR = 40;
    var mx = 0, my = 0, ox = 0, oy = 0, boost = 26, dark = true, last = 0;
    var still = matchMedia('(prefers-reduced-motion: reduce)').matches;

    function theme() {
        var r = document.documentElement, t = r.getAttribute('data-theme'), b = document.body;
        if (b.classList.contains('mc-cyber')) dark = !b.classList.contains('cyber-light');
        else if (b.classList.contains('mc-pro') || b.classList.contains('mc-pixel')) dark = t === 'dark';
        else dark = t ? t === 'dark' : !matchMedia('(prefers-color-scheme: light)').matches;
        r.style.background = dark ? '#030712' : '#f4f8ff';
        r.setAttribute('data-latar', dark ? 'gelap' : 'terang');
    }
    function size() {
        var d = 1;
        W = innerWidth; H = innerHeight; F = Math.min(Math.max(W, H), W) * 0.55;
        cv.width = W * d; cv.height = H * d;
        g.setTransform(d, 0, 0, d, 0, 0);
    }
    function P(x, y, d) { var s = F / d; return [W / 2 + ox * (d / FAR) + (x - ox * 0.6) * s, H / 2 + oy * (d / FAR) + (y - oy * 0.6) * s]; }
    function line(a, b) { g.moveTo(a[0], a[1]); g.lineTo(b[0], b[1]); }

    var W1 = 560, FL = 300, CE = -340, SP = 300, clock = 0;
    var racks = [], nodes = [], i;
    for (i = 0; i < FAR / SP; i++) [-1, 1].forEach(function (side) {
        racks.push({ side: side, z: i * SP, id: racks.length, hot: (racks.length * 5) % 11 === 0 });
    });
    for (i = 0; i < 18; i++) nodes.push({ x: -420 + Math.random() * 840, y: CE + Math.random() * 150, z: i * FAR / 18 });

    function wrap(d) { return NEAR * 3 + ((d - NEAR * 3) % FAR + FAR) % FAR; }
    var travel = 0, CYCLE = 3800, sprites = {};
    function path(pts, close) {
        g.moveTo(pts[0][0], pts[0][1]);
        for (var k = 1; k < pts.length; k++) g.lineTo(pts[k][0], pts[k][1]);
        if (close) g.closePath();
    }
    function stroke(col, a) { g.strokeStyle = 'rgba(' + col + ',' + a + ')'; g.stroke(); }
    function fill(col, a) { g.fillStyle = 'rgba(' + col + ',' + a + ')'; g.fill(); }
    function dot(pt, r, col, a) { g.beginPath(); g.arc(pt[0], pt[1], r, 0, 6.283); fill(col, a); }

    function rack(r, c, hot, scan) {
        var d = r.z, x = r.side * 420, back = r.side * 560, e = d + 190, k, u;
        var a = 0.15 + 0.85 * Math.max(0, 1 - d / FAR);
        var near = Math.max(0, 1 - Math.abs(d - scan) / 180);
        var WARNA = ['0,200,255', '150,110,255', '255,80,190', '255,150,40', '40,220,120', '255,205,50', '255,85,85'];
        var col = WARNA[((r.id % 7) + 7) % 7];
        function campur(dasar, porsi) {   /* badan rak diberi semburat warnanya */
            var w = col.split(',');
            return dasar.map(function (v, i) { return Math.round(v * (1 - porsi) + w[i] * porsi); }).join(',');
        }
        var front = [P(x, -170, d), P(x, -170, e), P(x, FL, e), P(x, FL, d)];
        var fade = Math.min(1, a * 1.5);
        g.lineWidth = 2;
        /* badan rak padat: sisi depan lorong lalu sisi samping */
        g.beginPath(); path([P(x, -170, d), P(back, -170, d), P(back, FL, d), P(x, FL, d)], true);
        fill(dark ? campur([8,14,26], 0.22) : campur([235,238,245], 0.45), fade); stroke(col, fade);
        g.beginPath(); path(front, true);
        fill(dark ? campur([10,18,34], 0.36) : campur([255,255,255], 0.38), fade); stroke(col, fade);
        for (k = 0; k < 8; k++) {   /* unit server: laci, ventilasi, lampu */
            u = -158 + k * 56;
            g.lineWidth = 1.2;
            g.beginPath(); path([P(x, u, d + 12), P(x, u, e - 12), P(x, u + 42, e - 12), P(x, u + 42, d + 12)], true);
            fill(dark ? '4,10,22' : '52,70,104', fade); stroke(col, fade * 0.8);
            g.beginPath();
            for (var j = 0; j < 6; j++) path([P(x, u + 10, d + 80 + j * 16), P(x, u + 32, d + 80 + j * 16)]);
            stroke('130,160,200', fade * 0.7);
            var on = Math.sin(clock * 0.09 + r.id * 3 + k * 7) > -0.2;
            var rad = Math.max(1, F * 5 / d);
            dot(P(x, u + 21, d + 30), rad, k % 4 === 3 ? '255,170,50' : '60,255,150', on ? fade : fade * 0.25);
            dot(P(x, u + 21, d + 52), rad, '80,215,255', on ? fade * 0.3 : fade);
        }
        if (near > 0.05) { g.beginPath(); path(front, true); fill(col, near * 0.18); }
        g.lineWidth = 1.5 + near;
        if (near > 0.1 || r.hot) {   /* bingkai sudut penanda target */
            var t = P(x, -200, d), v = P(x, -200, e), q = 14;
            var xs = [Math.min(t[0], v[0]) - 6, Math.max(t[0], v[0]) + 6];
            var ys = [Math.min(t[1], v[1]) - 6, Math.max(P(x, FL, d)[1], P(x, FL, e)[1]) + 6];
            g.beginPath();
            [0, 1].forEach(function (m) { [0, 1].forEach(function (n) {
                var px = xs[m], py = ys[n];
                path([[px + (m ? -q : q), py], [px, py], [px, py + (n ? -q : q)]]);
            }); });
            stroke(col, Math.max(near, r.hot ? a : 0));
            if (d < 1400) {
                g.font = '11px monospace'; g.textAlign = r.side < 0 ? 'left' : 'right';
                g.fillStyle = 'rgba(' + col + ',' + a + ')';
                g.fillText((r.hot ? 'AKSES ' : 'PINDAI ') + 'SRV-' + (100 + r.id), xs[r.side < 0 ? 0 : 1], ys[0] - 6);
            }
        }
    }

    /* operator wireframe tampak samping, duduk di kursi kerja menghadap komputer di kanan */
    function operator() {
        /* siklus: lorong kosong dulu, muncul di ujung, mendekat, terlewati, ulangi */
        var d = still ? 700 : CYCLE - travel % CYCLE;
        if (d >= FAR || d < 110) return;
        var at = P(230, FL, d), k = F / d * 1.3;
        var key = dark ? 'gelap' : 'terang';
        if (!sprites[key]) {
            var main = g, c = document.createElement('canvas');
            c.width = 290 * 3; c.height = 300 * 3;
            g = c.getContext('2d'); g.scale(3, 3); g.translate(85, 285);
            g.lineJoin = g.lineCap = 'round';
            figure();
            g = main; sprites[key] = c;
        }
        g.save(); g.translate(at[0], at[1]); g.scale(k, k);
        g.globalAlpha = Math.min(1, (FAR - d) / 500, (d - 110) / 150);
        var cl = document.body.classList;
        g.filter = cl.contains('mc-emerald') ? 'grayscale(1) sepia(1) hue-rotate(112deg) saturate(1.3)'
            : cl.contains('mc-navy') ? 'grayscale(1) sepia(1) hue-rotate(176deg) saturate(1.6)' : 'none';
        g.drawImage(sprites[key], -85, -285, 290, 300);
        g.filter = 'none';
        g.restore();
    }

    function figure() {
        var wire = dark ? '214,216,255' : '105,100,185', rim = '140,130,255';

        function grad(x0, y0, x1, y1, cols) {
            var gr = g.createLinearGradient(x0, y0, x1, y1);
            cols.forEach(function (c, i) { gr.addColorStop(i / (cols.length - 1), c); });
            return gr;
        }
        function shape(pts, style, edge) {
            g.beginPath(); path(pts, true); g.fillStyle = style; g.fill();
            if (edge) { g.lineWidth = 0.7; g.strokeStyle = edge; g.stroke(); }
        }
        function bar(pts, w, col, shine) {
            g.beginPath(); path(pts); g.lineWidth = w; g.strokeStyle = col; g.stroke();
            if (shine) { g.lineWidth = w * 0.25; g.strokeStyle = shine; g.stroke(); }
        }
        function oval(x, y, rx, ry, style, rot) {
            g.beginPath(); g.ellipse(x, y, rx, ry, rot || 0, 0, 6.283); g.fillStyle = style; g.fill();
        }
        /* jaring anatomi: penampang [x1,y1,x2,y2] dihaluskan (Catmull-Rom) lalu dirajut rapat */
        function mesh(sec, sub, cols) {
            var rows = [], i, j;
            for (i = 0; i < sec.length - 1; i++) for (j = 0; j < sub; j++) {
                var t = j / sub, a = sec[i - 1] || sec[i], b = sec[i], c = sec[i + 1], e = sec[i + 2] || c;
                rows.push(b.map(function (v, n) {
                    return 0.5 * (2 * v + (c[n] - a[n]) * t + (2 * a[n] - 5 * v + 4 * c[n] - e[n]) * t * t + (3 * v - a[n] - 3 * c[n] + e[n]) * t * t * t);
                }));
            }
            rows.push(sec[sec.length - 1]);
            function pt(q, th) {
                var u = (1 - Math.cos(th)) / 2, dx = q[2] - q[0], dy = q[3] - q[1], L = Math.hypot(dx, dy) || 1;
                var b = Math.sin(th) * L * 0.17;
                return [q[0] + dx * u - dy / L * b, q[1] + dy * u + dx / L * b];
            }
            var edge = rows.map(function (q) { return [q[0], q[1]]; })
                .concat(rows.map(function (q) { return [q[2], q[3]]; }).reverse());
            shape(edge, dark ? 'rgba(22,22,52,.93)' : 'rgba(244,244,255,.95)');
            [-1, 1].forEach(function (side) {   /* -1 sisi belakang (samar), 1 sisi depan */
                var col = 'rgba(' + wire + ',' + (side > 0 ? 0.9 : 0.25) + ')', w = side > 0 ? 0.55 : 0.4;
                rows.forEach(function (q, r) {
                    var line = [];
                    for (var n = 0; n <= 12; n++) line.push(pt(q, side * n * Math.PI / 12));
                    bar(line, w, col);
                });
                for (var m = 1; m < cols; m++) bar(rows.map(function (q, r) {
                    return pt(q, side * (m + Math.sin(r * 0.9 + m * 2) * 0.16) * Math.PI / cols);
                }), w, col);
            });
            bar(edge.concat([edge[0]]), 1.3, 'rgba(' + rim + ',.8)');
        }

        oval(30, 1, 150, 9, 'rgba(0,0,0,.35)');

        /* kursi ergonomis: kaki bintang lima, roda, silinder hidrolik, sandaran jaring, busa */
        var metal = grad(-60, 0, 30, 0, ['#4a505c', '#d9dee8', '#3b404b']);
        [[-66, -7], [-48, -15], [-14, -3], [26, -15], [40, -7]].forEach(function (p) {
            bar([[-14, -22], p], 7, '#2b303a', '#8b93a3');
            oval(p[0], p[1] + 4, 6, 6, '#0d0f13'); oval(p[0], p[1] + 4, 2.2, 2.2, '#8b93a3');
        });
        bar([[-14, -22], [-14, -44]], 11, metal); bar([[-14, -44], [-14, -60]], 7, metal);
        shape([[-32, -68], [6, -68], [0, -57], [-26, -57]], '#1c1f26');
        bar([[-32, -64], [-57, -74], [-64, -112]], 8, '#2b303a', '#9aa2b2');
        var back = [[-66, -198], [-55, -202], [-48, -188], [-44, -148], [-52, -112], [-48, -84], [-60, -82], [-68, -112], [-62, -150]];
        shape(back, grad(-70, 0, -42, 0, ['#14161c', '#3a404d', '#1d2028']), '#8b93a3');
        g.save(); g.beginPath(); path(back, true); g.clip();
        for (var m = -210; m < -70; m += 6) { bar([[-72, m], [-40, m + 14]], 0.4, 'rgba(190,200,220,.4)'); bar([[-72, m + 14], [-40, m]], 0.4, 'rgba(190,200,220,.4)'); }
        g.restore();
        shape([[-66, -224], [-56, -226], [-52, -208], [-62, -205]], '#2a2e38', '#8b93a3');
        bar([[-60, -206], [-58, -198]], 3, metal);
        var seat = grad(0, -80, 0, -60, ['#565d6d', '#2a2e38', '#15171d']);
        g.beginPath(); g.moveTo(-52, -76); g.quadraticCurveTo(-10, -82, 40, -74);
        g.quadraticCurveTo(52, -68, 42, -63); g.lineTo(-48, -63); g.quadraticCurveTo(-58, -68, -52, -76);
        g.fillStyle = seat; g.fill(); g.lineWidth = 0.8; g.strokeStyle = '#8b93a3'; g.stroke();

        /* tubuh */
        mesh([[-34, -100, -36, -73], [4, -102, 2, -73], [46, -99, 46, -78]], 5, 8);
        mesh([[42, -98, 66, -90], [46, -62, 66, -58], [50, -12, 62, -10]], 5, 6);
        shape([[48, -14], [64, -14], [90, -7], [90, -1], [48, -1]], grad(0, -14, 0, 0, ['#4b5160', '#111318']), '#8b93a3');
        mesh([[-38, -76, 6, -82], [-42, -108, 4, -108], [-47, -142, 14, -142], [-42, -170, 18, -166], [-28, -188, 10, -186], [-17, -196, 6, -194]], 4, 11);
        mesh([[-20, -190, 7, -190], [-15, -202, 5, -201], [-16, -212, 9, -208]], 4, 7);
        /* kepala: ubun-ubun, dahi, hidung, bibir, dagu */
        mesh([[-10, -268, 0, -268], [-25, -263, 14, -263], [-33, -254, 22, -254], [-36, -244, 25, -244],
            [-35, -237, 23, -237], [-33, -231, 27, -231], [-30, -225, 33, -224], [-27, -221, 25, -220],
            [-23, -217, 27, -216], [-20, -213, 24, -212], [-17, -210, 25, -207], [-14, -207, 20, -203]], 3, 12);
        [[6, 10, 1], [3.6, 6.5, 0.8], [1.4, 2.8, 0.6]].forEach(function (e) {   /* telinga */
            g.beginPath(); g.ellipse(-9, -232, e[0], e[1], -0.2, 0, 6.283);
            g.lineWidth = e[2] * 1.4; g.strokeStyle = 'rgb(' + wire + ')'; g.stroke();
        });
        bar([[14, -240], [19, -241.5], [23, -240]], 0.9, 'rgb(' + wire + ')');
        oval(19, -237, 2.6, 1.6, '#4f8dff');
        bar([[20, -216], [26, -216]], 0.8, 'rgb(' + rim + ')');

        /* meja: daun kayu tebal dan rangka logam */
        shape([[30, -117], [196, -117], [196, -110], [30, -110]], grad(0, -117, 0, -110, ['#b98a5a', '#6e4a2c']), '#d8b084');
        bar([[182, -110], [182, -2]], 7, metal); bar([[166, -2], [196, -2]], 5, metal);
        /* CPU di bawah meja */
        shape([[118, -76], [158, -76], [158, -3], [118, -3]], grad(118, 0, 158, 0, ['#3a404c', '#161920']), '#8b93a3');
        for (var v = -48; v < -12; v += 5) bar([[126, v], [150, v]], 1.2, '#05070a');
        oval(127, -66, 2.5, 2.5, '#50d7ff'); bar([[136, -66], [150, -66]], 2, '#6b7385');

        /* monitor: dudukan aluminium, bodi tipis, layar menyala dengan jendela aplikasi */
        oval(160, -118, 22, 3.5, '#9aa2b2');
        bar([[164, -119], [168, -168]], 8, metal);
        oval(132, -178, 34, 62, 'rgba(80,190,255,.08)');
        shape([[134, -232], [172, -244], [176, -140], [138, -146]], grad(134, 0, 176, 0, ['#2b303a', '#0b0d11']), '#aab2c2');
        var sc = [[137, -227], [167, -237], [171, -146], [141, -151]];
        shape(sc, grad(137, -227, 171, -146, ['#123a63', '#0a1a33']));
        g.save(); g.beginPath(); path(sc, true); g.clip();
        g.transform(1, -0.3, 0.045, 1, 137, -227);
        g.fillStyle = 'rgba(255,255,255,.18)'; g.fillRect(0, 0, 32, 8);
        ['#ff5f57', '#febc2e', '#28c840'].forEach(function (c, i) { oval(3 + i * 4, 4, 1.3, 1.3, c); });
        for (var i = 0; i < 6; i++) {
            g.fillStyle = ['#7ee7ff', '#8dffb0', '#c7b8ff'][i % 3];
            g.fillRect(3 + (i % 2) * 3, 12 + i * 6, 8 + (i * 17) % 16, 2);
        }
        for (i = 0; i < 5; i++) { g.fillStyle = '#50d7ff'; var h = 6 + (i * 13) % 17; g.fillRect(4 + i * 5.5, 76 - h, 3.5, h); }
        g.restore();
        shape([[137, -227], [152, -232], [143, -151], [141, -151]], 'rgba(255,255,255,.08)');

        /* papan ketik bertombol dan tetikus */
        shape([[58, -123], [102, -123], [104, -117], [56, -117]], grad(0, -123, 0, -117, ['#d5dae4', '#59606e']), '#eef1f7');
        for (i = 0; i < 9; i++) { g.fillStyle = '#20242d'; g.fillRect(60 + i * 4.6, -123.5, 3.4, 2); g.fillRect(59 + i * 4.8, -120.5, 3.6, 2); }
        g.beginPath(); g.ellipse(114, -117, 7, 5, 0, Math.PI, 6.283); g.fillStyle = '#c3c9d6'; g.fill();

        /* sandaran tangan, lalu lengan dan jari yang mengetik */
        bar([[-34, -72], [-28, -112]], 5, metal);
        bar([[-40, -114], [14, -114]], 7, '#20242d', '#7b8395');
        var tap = 0;
        mesh([[-30, -176, -6, -180], [-30, -158, -2, -158], [-18, -132, 6, -138]], 4, 7);
        mesh([[-16, -130, 0, -146], [16, -124, 22, -140], [52, -123, 52, -133]], 4, 6);
        mesh([[52, -123, 52, -133], [62, -125, 63, -134]], 3, 4);
        [0, 1, 2].forEach(function (n) {
            bar([[61, -132 + n * 3], [71 + n, -130 + n * 2], [74 + n * 2, -123 + (n === 1 ? tap : -tap * 0.4)]], 2.2, 'rgb(' + wire + ')');
        });
    }

    function draw(speed) {
        g.clearRect(0, 0, W, H);
        travel += speed;
        scene(speed);
    }
    function scene(speed) {
        var c = dark ? '80,215,255' : '10,70,155', hot = dark ? '255,170,50' : '200,80,0';
        var kelas = document.body.classList;   /* warna garis lorong mengikuti tema */
        if (kelas.contains('mc-emerald')) c = hot = dark ? '95,205,165' : '15,107,79';
        if (kelas.contains('mc-navy')) c = hot = dark ? '110,165,240' : '20,56,107';
        ox += (mx - ox) * 0.05; oy += (my - oy) * 0.05;
        var scan = FAR - (clock * 9) % FAR;
        g.lineWidth = 1.2;

        /* kabel lantai dan paket data: garis tebal berpendar, putus-putus yang mengalir */
        function flow(pts, col, al, dir) {
            g.beginPath(); path(pts); g.lineWidth = 8; stroke(col, al * 0.18);
            g.lineWidth = 2.2; stroke(col, al * 0.75);
            g.setLineDash([14, 22]); g.lineDashOffset = -dir * clock * 3;
            g.lineWidth = 4; stroke(col, al); g.setLineDash([]);
        }
        [-300, -150, 0, 150, 300].forEach(function (x, n) {
            var dir = n % 2 ? -1 : 1, col = n === 1 || n === 4 ? hot : c;
            flow([P(x, FL, NEAR * 3), P(x, FL, FAR)], col, 0.9, dir);
            for (var k = 0; k < 4; k++) {
                var d = wrap(k * 600 + n * 137 + dir * clock * 11), al = 1 - d / FAR * 0.6;
                g.lineWidth = 6; g.beginPath(); path([P(x, FL, d), P(x, FL, d + 110)]); stroke(col, al);
                dot(P(x, FL, d), Math.max(3, F * 9 / d), col, al * 0.3);
                dot(P(x, FL, d), Math.max(2, F * 4 / d), col, al);
            }
        });

        /* koneksi dari atas tiap rak ke jalur utama di langit-langit */
        flow([P(0, CE, NEAR * 3), P(0, CE, FAR)], c, 0.8, 1);
        racks.forEach(function (r) {
            var d = r.z + 95;
            flow([P(r.side * 420, -170, d), P(r.side * 420, CE, d), P(0, CE, d)],
                r.hot ? hot : c, 0.2 + 0.7 * Math.max(0, 1 - d / FAR), 1);
        });

        /* jaringan antarsimpul di atas */
        var pts = nodes.map(function (n) { var d = wrap(n.z - clock * 1.5); return { p: P(n.x, n.y, d), d: d }; });
        pts.sort(function (m, n) { return m.d - n.d; });
        for (var j = 0; j < pts.length - 1; j++) {
            var m = pts[j], n = pts[j + 1], al = 0.35 + 0.65 * Math.max(0, 1 - m.d / FAR);
            g.lineWidth = 2; g.beginPath(); path([m.p, n.p]); stroke(c, al);
            var u = (clock * 0.014 + j * 0.37) % 1;
            var at = [m.p[0] + (n.p[0] - m.p[0]) * u, m.p[1] + (n.p[1] - m.p[1]) * u];
            dot(at, 9, c, al * 0.25); dot(at, 4, c, al);
            g.beginPath(); g.rect(m.p[0] - 6, m.p[1] - 6, 12, 12); fill(c, al * 0.3); stroke(c, al);
        }

        racks.map(function (r) { r.z = wrap(r.z - speed); return r; })
            .sort(function (m, n) { return n.z - m.z; })
            .forEach(function (r) { rack(r, c, hot, scan); });

        operator();

        /* gelombang pemindaian */
        g.lineWidth = 2;
        g.beginPath();
        path([P(-W1, CE, scan), P(W1, CE, scan), P(W1, FL, scan), P(-W1, FL, scan)], true);
        fill(c, 0.035); stroke(c, 0.7 * (1 - scan / FAR) + 0.15);
    }
    function loop(t) {
        requestAnimationFrame(loop);
        if (t - last < 32) return;
        var dt = Math.min((t - last) / 16.7 || 1, 3); last = t;
        boost *= Math.pow(0.95, dt);
        var v = 3.2 + boost;
        clock += dt;
        draw(v * dt);
    }
    function refresh() { theme(); if (still) draw(0); }
    size(); refresh();
    addEventListener('resize', function () { size(); refresh(); });
    new MutationObserver(refresh).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
    new MutationObserver(refresh).observe(document.body, { attributes: true, attributeFilter: ['class'] });
    if (still) return;
    addEventListener('pointermove', function (e) { mx = (e.clientX / W - 0.5) * 260; my = (e.clientY / H - 0.5) * 180; });
    addEventListener('pointerdown', function () { boost = Math.max(boost, 14); });
    addEventListener('wheel', function (e) { boost = Math.min(30, boost + Math.abs(e.deltaY) / 40); }, { passive: true });
    addEventListener('submit', function () { boost = 70; });
    requestAnimationFrame(loop);
})();
