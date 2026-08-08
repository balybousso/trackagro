<x-app-layout>
    <x-slot name="header">Détails de l'étape</x-slot>

    <div style="background:white; border-radius:12px; padding:28px; border:1px solid #e5e7eb; max-width:700px; margin-bottom:20px;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Produit</p>
                <p style="font-size:15px; font-weight:600; color:#111827;">{{ $etape->produit->nom }}</p>
            </div>
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Type d'étape</p>
                <span style="background:#dbeafe; color:#1e40af; padding:4px 12px; border-radius:12px; font-size:13px; font-weight:500;">{{ $etape->type_etape }}</span>
            </div>
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Statut</p>
                @if($etape->statut == 'Terminée')
                    <span style="background:#d1fae5; color:#065f46; padding:4px 12px; border-radius:12px; font-size:13px; font-weight:500;">✅ Terminée</span>
                @elseif($etape->statut == 'En cours')
                    <span style="background:#fef3c7; color:#92400e; padding:4px 12px; border-radius:12px; font-size:13px; font-weight:500;">⏳ En cours</span>
                @else
                    <span style="background:#f3f4f6; color:#374151; padding:4px 12px; border-radius:12px; font-size:13px; font-weight:500;">📅 Planifiée</span>
                @endif
            </div>
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Localisation</p>
                <p style="font-size:15px; color:#111827;">{{ $etape->localisation }}</p>
            </div>
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Date</p>
                <p style="font-size:15px; color:#111827;">{{ $etape->date_etape }}</p>
            </div>
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Enregistré par</p>
                <p style="font-size:15px; color:#111827;">{{ $etape->user->name }}</p>
            </div>
            @if($etape->description)
                <div style="grid-column:span 2;">
                    <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Description</p>
                    <p style="font-size:15px; color:#111827;">{{ $etape->description }}</p>
                </div>
            @endif
        </div>
        <div style="margin-top:24px; display:flex; gap:12px;">
            <a href="{{ route('etapes.index') }}" style="background:#f3f4f6; color:#374151; padding:10px 20px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600;">← Retour</a>
            <form action="{{ route('etapes.destroy', $etape) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Supprimer cette étape ?')" style="background:#fef2f2; color:#ef4444; padding:10px 20px; border-radius:8px; border:1px solid #fca5a5; font-size:13px; font-weight:600; cursor:pointer;">Supprimer</button>
            </form>
        </div>
    </div>
</x-app-layout>
