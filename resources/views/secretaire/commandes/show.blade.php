@extends('layouts.secretaire')

@section('content')
<div class="max-w-4xl mx-auto py-8 sm:px-6 lg:px-8">
    
    <div class="mb-6">
        <a href="{{ route('secretaire.commandes.index') }}" class="inline-flex items-center text-gray-500 hover:text-indigo-600 font-medium transition">
            <i class="fas fa-arrow-left mr-2"></i> Retour aux commandes
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex items-start animate-fade-in-up">
            <i class="fas fa-check-circle mt-1 mr-3 text-lg"></i>
            <div>
                <p class="font-bold">Succès</p>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm flex items-start">
            <i class="fas fa-exclamation-circle mt-1 mr-3 text-lg"></i>
            <div>
                <p class="font-bold">Erreur</p>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <div class="bg-gray-50 px-8 py-6 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Commande #{{ $commande->numfacture }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Passée le {{ \Carbon\Carbon::parse($commande->datefacture)->format('d/m/Y') }}
                </p>
            </div>
            <div class="flex flex-col items-end">
                <span class="text-sm text-gray-500 mb-1">Statut Livraison</span>
                @if($commande->statut_livraison == 'livree')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-100 text-green-800 border border-green-200">
                        <i class="fas fa-check mr-2"></i> LIVRÉE
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-orange-100 text-orange-800 border border-orange-200">
                        <i class="fas fa-clock mr-2"></i> EN ATTENTE
                    </span>
                @endif
            </div>
        </div>

        <div class="p-8">
            <div class="mb-8 p-5 bg-indigo-50/50 rounded-lg border border-indigo-100">
                <h3 class="text-lg font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-user-circle text-indigo-500"></i> Informations Client
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-bold">Nom complet</p>
                        <p class="text-gray-900 font-medium">{{ $commande->client->personne->prenompersonne }} {{ $commande->client->personne->nompersonne }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-bold">Téléphone</p>
                        <p class="text-gray-900 font-medium">{{ $commande->client->telclient ?? 'Non renseigné' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-bold">Email</p>
                        <p class="text-gray-900 font-medium">{{ $commande->client->personne->email ?? 'Non renseigné' }}</p>
                    </div>
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-800 mb-4">Détail des produits</h3>
            <div class="border rounded-lg overflow-hidden mb-8">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Produit</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Quantité</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Stock Actuel</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($commande->lignes as $ligne)
                            
                            @if($ligne->produit)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $ligne->produit->nomproduit ?? 'Produit Inconnu' }}</div>
                                    <div class="text-xs text-gray-500">Réf: {{ $ligne->produit->numserie ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-gray-800">
                                    x {{ $ligne->quantiteachetee }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    @if($ligne->produit->stock <= 5)
                                        <span class="text-red-600 font-bold">{{ $ligne->produit->stock }} (Faible)</span>
                                    @else
                                        <span class="text-green-600 font-bold">{{ $ligne->produit->stock }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500 italic">
                                    Aucun produit physique dans cette commande (Prestations uniquement ?)
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($commande->statut_livraison !== 'livree')
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <h4 class="font-bold text-yellow-800">Action requise</h4>
                        <p class="text-sm text-yellow-700 mt-1">
                            En confirmant la livraison, les stocks des produits seront mis à jour.
                        </p>
                    </div>
                    
                    <form action="{{ route('secretaire.commandes.livrer', $commande->numfacture) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all flex items-center gap-2">
                            <i class="fas fa-check-double"></i> Confirmer la Livraison
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 text-center">
                    <p class="text-gray-500 font-medium">
                        <i class="fas fa-info-circle mr-2"></i> Cette commande a été livrée et les stocks ont été mis à jour.
                    </p>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection