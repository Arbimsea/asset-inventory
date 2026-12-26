/* Pemindai: bungkus html5-qrcode supaya kamera menyala di HP maupun laptop.
   Aturan browser: kamera hanya boleh jalan di HTTPS/localhost, dan kamera
   "belakang" (environment) tidak selalu ada di laptop -> dicoba bertingkat.

   Label pabrikan (mis. UniFi, Cisco) sering dicetak abu-abu pudar di atas
   plastik putih. ZXing gagal pada citra itu walau kodenya jelas terlihat oleh
   mata, jadi setiap frame/foto yang gagal dibaca diulang lewat perkuat():
   grayscale + peregangan persentil + diperbesar. */
var Pemindai = (function () {
    var NAMA_FMT = ['QR_CODE', 'DATA_MATRIX', 'CODE_128', 'CODE_39', 'CODE_93',
                    'EAN_13', 'EAN_8', 'UPC_A', 'UPC_E', 'ITF'];
    var instances = {};
    var pemindaiBerkas = null;
    var loopBantu = {};

    function pustakaAda() {
        return typeof Html5Qrcode !== 'undefined';
    }

    function formats() {
        if (typeof Html5QrcodeSupportedFormats === 'undefined') return null;
        var out = [];
        NAMA_FMT.forEach(function (n) {
            var v = Html5QrcodeSupportedFormats[n];
            if (v !== undefined && v !== null) out.push(v);
        });
        return out.length ? out : null;
    }

    function kameraTersedia() {
        return !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia);
    }

    function buat(regionId) {
        var fmts = formats();
        return new Html5Qrcode(regionId, fmts ? { formatsToSupport: fmts, verbose: false } : {});
    }

    /* Kotak bidik mengikuti ukuran viewport: nilai tetap 240px pernah membuat
       kamera HP kecil tampak mati karena area pindai keluar layar. */
    function kotakBidik(w, h) {
        var sisi = Math.max(140, Math.min(Math.floor(Math.min(w, h) * 0.82), 420));
        return { width: sisi, height: Math.round(sisi * 0.92) };
    }

    // ---------- praproses citra ----------

    function wadahRahasia() {
        var el = document.getElementById('pemindaiBerkasRahasia');
        if (!el) {
            el = document.createElement('div');
            el.id = 'pemindaiBerkasRahasia';
            el.style.cssText = 'position:absolute;left:-9999px;top:0;width:300px;height:300px;';
            document.body.appendChild(el);
        }
        return el.id;
    }

    /* Instans untuk decode jalur berkas dibuat baru setiap percobaan: satu
       instans menyimpan kanvas internal berukuran tetap dari gambar pertama,
       sehingga potongan berikutnya yang berukuran lain tidak pernah terbaca. */
    function instansBerkas() {
        if (pemindaiBerkas) {
            try { pemindaiBerkas.clear(); } catch (e) {}
        }
        pemindaiBerkas = buat(wadahRahasia());
        return pemindaiBerkas;
    }

    /* Perkuat kontras: grayscale lalu tarik rentang 2%..98% ke 0..255.
       Cara ini menyelamatkan cetakan abu-abu pudar sekaligus aman untuk QR
       kontras tinggi (hasil cetak stiker kita sendiri tetap terbaca). */
    function perkuat(sumber, kotak, lebarKeluar) {
        var sk = lebarKeluar / kotak.w;
        var c = document.createElement('canvas');
        c.width = Math.round(lebarKeluar);
        c.height = Math.max(1, Math.round(kotak.h * sk));
        var ctx = c.getContext('2d', { willReadFrequently: true });
        ctx.imageSmoothingEnabled = true;
        if ('imageSmoothingQuality' in ctx) ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(sumber, kotak.x, kotak.y, kotak.w, kotak.h, 0, 0, c.width, c.height);
        var img = ctx.getImageData(0, 0, c.width, c.height), p = img.data;
        var hist = new Uint32Array(256), jumlah = 0, i;
        for (i = 0; i < p.length; i += 4) {
            var g = (p[i] * 299 + p[i + 1] * 587 + p[i + 2] * 114) / 1000 | 0;
            p[i] = p[i + 1] = p[i + 2] = g;
            hist[g]++; jumlah++;
        }
        var batas = Math.max(1, jumlah * 0.02), kum = 0, bawah = 0, atas = 255;
        for (i = 0; i < 256; i++) { kum += hist[i]; if (kum >= batas) { bawah = i; break; } }
        kum = 0;
        for (i = 255; i >= 0; i--) { kum += hist[i]; if (kum >= batas) { atas = i; break; } }
        if (atas < bawah + 12) atas = Math.min(255, bawah + 12);
        var rentang = atas - bawah;
        for (i = 0; i < p.length; i += 4) {
            var v = p[i];
            p[i] = p[i + 1] = p[i + 2] = v <= bawah ? 0 : (v >= atas ? 255 : ((v - bawah) * 255 / rentang) | 0);
        }
        ctx.putImageData(img, 0, 0);
        return c;
    }

    function berkasDariCanvas(c) {
        return new Promise(function (res, rej) {
            c.toBlob(function (b) {
                if (!b) { rej(new Error('toBlob gagal')); return; }
                res(new File([b], 'praproses.png', { type: 'image/png' }));
            }, 'image/png');
        });
    }

    /* Frame video bisa terbaca kosong (semua piksel sama) saat browser belum
       mengirim frame baru; mencoba decode frame begitu cuma membuang tenaga HP. */
    function layak(ctx, c) {
        var d = ctx.getImageData(0, 0, c.width, c.height).data;
        var pertama = d[0], beda = 0;
        for (var i = 0; i < d.length; i += 160) { if (d[i] !== pertama) { beda++; if (beda > 4) return true; } }
        return false;
    }

    /* Satu kali percobaan decode lewat jalur berkas (pustaka yang sama, ZXing). */
    var sedangSibuk = false;
    function decode(sumber, kotak, lebar) {
        if (sedangSibuk) return Promise.reject(new Error('sibuk'));
        sedangSibuk = true;
        var canvas;
        try { canvas = perkuat(sumber, kotak, lebar); }
        catch (e) { sedangSibuk = false; return Promise.reject(e); }
        if (!layak(canvas.getContext('2d', { willReadFrequently: true }), canvas)) {
            sedangSibuk = false;
            return Promise.reject(new Error('frame kosong'));
        }
        return berkasDariCanvas(canvas).then(function (file) {
            return instansBerkas().scanFile(file, false);
        }).then(function (teks) { sedangSibuk = false; return teks; },
          function (err) { sedangSibuk = false; throw err; });
    }

    function ukuran(sumber) {
        if (sumber instanceof HTMLVideoElement) return { w: sumber.videoWidth, h: sumber.videoHeight };
        return { w: sumber.naturalWidth || sumber.width, h: sumber.naturalHeight || sumber.height };
    }

    function kotakPiksel(t, u) {
        return {
            x: Math.round(t.fx * u.w), y: Math.round(t.fy * u.h),
            w: Math.max(1, Math.round(t.fw * u.w)), h: Math.max(1, Math.round(t.fh * u.h))
        };
    }

    function decodePecahan(sumber, t, u) {
        return decode(sumber, kotakPiksel(t, u), t.lebar);
    }

    function cobaTingkat(sumber, daftar) {
        var u = ukuran(sumber);
        if (!u.w || !u.h) return Promise.reject(new Error('belum ada gambar'));
        var i = 0;
        function jalan() {
            if (i >= daftar.length) return Promise.reject(new Error('tidak terbaca'));
            var t = daftar[i];
            i++;
            return decodePecahan(sumber, t, u).catch(jalan);
        }
        return jalan();
    }

    /* Daftar potongan untuk kamera: memusat bertahap, semuanya PERSEGI dengan
       lebar keluar 760px. Pustaka html5-qrcode membuat kanvas internal sekali
       saja dari gambar pertama lalu memakainya ulang, jadi kalau ukuran keluar
       berubah-ubah, gambar berikutnya dipaksa masuk kanvas berukuran lama dan
       tidak pernah terbaca. */
    var KELUAR = 760;
    function tingkat(w, h) {
        var sisi = Math.min(w, h);
        function tengah(bagian) {
            var s = sisi * bagian;
            return { fx: (w - s) / 2 / w, fy: (h - s) / 2 / h, fw: s / w, fh: s / h, lebar: KELUAR };
        }
        return [tengah(1), tengah(0.62), tengah(0.38)];
    }

    /* Untuk unggahan foto: kode bisa berada di pojok, jadi tambahkan kisi 3x3
       sebagai usaha terakhir. */
    function tingkatFoto(w, h) {
        var daftar = tingkat(w, h), sisi = Math.min(w, h) * 0.55;
        for (var r = 0; r < 3; r++) {
            for (var c = 0; c < 3; c++) {
                daftar.push({
                    fx: (1 - sisi / w) * c / 2, fy: (1 - sisi / h) * r / 2,
                    fw: sisi / w, fh: sisi / h, lebar: KELUAR
                });
            }
        }
        return daftar;
    }

    // ---------- kontrol kamera lanjutan ----------

    function trek(regionId) {
        var c = instances[regionId];
        if (!c || !c.getRunningTrack) return null;
        try { return c.getRunningTrack(); } catch (e) { return null; }
    }

    function alatKamera(regionId, onInfo) {
        var track = trek(regionId);
        if (!track || !track.getCapabilities) return;
        var kap = track.getCapabilities() || {};
        var induk = document.getElementById(regionId);
        if (!induk || induk.querySelector('.pemindai-alat')) return;
        var bar = document.createElement('div');
        bar.className = 'pemindai-alat';
        var isi = '';
        if (kap.zoom && (kap.zoom.max || 0) > (kap.zoom.min || 0) + 0.2) {
            var zMin = kap.zoom.min || 1, zMax = Math.min(kap.zoom.max, zMin + 6);
            isi += '<button type="button" data-ak="zoom1">Zoom 1x</button>' +
                   '<button type="button" data-ak="zoom2">Zoom ' + zMax.toFixed(0) + 'x</button>';
            bar.innerHTML = isi;
            bar.addEventListener('click', function (ev) {
                var ak = ev.target.getAttribute('data-ak');
                if (!ak) return;
                var z = ak === 'zoom1' ? zMin : zMax;
                track.applyConstraints({ advanced: [{ zoom: z }] }).catch(function () {
                    onInfo('Kamera ini tidak mendukung zoom digital. Dekatkan kamera ke kode, lalu tahan.', true);
                });
            });
        }
        if (kap.torch) {
            var tombol = document.createElement('button');
            tombol.type = 'button';
            tombol.textContent = 'Lampu';
            var nyala = false;
            tombol.addEventListener('click', function () {
                nyala = !nyala;
                track.applyConstraints({ advanced: [{ torch: nyala }] }).catch(function () {});
            });
            if (!bar.parentNode) induk.appendChild(bar);
            bar.appendChild(tombol);
        }
        if (bar.childNodes.length) induk.appendChild(bar);
    }

    // ---------- pemindaian bantu otomatis ----------

    function hentikanBantu(regionId) {
        var l = loopBantu[regionId];
        if (l) { clearTimeout(l.jeda); l.batal = true; delete loopBantu[regionId]; }
    }

    /* Jalur kedua untuk kode pudar/kecil: jika 1,6 detik pemindaian biasa belum
       menghasilkan, frame video diproses ulang lalu didekode sendiri. */
    function mulaiBantu(regionId, onCode) {
        hentikanBantu(regionId);
        var state = { batal: false, jeda: null, giliran: 0 };
        loopBantu[regionId] = state;
        var mulaiPada = Date.now();
        function langkah() {
            if (state.batal) return;
            var video = document.querySelector('#' + regionId + ' video');
            var siap = video && video.videoWidth && !video.paused;
            if (siap && Date.now() - mulaiPada > 1600) {
                var u = ukuran(video);
                var daftar = tingkat(u.w, u.h);
                var t = daftar[state.giliran % daftar.length];
                state.giliran++;
                decodePecahan(video, t, u).then(function (teks) {
                    if (state.batal) return;
                    hentikanBantu(regionId);
                    onCode(teks);
                }, function () { state.jeda = setTimeout(langkah, 260); });
                return;
            }
            state.jeda = setTimeout(langkah, 300);
        }
        state.jeda = setTimeout(langkah, 400);
    }

    // ---------- siklus hidup ----------

    function percobaan(fmts) {
        var cfg = fmts ? { fps: 10, qrbox: kotakBidik, formatsToSupport: fmts } : { fps: 10, qrbox: kotakBidik };
        /* Pustaka ini menolak objek dengan lebih dari satu kunci dan hanya
           menerima nilai 'environment' / 'user' (bentuk {exact:...} ditolak),
           jadi urutan coba: kamera belakang -> kamera depan. */
        return [
            { facingMode: 'environment' },
            { facingMode: 'user' }
        ].map(function (sumber) { return { sumber: sumber, cfg: cfg }; });
    }

    function pesanKesalahan(err) {
        var teks = ((err && err.name) || '') + ' ' + ((err && err.message) || err || '');
        if (/NotAllowedError|PermissionDenied|Permission denied/.test(teks)) {
            return 'Izin kamera ditolak browser. Klik ikon gembok di address bar, izinkan Camera, lalu coba lagi.';
        }
        if (/NotFoundError/.test(teks)) {
            return 'Tidak ada kamera terdeteksi. Pakai tombol unggah foto QR atau scanner USB.';
        }
        if (/NotReadableError|Could not start video source|in use/i.test(teks)) {
            return 'Kamera sedang dipakai aplikasi lain (Meet/Zoom/aplikasi Kamera). Tutup dulu, lalu coba lagi.';
        }
        return 'Kamera tidak bisa dinyalakan di sini. Pakai tombol unggah foto QR, scanner USB, atau ketik manual.';
    }

    function hentikan(regionId) {
        hentikanBantu(regionId);
        var c = instances[regionId];
        if (!c) return Promise.resolve();
        delete instances[regionId];
        return new Promise(function (done) {
            var selesai = function () {
                try { c.clear(); } catch (e) {}
                done();
            };
            try {
                var hasil = c.stop();
                if (hasil && hasil.then) hasil.then(selesai, selesai); else selesai();
            } catch (e) { selesai(); }
        });
    }

    function bersihkan(regionId) {
        hentikanBantu(regionId);
        var c = instances[regionId];
        if (c) {
            delete instances[regionId];
            try { c.clear(); } catch (e) {}
        }
        var el = document.getElementById(regionId);
        if (el) el.innerHTML = '';
    }

    function mulai(regionId, opsi) {
        var onInfo = opsi.onInfo || function () {};
        if (!pustakaAda()) {
            onInfo('Pustaka pemindai gagal dimuat. Muat ulang halaman (Ctrl+F5 di laptop, tarik ke bawah di HP).', true);
            return Promise.resolve(false);
        }
        if (!kameraTersedia()) {
            onInfo('Browser memblokir kamera karena halaman ini dibuka lewat http:// dari alamat lain. ' +
                   'Buka lewat HTTPS (atau localhost di laptop sendiri), lalu tekan tombol kamera lagi.', true);
            return Promise.resolve(false);
        }

        var daftar = percobaan(formats());
        var errorTerakhir = null;
        var berhasil = false;
        var onCode = opsi.onCode;

        function codeWrapper(teks) {
            hentikanBantu(regionId);
            onCode(teks);
        }

        function coba(i) {
            if (i >= daftar.length) return Promise.resolve();
            return hentikan(regionId).then(function () {
                var c = buat(regionId);
                instances[regionId] = c;
                return c.start(daftar[i].sumber, daftar[i].cfg, codeWrapper, function () {})
                    .then(function () {
                        berhasil = true;
                        alatKamera(regionId, onInfo);
                        mulaiBantu(regionId, codeWrapper);
                    })
                    .catch(function (err) {
                        errorTerakhir = err;
                        if (/NotAllowedError|PermissionDenied/.test(err && err.name || '')) return;
                        return hentikan(regionId).then(function () {
                            if (!berhasil) return coba(i + 1);
                        });
                    });
            });
        }

        return coba(0).then(function () {
            if (!berhasil) {
                bersihkan(regionId);
                onInfo(pesanKesalahan(errorTerakhir), true);
            }
            return berhasil;
        });
    }

    function unduhBerkas(regionId, file, opsi) {
        var onInfo = opsi.onInfo || function () {};
        if (!pustakaAda()) {
            onInfo('Pustaka pemindai gagal dimuat. Muat ulang halaman lalu coba lagi.', true);
            return Promise.reject(new Error('pustaka hilang'));
        }
        onInfo('Membaca gambar...');
        var url = URL.createObjectURL(file);
        var beres = function (teks) {
            URL.revokeObjectURL(url); bersihkan(regionId);
            opsi.onCode(teks);
            return teks;
        };
        var gagal = function (pesan) {
            URL.revokeObjectURL(url); bersihkan(regionId);
            onInfo(pesan, true);
            throw new Error('tidak terbaca');
        };
        return new Promise(function (res, rej) {
            var img = new Image();
            img.onload = function () { res(img); };
            img.onerror = function () { rej(new Error('gambar rusak')); };
            img.src = url;
        }).then(function (img) {
            var c = buat(regionId);
            instances[regionId] = c;
            var u = ukuran(img);
            // citra asli dulu; kalau gagal, ulangi dengan kontras diperkuat + potongan
            return c.scanFile(file, false).catch(function () {
                return cobaTingkat(img, tingkatFoto(u.w, u.h));
            });
        }, function () {
            return gagal('Gambar tidak bisa dibuka. Coba format JPG atau PNG.');
        }).then(beres, function (err) {
            if (err && err.message === 'tidak terbaca') throw err;
            return gagal('Tidak ada QR/barcode terbaca di gambar. Tips: dekatkan kamera ke kode, ' +
                         'hindari pantulan lampu, atau crop kodenya lalu unggah hasil crop.');
        });
    }

    return {
        mulai: mulai,
        hentikan: hentikan,
        bersihkan: bersihkan,
        unduhBerkas: unduhBerkas,
        pustakaAda: pustakaAda
    };
})();
