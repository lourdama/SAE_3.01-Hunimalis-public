@extends('layouts.app')

@section('header', 'Gestion des Factures')

@section('content')
<div class="flex flex-col">
    <div class="bg-white shadow rounded-lg overflow-hidden">
        
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
            
            
            <div class="flex items-center gap-4 w-full md:w-auto">
                <h3 class="text-gray-700 font-bold text-lg whitespace-nowrap">Historique des factures</h3>
                
                <a href="{{ route('factures.header.edit') }}" class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold py-2 px-4 rounded shadow-sm text-sm flex items-center transition-all">
                    <i class="fas fa-pen-nib mr-2 text-indigo-600"></i> Modifier l'en-tête
                </a>
            </div>

            
            <form action="{{ route('factures.index') }}" method="GET" class="flex w-full md:w-1/3">
                <div class="relative w-full">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </span>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           class="w-full pl-10 pr-4 py-2 rounded-l-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm" 
                           placeholder="N° Facture ou Nom Client...">
                </div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-r-lg transition duration-150">
                    Rechercher
                </button>
                
                @if(request('search'))
                    <a href="{{ route('factures.index') }}" class="ml-2 bg-gray-200 hover:bg-gray-300 text-gray-600 font-bold py-2 px-3 rounded-lg flex items-center transition" title="Effacer">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>
        </div>

        
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">N° Facture</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Client</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Montant TTC</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Statut</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($factures as $facture)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <p class="text-gray-900 whitespace-no-wrap font-bold">#{{ $facture->numfacture }}</p>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    {{ $facture->client->personne->prenompersonne ?? ($facture->client->prenompersonne ?? '') }} 
                                    {{ $facture->client->personne->nompersonne ?? ($facture->client->nompersonne ?? 'Client Inconnu') }}
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <p class="text-gray-900 whitespace-no-wrap">
                            {{ \Carbon\Carbon::parse($facture->datefacture)->format('d/m/Y') }}
                        </p>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <p class="text-gray-900 whitespace-no-wrap font-bold">
                            {{ number_format($facture->montanttotal, 2) }} €
                        </p>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        @if($facture->statutpaiement == 'Payé')
                            <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                <span aria-hidden="true" class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                                <span class="relative">Payée</span>
                            </span>
                        @elseif($facture->statutpaiement == 'En attente')
                            <span class="relative inline-block px-3 py-1 font-semibold text-yellow-900 leading-tight">
                                <span aria-hidden="true" class="absolute inset-0 bg-yellow-200 opacity-50 rounded-full"></span>
                                <span class="relative">Brouillon</span>
                            </span>
                            @elseif($facture->statutpaiement == 'Annulée')
                            <span class="relative inline-block px-3 py-1 font-semibold text-gray-500 leading-tight">
                                <span aria-hidden="true" class="absolute inset-0 bg-gray-200 opacity-50 rounded-full"></span>
                                <span class="relative">Annulée</span>
                            </span>
                        @else
                            <span class="relative inline-block px-3 py-1 font-semibold text-red-900 leading-tight">
                                <span aria-hidden="true" class="absolute inset-0 bg-red-200 opacity-50 rounded-full"></span>
                                <span class="relative">Non Payée</span>
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-right">
                        <a href="{{ route('factures.show', $facture->numfacture) }}" class="text-indigo-600 hover:text-indigo-900 mr-3" title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('factures.pdf', $facture->numfacture) }}" class="text-red-600 hover:text-red-900" title="PDF" target="_blank">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        @if($factures->isEmpty())
        <div class="p-6 text-center text-gray-500">
            Aucune facture trouvée.
        </div>
        @endif
    </div>
</div>
@endsection