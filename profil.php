<?php
// ═══════════════════════════════════════════════════════════════
//  CYBER CHESS BIODATA — MHD. AGIF PIRMANDO
//  "SACRIFICE THE ROOK"
//  Tema : Informatika × Catur × Cyber Futuristik
//  Cara pakai:
//    1. Simpan file ini → index.php
//    2. Simpan foto     → agif.png  (satu folder)
//    3. Jalankan        → localhost/index.php
// ═══════════════════════════════════════════════════════════════

$foto_path = __DIR__ . '/agif.png';
$foto_src  = file_exists($foto_path)
    ? 'data:image/png;base64,' . base64_encode(file_get_contents($foto_path))
    : 'https://via.placeholder.com/400x550/050505/00f5ff?text=AGIF';

$data = [
    'nama'    => 'Mhd. Agif Pirmando',
    'nim'     => '24346008',
    'jurusan' => 'Teknik Informatika',
    'lahir'   => 'Lubuk Sianok',
    'tanggal' => '30 April 2005',
    'motto'   => 'SACRIFICE THE ROOK',
];

$hobbies = [
    ['icon'=>'','label'=>'CHESS',     'class'=>'chess'],
    ['icon'=>'','label'=>'BADMINTON','class'=>'badminton'],
    ['icon'=>'','label'=>'DESAIN',   'class'=>'design'],
    ['icon'=>'','label'=>'CODING',   'class'=>'coding'],
    ['icon'=>'','label'=>'LOGIKA',   'class'=>'logic'],
];

$skills = [
    ['name'=>'CHESS',    'pct'=>88, 'color'=>'#00f5ff,#00ff88'],
    ['name'=>'CODING',   'pct'=>91, 'color'=>'#00ff88,#0077ff'],
    ['name'=>'DESIGN',   'pct'=>74, 'color'=>'#ff006a,#8338ec'],
    ['name'=>'BADMINTON','pct'=>80, 'color'=>'#ffd700,#ff6b35'],
];

$pieces_bg = ['♔','♛','♜','♝','♞','♟','♕','♘','♗','♙','♚','♖'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $data['nama'] ?> | SACRIFICE THE ROOK</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Share+Tech+Mono&family=Rajdhani:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>

*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}

:root{
  --c:#00f5ff;--p:#ff006a;--g:#ffd700;--gr:#00ff88;
  --dk:#020509;--card:#0a0f1a;
}

body{
  background:var(--dk);color:#fff;
  font-family:'Rajdhani',sans-serif;
  overflow-x:hidden;cursor:none;min-height:100vh;
}

/* CURSOR */
#cur,#cur2{position:fixed;border-radius:50%;pointer-events:none;z-index:99999;}
#cur{width:22px;height:22px;border:2px solid var(--c);transform:translate(-50%,-50%);transition:transform .12s,border-color .3s;}
#cur2{width:6px;height:6px;background:var(--c);transform:translate(-50%,-50%);}

/* CANVAS */
canvas{position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;}
#cv-matrix{z-index:-8;opacity:.06;}
#cv-stars {z-index:-9;opacity:.8;}
#cv-glow  {z-index:-7;opacity:.25;}

/* GRID */
.grid-bg{
  position:fixed;inset:0;z-index:-6;
  background-image:
    linear-gradient(rgba(0,245,255,.04) 1px,transparent 1px),
    linear-gradient(90deg,rgba(0,245,255,.04) 1px,transparent 1px);
  background-size:55px 55px;
  animation:gridY 14s linear infinite;
}
@keyframes gridY{to{transform:translateY(55px);}}

/* AMBIENT */
.ambient{
  position:fixed;inset:0;z-index:-5;
  background:
    radial-gradient(ellipse 60% 50% at 10% 10%,rgba(0,245,255,.1),transparent),
    radial-gradient(ellipse 50% 60% at 90% 90%,rgba(255,0,106,.12),transparent),
    radial-gradient(ellipse 40% 40% at 90% 10%,rgba(255,215,0,.05),transparent),
    radial-gradient(ellipse 40% 40% at 10% 90%,rgba(0,255,136,.05),transparent);
  animation:ambPulse 12s ease-in-out infinite alternate;
}
@keyframes ambPulse{from{opacity:.7;}to{opacity:1;}}

