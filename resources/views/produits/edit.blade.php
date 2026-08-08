<x-app-layout>
    <x-slot name="header">Modifier le produit : {{ $produit->nom }}</x-slot>

    <div style="background:white; border-radius:12px; padding:28px; border:1px solid #e5e7eb; max-width:700px;">

        @if($errors->any())
            <div style="background:#fef2f2; border:1px solid #fca5a5; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:13px;">
                @foreach($errors->all() as $error)
                    <p>⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('produits.update', $produit) }}">
            @csrf
            @method('PUT')
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Nom du produit</label>
                    <input type="text" name="nom" value="{{ $produit->nom }}" required
                           style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Type</label>
                    <select name="type" required style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                        <option value="Fruit" {{ $produit->type == 'Fruit' ? 'selected' : '' }}>Fruit</option>
                        <option value="Légume" {{ $produit->type == 'Légume' ? 'selected' : '' }}>Légume</option>
                        <option value="Céréale" {{ $produit->type == 'Céréale' ? 'selected' : '' }}>Céréale</option>
                        <option value="Légumineuse" {{ $produit->type == 'Légumineuse' ? 'selected' : '' }}>Légumineuse</option>
                        <option value="Tubercule" {{ $produit->type == 'Tubercule' ? 'selected' : '' }}>Tubercule</option>
                        <option value="Produit transformé" {{ $produit->type == 'Produit transformé' ? 'selected' : '' }}>Produit transformé</option>
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Quantité</label>
                    <input type="number" name="quantite" value="{{ $produit->quantite }}" required step="0.01"
                           style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Unité</label>
                    <select name="unite" required style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                        <option value="kg" {{ $produit->unite == 'kg' ? 'selected' : '' }}>Kilogramme (kg)</option>
                        <option value="tonne" {{ $produit->unite == 'tonne' ? 'selected' : '' }}>Tonne</option>
                        <option value="litre" {{ $produit->unite == 'litre' ? 'selected' : '' }}>Litre</option>
                        <option value="unité" {{ $produit->unite == 'unité' ? 'selected' : '' }}>Unité</option>
                        <option value="carton" {{ $produit->unite == 'carton' ? 'selected' : '' }}>Carton</option>
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Date de récolte</label>
                    <input type="date" name="date_recolte" value="{{ $produit->date_recolte }}" required
                           style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Lieu de production</label>
                    <input type="text" name="lieu_production" value="{{ $produit->lieu_production }}" required
                           style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">
                </div>

                <div style="grid-column:span 2;">
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">Description (optionnel)</label>
                    <textarea name="description" rows="3"
                              style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 12px; font-size:13px;">{{ $produit->description }}</textarea>
                </div>

            </div>

            <div style="display:flex; gap:12px; margin-top:24px;">
                <button type="submit" style="background:#1a5c38; color:white; padding:10px 24px; border-radius:8px; border:none; font-size:14px; font-weight:600; cursor:pointer;">
                    ✅ Enregistrer les modifications
                </button>
                <a href="{{ route('produits.index') }}" style="background:#f3f4f6; color:#374151; padding:10px 24px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
