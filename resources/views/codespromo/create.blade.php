@extends('layouts.app')

@section('header', 'Nouveau Code Promo')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <form action="{{ route('codespromo.store') }}" method="POST">
        @csrf
        
        <div class="mb-6">
            <label class="block mb-2 text-sm font-bold text-gray-700">Nom du Code (ex: HIVER2024)</label>
            <input type="text" name="contenucode" value="{{ old('contenucode') }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 uppercase @error('contenucode') border-red-500 @enderror" placeholder="CODE123" required>
            @error('contenucode') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Montant / Valeur</label>
                <input type="number" step="0.01" name="valeur" value="{{ old('valeur') }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('valeur') border-red-500 @enderror" placeholder="0" required>
                @error('valeur') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Type de réduction</label>
                <select name="typepromo" class="w-full px-3 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="Pourcentage">Pourcentage (%)</option>
                    <option value="Fixe">Montant Fixe (€)</option>
                </select>
                @error('typepromo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('codespromo.index') }}" class="mr-4 px-4 py-2 text-gray-500 hover:text-gray-700">Annuler</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection