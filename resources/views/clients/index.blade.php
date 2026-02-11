@extends('layouts.app')

@section('header', 'Répertoire Clients')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-gray-700 text-lg font-medium">Liste des Propriétaires</h2>
    <a href="{{ route('clients.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">
        <i class="fas fa-user-plus mr-2"></i> Nouveau Client
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Nom / Prénom
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Téléphone
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Ville
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold">
                            {{ substr($client->personne->nompersonne, 0, 1) }}
                        </div>
                        <div class="ml-3">
                            <p class="text-gray-900 whitespace-no-wrap font-bold">
                                {{ $client->personne->nompersonne }}
                            </p>
                            <p class="text-gray-600 whitespace-no-wrap">
                                {{ $client->personne->prenompersonne }}
                            </p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-900 whitespace-no-wrap">{{ $client->telclient }}</p>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-900 whitespace-no-wrap">{{ $client->adresseville }}</p>
                    <p class="text-gray-500 text-xs">{{ $client->adressecp }}</p>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-right">
                    <a href="{{ route('clients.show', $client->idclient) }}" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-bold py-1 px-3 rounded text-xs">
                        Voir fiche
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-5 py-10 text-center text-gray-500">
                    Aucun client enregistré.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection