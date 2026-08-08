<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Enregistrer un nouveau produit
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('produits.store') }}">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Nom du produit</label>
                                <input type="text" name="nom" value="{{ old('nom') }}"
                                       class="w-full border rounded px-3 py-2" required>
                                @error('nom') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Type</label>
                                <select name="type" class="w-full border rounded px-3 py-2" required>
                                    <option value="">Choisir un type</option>
                                    <option value="Fruit">Fruit</option>
                                    <option value="Légume">Légume</option>
                                    <option value="Céréale">Céréale</option>
                                    <option value="Légumineuse">Légumineuse</option>
                                    <option value="Tubercule">Tubercule</option>
                                    <option value="Produit transformé">Produit transformé</option>
                                </select>
                                @error('type') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Quantité</label>
                                <input type="number" name="quantite" value="{{ old('quantite') }}"
                                       class="w-full border rounded px-3 py-2" step="0.01" required>
                                @error('quantite') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Unité</label>
                                <select name="unite" class="w-full border rounded px-3 py-2" required>
                                    <option value="kg">Kilogramme (kg)</option>
                                    <option value="tonne">Tonne</option>
                                    <option value="litre">Litre</option>
                                    <option value="unité">Unité</option>
                                    <option value="carton">Carton</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Date de récolte</label>
                                <input type="date" name="date_recolte" value="{{ old('date_recolte') }}"
                                       class="w-full border rounded px-3 py-2" required>
                                @error('date_recolte') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Lieu de production</label>
                                <input type="text" name="lieu_production" value="{{ old('lieu_production') }}"
                                       class="w-full border rounded px-3 py-2" required>
                                @error('lieu_production') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                            </div>
                            <div class="col-span-2">
                                <label class="block text-gray-700 font-bold mb-2">Description</label>
                                <textarea name="description" rows="3"
                                          class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div style="margin-top: 24px; display: flex; gap: 16px;">
                            <button type="submit" style="background-color: #16a34a; color: white; padding: 10px 24px; border-radius: 8px; border: none; cursor: pointer; font-size: 16px;">
                                Enregistrer le produit
                            </button>
                            <a href="{{ route('produits.index') }}" style="background-color: #9ca3af; color: white; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-size: 16px;">
                                Annuler
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