/* SCAN */
.scan{
  position:fixed;inset:0;z-index:9000;pointer-events:none;
  background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,.07) 2px,rgba(0,0,0,.07) 4px);
}

/* TICKER */
.ticker{
  position:fixed;top:0;left:0;right:0;z-index:5000;
  height:42px;
  background:rgba(2,5,9,.88);
  border-bottom:1px solid rgba(0,245,255,.12);
  backdrop-filter:blur(12px);
  display:flex;align-items:center;overflow:hidden;
}
.ticker::before,.ticker::after{
  content:'';position:absolute;top:0;width:80px;height:100%;z-index:2;
}
.ticker::before{left:0;background:linear-gradient(90deg,rgba(2,5,9,1),transparent);}
.ticker::after{right:0;background:linear-gradient(-90deg,rgba(2,5,9,1),transparent);}
.ticker-inner{
  display:inline-flex;align-items:center;
  animation:tickScroll 30s linear infinite;
  white-space:nowrap;
}
.ticker-inner span{
  font-family:'Share Tech Mono',monospace;
  font-size:11px;letter-spacing:5px;padding:0 28px;
}
.t-gold {color:var(--g); text-shadow:0 0 14px var(--g);}
.t-cyan {color:var(--c); text-shadow:0 0 12px var(--c);}
.t-pink {color:var(--p); text-shadow:0 0 12px var(--p);}
.t-green{color:var(--gr);text-shadow:0 0 12px var(--gr);}
@keyframes tickScroll{from{transform:translateX(0);}to{transform:translateX(-50%);}}

/* PAGE */
.page{
  min-height:100vh;
  display:flex;flex-direction:column;
  justify-content:center;align-items:center;
  padding:70px 30px 50px;
}

/* CARD */
.card{
  width:1420px;max-width:100%;
  background:rgba(10,15,26,.72);
  border:1px solid rgba(0,245,255,.07);
  border-radius:32px;
  backdrop-filter:blur(28px);
  position:relative;
  display:grid;
  grid-template-columns:420px 1fr;
  overflow:hidden;
  box-shadow:
    0 0 0 1px rgba(0,245,255,.04),
    0 0 80px rgba(0,245,255,.07),
    0 0 160px rgba(255,0,106,.05),
    inset 0 1px 0 rgba(255,255,255,.03),
    inset 0 0 120px rgba(0,245,255,.02);
}
.card::before{content:'';position:absolute;top:0;left:0;width:70px;height:70px;border-top:2px solid var(--c);border-left:2px solid var(--c);border-radius:32px 0 0 0;z-index:2;}
.card::after {content:'';position:absolute;bottom:0;right:0;width:70px;height:70px;border-bottom:2px solid var(--p);border-right:2px solid var(--p);border-radius:0 0 32px 0;z-index:2;}

/* ═══ LEFT ═══ */
.left{
  position:relative;
  display:flex;flex-direction:column;
  justify-content:center;align-items:center;
  padding:55px 28px;gap:22px;
  border-right:1px solid rgba(0,245,255,.05);
  background:linear-gradient(180deg,rgba(0,245,255,.025),rgba(255,0,106,.02));
  overflow:hidden;
}
.ring-wrap{position:absolute;inset:0;display:flex;justify-content:center;align-items:center;}
.rg{position:absolute;border-radius:50%;border-style:dashed;border-width:1px;}
.rg1{width:440px;height:440px;border-color:rgba(0,245,255,.1); animation:spin 22s linear infinite;}
.rg2{width:360px;height:360px;border-color:rgba(255,0,106,.08);animation:spin 16s linear infinite reverse;}
.rg3{width:280px;height:280px;border-color:rgba(255,215,0,.06);animation:spin 11s linear infinite;}
.rg::after{content:'';position:absolute;width:8px;height:8px;background:var(--c);border-radius:50%;top:-4px;left:50%;transform:translateX(-50%);box-shadow:0 0 12px var(--c);}
.rg2::after{background:var(--p);box-shadow:0 0 12px var(--p);}
.rg3::after{background:var(--g);box-shadow:0 0 12px var(--g);}
@keyframes spin{to{transform:rotate(360deg);}}

