<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Asset Inventory System - Login</title>
<style>
:root{--bg1:#0b0b0e;--bg2:#1b1c22;--glass:rgba(255,255,255,.07);--glass2:rgba(255,255,255,.1);--text:#f4f5f8;--mute:#a3a7b4;--line:rgba(255,255,255,.28);--accent:#f2542d;--shadow:0 30px 80px rgba(0,0,0,.55)}
:root[data-theme="light"]{--bg1:#dfe1e8;--bg2:#f4f5f8;--glass:rgba(255,255,255,.55);--glass2:rgba(255,255,255,.8);--text:#14151a;--mute:#5b6070;--line:rgba(20,21,26,.3);--shadow:0 30px 80px rgba(40,44,60,.25)}
@media(prefers-color-scheme:light){:root:not([data-theme="dark"]){--bg1:#dfe1e8;--bg2:#f4f5f8;--glass:rgba(255,255,255,.55);--glass2:rgba(255,255,255,.8);--text:#14151a;--mute:#5b6070;--line:rgba(20,21,26,.3);--shadow:0 30px 80px rgba(40,44,60,.25)}}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%}
body{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:20px;padding-top:max(20px,env(safe-area-inset-top,0px));padding-bottom:max(20px,env(safe-area-inset-bottom,0px));color:var(--text);font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;
background:
 linear-gradient(115deg,transparent 30%,rgba(255,255,255,.06) 30.2%,transparent 30.6%),
 linear-gradient(62deg,transparent 58%,rgba(255,255,255,.05) 58.2%,transparent 58.6%),
 linear-gradient(140deg,transparent 70%,rgba(242,84,45,.18) 70.2%,transparent 71%),
 radial-gradient(circle at 20% 20%,var(--bg2),var(--bg1) 70%);background-color:var(--bg1)}

/* ===== HEADER ===== */
.top{width:min(900px,100%);display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;z-index:5}
.brand{display:flex;align-items:center;gap:10px;color:var(--text)}
.brand-mark{width:40px;height:40px;flex:none;border-radius:10px;display:flex;align-items:center;justify-content:center;overflow:hidden}
.brand-mark img{width:100%;height:100%;object-fit:contain;display:block}
.brand-mark svg{width:32px;height:32px;display:block}
.brand-text{display:flex;flex-direction:column;line-height:1.2}
.brand-text b{font-size:15px;font-weight:800;letter-spacing:.01em}
.brand-text span{font-size:11px;color:var(--mute);letter-spacing:.03em}
.tools button{border:1px solid var(--line);background:var(--glass);color:var(--text);border-radius:99px;padding:7px 14px;font-size:12px;cursor:pointer;backdrop-filter:blur(10px)}

/* ===== KARTU ===== */
.box{position:relative;width:min(900px,100%);height:520px;border-radius:26px;overflow:hidden;background:var(--glass);border:1px solid var(--line);box-shadow:var(--shadow);backdrop-filter:blur(22px);-webkit-backdrop-filter:blur(22px)}
.pane{position:absolute;top:0;bottom:0;width:50%;display:flex;flex-direction:column;justify-content:center;padding:0 54px;transition:opacity .45s ease,transform .6s cubic-bezier(.7,0,.2,1)}
.pane.l{left:0}.pane.r{right:0}
.pane h2{font-size:24px;font-weight:700;margin-bottom:22px;text-align:center}
.fld{position:relative;margin-bottom:14px}
.fld svg{position:absolute;left:2px;top:50%;transform:translateY(-50%);width:15px;height:15px;stroke:var(--mute);fill:none;stroke-width:1.8}
.fld input{width:100%;background:none;border:0;border-bottom:1px solid var(--line);color:var(--text);padding:11px 30px 11px 26px;font-size:13px;outline:0;transition:border-color .2s}
.fld input::placeholder{color:var(--mute)}
.fld input:focus{border-bottom-color:var(--accent)}
.eye{position:absolute;right:0;top:50%;transform:translateY(-50%);background:none;border:0;color:var(--mute);cursor:pointer;font-size:14px;padding:4px}
.btn{width:100%;border:1px solid var(--line);background:var(--glass2);color:var(--text);border-radius:99px;padding:13px;font-size:13px;font-weight:600;cursor:pointer;margin-top:8px;transition:background .2s,transform .1s}
.btn:hover{background:var(--accent);border-color:var(--accent);color:#fff}.btn:active{transform:scale(.98)}
.note{text-align:center;font-size:11px;color:var(--mute);margin-top:16px;line-height:1.9}
.note a{color:var(--text);font-weight:600;text-decoration:underline;cursor:pointer}
.pane.r{opacity:0;pointer-events:none}
.box.signup .pane.r{opacity:1;pointer-events:auto;transition-delay:.25s}
.box.signup .pane.l{opacity:0;pointer-events:none}

/* ===== PANEL SLIDER ===== */
.ov{position:absolute;top:0;bottom:0;left:50%;width:50%;transition:transform .7s cubic-bezier(.7,0,.2,1);background:rgba(0,0,0,.2);border-left:1px solid var(--line);backdrop-filter:blur(30px);-webkit-backdrop-filter:blur(30px);overflow:hidden}
.box.signup .ov{transform:translateX(-100%)}
.ovc{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;z-index:1;transition:opacity .4s ease}
.ovpic{position:absolute;top:0;left:0;right:0;bottom:180px;overflow:hidden;z-index:0;perspective:900px;touch-action:pan-y;cursor:grab}
.ovpic:active{cursor:grabbing}
.dots{position:absolute;right:10px;bottom:10px;display:flex;gap:6px;z-index:2}
.dot{width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,.45);border:1px solid rgba(0,0,0,.2);cursor:pointer;padding:0;transition:background .2s}
.dot.on{background:#fff}
.tilt{width:100%;height:100%;transform-style:preserve-3d;will-change:transform;transition:transform .18s ease-out}
@keyframes floaty{0%,100%{translate:0 0}50%{translate:0 -7px}}
.slider-track{display:flex;width:100%;height:100%;transition:transform .6s cubic-bezier(.25,1,.5,1)}
.slider-track img{width:100%;height:100%;flex-shrink:0;object-fit:cover;display:block;background:#fff;user-select:none;-webkit-user-drag:none}
.ovc-content{position:relative;height:180px;width:100%;padding:20px 24px;display:flex;flex-direction:column;justify-content:center;background:linear-gradient(135deg,#f2542d 0%,#d9431f 55%,#b93219 100%);z-index:2}
.ovc h3{font-size:20px;font-weight:800;margin-bottom:6px;text-transform:uppercase}
.ovc p{color:rgba(255,255,255,.92);font-size:12px;line-height:1.45;margin-bottom:12px}
.ghost{align-self:flex-start;border:1px solid rgba(255,255,255,.45);background:rgba(255,255,255,.14);color:#fff;border-radius:99px;padding:8px 18px;font-size:12px;font-weight:600;cursor:pointer;transition:.2s}
.ghost:hover{background:#fff;border-color:#fff;color:#b93219}
.ovc.b{opacity:0;pointer-events:none}
.box.signup .ovc.a{opacity:0;pointer-events:none}
.box.signup .ovc.b{opacity:1;pointer-events:auto;transition-delay:.3s}
:focus-visible{outline:2px solid var(--accent);outline-offset:3px}

/* Flash alerts popup style */
.flash-box{position:fixed;top:16px;left:50%;transform:translateX(-50%);z-index:99;max-width:460px;width:90%}
.alert-pill{padding:10px 18px;border-radius:99px;font-size:12.5px;margin-bottom:8px;backdrop-filter:blur(16px);display:flex;align-items:center;justify-content:space-between;box-shadow:0 8px 24px rgba(0,0,0,0.3)}
.alert-danger{background:rgba(239,68,68,0.85);color:#fff;border:1px solid rgba(254,202,202,0.4)}
.alert-success{background:rgba(16,185,129,0.85);color:#fff;border:1px solid rgba(167,243,208,0.4)}
.alert-warning{background:rgba(245,158,11,0.85);color:#fff;border:1px solid rgba(253,230,138,0.4)}

/* ===== MOBILE: banner ala laptop ===== */
@media(max-width:720px){
 .top{margin-bottom:10px}
 .box{height:auto;min-height:0;display:flex;flex-direction:column}
 .pane{position:static;width:100%;padding:28px 26px}
 .pane.r{display:none;opacity:1;pointer-events:auto}
 .box.signup .pane.r{display:block}
 .box.signup .pane.l{display:none}
 .ov{order:-1;display:block;position:relative;left:auto;top:auto;width:100%;height:auto;transform:none!important;border-left:0;background:none;overflow:visible}
 .ovc{position:static;display:none;justify-content:flex-start}
 .ovc.a{display:block}
 .box.signup .ovc.a{display:none}
 .box.signup .ovc.b{display:block}
 .ovpic{position:relative;top:auto;left:auto;right:auto;bottom:auto;height:200px}
 .ovc-content{height:auto;min-height:0;padding:18px 26px 22px}
 .ovc h3{font-size:19px}
 .ovc p{margin-bottom:0}
}
@media(prefers-reduced-motion:reduce){*{transition-duration:.01s!important;animation:none!important}}
</style>
</head>
<body>
@if($errors->any())<div class="flash-box"><div class="alert-pill alert-danger">{{ $errors->first() }}</div></div>@endif

<div class="top">
  <div class="brand">
    <div class="brand-mark">
      
      <svg viewBox="0 0 32 32" aria-hidden="true">
        <path d="M0 3a3 3 0 0 1 3-3h19l10 10v19a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3z" fill="var(--accent)"/>
        <circle cx="22" cy="10" r="2.2" fill="#fff"/>
        <rect x="7" y="16" width="18" height="3" rx="1.5" fill="#fff"/>
        <rect x="7" y="22" width="11" height="3" rx="1.5" fill="#fff" opacity=".75"/>
      </svg>
      
    </div>
    <div class="brand-text"><b>Asset Inventory System</b><span>Info Tech Support Jabodetabek</span></div>
  </div>
  <div class="tools"><button id="theme" type="button">☀️ Terang</button></div>
</div>

<div class="box" id="box">
  <!-- FORM MASUK (LOGIN) -->
  <form class="pane l" id="fl" method="POST" action="{{ url('/login') }}">
    <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
    <input type="hidden" name="action" value="login">
    <h2>Login</h2>
    <div class="fld"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg><input type="text" name="email" id="loginEmail" placeholder="Email atau Username" required autocomplete="username"></div>
    <div class="fld"><svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg><input type="password" name="password" id="loginPassword" placeholder="Password" required autocomplete="current-password"><button type="button" class="eye" aria-label="Tampilkan password">👁</button></div>
    <button type="submit" class="btn" id="bl">Masuk</button>
    <p class="note">Lupa password?
        @php($wa = \Illuminate\Support\Facades\DB::table('system_settings')->where('key', 'wa_admin')->value('value'))
        @if($wa)<a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo Admin, saya lupa password Asset Inventory.') }}" target="_blank" rel="noopener" style="color:inherit;font-weight:700;text-decoration:underline">Hubungi admin via WhatsApp</a>@else Hubungi admin.@endif</p>
  </form>

  <form class="pane r" id="fr"><h2>Buat Akun</h2><div class="fld"><input type="password" disabled><button type="button" class="eye">👁</button></div></form>

  <!-- PANEL SLIDER GAMBAR + KOTAK ORANYE -->
  <div class="ov" aria-hidden="false">
    <div class="ovc a">
      <div class="ovpic">
        <div class="tilt"><div class="slider-track">
          @foreach(glob(public_path('static/uploads/gambar-login*.{jpg,png}'), GLOB_BRACE) as $p) @php($f = basename($p))
          <img src="/static/uploads/{{ $f }}" alt="Gambar login ">
          @endforeach
        </div></div>
      </div>
      <div class="ovc-content">
        <h3>Selamat Datang!</h3>
        <p>Masukkan data dirimu dan mulai gunakan portal Asset Inventory System.</p>
        
      </div>
    </div>
    <div class="ovc b">
      <div class="ovpic">
        <div class="tilt"><div class="slider-track">
          @foreach(glob(public_path('static/uploads/gambar-daftar*.{jpg,png}'), GLOB_BRACE) as $p) @php($f = basename($p))
          <img src="/static/uploads/{{ $f }}" alt="Gambar daftar ">
          @endforeach
        </div></div>
      </div>
      <div class="ovc-content">
        <h3>Halo, Rekan!</h3>
        <p>Sudah jadi anggota? Silakan masuk dengan akunmu.</p>
        <button type="button" class="ghost" data-go="login"> ← Login</button>
      </div>
    </div>
  </div>
</div>

<script>
const root=document.documentElement,box=document.getElementById('box'),tb=document.getElementById('theme');
const light=()=>root.dataset.theme?root.dataset.theme==='light':matchMedia('(prefers-color-scheme:light)').matches;
const label=()=>tb.textContent=light()?'🌙 Gelap':'☀️ Terang';label();
tb.onclick=()=>{root.dataset.theme=light()?'dark':'light';label()};
document.querySelectorAll('[data-go]').forEach(el=>el.onclick=e=>{e.preventDefault();box.classList.toggle('signup',el.dataset.go==='signup')});

/* ===== Toggle lihat password ===== */
document.querySelectorAll('.pane').forEach(form=>{
  const pass=form.querySelector('input[type=password]'),eye=form.querySelector('.eye');
  eye.addEventListener('mousedown',e=>e.preventDefault());
  eye.addEventListener('click',()=>{
    pass.type=pass.type==='password'?'text':'password';
    pass.focus();
  });
});

/* ===== Slider gambar: otomatis + geser manual ===== */
document.querySelectorAll('.ovpic').forEach(pic=>{
  const track=pic.querySelector('.slider-track');
  const slides=track?track.querySelectorAll('img'):[];
  if(!slides.length)return;
  let i=0,timer=null;
  let dots=null;
  if(slides.length>1){
    dots=document.createElement('div');dots.className='dots';
    slides.forEach((_,n)=>{
      const d=document.createElement('button');d.type='button';d.className='dot';
      d.setAttribute('aria-label','Gambar '+(n+1));
      d.onclick=e=>{e.stopPropagation();go(n);restartAuto();};
      dots.appendChild(d);
    });
    pic.appendChild(dots);
  }
  const paint=()=>{if(dots)dots.querySelectorAll('.dot').forEach((d,n)=>d.classList.toggle('on',n===i));};
  const go=(n,animate=true)=>{
    i=(n+slides.length)%slides.length;
    track.style.transition=animate?'':'none';
    track.style.transform=`translateX(-${i*100}%)`;
    if(!animate)requestAnimationFrame(()=>track.style.transition='');
    paint();
  };
  const stopAuto=()=>{if(timer){clearInterval(timer);timer=null;}};
  const restartAuto=()=>{stopAuto();if(slides.length>1)timer=setInterval(()=>go(i+1),4000);};
  /* swipe / drag manual */
  let dragging=false,startX=0,dx=0;
  pic.addEventListener('pointerdown',e=>{
    if(e.target.closest('.dot'))return;
    dragging=true;startX=e.clientX;dx=0;stopAuto();
    pic.setPointerCapture(e.pointerId);
    track.style.transition='none';
  });
  pic.addEventListener('pointermove',e=>{
    if(!dragging)return;
    dx=e.clientX-startX;
    track.style.transform=`translateX(calc(-${i*100}% + ${dx}px))`;
  });
  const endDrag=()=>{
    if(!dragging)return;
    dragging=false;track.style.transition='';
    if(Math.abs(dx)>pic.clientWidth*0.18)go(i+(dx<0?1:-1));
    else go(i);
    restartAuto();
  };
  pic.addEventListener('pointerup',endDrag);
  pic.addEventListener('pointercancel',endDrag);
  paint();restartAuto();
});

/* ===== 3D tilt pada panel gambar ===== */
if(!matchMedia('(prefers-reduced-motion:reduce)').matches){
  document.querySelectorAll('.ovpic').forEach(pic=>{
    const t=pic.querySelector('.tilt');
    if(!t)return;
    t.style.animation='floaty 6s ease-in-out infinite';
    let raf=null,tx=0,ty=0;
    const apply=()=>{raf=null;t.style.transform=`rotateX(${tx.toFixed(2)}deg) rotateY(${ty.toFixed(2)}deg) scale(1.05)`};
    const setTarget=(x,y)=>{tx=(0.5-y)*-12;ty=(x-0.5)*15;if(!raf)raf=requestAnimationFrame(apply)};
    const reset=()=>{tx=0;ty=0;t.style.transform=''};
    window.addEventListener('pointermove',e=>{
      const r=pic.getBoundingClientRect();
      const cx=Math.min(1,Math.max(0,(e.clientX-r.left)/r.width));
      const cy=Math.min(1,Math.max(0,(e.clientY-r.top)/r.height));
      setTarget(cx,cy);
    },{passive:true});
    document.addEventListener('pointerleave',reset);
  });
}
</script>
@php($tema = \Illuminate\Support\Facades\DB::table('system_settings')->where('key', 'web_theme')->value('value'))
@if(in_array($tema, ['emerald', 'navy']))<script>document.body.classList.add('mc-{{ $tema }}');</script>@endif
@include('mode_sync')
<script>
(function () {
    var r = document.documentElement, t = document.getElementById('theme'), m = null;
    try { m = localStorage.getItem('ai-theme'); } catch (e) {}
    if (m === 'dark' || m === 'light') { r.dataset.theme = m; t.textContent = m === 'light' ? '🌙 Gelap' : '☀️ Terang'; }
    t.addEventListener('click', function () { try { localStorage.setItem('ai-theme', r.dataset.theme); } catch (e) {} });
})();
</script>
<script src="/static/js/tunnel3d.js?v=19"></script>
<style>
.box{background:#141a2a!important;backdrop-filter:none!important;-webkit-backdrop-filter:none!important}
:root[data-theme="light"] .box{background:#fff!important}
@media(prefers-color-scheme:light){:root:not([data-theme="dark"]) .box{background:#fff!important}}
.brand-mark img{width:100%;height:100%;object-fit:contain}
</style>
<script>
(function () {
    var src = '/static/uploads/logo-aset.png';
    var mark = document.querySelector('.brand-mark');
    if (mark) { mark.innerHTML = '<img alt="" src="' + src + '">'; mark.style.background = 'none'; }
})();
</script>

</body>
</html>
