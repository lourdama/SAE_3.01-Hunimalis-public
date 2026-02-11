@extends('layouts.app')

@section('header', 'Validation de la Société')

@section('content')
<div class="max-w-6xl mx-auto">
    
    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-8">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    Pour valider votre inscription et apparaître dans les recherches, un entretien avec Hunimalis est nécessaire.
                    Proposez une date ci-dessous.
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Proposer une date</h3>
            
            <form method="POST" action="{{ route('pro.validation.rendezvous.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date souhaitée</label>
                    <input type="date" 
                           name="daterdv" 
                           value="{{ old('daterdv') }}"
                           class="w-full rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('daterdv') border-red-500 text-red-900 @else border-gray-300 @enderror" 
                           required>
                    @error('daterdv')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Heure souhaitée</label>
                    <input type="time" 
                           name="heurerdv" 
                           value="{{ old('heurerdv') }}"
                           class="w-full rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('heurerdv') border-red-500 text-red-900 @else border-gray-300 @enderror" 
                           required>
                    @error('heurerdv')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Commentaire (optionnel)</label>
                    <textarea name="commentaire" 
                              rows="3" 
                              class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" 
                              placeholder="Précisions sur vos disponibilités...">{{ old('commentaire') }}</textarea>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow transition">
                    Envoyer la demande
                </button>
            </form>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Historique des demandes</h3>
            
            @if($demandes->isEmpty())
                <p class="text-gray-500 text-sm italic">Aucune demande effectuée.</p>
            @else
                <ul class="space-y-4">
                    @foreach($demandes as $demande)
                    <li class="border-l-4 pl-4 py-2 
                        {{ $demande->statut == 'accepte' ? 'border-green-500 bg-green-50' : 
                          ($demande->statut == 'refuse' ? 'border-red-500 bg-red-50' : 'border-yellow-500 bg-yellow-50') }}">
                        
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="block font-bold text-gray-700">
                                    {{ \Carbon\Carbon::parse($demande->daterdv)->format('d/m/Y') }} à 
                                    {{ \Carbon\Carbon::parse($demande->heurerdv)->format('H:i') }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $demande->commentaire }}</span>
                            </div>
                            <span class="px-2 py-1 text-xs font-bold rounded uppercase 
                                {{ $demande->statut == 'accepte' ? 'text-green-800 bg-green-200' : 
                                  ($demande->statut == 'refuse' ? 'text-red-800 bg-red-200' : 'text-yellow-800 bg-yellow-200') }}">
                                {{ ucfirst($demande->statut) }}
                            </span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>

    </div>
</div>
@endsection