/* Photo */
.photo-wrap{position:relative;z-index:10;}
.ph-glow{
  position:absolute;inset:-18px;border-radius:28px;
  background:linear-gradient(135deg,var(--c),var(--p),var(--c));
  filter:blur(28px);opacity:.45;
  animation:gPulse 4s infinite alternate;
}
@keyframes gPulse{from{opacity:.25;transform:scale(.94);}to{opacity:.65;transform:scale(1.06);}}
.ph-border{
  position:relative;width:300px;height:400px;
  padding:2px;border-radius:24px;
  background:linear-gradient(135deg,var(--c),transparent,var(--p),transparent,var(--c));
}
.ph-inner{
  width:100%;height:100%;border-radius:22px;
  overflow:hidden;transform:rotate(-4deg);
  transition:.5s cubic-bezier(.34,1.56,.64,1);position:relative;
}
.ph-inner:hover{transform:rotate(0deg) scale(1.04);}
.ph-inner img{width:100%;height:100%;object-fit:cover;object-position:center top;filter:contrast(112%) saturate(115%);}
.ph-inner::after{
  content:'';position:absolute;inset:0;z-index:2;
  background:repeating-linear-gradient(0deg,transparent,transparent 3px,rgba(0,245,255,.025) 3px,rgba(0,245,255,.025) 4px);
  pointer-events:none;
}
.hc{position:absolute;width:20px;height:20px;z-index:5;}
.hc.tl{top:2px;left:2px;border-top:2px solid var(--c);border-left:2px solid var(--c);}
.hc.tr{top:2px;right:2px;border-top:2px solid var(--c);border-right:2px solid var(--c);}
.hc.bl{bottom:2px;left:2px;border-bottom:2px solid var(--p);border-left:2px solid var(--p);}
.hc.br{bottom:2px;right:2px;border-bottom:2px solid var(--p);border-right:2px solid var(--p);}

/* Stats */
.stat-row{display:flex;gap:10px;z-index:10;}
.sc{background:rgba(0,0,0,.4);border:1px solid rgba(0,245,255,.12);border-radius:10px;padding:8px 12px;text-align:center;min-width:54px;}
.sc-v{display:block;font-size:16px;color:var(--c);text-shadow:0 0 10px var(--c);line-height:1;}
.sc-l{display:block;font-size:8px;letter-spacing:2px;color:rgba(255,255,255,.35);margin-top:3px;font-family:'Share Tech Mono',monospace;}

/* Mini board */
.board{display:grid;grid-template-columns:repeat(8,12px);grid-template-rows:repeat(8,12px);border:1px solid rgba(0,245,255,.12);border-radius:3px;overflow:hidden;z-index:10;}
.bc.l{background:rgba(0,245,255,.12);}
.bc.d{background:rgba(0,0,0,.5);}

.king-ghost{position:absolute;bottom:10px;right:10px;font-size:200px;line-height:1;opacity:.03;animation:kFloat 9s ease-in-out infinite;pointer-events:none;}
@keyframes kFloat{0%,100%{transform:translateY(0);}50%{transform:translateY(-18px);}}

/* ═══ RIGHT ═══ */
.right{
  padding:55px 65px;
  display:flex;flex-direction:column;gap:22px;
  justify-content:center;position:relative;overflow:hidden;
}
.fsym{position:absolute;font-family:'Share Tech Mono',monospace;opacity:.05;animation:fFloat ease-in-out infinite;pointer-events:none;user-select:none;}
@keyframes fFloat{0%,100%{transform:translateY(0);}50%{transform:translateY(-16px);}}

/* Meta */
.meta-row{display:flex;align-items:center;gap:14px;}
.meta-tag{font-family:'Share Tech Mono',monospace;font-size:10px;letter-spacing:5px;color:rgba(0,245,255,.5);}
.meta-line{flex:1;height:1px;background:linear-gradient(90deg,rgba(0,245,255,.25),transparent);}

