@extends('layouts.app')

@section('header', 'Catalogue des Prestations')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6 border-t-4 border-indigo-500">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-700">Filtrer le catalogue</h2>
            <span class="text-sm text-gray-500">{{ $prestations->count() }} résultats</span>
        </div>
        
        <form action="{{ route('prestations.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            
            <div class="col-span-1 md:col-span-2">
                <label for="nom" class="block text-xs font-bold text-gray-500 uppercase mb-1">Nom de la prestation</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" name="nom" id="nom" value="{{ request('nom') }}" 
                           class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2 border" 
                           placeholder="Ex: Tonte, Bain...">
                </div>
            </div>

            <div>
                <label for="categorie" class="block text-xs font-bold text-gray-500 uppercase mb-1">Catégorie</label>
                <select name="categorie" id="categorie" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2 border bg-white">
                    <option value="">-- Toutes --</option>
                    @foreach($categories as $libelle => $groupe)
                        <optgroup label="{{ $libelle }}">
                            @foreach($groupe as $item)
                                @if($item->sousCategorie)
                                    <option value="{{ $item->idsouscategoriesoin }}" {{ request('categorie') == $item->idsouscategoriesoin ? 'selected' : '' }}>
                                        {{ $item->sousCategorie->nomsouscategorie }}
                                    </option>
                                @endif
                            @endforeach
                        </optgroup>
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
                @if(request()->has('nom') || request()->has('categorie') || request()->has('prix_max'))
                    <a href="{{ route('prestations.index') }}" class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                        Réinitialiser
                    </a>
                @endif
                <button type="submit" class="px-6 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none transition">
                    <i class="fas fa-filter mr-2"></i> Filtrer
                </button>
            </div>
        </form>
    </div>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-4">
        <h3 class="text-xl font-bold text-gray-800 flex items-center">
            Liste des Services
        </h3>
        <a href="{{ route('prestations.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none transition">
            <i class="fas fa-plus mr-2"></i> Nouvelle prestation
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Désignation</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type & Catégorie</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cible (Espèces)</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarif & Durée</th>
                        <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($prestations as $prestation)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-900">{{ $prestation->nomprestation }}</div>
                            @if($prestation->tailleanimal || $prestation->taillepoils)
                                <div class="text-xs text-gray-500 mt-1 flex space-x-2">
                                    @if($prestation->tailleanimal)
                                        <span class="bg-gray-100 px-2 py-0.5 rounded border">Taille: {{ $prestation->tailleanimal }}</span>
                                    @endif
                                    @if($prestation->taillepoils)
                                        <span class="bg-gray-100 px-2 py-0.5 rounded border">Poils: {{ $prestation->taillepoils }}</span>
                                    @endif
                                </div>
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 mb-1">
                                {{ $prestation->sousCategorie->nomsouscategorie ?? 'Autre' }}
                            </span>
                            <div class="text-xs text-gray-500">{{ $prestation->type->tpeprestation ?? 'Standard' }}</div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1 mb-1">
                                @forelse($prestation->especes as $espece)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                                        {{ $espece->espece == 'Chat' ? 'bg-purple-100 text-purple-800' : 
                                          ($espece->espece == 'Chien' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                        {{ $espece->espece }}
                                    </span>
                                @empty
                                    <span class="text-xs text-gray-400 italic">Toutes espèces</span>
                                @endforelse
                            </div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">{{ number_format($prestation->prixht, 2) }} € <span class="text-xs font-normal text-gray-500">HT</span></div>
                            <div class="text-xs text-gray-500 mt-1 flex items-center">
                                <i class="fas fa-clock mr-1"></i> {{ $prestation->dureeenminute }} min
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('prestations.show', $prestation->idprestation) }}"
                               class="text-indigo-700 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 p-2 rounded-full transition mr-2 inline-block"
                               title="Voir la fiche">
                                <i class="fas fa-eye"></i>
                            </a>

                            <form action="{{ route('prestations.destroy', $prestation->idprestation) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cette prestation ?');" class="inline-block">
                                <a href="{{ route('prestations.edit', $prestation->idprestation) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 p-2 rounded-full transition mr-2 inline-block" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>    
                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-full transition" title="Supprimer">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-box-open text-4xl text-gray-300 mb-3"></i>
                                <p>Aucune prestation ne correspond à vos critères.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection