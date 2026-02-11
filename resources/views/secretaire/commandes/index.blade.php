@extends('layouts.secretaire')

@section('content')
<div class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">
    
    <div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
            <span class="text-indigo-600 bg-indigo-50 p-2 rounded-lg"><i class="fas fa-box-open"></i></span>
            Suivi des Commandes
        </h1>
    </div>

    <div class="bg-white shadow-sm rounded-xl p-6 mb-8 border border-gray-100">
        <form action="{{ route('secretaire.commandes.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
            
            <div class="md:col-span-5">
                <label for="search" class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                    Rechercher
                </label>
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                    <input type="text" name="search" id="search" value="{{ $search }}" 
                           class="block w-full pl-11 bg-gray-50 border border-gray-200 text-gray-800 py-3 px-4 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition"
                           placeholder="N° Facture, Nom Client...">
                </div>
            </div>

            <div class="md:col-span-4">
                <label for="statut" class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                    Statut Livraison
                </label>
                <select name="statut" id="statut" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 py-3 px-4 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm cursor-pointer">
                    <option value="">-- Tous les statuts --</option>
                    <option value="non_livree" {{ $statut == 'non_livree' ? 'selected' : '' }}>En attente de livraison</option>
                    <option value="livree" {{ $statut == 'livree' ? 'selected' : '' }}>Livrée</option>
                </select>
            </div>

            <div class="md:col-span-3">
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition-all transform hover:-translate-y-0.5">
                    <i class="fas fa-filter mr-2"></i> Filtrer
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Référence</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Montant</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Livraison</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($commandes as $cmd)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">
                                #{{ $cmd->numfacture }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $cmd->client->personne->prenompersonne }} {{ $cmd->client->personne->nompersonne }}
                                </div>
                                <div class="text-xs text-gray-500">{{ $cmd->client->telclient ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($cmd->datefacture)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">
                                {{ number_format($cmd->montanttotal, 2) }} €
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($cmd->statut_livraison == 'livree')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i> Livrée
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                        <i class="fas fa-clock mr-1"></i> En attente
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                
                                <a href="{{ route('secretaire.commandes.show', $cmd->numfacture) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition">
                                    Voir <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                <i class="fas fa-box-open text-4xl mb-3 text-gray-300"></i>
                                <p>Aucune commande trouvée.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $commandes->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection