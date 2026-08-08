<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TrackAgro') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar { width: 260px; min-height: 100vh; background: #1a5c38; position: fixed; left: 0; top: 0; z-index: 100; }
        .sidebar-logo { padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-nav a { display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: rgba(255,255,255,0.75); text-decoration: none; font-size: 14px; transition: all 0.2s; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(255,255,255,0.1); color: white; border-left: 3px solid #f0c040; }
        .sidebar-nav a span.icon { font-size: 18px; width: 24px; text-align: center; }
        .sidebar-footer { position: absolute; bottom: 0; width: 100%; padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); background: #154d2f; }
        .main-content { margin-left: 260px; min-height: 100vh; background: #f5f7fa; }
        .top-bar { background: white; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e5e7eb; position: sticky; top: 0; z-index: 50; }
        .user-badge { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 36px; height: 36px; background: #1a5c38; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; }
        .page-content { padding: 28px; }
    </style>
</head>
<body style="font-family: 'Figtree', sans-serif; margin: 0;">

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-logo">
        <div style="display:flex; align-items:center; gap:10px;">
            <img src="{{ asset('images/logo-trackagro.png') }}" alt="TrackAgro" style="height:40px;">
            <div>
                <div style="color:white; font-weight:700; font-size:16px;">TrackAgro</div>
                <div style="color:rgba(255,255,255,0.5); font-size:11px;">Traçabilité agroalimentaire</div>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav" style="margin-top:16px;">
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
            <span class="icon">🏠</span> Accueil
        </a>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="icon">📊</span> Tableau de bord
        </a>

        @if(auth()->user()->role != 'consommateur')
            <a href="{{ route('produits.index') }}" class="{{ request()->routeIs('produits.*') ? 'active' : '' }}">
                <span class="icon">📦</span> Produits
            </a>
        @endif

        @if(auth()->user()->role != 'consommateur')
            <a href="{{ route('etapes.index') }}" class="{{ request()->routeIs('etapes.*') ? 'active' : '' }}">
                <span class="icon">🌱</span> Suivi de production
            </a>
        @endif

        @if(auth()->user()->role != 'consommateur')
            <a href="{{ route('signalements.index') }}" class="{{ request()->routeIs('signalements.*') ? 'active' : '' }}">
                <span class="icon">⚠️</span> Signalements
            </a>
        @endif

        @if(auth()->user()->role == 'consommateur')
            <a href="{{ route('signalements.create') }}" class="{{ request()->routeIs('signalements.create') ? 'active' : '' }}">
                <span class="icon">⚠️</span> Faire un signalement
            </a>
        @endif

        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span class="icon">👤</span> Mon profil
        </a>
    </nav>

    <div class="sidebar-footer">
        <div style="color:white; font-size:13px; font-weight:600;">TrackAgro</div>
        <div style="color:rgba(255,255,255,0.5); font-size:11px;">Traçabilité & Qualité</div>
    </div>
</div>

<!-- Main content -->
<div class="main-content">
    <!-- Top bar -->
    <div class="top-bar">
        @isset($header)
            <h1 style="margin:0; font-size:18px; font-weight:600; color:#111827;">{{ $header }}</h1>
        @else
            <div></div>
        @endisset
        <div class="user-badge">
            <div class="avatar">{{ substr(auth()->user()->name, 0, 2) }}</div>
            <div>
                <div style="font-size:14px; font-weight:600; color:#111827;">{{ auth()->user()->name }}</div>
                <div style="font-size:11px; color:#6b7280;">{{ auth()->user()->role ?? 'Utilisateur' }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin-left:12px;">
                @csrf
                <button type="submit" style="background:none; border:1px solid #e5e7eb; padding:6px 12px; border-radius:6px; font-size:12px; color:#6b7280; cursor:pointer;">
                    Déconnexion
                </button>
            </form>
        </div>
    </div>

    <!-- Page content -->
    <div class="page-content">
        {{ $slot }}
    </div>
</div>

</body>
</html>
