@extends('layouts.app')

@section('header', 'Liste des Animaux')

@section('content')
<div class="max-w-6xl mx-auto">
    
    
    <div class="flex justify-between items-center mb-6">
    </div>
        <div class="flex justify-end mb-4">
        <a href="{{ route('clients.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
            <i class="fas fa-info-circle mr-1"></i> Pour ajouter un animal, allez sur la fiche du client concerné.
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Nos Animaux</h2>
        
        <div class="flex space-x-3">
            @if(isset($search) && $search != '')
                <a href="{{ route('pro.alertes.race.form', ['race' => $search]) }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow flex items-center transition-all transform hover:-translate-y-0.5">
                    <i class="fas fa-bullhorn mr-2"></i> Préparer l'envoi pour "{{ $search }}"
                </a>
            @else
                <a href="{{ route('pro.alertes.race.form') }}" 
                   class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded shadow flex items-center transition-all">
                    <i class="fas fa-bullhorn mr-2"></i> Alerte par Race
                </a>
            @endif
        </div>
    </div>

    
    <div class="bg-white p-6 rounded-lg shadow-md mb-6 border border-gray-200">
        <form method="GET" action="{{ route('animaux.index') }}">
            <div>
                <label for="search_input" class="block text-sm font-bold text-gray-700 mb-1">Recherche (Nom, Race, Espèce, Client)</label>
                <div class="flex space-x-3">
                    <input type="text" name="search" id="search_input" 
                           value="{{ $search ?? '' }}" 
                           placeholder="Ex: Rex, Chat, Berger, Dupont..."
                           class="flex-grow border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-3">
                    
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow transition-all">
                        <i class="fas fa-search"></i>
                    </button>
                    
                    @if(request('search'))
                        <a href="{{ route('animaux.index') }}" 
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg shadow transition-all flex items-center justify-center whitespace-nowrap"
                           title="Supprimer le filtre">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
                <p class="text-xs text-gray-500 mt-2">Astuce : Tapez une race (ex: "Boerbull") puis cliquez sur "Préparer l'envoi" pour lancer une campagne d'alerte.</p>
            </div>
        </form>
    </div>

    
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Nom
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        ID / Naissance
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Espèce / Race
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Propriétaire
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Email
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                @if($animaux->isEmpty())
                    <tr>
                        <td colspan="6" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-500 py-10">
                            Aucun animal trouvé.
                        </td>
                    </tr>
                @else
                    @foreach($animaux as $animal)
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <div class="flex items-center">
                                <div class="ml-3">
                                    <p class="text-gray-900 font-bold whitespace-no-wrap">{{ $animal->nomanimal }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 font-semibold whitespace-no-wrap">
                                #{{ $animal->idanimal }}
                            </p>
                            <p class="text-gray-500 text-xs">
                                @if($animal->datenaissanceanimal)
                                    Né(e) le {{ \Carbon\Carbon::parse($animal->datenaissanceanimal)->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap">{{ $animal->espece->espece ?? '?' }}</p>
                            <p class="text-gray-500 text-xs">{{ $animal->race->raceanimal ?? 'Inconnue' }}</p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap">
                                {{ $animal->client->personne->nompersonne ?? '' }} {{ $animal->client->personne->prenompersonne ?? '' }}
                            </p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            @php
                                $displayEmail = null;
                                if($animal->client && $animal->client->personne && !empty($animal->client->personne->email)) {
                                    $displayEmail = $animal->client->personne->email;
                                } elseif($animal->client && !empty($animal->client->email)) {
                                    $displayEmail = $animal->client->email;
                                }
                            @endphp

                            @if($displayEmail)
                                <span class="text-green-600 text-xs flex items-center">
                                    <i class="fas fa-envelope mr-1"></i> {{ $displayEmail }}
                                </span>
                            @else
                                <span class="text-red-400 text-xs italic"><i class="fas fa-times"></i> Pas d'email</span>
                            @endif
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                            <a href="{{ route('animaux.show', $animal->idanimal) }}" class="text-indigo-600 hover:text-indigo-900 mr-3" title="Voir">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('animaux.edit', $animal->idanimal) }}" class="text-green-600 hover:text-green-900" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    
    <div class="mt-4">
        {{ $animaux->links() }}
    </div>
</div>


<script nonce="{{ $cspNonce }}" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script nonce="{{ $cspNonce }}" src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<script nonce="{{ $cspNonce }}">
    $(function() {
        $("#race_input").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('animaux.races.autocomplete') }}", 
                    dataType: "json",
                    data: { term: request.term },
                    success: function(data) { response(data); },
                    error: function() { response([]); } 
                });
            },
            minLength: 1,
            select: function(event, ui) {
                $('#race_input').val(ui.item.value);
                $('#raceFilterForm').submit(); 
            }
        });
    });
</script>
@endsection