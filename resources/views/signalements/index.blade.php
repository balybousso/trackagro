<x-app-layout>
    <x-slot name="header">Signalements</x-slot>

    <div style="background:white; border-radius:12px; padding:24px; border:1px solid #e5e7eb;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h2 style="margin:0; font-size:16px; font-weight:600; color:#111827;">Liste des signalements</h2>
            <a href="{{ route('signalements.create') }}" style="background:#1a5c38; color:white; padding:8px 16px; border-radius:8px; text-decoration:none; font-size:13px;">⚠️ Faire un signalement</a>
        </div>

@if(session('success'))
    <div style="background:#d1fae5; border:1px solid #6ee7b7; color:#065f46; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
        {{ session('success') }}
    </div>
@endif

<table style="width:100%; border-collapse:collapse; font-size:13px;">
    <thead>
    <tr style="background:#f9fafb;">
        <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Produit</th>
        <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Type de problème</th>
        <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Signalé par</th>
        <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Statut</th>
        <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Date</th>
        <th style="padding:10px 12px; text-align:left; color:#6b7280; font-weight:500;">Actions</th>
    </tr>
    </thead>
    <tbody>
    @forelse($signalements as $signalement)
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:10px 12px; font-weight:500; color:#111827;">{{ $signalement->produit->nom }}</td>
            <td style="padding:10px 12px; color:#6b7280;">{{ $signalement->type_probleme }}</td>
            <td style="padding:10px 12px; color:#6b7280;">{{ $signalement->user->name }}</td>
            <td style="padding:10px 12px;">
                        <span style="background:#fef3c7; color:#92400e; padding:3px 8px; border-radius:12px; font-size:11px; font-weight:500;">
                            {{ $signalement->statut }}
                        </span>
            </td>
            <td style="padding:10px 12px; color:#6b7280;">{{ $signalement->date_signalement }}</td>
            <td style="padding:10px 12px;">
                <a href="{{ route('signalements.show', $signalement) }}" style="color:#1a5c38; font-size:12px; text-decoration:none; font-weight:500; margin-right:8px;">Voir</a>
                <form action="{{ route('signalements.destroy', $signalement) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:none; border:none; color:#ef4444; font-size:12px; cursor:pointer;" onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" style="padding:24px; text-align:center; color:#9ca3af;">Aucun signalement enregistré.</td>
        </tr>
    @endforelse
    </tbody>
</table>
</div>
</x-app-layout>
