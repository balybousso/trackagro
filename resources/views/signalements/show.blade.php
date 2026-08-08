<x-app-layout>
    <x-slot name="header">Détails du signalement</x-slot>

    <div style="background:white; border-radius:12px; padding:28px; border:1px solid #e5e7eb; max-width:700px; margin-bottom:20px;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Produit concerné</p>
                <p style="font-size:15px; font-weight:600; color:#111827;">{{ $signalement->produit->nom }}</p>
            </div>
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Type de problème</p>
                <span style="background:#fef2f2; color:#991b1b; padding:4px 12px; border-radius:12px; font-size:13px; font-weight:500;">{{ $signalement->type_probleme }}</span>
            </div>
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Statut</p>
                @if($signalement->statut == 'Résolu')
                    <span style="background:#d1fae5; color:#065f46; padding:4px 12px; border-radius:12px; font-size:13px; font-weight:500;">✅ Résolu</span>
                @else
                    <span style="background:#fef3c7; color:#92400e; padding:4px 12px; border-radius:12px; font-size:13px; font-weight:500;">⏳ En cours</span>
                @endif
            </div>
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Signalé par</p>
                <p style="font-size:15px; color:#111827;">{{ $signalement->user->name }}</p>
            </div>
            <div>
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Date</p>
                <p style="font-size:15px; color:#111827;">{{ $signalement->date_signalement }}</p>
            </div>
            <div style="grid-column:span 2;">
                <p style="font-size:12px; color:#6b7280; margin-bottom:4px;">Description</p>
                <p style="font-size:15px; color:#111827;">{{ $signalement->description }}</p>
            </div>
        </div>

        @if(auth()->user()->role == 'admin')
            <div style="margin-top:20px; padding:16px; background:#f9fafb; border-radius:8px; border:1px solid #e5e7eb;">
                <p style="font-size:13px; font-weight:600; color:#374151; margin-bottom:10px;">Mettre à jour le statut :</p>
                <form action="{{ route('signalements.update', $signalement) }}" method="POST" style="display:flex; gap:10px;">
                    @csrf
                    @method('PUT')
                    <select name="statut" style="border:1px solid #d1d5db; border-radius:8px; padding:8px 12px; font-size:13px;">
                        <option value="En cours" {{ $signalement->statut == 'En cours' ? 'selected' : '' }}>⏳ En cours</option>
                        <option value="Résolu" {{ $signalement->statut == 'Résolu' ? 'selected' : '' }}>✅ Résolu</option>
                    </select>
                    <input type="hidden" name="type_probleme" value="{{ $signalement->type_probleme }}">
                    <input type="hidden" name="description" value="{{ $signalement->description }}">
                    <button type="submit" style="background:#1a5c38; color:white; padding:8px 16px; border-radius:8px; border:none; font-size:13px; font-weight:600; cursor:pointer;">Mettre à jour</button>
                </form>
            </div>
        @endif

        <div style="margin-top:20px; display:flex; gap:12px;">
            <a href="{{ route('signalements.index') }}" style="background:#f3f4f6; color:#374151; padding:10px 20px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600;">← Retour</a>
            @if(auth()->user()->role == 'admin')
                <form action="{{ route('signalements.destroy', $signalement) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Supprimer ce signalement ?')" style="background:#fef2f2; color:#ef4444; padding:10px 20px; border-radius:8px; border:1px solid #fca5a5; font-size:13px; font-weight:600; cursor:pointer;">Supprimer</button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
