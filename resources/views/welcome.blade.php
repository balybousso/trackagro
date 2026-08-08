<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TrackAgro — Système de traçabilité agroalimentaire</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Figtree', sans-serif; background: #f5f7fa; }
        .navbar { background: #1a5c38; padding: 14px 32px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        .nav-logo { display: flex; align-items: center; gap: 10px; }
        .nav-logo img { height: 42px; }
        .nav-logo span { color: white; font-size: 20px; font-weight: 700; }
        .nav-btns { display: flex; gap: 12px; }
        .btn-outline { color: white; border: 1.5px solid rgba(255,255,255,0.6); padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #f0c040; color: #1a5c38; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; }
        .hero { background: linear-gradient(135deg, #1a5c38 0%, #2d8a56 100%); color: white; padding: 50px 32px; text-align: center; }
        .hero p { font-size: 22px; max-width: 680px; margin: 0 auto 36px; line-height: 1.6; font-weight: 500; opacity: 0.95; }
        .hero-btns { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }
        .hero-btn-primary { background: #f0c040; color: #1a5c38; padding: 12px 32px; border-radius: 10px; text-decoration: none; font-size: 15px; font-weight: 700; }
        .hero-btn-outline { background: transparent; color: white; border: 2px solid white; padding: 12px 32px; border-radius: 10px; text-decoration: none; font-size: 15px; font-weight: 600; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0; background: white; border-bottom: 1px solid #e5e7eb; }
        .stat { padding: 24px; text-align: center; border-right: 1px solid #e5e7eb; }
        .stat:last-child { border-right: none; }
        .stat-num { font-size: 32px; font-weight: 700; color: #1a5c38; }
        .stat-label { font-size: 13px; color: #6b7280; margin-top: 4px; }
        .features { padding: 60px 32px; max-width: 1100px; margin: 0 auto; }
        .features h2 { text-align: center; font-size: 28px; font-weight: 700; color: #111827; margin-bottom: 8px; }
        .features-sub { text-align: center; color: #6b7280; font-size: 14px; margin-bottom: 40px; }
        .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .feature-card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; }
        .feature-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 14px; }
        .feature-title { font-size: 15px; font-weight: 600; color: #111827; margin-bottom: 6px; }
        .feature-desc { font-size: 13px; color: #6b7280; line-height: 1.5; }
        .cta { background: #1a5c38; padding: 50px 32px; text-align: center; color: white; }
        .cta h2 { font-size: 28px; font-weight: 700; margin-bottom: 12px; }
        .cta p { font-size: 14px; opacity: 0.85; margin-bottom: 28px; }
        .footer { background: #154d2f; color: rgba(255,255,255,0.75); padding: 28px 32px; text-align: center; font-size: 13px; }
        .footer-logo { display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 8px; }
        .footer-slogan { font-style: italic; color: #f0c040; font-size: 13px; margin-bottom: 16px; }
        .social-links { display: flex; justify-content: center; gap: 16px; margin-bottom: 16px; }
        .social-btn { display: flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600; transition: opacity 0.2s; }
        .social-btn:hover { opacity: 0.85; }
        .social-btn svg { width: 16px; height: 16px; fill: white; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-logo">
        <img src="{{ asset('images/logo-trackagro.png') }}" alt="TrackAgro">
        <span>TrackAgro</span>
    </div>
    <div class="nav-btns">
        <a href="{{ route('login') }}" class="btn-outline">Se connecter</a>
        <a href="{{ route('register') }}" class="btn-primary">S'inscrire</a>
    </div>
</nav>

<!-- Hero -->
<div class="hero">
    <p>Suivez vos produits agroalimentaires de la production à la consommation.<br>Transparence, qualité et confiance à chaque étape.</p>
    <div class="hero-btns">
        <a href="{{ route('register') }}" class="hero-btn-primary">Créer un compte</a>
        <a href="{{ route('login') }}" class="hero-btn-outline">J'ai déjà un compte</a>
    </div>
</div>

<!-- Stats -->
<div class="stats">
    <div class="stat">
        <div class="stat-num">{{ \App\Models\Produit::count() }}</div>
        <div class="stat-label">Produits enregistrés</div>
    </div>
    <div class="stat">
        <div class="stat-num">{{ \App\Models\EtapeTracabilite::count() }}</div>
        <div class="stat-label">Étapes de traçabilité</div>
    </div>
    <div class="stat">
        <div class="stat-num">{{ \App\Models\User::count() }}</div>
        <div class="stat-label">Utilisateurs actifs</div>
    </div>
</div>

<!-- Fonctionnalités -->
<div class="features">
    <h2>Nos fonctionnalités</h2>
    <p class="features-sub">Tout ce dont vous avez besoin pour tracer vos produits agroalimentaires</p>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon" style="background:#e8f5ee;">📦</div>
            <div class="feature-title">Enregistrement des produits</div>
            <div class="feature-desc">Enregistrez vos produits avec toutes leurs informations : nom, type, quantité, date de récolte et lieu de production.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#eff6ff;">📲</div>
            <div class="feature-title">Codes QR automatiques</div>
            <div class="feature-desc">Un code QR unique est généré automatiquement pour chaque produit enregistré dans le système.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#fef3c7;">🔍</div>
            <div class="feature-title">Historique complet</div>
            <div class="feature-desc">Consultez tout le parcours d'un produit en scannant son code QR : production, transport, distribution, vente.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#e8f5ee;">🚚</div>
            <div class="feature-title">Suivi des étapes</div>
            <div class="feature-desc">Enregistrez chaque étape dans l'ordre : Production → Transport → Stockage → Distribution → Vente.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#fef2f2;">⚠️</div>
            <div class="feature-title">Signalement de problèmes</div>
            <div class="feature-desc">Signalez rapidement tout problème de qualité sur un produit à n'importe quelle étape de la chaîne.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#f5f3ff;">📊</div>
            <div class="feature-title">Tableau de bord</div>
            <div class="feature-desc">Supervisez toute votre activité depuis un tableau de bord complet avec statistiques en temps réel.</div>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="cta">
    <h2>Prêt à tracer vos produits ?</h2>
    <p>Rejoignez TrackAgro et garantissez la transparence de votre chaîne agroalimentaire.</p>
    <a href="{{ route('register') }}" class="hero-btn-primary">Commencer maintenant</a>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="footer-logo">
        <img src="{{ asset('images/logo-trackagro.png') }}" alt="TrackAgro" style="height:36px;">
        <span style="color:white; font-weight:700; font-size:16px;">TrackAgro</span>
    </div>
    <div class="footer-slogan">"De nos champs à vos tables"</div>

    <!-- Réseaux sociaux -->
    <div class="social-links">
        <a href="#" class="social-btn" style="background:#1877F2;">
            <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            Facebook
        </a>
        <a href="#" class="social-btn" style="background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);">
            <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            Instagram
        </a>
        <a href="#" class="social-btn" style="background:#000000;">
            <svg viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.29 6.29 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.78 1.52V6.76a4.85 4.85 0 01-1.01-.07z"/></svg>
            TikTok
        </a>
        <a href="#" class="social-btn" style="background:#1DA1F2;">
            <svg viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
            Twitter
        </a>
    </div>

    <p>© Copyright 2026, Tous droits réservés | Institut Supérieur d'Informatique (ISI) — Dakar, Sénégal</p>
</footer>

</body>
</html>
