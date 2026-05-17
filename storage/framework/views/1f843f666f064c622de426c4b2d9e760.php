<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>ATCT — Agence Tunisienne de Coopération Technique</title>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet"/>
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:'Open Sans',sans-serif;background:#f4f6fa;color:#1a2040;font-size:13px;}
a{text-decoration:none;color:inherit;}

/* HEADER */
.header{background:#fff;padding:10px 24px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #dce3f0;box-shadow:0 1px 6px rgba(0,0,0,.07);position:relative;}
.h-right{display:flex;align-items:center;gap:8px;}
.lang-sw{display:flex;gap:3px;}
.lang-btn{padding:5px 11px;border-radius:4px;border:1px solid #dce3f0;background:transparent;color:#555;font-size:11.5px;font-weight:600;cursor:pointer;font-family:inherit;transition:.2s;}
.lang-btn.active{background:#1a3a6b;color:#fff;border-color:#1a3a6b;}
.lang-btn:hover:not(.active){border-color:#1a3a6b;color:#1a3a6b;}
.mon-espace-btn{background:#1a3a6b;color:#fff;border:none;padding:9px 17px;border-radius:6px;font-size:12.5px;font-weight:700;cursor:pointer;font-family:inherit;transition:.2s;}
.mon-espace-btn:hover{background:#0f2550;}
#me-drop{display:none;position:absolute;top:66px;right:24px;background:#fff;border:1px solid #dce3f0;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.1);z-index:999;min-width:200px;}
#me-drop.open{display:block;}
#me-drop a{display:block;padding:12px 16px;font-size:13px;color:#1a2040;border-bottom:1px solid #f0f0f0;transition:.2s;}
#me-drop a:last-child{border-bottom:none;}
#me-drop a:hover{background:#f0f4ff;color:#1a3a6b;}

/* TABS */
.tabs-bar{background:#1a3a6b;display:flex;align-items:stretch;}
.tab-btn{height:44px;padding:0 22px;color:rgba(255,255,255,.75);font-size:12.5px;font-weight:700;display:flex;align-items:center;gap:6px;text-decoration:none;transition:.15s;flex-shrink:0;border-right:1px solid rgba(255,255,255,.12);}
.tab-btn:hover{background:rgba(255,255,255,.1);color:#fff;}
.tab-btn.c{background:#1e3d7a;}
.tab-btn.e{background:#2856a3;}
.tab-btn.a{background:#3a6fcc;}
.search-inline{flex:1;display:flex;align-items:center;padding:0 14px;gap:8px;}
.search-inline input{border:none;background:transparent;flex:1;font-size:12.5px;color:#fff;outline:none;font-family:inherit;}
.search-inline input::placeholder{color:rgba(255,255,255,.4);}
.search-go{width:34px;height:34px;border-radius:6px;background:#e07320;color:#fff;border:none;cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center;transition:.2s;}
.search-go:hover{background:#c55f10;}

.bc{background:#fff;padding:6px 24px;border-bottom:1px solid #dce3f0;font-size:11.5px;color:#8890aa;}
.bc a{color:#1a3a6b;}

/* MAIN GRID */
.main-grid{display:grid;grid-template-columns:1fr 275px;background:#fff;}

/* HERO */
.hero-wrap{background:#fdf3ea;border-right:1px solid #dce3f0;position:relative;overflow:hidden;min-height:275px;display:flex;align-items:center;padding:32px 36px;}
.hero-slide{display:none;}
.hero-slide.active{display:flex;align-items:center;justify-content:space-between;width:100%;}
.hero-text h1{font-size:26px;font-weight:800;color:#1a2040;line-height:1.2;margin-bottom:12px;}
.hero-text h1 em{font-style:normal;color:#e07320;}
.hero-text p{font-size:13px;color:#6a6a8a;line-height:1.6;margin-bottom:20px;max-width:360px;}
.hero-cta{display:inline-flex;align-items:center;gap:7px;background:#e07320;color:#fff;padding:10px 22px;border-radius:7px;font-size:13px;font-weight:700;border:none;cursor:pointer;font-family:inherit;transition:.2s;}
.hero-cta:hover{background:#c55f10;}
.hero-cta::after{content:'→';}
.hero-deco{font-size:96px;opacity:.15;flex-shrink:0;margin-left:20px;}
.hero-nav{position:absolute;top:50%;transform:translateY(-50%);width:100%;display:flex;justify-content:space-between;padding:0 8px;pointer-events:none;}
.hero-nav-btn{width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.8);border:1px solid #e0c8a8;color:#e07320;font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;pointer-events:all;transition:.2s;}
.hero-nav-btn:hover{background:#fff;}
.hero-dots{position:absolute;bottom:10px;left:50%;transform:translateX(-50%);display:flex;gap:5px;}
.hero-dot{width:22px;height:4px;border-radius:2px;background:rgba(224,115,32,.25);cursor:pointer;transition:.3s;}
.hero-dot.active{background:#e07320;}

/* SECTORS */
.sectors-strip{display:grid;grid-template-columns:repeat(7,1fr);border-top:1px solid #dce3f0;border-right:1px solid #dce3f0;}
.sector-item{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;padding:12px 6px;cursor:pointer;transition:.2s;border-right:1px solid #eaecf5;}
.sector-item:last-child{border-right:none;}
.sector-item:hover,.sector-item.active{background:#f0f4ff;}
.s-icon{width:40px;height:40px;border-radius:10px;background:#fff;border:1.5px solid #dce3f0;display:flex;align-items:center;justify-content:center;font-size:18px;transition:.2s;box-shadow:0 1px 4px rgba(0,0,0,.06);}
.sector-item.active .s-icon,.sector-item:hover .s-icon{background:#f0f4ff;border-color:#1a3a6b;transform:scale(1.08);}
.s-lbl{font-size:10px;font-weight:600;color:#3a4a7a;text-align:center;}

/* SIDEBAR */
.sidebar{background:#fff;padding:16px;border-left:1px solid #dce3f0;}
.sb-title{font-size:13px;font-weight:700;color:#1a2040;margin-bottom:14px;padding-bottom:7px;border-bottom:2px solid #e07320;display:inline-block;}
.sf{margin-bottom:10px;}
.sf label{display:block;font-size:10px;font-weight:700;color:#8890aa;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;}
.sf input,.sf select{width:100%;padding:8px 10px;border:1.5px solid #dce3f0;border-radius:6px;font-size:12px;font-family:inherit;color:#333;background:#f8faff;outline:none;transition:.2s;}
.sf input:focus,.sf select:focus{border-color:#1a3a6b;background:#fff;}
.sf input::placeholder{color:#aab4cc;}
.btn-lancer{width:100%;padding:10px;background:#1a3a6b;color:#fff;border:none;border-radius:6px;font-size:12.5px;font-weight:700;cursor:pointer;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:6px;transition:.2s;margin-top:4px;}
.btn-lancer:hover{background:#0f2550;}

/* BOTTOM 2 COLS */
.bottom-section{display:grid;grid-template-columns:1fr 1fr;border-top:2px solid #1a3a6b;background:#fff;}
.offres-col{border-right:1px solid #eaecf5;}
.col-head{display:flex;align-items:center;justify-content:space-between;padding:10px 14px;background:#f8faff;border-bottom:2px solid #1a3a6b;}
.col-head-title{font-size:13px;font-weight:800;color:#1a2040;display:flex;align-items:center;gap:5px;}
.col-head-title::before{content:'';width:3px;height:12px;background:#e07320;border-radius:2px;display:block;}
.col-head a{font-size:11px;color:#e07320;font-weight:600;}
.offer-row{display:flex;align-items:center;justify-content:space-between;padding:11px 14px;border-bottom:1px solid #f5f6fc;cursor:pointer;transition:.15s;text-decoration:none;color:inherit;}
.offer-row:hover{background:#f8faff;}
.offer-row:hover .offer-name{color:#e07320;}
.offer-info{display:flex;flex-direction:column;gap:3px;}
.offer-name{font-size:13px;font-weight:700;color:#1a2040;transition:.15s;}
.offer-meta{display:flex;gap:10px;font-size:11px;color:#8890aa;}
.offer-icon-box{width:38px;height:38px;border-radius:9px;background:#fdf3ea;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.pub-col{}
.pub-item{padding:10px 14px;border-bottom:1px solid #f5f6fc;cursor:pointer;transition:.15s;}
.pub-item:hover{background:#f8faff;}
.pub-item p{font-size:12.5px;color:#1a2040;line-height:1.45;}
.pub-item:hover p{color:#1a3a6b;}

/* STATS SECTION */
.stats-section{background:#1e3a6e;padding:48px 32px;}
.stats-section-header{text-align:center;margin-bottom:36px;}
.stats-section-header h2{font-size:22px;font-weight:800;color:#fff;margin-bottom:6px;}
.stats-section-header p{font-size:13px;color:rgba(255,255,255,.5);}
.stats-cards{display:grid;grid-template-columns:repeat(5,1fr);gap:14px;}
.stat-card{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:12px;padding:26px 16px 20px;text-align:center;transition:all .25s;cursor:default;}
.stat-card:hover{background:rgba(255,255,255,.13);border-color:#e07320;transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,0,0,.25);}
.stat-icon{font-size:26px;margin-bottom:12px;opacity:.75;}
.stat-num{font-size:40px;font-weight:800;color:#e07320;line-height:1;margin-bottom:8px;}
.stat-lbl{font-size:10px;font-weight:700;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.8px;margin-bottom:14px;line-height:1.4;}
.stat-bar{background:rgba(255,255,255,.1);border-radius:3px;height:4px;overflow:hidden;}
.stat-fill{height:100%;background:linear-gradient(90deg,#e07320,#ff9940);border-radius:3px;}

/* FOOTER */
footer{background:#0c1f3d;color:#fff;padding:34px 28px 16px;}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:28px;margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid rgba(255,255,255,.08);}
.f-brand-name{font-size:16px;font-weight:800;margin-bottom:8px;display:block;}
.f-desc{font-size:11.5px;color:rgba(255,255,255,.4);line-height:1.7;max-width:260px;}
.f-col-title{font-size:10px;font-weight:700;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.8px;margin-bottom:12px;padding-bottom:7px;border-bottom:1px solid rgba(255,255,255,.08);}
.f-link{display:block;font-size:12.5px;color:rgba(255,255,255,.45);margin-bottom:7px;transition:.2s;}
.f-link:hover{color:#fff;padding-left:4px;}
.footer-bottom{display:flex;justify-content:space-between;font-size:11px;color:rgba(255,255,255,.25);}
.footer-bottom a{color:rgba(255,255,255,.3);}
.footer-bottom a:hover{color:#fff;}
</style>
</head>
<body>

<!-- HEADER -->
<div class="header">
  <a href="<?php echo e(url('/')); ?>">
    <img src="<?php echo e(asset('images/atct-logo.jpg')); ?>" alt="ATCT" height="54">
  </a>
  <div class="h-right">
    <div class="lang-sw">
      <button class="lang-btn active" data-lang="fr">Français</button>
      <button class="lang-btn" data-lang="en">English</button>
      <button class="lang-btn" data-lang="ar">العربية</button>
    </div>
    <button class="mon-espace-btn" id="monEspaceBtn">MON ESPACE ▾</button>
  </div>
  <div id="me-drop">
    <a href="<?php echo e(route('candidat.login')); ?>">👤 Espace Candidat</a>
    <a href="<?php echo e(route('employeur.login')); ?>">🏢 Espace Employeur</a>
    <a href="<?php echo e(route('admin.login')); ?>">⚙️ Gestionnaire</a>
  </div>
</div>

<!-- TABS -->
<div class="tabs-bar">
  <a href="<?php echo e(route('candidat.login')); ?>" class="tab-btn c">👤 Candidat</a>
  <a href="<?php echo e(route('employeur.login')); ?>" class="tab-btn e">🏢 Employeur</a>
  <a href="<?php echo e(route('admin.login')); ?>" class="tab-btn a">⚙️ Gestionnaire</a>
  <div class="search-inline">
    <input type="text" placeholder="Rechercher une offre, un poste...">
    <button class="search-go" onclick="window.location='<?php echo e(route('candidat.login')); ?>'">🔍</button>
  </div>
</div>

<div class="bc"><a href="<?php echo e(url('/')); ?>">Accueil</a></div>

<!-- MAIN GRID -->
<div class="main-grid">
  <div>
    <div class="hero-wrap">
      <div class="hero-slide active">
        <div class="hero-text">
          <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(224,115,32,.1);border:1px solid rgba(224,115,32,.3);border-radius:20px;padding:4px 12px;font-size:10px;font-weight:700;color:#c55f10;margin-bottom:14px;letter-spacing:.8px;text-transform:uppercase;">🎓 FORMATION & EMPLOI</div>
          <h1>DÉCOUVREZ VOS <em>OPPORTUNITÉS</em> PROFESSIONNELLES</h1>
          <p>Explorez des milliers d'offres d'emploi authentiques en Tunisie et à l'international.</p>
          <a href="<?php echo e(route('candidat.login')); ?>" class="hero-cta">Postuler maintenant</a>
        </div>
        <div class="hero-deco">📊</div>
      </div>
      <div class="hero-slide">
        <div class="hero-text">
          <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(224,115,32,.1);border:1px solid rgba(224,115,32,.3);border-radius:20px;padding:4px 12px;font-size:10px;font-weight:700;color:#c55f10;margin-bottom:14px;letter-spacing:.8px;text-transform:uppercase;">🏢 EMPLOYEURS</div>
          <h1>RECRUTEZ LES <em>MEILLEURS</em> TALENTS</h1>
          <p>Publiez vos offres et accédez à une base de candidats qualifiés en quelques clics.</p>
          <a href="<?php echo e(route('employeur.login')); ?>" class="hero-cta">Publier une offre</a>
        </div>
        <div class="hero-deco">🌐</div>
      </div>
      <div class="hero-slide">
        <div class="hero-text">
          <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(224,115,32,.1);border:1px solid rgba(224,115,32,.3);border-radius:20px;padding:4px 12px;font-size:10px;font-weight:700;color:#c55f10;margin-bottom:14px;letter-spacing:.8px;text-transform:uppercase;">🌍 INTERNATIONAL</div>
          <h1>OPPORTUNITÉS <em>À L'INTERNATIONAL</em></h1>
          <p>Canada, Europe, Golfe... Des centaines d'offres internationales vous attendent.</p>
          <a href="<?php echo e(route('candidat.login')); ?>" class="hero-cta">Explorer les offres</a>
        </div>
        <div class="hero-deco">🌍</div>
      </div>
      <div class="hero-slide">
        <div class="hero-text">
          <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(224,115,32,.1);border:1px solid rgba(224,115,32,.3);border-radius:20px;padding:4px 12px;font-size:10px;font-weight:700;color:#c55f10;margin-bottom:14px;letter-spacing:.8px;text-transform:uppercase;">📚 FORMATION</div>
          <h1>DÉVELOPPEZ VOS <em>COMPÉTENCES</em></h1>
          <p>Programmes de formation pour booster votre carrière et maximiser votre employabilité.</p>
          <a href="<?php echo e(route('candidat.register')); ?>" class="hero-cta">Créer mon profil</a>
        </div>
        <div class="hero-deco">🎓</div>
      </div>
      <div class="hero-nav">
        <button class="hero-nav-btn" onclick="changeSlide(-1)">‹</button>
        <button class="hero-nav-btn" onclick="changeSlide(1)">›</button>
      </div>
      <div class="hero-dots">
        <div class="hero-dot active" onclick="goTo(0)"></div>
        <div class="hero-dot" onclick="goTo(1)"></div>
        <div class="hero-dot" onclick="goTo(2)"></div>
        <div class="hero-dot" onclick="goTo(3)"></div>
      </div>
    </div>
    <div class="sectors-strip">
      <div class="sector-item active"><div class="s-icon">🌿</div><span class="s-lbl">Agriculture</span></div>
      <div class="sector-item"><div class="s-icon">🏛️</div><span class="s-lbl">Architecture</span></div>
      <div class="sector-item"><div class="s-icon">🏗️</div><span class="s-lbl">Industrie</span></div>
      <div class="sector-item"><div class="s-icon">⚡</div><span class="s-lbl">Énergie</span></div>
      <div class="sector-item"><div class="s-icon">💻</div><span class="s-lbl">IT à tech</span></div>
      <div class="sector-item"><div class="s-icon">🌊</div><span class="s-lbl">Maritime</span></div>
      <div class="sector-item"><div class="s-icon">🎓</div><span class="s-lbl">Formation</span></div>
    </div>
  </div>
  <div class="sidebar">
    <div class="sb-title">Recherche d'offres</div>
    <div class="sf"><label>Mots clés</label><input type="text" placeholder="Titre, compétence..."></div>
    <div class="sf"><label>Poste désiré</label>
      <select><option>Poste désiré</option><option>Ingénieur</option><option>Développeur</option><option>Médecin</option><option>Enseignant</option></select>
    </div>
    <div class="sf"><label>Lieu</label>
      <select><option>Lieu</option><option>Tunisie</option><option>Canada</option><option>France</option><option>Qatar</option><option>Émirats Arabes Unis</option></select>
    </div>
    <button class="btn-lancer" onclick="window.location='<?php echo e(route('candidat.login')); ?>'">🔍 Lancer la recherche</button>
  </div>
</div>

<!-- OFFRES + PUBLICATIONS -->
<div class="bottom-section">
  <div class="offres-col">
    <div class="col-head">
      <div class="col-head-title">Dernières offres</div>
      <a href="<?php echo e(route('candidat.login')); ?>">Voir tout →</a>
    </div>
    <a href="<?php echo e(route('candidat.login')); ?>" class="offer-row"><div class="offer-info"><div class="offer-name">Ingénierie</div><div class="offer-meta"><span>📍 Villes en Tunisie</span><span>👥 3 offres</span></div></div><div class="offer-icon-box">🔧</div></a>
    <a href="<?php echo e(route('candidat.login')); ?>" class="offer-row"><div class="offer-info"><div class="offer-name">Santé</div><div class="offer-meta"><span>📍 Villes en Tunisie</span><span>👥 2 offres</span></div></div><div class="offer-icon-box">🏥</div></a>
    <a href="<?php echo e(route('candidat.login')); ?>" class="offer-row"><div class="offer-info"><div class="offer-name">Éducation</div><div class="offer-meta"><span>📍 Villes en Tunisie</span><span>👥 2 offres</span></div></div><div class="offer-icon-box">🎓</div></a>
    <a href="<?php echo e(route('candidat.login')); ?>" class="offer-row"><div class="offer-info"><div class="offer-name">Logistique</div><div class="offer-meta"><span>📍 Villes en Tunisie</span><span>👥 3 offres</span></div></div><div class="offer-icon-box">🚛</div></a>
  </div>
  <div class="pub-col">
    <div class="col-head"><div class="col-head-title">Dernières Publications</div></div>
    <div class="pub-item"><p>Explorez des milliers d'offres en Tunisie et à l'international.</p></div>
    <div class="pub-item"><p>Explorez des milliers d'offres d'emploi authentiques</p></div>
    <div class="pub-item"><p>Nouvelles publications — Mise à jour 2026</p></div>
    <div class="pub-item"><p>Partenariats renforcés pour la coopération technique</p></div>
  </div>
</div>

<!-- STATS SECTION -->
<div class="stats-section">
  <div class="stats-section-header">
    <h2>Statistiques &amp; Chiffres Clés</h2>
    <p>L'ATCT en chiffres — Mise à jour 2026</p>
  </div>
  <div class="stats-cards" style="grid-template-columns:repeat(2,1fr);max-width:600px;margin:0 auto;">
    <div class="stat-card">
      <div class="stat-icon">📋</div>
      <div class="stat-num"><?php echo e($stats['offres'] ?? 0); ?></div>
      <div class="stat-lbl">Offres actives</div>
      <div class="stat-bar"><div class="stat-fill" style="width:<?php echo e(min(($stats['offres'] ?? 0) / 50 * 100, 100)); ?>%"></div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">👤</div>
      <div class="stat-num"><?php echo e($stats['candidats'] ?? 0); ?></div>
      <div class="stat-lbl">Candidats inscrits</div>
      <div class="stat-bar"><div class="stat-fill" style="width:<?php echo e(min(($stats['candidats'] ?? 0) / 1000 * 100, 100)); ?>%"></div></div>
    </div>
  </div>
</div>

<!-- FOOTER — CORRIGÉ : tous les href="#" remplacés par les vraies routes -->
<footer>
  <div class="footer-grid">
    <div>
      <span class="f-brand-name">🏛️ ATCT</span>
      <p class="f-desc">Agence Tunisienne de Coopération Technique — Connectant les talents tunisiens aux meilleures opportunités en Tunisie et à l'international.</p>
    </div>
    <div>
      <div class="f-col-title">Candidats</div>
      <a href="<?php echo e(route('candidat.register')); ?>" class="f-link">Créer un compte</a>
      <a href="<?php echo e(route('candidat.login')); ?>" class="f-link">Se connecter</a>
      <a href="<?php echo e(route('candidat.login')); ?>" class="f-link">Chercher une offre</a>
    </div>
    <div>
      <div class="f-col-title">Employeur</div>
      <a href="<?php echo e(route('employeur.login')); ?>" class="f-link">Publier une offre</a>
      <a href="<?php echo e(route('employeur.login')); ?>" class="f-link">Gérer mes offres</a>
      <a href="<?php echo e(route('employeur.login')); ?>" class="f-link">Voir les candidats</a>
    </div>
    <div>
      <div class="f-col-title">Liens utiles</div>
      <a href="<?php echo e(route('admin.login')); ?>" class="f-link">Gestionnaire</a>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 ATCT — Tous droits réservés</span>
    <span><a href="<?php echo e(url('/politique-confidentialite')); ?>">Politique de confidentialité</a> — <a href="<?php echo e(url('/cgu')); ?>">CGU</a></span>
  </div>
</footer>

<script>
let cur=0;
const slides=document.querySelectorAll('.hero-slide');
const dots=document.querySelectorAll('.hero-dot');
let timer;
function goTo(n){slides[cur].classList.remove('active');dots[cur].classList.remove('active');cur=(n+slides.length)%slides.length;slides[cur].classList.add('active');dots[cur].classList.add('active');}
function changeSlide(d){clearInterval(timer);goTo(cur+d);autoPlay();}
function autoPlay(){timer=setInterval(()=>goTo(cur+1),4500);}
autoPlay();
document.querySelectorAll('.sector-item').forEach(s=>{s.addEventListener('click',function(){document.querySelectorAll('.sector-item').forEach(x=>x.classList.remove('active'));this.classList.add('active');});});

const translations = {
  fr: {
    monEspace: 'MON ESPACE ▾',
    meCandidat: '👤 Espace Candidat', meEmployeur: '🏢 Espace Employeur', meAdmin: '⚙️ Gestionnaire',
    search: 'Rechercher une offre, un poste...',
    lancer: '🔍 Lancer la recherche',
    accueil: 'Accueil',
    tabC: '👤 Candidat', tabE: '🏢 Employeur', tabA: '⚙️ Gestionnaire',
    badge0: '🎓 FORMATION & EMPLOI', h1_0: 'DÉCOUVREZ VOS <em>OPPORTUNITÉS</em> PROFESSIONNELLES', p0: "Explorez des milliers d'offres d'emploi authentiques en Tunisie et à l'international.", cta0: 'Postuler maintenant',
    badge1: '🏢 EMPLOYEURS', h1_1: 'RECRUTEZ LES <em>MEILLEURS</em> TALENTS', p1: "Publiez vos offres et accédez à une base de candidats qualifiés en quelques clics.", cta1: 'Publier une offre',
    badge2: '🌍 INTERNATIONAL', h1_2: "OPPORTUNITÉS <em>À L'INTERNATIONAL</em>", p2: "Canada, Europe, Golfe... Des centaines d'offres internationales vous attendent.", cta2: 'Explorer les offres',
    badge3: '📚 FORMATION', h1_3: 'DÉVELOPPEZ VOS <em>COMPÉTENCES</em>', p3: "Programmes de formation pour booster votre carrière.", cta3: 'Créer mon profil',
    sectors: ['Agriculture','Architecture','Industrie','Énergie','IT à tech','Maritime','Formation'],
    sbTitle: "Recherche d'offres", motsCles: 'Mots clés', motsClesP: 'Titre, compétence...', poste: 'Poste désiré', lieu: 'Lieu',
    offresTitle: 'Dernières offres', voirTout: 'Voir tout →',
    pubTitle: 'Dernières Publications',
    pub1: "Explorez des milliers d'offres en Tunisie et à l'international.",
    pub2: "Explorez des milliers d'offres d'emploi authentiques",
    pub3: "Nouvelles publications — Mise à jour 2026",
    pub4: "Partenariats renforcés pour la coopération technique",
    statsTitle: 'Statistiques & Chiffres Clés', statsSub: "L'ATCT en chiffres — Mise à jour 2026",
    offresLbl: 'Offres actives', candidatsLbl: 'Candidats inscrits',
    fDesc: "Agence Tunisienne de Coopération Technique — Connectant les talents tunisiens aux meilleures opportunités.",
    fCol1: 'Candidats', fLink1a: 'Créer un compte', fLink1b: 'Se connecter', fLink1c: 'Chercher une offre',
    fCol2: 'Employeur', fLink2a: 'Publier une offre', fLink2b: 'Gérer mes offres', fLink2c: 'Voir les candidats',
    fCol3: 'Liens utiles', fLink3a: 'Gestionnaire',
    fCopy: '© 2026 ATCT — Tous droits réservés', fPrivacy: 'Politique de confidentialité', fCgu: 'CGU',
  },
  en: {
    monEspace: 'MY SPACE ▾',
    meCandidat: '👤 Candidate Space', meEmployeur: '🏢 Employer Space', meAdmin: '⚙️ Administration',
    search: 'Search for a job offer, position...',
    lancer: '🔍 Search',
    accueil: 'Home',
    tabC: '👤 Candidate', tabE: '🏢 Employer', tabA: '⚙️ Administration',
    badge0: '🎓 TRAINING & EMPLOYMENT', h1_0: 'DISCOVER YOUR <em>PROFESSIONAL OPPORTUNITIES</em>', p0: "Explore thousands of authentic job offers in Tunisia and internationally.", cta0: 'Apply now',
    badge1: '🏢 EMPLOYERS', h1_1: 'RECRUIT THE <em>BEST</em> TALENT', p1: "Post your offers and access a pool of qualified candidates in just a few clicks.", cta1: 'Post an offer',
    badge2: '🌍 INTERNATIONAL', h1_2: "<em>INTERNATIONAL</em> OPPORTUNITIES", p2: "Canada, Europe, Gulf... Hundreds of international offers await you.", cta2: 'Explore offers',
    badge3: '📚 TRAINING', h1_3: 'DEVELOP YOUR <em>SKILLS</em>', p3: "Training programs to boost your career.", cta3: 'Create my profile',
    sectors: ['Agriculture','Architecture','Industry','Energy','IT & Tech','Maritime','Training'],
    sbTitle: "Job Search", motsCles: 'Keywords', motsClesP: 'Title, skill...', poste: 'Desired position', lieu: 'Location',
    offresTitle: 'Latest offers', voirTout: 'See all →',
    pubTitle: 'Latest Publications',
    pub1: "Explore thousands of offers in Tunisia and internationally.",
    pub2: "Explore thousands of authentic job offers",
    pub3: "New publications — Updated 2026",
    pub4: "Strengthened partnerships for technical cooperation",
    statsTitle: 'Statistics & Key Figures', statsSub: 'ATCT in numbers — Updated 2026',
    offresLbl: 'Active offers', candidatsLbl: 'Registered candidates',
    fDesc: "Tunisian Agency for Technical Cooperation — Connecting Tunisian talent with the best opportunities.",
    fCol1: 'Candidates', fLink1a: 'Create account', fLink1b: 'Sign in', fLink1c: 'Search offer',
    fCol2: 'Employer', fLink2a: 'Post an offer', fLink2b: 'Manage offers', fLink2c: 'View candidates',
    fCol3: 'Useful links', fLink3a: 'Administration',
    fCopy: '© 2026 ATCT — All rights reserved', fPrivacy: 'Privacy policy', fCgu: 'Terms',
  },
  ar: {
    monEspace: 'فضائي ▾',
    meCandidat: '👤 فضاء المترشح', meEmployeur: '🏢 فضاء صاحب العمل', meAdmin: '⚙️ الإدارة',
    search: 'ابحث عن عرض عمل أو منصب...',
    lancer: '🔍 ابحث',
    accueil: 'الرئيسية',
    tabC: '👤 مترشح', tabE: '🏢 صاحب عمل', tabA: '⚙️ الإدارة',
    badge0: '🎓 التكوين والتشغيل', h1_0: 'اكتشف <em>فرصك المهنية</em>', p0: "استعرض آلاف عروض العمل الحقيقية في تونس وعلى المستوى الدولي.", cta0: 'تقدّم الآن',
    badge1: '🏢 أصحاب العمل', h1_1: 'وظّف <em>أفضل</em> الكفاءات', p1: "انشر عروضك وتوصل بقاعدة مترشحين مؤهلين في بضع نقرات.", cta1: 'نشر عرض',
    badge2: '🌍 دولي', h1_2: "فرص <em>دولية</em>", p2: "كندا، أوروبا، الخليج... مئات العروض الدولية بانتظارك.", cta2: 'استعرض العروض',
    badge3: '📚 تكوين', h1_3: 'طوّر <em>مهاراتك</em>', p3: "برامج تكوين لتعزيز مسيرتك المهنية.", cta3: 'إنشاء ملفي',
    sectors: ['الفلاحة','الهندسة المعمارية','الصناعة','الطاقة','تكنولوجيا','البحرية','التكوين'],
    sbTitle: "البحث عن عروض", motsCles: 'كلمات مفتاحية', motsClesP: 'المسمى الوظيفي، الكفاءة...', poste: 'المنصب المطلوب', lieu: 'المكان',
    offresTitle: 'آخر العروض', voirTout: 'مشاهدة الكل ←',
    pubTitle: 'آخر المنشورات',
    pub1: "استعرض آلاف العروض في تونس وعلى المستوى الدولي.",
    pub2: "استعرض آلاف عروض العمل الحقيقية",
    pub3: "منشورات جديدة — تحديث 2026",
    pub4: "شراكات معززة للتعاون التقني",
    statsTitle: 'الإحصائيات والأرقام الرئيسية', statsSub: 'الوكالة في أرقام — تحديث 2026',
    offresLbl: 'العروض النشطة', candidatsLbl: 'المترشحون المسجلون',
    fDesc: "الوكالة التونسية للتعاون التقني — ربط الكفاءات التونسية بأفضل الفرص في تونس وخارجها.",
    fCol1: 'المترشحون', fLink1a: 'إنشاء حساب', fLink1b: 'تسجيل الدخول', fLink1c: 'البحث عن عرض',
    fCol2: 'صاحب العمل', fLink2a: 'نشر عرض', fLink2b: 'إدارة عروضي', fLink2c: 'مشاهدة المترشحين',
    fCol3: 'روابط مفيدة', fLink3a: 'الإدارة',
    fCopy: '© 2026 ATCT — جميع الحقوق محفوظة', fPrivacy: 'سياسة الخصوصية', fCgu: 'الشروط العامة',
  }
};

function applyLang(lang) {
  const tr = translations[lang];
  document.documentElement.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');
  document.documentElement.setAttribute('lang', lang);
  document.body.style.fontFamily = lang === 'ar' ? "Arial, sans-serif" : "'Open Sans', sans-serif";

  document.getElementById('monEspaceBtn').textContent = tr.monEspace;
  const meLinks = document.querySelectorAll('#me-drop a');
  if (meLinks[0]) meLinks[0].innerHTML = tr.meCandidat;
  if (meLinks[1]) meLinks[1].innerHTML = tr.meEmployeur;
  if (meLinks[2]) meLinks[2].innerHTML = tr.meAdmin;

  document.querySelectorAll('.tab-btn')[0].innerHTML = tr.tabC;
  document.querySelectorAll('.tab-btn')[1].innerHTML = tr.tabE;
  document.querySelectorAll('.tab-btn')[2].innerHTML = tr.tabA;
  document.querySelector('.search-inline input').placeholder = tr.search;
  document.querySelector('.bc').innerHTML = `<a href="/">${tr.accueil}</a>`;

  const slides = document.querySelectorAll('.hero-slide');
  [[0,'badge0','h1_0','p0','cta0'],[1,'badge1','h1_1','p1','cta1'],[2,'badge2','h1_2','p2','cta2'],[3,'badge3','h1_3','p3','cta3']].forEach(([i,b,h,p,c]) => {
    if (!slides[i]) return;
    const badge = slides[i].querySelector('div[style*="border-radius:20px"]');
    const h1 = slides[i].querySelector('h1');
    const para = slides[i].querySelector('p');
    const cta = slides[i].querySelector('.hero-cta');
    if (badge) badge.textContent = tr[b];
    if (h1) h1.innerHTML = tr[h];
    if (para) para.textContent = tr[p];
    if (cta) cta.innerHTML = tr[c] + ' <span style="margin-left:4px">→</span>';
  });

  document.querySelectorAll('.s-lbl').forEach((el, i) => { if (tr.sectors[i]) el.textContent = tr.sectors[i]; });

  document.querySelector('.sb-title').textContent = tr.sbTitle;
  const labels = document.querySelectorAll('.sf label');
  if (labels[0]) labels[0].textContent = tr.motsCles;
  if (labels[1]) labels[1].textContent = tr.poste;
  if (labels[2]) labels[2].textContent = tr.lieu;
  const inp = document.querySelector('.sf input');
  if (inp) inp.placeholder = tr.motsClesP;
  document.querySelector('.btn-lancer').textContent = tr.lancer;

  const colHeads = document.querySelectorAll('.col-head-title');
  if (colHeads[0]) colHeads[0].innerHTML = `<span style="width:3px;height:12px;background:#e07320;border-radius:2px;display:inline-block;margin-right:6px"></span>${tr.offresTitle}`;
  if (colHeads[1]) colHeads[1].innerHTML = `<span style="width:3px;height:12px;background:#e07320;border-radius:2px;display:inline-block;margin-right:6px"></span>${tr.pubTitle}`;
  const voirToutEl = document.querySelector('.col-head a');
  if (voirToutEl) voirToutEl.textContent = tr.voirTout;

  const pubs = document.querySelectorAll('.pub-item p');
  if (pubs[0]) pubs[0].textContent = tr.pub1;
  if (pubs[1]) pubs[1].textContent = tr.pub2;
  if (pubs[2]) pubs[2].textContent = tr.pub3;
  if (pubs[3]) pubs[3].textContent = tr.pub4;

  document.querySelector('.stats-section-header h2').textContent = tr.statsTitle;
  document.querySelector('.stats-section-header p').textContent = tr.statsSub;
  const lbls = document.querySelectorAll('.stat-lbl');
  if (lbls[0]) lbls[0].textContent = tr.offresLbl;
  if (lbls[1]) lbls[1].textContent = tr.candidatsLbl;

  document.querySelector('.f-desc').textContent = tr.fDesc;
  const fCols = document.querySelectorAll('.f-col-title');
  if (fCols[0]) fCols[0].textContent = tr.fCol1;
  if (fCols[1]) fCols[1].textContent = tr.fCol2;
  if (fCols[2]) fCols[2].textContent = tr.fCol3;
  const fLinks = document.querySelectorAll('.f-link');
  const fArr = [tr.fLink1a,tr.fLink1b,tr.fLink1c,tr.fLink2a,tr.fLink2b,tr.fLink2c,tr.fLink3a];
  fLinks.forEach((el,i) => { if (fArr[i]) el.textContent = fArr[i]; });
  const fBottom = document.querySelectorAll('.footer-bottom span');
  if (fBottom[0]) fBottom[0].textContent = tr.fCopy;
  if (fBottom[1]) fBottom[1].innerHTML = `<a href="#">${tr.fPrivacy}</a> — <a href="#">${tr.fCgu}</a>`;
}

document.querySelectorAll('.lang-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.lang-btn').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    applyLang(this.dataset.lang);
  });
});

document.getElementById('monEspaceBtn').addEventListener('click', function(e) {
  e.stopPropagation();
  document.getElementById('me-drop').classList.toggle('open');
});
document.addEventListener('click', function() {
  document.getElementById('me-drop').classList.remove('open');
});
</script>
</body>
</html>
<?php /**PATH C:\wamp64\www\bi\resources\views/welcome.blade.php ENDPATH**/ ?>