/* Name */
.sub-name{font-family:'Share Tech Mono',monospace;font-size:11px;letter-spacing:6px;color:rgba(0,245,255,.4);margin-bottom:8px;}
.big-name{font-family:'Orbitron',sans-serif;font-weight:900;line-height:1;letter-spacing:-1px;text-transform:uppercase;}
.nm1{font-size:80px;color:#fff;}
.nm2{
  font-size:80px;color:var(--p);
  text-shadow:0 0 30px var(--p),0 0 70px rgba(255,0,106,.4);
  animation:nameGlow 4s infinite alternate;
}
@keyframes nameGlow{
  from{text-shadow:0 0 20px var(--p),0 0 50px rgba(255,0,106,.3);}
  to  {text-shadow:0 0 40px var(--p),0 0 90px rgba(255,0,106,.6),0 0 130px rgba(255,0,106,.2);}
}

/* Sacrifice box */
.sacrifice-box{
  position:relative;padding:16px 22px;
  border-left:3px solid var(--g);
  background:linear-gradient(90deg,rgba(255,215,0,.06),rgba(255,215,0,.01));
  border-radius:0 14px 14px 0;overflow:hidden;
}
.sacrifice-box::before{
  content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;
  background:linear-gradient(90deg,transparent,rgba(255,215,0,.08),transparent);
  animation:sweepGold 3.5s linear infinite;
}
@keyframes sweepGold{to{left:200%;}}
.sac-main{
  font-family:'Orbitron',monospace;font-size:16px;letter-spacing:5px;
  color:var(--g);text-shadow:0 0 20px var(--g);text-transform:uppercase;
  display:block;animation:sacGlow 3s infinite alternate;
}
@keyframes sacGlow{from{text-shadow:0 0 12px var(--g);}to{text-shadow:0 0 35px var(--g),0 0 70px rgba(255,215,0,.5);}}
.sac-pieces{display:flex;gap:8px;margin-top:10px;font-size:20px;}
.sac-pieces span{opacity:.4;transition:.3s;cursor:default;display:inline-block;}
.sac-pieces span:hover{opacity:1;transform:scale(1.5) translateY(-4px);text-shadow:0 0 15px var(--g);}

/* Badges */
.badge-row{display:flex;gap:8px;flex-wrap:wrap;}
.badge{
  display:inline-flex;align-items:center;gap:5px;
  padding:5px 13px;border-radius:7px;
  font-family:'Share Tech Mono',monospace;
  font-size:9px;letter-spacing:2px;text-transform:uppercase;
  border:1px solid;cursor:default;transition:.3s;
}
.badge:hover{transform:translateY(-3px);filter:brightness(1.3);}
.b-c {color:var(--c); border-color:rgba(0,245,255,.25);background:rgba(0,245,255,.05);}
.b-g {color:var(--g); border-color:rgba(255,215,0,.25);background:rgba(255,215,0,.05);}
.b-gr{color:var(--gr);border-color:rgba(0,255,136,.25);background:rgba(0,255,136,.05);}
.b-p {color:var(--p); border-color:rgba(255,0,106,.25);background:rgba(255,0,106,.05);}

/* Desc */
.desc{color:rgba(190,205,220,.75);font-size:15px;line-height:1.85;font-weight:300;max-width:580px;}
.desc em{color:rgba(0,245,255,.7);font-style:normal;}

/* Info grid */
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.ic{
  background:rgba(0,0,0,.35);border:1px solid rgba(0,245,255,.06);
  border-radius:16px;padding:16px 20px;
  position:relative;overflow:hidden;transition:.4s;cursor:default;
}
.ic::before{
  content:'';position:absolute;top:0;left:-120%;width:100%;height:100%;
  background:linear-gradient(90deg,transparent,rgba(0,245,255,.04),transparent);transition:.6s;
}
.ic:hover::before{left:120%;}
.ic:hover{border-color:rgba(0,245,255,.25);transform:translateY(-6px);box-shadow:0 12px 35px rgba(0,0,0,.4),0 0 25px rgba(0,245,255,.07);}
.ic-icon{font-size:18px;margin-bottom:7px;display:block;}
.ic-lbl{font-family:'Share Tech Mono',monospace;font-size:13px;letter-spacing:3px;color:var(--c);display:block;margin-bottom:4px;}
.ic-val{font-size:18px;font-weight:800;letter-spacing:.5px;}

/* Two col */
.two-col{display:grid;grid-template-columns:1fr 1fr;gap:24px;}

/* Skill bars */
.sec-label{
  font-family:'Share Tech Mono',monospace;font-size:14px;letter-spacing:4px;
  color:rgba(0,245,255,.8);text-transform:uppercase;
  display:flex;align-items:center;gap:10px;margin-bottom:12px;
}
.sec-label::after{content:'';flex:1;height:1px;background:linear-gradient(90deg,rgba(0,245,255,.15),transparent);}
.sk-wrap{display:flex;flex-direction:column;gap:11px;}
.sk-row{display:flex;align-items:center;gap:10px;}
.sk-name{font-family:'Share Tech Mono',monospace;font-size:9px;letter-spacing:2px;color:rgba(255,255,255,.45);width:70px;flex-shrink:0;}
.sk-track{flex:1;height:5px;background:rgba(255,255,255,.04);border-radius:10px;overflow:hidden;}
.sk-fill{height:100%;border-radius:10px;animation:fillAnim 1.8s ease both;animation-delay:var(--d,0s);}
@keyframes fillAnim{from{width:0;}}
.sk-pct{font-family:'Share Tech Mono',monospace;font-size:9px;color:rgba(255,255,255,.35);width:28px;text-align:right;}

/* Hobbies */
.hobby-tags{display:flex;gap:9px;flex-wrap:wrap;}
.h-tag{padding:10px 18px;border-radius:50px;font-weight:700;font-size:13px;letter-spacing:1px;position:relative;overflow:hidden;cursor:default;transition:.4s;}
.h-tag::before{content:'';position:absolute;inset:0;background:linear-gradient(120deg,transparent,rgba(255,255,255,.28),transparent);transform:translateX(-120%);}
.h-tag:hover::before{transform:translateX(120%);transition:.65s;}
.h-tag:hover{transform:scale(1.1) translateY(-4px);}
.ht-chess    {background:linear-gradient(135deg,#00b4d8,#0077b6);}
.ht-badminton{background:linear-gradient(135deg,#06d6a0,#0a9158);}
.ht-design   {background:linear-gradient(135deg,#ff006a,#8338ec);}
.ht-coding   {background:linear-gradient(135deg,#fb8500,#e63946);}
.ht-logic    {background:linear-gradient(135deg,#ffd700,#ff6b35);color:#111;}

/* Footer */
.card-foot{display:flex;align-items:center;justify-content:space-between;padding-top:18px;border-top:1px solid rgba(0,245,255,.05);}
.foot-left{display:flex;align-items:center;gap:14px;}
.foot-bar{width:70px;height:3px;border-radius:10px;background:linear-gradient(90deg,var(--c),var(--p));}
.foot-txt{font-family:'Share Tech Mono',monospace;font-size:9px;letter-spacing:4px;color:rgba(255,255,255,.25);}
.foot-pieces{display:flex;gap:8px;}
.fp-s{font-size:20px;opacity:.35;cursor:default;transition:.3s;display:inline-block;}
.fp-s:hover{opacity:1;transform:scale(1.4) rotate(15deg);text-shadow:0 0 12px var(--g);}

/* Floating BG pieces */
.pieces-bg{position:fixed;inset:0;z-index:-4;overflow:hidden;pointer-events:none;}
.pb{position:absolute;font-size:70px;opacity:.035;color:var(--c);animation:pbFloat linear infinite;}
@keyframes pbFloat{0%{transform:translateY(0) rotate(0deg);opacity:.03;}50%{transform:translateY(-70px) rotate(12deg);opacity:.065;}100%{transform:translateY(0) rotate(0deg);opacity:.03;}}

/* Responsive */
@media(max-width:1200px){
  .card{grid-template-columns:1fr;}
  .nm1,.nm2{font-size:58px;}
  .two-col{grid-template-columns:1fr;}
}
@media(max-width:700px){
  .right{padding:30px;}
  .nm1,.nm2{font-size:40px;}
  .info-grid{grid-template-columns:1fr;}
  .page{padding:60px 14px 40px;}
}
</style>
</head>
<body>

<canvas id="cv-stars"></canvas>
<canvas id="cv-matrix"></canvas>
<canvas id="cv-glow"></canvas>

<div id="cur"></div>
<div id="cur2"></div>

<div class="grid-bg"></div>
<div class="ambient"></div>
<div class="scan"></div>

<!-- FLOATING BG PIECES -->
<div class="pieces-bg">
<?php foreach($pieces_bg as $i => $pc): ?>
  <div class="pb" style="
    left:<?= rand(2,92) ?>%;
    animation-duration:<?= 15+($i*2.3) ?>s;
    animation-delay:-<?= $i*1.7 ?>s;
    top:<?= rand(5,88) ?>%;
    font-size:<?= 50+rand(0,60) ?>px;
    color:<?= ($i%3==0)?'var(--c)':($i%3==1?'var(--p)':'var(--g)') ?>;
  "><?= $pc ?></div>
<?php endforeach; ?>
</div>

<!-- TICKER -->
<div class="ticker">
  <div class="ticker-inner">
    <span class="t-gold">♜ SACRIFICE THE ROOK ♜</span>
    <span class="t-pink">♔ CHECKMATE THE SYSTEM ♔</span>
    <span class="t-green">// MHD.AGIF.PIRMANDO</span>
    <span class="t-gold">♛ STRATEGY IS EVERYTHING ♛</span>
    <span class="t-cyan">// CODE THE BOARD · MASTER THE GAME</span>
    <span class="t-pink">♟ PAWN TO KING · LEVEL UP ♟</span>
    <span class="t-green">// TEKNIK INFORMATIKA · 24346008</span>
    <span class="t-gold">♜ SACRIFICE THE ROOK ♜</span>
    <span class="t-pink">♔ CHECKMATE THE SYSTEM ♔</span>
    <span class="t-green">// MHD.AGIF.PIRMANDO</span>
    <span class="t-gold">♛ STRATEGY IS EVERYTHING ♛</span>
    <span class="t-cyan">// CODE THE BOARD · MASTER THE GAME</span>
    <span class="t-pink">♟ PAWN TO KING · LEVEL UP ♟</span>
    <span class="t-green">// TEKNIK INFORMATIKA · 24346008</span>
  </div>
</div>

<!-- PAGE -->
<div class="page">
<div class="card">

  <!-- ════ LEFT ════ -->
  <div class="left">
    <div class="ring-wrap">
      <div class="rg rg1"></div>
      <div class="rg rg2"></div>
      <div class="rg rg3"></div>
    </div>

    <span style="font-family:'Share Tech Mono',monospace;font-size:9px;letter-spacing:4px;color:rgba(0,245,255,.4);z-index:10;">
      PROFILE
    </span>

    <div class="photo-wrap">
      <div class="ph-glow"></div>
      <div class="ph-border">
        <div class="hc tl"></div><div class="hc tr"></div>
        <div class="hc bl"></div><div class="hc br"></div>
        <div class="ph-inner">
          <img src="<?= htmlspecialchars($foto_src) ?>" alt="<?= htmlspecialchars($data['nama']) ?>">
        </div>
      </div>
    </div>

    <div class="stat-row">
      <div class="sc"><span class="sc-v">♔</span><span class="sc-l">KING</span></div>
      <div class="sc"><span class="sc-v" style="color:var(--g);text-shadow:0 0 10px var(--g)">♟</span><span class="sc-l">CHESS</span></div>
      <div class="sc"><span class="sc-v" style="color:var(--gr);text-shadow:0 0 10px var(--gr)">&lt;/&gt;</span><span class="sc-l">DEV</span></div>
    </div>

    <div class="board" id="cboard"></div>
    <div class="king-ghost">♔</div>
  </div>

  <!-- ════ RIGHT ════ -->
  <div class="right">
    <div class="fsym" style="top:18px;right:55px;font-size:38px;animation-duration:7s;">{ }</div>
    <div class="fsym" style="bottom:90px;right:35px;font-size:48px;animation-duration:9s;animation-delay:-3s;">&lt;/&gt;</div>
    <div class="fsym" style="top:42%;left:-8px;font-size:36px;animation-duration:6s;animation-delay:-1s;">♜</div>
    <div class="fsym" style="top:25px;left:38%;font-size:28px;animation-duration:8s;animation-delay:-5s;">01</div>
    <div class="fsym" style="bottom:28%;right:8%;font-size:32px;animation-duration:10s;animation-delay:-7s;">♞</div>

    <div class="meta-row">
      <span class="meta-tag">INFORMATICS</span>
      <div class="meta-line"></div>
    </div>

    <div>
      <div class="sub-name">//IDENTIFICATION</div>
      <div class="big-name">
        <?php
          $parts = explode(' ', $data['nama']);
          $line1 = strtoupper($parts[0].' '.$parts[1]);
          $line2 = strtoupper($parts[2] ?? 'PIRMANDO');
        ?>
        <div class="nm1"><?= $line1 ?></div>
        <div class="nm2"><?= $line2 ?></div>
      </div>
    </div>

    <div class="sacrifice-box">
      <span class="sac-main">♜ &nbsp;<?= htmlspecialchars($data['motto']) ?>&nbsp; ♜</span>
      <div class="sac-pieces">
        <?php foreach(['♜','♞','♝','♛','♔','♝','♞','♜'] as $p): ?>
          <span><?= $p ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="badge-row">
      <span class="badge b-c">◈ CYBER</span>
      <span class="badge b-g">♟ CHESS PLAYER</span>
      <span class="badge b-gr">&lt;/&gt; CODER</span>
      <span class="badge b-p">⬡ INFORMATIKA</span>
    </div>

    <div class="desc">
      Mahasiswa Teknik Informatika yang menguasai dua papan:
      <em>papan kode dan papan catur</em>.
      Setiap baris program adalah langkah strategi.
      Setiap sacrifice adalah keputusan genius.
      <em>"Korbankan benteng untuk memenangkan perang"</em> —
      bukan hanya di catur, tapi juga di dunia teknologi.
    </div>

    <div class="info-grid">
      <?php
      $infos = [
        ['','NIM',       $data['nim']],
        ['','JURUSAN',   $data['jurusan']],
        ['','LAHIR DI',  $data['lahir']],
        ['','TANGGAL LAHIR', $data['tanggal']],
      ];
      foreach($infos as $inf): ?>
      <div class="ic">
        <span class="ic-icon"><?= $inf[0] ?></span>
        <span class="ic-lbl"><?= $inf[1] ?></span>
        <span class="ic-val"><?= htmlspecialchars($inf[2]) ?></span>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="two-col">
      <div>
        <div class="sec-label">SKILL</div>
        <div class="sk-wrap">
          <?php foreach($skills as $i => $sk): ?>
          <div class="sk-row">
            <span class="sk-name"><?= $sk['name'] ?></span>
            <div class="sk-track">
              <div class="sk-fill" style="width:<?= $sk['pct'] ?>%;background:linear-gradient(90deg,<?= $sk['color'] ?>);--d:<?= $i*0.2 ?>s;"></div>
            </div>
            <span class="sk-pct"><?= $sk['pct'] ?>%</span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <div class="sec-label">HOBBY</div>
        <div class="hobby-tags">
          <?php foreach($hobbies as $hb): ?>
          <div class="h-tag ht-<?= $hb['class'] ?>"><?= $hb['icon'] ?> <?= $hb['label'] ?></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="card-foot">
      <div class="foot-left">
        <div class="foot-bar"></div>
        <span class="foot-txt">CYBER · CHESS · FUTURE · <?= date('Y') ?></span>
      </div>
      <div class="foot-pieces">
        <?php foreach(['♔','♕','♖','♗','♘','♙'] as $fp): ?>
        <span class="fp-s"><?= $fp ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</div>
</div>

<script>
/* CURSOR */
const C=document.getElementById('cur'),C2=document.getElementById('cur2');
let mx=0,my=0,cx=0,cy=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;C2.style.left=mx+'px';C2.style.top=my+'px';});
(function loop(){cx+=(mx-cx)*.13;cy+=(my-cy)*.13;C.style.left=(cx-11)+'px';C.style.top=(cy-11)+'px';requestAnimationFrame(loop);})();

/* CURSOR TRAIL */
const ts=document.createElement('style');
ts.textContent='@keyframes tf{from{opacity:.8;transform:translate(-50%,-50%) scale(1);}to{opacity:0;transform:translate(-50%,-50%) scale(.1);}}';
document.head.appendChild(ts);
document.addEventListener('mousemove',e=>{
  const d=document.createElement('div');
  d.style.cssText=`position:fixed;left:${e.clientX}px;top:${e.clientY}px;
    width:5px;height:5px;border-radius:50%;pointer-events:none;z-index:9997;
    background:${Math.random()>.5?'#00f5ff':'#ff006a'};box-shadow:0 0 7px currentColor;
    animation:tf .45s ease forwards;`;
  document.body.appendChild(d);setTimeout(()=>d.remove(),450);
});

/* STARS */
const sc=document.getElementById('cv-stars'),sx=sc.getContext('2d');
sc.width=innerWidth;sc.height=innerHeight;
const stars=Array.from({length:200},()=>({x:Math.random()*sc.width,y:Math.random()*sc.height,r:.4+Math.random()*1.4,a:Math.random(),da:(Math.random()-.5)*.007}));
(function sL(){sx.clearRect(0,0,sc.width,sc.height);stars.forEach(s=>{s.a+=s.da;if(s.a<0||s.a>1)s.da=-s.da;sx.beginPath();sx.arc(s.x,s.y,s.r,0,Math.PI*2);sx.fillStyle=`rgba(255,255,255,${s.a*.6})`;sx.fill();});requestAnimationFrame(sL);})();

/* MATRIX */
const mc=document.getElementById('cv-matrix'),mx2=mc.getContext('2d');
mc.width=innerWidth;mc.height=innerHeight;
const CHARS='01♔♛♜♝♞♟アイウエオカキクケコサシスセ';
const COLS=Math.floor(mc.width/18);
const drops=new Array(COLS).fill(1);
function drawMx(){
  mx2.fillStyle='rgba(2,5,9,.06)';mx2.fillRect(0,0,mc.width,mc.height);
  mx2.font='12px Share Tech Mono';
  drops.forEach((d,i)=>{
    const ch=CHARS[Math.floor(Math.random()*CHARS.length)];
    mx2.fillStyle=`hsl(${180+(i/COLS)*60},100%,60%)`;
    mx2.fillText(ch,i*18,d*18);
    if(d*18>mc.height&&Math.random()>.974)drops[i]=0;
    drops[i]++;
  });
}
setInterval(drawMx,60);

/* MOUSE GLOW */
const gc=document.getElementById('cv-glow'),gx=gc.getContext('2d');
gc.width=innerWidth;gc.height=innerHeight;
let gmx=innerWidth/2,gmy=innerHeight/2;
document.addEventListener('mousemove',e=>{gmx=e.clientX;gmy=e.clientY;});
(function gL(){
  gx.clearRect(0,0,gc.width,gc.height);
  const rg=gx.createRadialGradient(gmx,gmy,0,gmx,gmy,280);
  rg.addColorStop(0,'rgba(0,245,255,.08)');rg.addColorStop(.5,'rgba(0,245,255,.02)');rg.addColorStop(1,'transparent');
  gx.fillStyle=rg;gx.fillRect(0,0,gc.width,gc.height);
  requestAnimationFrame(gL);
})();

/* CHESS BOARD */
const bd=document.getElementById('cboard');
for(let r=0;r<8;r++)for(let c=0;c<8;c++){
  const el=document.createElement('div');
  el.className='bc '+((r+c)%2===0?'l':'d');
  bd.appendChild(el);
}

/* SACRIFICE PIECE GLOW */
const sp=document.querySelectorAll('.sac-pieces span');
setInterval(()=>{
  const i=Math.floor(Math.random()*sp.length);
  sp[i].style.cssText='opacity:1;color:#ffd700;text-shadow:0 0 18px #ffd700;transform:scale(1.6) translateY(-5px);transition:.3s;';
  setTimeout(()=>{sp[i].style.cssText='opacity:.4;transition:.5s;';},700);
},900);

/* RESIZE */
window.addEventListener('resize',()=>{
  [sc,mc,gc].forEach(c=>{c.width=innerWidth;c.height=innerHeight;});
});
</script>
</body>
</html>