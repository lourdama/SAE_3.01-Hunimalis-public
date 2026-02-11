@extends('layouts.app')

@section('header', 'Mise à jour Fiche Animal')

@section('content')
<div class="max-w-6xl mx-auto">
    
    <div class="mb-6">
        <a href="{{ route('animaux.show', $animal->idanimal) }}" id="btn-retour" class="text-gray-500 hover:text-indigo-600 font-medium flex items-center transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Retour à la fiche (sans sauvegarder)
        </a>
    </div>

    <form id="main-form" action="{{ route('animaux.update', $animal->idanimal) }}" method="POST">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0"><i class="fas fa-exclamation-circle text-red-500"></i></div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Il y a des erreurs dans le formulaire :</h3>
                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-5 pb-2 border-b border-gray-100 flex items-center">
                        <i class="fas fa-edit mr-2 text-indigo-500"></i> Informations Générales
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nom <span class="text-red-500">*</span></label>
                            <input type="text" name="nomanimal" value="{{ old('nomanimal', $animal->nomanimal) }}" 
                                   class="w-full rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 {{ $errors->has('nomanimal') ? 'border-red-500 bg-red-50' : 'border-gray-300' }}">
                            @error('nomanimal') <p class="text-red-500 text-xs mt-1 italic">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Date Naissance</label>
                            <input type="date" name="datenaissanceanimal" 
                                   value="{{ old('datenaissanceanimal', $animal->datenaissanceanimal ? \Carbon\Carbon::parse($animal->datenaissanceanimal)->format('Y-m-d') : '') }}" 
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Espèce</label>
                            <select id="edit-espece" class="w-full border-gray-300 rounded-lg bg-gray-100 text-gray-600 cursor-not-allowed shadow-sm" disabled>
                                @foreach($especes as $esp)
                                    <option value="{{ $esp->idespece }}" {{ $animal->idespece == $esp->idespece ? 'selected' : '' }}>{{ $esp->espece }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="idespece" value="{{ $animal->idespece }}">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Race Principale</label>
                            <select name="idrace" id="edit-race" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                                <option value="">-- Inconnue / Sans race --</option>
                                @foreach($races as $race)
                                    <option value="{{ $race->idrace }}" data-espece="{{ $race->idespece }}" {{ old('idrace', $animal->idrace) == $race->idrace ? 'selected' : '' }}>
                                        {{ $race->raceanimal }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">
                                <i class="fas fa-random mr-1 text-gray-400"></i> Autre race (si croisement)
                            </label>
                            <select name="idracecroisement" id="edit-race-croisement" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                                <option value="">-- Non / Aucun croisement --</option>
                                @foreach($races as $race)
                                    <option value="{{ $race->idrace }}" data-espece="{{ $race->idespece }}" {{ old('idracecroisement', $animal->idracecroisement) == $race->idrace ? 'selected' : '' }}>
                                        {{ $race->raceanimal }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-400 mt-1 italic">Sélectionnez une seconde race uniquement si l'animal est croisé.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-5 pb-2 border-b border-gray-100 flex items-center">
                        <i class="fas fa-palette mr-2 text-pink-500"></i> Apparence Physique
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Couleur Principale</label>
                            <select name="idcouleurprincipale" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Non renseigné --</option>
                                @foreach($couleurs as $c)
                                    <option value="{{ $c->idcouleuranimal }}" {{ old('idcouleurprincipale', $animal->idcouleurprincipale) == $c->idcouleuranimal ? 'selected' : '' }}>
                                        {{ $c->couleuranimal }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Aspect Pelage</label>
                            <select name="idaspectpelage" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Non renseigné --</option>
                                @foreach($pelages as $p)
                                    <option value="{{ $p->idaspectpelage }}" {{ old('idaspectpelage', $animal->idaspectpelage) == $p->idaspectpelage ? 'selected' : '' }}>
                                        {{ $p->aspectpelage }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Taille du Poil</label>
                            <select name="idtaillepelage" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Non renseigné --</option>
                                @foreach($taillesPelage as $tp)
                                    @php
                                        $isSelected = $animal->taillePelages->contains('idtaillepelage', $tp->idtaillepelage);
                                        if(old('idtaillepelage')) $isSelected = old('idtaillepelage') == $tp->idtaillepelage;
                                    @endphp
                                    <option value="{{ $tp->idtaillepelage }}" {{ $isSelected ? 'selected' : '' }}>
                                        {{ $tp->taillepelage }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Couleur des Yeux</label>
                            <select name="idcouleursyeux" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Non renseigné --</option>
                                @foreach($yeux as $y)
                                    <option value="{{ $y->idcouleursyeux }}" {{ old('idcouleursyeux', $animal->idcouleursyeux) == $y->idcouleursyeux ? 'selected' : '' }}>
                                        {{ $y->couleuryeux }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-5 pb-2 border-b border-gray-100 flex items-center">
                        <i class="fas fa-notes-medical mr-2 text-green-600"></i> État de Santé & Sécurité
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                            <input type="checkbox" name="sterilise" value="1" {{ old('sterilise', $animal->sterilise) ? 'checked' : '' }} class="rounded text-green-600 h-5 w-5 focus:ring-green-500">
                            <span class="ml-3 font-medium text-gray-700">Stérilisé</span>
                        </label>
                        <label class="flex items-center p-3 border border-red-200 bg-red-50 rounded-lg hover:bg-red-100 cursor-pointer transition">
                            <input type="checkbox" name="griffeurmordeur" value="1" {{ old('griffeurmordeur', $animal->griffeurmordeur) ? 'checked' : '' }} class="rounded text-red-600 h-5 w-5 focus:ring-red-500">
                            <span class="ml-3 font-bold text-red-800">⚠️ Risque Griffeur / Mordeur</span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                            <input type="checkbox" name="protectioninterne" value="1" {{ old('protectioninterne', $animal->protectioninterne) ? 'checked' : '' }} class="rounded text-blue-600 h-5 w-5 focus:ring-blue-500">
                            <span class="ml-3 text-sm text-gray-700">Vermifuge à jour</span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                            <input type="checkbox" name="protectionexterne" value="1" {{ old('protectionexterne', $animal->protectionexterne) ? 'checked' : '' }} class="rounded text-blue-600 h-5 w-5 focus:ring-blue-500">
                            <span class="ml-3 text-sm text-gray-700">Anti-puces à jour</span>
                        </label>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-5 pb-2 border-b border-gray-100 flex items-center">
                        <i class="fas fa-brain mr-2 text-purple-600"></i> Comportements & Caractère
                    </h3>
                    
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Trait de Caractère Principal</label>
                        <select name="idtraitcaractere" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Choisir un trait dominant --</option>
                            @foreach($traits as $t)
                                <option value="{{ $t->idtraitcaractere }}" {{ old('idtraitcaractere', $animal->idtraitcaractere) == $t->idtraitcaractere ? 'selected' : '' }}>
                                    {{ $t->traitdecaractere }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="border-t border-gray-100 pt-4">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Badges Comportementaux (Sprint 2)</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($behaviors as $behavior)
                                @php
                                    $colorMap = ['danger' => 'red', 'warning' => 'yellow', 'success' => 'green', 'info' => 'blue'];
                                    $twColor = $colorMap[$behavior->color] ?? 'gray';
                                    $isChecked = old('behaviors') ? in_array($behavior->id, old('behaviors')) : $animal->behaviors->contains($behavior->id);
                                @endphp
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-{{ $twColor }}-50 cursor-pointer transition">
                                    <input type="checkbox" name="behaviors[]" value="{{ $behavior->id }}" {{ $isChecked ? 'checked' : '' }} class="rounded text-{{ $twColor }}-600 h-5 w-5 focus:ring-{{ $twColor }}-500">
                                    <div class="ml-3">
                                        <span class="block text-sm font-bold text-gray-700">{{ $behavior->name }}</span>
                                        @if($behavior->description)
                                            <span class="block text-xs text-gray-500">{{ Str::limit($behavior->description, 40) }}</span>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-1">
                <div class="bg-indigo-50 rounded-xl shadow-md border border-indigo-100 p-6 sticky top-6">
                    <h3 class="text-lg font-bold text-indigo-800 mb-4 flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i> Nouvelle Mesure
                    </h3>
                    <p class="text-xs text-indigo-600 mb-6 leading-relaxed">
                        Remplissez ces champs <strong>uniquement</strong> si vous souhaitez ajouter un point de mesure daté d'aujourd'hui.
                    </p>
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-indigo-700 uppercase mb-1">Poids (kg)</label>
                            <div class="relative rounded-md shadow-sm">
                                <input type="number" step="0.01" name="new_poids" value="{{ old('new_poids') }}" placeholder="{{ $animal->poids }}" class="block w-full pr-10 border-indigo-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 placeholder-gray-400">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"><span class="text-gray-500 sm:text-sm">kg</span></div>
                            </div>
                            @error('new_poids') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-indigo-700 uppercase mb-1">Taille (cm)</label>
                            <div class="relative rounded-md shadow-sm">
                                <input type="number" step="1" name="new_taille" value="{{ old('new_taille') }}" placeholder="{{ $animal->taille }}" class="block w-full pr-10 border-indigo-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 placeholder-gray-400">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"><span class="text-gray-500 sm:text-sm">cm</span></div>
                            </div>
                            @error('new_taille') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-indigo-700 uppercase mb-1">Température (°C)</label>
                            <div class="relative rounded-md shadow-sm">
                                <input type="number" step="0.1" name="new_temperature" value="{{ old('new_temperature') }}" placeholder="{{ $animal->temperature }}" class="block w-full pr-10 border-indigo-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 placeholder-gray-400">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"><span class="text-gray-500 sm:text-sm">°C</span></div>
                            </div>
                            @error('new_temperature') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="mt-8 pt-6 border-t border-indigo-200">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition transform hover:-translate-y-0.5 flex justify-center items-center">
                            <i class="fas fa-save mr-2"></i> Enregistrer Tout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script nonce="{{ $cspNonce }}">
    document.addEventListener('DOMContentLoaded', function() {
        const especeSelect = document.getElementById('edit-espece');
        
        const raceSelect = document.getElementById('edit-race');
        const raceCroiseSelect = document.getElementById('edit-race-croisement');

        const allRaces = Array.from(raceSelect.querySelectorAll('option'));
        const allRacesCroise = Array.from(raceCroiseSelect.querySelectorAll('option'));

        const currentRaceId = "{{ old('idrace', $animal->idrace) }}";
        const currentRaceCroiseId = "{{ old('idracecroisement', $animal->idracecroisement) }}";

        function filterSelect(selectElement, allOptions, selectedId, defaultText) {
            const selectedEspeceId = especeSelect.value;
            
            selectElement.innerHTML = ''; 

            const defaultOption = document.createElement('option');
            defaultOption.value = "";
            defaultOption.text = defaultText;
            selectElement.appendChild(defaultOption);

            if (selectedEspeceId) {
                allOptions.forEach(option => {
                    if ((option.dataset.espece === selectedEspeceId || !option.dataset.espece) && option.value !== "") {
                        const newOption = option.cloneNode(true);
                        selectElement.appendChild(newOption);
                    }
                });
            }
            
            selectElement.value = selectedId;
            if (selectElement.value === "") selectElement.selectedIndex = 0;
        }

        function filterAll() {
            filterSelect(raceSelect, allRaces, currentRaceId, "-- Inconnue / Sans race --");
            filterSelect(raceCroiseSelect, allRacesCroise, currentRaceCroiseId, "-- Non / Aucun croisement --");
        }

        filterAll();
        especeSelect.addEventListener('change', filterAll);


        let isDirty = false;
        const form = document.getElementById('main-form');
        const inputs = form.querySelectorAll('input, select, textarea');

        inputs.forEach(input => {
            input.addEventListener('change', () => isDirty = true);
            input.addEventListener('input', () => isDirty = true);
        });

        form.addEventListener('submit', () => isDirty = false);

        document.getElementById('btn-retour').addEventListener('click', function(e) {
            if (isDirty) {
                if (!confirm("Vous avez des modifications non enregistrées. Voulez-vous vraiment quitter cette page ?")) {
                    e.preventDefault();
                }
            }
        });

        window.addEventListener('beforeunload', function (e) {
            if (isDirty) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    });
</script>
@endsection