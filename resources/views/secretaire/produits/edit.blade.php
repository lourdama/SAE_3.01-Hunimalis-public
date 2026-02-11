@extends('layouts.secretaire')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('secretaire.produits.index') }}" class="text-gray-500 hover:text-indigo-600 transition flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-800">Mise à jour du Stock : {{ $produit->nomproduit }}</h2>
        </div>
        
        <form action="{{ route('secretaire.produits.update', $produit->idproduit) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-8">
                
                
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <h3 class="font-bold text-blue-800 mb-2">Informations</h3>
                    <p class="text-sm text-blue-700">{{ $produit->description ?? 'Pas de description' }}</p>
                    <div class="mt-2 flex gap-4 text-sm">
                        <span class="font-semibold">Prix HT : {{ number_format($produit->prixht, 2) }} €</span>
                        <span class="font-semibold">Série : {{ $produit->numserie ?? 'N/A' }}</span>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <h4 class="font-bold text-gray-500 uppercase text-xs mb-4">État actuel (Calculé)</h4>
                        
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600 text-sm">Commandés (Non livrés)</span>
                            <span class="font-bold text-gray-800">{{ $reserve }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                            <span class="text-gray-600 text-sm">Disponible Client (Prév.)</span>
                            <span class="font-bold text-indigo-600 text-lg">{{ $produit->stock_previsionnel }}</span>
                        </div>
                        <p class="text-xs text-gray-400 mt-2 italic">
                            * Le stock prévisionnel est ce que voient les clients. Il est calculé automatiquement : Stock Réel - Commandés.
                        </p>
                    </div>

                    
                    <div>
                        <label for="stock" class="block text-sm font-bold text-gray-800 mb-2">
                            Stock Réel (Physique)
                        </label>
                        <div class="relative">
                            <input type="number" name="stock" id="stock" value="{{ old('stock', $produit->stock) }}" min="0"
                                   class="block w-full bg-white border border-gray-300 text-gray-900 py-3 px-4 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm text-xl font-bold">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm">unités</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            Modifiez cette valeur après un inventaire ou un réassort.
                        </p>
                        @error('stock')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>

            <div class="mt-8 flex justify-end gap-4 pt-6 border-t border-gray-100">
                <a href="{{ route('secretaire.produits.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-semibold transition">
                    Annuler
                </a>
                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-bold shadow-md transition transform hover:-translate-y-0.5">
                    <i class="fas fa-save mr-2"></i> Mettre à jour le stock
                </button>
            </div>
        </form>
    </div>
</div>
@endsection