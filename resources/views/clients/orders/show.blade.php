@extends('layouts.app')

@section('header')
    Détail Commande #{{ $facture->numfacture }}
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('client.orders.index') }}" class="text-gray-500 hover:text-indigo-600 transition flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Retour à mes commandes
        </a>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center bg-gray-50 border-b">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">Facture du {{ \Carbon\Carbon::parse($facture->datefacture)->format('d/m/Y') }}</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Règlement : Carte Bancaire</p>
            </div>
            <div>
                <a href="{{ route('factures.pdf', $facture->numfacture) }}" target="_blank" class="inline-flex items-center bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow hover:bg-red-700 transition mr-3">
                    <i class="fas fa-file-pdf mr-2"></i> Télécharger PDF
                </a>
                @if($facture->statutpaiement == 'paye')
                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm font-bold border border-green-200">Payé</span>
                @else
                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-sm font-bold border border-yellow-200">{{ ucfirst($facture->statutpaiement) }}</span>
                @endif
            </div>
        </div>
        
        <div class="border-t border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Qté</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Prix Unitaire HT</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total HT</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($facture->achats as $achat)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $achat->produit->nomproduit ?? 'Produit supprimé' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            {{ $achat->quantiteachetee }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                            {{ number_format($achat->prixht, 2) }} €
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right font-bold">
                            {{ number_format($achat->prixht * $achat->quantiteachetee, 2) }} €
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="bg-gray-50 px-6 py-4">
            <div class="flex justify-end">
                <div class="w-1/3 space-y-2">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Total HT</span>
                        <span>{{ number_format($facture->montanttotal / 1.2, 2) }} €</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>TVA (20%)</span>
                        <span>{{ number_format($facture->montanttotal - ($facture->montanttotal / 1.2), 2) }} €</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold text-indigo-700 pt-2 border-t border-gray-200">
                        <span>Total TTC</span>
                        <span>{{ number_format($facture->montanttotal, 2) }} €</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection