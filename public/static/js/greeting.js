/* Suara "Selamat datang" sesuai peran, satu kali tepat setelah login.
   Memakai Web Speech API bawaan peramban, jadi tidak ada file audio yang
   perlu disiapkan. Bisa dimatikan per perangkat di Profil Saya -> Preferensi. */
(function () {
    var role = document.body.getAttribute('data-greet');
    if (!role) return;

    var mati = false;
    try { mati = localStorage.getItem('ai-voice') === 'off'; } catch (e) { }

    var LABEL = {
        'Super Admin': 'Super Admin',
        'Admin': 'Administrator',
        'Teknisi': 'Teknisi',
        'Auditor': 'Auditor'
    };
    var SIAPA = LABEL[role] || role;

    /* Nama lengkap seperti "Administrator Aset" hanya mengulang peran, jadi
       yang dipakai nama depan — dan itu pun kalau tidak kembar dengan peran. */
    var full = (document.body.getAttribute('data-greet-name') || '').trim();
    var depan = full.split(' ')[0] || '';
    var NAMA = '';
    if (full.indexOf('@') < 0 && depan && SIAPA.toLowerCase().indexOf(depan.toLowerCase()) < 0) NAMA = depan;

    var tampil = NAMA || SIAPA;

    /* Sapaan pendek terasa lebih manusiawi daripada kalimat laporan. Kalau
       mesin tidak punya suara Indonesia, teks Indonesia dilafalkan dengan aksen
       Inggris dan justru terdengar kaku — jadi ikut berbahasa Inggris. */
    var ID = 'Selamat datang, ' + tampil + '.';
    var EN = 'Welcome back, ' + tampil + '.';

    if (mati) return;

    var kotak = dibuat();

    if (!('speechSynthesis' in window)) return;
    var synth = window.speechSynthesis;

    /* Ambil suara terbaik: bahasa Indonesia dulu, lalu suara online/neural yang
       jauh lebih luwes daripada suara offline bawaan sistem. */
    function pilih() {
        var daftar = synth.getVoices() || [];
        var id = [], bagus = [], lain = [];
        for (var i = 0; i < daftar.length; i++) {
            var v = daftar[i], tag = (v.name + ' ' + v.lang).toLowerCase();
            if (/^id|indones|ms-id/.test((v.lang || '').toLowerCase())) id.push(v);
            else if (/natural|neural|online|premium|enhanced|google/.test(tag)) bagus.push(v);
            else lain.push(v);
        }
        if (id.length) return { voice: id[0], lang: 'id-ID' };
        var inggris = bagus[0] || lain[0] || null;
        if (inggris) return { voice: inggris, lang: inggris.lang || 'en-GB' };
        return { voice: null, lang: 'id-ID' };
    }

    function ucap() {
        var s = pilih();
        var teks = (s.lang || '').toLowerCase().indexOf('id') === 0 ? ID : EN;
        var u = new SpeechSynthesisUtterance(teks);
        u.lang = s.lang;
        u.voice = s.voice;
        u.rate = 0.95;
        u.pitch = 1;
        u.volume = 1;
        synth.cancel();
        synth.speak(u);
        if (teks !== ID) ganti(teks);
    }

    /* Daftar suara sering belum terisi saat halaman baru dibuka. */
    var jalan = false;
    function mulai() {
        if (jalan) return;
        jalan = true;
        ucap();
    }
    if (synth.getVoices().length) mulai();
    else {
        synth.onvoiceschanged = mulai;
        setTimeout(mulai, 800);
    }

    function ganti(t) {
        var p = kotak && kotak.querySelector('p');
        if (p) p.textContent = t;
    }

    function dibuat() {
        var box = document.createElement('div');
        box.id = 'voice-hello';
        var p = document.createElement('p');
        p.textContent = ID;
        var b = document.createElement('button');
        b.type = 'button';
        b.textContent = 'Matikan suara';
        b.addEventListener('click', function () {
            try { localStorage.setItem('ai-voice', 'off'); } catch (e) { }
            if ('speechSynthesis' in window) window.speechSynthesis.cancel();
            box.remove();
        });
        box.appendChild(p);
        box.appendChild(b);
        document.body.appendChild(box);
        setTimeout(function () { box.classList.add('vh-out'); }, 5200);
        setTimeout(function () { box.remove(); }, 6000);
        return box;
    }
})();
