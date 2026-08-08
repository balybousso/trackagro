<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Détails du produit : {{ $produit->nom }}
            </h2>
            <a href="{{ route('produits.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Infos produit -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-green-700 mb-4">Informations du produit</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div><span class="font-bold">Nom :</span> {{ $produit->nom }}</div>
                    <div><span class="font-bold">Type :</span> {{ $produit->type }}</div>
                    <div><span class="font-bold">Quantité :</span> {{ $produit->quantite }} {{ $produit->unite }}</div>
                    <div><span class="font-bold">Date de récolte :</span> {{ $produit->date_recolte }}</div>
                    <div><span class="font-bold">Lieu :</span> {{ $produit->lieu_production }}</div>
                    <div><span class="font-bold">Producteur :</span> {{ $produit->user->name }}</div>
                    @if($produit->description)
                        <div class="col-span-2"><span class="font-bold">Description :</span> {{ $produit->description }}</div>
                    @endif
                </div>
                <div class="mt-4">
                    <a href="{{ route('qr.show', $produit) }}"
                       class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        Voir le Code QR
                    </a>
                </div>
            </div>

            <!-- Étapes de traçabilité -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-green-700">Historique de traçabilité</h3>
                    <a href="{{ route('etapes.create') }}"
                       class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm">
                        + Ajouter une étape
                    </a>
                </div>
                @forelse($produit->etapes as $etape)
                    <div class="border-l-4 border-green-500 pl-4 mb-4">
                        <p class="font-bold text-green-700">{{ $etape->type_etape }}</p>
                        <p class="text-gray-600">📍 {{ $etape->localisation }}</p>
                        <p class="text-gray-600">📅 {{ $etape->date_etape }}</p>
                        <p class="text-gray-600">👤 {{ $etape->user->name }}</p>
                        @if($etape->description)
                            <p class="text-gray-500 text-sm">{{ $etape->description }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500">Aucune étape enregistrée.</p>
                @endforelse
            </div>

            <!-- Signalements -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-red-700">Signalements</h3>
                    <a href="{{ route('signalements.create') }}"
                       class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 text-sm">
                        + Signaler un problème
                    </a>
                </div>
                @forelse($produit->signalements as $signalement)
                    <div class="border-l-4 border-red-500 pl-4 mb-4">
                        <p class="font-bold text-red-700">{{ $signalement->type_probleme }}</p>
                        <p class="text-gray-600">{{ $signalement->description }}</p>
                        <p class="text-gray-500 text-sm">Statut : {{ $signalement->statut }}</p>
                        <p class="text-gray-500 text-sm">Par : {{ $signalement->user->name }}</p>
                    </div>
                @empty
                    <p class="text-gray-500">Aucun signalement.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
