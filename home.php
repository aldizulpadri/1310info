<?php
require_once 'config/config.php';
require_once 'classes/Database.php';
require_once 'classes/BaseModel.php';
require_once 'classes/Settings.php';

$database = new Database();
$db       = $database->getConnection();

$settingsModel = new Settings($db);
$settings      = $settingsModel->getAll();

$satker  = htmlspecialchars($settings['satker']  ?? 'BPS Kab Solok Selatan', ENT_QUOTES, 'UTF-8');
$baseUrl = rtrim($settings['base_url']           ?? 'http://localhost/1310info', '/');
$logo    = !empty($settings['logo'])    ? $settings['logo']    : 'assets/images/bps.png';
$favicon = !empty($settings['favicon']) ? $settings['favicon'] : 'assets/images/bps.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<link rel="icon" href="<?= $baseUrl . '/' . htmlspecialchars($favicon, ENT_QUOTES, 'UTF-8') ?>" type="image/x-icon">
<title>Menu Layanan — <?= $satker ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $baseUrl ?>/assets/fontawesome/css/all.min.css">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body { height: 100%; width: 100%; overflow: hidden; }

:root {
  --gold:        #fbbf24;
  --gold-dim:    rgba(251,191,36,.2);
  --green:       #34d399;
  --green-dim:   rgba(52,211,153,.17);
  --violet:      #a78bfa;
  --violet-dim:  rgba(167,139,250,.2);
  --w1: rgba(255,255,255,.95);
  --w2: rgba(255,255,255,.55);
  --w3: rgba(255,255,255,.15);
  --w4: rgba(255,255,255,.08);
  --ease-s: cubic-bezier(.22,.68,0,1.2);
  --f-d: 'Bricolage Grotesque', sans-serif;
  --f-b: 'DM Sans', sans-serif;
}

body {
  font-family: var(--f-b);
  background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
  background-attachment: fixed;
  display: flex;
  flex-direction: column;
  position: relative;
}

body::before {
  content: '';
  position: fixed; inset: 0;
  background:
    radial-gradient(ellipse 65% 55% at 18% 8%,  rgba(255,255,255,.09) 0%, transparent 60%),
    radial-gradient(ellipse 50% 45% at 80% 92%, rgba(15,40,130,.55)   0%, transparent 60%),
    radial-gradient(ellipse 35% 35% at 55% 50%, rgba(99,102,241,.1)   0%, transparent 55%);
  pointer-events: none; z-index: 0;
}

body::after {
  content: '';
  position: fixed; inset: 0;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.82' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='180' height='180' filter='url(%23n)' opacity='.04'/%3E%3C/svg%3E");
  pointer-events: none; z-index: 0;
}

.blob {
  position: fixed; border-radius: 50%;
  pointer-events: none; z-index: 0;
  animation: blobFloat 15s ease-in-out infinite;
}
.ba { width:480px; height:480px; background:rgba(96,165,250,.22);  filter:blur(72px); top:-160px; left:-120px; animation-delay:0s;  }
.bb { width:360px; height:360px; background:rgba(129,140,248,.2);  filter:blur(60px); bottom:-90px; right:-70px; animation-delay:-6s; }
.bc { width:260px; height:260px; background:rgba(251,191,36,.13);  filter:blur(52px); bottom:60px; left:40%;    animation-delay:-10s;}

@keyframes blobFloat {
  0%,100% { transform:translateY(0) scale(1); }
  50%      { transform:translateY(-28px) scale(1.05); }
}

.lyr { position: relative; z-index: 1; }

/* ── Status bar ── */
.sbar {
  background: rgba(10,24,80,.5);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-bottom: 1px solid rgba(255,255,255,.1);
  height: 40px;
  padding: 0 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-shrink: 0;
}
.sbar-app  { font-family:var(--f-d); font-size:12px; font-weight:700; color:rgba(255,255,255,.7); letter-spacing:.04em; }
.sbar-r    { display:flex; align-items:center; gap:12px; }
.sbar-ic   { font-size:12px; color:rgba(255,255,255,.55); }
.sbar-time { font-family:var(--f-d); font-size:13px; font-weight:800; color:rgba(255,255,255,.9); letter-spacing:.06em; min-width:44px; text-align:right; }

/* ── Appbar ── */
.appbar {
  background: rgba(12,28,88,.4);
  backdrop-filter: blur(24px);
  -webkit-backdrop-filter: blur(24px);
  border-bottom: 1px solid rgba(255,255,255,.1);
  padding: 12px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-shrink: 0;
  animation: slideDown .5s var(--ease-s) both .0s;
}

@keyframes slideDown {
  from { opacity:0; transform:translateY(-14px); }
  to   { opacity:1; transform:translateY(0); }
}

