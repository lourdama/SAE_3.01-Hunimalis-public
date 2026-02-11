@extends('layouts.app')

@section('header', 'Configuration des Familles de Soins')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-indigo-600 font-medium flex items-center transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Retour au tableau de bord
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
            <p class="font-bold">Succès</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
            <p class="font-bold">Erreur</p>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 sticky top-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-plus-circle text-indigo-600 mr-2"></i> Nouvelle Famille
                </h3>
                <p class="text-sm text-gray-500 mb-6 text-justify">
                    Créez des regroupements pour organiser vos prestations (ex: lier "Bain" à la famille "Hygiène").
                </p>
                
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Nom de la Famille / Catégorie
                        </label>
                        <input type="text" name="libellecategorie" list="existing-categories" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 bg-gray-50 focus:bg-white transition"
                               placeholder="Ex: Soins du pelage" required>
                        
                        <datalist id="existing-categories">
                            @foreach($items->keys() as $catName)
                                <option value="{{ $catName }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Acte Technique (Sous-catégorie)
                        </label>
                        <input type="text" name="nomsouscategorie" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 bg-gray-50 focus:bg-white transition"
                               placeholder="Ex: Shampoing sec" required>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg transition shadow-lg transform hover:-translate-y-0.5">
                        Ajouter cette configuration
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            @if($items->isEmpty())
                <div class="flex flex-col items-center justify-center py-16 bg-white rounded-xl border-2 border-dashed border-gray-200">
                    <div class="bg-gray-50 p-4 rounded-full mb-3">
                        <i class="fas fa-layer-group text-3xl text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 font-medium">Aucune catégorie configurée.</p>
                    <p class="text-sm text-gray-400">Utilisez le formulaire pour commencer.</p>
                </div>
            @else
                @foreach($items as $categorieName => $subItems)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                            <h4 class="font-bold text-gray-800 text-lg flex items-center">
                                <span class="bg-indigo-600 text-white py-1 px-3 rounded text-xs uppercase tracking-wider mr-3 font-bold">Famille</span>
                                {{ $categorieName }}
                            </h4>
                            <span class="text-xs font-semibold text-gray-500 bg-white border border-gray-200 px-2 py-1 rounded">
                                {{ $subItems->count() }} actes liés
                            </span>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @foreach($subItems as $item)
                                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition group">
                                    <div class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-3 opacity-0 group-hover:opacity-100 transition"></i>
                                        <div>
                                            <p class="text-sm font-bold text-gray-700">
                                                {{ $item->sousCategorie->nomsouscategorie ?? 'Non défini' }}
                                            </p>
                                            @if($item->sousCategorie && $item->sousCategorie->prestations->count() > 0)
                                                <p class="text-xs text-indigo-500 mt-1">
                                                    <i class="fas fa-link mr-1"></i> Utilisé dans {{ $item->sousCategorie->prestations->count() }} prestation(s)
                                                </p>
                                            @else
                                                <p class="text-xs text-gray-400 mt-1 italic">Aucune prestation liée</p>
                                            @endif
                                        </div>
                                    </div>

                                    @if(isset($item->sousCategorie) && $item->sousCategorie->prestations->count() == 0)
                                        <form action="{{ route('categories.destroy', $item->idcategorieprestation) }}" method="POST" onsubmit="return confirm('Retirer cet élément de la liste ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-300 hover:text-red-500 p-2 rounded-full transition" title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection