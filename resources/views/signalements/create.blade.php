<x-app-layout>
    <x-slot name="header">Faire un signalement</x-slot>

    <div style="margin-bottom:16px;">
        <a href="{{ route('signalements.index') }}" style="color:#1a5c38; font-size:13px; text-decoration:none;">← Retour aux signalements</a>
    </div>

    <div style="background:white; border-radius:12px; padding:28px; border:1px solid #e5e7eb; max-width:700px;">
        @if($errors->any())
            <div style="background:#fef2f2; border:1px solid #fca5a5; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:13px;">
                @foreach($errors->all() as $error)<p>⚠️ {{ $error }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('signalements.store') }}">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Produit concerné</label>
                    <select name="produit_id" required style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                        <option value="">Choisir un produit</option>
                        @foreach($produits as $produit)
                            <option value="{{ $produit->id }}" {{ old('produit_id') == $produit->id ? 'selected' : '' }}>{{ $produit->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Type de problème</label>
                    <select name="type_probleme" required style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                        <option value="">Choisir un type</option>
                        <option value="Qualité">Qualité</option>
                        <option value="Emballage">Emballage</option>
                        <option value="Température">Température</option>
                        <option value="Péremption">Péremption</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Étape concernée</label>
                    <select name="etape_concernee" style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                        <option value="">Choisir une étape</option>
                        <option value="Production">Production</option>
                        <option value="Transport">Transport</option>
                        <option value="Stockage">Stockage</option>
                        <option value="Distribution">Distribution</option>
                        <option value="Vente">Vente</option>
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Prix payé (FCFA)</label>
                    <input type="number" name="prix_paye" value="{{ old('prix_paye') }}" step="0.01"
                           style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;"
                           placeholder="Ex: 2500">
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Lieu de l'incident</label>
                    <input type="text" name="lieu_incident" value="{{ old('lieu_incident') }}"
                           style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;"
                           placeholder="Ex: Dakar, Touba...">
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Point de vente</label>
                    <input type="text" name="point_de_vente" value="{{ old('point_de_vente') }}"
                           style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;"
                           placeholder="Ex: Marché Sandaga, Boutique Dakar...">
                </div>

                <div style="grid-column:span 2;">
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Description du problème</label>
                    <textarea name="description" rows="4" required
                              style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;"
                              placeholder="Décrivez le problème constaté...">{{ old('description') }}</textarea>
                </div>

            </div>

            <div style="display:flex; gap:12px; margin-top:24px;">
                <button type="submit" style="background:#1a5c38; color:white; padding:10px 24px; border-radius:8px; border:none; font-size:14px; font-weight:600; cursor:pointer;">
                    ⚠️ Envoyer le signalement
                </button>
                <a href="{{ route('signalements.index') }}" style="background:#f3f4f6; color:#374151; padding:10px 24px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
