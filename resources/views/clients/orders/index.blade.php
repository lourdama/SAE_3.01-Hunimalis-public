@extends('layouts.app')

@section('header', 'Mes Commandes')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($factures->isEmpty())
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-box-open text-4xl mb-3"></i>
                <p>Vous n'avez pas encore passé de commande.</p>
                <a href="{{ route('client.shop') }}" class="text-indigo-600 hover:underline mt-2 inline-block">Aller à la boutique</a>
            </div>
        @else
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N° Facture</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total TTC</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($factures as $facture)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                #{{ $facture->numfacture }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($facture->datefacture)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($facture->statutpaiement == 'paye')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Payé
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        {{ ucfirst($facture->statutpaiement) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right font-bold">
                                {{ number_format($facture->montanttotal, 2) }} €
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('factures.pdf', $facture->numfacture) }}" target="_blank" class="inline-flex items-center text-red-600 hover:text-red-900 mr-3" title="Télécharger le PDF">
                                    <i class="fas fa-file-pdf mr-1"></i> PDF
                                </a>
                                <a href="{{ route('client.orders.show', $facture->numfacture) }}" class="text-indigo-600 hover:text-indigo-900">
                                    Voir détails
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection