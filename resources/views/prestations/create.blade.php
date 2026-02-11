@extends('layouts.app')

@section('header', 'Ajouter une Prestation')

@section('content')
<div class="container mx-auto max-w-6xl">
    <div class="mb-6">
        <a href="{{ route('prestations.index') }}" class="text-gray-600 hover:text-indigo-600 font-medium flex items-center transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Retour au catalogue
        </a>
    </div>

    <form action="{{ route('prestations.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center border-b pb-2">
                        <i class="fas fa-info-circle text-indigo-500 mr-2"></i> Informations du Service
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Désignation <span class="text-red-500">*</span></label>
                            <input type="text" name="nomprestation" value="{{ old('nomprestation') }}" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('nomprestation') border-red-500 @else border-gray-300 @enderror">
                            @error('nomprestation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Catégorie</label>
                                <select id="cat-select" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 bg-white">
                                    <option value="">-- Choisir une catégorie --</option>
                                    @foreach($groupedCategories as $libelle => $items)
                                        <option value="{{ $libelle }}">{{ $libelle }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Sous-Catégorie <span class="text-red-500">*</span></label>
                                <select name="idsouscategoriesoin" id="subcat-select" required disabled class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 bg-gray-50 @error('idsouscategoriesoin') border-red-500 @else border-gray-300 @enderror">
                                    <option value="">-- Sélectionner la catégorie d'abord --</option>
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
                                        <option value="{{ $corp->corpulence }}" {{ old('tailleanimal') == $corp->corpulence ? 'selected' : '' }}>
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
                                    <option value="{{ $type->idtypeprestation }}" {{ old('idtypeprestation') == $type->idtypeprestation ? 'selected' : '' }}>{{ $type->tpeprestation }}</option>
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
                                           {{ in_array($esp->idespece, old('especes', [])) ? 'checked' : '' }}>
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
                            <input type="number" step="0.01" name="prix_ttc" id="prix_ttc" value="{{ old('prix_ttc') }}" required class="block w-full border rounded-lg focus:ring-indigo-500 p-2 text-xl font-bold @error('prix_ttc') border-red-500 @else border-indigo-300 @enderror">
                            @error('prix_ttc') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-indigo-800 uppercase mb-1">TVA (%)</label>
                                <input type="number" step="0.1" name="taxeapplicable" id="taxe" value="{{ old('taxeapplicable', 20) }}" required class="block w-full border border-indigo-300 rounded-md p-2">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">HT Calculé</label>
                                <div id="prix_ht_display" class="py-2 px-3 bg-gray-200 rounded text-gray-700 font-mono">0.00 €</div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-indigo-800 uppercase mb-1">Durée (min)</label>
                            <input type="number" name="dureeenminute" value="{{ old('dureeenminute', 30) }}" required class="block w-full border rounded-md p-2 @error('dureeenminute') border-red-500 @else border-indigo-300 @enderror">
                            @error('dureeenminute') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-indigo-200">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg">Enregistrer</button>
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
    
    const oldSubCatId = "{{ old('idsouscategoriesoin') }}";

    function updateSubCats() {
        const label = catSelect.value;
        subSelect.innerHTML = '<option value="">-- Choisir une sous-catégorie --</option>';
        
        if (label && categoriesData[label]) {
            subSelect.disabled = false;
            subSelect.classList.remove('bg-gray-50');
            subSelect.classList.add('bg-white');
            
            categoriesData[label].forEach(item => {
                if(item.sous_categorie) {
                    const opt = document.createElement('option');
                    opt.value = item.sous_categorie.idsouscategoriesoin;
                    opt.text = item.sous_categorie.nomsouscategorie;
                    
                    if(oldSubCatId && opt.value == oldSubCatId) {
                        opt.selected = true;
                    }
                    
                    subSelect.appendChild(opt);
                }
            });
        } else {
            subSelect.disabled = true;
            subSelect.classList.add('bg-gray-50');
        }
    }

    catSelect.addEventListener('change', updateSubCats);

    if(oldSubCatId) {
        for (const [label, items] of Object.entries(categoriesData)) {
            const found = items.find(item => item.sous_categorie && item.sous_categorie.idsouscategoriesoin == oldSubCatId);
            if(found) {
                catSelect.value = label;
                updateSubCats();
                break;
            }
        }
    }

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