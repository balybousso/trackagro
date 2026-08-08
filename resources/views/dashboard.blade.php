<x-app-layout>
    <x-slot name="header">Tableau de bord</x-slot>

    <!-- Bandeau de bienvenue -->
    <div style="background: linear-gradient(135deg, #1a5c38 0%, #2d8a56 100%); border-radius: 16px; padding: 28px 32px; margin-bottom: 28px; color: white; position: relative; overflow: hidden;">
        <div style="position:absolute; right:20px; top:50%; transform:translateY(-50%); opacity:0.1; font-size:120px;">🌱</div>
        <div style="font-size:13px; background:rgba(255,255,255,0.15); display:inline-block; padding:4px 12px; border-radius:20px; margin-bottom:12px;">
            {{ auth()->user()->role ?? 'Utilisateur' }}
        </div>
        <h2 style="margin:0 0 8px; font-size:26px; font-weight:700;">Bonjour {{ auth()->user()->name }} 👋</h2>
        <p style="margin:0; opacity:0.85; font-size:14px;">Bienvenue sur TrackAgro — Système de traçabilité des produits agroalimentaires Agrohouse.</p>
    </div>

    <!-- Statistiques -->
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:28px;">
        <div style="background:white; border-radius:12px; padding:20px; border-left:4px solid #1a5c38;">
            <div style="font-size:28px; font-weight:700; color:#1a5c38;">{{ \App\Models\Produit::count() }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Produits enregistrés</div>
        </div>
        <div style="background:white; border-radius:12px; padding:20px; border-left:4px solid #3b82f6;">
            <div style="font-size:28px; font-weight:700; color:#3b82f6;">{{ \App\Models\EtapeTracabilite::count() }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Étapes enregistrées</div>
        </div>
        <div style="background:white; border-radius:12px; padding:20px; border-left:4px solid #ef4444;">
            <div style="font-size:28px; font-weight:700; color:#ef4444;">{{ \App\Models\Signalement::count() }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Signalements</div>
        </div>
        <div style="background:white; border-radius:12px; padding:20px; border-left:4px solid #f59e0b;">
            <div style="font-size:28px; font-weight:700; color:#f59e0b;">{{ \App\Models\User::count() }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Utilisateurs</div>
        </div>
    </div>

    <!-- Accès rapides -->
    <div style="margin-bottom:12px; font-size:12px; font-weight:600; color:#6b7280; letter-spacing:0.05em; text-transform:uppercase;">Accès rapides</div>
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:28px;">
        <a href="{{ route('produits.create') }}" style="background:white; border-radius:12px; padding:20px; text-decoration:none; display:flex; align-items:center; gap:16px; border:1px solid #e5e7eb; transition:box-shadow 0.2s;">
            <div style="width:48px; height:48px; background:#e8f5ee; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px;">🌱</div>
            <div>
                <div style="font-weight:600; color:#111827; font-size:14px;">Enregistrer un produit</div>
                <div style="font-size:12px; color:#6b7280; margin-top:2px;">Ajouter un nouveau produit</div>
            </div>
            <span style="margin-left:auto; color:#9ca3af;">→</span>
        </a>
        <a href="{{ route('etapes.create') }}" style="background:white; border-radius:12px; padding:20px; text-decoration:none; display:flex; align-items:center; gap:16px; border:1px solid #e5e7eb;">
            <div style="width:48px; height:48px; background:#e8f0fe; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px;">🚚</div>
            <div>
                <div style="font-weight:600; color:#111827; font-size:14px;">Ajouter une étape</div>
                <div style="font-size:12px; color:#6b7280; margin-top:2px;">Enregistrer un mouvement</div>
            </div>
            <span style="margin-left:auto; color:#9ca3af;">→</span>
        </a>
        <a href="{{ route('signalements.create') }}" style="background:white; border-radius:12px; padding:20px; text-decoration:none; display:flex; align-items:center; gap:16px; border:1px solid #e5e7eb;">
            <div style="width:48px; height:48px; background:#fef2f2; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px;">⚠️</div>
            <div>
                <div style="font-weight:600; color:#111827; font-size:14px;">Signaler un problème</div>
                <div style="font-size:12px; color:#6b7280; margin-top:2px;">Signalement qualité</div>
            </div>
            <span style="margin-left:auto; color:#9ca3af;">→</span>
        </a>
        <a href="{{ route('produits.index') }}" style="background:white; border-radius:12px; padding:20px; text-decoration:none; display:flex; align-items:center; gap:16px; border:1px solid #e5e7eb;">
            <div style="width:48px; height:48px; background:#f0fdf4; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px;">📦</div>
            <div>
                <div style="font-weight:600; color:#111827; font-size:14px;">Voir les produits</div>
                <div style="font-size:12px; color:#6b7280; margin-top:2px;">Liste complète</div>
            </div>
            <span style="margin-left:auto; color:#9ca3af;">→</span>
        </a>
        <a href="{{ route('etapes.index') }}" style="background:white; border-radius:12px; padding:20px; text-decoration:none; display:flex; align-items:center; gap:16px; border:1px solid #e5e7eb;">
            <div style="width:48px; height:48px; background:#eff6ff; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px;">📋</div>
            <div>
                <div style="font-weight:600; color:#111827; font-size:14px;">Voir les étapes</div>
                <div style="font-size:12px; color:#6b7280; margin-top:2px;">Historique complet</div>
            </div>
            <span style="margin-left:auto; color:#9ca3af;">→</span>
        </a>
        <a href="{{ route('signalements.index') }}" style="background:white; border-radius:12px; padding:20px; text-decoration:none; display:flex; align-items:center; gap:16px; border:1px solid #e5e7eb;">
            <div style="width:48px; height:48px; background:#fff7ed; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px;">🚨</div>
            <div>
                <div style="font-weight:600; color:#111827; font-size:14px;">Voir les signalements</div>
                <div style="font-size:12px; color:#6b7280; margin-top:2px;">Alertes et problèmes</div>
            </div>
            <span style="margin-left:auto; color:#9ca3af;">→</span>
        </a>
    </div>

    <!-- Derniers produits -->
    <div style="background:white; border-radius:12px; padding:20px; border:1px solid #e5e7eb;">
        <div style="font-size:15px; font-weight:600; color:#111827; margin-bottom:16px;">Derniers produits enregistrés</div>
        <table style="width:100%; border-collapse:collapse; font-size:13px;">
            <thead>
            <tr style="background:#f9fafb;">
                <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Nom</th>
                <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Type</th>
                <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Producteur</th>
                <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Date récolte</th>
                <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse(\App\Models\Produit::with('user')->latest()->take(5)->get() as $produit)
                <tr style="border-top:1px solid #f3f4f6;">
                    <td style="padding:10px 12px; font-weight:500; color:#111827;">{{ $produit->nom }}</td>
                    <td style="padding:10px 12px; color:#6b7280;">{{ $produit->type }}</td>
                    <td style="padding:10px 12px; color:#6b7280;">{{ $produit->user->name }}</td>
                    <td style="padding:10px 12px; color:#6b7280;">{{ $produit->date_recolte }}</td>
                    <td style="padding:10px 12px;">
                        <a href="{{ route('produits.show', $produit) }}" style="color:#1a5c38; font-size:12px; text-decoration:none; font-weight:500;">Voir →</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding:20px; text-align:center; color:#9ca3af;">Aucun produit enregistré</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</x-app-layout>
