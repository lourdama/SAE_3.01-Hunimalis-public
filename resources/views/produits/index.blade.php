@extends('layouts.app')

@section('header', 'Catalogue Produits')

@section('content')

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6 border-t-4 border-indigo-500">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-gray-700">Filtrer le catalogue</h2>
        <span class="text-sm text-gray-500">{{ $produits->count() }} résultats</span>
    </div>
    
    <form action="{{ route('produits.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        
        <div class="col-span-1 md:col-span-2">
            <label for="nom" class="block text-xs font-bold text-gray-500 uppercase mb-1">Nom du produit</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input type="text" name="nomproduit" id="nom" value="{{ request('nomproduit') }}" 
                        class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2 border" 
                        placeholder="Ex: Litière, ciseaux...">
            </div>
        </div>

        <div>
            <label for="categorie" class="block text-xs font-bold text-gray-500 uppercase mb-1">Catégorie</label>
            <select name="categorie" id="categorie" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2 border bg-white">
                <option value="">-- Toutes --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->idsouscategorieproduit }}" 
                        {{ request('categorie') == $cat->idsouscategorieproduit ? 'selected' : '' }}>
                        {{ $cat->libellesouscategorie }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="prix_max" class="block text-xs font-bold text-gray-500 uppercase mb-1">Prix Max HT</label>
            <div class="relative">
                <input type="number" name="prix_max" id="prix_max" value="{{ request('prix_max') }}" 
                        class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2 border pr-8" 
                        placeholder="Ex: 50">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">€</span>
                </div>
            </div>
        </div>

        <div class="md:col-span-4 flex justify-end space-x-3 mt-2">
            @if(request()->has('nomproduit') || request()->has('categorie') || request()->has('prix_max'))
                <a href="{{ route('produits.index') }}" class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                    Réinitialiser
                </a>
            @endif
            <button type="submit" class="px-6 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none transition">
                <i class="fas fa-filter mr-2"></i> Filtrer
            </button>
        </div>
    </form>
</div>
<div class="flex justify-between items-center mb-6">
    <h2 class="text-gray-700 text-lg font-medium">Gestion des Stocks</h2>
    <a href="{{ route('produits.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">
        <i class="fas fa-plus mr-2"></i> Nouveau Produit
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Image</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nom</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Catégorie</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Prix Vente HT</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Prix TTC</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Stock</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produits as $produit)
            <tr>
                <td class="px-3 py-3 border-b border-gray-200 bg-white text-sm">
                    @if($produit->imagepath)
                        <img src="{{ asset('image/'.$produit->imagepath) }}" width="100" class="rounded-lg shadow h-20 w-20 object-cover">
                    @endif
                </td>
                
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <div class="font-bold text-gray-900">{{ $produit->nomproduit }}</div>
                    <div class="text-gray-500 text-xs">{{ $produit->numserie ?? 'Sans réf' }}</div>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <span class="px-2 py-1 font-semibold leading-tight text-blue-700 bg-blue-100 rounded-full">
                        {{ $produit->sousCategorie->libellesouscategorie ?? '-' }}
                    </span>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    {{ number_format($produit->prixht, 2) }} €
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm font-bold">
                    {{ number_format($produit->prix_ttc, 2) }} €
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm font-bold">
                    {{number_format($produit->stock)}}
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-right">
                    <form action="{{ route('produits.destroy', $produit->idproduit) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?');">
                        <a href="{{ route('produits.show', $produit->idproduit) }}"
                            class="text-indigo-700 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 p-2 rounded-full transition mr-2 inline-block"
                            title="Voir la fiche">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('produits.edit', $produit->idproduit) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 p-2 rounded-full transition mr-2 inline-block" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </a>  
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="15" class="px-6 py-10 text-center text-gray-500">
                    <div class="flex flex-col items-center justify-center">
                        <i class="fas fa-box-open text-4xl text-gray-300 mb-3"></i>
                        <p>Aucun produit ne correspond à vos critères.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4 p-4  ">
        {{ $produits->links() }}
    </div>
</div>
@endsection