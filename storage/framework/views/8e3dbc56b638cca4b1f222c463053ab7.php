<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SwiftDrop – Plateforme de Livraison</title>
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800;900&family=Barlow+Condensed:wght@700;800;900&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    :root {
      --orange: #FF4500;
      --orange-light: #FF6A33;
      --bg: #FFFFFF;
      --bg-2: #F7F7F8;
      --bg-3: #EFEFEF;
      --bg-4: #E8E8E8;
      --border: #DEDEDE;
      --text: #1A1A1A;
      --text-muted: #777;
      --white: #ffffff;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'Barlow', sans-serif;
      overflow-x: hidden;
    }

    nav {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 100;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 60px;
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
      box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    }
    .logo {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 28px; font-weight: 900;
      color: var(--text); text-decoration: none;
      letter-spacing: -0.5px;
    }
    .logo span { color: var(--orange); }
    .nav-links { display: flex; gap: 36px; list-style: none; }
    .nav-links a {
      color: var(--text-muted); text-decoration: none;
      font-weight: 500; font-size: 15px; transition: color .2s;
    }
    .nav-links a:hover { color: var(--text); }
    .nav-cta {
      background: var(--orange); color: var(--white) !important;
      padding: 10px 22px; border-radius: 8px;
      font-weight: 700 !important; font-size: 14px !important;
      transition: background .2s !important;
    }
    .nav-cta:hover { background: var(--orange-light) !important; color: #fff !important; }

    
    .hero {
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
      flex-direction: column; text-align: center;
      padding: 120px 20px 80px;
      position: relative; overflow: hidden;
      background: linear-gradient(160deg, #fff 60%, #FFF0EB 100%);
    }
    .hero::before {
      content: '';
      position: absolute; top: -200px; left: 50%;
      transform: translateX(-50%);
      width: 800px; height: 800px;
      background: radial-gradient(circle, rgba(255,69,0,0.07) 0%, transparent 70%);
      pointer-events: none;
    }
    .hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(255,69,0,0.08);
      border: 1px solid rgba(255,69,0,0.25);
      color: var(--orange); padding: 8px 18px; border-radius: 99px;
      font-size: 13px; font-weight: 600; letter-spacing: .5px;
      margin-bottom: 28px; animation: fadeDown .6s ease both;
    }
    .hero h1 {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: clamp(52px, 8vw, 100px); font-weight: 900;
      line-height: 1; letter-spacing: -2px; color: var(--text);
      margin-bottom: 24px; animation: fadeDown .7s .1s ease both;
    }
    .hero h1 span { color: var(--orange); }
    .hero p {
      font-size: 18px; color: var(--text-muted);
      max-width: 520px; line-height: 1.7; margin-bottom: 56px;
      animation: fadeDown .7s .2s ease both;
    }
    .hero-stats {
      display: flex; gap: 60px; margin-bottom: 60px;
      animation: fadeDown .7s .3s ease both;
    }
    .stat { text-align: center; }
    .stat-num {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 42px; font-weight: 900; color: var(--orange); line-height: 1;
    }
    .stat-label {
      font-size: 12px; color: var(--text-muted); font-weight: 600;
      letter-spacing: 1px; text-transform: uppercase; margin-top: 4px;
    }
    .portals {
      display: flex; gap: 16px; flex-wrap: wrap; justify-content: center;
      animation: fadeDown .7s .4s ease both;
    }
    .portal-btn {
      display: flex; align-items: center; gap: 12px;
      padding: 18px 32px; border-radius: 14px;
      font-family: 'Barlow', sans-serif; font-size: 15px; font-weight: 700;
      cursor: pointer; text-decoration: none; border: none;
      transition: transform .2s, box-shadow .2s;
      position: relative; overflow: hidden;
    }
    .portal-btn:hover { transform: translateY(-3px); box-shadow: 0 12px 36px rgba(0,0,0,0.12); }
    .portal-icon {
      width: 42px; height: 42px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center; font-size: 18px;
    }
    .portal-text { text-align: left; }
    .portal-title { display: block; font-size: 15px; font-weight: 700; }
    .portal-sub { display: block; font-size: 12px; font-weight: 500; opacity: .7; margin-top: 1px; }
    .btn-commercant { background: var(--orange); color: var(--white); box-shadow: 0 4px 24px rgba(255,69,0,0.25); }
    .btn-commercant .portal-icon { background: rgba(255,255,255,0.2); color: #fff; }
    .btn-livreur { background: var(--bg-3); color: var(--text); border: 1px solid var(--border); }
    .btn-livreur .portal-icon { background: rgba(96,165,250,0.12); color: #2563eb; }
    .btn-admin { background: var(--bg-3); color: var(--text); border: 1px solid var(--border); }
    .btn-admin .portal-icon { background: rgba(167,139,250,0.12); color: #7c3aed; }
    .floating-badge {
      position: absolute; display: flex; align-items: center; gap: 8px;
      background: var(--white); border: 1px solid var(--border);
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      padding: 10px 16px; border-radius: 10px;
      font-size: 13px; font-weight: 600; color: var(--text);
      animation: float 3s ease-in-out infinite; pointer-events: none;
    }
    .badge-dot { width: 8px; height: 8px; border-radius: 50%; }
    .dot-green { background: #22c55e; box-shadow: 0 0 8px #22c55e; }
    .dot-orange { background: var(--orange); box-shadow: 0 0 8px var(--orange); }
    .dot-blue { background: #60a5fa; box-shadow: 0 0 8px #60a5fa; }
    .fb1 { top: 18%; left: 5%; animation-delay: 0s; }
    .fb2 { top: 30%; right: 4%; animation-delay: 1s; }
    .fb3 { bottom: 28%; left: 3%; animation-delay: .5s; }
    @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }

    section { padding: 100px 60px; }
    .section-tag {
      display: inline-flex; align-items: center; gap: 8px;
      color: var(--orange); font-size: 12px; font-weight: 700;
      letter-spacing: 2px; text-transform: uppercase; margin-bottom: 14px;
    }
    .section-tag::before { content: ''; display: block; width: 20px; height: 2px; background: var(--orange); }
    .section-title {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: clamp(34px, 5vw, 54px); font-weight: 900;
      color: var(--text); line-height: 1.05; letter-spacing: -1px; margin-bottom: 16px;
    }
    .section-title span { color: var(--orange); }
    .section-sub { font-size: 16px; color: var(--text-muted); max-width: 480px; line-height: 1.7; }
    .divider { width: 40px; height: 3px; background: var(--orange); margin: 14px 0; }

    #services { background: var(--bg-2); }
    .services-grid {
      display: grid; grid-template-columns: repeat(3, 1fr);
      gap: 20px; margin-top: 56px;
    }
    .service-card {
      background: var(--white); border: 1px solid var(--border);
      border-radius: 16px; padding: 36px 30px;
      transition: border-color .3s, transform .3s, box-shadow .3s;
      position: relative; overflow: hidden;
    }
    .service-card::before {
      content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
      background: var(--orange); transform: scaleX(0);
      transition: transform .3s; transform-origin: left;
    }
    .service-card:hover { border-color: rgba(255,69,0,0.3); transform: translateY(-4px); box-shadow: 0 12px 32px rgba(255,69,0,0.08); }
    .service-card:hover::before { transform: scaleX(1); }
    .service-card:nth-child(4) { grid-column: 2; }
    .service-icon {
      width: 56px; height: 56px; background: rgba(255,69,0,0.08);
      border-radius: 14px; display: flex; align-items: center; justify-content: center;
      font-size: 24px; color: var(--orange); margin-bottom: 20px;
    }
    .service-card h3 { font-size: 18px; font-weight: 700; color: var(--text); margin-bottom: 12px; }
    .service-card p { font-size: 14px; color: var(--text-muted); line-height: 1.7; }

    #tarifs { background: var(--bg); }
    .tarifs-header {
      display: flex; justify-content: space-between;
      align-items: flex-end; flex-wrap: wrap; gap: 20px; margin-bottom: 48px;
    }
    .search-bar {
      display: flex; align-items: center;
      background: var(--white); border: 1px solid var(--border);
      border-radius: 10px; padding: 12px 18px; gap: 10px; width: 280px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .search-bar i { color: var(--text-muted); }
    .search-bar input {
      background: none; border: none; outline: none;
      color: var(--text); font-family: 'Barlow', sans-serif; font-size: 14px; width: 100%;
    }
    .search-bar input::placeholder { color: var(--text-muted); }
    .tarifs-table-wrap { border-radius: 16px; overflow: hidden; border: 1px solid var(--border); box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    table { width: 100%; border-collapse: collapse; }
    thead { background: var(--bg-2); }
    thead th {
      text-align: left; padding: 16px 24px; font-size: 12px;
      font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--text-muted);
    }
    tbody tr { border-top: 1px solid var(--border); transition: background .2s; background: #fff; }
    tbody tr:hover { background: var(--bg-2); }
    tbody td { padding: 16px 24px; font-size: 15px; color: var(--text); }
    tbody td:first-child { font-weight: 600; color: var(--text); }
    .price { font-weight: 700; color: var(--orange) !important; font-size: 16px !important; }
    .badge-region {
      display: inline-block; background: rgba(255,69,0,0.08);
      color: var(--orange); padding: 3px 10px; border-radius: 99px;
      font-size: 12px; font-weight: 600; border: 1px solid rgba(255,69,0,0.2);
    }

    #contact { background: var(--bg-2); }
    .contact-info-grid {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 24px; max-width: 900px; margin: 0 auto 60px;
    }
    .contact-info-card {
      background: var(--orange); border-radius: 16px; padding: 40px;
      box-shadow: 0 8px 32px rgba(255,69,0,0.2);
    }
    .contact-info-card h3 {
      font-size: 22px; font-weight: 800; color: #fff; margin-bottom: 16px;
    }
    .contact-info-card p {
      color: rgba(255,255,255,0.85); font-size: 14px; line-height: 1.7; margin-bottom: 20px;
    }
    .contact-info-value {
      background: rgba(255,255,255,0.2); border-radius: 10px;
      padding: 14px 20px; color: #fff; font-weight: 600; font-size: 15px;
    }
    .contact-form-wrap { max-width: 900px; margin: 0 auto 60px; }
    .contact-form-title {
      text-align: center;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 36px; font-weight: 900; color: var(--text); margin-bottom: 8px;
    }
    .contact-form-sub {
      text-align: center; color: var(--orange);
      font-size: 22px; font-weight: 700; margin-bottom: 40px;
    }
    .contact-form-grid {
      display: grid; grid-template-columns: 1fr 1fr; gap: 24px;
    }
    .contact-input {
      background: var(--white); border: 1px solid var(--border);
      color: var(--text); padding: 16px 20px; border-radius: 10px;
      font-size: 15px; font-family: 'Barlow', sans-serif;
      outline: none; width: 100%; margin-bottom: 16px;
      transition: border-color .2s; box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .contact-input:focus { border-color: var(--orange); }
    .contact-input::placeholder { color: var(--text-muted); }
    textarea.contact-input { resize: vertical; min-height: 160px; margin-bottom: 16px; }
    .contact-btn {
      background: var(--orange); color: #fff; border: none;
      padding: 16px; border-radius: 10px; font-size: 16px;
      font-weight: 700; cursor: pointer; letter-spacing: 1px;
      width: 100%; transition: background .2s;
    }
    .contact-btn:hover { background: var(--orange-light); }
    .map-wrap {
      max-width: 900px; margin: 0 auto;
      border-radius: 16px; overflow: hidden; border: 1px solid var(--border);
      box-shadow: 0 4px 20px rgba(0,0,0,0.07);
    }

    footer { background: var(--bg-2); border-top: 1px solid var(--border); padding: 64px 60px 32px; }
    .footer-top { display: grid; grid-template-columns: 1.6fr 1fr 1.2fr; gap: 48px; margin-bottom: 48px; }
    .footer-logo {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 26px; font-weight: 900; color: var(--text);
      text-decoration: none; display: block; margin-bottom: 16px;
    }
    .footer-logo span { color: var(--orange); }
    .footer-desc { font-size: 14px; color: var(--text-muted); line-height: 1.75; margin-bottom: 24px; }
    .footer-socials { display: flex; gap: 12px; }
    .social-btn {
      width: 38px; height: 38px; border-radius: 9px;
      background: var(--white); border: 1px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      color: var(--text-muted); text-decoration: none; font-size: 15px; transition: all .2s;
    }
    .social-btn:hover { background: var(--orange); border-color: var(--orange); color: var(--white); }
    .footer-col h4 {
      font-size: 13px; font-weight: 700; letter-spacing: 1.5px;
      text-transform: uppercase; color: var(--orange); margin-bottom: 20px;
    }
    .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 12px; }
    .footer-col ul a { color: var(--text-muted); text-decoration: none; font-size: 14px; transition: color .2s; }
    .footer-col ul a:hover { color: var(--text); }
    .contact-item { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 16px; font-size: 14px; }
    .contact-item i { color: var(--orange); margin-top: 3px; width: 16px; flex-shrink: 0; }
    .contact-item span { color: var(--text-muted); line-height: 1.5; }
    .footer-bottom {
      border-top: 1px solid var(--border); padding-top: 24px;
      display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;
    }
    .footer-bottom p { font-size: 13px; color: var(--text-muted); }
    .footer-bottom span { color: var(--orange); }

    @keyframes fadeDown {
      from { opacity: 0; transform: translateY(-20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .reveal { opacity: 0; transform: translateY(30px); transition: opacity .6s ease, transform .6s ease; }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    @media (max-width: 900px) {
      nav { padding: 16px 24px; }
      .nav-links { display: none; }
      section { padding: 70px 24px; }
      .services-grid { grid-template-columns: 1fr; }
      .service-card:nth-child(4) { grid-column: 1; }
      .contact-info-grid, .contact-form-grid { grid-template-columns: 1fr; }
      .footer-top { grid-template-columns: 1fr; }
      footer { padding: 48px 24px 24px; }
      .hero-stats { gap: 32px; }
      .floating-badge { display: none; }
    }
  </style>
</head>
<body>

<nav>
  <a href="/" class="logo">Swift<span>Drop</span></a>
  <ul class="nav-links">
    <li><a href="#services">Services</a></li>
    <li><a href="#tarifs">Tarifs</a></li>
    <li><a href="#contact">Contact</a></li>
    <li><a href="<?php echo e(route('login')); ?>" class="nav-cta">Connexion</a></li>
  </ul>
</nav>

<section class="hero">
  <div class="floating-badge fb1"><div class="badge-dot dot-green"></div> Livraison à Casablanca ✓</div>
  <div class="floating-badge fb2"><div class="badge-dot dot-orange"></div> En route vers Marrakech...</div>
  <div class="floating-badge fb3"><div class="badge-dot dot-blue"></div> +1 200 commerçants actifs</div>

  <div class="hero-badge"><i class="fas fa-bolt"></i> Plateforme de livraison express</div>
  <h1>Livraison <span>rapide</span><br/>partout au Maroc</h1>
  <p>Gérez vos expéditions, suivez vos colis en temps réel et offrez à vos clients la meilleure expérience de livraison.</p>

  <div class="hero-stats">
    <div class="stat"><div class="stat-num">98%</div><div class="stat-label">Livraisons</div></div>
    <div class="stat"><div class="stat-num">24h</div><div class="stat-label">Délai moyen</div></div>
    <div class="stat"><div class="stat-num">500+</div><div class="stat-label">Villes</div></div>
  </div>

  <div class="portals">
    <a href="<?php echo e(route('login')); ?>" class="portal-btn btn-commercant">
      <div class="portal-icon"><i class="fas fa-store"></i></div>
      <div class="portal-text"><span class="portal-title">Espace Commerçant</span><span class="portal-sub">Gérez vos commandes</span></div>
    </a>
    <a href="<?php echo e(route('login')); ?>" class="portal-btn btn-livreur">
      <div class="portal-icon"><i class="fas fa-motorcycle"></i></div>
      <div class="portal-text"><span class="portal-title">Espace Livreur</span><span class="portal-sub">Gérez vos livraisons</span></div>
    </a>
    <a href="<?php echo e(route('login')); ?>" class="portal-btn btn-admin">
      <div class="portal-icon"><i class="fas fa-shield-halved"></i></div>
      <div class="portal-text"><span class="portal-title">Espace Admin</span><span class="portal-sub">Tableau de bord global</span></div>
    </a>
  </div>
</section>

<section id="services">
  <div class="reveal">
    <div class="section-tag">Ce que nous offrons</div>
    <h2 class="section-title">Nos <span>Services</span></h2>
    <div class="divider"></div>
    <p class="section-sub">Une solution complète pour gérer vos envois du début à la fin.</p>
  </div>
  <div class="services-grid">
    <div class="service-card reveal">
      <div class="service-icon"><i class="fas fa-boxes-stacked"></i></div>
      <h3>Stockage des colis</h3>
      <p>Nous mettons à votre disposition un service de garde pour les colis annulés ou retournés, afin de les conserver en toute sécurité jusqu'à leur réexpédition vers de nouveaux destinataires.</p>
    </div>
    <div class="service-card reveal">
      <div class="service-icon"><i class="fas fa-cart-flatbed"></i></div>
      <h3>Ramassage</h3>
      <p>Nous assurons une collecte journalière, que ce soit depuis vos locaux ou directement chez votre fournisseur.</p>
    </div>
    <div class="service-card reveal">
      <div class="service-icon"><i class="fas fa-truck-fast"></i></div>
      <h3>Livraison</h3>
      <p>Forts de notre maîtrise du terrain, nos livreurs collectent vos colis et les remettent en mains propres à vos clients dans plusieurs villes du royaume.</p>
    </div>
    <div class="service-card reveal">
      <div class="service-icon"><i class="fas fa-phone-volume"></i></div>
      <h3>Confirmation</h3>
      <p>Nous assurons la vérification et la confirmation de chaque livraison, avec un retour d'information fiable pour garantir un suivi clair et transparent.</p>
    </div>
  </div>
</section>

<section id="tarifs">
  <div class="tarifs-header">
    <div class="reveal">
      <div class="section-tag">Nos prix</div>
      <h2 class="section-title">Découvrez nos <span>Tarifs</span></h2>
      <div class="divider"></div>
      <p class="section-sub">Des tarifs compétitifs pour toutes les villes du Maroc.</p>
    </div>
    <div class="search-bar reveal">
      <i class="fas fa-search"></i>
      <input type="text" placeholder="Rechercher une ville..." id="searchInput" />
    </div>
  </div>
  <div class="tarifs-table-wrap reveal">
    <table id="tarifsTable">
      <thead>
        <tr>
          <th>Ville</th><th>Région</th><th>Prix de livraison</th><th>Délai estimé</th>
        </tr>
      </thead>
      <tbody id="tarifsBody">
        <tr><td>Casablanca</td><td><span class="badge-region">Centre</span></td><td class="price">20 DH</td><td>24h</td></tr>
        <tr><td>Rabat</td><td><span class="badge-region">Centre</span></td><td class="price">30 DH</td><td>24h</td></tr>
        <tr><td>Fès</td><td><span class="badge-region">Nord</span></td><td class="price">35 DH</td><td>24–48h</td></tr>
        <tr><td>Marrakech</td><td><span class="badge-region">Sud</span></td><td class="price">35 DH</td><td>24–48h</td></tr>
        <tr><td>Tanger</td><td><span class="badge-region">Nord</span></td><td class="price">35 DH</td><td>24–48h</td></tr>
        <tr><td>Agadir</td><td><span class="badge-region">Sud</span></td><td class="price">40 DH</td><td>48h</td></tr>
        <tr><td>Meknès</td><td><span class="badge-region">Nord</span></td><td class="price">35 DH</td><td>24–48h</td></tr>
        <tr><td>Oujda</td><td><span class="badge-region">Est</span></td><td class="price">40 DH</td><td>48h</td></tr>
        <tr><td>Kenitra</td><td><span class="badge-region">Centre</span></td><td class="price">30 DH</td><td>24h</td></tr>
        <tr><td>Tétouan</td><td><span class="badge-region">Nord</span></td><td class="price">35 DH</td><td>48h</td></tr>
        <tr><td>Safi</td><td><span class="badge-region">Centre</span></td><td class="price">35 DH</td><td>48h</td></tr>
        <tr><td>El Jadida</td><td><span class="badge-region">Centre</span></td><td class="price">45DH</td><td>24–48h</td></tr>
        <tr><td>Beni Mellal</td><td><span class="badge-region">Centre</span></td><td class="price">35 DH</td><td>48h</td></tr>
        <tr><td>Nador</td><td><span class="badge-region">Est</span></td><td class="price">45 DH</td><td>48–72h</td></tr>
        <tr><td>Settat</td><td><span class="badge-region">Centre</span></td><td class="price">30 DH</td><td>24–48h</td></tr>
        <tr><td>Khouribga</td><td><span class="badge-region">Centre</span></td><td class="price">45 DH</td><td>48h</td></tr>
        <tr><td>Mohammedia</td><td><span class="badge-region">Centre</span></td><td class="price">27 DH</td><td>24h</td></tr>
        <tr><td>Laâyoune</td><td><span class="badge-region">Sud</span></td><td class="price">50 DH</td><td>72h</td></tr>
        <tr><td>Dakhla</td><td><span class="badge-region">Sud</span></td><td class="price">50 DH</td><td>72h+</td></tr>
        <tr><td>Guelmim</td><td><span class="badge-region">Sud</span></td><td class="price">45 DH</td><td>72h</td></tr>
      </tbody>
    </table>
  </div>
</section>

<section id="contact">
    <div class="reveal" style="text-align:center;margin-bottom:56px;">
        <div class="section-tag" style="justify-content:center;">Nous contacter</div>
        <h2 class="section-title">Contactez <span>Nous</span></h2>
        <div class="divider" style="margin:14px auto;"></div>
    </div>

    <div class="contact-info-grid reveal">
        <div class="contact-info-card">
            <h3><i class="fas fa-envelope" style="margin-right:10px;"></i>Envoyez nous Mail</h3>
            <p>Pour plus d'informations, question et demande n'hésitez pas à nous contacter par mail, nous serions heureux de vous recevoir :</p>
            <div class="contact-info-value">contact@expresslivraison.ma</div>
        </div>
        <div class="contact-info-card">
            <h3><i class="fas fa-phone" style="margin-right:10px;"></i>Appelez-nous</h3>
            <p>Pour garantir votre satisfaction nous avons mis en place un centre d'appel qui répond à vos attentes et à vos questions quotidiennes.</p>
            <div class="contact-info-value">+212 645286651 / +212 665000373</div>
        </div>
    </div>

    <div class="contact-form-wrap reveal">
        <h3 class="contact-form-title">Envoyez nous votre message</h3>
        <p class="contact-form-sub">Réponse Rapide</p>
        <div class="contact-form-grid">
            <div>
                <input type="text" placeholder="Nom & Prénom*" class="contact-input">
                <input type="email" placeholder="Email*" class="contact-input">
                <input type="tel" placeholder="Téléphone*" class="contact-input">
            </div>
            <div style="display:flex;flex-direction:column;">
                <textarea placeholder="Message*" class="contact-input" style="flex:1;"></textarea>
                <button class="contact-btn">ENVOYER</button>
            </div>
        </div>
    </div>

    <div class="map-wrap reveal">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d106376.64922879867!2d-7.6609!3d33.5731!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7cd4778aa113b%3A0xb06c1d84f310fd3!2sCasablanca!5e0!3m2!1sfr!2sma!4v1"
            width="100%" height="380" style="border:0;display:block;" allowfullscreen="" loading="lazy">
        </iframe>
    </div>
</section>

<footer>
  <div class="footer-top">
    <div>
      <a href="/" class="footer-logo">Swift<span>Drop</span></a>
      <p class="footer-desc">Livraison express partout au Maroc en 24h, avec des tarifs compétitifs et un service fiable. Nous couvrons toutes les grandes villes et proposons aussi le stockage, l'emballage et la confirmation des commandes.</p>
      <div class="footer-socials">
        <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
        <a href="#" class="social-btn"><i class="fab fa-tiktok"></i></a>
        <a href="#" class="social-btn"><i class="fab fa-whatsapp"></i></a>
      </div>
    </div>
    <div class="footer-col">
      <h4>Services</h4>
      <ul>
        <li><a href="#services">Services</a></li>
        <li><a href="#">FAQ's</a></li>
        <li><a href="#">Tracking</a></li>
        <li><a href="#tarifs">Tarifs</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Contactez-nous</h4>
      <div class="contact-item">
        <i class="fas fa-phone"></i>
        <span>+212 645286651<br/>+212 665000373</span>
      </div>
      <div class="contact-item">
        <i class="fas fa-envelope"></i>
        <span>contact@expresslivraison.ma</span>
      </div>
      <div class="contact-item">
        <i class="fas fa-location-dot"></i>
        <span>Casablanca, Maroc</span>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2025 <span>SwiftDrop</span>. Tous droits réservés.</p>
    <p>Fait avec <span>♥</span> au Maroc</p>
  </div>
</footer>

<script>
  const reveals = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver(entries => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visible'), i * 80);
      }
    });
  }, { threshold: 0.1 });
  reveals.forEach(el => observer.observe(el));

  document.getElementById('searchInput').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tarifsBody tr').forEach(row => {
      row.style.display = row.cells[0].textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\Administrator\Pictures\swiftdrop\resources\views/welcome.blade.php ENDPATH**/ ?>