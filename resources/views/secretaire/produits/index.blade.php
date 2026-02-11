@extends('layouts.secretaire')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
            <span class="text-indigo-600 bg-indigo-50 p-2 rounded-lg"><i class="fas fa-boxes"></i></span>
            Gestion des Produits & Stocks
        </h1>
    </div>

    <div class="bg-white shadow-sm rounded-xl p-6 mb-8 border border-gray-100">
        <form action="{{ route('secretaire.produits.index') }}" method="GET" class="flex gap-4">
            <div class="flex-1 relative">
                <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                <input type="text" name="search" value="{{ $search }}" 
                       class="block w-full pl-11 bg-gray-50 border border-gray-200 text-gray-800 py-3 px-4 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                       placeholder="Rechercher par nom, description ou numéro de série...">
            </div>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition">
                Filtrer
            </button>
        </form>
    </div>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Produit</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Référence</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Stock Réel (BDD)</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Stock Client (Prév.)</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($produits as $produit)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-900">{{ $produit->nomproduit }}</div>
                            <div class="text-xs text-gray-500 truncate max-w-xs">{{ $produit->description }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $produit->numserie ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-center bg-gray-50">
                             <span class="text-sm font-bold text-gray-800">{{ $produit->stock }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($produit->stock_previsionnel <= 0)
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold">Rupture</span>
                            @elseif($produit->stock_previsionnel < 5)
                                <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-xs font-bold">{{ $produit->stock_previsionnel }} (Faible)</span>
                            @else
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">{{ $produit->stock_previsionnel }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('secretaire.produits.edit', $produit->idproduit) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-lg transition">
                                <i class="fas fa-edit mr-1"></i> Modifier
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                            Aucun produit trouvé.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $produits->links() }}
        </div>
    </div>
</div>
@endsection