<x-app-layout>
    <x-slot name="header">Nouvelle étape de traçabilité</x-slot>

    <div style="background:white; border-radius:12px; padding:28px; border:1px solid #e5e7eb; max-width:700px;">

        @if($errors->any())
            <div style="background:#fef2f2; border:1px solid #fca5a5; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:13px;">
                @foreach($errors->all() as $error)
                    <p>⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('etapes.store') }}">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Produit</label>
                    <select name="produit_id" required style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                        <option value="">Choisir un produit</option>
                        @foreach($produits as $produit)
                            <option value="{{ $produit->id }}" {{ old('produit_id') == $produit->id ? 'selected' : '' }}>
                                {{ $produit->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Type d'étape</label>
                    <select name="type_etape" required style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                        <option value="">Choisir une étape</option>
                        <option value="Production" {{ old('type_etape') == 'Production' ? 'selected' : '' }}>Production</option>
                        <option value="Transport" {{ old('type_etape') == 'Transport' ? 'selected' : '' }}>Transport</option>
                        <option value="Stockage" {{ old('type_etape') == 'Stockage' ? 'selected' : '' }}>Stockage</option>
                        <option value="Distribution" {{ old('type_etape') == 'Distribution' ? 'selected' : '' }}>Distribution</option>
                        <option value="Vente" {{ old('type_etape') == 'Vente' ? 'selected' : '' }}>Vente</option>
                    </select>
                    <p style="font-size:11px; color:#6b7280; margin-top:4px;">Ordre obligatoire : Production → Transport → Stockage → Distribution → Vente</p>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Statut</label>
                    <select name="statut" required style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                        <option value="Planifiée" {{ old('statut') == 'Planifiée' ? 'selected' : '' }}>📅 Planifiée</option>
                        <option value="En cours" {{ old('statut') == 'En cours' ? 'selected' : '' }}>⏳ En cours</option>
                        <option value="Terminée" {{ old('statut') == 'Terminée' ? 'selected' : '' }}>✅ Terminée</option>
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Localisation</label>
                    <input type="text" name="localisation" value="{{ old('localisation') }}" required
                           style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;"
                           placeholder="Ex: Dakar, Touba...">
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Date de l'étape</label>
                    <input type="datetime-local" name="date_etape" value="{{ old('date_etape') }}" required
                           style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Description (optionnel)</label>
                    <textarea name="description" rows="3"
                              style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">{{ old('description') }}</textarea>
                </div>

            </div>

            <div style="display:flex; gap:12px; margin-top:24px;">
                <button type="submit" style="background:#1a5c38; color:white; padding:10px 24px; border-radius:8px; border:none; font-size:14px; font-weight:600; cursor:pointer;">
                    ✅ Enregistrer l'étape
                </button>
                <a href="{{ route('etapes.index') }}" style="background:#f3f4f6; color:#374151; padding:10px 24px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
