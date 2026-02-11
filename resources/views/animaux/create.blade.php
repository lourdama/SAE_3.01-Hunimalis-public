@extends('layouts.app')

@section('header', 'Nouveau Patient')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('clients.show', $client->idclient) }}" class="flex items-center text-gray-600 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Retour au client : {{ $client->personne->prenompersonne }} {{ $client->personne->nompersonne }}
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
        <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center">
            <h2 class="text-white text-lg font-bold flex items-center">
                <i class="fas fa-paw mr-3"></i> Création fiche animal
            </h2>
        </div>

        <form action="{{ route('clients.animaux.store', $client->idclient) }}" method="POST" class="p-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nom de l'animal <span class="text-red-500">*</span></label>
                    <input type="text" name="nomanimal" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 border" placeholder="Ex: Rex">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Date de naissance</label>
                    <input type="date" name="datenaissanceanimal" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 border">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Espèce <span class="text-red-500">*</span></label>
                    <select name="idespece" id="select-espece" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white py-2 px-3 border">
                        <option value="">-- Choisir --</option>
                        @foreach ($especes as $espece)
                            <option value="{{ $espece->idespece }}">{{ $espece->espece }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Sexe <span class="text-red-500">*</span></label>
                    <select name="idsexe" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white py-2 px-3 border">
                        @foreach ($sexes as $sexe)
                            <option value="{{ $sexe->idsexe }}">{{ $sexe->sexeanimal }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Race</label>
                    <select name="idrace" id="select-race" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white py-2 px-3 border">
                        <option value="">-- Sélectionner l'espèce d'abord --</option>
                        @foreach ($races as $race)
                            <option value="{{ $race->idrace }}" data-espece="{{ $race->idespece }}">{{ $race->raceanimal }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Taille du poil</label>
                    <select name="idtaillepelage" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white py-2 px-3 border">
                        <option value="">-- Non spécifié --</option>
                        @foreach ($taillesPelage as $tp)
                            <option value="{{ $tp->idtaillepelage }}">{{ $tp->taillepelage }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
                <h3 class="text-sm font-bold text-gray-500 uppercase mb-3">Mesures à l'arrivée (Optionnel)</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600">Poids (kg)</label>
                        <input type="number" step="0.01" name="poids" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border py-1 px-2">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600">Taille (cm)</label>
                        <input type="number" step="1" name="taille" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border py-1 px-2">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow transition transform hover:-translate-y-0.5">
                    <i class="fas fa-save mr-2"></i> Créer la fiche
                </button>
            </div>
        </form>
    </div>
</div>

<script nonce="{{ $cspNonce }}">
    document.addEventListener('DOMContentLoaded', function() {
        const especeSelect = document.getElementById('select-espece');
        const raceSelect = document.getElementById('select-race');
        const allRaces = Array.from(raceSelect.options);

        function filterRaces() {
            const selectedEspece = especeSelect.value;
            raceSelect.innerHTML = '';
            const defaultOpt = document.createElement('option');
            defaultOpt.text = selectedEspece ? "-- Choisir une race --" : "-- D'abord l'espèce --";
            raceSelect.appendChild(defaultOpt);

            if(selectedEspece) {
                allRaces.forEach(opt => {
                    if(opt.dataset.espece === selectedEspece) raceSelect.appendChild(opt);
                });
            }
        }
        especeSelect.addEventListener('change', filterRaces);
        filterRaces(); 
    });
</script>
@endsection