@extends('layouts.app')

@section('header', 'Modifier Prestation')

@section('content')
<div class="container mx-auto max-w-6xl">
    <div class="mb-6">
        <a href="{{ route('prestations.index') }}" class="text-gray-600 hover:text-indigo-600 font-medium flex items-center transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Retour
        </a>
    </div>

    <form action="{{ route('prestations.update', $prestation->idprestation) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center border-b pb-2">
                        <i class="fas fa-edit text-indigo-500 mr-2"></i> Édition
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Désignation</label>
                            <input type="text" name="nomprestation" value="{{ old('nomprestation', $prestation->nomprestation) }}" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('nomprestation') border-red-500 @else border-gray-300 @enderror">
                            @error('nomprestation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Catégorie</label>
                                <select id="cat-select" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                                    <option value="">-- Choisir --</option>
                                    @foreach($groupedCategories as $libelle => $items)
                                        <option value="{{ $libelle }}"
                                            
                                            {{ ($prestation->sousCategorie->categorie->libellecategorie ?? '') == $libelle ? 'selected' : '' }}>
                                            {{ $libelle }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Sous-Catégorie</label>
                                <select name="idsouscategoriesoin" id="subcat-select" required class="w-full px-4 py-2 border rounded-lg bg-white @error('idsouscategoriesoin') border-red-500 @else border-gray-300 @enderror">
                                    <option value="{{ $prestation->idsouscategoriesoin }}">{{ $prestation->sousCategorie->nomsouscategorie ?? 'Sélectionner' }}</option>
                                </select>
                                @error('idsouscategoriesoin') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Taille Animal</label>
                                <select name="tailleanimal" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 bg-white">
                                    <option value="">-- Indifférent / Toutes tailles --</option>
                                    @foreach($corpulences as $corp)
                                        <option value="{{ $corp->corpulence }}" {{ old('tailleanimal', $prestation->tailleanimal) == $corp->corpulence ? 'selected' : '' }}>
                                            {{ $corp->corpulence }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tailleanimal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>


                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Longueur Poils</label>
                                <select name="taillepoils" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 bg-white">
                                    <option value="">-- Indifférent / Tous types --</option>
                                    <option value="Long">Long</option>
                                    <option value="Mi-long">Mi-long</option>
                                    <option value="Court">Court</option>
                                    <option value="Ras">Ras</option>
                                    <option value="Dur">Dur</option>
                                    <option value="Frisé">Frisé</option>
                            </select>

                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Type</label>
                            <select name="idtypeprestation" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('idtypeprestation') border-red-500 @else border-gray-300 @enderror">
                                @foreach($types as $type)
                                    <option value="{{ $type->idtypeprestation }}" {{ old('idtypeprestation', $prestation->idtypeprestation) == $type->idtypeprestation ? 'selected' : '' }}>
                                        {{ $type->tpeprestation }}
                                    </option>
                                @endforeach
                            </select>
                            @error('idtypeprestation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Espèces ciblées</label>
                            <div class="flex flex-wrap gap-3">
                                @foreach($especes as $esp)
                                <label class="cursor-pointer group relative">
                                    <input type="checkbox" name="especes[]" value="{{ $esp->idespece }}" 
                                        class="peer sr-only" 
                                        {{ (is_array(old('especes')) && in_array($esp->idespece, old('especes'))) || (!old('especes') && $prestation->especes->contains('idespece', $esp->idespece)) ? 'checked' : '' }}>
                                    <div class="px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-gray-600 peer-checked:bg-indigo-600 peer-checked:text-white transition font-medium text-sm flex items-center">
                                        {{ $esp->espece }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            @error('especes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="bg-indigo-50 rounded-xl shadow-md border border-indigo-100 p-6 sticky top-6">
                    <h3 class="text-lg font-bold text-indigo-900 mb-4">Tarification</h3>
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-indigo-800 uppercase mb-1">Prix TTC</label>
                            <input type="number" step="0.01" name="prix_ttc" id="prix_ttc" value="{{ old('prix_ttc', number_format($prestation->prix_ttc, 2, '.', '')) }}" required class="block w-full border rounded-lg p-2 text-xl font-bold @error('prix_ttc') border-red-500 @else border-indigo-300 @enderror">
                            @error('prix_ttc') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-indigo-800 uppercase mb-1">TVA (%)</label>
                                <input type="number" step="0.1" name="taxeapplicable" id="taxe" value="{{ old('taxeapplicable', $prestation->taxeapplicable) }}" required class="block w-full border border-indigo-300 rounded-md p-2">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">HT Actuel</label>
                                <div id="prix_ht_display" class="py-2 px-3 bg-gray-200 rounded text-gray-700 font-mono">{{ number_format($prestation->prixht, 2) }} €</div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-indigo-800 uppercase mb-1">Durée (min)</label>
                            <input type="number" name="dureeenminute" value="{{ old('dureeenminute', $prestation->dureeenminute) }}" required class="block w-full border rounded-md p-2 @error('dureeenminute') border-red-500 @else border-indigo-300 @enderror">
                            @error('dureeenminute') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-indigo-200">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg">Mettre à jour</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', function() {
    const categoriesData = @json($groupedCategories);
    const catSelect = document.getElementById('cat-select');
    const subSelect = document.getElementById('subcat-select');
    
    const currentSubId = "{{ old('idsouscategoriesoin', $prestation->idsouscategoriesoin) }}";

    function updateSubCats() {
        const label = catSelect.value;
        subSelect.innerHTML = '<option value="">-- Choisir --</option>';
        
        if (label && categoriesData[label]) {
            categoriesData[label].forEach(item => {
                if(item.sous_categorie) {
                    const opt = document.createElement('option');
                    opt.value = item.sous_categorie.idsouscategoriesoin;
                    opt.text = item.sous_categorie.nomsouscategorie;
                    if(opt.value == currentSubId) opt.selected = true;
                    subSelect.appendChild(opt);
                }
            });
        }
    }

    catSelect.addEventListener('change', updateSubCats);

    if(currentSubId) {
        if(!catSelect.value) {
             for (const [label, items] of Object.entries(categoriesData)) {
                const found = items.find(item => item.sous_categorie && item.sous_categorie.idsouscategoriesoin == currentSubId);
                if(found) {
                    catSelect.value = label;
                    break;
                }
            }
        }
    }
    
    if(catSelect.value) updateSubCats();

    const inputTTC = document.getElementById('prix_ttc');
    const inputTaxe = document.getElementById('taxe');
    const displayHT = document.getElementById('prix_ht_display');

    function calcHT() {
        const ttc = parseFloat(inputTTC.value) || 0;
        const taxe = parseFloat(inputTaxe.value) || 0;
        const ht = ttc / (1 + (taxe / 100));
        displayHT.textContent = ht.toFixed(2) + ' €';
    }

    inputTTC.addEventListener('input', calcHT);
    inputTaxe.addEventListener('input', calcHT);
    
    if(inputTTC.value) calcHT();
});
</script>
@endsection