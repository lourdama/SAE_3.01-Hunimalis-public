@extends('layouts.app')

@section('header', 'Ajouter un Employé')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <form action="{{ route('employes.store') }}" method="POST">
        @csrf
        
        <div class="mb-6">
            <label class="block mb-2 text-sm font-bold text-gray-700">Civilité</label>
            <div class="flex space-x-6">
                <label class="inline-flex items-center">
                    <input type="radio" class="form-radio text-indigo-600" name="civilite" value="M." {{ old('civilite', 'M.') == 'M.' ? 'checked' : '' }}>
                    <span class="ml-2">Monsieur</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="radio" class="form-radio text-indigo-600" name="civilite" value="Mme" {{ old('civilite') == 'Mme' ? 'checked' : '' }}>
                    <span class="ml-2">Madame</span>
                </label>
            </div>
            @error('civilite') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nom</label>
                <input type="text" name="nom" value="{{ old('nom') }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 uppercase @error('nom') border-red-500 @enderror" placeholder="DUPONT" required>
                @error('nom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Prénom</label>
                <input type="text" name="prenom" value="{{ old('prenom') }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 capitalize @error('prenom') border-red-500 @enderror" placeholder="Jean" required>
                @error('prenom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="block mb-2 text-sm font-bold text-gray-700">Email (Identifiant)</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('email') border-red-500 @enderror" required>
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block mb-2 text-sm font-bold text-gray-700">Mot de passe</label>
            <input type="password" name="mdp" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('mdp') border-red-500 @enderror" required>
            <p class="text-xs text-gray-500 mt-1">
                12 caractères min, Majuscule, Minuscule, Chiffre, Spécial.
            </p>
            @error('mdp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block mb-2 text-sm font-bold text-gray-700">Poste</label>
            <select name="idposte" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('idposte') border-red-500 @enderror">
                @foreach($postes as $poste)
                    <option value="{{ $poste->idposte }}" {{ old('idposte') == $poste->idposte ? 'selected' : '' }}>{{ $poste->nomposte }}</option>
                @endforeach
            </select>
            @error('idposte') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end">
            <a href="{{ route('employes.index') }}" class="mr-4 px-4 py-2 text-gray-500 hover:text-gray-700">Annuler</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection