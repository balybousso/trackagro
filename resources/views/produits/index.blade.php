<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Liste des Produits
            </h2>
            <a href="{{ route('produits.create') }}" style="background:#1a5c38; color:white;
             padding:8px 16px; border-radius:8px; text-decoration:none;
              font-size:13px;">+ Ajouter un produit</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full table-auto">
                        <thead>
                        <tr class="bg-green-600 text-white">
                            <th class="px-4 py-2 text-left">Nom</th>
                            <th class="px-4 py-2 text-left">Type</th>
                            <th class="px-4 py-2 text-left">Quantité</th>
                            <th class="px-4 py-2 text-left">Date Récolte</th>
                            <th class="px-4 py-2 text-left">Lieu</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($produits as $produit)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $produit->nom }}</td>
                                <td class="px-4 py-2">{{ $produit->type }}</td>
                                <td class="px-4 py-2">{{ $produit->quantite }} {{ $produit->unite }}</td>
                                <td class="px-4 py-2">{{ $produit->date_recolte }}</td>
                                <td class="px-4 py-2">{{ $produit->lieu_production }}</td>
                                <td class="px-4 py-2">
                                    <a href="{{ route('produits.show', $produit) }}"
                                       class="text-blue-600 hover:underline mr-2">Voir</a>
                                    <a href="{{ route('qr.show', $produit) }}"
                                       class="text-green-600 hover:underline mr-2">QR</a>
                                    <a href="{{ route('produits.edit', $produit) }}"
                                       class="text-yellow-600 hover:underline mr-2">Modifier</a>
                                    <form action="{{ route('produits.destroy', $produit) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:underline"
                                                onclick="return confirm('Supprimer ce produit ?')">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    Aucun produit enregistré pour le moment.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
