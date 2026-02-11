@extends('layouts.secretaire')

@section('content')
<div class="flex gap-6 h-full">
    
    <div class="w-2/3 bg-white p-6 rounded-lg shadow-md overflow-y-auto">
        <h2 class="text-xl font-bold mb-4 text-gray-800">Produits disponibles</h2>
        
        <div class="grid grid-cols-1 gap-4">
            @foreach($produits as $produit)
                <div class="border p-4 rounded flex justify-between items-center hover:bg-gray-50">
                    <div>
                        <h3 class="font-bold text-lg">{{ $produit->nomproduit }}</h3>
                        <p class="text-sm text-gray-500">Ref: {{ $produit->numserie }} | Stock: {{ $produit->stock }}</p>
                        <p class="text-indigo-600 font-bold mt-1">{{ number_format($produit->prix_ttc, 2) }} € TTC</p>
                    </div>
                    
                    <form action="{{ route('secretaire.commandes.add_product', $commande->numfacture) }}" method="POST" class="flex items-center">
                        @csrf
                        <input type="hidden" name="idproduit" value="{{ $produit->idproduit }}">
                        <input type="number" name="quantite" value="1" min="1" max="{{ $produit->stock }}" class="w-16 border rounded px-2 py-1 mr-2 text-center">
                        <button type="submit" class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600">
                            <i class="fas fa-plus"></i> Ajouter
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <div class="w-1/3 bg-gray-50 p-6 rounded-lg shadow border flex flex-col">
        <h2 class="text-xl font-bold mb-4 text-gray-800 flex justify-between items-center">
            Commande #{{ $commande->numfacture }}
            <span class="text-sm font-normal bg-yellow-200 px-2 py-1 rounded text-yellow-800">En cours</span>
        </h2>
        
        <p class="mb-4 text-sm text-gray-600">
            <strong>Client :</strong> {{ $commande->client->personne->nompersonne }} {{ $commande->client->personne->prenompersonne }}
        </p>

        <div class="flex-1 overflow-y-auto mb-4 border-t border-b py-2">
            @if($commande->lignes->isEmpty())
                <p class="text-center text-gray-400 italic mt-4">Panier vide</p>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th>Produit</th>
                            <th>Qté</th>
                            <th class="text-right">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commande->lignes as $ligne)
                            <tr class="border-b">
                                <td class="py-2">{{ $ligne->produit->nomproduit }}</td>
                                <td class="py-2">{{ $ligne->quantiteachetee }}</td>
                                <td class="py-2 text-right">
                                    {{ number_format($ligne->quantiteachetee * ($ligne->prixht * (1 + $ligne->taxeapplicable/100)), 2) }} €
                                </td>
                                <td class="py-2 text-right">
                                    <form action="{{ route('secretaire.commandes.remove_product', ['id' => $commande->numfacture, 'produit' => $ligne->idproduit]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="space-y-4">
            <form action="{{ route('secretaire.commandes.apply_promo', $commande->numfacture) }}" method="POST" class="flex gap-2">
                @csrf
                <input type="text" name="code" placeholder="Code Promo" class="flex-1 border rounded px-3 py-2 text-sm uppercase">
                <button type="submit" class="bg-gray-800 text-white px-3 rounded hover:bg-gray-700 text-sm">Appliquer</button>
            </form>

            <div class="flex justify-between items-center text-xl font-bold border-t pt-4">
                <span>Total à payer :</span>
                <span class="text-indigo-600">{{ number_format($commande->montanttotal, 2) }} €</span>
            </div>

            <form action="{{ route('secretaire.commandes.validate', $commande->numfacture) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-bold hover:bg-indigo-700 transition shadow-lg">
                    Valider et Facturer
                </button>
            </form>
        </div>
    </div>
</div>
@endsection