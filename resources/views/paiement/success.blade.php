@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-2xl">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 text-center">
            
            <div class="mb-6">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100">
                    <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h2 class="mt-4 text-3xl font-extrabold text-gray-900">Paiement réussi !</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Merci {{ Auth::guard('client')->user()->personne->prenompersonne ?? 'client' }}, votre commande a bien été validée.
                </p>
            </div>

            @if(isset($facture))
                <div class="border-t border-gray-200 pt-6 text-left">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Récapitulatif de commande #{{ $facture->numfacture }}</h3>
                    
                    <div class="overflow-hidden border rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Qté</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Prix HT</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($facture->achats as $achat)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $achat->produit->nomproduit ?? 'Article supprimé' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 text-center">{{ $achat->quantiteachetee }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($achat->prixht, 2) }} €</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Date : {{ \Carbon\Carbon::parse($facture->datefacture)->format('d/m/Y') }}</p>
                            <p class="text-xl font-bold text-indigo-600 mt-1">Total TTC : {{ number_format($facture->montanttotal, 2) }} €</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mt-8 space-x-4">
                <a href="{{ route('client.shop') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                    Retour à la boutique
                </a>
                <a href="{{ route('client.dashboard') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                    Mon Espace Client
                </a>
            </div>

        </div>
    </div>
</div>
@endsection