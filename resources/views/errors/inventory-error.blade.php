<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($code) ?> – <?= e(ucwords($label)) ?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&display=swap">
<style>
:root{
    --bg:#2d0328; --ink:#f6dfe6; --nav:#f3c9c0;
    --pill1:#fff; --pill2:#d8c3e8; --btn-text:#1d0a1a;
    color-scheme:dark;
}
*{box-sizing:border-box}
html{scroll-padding-top:env(safe-area-inset-top,0px)}
html,body{height:100%;margin:0}
body{
    background:var(--bg); color:var(--ink);
    font-family:"Fredoka",ui-rounded,"Segoe UI",system-ui,sans-serif;
    display:flex; flex-direction:column; min-height:100dvh;
    padding-top:env(safe-area-inset-top,0px); padding-bottom:env(safe-area-inset-bottom,0px);
}
header{display:flex;justify-content:space-between;align-items:center;gap:24px;padding:26px 6vw;font-size:15px}
.brand{display:flex;flex-direction:column;line-height:1.05;color:var(--ink);text-decoration:none}
.brand-name{font-size:18px;font-weight:600;letter-spacing:.01em}
.brand-sub{font-size:10px;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--nav);opacity:.75;margin-top:4px}
.login{background:linear-gradient(var(--pill1),var(--pill2));color:var(--btn-text)!important;padding:6px 18px;border-radius:999px;font-weight:500;text-decoration:none;white-space:nowrap}
.login:hover{text-decoration:none;background:var(--pill1)}
main{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px;padding:8px 5vw 46px;text-align:center}
svg{width:min(760px,100%);height:auto;overflow:visible}
#chest{cursor:pointer}
#chest:focus-visible{outline:2px solid #f5d000;outline-offset:6px}
.err{letter-spacing:.28em;font-size:13px;font-weight:500;margin:2px 0 0}
.desc{max-width:540px;margin:0;font-size:14.5px;line-height:1.65;color:var(--nav);font-weight:400}
.actions{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:12px;margin-top:6px}
.btn{
    display:inline-flex;align-items:center;justify-content:center;
    font:600 17px "Fredoka",system-ui,sans-serif;color:var(--btn-text);
    background:linear-gradient(#fff,var(--pill2));border:0;border-radius:999px;
    padding:10px 32px;cursor:pointer;text-decoration:none;transition:background .2s,transform .2s;
}
.btn:hover{background:#b9b3bd;transform:translateY(1px)}
.btn:focus-visible{outline:2px solid #f5d000;outline-offset:4px}
.btn-ghost{background:transparent;color:var(--ink);border:1px solid rgba(246,223,230,.35);font-weight:500}
.btn-ghost:hover{background:rgba(246,223,230,.08);border-color:rgba(246,223,230,.6);transform:none}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
@media(max-width:640px){
    header{padding:18px 5vw}
    .brand-sub{display:none}
    .brand-name{font-size:16px}
    .btn{font-size:16px;padding:9px 26px}
    .desc{font-size:13.5px}
    .err{font-size:11.5px;letter-spacing:.22em}
}
@media(prefers-reduced-motion:reduce){.play *{animation:none!important}}

/* animasi peti */
.lid{transform-box:fill-box;transform-origin:50% 100%;transform:translate(-6px,-46px) rotate(-5deg)}
.skull{transform-box:fill-box;transform-origin:50% 100%}
.play .box{transform-box:fill-box;transform-origin:50% 100%;animation:shake .7s .3s both}
.play .lid{animation:open .9s both cubic-bezier(.3,1.5,.5,1)}
.play .fl{animation:inL .6s .4s both ease-out}
.play .fr{animation:inR .6s .4s both ease-out}
.play .m{transform-box:fill-box;transform-origin:50% 100%;animation:pop .5s both cubic-bezier(.3,1.6,.5,1)}
.play .skull{animation:rise 1.3s .8s both ease-out}
.play .late{animation:fade .5s 1s both}
.sway{animation:patrol 7s 1.6s infinite linear}
.jaw{transform-box:view-box;transform-origin:336px 247px;animation:chomp .45s 1.6s infinite ease-in-out alternate}
.face{transform-box:view-box;transform-origin:353px 235px;animation:face 7s 1.6s infinite step-end}
@keyframes patrol{0%,100%{transform:none}25%{transform:translateX(190px)}75%{transform:translateX(-190px)}}
@keyframes chomp{from{transform:none}to{transform:rotate(30deg)}}
@keyframes face{0%{transform:scaleX(1)}25%{transform:scaleX(-1)}75%{transform:scaleX(1)}}
@keyframes shake{0%,100%{transform:rotate(0)}20%{transform:rotate(-2deg)}40%{transform:rotate(2deg)}60%{transform:rotate(-1.5deg)}80%{transform:rotate(1deg)}}
@keyframes open{0%,45%{transform:none}100%{transform:translate(-6px,-46px) rotate(-5deg)}}
@keyframes inL{from{opacity:0;transform:translateX(90px)}to{opacity:1;transform:none}}
@keyframes inR{from{opacity:0;transform:translateX(-90px)}to{opacity:1;transform:none}}
@keyframes pop{from{transform:scale(0)}to{transform:scale(1)}}
@keyframes rise{0%{opacity:0;transform:translate(-25px,-50px) scale(.4) rotate(-40deg)}15%{opacity:1}40%{opacity:1;transform:translate(-12px,-150px) scale(1) rotate(25deg)}65%{transform:translate(0,6px) scale(1.1,.9) rotate(-12deg)}78%{transform:translate(0,-18px) rotate(8deg)}90%{transform:translate(0,2px) rotate(-3deg)}100%{opacity:1;transform:none}}
@keyframes fade{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
</style>
</head>
<body>
<?php $first_digit = \App\Support\InventoryView::get($code, 0); ?>
<?php $middle_digit = \App\Support\InventoryView::get($code, 1); ?>
<?php $last_digit = \App\Support\InventoryView::get($code, 2); ?>

<header>
    <a class="brand" href="<?= e($fallback_url) ?>">
        <span class="brand-name">Asset Inventory</span>
        <span class="brand-sub">Info Tech Support Jabodetabek</span>
    </a>
    <a class="login" href="<?= e($fallback_url) ?>"><?= e(($is_logged_in ? 'Dashboard' : 'Login')) ?></a>
</header>

<main>
    <h1 class="sr-only">Error <?= e($code) ?> – <?= e(ucwords($label)) ?></h1>
    <svg viewBox="0 0 640 290" role="img" aria-label="Error <?= e($code) ?>: <?= e(strtolower($label)) ?>, digambarkan dengan peti harta karun di antara angka">
        <defs>
            <path id="four" fill-rule="evenodd" d="M70 0 L0 85 V105 H62 V130 H92 V105 H110 V80 H92 V0 Z M62 38 V80 H32 Z"/>
            <path id="mound" d="M-32 0 Q0 -26 32 0Z"/>
        </defs>

        <?php if ((($code == '404'))): ?>
        <g class="fl"><g transform="translate(91,93) scale(1.3)"><use href="#four" x="5" y="4" fill="#12020f" opacity=".8"/><use href="#four" fill="#8a1f4c"/></g></g>
        <g class="fr"><g transform="translate(424,93) scale(1.3)"><use href="#four" x="5" y="4" fill="#12020f" opacity=".8"/><use href="#four" fill="#8a1f4c"/></g></g>
        <?php else: ?>
        <g class="fl">
            <text x="135" y="252" text-anchor="middle" font-family="Fredoka, ui-rounded, Segoe UI, sans-serif" font-size="205" font-weight="600" fill="#12020f" opacity=".8" transform="translate(5,4)"><?= e($first_digit) ?></text>
            <text x="135" y="252" text-anchor="middle" font-family="Fredoka, ui-rounded, Segoe UI, sans-serif" font-size="205" font-weight="600" fill="#8a1f4c"><?= e($first_digit) ?></text>
        </g>
        <g class="fr">
            <text x="505" y="252" text-anchor="middle" font-family="Fredoka, ui-rounded, Segoe UI, sans-serif" font-size="205" font-weight="600" fill="#12020f" opacity=".8" transform="translate(5,4)"><?= e($last_digit) ?></text>
            <text x="505" y="252" text-anchor="middle" font-family="Fredoka, ui-rounded, Segoe UI, sans-serif" font-size="205" font-weight="600" fill="#8a1f4c"><?= e($last_digit) ?></text>
        </g>
        <?php endif; ?>

        <g fill="#f0a030">
            <use class="m" href="#mound" x="70" y="262" style="animation-delay:.4s"/>
            <use class="m" href="#mound" x="128" y="262" style="animation-delay:.5s"/>
            <use class="m" href="#mound" x="215" y="262" style="animation-delay:.55s"/>
            <use class="m" href="#mound" x="330" y="262" style="animation-delay:.6s"/>
            <use class="m" href="#mound" x="420" y="262" style="animation-delay:.55s"/>
            <use class="m" href="#mound" x="520" y="262" style="animation-delay:.5s"/>
            <use class="m" href="#mound" x="578" y="262" style="animation-delay:.4s"/>
        </g>

        <?php if ((($middle_digit == '0'))): ?>
        <g id="chest" tabindex="0" role="button" aria-label="Putar ulang animasi">
            <g class="box">
                <rect x="245" y="150" width="150" height="100" fill="#8f1410"/>
                <rect x="245" y="186" width="70" height="3" fill="#6b0c0c"/><rect x="245" y="216" width="70" height="3" fill="#6b0c0c"/>
                <rect x="355" y="152" width="30" height="94" fill="#5a0a0a"/>
                <path d="M363 182 q7 9 14 0" fill="none" stroke="#f5b800" stroke-width="2" stroke-linecap="round"/>
                <rect x="245" y="150" width="10" height="100" fill="#f5d000"/><rect x="385" y="150" width="10" height="100" fill="#f5d000"/>
                <rect x="313" y="150" width="14" height="96" fill="#f5d000"/>
                <g fill="#fff"><circle cx="320" cy="166" r="3.5"/><circle cx="320" cy="186" r="3.5"/><circle cx="320" cy="206" r="3.5"/><circle cx="320" cy="226" r="3.5"/></g>
                <rect x="240" y="246" width="160" height="10" rx="2" fill="#f5d000"/>
                <rect x="360" y="246" width="40" height="10" fill="#e07a10"/>
                <g class="skull"><g class="sway">
                    <g class="face"><path d="M329 246 C324 226 336 210 352 210 C368 210 378 222 376 236 L378 240 L374 242 L374 246 Z" fill="#ead9a0"/><path d="M333 240 C333 228 340 219 350 215" fill="none" stroke="#c9b27a" stroke-width="3" stroke-linecap="round"/><path d="M354 246v5h4v-5 M361 246v5h4v-5 M368 246v5h4v-5" fill="#f6efd0"/><ellipse cx="357" cy="227" rx="6" ry="7" fill="#3a2214"/><ellipse cx="372" cy="236" rx="1.6" ry="2.6" fill="#3a2214"/>
                        <g class="jaw"><path d="M336 247 H374 L376 252 Q372 260 360 260 H344 Q334 258 336 247 Z" fill="#ead9a0"/><path d="M354 247v-3h4v3 M361 247v-3h4v3 M368 247v-3h4v3" fill="#f6efd0"/></g>
                    </g>
                </g></g>
            </g>
            <g class="lid">
                <path d="M240 150 V128 Q240 108 262 108 H378 Q400 108 400 128 V150 Z" fill="#b3200e"/>
                <path d="M240 150 V128 Q240 108 262 108 V116 Q254 116 254 128 V150 Z" fill="#f5d000"/>
                <path d="M400 150 V128 Q400 108 378 108 V116 Q386 116 386 128 V150 Z" fill="#f5d000"/>
                <rect x="313" y="108" width="14" height="42" fill="#f5d000"/>
                <rect x="240" y="142" width="160" height="8" fill="#7d1208"/>
                <rect x="307" y="124" width="26" height="32" rx="4" fill="#6b1030"/>
                <circle cx="320" cy="137" r="4" fill="#1a0010"/><rect x="318.5" y="138" width="3" height="9" fill="#1a0010"/>
            </g>
        </g>
        <?php else: ?>
        <g class="m">
            <text x="320" y="252" text-anchor="middle" font-family="Fredoka, ui-rounded, Segoe UI, sans-serif" font-size="205" font-weight="600" fill="#12020f" opacity=".8" transform="translate(5,4)"><?= e($middle_digit) ?></text>
            <text x="320" y="252" text-anchor="middle" font-family="Fredoka, ui-rounded, Segoe UI, sans-serif" font-size="205" font-weight="600" fill="#8a1f4c"><?= e($middle_digit) ?></text>
        </g>
        <?php endif; ?>
    </svg>

    <p class="err late">ERROR – <?= e($label) ?></p>
    <p class="desc late"><?= e($message) ?></p>

    <div class="actions late">
        <?php if ((($action == 'reload'))): ?>
        <button class="btn" type="button" onclick="location.reload()">Muat Ulang</button>
        <?php else: ?>
        <button class="btn" type="button" onclick="if(history.length>1){history.back()}else{location.href='<?= e($fallback_url) ?>'}">Kembali</button>
        <?php endif; ?>
        <a class="btn btn-ghost" href="<?= e($fallback_url) ?>"><?= e(($is_logged_in ? 'Ke Dashboard' : 'Ke Halaman Login')) ?></a>
    </div>
</main>

<script>
(function () {
    var root = document.documentElement;
    var chest = document.getElementById('chest');

    function play() {
        root.classList.remove('play');
        void root.offsetWidth;
        root.classList.add('play');
    }

    if (chest) {
        chest.addEventListener('click', play);
        chest.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                play();
            }
        });
    }
    play();
})();
</script>
</body>
</html>