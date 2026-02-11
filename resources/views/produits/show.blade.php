@extends('layouts.app')

@section('header', 'Détails du Produit')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    
    <div class="mb-6 flex justify-center">
        @if($produit->imagepath)
            <div class="relative w-full h-64 bg-gray-50 rounded-lg border border-gray-200 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('image/' . $produit->imagepath) }}" 
                     alt="{{ $produit->nomproduit }}" 
                     class="max-h-full w-full object-contain">
            </div>
        @else
            <div class="w-full h-40 border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center bg-gray-50 text-gray-400">
                <i class="fas fa-image text-4xl mb-2"></i>
                <p>Aucune image disponible</p>
            </div>
        @endif
    </div>

    <div class="mb-4">
        <label class="block mb-2 text-sm font-bold text-gray-500 uppercase">Nom du produit</label>
        <div class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-50 text-gray-900 font-semibold text-lg">
            {{ $produit->nomproduit }}
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block mb-2 text-sm font-bold text-gray-500 uppercase">Catégorie</label>
            <div class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-50 text-gray-800">
                
                {{ $produit->sousCategorie->libellesouscategorie ?? 'Non catégorisé' }}
            </div>
        </div>
        <div>
            <label class="block mb-2 text-sm font-bold text-gray-500 uppercase">Réf / N° Série</label>
            <div class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-50 text-gray-800">
                {{ $produit->numserie ?? '-' }}
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div>
            <label class="block mb-2 text-sm font-bold text-gray-500 uppercase">Prix Achat HT</label>
            <div class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-50 text-gray-800">
                {{ number_format($produit->prixachat, 2) }} €
            </div>
        </div>
        <div>
            <label class="block mb-2 text-sm font-bold text-gray-500 uppercase">Prix Vente HT</label>
            <div class="w-full px-3 py-2 border border-indigo-200 rounded bg-indigo-50 text-indigo-700 font-bold">
                {{ number_format($produit->prixht, 2) }} €
            </div>
        </div>
        <div>
            <label class="block mb-2 text-sm font-bold text-gray-500 uppercase">TVA (%)</label>
            <div class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-50 text-gray-800">
                {{ number_format($produit->taxeapplicable, 2) }} %
            </div>
        </div>
        
        <div>
            <label class="block mb-2 text-sm font-bold text-gray-500 uppercase">Prix TTC (Estimé)</label>
            <div class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-50 text-gray-800 font-bold">
                {{ number_format($produit->prixht * (1 + ($produit->taxeapplicable / 100)), 2) }} €
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="block mb-2 text-sm font-bold text-gray-500 uppercase">Stock disponible</label>
            <div class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-50 text-gray-800 flex items-center justify-between">
                <span class="font-bold {{ $produit->stock <= 5 ? 'text-red-600' : 'text-green-600' }}">
                    {{ $produit->stock }} unités
                </span>
                @if($produit->stock <= 5)
                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Stock Faible</span>
                @endif
            </div>
        </div>
    </div>

    <div class="flex justify-between items-center mt-8 border-t pt-6">
        <a href="{{ route('produits.index') }}" class="text-gray-600 hover:text-gray-900 font-semibold flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Retour
        </a>

        <div class="flex space-x-3">
            <form action="{{ route('produits.destroy', $produit->idproduit) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 font-bold py-2 px-4 rounded shadow transition">
                    <i class="fas fa-trash mr-2"></i> Supprimer
                </button>
            </form>

            <a href="{{ route('produits.edit', $produit->idproduit) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded shadow transition">
                <i class="fas fa-edit mr-2"></i> Modifier
            </a>
        </div>
    </div>

</div>
@endsection