.brand { display:flex; align-items:center; gap:14px; text-decoration:none; }
.brand img {
  width:44px; height:44px; border-radius:50%; object-fit:cover;
  border:2px solid rgba(255,255,255,.2);
  transition: border-color .25s, transform .25s;
}
.brand:hover img { border-color:var(--gold); transform:scale(1.06); }
.brand h1 { font-family:var(--f-d); font-size:1.05rem; font-weight:800; color:rgba(255,255,255,.95); letter-spacing:-.01em; line-height:1.2; }
.brand p  { font-size:10px; font-weight:300; color:rgba(255,255,255,.38); letter-spacing:.12em; text-transform:uppercase; margin-top:1px; }

.abar-clock { text-align:center; }
#aclock { font-family:var(--f-d); font-size:1.9rem; font-weight:800; color:rgba(255,255,255,.9); letter-spacing:.06em; line-height:1; }
#adate  { font-size:10px; font-weight:300; color:rgba(255,255,255,.4); letter-spacing:.12em; text-transform:uppercase; margin-top:3px; text-align:center; }

.back-btn {
  display:flex; align-items:center; gap:7px;
  padding:8px 16px; border-radius:99px;
  background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.15);
  color:rgba(255,255,255,.7); font-size:13px; font-weight:500;
  cursor:pointer; text-decoration:none;
  transition: background .2s, color .2s;
}
.back-btn:hover { background:rgba(255,255,255,.18); color:#fff; }
.back-btn i { font-size:10px; }

/* ── Accent bar ── */
.accent { height:2px; background:linear-gradient(90deg,#d97706,#fcd34d,#d97706); flex-shrink:0; }

/* ── Main ── */
.main {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 20px 20px 16px;
  overflow: hidden;
}

/* ── Page title ── */
.ptitle {
  text-align: center;
  margin-bottom: 24px;
  animation: fadeUp .5s var(--ease-s) both .1s;
}
.ptitle .eye { font-size:11px; font-weight:500; color:rgba(255,255,255,.38); letter-spacing:.18em; text-transform:uppercase; margin-bottom:5px; }
.ptitle h2   { font-family:var(--f-d); font-size:clamp(1.5rem,3vw,2rem); font-weight:800; color:rgba(255,255,255,.95); letter-spacing:-.02em; line-height:1.15; }
.ptitle .sub { font-size:12px; font-weight:300; color:rgba(255,255,255,.42); margin-top:5px; }

@keyframes fadeUp {
  from { opacity:0; transform:translateY(18px); }
  to   { opacity:1; transform:translateY(0); }
}

/* ── Menu grid ── */
.mgrid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
  width: 100%;
  max-width: 820px;
}
@media (max-width:620px) {
  .mgrid { grid-template-columns:1fr; max-width:340px; gap:13px; }
}

/* ── Tile ── */
.tile {
  position: relative;
  overflow: hidden;
  border-radius: 28px;
  cursor: pointer;
  text-decoration: none;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 16px;
  padding: 34px 22px 28px;
  background: rgba(255,255,255,.1);
  backdrop-filter: blur(28px);
  -webkit-backdrop-filter: blur(28px);
  border: 1px solid rgba(255,255,255,.17);
  box-shadow: 0 8px 30px rgba(10,20,90,.18);
  transition: transform .32s var(--ease-s), box-shadow .32s ease, border-color .32s ease;
  animation: popIn .6s var(--ease-s) both;
}

@keyframes popIn {
  0%  { opacity:0; transform:scale(.82) translateY(22px); }
  65% { transform:scale(1.04) translateY(-4px); }
  100%{ opacity:1; transform:scale(1) translateY(0); }
}

/* Top sheen */
.tile::before {
  content:''; position:absolute; top:0; left:0; right:0; height:48%;
  border-radius:28px 28px 60% 60% / 28px 28px 40% 40%;
  background:rgba(255,255,255,.065);
  pointer-events:none;
}

/* Bottom glow */
.tile::after {
  content:''; position:absolute;
  bottom:-28px; left:50%; transform:translateX(-50%);
  width:150px; height:70px; border-radius:50%;
  opacity:.28; filter:blur(22px);
  pointer-events:none;
  transition:opacity .32s;
}

.tile:hover { transform:translateY(-10px) scale(1.032); border-color:rgba(255,255,255,.34); }
.tile:hover::after { opacity:.65; }
.tile:hover .tarrow { opacity:1; transform:translateX(0); }
.tile:active { transform:translateY(-2px) scale(.985); transition-duration:.1s; }

/* Per-tile colours */
.t-buku::after     { background:var(--gold); }
.t-feedback::after { background:var(--green); }
.t-scan::after     { background:var(--violet); }

.t-buku:hover     { box-shadow:0 22px 55px rgba(251,191,36,.28); }
.t-feedback:hover { box-shadow:0 22px 55px rgba(52,211,153,.22); }
.t-scan:hover     { box-shadow:0 22px 55px rgba(167,139,250,.25); }

/* ── Icon badge ── */
.ibadge {
  width:80px; height:80px;
  border-radius:22px;
  display:flex; align-items:center; justify-content:center;
  font-size:2.1rem;
  flex-shrink:0; position:relative;
  transition:transform .32s var(--ease-s);
}
.tile:hover .ibadge { transform:scale(1.15) rotate(-5deg); }

.ib-buku     { background:rgba(251,191,36,.22); border:1.5px solid rgba(251,191,36,.38); color:#fcd34d; }
.ib-feedback { background:rgba(52,211,153,.18); border:1.5px solid rgba(52,211,153,.33); color:#6ee7b7; }
.ib-scan     { background:rgba(167,139,250,.2); border:1.5px solid rgba(167,139,250,.34); color:#c4b5fd; }

/* Pulse dot */
.pdot {
  position:absolute; top:-4px; right:-4px;
  width:13px; height:13px; border-radius:50%;
  background:#ef4444; border:2px solid rgba(30,58,138,.85);
  animation:pdotAnim 2s ease-in-out infinite;
}
@keyframes pdotAnim {
  0%,100%{ transform:scale(1); opacity:1; }
  50%    { transform:scale(1.25); opacity:.75; }
}

/* ── Tile text ── */
.tlabel h3 { font-family:var(--f-d); font-size:1.15rem; font-weight:800; color:rgba(255,255,255,.95); letter-spacing:-.01em; text-align:center; line-height:1.2; margin-bottom:4px; }
.tlabel p  { font-size:12px; font-weight:300; color:rgba(255,255,255,.48); text-align:center; line-height:1.4; }

/* Arrow */
.tarrow {
  position:absolute; bottom:13px; right:14px;
  width:26px; height:26px; border-radius:50%;
  background:rgba(255,255,255,.12);
  display:flex; align-items:center; justify-content:center;
  color:rgba(255,255,255,.45); font-size:9px;
  opacity:0; transform:translateX(-6px);
  transition:all .25s ease;
}

/* ── Ripple ── */
.rring {
  position:absolute; border-radius:50%;
  background:rgba(255,255,255,.22);
  transform:scale(0);
  animation:ripOut .6s ease-out forwards;
  pointer-events:none;
}
@keyframes ripOut { to { transform:scale(4.5); opacity:0; } }

/* ── Bottom nav ── */
.navbar {
  flex-shrink:0;
  background:rgba(10,24,80,.52);
  backdrop-filter:blur(24px);
  -webkit-backdrop-filter:blur(24px);
  border-top:1px solid rgba(255,255,255,.1);
  padding:8px 0 10px;
  display:flex; align-items:center; justify-content:space-around;
  animation:slideUp .5s var(--ease-s) both .28s;
}

@keyframes slideUp {
  from { opacity:0; transform:translateY(12px); }
  to   { opacity:1; transform:translateY(0); }
}

.nitem {
  display:flex; flex-direction:column; align-items:center; gap:3px;
  cursor:pointer; text-decoration:none; padding:4px 16px;
  transition:transform .2s var(--ease-s);
  flex:1;
}
.nitem:hover { transform:translateY(-3px); }
.nitem i { font-size:17px; color:rgba(255,255,255,.38); transition:color .2s; }
.nitem span { font-size:9px; font-weight:500; color:rgba(255,255,255,.32); letter-spacing:.08em; text-transform:uppercase; transition:color .2s; }
.nitem.act i { color:var(--gold); }
.nitem.act span { color:var(--gold); }
.nitem:hover i { color:rgba(255,255,255,.75); }

/* ── Hint ── */
.hint {
  font-size:10px; font-weight:300; color:rgba(255,255,255,.22);
  letter-spacing:.06em; text-align:center; margin-top:14px;
  animation:fadeUp .5s ease both .42s;
}
</style>
</head>
<body>

<div class="blob ba"></div>
<div class="blob bb"></div>
<div class="blob bc"></div>

<!-- Status bar -->
<div class="sbar lyr">
  <span class="sbar-app"><?= $satker ?></span>
  <div class="sbar-r">
    <i class="fas fa-wifi sbar-ic"></i>
    <i class="fas fa-signal sbar-ic"></i>
    <i class="fas fa-battery-three-quarters sbar-ic"></i>
    <span class="sbar-time" id="stime">00:00</span>
  </div>
</div>

<!-- Appbar -->
<header class="appbar lyr">
  <a href="<?= $baseUrl ?>/index.php" class="brand">
    <img src="<?= $baseUrl . '/' . htmlspecialchars($logo, ENT_QUOTES, 'UTF-8') ?>" alt="Logo">
    <div>
      <h1><?= $satker ?></h1>
      <p>Sistem Pelayanan Digital</p>
    </div>
  </a>

  <div class="abar-clock">
    <div id="aclock">00:00:00</div>
    <div id="adate">Memuat…</div>
  </div>

  <a href="<?= $baseUrl ?>/home.php" class="back-btn">
    <i class="fas fa-chevron-left"></i> Beranda
  </a>
</header>

<div class="accent lyr"></div>

<!-- Main -->
<main class="main lyr">

  <div class="ptitle">
    <p class="eye">Selamat Datang</p>
    <h2>Pilih Layanan</h2>
    <p class="sub">Ketuk menu untuk memulai layanan yang Anda butuhkan</p>
  </div>

  <div class="mgrid">

    <!-- Buku Tamu -->
    <a href="<?= $baseUrl ?>/buku_tamu.php"
       class="tile t-buku"
       style="animation-delay:.07s"
       data-rip>
      <div class="ibadge ib-buku">
        <i class="fas fa-book-open"></i>
      </div>
      <div class="tlabel">
        <h3>Buku Tamu</h3>
        <p>Daftar &amp; catat kunjungan Anda ke PST</p>
      </div>
      <div class="tarrow"><i class="fas fa-arrow-right"></i></div>
    </a>

    <!-- Feedback -->
    <a href="<?= $baseUrl ?>/feedback.php"
       class="tile t-feedback"
       style="animation-delay:.17s"
       data-rip>
      <div class="ibadge ib-feedback">
        <i class="fas fa-star-half-stroke"></i>
        <span class="pdot"></span>
      </div>
      <div class="tlabel">
        <h3>Feedback</h3>
        <p>Nilai &amp; beri masukan layanan PST</p>
      </div>
      <div class="tarrow"><i class="fas fa-arrow-right"></i></div>
    </a>

    
    <a href="<?= $baseUrl ?>/qr_absensi.php"
       class="tile t-scan"
       style="animation-delay:.27s"
       data-rip>
      <div class="ibadge ib-scan">
        <i class="fas fa-qrcode"></i>
      </div>
      <div class="tlabel">
        <h3>Absen Piket</h3>
        <p>Scan QR code antrian layanan PST</p>
      </div>
      <div class="tarrow"><i class="fas fa-arrow-right"></i></div>
    </a>

  </div>

  <p class="hint"><?= $satker ?> &nbsp;&#x2022;&nbsp; Layanan Terpadu Satu Pintu</p>

</main>

<!-- Bottom navbar -->
<!-- <nav class="navbar lyr">
  <a href="<?= $baseUrl ?>/index.php"      class="nitem"><i class="fas fa-house"></i><span>Beranda</span></a>
  <a href="<?= $baseUrl ?>/bukutamu.php"   class="nitem"><i class="fas fa-book"></i><span>Tamu</span></a>
  <a href="<?= $baseUrl ?>/menu.php"       class="nitem act"><i class="fas fa-border-all"></i><span>Menu</span></a>
  <a href="<?= $baseUrl ?>/feedback.php"   class="nitem"><i class="fas fa-star"></i><span>Feedback</span></a>
  <a href="<?= $baseUrl ?>/pst_scan.php"   class="nitem"><i class="fas fa-qrcode"></i><span>Scan</span></a>
</nav> -->

<script>
/* Clock */
(function(){
  const D=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  const M=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  const eC=document.getElementById('aclock');
  const eD=document.getElementById('adate');
  const eS=document.getElementById('stime');
  const p=n=>String(n).padStart(2,'0');
  function tick(){
    const n=new Date();
    const h=p(n.getHours()),m=p(n.getMinutes()),s=p(n.getSeconds());
    eC.textContent=`${h}:${m}:${s}`;
    eS.textContent=`${h}:${m}`;
    eD.textContent=`${D[n.getDay()]}, ${n.getDate()} ${M[n.getMonth()]} ${n.getFullYear()}`;
  }
  tick(); setInterval(tick,1000);
})();

/* Ripple */
document.querySelectorAll('[data-rip]').forEach(el=>{
  el.addEventListener('pointerdown',function(e){
    const r=this.getBoundingClientRect();
    const sz=Math.max(r.width,r.height);
    const x=e.clientX-r.left-sz/2;
    const y=e.clientY-r.top-sz/2;
    const rp=document.createElement('span');
    rp.className='rring';
    rp.style.cssText=`width:${sz}px;height:${sz}px;left:${x}px;top:${y}px`;
    this.appendChild(rp);
    rp.addEventListener('animationend',()=>rp.remove());
  });
});
</script>
</body>
</html>