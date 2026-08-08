<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Code QR — {{ $produit->nom }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                <h3 class="text-lg font-bold text-green-700 mb-4">{{ $produit->nom }}</h3>
                <p class="text-gray-600 mb-4">Code unique : <strong>{{ $codeQr->code_unique }}</strong></p>
                <div class="flex justify-center mb-6">
                    {!! QrCode::size(250)->generate(route('qr.scan', $codeQr->code_unique)) !!}
                </div>
                <p class="text-gray-500 text-sm">Scannez ce code QR pour voir l'historique complet du produit</p>
                <div class="mt-4">
                    <a href="{{ route('produits.show', $produit) }}"
                       class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        Voir les détails du produit
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
