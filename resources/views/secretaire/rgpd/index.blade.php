@extends('layouts.secretaire')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-user-shield text-red-600 mr-2"></i> Demandes de suppression (RGPD)
        </h1>
        <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">
            {{ count($requests) }} demande(s) en attente
        </span>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif
    @if(session('info'))
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-4" role="alert">
            <p>{{ session('info') }}</p>
        </div>
    @endif

    @if(empty($requests))
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-gray-400 mb-4">
                <i class="fas fa-check-circle text-6xl"></i>
            </div>
            <h3 class="text-xl font-medium text-gray-900">Tout est calme</h3>
            <p class="text-gray-500 mt-2">Aucune demande de suppression en attente.</p>
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Client
                        </th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Date demande
                        </th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                        <tr>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <div class="flex items-center">
                                    <div class="ml-3">
                                        <p class="text-gray-900 whitespace-no-wrap font-bold">
                                            {{ $req['nom'] }}
                                        </p>
                                        <p class="text-gray-600 whitespace-no-wrap text-xs">
                                            ID: #{{ $req['id'] }} | {{ $req['email'] }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <span class="text-gray-900 whitespace-no-wrap">
                                    {{ $req['date'] }}
                                </span>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                                <div class="flex justify-center gap-3">
                                    
                                    <form action="{{ route('secretaire.rgpd.reject', $req['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" title="Ignorer la demande">
                                            Refuser
                                        </button>
                                    </form>

                                    
                                    <form action="{{ route('secretaire.rgpd.delete', $req['id']) }}" method="POST" onsubmit="return confirm('ATTENTION : Cette action est irréversible. Le compte client sera définitivement supprimé. Confirmer ?');">
                                        @csrf
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline shadow-lg shadow-red-500/30">
                                            <i class="fas fa-trash mr-1"></i> Supprimer le compte
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection