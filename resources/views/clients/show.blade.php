@extends('layouts.app')

@section('header', 'Fiche Propriétaire')

@section('content')
<div class="max-w-5xl mx-auto py-6 sm:px-6 lg:px-8">
    
    <div class="bg-white shadow rounded-lg mb-6 overflow-hidden">
        <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center">
            <h1 class="text-white text-2xl font-bold">
                {{ $client->personne->nompersonne }} {{ $client->personne->prenompersonne }}
            </h1>
            <span class="bg-indigo-500 text-white px-3 py-1 rounded-full text-sm">Client #{{ $client->idclient }}</span>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide mb-2">Coordonnées</h3>
                <p class="flex items-center text-gray-700 mb-2">
                    <i class="fas fa-phone w-6 text-indigo-500"></i> 
                    {{ $client->telclient }}
                </p>
                <p class="flex items-center text-gray-700">
                    <i class="fas fa-envelope w-6 text-indigo-500"></i>
                    {{ $client->email ?? 'Non renseigné' }}
                </p>
            </div>
            <div>
                <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide mb-2">Adresse</h3>
                <p class="flex items-start text-gray-700">
                    <i class="fas fa-map-marker-alt w-6 text-indigo-500 mt-1"></i>
                    <span>
                        {{ $client->adresserue }}<br>
                        {{ $client->adressecp }} {{ $client->adresseville }}<br>
                        {{ $client->adressepays }}
                    </span>
                </p>
            </div>
            <div>
                <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide mb-2">Solde</h3>
                <p class="flex items-start text-gray-700">
                    <i class="fas fa-euro w-6 text-indigo-500 mt-1"></i>
                    <span>
                        {{ number_format($client->solde, 2) }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-800">Ses Animaux</h2>
        <a href="{{ route('clients.animaux.create', ['idclient' => $client->idclient]) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow flex items-center"> 
            <i class="fas fa-plus mr-2"></i> Ajouter un animal
        </a>
    </div>

    @if ($client->animaux->isEmpty())
        <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500 mb-8">
            <i class="fas fa-paw text-4xl mb-3 text-gray-300"></i>
            <p>Aucun animal associé à ce client pour le moment.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach ($client->animaux as $animal)
            <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition">
                <div class="p-5">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">{{ $animal->nomanimal }}</h3>
                            <p class="text-xs text-gray-400">
                                ID: {{ $animal->idanimal }}
                                @if($animal->datenaissanceanimal)
                                    • Né(e) le {{ \Carbon\Carbon::parse($animal->datenaissanceanimal)->format('d/m/Y') }}
                                @endif
                            </p>
                            <p class="text-sm text-gray-500">{{ $animal->espece->espece ?? 'Espèce inconnue' }} - {{ $animal->race->raceanimal ?? 'Race inconnue' }}</p>
                        </div>
                        @if(isset($animal->espece) && $animal->espece->espece == 'Chien')
                            <i class="fas fa-dog text-2xl text-gray-300"></i>
                        @elseif(isset($animal->espece) && $animal->espece->espece == 'Chat')
                            <i class="fas fa-cat text-2xl text-gray-300"></i>
                        @else
                            <i class="fas fa-paw text-2xl text-gray-300"></i>
                        @endif
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <a href="{{ route('animaux.show', $animal->idanimal) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm flex items-center">
                            Voir la fiche complète <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    <div class="flex justify-between items-center mb-4 mt-8 border-t pt-6">
        <h2 class="text-xl font-bold text-gray-800">Historique des Factures</h2>
        <a href="{{ route('factures.create', $client->idclient) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow flex items-center">
            <i class="fas fa-shopping-cart mr-2"></i> Créer une nouvelle facture
        </a>
    </div>

    @if ($client->facture->isEmpty())
    <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
        <i class="fas fa-file-invoice-dollar text-4xl mb-3 text-gray-300"></i>
        <p>Aucune facture associée à ce client pour le moment.</p>
    </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($client->facture->sortByDesc('numfacture') as $fac)
            <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition border border-gray-100">
                <div class="p-5">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">
                                Facture n° {{ $fac->numfacture }}
                            </h3>
                            <p class="text-xs text-gray-400 mb-2">
                                {{ \Carbon\Carbon::parse($fac->datefacture)->format('d/m/Y') }}
                            </p>

                            <div class="flex items-center">
                                @if($fac->statutpaiement == 'Payé')
                                    <span class="h-3 w-3 rounded-full bg-green-500 mr-2"></span>
                                    <span class="text-sm font-medium text-green-700">Payé</span>
                                @else
                                    <span class="h-3 w-3 rounded-full bg-red-500 mr-2 animate-pulse"></span>
                                    <span class="text-sm font-medium text-red-700">{{ $fac->statutpaiement }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="block text-lg font-bold text-indigo-600">
                                {{ number_format($fac->montanttotal, 2) }} €
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                        <a href="{{ route('factures.show', $fac->numfacture) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm flex items-center">
                            Voir détails <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>
@endsection