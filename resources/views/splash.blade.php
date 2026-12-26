@if(session()->pull('splash'))
<div id="splash" role="status" title="Klik untuk lewati">
    <div class="sp-grid"></div>
    <div class="sp-logo"><i></i><i></i><img src="{{ asset('static/uploads/logo-aset.png') }}" alt="Asset Inventory"></div>
    <h2>Asset Inventory System</h2>
    <p>Selamat datang, {{ auth()->user()->name }}</p>
    <div class="sp-bar"><b></b></div>
</div>
<style>
#splash{position:fixed;inset:0;z-index:2147483646;display:flex;flex-direction:column;align-items:center;justify-content:center;overflow:hidden;cursor:pointer;background:radial-gradient(circle at 50% 42%,#1d2b4f,#05070f 70%);animation:sp-out .6s ease 3s forwards}
#splash h2{margin:30px 0 6px;color:#fff!important;font-size:30px;letter-spacing:.06em;animation:sp-up .7s .7s both}
#splash p{margin:0;color:#cbd5e1!important;font-size:15px;animation:sp-up .7s .95s both}
.sp-grid{position:absolute;left:-50%;right:-50%;bottom:-10%;height:55%;background:linear-gradient(rgba(80,215,255,.25) 1px,transparent 1px) 0 0/100% 40px,linear-gradient(90deg,rgba(80,215,255,.25) 1px,transparent 1px) 0 0/60px 100%;transform:perspective(320px) rotateX(62deg);animation:sp-grid 1.2s linear infinite}
.sp-logo{position:relative;width:240px;height:200px;display:flex;align-items:center;justify-content:center}
.sp-logo img{width:190px;position:relative;filter:drop-shadow(0 20px 22px rgba(242,138,33,.35));animation:sp-pop 1s cubic-bezier(.2,1.5,.35,1) both}
.sp-logo i{position:absolute;width:220px;height:220px;border-radius:50%;border:2px solid #f28a21;animation:sp-ring 1.6s ease-out .5s infinite;opacity:0}
.sp-logo i+i{border-color:#50d7ff;animation-delay:1.3s}
.sp-bar{width:260px;height:5px;margin-top:26px;border-radius:9px;background:rgba(255,255,255,.14);overflow:hidden}
.sp-bar b{display:block;height:100%;background:linear-gradient(90deg,#50d7ff,#f28a21);animation:sp-load 2.8s ease-in-out both}
@keyframes sp-pop{from{opacity:0;transform:perspective(600px) rotateY(-80deg) scale(.3)}}
@keyframes sp-ring{0%{opacity:.8;transform:scale(.5)}100%{opacity:0;transform:scale(1.7)}}
@keyframes sp-up{from{opacity:0;transform:translateY(20px)}}
@keyframes sp-load{from{width:0}to{width:100%}}
@keyframes sp-grid{to{background-position:0 40px,0 0}}
@keyframes sp-out{to{opacity:0;transform:scale(1.08);visibility:hidden}}
@media(prefers-reduced-motion:reduce){#splash *{animation:none!important}#splash{animation-delay:1.2s}}
</style>
<script>
(function () {
    var s = document.getElementById('splash');
    s.onclick = function () { s.remove(); };
    setTimeout(function () { s.remove(); }, 3700);
})();
</script>
@endif
