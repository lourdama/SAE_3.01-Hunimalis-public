@extends('layouts.app')

@section('header', 'Tableau de bord')

@section('content')
<div class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Employés</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $nbEmployes }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3 text-sm">
                <a href="{{ route('employes.index') }}" class="font-medium text-indigo-600 hover:text-indigo-900">Gérer l'équipe &rarr;</a>
            </div>
        </div>

        
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-cyan-500 rounded-md p-3">
                        <i class="fas fa-address-book text-white text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Clients</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $nbClients }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3 text-sm">
                <a href="{{ route('clients.index') }}" class="font-medium text-cyan-600 hover:text-cyan-900">Voir le répertoire &rarr;</a>
            </div>
        </div>

        
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-pink-500 rounded-md p-3">
                        <i class="fas fa-paw text-white text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Animaux</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $nbAnimaux }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3 text-sm">
                <a href="{{ route('animaux.index') }}" class="font-medium text-pink-600 hover:text-pink-900">Voir les animaux &rarr;</a>
            </div>
        </div>

        
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                        <i class="fas fa-cut text-white text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Prestations du jour</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $prestationsJour }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3 text-sm flex justify-between">
                <a href="{{ route('planning.rdv') }}" class="font-medium text-purple-600 hover:text-purple-900">Voir le planning &rarr;</a>
            </div>
        </div>

        
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <i class="fas fa-euro-sign text-white text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Recettes du jour</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ number_format($recettesJour, 2) }} €</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3 text-sm">
                <a href="{{ route('factures.index') }}" class="font-medium text-green-600 hover:text-green-900">Détail finances &rarr;</a>
            </div>
        </div>

        
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-orange-500 rounded-md p-3">
                        <i class="fas fa-box-open text-white text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Produits en stock</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $nbProduits }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3 text-sm">
                <a href="{{ route('produits.index') }}" class="font-medium text-orange-600 hover:text-orange-900">Gérer le stock &rarr;</a>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-white shadow rounded-lg p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Recettes du mois</h3>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Total: {{ number_format($recettesMois, 2) }} €
                </span>
            </div>
            <div class="relative h-64">
                <canvas id="financeChart"></canvas>
            </div>
        </div>

        
        <div class="bg-white shadow rounded-lg p-5">
            <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Derniers clients actifs</h3>
            <ul class="divide-y divide-gray-200">
                @forelse($derniersClients as $client)
                <li class="py-3 flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">{{ $client->nom }} {{ $client->prenom }}</p>
                            <p class="text-xs text-gray-500">Dernière facture : {{ \Carbon\Carbon::parse($client->datefacture)->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('clients.show', $client->idclient) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Voir</a>
                </li>
                @empty
                <li class="py-3 text-sm text-gray-500 text-center">Aucune activité récente.</li>
                @endforelse
            </ul>
        </div>
    </div>

</div>


<script nonce="{{ $cspNonce }}" src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script nonce="{{ $cspNonce }}">
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('financeChart').getContext('2d');
        const labels = @json($chartLabels);
        const data = @json($chartValues);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Chiffre d\'affaires (€)',
                    data: data,
                    borderColor: '#4F46E5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { 
                        beginAtZero: true,
                        ticks: { callback: function(value) { return value + ' €'; } }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
    });
</script>
@endsection