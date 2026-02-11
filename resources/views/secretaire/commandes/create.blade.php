@extends('layouts.secretaire')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Démarrer une nouvelle vente</h2>
    
    <form action="{{ route('secretaire.commandes.store') }}" method="POST">
        @csrf
        
        <div class="mb-6">
            <label for="idclient" class="block text-sm font-medium text-gray-700 mb-2">Sélectionner le Client</label>
            <select name="idclient" id="idclient" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200" required>
                <option value="">-- Choisir un client --</option>
                @foreach($clients as $client)
                    <option value="{{ $client->idclient }}">
                        {{ $client->personne->nompersonne }} {{ $client->personne->prenompersonne }} ({{ $client->personne->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('secretaire.commandes.index') }}" class="mr-4 px-4 py-2 text-gray-600 hover:text-gray-800">Annuler</a>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                Créer la commande
            </button>
        </div>
    </form>
</div>
@endsection