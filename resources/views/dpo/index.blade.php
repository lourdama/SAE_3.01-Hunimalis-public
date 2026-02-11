@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">
        
        <div class="bg-red-600 p-6">
            <h1 class="text-2xl font-bold text-white flex items-center">
                <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                Espace DPO - Anonymisation RGPD
            </h1>
            <p class="text-red-100 mt-2">Zone réservée au Délégué à la Protection des Données.</p>
        </div>

        <div class="p-8">
           <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4">
            <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm leading-5 font-medium text-yellow-800">
                            Attention : Actions irréversibles combinées
                        </h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <ul class="list-disc pl-5 space-y-1">
                                <li>
                                    <strong>Anonymisation :</strong> Les clients inactifs avant la date choisie seront anonymisés (Nom, Email, etc.).
                                </li>
                                <li>
                                    <strong>Purge Comptable (Loi L123-22) :</strong> Toutes les factures datant de <strong>plus de 10 ans</strong> seront supprimées définitivement de la base de données, quelle que soit la date choisie ci-dessous.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('dpo.anonymize') }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir anonymiser définitivement ces données ?');">
                @csrf
                
                <div class="mb-6">
                    <label for="date_limite" class="block text-sm font-medium text-gray-700 mb-2">
                        Sélectionner la date limite d'inactivité
                    </label>
                    <p class="text-xs text-gray-500 mb-3">
                        Tous les clients n'ayant aucune facture après cette date seront anonymisés.
                    </p>
                    <input type="date" 
                           id="date_limite" 
                           name="date_limite" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500"
                           required>
                    @error('date_limite')
                        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded shadow-lg flex items-center transition duration-150 ease-in-out">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Lancer l'anonymisation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection