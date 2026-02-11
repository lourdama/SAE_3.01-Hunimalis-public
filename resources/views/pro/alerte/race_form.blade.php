@extends('layouts.app')

@section('header', 'Campagne de Prévention')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">

    
    <div class="mb-6">
        <a href="{{ route('animaux.index') }}" class="flex items-center text-gray-600 hover:text-indigo-600 transition font-medium">
            <i class="fas fa-arrow-left mr-2"></i> Retour à la liste des animaux
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6 relative z-50">
        <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-search text-indigo-600 mr-2"></i> Rechercher par Race ou Espèce
        </h2>
        
        <form method="GET" action="{{ route('pro.alertes.race.form') }}" id="raceFilterForm" autocomplete="off">
            <div class="flex gap-4 relative">
                <div class="flex-grow relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-dog text-gray-400"></i>
                    </div>
                    
                    
                    <input type="text" name="race" id="race_input" 
                           value="{{ $targetRace ?? '' }}"
                           placeholder="Tapez 'Chat', 'Labrador' ..."
                           class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3">
                    
                    <ul id="suggestions-list" class="absolute left-0 right-0 bg-white border border-gray-200 rounded-b-lg shadow-lg mt-1 max-h-60 overflow-y-auto hidden z-50">
                    
                    </ul>
                </div>

                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow transition">
                    Rechercher
                </button>
                
                @if(isset($targetRace))
                    <a href="{{ route('pro.alertes.race.form') }}" class="bg-gray-100 text-gray-600 hover:bg-gray-200 font-bold py-3 px-6 rounded-lg transition border border-gray-300">
                        Réinitialiser
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if(isset($animaux) && $animaux->isNotEmpty())
        <form action="{{ route('pro.alertes.preview') }}" method="POST">
            @csrf
            <input type="hidden" name="race_name" value="{{ $targetRace }}">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-700">
                        {{ $animaux->count() }} résultat(s) pour "{{ $targetRace }}"
                    </h3>
                    <div class="flex gap-2">
                        <button type="button" onclick="toggleAll(this)" class="text-xs bg-white border border-gray-300 px-3 py-1 rounded hover:bg-gray-50">
                            Tout cocher
                        </button>
                    </div>
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left w-10"><input type="checkbox" id="selectAllMain" onchange="toggleAll(this)"></th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Animal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Propriétaire</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Race / Espèce</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($animaux as $animal)
                            <tr class="hover:bg-gray-50 transition cursor-pointer" onclick="document.getElementById('cb_{{ $animal->idanimal }}').click()">
                                <td class="px-6 py-4" onclick="event.stopPropagation()">
                                    <input type="checkbox" name="animal_ids[]" value="{{ $animal->idanimal }}" id="cb_{{ $animal->idanimal }}" class="item-checkbox rounded text-indigo-600">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 mr-3">
                                            <i class="fas fa-paw"></i>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $animal->nomanimal }}</div>
                                            <div class="text-sm text-gray-500">{{ $animal->espece->espece ?? '?' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $animal->client->personne->prenompersonne ?? '' }} {{ $animal->client->personne->nompersonne ?? '' }}</div>
                                    <div class="text-sm text-gray-500">{{ $animal->client->personne->email ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ $animal->race->raceanimal ?? $animal->espece->espece }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="p-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg shadow flex items-center gap-2">
                        <i class="fas fa-envelope-open-text"></i> Préparer le courrier
                    </button>
                </div>
            </div>
        </form>
    @elseif(isset($targetRace))
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded shadow-sm mt-4">
            <p class="text-sm text-yellow-700"><i class="fas fa-info-circle mr-1"></i> Aucun résultat pour <strong>{{ $targetRace }}</strong>.</p>
        </div>
    @endif
</div>

<script nonce="{{ $cspNonce }}">
    let allData = [];
    document.addEventListener('DOMContentLoaded', function() {
        fetch("{{ route('animaux.races.autocomplete') }}")
            .then(res => res.json())
            .then(data => { allData = data; });
    });

    const input = document.getElementById('race_input');
    const list = document.getElementById('suggestions-list');

    function levenshtein(a, b) {
        if(a.length == 0) return b.length; 
        if(b.length == 0) return a.length; 
        var matrix = [];
        var i;
        for(i = 0; i <= b.length; i++){ matrix[i] = [i]; }
        var j;
        for(j = 0; j <= a.length; j++){ matrix[0][j] = j; }
        for(i = 1; i <= b.length; i++){
            for(j = 1; j <= a.length; j++){
                if(b.charAt(i-1) == a.charAt(j-1)){
                    matrix[i][j] = matrix[i-1][j-1];
                } else {
                    matrix[i][j] = Math.min(matrix[i-1][j-1] + 1, Math.min(matrix[i][j-1] + 1, matrix[i-1][j] + 1));
                }
            }
        }
        return matrix[b.length][a.length];
    }

    input.addEventListener('input', function() {
        const val = this.value.toLowerCase();
        list.innerHTML = '';
        
        if (!val || val.length < 2) {
            list.classList.add('hidden');
            return;
        }

        const filtered = allData.filter(item => {
            const label = item.label.toLowerCase();
            return label.includes(val) || levenshtein(val, label) <= 3;
        }).slice(0, 8); 

        if (filtered.length > 0) {
            list.classList.remove('hidden');
            filtered.forEach(item => {
                const li = document.createElement('li');
                const badgeColor = item.type === 'Espèce' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800';
                
                li.className = "px-4 py-2 hover:bg-gray-100 cursor-pointer flex justify-between items-center border-b border-gray-100 last:border-0";
                li.innerHTML = `
                    <span class="font-medium text-gray-800">${item.label}</span>
                    <span class="text-xs ${badgeColor} px-2 py-0.5 rounded-full">${item.type}</span>
                `;
                
                li.onclick = () => {
                    input.value = item.label;
                    list.classList.add('hidden');
                    document.getElementById('raceFilterForm').submit();
                };
                list.appendChild(li);
            });
        } else {
            list.classList.add('hidden');
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target !== input && e.target !== list) {
            list.classList.add('hidden');
        }
    });

    function toggleAll(source) {
        document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = source.checked || (source.tagName === 'BUTTON' && !cb.checked));
        if(source.tagName === 'BUTTON') document.getElementById('selectAllMain').checked = true;
    }
</script>
@endsection